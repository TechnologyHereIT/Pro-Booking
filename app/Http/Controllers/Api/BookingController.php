<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Office;
use App\Models\User;
use App\Models\City;
use App\Models\Booking;
use App\Models\Service;

class BookingController extends Controller
{
    public function getOffices(Request $request, $cityId)
    {
        $start = $request->input('start_datetime');
        $hours = intval($request->input('hours', 1));

        // جلب كل المكاتب اولاً
        $offices = Office::where('city_id', $cityId)
            ->where('is_active', true)
            ->get();

        if($start && $hours > 0) {
            $reqStart = date('Y-m-d H:i:s', strtotime($start));
            $reqEnd = date('Y-m-d H:i:s', strtotime($start) + ($hours * 3600));

            // جلب معرفات المكاتب المحجوزة مباشرة بدون علاقات
            $bookedOfficeIds = Booking::whereRaw("NOT (
                DATE_ADD(start_at, INTERVAL duration_hours HOUR) <= ?
                OR
                start_at >= ?
            )", [$reqStart, $reqEnd])
            ->pluck('office_id')
            ->toArray();

            // استبعاد المكاتب المحجوزة
            $offices = $offices->whereNotIn('id', $bookedOfficeIds);
        }

        // تحويل المكاتب لإضافة رابط الصورة الكامل لتسهيل عرضها في JavaScript
        $offices = $offices->values()->map(function($office) {
            $office->image_url = $office->image ? asset('storage/' . $office->image) : asset('assets/img/default-office.jpg');
            return $office;
        });

        return response()->json($offices);
    }
    
    public function getServices(Request $request)
    {
        $services = Service::active()->get(['id', 'name', 'description', 'price', 'price_type', 'icon']);
        return response()->json($services);
    }

    public function getStaff(Request $request, $cityId)
    {
        $date = $request->input('date');

        $query = User::where('role', 'staff')
            ->where('city_id', $cityId)
            ->where('is_approved', true);

        if($date) {
            $query->whereDoesntHave('bookings', function($q) use ($date) {
                $q->whereDate('start_at', $date);
            });
        }

        $staff = $query->get(['id', 'name as full_name', 'position as role', 'price_per_hour']);
        
        return response()->json($staff);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'office_id' => 'required|exists:offices,id',
            'start_date' => 'required|date|after_or_equal:today',
            'duration_hours' => 'required|integer|min:'. \App\Models\Setting::get('min_booking_hours', 1) .'|max:'. \App\Models\Setting::get('max_booking_hours', 12),
            'staff_ids' => 'required',
            'client_name' => 'required|string',
            'client_email' => 'required|email',
            'client_phone' => 'required|string',
            'client_company' => 'nullable|string'
        ]);

        // التحقق من تداخل المواعيد
        $newStart = str_replace('T', ' ', $request->start_date);
        $overlap = Booking::where('office_id', $request->office_id)
            ->where('status', '!=', 'cancelled')
            ->whereRaw('? < DATE_ADD(start_at, INTERVAL duration_hours HOUR) AND DATE_ADD(?, INTERVAL ? HOUR) > start_at', 
                [$newStart, $newStart, $request->duration_hours])
            ->exists();

        if ($overlap) {
            return response()->json(['success' => false, 'message' => '⚠️ عذراً، هذا المكتب محجوز بالفعل في الوقت المختار. يرجى اختيار وقت آخر.'], 422);
        }

        $office = Office::findOrFail($request->office_id);
        $hours = $request->duration_hours;
        
        $staffIds = json_decode($request->staff_ids, true);
        $staffTotal = 0;
        
        foreach($staffIds as $staffId) {
            $staff = \App\Models\User::find($staffId);
            if($staff) {
                $staffTotal += $staff->price_per_hour * $hours;
            }
        }
        
        $officeTotal = $office->price_per_hour * $hours;
        $subtotal = $officeTotal + $staffTotal;
        $serviceFeePercent = \App\Models\Setting::get('service_fee_percent', '5') / 100;
        $taxPercent = \App\Models\Setting::get('tax_percent', '15') / 100;
        $serviceFee = $subtotal * $serviceFeePercent;
        $taxValue = $subtotal * $taxPercent;
        $totalPrice = $subtotal + $serviceFee + $taxValue;

        $userId = auth()->guard('web')->check() ? auth()->guard('web')->id() : null;

        $booking = Booking::create([
            'city_id' => $request->city_id,
            'office_id' => $request->office_id,
            'user_id' => $userId,
            'start_at' => $newStart,
            'duration_hours' => $request->duration_hours,
            'customer_name' => $request->client_name,
            'customer_email' => $request->client_email,
            'customer_phone' => $request->client_phone,
            'company_name' => $request->client_company,
            'status' => 'pending',
            'total_price' => $totalPrice
        ]);
        
        $staffIds = json_decode($request->staff_ids, true);
        $booking->staff()->attach($staffIds);
        
        return response()->json([
            'success' => true,
            'booking_id' => $booking->id,
            'message' => '✅ تم تأكيد الحجز بنجاح، سيتم التواصل معك قريباً'
        ]);
    }
}
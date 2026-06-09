<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Office;
use App\Models\Staff;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

use App\Models\User;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     */
    public function index()
    {
        $cities = City::where('is_active', true)->get();

        $offices = Office::with('city')->where('is_active', true)->take(6)->get()->map(function($office) {
            $office->image_url = $office->image
                ? asset('storage/' . $office->image)
                : 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&auto=format&fit=crop';
            return $office;
        });

        $services = Service::active()->take(6)->get();

        return view('home', compact('cities', 'offices', 'services'));
    }

    /**
     * Show booking page
     */
    public function booking(Request $request)
    {
        $cities = City::where('is_active', true)->get();

        $offices = Office::with('city')->where('is_active', true)->get()->map(function($office) {
            // إضافة image_url للمكاتب المحملة في البداية
            $office->image_url = $office->image ? asset('storage/' . $office->image) : asset('assets/img/default-office.jpg');
            return $office;
        });
        
        // جلب الموظفين المعتمدين فقط من جدول المستخدمين والمتاحين للعمل
        $staffQuery = User::where('role', 'staff')
            ->where('is_approved', true)
            ->with('city');

        // اذا تم اختيار تاريخ التحقق من ان الموظف غير محجوز في هذا التاريخ
        if($request->has('date') && $request->date != '') {
            $date = $request->date;
            // استبعاد الموظفين الذين لديهم حجز في التاريخ المحدد
            $staffQuery->whereDoesntHave('bookings', function ($query) use ($date) {
                $query->whereDate('start_at', $date);
            });
        }
        $staff = $staffQuery->get();

        return view('home.booking', compact('cities', 'offices', 'staff'));
    }

    /**
     * Show login page
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Show register page
     */
    public function register()
    {
        return view('auth.register');
    }
}

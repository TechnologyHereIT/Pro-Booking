<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * عرض جميع الحجوزات مع البحث والفلترة
     */
    public function index(Request $request)
    {
        $query = Booking::with('user', 'office', 'staff');

        // فلترة بالحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلترة بالتاريخ
        if ($request->filled('date_from')) {
            $query->where('start_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('start_at', '<=', $request->date_to . ' 23:59:59');
        }

        // فلترة بالمكتب
        if ($request->filled('office_id')) {
            $query->where('office_id', $request->office_id);
        }

        // بحث بالاسم أو رقم الهاتف
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();
        $offices = \App\Models\Office::all();

        return view('dashboard.bookings', compact('bookings', 'offices'));
    }

    /**
     * تغيير حالة الحجز (AJAX)
     */
    public function updateStatus(Request $request, $bookingId)
    {
        $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled'
        ]);

        $booking = Booking::with('office')->findOrFail($bookingId);
        $newStatus = $request->status;

        $validTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
        ];

        if(!in_array($newStatus, $validTransitions[$booking->status] ?? [])) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تغيير الحالة من "'.$booking->status.'" الى "'.$newStatus.'"'
            ]);
        }

        // التحقق من الدفع قبل تأكيد الحجز
        if($newStatus == 'confirmed' && !$this->isBookingPaid($booking)) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ لا يمكن تأكيد الحجز قبل الدفع. يجب على الشركة إتمام عملية الدفع أولاً.'
            ]);
        }

        // التحقق من تقييم الموظفين قبل إنهاء الحجز
        if($newStatus == 'completed' && !$this->areAllStaffReviewed($booking)) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ لا يمكن إنهاء الحجز قبل تقييم جميع الموظفين. يجب على الشركة تقييم الموظفين أولاً.'
            ]);
        }

        try {
            \DB::beginTransaction();

            $updateData = ['status' => $newStatus];

            if($newStatus == 'completed') {
                $updateData['completed_at'] = now();
            }

            $booking->update($updateData);

            // إرسال إشعار للمستخدم عند تغيير حالة الحجز
            if ($booking->user) {
                $notificationData = match($newStatus) {
                    'confirmed' => [
                        'type' => 'booking_confirmed',
                        'title' => 'تم تأكيد حجزك ✅',
                        'message' => 'تم تأكيد حجزك رقم #' . $booking->id . ' في ' . $booking->office->name,
                        'icon' => 'check-circle',
                        'color' => 'green',
                    ],
                    'cancelled' => [
                        'type' => 'booking_cancelled',
                        'title' => 'تم إلغاء حجزك ❌',
                        'message' => 'تم إلغاء حجزك رقم #' . $booking->id . '، يرجى التواصل معنا للمزيد من التفاصيل',
                        'icon' => 'times-circle',
                        'color' => 'red',
                    ],
                    'completed' => [
                        'type' => 'booking_completed',
                        'title' => 'تم إكمال حجزك ✅',
                        'message' => 'شكراً لاستخدامك خدماتنا، تم إكمال حجزك رقم #' . $booking->id,
                        'icon' => 'star',
                        'color' => 'yellow',
                    ],
                };

                Notification::createNotification(
                    $booking->user->id,
                    $notificationData['type'],
                    $notificationData['title'],
                    $notificationData['message'],
                    $notificationData['icon'],
                    $notificationData['color'],
                    route('dashboard.bookings')
                );
            }

            \DB::commit();

            $statusLabels = [
                'confirmed' => 'مؤكد ✅',
                'completed' => 'مكتمل ✅',
                'cancelled' => 'ملغي ❌'
            ];

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث حالة الحجز الى '.$statusLabels[$newStatus]
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء تحديث الحالة']);
        }
    }

    /**
     * إنهاء الحجز من الادمن
     */
    public function complete(Request $request, $bookingId)
    {
        $booking = Booking::with('office')->findOrFail($bookingId);

        if($booking->status == 'completed') {
            return response()->json(['success' => false, 'message' => 'هذا الحجز مكتمل بالفعل']);
        }

        // التحقق من تقييم الموظفين قبل إنهاء الحجز
        if(!$this->areAllStaffReviewed($booking)) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ لا يمكن إنهاء الحجز قبل تقييم جميع الموظفين. يجب على الشركة تقييم الموظفين أولاً.'
            ]);
        }

        try {
            \DB::beginTransaction();

            $booking->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => '✅ تم انهاء الحجز بنجاح وتم اضافة المبلغ الى الايرادات تلقائياً'
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء انهاء الحجز']);
        }
    }

    /**
     * صفحة مراجعة التقييم
     */
    public function review($id)
    {
        $booking = Booking::with('staff')->findOrFail($id);
        return view('dashboard.review-booking', compact('booking'));
    }

    /**
     * حفظ التقييم
     */
    public function submitReview(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'staff.*.actual_hours' => 'required|numeric|min:0|max:24',
            'staff.*.rating' => 'required|integer|min:1|max:5',
            'staff.*.comment' => 'nullable|string|max:1000'
        ]);

        foreach($request->staff as $staffId => $data) {
            $booking->staff()->updateExistingPivot($staffId, [
                'actual_hours' => $data['actual_hours'],
                'rating' => $data['rating'],
                'review_comment' => $data['comment'],
                'reviewed_at' => now()
            ]);
        }

        return redirect()->route('dashboard.bookings')->with('success', '✅ تم حفظ التقييمات وتم اضافة المبلغ الى الايرادات بنجاح');
    }

    /**
     * التحقق من أن الحجز مدفوع
     */
    private function isBookingPaid($booking)
    {
        return \App\Models\Payment::where('booking_id', $booking->id)
            ->where('status', 'paid')
            ->exists();
    }

    /**
     * التحقق من أن جميع الموظفين تم تقييمهم
     */
    private function areAllStaffReviewed($booking)
    {
        $staffCount = $booking->staff()->count();
        if($staffCount == 0) return true;

        $reviewedCount = $booking->staff()
            ->wherePivotNotNull('rating')
            ->wherePivotNotNull('actual_hours')
            ->count();

        return $staffCount == $reviewedCount;
    }
}
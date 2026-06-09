<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * المدير يستطيع رؤية جميع الحجوزات
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * المدير أو صاحب الحجز يستطيع رؤيته
     */
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    /**
     * تحديث الحجز: المدير فقط
     */
    public function update(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }

    /**
     * تأكيد الحجز: المدير فقط
     */
    public function confirm(User $user, Booking $booking): bool
    {
        return $user->isAdmin() && $booking->status === 'pending';
    }

    /**
     * إنهاء الحجز: المدير فقط
     */
    public function complete(User $user, Booking $booking): bool
    {
        return $user->isAdmin() && $booking->status === 'confirmed';
    }

    /**
     * إلغاء الحجز: المدير فقط
     */
    public function cancel(User $user, Booking $booking): bool
    {
        return $user->isAdmin() && in_array($booking->status, ['pending', 'confirmed']);
    }
}
<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class BookingConfirmedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Booking $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('✅ تم تأكيد حجزك رقم #' . $this->booking->id)
            ->greeting('مرحباً')
            ->line('تم تأكيد حجزك بنجاح في نظام ' . config('app.name'))
            ->line('رقم الحجز: #' . $this->booking->id)
            ->line('المكتب: ' . ($this->booking->office->name ?? 'غير محدد'))
            ->line('التاريخ: ' . $this->booking->start_at->format('Y-m-d H:i'))
            ->line('المدة: ' . $this->booking->duration_hours . ' ساعة')
            ->line('المبلغ الإجمالي: ' . number_format($this->booking->total_price, 2) . ' ر.س')
            ->action('مشاهدة الحجز', url('/dashboard/bookings'))
            ->line('شكراً لاستخدامك منصتنا');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'booking_confirmed',
            'title' => 'تأكيد الحجز #' . $this->booking->id,
            'message' => 'تم تأكيد حجزك في ' . ($this->booking->office->name ?? 'المكتب المحدد'),
            'icon' => 'check-circle',
            'color' => 'green',
            'link' => route('dashboard.bookings'),
        ];
    }
}
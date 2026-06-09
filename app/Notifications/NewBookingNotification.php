<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewBookingNotification extends Notification implements ShouldQueue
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
            ->subject('✅ تأكيد استلام حجز جديد رقم #' . $this->booking->id)
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم استلام حجز جديد في نظام ' . config('app.name'))
            ->line('رقم الحجز: #' . $this->booking->id)
            ->line('التاريخ: ' . $this->booking->start_at->format('Y-m-d H:i'))
            ->line('المدة: ' . $this->booking->duration_hours . ' ساعة')
            ->line('المبلغ: ' . number_format($this->booking->total_price, 2) . ' ر.س')
            ->action('مشاهدة الحجز', url('/dashboard/bookings'))
            ->line('شكراً لاستخدامك منصتنا');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'new_booking',
            'title' => 'حجز جديد رقم #' . $this->booking->id,
            'message' => 'تم استلام حجز جديد من ' . ($this->booking->customer_name ?? 'عميل'),
            'icon' => 'calendar-plus-o',
            'color' => 'indigo',
            'link' => route('dashboard.bookings'),
        ];
    }
}
<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AccountApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🎉 تم الموافقة على حسابك في ' . config('app.name'))
            ->greeting('مرحباً ' . $this->user->name)
            ->line('يسعدنا إعلامك بأنه تمت الموافقة على حسابك في نظام ' . config('app.name'))
            ->line('يمكنك الآن تسجيل الدخول والبدء في استخدام خدماتنا.')
            ->action('تسجيل الدخول', url('/login'))
            ->line('شكراً لانضمامك إلينا!');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'account_approved',
            'title' => 'تم الموافقة على حسابك',
            'message' => 'مرحباً ' . $this->user->name . '، تم الموافقة على حسابك. يمكنك الآن البدء.',
            'icon' => 'check-circle',
            'color' => 'green',
            'link' => route('dashboard'),
        ];
    }
}
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

    #[Fillable(['name', 'email', 'password', 'role', 'is_approved', 'company_name', 'commercial_registration', 'position', 'cv', 'city_id', 'price_per_hour', 'phone', 'bank_account_name', 'bank_name', 'bank_account_number', 'iban'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_approved' => 'boolean',
        ];
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isCompany()
    {
        return $this->role === 'company';
    }

    public function isStaff()
    {
        return $this->role === 'staff';
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_staff', 'staff_id', 'booking_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function sendAppNotification($type, $title, $message, $icon = 'bell', $color = 'blue', $link = null)
    {
        Notification::createNotification($this->id, $type, $title, $message, $icon, $color, $link);
    }
}

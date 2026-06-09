<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'office_id',
        'city_id',
        'date',
        'start_at',
        'duration_hours',
        'customer_name',
        'customer_email',
        'customer_phone',
        'company_name',
        'total_price',
        'status',
        'notes',
        'completed_at',
        'booking_number'
    ];

    /**
     * تحويل الحقول إلى أنواع بيانات محددة
     */
    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'completed_at' => 'datetime',
            'total_price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'booking_staff', 'booking_id', 'staff_id')
            ->withPivot('rating', 'actual_hours', 'is_salary_paid', 'salary_payment_id');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    public function transactions()
    {
        return $this->morphMany(FinancialTransaction::class, 'transactionable');
    }

    /**
     * توليد رقم الحجز بناءً على التاريخ والترتيب التسلسلي
     * المثال: 07062024-001 (يوم/شهر/سنة-رقم تسلسلي)
     */
    public static function generateBookingNumber($date)
    {
        $dateObj = \Carbon\Carbon::parse($date);
        $datePart = $dateObj->format('dmY');

        // حساب عدد الحجوز في هذا اليوم
        $count = self::whereDate('start_at', $dateObj->format('Y-m-d'))->count();

        // الرقم التسلسلي (يبدأ من 1)
        $sequence = $count + 1;

        // تنسيق الرقم التسلسلي بثلاث خانات (001, 002, etc.)
        $sequencePart = str_pad($sequence, 3, '0', STR_PAD_LEFT);

        return "{$datePart}-{$sequencePart}";
    }

    /**
     * Boot method لتوليد رقم الحجز تلقائياً عند الإنشاء
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            if (empty($booking->booking_number) && $booking->start_at) {
                $booking->booking_number = self::generateBookingNumber($booking->start_at);
            }
        });
    }
}

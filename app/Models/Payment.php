<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['booking_id', 'user_id', 'payment_id', 'amount', 'currency', 'status', 'payment_method', 'gateway', 'gateway_response', 'paid_at'];

    protected $casts = [
        'amount' => 'decimal:2',
        'gateway_response' => 'array',
        'paid_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPaid()
    {
        return $this->status === 'paid';
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'paid' => 'مدفوع',
            'pending' => 'قيد الانتظار',
            'failed' => 'فشل',
            'refunded' => 'مسترد',
            default => $this->status,
        };
    }
}
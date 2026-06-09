<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'price_type', // per_hour, per_day, fixed
        'is_active',
        'icon',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class);
    }

    /**
     * الخدمات النشطة
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

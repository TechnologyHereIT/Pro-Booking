<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Staff extends Model
{
    protected $fillable = ['city_id', 'full_name', 'role', 'price_per_hour', 'skills', 'is_active'];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
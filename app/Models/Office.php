<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Office extends Model
{
    protected $fillable = ['city_id', 'name', 'type', 'capacity', 'price_per_hour', 'price_per_day', 'description', 'features', 'is_active', 'image'];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
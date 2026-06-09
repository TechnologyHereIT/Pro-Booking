<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = ['name', 'slug', 'is_active'];

    public function offices(): HasMany
    {
        return $this->hasMany(Office::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }
}
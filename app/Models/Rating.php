<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'booking_id', 
        'user_id', 
        'rateable_id', 
        'rateable_type', 
        'rating', 
        'review'
    ];

    protected $casts = ['rating' => 'integer'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rateable()
    {
        return $this->morphTo();
    }

    public static function getAverage($type, $id)
    {
        return static::where('rateable_type', $type)->where('rateable_id', $id)->avg('rating');
    }
}
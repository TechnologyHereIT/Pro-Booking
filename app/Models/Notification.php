<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id', 'type', 'title', 'message', 'icon', 'color', 'link', 'is_read'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public static function createNotification($userId, $type, $title, $message, $icon = 'bell', $color = 'blue', $link = null)
    {
        return static::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'color' => $color,
            'link' => $link,
        ]);
    }

    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    public static function markAllAsRead($userId)
    {
        static::forUser($userId)->unread()->update(['is_read' => true]);
    }

    public static function getUnreadCount($userId)
    {
        return static::forUser($userId)->unread()->count();
    }
}
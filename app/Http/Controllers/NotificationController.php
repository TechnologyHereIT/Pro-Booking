<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::forUser(auth()->id())->latest()->paginate(20);
        return view('dashboard.notifications', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())->findOrFail($id);
        $notification->markAsRead();
        return back();
    }

    public function markAllAsRead()
    {
        Notification::markAllAsRead(auth()->id());
        return back()->with('success', 'تم تحديد جميع الإشعارات كمقروءة');
    }

    public function destroy($id)
    {
        Notification::where('user_id', auth()->id())->findOrFail($id)->delete();
        return back();
    }

    public function clearAll()
    {
        Notification::forUser(auth()->id())->delete();
        return back()->with('success', 'تم حذف جميع الإشعارات');
    }
}
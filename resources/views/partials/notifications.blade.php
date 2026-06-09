@php
$notifications = \App\Models\Notification::forUser(auth()->id())->latest()->take(10)->get();
$unreadCount = \App\Models\Notification::getUnreadCount(auth()->id());
@endphp
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" class="relative p-2 text-gray-500 hover:text-gray-700 transition-colors">
        <i class="fa fa-bell text-lg"></i>
        @if($unreadCount > 0)
        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
        @endif
    </button>
    
    <div x-show="open" @click.outside="open = false" class="absolute left-0 top-12 bg-white rounded-2xl shadow-2xl w-80 z-50 border border-gray-100" style="display: none;">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-900 text-sm">الإشعارات</h3>
            @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}" class="inline">
                @csrf
                <button type="submit" class="text-xs text-indigo-600 hover:underline">تحديد الكل كمقروء</button>
            </form>
            @endif
        </div>
        <div class="max-h-80 overflow-y-auto">
            @forelse($notifications as $notification)
            <a href="{{ $notification->link ?? '#' }}" class="block px-5 py-3 hover:bg-gray-50 transition-colors {{ !$notification->is_read ? 'bg-indigo-50/50' : '' }}">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-{{ $notification->color }}-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa fa-{{ $notification->icon }} text-{{ $notification->color }}-600 text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $notification->title }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $notification->message }}</p>
                        <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </a>
            @empty
            <div class="px-5 py-10 text-center text-gray-400">
                <i class="fa fa-bell-slash text-3xl mb-2"></i>
                <p class="text-sm">لا توجد إشعارات</p>
            </div>
            @endforelse
        </div>
        @if($notifications->count() > 0)
        <a href="{{ route('notifications.index') }}" class="block px-5 py-3 border-t border-gray-100 text-center text-sm text-indigo-600 hover:bg-gray-50 rounded-b-2xl font-medium">
            عرض كل الإشعارات
        </a>
        @endif
    </div>
</div>
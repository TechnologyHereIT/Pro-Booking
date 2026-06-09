@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app')

@section('title', __('notifications_page'))

@section('header-title', __('notifications_page'))
@section('content')
<div class="max-w-4xl mx-auto">
    @if(session('success'))
    <div class="bg-green-50 text-green-700 px-5 py-4 rounded-2xl text-sm font-medium border border-green-200 flex items-center gap-3 mb-6">
        <i class="fa fa-check-circle text-lg"></i> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="fa fa-bell text-indigo-500"></i> {{ __('notifications_page') }}
                @php $unreadCount = \App\Models\Notification::getUnreadCount(auth()->id()); @endphp
                @if($unreadCount > 0)
                <span class="text-sm bg-red-100 text-red-600 px-3 py-0.5 rounded-full">{{ $unreadCount }} {{ __('unread_count_label') }}</span>
                @endif
            </h2>
            <div class="flex items-center gap-2">
                @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-sm text-indigo-600 hover:underline">{{ __('mark_all_read') }}</button>
                </form>
                @endif
                @if($notifications->total() > 0)
                <form method="POST" action="{{ route('notifications.clear') }}" onsubmit="return confirm('{{ __('delete_all_confirm') }}')">
                    @csrf
                    <button type="submit" class="text-sm text-red-500 hover:underline mr-4"><i class="fa fa-trash-o"></i> {{ __('delete_all_notifications') }}</button>
                </form>
                @endif
            </div>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($notifications as $notification)
            <div class="px-8 py-4 flex items-start gap-4 {{ !$notification->is_read ? 'bg-indigo-50/30' : '' }} hover:bg-gray-50/50 transition-colors">
                <div class="w-10 h-10 rounded-full bg-{{ $notification->color }}-100 flex items-center justify-center flex-shrink-0 mt-1">
                    <i class="fa fa-{{ $notification->icon }} text-{{ $notification->color }}-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-4">
                        <h4 class="font-bold text-gray-900 text-sm">{{ $notification->title }}</h4>
                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                    <div class="flex items-center gap-3 mt-2">
                        @if(!$notification->is_read)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="text-xs text-indigo-600 hover:underline">{{ __('mark_as_read_btn') }}</button>
                        </form>
                        @endif
                        @if($notification->link)
                        <a href="{{ $notification->link }}" class="text-xs text-gray-500 hover:text-indigo-600"><i class="fa fa-external-link"></i> {{ __('view_notification') }}</a>
                        @endif
                        <form method="POST" action="{{ route('notifications.delete', $notification->id) }}" onsubmit="return confirm('{{ __('delete_notification_confirm') }}')">
                            @csrf
                            <button type="submit" class="text-xs text-red-400 hover:text-red-600"><i class="fa fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="px-8 py-20 text-center text-gray-400">
                <i class="fa fa-bell-slash text-5xl mb-4"></i>
                <p class="text-lg">{{ __('no_notifications_found') }}</p>
            </div>
            @endforelse
        </div>
    </div>

    @if($notifications->hasPages())
    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
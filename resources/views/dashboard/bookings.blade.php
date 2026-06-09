@extends('layouts.admin')

@section('title', __('bookings_management_page'))
@section('header-title', __('bookings_management_page'))

@section('content')
{{-- __('search_filter_bar') --}}
<div class="bg-white rounded-xl shadow-sm p-6 mb-6 border border-gray-100">
    <form method="GET" action="{{ route('dashboard.bookings') }}" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-gray-500 mb-1">{{ __('search') }}</label>
            <div class="relative">
                <i class="fa fa-search absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="{{ __('search_by_name_phone_company') }}"
                       class="w-full pr-9 pl-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>
        </div>
        <div class="w-40">
            <label class="block text-xs font-medium text-gray-500 mb-1">{{ __('status') }}</label>
            <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                <option value="">{{ __('all_status') }}</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('pending') }}</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>{{ __('confirmed') }}</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('completed') }}</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('cancelled') }}</option>
            </select>
        </div>
        <div class="w-40">
            <label class="block text-xs font-medium text-gray-500 mb-1">{{ __('from_date') }}</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
        </div>
        <div class="w-40">
            <label class="block text-xs font-medium text-gray-500 mb-1">{{ __('to_date') }}</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition">
                <i class="fa fa-search ml-1"></i> {{ __('search') }}
            </button>
            <a href="{{ route('dashboard.bookings') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-5 py-2.5 rounded-lg text-sm font-medium transition">
                <i class="fa fa-times ml-1"></i> {{ __('clear_search') }}
            </a>
        </div>
    </form>
</div>

{{-- __('bookings_table') --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('booking_number') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('company_customer') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('offices') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('start_date') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('duration_hours') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('total_price') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('status') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('action') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $booking->booking_number ?? '#' . $booking->id }}</td>
                    <td class="px-6 py-4">
                        <p class="font-medium">{{ $booking->user->company_name ?? $booking->customer_name }}</p>
                        <p class="text-xs text-gray-400">{{ $booking->customer_email }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-medium">{{ $booking->office->name }}</p>
                        <p class="text-xs text-gray-400">{{ $booking->office->city->name ?? '' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-medium">{{ \Carbon\Carbon::parse($booking->start_at)->translatedFormat('d/m/Y') }}</p>
                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($booking->start_at)->format('h:i A') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-medium">{{ $booking->duration_hours }} {{ __('hours_abbr') }}</span>
                        <span class="text-xs text-gray-400 block">{{ $booking->staff->count() }} {{ __('staff_abbr') }}</span>
                    </td>
                    <td class="px-6 py-4 font-bold text-primary">{{ number_format($booking->total_price, 0) }} ر.س</td>
                    <td class="px-6 py-4">
                        @if($booking->status == 'pending')
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-medium">{{ __('pending') }}</span>
                        @elseif($booking->status == 'confirmed')
                            <span class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">{{ __('confirmed') }}</span>
                        @elseif($booking->status == 'completed')
                            <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">{{ __('completed') }}</span>
                        @elseif($booking->status == 'cancelled')
                            <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">{{ __('cancelled') }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-1">
                            @if(auth()->user()->isAdmin() && $booking->status == 'pending')
                                <button onclick="changeBookingStatus({{ $booking->id }}, 'confirmed')" class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs font-medium transition" title="{{ __('confirm_action') }}">
                                    <i class="fa fa-check"></i>
                                </button>
                                <button onclick="changeBookingStatus({{ $booking->id }}, 'cancelled')" class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-lg text-xs font-medium transition" title="{{ __('cancel') }}">
                                    <i class="fa fa-times"></i>
                                </button>
                            @endif
                            @if(auth()->user()->isAdmin() && $booking->status == 'confirmed')
                                <button onclick="changeBookingStatus({{ $booking->id }}, 'completed')" class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg text-xs font-medium transition" title="{{ __('complete_action') }}">
                                    <i class="fa fa-check-circle"></i>
                                </button>
                                <button onclick="changeBookingStatus({{ $booking->id }}, 'cancelled')" class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-lg text-xs font-medium transition" title="{{ __('cancel') }}">
                                    <i class="fa fa-times"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa fa-calendar-times-o text-4xl mb-3 block"></i>
                        <p>{{ __('no_bookings_found') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $bookings->links() }}
    </div>
    @endif
</div>

@push('scripts')
<script>
function changeBookingStatus(bookingId, newStatus) {
    const labels = { 'confirmed': '{{ __('confirm_action') }}', 'completed': '{{ __('complete_action') }}', 'cancelled': '{{ __('cancel') }}' };
    if (!confirm(`هل أنت متأكد من ${labels[newStatus]} الحجز #${bookingId}؟`)) return;

    fetch(`/dashboard/bookings/${bookingId}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) location.reload();
        else alert(data.message || '{{ __('error_occurred_msg') }}');
    })
    .catch(() => alert('{{ __('connection_error_msg') }}'));
}
</script>
@endpush
@endsection
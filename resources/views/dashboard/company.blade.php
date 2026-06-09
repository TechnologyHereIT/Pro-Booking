@extends('layouts.company')

@section('title', __('company_dashboard_page'))
@section('header-title', __('company_panel'))
@section('content')

{{-- الإحصائيات --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('total_bookings') }}</p>
                <p class="text-3xl font-bold text-gray-800">{{ $bookings->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center">
                <i class="fa fa-calendar text-xl text-primary"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('completed_bookings') }}</p>
                <p class="text-3xl font-bold text-green-600">{{ $bookings->where('status', 'completed')->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center">
                <i class="fa fa-check-circle text-xl text-green-500"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('active_contracts_count') }}</p>
                <p class="text-3xl font-bold text-blue-600">{{ $contracts->where('status', 'active')->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fa fa-file-text-o text-xl text-blue-500"></i>
            </div>
        </div>
    </div>
</div>

{{-- الحجوزات --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="p-4 border-b border-gray-100 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">{{ __('my_recent_bookings') }}</h3>
        <a href="{{ route('booking') }}" class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-xs font-medium transition">
            <i class="fa fa-plus ml-1"></i> {{ __('new_booking_btn') }}
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('booking_number') }}</th>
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
                    <td class="px-6 py-4 font-bold text-primary">{{ $booking->booking_number ?? '#' . $booking->id }}</td>
                    <td class="px-6 py-4 font-medium">{{ $booking->office->name }}</td>
                    <td class="px-6 py-4 text-gray-500 text-xs">{{ \Carbon\Carbon::parse($booking->start_at)->translatedFormat('d/m/Y h:i A') }}</td>
                    <td class="px-6 py-4">{{ $booking->duration_hours }} {{ __('hours_abbr') }}</td>
                    <td class="px-6 py-4 font-bold">{{ number_format($booking->total_price, 0) }} {{ __('sar') }}</td>
                    <td class="px-6 py-4">
                        @if($booking->status == 'pending')
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-medium">{{ __('pending') }}</span>
                        @elseif($booking->status == 'confirmed')
                            <span class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">{{ __('confirmed') }}</span>
                        @elseif($booking->status == 'completed')
                            <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">{{ __('completed') }}</span>
                        @else
                            <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">{{ __('cancelled') }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($booking->status == 'pending')
                            <a href="{{ route('payments.checkout', $booking->id) }}" class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg text-xs font-medium transition">
                                <i class="fa fa-credit-card ml-1"></i> {{ __('pay_btn') }}
                            </a>
                        @elseif($booking->status == 'confirmed')
                            <a href="{{ route('dashboard.company.bookings.review', $booking->id) }}" class="px-3 py-1.5 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-lg text-xs font-medium transition">
                                <i class="fa fa-star ml-1"></i> {{ __('rate_btn') }}
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa fa-calendar-times-o text-4xl mb-3 block"></i>
                        <p>{{ __('no_bookings_yet') }}</p>
                        <a href="{{ route('booking') }}" class="mt-2 inline-block text-primary text-sm hover:underline">{{ __('start_booking_now') }}</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- العقود --}}
@if($contracts->count() > 0)
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-800">{{ __('contracts_section') }}</h3>
    </div>
    <div class="p-4 space-y-3">
        @foreach($contracts as $contract)
        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <i class="fa fa-file-text-o text-primary"></i>
                </div>
                <div>
                    <p class="font-medium text-sm">{{ $contract->contract_number }}</p>
                    <p class="text-xs text-gray-400">{{ $contract->start_date->format('d/m/Y') }} - {{ $contract->end_date->format('d/m/Y') }}</p>
                </div>
            </div>
            <div class="text-left">
                <p class="font-bold text-sm text-primary">{{ number_format($contract->total_amount, 0) }} {{ __('sar') }}</p>
                <span class="px-2 py-0.5 rounded-full text-xs
                    {{ $contract->status == 'active' ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                    {{ $contract->status == 'active' ? __('active_status') : $contract->status }}
                </span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection
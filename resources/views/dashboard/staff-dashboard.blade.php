@extends('layouts.staff')

@section('title', __('staff_dashboard'))
@section('header-title', __('dashboard'))
@section('content')

{{-- الإحصائيات --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('my_bookings') }}</p>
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
                <p class="text-sm text-gray-500 mb-1">{{ __('working_hours') }}</p>
                <p class="text-3xl font-bold text-green-600">{{ $bookings->where('status', 'completed')->sum('duration_hours') }} <span class="text-sm">{{ __('hour') }}</span></p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center">
                <i class="fa fa-clock-o text-xl text-green-500"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('month_earnings') }}</p>
                <p class="text-3xl font-bold text-blue-600">{{ number_format($bookings->where('status', 'completed')->sum('duration_hours') * (auth()->user()->price_per_hour ?? 0), 0) }} <span class="text-sm">{{ __('sar') }}</span></p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fa fa-money text-xl text-blue-500"></i>
            </div>
        </div>
    </div>
</div>

{{-- الحجوزات المخصصة --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-800">{{ __('my_bookings') }}</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('booking_number') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('company') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('office') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('start_date') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('duration_hours') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-primary">{{ $booking->booking_number ?? '#' . $booking->id }}</td>
                    <td class="px-6 py-4 font-medium">{{ $booking->user->company_name ?? $booking->customer_name }}</td>
                    <td class="px-6 py-4">{{ $booking->office->name }}</td>
                    <td class="px-6 py-4 text-xs text-gray-500">{{ \Carbon\Carbon::parse($booking->start_at)->translatedFormat('d/m/Y h:i A') }}</td>
                    <td class="px-6 py-4">{{ $booking->duration_hours }} {{ __('hour_abbr') }}</td>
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
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa fa-calendar-times-o text-4xl mb-3 block"></i>
                        <p>{{ __('no_bookings_yet') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- العقود --}}
@if($contracts->count() > 0)
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-6">
    <div class="p-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-800">{{ __('contracts') }}</h3>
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
            <p class="font-bold text-sm text-primary">{{ number_format($contract->total_amount, 0) }} {{ __('sar') }}</p>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection
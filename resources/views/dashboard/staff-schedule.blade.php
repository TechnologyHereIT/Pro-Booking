@extends('layouts.staff')

@section('title', 'الجدول الزمني')
@section('header-title', 'جدولي')
@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-800">الجدول الزمني للحجوزات</h3>
    </div>
    <div class="p-4">
        @forelse($bookings as $booking)
        <div class="flex items-start gap-4 p-4 border-b border-gray-100 last:border-0">
            <div class="w-14 h-14 rounded-xl bg-primary/10 flex flex-col items-center justify-center flex-shrink-0">
                <span class="text-xs text-primary font-bold">{{ \Carbon\Carbon::parse($booking->start_at)->format('M') }}</span>
                <span class="text-lg font-bold text-primary">{{ \Carbon\Carbon::parse($booking->start_at)->format('d') }}</span>
            </div>
            <div class="flex-1">
                <div class="flex items-center justify-between">
                    <h4 class="font-bold text-gray-800">حجز {{ $booking->booking_number ?? '#' . $booking->id }} - {{ $booking->office->name }}</h4>
                    @if($booking->status == 'confirmed')
                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">مؤكد</span>
                    @elseif($booking->status == 'completed')
                        <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">مكتمل</span>
                    @endif
                </div>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fa fa-clock-o ml-1"></i>
                    {{ \Carbon\Carbon::parse($booking->start_at)->format('h:i A') }} - {{ \Carbon\Carbon::parse($booking->start_at)->addHours($booking->duration_hours)->format('h:i A') }}
                </p>
                <p class="text-sm text-gray-500">
                    <i class="fa fa-building ml-1"></i> {{ $booking->user->company_name ?? $booking->customer_name }}
                </p>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-400">
            <i class="fa fa-calendar text-5xl mb-4 block"></i>
            <p class="text-lg">لا توجد حجوزات في الجدول</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
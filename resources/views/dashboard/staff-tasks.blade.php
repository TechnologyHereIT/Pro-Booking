@extends('layouts.staff')

@section('title', 'مهامي')
@section('header-title', 'مهامي')
@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-800">حجوزاتي المخصصة</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-right px-6 py-3 font-medium text-gray-500">رقم</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">الشركة</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">المكتب</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">التاريخ والوقت</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">المدة</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">الحالة</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-primary">{{ $booking->booking_number ?? '#' . $booking->id }}</td>
                    <td class="px-6 py-4 font-medium">{{ $booking->user->company_name ?? $booking->customer_name }}</td>
                    <td class="px-6 py-4">{{ $booking->office->name }}</td>
                    <td class="px-6 py-4 text-xs">
                        <p>{{ \Carbon\Carbon::parse($booking->start_at)->translatedFormat('d/m/Y') }}</p>
                        <p class="text-gray-400">{{ \Carbon\Carbon::parse($booking->start_at)->format('h:i A') }}</p>
                    </td>
                    <td class="px-6 py-4">{{ $booking->duration_hours }} س</td>
                    <td class="px-6 py-4">
                        @if($booking->status == 'pending')
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-medium">قيد الانتظار</span>
                        @elseif($booking->status == 'confirmed')
                            <span class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">مؤكد</span>
                        @elseif($booking->status == 'completed')
                            <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">مكتمل</span>
                        @else
                            <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">ملغي</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa fa-tasks text-4xl mb-3 block"></i>
                        <p>لا توجد مهام مخصصة لك حالياً</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
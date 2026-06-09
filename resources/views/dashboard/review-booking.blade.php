@extends('layouts.app')

@section('title', 'تقييم الحجز ' . ($booking->booking_number ?? '#' . $booking->id))

@section('content')
<section class="py-16">
    <div class="max-w-3xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-primary/5">
                <h2 class="text-xl font-bold">تقييم الحجز {{ $booking->booking_number ?? '#' . $booking->id }}</h2>
                <p class="text-gray-500 text-sm mt-1">قيّم أداء الموظفين المشاركين في هذا الحجز</p>
            </div>

            <form method="POST" action="{{ route('dashboard.company.bookings.review.submit', $booking->id) }}" class="p-6">
                @csrf
                <div class="space-y-6">
                    @foreach($booking->staff as $staff_member)
                    <div class="border border-gray-200 rounded-xl p-4">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                                {{ substr($staff_member->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="font-bold">{{ $staff_member->name }}</p>
                                <p class="text-xs text-gray-400">{{ $staff_member->position ?? 'موظف' }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">الساعات الفعلية</label>
                                <input type="number" name="staff[{{ $staff_member->id }}][actual_hours]" required min="0" max="24" value="{{ $booking->duration_hours }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">التقييم</label>
                                <select name="staff[{{ $staff_member->id }}][rating]" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm">
                                    <option value="5">⭐⭐⭐⭐⭐ ممتاز</option>
                                    <option value="4">⭐⭐⭐⭐ جيد جداً</option>
                                    <option value="3">⭐⭐⭐ جيد</option>
                                    <option value="2">⭐⭐ مقبول</option>
                                    <option value="1">⭐ ضعيف</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">ملاحظات</label>
                            <textarea name="staff[{{ $staff_member->id }}][comment]" rows="2" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition" placeholder="اختياري"></textarea>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="submit" class="flex-1 bg-primary hover:bg-primary/90 text-white py-3 rounded-xl font-bold text-sm transition">
                        <i class="fa fa-save ml-2"></i> حفظ التقييمات وانهاء الحجز
                    </button>
                    <a href="{{ route('dashboard.company.index') }}" class="px-6 py-3 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">الغاء</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
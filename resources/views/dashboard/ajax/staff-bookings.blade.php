{{-- إزالة كلاس hidden وإضافة display: flex لضمان الظهور الفوري عند الحقن --}}
<div id="commonModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" style="display: flex;">
    <div class="bg-white rounded-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <i class="fa fa-money-bill-wave text-primary"></i> مراجعة وصرف راتب الموظف: {{ $staff->name }}
            </h3>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="this.closest('#commonModal').remove()">
                <i class="fa fa-times text-xl"></i>
            </button>
        </div>

        <div class="p-6">
            <!-- كروت الإحصائيات السريعة -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="p-4 border border-gray-100 rounded-lg bg-gray-50 text-center">
                    <p class="text-xs text-gray-500 mb-1">راتب الساعة</p>
                    <p class="text-xl font-bold text-primary">{{ number_format($staff->price_per_hour, 2) }} ر.س</p>
                </div>
                <div class="p-4 border border-gray-100 rounded-lg bg-gray-50 text-center">
                    <p class="text-xs text-gray-500 mb-1">إجمالي الساعات</p>
                    <p class="text-xl font-bold text-green-600">{{ $suggestedHours }} ساعة</p>
                </div>
                <div class="p-4 border border-gray-100 rounded-lg bg-gray-50 text-center">
                    <p class="text-xs text-gray-500 mb-1">المبلغ المقترح</p>
                    <p class="text-xl font-bold text-gray-800">{{ number_format($suggestedAmount, 2) }} ر.س</p>
                </div>
            </div>

            <!-- حقل تعديل المبلغ -->
            <div class="p-4 border border-yellow-200 rounded-lg bg-yellow-50 mb-6">
                <label for="manual_payment_amount" class="block text-sm font-bold text-gray-700 mb-2">المبلغ النهائي المعتمد للصرف:</label>
                <div class="flex items-center">
                    <input type="number" id="manual_payment_amount" class="w-full px-4 py-2.5 border border-yellow-300 rounded-l-lg text-center font-bold text-lg focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition" value="{{ $suggestedAmount }}" step="0.01" min="0">
                    <span class="px-4 py-2.5 bg-yellow-200 text-yellow-800 rounded-r-lg font-medium">ريال سعودي</span>
                </div>
                <small class="text-yellow-700 mt-2 block">* يمكنك تعديل المبلغ أعلاه بناءً على مراجعتك للتقييمات أدناه.</small>
            </div>

            <h4 class="text-lg font-bold text-gray-800 border-b border-gray-200 pb-3 mb-4">تفاصيل الحجوزات وتقييمات الشركة:</h4>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-4 py-3 font-medium text-gray-500"># الحجز</th>
                            <th class="px-4 py-3 font-medium text-gray-500">الشركة</th>
                            <th class="px-4 py-3 font-medium text-gray-500">التقييم</th>
                            <th class="px-4 py-3 font-medium text-gray-500">ساعات (محجوزة/فعلية)</th>
                            <th class="px-4 py-3 font-medium text-gray-500">ملاحظات الشركة</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 align-middle font-bold text-primary">#{{ $booking->booking_number }}</td>
                            <td class="px-4 py-3 align-middle text-xs text-gray-700">{{ $booking->company_name ?: $booking->company_owner }}</td>
                            <td class="px-4 py-3 align-middle text-nowrap">
                                @for($i=1; $i<=5; $i++)
                                    <i class="fa fa-star {{ $i <= $booking->rating ? 'text-yellow-400' : 'text-gray-300' }} text-sm"></i>
                                @endfor
                            </td>
                            <td class="px-4 py-3 align-middle text-center">
                                {{ $booking->duration_hours }} س / <strong class="text-green-600">{{ $booking->actual_hours ?? $booking->duration_hours }} س</strong>
                            </td>
                            <td class="px-4 py-3 align-middle text-xs text-gray-500 font-italic">
                                {{ $booking->review_comment ?: 'لا يوجد تعليق' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">لا توجد حجوزات جاهزة للصرف</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <button type="button" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition" onclick="this.closest('#commonModal').remove()">إغلاق</button>
            <button type="button" class="px-5 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-lg text-sm font-medium transition" id="submit-salary-btn"
                    data-staff-id="{{ $staff->id }}" 
                    {{ $bookings->isEmpty() ? 'disabled' : '' }}>
                <i class="fa fa-check-circle ml-1"></i> اعتماد وصرف الراتب
            </button>
        </div>
    </div>
</div>

<script>
// تنظيف المودالات القديمة فقط
(function() {
    const existingModals = document.querySelectorAll('#commonModal');
    if (existingModals.length > 1) existingModals[0].remove();
})();
</script>
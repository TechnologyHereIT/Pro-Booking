@extends('layouts.app')

@section('title', 'إتمام الدفع')

@section('content')
<div class="max-w-4xl mx-auto py-12">
    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100 bg-gradient-to-r from-indigo-500 to-purple-600">
            <h1 class="text-2xl font-bold text-white flex items-center gap-3">
                <i class="fa fa-credit-card"></i>
                إتمام الدفع
            </h1>
        </div>

        <div class="p-8">
            <!-- معلومات الحجز -->
            <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fa fa-calendar text-indigo-500"></i>
                    تفاصيل الحجز
                </h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm text-gray-500">رقم الحجز</span>
                        <p class="font-bold text-gray-900">{{ $booking->booking_number ?? '#' . $booking->id }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">المكتب</span>
                        <p class="font-bold text-gray-900">{{ $booking->office->name }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">التاريخ</span>
                        <p class="font-bold text-gray-900">{{ $booking->start_at->format('Y-m-d H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">المدة</span>
                        <p class="font-bold text-gray-900">{{ $booking->duration_hours }} ساعة</p>
                    </div>
                </div>
            </div>

            <!-- ملخص السعر -->
            <div class="bg-indigo-50 rounded-2xl p-6 mb-8">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fa fa-money text-indigo-500"></i>
                    ملخص الدفع
                </h2>
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-600">
                        <span>سعر المكتب ({{ $booking->office->price_per_hour }} ر.س/ساعة)</span>
                        <span>{{ number_format($booking->office->price_per_hour * $booking->duration_hours, 2) }} ر.س</span>
                    </div>
                    @if($booking->staff->count() > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>الموظفين ({{ $booking->staff->count() }})</span>
                        <span>{{ number_format($booking->staff->sum('price_per_hour') * $booking->duration_hours, 2) }} ر.س</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-gray-600">
                        <span>رسوم الخدمة (5%)</span>
                        <span>{{ number_format($booking->total_price * 0.05, 2) }} ر.س</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>الضريبة (15%)</span>
                        <span>{{ number_format($booking->total_price * 0.15, 2) }} ر.س</span>
                    </div>
                    <div class="border-t border-indigo-200 pt-3 flex justify-between">
                        <span class="font-bold text-gray-900 text-lg">الإجمالي</span>
                        <span class="font-bold text-indigo-600 text-2xl">{{ number_format($booking->total_price, 2) }} ر.س</span>
                    </div>
                </div>
            </div>

            <!-- خيارات الدفع -->
            <div class="space-y-4 mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">اختر طريقة الدفع</h3>

                <!-- الدفع من المحفظة -->
                @if($canPayFromWallet)
                <div class="border-2 border-green-200 bg-green-50 rounded-2xl p-4 cursor-pointer hover:border-green-400 transition" onclick="payFromWallet()">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                                <i class="fa fa-wallet text-2xl text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">الدفع من المحفظة</p>
                                <p class="text-sm text-gray-500">رصيدك الحالي: {{ number_format($wallet->balance, 2) }} ر.س</p>
                            </div>
                        </div>
                        <div class="text-left">
                            <p class="font-bold text-green-600">{{ number_format($booking->total_price, 2) }} ر.س</p>
                            <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">متاح</span>
                        </div>
                    </div>
                </div>
                @else
                <div class="border-2 border-gray-200 bg-gray-50 rounded-2xl p-4 opacity-60">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gray-200 flex items-center justify-center">
                                <i class="fa fa-wallet text-2xl text-gray-400"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">الدفع من المحفظة</p>
                                <p class="text-sm text-gray-500">رصيدك الحالي: {{ number_format($wallet->balance, 2) }} ر.س</p>
                            </div>
                        </div>
                        <div class="text-left">
                            <p class="font-bold text-gray-400">{{ number_format($booking->total_price, 2) }} ر.س</p>
                            <span class="text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full">رصيد غير كافي</span>
                        </div>
                    </div>
                </div>
                @endif

                <!-- الدفع عبر بوابة الدفع -->
                <div class="border-2 border-indigo-200 bg-indigo-50 rounded-2xl p-4 cursor-pointer hover:border-indigo-400 transition" onclick="showGatewayPayment()">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
                                <i class="fa fa-credit-card text-2xl text-indigo-600"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">بوابة الدفع الآمنة</p>
                                <p class="text-sm text-gray-500">Moyasar - بطاقة ائتمان / مدى</p>
                            </div>
                        </div>
                        <div class="text-left">
                            <p class="font-bold text-indigo-600">{{ number_format($booking->total_price, 2) }} ر.س</p>
                            <span class="text-xs text-indigo-600 bg-indigo-100 px-2 py-1 rounded-full">آمن</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- نموذج الدفع عبر البوابة -->
            <div id="gatewayPaymentForm" class="hidden space-y-6">
                <form action="https://api.moyasar.com/v1/payments.html" method="POST">
                    <input type="hidden" name="publishable_api_key" value="{{ config('services.moyasar.publishable_key') }}">
                    <input type="hidden" name="amount" value="{{ $booking->total_price * 100 }}">
                    <input type="hidden" name="currency" value="SAR">
                    <input type="hidden" name="description" value="دفع حجز رقم {{ $booking->booking_number ?? '#' . $booking->id }}">
                    <input type="hidden" name="metadata[booking_id]" value="{{ $booking->id }}">
                    <input type="hidden" name="callback_url" value="{{ route('payments.callback') }}">

                    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 flex items-start gap-3">
                        <i class="fa fa-info-circle text-yellow-600 mt-0.5"></i>
                        <p class="text-sm text-yellow-800">
                            سيتم توجيهك إلى بوابة الدفع الآمنة لإتمام عملية الدفع. بعد نجاح الدفع، سيتم تأكيد حجزك تلقائياً.
                        </p>
                    </div>

                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-2xl font-bold text-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                        <i class="fa fa-lock"></i>
                        إتمام الدفع الآمن
                        <span class="text-sm opacity-80">{{ number_format($booking->total_price, 2) }} ر.س</span>
                    </button>
                </form>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('dashboard.bookings') }}" class="text-gray-500 hover:text-gray-700 text-sm">
                    <i class="fa fa-arrow-right ml-1"></i>
                    العودة للحجوزات
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function payFromWallet() {
    if (!confirm('هل تريد الدفع من المحفظة؟ سيتم خصم {{ number_format($booking->total_price, 2) }} ر.س من رصيدك.')) return;

    fetch('{{ route("payments.pay-from-wallet", $booking->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.href = '{{ route('dashboard.bookings') }}';
        } else {
            alert(data.message || 'حدث خطأ');
        }
    })
    .catch(() => alert('حدث خطأ في الاتصال'));
}

function showGatewayPayment() {
    document.getElementById('gatewayPaymentForm').classList.remove('hidden');
}
</script>
@endpush
@endsection

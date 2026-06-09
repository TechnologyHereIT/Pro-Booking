@extends('layouts.staff')

@section('title', 'المالية الشخصية')
@section('content')

{{-- رصيد المحفظة --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500 mb-1">الرصيد الحالي</p>
        <p class="text-3xl font-bold text-green-600">{{ number_format($wallet->balance, 0) }} <span class="text-sm">ر.س</span></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500 mb-1">الرصيد المعلق</p>
        <p class="text-3xl font-bold text-amber-600">{{ number_format($wallet->pending_balance, 0) }} <span class="text-sm">ر.س</span></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <p class="text-sm text-gray-500 mb-1">إجمالي المعاملات</p>
        <p class="text-3xl font-bold text-primary">{{ $transactions->count() }}</p>
    </div>
</div>

{{-- المعاملات --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="p-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-800">سجل المعاملات</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-right px-6 py-3 font-medium text-gray-500">الوصف</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">النوع</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">المبلغ</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">الرصيد</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">التاريخ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transactions as $t)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $t->description }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $t->type == 'credit' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            {{ $t->type == 'credit' ? 'ايراد' : 'مصروف' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-bold {{ $t->type == 'credit' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $t->type == 'credit' ? '+' : '-' }}{{ number_format($t->amount, 0) }} ر.س
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ number_format($t->balance_after, 0) }} ر.س</td>
                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $t->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa fa-wallet text-4xl mb-3 block"></i>
                        <p>لا توجد معاملات بعد</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- المعلومات البنكية --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fa fa-university text-primary"></i> المعلومات البنكية
    </h3>
    <form method="POST" action="{{ route('dashboard.my-finance.bank-details') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">اسم الحساب</label>
                <input type="text" name="bank_account_name" value="{{ auth()->user()->bank_account_name }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">اسم البنك</label>
                <input type="text" name="bank_name" value="{{ auth()->user()->bank_name }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">رقم الحساب</label>
                <input type="text" name="bank_account_number" value="{{ auth()->user()->bank_account_number }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">رقم الآيبان (IBAN)</label>
                <input type="text" name="iban" value="{{ auth()->user()->iban }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition" placeholder="SA...">
            </div>
        </div>
        <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-6 py-2.5 rounded-xl text-sm font-medium transition">
            <i class="fa fa-save ml-1"></i> حفظ المعلومات البنكية
        </button>
    </form>
</div>
@endsection
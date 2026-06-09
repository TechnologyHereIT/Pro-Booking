@extends('layouts.admin')

@section('title', __('finance_payments_page'))
@section('header-title', __('finance_payments_page'))

@section('content')
{{-- __('financial_statistics') --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('total_revenue') }}</p>
                <p class="text-2xl font-bold text-green-600">{{ number_format($totalIncome, 0) }} <span class="text-sm">ر.س</span></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center">
                <i class="fa fa-arrow-up text-green-500"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('total_expenses') }}</p>
                <p class="text-2xl font-bold text-red-600">{{ number_format($totalExpense, 0) }} <span class="text-sm">ر.س</span></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center">
                <i class="fa fa-arrow-down text-red-500"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('net_profit') }}</p>
                <p class="text-2xl font-bold {{ $netProfit >= 0 ? 'text-primary' : 'text-red-600' }}">{{ number_format($netProfit, 0) }} <span class="text-sm">ر.س</span></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-primary/10 flex items-center justify-center">
                <i class="fa fa-balance-scale text-primary"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('pending_transactions') }}</p>
                <p class="text-2xl font-bold text-amber-600">{{ $pendingTransactions }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
                <i class="fa fa-hourglass-half text-amber-500"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- __('transactions_table') --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">{{ __('latest_transactions') }}</h3>
            <button onclick="document.getElementById('addTransactionModal').classList.remove('hidden')" class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-xs font-medium transition">
                <i class="fa fa-plus ml-1"></i> {{ __('add_transaction') }}
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-right px-4 py-2 font-medium text-gray-500">{{ __('description') }}</th>
                        <th class="text-right px-4 py-2 font-medium text-gray-500">{{ __('type') }}</th>
                        <th class="text-right px-4 py-2 font-medium text-gray-500">{{ __('amount_sar') }}</th>
                        <th class="text-right px-4 py-2 font-medium text-gray-500">{{ __('start_date') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $t)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $t->description }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $t->type == 'income' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                {{ $t->type == 'income' ? __('income_type') : __('expense_type') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-bold {{ $t->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $t->type == 'income' ? '+' : '-' }}{{ number_format($t->amount, 0) }} ر.س
                        </td>
                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $t->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">{{ __('no_transactions_found') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- __('staff_salaries') --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">{{ __('this_month_salaries') }}</h3>
        </div>
        <div class="p-4 space-y-3">
            @forelse($activeStaff as $s)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs font-bold">
                        {{ substr($s->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium">{{ $s->name }}</p>
                        <p class="text-xs text-gray-400">{{ $s->worked_hours }} {{ __('hour_abbr') }}</p>
                    </div>
                </div>
                <span class="font-bold text-sm">{{ number_format($s->total_salary, 0) }} ر.س</span>
            </div>
            @empty
            <div class="text-center py-6 text-gray-400 text-sm">{{ __('no_active_staff') }}</div>
            @endforelse
        </div>
    </div>
</div>

{{-- __('add_transaction_modal') --}}
<div id="addTransactionModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold">{{ __('add_financial_transaction') }}</h3>
            <button onclick="document.getElementById('addTransactionModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fa fa-times"></i></button>
        </div>
        <form method="POST" action="{{ route('dashboard.finance.transaction.store') }}" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('title') }}</label>
                <input type="text" name="title" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('type') }}</label>
                    <select name="type" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">
                        <option value="income">{{ __('income_type') }}</option>
                        <option value="expense">{{ __('expense_type') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('amount_sar') }}</label>
                    <input type="number" name="amount" required min="1" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('start_date') }}</label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('description') }}</label>
                    <input type="text" name="description" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" placeholder="{{ __('optional') }}">
                </div>
            </div>
            <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
                <button type="button" onclick="document.getElementById('addTransactionModal').classList.add('hidden')" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium">{{ __('cancel') }}</button>
                <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-xl text-sm font-medium transition">{{ __('save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
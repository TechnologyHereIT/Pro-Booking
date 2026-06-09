@extends('layouts.company')

@section('title', __('wallet_page') . ' - Pro Booking')
@section('header-title', __('wallet_page'))
@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Page Header --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('wallet_page') }}</h1>
                <p class="text-gray-600 mt-1">{{ __('manage_balance_transactions') }}</p>
            </div>
            <button onclick="showAddFundsModal()" class="bg-primary hover:bg-primary/90 text-white px-6 py-3 rounded-xl font-medium transition flex items-center gap-2">
                <i class="fa fa-plus"></i>
                {{ __('add_balance_btn') }}
            </button>
        </div>

        {{-- Wallet Balance Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">{{ __('current_balance') }}</p>
                        <p class="text-3xl font-bold text-green-600">{{ number_format($wallet->balance, 2) }} <span class="text-sm">ر.س</span></p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fa fa-wallet text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">{{ __('pending_balance') }}</p>
                        <p class="text-3xl font-bold text-amber-600">{{ number_format($wallet->pending_balance, 2) }} <span class="text-sm">ر.س</span></p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                        <i class="fa fa-clock text-2xl text-amber-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">{{ __('total_transactions_count') }}</p>
                        <p class="text-3xl font-bold text-primary">{{ $transactions->count() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center">
                        <i class="fa fa-exchange text-2xl text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Transactions Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">{{ __('transactions_log') }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('description') }}</th>
                            <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('type') }}</th>
                            <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('amount_sar') }}</th>
                            <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('balance_after') }}</th>
                            <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('start_date') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($transactions as $t)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">{{ $t->description }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $t->type == 'credit' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                    {{ $t->type == 'credit' ? __('add_type') : __('deduct_type') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold {{ $t->type == 'credit' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $t->type == 'credit' ? '+' : '-' }}{{ number_format($t->amount, 2) }} ر.س
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ number_format($t->balance_after, 2) }} ر.س</td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ $t->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                <i class="fa fa-wallet text-4xl mb-3 block"></i>
                                <p>{{ __('no_transactions_yet') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Add Funds Modal --}}
<div id="addFundsModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gradient-to-r from-indigo-500 to-purple-600">
            <h3 class="text-lg font-bold text-white">{{ __('add_balance_btn') }}</h3>
            <button onclick="hideAddFundsModal()" class="text-white/80 hover:text-white">
                <i class="fa fa-times text-xl"></i>
            </button>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('dashboard.company.wallet.add') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('amount_sar') }}</label>
                    <input type="number" name="amount" step="0.01" min="10" required 
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
                           placeholder="{{ __('enter_amount') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('payment_method') }}</label>
                    <select name="payment_method" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <option value="moyasar">{{ __('payment_gateway_moyasar') }}</option>
                        <option value="bank_transfer">{{ __('bank_transfer') }}</option>
                    </select>
                </div>
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-start gap-3">
                    <i class="fa fa-info-circle text-yellow-600 mt-0.5"></i>
                    <p class="text-sm text-yellow-800">
                        {{ __('redirect_payment_gateway') }}
                    </p>
                </div>
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl font-bold text-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                    <i class="fa fa-lock"></i>
                    {{ __('complete_payment') }}
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showAddFundsModal() {
    document.getElementById('addFundsModal').classList.remove('hidden');
    document.getElementById('addFundsModal').classList.add('flex');
}

function hideAddFundsModal() {
    document.getElementById('addFundsModal').classList.add('hidden');
    document.getElementById('addFundsModal').classList.remove('flex');
}
</script>
@endpush
@endsection

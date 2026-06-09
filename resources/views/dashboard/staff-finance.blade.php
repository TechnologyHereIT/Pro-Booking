@extends('layouts.staff')

@section('title', __('finance_payments_page') . ' - Pro Booking')
@section('header-title', __('finance_payments_page'))

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Page Header --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ __('finance_payments_page') }}</h1>
                <p class="text-gray-600 mt-1">{{ __('track_financial_performance') }}</p>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            {{-- Total Bookings --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-blue-100 text-blue-600">
                        <i class="fa fa-calendar-check-o text-2xl"></i>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-gray-500">{{ __('completed_bookings_count') }}</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalBookings }}</p>
                    </div>
                </div>
            </div>

            {{-- Total Income --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-green-100 text-green-600">
                        <i class="fa fa-arrow-up text-2xl"></i>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-gray-500">{{ __('total_revenue') }}</p>
                        <p class="text-2xl font-bold text-green-600">{{ number_format($totalIncome, 0) }} ر.س</p>
                    </div>
                </div>
            </div>

            {{-- Total Expense --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-red-100 text-red-600">
                        <i class="fa fa-arrow-down text-2xl"></i>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-gray-500">{{ __('total_expenses') }}</p>
                        <p class="text-2xl font-bold text-red-600">{{ number_format($totalExpense, 0) }} ر.س</p>
                    </div>
                </div>
            </div>

            {{-- Net Balance / Monthly Earnings --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-xl bg-purple-100 text-purple-600">
                        <i class="fa fa-bolt text-2xl"></i>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-gray-500">{{ __('monthly_earnings') }}</p>
                        <p class="text-2xl font-bold text-purple-600">{{ number_format($monthlyEarnings, 0) }} ر.س</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            {{-- Recent Bookings --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900">{{ __('latest_bookings') }}</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($recentBookings as $booking)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div>
                            <p class="font-medium text-gray-900">{{ $booking->office->name ?? __('office_not_specified') }}</p>
                            <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($booking->start_at)->translatedFormat('d M Y H:i') }}</p>
                        </div>
                        <span class="text-blue-600 font-bold">{{ $booking->duration_hours }} {{ __('hour_abbr') }}</span>
                    </div>
                    @endforeach
                    @if($recentBookings->isEmpty())
                    <div class="px-6 py-8 text-center text-gray-400">
                        <i class="fa fa-calendar-times-o text-3xl mb-2"></i>
                        <p>{{ __('no_bookings_found') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Recent Transactions --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900">{{ __('latest_transactions') }}</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($recentTransactions as $transaction)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                        <div>
                            <p class="font-medium text-gray-900">{{ $transaction->description }}</p>
                            <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($transaction->created_at)->translatedFormat('d M Y') }}</p>
                        </div>
                        <span class="font-bold {{ $transaction->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $transaction->type == 'income' ? '+' : '-' }} {{ number_format($transaction->amount, 0) }} ر.س
                        </span>
                    </div>
                    @endforeach
                    @if($recentTransactions->isEmpty())
                    <div class="px-6 py-8 text-center text-gray-400">
                        <i class="fa fa-money text-3xl mb-2"></i>
                        <p>{{ __('no_transactions_found') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Hours & Earnings This Month --}}
        <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">{{ __('monthly_performance') }}</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-blue-50 rounded-xl p-4 text-center">
                        <p class="text-sm text-gray-500">{{ __('working_hours') }}</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $workedHours }}</p>
                        <p class="text-sm text-gray-400">{{ __('hour_abbr') }}</p>
                    </div>
                    <div class="bg-green-50 rounded-xl p-4 text-center">
                        <p class="text-sm text-gray-500">{{ __('month_earnings') }}</p>
                        <p class="text-3xl font-bold text-green-600">{{ number_format($monthlyEarnings, 0) }} ر.س</p>
                    </div>
                    <div class="bg-emerald-50 rounded-xl p-4 text-center">
                        <p class="text-sm text-gray-500">{{ __('total_salaries_received') }}</p>
                        <p class="text-3xl font-bold text-emerald-600">{{ number_format($paidSalaries, 0) }} ر.س</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Transactions Detail --}}
        <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">{{ __('latest_transactions_detail') }}</h2>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($recentTransactions as $transaction)
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                    <div>
                        <p class="font-medium text-gray-900">{{ $transaction->description }}</p>
                        <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($transaction->created_at)->translatedFormat('d M Y H:i') }}</p>
                    </div>
                    <span class="font-bold {{ $transaction->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $transaction->type == 'income' ? '+' : '-' }} {{ number_format($transaction->amount, 0) }} ر.س
                    </span>
                </div>
                @endforeach
                @if($recentTransactions->isEmpty())
                <div class="px-6 py-8 text-center text-gray-400">
                    <i class="fa fa-money text-3xl mb-2"></i>
                    <p>{{ __('no_transactions_found') }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
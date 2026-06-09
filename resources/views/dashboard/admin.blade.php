@extends('layouts.admin')

@section('title', __('admin_dashboard') . ' - ' . __('app_name'))
@section('header-title', __('admin_dashboard'))

@section('content')
{{-- الإحصائيات --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('total_users') }}</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['total_users'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fa fa-users text-xl text-blue-500"></i>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-sm">
            <span class="text-amber-500"><i class="fa fa-clock-o"></i> {{ $stats['pending_users'] }} {{ __('pending_users') }}</span>
        </div>
    </div>

    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('total_bookings') }}</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['bookings'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center">
                <i class="fa fa-calendar text-xl text-green-500"></i>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-sm">
            <span class="text-green-500"><i class="fa fa-building"></i> {{ $stats['offices'] }} {{ __('offices') }}</span>
        </div>
    </div>

    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('total_income') }}</p>
                <p class="text-3xl font-bold text-green-600">{{ number_format($stats['total_income'], 0) }} <span class="text-sm">{{ __('sar') }}</span></p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">
                <i class="fa fa-money text-xl text-emerald-500"></i>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-sm">
            <span class="text-gray-500"><i class="fa fa-file-text-o"></i> {{ $stats['active_contracts'] }} {{ __('active_contracts') }}</span>
        </div>
    </div>

    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">{{ __('pending_transactions') }}</p>
                <p class="text-3xl font-bold text-amber-600">{{ $stats['pending_transactions'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">
                <i class="fa fa-hourglass-half text-xl text-amber-500"></i>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-sm">
            <span class="text-red-500"><i class="fa fa-exclamation-triangle"></i> {{ __('needs_review') }}</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- الرسم البياني --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4"><i class="fa fa-chart-bar ml-2 text-primary"></i> {{ __('revenue_expense_6months') }}</h3>
        <div class="relative h-64">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    {{-- المستخدمين المعلقين --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4"><i class="fa fa-user-plus ml-2 text-primary"></i> {{ __('registration_requests') }}</h3>
        @if($pendingUsers->count() > 0)
            <div class="space-y-3">
                @foreach($pendingUsers as $user)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary text-sm font-bold">
                            {{ substr($user->name, 0, 2) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium">{{ $user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $user->email }}</p>
                        </div>
                    </div>
                    <a href="{{ route('dashboard.users.review', $user->id) }}" class="text-primary hover:text-primary-light text-sm">
                        <i class="fa fa-eye"></i>
                    </a>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-400">
                <i class="fa fa-check-circle text-3xl mb-2"></i>
                <p class="text-sm">{{ __('no_pending_requests') }}</p>
            </div>
        @endif
    </div>
</div>

{{-- الرسوم البيانية الإضافية --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    {{-- حجوزات حسب الحالة --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4"><i class="fa fa-pie-chart ml-2 text-primary"></i> {{ __('bookings_by_status') }}</h3>
        <div class="relative h-64">
            <canvas id="bookingsChart"></canvas>
        </div>
    </div>

    {{-- المستخدمين حسب الدور --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4"><i class="fa fa-users ml-2 text-primary"></i> {{ __('users_by_role') }}</h3>
        <div class="relative h-64">
            <canvas id="usersChart"></canvas>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    {{-- أكثر المكاتب حجزاً --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4"><i class="fa fa-building ml-2 text-primary"></i> {{ __('most_booked_offices') }}</h3>
        <div class="relative h-64">
            <canvas id="officesChart"></canvas>
        </div>
    </div>

    {{-- الخدمات الأكثر استخداماً --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-800 mb-4"><i class="fa fa-cogs ml-2 text-primary"></i> {{ __('most_used_services') }}</h3>
        <div class="relative h-64">
            <canvas id="servicesChart"></canvas>
        </div>
    </div>
</div>

{{-- آخر الأحداث --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    {{-- آخر المستخدمين --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-800"><i class="fa fa-users ml-2 text-primary"></i> {{ __('latest_users') }}</h3>
            <a href="{{ route('dashboard.users') }}" class="text-primary text-sm hover:underline">{{ __('view_all') }}</a>
        </div>
        <div class="space-y-3">
            @foreach($latestUsers as $user)
            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-purple-500 flex items-center justify-center text-white text-xs font-bold">
                        {{ substr($user->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium">{{ $user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-medium
                    {{ $user->role == 'admin' ? 'bg-red-100 text-red-600' : ($user->role == 'company' ? 'bg-blue-100 text-blue-600' : 'bg-green-100 text-green-600') }}">
                    {{ $user->role == 'admin' ? __('admin') : ($user->role == 'company' ? __('company') : __('staff')) }}
                </span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- آخر الحجوزات --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-800"><i class="fa fa-calendar ml-2 text-primary"></i> {{ __('latest_bookings') }}</h3>
            <a href="{{ route('dashboard.bookings') }}" class="text-primary text-sm hover:underline">{{ __('view_all') }}</a>
        </div>
        <div class="space-y-3">
            @foreach($latestBookings as $booking)
            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center">
                        <i class="fa fa-calendar-check-o text-primary text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium">{{ __('booking_single') }} #{{ $booking->id }}</p>
                        <p class="text-xs text-gray-400">{{ $booking->user->name ?? __('unknown') }}</p>
                    </div>
                </div>
                <div class="text-left">
                    <p class="text-sm font-bold text-primary">{{ number_format($booking->total_price, 0) }} {{ __('sar') }}</p>
                    <span class="px-2 py-0.5 rounded-full text-xs
                        {{ $booking->status == 'completed' ? 'bg-green-100 text-green-600' : ($booking->status == 'confirmed' ? 'bg-blue-100 text-blue-600' : ($booking->status == 'cancelled' ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-600')) }}">
                        {{ $booking->status == 'completed' ? __('completed') : ($booking->status == 'confirmed' ? __('confirmed') : ($booking->status == 'cancelled' ? __('cancelled') : __('pending'))) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Pass chart data from server to JavaScript
    window.chartData = {
        revenue: {
            labels: {!! json_encode($chartData['labels']) !!},
            income: {!! json_encode($chartData['income']) !!},
            expense: {!! json_encode($chartData['expense']) !!}
        },
        bookings: [
            {{ \App\Models\Booking::where('status', 'pending')->count() }},
            {{ \App\Models\Booking::where('status', 'confirmed')->count() }},
            {{ \App\Models\Booking::where('status', 'completed')->count() }},
            {{ \App\Models\Booking::where('status', 'cancelled')->count() }}
        ],
        users: [
            {{ \App\Models\User::where('role', 'company')->count() }},
            {{ \App\Models\User::where('role', 'staff')->count() }},
            {{ \App\Models\User::where('role', 'admin')->count() }}
        ],
        offices: {
            labels: {!! json_encode($topOffices['labels']) !!},
            values: {!! json_encode($topOffices['values']) !!}
        },
        services: {
            labels: {!! json_encode($topServices['labels']) !!},
            values: {!! json_encode($topServices['values']) !!}
        }
    };
    
    console.log('Chart data loaded:', window.chartData);

    // Initialize charts immediately after data is loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing charts...');
        
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx && window.chartData.revenue) {
            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: window.chartData.revenue.labels,
                    datasets: [
                        {
                            label: '{{ __('income_label') }}',
                            data: window.chartData.revenue.income,
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: '{{ __('expense_label') }}',
                            data: window.chartData.revenue.expense,
                            borderColor: '#EF4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            rtl: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString() + ' {{ __('currency_suffix') }}';
                                }
                            }
                        }
                    }
                }
            });
            console.log('Revenue chart initialized');
        }

        // Bookings Chart
        const bookingsCtx = document.getElementById('bookingsChart');
        if (bookingsCtx && window.chartData.bookings) {
            new Chart(bookingsCtx, {
                type: 'doughnut',
                data: {
                    labels: ['{{ __('pending_status_chart') }}', '{{ __('confirmed_status_chart') }}', '{{ __('completed_status_chart') }}', '{{ __('cancelled_status_chart') }}'],
                    datasets: [{
                        data: window.chartData.bookings,
                        backgroundColor: ['#F59E0B', '#3B82F6', '#10B981', '#EF4444'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            rtl: true
                        }
                    }
                }
            });
            console.log('Bookings chart initialized');
        }

        // Users Chart
        const usersCtx = document.getElementById('usersChart');
        if (usersCtx && window.chartData.users) {
            new Chart(usersCtx, {
                type: 'bar',
                data: {
                    labels: ['{{ __('companies_label') }}', '{{ __('staff_label_chart') }}', '{{ __('admins_label') }}'],
                    datasets: [{
                        label: '{{ __('number_of_users_label') }}',
                        data: window.chartData.users,
                        backgroundColor: ['#3B82F6', '#10B981', '#8B5CF6'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
            console.log('Users chart initialized');
        }

        // Offices Chart
        const officesCtx = document.getElementById('officesChart');
        if (officesCtx && window.chartData.offices) {
            new Chart(officesCtx, {
                type: 'bar',
                data: {
                    labels: window.chartData.offices.labels,
                    datasets: [{
                        label: '{{ __('number_of_bookings_label') }}',
                        data: window.chartData.offices.values,
                        backgroundColor: '#6366F1',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    }
                }
            });
            console.log('Offices chart initialized');
        }

        // Services Chart
        const servicesCtx = document.getElementById('servicesChart');
        if (servicesCtx && window.chartData.services) {
            new Chart(servicesCtx, {
                type: 'polarArea',
                data: {
                    labels: window.chartData.services.labels,
                    datasets: [{
                        data: window.chartData.services.values,
                        backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            rtl: true
                        }
                    }
                }
            });
            console.log('Services chart initialized');
        }
    });
</script>
@endpush
@endsection
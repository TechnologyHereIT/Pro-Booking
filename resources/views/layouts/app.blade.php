<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', trans('app_name') . ' | ' . trans('smart_booking_system'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6366F1',
                        secondary: '#8B5CF6',
                        accent: '#EC4899',
                        dark: '#1E1B4B',
                        light: '#F8FAFC',
                        success: '#10B981',
                        warning: '#F59E0B',
                        danger: '#EF4444'
                    },
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .content-auto {
            content-visibility: auto;
        }
        .bg-gradient {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 50%, #EC4899 100%) !important;
        }
        .text-gradient {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            background-clip: text !important;
        }
        .card-hover {
            transition: all 400ms ease;
        }
        .card-hover:hover {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transform: translateY(-8px) scale(1.02);
        }
        .glass-dark {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .shadow-glow {
            box-shadow: 0 0 60px rgba(99, 102, 241, 0.3);
        }
        .btn-primary {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 50%, #EC4899 100%);
            color: white;
            font-weight: 700;
            padding: 12px 32px;
            border-radius: 16px;
            transition: all 300ms ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-primary:hover {
            box-shadow: 0 0 60px rgba(99, 102, 241, 0.3);
            transform: translateY(-4px);
        }
    </style>
    <script>
        function toggleProfileMenu() {
            document.getElementById('profileMenu').classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            if(!event.target.closest('.profile-dropdown')) {
                document.getElementById('profileMenu').classList.add('hidden');
            }
        });
    </script>
</head>
<body class="bg-gradient-to-br from-slate-50 via-indigo-50 to-purple-50 min-h-screen font-sans">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <i class="fa fa-building-o text-primary text-2xl {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        <span class="text-xl font-bold text-primary">{{ \App\Models\Setting::get('app_name', 'Pro Booking') }}</span>
                    </a>
                </div>
                <div class="flex items-center space-x-8 rtl:space-x-reverse">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary transition">{{ trans('home') }}</a>
                    <a href="{{ route('booking') }}" class="text-gray-700 hover:text-primary transition">{{ trans('book_now') }}</a>
                    
                    {{-- تبديل اللغة --}}
                    <div class="flex items-center gap-2">
                        <a href="{{ route('lang.switch', 'ar') }}" class="text-sm px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 transition {{ app()->getLocale() == 'ar' ? 'ring-2 ring-primary' : '' }}">
                            العربية
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}" class="text-sm px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 transition {{ app()->getLocale() == 'en' ? 'ring-2 ring-primary' : '' }}">
                            English
                        </a>
                    </div>
                    
                    @auth

                        @if(auth()->user()->isAdmin())
                            <span class="bg-red-500 text-white px-3 py-1 rounded-full font-bold text-xs">
                                <i class="fa fa-user-secret {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i> {{ trans('system_admin') }}
                            </span>
                        @elseif(auth()->user()->isCompany())
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full font-bold text-xs">
                                <i class="fa fa-building {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i> {{ trans('company') }}
                            </span>
                        @elseif(auth()->user()->isStaff())
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full font-bold text-xs">
                                <i class="fa fa-user {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i> {{ trans('staff') }}
                            </span>
                        @endif

                        <div class="relative profile-dropdown flex items-center gap-4">
                            @auth
                            {{-- زر الإشعارات --}}
                            @php $unreadNotif = \App\Models\Notification::getUnreadCount(auth()->id()); @endphp
                            <a href="{{ route('notifications.index') }}" class="relative text-gray-500 hover:text-gray-700 transition-colors">
                                <i class="fa fa-bell text-lg"></i>
                                @if($unreadNotif > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center px-1">{{ $unreadNotif > 9 ? '9+' : $unreadNotif }}</span>
                                @endif
                            </a>
                            @endauth

                            <button class="flex items-center gap-3" onclick="toggleProfileMenu()">
                                <div class="w-9 h-9 bg-gradient rounded-full flex items-center justify-center text-white font-bold">
                                    {{ substr(auth()->user()->name, 0, 2) }}
                                </div>
                                <span class="font-medium">{{ auth()->user()->name }}</span>
                                <i class="fa fa-angle-down text-gray-500"></i>
                            </button>
                            
                            <div id="profileMenu" class="hidden absolute {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} top-12 bg-white rounded-2xl shadow-2xl w-72 py-4 z-50">
                                
                                @if(auth()->user()->isAdmin())
                                    <div class="px-6 py-3 border-b border-gray-100">
                                        <p class="text-sm text-gray-500">{{ trans('system_management') }}</p>
                                    </div>
                                    <a href="{{ route('dashboard.index') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-home {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('main_dashboard') }}
                                    </a>
                                    <a href="{{ route('dashboard.users') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-users {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('manage_users') }}
                                    </a>
                                    <a href="{{ route('dashboard.offices') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-building {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('manage_offices') }}
                                    </a>
                                    <a href="{{ route('dashboard.staff') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-user-circle {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('manage_staff') }}
                                    </a>
                                    <a href="{{ route('dashboard.bookings') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-calendar {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('manage_bookings') }}
                                    </a>
                                    <a href="{{ route('dashboard.contracts') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-file-text-o {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('electronic_contracts') }}
                                    </a>
                                    <a href="{{ route('dashboard.finance') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-money {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('finance_payments') }}
                                    </a>
                                    <a href="{{ route('dashboard.settings') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-cog {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('system_settings') }}
                                    </a>
                                @elseif(auth()->user()->isCompany())
                                    <div class="px-6 py-3 border-b border-gray-100">
                                        <p class="text-sm text-gray-500">{{ trans('company_account') }}</p>
                                    </div>
                                    <a href="{{ route('dashboard.index') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-home {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('dashboard') }}
                                    </a>
                                    <a href="{{ route('booking') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-plus {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('new_booking') }}
                                    </a>
                                    <a href="{{ route('dashboard.bookings') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-history {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('booking_history') }}
                                    </a>
                                    <a href="{{ route('dashboard.company.finance') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-money {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('finance') }}
                                    </a>
                                    <a href="{{ route('dashboard.my-finance') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-wallet {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-emerald-500"></i> {{ trans('my_wallet') }}
                                    </a>
                                    <a href="{{ route('dashboard.company.settings') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-cog {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('account_settings') }}
                                    </a>
                                @elseif(auth()->user()->isStaff())
                                    <div class="px-6 py-3 border-b border-gray-100">
                                        <p class="text-sm text-gray-500">{{ trans('staff_dashboard') }}</p>
                                    </div>
                                    <a href="{{ route('dashboard.index') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-home {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('dashboard') }}
                                    </a>
                                    <a href="{{ route('dashboard.staff.tasks') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                        <i class="fa fa-tasks {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('my_tasks') }}
                                    </a>
                                     <a href="{{ route('dashboard.staff.schedule') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                         <i class="fa fa-calendar {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('schedule') }}
                                     </a>
                                     <a href="{{ route('dashboard.staff.finance') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                         <i class="fa fa-money {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('finance') }}
                                     </a>
                                     <a href="{{ route('dashboard.my-finance') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                         <i class="fa fa-wallet {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-emerald-500"></i> 💳 {{ trans('my_wallet') }}
                                     </a>
                                     <a href="{{ route('dashboard.staff.settings') }}" class="block px-6 py-3 hover:bg-gray-50 transition">
                                         <i class="fa fa-cog {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ trans('account_settings') }}
                                     </a>
                                @endif

                                <div class="border-t border-gray-100 mt-4 pt-4">
                                    <form method="POST" action="{{ route('logout') }}" class="block w-full">
                                        @csrf
                                        <button type="submit" class="block w-full {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} px-6 py-3 hover:bg-red-50 text-red-500 transition">
                                            <i class="fa fa-sign-out {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}"></i> {{ trans('logout') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-primary border border-primary rounded-lg hover:bg-primary hover:text-white transition">{{ trans('login') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-secondary text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center">
                <h3 class="text-xl font-bold mb-4">{{ \App\Models\Setting::get('app_name', 'Pro Booking') }}</h3>
                <p class="text-gray-200">{{ trans('office_staff_booking_system') }}</p>
                <p class="text-gray-200 mt-8">© {{ date('Y') }} {{ trans('all_rights_reserved') }} - {{ \App\Models\Setting::get('app_name', 'Pro Booking') }}</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

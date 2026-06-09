@php
    // ضمان تفعيل اللغة المختارة من الجلسة
    app()->setLocale(session('locale', app()->getLocale()));

    $themeMode = \App\Models\Setting::get('theme_mode', 'light');
    $primaryColor = \App\Models\Setting::get('primary_color', 'indigo');
    $sidebarStyle = \App\Models\Setting::get('sidebar_style', 'solid');
    $fontSize = \App\Models\Setting::get('font_size', 'normal');
    $borderRadius = \App\Models\Setting::get('border_radius', 'rounded');
    
    $colorMap = [
        'indigo' => '#6366f1', 'blue' => '#3b82f6', 'purple' => '#8b5cf6',
        'pink' => '#ec4899', 'red' => '#ef4444', 'orange' => '#f97316',
        'green' => '#22c55e', 'teal' => '#14b8a6', 'cyan' => '#06b6d4', 'slate' => '#475569',
    ];
    $primary = $colorMap[$primaryColor] ?? '#6366f1';
    
    $isDark = $themeMode === 'dark';
    $bodyBg = $isDark ? 'bg-gray-900' : 'bg-gray-100';
    $sidebarBg = $isDark ? 'bg-gray-800' : ($sidebarStyle === 'glass' ? 'bg-slate-800/90 backdrop-blur-xl' : 'bg-slate-900');
    $cardBg = $isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-100';
    $textMain = $isDark ? 'text-white' : 'text-gray-800';
    $textSub = $isDark ? 'text-gray-300' : 'text-gray-500';
    $textMuted = $isDark ? 'text-gray-400' : 'text-gray-500';
    $headerBg = $isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-100';
    
    $fontClass = $fontSize === 'small' ? 'text-sm' : ($fontSize === 'large' ? 'text-base' : '');
    $radiusClass = $borderRadius === 'none' ? '' : ($borderRadius === 'sharp' ? '' : 'rounded-xl');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" class="{{ $isDark ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم - Pro Booking')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ $primary }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '{{ $primary }}',
                        'primary-light': '{{ $primary }}CC',
                    },
                    fontFamily: { sans: ['Cairo', 'sans-serif'] },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Cairo', sans-serif; font-size: {{ $fontSize === 'small' ? '13px' : ($fontSize === 'large' ? '16px' : '14px') }}; }
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover { background: {{ $isDark ? '#374151' : '#1e293b' }}20; }
        .sidebar-link.active { background: {{ $primary }}; color: white; }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-2px); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: {{ $isDark ? '#4B5563' : '#D1D5DB' }}; border-radius: 3px; }
    </style>
</head>
<body class="{{ $bodyBg }} {{ $fontClass }} min-h-screen">
    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} top-0 h-full w-64 {{ $sidebarBg }} text-white z-50 transition-all duration-300 flex flex-col">
        <div class="p-5 border-b border-white/10">
            <a href="{{ route('dashboard.index') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: {{ $primary }}">
                    <i class="fa fa-building-o text-white text-lg"></i>
                </div>
                <div>
                    <span class="font-bold text-lg block leading-tight">{{ \App\Models\Setting::get('app_name', 'Pro Booking') }}</span>
                    <span class="text-xs text-gray-400">{{ __('Dashboard') }}</span>
                </div>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-3 px-3">{{ __('Main') }}</p>
            <a href="{{ route('dashboard.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                <i class="fa fa-home w-5 text-center"></i><span>{{ __('Dashboard') }}</span>
            </a>
            <a href="{{ route('dashboard.calendar') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.calendar') ? 'active' : '' }}">
                <i class="fa fa-calendar-o w-5 text-center"></i><span>{{ __('General Calendar') }}</span>
            </a>

            <div class="mt-4 px-3 flex gap-2">
                <a href="{{ route('lang.switch', 'ar') }}" class="text-[10px] px-2 py-1 rounded bg-white/10 hover:bg-white/20">AR</a>
                <a href="{{ route('lang.switch', 'en') }}" class="text-[10px] px-2 py-1 rounded bg-white/10 hover:bg-white/20">EN</a>
            </div>

            <p class="text-xs text-gray-500 uppercase tracking-wider mb-3 mt-6 px-3">{{ __('Bookings') }}</p>
            <a href="{{ route('dashboard.bookings') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.bookings') ? 'active' : '' }}">
                <i class="fa fa-calendar w-5 text-center"></i><span>{{ __('Bookings') }}</span>
            </a>

            <p class="text-xs text-gray-500 uppercase tracking-wider mb-3 mt-6 px-3">{{ __('Offices') }}</p>
            <a href="{{ route('dashboard.offices') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.offices*') ? 'active' : '' }}">
                <i class="fa fa-building w-5 text-center"></i><span>{{ __('Offices') }}</span>
            </a>

            <p class="text-xs text-gray-500 uppercase tracking-wider mb-3 mt-6 px-3">{{ __('Users') }}</p>
            <a href="{{ route('dashboard.users') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.users*') ? 'active' : '' }}">
                <i class="fa fa-users w-5 text-center"></i><span>{{ __('Users') }}</span>
            </a>
            <a href="{{ route('dashboard.staff') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.staff') ? 'active' : '' }}">
                <i class="fa fa-user-circle w-5 text-center"></i><span>{{ __('Staff') }}</span>
            </a>

            <p class="text-xs text-gray-500 uppercase tracking-wider mb-3 mt-6 px-3">{{ __('Contracts') }} / {{ __('Finance') }}</p>
            <a href="{{ route('dashboard.contracts') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.contracts*') ? 'active' : '' }}">
                <i class="fa fa-file-text-o w-5 text-center"></i><span>{{ __('Contracts') }}</span>
            </a>
            <a href="{{ route('dashboard.finance') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.finance') ? 'active' : '' }}">
                <i class="fa fa-money w-5 text-center"></i><span>{{ __('Finance') }}</span>
            </a>

            <p class="text-xs text-gray-500 uppercase tracking-wider mb-3 mt-6 px-3">{{ __('System') }}</p>
            <a href="{{ route('dashboard.services') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.services*') ? 'active' : '' }}">
                <i class="fa fa-cogs w-5 text-center"></i><span>{{ __('Services') }}</span>
            </a>
            <a href="{{ route('dashboard.settings') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 {{ request()->routeIs('dashboard.settings') ? 'active' : '' }}">
                <i class="fa fa-cog w-5 text-center"></i><span>{{ __('Settings') }}</span>
            </a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold cursor-pointer" style="background: {{ $primary }}" onclick="toggleAdminProfileMenu()">
                    {{ substr(auth()->user()->name, 0, 2) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400">مدير النظام</p>
                </div>
                <button onclick="toggleAdminProfileMenu()" class="text-gray-400 hover:text-white transition">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
            </div>

            {{-- قائمة البروفايل المنسدلة --}}
            <div id="adminProfileMenu" class="hidden absolute bottom-16 {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} w-72 bg-white rounded-2xl shadow-2xl py-4 z-50">
                <div class="px-6 py-3 border-b border-gray-100">
                    <p class="text-sm text-gray-500">{{ __('Profile') }}</p>
                </div>
                
                {{-- معلومات المستخدم --}}
                <div class="px-6 py-3 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold" style="background: {{ $primary }}">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <div class="border-t border-gray-100 mt-2 pt-2">
                    <a href="{{ route('dashboard.settings') }}" class="block px-6 py-3 hover:bg-gray-50 transition text-gray-700">
                        <i class="fa fa-cog {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ __('Settings') }}
                    </a>
                    <a href="{{ route('notifications.index') }}" class="block px-6 py-3 hover:bg-gray-50 transition text-gray-700">
                        <i class="fa fa-bell {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ __('Notifications') }}
                    </a>
                    <a href="{{ route('dashboard.finance') }}" class="block px-6 py-3 hover:bg-gray-50 transition text-gray-700">
                        <i class="fa fa-money {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }} text-gray-400"></i> {{ __('Finance') }}
                    </a>
                </div>

                {{-- تبديل اللغة --}}
                <div class="border-t border-gray-100 mt-2 pt-2">
                    <p class="px-6 py-2 text-xs text-gray-500 uppercase tracking-wider">{{ __('Language') }}</p>
                    <div class="px-6 py-2 flex gap-2">
                        <a href="{{ route('lang.switch', 'ar') }}" class="flex-1 text-center py-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition text-sm {{ app()->getLocale() == 'ar' ? 'ring-2 ring-primary' : '' }}">
                            🇸🇦 العربية
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}" class="flex-1 text-center py-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition text-sm {{ app()->getLocale() == 'en' ? 'ring-2 ring-primary' : '' }}">
                            🇬🇧 English
                        </a>
                    </div>
                </div>

                <div class="border-t border-gray-100 mt-4 pt-4">
                    <form method="POST" action="{{ route('logout') }}" class="block w-full">
                        @csrf
                        <button type="submit" class="block w-full {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} px-6 py-3 hover:bg-red-50 text-red-500 transition">
                            <i class="fa fa-sign-out {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}"></i> {{ __('Logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- المحتوى --}}
    <div class="{{ app()->getLocale() == 'ar' ? 'mr-64' : 'ml-64' }}">
        <header class="{{ $headerBg }} shadow-sm sticky top-0 z-40 border-b">
            <div class="flex items-center justify-between px-6 py-4">
                <h1 class="text-xl font-bold {{ $textMain }}">@yield('header-title', __('Dashboard'))</h1>
                <div class="flex items-center gap-4">
                    {{-- الإشعارات المتكاملة --}}
                    @include('partials.notifications')
                    
                    @if(session('success'))
                        <div class="bg-green-50 text-green-700 px-4 py-2 rounded-lg text-sm font-medium border border-green-200">
                            <i class="fa fa-check-circle ml-1"></i> {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-50 text-red-700 px-4 py-2 rounded-lg text-sm font-medium border border-red-200">
                            <i class="fa fa-exclamation-circle ml-1"></i> {{ session('error') }}
                        </div>
                    @endif
                    <a href="{{ route('home') }}" target="_blank" class="{{ $textMuted }} hover:text-primary transition" title="{{ __('Visit Website') }}">
                        <i class="fa fa-external-link"></i>
                    </a>
                </div>
            </div>
        </header>

        <main class="p-6">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
    <script>
        function toggleAdminProfileMenu() {
            const menu = document.getElementById('adminProfileMenu');
            menu.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('adminProfileMenu');
            const button = event.target.closest('button[onclick="toggleAdminProfileMenu()"]');
            const avatar = event.target.closest('div[onclick="toggleAdminProfileMenu()"]');
            
            if (!button && !avatar && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
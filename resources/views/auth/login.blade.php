<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('login') }} - Pro Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { primary: '#6366f1' }, fontFamily: { sans: ['Cairo', 'sans-serif'] } } }
        }
    </script>
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex">
    {{-- القسم الأيسر - الصورة --}}
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="relative z-10 flex flex-col justify-center items-center w-full p-12 text-white">
            <div class="w-20 h-20 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mb-8">
                <i class="fa fa-building-o text-4xl"></i>
            </div>
            <h1 class="text-4xl font-extrabold mb-4 text-center">Pro Booking</h1>
            <p class="text-xl text-white/80 text-center mb-8">{{ __('smart_booking_system') }}</p>
            <div class="grid grid-cols-3 gap-6 mt-4">
                <div class="text-center">
                    <div class="w-14 h-14 bg-white/10 backdrop-blur rounded-xl flex items-center justify-center mx-auto mb-2">
                        <i class="fa fa-calendar-check-o text-2xl"></i>
                    </div>
                    <p class="text-sm text-white/70">{{ __('easy_booking', ['value' => '']) }}</p>
                </div>
                <div class="text-center">
                    <div class="w-14 h-14 bg-white/10 backdrop-blur rounded-xl flex items-center justify-center mx-auto mb-2">
                        <i class="fa fa-users text-2xl"></i>
                    </div>
                    <p class="text-sm text-white/70">{{ __('temporary_staff', ['value' => '']) }}</p>
                </div>
                <div class="text-center">
                    <div class="w-14 h-14 bg-white/10 backdrop-blur rounded-xl flex items-center justify-center mx-auto mb-2">
                        <i class="fa fa-bolt text-2xl"></i>
                    </div>
                    <p class="text-sm text-white/70">{{ __('fast_service', ['value' => '']) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- القسم الأيمن - نموذج الدخول --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-primary rounded-xl flex items-center justify-center mx-auto mb-4 lg:hidden">
                    <i class="fa fa-building-o text-white text-xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">{{ __('welcome_back') }}</h2>
                <p class="text-gray-500 mt-2">{{ __('login_to_access') }}</p>
            </div>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm">
                <i class="fa fa-exclamation-circle {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i> {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('email') }}</label>
                    <div class="relative">
                        <i class="fa fa-envelope absolute {{ app()->getLocale() == 'ar' ? 'right-3' : 'left-3' }} top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="email" name="email" required
                               class="w-full {{ app()->getLocale() == 'ar' ? 'pr-10 pl-4' : 'pl-10 pr-4' }} py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition text-sm"
                               placeholder="example@email.com" value="{{ old('email') }}">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('password') }}</label>
                    <div class="relative">
                        <i class="fa fa-lock absolute {{ app()->getLocale() == 'ar' ? 'right-3' : 'left-3' }} top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="password" required
                               class="w-full {{ app()->getLocale() == 'ar' ? 'pr-10 pl-4' : 'pl-10 pr-4' }} py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition text-sm"
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-primary focus:ring-primary">
                        {{ __('remember_me') }}
                    </label>
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white py-3 rounded-xl font-bold text-sm transition shadow-lg shadow-primary/25">
                    <i class="fa fa-sign-in-alt {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i> {{ __('login') }}
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                {{ __('no_account') }}
                <a href="{{ route('register') }}" class="text-primary font-bold hover:underline">{{ __('register_now') }}</a>
            </p>
        </div>
    </div>
</body>
</html>
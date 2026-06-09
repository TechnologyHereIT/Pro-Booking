<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('register') }} - Pro Booking</title>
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
    {{-- القسم الأيسر --}}
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="relative z-10 flex flex-col justify-center items-center w-full p-12 text-white">
            <div class="w-20 h-20 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mb-8">
                <i class="fa fa-rocket text-4xl"></i>
            </div>
            <h1 class="text-4xl font-extrabold mb-4 text-center">{{ __('join_us') }}</h1>
            <p class="text-xl text-white/80 text-center mb-8">{{ __('start_using') }}</p>
            <div class="space-y-4 w-full max-w-xs">
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-xl p-4">
                    <i class="fa fa-check-circle text-xl"></i>
                    <span class="text-sm">{{ __('fully_equipped') }}</span>
                </div>
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-xl p-4">
                    <i class="fa fa-check-circle text-xl"></i>
                    <span class="text-sm">{{ __('professional_staff') }}</span>
                </div>
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-xl p-4">
                    <i class="fa fa-check-circle text-xl"></i>
                    <span class="text-sm">{{ __('competitive_prices') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- نموذج التسجيل --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">{{ __('create_account') }}</h2>
                <p class="text-gray-500 mt-2">{{ __('complete_info') }}</p>
            </div>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('account_type') }}</label>
                    <select name="role" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition" required>
                        <option value="company">{{ __('company') }}</option>
                        <option value="staff">{{ __('staff') }}</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('full_name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
                           placeholder="{{ __('full_name') }}">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
                           placeholder="example@email.com">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('password') }}</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
                               placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('confirm_password') }}</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('phone') }}</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
                               placeholder="05xxxxxxxx">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('city') }}</label>
                        <select name="city_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                            <option value="">{{ __('select_city') }}</option>
                            @if(isset($cities))
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('company_name') }}</label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
                           placeholder="{{ __('company_name') }} {{ __('optional') }}">
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white py-3 rounded-xl font-bold text-sm transition shadow-lg shadow-primary/25">
                    <i class="fa fa-user-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i> {{ __('create_account_btn') }}
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                {{ __('have_account') }}
                <a href="{{ route('login') }}" class="text-primary font-bold hover:underline">{{ __('login_now') }}</a>
            </p>
        </div>
    </div>
</body>
</html>
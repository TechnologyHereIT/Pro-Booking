@extends('layouts.app')

@section('title', __('app_name') . ' | ' . __('smart_booking_system'))

@section('content')
{{-- ============================================ --}}
{{-- 1. HERO SECTION --}}
{{-- ============================================ --}}
<section class="relative min-h-screen flex items-center overflow-hidden bg-gradient-to-br from-indigo-950 via-purple-900 to-slate-900">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-to-r from-cyan-500/10 to-purple-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="text-white space-y-8">
                <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-medium">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-ping"></span>
                    {{ __('office_staff_booking_system') }}
                </div>

                <h1 class="text-5xl md:text-6xl lg:text-7xl font-black leading-tight">
                    {{ __('your_professional_office') }}
                    <br>
                    <span class="bg-gradient-to-r from-cyan-400 via-indigo-300 to-purple-300 bg-clip-text text-transparent">{{ __('on_demand') }}</span>
                </h1>

                <p class="text-xl text-gray-300 leading-relaxed max-w-xl">
                    {{ __('office_description') }}
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('booking') }}"
                       class="group relative px-8 py-4 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 rounded-2xl font-bold text-lg
                              hover:shadow-2xl hover:shadow-purple-500/30 transition-all duration-300 hover:-translate-y-1 overflow-hidden">
                        <span class="relative z-10 flex items-center gap-2">
                            <i class="fa fa-calendar-check-o"></i>
                            {{ __('book_now') }}
                            <i class="fa fa-arrow-left group-hover:translate-x-1 transition-transform"></i>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </a>
                    <a href="#offices"
                       class="px-8 py-4 rounded-2xl border border-white/30 text-white font-bold text-lg
                              hover:bg-white/10 transition-all duration-300 backdrop-blur-sm flex items-center gap-2">
                        <i class="fa fa-play-circle-o"></i>
                        {{ __('discover_services') }}
                    </a>
                </div>

                {{-- إحصائيات حقيقية من قاعدة البيانات --}}
                <div class="grid grid-cols-3 gap-8 pt-8 border-t border-white/10">
                    <div>
                        <div class="text-3xl md:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">{{ $offices ? $offices->count() : 0 }}</div>
                        <div class="text-gray-400 text-sm mt-1">{{ __('offices_count') }}</div>
                    </div>
                    <div>
                        <div class="text-3xl md:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">{{ $cities ? $cities->count() : 0 }}</div>
                        <div class="text-gray-400 text-sm mt-1">{{ __('available_cities') }}</div>
                    </div>
                    <div>
                        <div class="text-3xl md:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-400">{{ $services ? $services->count() : 0 }}</div>
                        <div class="text-gray-400 text-sm mt-1">{{ __('services') }}</div>
                    </div>
                </div>
            </div>

            {{-- البطاقة التفاعلية --}}
            <div class="hidden lg:block">
                <div class="relative group perspective-1000">
                    <div class="relative bg-white/5 backdrop-blur-xl rounded-3xl p-8 border border-white/10
                                transform-gpu transition-all duration-500 hover:rotate-y-[-8deg] hover:rotate-x-[8deg]
                                hover:shadow-2xl hover:shadow-indigo-500/20">
                        <div class="relative rounded-2xl overflow-hidden mb-6">
                            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&auto=format&fit=crop"
                                 alt="{{ __('offices') }}"
                                 class="w-full h-72 object-cover transform-gpu transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute bottom-4 right-4 left-4">
                                <div class="flex items-center justify-between text-white">
                                    <span class="flex items-center gap-2">
                                        <i class="fa fa-map-marker text-indigo-400"></i>
                                        <span>{{ __('available_cities') }}</span>
                                    </span>
                                    <span class="bg-emerald-500/90 px-3 py-1 rounded-full text-sm">{{ __('active') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between text-white">
                                <div>
                                    <h3 class="text-2xl font-bold">{{ __('equipped_offices') }}</h3>
                                    <p class="text-gray-400 text-sm">{{ __('equipped_offices_desc') }}</p>
                                </div>
                                <div class="text-left">
                                    <span class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400">800</span>
                                    <span class="text-gray-400 text-sm"> ر.س/{{ __('per_hour') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 text-gray-400 text-sm">
                                <span class="flex items-center gap-1"><i class="fa fa-wifi"></i> {{ __('internet') }}</span>
                                <span class="flex items-center gap-1"><i class="fa fa-coffee"></i> {{ __('catering') }}</span>
                                <span class="flex items-center gap-1"><i class="fa fa-print"></i> {{ __('printing') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 100V0C240 30 480 45 720 45C960 45 1200 30 1440 0V100H0Z" fill="white" fill-opacity="0.95"/>
        </svg>
    </div>
</section>

{{-- ============================================ --}}
{{-- 2. الخدمات - بيانات حقيقية من DB --}}
{{-- ============================================ --}}
<section id="services" class="py-24 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 rounded-full bg-indigo-100 text-indigo-600 text-sm font-bold mb-4">
                <i class="fa fa-star ml-1"></i> {{ __('our_services') }}
            </span>
            <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">{{ __('everything_you_need') }}</h2>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto">{{ __('solutions_description') }}</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @forelse(($services ?? collect()) as $index => $service)
            <div class="group relative bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3
                        {{ $index == 0 ? 'ring-2 ring-indigo-500' : 'border border-gray-100' }} overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 via-purple-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                @if($index == 0)
                <div class="absolute -top-3 -right-12 bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-12 py-1.5 text-xs font-bold rotate-45 shadow-lg">
                  {{ __('most_used_services') }}
                </div>
                @endif

                <div class="relative z-10">
                    <div class="w-20 h-20 rounded-2xl flex items-center justify-center mb-6
                                bg-gradient-to-br from-indigo-500 to-purple-600
                                group-hover:scale-110 transition-all duration-300 shadow-lg shadow-indigo-200">
                        <i class="fa fa-{{ $service->icon ?? 'star' }} text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors">{{ $service->name }}</h3>
                    <p class="text-gray-500 leading-relaxed mb-6">{{ $service->description }}</p>
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div>
                            <span class="text-3xl font-black text-gray-900">{{ number_format($service->price, 0) }}</span>
                            <span class="text-gray-500 mr-1">ر.س</span>
                        </div>
                        <span class="text-sm text-gray-400 bg-gray-50 px-3 py-1.5 rounded-full">
                            @if($service->price_type == 'per_hour') {{ __('per_hour') }}
                            @elseif($service->price_type == 'per_day') {{ __('per_day') }}
                            @else {{ __('fixed') }}
                            @endif
                        </span>
                    </div>
                    <a href="{{ route('booking') }}?service={{ $service->id }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gray-100 text-gray-700 font-bold
                              hover:bg-indigo-500 hover:text-white transition-all duration-300 group-hover:shadow-lg group-hover:shadow-indigo-200">
                        <span>{{ __('book_now') }}</span>
                        <i class="fa fa-arrow-left group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
            @empty
            <p class="text-center text-gray-500 col-span-3">{{ __('no_notifications') }}</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- 3. المكاتب المميزة - بيانات حقيقية من DB --}}
{{-- ============================================ --}}
<section id="offices" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 rounded-full bg-purple-100 text-purple-600 text-sm font-bold mb-4">
                <i class="fa fa-building ml-1"></i> {{ __('offices') }}
            </span>
            <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">{{ __('your_office_anywhere') }}</h2>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto">{{ __('book_start_now') }}</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach(($offices ?? collect()) as $office)
            <div class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ $office->image_url }}"
                         alt="{{ $office->name }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    @if($office->city)
                    <div class="absolute bottom-4 right-4 flex items-center gap-2 text-white">
                        <i class="fa fa-map-marker text-indigo-400"></i>
                        <span class="text-sm font-medium">{{ $office->city->name }}</span>
                    </div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors">{{ $office->name }}</h3>
                    <p class="text-gray-500 text-sm mb-4">{{ $office->description ?? __('equipped_offices_desc') }}</p>
                <div class="flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-black text-gray-900">{{ number_format($office->price_per_day, 0) }}</span>
                            <span class="text-gray-500 mr-1">ر.س</span>
                            <span class="text-gray-400 text-xs">/ {{ __('per_day') }}</span>
                            <br>
                            <span class="text-gray-400 text-xs">{{ number_format($office->price_per_hour, 0) }} ر.س <span class="text-gray-500">/ {{ __('per_hour') }}</span></span>
                        </div>
                        <a href="{{ route('booking') }}?office={{ $office->id }}"
                           class="px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl text-sm font-bold hover:bg-indigo-500 hover:text-white transition-all duration-300">
                            <i class="fa fa-calendar ml-1"></i> {{ __('book_now') }}
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($offices && $offices->count() > 0)
        <div class="text-center mt-12">
            <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-2xl font-bold text-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                {{ __('view_all') }} <i class="fa fa-arrow-left"></i>
            </a>
        </div>
        @endif
    </div>
</section>

{{-- ============================================ --}}
{{-- 4. المدن - شبكة تفاعلية من DB --}}
{{-- ============================================ --}}
<section class="py-24 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 rounded-full bg-cyan-100 text-cyan-600 text-sm font-bold mb-4">
                <i class="fa fa-map-marker ml-1"></i> {{ __('our_presence') }}
            </span>
            <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">{{ __('available_cities_title') }}: {{ $cities ? $cities->count() : 0 }}</h2>
            <p class="text-xl text-gray-500">{{ __('choose_city_start') }}</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach(($cities ?? collect()) as $city)
            <a href="{{ route('booking') }}?city={{ $city->id }}"
               class="group relative bg-white rounded-2xl p-6 text-center border border-gray-100 shadow-sm
                      hover:shadow-xl hover:-translate-y-2 transition-all duration-300 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 mx-auto rounded-xl bg-indigo-100 group-hover:bg-white/20 flex items-center justify-center mb-3 transition-all duration-300">
                        <i class="fa fa-map-marker text-2xl text-indigo-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <h4 class="font-bold text-gray-900 group-hover:text-white transition-colors">{{ $city->name }}</h4>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- 5. المميزات --}}
{{-- ============================================ --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8">
            <div class="group text-center p-6 rounded-2xl hover:bg-indigo-50 transition-all duration-300">
                <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mb-4
                            group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg shadow-indigo-200">
                    <i class="fa fa-clock-o text-white text-2xl"></i>
                </div>
                <h4 class="font-bold text-lg mb-2">{{ __('easy_booking') }}</h4>
                <p class="text-gray-500 text-sm">{{ __('book_start_now') }}</p>
            </div>
            <div class="group text-center p-6 rounded-2xl hover:bg-purple-50 transition-all duration-300">
                <div class="w-16 h-16 mx-auto bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mb-4
                            group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg shadow-purple-200">
                    <i class="fa fa-check-circle text-white text-2xl"></i>
                </div>
                <h4 class="font-bold text-lg mb-2">{{ __('equipped_offices') }}</h4>
                <p class="text-gray-500 text-sm">{{ __('integrated_services_desc') }}</p>
            </div>
            <div class="group text-center p-6 rounded-2xl hover:bg-cyan-50 transition-all duration-300">
                <div class="w-16 h-16 mx-auto bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl flex items-center justify-center mb-4
                            group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg shadow-cyan-200">
                    <i class="fa fa-credit-card text-white text-2xl"></i>
                </div>
                <h4 class="font-bold text-lg mb-2">{{ __('payments') }}</h4>
                <p class="text-gray-500 text-sm">{{ __('competitive_prices') }}</p>
            </div>
            <div class="group text-center p-6 rounded-2xl hover:bg-emerald-50 transition-all duration-300">
                <div class="w-16 h-16 mx-auto bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center mb-4
                            group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg shadow-emerald-200">
                    <i class="fa fa-headphones text-white text-2xl"></i>
                </div>
                <h4 class="font-bold text-lg mb-2">{{ __('notifications') }}</h4>
                <p class="text-gray-500 text-sm">{{ __('professional_staff') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- 6. CTA - قسم الدعوة النهائي --}}
{{-- ============================================ --}}
<section class="relative py-24 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 via-purple-900 to-slate-900">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920&auto=format&fit=crop')] bg-cover bg-center opacity-10"></div>
    </div>
    <div class="absolute top-0 left-0 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl"></div>

    <div class="relative max-w-4xl mx-auto px-4 text-center text-white">
        <span class="inline-block px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-bold mb-6">
            <i class="fa fa-rocket ml-1"></i> {{ __('start_booking_now') }}
        </span>
        <h2 class="text-4xl md:text-6xl font-black mb-6 leading-tight">
            {{ __('join_us') }}<br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400">{{ __('book_free_now') }}</span>؟
        </h2>
        <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">
            {{ __('booking_description') }}
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('booking') }}"
               class="group px-10 py-5 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl font-bold text-xl
                      hover:shadow-2xl hover:shadow-purple-500/30 transition-all duration-300 hover:-translate-y-1 inline-flex items-center gap-3">
                <i class="fa fa-calendar-check-o"></i>
                {{ __('book_now') }}
                <i class="fa fa-arrow-left group-hover:translate-x-1 transition-transform"></i>
            </a>
            <a href="{{ route('register') }}"
               class="px-10 py-5 rounded-2xl border border-white/30 font-bold text-xl
                      hover:bg-white/10 transition-all duration-300 inline-flex items-center gap-3 backdrop-blur-sm">
                <i class="fa fa-user-plus"></i>
                {{ __('create_account') }}
            </a>
        </div>
    </div>

    <div class="absolute top-0 left-0 right-0 rotate-180">
        <svg viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 100V0C240 30 480 45 720 45C960 45 1200 30 1440 0V100H0Z" fill="white" fill-opacity="0.95"/>
        </svg>
    </div>
</section>

<style>
    .perspective-1000 { perspective: 1000px; }
    [class*="rotate-y-"] { transform-style: preserve-3d; }
    .hover\:rotate-y-\[-8deg\]:hover { transform: rotateY(-8deg) rotateX(8deg); }
    .delay-1000 { animation-delay: 1s; }
</style>

@endsection
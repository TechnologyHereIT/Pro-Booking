@extends('layouts.app')

@section('title', 'Pro Booking | ' . trans('messages.smart_booking_system'))

@section('content')

<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center overflow-hidden" style="background: linear-gradient(135deg, #312e81 0%, #581c87 50%, #831843 100%);">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1497366811353-6870744d04ac?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')] bg-cover bg-center opacity-15"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-dark/50 to-transparent"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 py-24 z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="text-white">
                <div class="inline-block px-6 py-2 rounded-full glass-dark mb-8">
                    <i class="fa fa-rocket {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ trans('messages.smart_advanced_system') }}
                </div>
                
                <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold leading-tight mb-6">
                    {{ trans('messages.your_professional_office') }}<br>
                    <span class="text-gradient">{{ trans('messages.on_demand') }}</span>
                </h1>
                <p class="text-xl text-gray-200 mb-10 leading-relaxed">
                    {{ trans('messages.office_description') }}
                </p>
                <div class="flex flex-wrap gap-6">
                    <a href="{{ route('booking') }}" class="btn-primary text-lg">
                        <i class="fa fa-calendar-check-o {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ trans('messages.book_now') }}
                    </a>
                    <a href="#services" class="glass-dark px-8 py-3 rounded-2xl text-white font-medium text-lg hover:bg-white/20 transition-all duration-300">
                        {{ trans('messages.discover_services') }}
                    </a>
                </div>
                
                <div class="grid grid-cols-3 gap-8 mt-16">
                    <div>
                        <h3 class="text-4xl font-extrabold text-gradient">+15</h3>
                        <p class="text-gray-300 mt-1">{{ trans('messages.available_cities') }}</p>
                    </div>
                    <div>
                        <h3 class="text-4xl font-extrabold text-gradient">+300</h3>
                        <p class="text-gray-300 mt-1">{{ trans('messages.offices_count') }}</p>
                    </div>
                    <div>
                        <h3 class="text-4xl font-extrabold text-gradient">+95%</h3>
                        <p class="text-gray-300 mt-1">{{ trans('messages.customer_satisfaction') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="hidden lg:block">
                <div class="glass rounded-3xl p-8 shadow-glow">
                    <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80" alt="{{ trans('messages.your_office_anywhere') }}" class="rounded-2xl w-full h-96 object-cover mb-6">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-white mb-3">{{ trans('messages.your_office_anywhere') }}</h3>
                        <p class="text-gray-300">{{ trans('messages.book_start_now') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-slate-50 to-transparent"></div>
</section>

<!-- Services Section -->
<section id="services" class="py-32">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-20">
            <div class="inline-block px-6 py-2 rounded-full bg-primary/10 text-primary mb-6">
            <i class="fa fa-star {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
            {{ trans('messages.our_services') }}
            </div>
            <h2 class="text-5xl font-extrabold mb-6">{{ trans('messages.everything_you_need') }}</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">{{ trans('messages.solutions_description') }}</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-10">
            <div class="bg-white rounded-3xl p-10 shadow-xl card-hover border border-gray-100">
                <div class="w-20 h-20 bg-gradient rounded-2xl flex items-center justify-center mb-8">
                    <i class="fa fa-building text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">{{ trans('messages.equipped_offices') }}</h3>
                <p class="text-gray-600 text-lg leading-relaxed">{{ trans('messages.equipped_offices_desc') }}</p>
            </div>
            
            <div class="bg-white rounded-3xl p-10 shadow-xl card-hover border border-gray-100">
                <div class="w-20 h-20 bg-gradient rounded-2xl flex items-center justify-center mb-8">
                    <i class="fa fa-users text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">{{ trans('messages.qualified_staff') }}</h3>
                <p class="text-gray-600 text-lg leading-relaxed">{{ trans('messages.qualified_staff_desc') }}</p>
            </div>
            
            <div class="bg-white rounded-3xl p-10 shadow-xl card-hover border border-gray-100">
                <div class="w-20 h-20 bg-gradient rounded-2xl flex items-center justify-center mb-8">
                    <i class="fa fa-cogs text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">{{ trans('messages.integrated_services') }}</h3>
                <p class="text-gray-600 text-lg leading-relaxed">{{ trans('messages.integrated_services_desc') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Cities Section -->
<section class="py-32 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-20">
            <div class="inline-block px-6 py-2 rounded-full bg-primary/10 text-primary mb-6">
            <i class="fa fa-map-marker {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
            {{ trans('messages.our_presence') }}
            </div>
            <h2 class="text-5xl font-extrabold mb-6">{{ trans('messages.available_cities_title') }}</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">{{ trans('messages.choose_city_start') }}</p>
        </div>
        
        <div class="grid md:grid-cols-5 gap-6">
            @foreach($cities as $city)
            <a href="{{ route('booking') }}" class="bg-gradient-to-br from-gray-50 to-white rounded-2xl p-8 text-center card-hover border border-gray-100">
                <i class="fa fa-map-marker text-3xl text-primary mb-4"></i>
                <h4 class="text-xl font-bold text-gray-800">{{ $city->name }}</h4>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-32 bg-gradient">
    <div class="max-w-5xl mx-auto px-4 text-center text-white">
        <h2 class="text-5xl font-extrabold mb-8">{{ trans('messages.start_booking_now') }}</h2>
        <p class="text-2xl mb-12 opacity-95 max-w-3xl mx-auto">{{ trans('messages.booking_description') }}</p>
        <a href="{{ route('booking') }}" class="bg-white text-primary px-12 py-5 rounded-2xl font-bold text-xl shadow-glow hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 inline-block">
            <i class="fa fa-calendar-check-o {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}"></i>
            {{ trans('messages.book_free_now') }}
        </a>
    </div>
</section>

@endsection
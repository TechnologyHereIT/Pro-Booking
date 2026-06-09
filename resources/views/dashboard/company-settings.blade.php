@extends('layouts.company')

@section('title', __('company_settings_page'))
@section('header-title', __('settings'))
@section('content')
<div class="max-w-2xl space-y-6">
    {{-- معلومات الحساب --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa fa-building text-primary"></i> {{ __('company_info') }}
        </h3>
        <form method="POST" action="{{ route('dashboard.company.settings.save') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('name_label') }}</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('email_label') }}</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('company_name_label') }}</label>
                    <input type="text" name="company_name" value="{{ auth()->user()->company_name }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('commercial_registration') }}</label>
                    <input type="text" name="commercial_registration" value="{{ auth()->user()->commercial_registration }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('phone_label') }}</label>
                    <input type="text" name="phone" value="{{ auth()->user()->phone }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('contact_person') }}</label>
                    <input type="text" name="contact_person" value="{{ auth()->user()->contact_person ?? '' }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition" placeholder="{{ __('contact_person_placeholder') }}">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('company_address') }}</label>
                <input type="text" name="company_address" value="{{ auth()->user()->company_address ?? '' }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition" placeholder="{{ __('company_address_placeholder') }}">
            </div>
            <button type="submit" class="bg-primary hover:bg-primary/90 text-white px-6 py-2.5 rounded-xl text-sm font-medium transition">
                <i class="fa fa-save ml-1"></i> {{ __('save_changes') }}
            </button>
        </form>
    </div>
</div>
@endsection
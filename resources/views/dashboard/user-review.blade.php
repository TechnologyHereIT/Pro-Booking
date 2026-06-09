@extends('layouts.admin')

@section('title', __('review_user'))
@section('header-title', __('review_registration_request'))

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- رأس البطاقة --}}
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-primary to-purple-500 flex items-center justify-center text-white text-xl font-bold">
                    {{ substr($user->name, 0, 2) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                    <p class="text-gray-500">{{ $user->email }}</p>
                    <span class="px-2.5 py-0.5 mt-1 inline-block rounded-full text-xs font-medium
                        {{ $user->role == 'company' ? 'bg-blue-100 text-blue-600' : 'bg-green-100 text-green-600' }}">
                        {{ $user->role == 'company' ? __('company') : __('staff') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- معلومات المستخدم --}}
        <div class="p-6">
            <h3 class="font-bold text-gray-800 mb-4">{{ __('account_information') }}</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-gray-500 mb-1">{{ __('phone') }}</p>
                    <p class="font-medium">{{ $user->phone ?? '-' }}</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-gray-500 mb-1">{{ __('city') }}</p>
                    <p class="font-medium">{{ $user->city->name ?? '-' }}</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-gray-500 mb-1">{{ __('company_name') }}</p>
                    <p class="font-medium">{{ $user->company_name ?? '-' }}</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-gray-500 mb-1">{{ __('commercial_registration') }}</p>
                    <p class="font-medium">{{ $user->commercial_registration ?? '-' }}</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-gray-500 mb-1">{{ __('position') }}</p>
                    <p class="font-medium">{{ $user->position ?? '-' }}</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-gray-500 mb-1">{{ __('registration_date') }}</p>
                    <p class="font-medium">{{ $user->created_at->translatedFormat('d/m/Y') }}</p>
                </div>
            </div>
        </div>

        {{-- اجراءات الادمن --}}
        @if(!$user->is_approved)
        <div class="p-6 border-t border-gray-100 bg-gray-50">
            {{-- نموذج القبول --}}
            <form method="POST" action="{{ route('dashboard.users.approve', $user->id) }}" class="mb-4">
                @csrf
                <div class="flex gap-4 items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('hourly_salary') }} ({{ __('sar') }})</label>
                        <input type="number" name="price_per_hour" required min="20" max="500" value="50" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-xl text-sm font-medium transition">
                        <i class="fa fa-check ml-1"></i> {{ __('approve') }}
                    </button>
                </div>
            </form>
            {{-- زر الرفض --}}
            <form method="POST" action="{{ route('dashboard.users.reject', $user->id) }}">
                @csrf
                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-medium transition" onclick="return confirm('{{ __('reject_confirm') }}')">
                    <i class="fa fa-times ml-1"></i> {{ __('reject') }}
                </button>
            </form>
        </div>
        @else
        <div class="p-6 border-t border-gray-100 bg-green-50">
            <p class="text-green-600 font-medium text-center">
                <i class="fa fa-check-circle ml-1"></i> {{ __('user_already_approved') }} - {{ __('hourly_salary') }}: {{ $user->price_per_hour }} {{ __('sar') }}
            </p>
        </div>
        @endif
    </div>
</div>
@endsection
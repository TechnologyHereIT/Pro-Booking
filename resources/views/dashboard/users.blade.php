@extends('layouts.admin')

@section('title', __('users_management_page'))
@section('header-title', __('users_management_page'))

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('user_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('role_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('status_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('phone_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('registration_date') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('action_label') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-primary to-purple-500 flex items-center justify-center text-white text-xs font-bold">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="font-medium">{{ $user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium
                            {{ $user->role == 'admin' ? 'bg-red-100 text-red-600' : ($user->role == 'company' ? 'bg-blue-100 text-blue-600' : 'bg-green-100 text-green-600') }}">
                            {{ $user->role == 'admin' ? __('admin_role') : ($user->role == 'company' ? __('company_role') : __('staff_role')) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->is_approved)
                            <span class="px-2.5 py-1 bg-green-100 text-green-600 rounded-full text-xs font-medium">{{ __('approved_status') }}</span>
                        @else
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-600 rounded-full text-xs font-medium">{{ __('pending_review_status') }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $user->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $user->created_at->diffForHumans() }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('dashboard.users.review', $user->id) }}" class="px-3 py-1.5 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-lg text-xs font-medium transition">
                            <i class="fa fa-eye ml-1"></i> {{ __('review_btn') }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa fa-users text-4xl mb-3 block"></i>
                        <p>{{ __('no_users_found') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
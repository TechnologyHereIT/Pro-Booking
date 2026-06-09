@extends('layouts.admin')

@section('title', __('offices_management_page'))
@section('header-title', __('offices_management_page'))

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-gray-500">{{ $offices->count() }} {{ __('registered_office_count') }}</p>
    <button onclick="document.getElementById('addOfficeModal').classList.remove('hidden')" class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition">
        <i class="fa fa-plus ml-1"></i> {{ __('add_office_btn') }}
    </button>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('office_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('city_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('capacity_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('hourly_price') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('status_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('action_label') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($offices as $office)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                                <i class="fa fa-building text-primary"></i>
                            </div>
                            <div>
                                <p class="font-medium">{{ $office->name }}</p>
                                <p class="text-xs text-gray-400">{{ $office->type ?? __('not_specified') }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $office->city->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $office->capacity }} {{ __('person') }}</td>
                    <td class="px-6 py-4 font-bold text-primary">{{ number_format($office->price_per_hour, 0) }} ر.س</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 {{ $office->is_active ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500' }} rounded-full text-xs font-medium">
                            {{ $office->is_active ? __('active_status') : __('inactive_status') }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-1">
                            <button onclick="editOffice({{ $office->id }})" class="px-3 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white rounded-lg text-xs font-medium transition">
                                <i class="fa fa-edit"></i>
                            </button>
                            <form method="POST" action="{{ route('dashboard.offices.delete', $office->id) }}" onsubmit="return confirm('{{ __('delete_confirm') }}')">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white rounded-lg text-xs font-medium transition">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa fa-building text-4xl mb-3 block"></i>
                        <p>{{ __('no_offices_found') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal اضافة مكتب --}}
<div id="addOfficeModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold">{{ __('add_new_office') }}</h3>
                <button onclick="document.getElementById('addOfficeModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <i class="fa fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <form method="POST" action="{{ route('dashboard.offices.store') }}" class="p-6 space-y-4" enctype="multipart/form-data">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('office_name') }}</label>
                <input type="text" name="name" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition" placeholder="{{ __('example_riyadh_office') }}">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('city_label') }}</label>
                    <select name="city_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <option value="">{{ __('select') }}</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('capacity_label') }}</label>
                    <input type="number" name="capacity" required min="1" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition" placeholder="{{ __('number_of_persons') }}">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('hourly_price') }} (ر.س)</label>
                    <input type="number" name="price_per_hour" required min="0" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('description') }}</label>
                    <input type="text" name="description" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition" placeholder="{{ __('optional') }}">
                </div>
            </div>
            <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
                <button type="button" onclick="document.getElementById('addOfficeModal').classList.add('hidden')" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">{{ __('cancel') }}</button>
                <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-xl text-sm font-medium transition">{{ __('save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('title', __('contracts_page'))
@section('header-title', __('contracts_management_page'))

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-gray-500">{{ $contracts->count() }} {{ __('contracts') }}</p>
    <a href="{{ route('dashboard.contracts.create') }}" class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition">
        <i class="fa fa-plus ml-1"></i> {{ __('create_new_contract') }}
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('contract_number_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('party_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('contract_value') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('contract_period') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('contract_status_label') }}</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">{{ __('action_label') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($contracts as $contract)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-primary">{{ $contract->contract_number }}</td>
                    <td class="px-6 py-4">
                        <p class="font-medium">{{ $contract->party->name ?? __('unknown_party') }}</p>
                        <p class="text-xs text-gray-400">{{ $contract->party_type }}</p>
                    </td>
                    <td class="px-6 py-4 font-bold">{{ number_format($contract->total_amount, 0) }} ر.س</td>
                    <td class="px-6 py-4 text-xs text-gray-500">
                        {{ $contract->start_date->format('d/m/Y') }} - {{ $contract->end_date->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4">
                        @if($contract->status == 'active')
                            <span class="px-2.5 py-1 bg-green-100 text-green-600 rounded-full text-xs font-medium">{{ __('active_contract_status') }}</span>
                        @elseif($contract->status == 'draft')
                            <span class="px-2.5 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-medium">{{ __('draft_contract_status') }}</span>
                        @elseif($contract->status == 'terminated')
                            <span class="px-2.5 py-1 bg-red-100 text-red-600 rounded-full text-xs font-medium">{{ __('terminated_contract_status') }}</span>
                        @else
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-600 rounded-full text-xs font-medium">{{ $contract->status }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-1">
                            <a href="{{ route('dashboard.contracts.show', $contract->id) }}" class="px-3 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white rounded-lg text-xs font-medium transition">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('dashboard.contracts.print', $contract->id) }}" target="_blank" class="px-3 py-1.5 bg-gray-50 text-gray-600 hover:bg-gray-500 hover:text-white rounded-lg text-xs font-medium transition">
                                <i class="fa fa-print"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa fa-file-text-o text-4xl mb-3 block"></i>
                        <p>{{ __('no_contracts_found') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
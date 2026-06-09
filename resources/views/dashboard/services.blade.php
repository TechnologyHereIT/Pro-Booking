@extends('layouts.admin')

@section('title', __('additional_services_management'))

@section('header-title', __('additional_services'))

@section('content')
<div class="space-y-8">

    {{-- رسائل --}}
    @if(session('success'))
    <div class="bg-green-50 text-green-700 px-6 py-4 rounded-2xl text-sm font-medium border border-green-200 flex items-center gap-3">
        <i class="fa fa-check-circle text-green-500 text-lg"></i> {{ session('success') }}
    </div>
    @endif

    {{-- زر إضافة خدمة + جدول --}}
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="fa fa-cogs text-indigo-500"></i> {{ __('all_services') }}
                <span class="text-sm font-normal text-gray-400">({{ $services->count() }})</span>
            </h2>
            <button onclick="toggleModal()" class="px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl font-bold text-sm hover:shadow-lg transition-all">
                <i class="fa fa-plus ml-1"></i> {{ __('add_service') }}
            </button>
        </div>

        <div class="p-8">
            @if($services->count() == 0)
            <div class="text-center py-16 text-gray-400">
                <i class="fa fa-cogs text-5xl mb-4"></i>
                <p class="text-lg">{{ __('no_services_added_yet') }}</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead>
                        <tr class="text-gray-500 text-sm border-b border-gray-100">
                            <th class="pb-4 font-semibold">#</th>
                            <th class="pb-4 font-semibold">{{ __('icon') }}</th>
                            <th class="pb-4 font-semibold">{{ __('name') }}</th>
                            <th class="pb-4 font-semibold">{{ __('description') }}</th>
                            <th class="pb-4 font-semibold">{{ __('price') }}</th>
                            <th class="pb-4 font-semibold">{{ __('type') }}</th>
                            <th class="pb-4 font-semibold">{{ __('status') }}</th>
                            <th class="pb-4 font-semibold">{{ __('actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $index => $service)
                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                            <td class="py-4 text-gray-500">{{ $index + 1 }}</td>
                            <td class="py-4">
                                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                                    <i class="fa fa-{{ $service->icon ?? 'star' }}"></i>
                                </div>
                            </td>
                            <td class="py-4 font-bold text-gray-900">{{ $service->name }}</td>
                            <td class="py-4 text-gray-500 text-sm max-w-xs truncate">{{ $service->description }}</td>
                            <td class="py-4 font-bold text-gray-900">{{ number_format($service->price, 0) }} <span class="text-gray-400 text-xs">ر.س</span></td>
                            <td class="py-4">
                                @if($service->price_type == 'per_hour')
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs">{{ __('per_session') }}</span>
                                @elseif($service->price_type == 'per_day')
                                <span class="bg-purple-50 text-purple-600 px-3 py-1 rounded-full text-xs">{{ __('per_day') }}</span>
                                @else
                                <span class="bg-gray-50 text-gray-600 px-3 py-1 rounded-full text-xs">{{ __('fixed_price') }}</span>
                                @endif
                            </td>
                            <td class="py-4">
                                <form method="POST" action="{{ route('dashboard.services.toggle', $service->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="{{ $service->is_active ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }} px-3 py-1 rounded-full text-xs font-bold">
                                        {{ $service->is_active ? __('active_status') : __('inactive_status') }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-4">
                                <div class="flex items-center gap-2">
                                    <button onclick="editService({{ $service->id }}, '{{ $service->name }}', '{{ $service->description }}', '{{ $service->price }}', '{{ $service->price_type }}', '{{ $service->icon }}')" class="text-indigo-600 hover:bg-indigo-50 p-2 rounded-lg transition">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('dashboard.services.delete', $service->id) }}" onsubmit="return confirm('{{ __('delete_service_confirm') }}')">
                                        @csrf
                                        <button type="submit" class="text-red-500 hover:bg-red-50 p-2 rounded-lg transition">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal إضافة / تعديل خدمة --}}
<div id="serviceModal" class="fixed inset-0 z-50 hidden bg-black/30 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-3xl p-8 w-full max-w-lg mx-4 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-900">{{ __('add_new_service') }}</h3>
            <button onclick="toggleModal()" class="text-gray-400 hover:text-gray-600"><i class="fa fa-times text-2xl"></i></button>
        </div>

        <form id="serviceForm" method="POST" action="{{ route('dashboard.services.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" id="edit_id" name="edit_id" value="">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('service_name') }}</label>
                <input type="text" id="service_name" name="name" required class="w-full p-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('description') }}</label>
                <textarea id="service_description" name="description" rows="2" class="w-full p-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('amount_sar') }}</label>
                    <input type="number" id="service_price" name="price" step="0.01" min="0" required class="w-full p-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('price_type') }}</label>
                    <select id="service_price_type" name="price_type" class="w-full p-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="per_hour">{{ __('per_session_hour') }}</option>
                        <option value="per_day">{{ __('per_day') }}</option>
                        <option value="fixed">{{ __('fixed_price') }}</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('icon_fontawesome') }}</label>
                <input type="text" id="service_icon" name="icon" placeholder="star" class="w-full p-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                <p class="text-xs text-gray-400 mt-1">{{ __('browse_icons') }}: <a href="https://fontawesome.com/v4/icons/" target="_blank" class="text-indigo-500">FontAwesome 4</a></p>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl font-bold hover:shadow-lg transition-all">
                    <i class="fa fa-save ml-1"></i> {{ __('save') }}
                </button>
                <button type="button" onclick="toggleModal()" class="px-6 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition-all">
                    {{ __('cancel') }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleModal() {
    document.getElementById('serviceModal').classList.toggle('hidden');
}

function editService(id, name, desc, price, priceType, icon) {
    document.getElementById('modalTitle').textContent = '{{ __('edit_service') }}';
    document.getElementById('edit_id').value = id;
    document.getElementById('service_name').value = name;
    document.getElementById('service_description').value = desc;
    document.getElementById('service_price').value = price;
    document.getElementById('service_price_type').value = priceType;
    document.getElementById('service_icon').value = icon;

    document.getElementById('serviceForm').action = '/dashboard/services/' + id + '/update';
    
    toggleModal();
}
</script>

<style>
.modal-enter { animation: slideUp 0.3s ease; }
@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
#serviceModal:not(.hidden) > div { animation: slideUp 0.3s ease; }
</style>
@endsection
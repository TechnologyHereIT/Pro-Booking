@extends('layouts.app')

@section('title', __('booking.title'))

@section('content')

<style>
.office-card.selected, .staff-card.selected, .service-card.selected {
    border-color: #4f46e5 !important;
    background-color: #f5f3ff !important;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1) !important;
}
</style>

<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-slate-900 sm:text-5xl">
                {{ __('booking.hero') }} <span class="text-indigo-600">{{ __('booking.hero_highlight') }}</span>
            </h1>
            <p class="mt-4 text-lg text-slate-600">{{ __('booking.subtitle') }}</p>
        </div>

        <form id="bookingForm" class="grid lg:grid-cols-3 gap-8">
            @csrf
            
            <!-- Main Booking Sections -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Section 1: City & Time -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-xl font-bold text-slate-900 flex items-center">
                            <span class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center text-sm ml-3">1</span>
                            {{ __('booking.location_time') }}
                        </h2>
                    </div>
                    <div class="p-8 space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="citySelect" class="block text-sm font-semibold text-slate-700 mb-2">📍 {{ __('booking.city') }}</label>
                                <select id="citySelect" name="city_id" class="w-full p-4 rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 transition-shadow">
                                    <option value="">{{ __('booking.select_city') }}</option>
                                    @foreach($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">📅 {{ __('booking.date_time') }}</label>
                                <input type="datetime-local" name="start_date" min="{{ date('Y-m-d\TH:i') }}" class="w-full p-4 rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                                <script>
                                    const dtInput = document.querySelector('input[type="datetime-local"]');
                                    dtInput.setAttribute('step', '60');
                                    dtInput.setAttribute('type', 'datetime-local');
                                    Object.defineProperty(dtInput, 'type', {
                                        get: () => 'datetime-local',
                                        set: () => {}
                                    });
                                </script>
                                <style>
                                    ::-webkit-datetime-edit-ampm-field { display: none!important; }
                                    input::-webkit-calendar-picker-indicator { cursor: pointer; }
                                </style>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">⏱ {{ __('booking.duration') }}</label>
                            <input type="number" name="duration_hours" id="durationInput" min="{{ \App\Models\Setting::get('min_booking_hours', 1) }}" max="{{ \App\Models\Setting::get('max_booking_hours', 12) }}" value="{{ \App\Models\Setting::get('min_booking_hours', 1) }}" class="w-full p-4 rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Offices -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-xl font-bold text-slate-900 flex items-center">
                            <span class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center text-sm ml-3">2</span>
                            {{ __('booking.available_offices') }}
                        </h2>
                    </div>
                    <div class="p-8">
                        <div id="officesList" class="grid md:grid-cols-2 gap-4">
                            <div class="col-span-full py-12 text-center bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                                <p class="text-slate-500">{{ __('booking.select_city_first') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Staff -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-xl font-bold text-slate-900 flex items-center">
                            <span class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center text-sm ml-3">3</span>
                            {{ __('booking.staff') }}
                        </h2>
                    </div>
                    <div class="p-8">
                        @guest
                        <div class="py-12 text-center bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                            <i class="fa fa-lock text-slate-300 text-4xl mb-4"></i>
                            <p class="text-slate-600 mb-4">{{ __('booking.login_to_view_staff') }}</p>
                            <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">{{ __('booking.login') }}</a>
                        </div>
                        @endguest
                        @auth
                        <div id="staffList" class="grid md:grid-cols-2 gap-4">
                            <div class="col-span-full py-12 text-center bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                                <p class="text-slate-500">{{ __('booking.select_city_first_staff') }}</p>
                            </div>
                        </div>
                        @endauth
                    </div>
                </div>

                @auth
                <!-- Section 4: Services اضافية -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-xl font-bold text-slate-900 flex items-center">
                            <span class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center text-sm ml-3">4</span>
                            {{ __('booking.additional_services') }}
                        </h2>
                    </div>
                    <div class="p-8">
                        <div id="servicesList" class="grid md:grid-cols-2 gap-4">
                            <div class="col-span-full py-12 text-center bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                                <p class="text-slate-500">{{ __('booking.loading_services') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 5: Contact Details -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-xl font-bold text-slate-900 flex items-center">
                            <span class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center text-sm ml-3">5</span>
                            {{ __('booking.contact_details') }}
                        </h2>
                    </div>
                    <div class="p-8 grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">👤 {{ __('booking.full_name') }}</label>
                            <input type="text" id="client_name" value="{{ auth()->user()->name }}" class="w-full p-4 rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">📞 {{ __('booking.phone') }}</label>
                            <input type="tel" id="client_phone" value="{{ auth()->user()->phone }}" placeholder="{{ __('booking.phone_placeholder') }}" class="w-full p-4 rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>
                @endauth
            </div>

            <!-- Sidebar: Summary & Action -->
            <div class="lg:col-span-1">
                <div class="sticky top-8 space-y-6">
                    @auth
                    <div class="bg-indigo-900 rounded-3xl p-8 text-white shadow-xl shadow-indigo-200">
                        <h3 class="text-xl font-bold mb-6 border-b border-indigo-800 pb-4">{{ __('booking.booking_summary') }}</h3>
                        <div id="priceBreakdown" class="space-y-4 mb-8 text-indigo-100 text-sm">
                            <p>{{ __('booking.please_select_items') }}</p>
                        </div>
                        <div class="pt-6 border-t border-indigo-800">
                            <p class="text-indigo-300 text-xs mb-1 uppercase tracking-wider font-bold">{{ __('booking.total_inclusive') }}</p>
                            <div id="totalPrice" class="text-3xl font-black">0.00 ر.س</div>
                        </div>
                        <button type="submit" class="w-full mt-8 bg-white text-indigo-900 font-bold py-4 rounded-2xl hover:bg-indigo-50 transition-all transform hover:-translate-y-1 shadow-lg">
                            {{ __('booking.confirm_booking') }}
                        </button>
                    </div>
                    @endauth

                    @guest
                    <div class="bg-emerald-600 rounded-3xl p-8 text-white shadow-xl shadow-emerald-100 text-center">
                        <h3 class="text-2xl font-bold mb-4">{{ __('booking.join_us') }}</h3>
                        <p class="text-emerald-50 mb-6 leading-relaxed">{{ __('booking.login_desc') }}</p>
                        <div class="space-y-3">
                            <a href="{{ route('login') }}" class="block w-full bg-white text-emerald-600 font-bold py-3 rounded-xl">{{ __('booking.login') }}</a>
                            <a href="{{ route('register') }}" class="block w-full border border-white/30 text-white font-bold py-3 rounded-xl hover:bg-white/10">{{ __('booking.create_account') }}</a>
                        </div>
                    </div>
                    @endguest

                    <!-- Info Box -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 text-sm text-slate-500">
                        <h4 class="font-bold text-slate-900 mb-2">{{ __('booking.booking_info') }}</h4>
                        <ul class="space-y-2">
                            <li class="flex items-start"><i class="fa fa-check-circle text-green-500 mt-1 ml-2"></i><span>{{ __('booking.includes_vat') }}</span></li>
                            <li class="flex items-start"><i class="fa fa-check-circle text-green-500 mt-1 ml-2"></i><span>{{ __('booking.free_cancellation') }}</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('citySelect').addEventListener('change', async function() {
    const cityId = this.value;
    
    if(!cityId) {
        document.getElementById('officesList').innerHTML = `<div style="grid-column: 1 / -1; text-align: center; padding: 60px;"><i class="fa fa-info-circle" style="font-size: 48px; color: #94a3b8; margin-bottom: 16px;"></i><p style="color: #64748b;">{{ __('booking.select_city_first') }}</p></div>`;
        @auth
        document.getElementById('staffList').innerHTML = `<div style="grid-column: 1 / -1; text-align: center; padding: 60px;"><i class="fa fa-users" style="font-size: 48px; color: #94a3b8; margin-bottom: 16px;"></i><p style="color: #64748b;">{{ __('booking.select_city_first_staff') }}</p></div>`;
        @endauth
        return;
    }

    try {
        const dateInput = document.querySelector('input[type="datetime-local"]');
        const hoursInput = document.querySelector('input[type="number"]');

        let officeUrl = `/api/booking/offices/${cityId}`;
        if(dateInput.value && hoursInput.value) {
            officeUrl += `?start_datetime=${dateInput.value}&hours=${hoursInput.value}`;
        }

        const officesRes = await fetch(officeUrl);
        const offices = await officesRes.json();
        
        let officesHtml = '';
        offices.forEach(office => {
            officesHtml += `
            <div class="office-card group cursor-pointer border-2 border-slate-100 rounded-2xl p-4 transition-all hover:border-indigo-300 bg-white" 
                 data-office-id="${office.id}" data-price="${office.price_per_hour}" data-capacity="${office.capacity}">
                <div class="aspect-video overflow-hidden rounded-xl mb-4 bg-slate-100">
                    <img src="${office.image_url}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                </div>
                <h4 class="font-bold text-slate-900 mb-1">${office.name}</h4>
                <div class="flex items-center text-sm text-slate-500 mb-3"><i class="fa fa-users ml-1"></i> {{ __('booking.capacity') }} ${office.capacity} {{ __('booking.persons') }}</div>
                <div class="text-indigo-600 font-bold">${office.price_per_hour} ر.س <span class="text-xs text-slate-400">{{ __('booking.per_hour') }}</span></div>
            </div>`;
        });
        document.getElementById('officesList').innerHTML = officesHtml;

        @auth
        let staffUrl = `/api/booking/staff/${cityId}`;
        if(dateInput.value && hoursInput.value) staffUrl += `?start_datetime=${dateInput.value}&hours=${hoursInput.value}`;
        else if(dateInput.value) staffUrl += `?date=${dateInput.value.split('T')[0]}`;

        const staffRes = await fetch(staffUrl);
        const staff = await staffRes.json();
        
        let staffHtml = '';
        staff.forEach(member => {
            staffHtml += `
            <div class="staff-card cursor-pointer border-2 border-slate-100 rounded-2xl p-4 transition-all hover:border-indigo-300 bg-white" 
                 data-staff-id="${member.id}" data-price="${member.price_per_hour}">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">${member.full_name.charAt(0)}</div>
                    <div class="flex-1">
                        <h4 class="font-bold text-slate-900 text-sm">${member.full_name}</h4>
                        <p class="text-xs text-slate-500">${member.role || 'موظف متاح'}</p>
                    </div>
                    <div class="text-indigo-600 font-bold text-sm">${member.price_per_hour} ر.س</div>
                </div>
            </div>`;
        });
        document.getElementById('staffList').innerHTML = staffHtml;
        @endauth

    } catch (e) {
        alert('{{ __('booking.error_loading_data') }}: ' + e.message);
    }
});
</script>

<script>
// حدث اختيار المكتب
document.addEventListener('click', function(e) {
    if(e.target.closest('.office-card[data-office-id]')) {
        document.querySelectorAll('.office-card[data-office-id]').forEach(o => o.classList.remove('selected'));
        e.target.closest('.office-card[data-office-id]').classList.add('selected');
        calculateTotalPrice();
    }
    
    // حدث اختيار الموظف
    if(e.target.closest('.staff-card[data-staff-id]')) {
        const target = e.target.closest('.staff-card[data-staff-id]');
        const selectedOffice = document.querySelector('.office-card.selected[data-office-id]');
        
        if(!target.classList.contains('selected') && selectedOffice) {
            const maxCapacity = parseInt(selectedOffice.dataset.capacity);
            const selectedCount = document.querySelectorAll('.staff-card.selected[data-staff-id]').length;
            if(selectedCount >= maxCapacity) {
                alert('{{ __('booking.max_staff_reached') }}'.replace(':count', maxCapacity));
                return false;
            }
        }
        target.classList.toggle('selected');
        calculateTotalPrice();
    }
});

// حذف الدالة المكررة calculateTotalPrice (النسخة الثانية تحل محلها)

document.getElementById('durationInput').addEventListener('input', calculateTotalPrice);

document.querySelector('input[type="datetime-local"]').addEventListener('change', function() {
    const cityId = document.getElementById('citySelect').value;
    if(cityId) document.getElementById('citySelect').dispatchEvent(new Event('change'));
});

// تحميل الخدمات من API (فقط اذا كان القسم موجوداً في الصفحة)
async function loadServices() {
    const container = document.getElementById('servicesList');
    if (!container) return;
    try {
        const res = await fetch('/api/booking/services');
        const services = await res.json();
        let html = '';
        if (services.length === 0) {
            html = '<div class="col-span-full text-center py-6 text-slate-400">{{ __('booking.no_services') }}</div>';
        } else {
            services.forEach(s => {
                html += '<div class="service-card cursor-pointer border-2 border-slate-100 rounded-2xl p-4 transition-all hover:border-indigo-300 bg-white" data-service-id="' + s.id + '" data-price="' + s.price + '" data-service-name="' + s.name + '">';
                html += '<div class="flex items-center gap-3">';
                html += '<div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600"><i class="fa fa-' + (s.icon || 'star') + '"></i></div>';
                html += '<div class="flex-1"><h4 class="font-bold text-slate-900 text-sm">' + s.name + '</h4><p class="text-xs text-slate-400">' + s.description.substring(0, 50) + (s.description.length > 50 ? '...' : '') + '</p></div>';
                html += '<div class="text-indigo-600 font-bold text-sm">' + s.price + ' ر.س</div>';
                html += '</div></div>';
            });
        }
        container.innerHTML = html;
    } catch(e) {
        console.error('Error loading services:', e);
    }
}
if (document.getElementById('servicesList')) loadServices();

// حدث اختيار الخدمة
document.addEventListener('click', function(e) {
    if(e.target.closest('.service-card[data-service-id]')) {
        e.target.closest('.service-card[data-service-id]').classList.toggle('selected');
        calculateTotalPrice();
    }
});

// تحديث calculateTotalPrice لتشمل الخدمات
function calculateTotalPrice() {
    let total = 0;
    const hours = document.getElementById('durationInput').value || 1;
    
    const selectedOffice = document.querySelector('.office-card.selected[data-office-id]');
    if(selectedOffice) total += parseFloat(selectedOffice.dataset.price) * hours;
    
    const selectedStaff = document.querySelectorAll('.staff-card.selected[data-staff-id]');
    selectedStaff.forEach(staff => total += parseFloat(staff.dataset.price) * hours);
    
    // اضافة الخدمات المختارة (سعر ثابت - لمرة واحدة)
    const selectedServices = document.querySelectorAll('.service-card.selected[data-service-id]');
    let servicesTotal = 0;
    selectedServices.forEach(s => servicesTotal += parseFloat(s.dataset.price));
    total += servicesTotal;
    
    const serviceFee = total * 0.05;
    const tax = total * 0.15;
    const finalTotal = total + serviceFee + tax;

    document.getElementById('totalPrice').textContent = finalTotal.toFixed(2) + ' ر.س';
    
    let breakdown = '';
    if(selectedOffice) breakdown += '<div class="flex justify-between"><span>{{ __('booking.office') }} (' + hours + ' {{ __('booking.hours') }})</span><span>' + (parseFloat(selectedOffice.dataset.price) * hours) + ' ر.س</span></div>';
    if(selectedStaff.length) breakdown += '<div class="flex justify-between"><span>{{ __('booking.staff') }} (' + selectedStaff.length + ')</span><span>' + Array.from(selectedStaff).reduce((sum, s) => sum + parseFloat(s.dataset.price) * hours, 0) + ' ر.س</span></div>';
    if(servicesTotal > 0) breakdown += '<div class="flex justify-between"><span>{{ __('booking.services') }} (' + selectedServices.length + ')</span><span>' + servicesTotal + ' ر.س</span></div>';
    breakdown += '<div class="flex justify-between opacity-70"><span>{{ __('booking.service_fee') }}</span><span>' + serviceFee.toFixed(2) + ' ر.س</span></div>';
    breakdown += '<div class="flex justify-between opacity-70"><span>{{ __('booking.tax') }}</span><span>' + tax.toFixed(2) + ' ر.س</span></div>';
    document.getElementById('priceBreakdown').innerHTML = breakdown;
}

// التحقق من حد الادنى والاقصى للمدة
document.getElementById('durationInput').addEventListener('change', function() {
    const min = parseInt(this.min);
    const max = parseInt(this.max);
    let value = parseInt(this.value);
    if(value < min) { this.value = min; alert('{{ __('booking.min_duration') }}'.replace(':min', min)); }
    if(value > max) { this.value = max; alert('{{ __('booking.max_duration') }}'.replace(':max', max)); }
    calculateTotalPrice();
});

// معالجة إرسال نموذج الحجز
@auth
document.getElementById('bookingForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const selectedOffice = document.querySelector('.office-card.selected[data-office-id]');
    const selectedStaff = Array.from(document.querySelectorAll('.staff-card.selected[data-staff-id]')).map(s => s.dataset.staffId);
    const selectedServices = Array.from(document.querySelectorAll('.service-card.selected[data-service-id]')).map(s => s.dataset.serviceId);
    
    if(!selectedOffice) return alert('{{ __('booking.select_office_first') }}');
    if(selectedStaff.length === 0) return alert('{{ __('booking.select_at_least_one_staff') }}');

    const formData = {
        city_id: document.getElementById('citySelect').value,
        office_id: selectedOffice.dataset.officeId,
        start_date: document.querySelector('input[type="datetime-local"]').value,
        duration_hours: document.getElementById('durationInput').value,
        staff_ids: JSON.stringify(selectedStaff),
        service_ids: JSON.stringify(selectedServices),
        client_name: document.getElementById('client_name').value,
        client_email: "{{ auth()->user()->email }}",
        client_phone: document.getElementById('client_phone').value,
        client_company: "{{ auth()->user()->company_name }}",
        _token: "{{ csrf_token() }}"
    };

    try {
        const response = await fetch("{{ route('api.booking.store') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        if(result.success) {
            alert(result.message);
            window.location.href = "{{ route('dashboard.bookings') }}";
        } else {
            alert('{{ __('booking.error_occurred') }}: ' + (result.message || '{{ __('booking.verify_data') }}'));
        }
    } catch (error) {
        alert('{{ __('booking.connection_failed') }}');
    }
});
@endauth
</script>

@endsection
@extends('layouts.admin')

@section('title', __('staff_management_page'))
@section('header-title', __('staff_management_page'))

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-gray-500">{{ $staff->count() }} {{ __('active_staff_count') }}</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($staff as $item)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center text-white font-bold">
                {{ mb_substr($item->name, 0, 2) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="font-bold text-gray-800">{{ $item->name }}</h3>
                    @if($item->has_unrated_bookings)
                        <span class="text-red-500" title="{{ __('unrated_bookings_alert') }}">
                            <i class="fa fa-exclamation-circle"></i>
                        </span>
                    @endif
                </div>
                <p class="text-xs text-gray-400">{{ $item->position ?? __('staff_single') }}</p>
            </div>
        </div>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500"><i class="fa fa-envelope ml-1"></i> {{ __('email_label') }}</span>
                <span class="text-gray-700">{{ $item->email }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500"><i class="fa fa-phone ml-1"></i> {{ __('phone_label') }}</span>
                <span class="text-gray-700">{{ $item->phone ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500"><i class="fa fa-map-marker ml-1"></i> {{ __('city_label') }}</span>
                <span class="text-gray-700">{{ $item->city->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500"><i class="fa fa-money ml-1"></i> {{ __('hourly_salary') }}</span>
                <span class="font-bold text-primary">{{ number_format($item->price_per_hour ?? 0, 0) }} ر.س</span>
            </div>
        </div>

        <!-- {{ __('financial_stats_new') }} -->
        <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-100 flex justify-around text-center">
            <div>
                <p class="text-[10px] text-gray-400 uppercase tracking-wider">{{ __('unpaid_hours') }}</p>
                <p class="font-bold text-gray-700">{{ number_format($item->unpaid_hours, 1) }} س</p>
            </div>
            <div class="border-x border-gray-200 px-3">
                <p class="text-[10px] text-gray-400 uppercase tracking-wider">{{ __('pending_bookings_count') }}</p>
                <p class="font-bold text-orange-500">{{ $item->pending_bookings_count }}</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase tracking-wider">{{ __('pending_balance') }}</p>
                <p class="font-bold text-green-600">{{ number_format($item->unpaid_balance, 2) }}</p>
            </div>
        </div>

        <div class="mt-4 pt-4 border-t border-gray-100 flex gap-2">
            <button onclick="viewStaffBookings({{ $item->id }})" class="flex-1 px-3 py-2 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-lg text-xs font-medium transition text-center">
                <i class="fa fa-calendar ml-1"></i> {{ __('bookings_btn') }}
            </button>
            <button onclick="viewStaffBookings({{ $item->id }})" class="flex-1 px-3 py-2 bg-green-600 text-white hover:bg-green-700 rounded-lg text-xs font-medium transition text-center">
                <i class="fa fa-check-circle ml-1"></i> {{ __('review_pay_btn') }}
            </button>
        </div>
    </div>
    @empty
    <div class="col-span-3 bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center text-gray-400">
        <i class="fa fa-user-circle text-5xl mb-3 block"></i>
        <p>{{ __('no_staff_registered') }}</p>
    </div>
    @endforelse
</div>

<!-- {{ __('modal_container') }} -->
<div id="modal-container"></div>

<script>
function viewStaffBookings(staffId) {
    const url = `/dashboard/staff/${staffId}/bookings`;
    const container = document.getElementById('modal-container');

    if (typeof showCommonModal === "function") {
        showCommonModal(url, '{{ __('review_staff_dues') }}');
        return;
    }

    if (!container) return console.error('{{ __('modal_container_not_found') }}');

    fetch(url)
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            bindSalaryButton();
        }).catch(err => console.error('{{ __('data_load_error') }}:', err));
}

function bindSalaryButton() {
    var btn = document.getElementById('submit-salary-btn');
    if (!btn) return;

    btn.onclick = function(e) {
        e.preventDefault();
        if (this.disabled) return;

        var staffId = this.getAttribute('data-staff-id');
        var amountInput = document.getElementById('manual_payment_amount');
        var amount = amountInput ? parseFloat(amountInput.value) : 0;

        var self = this;

        function doPay() {
            var originalContent = self.innerHTML;
            self.disabled = true;
            self.innerHTML = '<i class="fa fa-spinner fa-spin"></i> {{ __('processing') }}';

            var formData = new URLSearchParams();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('amount', amount);

            fetch('/dashboard/staff/' + staffId + '/pay-salary', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString()
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    if (window.Swal) {
                        Swal.fire('{{ __('done_exclamation') }}', res.message, 'success').then(function() { location.reload(); });
                    } else {
                        alert(res.message);
                        location.reload();
                    }
                } else {
                    if (window.Swal) Swal.fire('{{ __('error_exclamation') }}', res.message, 'error');
                    else alert(res.message);
                    self.disabled = false;
                    self.innerHTML = originalContent;
                }
            })
            .catch(function(err) {
                alert('{{ __('server_connection_error') }}');
                console.error(err);
                self.disabled = false;
                self.innerHTML = originalContent;
            });
        }

        if (window.Swal) {
            Swal.fire({
                title: '{{ __('confirm_payment') }}',
                text: '{{ __('confirm_pay_amount') }} ' + amount + ' {{ __('sar_question') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '{{ __('yes_pay_now') }}',
                cancelButtonText: '{{ __('back') }}'
            }).then(function(result) {
                if (result.isConfirmed) doPay();
            });
        } else {
            if (confirm('{{ __('confirm_pay_amount') }} ' + amount + ' {{ __('sar_question') }}')) doPay();
        }
    };
}
</script>
@endsection
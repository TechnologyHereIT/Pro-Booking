<div class="space-y-6">
    <div class="bg-gray-50 rounded-xl p-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <p class="text-gray-500 text-sm mb-1">رقم العقد</p>
                <p class="text-xl font-bold">{{ $contract->contract_number }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm mb-1">قيمة العقد</p>
                <p class="text-xl font-bold text-primary">{{ $contract->total_amount }} ر.س</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm mb-1">تاريخ البداية</p>
                <p class="text-lg font-medium">{{ $contract->start_date->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm mb-1">تاريخ الانتهاء</p>
                <p class="text-lg font-medium">{{ $contract->end_date->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold mb-4">شروط وأحكام العقد</h3>
        <div class="bg-white border border-gray-200 rounded-xl p-6 whitespace-pre-line text-gray-700">
            {{ $contract->terms }}
        </div>
    </div>

    @if($contract->approval_status == 'pending')
    <div class="flex justify-center gap-4 pt-4">
        <form action="{{ route('dashboard.contracts.approve', $contract->id) }}" method="POST">
            @csrf
            <button type="submit" class="bg-green-500 text-white px-8 py-3 rounded-xl font-bold hover:bg-green-600 transition" onclick="return confirm('هل انت متأكد من الموافقة على هذا العقد؟')">
                <i class="fa fa-check ml-2"></i> موافقة على العقد
            </button>
        </form>
        <form action="{{ route('dashboard.contracts.reject', $contract->id) }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-8 py-3 rounded-xl font-bold hover:bg-red-600 transition" onclick="return confirm('هل انت متأكد من رفض هذا العقد؟')">
                <i class="fa fa-times ml-2"></i> رفض العقد
            </button>
        </form>
    </div>
    @else
    <div class="text-center pt-6">
        <div class="bg-{{ $contract->approval_status == 'approved' ? 'green' : 'red' }}-100 text-{{ $contract->approval_status == 'approved' ? 'green' : 'red' }}-700 py-4 px-8 rounded-xl inline-block">
            <i class="fa fa-{{ $contract->approval_status == 'approved' ? 'check' : 'times' }}-circle text-2xl ml-2"></i>
            <span class="font-bold text-lg">
                {{ $contract->approval_status == 'approved' ? '✅ تمت الموافقة على هذا العقد مسبقاً' : '❌ تم رفض هذا العقد مسبقاً' }}
            </span>
        </div>
    </div>
    @endif
</div>
<div class="bg-white rounded-3xl shadow-2xl p-10 mb-10">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold">العقود المنتظرة للموافقة</h2>
    </div>

    @if($contracts->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-gray-100">
                        <th class="py-4 text-right font-bold text-gray-700">رقم العقد</th>
                        <th class="py-4 text-right font-bold text-gray-700">القيمة</th>
                        <th class="py-4 text-right font-bold text-gray-700">تاريخ الارسال</th>
                        <th class="py-4 text-right font-bold text-gray-700">الحالة</th>
                        <th class="py-4 text-right font-bold text-gray-700">العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contracts as $contract)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-6 font-bold">{{ $contract->contract_number }}</td>
                        <td class="py-6 font-bold">{{ $contract->total_amount }} ر.س</td>
                        <td class="py-6">{{ $contract->sent_at->format('d/m/Y') }}</td>
                        <td class="py-6">
                            <span class="bg-{{ $contract->approval_status == 'pending' ? 'yellow' : ($contract->approval_status == 'approved' ? 'green' : 'red') }}-100 text-{{ $contract->approval_status == 'pending' ? 'yellow' : ($contract->approval_status == 'approved' ? 'green' : 'red') }}-600 px-4 py-1 rounded-full text-sm font-bold">
                                {{ $contract->approval_status == 'pending' ? 'في انتظار الموافقة' : ($contract->approval_status == 'approved' ? 'تم الموافقة' : 'تم الرفض') }}
                            </span>
                        </td>
                        <td class="py-6">
                            <div class="flex gap-2">
                                    <button type="button" class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg hover:bg-blue-200 transition" onclick="showContractModal({{ $contract->id }})">
                                        <i class="fa fa-eye"></i>
                                    </button>

                                @if($contract->approval_status == 'pending' && $contract->party_id == auth()->id())
                                <form action="{{ route('dashboard.contracts.approve', $contract->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-100 text-green-600 px-3 py-1 rounded-lg hover:bg-green-200 transition" onclick="return confirm('هل تريد الموافقة على هذا العقد؟')">
                                        <i class="fa fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('dashboard.contracts.reject', $contract->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-red-100 text-red-600 px-3 py-1 rounded-lg hover:bg-red-200 transition" onclick="return confirm('هل تريد رفض هذا العقد؟')">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-12 text-gray-500">
            <i class="fa fa-file-text-o text-4xl mb-4 text-gray-400"></i>
            <p>لا يوجد عقود منتظرة للموافقة حالياً</p>
        </div>
    @endif
</div>
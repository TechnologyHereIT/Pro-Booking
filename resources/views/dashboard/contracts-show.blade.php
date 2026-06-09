@extends('layouts.app')

@section('title', 'عرض تفاصيل العقد')

@section('content')
<section class="py-16">
    <div class="max-w-5xl mx-auto px-4">
        
        <div class="mb-12">
            <a href="{{ route('dashboard.contracts') }}" class="text-gray-500 hover:text-primary mb-4 inline-block">
                <i class="fa fa-arrow-right ml-2"></i> العودة الى قائمة العقود
            </a>
            <h1 class="text-3xl font-extrabold mb-2">تفاصيل العقد رقم {{ $contract->contract_number }}</h1>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-10">
            
            <div class="grid md:grid-cols-2 gap-8 mb-10 pb-10 border-b-2 border-gray-100">
                <div>
                    <h3 class="text-gray-500 mb-2">رقم العقد</h3>
                    <h2 class="text-2xl font-bold">{{ $contract->contract_number }}</h2>
                </div>
                <div>
                    <h3 class="text-gray-500 mb-2">حالة العقد</h3>
                    <span class="bg-{{ $contract->status == 'active' ? 'green' : ($contract->status == 'draft' ? 'yellow' : 'blue') }}-100 text-{{ $contract->status == 'active' ? 'green' : ($contract->status == 'draft' ? 'yellow' : 'blue') }}-600 px-4 py-2 rounded-full font-bold">
                        {{ $contract->status == 'active' ? 'نشط' : ($contract->status == 'draft' ? 'مسودة' : 'مكتمل') }}
                    </span>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-8 mb-10">
                <div>
                    <h3 class="text-gray-500 mb-2">الطرف الثاني</h3>
                    <h2 class="text-xl font-bold">{{ $contract->party->name }}</h2>
                    <p class="text-gray-600">{{ $contract->party_type == 'App\Models\User' && $contract->party->isStaff() ? 'عقد عمل موظف' : 'عقد مع شركة' }}</p>
                </div>
                <div>
                    <h3 class="text-gray-500 mb-2">قيمة العقد</h3>
                    <h2 class="text-2xl font-bold text-primary">{{ $contract->total_amount }} ر.س</h2>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-8 mb-10">
                <div>
                    <h3 class="text-gray-500 mb-2">تاريخ البداية</h3>
                    <h2 class="text-xl font-bold">{{ $contract->start_date->format('d/m/Y') }}</h2>
                </div>
                <div>
                    <h3 class="text-gray-500 mb-2">تاريخ الانتهاء</h3>
                    <h2 class="text-xl font-bold">{{ $contract->end_date->format('d/m/Y') }}</h2>
                </div>
            </div>

            <div class="mb-10">
                <h3 class="text-gray-500 mb-4">بنود وشروط العقد</h3>
                <div class="bg-gray-50 rounded-2xl p-8 text-gray-800 whitespace-pre-line">
                    {{ $contract->terms }}
                </div>
            </div>

            <div class="flex gap-4 justify-end">
                @if(!$contract->is_sent)
                <form action="{{ route('dashboard.contracts.send', $contract->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary px-8 py-3" onclick="return confirm('هل تريد ارسال هذا العقد للطرف الثاني للموافقة عليه؟')">
                        <i class="fa fa-paper-plane ml-2"></i> ارسال العقد للموافقة
                    </button>
                </form>
                @endif
                
                @if($contract->is_sent)
                <div class="bg-green-100 text-green-700 px-6 py-3 rounded-xl font-bold">
                    <i class="fa fa-check-circle ml-2"></i> تم ارسال العقد
                </div>
                @endif
                
                <form action="{{ route('dashboard.contracts.cancel', $contract->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-8 py-3 rounded-xl font-bold hover:bg-red-600 transition" onclick="return confirm('هل تريد الغاء هذا العقد؟')">
                        <i class="fa fa-times ml-2"></i> الغاء العقد
                    </button>
                </form>
            </div>

        </div>

    </div>
</section>
@endsection
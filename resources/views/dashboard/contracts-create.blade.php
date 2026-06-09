@extends('layouts.app')

@section('title', 'انشاء عقد جديد')

@section('content')
<section class="py-16">
    <div class="max-w-5xl mx-auto px-4">
        
        <div class="mb-12">
            <a href="{{ route('dashboard.contracts') }}" class="text-gray-500 hover:text-primary mb-4 inline-block">
                <i class="fa fa-arrow-right ml-2"></i> العودة الى قائمة العقود
            </a>
            <h1 class="text-3xl font-extrabold mb-2">انشاء عقد جديد</h1>
            <p class="text-gray-600 text-lg">تسجيل عقد الكتروني جديد مع احد الاطراف</p>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-10">
            <form action="{{ route('dashboard.contracts.store') }}" method="POST">
                @csrf

                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block font-bold mb-3 text-gray-700">الطرف الثاني</label>
                        <select name="party_id" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-primary focus:outline-none" required>
                            <option value="">اختر الطرف</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->isCompany() ? 'شركة' : 'موظف' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-3 text-gray-700">نوع الطرف</label>
                        <select name="party_type" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-primary focus:outline-none" required>
                            <option value="App\Models\User">مستخدم / موظف / شركة</option>
                        </select>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block font-bold mb-3 text-gray-700">المبلغ الاجمالي</label>
                        <input type="number" name="total_amount" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-primary focus:outline-none" required>
                    </div>
                    <div>
                        <label class="block font-bold mb-3 text-gray-700">تاريخ بداية العقد</label>
                        <input type="date" name="start_date" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-primary focus:outline-none" required>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block font-bold mb-3 text-gray-700">شروط واتفاقات العقد</label>
                    <textarea name="terms" rows="8" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-primary focus:outline-none" required placeholder="اكتب بنود وشروط العقد هنا...."></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary px-10 py-4 text-lg">
                        <i class="fa fa-save ml-2"></i> انشاء و حفظ العقد
                    </button>
                </div>

            </form>
        </div>

    </div>
</section>
@endsection
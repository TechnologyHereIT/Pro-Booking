@extends('layouts.staff')

@section('title', 'في انتظار الموافقة')
@section('header-title', 'في انتظار الموافقة')
@section('content')
<div class="flex items-center justify-center min-h-[60vh]">
    <div class="bg-white rounded-2xl shadow-xl p-12 text-center max-w-md">
        <div class="w-20 h-20 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-6">
            <i class="fa fa-clock-o text-4xl text-amber-500"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-3">في انتظار الموافقة</h2>
        <p class="text-gray-500 mb-6">تم استلام طلب تسجيلك بنجاح. سيتم مراجعة بياناتك من قبل المدير والموافقة على حسابك قريباً.</p>
        <div class="bg-amber-50 rounded-xl p-4 border border-amber-200">
            <p class="text-amber-700 text-sm"><i class="fa fa-info-circle ml-1"></i> يمكنك تسجيل الدخول مرة أخرى بعد موافقة المدير على حسابك</p>
        </div>
    </div>
</div>
@endsection
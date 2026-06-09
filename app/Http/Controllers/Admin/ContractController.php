<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::with('party', 'createdBy')->latest()->get();
        return view('dashboard.contracts', compact('contracts'));
    }

    public function create()
    {
        $users = \App\Models\User::where('is_approved', true)->get();
        return view('dashboard.contracts-create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'party_type' => 'required',
            'party_id' => 'required',
            'total_amount' => 'required|numeric',
            'start_date' => 'required|date',
            'terms' => 'required|string'
        ]);

        Contract::create([
            'party_type' => $request->party_type,
            'party_id' => $request->party_id,
            'terms' => $request->terms,
            'total_amount' => $request->total_amount,
            'start_date' => $request->start_date,
            'end_date' => now()->parse($request->start_date)->addYear(),
            'status' => 'draft',
            'created_by' => auth()->id()
        ]);

        return redirect()->route('dashboard.contracts')->with('success', 'تم انشاء العقد بنجاح');
    }

    public function show($id)
    {
        $contract = Contract::with('party')->findOrFail($id);
        return view('dashboard.contracts-show', compact('contract'));
    }

    public function print($id)
    {
        $contract = Contract::with('party')->findOrFail($id);
        return view('dashboard.contracts-print', compact('contract'));
    }

    public function download($id)
    {
        return back()->with('info', 'جاري اضافة خيار التحميل PDF قريباً');
    }

    public function cancel($id)
    {
        Contract::findOrFail($id)->update(['status' => 'terminated']);
        return back()->with('success', 'تم الغاء العقد بنجاح');
    }

    public function send($id)
    {
        $contract = Contract::findOrFail($id);
        $contract->update(['is_sent' => true, 'sent_at' => now()]);

        \Mail::raw("
            السلام عليكم ورحمة الله وبركاته
            
            تم ارسال عقد تعاون لك في نظام الحجز الذكي
            
            بيانات العقد:
            رقم العقد: {$contract->contract_number}
            قيمة العقد: {$contract->total_amount} ريال سعودي
            تاريخ البداية: {$contract->start_date->format('d/m/Y')}
            تاريخ الانتهاء: {$contract->end_date->format('d/m/Y')}
            
            يرجى تسجيل الدخول الى حسابك في المنصة ومراجعة العقد والموافقة عليه او رفضه
        ", function($message) use ($contract) {
            $message->to($contract->party->email)
                    ->subject('تم ارسال عقد جديد لك للمراجعة والموافقة');
        });

        return back()->with('success', 'تم ارسال العقد بنجاح');
    }

    public function getAjax($id)
    {
        $contract = Contract::findOrFail($id);
        return view('dashboard.contracts-ajax-view', compact('contract'));
    }
}
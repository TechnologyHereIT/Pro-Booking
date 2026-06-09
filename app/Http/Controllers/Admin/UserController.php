<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('dashboard.users', compact('users'));
    }

    public function review($id)
    {
        $user = User::with('city')->findOrFail($id);
        return view('dashboard.user-review', compact('user'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'price_per_hour' => 'required|numeric|min:20|max:500'
        ]);

        User::findOrFail($id)->update([
            'is_approved' => true,
            'price_per_hour' => $request->price_per_hour
        ]);
        
        return redirect()->route('dashboard.users')->with('success', 'تم قبول المستخدم وتحديد راتبه بنجاح');
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);

        \Mail::raw("
            السلام عليكم ورحمة الله وبركاته
            
            أهلاً بك {$user->name}
            
            نشكرك على اهتمامك بالانضمام لفريقنا، ولكن لسوء الحظ لم نتمكن من قبول طلبك في الوقت الحالي.
            
            سيتم حفظ بياناتك في قاعدة بياناتنا، وسنقوم بالتواصل معك حال توفرت فرص عمل مناسبة في المستقبل.
            
            نتمنى لك التوفيق في مسيرتك المهنية.
            
            مع خالص التحيات،
            فريق ادارة نظام الحجز الذكي
        ", function($message) use ($user) {
            $message->to($user->email)
                    ->subject('نتيجة طلب الانضمام');
        });

        $user->delete();

        return redirect()->route('dashboard.users')->with('success', 'تم رفض المستخدم وارسال رسالة الاعتذار بنجاح');
    }

    public function sendInterview(Request $request, $id)
    {
        $request->validate([
            'interview_date' => 'required|date|after_or_equal:today',
            'interview_time' => 'required'
        ]);

        $user = User::findOrFail($id);
        $interviewDate = \Carbon\Carbon::parse($request->interview_date)->translatedFormat('l d F Y');
        $interviewTime = date('h:i A', strtotime($request->interview_time));
        
        \Mail::raw("
            السلام عليكم ورحمة الله وبركاته
            
            أهلاً بك {$user->name}
            
            تمت مراجعة طلبك للتسجيل كموظف في نظامنا، ونود دعوتك لمقابلة شخصية بتاريخ:
            ✅ التاريخ: $interviewDate
            ✅ الوقت: $interviewTime
            
            الرجاء الحضور في مقر الشركة في الموعد المحدد.
            
            مع خالص التحيات،
            فريق ادارة نظام الحجز الذكي
        ", function($message) use ($user) {
            $message->to($user->email)
                    ->subject('دعوة لمقابلة شخصية - طلب الانضمام');
        });

        return back()->with('success', 'تم ارسال دعوة المقابلة بنجاح');
    }
}
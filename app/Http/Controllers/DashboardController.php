<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Booking;
use App\Models\FinancialTransaction;
use App\Notifications\NewBookingNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class DashboardController extends Controller
{


    public function index()
    {
        $user = auth()->user();

        if($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif($user->isCompany()) {
            return $this->companyDashboard();
        } elseif($user->isStaff()) {
            return $this->staffDashboard();
        }
    }

    public function adminDashboard()
    {
        $pendingUsers = User::where('is_approved', false)->with('city')->get();
        $allBookings = Booking::with(['user', 'office.city', 'staff'])->latest()->get();
        
        // احصائيات حقيقية من قاعدة البيانات
        $stats = [
            'total_users' => User::count(),
            'pending_users' => $pendingUsers->count(),
            'offices' => \App\Models\Office::count(),
            'bookings' => Booking::count(),
            'total_income' => \App\Models\FinancialTransaction::where('type', 'income')->sum('amount'),
            'active_contracts' => \App\Models\Contract::where('status', 'active')->count(),
            'pending_transactions' => \App\Models\FinancialTransaction::where('status', 'pending')->count(),
        ];

        // بيانات الرسم البياني الحقيقية للاخر 6 اشهر
        $chartData = [];
        for($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $chartData['labels'][] = $month->translatedFormat('F');
            $chartData['income'][] = \App\Models\FinancialTransaction::where('type', 'income')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');
            $chartData['expense'][] = \App\Models\FinancialTransaction::where('type', 'expense')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');
        }
        $chartData['labels'] = array_reverse($chartData['labels']);
        $chartData['income'] = array_reverse($chartData['income']);
        $chartData['expense'] = array_reverse($chartData['expense']);

        // بيانات الرسوم البيانية الإضافية
        $topOfficesData = Booking::selectRaw('office_id, COUNT(*) as count')
            ->with('office')
            ->groupBy('office_id')
            ->orderByDesc('count')
            ->limit(5)
            ->get();
        
        $topOffices = [
            'labels' => $topOfficesData->map(function($item) {
                return $item->office ? $item->office->name : 'Unknown';
            })->toArray(),
            'values' => $topOfficesData->pluck('count')->toArray()
        ];
        
        $topServicesData = DB::table('booking_service')
            ->join('services', 'booking_service.service_id', '=', 'services.id')
            ->selectRaw('services.name, COUNT(*) as count')
            ->groupBy('booking_service.service_id')
            ->orderByDesc('count')
            ->limit(6)
            ->get();
        
        $topServices = [
            'labels' => $topServicesData->pluck('name')->toArray(),
            'values' => $topServicesData->pluck('count')->toArray()
        ];

        // اخر الاحداث
        $latestUsers = User::with('city')->latest()->take(5)->get();
        $latestBookings = Booking::with(['user', 'office.city', 'staff'])->latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'pendingUsers', 
            'allBookings',
            'stats',
            'chartData',
            'latestUsers',
            'latestBookings',
            'topOffices',
            'topServices'
        ));
    }

    public function calendar()
    {
        $bookings = Booking::with(['user', 'office'])
            ->where('status', '!=', 'cancelled')
            ->get()
            ->map(function($booking) {
                return [
                    'id' => $booking->id,
                    'title' => ($booking->user->company_name ?? $booking->customer_name) . " - " . $booking->office->name,
                    'start' => $booking->start_at->toIso8601String(),
                    'end' => $booking->start_at->addHours($booking->duration_hours)->toIso8601String(),
                    'color' => $booking->status == 'completed' ? '#10B981' : ($booking->status == 'confirmed' ? '#3B82F6' : '#F59E0B'),
                    'url' => route('dashboard.bookings') // يمكن توجيهه لصفحة تفاصيل الحجز لاحقاً
                ];
            });

        return view('dashboard.calendar', compact('bookings'));
    }

    public function companyDashboard()
    {
        $bookings = Booking::where('user_id', auth()->id())->with('office', 'staff')->latest()->get();
        $contracts = \App\Models\Contract::where('party_id', auth()->id())->where('is_sent', true)->latest()->get();
        
        return view('dashboard.company', compact('bookings', 'contracts'));
    }

    public function companyFinance()
    {
        if(!auth()->user()->isCompany()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }

        $user = auth()->user();

        // احصائيات مالية للشركة
        $totalBookings = Booking::where('user_id', $user->id)->where('status', 'completed')->count();
        $totalIncome = \App\Models\FinancialTransaction::where('user_id', $user->id)->where('type', 'income')->sum('amount');
        $totalExpense = \App\Models\FinancialTransaction::where('user_id', $user->id)->where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;

        // الحجوزات الحديثة
        $recentBookings = Booking::where('user_id', $user->id)->with('office', 'staff')->latest()->take(10)->get();

        // المعاملات الأخيرة
        $recentTransactions = \App\Models\FinancialTransaction::where('user_id', $user->id)->latest()->take(20)->get();

        // العقود النشطة
        $contracts = \App\Models\Contract::where('party_id', $user->id)->where('is_sent', true)->where('status', 'active')->latest()->get();

        return view('dashboard.company-finance', compact(
            'totalBookings',
            'totalIncome',
            'totalExpense',
            'netBalance',
            'recentBookings',
            'recentTransactions',
            'contracts'
        ));
    }

    public function companyWallet()
    {
        if(!auth()->user()->isCompany()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }

        $wallet = \App\Models\Wallet::getForUser(auth()->id());
        $transactions = $wallet->transactions()->latest()->take(50)->get();

        return view('dashboard.company-wallet', compact('wallet', 'transactions'));
    }

    public function addFundsToWallet(Request $request)
    {
        if(!auth()->user()->isCompany()) {
            return abort(403, 'ليس لديك صلاحية');
        }

        $request->validate([
            'amount' => 'required|numeric|min:10',
            'payment_method' => 'required|in:moyasar,bank_transfer'
        ]);

        $amount = $request->amount;

        if($request->payment_method == 'moyasar') {
            // توجيه إلى بوابة الدفع
            return redirect()->away('https://api.moyasar.com/v1/payments.html?' . http_build_query([
                'publishable_api_key' => config('services.moyasar.publishable_key'),
                'amount' => $amount * 100,
                'currency' => 'SAR',
                'description' => 'إضافة رصيد للمحفظة',
                'metadata[user_id]' => auth()->id(),
                'callback_url' => route('payments.wallet.callback')
            ]));
        } else {
            // طلب تحويل بنكي
            return back()->with('info', 'تم استلام طلبك. سيتم إضافة الرصيد بعد تأكيد التحويل البنكي.');
        }
    }

    public function staffFinance()
    {
        if(!auth()->user()->isStaff()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }

        $user = auth()->user();
        
        // احصائيات مالية للموظف
        $totalBookings = Booking::whereHas('staff', function($query) {
            $query->where('staff_id', auth()->id());
        })->where('status', 'completed')->count();
        
        $totalIncome = \App\Models\FinancialTransaction::where('user_id', auth()->id())->where('type', 'income')->sum('amount');
        $totalExpense = \App\Models\FinancialTransaction::where('user_id', auth()->id())->where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;
        
        // ساعات العمل لهذا الشهر
        $currentMonth = now()->month;
        $currentYear = now()->year;
        
        $workedHours = Booking::whereHas('staff', function($query) {
            $query->where('staff_id', auth()->id());
        })
        ->whereMonth('start_at', now()->month)
        ->whereYear('start_at', now()->year)
        ->where('status', 'completed')
        ->sum('duration_hours');
        
        $monthlyEarnings = $workedHours * auth()->user()->price_per_hour;
        
        // الحجوزات الأخيرة
        $recentBookings = Booking::whereHas('staff', function($query) {
            $query->where('staff_id', auth()->id());
        })->with('office', 'user')->latest()->take(10)->get();
        
        // المعاملات الأخيرة
        $recentTransactions = \App\Models\FinancialTransaction::where('user_id', auth()->id())->latest()->take(20)->get();
        
        // رواتب تم استلامها
        $paidSalaries = \App\Models\FinancialTransaction::where('user_id', auth()->id())
            ->where('type', 'income')
            ->where('description', 'like', '%راتب%')
            ->sum('amount');
        
        return view('dashboard.staff-finance', compact(
            'totalBookings',
            'totalIncome',
            'totalExpense',
            'netBalance',
            'workedHours',
            'monthlyEarnings',
            'recentBookings',
            'recentTransactions',
            'paidSalaries'
        ));
    }

    public function staffDashboard()
    {
        $user = auth()->user();
        
        // اذا الموظف غير موافق عليه يظهر رسالة الانتظار فقط
        if(!$user->is_approved) {
            return view('dashboard.staff-pending');
        }

        $bookings = Booking::whereHas('staff', function($query) {
            $query->where('staff_id', auth()->id());
        })->with('user', 'office')->latest()->get();
        
        $contracts = \App\Models\Contract::where('party_id', auth()->id())->where('is_sent', true)->latest()->get();
        
        return view('dashboard.staff-dashboard', compact('bookings', 'contracts'));
    }

    public function approveUser(Request $request, $id)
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

    public function rejectUser($id)
    {
        $user = User::findOrFail($id);

        // ارسال رسالة رفض الطلب الى البريد الالكتروني للموظف
        \Mail::raw("
            السلام عليكم ورحمة الله وبركاته
            
            أهلاً بك $user->name
            
            نشكرك على اهتمامك بالانضمام لفريقنا، ولكن لسوء الحظ لم نتمكن من قبول طلبك في الوقت الحالي.
            
            سيتم حفظ بياناتك في قاعدة بياناتنا، وسنقوم بالتواصل معك حال توفرت فرص عمل مناسبة في المستقبل.
            
            نتمنى لك التوفيق في مسيرتك المهنية.
ل            
            مع خالص التحيات،
            فريق ادارة نظام الحجز الذكي
        ", function($message) use ($user) {
            $message->to($user->email)
                    ->subject('نتيجة طلب الانضمام');
        });

        // حذف المستخدم من قاعدة البيانات ومنع الوصول للنظام
        $user->delete();

        return redirect()->route('dashboard.users')->with('success', 'تم رفض المستخدم وارسال رسالة الاعتذار بنجاح');
    }

    public function users()
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }
        
        $users = User::latest()->get();
        return view('dashboard.users', compact('users'));
    }

    public function reviewUser($id)
    {
        $user = User::with('city')->findOrFail($id);
        return view('dashboard.user-review', compact('user'));
    }

    public function sendInterviewNotification(Request $request, $id)
    {
        $request->validate([
            'interview_date' => 'required|date|after_or_equal:today',
            'interview_time' => 'required'
        ]);

        $user = User::findOrFail($id);
        $interviewDate = \Carbon\Carbon::parse($request->interview_date)->translatedFormat('l d F Y');
        $interviewTime = date('h:i A', strtotime($request->interview_time));
        
        // ارسال رسالة البريد الالكتروني
        \Mail::raw("
            السلام عليكم ورحمة الله وبركاته
            
            أهلاً بك $user->name
            
            تمت مراجعة طلبك للتسجيل كموظف في نظامنا، ونود دعوتك لمقابلة شخصية بتاريخ:
            ✅ التاريخ: $interviewDate
            ✅ الوقت: $interviewTime
            
            الرجاء الحضور في مقر الشركة في الموعد المحدد، مع احضار اي مستندات اضافية تريدها.
            
            يمكنك الرد على هذا البريد في حال وجود اي استفسار.
            
            مع خالص التحيات،
            فريق ادارة نظام الحجز الذكي
        ", function($message) use ($user) {
            $message->to($user->email)
                    ->subject('دعوة لمقابلة شخصية - طلب الانضمام');
        });

        return back()->with('success', 'تم ارسال دعوة المقابلة الشخصية بنجاح الى البريد الالكتروني للموظف بتاريخ '.$interviewDate.' الساعة '.$interviewTime);
    }

    public function offices()
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }
        
        $offices = \App\Models\Office::with('city')->latest()->get();
        $cities = \App\Models\City::all();
        return view('dashboard.offices', compact('offices', 'cities'));
    }

    public function editOffice($id)
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية');
        }
        
        $office = \App\Models\Office::findOrFail($id);
        return response()->json($office);
    }
    
    public function storeOffice(Request $request)
    {
        // استبدال هذا بمنطق Form Request
        // if(!auth()->user()->isAdmin()) { return abort(403); }
        // $request->validate([...]);
        // استخدم App\Http\Requests\StoreOfficeRequest بدلاً من Request
        $this->authorize('create', Office::class); // استخدام Policies للتحقق من الصلاحية
        $validatedData = $request->validated(); // البيانات التي تم التحقق منها من Form Request
        
        $data = $validatedData;
        
        if(request()->hasFile('image')) {
            $imagePath = request()->file('image')->store('offices', 'public');
            $data['image'] = $imagePath;
        }
        
        \App\Models\Office::create($data);
        
        return back()->with('success', 'تم اضافة المكتب بنجاح');
    }
    
    public function updateOffice(Request $request, $id)
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية');
        }
        
        $office = \App\Models\Office::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:5120'
        ]);
        
        $data = $request->only('name', 'city_id', 'capacity', 'price_per_hour', 'description');
        
        if($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('offices', 'public');
            $data['image'] = $imagePath;
        }
        
        $office->update($data);
        
        return back()->with('success', 'تم تحديث بيانات المكتب بنجاح');
    }
    
    public function deleteOffice($id)
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية');
        }
        
        $office = \App\Models\Office::findOrFail($id);
        $office->delete();
        
        return back()->with('success', 'تم حذف المكتب بنجاح');
    }

    public function staff()
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }
        
        $staffList = User::where('role', 'staff')
            ->where('is_approved', true)
            ->with('city')
            ->latest()
            ->get()
            ->map(function($staff) {
                // حساب الإحصائيات المالية لكل موظف لعرضها في القائمة الرئيسية
                $unpaidStats = \DB::table('booking_staff')
                    ->join('bookings', 'booking_staff.booking_id', '=', 'bookings.id')
                    ->join('ratings', function($join) { // Inner Join لضمان وجود تقييم حصراً
                        $join->on('ratings.booking_id', '=', 'bookings.id')
                             ->on('ratings.rateable_id', '=', 'booking_staff.staff_id')
                             ->where('ratings.rateable_type', '=', 'App\Models\User');
                    })
                    ->where('booking_staff.staff_id', $staff->id)
                    ->where('booking_staff.is_salary_paid', false)
                    ->where('bookings.status', 'completed')
                    ->select(
                        \DB::raw('SUM(COALESCE(booking_staff.actual_hours, bookings.duration_hours)) as total_hours'),
                        \DB::raw('COUNT(bookings.id) as bookings_count')
                    )
                    ->first();

                $staff->unpaid_hours = $unpaidStats->total_hours ?? 0;
                $staff->unpaid_balance = $staff->unpaid_hours * $staff->price_per_hour;
                $staff->pending_bookings_count = $unpaidStats->bookings_count ?? 0;
                $staff->has_unrated_bookings = false; // لم تعد هناك حاجة لها لأننا لا نجلب إلا المقيم
                return $staff;
            });
            
        return view('dashboard.staff', [
            'staff' => $staffList
        ]);
    }

    public function bookings()
    {
        if(auth()->user()->isAdmin()) {
            $bookings = \App\Models\Booking::with('user', 'office', 'staff')->latest()->get();
        } elseif(auth()->user()->isCompany()) {
            $bookings = \App\Models\Booking::where('user_id', auth()->id())->with('office', 'staff')->latest()->get();
        } else {
            $bookings = \App\Models\Booking::whereHas('staff', function($query) {
                $query->where('staff_id', auth()->id());
            })->with('user', 'office')->latest()->get();
        }
        
        return view('dashboard.bookings', compact('bookings'));
    }
    
    public function reviewBooking($id)
    {
        $booking = \App\Models\Booking::with('staff')->findOrFail($id);
        
        if($booking->user_id != auth()->id()) {
            return abort(403);
        }
        
        return view('dashboard.review-booking', compact('booking'));
    }
    
    public function submitReview(Request $request, $id)
    {
        $booking = \App\Models\Booking::findOrFail($id);

        if($booking->user_id != auth()->id()) {
            return abort(403);
        }

        // التحقق من الدفع قبل إنهاء الحجز
        if(!$this->isBookingPaid($booking)) {
            return back()->with('error', '⚠️ لا يمكن إنهاء الحجز قبل الدفع. يجب إتمام عملية الدفع أولاً.');
        }

        $request->validate([
            'staff.*.actual_hours' => 'required|numeric|min:0|max:24',
            'staff.*.rating' => 'required|integer|min:1|max:5',
            'staff.*.comment' => 'nullable|string|max:1000'
        ]);

        foreach($request->staff as $staffId => $data) {
            // تحديث جدول booking_staff
            $booking->staff()->updateExistingPivot($staffId, [
                'actual_hours' => $data['actual_hours'],
                'rating' => $data['rating'],
                'review_comment' => $data['comment'],
                'reviewed_at' => now()
            ]);

            // تخزين التقييم في جدول ratings
            try {
                $rating = \App\Models\Rating::updateOrCreate(
                    [
                        'booking_id' => $booking->id,
                        'user_id' => auth()->id(),
                        'rateable_id' => $staffId,
                        'rateable_type' => \App\Models\User::class
                    ],
                    [
                        'rating' => $data['rating'],
                        'review' => $data['comment']
                    ]
                );
                \Log::info('Rating saved successfully:', ['rating_id' => $rating->id, 'staff_id' => $staffId]);
            } catch (\Exception $e) {
                \Log::error('Failed to save rating:', ['error' => $e->getMessage(), 'staff_id' => $staffId]);
            }
        }

        $booking->update(['status' => 'completed', 'completed_at' => now()]);

        return redirect()->route('dashboard.bookings')->with('success', '✅ تم حفظ التقييمات وتم اضافة المبلغ الى الايرادات بنجاح');
    }

    public function settings()
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }
        
        return view('dashboard.settings');
    }

    public function staffTasks()
    {
        $bookings = Booking::whereHas('staff', function($query) {
            $query->where('staff_id', auth()->id());
        })->with('user', 'office')->latest()->get();

        $tasks = collect([]); // will be implemented later

        return view('dashboard.staff-tasks', compact('bookings', 'tasks'));
    }

    public function staffSchedule()
    {
        $bookings = Booking::whereHas('staff', function($query) {
            $query->where('staff_id', auth()->id());
        })->with('user', 'office')->latest()->get();

        return view('dashboard.staff-schedule', compact('bookings'));
    }

    public function staffSettings()
    {
        return view('dashboard.staff-settings');
    }

    public function saveStaffSettings(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.auth()->id(),
            'phone' => 'required|string|max:20'
        ]);

        auth()->user()->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone
        ]);

        return back()->with('success', 'تم حفظ التغييرات بنجاح');
    }

    public function changeStaffPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed'
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة']);
        }

        auth()->user()->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'تم تغيير كلمة المرور بنجاح');
    }
    
    public function adminSettings()
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }
        
        return view('dashboard.settings');
    }

    public function saveAdminSettings(Request $request)
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية');
        }
        
        // حفظ جميع الاعدادات في قاعدة البيانات
        $settings = $request->except(['_token', 'smtp_password']);
        
        foreach ($settings as $key => $value) {
            \App\Models\Setting::set($key, $value);
        }
        
        // حفظ كلمة مرور SMTP فقط اذا كانت غير فارغة
        if($request->filled('smtp_password')) {
            \App\Models\Setting::set('smtp_password', $request->smtp_password);
        }
        
        // تحديث ملف .env لاعدادات SMTP
        if($request->has('smtp_host')) {
            $this->updateEnvValue('MAIL_HOST', $request->smtp_host);
        }
        if($request->has('smtp_port')) {
            $this->updateEnvValue('MAIL_PORT', $request->smtp_port);
        }
        if($request->has('smtp_username')) {
            $this->updateEnvValue('MAIL_USERNAME', $request->smtp_username);
        }
        if($request->filled('smtp_password')) {
            $this->updateEnvValue('MAIL_PASSWORD', $request->smtp_password);
        }
        
        // مسح الكاش
        \Artisan::call('cache:clear');
        \Artisan::call('config:clear');
        
        return back()->with('success', '✅ تم حفظ جميع الاعدادات بنجاح');
    }

    public function companySettings()
    {
        if(!auth()->user()->isCompany()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }
        
        return view('dashboard.company-settings');
    }

    public function saveCompanySettings(Request $request)
    {
        if(!auth()->user()->isCompany()) {
            return abort(403, 'ليس لديك صلاحية');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.auth()->id(),
            'phone' => 'required|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'commercial_registration' => 'nullable|string|max:100',
            'company_address' => 'nullable|string|max:500',
            'contact_person' => 'nullable|string|max:255'
        ]);

        // للشركات فقط: لا تسمح بتغيير اسم الشركة ورقم السجل التجاري
        $allowedFields = [
            'name', 'email', 'phone', 
            'company_address', 'contact_person'
        ];
        
        // فقط الادمن يستطيع تعديل اسم الشركة ورقم السجل
        if(auth()->user()->isAdmin()) {
            $allowedFields[] = 'company_name';
            $allowedFields[] = 'commercial_registration';
        }

        auth()->user()->update($request->only($allowedFields));

        return back()->with('success', '✅ تم حفظ بيانات الشركة بنجاح');
    }
    
    protected function updateEnvValue($key, $value)
    {
        $path = base_path('.env');

        if (file_exists($path)) {
            $content = file_get_contents($path);
            $content = preg_replace("/^{$key}=.*$/m", "{$key}={$value}", $content);
            file_put_contents($path, $content);
        }
    }

    /**
     * التحقق من أن الحجز مدفوع
     */
    private function isBookingPaid($booking)
    {
        return \App\Models\Payment::where('booking_id', $booking->id)
            ->where('status', 'paid')
            ->exists();
    }

    /**
     * التحقق من أن جميع الموظفين تم تقييمهم
     */
    private function areAllStaffReviewed($booking)
    {
        $staffCount = $booking->staff()->count();
        if($staffCount == 0) return true;

        $reviewedCount = $booking->staff()
            ->wherePivotNotNull('rating')
            ->wherePivotNotNull('actual_hours')
            ->count();

        return $staffCount == $reviewedCount;
    }

    public function contracts()
    {
        if(auth()->user()->isAdmin()) {
            $contracts = \App\Models\Contract::with('party', 'createdBy')->latest()->get();
        } else {
            $contracts = \App\Models\Contract::where('party_id', auth()->id())->where('is_sent', true)->latest()->get();
        }
        
        return view('dashboard.contracts', compact('contracts'));
    }

    public function finance()
    {
        // للادمن فقط
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }
        
        // احصائيات عامة
        $totalIncome = \App\Models\FinancialTransaction::where('type', 'income')->sum('amount');
        $totalExpense = \App\Models\FinancialTransaction::where('type', 'expense')->sum('amount');
        $netProfit = $totalIncome - $totalExpense;
        $pendingTransactions = \App\Models\FinancialTransaction::where('status', 'pending')->count();
        $netProfit = $totalIncome - $totalExpense;
        
        // جلب الموظفين النشطين مع ساعات العمل الفعلية لهذا الشهر
        $activeStaff = \App\Models\User::where('role', 'staff')
            ->where('is_approved', true)
            ->with(['city', 'bookings' => function($q) {
                $q->where('status', 'completed')
                  ->wherePivot('is_salary_paid', false);
            }])
            ->get()
            ->map(function($staff) {
                // حساب الساعات بناءً على التقييم الفعلي (actual_hours) أو مدة الحجز
                $unpaidBookings = $staff->bookings;
                
                $workedHours = $unpaidBookings->sum(function($booking) {
                    return $booking->pivot->actual_hours ?? $booking->duration_hours;
                });
                
                $staff->worked_hours = $workedHours;
                $staff->total_salary = $workedHours * $staff->price_per_hour;
                
                return $staff;
            });
        
        // جلب البيانات الاخرى
        $transactions = \App\Models\FinancialTransaction::latest()->take(50)->get()
            ->map(function($transaction) {
                // تصحيح حالة المعاملة قبل العرض
                if(!in_array($transaction->status, ['pending', 'paid', 'cancelled', 'failed'])) {
                    $transaction->status = 'paid';
                }
                return $transaction;
            });
        $usersWithBank = \App\Models\User::whereNotNull('iban')
            ->orWhereNotNull('bank_name')
            ->get();
        $contracts = \App\Models\Contract::where('status', 'active')->get();

        return view('dashboard.finance', compact(
            'totalIncome',
            'totalExpense',
            'netProfit',
            'pendingTransactions',
            'transactions',
            'usersWithBank',
            'contracts',
            'activeStaff'
        ));
    }

    public function storeTransaction(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'date' => 'required|date',
        ]);

        \App\Models\FinancialTransaction::create([
            'description' => $request->title,
            'type' => $request->type,
            'amount' => $request->amount,
            'notes' => $request->description,
            'due_date' => $request->date,
            'status' => 'paid',
            'user_id' => auth()->id(),
            'transactionable_id' => 0,
            'transactionable_type' => 'manual',
        ]);

        return back()->with('success', 'تم اضافة المعاملة المالية بنجاح');
    }

    public function myFinance()
    {
        $wallet = \App\Models\Wallet::getForUser(auth()->id());
        $transactions = $wallet->transactions()->latest()->take(50)->get();
        
        return view('dashboard.my-finance', compact('wallet', 'transactions'));
    }

    public function updateBankDetails(Request $request)
    {
        $request->validate([
            'bank_account_name' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:50',
            'iban' => 'nullable|string|max:34',
        ]);

        auth()->user()->update([
            'bank_account_name' => $request->bank_account_name,
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'iban' => $request->iban,
        ]);

        return back()->with('success', 'تم حفظ المعلومات البنكية بنجاح');
    }

    public function createContract()
    {
        $users = \App\Models\User::where('is_approved', true)->get();
        return view('dashboard.contracts-create', compact('users'));
    }

    public function storeContract(Request $request)
    {
        $request->validate([
            'party_type' => 'required',
            'party_id' => 'required',
            'total_amount' => 'required|numeric',
            'start_date' => 'required|date',
            'terms' => 'required|string'
        ]);

        \App\Models\Contract::create([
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

    public function showContract($id)
    {
        $contract = \App\Models\Contract::with('party')->findOrFail($id);
        
        // التحقق من الصلاحيات: الادمن فقط
        if(!auth()->user()->isAdmin()) {
            return abort(403, 'ليس لديك صلاحية دخول هذه الصفحة');
        }

        return view('dashboard.contracts-show', compact('contract'));
    }

    public function printContract($id)
    {
        $contract = \App\Models\Contract::with('party')->findOrFail($id);
        return view('dashboard.contracts-print', compact('contract'));
    }

    public function downloadContract($id)
    {
        return back()->with('info', 'جاري اضافة خيار التحميل PDF قريباً');
    }

    public function cancelContract($id)
    {
        \App\Models\Contract::findOrFail($id)->update([
            'status' => 'terminated'
        ]);

        return back()->with('success', 'تم الغاء العقد بنجاح');
    }

    public function sendContract($id)
    {
        $contract = \App\Models\Contract::findOrFail($id);
        $contract->update([
            'is_sent' => true,
            'sent_at' => now()
        ]);

        // ارسال العقد بالبريد الالكتروني للطرف الثاني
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

        return back()->with('success', 'تم ارسال العقد للطرف الثاني بالبريد الالكتروني بنجاح');
    }

    /**
     * إرسال رمز OTP لتوقيع العقد
     */
    public function sendContractOtp($id)
    {
        $contract = \App\Models\Contract::findOrFail($id);
        
        if($contract->party_id != auth()->id()) {
            return response()->json(['success' => false, 'message' => 'غير مصرح لك'], 403);
        }

        $otp = rand(100000, 999999);
        $contract->update([
            'otp_code' => (string)$otp,
            'otp_expires_at' => now()->addMinutes(15)
        ]);

        try {
            \Mail::raw("رمز التحقق الخاص بتوقيع العقد الإلكتروني رقم {$contract->contract_number} هو: {$otp}. صالح لمدة 15 دقيقة.", function($message) use ($contract) {
                $message->to(auth()->user()->email)
                        ->subject('توقيع العقد الإلكتروني - رمز التحقق');
            });
            return response()->json(['success' => true, 'message' => 'تم إرسال الرمز إلى بريدك الإلكتروني بنجاح']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'فشل إرسال البريد: ' . $e->getMessage()]);
        }
    }

    public function approveContract($id)
    {
        $contract = \App\Models\Contract::findOrFail($id);
        
        // التأكد انه يمكن للموافق عليه فقط ان يوافق
        if($contract->party_id != auth()->id()) {
            return back()->with('error', 'ليس لديك صلاحية الموافقة على هذا العقد');
        }

        // التحقق من الـ OTP
        if (request()->filled('otp_code')) {
            if ($contract->otp_code !== request('otp_code') || now()->gt($contract->otp_expires_at)) {
                return back()->with('error', 'رمز التحقق غير صحيح أو منتهي الصلاحية');
            }
        } else {
            return back()->with('error', 'يرجى إدخال رمز التحقق أولاً');
        }

        $contract->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
            'status' => 'active'
        ]);

        return back()->with('success', 'تم الموافقة على العقد بنجاح');
    }

    public function rejectContract($id)
    {
        $contract = \App\Models\Contract::findOrFail($id);
        
        // التأكد انه يمكن للموافق عليه فقط ان يرفض
        if($contract->party_id != auth()->id()) {
            return back()->with('error', 'ليس لديك صلاحية الرفض على هذا العقد');
        }

        $contract->update([
            'approval_status' => 'rejected'
        ]);

        return back()->with('success', 'تم رفض العقد');
    }

    public function getContractAjax($id)
    {
        $contract = \App\Models\Contract::findOrFail($id);
        
        // التحقق من الصلاحيات: الطرف الثاني فقط
        if($contract->party_id != auth()->id()) {
            return response('ليس لديك صلاحية عرض هذا العقد', 403);
        }

        return view('dashboard.contracts-ajax-view', compact('contract'));
    }

    public function getStaffBookings($staffId)
    {
        if(!auth()->user()->isAdmin()) {
            return abort(403);
        }

        $staff = User::findOrFail($staffId);
        
        $bookings = \DB::table('booking_staff')
            ->where('staff_id', $staffId)
            ->where('booking_staff.is_salary_paid', false) // إظهار ما لم يدفع فقط للمراجعة قبل الصرف
            ->join('bookings', 'booking_staff.booking_id', '=', 'bookings.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->join('offices', 'bookings.office_id', '=', 'offices.id')
            ->join('ratings', function($join) {
                $join->on('ratings.booking_id', '=', 'bookings.id')
                     ->on('ratings.rateable_id', '=', 'booking_staff.staff_id')
                     ->where('ratings.rateable_type', '=', 'App\Models\User');
            })
            ->select(
                'bookings.id',
                'bookings.booking_number',
                'bookings.start_at',
                'bookings.duration_hours',
                'ratings.rating',
                'booking_staff.actual_hours',
                'ratings.review as review_comment',
                'users.company_name as company_name',
                'users.name as company_owner',
                'offices.name as office_name'
            )
            ->latest('bookings.start_at')
            ->get();

        // حساب الإجمالي المقترح لإظهاره في التصميم الجديد
        $suggestedHours = $bookings->sum(fn($b) => $b->actual_hours ?? $b->duration_hours);
        $suggestedAmount = $suggestedHours * $staff->price_per_hour;

        return view('dashboard.ajax.staff-bookings', compact('staff', 'bookings', 'suggestedHours', 'suggestedAmount'));
    }
    
    public function completeBooking(Request $request, $bookingId)
    {
        if(!auth()->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'ليس لديك صلاحية'], 403);
        }
        
        $booking = Booking::findOrFail($bookingId);
        
        if($booking->status == 'completed') {
            return response()->json(['success' => false, 'message' => 'هذا الحجز مكتمل بالفعل']);
        }
        
        try {
            \DB::beginTransaction();
            
            // ✅ تحديث حالة الحجز الى مكتمل
            $booking->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);
            
            \DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => '✅ تم انهاء الحجز بنجاح وتم اضافة المبلغ الى الايرادات تلقائياً'
            ]);
            
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'حدث خطاء اثناء انهاء الحجز']);
        }
    }


    /**
     * تحديث حالة الحجز (AJAX)
     */
    public function updateBookingStatus(Request $request, $bookingId)
    {
        if(!auth()->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'ليس لديك صلاحية'], 403);
        }
        
        $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled'
        ]);
        
        $booking = Booking::with('office')->findOrFail($bookingId);
        $newStatus = $request->status;
        
        // التحقق من صحة تغيير الحالة
        $validTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
        ];
        
        if(!in_array($newStatus, $validTransitions[$booking->status] ?? [])) {
            return response()->json([
                'success' => false, 
                'message' => 'لا يمكن تغيير الحالة من "'.$booking->status.'" الى "'.$newStatus.'"'
            ]);
        }
        
        try {
            \DB::beginTransaction();
            
            $updateData = ['status' => $newStatus];
            
            // اذا تم إنهاء الحجز، تسجل وقت الانتهاء
            if($newStatus == 'completed') {
                $updateData['completed_at'] = now();
            }
            
            $booking->update($updateData);
            
            \DB::commit();
            
            $statusLabels = [
                'confirmed' => 'مؤكد ✅',
                'completed' => 'مكتمل ✅',
                'cancelled' => 'ملغي ❌'
            ];
            
            return response()->json([
                'success' => true, 
                'message' => 'تم تحديث حالة الحجز الى '.$statusLabels[$newStatus]
            ]);
            
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء تحديث الحالة']);
        }
    }

    public function payStaffSalary(Request $request, $staffId)
    {
        if(!auth()->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'ليس لديك صلاحية'], 403);
        }

        $request->validate([
            'amount' => 'nullable|numeric|min:0'
        ]);
        
        // التأكد من الحصول على المعرف الرقمي للموظف (يدعم تمرير ID أو كائن User)
        $staff = $staffId instanceof User ? $staffId : User::findOrFail($staffId);
        $id = $staff->id;
        
        $currentMonth = now()->month;
        $currentYear = now()->year;
        
        // حساب الساعات الغير مدفوعة لهذا الشهر
        $unpaidBookings = \DB::table('booking_staff')
            ->join('bookings', 'booking_staff.booking_id', '=', 'bookings.id')
            ->join('ratings', function($join) { // تشديد الربط لضمان التقييم
                $join->on('ratings.booking_id', '=', 'bookings.id')
                     ->on('ratings.rateable_id', '=', 'booking_staff.staff_id')
                     ->where('ratings.rateable_type', '=', \App\Models\User::class);
            })
            ->where('booking_staff.staff_id', $id)
            ->where('booking_staff.is_salary_paid', false)
            ->where('bookings.status', 'completed') // قيد الأمان: الحجوزات المكتملة فقط
            ->select('booking_staff.booking_id', 'ratings.rating', 'booking_staff.actual_hours', 'bookings.duration_hours')
            ->get();
            
        if($unpaidBookings->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'لا يوجد حجوزات مكتملة وجاهزة للصرف حالياً']);
        }
        
        // الحساب بناءً على الساعات الفعلية (actual_hours) التي أدخلتها الشركة في التقييم
        $unpaidHours = $unpaidBookings->sum(function($b) {
            return $b->actual_hours ?? $b->duration_hours;
        });

        $calculatedAmount = $unpaidHours * $staff->price_per_hour;
        $totalAmount = $request->filled('amount') ? $request->amount : $calculatedAmount;
        try {
            \DB::beginTransaction();
            
            // 1. انشاء معاملة مالية جديدة
            $transaction = FinancialTransaction::create([
                'description' => "صرف راتب شهر " . now()->translatedFormat('F Y') . " - " . $staff->name,
                'type' => 'expense',
                'amount' => $totalAmount,
                'notes' => "راتب عن $unpaidHours ساعة عمل  {$staff->price_per_hour} ر.س للساعة",
                'due_date' => now(),
                'status' => 'paid',
                'user_id' => auth()->id(),
                'transactionable_id' => 0,
                'transactionable_type' => 'salary_payment'
            ]);
            
            // 2. انشاء سجل صرف الراتب
            $salaryPayment = \DB::table('salary_payments')->insertGetId([
                'staff_id' => $id,
                'paid_by' => auth()->id(),
                'transaction_id' => $transaction->id,
                'price_per_hour' => $staff->price_per_hour,
                'total_hours' => $unpaidHours,
                'total_amount' => $totalAmount,
                'month' => $currentMonth,
                'year' => $currentYear,
                'paid_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // 3. تحديث الحجوزات بأن الراتب تم صرفه
            \DB::table('booking_staff')
                ->where('staff_id', $id)
                ->whereIn('booking_id', $unpaidBookings->pluck('booking_id'))
                ->update([
                    'is_salary_paid' => true,
                    'salary_payment_id' => $salaryPayment
                ]);
            
            // 4. اضافة الراتب الى المحفظة الالكترونية للموظف
            $wallet = \App\Models\Wallet::getForUser($id);
            $wallet->credit($totalAmount, "صرف راتب شهر " . now()->translatedFormat('F Y'), 'salary_payment', $salaryPayment, auth()->id());
            
            // 5. ربط المعاملة المالية بسجل الصرف الفعلي
            $transaction->update(['transactionable_id' => $salaryPayment]);

            // 6. ارسال رسالة بريد الكتروني للموظف (مع حماية من اخطاء SMTP)
            try {
                \Mail::raw("
                    السلام عليكم ورحمة الله وبركاته
                    
                    تم صرف راتبك لشهر " . now()->translatedFormat('F Y') . " بنجاح ✅
                    
                    تفاصيل الراتب:
                    ⏱️ عدد الساعات: $unpaidHours ساعة
                    💸 راتب الساعة: {$staff->price_per_hour} ر.س
                    💰 المبلغ الاجمالي: $totalAmount ر.س
                    
                    ✅ تم اضافة الراتب الى محفظتك الالكترونية في النظام
                    يمكنك مراجعة الرصيد والعمليات من صفحة محفظتي
                    
                    مع خالص التحيات،
                    فريق ادارة نظام الحجز الذكي
                ", function($message) use ($staff) {
                    $message->to($staff->email)
                            ->subject('✅ تم صرف راتبك بنجاح وتم اضافتها الى محفظتك الالكترونية');
                });
            } catch (\Exception $e) {
                // تجاهل اخطاء البريد SMTP، الصرف تم بالفعل ولا يهم اذا لم يرسل البريد
                // هذا يمنع النظام من الانهيار في حال عدم عمل الايميل
            }
            
            \DB::commit();
            
            // If not an AJAX request, redirect back with success message
            if (!$request->ajax()) {
                return back()->with('success', "✅ تم صرف الراتب بنجاح بمبلغ $totalAmount ر.س");
            }

            return response()->json([
                'success' => true, 
                'message' => "✅ تم صرف الراتب بنجاح بمبلغ $totalAmount ر.س وارسال رسالة للموظف",
                'total_amount' => $totalAmount,
                'hours' => $unpaidHours
            ]);
            
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Error paying staff salary:', ['error' => $e->getMessage(), 'staff_id' => $id, 'request_data' => $request->all()]);
            return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء الصرف: ' . $e->getMessage()]);
        }
    }

    /**
     * تخزين الحجز الجديد في قاعدة البيانات
     */
    public function storeBooking(Request $request)
    {
        $request->validate([
            'office_id' => 'required|exists:offices,id',
            'city_id' => 'required|exists:cities,id',
            'start_date' => 'required',
            'duration_hours' => 'required|integer|min:1',
            'staff_ids' => 'required',
            'client_name' => 'required|string|max:255',
            'client_email' => 'required|email',
            'client_phone' => 'required',
        ]);

        // 1. التحقق من تداخل المواعيد (Overlap Check)
        $newStart = str_replace('T', ' ', $request->start_date);
        $overlap = Booking::where('office_id', $request->office_id)
            ->where('status', '!=', 'cancelled')
            ->whereRaw('? < DATE_ADD(start_at, INTERVAL duration_hours HOUR) AND DATE_ADD(?, INTERVAL ? HOUR) > start_at', 
                [$newStart, $newStart, $request->duration_hours])
            ->exists();

        if ($overlap) {
            return response()->json(['success' => false, 'message' => '⚠️ عذراً، هذا المكتب محجوز بالفعل في الوقت المختار. يرجى اختيار موقت آخر.'], 422);
        }

        $office = \App\Models\Office::findOrFail($request->office_id);
        $staffIds = json_decode($request->staff_ids);
        $staffMembers = User::whereIn('id', $staffIds)->get();

        // حساب السعر الإجمالي في السيرفر (أمان أكثر من الحساب في المتصفح)
        $hourlyRate = $office->price_per_hour + $staffMembers->sum('price_per_hour');
        $subtotal = $hourlyRate * $request->duration_hours;
        $serviceFeePercent = \App\Models\Setting::get('service_fee_percent', '5') / 100;
        $taxPercent = \App\Models\Setting::get('tax_percent', '15') / 100;
        $serviceFee = $subtotal * $serviceFeePercent;
        $tax = $subtotal * $taxPercent;
        $totalPrice = $subtotal + $serviceFee + $tax;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'office_id' => $request->office_id,
            'city_id' => $request->city_id,
            'start_at' => $newStart,
            'duration_hours' => $request->duration_hours,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'customer_name' => $request->client_name,
            'customer_email' => $request->client_email,
            'customer_phone' => $request->client_phone,
            'company_name' => $request->client_company,
        ]);

        // ربط الموظفين بالحجز (علاقة Many-to-Many)
        $booking->staff()->attach($staffIds);

        // إرسال إشعار للأدمن عن الحجز الجديد
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new NewBookingNotification($booking));

        // إنشاء إشعار في قاعدة البيانات للشركة
        \App\Models\Notification::createNotification(
            auth()->id(),
            'new_booking',
            'تم استلام طلب الحجز',
            'تم استلام طلب حجزك رقم #' . $booking->id . ' وسيتم مراجعته قريباً',
            'calendar-check-o',
            'indigo',
            route('dashboard.bookings')
        );

        return response()->json([
            'success' => true,
            'message' => '✅ تم استلام طلب الحجز بنجاح، يمكنك متابعة الحالة من لوحة التحكم',
            'booking_id' => $booking->id
        ]);
    }
}

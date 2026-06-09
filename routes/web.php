<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/booking', [HomeController::class, 'booking'])->name('booking');

// تبديل اللغة
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Admin Routes (باستخدام Admin Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('dashboard')->name('dashboard.')->group(function () {
    // لوحة التحكم الرئيسية
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('index');

    // التقويم المتكامل
    Route::get('/calendar', [DashboardController::class, 'calendar'])->name('calendar');

    // إدارة المستخدمين
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users');
    Route::get('/users/{id}/review', [Admin\UserController::class, 'review'])->name('users.review');
    Route::post('/users/{id}/approve', [Admin\UserController::class, 'approve'])->name('users.approve');
    Route::post('/users/{id}/reject', [Admin\UserController::class, 'reject'])->name('users.reject');
    Route::post('/users/{id}/interview', [Admin\UserController::class, 'sendInterview'])->name('users.interview');

    // إدارة المكاتب
    Route::get('/offices', [Admin\OfficeController::class, 'index'])->name('offices');
    Route::get('/offices/{id}/edit', [Admin\OfficeController::class, 'edit'])->name('offices.edit');
    Route::post('/offices/store', [Admin\OfficeController::class, 'store'])->name('offices.store');
    Route::post('/offices/{id}/update', [Admin\OfficeController::class, 'update'])->name('offices.update');
    Route::post('/offices/{id}/delete', [Admin\OfficeController::class, 'destroy'])->name('offices.delete');

    // إدارة الحجوزات
    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings');
    Route::post('/bookings/{id}/status', [Admin\BookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::post('/bookings/{id}/complete', [Admin\BookingController::class, 'complete'])->name('bookings.complete');
    Route::get('/bookings/review/{id}', [Admin\BookingController::class, 'review'])->name('bookings.review');
    Route::post('/bookings/review/{id}/submit', [Admin\BookingController::class, 'submitReview'])->name('bookings.review.submit');

    // العقود
    Route::get('/contracts', [Admin\ContractController::class, 'index'])->name('contracts');
    Route::get('/contracts/create', [Admin\ContractController::class, 'create'])->name('contracts.create');
    Route::post('/contracts/store', [Admin\ContractController::class, 'store'])->name('contracts.store');
    Route::get('/contracts/{id}', [Admin\ContractController::class, 'show'])->name('contracts.show');
    Route::get('/contracts/{id}/print', [Admin\ContractController::class, 'print'])->name('contracts.print');
    Route::get('/contracts/{id}/download', [Admin\ContractController::class, 'download'])->name('contracts.download');
    Route::post('/contracts/{id}/cancel', [Admin\ContractController::class, 'cancel'])->name('contracts.cancel');
    Route::post('/contracts/{id}/send', [Admin\ContractController::class, 'send'])->name('contracts.send');
    Route::get('/ajax/contracts/{id}', [Admin\ContractController::class, 'getAjax'])->name('ajax.contracts.view');

    // المالية
    Route::get('/finance', [Admin\FinanceController::class, 'index'])->name('finance');
    Route::post('/finance/transaction/store', [Admin\FinanceController::class, 'storeTransaction'])->name('finance.transaction.store');
    Route::post('/staff/{id}/pay-salary', [DashboardController::class, 'payStaffSalary'])->name('staff.pay-salary');

    // اعدادات الادمن
    Route::get('/settings', [DashboardController::class, 'adminSettings'])->name('settings');
    Route::post('/settings', [DashboardController::class, 'saveAdminSettings'])->name('settings.save');

    // الخدمات
    Route::get('/services', [Admin\ServiceController::class, 'index'])->name('services');
    Route::post('/services/store', [Admin\ServiceController::class, 'store'])->name('services.store');
    Route::post('/services/{id}/update', [Admin\ServiceController::class, 'update'])->name('services.update');
    Route::post('/services/{id}/delete', [Admin\ServiceController::class, 'destroy'])->name('services.delete');
    Route::post('/services/{id}/toggle', [Admin\ServiceController::class, 'toggle'])->name('services.toggle');

    // الموظفين
    Route::get('/staff', [DashboardController::class, 'staff'])->name('staff');
    Route::get('/staff/{id}/bookings', [DashboardController::class, 'getStaffBookings'])->name('staff.bookings');
    Route::get('/ajax/staff/{id}/bookings', [DashboardController::class, 'getStaffBookings'])->name('ajax.staff.bookings');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (المستخدمين المسجلين - بدون admin middleware)
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Dashboard عام - يوجه حسب الدور
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // شركة
    Route::middleware(['role:company'])->prefix('dashboard/company')->name('dashboard.company.')->group(function () {
        Route::get('/', [DashboardController::class, 'companyDashboard'])->name('index');
        Route::get('/settings', [DashboardController::class, 'companySettings'])->name('settings');
        Route::post('/settings', [DashboardController::class, 'saveCompanySettings'])->name('settings.save');
        Route::get('/finance', [DashboardController::class, 'companyFinance'])->name('finance');
        Route::get('/wallet', [DashboardController::class, 'companyWallet'])->name('wallet');
        Route::post('/wallet/add', [DashboardController::class, 'addFundsToWallet'])->name('wallet.add');
        Route::get('/bookings/review/{id}', [DashboardController::class, 'reviewBooking'])->name('bookings.review');
        Route::post('/bookings/review/{id}/submit', [DashboardController::class, 'submitReview'])->name('bookings.review.submit');
    });

    // موظف
    Route::middleware(['role:staff'])->prefix('dashboard/staff')->name('dashboard.staff.')->group(function () {
        Route::get('/pending', [DashboardController::class, 'staffDashboard'])->name('pending');
        Route::get('/dashboard', [DashboardController::class, 'staffDashboard'])->name('dashboard');
        Route::get('/schedule', [DashboardController::class, 'staffSchedule'])->name('schedule');
        Route::get('/settings', [DashboardController::class, 'staffSettings'])->name('settings');
        Route::post('/settings', [DashboardController::class, 'saveStaffSettings'])->name('settings.save');
        Route::post('/settings/password', [DashboardController::class, 'changeStaffPassword'])->name('settings.password');
        Route::get('/tasks', [DashboardController::class, 'staffTasks'])->name('tasks');
        Route::get('/finance', [DashboardController::class, 'staffFinance'])->name('finance');
    });

    // المالية الشخصية (لجميع المستخدمين المسجلين)
    Route::get('/dashboard/my-finance', [DashboardController::class, 'myFinance'])->name('dashboard.my-finance');
    Route::post('/dashboard/my-finance/bank-details', [DashboardController::class, 'updateBankDetails'])->name('dashboard.my-finance.bank-details');

    // العقود (للشركات والموظفين)
    Route::get('/dashboard/contracts', [DashboardController::class, 'contracts'])->name('dashboard.contracts');

    // المدفوعات
    Route::get('/payments/checkout/{bookingId}', [\App\Http\Controllers\PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::post('/payments/pay-from-wallet/{bookingId}', [\App\Http\Controllers\PaymentController::class, 'payFromWallet'])->name('payments.pay-from-wallet');
    Route::get('/payments/callback', [\App\Http\Controllers\PaymentController::class, 'callback'])->name('payments.callback');
    Route::get('/payments/wallet/callback', [\App\Http\Controllers\PaymentController::class, 'walletCallback'])->name('payments.wallet.callback');

    Route::post('/dashboard/contracts/{id}/send-otp', [DashboardController::class, 'sendContractOtp'])->name('dashboard.contracts.send-otp');
    Route::post('/dashboard/contracts/{id}/approve', [DashboardController::class, 'approveContract'])->name('dashboard.contracts.approve');
    Route::post('/dashboard/contracts/{id}/reject', [DashboardController::class, 'rejectContract'])->name('dashboard.contracts.reject');

    // حجز جديد - مع rate limiting
    Route::post('/api/booking/store', [DashboardController::class, 'storeBooking'])->name('api.booking.store')->middleware('throttle:10,1');

    // الإشعارات
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/{id}/delete', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.delete');
    Route::post('/notifications/clear', [\App\Http\Controllers\NotificationController::class, 'clearAll'])->name('notifications.clear');
});

/*
|--------------------------------------------------------------------------
| Login / Register Routes
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    $credentials = request()->only('email', 'password');
    
    if (Auth::attempt($credentials)) {
        request()->session()->regenerate();
        if (auth()->user()->isAdmin()) {
            return redirect()->route('dashboard.index');
        }
        return redirect()->intended(route('dashboard.index'));
    }
 
    return back()->withErrors([
        'email' => 'البيانات المدخلة غير صحيحة',
    ]);
})->name('login.post');

Route::get('/register', function () {
    $cities = \App\Models\City::where('is_active', true)->get();
    return view('auth.register', compact('cities'));
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:6|confirmed',
        'role' => 'required|in:company,staff',
        'phone' => 'nullable|string|max:20',
        'company_name' => 'nullable|string|max:255',
        'city_id' => 'nullable|exists:cities,id',
    ]);

    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'phone' => $request->phone,
        'company_name' => $request->company_name,
        'city_id' => $request->city_id,
        'is_approved' => false,
    ]);

    \Auth::login($user);

    if ($user->isAdmin()) {
        return redirect()->route('dashboard.index')->with('success', 'تم تسجيل حسابك بنجاح!');
    }
    return redirect()->route('dashboard.index')->with('success', 'تم تسجيل حسابك بنجاح! في انتظار موافقة المدير.');
})->name('register.post');

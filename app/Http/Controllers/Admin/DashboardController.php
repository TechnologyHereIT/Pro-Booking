<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingUsers = User::where('is_approved', false)->get();

        // استخدام Cache لمدة 5 دقائق لتحسين الأداء
        $stats = Cache::remember('admin_dashboard_stats', 300, function () {
            return [
                'total_users' => User::count(),
                'offices' => \App\Models\Office::count(),
                'bookings' => Booking::count(),
                'total_income' => \App\Models\FinancialTransaction::where('type', 'income')->sum('amount'),
                'active_contracts' => \App\Models\Contract::where('status', 'active')->count(),
                'pending_transactions' => \App\Models\FinancialTransaction::where('status', 'pending')->count(),
            ];
        });

        // اضافة pending_users الى الاحصائيات (لا يُخزن في Cache لأنه متغير)
        $stats['pending_users'] = $pendingUsers->count();

        // بيانات الرسم البياني - مخزن مؤقتاً لمدة ساعة
        $chartData = Cache::remember('admin_chart_data', 3600, function () {
            $data = [];
            for($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $data['labels'][] = $month->translatedFormat('F');
                $data['income'][] = \App\Models\FinancialTransaction::where('type', 'income')
                    ->whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('amount');
                $data['expense'][] = \App\Models\FinancialTransaction::where('type', 'expense')
                    ->whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('amount');
            }
            return $data;
        });

        $latestUsers = User::latest()->take(5)->get();
        $latestBookings = Booking::with('user')->latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'pendingUsers',
            'stats',
            'chartData',
            'latestUsers',
            'latestBookings'
        ));
    }
}
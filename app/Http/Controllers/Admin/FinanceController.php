<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialTransaction;
use App\Models\User;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index()
    {
        $totalIncome = FinancialTransaction::where('type', 'income')->sum('amount');
        $totalExpense = FinancialTransaction::where('type', 'expense')->sum('amount');
        $netProfit = $totalIncome - $totalExpense;
        $pendingTransactions = FinancialTransaction::where('status', 'pending')->count();

        $activeStaff = User::where('role', 'staff')
            ->where('is_approved', true)
            ->get()
            ->map(function($staff) {
                // يجب أن تتطابق هذه اللوجيك مع ما يتم استخدامه في DashboardController@payStaffSalary
                // لضمان أن الأرقام المعروضة هنا قابلة للصرف فعلياً.
                $unpaidBookings = \DB::table('booking_staff')
                    ->join('bookings', 'booking_staff.booking_id', '=', 'bookings.id')
                    ->join('ratings', function($join) {
                        $join->on('ratings.booking_id', '=', 'bookings.id')
                             ->on('ratings.rateable_id', '=', 'booking_staff.staff_id')
                             ->where('ratings.rateable_type', '=', 'App\Models\User');
                    })
                    ->where('booking_staff.staff_id', $staff->id)
                    ->where('booking_staff.is_salary_paid', false)
                    ->where('bookings.status', 'completed')->get();
                
                $workedHours = $unpaidBookings->sum(function($booking) {
                    return $booking->pivot->actual_hours ?? $booking->duration_hours;
                });

                $staff->worked_hours = $workedHours;
                $staff->total_salary = $workedHours * $staff->price_per_hour;
                return $staff;
            });

        $transactions = FinancialTransaction::latest()->take(50)->get()
            ->map(function($transaction) {
                if(!in_array($transaction->status, ['pending', 'paid', 'cancelled', 'failed'])) {
                    $transaction->status = 'paid';
                }
                return $transaction;
            });

        $usersWithBank = User::whereNotNull('iban')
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

        FinancialTransaction::create([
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
}
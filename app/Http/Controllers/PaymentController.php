<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Wallet;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function checkout($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        if ($booking->status !== 'pending') {
            return redirect()->route('dashboard.bookings')->with('error', 'هذا الحجز لا يحتاج للدفع');
        }

        $wallet = Wallet::getForUser(auth()->id());
        $canPayFromWallet = $wallet->balance >= $booking->total_price;

        return view('payments.checkout', compact('booking', 'wallet', 'canPayFromWallet'));
    }

    public function payFromWallet(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        if ($booking->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'هذا الحجز لا يحتاج للدفع']);
        }

        $wallet = Wallet::getForUser(auth()->id());

        if ($wallet->balance < $booking->total_price) {
            return response()->json(['success' => false, 'message' => 'رصيد المحفظة غير كافي']);
        }

        try {
            \DB::beginTransaction();

            // خصم من محفظة الشركة
            $wallet->debit($booking->total_price, "دفع حجز رقم {$booking->booking_number}", 'booking', $booking->id, auth()->id());

            // إضافة المبلغ لمحفظة النظام (الأدمن)
            $adminUser = \App\Models\User::where('role', 'admin')->first();
            if ($adminUser) {
                $adminWallet = Wallet::getForUser($adminUser->id);
                $adminWallet->credit($booking->total_price, "استلام دفع حجز رقم {$booking->booking_number} من شركة {$booking->company_name}", 'booking_payment', $booking->id, auth()->id());
            }

            // تحديث الحجز
            $booking->update(['status' => 'confirmed']);

            // إنشاء سجل الدفع
            \App\Models\Payment::create([
                'booking_id' => $booking->id,
                'user_id' => auth()->id(),
                'payment_id' => 'WALLET-' . $booking->id,
                'amount' => $booking->total_price,
                'status' => 'paid',
                'payment_method' => 'wallet',
                'gateway' => 'wallet',
                'gateway_response' => ['paid_from' => 'wallet'],
                'paid_at' => now(),
            ]);

            // إنشاء FinancialTransaction للنظام
            \App\Models\FinancialTransaction::create([
                'description' => "إيراد دفع حجز رقم #{$booking->id} - {$booking->office->name} - شركة: {$booking->company_name}",
                'type' => 'income',
                'amount' => $booking->total_price,
                'due_date' => now(),
                'status' => 'paid',
                'user_id' => $adminUser ? $adminUser->id : auth()->id(),
                'transactionable_id' => $booking->id,
                'transactionable_type' => Booking::class,
                'payment_method' => 'wallet',
                'paid_at' => now(),
                'notes' => "حجز لمدة {$booking->duration_hours} ساعة - الدفع من محفظة الشركة",
            ]);

            \DB::commit();

            return response()->json(['success' => true, 'message' => 'تم الدفع من المحفظة وتأكيد الحجز بنجاح']);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء الدفع']);
        }
    }

    public function callback(Request $request)
    {
        $paymentId = $request->id;
        $moyasarKey = config('services.moyasar.secret_key');

        $response = Http::withBasicAuth($moyasarKey, '')
            ->get("https://api.moyasar.com/v1/payments/{$paymentId}");

        $paymentData = $response->json();

        if ($paymentData['status'] === 'paid') {
            $booking = Booking::findOrFail($paymentData['metadata']['booking_id']);

            try {
                \DB::beginTransaction();

                // تحديث الحجز
                $booking->update(['status' => 'confirmed']);

                // إنشاء سجل الدفع
                \App\Models\Payment::create([
                    'booking_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'payment_id' => $paymentId,
                    'amount' => $paymentData['amount'] / 100,
                    'status' => 'paid',
                    'payment_method' => $paymentData['source']['type'],
                    'gateway' => 'moyasar',
                    'gateway_response' => $paymentData,
                    'paid_at' => now(),
                ]);

                // إضافة المبلغ لمحفظة النظام (الأدمن)
                $adminUser = \App\Models\User::where('role', 'admin')->first();
                if ($adminUser) {
                    $adminWallet = Wallet::getForUser($adminUser->id);
                    $adminWallet->credit($paymentData['amount'] / 100, "استلام دفع حجز رقم {$booking->booking_number} من شركة {$booking->company_name}", 'booking_payment', $booking->id, $booking->user_id);
                }

                // إنشاء FinancialTransaction للنظام
                \App\Models\FinancialTransaction::create([
                    'description' => "إيراد دفع حجز رقم {$booking->booking_number} - {$booking->office->name} - شركة: {$booking->company_name}",
                    'type' => 'income',
                    'amount' => $paymentData['amount'] / 100,
                    'due_date' => now(),
                    'status' => 'paid',
                    'user_id' => $adminUser ? $adminUser->id : $booking->user_id,
                    'transactionable_id' => $booking->id,
                    'transactionable_type' => Booking::class,
                    'payment_method' => $paymentData['source']['type'],
                    'paid_at' => now(),
                    'notes' => "حجز لمدة {$booking->duration_hours} ساعة - الدفع عبر بوابة Moyasar",
                ]);

                \DB::commit();

                return redirect()->route('dashboard.bookings')->with('success', 'تمت عملية الدفع وتأكيد الحجز بنجاح');
            } catch (\Exception $e) {
                \DB::rollBack();
                return redirect()->route('dashboard.bookings')->with('error', 'حدث خطأ أثناء معالجة الدفع');
            }
        }

        return redirect()->route('dashboard.bookings')->with('error', 'فشلت عملية الدفع، يرجى المحاولة مرة أخرى');
    }

    public function walletCallback(Request $request)
    {
        $paymentId = $request->id;
        $moyasarKey = config('services.moyasar.secret_key');

        $response = Http::withBasicAuth($moyasarKey, '')
            ->get("https://api.moyasar.com/v1/payments/{$paymentId}");

        $paymentData = $response->json();

        if ($paymentData['status'] === 'paid') {
            $userId = $paymentData['metadata']['user_id'];
            $amount = $paymentData['amount'] / 100;

            $wallet = Wallet::getForUser($userId);
            $wallet->credit($amount, "إضافة رصيد للمحفظة", 'wallet_funding', $paymentId, $userId);

            return redirect()->route('dashboard.company.wallet')->with('success', 'تم إضافة الرصيد للمحفظة بنجاح');
        }

        return redirect()->route('dashboard.company.wallet')->with('error', 'فشلت عملية الدفع، يرجى المحاولة مرة أخرى');
    }
}
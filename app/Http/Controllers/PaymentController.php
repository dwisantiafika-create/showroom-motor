<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Set your Merchant Server Key
        Config::$serverKey = config('midtrans.server_key');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        Config::$isProduction = config('midtrans.is_production');
        // Set sanitization on (default)
        Config::$isSanitized = config('midtrans.is_sanitized');
        // Set 3DS transaction for credit card to true
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Show the payment page for a specific transaction.
     * If status query param is present (e.g. after Snap popup closes), show status page.
     */
    public function show(Request $request, $invoice_number)
    {
        $transaction = Transaction::with('motorcycle')->where('invoice_number', $invoice_number)->firstOrFail();

        // Ownership check: admin bisa lihat semua, customer hanya miliknya
        $user = auth()->user();
        if ($user->role !== 'admin') {
            $isOwner = ($transaction->user_id === $user->id)
                    || ($transaction->customer_email === $user->email);
            if (!$isOwner) {
                abort(403, 'Anda tidak memiliki akses ke halaman pembayaran ini.');
            }
        }

        // If redirected from Snap popup with a status param, show status page
        if ($request->has('status')) {
            return view('payment.status', compact('transaction'));
        }

        // Completed or cancelled => status page
        if (in_array($transaction->status, ['completed', 'cancelled'])) {
            return view('payment.status', compact('transaction'));
        }

        // Pending / processing with a snap token => checkout
        return view('payment.checkout', compact('transaction'));
    }


    /**
     * Simulate a successful payment (for demo/sandbox mode)
     */
    public function simulateSuccess(Request $request, $invoice_number)
    {
        $transaction = Transaction::where('invoice_number', $invoice_number)->firstOrFail();

        // Only allow simulation on DEMO tokens (not real Midtrans tokens)
        if (str_starts_with($transaction->snap_token ?? '', 'DEMO-')) {
            // Transfer → 'processing' (menunggu verifikasi admin)
            // Metode lain → langsung 'completed'
            $transaction->status = ($transaction->payment_method === 'transfer')
                ? 'processing'
                : 'completed';
            $transaction->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Simulasi pembayaran berhasil',
            'invoice' => $invoice_number,
            'status'  => $transaction->status,
            'method'  => $transaction->payment_method,
        ]);
    }


    /**
     * Midtrans Callback/Webhook URL
     */
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        
        // Midtrans sending JSON body
        $json = json_decode($request->getContent());
        if (!$json) {
            return response()->json(['message' => 'Invalid JSON'], 400);
        }

        $signatureKey = hash("sha512", $json->order_id . $json->status_code . $json->gross_amount . $serverKey);

        if ($signatureKey !== $json->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // find transaction
        $transaction = Transaction::where('invoice_number', $json->order_id)->first();
        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        // Update status based on Midtrans response
        $transactionStatus = $json->transaction_status;
        $type = $json->payment_type;
        $orderId = $json->order_id;
        $fraudStatus = $json->fraud_status;

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'challenge') {
                $transaction->status = 'pending'; // or processing
            } else if ($fraudStatus == 'accept') {
                $transaction->status = 'completed';
            }
        } else if ($transactionStatus == 'settlement') {
            $transaction->status = 'completed';
        } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            $transaction->status = 'cancelled';
        } else if ($transactionStatus == 'pending') {
            $transaction->status = 'pending';
        }

        $transaction->save();

        return response()->json(['message' => 'Callback received and processed']);
    }
}

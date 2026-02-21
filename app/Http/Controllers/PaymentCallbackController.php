<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Services\CertificateService;
use Illuminate\Http\Request;

class PaymentCallbackController extends Controller
{
    protected CertificateService $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    /**
     * Handle Midtrans notification callback.
     */
    public function notification(Request $request)
    {
        $payload = $request->all();

        // Verify signature
        $signatureKey = hash('sha512', 
            $payload['order_id'] . 
            $payload['status_code'] . 
            $payload['gross_amount'] . 
            config('midtrans.server_key')
        );

        if ($payload['signature_key'] !== $signatureKey) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orderId = $payload['order_id'];
        $transactionStatus = $payload['transaction_status'];
        $fraudStatus = $payload['fraud_status'] ?? null;

        // Find transaction
        $transaction = Transaction::where('midtrans_order_id', $orderId)->first();

        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        // Update transaction
        $transaction->update([
            'midtrans_transaction_id' => $payload['transaction_id'] ?? null,
            'payment_method' => $payload['payment_type'] ?? null,
            'midtrans_response' => $payload,
        ]);

        // Process based on status
        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $this->handleSuccess($transaction);
            } elseif ($fraudStatus === 'challenge') {
                $transaction->update(['status' => 'pending']);
            }
        } elseif ($transactionStatus === 'settlement') {
            $this->handleSuccess($transaction);
        } elseif ($transactionStatus === 'pending') {
            $transaction->update(['status' => 'pending']);
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $status = $transactionStatus === 'expire' ? 'expired' : 'failed';
            $transaction->update(['status' => $status]);
        }

        return response()->json(['message' => 'OK']);
    }

    /**
     * Handle successful payment.
     */
    protected function handleSuccess(Transaction $transaction): void
    {
        // Skip if already processed
        if ($transaction->status === 'success') {
            return;
        }

        $transaction->update([
            'status' => 'success',
            'paid_at' => now(),
        ]);

        // Create enrollment
        $enrollment = Enrollment::firstOrCreate([
            'user_id' => $transaction->user_id,
            'course_id' => $transaction->course_id,
        ], [
            'transaction_id' => $transaction->id,
            'status' => 'active',
            'progress' => 0,
            'enrolled_at' => now(),
        ]);

        // Create certificate
        $certificate = Certificate::firstOrCreate([
            'user_id' => $transaction->user_id,
            'course_id' => $transaction->course_id,
            'transaction_id' => $transaction->id,
        ], [
            'participant_name' => $transaction->user->name,
            'course_title' => $transaction->course->title,
            'issue_date' => now(),
        ]);

        // Generate certificate PDF
        $this->certificateService->generate($certificate);
    }

    /**
     * Handle finish redirect from Midtrans.
     */
    public function finish(Request $request)
    {
        $orderId = $request->get('order_id');
        $transaction = Transaction::where('midtrans_order_id', $orderId)->first();

        if (!$transaction) {
            return redirect()->route('home')->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($transaction->status === 'success') {
            return redirect()->route('checkout.success', $transaction);
        } elseif ($transaction->status === 'pending') {
            return redirect()->route('checkout.pending', $transaction);
        } else {
            return redirect()->route('checkout.failed', $transaction);
        }
    }

    /**
     * Handle unfinish redirect from Midtrans.
     */
    public function unfinish(Request $request)
    {
        $orderId = $request->get('order_id');
        $transaction = Transaction::where('midtrans_order_id', $orderId)->first();

        if ($transaction) {
            return redirect()->route('checkout.pending', $transaction);
        }

        return redirect()->route('home')->with('info', 'Pembayaran belum selesai.');
    }

    /**
     * Handle error redirect from Midtrans.
     */
    public function error(Request $request)
    {
        $orderId = $request->get('order_id');
        $transaction = Transaction::where('midtrans_order_id', $orderId)->first();

        if ($transaction) {
            $transaction->update(['status' => 'failed']);
            return redirect()->route('checkout.failed', $transaction);
        }

        return redirect()->route('home')->with('error', 'Terjadi kesalahan saat memproses pembayaran.');
    }
}

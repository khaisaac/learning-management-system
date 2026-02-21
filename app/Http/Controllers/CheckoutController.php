<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Show checkout page.
     */
    public function show(Course $course)
    {
        // Check if already enrolled
        if (auth()->user()->isEnrolledIn($course)) {
            return redirect()->route('participant.courses.learn', $course)
                ->with('info', 'Anda sudah terdaftar di course ini.');
        }

        // Check for pending transaction
        $pendingTransaction = Transaction::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->pending()
            ->where('expired_at', '>', now())
            ->first();

        return view('checkout.show', compact('course', 'pendingTransaction'));
    }

    /**
     * Process checkout.
     */
    public function process(Request $request, Course $course)
    {
        $user = auth()->user();

        // Check if already enrolled
        if ($user->isEnrolledIn($course)) {
            return redirect()->route('participant.courses.learn', $course)
                ->with('info', 'Anda sudah terdaftar di course ini.');
        }

        // Check for existing pending transaction
        $transaction = Transaction::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->pending()
            ->where('expired_at', '>', now())
            ->first();

        if (!$transaction) {
            // Create new transaction
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'amount' => $course->price,
                'discount' => $course->has_discount ? ($course->price - $course->discount_price) : 0,
                'total' => $course->effective_price,
                'status' => 'pending',
                'expired_at' => now()->addHours(24),
            ]);
        }

        // Get Midtrans snap token
        try {
            $snapToken = $this->midtransService->createSnapToken($transaction);
            
            return view('checkout.payment', compact('course', 'transaction', 'snapToken'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
        }
    }

    /**
     * Handle payment success (client-side).
     */
    public function success(Request $request, Transaction $transaction)
    {
        // Verify transaction belongs to user
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        return view('checkout.success', compact('transaction'));
    }

    /**
     * Handle payment pending (client-side).
     */
    public function pending(Request $request, Transaction $transaction)
    {
        // Verify transaction belongs to user
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        return view('checkout.pending', compact('transaction'));
    }

    /**
     * Handle payment failed (client-side).
     */
    public function failed(Request $request, Transaction $transaction)
    {
        // Verify transaction belongs to user
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        return view('checkout.failed', compact('transaction'));
    }
}

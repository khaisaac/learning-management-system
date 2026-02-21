<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'course']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search by invoice number
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => Transaction::count(),
            'success' => Transaction::success()->count(),
            'pending' => Transaction::pending()->count(),
            'failed' => Transaction::where('status', 'failed')->count(),
            'revenue' => Transaction::success()->sum('total'),
        ];

        return view('admin.transactions.index', compact('transactions', 'stats'));
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'course', 'certificate', 'enrollment']);

        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Update transaction status manually.
     */
    public function updateStatus(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,success,failed,expired,refunded',
            'notes' => 'nullable|string|max:500',
        ]);

        $oldStatus = $transaction->status;
        $transaction->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $transaction->notes,
        ]);

        // If status changed to success, create enrollment
        if ($validated['status'] === 'success' && $oldStatus !== 'success') {
            $transaction->update(['paid_at' => now()]);

            // Create enrollment if not exists
            if (!$transaction->enrollment) {
                $transaction->enrollment()->create([
                    'user_id' => $transaction->user_id,
                    'course_id' => $transaction->course_id,
                    'status' => 'active',
                    'progress' => 0,
                    'enrolled_at' => now(),
                ]);
            }
        }

        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }
}

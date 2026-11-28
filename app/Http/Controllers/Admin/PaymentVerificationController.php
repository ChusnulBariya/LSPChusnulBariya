<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Market;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentVerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'market', 'complaint.user', 'verifier']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('market_id')) {
            $query->where('market_id', $request->market_id);
        }

        if ($request->filled('billing_period')) {
            $query->where('billing_period', 'like', "%{$request->billing_period}%");
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('bill_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Prioritize pending payments first
        $payments = $query->orderByRaw("CASE WHEN status = 'pending' THEN 1 ELSE 2 END")
            ->latest('updated_at')
            ->paginate(15);

        $markets = Market::where('is_active', true)->get();

        return view('admin.payments.index', compact('payments', 'markets'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['user', 'market', 'complaint.user', 'complaint.category', 'verifier', 'creator']);
        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Request $request, Payment $payment)
    {
        if ($payment->isVerified()) {
            return redirect()->route('admin.bills.show', $payment)
                ->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya.');
        }

        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment->update([
                'status' => 'verified',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'admin_notes' => $validated['admin_notes'] ?? $payment->admin_notes,
            ]);

            $identifier = $payment->bill_number ? "tagihan {$payment->bill_number}" : "pengaduan {$payment->complaint_id}";
            ActivityLog::log('verify_payment', "Menyetujui verifikasi pembayaran untuk {$identifier}", 'Payment', $payment->id);
        });

        return redirect()->route('admin.bills.show', $payment)
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(Request $request, Payment $payment)
    {
        if ($payment->isVerified()) {
            return redirect()->route('admin.bills.show', $payment)
                ->with('error', 'Pembayaran yang sudah diverifikasi tidak dapat ditolak.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $reason = $validated['rejection_reason'] ?? 'Pembayaran ditolak oleh administrator.';

        DB::transaction(function () use ($payment, $reason) {
            $payment->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'admin_notes' => $reason,
            ]);

            $identifier = $payment->bill_number ? "tagihan {$payment->bill_number}" : "pengaduan {$payment->complaint_id}";
            ActivityLog::log('reject_payment', "Menolak pembayaran untuk {$identifier}: {$reason}", 'Payment', $payment->id);
        });

        return redirect()->route('admin.bills.show', $payment)
            ->with('success', 'Pembayaran berhasil ditolak.');
    }

    public function downloadProof(Payment $payment)
    {
        $path = $payment->proof_path ?? $payment->payment_proof;

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($path);
    }
}

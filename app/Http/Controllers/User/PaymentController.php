<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Models\Market;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Check that only merchants can access payment features.
     */
    protected function ensureMerchant(): void
    {
        if (auth()->user()->user_type !== 'merchant') {
            abort(403, 'Fitur pembayaran hanya berlaku untuk akun Pedagang.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureMerchant();

        $query = auth()->user()->payments()->with(['market'])->whereNotNull('bill_number');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('billing_period')) {
            $query->where('billing_period', 'like', "%{$request->billing_period}%");
        }

        if ($request->filled('market_id')) {
            $query->where('market_id', $request->market_id);
        }

        $payments = $query->latest('due_date')->paginate(5)->withQueryString();
        $markets = Market::where('is_active', true)->get();

        return view('user.payments.index', compact('payments', 'markets'));
    }

    public function show(Payment $payment)
    {
        $this->ensureMerchant();

        if ($payment->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke tagihan ini.');
        }

        $payment->load(['market', 'verifier', 'creator']);
        $settings = PaymentSetting::getSettings();

        return view('user.payments.show', compact('payment', 'settings'));
    }

    public function pay(Request $request, Payment $payment)
    {
        $this->ensureMerchant();

        if ($payment->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk membayar tagihan ini.');
        }

        if (!in_array($payment->status, ['unpaid', 'rejected'])) {
            return back()->with('error', 'Tagihan ini tidak dapat dibayar karena berstatus ' . $payment->status_label);
        }

        $validated = $request->validate([
            'transfer_date' => ['required', 'date', 'before_or_equal:today'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'], // Max 5MB
            'user_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'transfer_date.required' => 'Tanggal transfer wajib diisi.',
            'transfer_date.before_or_equal' => 'Tanggal transfer tidak boleh melebihi tanggal hari ini.',
            'payment_proof.required' => 'Bukti transfer wajib diunggah.',
            'payment_proof.mimes' => 'Format file bukti transfer harus berupa JPG, JPEG, PNG, atau PDF.',
            'payment_proof.max' => 'Ukuran file bukti transfer maksimal 5 MB.',
        ]);

        DB::transaction(function () use ($payment, $request, $validated) {
            $proofPath = $request->file('payment_proof')->store('payments/proofs', 'local');

            $payment->update([
                'transfer_date' => $validated['transfer_date'],
                'proof_path' => $proofPath,
                'payment_proof' => $proofPath,
                'user_notes' => $validated['user_notes'] ?? null,
                'status' => 'pending', // Menunggu Verifikasi
            ]);
        });

        return redirect()->route('user.payments.show', $payment)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi dari administrator.');
    }

    public function downloadProof(Payment $payment)
    {
        $this->ensureMerchant();

        if ($payment->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        $path = $payment->proof_path ?? $payment->payment_proof;

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($path);
    }
}

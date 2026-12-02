<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use App\Models\Market;
use App\Models\PaymentSetting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'market', 'creator'])
            ->whereNotNull('bill_number');

        if ($request->filled('market_id')) {
            $query->where('market_id', $request->market_id);
        }

        if ($request->filled('billing_period')) {
            $query->where('billing_period', 'like', "%{$request->billing_period}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('bill_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('stall_number', 'like', "%{$search}%");
                  });
            });
        }

        $bills = $query->latest('id')->paginate(5)->withQueryString();
        $markets = Market::where('is_active', true)->get();

        return view('admin.bills.index', compact('bills', 'markets'));
    }

    public function create()
    {
        $merchants = User::where('user_type', 'merchant')
            ->where('status', 'verified')
            ->orderBy('name')
            ->get();

        $markets = Market::where('is_active', true)->get();
        $settings = PaymentSetting::getSettings();

        return view('admin.bills.create', compact('merchants', 'markets', 'settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'market_id' => ['required', 'exists:markets,id'],
            'payment_type' => ['nullable', 'string', 'max:100'],
            'billing_period' => ['required', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['required', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'user_id.required' => 'Pedagang wajib dipilih.',
            'market_id.required' => 'Pasar wajib dipilih.',
            'billing_period.required' => 'Periode tagihan wajib diisi.',
            'amount.required' => 'Nominal tagihan wajib diisi.',
            'due_date.required' => 'Tanggal jatuh tempo wajib diisi.',
        ]);

        if (empty($validated['payment_type'])) {
            $settings = PaymentSetting::getSettings();
            $validated['payment_type'] = $settings->service_name ?: 'Pembayaran Layanan Kebersihan Pasar';
        }

        // Anti-duplicate check: prevent duplicate bill for same merchant, market, type, period
        $duplicate = Payment::where('user_id', $validated['user_id'])
            ->where('market_id', $validated['market_id'])
            ->where('payment_type', $validated['payment_type'])
            ->where('billing_period', $validated['billing_period'])
            ->whereNotIn('status', ['cancelled'])
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'billing_period' => 'Pedagang ini sudah memiliki tagihan aktif untuk periode ' . $validated['billing_period'] . '.',
            ]);
        }

        $bill = DB::transaction(function () use ($validated) {
            $billNumber = Payment::generateBillNumber();

            $newBill = Payment::create([
                'bill_number' => $billNumber,
                'user_id' => $validated['user_id'],
                'market_id' => $validated['market_id'],
                'payment_type' => $validated['payment_type'],
                'billing_period' => $validated['billing_period'],
                'amount' => $validated['amount'],
                'due_date' => $validated['due_date'],
                'status' => 'unpaid',
                'admin_notes' => $validated['admin_notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            ActivityLog::log(
                'create_bill',
                "Membuat tagihan {$newBill->bill_number} ({$newBill->payment_type} - {$newBill->billing_period}) untuk pedagang ID: {$newBill->user_id}",
                'Payment',
                $newBill->id
            );

            return $newBill;
        });

        return redirect()->route('admin.bills.index')
            ->with('success', "Tagihan {$bill->bill_number} berhasil dibuat untuk pedagang {$bill->user->name}.");
    }

    public function show(Payment $bill)
    {
        $bill->load(['user', 'market', 'creator', 'verifier']);
        return view('admin.bills.show', compact('bill'));
    }

    public function edit(Payment $bill)
    {
        if ($bill->status !== 'unpaid') {
            return redirect()->route('admin.bills.show', $bill)
                ->with('error', 'Hanya tagihan dengan status Belum Dibayar yang dapat diubah.');
        }

        $merchants = User::where('user_type', 'merchant')
            ->where('status', 'verified')
            ->orderBy('name')
            ->get();

        $markets = Market::where('is_active', true)->get();

        return view('admin.bills.edit', compact('bill', 'merchants', 'markets'));
    }

    public function update(Request $request, Payment $bill)
    {
        if ($bill->status !== 'unpaid') {
            return redirect()->route('admin.bills.show', $bill)
                ->with('error', 'Tagihan tidak dapat diubah karena statusnya sudah ' . $bill->status_label);
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['required', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($bill, $validated) {
            $bill->update([
                'amount' => $validated['amount'],
                'due_date' => $validated['due_date'],
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);

            ActivityLog::log(
                'update_bill',
                "Memperbarui data tagihan {$bill->bill_number} menjadi nominal {$bill->formatted_amount}",
                'Payment',
                $bill->id
            );
        });

        return redirect()->route('admin.bills.show', $bill)
            ->with('success', "Tagihan {$bill->bill_number} berhasil diperbarui.");
    }

    public function cancel(Payment $bill)
    {
        if ($bill->status !== 'unpaid') {
            return back()->with('error', 'Hanya tagihan dengan status Belum Dibayar yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($bill) {
            $bill->update(['status' => 'cancelled']);

            ActivityLog::log(
                'cancel_bill',
                "Membatalkan tagihan {$bill->bill_number}",
                'Payment',
                $bill->id
            );
        });

        return back()->with('success', "Tagihan {$bill->bill_number} berhasil dibatalkan.");
    }
}

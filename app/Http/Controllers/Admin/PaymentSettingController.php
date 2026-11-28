<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    public function edit()
    {
        $settings = PaymentSetting::getSettings();
        return view('admin.payments.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = PaymentSetting::getSettings();

        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'bank_account_number' => ['required', 'string', 'max:50'],
            'bank_account_holder' => ['required', 'string', 'max:100'],
            'payment_instructions' => ['nullable', 'string', 'max:2000'],
            'service_name' => ['nullable', 'string', 'max:100'],
            'simulation_rate' => ['required', 'numeric', 'min:0'],
            'billing_period_type' => ['required', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'bank_account_number.required' => 'Nomor rekening wajib diisi.',
            'bank_account_holder.required' => 'Nama pemilik rekening wajib diisi.',
            'simulation_rate.required' => 'Nominal tagihan wajib diisi.',
            'billing_period_type.required' => 'Periode pembayaran wajib diisi.',
        ]);

        $settings->update([
            'bank_name' => $validated['bank_name'],
            'bank_account_number' => $validated['bank_account_number'],
            'bank_account_holder' => $validated['bank_account_holder'],
            'payment_instructions' => $validated['payment_instructions'] ?? null,
            'service_name' => $validated['service_name'] ?? ($settings->service_name ?: 'Layanan Kebersihan Pasar'),
            'simulation_rate' => $validated['simulation_rate'],
            'billing_period_type' => $validated['billing_period_type'],
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::log(
            'update_payment_settings',
            'Memperbarui pengaturan rekening tujuan dan tarif simulasi pembayaran layanan kebersihan',
            'PaymentSetting',
            $settings->id
        );

        return back()->with('success', 'Pengaturan rekening dan tarif layanan berhasil diperbarui.');
    }
}

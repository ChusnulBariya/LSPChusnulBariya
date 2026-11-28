@extends('layouts.admin')
@section('page-title', 'Pengaturan Pembayaran')
@section('title', 'Pengaturan Pembayaran — Panel Admin SIP-PASAR')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Pengaturan Pembayaran</h1>
        <p class="text-[#64748B] text-sm mt-1">Kelola informasi rekening tujuan transfer dan tarif simulasi layanan pasar.</p>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg p-4 text-sm flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif
    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Banner Data Simulasi --}}
    <div class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 text-amber-900 flex items-center gap-3 text-xs sm:text-sm">
        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Informasi rekening dan tarif merupakan data simulasi untuk keperluan pengujian sistem SIP-PASAR.</span>
    </div>

    <form action="{{ route('admin.payments.settings.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Kartu 1: Informasi Rekening Tujuan --}}
        <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3 flex items-center gap-2">
                <div class="w-7 h-7 rounded-md bg-[#E8F5ED] text-[#087443] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                </div>
                <h2 class="text-base font-bold text-[#1F2937]">Informasi Rekening Tujuan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Nama Bank --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Nama Bank <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $settings->bank_name) }}" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                </div>

                {{-- Nomor Rekening --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Nomor Rekening <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $settings->bank_account_number) }}" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2.5 font-mono focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                </div>

                {{-- Nama Pemilik Rekening --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Nama Pemilik Rekening <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $settings->bank_account_holder) }}" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                </div>
            </div>
        </div>

        {{-- Kartu 2: Petunjuk Pembayaran --}}
        <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3 flex items-center gap-2">
                <div class="w-7 h-7 rounded-md bg-[#E8F5ED] text-[#087443] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h2 class="text-base font-bold text-[#1F2937]">Petunjuk Pembayaran</h2>
            </div>

            <div>
                <label for="payment_instructions" class="block text-xs font-semibold text-[#1F2937] mb-1.5">
                    Petunjuk Pembayaran
                </label>
                @php
                    $defaultInstructions = "1. Periksa informasi rekening tujuan dan nominal tagihan.\n2. Ikuti proses pembayaran sesuai ketentuan simulasi sistem.\n3. Unggah bukti pembayaran melalui formulir yang tersedia.\n4. Tunggu proses verifikasi oleh administrator pasar.";
                @endphp
                <textarea id="payment_instructions" name="payment_instructions" rows="5"
                          class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">{{ old('payment_instructions', $settings->payment_instructions ?: $defaultInstructions) }}</textarea>
                <p class="text-[11px] text-[#64748B] mt-1.5">Pembayaran menggunakan rekening simulasi untuk keperluan pengujian sistem.</p>
            </div>
        </div>

        {{-- Kartu 3: Pengaturan Tarif Pembayaran --}}
        <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3 flex items-center gap-2">
                <div class="w-7 h-7 rounded-md bg-[#E8F5ED] text-[#087443] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>
                <h2 class="text-base font-bold text-[#1F2937]">Pengaturan Tarif Pembayaran</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                {{-- Jenis Layanan (Informasi Tetap) --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Jenis Layanan
                    </label>
                    <div class="w-full text-xs sm:text-sm bg-[#F8FAF9] border border-[#E5E7EB] rounded-lg px-3 py-2.5 text-[#1F2937] font-medium">
                        {{ $settings->service_name ?: 'Layanan Kebersihan Pasar' }}
                    </div>
                </div>

                {{-- Nominal Tagihan --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Nominal Tagihan (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="simulation_rate" value="{{ old('simulation_rate', $settings->simulation_rate) }}" min="0" step="1000" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                </div>

                {{-- Periode Pembayaran --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Periode Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="billing_period_type" value="{{ old('billing_period_type', $settings->billing_period_type) }}" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                </div>
            </div>

            {{-- Status Layanan --}}
            <div class="pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $settings->is_active) ? 'checked' : '' }}
                           class="rounded text-[#087443] focus:ring-[#087443] h-4 w-4 border-[#E5E7EB]" />
                    <span class="text-xs sm:text-sm font-medium text-[#1F2937]">Aktifkan layanan tarif untuk pembuatan tagihan</span>
                </label>
            </div>
        </div>

        {{-- Save Button --}}
        <div class="flex items-center justify-end">
            <button type="submit" class="bg-[#087443] hover:bg-[#065F38] text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection

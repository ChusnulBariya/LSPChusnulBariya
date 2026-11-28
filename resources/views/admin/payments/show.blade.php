@extends('layouts.admin')
@section('page-title', 'Pemeriksaan Pembayaran')
@section('title', 'Pemeriksaan Pembayaran — Panel Admin SIP-PASAR')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Pemeriksaan Pembayaran</h1>
            <p class="text-[#64748B] text-sm mt-1">Periksa bukti transfer dan tentukan tindakan verifikasi.</p>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="text-xs sm:text-sm font-semibold text-[#087443] hover:text-[#065F38] transition">
            &larr; Kembali ke Daftar
        </a>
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
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 text-sm flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" stroke-width="2" />
            <line x1="12" y1="8" x2="12" y2="12" stroke-width="2" stroke-linecap="round" />
            <circle cx="12" cy="16" r="0.5" fill="currentColor" />
        </svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- Kartu Detail Pembayaran --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-6">
        <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-4">
            <div>
                <span class="text-xs text-[#64748B]">Nomor Tagihan</span>
                <p class="text-lg font-bold text-[#087443] font-mono">{{ $payment->bill_number ?? ('#P-' . $payment->id) }}</p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $payment->status_badge_class }}">
                {{ $payment->status_label }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs sm:text-sm">
            {{-- Informasi Pedagang --}}
            <div class="space-y-3 p-4 rounded-lg bg-[#F8FAF9] border border-[#E5E7EB]">
                <h2 class="text-xs font-bold text-[#087443] uppercase tracking-wider">1. Informasi Pedagang</h2>
                <div>
                    <span class="text-[#64748B] text-xs block">Nama Pedagang</span>
                    <span class="font-bold text-[#1F2937] block mt-0.5">
                        {{ $payment->user->name ?? ($payment->complaint->user->name ?? '-') }}
                    </span>
                </div>
                <div>
                    <span class="text-[#64748B] text-xs block">Email & No. Telepon</span>
                    <span class="text-[#1F2937] block mt-0.5">
                        {{ $payment->user->email ?? ($payment->complaint->user->email ?? '-') }} &middot; {{ $payment->user->phone ?? ($payment->complaint->user->phone ?? '-') }}
                    </span>
                </div>
                <div>
                    <span class="text-[#64748B] text-xs block">Nomor Kios & Zona</span>
                    <span class="text-[#1F2937] block mt-0.5">
                        {{ $payment->user->stall_number ?? ($payment->stall_number ?? '-') }} ({{ $payment->user->market_zone ?? 'Zona Pasar' }})
                    </span>
                </div>
            </div>

            {{-- Informasi Pasar & Tagihan --}}
            <div class="space-y-3 p-4 rounded-lg bg-[#F8FAF9] border border-[#E5E7EB]">
                <h2 class="text-xs font-bold text-[#087443] uppercase tracking-wider">2. Informasi Tagihan & Pasar</h2>
                <div>
                    <span class="text-[#64748B] text-xs block">Nama Pasar</span>
                    <span class="font-bold text-[#1F2937] block mt-0.5">{{ $payment->market->name ?? 'Pasar Rakyat Induk' }}</span>
                </div>
                <div>
                    <span class="text-[#64748B] text-xs block">Jenis Layanan</span>
                    <span class="font-medium text-[#1F2937] block mt-0.5">{{ $payment->payment_type }}</span>
                </div>
                <div>
                    <span class="text-[#64748B] text-xs block">Periode Pembayaran</span>
                    <span class="font-semibold text-[#1F2937] block mt-0.5">{{ $payment->billing_period ?? '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Ringkasan Nominal & Tanggal Transfer --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-lg bg-[#E8F5ED] border border-green-200">
                <span class="text-xs text-[#065F38] font-medium block">Nominal Tagihan</span>
                <span class="text-2xl font-bold text-[#087443] block mt-1">{{ $payment->formatted_amount }}</span>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-[#E5E7EB]">
                <span class="text-xs text-[#64748B] font-medium block">Tanggal Transfer Pedagang</span>
                <span class="text-base font-bold text-[#1F2937] block mt-1">
                    {{ $payment->transfer_date ? $payment->transfer_date->format('d M Y') : ($payment->created_at ? $payment->created_at->format('d M Y') : '-') }}
                </span>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-[#E5E7EB]">
                <span class="text-xs text-[#64748B] font-medium block">Jatuh Tempo</span>
                <span class="text-base font-bold text-[#1F2937] block mt-1">
                    {{ $payment->due_date ? $payment->due_date->format('d M Y') : '-' }}
                </span>
            </div>
        </div>

        {{-- Catatan Pengguna Jika Ada --}}
        @if($payment->user_notes)
        <div class="p-3.5 rounded-lg bg-blue-50/60 border border-blue-100 text-xs">
            <span class="font-semibold text-blue-900 block">Catatan dari Pedagang:</span>
            <p class="text-blue-800 mt-0.5">{{ $payment->user_notes }}</p>
        </div>
        @endif

        {{-- Bukti Transfer --}}
        <div class="pt-2 border-t border-[#E5E7EB] space-y-3">
            <h2 class="text-sm font-bold text-[#1F2937]">Bukti Transfer yang Diunggah</h2>
            @if($payment->proof_path || $payment->payment_proof)
                <div class="p-4 rounded-lg bg-[#F8FAF9] border border-[#E5E7EB] space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-[#64748B]">File Bukti Pembayaran:</span>
                        <a href="{{ route('admin.payments.proof', $payment) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-[#087443] text-white text-xs font-semibold hover:bg-[#065F38] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                            </svg>
                            <span>Unduh / Buka File Bukti</span>
                        </a>
                    </div>

                    {{-- Image Preview If File is Image --}}
                    @php
                        $fileExt = strtolower(pathinfo($payment->proof_path ?? $payment->payment_proof, PATHINFO_EXTENSION));
                    @endphp
                    @if(in_array($fileExt, ['jpg', 'jpeg', 'png']))
                        <div class="mt-2 max-w-sm mx-auto border border-[#E5E7EB] rounded-lg overflow-hidden bg-white p-2">
                            <img src="{{ route('admin.payments.proof', $payment) }}" alt="Bukti Transfer" class="w-full h-auto object-contain max-h-80 rounded" />
                        </div>
                    @else
                        <div class="p-3 bg-white rounded border border-[#E5E7EB] text-xs text-[#64748B] flex items-center gap-2">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <span>Dokumen format PDF. Silakan klik tombol di atas untuk membuka dokumen bukti transfer.</span>
                        </div>
                    @endif
                </div>
            @else
                <div class="p-4 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 text-xs">
                    Pengguna belum mengunggah file bukti transfer.
                </div>
            @endif
        </div>

        {{-- Status Riwayat Verifikasi --}}
        @if($payment->isVerified())
        <div class="p-4 rounded-lg bg-[#E8F5ED] border border-green-200 text-xs text-[#065F38] space-y-1">
            <p class="font-bold text-sm">Pembayaran Telah Diverifikasi</p>
            <p>Diverifikasi oleh: <strong>{{ $payment->verifier->name ?? 'Administrator' }}</strong> pada {{ $payment->verified_at ? $payment->verified_at->format('d M Y H:i') : '-' }}</p>
            @if($payment->admin_notes)
                <p>Catatan: {{ $payment->admin_notes }}</p>
            @endif
        </div>
        @endif

        @if($payment->isRejected())
        <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-xs text-red-800 space-y-1">
            <p class="font-bold text-sm">Pembayaran Ditolak</p>
            <p>Ditolak oleh: <strong>{{ $payment->verifier->name ?? 'Administrator' }}</strong> pada {{ $payment->verified_at ? $payment->verified_at->format('d M Y H:i') : '-' }}</p>
            <p>Alasan Penolakan: <strong>{{ $payment->rejection_reason ?? '-' }}</strong></p>
        </div>
        @endif

        {{-- Panel Aksi Verifikasi / Tolak --}}
        @if(!$payment->isVerified())
        <div class="pt-4 border-t border-[#E5E7EB]">
            <div class="flex flex-wrap items-center gap-3">
                <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menerima dan memverifikasi pembayaran ini?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-[#087443] hover:bg-[#065F38] text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs">
                        Terima
                    </button>
                </form>

                <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak pembayaran ini?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs">
                        Tolak
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

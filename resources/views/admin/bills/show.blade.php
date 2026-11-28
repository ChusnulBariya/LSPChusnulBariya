@extends('layouts.admin')
@section('page-title', 'Rincian Tagihan ' . $bill->bill_number)
@section('title', 'Rincian Tagihan — Panel Admin SIP-PASAR')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Tagihan {{ $bill->bill_number }}</h1>
            <p class="text-[#64748B] text-sm mt-1">Informasi lengkap rincian tagihan dan pembayaran pedagang.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.bills.index') }}" class="text-xs sm:text-sm font-semibold text-[#087443] hover:text-[#065F38] transition">
                &larr; Kembali
            </a>
            @if($bill->isUnpaid())
            <a href="{{ route('admin.bills.edit', $bill) }}" class="px-3.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition">
                Ubah Tagihan
            </a>
            @endif
        </div>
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

    {{-- Kartu Detail Tagihan --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-6">
        <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-4">
            <div>
                <span class="text-xs text-[#64748B]">Nomor Tagihan</span>
                <p class="text-lg font-bold text-[#087443] font-mono">{{ $bill->bill_number }}</p>
            </div>
            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $bill->status_badge_class }}">
                {{ $bill->status_label }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs sm:text-sm">
            {{-- Bagian Pedagang --}}
            <div class="space-y-3 p-4 rounded-lg bg-[#F8FAF9] border border-[#E5E7EB]">
                <h2 class="text-xs font-bold text-[#087443] uppercase tracking-wider">Data Pedagang</h2>
                <div>
                    <span class="text-[#64748B] text-xs block">Nama Lengkap</span>
                    <span class="font-semibold text-[#1F2937] block mt-0.5">{{ $bill->user->name ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-[#64748B] text-xs block">Email & Telepon</span>
                    <span class="text-[#1F2937] block mt-0.5">{{ $bill->user->email ?? '-' }} &middot; {{ $bill->user->phone ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-[#64748B] text-xs block">Nomor Kios & Zona</span>
                    <span class="text-[#1F2937] block mt-0.5">{{ $bill->user->stall_number ?? '-' }} ({{ $bill->user->market_zone ?? '-' }})</span>
                </div>
            </div>

            {{-- Bagian Layanan & Pasar --}}
            <div class="space-y-3 p-4 rounded-lg bg-[#F8FAF9] border border-[#E5E7EB]">
                <h2 class="text-xs font-bold text-[#087443] uppercase tracking-wider">Rincian Layanan & Lokasi</h2>
                <div>
                    <span class="text-[#64748B] text-xs block">Nama Pasar</span>
                    <span class="font-semibold text-[#1F2937] block mt-0.5">{{ $bill->market->name ?? 'Pasar Rakyat' }}</span>
                </div>
                <div>
                    <span class="text-[#64748B] text-xs block">Jenis Pembayaran</span>
                    <span class="font-medium text-[#1F2937] block mt-0.5">{{ $bill->payment_type }}</span>
                </div>
                <div>
                    <span class="text-[#64748B] text-xs block">Periode Tagihan</span>
                    <span class="font-bold text-[#1F2937] block mt-0.5">{{ $bill->billing_period }}</span>
                </div>
            </div>
        </div>

        {{-- Finansial & Tanggal --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
            <div class="p-4 rounded-lg bg-[#E8F5ED] border border-green-200">
                <span class="text-xs text-[#065F38] font-medium block">Nominal Tagihan</span>
                <span class="text-2xl font-bold text-[#087443] block mt-1">{{ $bill->formatted_amount }}</span>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-[#E5E7EB]">
                <span class="text-xs text-[#64748B] font-medium block">Jatuh Tempo</span>
                <span class="text-base font-bold text-[#1F2937] block mt-1">
                    {{ $bill->due_date ? $bill->due_date->format('d M Y') : '-' }}
                </span>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-[#E5E7EB]">
                <span class="text-xs text-[#64748B] font-medium block">Dibuat Oleh</span>
                <span class="text-sm font-semibold text-[#1F2937] block mt-1">
                    {{ $bill->creator->name ?? 'Administrator' }}
                </span>
                <span class="text-[11px] text-[#64748B] block">{{ $bill->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        {{-- Bukti / Status Pembayaran --}}
        <div class="pt-4 border-t border-[#E5E7EB] space-y-4">
            <h2 class="text-sm font-bold text-[#1F2937]">Bukti Transfer & Status Pembayaran</h2>

            @php $proofFile = $bill->proof_path ?? $bill->payment_proof; @endphp
            @if($proofFile)
                @php $fileExt = strtolower(pathinfo($proofFile, PATHINFO_EXTENSION)); @endphp
                <div class="p-4 rounded-lg bg-slate-50 border border-[#E5E7EB] space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div>
                            <p class="font-semibold text-[#1F2937]">Tanggal Transfer: {{ $bill->transfer_date ? $bill->transfer_date->format('d M Y') : '-' }}</p>
                            @if($bill->user_notes)
                                <p class="text-[#64748B] mt-0.5">Catatan Pedagang: {{ $bill->user_notes }}</p>
                            @endif
                        </div>
                        <a href="{{ route('admin.payments.proof', $bill) }}" target="_blank"
                           class="px-3.5 py-2 bg-white border border-[#E5E7EB] rounded-lg text-xs font-semibold text-[#087443] hover:bg-green-50 transition inline-flex items-center gap-1.5 self-start sm:self-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            </svg>
                            <span>Lihat Bukti Transfer</span>
                        </a>
                    </div>

                    @if(in_array($fileExt, ['jpg', 'jpeg', 'png']))
                        <div class="max-w-sm border border-[#E5E7EB] rounded-lg overflow-hidden bg-white p-2">
                            <img src="{{ route('admin.payments.proof', $bill) }}" alt="Bukti Transfer" class="w-full h-auto object-contain max-h-80 rounded" />
                        </div>
                    @else
                        <div class="p-3 bg-white rounded border border-[#E5E7EB] text-xs text-[#64748B] flex items-center gap-2">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <span>Dokumen format PDF. Klik tombol di atas untuk membuka bukti transfer.</span>
                        </div>
                    @endif
                </div>
            @else
                <div class="p-4 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 text-xs">
                    Pedagang belum mengunggah bukti transfer.
                </div>
            @endif

            @if($bill->isVerified())
            <div class="p-4 rounded-lg bg-[#E8F5ED] border border-green-200 text-xs text-[#065F38] space-y-1">
                <p class="font-bold text-sm">Pembayaran Terverifikasi</p>
                <p>Diverifikasi oleh: <strong>{{ $bill->verifier->name ?? 'Administrator' }}</strong> pada {{ $bill->verified_at ? $bill->verified_at->format('d M Y H:i') : '-' }}</p>
            </div>
            @elseif($bill->isRejected())
            <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-xs text-red-800 space-y-1">
                <p class="font-bold text-sm">Pembayaran Ditolak</p>
                <p>Ditolak oleh: <strong>{{ $bill->verifier->name ?? 'Administrator' }}</strong> pada {{ $bill->verified_at ? $bill->verified_at->format('d M Y H:i') : '-' }}</p>
            </div>
            @endif

            @if($bill->isPending())
            <div class="pt-3 flex flex-wrap items-center gap-3">
                <form action="{{ route('admin.payments.approve', $bill) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menerima dan memverifikasi pembayaran ini?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-[#087443] hover:bg-[#065F38] text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs">
                        Terima
                    </button>
                </form>

                <form action="{{ route('admin.payments.reject', $bill) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak bukti pembayaran ini?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs">
                        Tolak
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

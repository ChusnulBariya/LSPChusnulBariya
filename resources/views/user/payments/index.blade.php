@extends('layouts.user')
@section('title', 'Pembayaran Saya — SIP-PASAR')

@section('content')
<div class="space-y-5">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Pembayaran Saya</h1>
        <p class="text-[#64748B] text-sm mt-1">Kelola tagihan layanan kebersihan pasar dan lihat riwayat pembayaran Anda.</p>
        <p class="text-xs text-[#64748B] mt-1">Tagihan Layanan Kebersihan (Simulasi)</p>
    </div>

    {{-- Alert Success / Error --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg p-3.5 text-sm">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-3.5 text-sm">
        {{ session('error') }}
    </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white border border-[#E5E7EB] rounded-lg p-4">
        <form method="GET" action="{{ route('user.payments.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-[#64748B] mb-1">Status</label>
                <select name="status" class="w-full h-10 text-sm border border-[#E5E7EB] rounded-md px-3 bg-white text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">
                    <option value="">Semua Status</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-[#64748B] mb-1">Pasar</label>
                <select name="market_id" class="w-full h-10 text-sm border border-[#E5E7EB] rounded-md px-3 bg-white text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">
                    <option value="">Semua Pasar</option>
                    @foreach($markets as $m)
                        <option value="{{ $m->id }}" {{ request('market_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-[#64748B] mb-1">Periode</label>
                <input type="text" name="billing_period" value="{{ request('billing_period') }}" placeholder="Contoh: November 2026"
                       class="w-full h-10 text-sm border border-[#E5E7EB] rounded-md px-3 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full h-10 bg-[#087443] hover:bg-[#065F38] text-white px-4 rounded-md text-sm font-medium transition">
                    Filter
                </button>
                @if(request()->hasAny(['status', 'market_id', 'billing_period']))
                    <a href="{{ route('user.payments.index') }}" class="h-10 inline-flex items-center px-3 border border-[#E5E7EB] text-[#64748B] hover:text-[#1F2937] rounded-md text-sm font-medium transition">
                        Atur Ulang
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Daftar Kartu Tagihan --}}
    @if($payments->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($payments as $p)
            <div class="bg-white border border-[#E5E7EB] rounded-lg p-5 flex flex-col justify-between">
                <div class="space-y-3">
                    {{-- Nomor Tagihan, Jenis Pembayaran, Status --}}
                    <div class="flex items-start justify-between gap-3 pb-3 border-b border-[#E5E7EB]">
                        <div>
                            <p class="text-xs font-mono font-semibold text-[#64748B]">{{ $p->bill_number }}</p>
                            <h2 class="text-base font-semibold text-[#1F2937] mt-0.5">{{ $p->payment_type }}</h2>
                        </div>
                        <span class="text-xs font-semibold shrink-0
                            {{ $p->isVerified() ? 'text-[#087443]' : '' }}
                            {{ $p->isPending() ? 'text-amber-700' : '' }}
                            {{ $p->isRejected() ? 'text-red-700' : '' }}
                            {{ $p->isUnpaid() || $p->isCancelled() ? 'text-[#64748B]' : '' }}">
                            {{ $p->status_label }}
                        </span>
                    </div>

                    {{-- Periode, Jatuh Tempo, Nominal Tagihan --}}
                    <div class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-xs">
                        <div>
                            <span class="text-[#64748B] block">Periode</span>
                            <span class="font-medium text-[#1F2937] mt-0.5 block">{{ $p->billing_period }}</span>
                        </div>
                        <div>
                            <span class="text-[#64748B] block">Jatuh Tempo</span>
                            <span class="font-medium text-[#1F2937] mt-0.5 block">
                                {{ $p->due_date ? $p->due_date->format('d M Y') : '-' }}
                            </span>
                        </div>
                        <div class="col-span-2 pt-1">
                            <span class="text-[#64748B] block">Nominal Tagihan</span>
                            <span class="text-base font-bold text-[#1F2937] mt-0.5 block">{{ $p->formatted_amount }}</span>
                        </div>
                    </div>

                    {{-- Alasan Penolakan Jika Ada --}}
                    @if($p->isRejected() && $p->rejection_reason)
                    <div class="bg-red-50 border border-red-200 rounded-md p-2.5 text-xs text-red-800">
                        <strong class="font-semibold">Alasan Penolakan:</strong> {{ $p->rejection_reason }}
                    </div>
                    @endif
                </div>

                {{-- Action Button --}}
                <div class="pt-4 mt-4 border-t border-[#E5E7EB]">
                    <a href="{{ route('user.payments.show', $p) }}"
                       class="w-full inline-flex items-center justify-center px-4 py-2 rounded-md text-sm font-medium transition
                       {{ $p->isUnpaid() || $p->isRejected() ? 'bg-[#087443] hover:bg-[#065F38] text-white' : 'bg-slate-100 hover:bg-slate-200 text-[#1F2937]' }}">
                        @if($p->isUnpaid() || $p->isRejected())
                            Lihat Rincian &amp; Bayar
                        @else
                            Lihat Rincian
                        @endif
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $payments->links() }}
        </div>
    @else
        {{-- Empty State --}}
        <div class="bg-white border border-[#E5E7EB] rounded-lg p-10 text-center">
            <h2 class="text-base font-semibold text-[#1F2937]">Belum ada tagihan.</h2>
            <p class="text-sm text-[#64748B] mt-1">Tagihan layanan kebersihan pasar yang diterbitkan oleh administrator akan muncul di halaman ini.</p>
        </div>
    @endif
</div>
@endsection

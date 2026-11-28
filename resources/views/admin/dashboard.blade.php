@extends('layouts.admin')
@section('page-title', 'Dasbor')
@section('title', 'Dasbor — SIP-PASAR')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    {{-- Header Title --}}
    <div>
        <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Ringkasan Dasbor</h1>
        <p class="text-sm text-[#64748B] mt-1">Aktivitas pelayanan pasar</p>
    </div>

    {{-- A. Ringkasan Pengaduan (4 Kartu) --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-semibold text-[#1F2937]">Ringkasan Pengaduan</h2>
            <a href="{{ route('admin.complaints.index') }}" class="text-xs text-[#087443] hover:text-[#065F38] font-medium">
                Kelola Pengaduan &rarr;
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                <p class="text-3xl font-bold text-[#087443] tracking-tight">{{ $stats['total_complaints'] }}</p>
                <p class="text-sm text-[#64748B] mt-2 font-medium">Total Pengaduan</p>
            </div>
            <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                <p class="text-3xl font-bold text-[#087443] tracking-tight">{{ $stats['pending_complaints'] }}</p>
                <p class="text-sm text-[#64748B] mt-2 font-medium">Menunggu Keputusan</p>
            </div>
            <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                <p class="text-3xl font-bold text-[#087443] tracking-tight">{{ $stats['accepted_complaints'] }}</p>
                <p class="text-sm text-[#64748B] mt-2 font-medium">Pengaduan Diterima</p>
            </div>
            <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                <p class="text-3xl font-bold text-red-600 tracking-tight">{{ $stats['rejected_complaints'] }}</p>
                <p class="text-sm text-[#64748B] mt-2 font-medium">Pengaduan Ditolak</p>
            </div>
        </div>
    </div>

    {{-- B. Ringkasan Pembayaran (2 Kartu) --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-semibold text-[#1F2937]">Ringkasan Pembayaran</h2>
            <a href="{{ route('admin.bills.index') }}" class="text-xs text-[#087443] hover:text-[#065F38] font-medium">
                Kelola Tagihan &rarr;
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                <p class="text-3xl font-bold text-[#087443] tracking-tight">{{ $stats['unpaid_bills'] }}</p>
                <p class="text-sm text-[#64748B] mt-2 font-medium">Belum Dibayar</p>
            </div>
            <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                <p class="text-3xl font-bold text-[#087443] tracking-tight">{{ $stats['pending_bill_verifications'] }}</p>
                <p class="text-sm text-[#64748B] mt-2 font-medium">Menunggu Verifikasi Pembayaran</p>
            </div>
        </div>
    </div>

    {{-- Pengaduan Terbaru --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[8px] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col">
        <div class="flex items-center justify-between mb-3 pb-2 border-b border-[#E5E7EB]">
            <h2 class="text-sm font-semibold text-[#1F2937]">Pengaduan Terbaru</h2>
            <a href="{{ route('admin.complaints.index') }}" class="text-xs text-[#087443] hover:text-[#065F38] font-medium">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="divide-y divide-[#E5E7EB]">
            @forelse($recentComplaints as $complaint)
            <div class="py-3 first:pt-1 last:pb-1 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <a href="{{ route('admin.complaints.show', $complaint) }}" class="text-sm font-medium text-[#1F2937] hover:text-[#087443] block truncate">
                        {{ $loop->iteration }}. {{ $complaint->category->name ?? 'Pengaduan' }}
                    </a>
                    <p class="text-xs text-[#64748B] mt-0.5">
                        {{ $complaint->user->name ?? 'Pengguna' }} &middot; {{ $complaint->market_name_display }}
                    </p>
                </div>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium shrink-0 {{ $complaint->status_badge_class }}">
                    {{ $complaint->status_label }}
                </span>
            </div>
            @empty
            <div class="py-6 text-center text-xs text-[#64748B]">
                Belum ada pengaduan.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

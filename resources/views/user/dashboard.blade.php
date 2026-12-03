@extends('layouts.user')
@section('title', 'Dasbor — SIP-PASAR')

@section('content')
<div class="space-y-6">
    {{-- Bagian Sambutan & CTA --}}
    <div class="bg-white border border-[#E5E7EB] rounded-xl p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4 min-w-0">
            <div class="w-12 h-12 rounded-xl bg-[#E8F5ED] text-[#087443] flex items-center justify-center shrink-0 border border-green-200/70">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-bold text-[#1F2937] tracking-tight truncate">
                        Selamat Datang, {{ $user->name }}!
                    </h1>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E8F5ED] text-[#087443] border border-green-200/70">
                        {{ $user->isMerchant() ? 'Pedagang' : 'Pengunjung Pasar' }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-[#64748B] mt-1">
                    {{ $user->isMerchant()
                        ? 'Pantau pengaduan pasar, kelola tagihan kebersihan, dan ikuti pengumuman resmi pengelola.'
                        : 'Sampaikan pengaduan kondisi pasar dan ikuti pengumuman resmi terbaru dari pengelola.' }}
                </p>
            </div>
        </div>

        <div class="shrink-0">
            @if($user->isVerified())
                <a href="{{ route('user.complaints.create') }}"
                   class="inline-flex items-center justify-center gap-2 bg-[#087443] hover:bg-[#065F38] text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs w-full sm:w-auto">
                    <span class="text-base leading-none font-bold">+</span> Buat Pengaduan
                </a>
            @elseif($user->isPending())
                <span class="inline-flex items-center justify-center gap-2 bg-yellow-50 text-yellow-700 border border-yellow-200 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-medium w-full sm:w-auto">
                    Akun menunggu verifikasi administrator
                </span>
            @else
                <span class="inline-flex items-center justify-center gap-2 bg-red-50 text-red-700 border border-red-200 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-medium w-full sm:w-auto">
                    Akun ditolak
                </span>
            @endif
        </div>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E5E7EB] rounded-xl p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-[#64748B]">Total Pengaduan</p>
                <p class="text-2xl font-bold text-[#1F2937] mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
            </div>
        </div>

        <div class="bg-white border border-[#E5E7EB] rounded-xl p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-[#64748B]">Pengaduan Menunggu</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white border border-[#E5E7EB] rounded-xl p-4 sm:p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-[#64748B]">Pengaduan Diterima</p>
                <p class="text-2xl font-bold text-[#087443] mt-1">{{ $stats['accepted'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-[#E8F5ED] text-[#087443] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Bagian Utama: Pengaduan Saya & Tagihan Pembayaran (Khusus Pedagang) --}}
    <div class="grid grid-cols-1 {{ $user->isMerchant() ? 'lg:grid-cols-2' : '' }} gap-6 items-start">
        {{-- Pengaduan Saya --}}
        <div class="bg-white border border-[#E5E7EB] rounded-xl p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E5E7EB]">
                <h2 class="text-base sm:text-lg font-bold text-[#1F2937]">Pengaduan Saya</h2>
                @if($user->isVerified())
                    <a href="{{ route('user.complaints.index') }}" class="text-xs sm:text-sm font-semibold text-[#087443] hover:text-[#065F38] transition">
                        Lihat Semua &rarr;
                    </a>
                @endif
            </div>

            @if($recentComplaints->count() > 0)
                <div class="divide-y divide-[#E5E7EB]">
                    @foreach($recentComplaints as $complaint)
                        <a href="{{ route('user.complaints.show', $complaint) }}"
                           class="py-3 first:pt-1 last:pb-1 block hover:bg-slate-50/80 -mx-2 px-2 rounded-lg transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-[#1F2937] truncate">
                                        {{ $complaint->category->name ?? 'Pengaduan' }}
                                    </p>
                                    <p class="text-xs text-[#64748B] mt-0.5 truncate">
                                        {{ $complaint->market_name_display }} &middot; {{ $complaint->created_at->format('d M Y') }}
                                    </p>
                                </div>
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium shrink-0 {{ $complaint->status_badge_class }}">
                                    {{ $complaint->status_label }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="py-10 flex flex-col items-center justify-center text-center">
                    <div class="w-11 h-11 rounded-full bg-slate-100 text-[#94A3B8] flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-[#64748B]">Belum ada pengaduan.</p>
                    <p class="text-xs text-[#94A3B8] mt-1">Pengaduan yang Anda kirimkan akan tampil di sini.</p>
                </div>
            @endif
        </div>

        @if($user->isMerchant())
            {{-- Tagihan Pembayaran (Khusus Pedagang) --}}
            <div class="bg-white border border-[#E5E7EB] rounded-xl p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E5E7EB]">
                    <h2 class="text-base sm:text-lg font-bold text-[#1F2937]">Tagihan Pembayaran</h2>
                    <a href="{{ route('user.payments.index') }}" class="text-xs sm:text-sm font-semibold text-[#087443] hover:text-[#065F38] transition">
                        Lihat Pembayaran &rarr;
                    </a>
                </div>

                @if($latestBills->count() > 0)
                    <div class="divide-y divide-[#E5E7EB]">
                        @foreach($latestBills as $bill)
                            @php
                                $billBadge = match (true) {
                                    $bill->isVerified() => 'bg-[#E8F5ED] text-[#087443] border border-green-200',
                                    $bill->isPending() => 'bg-blue-50 text-blue-700 border border-blue-200',
                                    $bill->isRejected() => 'bg-red-50 text-red-700 border border-red-200',
                                    $bill->isUnpaid() => 'bg-amber-50 text-amber-800 border border-amber-200',
                                    default => 'bg-slate-100 text-slate-600 border border-slate-200',
                                };
                            @endphp
                            <a href="{{ route('user.payments.show', $bill) }}"
                               class="py-3 first:pt-1 last:pb-1 block hover:bg-slate-50/80 -mx-2 px-2 rounded-lg transition">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#1F2937]">{{ $bill->formatted_amount }}</p>
                                        <p class="text-xs text-[#64748B] mt-0.5 truncate">
                                            {{ $bill->billing_period }} &middot; {{ $bill->bill_number }}
                                        </p>
                                    </div>
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium shrink-0 {{ $billBadge }}">
                                        {{ $bill->status_label }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="py-10 flex flex-col items-center justify-center text-center">
                        <div class="w-11 h-11 rounded-full bg-slate-100 text-[#94A3B8] flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-[#64748B]">Belum ada tagihan.</p>
                        <p class="text-xs text-[#94A3B8] mt-1">Tagihan layanan kebersihan Anda akan tampil di sini.</p>
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- Pengumuman Terbaru (Konsisten 1 kolom untuk Pedagang dan Pengunjung) --}}
    @include('user.partials.dashboard-announcements', ['announcements' => $announcements])
</div>
@endsection

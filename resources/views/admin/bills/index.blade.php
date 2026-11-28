@extends('layouts.admin')
@section('page-title', 'Daftar Tagihan')
@section('title', 'Daftar Tagihan — Panel Admin SIP-PASAR')

@section('content')
<div class="space-y-6">
    {{-- Header & Button --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Daftar Tagihan Pedagang</h1>
            <p class="text-[#64748B] text-sm mt-1">Kelola tagihan layanan kebersihan pasar untuk pedagang terdaftar.</p>
        </div>
        <a href="{{ route('admin.bills.create') }}"
           class="inline-flex items-center gap-2 bg-[#087443] hover:bg-[#065F38] text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs self-start sm:self-auto">
            <span class="text-base leading-none font-bold">+</span>
            <span>Buat Tagihan Baru</span>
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

    {{-- Filter Bar --}}
    <div class="bg-white border border-[#E5E7EB] rounded-lg p-4 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <form method="GET" action="{{ route('admin.bills.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-xs font-semibold text-[#64748B] mb-1">Cari Tagihan / Pedagang</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No Tagihan / Nama..."
                       class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-md px-3 py-2 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#64748B] mb-1">Pasar</label>
                <select name="market_id" class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-md px-3 py-2 bg-white focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">
                    <option value="">Semua Pasar</option>
                    @foreach($markets as $m)
                        <option value="{{ $m->id }}" {{ request('market_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#64748B] mb-1">Periode</label>
                <input type="text" name="billing_period" value="{{ request('billing_period') }}" placeholder="Contoh: November 2026"
                       class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-md px-3 py-2 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#64748B] mb-1">Status</label>
                <select name="status" class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-md px-3 py-2 bg-white focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">
                    <option value="">Semua Status</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-[#087443] hover:bg-[#065F38] text-white px-4 py-2 rounded-md text-xs sm:text-sm font-semibold transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'market_id', 'billing_period', 'status']))
                    <a href="{{ route('admin.bills.index') }}" class="px-3 py-2 border border-[#E5E7EB] text-[#64748B] hover:text-[#1F2937] rounded-md text-xs sm:text-sm font-medium transition">
                        Atur Ulang
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Tagihan --}}
    <div class="bg-white border border-[#E5E7EB] rounded-lg overflow-hidden shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAF9] text-[#64748B] font-semibold border-b border-[#E5E7EB]">
                    <tr>
                        <th class="py-3 px-4">No. Tagihan</th>
                        <th class="py-3 px-4">Pedagang</th>
                        <th class="py-3 px-4">Pasar</th>
                        <th class="py-3 px-4">Periode</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4">Jatuh Tempo</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB]">
                    @forelse($bills as $bill)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-[#087443]">
                            {{ $bill->bill_number }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-semibold text-[#1F2937] block">{{ $bill->user->name ?? 'Pedagang' }}</span>
                            <span class="text-xs text-[#64748B]">Kios: {{ $bill->user->stall_number ?? '-' }} &middot; {{ $bill->user->phone ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-[#1F2937]">
                            {{ $bill->market->name ?? 'Pasar Rakyat' }}
                        </td>
                        <td class="py-3.5 px-4 text-[#1F2937] font-medium">
                            {{ $bill->billing_period }}
                        </td>
                        <td class="py-3.5 px-4 font-bold text-[#087443]">
                            {{ $bill->formatted_amount }}
                        </td>
                        <td class="py-3.5 px-4 text-[#64748B]">
                            {{ $bill->due_date ? $bill->due_date->format('d/m/Y') : '-' }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $bill->status_badge_class }}">
                                {{ $bill->status_label }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.bills.show', $bill) }}"
                                   class="text-xs font-semibold text-[#087443] hover:text-[#065F38] hover:underline">
                                    Rincian
                                </a>
                                @if($bill->isUnpaid())
                                <a href="{{ route('admin.bills.edit', $bill) }}"
                                   class="text-xs font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                    Ubah
                                </a>
                                <form action="{{ route('admin.bills.cancel', $bill) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan tagihan ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 hover:underline">
                                        Batalkan
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-[#64748B]">
                            Belum ada tagihan yang dibuat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bills->hasPages())
        <div class="p-4 border-t border-[#E5E7EB]">
            {{ $bills->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

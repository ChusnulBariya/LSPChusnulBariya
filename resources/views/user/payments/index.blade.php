@extends('layouts.user')
@section('title', 'Pembayaran Saya — SIP-PASAR')

@section('content')
<div class="space-y-4">
    {{-- Judul --}}
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#1F2937] tracking-tight">Pembayaran Saya</h1>
        <p class="text-[#64748B] text-sm mt-0.5">Lihat tagihan dan riwayat pembayaran Anda.</p>
    </div>

    {{-- Alert Success / Error --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg p-3 text-sm">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-3 text-sm">
        {{ session('error') }}
    </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white border border-[#E5E7EB] rounded-lg p-3">
        <form method="GET" action="{{ route('user.payments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 items-end">
            <div>
                <label class="block text-xs font-medium text-[#64748B] mb-1">Status</label>
                <select name="status" class="w-full h-9 text-sm border border-[#E5E7EB] rounded-md px-2.5 bg-white text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">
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
                <select name="market_id" class="w-full h-9 text-sm border border-[#E5E7EB] rounded-md px-2.5 bg-white text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">
                    <option value="">Semua Pasar</option>
                    @foreach($markets as $m)
                        <option value="{{ $m->id }}" {{ request('market_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-[#64748B] mb-1">Periode</label>
                <input type="text" name="billing_period" value="{{ request('billing_period') }}" placeholder="Contoh: November 2026"
                       class="w-full h-9 text-sm border border-[#E5E7EB] rounded-md px-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full h-9 bg-[#087443] hover:bg-[#065F38] text-white px-4 rounded-md text-sm font-medium transition">
                    Filter
                </button>
                @if(request()->hasAny(['status', 'market_id', 'billing_period']))
                    <a href="{{ route('user.payments.index') }}" class="h-9 inline-flex items-center px-3 border border-[#E5E7EB] text-[#64748B] hover:text-[#1F2937] rounded-md text-sm font-medium whitespace-nowrap transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Daftar Tagihan --}}
    @if($payments->count() > 0)
        {{-- Tampilan Tabel Desktop --}}
        <div class="hidden md:block bg-white border border-[#E5E7EB] rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-[#E5E7EB]">
                        <tr>
                            <th class="px-4 py-3 text-xs font-semibold text-[#64748B] uppercase tracking-wider">Nomor Tagihan</th>
                            <th class="px-4 py-3 text-xs font-semibold text-[#64748B] uppercase tracking-wider">Periode</th>
                            <th class="px-4 py-3 text-xs font-semibold text-[#64748B] uppercase tracking-wider">Jatuh Tempo</th>
                            <th class="px-4 py-3 text-xs font-semibold text-[#64748B] uppercase tracking-wider">Nominal</th>
                            <th class="px-4 py-3 text-xs font-semibold text-[#64748B] uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-xs font-semibold text-[#64748B] uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB] text-sm">
                        @foreach($payments as $p)
                        @php
                            $badgeClass = match (true) {
                                $p->isVerified() => 'bg-[#E8F5ED] text-[#087443] border border-green-200',
                                $p->isPending() => 'bg-blue-50 text-blue-700 border border-blue-200',
                                $p->isRejected() => 'bg-red-50 text-red-700 border border-red-200',
                                $p->isUnpaid() => 'bg-amber-50 text-amber-800 border border-amber-200',
                                default => 'bg-slate-100 text-slate-600 border border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-[#1F2937] whitespace-nowrap">{{ $p->bill_number }}</td>
                            <td class="px-4 py-3 text-[#1F2937] whitespace-nowrap">{{ $p->billing_period }}</td>
                            <td class="px-4 py-3 text-[#64748B] whitespace-nowrap">{{ $p->due_date ? $p->due_date->format('d M Y') : '-' }}</td>
                            <td class="px-4 py-3 font-semibold text-[#1F2937] whitespace-nowrap">{{ $p->formatted_amount }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                                    {{ $p->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if($p->isUnpaid() || $p->isRejected())
                                    <a href="{{ route('user.payments.show', $p) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-md text-xs font-semibold bg-[#087443] hover:bg-[#065F38] text-white transition">
                                        Bayar
                                    </a>
                                @else
                                    <a href="{{ route('user.payments.show', $p) }}"
                                       class="inline-flex items-center justify-center px-3 py-1.5 rounded-md text-xs font-medium border border-[#E5E7EB] text-[#1F2937] hover:bg-slate-50 transition">
                                        Lihat Rincian
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tampilan Ringkas Smartphone --}}
        <div class="md:hidden space-y-2.5">
            @foreach($payments as $p)
            @php
                $badgeClass = match (true) {
                    $p->isVerified() => 'bg-[#E8F5ED] text-[#087443] border border-green-200',
                    $p->isPending() => 'bg-blue-50 text-blue-700 border border-blue-200',
                    $p->isRejected() => 'bg-red-50 text-red-700 border border-red-200',
                    $p->isUnpaid() => 'bg-amber-50 text-amber-800 border border-amber-200',
                    default => 'bg-slate-100 text-slate-600 border border-slate-200',
                };
            @endphp
            <div class="bg-white border border-[#E5E7EB] rounded-lg p-3.5 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-semibold text-[#1F2937]">{{ $p->bill_number }}</span>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                        {{ $p->status_label }}
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-[#64748B] block">Periode</span>
                        <span class="font-medium text-[#1F2937]">{{ $p->billing_period }}</span>
                    </div>
                    <div>
                        <span class="text-[#64748B] block">Jatuh Tempo</span>
                        <span class="font-medium text-[#1F2937]">{{ $p->due_date ? $p->due_date->format('d M Y') : '-' }}</span>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-[#E5E7EB]">
                    <span class="text-sm font-bold text-[#1F2937]">{{ $p->formatted_amount }}</span>
                    @if($p->isUnpaid() || $p->isRejected())
                        <a href="{{ route('user.payments.show', $p) }}"
                           class="inline-flex items-center justify-center px-4 py-1.5 rounded-md text-xs font-semibold bg-[#087443] hover:bg-[#065F38] text-white transition">
                            Bayar
                        </a>
                    @else
                        <a href="{{ route('user.payments.show', $p) }}"
                           class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-md text-xs font-medium border border-[#E5E7EB] text-[#1F2937] hover:bg-slate-50 transition">
                            Lihat Rincian
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="bg-white border border-[#E5E7EB] rounded-lg overflow-hidden">
            @include('admin.partials.pagination', ['paginator' => $payments])
        </div>
    @else
        {{-- Empty State --}}
        <div class="bg-white border border-[#E5E7EB] rounded-lg p-8 text-center">
            <h2 class="text-base font-semibold text-[#1F2937]">Belum ada tagihan.</h2>
            <p class="text-sm text-[#64748B] mt-1">Tagihan yang diterbitkan oleh administrator akan muncul di sini.</p>
        </div>
    @endif
</div>
@endsection

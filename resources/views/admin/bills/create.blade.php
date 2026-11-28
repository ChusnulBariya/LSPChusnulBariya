@extends('layouts.admin')
@section('page-title', 'Buat Tagihan Baru')
@section('title', 'Buat Tagihan Baru — Panel Admin SIP-PASAR')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Buat Tagihan Baru</h1>
            <p class="text-[#64748B] text-sm mt-1">Terbitkan tagihan layanan kebersihan pasar.</p>
        </div>
        <a href="{{ route('admin.bills.index') }}" class="text-xs sm:text-sm font-semibold text-[#087443] hover:text-[#065F38] transition">
            &larr; Kembali
        </a>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 sm:p-8 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <form action="{{ route('admin.bills.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- 1. Pilih Pedagang --}}
            <div>
                <label for="user_id" class="block text-xs font-semibold text-[#1F2937] mb-1.5">
                    Pilih Pedagang
                </label>
                <select id="user_id" name="user_id" required
                        class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 bg-white text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">
                    <option value="">— Pilih Pedagang —</option>
                    @foreach($merchants as $merchant)
                        <option value="{{ $merchant->id }}" data-market-id="{{ $merchant->market_id }}" {{ old('user_id') == $merchant->id ? 'selected' : '' }}>
                            {{ $merchant->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 2. Pilih Pasar --}}
            <div>
                <label for="market_id" class="block text-xs font-semibold text-[#1F2937] mb-1.5">
                    Pilih Pasar
                </label>
                <select id="market_id" name="market_id" required
                        class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 bg-white text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">
                    <option value="">— Pilih Pasar —</option>
                    @foreach($markets as $m)
                        <option value="{{ $m->id }}" {{ old('market_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 3 & 4. Periode Tagihan & Nominal Tagihan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="billing_period" class="block text-xs font-semibold text-[#1F2937] mb-1.5">
                        Periode Tagihan
                    </label>
                    <input type="text" id="billing_period" name="billing_period" value="{{ old('billing_period', now()->translatedFormat('F Y')) }}" required placeholder="Contoh: November 2026"
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                </div>

                <div>
                    <label for="amount" class="block text-xs font-semibold text-[#1F2937] mb-1.5">
                        Nominal Tagihan (Rp)
                    </label>
                    <input type="number" id="amount" name="amount" value="{{ old('amount', $settings->simulation_rate ?? 50000) }}" min="0" step="1000" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                </div>
            </div>

            {{-- 5. Tanggal Jatuh Tempo --}}
            <div>
                <label for="due_date" class="block text-xs font-semibold text-[#1F2937] mb-1.5">
                    Tanggal Jatuh Tempo
                </label>
                <input type="date" id="due_date" name="due_date" value="{{ old('due_date', now()->endOfMonth()->toDateString()) }}" required
                       class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
            </div>

            {{-- Submit Button --}}
            <div class="pt-3 border-t border-[#E5E7EB] flex items-center justify-end">
                <button type="submit" class="bg-[#087443] hover:bg-[#065F38] text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs">
                    Simpan Tagihan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('user_id').addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const marketId = selectedOption ? selectedOption.dataset.marketId : '';
    if (marketId) {
        const marketSelect = document.getElementById('market_id');
        if (marketSelect) {
            marketSelect.value = marketId;
        }
    }
});
</script>
@endpush
@endsection

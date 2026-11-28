@extends('layouts.admin')
@section('page-title', 'Edit Tagihan #' . $bill->bill_number)
@section('title', 'Edit Tagihan — Panel Admin SIP-PASAR')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Edit Tagihan #{{ $bill->bill_number }}</h1>
            <p class="text-[#64748B] text-sm mt-1">Perbarui nominal atau tanggal jatuh tempo sebelum pembayaran dilakukan.</p>
        </div>
        <a href="{{ route('admin.bills.show', $bill) }}" class="text-xs sm:text-sm font-semibold text-[#087443] hover:text-[#065F38] transition">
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

    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-5">
        {{-- Readonly Header Info --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-lg bg-[#F8FAF9] border border-[#E5E7EB] text-xs">
            <div>
                <span class="text-[#64748B] block">Pedagang</span>
                <span class="font-bold text-[#1F2937] mt-0.5 block">{{ $bill->user->name ?? 'Pedagang' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Pasar</span>
                <span class="font-bold text-[#1F2937] mt-0.5 block">{{ $bill->market->name ?? '-' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Jenis</span>
                <span class="font-bold text-[#1F2937] mt-0.5 block">{{ $bill->payment_type }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Periode</span>
                <span class="font-bold text-[#1F2937] mt-0.5 block">{{ $bill->billing_period }}</span>
            </div>
        </div>

        <form action="{{ route('admin.bills.update', $bill) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Nominal Tagihan --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Nominal Tagihan (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="amount" value="{{ old('amount', $bill->amount) }}" min="0" step="1000" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                </div>

                {{-- Tanggal Jatuh Tempo --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Tanggal Jatuh Tempo <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="due_date" value="{{ old('due_date', $bill->due_date ? $bill->due_date->format('Y-m-d') : '') }}" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                </div>
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                    Keterangan
                </label>
                <textarea name="admin_notes" rows="3"
                          class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">{{ old('admin_notes', $bill->admin_notes) }}</textarea>
            </div>

            <div class="pt-3 border-t border-[#E5E7EB] flex items-center justify-end gap-3">
                <a href="{{ route('admin.bills.show', $bill) }}" class="px-4 py-2 border border-[#E5E7EB] text-[#64748B] hover:text-[#1F2937] rounded-lg text-sm font-medium transition">
                    Batal
                </a>
                <button type="submit" class="bg-[#087443] hover:bg-[#065F38] text-white px-5 py-2 rounded-lg text-sm font-semibold transition shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

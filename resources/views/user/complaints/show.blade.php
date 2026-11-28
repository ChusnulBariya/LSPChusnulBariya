@extends('layouts.user')
@section('title', 'Rincian Pengaduan ' . $complaint->id . ' — SIP-PASAR')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('user.complaints.index') }}" class="text-green-600 hover:text-green-700 text-sm font-medium inline-flex items-center gap-1 mb-4">
        ← Kembali ke Daftar Pengaduan
    </a>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- Header --}}
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Pengaduan {{ $complaint->id }}</h1>
                <p class="text-sm text-gray-500 mt-1">Diajukan {{ $complaint->created_at->format('d M Y, H:i') }}</p>
            </div>
            <span class="inline-flex px-3 py-1.5 rounded-full text-sm font-semibold {{ $complaint->status_badge_class }}">
                {{ $complaint->status_label }}
            </span>
        </div>

        {{-- Detail --}}
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Kategori Pengaduan</p>
                    <p class="font-medium text-gray-900">{{ $complaint->category->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Pasar Tujuan</p>
                    <p class="font-medium text-gray-900">{{ $complaint->market_name_display }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Detail Lokasi / Blok Kios</p>
                    <p class="font-medium text-gray-900">{{ $complaint->market_location ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Tanggal Kejadian</p>
                    <p class="font-medium text-gray-900">{{ $complaint->incident_at ? $complaint->incident_at->format('d M Y') : '-' }}</p>
                </div>
            </div>

            <div>
                <p class="text-gray-500 text-sm mb-1">Kronologi</p>
                <div class="bg-gray-50 rounded-lg p-4 text-gray-800">{{ $complaint->description }}</div>
            </div>

            @if($complaint->admin_notes)
            <div class="border-t border-gray-200 pt-4">
                <p class="text-gray-500 text-sm mb-1">Catatan Administrator</p>
                <div class="bg-blue-50 rounded-lg p-4 text-blue-800 text-sm">{{ $complaint->admin_notes }}</div>
            </div>
            @endif

            @if($complaint->handler)
            <div>
                <p class="text-gray-500 text-sm">Ditangani oleh: <span class="font-medium text-gray-900">{{ $complaint->handler->name }}</span></p>
            </div>
            @endif
        </div>

        {{-- Payment Info --}}
        @if($complaint->payment)
        <div class="border-t border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-3">💰 Informasi Pembayaran</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Metode</p>
                    <p class="font-medium text-gray-900">{{ str_replace('_', ' ', ucfirst($complaint->payment->payment_method)) }}</p>
                </div>
                @if($complaint->payment->bank_name)
                <div>
                    <p class="text-gray-500">Bank</p>
                    <p class="font-medium text-gray-900">{{ $complaint->payment->bank_name }}</p>
                </div>
                @endif
                @if($complaint->payment->reference_number)
                <div>
                    <p class="text-gray-500">No. Referensi</p>
                    <p class="font-medium text-gray-900">{{ $complaint->payment->reference_number }}</p>
                </div>
                @endif
                <div>
                    <p class="text-gray-500">Status Pembayaran</p>
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                        {{ $complaint->payment->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $complaint->payment->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $complaint->payment->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ $complaint->payment->status_label }}
                    </span>
                </div>
                @if($complaint->payment->admin_notes)
                <div class="sm:col-span-2">
                    <p class="text-gray-500">Catatan Verifikasi</p>
                    <p class="font-medium text-gray-900">{{ $complaint->payment->admin_notes }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

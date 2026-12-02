@extends('layouts.admin')
@section('page-title', 'Rincian Pengaduan ' . $complaint->id)
@section('title', 'Rincian Pengaduan — SIP-PASAR')

@section('content')
<a href="{{ route('admin.complaints.index') }}" class="text-green-600 hover:text-green-700 text-sm font-medium inline-flex items-center gap-1 mb-4">← Kembali</a>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Main Detail --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-xl font-bold text-gray-900">Pengaduan {{ $complaint->id }}</h1>
                    <p class="text-sm text-gray-500 mt-1">{{ $complaint->category->name }} · {{ $complaint->created_at->format('d M Y, H:i') }}</p>
                </div>
                <span class="inline-flex px-3 py-1.5 rounded-full text-sm font-semibold {{ $complaint->status_badge_class }}">
                    {{ $complaint->status_label }}
                </span>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-gray-500">Pelapor</p><p class="font-medium text-gray-900">{{ $complaint->user->name }}</p></div>
                <div><p class="text-gray-500">Email</p><p class="font-medium text-gray-900">{{ $complaint->user->email }}</p></div>
                <div><p class="text-gray-500">Kategori Pengaduan</p><p class="font-medium text-gray-900">{{ $complaint->category->name }}</p></div>
                <div><p class="text-gray-500">Nama atau Alamat Pasar Tujuan</p><p class="font-medium text-gray-900">{{ $complaint->market_name_display }}</p></div>
                <div><p class="text-gray-500">Detail Lokasi / Blok Kios</p><p class="font-medium text-gray-900">{{ $complaint->market_location ?? '-' }}</p></div>
                <div><p class="text-gray-500">Tanggal Kejadian</p><p class="font-medium text-gray-900">{{ $complaint->incident_at ? $complaint->incident_at->format('d M Y') : '-' }}</p></div>
            </div>
            <div>
                <p class="text-gray-500 text-sm mb-1">Kronologi</p>
                <div class="bg-gray-50 rounded-lg p-4 text-gray-800 text-sm">{{ $complaint->description }}</div>
            </div>

            {{-- Video Dokumentasi Pengaduan --}}
            <div class="border-t border-gray-100 pt-4">
                <h3 class="text-xs font-semibold tracking-wider text-gray-700 uppercase mb-3">Video Dokumentasi Pengaduan</h3>
                @if($complaint->hasVideoAttachment() && \Illuminate\Support\Facades\Storage::disk('local')->exists($complaint->attachment_path))
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 space-y-3">
                        <video controls preload="metadata" class="w-full max-h-[420px] rounded-lg bg-black">
                            <source src="{{ route('admin.complaints.video', $complaint) }}" type="{{ $complaint->video_mime_type }}">
                            Browser Anda tidak mendukung pemutaran video HTML5.
                        </video>
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-600 px-1">
                            <p><span class="text-gray-500">Nama File:</span> <span class="font-medium text-gray-900">{{ $complaint->video_filename }}</span></p>
                            @if($complaint->formatted_video_size)
                                <p><span class="text-gray-500">Ukuran:</span> <span class="font-medium text-gray-900">{{ $complaint->formatted_video_size }}</span></p>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm text-gray-500">
                        Tidak ada video dokumentasi yang dilampirkan.
                    </div>
                @endif
            </div>
        </div>

        {{-- Payment Info --}}
        @if($complaint->payment)
        <div class="border-t border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-3">💰 Pembayaran</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-gray-500">Metode</p><p class="font-medium">{{ str_replace('_', ' ', ucfirst($complaint->payment->payment_method)) }}</p></div>
                <div><p class="text-gray-500">Status</p>
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $complaint->payment->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $complaint->payment->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $complaint->payment->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ $complaint->payment->status_label }}
                    </span>
                </div>
                @if($complaint->payment->bank_name)<div><p class="text-gray-500">Bank</p><p class="font-medium">{{ $complaint->payment->bank_name }}</p></div>@endif
                @if($complaint->payment->reference_number)<div><p class="text-gray-500">No. Referensi</p><p class="font-medium">{{ $complaint->payment->reference_number }}</p></div>@endif
            </div>
            <a href="{{ route('admin.bills.show', $complaint->payment) }}" class="inline-block mt-3 text-green-600 hover:text-green-700 text-sm font-medium">Lihat Rincian Pembayaran →</a>
        </div>
        @endif
    </div>

    {{-- Panel Keputusan Administrator --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
        <h3 class="font-semibold text-gray-900 mb-4">Keputusan Pengaduan</h3>

        @if($complaint->isPending())
        <form method="POST" action="{{ route('admin.complaints.update-status', $complaint) }}" class="space-y-4">
            @csrf @method('PATCH')
            <div>
                <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                <textarea id="admin_notes" name="admin_notes" rows="3" placeholder="Tambahkan catatan atau alasan keputusan jika diperlukan..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">{{ old('admin_notes', $complaint->admin_notes) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <button type="submit" name="status" value="accepted"
                        onclick="return confirm('Apakah Anda yakin ingin menerima pengaduan ini?')"
                        class="w-full bg-[#087443] hover:bg-[#065F38] text-white py-2.5 rounded-lg font-semibold transition text-sm">
                    Terima
                </button>
                <button type="submit" name="status" value="rejected"
                        onclick="return confirm('Apakah Anda yakin ingin menolak pengaduan ini?')"
                        class="w-full bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-lg font-semibold transition text-sm">
                    Tolak
                </button>
            </div>
        </form>
        @else
        <div class="space-y-3 text-sm">
            <div>
                <p class="text-gray-500">Status Keputusan</p>
                <span class="inline-flex mt-1 px-3 py-1 rounded-full text-xs font-semibold {{ $complaint->status_badge_class }}">
                    {{ $complaint->status_label }}
                </span>
            </div>
            <div>
                <p class="text-gray-500">Diputuskan oleh</p>
                <p class="font-medium text-gray-900">{{ $complaint->handler->name ?? 'Administrator' }}</p>
            </div>
            <div>
                <p class="text-gray-500">Waktu Keputusan</p>
                <p class="font-medium text-gray-900">{{ ($complaint->decided_at ?? $complaint->updated_at)->format('d M Y, H:i') }}</p>
            </div>
            @if($complaint->admin_notes)
            <div>
                <p class="text-gray-500">Catatan</p>
                <p class="text-gray-800 bg-gray-50 rounded-lg p-3 mt-1">{{ $complaint->admin_notes }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection

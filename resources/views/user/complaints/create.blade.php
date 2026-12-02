@extends('layouts.user')
@section('title', 'Buat Pengaduan — SIP-PASAR')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Buat Pengaduan Baru</h1>

    <form method="POST" action="{{ route('user.complaints.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        @csrf

        {{-- Kategori --}}
        <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori Pengaduan <span class="text-red-500">*</span></label>
            <select id="category_id" name="category_id" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none bg-white">
                <option value="">— Pilih kategori —</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" data-requires-payment="{{ $cat->requires_payment ? '1' : '0' }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Nama atau Alamat Pasar Tujuan --}}
        <div>
            <label for="target_market_name" class="block text-sm font-medium text-gray-700 mb-1">
                Nama atau Alamat Pasar Tujuan <span class="text-red-500">*</span>
            </label>
            <input type="text" id="target_market_name" name="target_market_name" value="{{ old('target_market_name') }}" required maxlength="255"
                placeholder="Contoh: Pasar 16 Ilir, Palembang"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('target_market_name') border-red-500 @enderror">
            <p class="text-xs text-gray-500 mt-1">Tuliskan nama atau alamat pasar tempat masalah terjadi.</p>
            @error('target_market_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Detail Lokasi / Blok Kios & Tanggal Kejadian --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="market_location" class="block text-sm font-medium text-gray-700 mb-1">Detail Lokasi / Blok Kios di Pasar (Opsional)</label>
                <input type="text" id="market_location" name="market_location" value="{{ old('market_location') }}" maxlength="255"
                    placeholder="Contoh: Blok A-12, Lorong Basah, dekat tangga utama"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label for="incident_at" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kejadian</label>
                <input type="date" id="incident_at" name="incident_at" value="{{ old('incident_at') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
        </div>

        {{-- Kronologi --}}
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Kronologi Pengaduan <span class="text-red-500">*</span></label>
            <textarea id="description" name="description" rows="5" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">{{ old('description') }}</textarea>
            @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Video Dokumentasi Pengaduan --}}
        <div>
            <label for="attachment" class="block text-sm font-medium text-gray-700 mb-1">Video Dokumentasi Pengaduan</label>
            <input type="file" id="attachment" name="attachment" accept=".mp4,.webm,video/mp4,video/webm"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-50 file:text-green-700 hover:file:bg-green-100 @error('attachment') border-red-500 @enderror">
            <p class="text-xs text-gray-500 mt-1">Format: MP4 atau WebM. Maksimal ukuran file 100 MB.</p>
            <p id="video-client-error" class="hidden text-red-600 text-xs mt-1 font-medium"></p>
            @error('attachment')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror

            {{-- Preview Video sebelum dikirim --}}
            <div id="video-preview-container" class="hidden mt-3 p-4 bg-gray-50 border border-gray-200 rounded-lg space-y-3">
                <video id="video-preview" controls preload="metadata" class="w-full max-h-72 rounded-lg bg-black"></video>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-gray-600">
                    <div>
                        <span class="font-medium text-gray-800" id="video-preview-name"></span>
                        <span class="text-gray-400 mx-1">&middot;</span>
                        <span id="video-preview-size"></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="change-video-btn" class="px-3 py-1.5 rounded-lg border border-green-600 text-green-700 hover:bg-green-50 font-medium transition">
                            Ganti Video
                        </button>
                        <button type="button" id="remove-video-btn" class="px-3 py-1.5 rounded-lg border border-red-300 text-red-600 hover:bg-red-50 font-medium transition">
                            Hapus Video
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Payment Section (shown when category requires payment) --}}
        <div id="payment-section" class="hidden border-t border-gray-200 pt-5">
            <h3 class="font-semibold text-gray-900 mb-3">📄 Informasi Pembayaran Retribusi</h3>
            <div class="mb-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" id="has_payment" name="has_payment" value="1" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <span class="text-sm text-gray-700">Saya sudah melakukan pembayaran retribusi</span>
                </label>
            </div>

            <div id="payment-details" class="hidden space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran <span class="text-red-500">*</span></label>
                        <select id="payment_method" name="payment_method" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                            <option value="">— Pilih metode —</option>
                            <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Tunai (Cash)</option>
                            <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                        </select>
                        @error('payment_method')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div id="bank-name-field" class="hidden">
                        <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Bank <span class="text-red-500">*</span></label>
                        <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                        @error('bank_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="reference_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Referensi Transaksi</label>
                        <input type="text" id="reference_number" name="reference_number" value="{{ old('reference_number') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    </div>
                    <div>
                        <label for="payment_stall_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Kios/Lapak</label>
                        <input type="text" id="payment_stall_number" name="payment_stall_number" value="{{ old('payment_stall_number', auth()->user()->stall_number) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    </div>
                </div>
                <div>
                    <label for="payment_proof" class="block text-sm font-medium text-gray-700 mb-1">Bukti Pembayaran <span class="text-red-500">*</span></label>
                    <input type="file" id="payment_proof" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF. Maks 5MB.</p>
                    @error('payment_proof')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="bg-[#087443] hover:bg-[#065F38] text-white px-8 py-2.5 rounded-lg font-semibold transition">Kirim Pengaduan</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
const categorySelect = document.getElementById('category_id');
const paymentSection = document.getElementById('payment-section');
const hasPaymentCheckbox = document.getElementById('has_payment');
const paymentDetails = document.getElementById('payment-details');
const paymentMethodSelect = document.getElementById('payment_method');
const bankNameField = document.getElementById('bank-name-field');

// When category changes, check if payment section should be shown
categorySelect.addEventListener('change', function() {
    if (!this.value) {
        paymentSection.classList.add('hidden');
        return;
    }

    const selectedOption = this.options[this.selectedIndex];
    const requiresPayment = selectedOption.dataset.requiresPayment === '1';
    paymentSection.classList.toggle('hidden', !requiresPayment);
});

// Payment checkbox toggle
hasPaymentCheckbox.addEventListener('change', function() {
    paymentDetails.classList.toggle('hidden', !this.checked);
});

// Payment method: show bank name field when bank_transfer
paymentMethodSelect.addEventListener('change', function() {
    bankNameField.classList.toggle('hidden', this.value !== 'bank_transfer');
});

// Video documentation validation & live preview
const videoInput = document.getElementById('attachment');
const videoError = document.getElementById('video-client-error');
const videoPreviewContainer = document.getElementById('video-preview-container');
const videoPreview = document.getElementById('video-preview');
const videoPreviewName = document.getElementById('video-preview-name');
const videoPreviewSize = document.getElementById('video-preview-size');
const changeVideoBtn = document.getElementById('change-video-btn');
const removeVideoBtn = document.getElementById('remove-video-btn');
const MAX_VIDEO_BYTES = 100 * 1024 * 1024;
let currentVideoObjectUrl = null;

function formatVideoBytes(bytes) {
    if (bytes >= 1048576) {
        const mb = bytes / 1048576;
        return (mb % 1 < 0.05 ? mb.toFixed(0) : mb.toFixed(1)) + ' MB';
    }
    if (bytes >= 1024) {
        return Math.round(bytes / 1024) + ' KB';
    }
    return bytes + ' B';
}

function resetVideoPreview() {
    if (currentVideoObjectUrl) {
        URL.revokeObjectURL(currentVideoObjectUrl);
        currentVideoObjectUrl = null;
    }
    videoPreview.removeAttribute('src');
    videoPreview.load();
    videoPreviewContainer.classList.add('hidden');
    videoPreviewName.textContent = '';
    videoPreviewSize.textContent = '';
}

function showVideoError(message) {
    videoError.textContent = message;
    videoError.classList.remove('hidden');
}

function clearVideoError() {
    videoError.textContent = '';
    videoError.classList.add('hidden');
}

videoInput.addEventListener('change', function() {
    clearVideoError();
    const file = this.files[0];

    if (!file) {
        resetVideoPreview();
        return;
    }

    const ext = file.name.split('.').pop().toLowerCase();
    const allowedExts = ['mp4', 'webm'];
    const allowedMimes = ['video/mp4', 'video/webm'];

    if (!allowedExts.includes(ext) && !allowedMimes.includes(file.type)) {
        this.value = '';
        resetVideoPreview();
        showVideoError('Format file tidak didukung. Hanya video MP4 atau WebM yang diperbolehkan.');
        return;
    }

    if (file.size > MAX_VIDEO_BYTES) {
        this.value = '';
        resetVideoPreview();
        showVideoError('Ukuran video melebihi batas maksimal 100 MB.');
        return;
    }

    resetVideoPreview();
    currentVideoObjectUrl = URL.createObjectURL(file);
    videoPreview.src = currentVideoObjectUrl;
    videoPreviewName.textContent = file.name;
    videoPreviewSize.textContent = formatVideoBytes(file.size);
    videoPreviewContainer.classList.remove('hidden');
});

changeVideoBtn.addEventListener('click', function() {
    videoInput.click();
});

removeVideoBtn.addEventListener('click', function() {
    videoInput.value = '';
    clearVideoError();
    resetVideoPreview();
});
</script>
@endpush
@endsection

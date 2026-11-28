@extends('layouts.user')
@section('title', 'Detail Tagihan #' . $payment->bill_number . ' — SIP-PASAR')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Breadcrumb & Nav Back --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('user.payments.index') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#087443] hover:text-[#065F38] transition">
            &larr; Kembali ke Pembayaran Saya
        </a>
        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $payment->status_badge_class }}">
            {{ $payment->status_label }}
        </span>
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

    {{-- Alert Pembayaran Ditolak --}}
    @if($payment->isRejected())
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 sm:p-5 text-red-800 space-y-2">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke-width="2"/>
                <line x1="15" y1="9" x2="9" y2="15" stroke-width="2"/>
                <line x1="9" y1="9" x2="15" y2="15" stroke-width="2"/>
            </svg>
            <h2 class="text-sm font-bold text-red-900">Pembayaran Sebelumnya Ditolak</h2>
        </div>
        <p class="text-xs sm:text-sm text-red-700">
            <strong>Alasan penolakan dari administrator:</strong> {{ $payment->rejection_reason ?? 'Bukti transfer tidak terbaca atau nominal tidak sesuai.' }}
        </p>
        <p class="text-xs text-red-600">
            Silakan periksa kembali transaksi Anda dan unggah ulang bukti transfer yang benar melalui form di bawah ini.
        </p>
    </div>
    @endif

    {{-- Alert Menunggu Verifikasi --}}
    @if($payment->isPending())
    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 text-amber-900 flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" stroke-width="2"/>
            <polyline points="12 6 12 12 16 14" stroke-width="2"/>
        </svg>
        <div class="text-xs sm:text-sm">
            <p class="font-bold">Bukti Pembayaran Sedang Diverifikasi</p>
            <p class="text-amber-800 mt-0.5">Bukti transfer yang Anda kirim pada {{ $payment->transfer_date ? $payment->transfer_date->format('d M Y') : 'hari ini' }} sedang diperiksa oleh administrator pengelola pasar. Mohon menunggu konfirmasi.</p>
        </div>
    </div>
    @endif

    {{-- Alert Terverifikasi --}}
    @if($payment->isVerified())
    <div class="bg-[#E8F5ED] border border-green-200 rounded-lg p-4 text-[#087443] flex items-start gap-3">
        <svg class="w-5 h-5 text-[#087443] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="text-xs sm:text-sm">
            <p class="font-bold">Pembayaran Telah Terverifikasi Resmi</p>
            <p class="text-[#065F38] mt-0.5">
                Tagihan ini telah dinyatakan lunas dan diverifikasi oleh Administrator pada {{ $payment->verified_at ? $payment->verified_at->format('d M Y H:i') : '-' }}.
            </p>
        </div>
    </div>
    @endif

    {{-- Card 1: Informasi Tagihan --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-4">
        <div class="border-b border-[#E5E7EB] pb-3 flex items-center justify-between">
            <h2 class="text-base font-bold text-[#1F2937]">Informasi Tagihan</h2>
            <span class="text-xs text-[#64748B]">Kode: <strong class="text-[#1F2937] font-mono">{{ $payment->bill_number }}</strong></span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs sm:text-sm">
            <div>
                <span class="text-[#64748B] text-xs block">Nomor Tagihan</span>
                <span class="font-bold text-[#1F2937] mt-0.5 block font-mono">{{ $payment->bill_number }}</span>
            </div>
            <div>
                <span class="text-[#64748B] text-xs block">Nama Pedagang</span>
                <span class="font-medium text-[#1F2937] mt-0.5 block">{{ auth()->user()->name }}</span>
            </div>
            <div>
                <span class="text-[#64748B] text-xs block">Nama Pasar</span>
                <span class="font-medium text-[#1F2937] mt-0.5 block">{{ $payment->market->name ?? 'Pasar Rakyat' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] text-xs block">Jenis Pembayaran</span>
                <span class="font-medium text-[#1F2937] mt-0.5 block">{{ $payment->payment_type }}</span>
            </div>

            <div>
                <span class="text-[#64748B] text-xs block">Periode Pembayaran</span>
                <span class="font-semibold text-[#1F2937] mt-0.5 block">{{ $payment->billing_period }}</span>
            </div>
            <div>
                <span class="text-[#64748B] text-xs block">Jumlah Tagihan</span>
                <span class="text-base font-bold text-[#087443] mt-0.5 block">{{ $payment->formatted_amount }}</span>
            </div>
            <div>
                <span class="text-[#64748B] text-xs block">Tanggal Jatuh Tempo</span>
                <span class="font-medium text-[#1F2937] mt-0.5 block">
                    {{ $payment->due_date ? $payment->due_date->format('d M Y') : '-' }}
                </span>
            </div>
            <div>
                <span class="text-[#64748B] text-xs block">Status Pembayaran</span>
                <span class="inline-flex px-2 py-0.5 mt-0.5 rounded-full text-xs font-semibold {{ $payment->status_badge_class }}">
                    {{ $payment->status_label }}
                </span>
            </div>
        </div>

        @if($payment->admin_notes)
        <div class="pt-2 border-t border-[#E5E7EB] text-xs text-[#64748B]">
            <span class="font-semibold text-[#1F2937]">Keterangan Administrator:</span> {{ $payment->admin_notes }}
        </div>
        @endif
    </div>

    {{-- Card 2: Rekening Tujuan Transfer --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-4">
        <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-3">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-md bg-[#E8F5ED] text-[#087443] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                </div>
                <h2 class="text-base font-bold text-[#1F2937]">Rekening Tujuan Transfer</h2>
            </div>
            @if($settings->is_simulation)
            <span class="bg-amber-100 text-amber-800 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                Rekening Simulasi
            </span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-[#F8FAF9] p-4 rounded-lg border border-[#E5E7EB]">
            <div>
                <span class="text-xs text-[#64748B] block">Bank Tujuan</span>
                <span class="text-sm font-bold text-[#1F2937] mt-0.5 block">{{ $settings->bank_name }}</span>
            </div>
            <div>
                <span class="text-xs text-[#64748B] block">Nomor Rekening</span>
                <div class="flex items-center gap-2 mt-0.5">
                    <span id="acc-number" class="text-base font-bold text-[#087443] font-mono tracking-wider">{{ $settings->bank_account_number }}</span>
                    <button type="button" onclick="copyAccountNumber()" class="p-1.5 rounded-md hover:bg-white text-[#64748B] hover:text-[#087443] transition border border-transparent hover:border-[#E5E7EB]" title="Salin nomor rekening">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                        </svg>
                    </button>
                    <span id="copy-feedback" class="text-xs text-emerald-600 font-medium hidden">Tersalin!</span>
                </div>
            </div>
            <div>
                <span class="text-xs text-[#64748B] block">Atas Nama (Pemilik Rekening)</span>
                <span class="text-sm font-semibold text-[#1F2937] mt-0.5 block">{{ $settings->bank_account_holder }}</span>
            </div>
        </div>

        @if(count($settings->instruction_list) > 0)
        <div class="text-xs text-[#64748B] space-y-1.5">
            <span class="font-semibold text-[#1F2937] block">Petunjuk Pembayaran:</span>
            <ol class="list-decimal list-inside space-y-1 leading-relaxed">
                @foreach($settings->instruction_list as $step)
                    <li>{{ $step }}</li>
                @endforeach
            </ol>
        </div>
        @endif
    </div>

    {{-- Card 3: Bukti Transfer Terunggah (Jika ada) --}}
    @if($payment->proof_path || $payment->payment_proof)
    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-3">
        <h2 class="text-base font-bold text-[#1F2937]">Bukti Transfer Terkirim</h2>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-lg bg-[#F8FAF9] border border-[#E5E7EB]">
            <div class="text-xs">
                <p class="font-semibold text-[#1F2937]">Tanggal Transfer: {{ $payment->transfer_date ? $payment->transfer_date->format('d M Y') : '-' }}</p>
                @if($payment->user_notes)
                    <p class="text-[#64748B] mt-0.5">Catatan: {{ $payment->user_notes }}</p>
                @endif
            </div>
            <a href="{{ route('user.payments.proof', $payment) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-white border border-[#E5E7EB] text-xs font-semibold text-[#087443] hover:bg-green-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Lihat / Unduh Bukti File
            </a>
        </div>
    </div>
    @endif

    {{-- Card 4: Form Upload Bukti Transfer --}}
    @if($payment->isUnpaid() || $payment->isRejected())
    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-4">
        <div class="border-b border-[#E5E7EB] pb-3">
            <h2 class="text-base font-bold text-[#1F2937]">
                {{ $payment->isRejected() ? 'Unggah Ulang Bukti Pembayaran' : 'Konfirmasi Pembayaran Transfer' }}
            </h2>
            <p class="text-xs text-[#64748B] mt-0.5">Isi tanggal transfer dan lampirkan bukti struk/struk transfer bank.</p>
        </div>

        <form action="{{ route('user.payments.pay', $payment) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Tanggal Transfer --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Tanggal Transfer
                    </label>
                    <input type="date" name="transfer_date" value="{{ old('transfer_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('transfer_date') border-red-500 @enderror" />
                    @error('transfer_date')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nominal Transfer (Read-only sesuai tagihan) --}}
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Nominal Transfer
                    </label>
                    <input type="text" value="{{ $payment->formatted_amount }}" readonly disabled
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] bg-slate-50 text-[#1F2937] font-bold rounded-lg px-3 py-2.5 cursor-not-allowed" />
                    <span class="text-[11px] text-[#64748B] mt-1 block">Nominal ditetapkan secara otomatis sesuai tagihan dan tidak dapat diubah.</span>
                </div>
            </div>

            {{-- Upload Bukti Transfer --}}
            <div>
                <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                    Unggah Bukti Transfer
                </label>
                <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required
                       class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#E8F5ED] file:text-[#087443] hover:file:bg-green-100 cursor-pointer" />
                <p class="text-[11px] text-[#64748B] mt-1">Format file yang diperbolehkan: JPG, JPEG, PNG, PDF (Maksimal 5 MB).</p>
                @error('payment_proof')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Catatan Pengguna (Opsional) --}}
            <div>
                <label class="block text-xs font-semibold text-[#1F2937] mb-1">
                    Catatan Pembayaran (opsional)
                </label>
                <textarea name="user_notes" rows="2" placeholder="Tuliskan nomor referensi bank atau keterangan tambahan jika ada..."
                          class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3 py-2 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">{{ old('user_notes') }}</textarea>
                @error('user_notes')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit Button --}}
            <div class="pt-2">
                <button type="submit" class="w-full sm:w-auto bg-[#087443] hover:bg-[#065F38] text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                    </svg>
                    <span>Kirim Bukti Pembayaran</span>
                </button>
            </div>
        </form>
    </div>
    @endif
</div>

<script>
function copyAccountNumber() {
    const text = document.getElementById('acc-number').innerText.trim();
    navigator.clipboard.writeText(text).then(() => {
        const feedback = document.getElementById('copy-feedback');
        feedback.classList.remove('hidden');
        setTimeout(() => feedback.classList.add('hidden'), 2500);
    });
}
</script>
@endsection

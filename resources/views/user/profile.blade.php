@extends('layouts.user')
@section('title', 'Profil Saya — SIP-PASAR')

@section('content')
<div class="max-w-[600px] mx-auto space-y-5">
    {{-- Header Halaman & Badge Jenis Akun --}}
    <div class="flex items-center justify-between pb-2">
        <div>
            <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Profil Saya</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">Kelola informasi akun Anda.</p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
            {{ $user->isMerchant() ? 'bg-[#E8F5ED] text-[#087443] border border-green-200/60' : 'bg-slate-100 text-[#1F2937] border border-slate-200' }}">
            {{ $user->isMerchant() ? 'Pedagang' : 'Pengunjung' }}
        </span>
    </div>

    {{-- Notifikasi Flash Profil --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg p-3.5 text-xs sm:text-sm flex items-center gap-2.5">
        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- Form Profil Utama --}}
    <form method="POST" action="{{ route('user.profile.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Card 1: Informasi Pribadi --}}
        <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3">
                <h2 class="text-sm font-bold text-[#1F2937]">Informasi Pribadi</h2>
            </div>

            <div class="space-y-3.5">
                {{-- 1. Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('name') border-red-500 @enderror" />
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 2. Email (Read-Only) --}}
                <div>
                    <label class="block text-xs font-semibold text-[#64748B] mb-1">
                        Email
                    </label>
                    <input type="email" value="{{ $user->email }}" disabled readonly
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 bg-[#F8FAF9] text-[#64748B] cursor-not-allowed select-none" />
                    <span class="text-[11px] text-[#94A3B8] mt-1 block">Email akun tidak dapat diubah.</span>
                </div>

                {{-- 3. Nomor Telepon --}}
                <div>
                    <label for="phone" class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Nomor Telepon
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('phone') border-red-500 @enderror" />
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 4. Alamat --}}
                <div>
                    <label for="address" class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Alamat
                    </label>
                    <textarea id="address" name="address" rows="2" placeholder="Masukkan alamat lengkap Anda..."
                              class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Card 2: Informasi Lapak (Khusus Pedagang) --}}
        @if($user->isMerchant())
        <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-4">
            <div class="border-b border-[#E5E7EB] pb-3">
                <h2 class="text-sm font-bold text-[#1F2937]">Informasi Lapak</h2>
            </div>

            <div class="space-y-3.5">
                {{-- 1. Lokasi/Alamat Kios --}}
                <div>
                    <label for="stall_address" class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Lokasi/Alamat Kios
                    </label>
                    <input type="text" id="stall_address" name="stall_address" value="{{ old('stall_address', $user->stall_address) }}"
                           placeholder="Contoh: Pasar 16 Ilir, Blok A, dekat pintu utara"
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('stall_address') border-red-500 @enderror" />
                    @error('stall_address')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 2. Nomor Kios/Lapak --}}
                <div>
                    <label for="stall_number" class="block text-xs font-semibold text-[#1F2937] mb-1">
                        Nomor Kios/Lapak
                    </label>
                    <input type="text" id="stall_number" name="stall_number" value="{{ old('stall_number', $user->stall_number) }}" placeholder="Contoh: Blok A-12"
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                    @error('stall_number')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        @endif

        {{-- Tombol Simpan Utama --}}
        <div>
            <button type="submit"
                    class="w-full bg-[#087443] hover:bg-[#065F38] text-white py-2.5 px-5 rounded-lg text-sm font-semibold transition shadow-xs flex items-center justify-center gap-2">
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>

    {{-- Card 3: Keamanan Akun (Langsung Ditampilkan) --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] space-y-4">
        <div class="border-b border-[#E5E7EB] pb-3">
            <h2 class="text-sm font-bold text-[#1F2937]">Keamanan Akun</h2>
            <p class="text-xs text-[#64748B] mt-0.5">Perbarui kata sandi untuk menjaga keamanan akun Anda.</p>
        </div>

        @if(session('password_success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg p-3 text-xs sm:text-sm flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('password_success') }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('user.profile.password') }}" class="space-y-3.5">
            @csrf
            @method('PUT')

            {{-- 1. Kata Sandi Saat Ini --}}
            <div>
                <label for="current_password" class="block text-xs font-semibold text-[#1F2937] mb-1">
                    Kata Sandi Saat Ini
                </label>
                <div class="relative">
                    <input type="password" id="current_password" name="current_password" required
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg pl-3.5 pr-10 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('current_password') border-red-500 @enderror" />
                    <button type="button" onclick="toggleVisibility('current_password', 'eye-curr')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#64748B] hover:text-[#1F2937]" title="Lihat/Sembunyikan Kata Sandi">
                        <svg id="eye-curr" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('current_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 2. Kata Sandi Baru --}}
            <div>
                <label for="password" class="block text-xs font-semibold text-[#1F2937] mb-1">
                    Kata Sandi Baru
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg pl-3.5 pr-10 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('password') border-red-500 @enderror" />
                    <button type="button" onclick="toggleVisibility('password', 'eye-new')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#64748B] hover:text-[#1F2937]" title="Lihat/Sembunyikan Kata Sandi">
                        <svg id="eye-new" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 3. Konfirmasi Kata Sandi Baru --}}
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#1F2937] mb-1">
                    Konfirmasi Kata Sandi Baru
                </label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" placeholder="Ulangi kata sandi baru"
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg pl-3.5 pr-10 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]" />
                    <button type="button" onclick="toggleVisibility('password_confirmation', 'eye-conf')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#64748B] hover:text-[#1F2937]" title="Lihat/Sembunyikan Kata Sandi">
                        <svg id="eye-conf" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Tombol Simpan Kata Sandi --}}
            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-[#087443] hover:bg-[#065F38] text-white py-2.5 px-5 rounded-lg text-sm font-semibold transition shadow-xs flex items-center justify-center gap-2">
                    <span>Simpan Kata Sandi</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleVisibility(inputId, eyeIconId) {
    const input = document.getElementById(inputId);
    const eye = document.getElementById(eyeIconId);
    if (input.type === 'password') {
        input.type = 'text';
        eye.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23" stroke-width="2"/>`;
    } else {
        input.type = 'password';
        eye.innerHTML = `<path d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><circle cx="12" cy="12" r="3"/>`;
    }
}
</script>
@endsection

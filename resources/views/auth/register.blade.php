@extends('layouts.app')
@section('title', 'Registrasi — SIP-PASAR')

@section('body')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-lg">
        <div class="text-center mb-8">
            <span class="text-4xl">🏪</span>
            <h1 class="text-2xl font-bold text-green-700 mt-2">SIP-PASAR</h1>
            <p class="text-gray-500 text-sm">Pendaftaran Akun</p>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8">
            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-600 text-xs">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('name') border-red-500 @enderror">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="Masukkan alamat lengkap"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('address') border-red-500 @enderror">
                        @error('address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('phone') border-red-500 @enderror">
                        @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-600 text-xs">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('email') border-red-500 @enderror">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi <span class="text-red-600 text-xs">*</span></label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                class="w-full border border-gray-300 rounded-lg pl-4 pr-10 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('password') border-red-500 @enderror">
                            <button type="button" onclick="toggleRegisterPassword('password', this)"
                                title="Lihat kata sandi" aria-label="Lihat kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-green-700 focus:outline-none cursor-pointer">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Kata Sandi <span class="text-red-600 text-xs">*</span></label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                class="w-full border border-gray-300 rounded-lg pl-4 pr-10 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                            <button type="button" onclick="toggleRegisterPassword('password_confirmation', this)"
                                title="Lihat konfirmasi kata sandi" aria-label="Lihat konfirmasi kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-green-700 focus:outline-none cursor-pointer">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="user_type" class="block text-sm font-medium text-gray-700 mb-1">Jenis Akun <span class="text-red-600 text-xs">*</span></label>
                    <select id="user_type" name="user_type" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('user_type') border-red-500 @enderror">
                        <option value="">— Pilih jenis akun —</option>
                        <option value="merchant" {{ old('user_type') === 'merchant' ? 'selected' : '' }}>Pedagang</option>
                        <option value="visitor" {{ old('user_type') === 'visitor' ? 'selected' : '' }}>Pengunjung</option>
                    </select>
                    @error('user_type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div id="merchant-fields" class="mb-4 {{ old('user_type') === 'merchant' ? '' : 'hidden' }}">
                    <label for="stall_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Kios/Lapak <span class="text-red-600 text-xs">*</span></label>
                    <input type="text" id="stall_number" name="stall_number" value="{{ old('stall_number') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('stall_number') border-red-500 @enderror">
                    @error('stall_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="mt-2 w-full bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-lg font-semibold transition">Daftar</button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-green-600 hover:text-green-700 font-medium">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleRegisterPassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const svg = btn.querySelector('svg');

    if (input.type === 'password') {
        input.type = 'text';
        btn.title = 'Sembunyikan kata sandi';
        btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
        svg.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><circle cx="12" cy="12" r="3"/>`;
    } else {
        input.type = 'password';
        btn.title = 'Lihat kata sandi';
        btn.setAttribute('aria-label', 'Lihat kata sandi');
        svg.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>`;
    }
}

document.getElementById('user_type').addEventListener('change', function() {
    const merchantFields = document.getElementById('merchant-fields');
    if (this.value === 'merchant') {
        merchantFields.classList.remove('hidden');
    } else {
        merchantFields.classList.add('hidden');
    }
});
</script>
@endpush
@endsection

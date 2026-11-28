@extends('layouts.app')
@section('title', 'Masuk — SIP-PASAR')

@section('body')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <span class="text-4xl">🏪</span>
            <h1 class="text-2xl font-bold text-green-700 mt-2">SIP-PASAR</h1>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('email') border-red-500 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                            class="w-full border border-gray-300 rounded-lg pl-4 pr-12 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none @error('password') border-red-500 @enderror">
                        <button type="button" id="toggle_password" onclick="toggleLoginPassword(this)"
                            title="Lihat kata sandi" aria-label="Lihat kata sandi"
                            class="absolute inset-y-0 right-0 flex items-center justify-center min-w-[44px] px-3 text-gray-500 hover:text-green-700 focus:outline-none cursor-pointer">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-lg font-semibold transition">Masuk</button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500">
                Belum punya akun? <a href="{{ route('register') }}" class="text-green-600 hover:text-green-700 font-medium">Daftar di sini</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleLoginPassword(btn) {
    const passwordInput = document.getElementById('password');
    const svg = btn.querySelector('svg');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        btn.title = 'Sembunyikan kata sandi';
        btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
        svg.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><circle cx="12" cy="12" r="3"/>`;
    } else {
        passwordInput.type = 'password';
        btn.title = 'Lihat kata sandi';
        btn.setAttribute('aria-label', 'Lihat kata sandi');
        svg.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>`;
    }
}
</script>
@endpush
@endsection

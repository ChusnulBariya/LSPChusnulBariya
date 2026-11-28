@extends('layouts.app')
@section('title', 'Buat Kata Sandi Baru — SIP-PASAR')

@section('body')
<div class="min-h-screen bg-[#F8FAF9] flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">
        {{-- Logo Header --}}
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-xl bg-[#E8F5ED] text-[#087443] flex items-center justify-center mx-auto mb-2 border border-green-200/60 shadow-xs">
                <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12L7.5 6H24.5L27 12" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M4 12H28V14.5C28 16.1569 26.6569 17.5 25 17.5C23.3431 17.5 22 16.1569 22 14.5C22 16.1569 20.6569 17.5 19 17.5C17.3431 17.5 16 16.1569 16 14.5C16 16.1569 14.6569 17.5 13 17.5C11.3431 17.5 10 16.1569 10 14.5C10 16.1569 8.65685 17.5 7 17.5C5.34315 17.5 4 16.1569 4 14.5V12Z" fill="currentColor"/>
                    <path d="M6.5 17.5V26H25.5V17.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="12" y="20" width="8" height="6" rx="0.5" stroke="currentColor" stroke-width="2"/>
                </svg>
            </div>
            <h1 class="text-xl font-bold text-[#1F2937]">SIP-PASAR</h1>
            <p class="text-xs text-[#64748B] mt-0.5">Buat Kata Sandi Baru</p>
        </div>

        <div class="bg-white border border-[#E5E7EB] rounded-[10px] shadow-[0_1px_2px_rgba(0,0,0,0.02)] p-6 sm:p-7 space-y-4">
            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#1F2937] mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required autofocus
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('email') border-red-500 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#1F2937] mb-1">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('password') border-red-500 @enderror">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-[#1F2937] mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                           class="w-full text-xs sm:text-sm border border-[#E5E7EB] rounded-lg px-3.5 py-2.5 focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443]">
                </div>

                <button type="submit" class="w-full bg-[#087443] hover:bg-[#065F38] text-white py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition shadow-xs">
                    Simpan Kata Sandi Baru
                </button>
            </form>

            <div class="pt-3 border-t border-[#E5E7EB] text-center text-xs text-[#64748B]">
                Kembali ke <a href="{{ route('login') }}" class="text-[#087443] hover:underline font-semibold">Halaman Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection

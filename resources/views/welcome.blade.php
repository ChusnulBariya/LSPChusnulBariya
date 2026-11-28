@extends('layouts.app')

@section('title', 'SIP-PASAR — Sistem Informasi Pengaduan dan Pelayanan Pasar Rakyat')

@section('body')
<div class="min-h-screen bg-white flex flex-col text-[#0f1f38] overflow-x-hidden">
    {{-- Navbar --}}
    <header class="w-full bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 whitespace-nowrap">
                {{-- Icon Kios Pasar --}}
                <svg class="w-9 h-9 text-green-700 shrink-0" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12L7.5 6H24.5L27 12" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M4 12H28V14.5C28 16.1569 26.6569 17.5 25 17.5C23.3431 17.5 22 16.1569 22 14.5C22 16.1569 20.6569 17.5 19 17.5C17.3431 17.5 16 16.1569 16 14.5C16 16.1569 14.6569 17.5 13 17.5C11.3431 17.5 10 16.1569 10 14.5C10 16.1569 8.65685 17.5 7 17.5C5.34315 17.5 4 16.1569 4 14.5V12Z" fill="currentColor"/>
                    <path d="M6.5 17.5V26H25.5V17.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="12" y="20" width="8" height="6" rx="0.5" stroke="currentColor" stroke-width="1.75"/>
                </svg>
                <span class="h-6 w-px bg-slate-200"></span>
                <span class="text-xl font-bold tracking-tight text-[#0f1f38]">SIP-PASAR</span>
            </a>

            <nav class="flex items-center gap-4 sm:gap-6 shrink-0">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs whitespace-nowrap">
                            Dasbor Admin
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs whitespace-nowrap">
                            Dasbor Saya
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-sm sm:text-base font-semibold text-[#0f1f38] hover:text-green-700 transition whitespace-nowrap">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2.5 rounded-lg text-sm sm:text-base font-semibold transition shadow-xs whitespace-nowrap">
                        Daftar
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 flex flex-col justify-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14 w-full">
            {{-- Hero Section (2 Columns on Desktop) --}}
            <section class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 items-center">
                {{-- Left Column: Headline & Description --}}
                <div class="md:col-span-6 space-y-5">
                    <h1 class="text-3xl sm:text-4xl lg:text-[50px] font-extrabold tracking-tight text-[#0f1f38] leading-[1.15]">
                        Sistem Informasi<br class="hidden sm:inline">
                        Pengaduan dan<br class="hidden sm:inline">
                        <span class="text-green-600">Pelayanan Pasar Rakyat</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        Platform pengaduan digital untuk pedagang dan pengunjung pasar. Sampaikan keluhan, pantau perkembangan laporan, dan dapatkan informasi resmi dari pengelola pasar.
                    </p>
                </div>

                {{-- Right Column: Market Illustration --}}
                <div class="md:col-span-6 flex justify-center md:justify-end">
                    <img
                        src="{{ asset('images/pasar-rakyat.jpg') }}"
                        alt="Ilustrasi Pasar Rakyat SIP-PASAR"
                        class="w-full max-w-[460px] lg:max-w-[540px] h-auto object-contain select-none"
                    >
                </div>
            </section>
        </div>
    </main>
</div>
@endsection

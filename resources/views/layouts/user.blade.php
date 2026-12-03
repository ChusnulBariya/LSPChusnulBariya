@extends('layouts.app')

@section('body')
<div class="min-h-screen bg-[#F8FAF9] flex flex-col text-[#1F2937]">
    {{-- Navbar --}}
    <nav class="bg-[#087443] text-white sticky top-0 z-30 shadow-xs">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                {{-- Logo --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-white/15 text-white flex items-center justify-center shrink-0 border border-white/20">
                            {{-- Kios Icon --}}
                            <svg class="w-4 h-4" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 12L7.5 6H24.5L27 12" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
                                <path d="M4 12H28V14.5C28 16.1569 26.6569 17.5 25 17.5C23.3431 17.5 22 16.1569 22 14.5C22 16.1569 20.6569 17.5 19 17.5C17.3431 17.5 16 16.1569 16 14.5C16 16.1569 14.6569 17.5 13 17.5C11.3431 17.5 10 16.1569 10 14.5C10 16.1569 8.65685 17.5 7 17.5C5.34315 17.5 4 16.1569 4 14.5V12Z" fill="currentColor"/>
                                <path d="M6.5 17.5V26H25.5V17.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="12" y="20" width="8" height="6" rx="0.5" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </div>
                        <span class="text-lg font-bold tracking-tight text-white">SIP-PASAR</span>
                    </a>
                </div>

                {{-- Center Menu Items --}}
                <div class="hidden md:flex items-center gap-2">
                    <a href="{{ route('user.dashboard') }}"
                       class="px-3.5 py-1.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.dashboard') ? 'bg-[#065F38] text-white shadow-xs' : 'text-white/85 hover:text-white hover:bg-white/10' }}">
                        Dasbor
                    </a>
                    @if(auth()->user()->isVerified())
                    <a href="{{ route('user.complaints.index') }}"
                       class="px-3.5 py-1.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.complaints.*') ? 'bg-[#065F38] text-white shadow-xs' : 'text-white/85 hover:text-white hover:bg-white/10' }}">
                        Pengaduan
                    </a>
                    @endif
                    @if(auth()->user()->isMerchant())
                    <a href="{{ route('user.payments.index') }}"
                       class="px-3.5 py-1.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.payments.*') ? 'bg-[#065F38] text-white shadow-xs' : 'text-white/85 hover:text-white hover:bg-white/10' }}">
                        Pembayaran
                    </a>
                    @endif
                    <a href="{{ route('user.announcements.index') }}"
                       class="px-3.5 py-1.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.announcements.*') ? 'bg-[#065F38] text-white shadow-xs' : 'text-white/85 hover:text-white hover:bg-white/10' }}">
                        Pengumuman
                    </a>
                    <a href="{{ route('user.profile') }}"
                       class="px-3.5 py-1.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('user.profile') ? 'bg-[#065F38] text-white shadow-xs' : 'text-white/85 hover:text-white hover:bg-white/10' }}">
                        Profil
                    </a>
                </div>

                {{-- Right Items (User Name & Logout) --}}
                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-white truncate max-w-[140px] sm:max-w-[200px]">
                        {{ auth()->user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="border border-white/30 hover:bg-white/15 text-white px-3 py-1 rounded-md text-xs sm:text-sm font-medium transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            {{-- Mobile nav links --}}
            <div class="md:hidden pb-3 pt-1 border-t border-white/15 flex flex-wrap gap-2">
                <a href="{{ route('user.dashboard') }}"
                   class="px-2.5 py-1 rounded text-xs font-medium {{ request()->routeIs('user.dashboard') ? 'bg-[#065F38] text-white' : 'text-white/85' }}">
                    Dasbor
                </a>
                @if(auth()->user()->isVerified())
                <a href="{{ route('user.complaints.index') }}"
                   class="px-2.5 py-1 rounded text-xs font-medium {{ request()->routeIs('user.complaints.*') ? 'bg-[#065F38] text-white' : 'text-white/85' }}">
                    Pengaduan
                </a>
                @endif
                @if(auth()->user()->isMerchant())
                <a href="{{ route('user.payments.index') }}"
                   class="px-2.5 py-1 rounded text-xs font-medium {{ request()->routeIs('user.payments.*') ? 'bg-[#065F38] text-white' : 'text-white/85' }}">
                    Pembayaran
                </a>
                @endif
                <a href="{{ route('user.announcements.index') }}"
                   class="px-2.5 py-1 rounded text-xs font-medium {{ request()->routeIs('user.announcements.*') ? 'bg-[#065F38] text-white' : 'text-white/85' }}">
                    Pengumuman
                </a>
                <a href="{{ route('user.profile') }}"
                   class="px-2.5 py-1 rounded text-xs font-medium {{ request()->routeIs('user.profile') ? 'bg-[#065F38] text-white' : 'text-white/85' }}">
                    Profil
                </a>
            </div>
        </div>
    </nav>

    {{-- Main Container --}}
    <main class="flex-1 max-w-6xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 md:py-10">
        @yield('content')
    </main>
</div>
@endsection

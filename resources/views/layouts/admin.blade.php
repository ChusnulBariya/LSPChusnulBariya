@extends('layouts.app')

@section('body')
<div class="flex min-h-screen bg-[#F8FAF9] text-[#1F2937]">
    {{-- Sidebar Overlay (mobile) --}}
    <div id="sidebar-overlay" class="hidden fixed inset-0 bg-black/40 z-30 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed lg:sticky lg:top-0 lg:h-screen inset-y-0 left-0 z-40 w-[230px] bg-white border-r border-[#E5E7EB] transform -translate-x-full lg:translate-x-0 transition-transform duration-200 flex flex-col shrink-0">
        {{-- Logo Header --}}
        <div class="p-5 border-b border-[#E5E7EB] flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#E8F5ED] text-[#087443] flex items-center justify-center shrink-0 border border-green-200/60">
                {{-- Kios Icon --}}
                <svg class="w-5 h-5" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12L7.5 6H24.5L27 12" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M4 12H28V14.5C28 16.1569 26.6569 17.5 25 17.5C23.3431 17.5 22 16.1569 22 14.5C22 16.1569 20.6569 17.5 19 17.5C17.3431 17.5 16 16.1569 16 14.5C16 16.1569 14.6569 17.5 13 17.5C11.3431 17.5 10 16.1569 10 14.5C10 16.1569 8.65685 17.5 7 17.5C5.34315 17.5 4 16.1569 4 14.5V12Z" fill="currentColor"/>
                    <path d="M6.5 17.5V26H25.5V17.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="12" y="20" width="8" height="6" rx="0.5" stroke="currentColor" stroke-width="2"/>
                </svg>
            </div>
            <div class="min-w-0">
                <h1 class="font-bold text-base text-[#1F2937] tracking-tight leading-tight">SIP-PASAR</h1>
                <p class="text-[#64748B] text-xs">Panel Administrator</p>
            </div>
        </div>

        {{-- Nav Links --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-[#E8F5ED] text-[#087443]' : 'text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                <span>Dasbor</span>
            </a>

            {{-- Verifikasi Akun --}}
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition font-medium {{ request()->routeIs('admin.users.*') ? 'bg-[#E8F5ED] text-[#087443]' : 'text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Verifikasi Akun</span>
            </a>

            {{-- Pengaduan --}}
            <a href="{{ route('admin.complaints.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition font-medium {{ request()->routeIs('admin.complaints.*') ? 'bg-[#E8F5ED] text-[#087443]' : 'text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
                <span>Pengaduan</span>
            </a>

            {{-- Menu Pembayaran & Submenu --}}
            <div class="pt-2">
                <div class="px-3 pb-1 text-[11px] font-semibold tracking-wider text-[#94A3B8] uppercase">
                    Pembayaran
                </div>
                <div class="space-y-0.5 pl-1">
                    {{-- 1. Daftar Tagihan --}}
                    <a href="{{ route('admin.bills.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition font-medium {{ request()->routeIs('admin.bills.*') || request()->routeIs('admin.payments.show') ? 'bg-[#E8F5ED] text-[#087443]' : 'text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                        <span>Daftar Tagihan</span>
                    </a>

                    {{-- 2. Pengaturan Pembayaran --}}
                    <a href="{{ route('admin.payments.settings') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition font-medium {{ request()->routeIs('admin.payments.settings*') ? 'bg-[#E8F5ED] text-[#087443]' : 'text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                        </svg>
                        <span>Pengaturan Pembayaran</span>
                    </a>
                </div>
            </div>

            {{-- Kategori --}}
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition font-medium {{ request()->routeIs('admin.categories.*') ? 'bg-[#E8F5ED] text-[#087443]' : 'text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                    <line x1="7" y1="7" x2="7.01" y2="7"/>
                </svg>
                <span>Kategori</span>
            </a>

            {{-- Jenis Kendala --}}
            <a href="{{ route('admin.types.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition font-medium {{ request()->routeIs('admin.types.*') ? 'bg-[#E8F5ED] text-[#087443]' : 'text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/>
                    <path d="M7 7h.01"/>
                </svg>
                <span>Jenis Kendala</span>
            </a>

            {{-- Pengumuman --}}
            <a href="{{ route('admin.announcements.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition font-medium {{ request()->routeIs('admin.announcements.*') ? 'bg-[#E8F5ED] text-[#087443]' : 'text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path d="m3 11 18-5v12L3 14v-3z"/>
                    <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                </svg>
                <span>Pengumuman</span>
            </a>

            {{-- Log Aktivitas --}}
            <a href="{{ route('admin.activity-logs.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition font-medium {{ request()->routeIs('admin.activity-logs.*') ? 'bg-[#E8F5ED] text-[#087443]' : 'text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
                <span>Log Aktivitas</span>
            </a>
        </nav>

        {{-- Sidebar Logout --}}
        <div class="p-3 border-t border-[#E5E7EB]">
            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari panel administrator?');">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Wrapper --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Header / Navbar --}}
        <header class="bg-white border-b border-[#E5E7EB] px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button id="sidebar-toggle" class="lg:hidden text-[#64748B] hover:text-[#1F2937] p-1.5 rounded-lg hover:bg-slate-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h2 class="text-base font-semibold text-[#1F2937]">@yield('page-title', 'Dasbor')</h2>
            </div>

            <div class="flex items-center gap-4">
                {{-- Admin Profile Info --}}
                <div class="flex items-center gap-2 text-sm text-[#1F2937] font-medium">
                    <div class="w-8 h-8 rounded-full bg-[#E8F5ED] text-[#087443] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span>Admin</span>
                </div>
            </div>
        </header>

        {{-- Page Content Container --}}
        <main class="flex-1 p-6 md:p-8 overflow-y-auto">
            @yield('content')
        </main>
    </div>
</div>
@endsection

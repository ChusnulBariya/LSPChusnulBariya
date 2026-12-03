@extends('layouts.user')
@section('title', 'Dasbor — SIP-PASAR')

@section('content')
<div class="space-y-6">
    {{-- Sapaan Pengguna --}}
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#1F2937] tracking-tight">Selamat Datang, {{ $user->name }}!</h1>
        <p class="text-[#64748B] text-sm mt-1 font-medium capitalize">
            {{ $user->user_type === 'merchant' ? 'Pedagang' : ($user->user_type === 'visitor' ? 'Pengunjung' : 'Pengguna') }}
        </p>
    </div>

    {{-- Banner Pengaduan --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
        <div class="flex items-start sm:items-center gap-4">
            {{-- Green rounded square icon container with document-edit icon --}}
            <div class="w-12 h-12 rounded-xl bg-[#E8F5ED] text-[#087443] flex items-center justify-center shrink-0 border border-green-200/50">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
            </div>
            <div>
                <h2 class="text-base sm:text-lg font-bold text-[#1F2937]">Ada kendala di pasar?</h2>
                <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">Sampaikan pengaduan agar dapat ditindaklanjuti oleh pengelola pasar.</p>
            </div>
        </div>

        <div class="shrink-0">
            @if($user->isVerified())
                <a href="{{ route('user.complaints.create') }}" class="inline-flex items-center justify-center gap-2 bg-[#087443] hover:bg-[#065F38] text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs w-full sm:w-auto">
                    <span class="text-base leading-none font-bold">+</span> Buat Pengaduan
                </a>
            @elseif($user->isPending())
                <span class="inline-flex items-center justify-center gap-2 bg-yellow-50 text-yellow-700 border border-yellow-200 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-medium w-full sm:w-auto">
                    <svg class="w-4 h-4 text-yellow-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Akun menunggu verifikasi administrator
                </span>
            @else
                <span class="inline-flex items-center justify-center gap-2 bg-red-50 text-red-700 border border-red-200 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-medium w-full sm:w-auto">
                    Akun ditolak
                </span>
            @endif
        </div>
    </div>

    {{-- Dua Panel Bawah (Sejajar di Desktop, Vertikal di Mobile) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        {{-- Panel 1: Pengaduan Saya --}}
        <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] min-h-[280px] flex flex-col justify-between">
            <div>
                {{-- Panel Header --}}
                <div class="flex items-center justify-between pb-3 mb-2 border-b border-[#E5E7EB]">
                    <h2 class="text-base sm:text-lg font-bold text-[#1F2937]">Pengaduan Saya</h2>
                    @if($user->isVerified())
                        <a href="{{ route('user.complaints.index') }}" class="text-xs sm:text-sm font-semibold text-[#087443] hover:text-[#065F38] flex items-center gap-1 transition">
                            Lihat Semua <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                </div>

                {{-- Content --}}
                @if($recentComplaints->count() > 0)
                    <div class="divide-y divide-[#E5E7EB]">
                        @foreach($recentComplaints as $complaint)
                            <a href="{{ route('user.complaints.show', $complaint) }}" class="py-3.5 first:pt-1 last:pb-1 block hover:bg-slate-50/70 -mx-2 px-2 rounded-lg transition">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-[#1F2937] truncate">
                                            {{ $complaint->category->name ?? 'Pengaduan' }}
                                        </p>
                                        <p class="text-xs text-[#64748B] mt-0.5">
                                            {{ $complaint->market_name_display }} &middot; {{ $complaint->created_at->format('d M Y') }}
                                        </p>
                                    </div>
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium shrink-0 {{ $complaint->status_badge_class }}">
                                        {{ $complaint->status_label }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="py-12 flex flex-col items-center justify-center text-center">
                        <div class="text-[#94A3B8] mb-3">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-[#64748B]">Belum ada pengaduan.</p>
                        <p class="text-xs text-[#94A3B8] mt-1">Pengaduan yang Anda kirim akan muncul di sini.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Panel 2: Pengumuman Terbaru --}}
        <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)] min-h-[280px] flex flex-col justify-between">
            <div>
                {{-- Panel Header --}}
                <div class="flex items-center justify-between pb-3 mb-2 border-b border-[#E5E7EB]">
                    <h2 class="text-base sm:text-lg font-bold text-[#1F2937]">Pengumuman Terbaru</h2>
                </div>

                {{-- Content --}}
                @if($announcements->count() > 0)
                    <div class="divide-y divide-[#E5E7EB]">
                        @foreach($announcements as $announcement)
                            <div class="py-3.5 first:pt-1 last:pb-1">
                                <a href="{{ route('user.announcements.show', $announcement) }}" class="text-sm font-semibold text-[#1F2937] hover:text-[#087443] transition block">
                                    {{ $announcement->title }}
                                </a>
                                <p class="text-xs text-[#64748B] mt-1 line-clamp-2 leading-relaxed">
                                    {{ Str::limit(strip_tags($announcement->content), 120) }}
                                </p>
                                @if($announcement->video_path)
                                    <div class="mt-2.5">
                                        <video controls preload="metadata" class="w-full max-h-56 rounded-lg bg-black">
                                            <source src="{{ $announcement->video_url }}" type="{{ $announcement->video_mime_type }}">
                                            Browser Anda tidak mendukung pemutaran video HTML5.
                                        </video>
                                    </div>
                                @endif
                                <div class="mt-1.5 flex items-center justify-between gap-2">
                                    <p class="text-[11px] text-[#94A3B8] font-medium">
                                        {{ $announcement->published_at ? $announcement->published_at->format('d M Y, H:i') : '' }}
                                    </p>
                                    <a href="{{ route('user.announcements.show', $announcement) }}" class="text-xs font-medium text-[#087443] hover:text-[#065F38]">
                                        Lihat Rincian &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="py-12 flex flex-col items-center justify-center text-center">
                        <div class="text-[#94A3B8] mb-3">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.45a13.738 13.738 0 01-1.428-4.224m3.09-9.18c-.253-.962-.584-1.892-.985-2.783-.247-.55-.06-1.21.463-1.511l.657-.38c.551-.318 1.26-.117 1.527.45.626 1.332 1.11 2.756 1.428 4.224m0 0a24.585 24.585 0 015.54 0m-5.54 0l8.03 2.008a1.5 1.5 0 011.13 1.455v2.074a1.5 1.5 0 01-1.13 1.455l-8.03 2.008" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-[#64748B]">Belum ada pengumuman.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

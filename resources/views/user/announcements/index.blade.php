@extends('layouts.user')
@section('title', 'Pengumuman — SIP-PASAR')

@section('content')
<div class="space-y-5">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Pengumuman</h1>
        <p class="text-sm text-[#64748B] mt-1">Informasi dan pemberitahuan resmi terbaru dari pengelola pasar.</p>
    </div>

    {{-- Daftar Pengumuman --}}
    @if($announcements->count() > 0)
        <div class="space-y-4">
            @foreach($announcements as $announcement)
                <article class="bg-white border border-[#E5E7EB] rounded-[10px] shadow-[0_1px_2px_rgba(0,0,0,0.02)] p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="text-base sm:text-lg font-bold text-[#1F2937]">
                                <a href="{{ route('user.announcements.show', $announcement) }}" class="hover:text-[#087443] transition">
                                    {{ $announcement->title }}
                                </a>
                            </h2>
                            <p class="text-xs text-[#64748B] mt-1">
                                {{ $announcement->published_at ? $announcement->published_at->format('d M Y, H:i') : '-' }}
                                @if($announcement->creator)
                                    &middot; Oleh {{ $announcement->creator->name }}
                                @endif
                            </p>
                        </div>

                        <a href="{{ route('user.announcements.show', $announcement) }}"
                           class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-[#087443] text-xs font-semibold text-[#087443] hover:bg-[#E8F5ED] transition shrink-0">
                            Lihat Detail
                        </a>
                    </div>

                    <p class="text-sm text-[#374151] leading-relaxed">
                        {{ Str::limit(strip_tags($announcement->content), 240) }}
                    </p>

                    @if($announcement->video_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($announcement->video_path))
                        <div class="pt-1">
                            <video controls preload="metadata" class="w-full max-w-3xl max-h-80 rounded-lg bg-black object-contain">
                                <source src="{{ $announcement->video_url }}" type="{{ $announcement->video_mime_type }}">
                                Browser Anda tidak mendukung pemutaran video HTML5.
                            </video>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>

        <div class="bg-white border border-[#E5E7EB] rounded-[10px] overflow-hidden">
            @include('admin.partials.pagination', ['paginator' => $announcements])
        </div>
    @else
        <div class="bg-white border border-[#E5E7EB] rounded-[10px] p-10 text-center">
            <h2 class="text-base font-semibold text-[#1F2937]">Belum ada pengumuman.</h2>
            <p class="text-sm text-[#64748B] mt-1">Pengumuman resmi dari pengelola pasar akan tampil di halaman ini.</p>
        </div>
    @endif
</div>
@endsection

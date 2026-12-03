@extends('layouts.user')
@section('title', $announcement->title . ' — SIP-PASAR')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">
    <a href="{{ route('user.announcements.index') }}" class="text-[#087443] hover:text-[#065F38] text-sm font-medium inline-flex items-center gap-1">
        &larr; Kembali ke Daftar Pengumuman
    </a>

    <div class="bg-white border border-[#E5E7EB] rounded-[10px] shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-6 border-b border-[#E5E7EB]">
            <h1 class="text-xl sm:text-2xl font-bold text-[#1F2937]">{{ $announcement->title }}</h1>
            <p class="text-xs text-[#64748B] mt-2">
                Diterbitkan {{ $announcement->published_at ? $announcement->published_at->format('d M Y, H:i') : '-' }}
                @if($announcement->creator)
                    &middot; Oleh {{ $announcement->creator->name }}
                @endif
            </p>
        </div>

        <div class="p-6 space-y-5">
            <div class="text-sm text-[#1F2937] leading-relaxed whitespace-pre-line">{{ $announcement->content }}</div>

            @if($announcement->video_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($announcement->video_path))
            <div class="pt-4 border-t border-[#E5E7EB]">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#64748B] mb-2.5">Video Pengumuman</h2>
                <video controls preload="metadata" class="w-full max-h-[420px] rounded-lg bg-black">
                    <source src="{{ $announcement->video_url }}" type="{{ $announcement->video_mime_type }}">
                    Browser Anda tidak mendukung pemutaran video HTML5.
                </video>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

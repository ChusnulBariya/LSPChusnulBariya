<div class="bg-white border border-[#E5E7EB] rounded-xl p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
    <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E5E7EB]">
        <h2 class="text-base sm:text-lg font-bold text-[#1F2937]">Pengumuman Terbaru</h2>
        <a href="{{ route('user.announcements.index') }}" class="text-xs sm:text-sm font-semibold text-[#087443] hover:text-[#065F38] transition">
            Lihat Semua &rarr;
        </a>
    </div>

    @if($announcements->count() > 0)
        <div class="space-y-4">
            @foreach($announcements as $announcement)
                <article class="border border-[#E5E7EB] rounded-lg p-4 sm:p-5 bg-[#F8FAF9]/40 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="text-sm sm:text-base font-bold text-[#1F2937]">
                                <a href="{{ route('user.announcements.show', $announcement) }}" class="hover:text-[#087443] transition">
                                    {{ $announcement->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-[#64748B] mt-0.5">
                                {{ $announcement->published_at ? $announcement->published_at->format('d M Y, H:i') : '' }}
                                @if($announcement->creator)
                                    &middot; Oleh {{ $announcement->creator->name }}
                                @endif
                            </p>
                        </div>

                        <a href="{{ route('user.announcements.show', $announcement) }}"
                           class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-[#087443] text-xs font-semibold text-[#087443] hover:bg-[#E8F5ED] transition shrink-0 self-start">
                            Lihat Rincian &rarr;
                        </a>
                    </div>

                    <p class="text-xs sm:text-sm text-[#374151] leading-relaxed">
                        {{ Str::limit(strip_tags($announcement->content), 180) }}
                    </p>

                    @if($announcement->video_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($announcement->video_path))
                        <div class="pt-1">
                            <video controls preload="metadata" class="w-full max-w-2xl max-h-64 rounded-lg bg-black object-contain">
                                <source src="{{ $announcement->video_url }}" type="{{ $announcement->video_mime_type }}">
                                Browser Anda tidak mendukung pemutaran video HTML5.
                            </video>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @else
        <div class="py-10 flex flex-col items-center justify-center text-center">
            <div class="w-11 h-11 rounded-full bg-slate-100 text-[#94A3B8] flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.45a13.738 13.738 0 01-1.428-4.224m3.09-9.18c-.253-.962-.584-1.892-.985-2.783-.247-.55-.06-1.21.463-1.511l.657-.38c.551-.318 1.26-.117 1.527.45.626 1.332 1.11 2.756 1.428 4.224m0 0a24.585 24.585 0 015.54 0m-5.54 0l8.03 2.008a1.5 1.5 0 011.13 1.455v2.074a1.5 1.5 0 01-1.13 1.455l-8.03 2.008" />
                </svg>
            </div>
            <p class="text-sm font-semibold text-[#64748B]">Belum ada pengumuman.</p>
            <p class="text-xs text-[#94A3B8] mt-1">Pengumuman resmi pengelola pasar akan tampil di sini.</p>
        </div>
    @endif
</div>

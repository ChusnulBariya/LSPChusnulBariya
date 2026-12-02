@if($paginator->total() > 0)
<div class="px-5 py-3.5 border-t border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <p class="text-xs text-gray-600">
        Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
    </p>

    @if($paginator->hasPages())
    <div class="flex flex-wrap items-center gap-1.5">
        @if($paginator->onFirstPage())
            <span class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-400 bg-gray-50 cursor-not-allowed">
                Sebelumnya
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="px-3 py-1.5 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
                Sebelumnya
            </a>
        @endif

        @php
            $startPage = max(1, $paginator->currentPage() - 2);
            $endPage = min($paginator->lastPage(), $paginator->currentPage() + 2);
        @endphp
        @for($page = $startPage; $page <= $endPage; $page++)
            @if($page === $paginator->currentPage())
                <span class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#087443] text-white">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $paginator->url($page) }}"
                   class="px-3 py-1.5 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
                    {{ $page }}
                </a>
            @endif
        @endfor

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="px-3 py-1.5 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
                Selanjutnya
            </a>
        @else
            <span class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-400 bg-gray-50 cursor-not-allowed">
                Selanjutnya
            </span>
        @endif
    </div>
    @endif
</div>
@endif

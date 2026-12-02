@extends('layouts.admin')
@section('page-title', 'Log Aktivitas Administrator')
@section('title', 'Log Aktivitas Administrator — SIP-PASAR')

@section('content')
<div class="space-y-4">
    {{-- Filter & Pencarian --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-3">
                <label for="search" class="block text-xs font-medium text-gray-600 mb-1">Pencarian</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                    placeholder="Nama administrator atau deskripsi..."
                    class="w-full h-9 border border-gray-300 rounded-lg px-3 text-sm focus:ring-2 focus:ring-[#087443] focus:border-[#087443] outline-none">
            </div>

            <div class="lg:col-span-3">
                <label for="action" class="block text-xs font-medium text-gray-600 mb-1">Jenis Aktivitas</label>
                <select id="action" name="action"
                    class="w-full h-9 border border-gray-300 rounded-lg px-3 text-sm bg-white focus:ring-2 focus:ring-[#087443] focus:border-[#087443] outline-none">
                    <option value="">Semua Aktivitas</option>
                    @foreach($availableActions as $key => $label)
                        <option value="{{ $key }}" {{ request('action') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="date_from" class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
                <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}"
                    class="w-full h-9 border border-gray-300 rounded-lg px-3 text-sm focus:ring-2 focus:ring-[#087443] focus:border-[#087443] outline-none">
            </div>

            <div class="lg:col-span-2">
                <label for="date_to" class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
                <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}"
                    class="w-full h-9 border border-gray-300 rounded-lg px-3 text-sm focus:ring-2 focus:ring-[#087443] focus:border-[#087443] outline-none">
            </div>

            <div class="lg:col-span-2">
                <label for="per_page" class="block text-xs font-medium text-gray-600 mb-1">Tampilkan</label>
                <select id="per_page" name="per_page"
                    class="w-full h-9 border border-gray-300 rounded-lg px-3 text-sm bg-white focus:ring-2 focus:ring-[#087443] focus:border-[#087443] outline-none">
                    @foreach([10, 20, 50] as $size)
                        <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }} data</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2 lg:col-span-12 flex flex-wrap items-center gap-2 pt-1">
                <button type="submit"
                    class="h-9 bg-[#087443] hover:bg-[#065F38] text-white px-4 rounded-lg text-sm font-medium transition">
                    Filter
                </button>
                <a href="{{ route('admin.activity-logs.index') }}"
                    class="h-9 inline-flex items-center px-4 border border-gray-300 text-gray-600 hover:bg-gray-50 hover:text-gray-800 rounded-lg text-sm font-medium transition">
                    Reset Filter
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Log Aktivitas --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- Tampilan Desktop --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase w-44">Waktu</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase w-48">Administrator</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase w-56">Aksi</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50/70 transition">
                        <td class="px-5 py-3.5 text-xs text-gray-500 whitespace-nowrap">
                            {{ $log->created_at ? $log->created_at->format('d M Y, H:i:s') : '-' }}
                        </td>
                        <td class="px-5 py-3.5 text-sm font-medium text-gray-900 whitespace-nowrap">
                            {{ $log->user->name ?? 'System' }}
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $log->action_badge_class }}">
                                {{ $log->action_label }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-sm text-gray-700 leading-relaxed">
                            {{ $log->description }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-400">
                            Belum ada log aktivitas yang sesuai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Smartphone --}}
        <div class="md:hidden divide-y divide-gray-100">
            @forelse($logs as $log)
            <div class="p-4 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-gray-900">{{ $log->user->name ?? 'System' }}</span>
                    <span class="text-xs text-gray-500">{{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '-' }}</span>
                </div>
                <div>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $log->action_badge_class }}">
                        {{ $log->action_label }}
                    </span>
                </div>
                <p class="text-sm text-gray-700 leading-relaxed">{{ $log->description }}</p>
            </div>
            @empty
            <div class="p-8 text-center text-sm text-gray-400">
                Belum ada log aktivitas yang sesuai.
            </div>
            @endforelse
        </div>

        {{-- Info Jumlah Data & Pagination --}}
        <div class="px-5 py-3.5 border-t border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs text-gray-600">
                @if($logs->total() > 0)
                    Menampilkan {{ $logs->firstItem() }}–{{ $logs->lastItem() }} dari {{ $logs->total() }} aktivitas
                @else
                    Menampilkan 0 aktivitas
                @endif
            </p>

            @if($logs->hasPages())
            <div class="flex flex-wrap items-center gap-1.5">
                @if($logs->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-400 bg-gray-50 cursor-not-allowed">
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $logs->previousPageUrl() }}"
                       class="px-3 py-1.5 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
                        Sebelumnya
                    </a>
                @endif

                @php
                    $startPage = max(1, $logs->currentPage() - 2);
                    $endPage = min($logs->lastPage(), $logs->currentPage() + 2);
                @endphp
                @for($page = $startPage; $page <= $endPage; $page++)
                    @if($page === $logs->currentPage())
                        <span class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#087443] text-white">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $logs->url($page) }}"
                           class="px-3 py-1.5 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
                            {{ $page }}
                        </a>
                    @endif
                @endfor

                @if($logs->hasMorePages())
                    <a href="{{ $logs->nextPageUrl() }}"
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
    </div>
</div>
@endsection

@extends('layouts.user')
@section('title', 'Daftar Pengaduan — SIP-PASAR')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Daftar Pengaduan Saya</h1>
    <a href="{{ route('user.complaints.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg font-medium transition inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Buat Pengaduan
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase w-1/4">Kategori</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase w-1/4">Pasar Tujuan</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($complaints as $complaint)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ $complaint->category->name }}</td>
                    <td class="px-5 py-4 text-sm text-gray-600">{{ Str::limit($complaint->market_name_display, 35) }}</td>
                    <td class="px-5 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $complaint->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $complaint->status_badge_class }}">
                            {{ $complaint->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right whitespace-nowrap">
                        <a href="{{ route('user.complaints.show', $complaint) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">Rincian</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada pengaduan. <a href="{{ route('user.complaints.create') }}" class="text-green-600 hover:underline">Buat pengaduan pertama Anda</a>.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($complaints->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $complaints->links() }}
    </div>
    @endif
</div>
@endsection

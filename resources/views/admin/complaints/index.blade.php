@extends('layouts.admin')
@section('page-title', 'Manajemen Pengaduan')
@section('title', 'Pengaduan — SIP-PASAR')

@section('content')
{{-- Filters --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" action="{{ route('admin.complaints.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs text-gray-500 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor pengaduan, nama pelapor, atau pasar..."
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Status</label>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                <option value="">Semua</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Keputusan</option>
                <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Diterima</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Kategori</label>
            <select name="category" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                <option value="">Semua</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Nomor Pengaduan</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Nama Pelapor</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Kategori</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Pasar Tujuan</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($complaints as $c)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ $c->id }}</td>
                    <td class="px-5 py-4 text-sm text-gray-700">{{ $c->user->name }}</td>
                    <td class="px-5 py-4 text-sm text-gray-600">{{ $c->category->name }}</td>
                    <td class="px-5 py-4 text-sm text-gray-600">{{ Str::limit($c->market_name_display, 30) }}</td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $c->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $c->status_badge_class }}">
                            {{ $c->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <a href="{{ route('admin.complaints.show', $c) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">Rincian</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">Tidak ada data pengaduan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($complaints->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $complaints->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

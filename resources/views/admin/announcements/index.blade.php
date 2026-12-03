@extends('layouts.admin')
@section('page-title', 'Pengumuman')
@section('title', 'Pengumuman — SIP-PASAR')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-bold text-gray-900">Daftar Pengumuman</h2>
    <a href="{{ route('admin.announcements.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">+ Buat Pengumuman</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Judul</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Tanggal Publikasi</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Pembuat</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($announcements as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4 text-sm font-medium text-gray-900">
                        <div>{{ $item->title }}</div>
                        @if($item->video_path)
                        <div class="mt-2">
                            <video controls preload="metadata" class="w-full max-w-[240px] max-h-36 rounded-lg bg-black">
                                <source src="{{ $item->video_url }}" type="{{ $item->video_mime_type }}">
                                Browser Anda tidak mendukung pemutaran video HTML5.
                            </video>
                        </div>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $item->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $item->published_at ? $item->published_at->format('d M Y, H:i') : '-' }}</td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $item->creator->name ?? '-' }}</td>
                    <td class="px-5 py-4 flex gap-2">
                        <a href="{{ route('admin.announcements.edit', $item) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Ubah</a>
                        <form id="delete-ann-{{ $item->id }}" action="{{ route('admin.announcements.destroy', $item) }}" method="POST">@csrf @method('DELETE')</form>
                        <button onclick="confirmDelete('delete-ann-{{ $item->id }}')" class="text-red-600 hover:text-red-700 text-sm font-medium">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada pengumuman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $announcements])
</div>
@endsection

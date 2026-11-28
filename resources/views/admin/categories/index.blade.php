@extends('layouts.admin')
@section('page-title', 'Kategori Pengaduan')
@section('title', 'Kategori — SIP-PASAR')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-bold text-gray-900">Daftar Kategori Pengaduan</h2>
    <a href="{{ route('admin.categories.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">+ Tambah Kategori</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Nama</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Slug</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Pembayaran</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Jenis</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Pengaduan</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($categories as $cat)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ $cat->name }}</td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $cat->slug }}</td>
                    <td class="px-5 py-4"><span class="inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $cat->requires_payment ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-500' }}">{{ $cat->requires_payment ? 'Ya' : 'Tidak' }}</span></td>
                    <td class="px-5 py-4"><span class="inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $cat->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $cat->complaint_types_count }}</td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $cat->complaints_count }}</td>
                    <td class="px-5 py-4 flex gap-2">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Ubah</a>
                        <form id="delete-cat-{{ $cat->id }}" action="{{ route('admin.categories.destroy', $cat) }}" method="POST">@csrf @method('DELETE')</form>
                        <button onclick="confirmDelete('delete-cat-{{ $cat->id }}')" class="text-red-600 hover:text-red-700 text-sm font-medium">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">Tidak ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $categories->links() }}</div>@endif
</div>
@endsection

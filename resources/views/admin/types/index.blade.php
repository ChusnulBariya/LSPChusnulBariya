@extends('layouts.admin')
@section('page-title', 'Jenis Kendala')
@section('title', 'Jenis Kendala — SIP-PASAR')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-bold text-gray-900">Daftar Jenis Kendala</h2>
    <a href="{{ route('admin.types.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">+ Tambah Jenis Kendala</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Kategori</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Nama Jenis Kendala</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Slug</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($types as $type)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4 text-sm text-gray-700">{{ $type->category->name ?? '-' }}</td>
                    <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ $type->name }}</td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $type->slug }}</td>
                    <td class="px-5 py-4">
                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $type->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $type->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-5 py-4 flex gap-2">
                        <a href="{{ route('admin.types.edit', $type) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Ubah</a>
                        <form id="delete-type-{{ $type->id }}" action="{{ route('admin.types.destroy', $type) }}" method="POST">@csrf @method('DELETE')</form>
                        <button onclick="confirmDelete('delete-type-{{ $type->id }}')" class="text-red-600 hover:text-red-700 text-sm font-medium">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">Tidak ada data jenis kendala.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($types->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $types->links() }}</div>@endif
</div>
@endsection

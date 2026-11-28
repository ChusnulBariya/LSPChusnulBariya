@extends('layouts.admin')
@section('page-title', 'Tambah Kategori')
@section('title', 'Tambah Kategori — SIP-PASAR')

@section('content')
<div class="max-w-lg">
    <a href="{{ route('admin.categories.index') }}" class="text-green-600 hover:text-green-700 text-sm font-medium mb-4 inline-block">← Kembali</a>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Tambah Kategori Pengaduan</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-gray-400">(otomatis jika kosong)</span></label>
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">{{ old('description') }}</textarea>
            </div>
            <div class="flex gap-6">
                <label class="flex items-center gap-2"><input type="checkbox" name="requires_payment" value="1" {{ old('requires_payment') ? 'checked' : '' }} class="rounded border-gray-300 text-green-600 focus:ring-green-500"><span class="text-sm text-gray-700">Memerlukan Pembayaran</span></label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-gray-300 text-green-600 focus:ring-green-500"><span class="text-sm text-gray-700">Aktif</span></label>
            </div>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg font-semibold transition">Simpan</button>
        </form>
    </div>
</div>
@endsection

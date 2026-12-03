@extends('layouts.admin')
@section('page-title', 'Edit Pengumuman')
@section('title', 'Edit Pengumuman — SIP-PASAR')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-[#1F2937] tracking-tight">Edit Pengumuman</h1>
        <p class="text-sm text-[#64748B] mt-1">Perbarui informasi pengumuman untuk pengguna SIP-PASAR.</p>
    </div>

    {{-- Card Form Pengumuman --}}
    <div class="bg-white border border-[#E5E7EB] rounded-[10px] shadow-[0_1px_2px_rgba(0,0,0,0.02)] p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Judul Pengumuman --}}
            <div>
                <label for="title" class="block text-sm font-semibold text-[#1F2937] mb-1.5">
                    Judul Pengumuman <span class="text-red-500">*</span>
                </label>
                <input type="text" id="title" name="title" value="{{ old('title', $announcement->title) }}" required
                       placeholder="Masukkan judul pengumuman"
                       class="w-full text-sm border border-[#E5E7EB] rounded-lg px-4 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('title') border-red-500 @enderror" />
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Isi Pengumuman --}}
            <div>
                <label for="content" class="block text-sm font-semibold text-[#1F2937] mb-1.5">
                    Isi Pengumuman <span class="text-red-500">*</span>
                </label>
                <textarea id="content" name="content" rows="7" required
                          placeholder="Tuliskan informasi pengumuman di sini..."
                          class="w-full text-sm border border-[#E5E7EB] rounded-lg px-4 py-2.5 text-[#1F2937] focus:outline-hidden focus:border-[#087443] focus:ring-1 focus:ring-[#087443] @error('content') border-red-500 @enderror">{{ old('content', $announcement->content) }}</textarea>
                @error('content')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            @include('admin.announcements._video-field', ['announcement' => $announcement])

            {{-- Tombol Aksi --}}
            <div class="pt-2 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <a href="{{ route('admin.announcements.index') }}"
                   class="px-5 py-2.5 rounded-lg border border-[#E5E7EB] text-sm font-medium text-[#64748B] hover:text-[#1F2937] hover:bg-slate-50 text-center transition">
                    Batal
                </a>
                <button type="submit"
                        class="bg-[#087443] hover:bg-[#065F38] text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

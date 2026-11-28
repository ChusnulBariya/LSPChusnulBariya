@extends('layouts.admin')
@section('page-title', 'Rincian Pengguna')
@section('title', 'Rincian Pengguna — SIP-PASAR')

@section('content')
<a href="{{ route('admin.users.index') }}" class="text-green-600 hover:text-green-700 text-sm font-medium inline-flex items-center gap-1 mb-4">← Kembali</a>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-2xl">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
            <p class="text-gray-500 text-sm">{{ $user->email }}</p>
        </div>
        <span class="inline-flex px-3 py-1.5 rounded-full text-sm font-semibold
            {{ $user->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
            {{ $user->status === 'verified' ? 'bg-green-100 text-green-700' : '' }}
            {{ $user->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
            {{ $user->status_label }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm mb-6">
        <div>
            <p class="text-gray-500">Jenis Akun</p>
            <p class="font-medium text-gray-900">{{ $user->user_type === 'merchant' ? 'Pedagang' : 'Pengunjung' }}</p>
        </div>
        <div>
            <p class="text-gray-500">Alamat</p>
            <p class="font-medium text-gray-900">{{ $user->address ?? '-' }}</p>
        </div>
        @if($user->nik)
        <div>
            <p class="text-gray-500">NIK</p>
            <p class="font-medium text-gray-900">{{ $user->nik }}</p>
        </div>
        @endif
        <div>
            <p class="text-gray-500">Nomor Telepon</p>
            <p class="font-medium text-gray-900">{{ $user->phone ?? '-' }}</p>
        </div>
        <div>
            <p class="text-gray-500">Nomor Kios/Lapak</p>
            <p class="font-medium text-gray-900">{{ $user->stall_number ?? '-' }}</p>
        </div>
        <div>
            <p class="text-gray-500">Zona Pasar</p>
            <p class="font-medium text-gray-900">{{ $user->market_zone ?? '-' }}</p>
        </div>
        <div>
            <p class="text-gray-500">Tanggal Registrasi</p>
            <p class="font-medium text-gray-900">{{ $user->created_at->format('d M Y, H:i') }}</p>
        </div>
    </div>

    @if($user->status === 'pending')
    <div class="flex gap-3 border-t border-gray-200 pt-4">
        <form action="{{ route('admin.users.verify', $user) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg font-semibold transition" onclick="return confirm('Setujui akun ini?')">✓ Verifikasi</button>
        </form>
        <form action="{{ route('admin.users.reject', $user) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-lg font-semibold transition" onclick="return confirm('Tolak akun ini?')">✕ Tolak</button>
        </form>
    </div>
    @endif
</div>
@endsection

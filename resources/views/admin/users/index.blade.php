@extends('layouts.admin')
@section('page-title', 'Verifikasi Akun Pengguna')
@section('title', 'Verifikasi Akun — SIP-PASAR')

@section('content')
{{-- Filters --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs text-gray-500 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, email, atau NIK..."
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Status</label>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                <option value="">Semua</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">Filter</button>
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Nama</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Email</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Jenis</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                    <td class="px-5 py-4 text-sm">
                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $user->user_type === 'merchant' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ $user->user_type === 'merchant' ? 'Pedagang' : 'Pengunjung' }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                            {{ $user->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $user->status === 'verified' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $user->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ $user->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-sm text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        <a href="{{ route('admin.users.show', $user) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">Rincian</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">Tidak ada data pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $users->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

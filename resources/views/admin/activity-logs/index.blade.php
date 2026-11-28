@extends('layouts.admin')
@section('page-title', 'Log Aktivitas Administrator')
@section('title', 'Log Aktivitas — SIP-PASAR')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Waktu</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Administrator</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">Deskripsi</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4 text-xs text-gray-500 whitespace-nowrap">{{ $log->created_at ? $log->created_at->format('d M Y, H:i:s') : '-' }}</td>
                    <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ $log->user->name ?? 'System' }}</td>
                    <td class="px-5 py-4"><span class="inline-flex px-2 py-0.5 rounded bg-gray-100 text-gray-700 text-xs font-mono">{{ $log->action }}</span></td>
                    <td class="px-5 py-4 text-sm text-gray-700">{{ $log->description }}</td>
                    <td class="px-5 py-4 text-xs text-gray-500 font-mono">{{ $log->ip_address }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada log aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $logs->links() }}</div>@endif
</div>
@endsection

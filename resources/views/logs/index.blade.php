@extends('layout.app')

@section('title', 'Log Sistem - SapaTrantib')

@section('content')
<div>
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Log Sistem</h1>
            <p class="text-white/60 text-sm">Catatan aktivitas: laporan, komentar, akun, OTP, masuk, dan keluar.</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <form method="GET" class="flex flex-col sm:flex-row gap-3 flex-1 sm:flex-auto">
                <select name="action" class="bg-[#2d4a3a] border border-[#4a6a56] text-white text-sm rounded-xl px-3 py-2 focus:outline-none focus:border-[#8fd89b]">
                    <option value="">Semua aksi</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ $action === $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" placeholder="Cari aksi, IP, atau detail..."
                    value="{{ $search ?? '' }}"
                    class="bg-[#2d4a3a] border border-[#4a6a56] text-white text-sm rounded-xl px-3 py-2 focus:outline-none focus:border-[#8fd89b]">
                <input type="date" name="from" value="{{ $from ?? '' }}"
                    class="bg-[#2d4a3a] border border-[#4a6a56] text-white text-sm rounded-xl px-3 py-2 focus:outline-none focus:border-[#8fd89b]">
                <input type="date" name="to" value="{{ $to ?? '' }}"
                    class="bg-[#2d4a3a] border border-[#4a6a56] text-white text-sm rounded-xl px-3 py-2 focus:outline-none focus:border-[#8fd89b]">
                <button class="bg-[#4a6a56] hover:bg-[#3d5c4c] text-white text-sm rounded-xl px-4 py-2 flex-none transition-colors">Filter</button>
                <a href="{{ route('admin.logs.index') }}" class="text-xs text-white/60 underline hover:text-white">Reset</a>
            </form>
        </div>
    </div>

    @if($logs->count())
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse border border-[#4a6a56]">
                <thead>
                    <tr class="bg-[#2d4a3a]">
                        <th class="p-3 border-b border-[#4a6a56] text-white/80 text-sm">Waktu</th>
                        <th class="p-3 border-b border-[#4a6a56] text-white/80 text-sm">Aksi</th>
                        <th class="p-3 border-b border-[#4a6a56] text-white/80 text-sm">Entitas</th>
                        <th class="p-3 border-b border-[#4a6a56] text-white/80 text-sm">ID Entitas</th>
                        <th class="p-3 border-b border-[#4a6a56] text-white/80 text-sm">Aktor</th>
                        <th class="p-3 border-b border-[#4a6a56] text-white/80 text-sm">IP</th>
                        <th class="p-3 border-b border-[#4a6a56] text-white/80 text-sm">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr class="bg-[#1a3326]/50 border-b border-[#4a6a56]/30 last:border-0 hover:bg-[#2d4a3a]/30 transition-colors">
                            <td class="p-3 text-white/70 text-sm">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="p-3 text-white text-sm font-medium capitalize">{{ $log->action }}</td>
                            <td class="p-3 text-white/60 text-sm">{{ $log->entity_type ?? '-' }}</td>
                            <td class="p-3 text-white/60 text-sm">{{ $log->entity_id ?? '-' }}</td>
                            <td class="p-3">
                                <div class="text-white text-sm">{{ $log->actor?->username ?? '-' }}</div>
                                <div class="text-xs text-white/40">{{ $log->actor?->role ?? '-' }}</div>
                            </td>
                            <td class="p-3 text-white/60 text-sm">{{ $log->ip_address ?? '-' }}</td>
                            <td class="p-3 text-white/50 text-sm max-w-xs break-all">{{ $log->details ? json_encode($log->details, JSON_UNESCAPED_UNICODE) : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <style>
                nav[aria-label="Pagination Navigation"] a.inline-flex,
                nav[aria-label="Pagination Navigation"] span.inline-flex {
                    background: #1a3326 !important;
                    border: 1px solid #4a6a56 !important;
                    color: #8fd89b !important;
                }
                nav[aria-label="Pagination Navigation"] a.inline-flex:hover:not(.cursor-not-allowed) {
                    background: #4a6a56 !important;
                    color: #fff !important;
                    border-color: #4a6a56 !important;
                }
                nav[aria-label="Pagination Navigation"] span[aria-current="page"],
                nav[aria-label="Pagination Navigation"] .bg-gray-200 {
                    background: #10b981 !important;
                    border-color: #10b981 !important;
                    color: #fff !important;
                }
                nav[aria-label="Pagination Navigation"] .cursor-not-allowed {
                    color: #6b7a70 !important;
                    border-color: #4a6a56 !important;
                    opacity: 0.6;
                }
            </style>
            {{ $logs->links() }}
        </div>
    @else
        <div class="flex flex-col items-center justify-center py-12 text-center">
            <p class="text-white/50 text-sm">Belum ada catatan aktivitas sistem.</p>
        </div>
    @endif
</div>
@endsection

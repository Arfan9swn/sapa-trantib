@extends('layout.app')

@section('title', 'Dashboard Log - SapaTrantib')

@section('content')
<div>
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Dashboard Log Sistem</h1>
        <p class="text-white/60 text-sm">Ringkasan akun pengguna dan laporan (terima kasih sudah mencatat).</p>
    </div>

    <!-- Statistik utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-[#2d4a3a] border border-[#4a6a56] rounded-2xl p-6">
            <p class="text-[#8fd89b] text-xs font-medium uppercase tracking-wide mb-2">Total Akun Pengguna</p>
            <p class="text-3xl font-bold text-white">{{ $totalUsers }}</p>
        </div>
        <div class="bg-[#2d4a3a] border border-[#4a6a56] rounded-2xl p-6">
            <p class="text-[#8fd89b] text-xs font-medium uppercase tracking-wide mb-2">Akun Online (15 menit)</p>
            <p class="text-3xl font-bold text-white">{{ $onlineUsers }}</p>
        </div>
        <div class="bg-[#2d4a3a] border border-[#4a6a56] rounded-2xl p-6">
            <p class="text-[#8fd89b] text-xs font-medium uppercase tracking-wide mb-2">Laporan Insiden</p>
            <p class="text-3xl font-bold text-white">{{ $totalIncidents }}</p>
        </div>
        <div class="bg-[#2d4a3a] border border-[#4a6a56] rounded-2xl p-6">
            <p class="text-[#8fd89b] text-xs font-medium uppercase tracking-wide mb-2">Laporan Penduduk Baru</p>
            <p class="text-3xl font-bold text-white">{{ $totalNewResidence }}</p>
        </div>
    </div>

    <!-- Log terbaru -->
    <div class="bg-[#2d4a3a] border border-[#4a6a56] rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-[#4a6a56]">
            <h2 class="text-lg font-bold text-white">Aktivitas Terbaru</h2>
            <a href="{{ route('admin.logs.index') }}"
               class="text-sm text-[#8fd89b] underline underline-offset-2 hover:text-white">Lihat semua log</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#1a3326]/50">
                        <th class="p-4 border-b border-[#4a6a56] text-white/60 text-sm">Waktu</th>
                        <th class="p-4 border-b border-[#4a6a56] text-white/60 text-sm">Aksi</th>
                        <th class="p-4 border-b border-[#4a6a56] text-white/60 text-sm">Entitas</th>
                        <th class="p-4 border-b border-[#4a6a56] text-white/60 text-sm">Aktor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLogs as $log)
                        <tr class="border-b border-[#4a6a56]/30 last:border-0">
                            <td class="p-4 text-white/70 text-sm">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="p-4 text-white text-sm font-medium capitalize">{{ $log->action }}</td>
                            <td class="p-4 text-white/60 text-sm">{{ $log->entity_type ?? '-' }}</td>
                            <td class="p-4 text-white/70 text-sm">{{ $log->actor?->username ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-white/50 text-sm">Belum ada aktivitas tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

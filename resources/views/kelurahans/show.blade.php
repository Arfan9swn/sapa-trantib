@extends('layout.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-[#3d5c4c] rounded-2xl p-6 shadow-2xl border border-[#4a6a56]">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white mb-1">{{ $kelurahan->nama }}</h2>
                    <p class="text-emerald-200 text-sm">{{ $kelurahan->kode }} &middot; {{ $kelurahan->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                </div>
                <a href="{{ route('kelurahans.index') }}" class="text-white bg-[#1a3326] px-6 py-4 rounded-lg font-semibold hover:bg-emerald-700 transition-all">Kembali</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-[#2d4a3a] p-4 rounded-xl border border-[#4a6a56] text-center">
                    <p class="text-white/60 text-xs uppercase">RT</p>
                    <p class="text-2xl font-bold text-white">{{ $kelurahan->rts_count }}</p>
                </div>
                <div class="bg-[#2d4a3a] p-4 rounded-xl border border-[#4a6a56] text-center">
                    <p class="text-white/60 text-xs uppercase">Laporan Insiden</p>
                    <p class="text-2xl font-bold text-white">{{ $kelurahan->reports_count }}</p>
                </div>
                <div class="bg-[#2d4a3a] p-4 rounded-xl border border-[#4a6a56] text-center">
                    <p class="text-white/60 text-xs uppercase">Laporan Penduduk Baru</p>
                    <p class="text-2xl font-bold text-white">{{ $kelurahan->new_residence_reports_count }}</p>
                </div>
            </div>
            <div class="mt-8">
                <h3 class="text-white font-semibold mb-4">Daftar RT</h3>
                @if ($kelurahan->rts->isEmpty())
                <p class="text-white/50">Belum ada RT di kelurahan ini.</p>
                @else
                <ul class="space-y-2">
                    @foreach ($kelurahan->rts as $rt)
                    <li class="flex items-center justify-between p-3 bg-[#1a3326] rounded-lg border border-[#4a6a56]"><span class="text-white">{{ $rt->rt_number }} - {{ $rt->head_name }}</span><a href="{{ route('rts.edit', $rt->rt_id) }}" class="text-emerald-400 hover:text-white text-sm">Sunting</a></li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

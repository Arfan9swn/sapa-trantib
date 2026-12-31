@extends('layout.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex flex-col lg:flex-row lg:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-1">Kelola Kelurahan</h1>
                <p class="text-white/60 text-sm">Kelola data kelurahan (hanya super admin).</p>
            </div>
            <a href="{{ route('kelurahans.create') }}" class="inline-flex items-center justify-center w-full lg:w-auto px-8 py-4 text-base font-medium text-white bg-emerald-600 rounded-[10px] hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 transition-all duration-200">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kelurahan Baru
            </a>
        </div>

        <form method="GET" class="mb-6 flex gap-2 max-w-md">
            <input type="text" name="search" value="{{ $request->search ?? '' }}" placeholder="Cari nama atau kode kelurahan..." class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all">
            <button type="submit" class="px-6 py-3 bg-[#3d5c4c] hover:bg-[#4a6a56] text-white rounded-lg font-medium transition-colors">Cari</button>
            @if ($request->filled('search'))
                <a href="{{ route('kelurahans.index') }}" class="px-6 py-3 bg-[#a63d3d] hover:bg-[#8f3333] text-white rounded-lg font-medium transition-colors">Reset</a>
            @endif
        </form>

        @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-xl text-emerald-200 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/30 rounded-xl text-rose-200 text-sm">{{ session('error') }}</div>
        @endif

    @if($kelurahans->isEmpty())
    <div class="bg-[#3d5c4c] rounded-2xl p-12 text-center border border-[#4a6a56]">
        <p class="text-white/50 text-lg">Belum ada kelurahan. Buat kelurahan pertama Anda.</p>
        <a href="{{ route('kelurahans.create') }}" class="mt-4 inline-block px-6 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-lg text-white text-sm font-medium transition-colors">Buat Kelurahan Baru</a>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($kelurahans as $kelurahan)
        <div class="bg-[#3d5c4c] rounded-2xl p-6 border border-[#4a6a56] shadow-lg hover:border-[#8fd89b]/50 transition-all duration-200">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-xl font-bold text-white">{{ $kelurahan->nama }}</h3>
                    <p class="text-white/60 text-sm">{{ $kelurahan->kode }}</p>
                </div>
                <div class="flex items-center gap-2"><span class="text-white/40 hover:text-white text-xs font-medium uppercase tracking-widest">{{ $kelurahan->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
            </div>
            <p class="text-white/60 text-sm mb-6">RT: <span class="text-white">{{ $kelurahan->rts_count }}</span> &nbsp;|&nbsp; Laporan: <span class="text-white">{{ $kelurahan->reports_count }}</span></p>
            <div class="flex gap-2">
                <a href="{{ route('kelurahans.edit', $kelurahan->kelurahan_id) }}" class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white/80 hover:text-white hover:bg-white/20 rounded-xl transition-colors border border-white/20"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 23l3-7m0 0l-3-7m3 7l-3 7"></path></svg>Edit</a>
                <form action="{{ route('kelurahans.destroy', $kelurahan->kelurahan_id) }}" method="POST" class="inline">@csrf @method('DELETE')<button onclick="return confirm('Yakin menghapus kelurahan ini? Data RT dan laporan terkait akan mencegah penghapusan.')" class="text-white/40 hover:text-red-400 transition-colors text-sm font-medium"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button></form>
            </div>
        </div>
        @endforeach
    </div>
    {{ $kelurahans->links() }}
    @endif
</div>
</div>
@endsection

@extends('layout.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="max-w-md mx-auto">
        <div class="bg-[#3d5c4c] rounded-2xl p-6 shadow-2xl border border-[#4a6a56]">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white mb-1">Edit Kelurahan</h2>
                <p class="text-emerald-200 text-sm">Silahkan lengkapi form berikut untuk memperbarui data kelurahan.</p>
            </div>
            @if ($errors->any())
            <div class="mb-4 p-4 rounded-lg bg-red-900/60 border border-red-400 text-red-100 text-sm"><ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <form action="{{ route('kelurahans.update', $kelurahan->kelurahan_id) }}" method="POST">@csrf @method('PUT')
                <div class="mb-4">
                    <label for="nama" class="block text-white font-medium text-sm mb-2">Nama Kelurahan</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $kelurahan->nama) }}" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all" required>
                </div>
                <div class="mb-4">
                    <label for="kode" class="block text-white font-medium text-sm mb-2">Kode</label>
                    <input type="text" name="kode" id="kode" value="{{ old('kode', $kelurahan->kode) }}" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all" required>
                </div>
                <div class="mb-4">
                    <label for="is_active" class="block text-white font-medium text-sm mb-2">Status Aktif</label>
                    <select name="is_active" id="is_active" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all" required>
                        <?php $isActive = old('is_active') === null ? $kelurahan->is_active : old('is_active'); ?>
                        <option value="1" {{ ($isActive == 1 || $isActive === true) ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ ($isActive == 0 || $isActive === false) ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="flex gap-3 pt-4 justify-center">
                    <a href="{{ route('kelurahans.index') }}" class="w-auto text-white bg-[#1a3326] px-6 py-4 rounded-lg font-semibold hover:bg-emerald-700 transition-all">Batal</a>
                    <button type="submit" class="w-auto bg-emerald-600 text-white px-6 py-4 rounded-lg font-semibold hover:bg-emerald-700 transition-all">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

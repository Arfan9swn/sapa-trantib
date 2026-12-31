@extends('layout.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-[#3d5c4c] rounded-2xl p-6 shadow-2xl border border-[#4a6a56]">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white mb-1">Kirim Laporan</h2>
                <p class="text-emerald-200 text-sm">Silahkan lengkapi form berikut untuk mengirim laporan.</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-4 rounded-lg bg-red-900/60 border border-red-400 text-red-100 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('warga.reports.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label for="title" class="block text-white font-medium text-sm mb-2">Judul laporan</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all" placeholder="Masukan judul laporan..." required>
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-white font-medium text-sm mb-2">Isi laporan</label>
                    <textarea name="description" id="description" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all" placeholder="Masukan isi laporan..." rows="4" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="reporter_location" class="block text-white font-medium text-sm mb-2">Lokasi</label>
                    <div class="flex items-center gap-2">
                        <input type="text" name="reporter_location" id="reporter_location" value="{{ old('reporter_location', session('reporter_location', '')) }}" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all" placeholder="Masukan lokasi laporan...">
                    </div>
                    <!-- Hidden fields for GPS coordinates -->
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', '') }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', '') }}">
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (!navigator.geolocation) {
                            return;
                        }

                        navigator.geolocation.getCurrentPosition(
                            function(position) {
                                var lat = position.coords.latitude;
                                var lng = position.coords.longitude;
                                var latDisplay = lat.toFixed(6);
                                var lngDisplay = lng.toFixed(6);

                                document.getElementById('latitude').value = latDisplay;
                                document.getElementById('longitude').value = lngDisplay;

                                var coordsDiv = document.createElement('div');
                                coordsDiv.style.cssText = 'background: #10b981; color: white; padding: 8px 12px; border-radius: 6px; margin-bottom: 12px; font-size: 0.875rem;';
                                coordsDiv.innerHTML = 'Koordinat GPS Terkapture: ' + latDisplay + ', ' + lngDisplay;

                                var locGroup = document.querySelector('div.flex.items-center.gap-2');
                                if (locGroup && locGroup.parentNode) {
                                    locGroup.parentNode.insertBefore(coordsDiv, locGroup);
                                }
                            },
                            function(error) {
                                // Biarkan input lokasi manual tetap bisa dipakai
                            },
                            {
                                enableHighAccuracy: true,
                                timeout: 10000,
                                maximumAge: 0
                            }
                        );
                    });
                </script>

                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="kelurahan_id" class="block text-white font-medium text-sm mb-2">Kelurahan</label>
                        <select name="kelurahan_id" id="kelurahan_id" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all" required onchange="filterRtByKelurahan()">
                            <option value="">Pilih Kelurahan...</option>
                            @foreach ($kelurahans as $kelurahan)
                                <option value="{{ $kelurahan->kelurahan_id }}" {{ old('kelurahan_id') == $kelurahan->kelurahan_id ? 'selected' : '' }}>
                                    {{ $kelurahan->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="reporter_rt" class="block text-white font-medium text-sm mb-2">RT</label>
                        <select name="reporter_rt" id="reporter_rt" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all" required>
                            <option value="">Pilih RT...</option>
                        </select>
                        <p class="text-white/60 text-xs mt-1">Pilih kelurahan terlebih dahulu untuk melihat RT-nya.</p>
                    </div>
                    <div>
                        <label for="category_id" class="block text-white font-medium text-sm mb-2">Kategori</label>
                        <select name="category_id" id="category_id" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all" required>
                            <option value="">Pilih Kategori...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->category_id }}" {{ old('category_id') == $category->category_id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="sub_category_id" class="block text-white font-medium text-sm mb-2">
                            Subkategori <span class="text-emerald-200/70 text-xs font-normal">(Opsional)</span>
                        </label>
                        <select name="sub_category_id" id="sub_category_id" class="w-full px-4 py-3 bg-[#1a3326] border border-[#4a6a56] rounded-lg text-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 transition-all">
                            <option value="">Pilih Subkategori...</option>
                            @foreach ($subCategories as $subCategory)
                                <option value="{{ $subCategory->sub_category_id }}" {{ old('sub_category_id') == $subCategory->sub_category_id ? 'selected' : '' }}>
                                    {{ $subCategory->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-white font-medium text-sm mb-2">Lampirkan foto</label>
                    <div class="w-full bg-[#1a3326] border-2 border-dashed border-[#4a6a56] rounded-lg px-6 py-4 text-center text-gray-400 hover:border-emerald-500 hover:text-white transition-all cursor-pointer group" id="imageDropZone">
                        <svg class="w-6 h-6 mx-auto mb-2 text-gray-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <div class="text-sm font-medium text-gray-400 group-hover:text-emerald-400 transition-colors">Klik untuk memilih foto...</div>
                    </div>
                    <input type="file" name="image" id="image" class="hidden" accept="image/*">
                </div>

                <button type="submit" class="w-full bg-emerald-600 text-white px-8 py-4 rounded-lg font-semibold hover:bg-emerald-700 transition-all flex items-center justify-center gap-2">
                    Kirim Laporan
                </button>
            </form>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('reports.index') }}" class="bg-[#a63d3d] text-white px-6 py-3 rounded-lg font-medium hover:bg-[#8f3333] transition-all">← Kembali ke daftar</a>
        </div>
    </div>
</div>

<!-- GPS Modal -->
<div id="gpsModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" onclick="closeGpsModal()"></div>
    <div class="fixed inset-0 z-10 flex items-center justify-center p-4">
        <div class="bg-[#2d4a3a] rounded-2xl border border-[#4a6a56] p-6 w-full max-w-sm shadow-xl text-center">
            <div class="w-12 h-12 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <h3 id="gpsModalTitle" class="text-white font-semibold text-lg mb-2">Lokasi GPS Terkapture</h3>
            <p id="gpsModalMessage" class="text-emerald-200 text-sm"></p>
            <button type="button" onclick="closeGpsModal()" class="mt-4 w-full py-2 rounded-xl bg-[#4a6a56] text-white text-sm font-medium hover:bg-[#4a6a56]/80 transition-colors">Tutup</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('category_id');
        const subCategorySelect = document.getElementById('sub_category_id');
        const imageInput = document.getElementById('image');
        const imageDropZone = document.getElementById('imageDropZone');

        function loadRtByKelurahan() {
            const kelurahanId = document.getElementById('kelurahan_id').value;
            const rtSelect = document.getElementById('reporter_rt');

            rtSelect.innerHTML = '<option value="">Memuat RT...</option>';
            rtSelect.disabled = true;

            if (!kelurahanId) {
                rtSelect.innerHTML = '<option value="">Pilih RT...</option>';
                rtSelect.disabled = false;
                return;
            }

            fetch('{{ route('api.rts') }}?kelurahan_id=' + kelurahanId)
                .then(response => response.json())
                .then(data => {
                    rtSelect.innerHTML = '<option value="">Pilih RT...</option>';
                    if (!Array.isArray(data) || data.length === 0) {
                        rtSelect.innerHTML = '<option value="">Tidak ada RT di kelurahan ini</option>';
                        rtSelect.disabled = false;
                        return;
                    }
                    data.forEach(function(rt) {
                        const option = document.createElement('option');
                        option.value = rt.rt_number;
                        option.textContent = rt.rt_number + ' - Kepala: ' + rt.head_name;
                        rtSelect.appendChild(option);
                    });
                    rtSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    rtSelect.innerHTML = '<option value="">Gagal memuat RT</option>';
                    rtSelect.disabled = false;
                });
        }

        categorySelect.addEventListener('change', function() {
            const categoryId = this.value;

            subCategorySelect.innerHTML = '<option value="">Memuat subkategori...</option>';
            subCategorySelect.disabled = true;

            if (!categoryId) {
                subCategorySelect.innerHTML = '<option value="">Pilih Subkategori...</option>';
                subCategorySelect.disabled = false;
                return;
            }

            fetch('{{ route('api.subcategories') }}?category_id=' + categoryId)
                .then(response => response.json())
                .then(data => {
                    if (!Array.isArray(data) || data.length === 0) {
                        subCategorySelect.innerHTML = '<option value="">Tidak ada subkategori (opsional)</option>';
                        subCategorySelect.disabled = false;
                        return;
                    }

                    subCategorySelect.innerHTML = '<option value="">Pilih Subkategori...</option>';
                    data.forEach(function(sub) {
                        const option = document.createElement('option');
                        option.value = sub.sub_category_id;
                        option.textContent = sub.name;
                        subCategorySelect.appendChild(option);
                    });
                    subCategorySelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    subCategorySelect.innerHTML = '<option value="">Pilih Subkategori (opsional)...</option>';
                    subCategorySelect.disabled = false;
                });
        });

        imageDropZone.addEventListener('click', function() {
            imageInput.click();
        });

        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imageDropZone.innerHTML = `
                        <img src="${e.target.result}" alt="Preview" class="max-w-full max-h-48 mx-auto mb-2 rounded-lg">
                        <div class="text-sm font-medium text-emerald-400">Foto terpilih: ${file.name}</div>
                        <button type="button" onclick="resetImage()" class="text-xs text-red-400 hover:text-red-300 mt-2">Ganti foto</button>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });

        window.resetImage = function() {
            imageInput.value = '';
            imageDropZone.innerHTML = `
                <svg class="w-6 h-6 mx-auto mb-2 text-gray-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <div class="text-sm font-medium text-gray-400 group-hover:text-emerald-400 transition-colors">Klik untuk memilih foto...</div>
            `;
        };
    });

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;

                document.getElementById('latitude').value = lat.toFixed(6);
                document.getElementById('longitude').value = lng.toFixed(6);

                openGpsModal(lat.toFixed(6), lng.toFixed(6));
            },
            function(error) {
                openGpsErrorModal(error.message);
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    }

    function openGpsModal(lat, lng) {
        document.getElementById('gpsModalTitle').textContent = 'Lokasi GPS Ditangkap';
        document.getElementById('gpsModalMessage').textContent = 'Koordinat: ' + lat + ', ' + lng;
        document.getElementById('gpsModal').classList.remove('hidden');
    }

    function openGpsErrorModal(message) {
        document.getElementById('gpsModalTitle').textContent = 'GPS Error';
        document.getElementById('gpsModalMessage').textContent = message;
        document.getElementById('gpsModalMessage').className = 'text-red-300 text-sm';
        document.getElementById('gpsModal').classList.remove('hidden');
    }

    function closeGpsModal() {
        document.getElementById('gpsModal').classList.add('hidden');
        document.getElementById('gpsModalMessage').className = 'text-emerald-200 text-sm';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeGpsModal();
        }
    });
</script>
@endpush
@endsection
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Warga | Sistem Pelaporan Masalah Warga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#152a20] text-gray-100 antialiased">

    <!-- =========================================
         1. NAVBAR
         ========================================= -->
    <header class="bg-[#1a3326]/80 backdrop-blur-md border-b border-[#2d4a3a] sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#4a6a56] flex items-center justify-center text-white font-bold text-lg">
                        L
                    </div>
                    <span class="text-xl font-serif italic font-bold text-white tracking-tight">Lapor<span class="text-[#8fd89b]">Warga</span></span>
                </div>
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                    <a href="{{ route('home') }}" class="text-[#8fd89b] hover:text-white transition-colors">Beranda</a>
                    <a href="#report" class="text-white/80 hover:text-white transition-colors">Laporkan Masalah</a>
                    <a href="#track" class="text-white/80 hover:text-white transition-colors">Pantau Laporan</a>
                    <a href="#about" class="text-white/80 hover:text-white transition-colors">Tentang</a>
                </nav>
                <div class="flex items-center gap-3">
                    <a href="{{ route('warga.login') }}" class="text-white/80 hover:text-white text-sm transition-colors">Masuk</a>
                    <a href="{{ route('warga.register') }}" class="bg-[#4a6a56] hover:bg-[#3d5c4c] text-white text-sm px-4 py-2 rounded-lg font-medium transition-colors">Daftar</a>
                    <button id="mobileMenuBtn" class="md:hidden text-white/80 hover:text-white" aria-label="Buka menu navigasi" aria-expanded="false">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobileMenu" class="hidden md:hidden bg-[#1a3326] border-t border-[#2d4a3a] p-4 space-y-2">
            <a href="{{ route('home') }}" class="block px-4 py-2 text-[#8fd89b] hover:text-white rounded-lg">Beranda</a>
            <a href="#report" class="block px-4 py-2 text-white/80 hover:text-white rounded-lg">Laporkan Masalah</a>
            <a href="#track" class="block px-4 py-2 text-white/80 hover:text-white rounded-lg">Pantau Laporan</a>
            <a href="#about" class="block px-4 py-2 text-white/80 hover:text-white rounded-lg">Tentang</a>
            <hr class="border-[#2d4a3a] my-2">
            <a href="{{ route('warga.login') }}" class="block px-4 py-2 text-white/80 hover:text-white rounded-lg">Masuk</a>
            <a href="{{ route('warga.register') }}" class="block px-4 py-2 bg-[#4a6a56] text-white text-center rounded-lg font-medium">Daftar</a>
        </div>
    </header>

    <main>
        <!-- =========================================
             2. HERO
             ========================================= -->
        <section class="relative bg-[#0d2418] overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1573164713878-307b2b47a12a?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid md:grid-cols-2 gap-10 items-center py-24 md:py-32">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#4a6a56]/20 border border-[#4a6a56]/40 text-[#8fd89b] text-xs font-semibold uppercase tracking-wider mb-6">
                            Masyarakat Peduli
                        </span>
                        <h1 class="text-4xl md:text-6xl font-serif font-bold text-white leading-tight mb-6">
                            Warga Melapor,<br>
                            Pemerintah Tindak Lanjuti.
                        </h1>
                        <p class="text-lg text-gray-300 mb-8 max-w-xl leading-relaxed">
                            Laporkan masalah warga di lingkungan Anda—lubang jalan, lampu jalan mati, sampah, atau kerugian air—dan pantau status penanganannya secara langsung.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="#report" class="inline-flex items-center justify-center gap-2 bg-[#4a6a56] hover:bg-[#3d5c4c] text-white font-medium px-6 py-3 rounded-xl shadow-lg shadow-[#4a6a56]/30 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                Laporkan Masalah
                            </a>
                            <a href="#track" class="inline-flex items-center justify-center gap-2 border border-[#4a6a56]/50 hover:border-[#4a6a56] hover:text-white text-[#8fd89b] font-medium px-6 py-3 rounded-xl transition-colors">
                                Pantau Laporan
                            </a>
                        </div>
                    </div>
                    <div class="bg-[#1a3326]/60 border border-[#2d4a3a] rounded-2xl p-6 backdrop-blur-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-lg bg-[#4a6a56]/20 flex items-center justify-center text-[#8fd89b]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Total Laporan Terkini</p>
                                <p class="text-3xl font-bold text-white">{{ number_format($totalIssues ?? 0) }} laporan</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Terselesaikan</p>
                                <p class="text-xl font-bold text-[#34d399]">{{ number_format($resolvedIssues ?? 0) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wider font-medium">Diproses</p>
                                <p class="text-xl font-bold text-[#60a5fa]">{{ number_format($activeIssues ?? 0) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================
             3. HOW IT WORKS
             ========================================= -->
        <section id="how-it-works" class="py-20 bg-[#152a20]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-white mb-4">Cara Kerja</h2>
                    <p class="text-gray-400">Laporan Anda diproses melalui langkah sederhana dan transparan.</p>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @php
                        $steps = [
                            ['icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4', 'title' => 'Laporkan Masalah', 'desc' => 'Isi formulir dengan judul, deskripsi, kategori, dan lokasi masalah yang Anda temukan.'],
                            ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'Verifikasi', 'desc' => 'Tim kami memverifikasi laporan dan menugaskan petugas lapangan untuk penanganan lebih lanjut.'],
                            ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Tindak Lanjuti', 'desc' => 'Masalah ditangani dan diperbaiki oleh petugas yang berwenang di lokasi lapangan.'],
                            ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Pantau Status', 'desc' => "Pantau perkembangan laporan Anda dari mulai diterima sampai selesai dengan baik."],
                        ];
                    @endphp
                    @foreach($steps as $index => $step)
                        <div class="bg-[#1a3326]/60 border border-[#2d4a3a] rounded-2xl p-6 text-center hover:border-[#4a6a56]/50 transition-colors group">
                            <div class="w-12 h-12 rounded-lg bg-[#4a6a56]/20 flex items-center justify-center mx-auto mb-4 text-[#8fd89b] group-hover:bg-[#4a6a56] group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"></path></svg>
                            </div>
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#2d4a3a] text-xs font-bold text-white mb-3">{{ $index + 1 }}</span>
                            <h3 class="text-lg font-bold text-white mb-2">{{ $step['title'] }}</h3>
                            <p class="text-sm text-gray-400 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- =========================================
             4. LIVE STATISTICS (DB-backed)
             ========================================= -->
        <section id="stats" class="py-20 bg-[#0d2418]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-white mb-4">Statistik Terkini</h2>
                    <p class="text-gray-400">Semua data di bawah ini dihitung langsung dari basis data, tanpa data uji.</p>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-6">
                    <div class="bg-[#1a3326]/60 border border-[#2d4a3a] rounded-2xl p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-2">Total Laporan</p>
                        <p class="text-3xl font-bold text-white">{{ number_format($totalIssues ?? 0) }}</p>
                        @if($totalIssues == 0)
                            <p class="text-xs text-gray-500 mt-1">Belum ada laporan</p>
                        @endif
                    </div>
                    <div class="bg-[#1a3326]/60 border border-[#2d4a3a] rounded-2xl p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-2">Terselesaikan</p>
                        <p class="text-3xl font-bold text-[#34d399]">{{ number_format($resolvedIssues ?? 0) }}</p>
                    </div>
                    <div class="bg-[#1a3326]/60 border border-[#2d4a3a] rounded-2xl p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-2">Diproses / Terbuka</p>
                        <p class="text-3xl font-bold text-[#60a5fa]">{{ number_format($activeIssues ?? 0) }}</p>
                    </div>
                    <div class="bg-[#1a3326]/60 border border-[#2d4a3a] rounded-2xl p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-2">Warga Terdaftar</p>
                        <p class="text-3xl font-bold text-white">{{ number_format($registeredCitizens ?? 0) }}</p>
                    </div>
                    <div class="bg-[#1a3326]/60 border border-[#2d4a3a] rounded-2xl p-6 text-center">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-2">Tingkat Penyelesaian</p>
                        <p class="text-3xl font-bold text-white">{{ $resolutionRate ?? 0 }}%</p>
                        @if($totalIssues == 0)
                            <p class="text-xs text-gray-500 mt-1">Belum ada data</p>
                        @endif
                    </div>
                </div>
                <div class="mt-12 bg-[#1a3326]/40 border border-[#2d4a3a]/50 rounded-2xl p-8">
                    <div class="flex flex-col md:flex-row md:items-center gap-6">
                        <div class="flex flex-col md:items-start">
                            <p class="text-sm text-gray-400 uppercase tracking-wider font-semibold">Rata-rata Waktu Penyelesaian</p>
                            <p class="text-2xl font-bold text-white mt-1">
                                @if($avgResolutionMinutes !== null)
                                    {{ $avgResolutionMinutes }} menit
                                @else
                                    Belum ada data
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Dihitung dari laporan yang telah ditandai terselesaikan.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================
             5. RECENT REPORTS (DB-backed)
             ========================================= -->
        <section id="recent" class="py-20 bg-[#152a20]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
                    <div>
                        <h2 class="text-3xl md:text-4xl font-serif font-bold text-white">Laporan Terkini</h2>
                        <p class="text-gray-400 text-sm mt-1">Laporan terbaru yang telah masuk ke sistem.</p>
                    </div>
                    <a href="#report" class="text-sm text-[#8fd89b] hover:text-white underline underline-offset-4 font-medium">Lihat semua laporan</a>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($recentReports ?? collect() as $report)
                        <article class="bg-[#1a3326]/60 border border-[#2d4a3a] rounded-2xl p-5 hover:border-[#4a6a56]/50 transition-colors">
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-xs font-bold tracking-wide uppercase
                                    @php
                                        $_s = strtolower($report->status ?? 'open');
                                    @endphp
                                    {{ $_s === 'resolved' ? 'text-[#34d399] border-[#34d399]/20 bg-[#34d399]/10' : ($_s === 'in_progress' ? 'text-[#60a5fa] border-[#60a5fa]/20 bg-[#60a5fa]/10' : ($_s === 'rejected' ? 'text-[#f87171] border-[#f87171]/20 bg-[#f87171]/10' : 'text-[#fbbf24] border-[#fbbf24]/20 bg-[#fbbf24]/10')) }}
                                    border px-2 py-1 rounded
                                ">
                                    {{ ucfirst(str_replace('_', ' ', $report->status ?? 'open')) }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $report->created_at?->format('d M Y') }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-white mb-1">{{ $report->title }}</h3>
                            <p class="text-sm text-gray-400 mb-3 line-clamp-2">{{ $report->description }}</p>
                            <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-2.828-2.828a1.998 1.998 0 010-2.828l4.244-4.244a4 4 0 011.172 0l2.829 2.829a4 4 0 010 5.657z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $report->location ?? 'Lokasi tidak dicantumkan' }}
                            </div>
                            <div class="flex items-center justify-between border-t border-[#2d4a3a]/40 pt-3">
                                <span class="text-xs text-gray-500 capitalize">{{ $report->category ?? 'Umum' }}</span>
                                <a href="#" class="text-xs text-[#8fd89b] hover:text-white font-medium">Detail</a>
                            </div>
                        </article>
                    @empty
                        <div class="lg:col-span-3 flex flex-col items-center justify-center py-16 text-center">
                            <div class="w-16 h-16 rounded-full bg-[#2d4a3a]/30 flex items-center justify-center text-gray-500 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5
                            </div>
                            <p class="text-lg text-white font-medium">Belum ada laporan</p>
                            <p class="text-sm text-gray-400 mt-1">Jadilah yang pertama melaporkan masalah di wilayah Anda.</p>
                            <a href="#report" class="mt-4 inline-block text-[#8fd89b] hover:text-white font-medium underline underline-offset-4">Buat Laporan Pertama</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- =========================================
             6. CATEGORIES OVERVIEW (DB-backed)
             ========================================= -->
        <section id="categories" class="py-20 bg-[#0d2418]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-white mb-4">Kategori Laporan</h2>
                    <p class="text-gray-400">Distribusi laporan berdasarkan kategori, dihitung dari basis data nyata.</p>
                </div>
                <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse($categories ?? collect() as $cat)
                        @php
                            $_count = (int) ($cat->count ?? 0);
                            $_pct = $totalIssues > 0 ? round(($_count / $totalIssues) * 100) : 0;
                        @endphp
                        <div class="bg-[#1a3326]/60 border border-[#2d4a3a] rounded-2xl p-6 hover:border-[#4a6a56]/50 transition-colors">
                            <div class="flex justify-between items-start mb-4">
                                <span class="text-sm font-bold text-white capitalize">{{ $cat->category ?? 'Lainnya' }}</span>
                                <span class="text-xs font-bold text-[#8fd89b] bg-[#8fd89b]/10 px-2 py-0.5 rounded">{{ $_count }}</span>
                            </div>
                            <div class="w-full bg-[#2d4a3a]/40 h-2 rounded-full overflow-hidden mb-3">
                                <div class="bg-[#4a6a56] h-full rounded-full" style="width: {{ max($_pct, 1) }}%"></div>
                            </div>
                            <p class="text-xs text-gray-400">{{ $_pct }}% dari total laporan</p>
                        </div>
                    @empty
                        <div class="lg:col-span-4 flex flex-col items-center justify-center py-16 text-center">
                            <div class="w-16 h-16 rounded-full bg-[#2d4a3a]/30 flex items-center justify-center text-gray-500 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 00-2-2m0 0V5a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2m-2 4l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            </div>
                            <p class="text-lg text-white font-medium">Belum ada kategori</p>
                            <p class="text-sm text-gray-400 mt-1">Kategori akan muncul setelah ada laporan yang masuk.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- =========================================
             7. CALL TO ACTION
             ========================================= -->
        <section id="cta" class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-[#4a6a56] rounded-2xl p-8 md:p-12 text-center shadow-xl shadow-[#4a6a56]/25">
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-white mb-4">Lapor Masalah di Wilayah Anda</h2>
                    <p class="text-gray-200 text-lg mb-8 max-w-2xl mx-auto leading-relaxed">
                        Masukan Anda membantu memperbaiki lingkungan. Buat laporan sekarang dan pantau progresnya hingga selesai.
                    </p>
                    <a href="#report" class="bg-white text-[#0d2418] font-bold px-8 py-3 rounded-xl hover:bg-gray-100 transition-colors inline-block">Buat Laporan Sekarang</a>
                </div>
            </div>
        </section>

        <!-- =========================================
             8. FOOTER
             ========================================= -->
        <footer class="bg-[#0d2418] border-t border-[#2d4a3a] py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-8 mb-10">
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-7 h-7 rounded bg-[#4a6a56] flex items-center justify-center text-white font-bold">
                                L
                            </div>
                            <span class="text-lg font-serif italic font-bold text-white">Lapor<span class="text-[#8fd89b]">Warga</span></span>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed max-w-xs">
                            Platform pelaporan masalah warga yang transparan dan terukur. Bantu pemerintah setempat menangani keluhan masyarakat dengan cepat.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-4">Produk</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#report" class="hover:text-white transition-colors">Laporkan Masalah</a></li>
                            <li><a href="#track" class="hover:text-white transition-colors">Pantau Laporan</a></li>
                            <li><a href="#categories" class="hover:text-white transition-colors">Kategori</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-4">Bantuan</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#about" class="hover:text-white transition-colors">Tentang Kami</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Pusat Bantuan</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Kontak</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-[#2d4a3a]/50 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-xs text-gray-500">&copy; {{ date('Y') }} Lapor Warga. Hak cipta dilindungi.</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-8 h-8 rounded-lg bg-[#1a3326] flex items-center justify-center text-gray-400 hover:text-white hover:bg-[#2d4a3a] transition-colors" aria-label="Twitter">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-[#1a3326] flex items-center justify-center text-gray-400 hover:text-white hover:bg-[#2d4a3a] transition-colors" aria-label="Instagram">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    </main>
    <script>
        const btn = document.getElementById("mobileMenuBtn");
        const panel = document.getElementById("mobileMenu");
        btn.addEventListener("click", () => {
            const open = btn.getAttribute("aria-expanded") === "true";
            btn.setAttribute("aria-expanded", String(!open));
            panel.classList.toggle("hidden");
        });
    </script>
</body>
</html>

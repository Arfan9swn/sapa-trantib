@extends('layout.app')

@section('content')

    @php
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    @endphp

    <div class="max-w-7xl mx-auto space-y-6">

        <!-- Page Header + Month Selector -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-serif italic text-white tracking-tight mb-1">Statistika Insiden</h2>
                <p class="text-sm text-[#8fd89b]/80">
                    Ringkasan insiden per RT dan per hari dalam bulan yang dipilih.
                </p>
            </div>
                        <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('statistics') }}" class="flex items-center gap-2 flex-wrap">
                    @csrf
                    <span class="text-sm text-[#8fd89b]/70 whitespace-nowrap">Bulan:</span>
                    <select name="month" id="monthSelect" class="px-3 py-2 rounded-xl bg-[#3d5c4c] border border-[#4a6a56] text-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">
                        @if ($availableMonths->isEmpty())
                            <option value="" disabled>Belum ada data</option>
                        @else
                            @foreach ($availableMonths as $month)
                                @php
                                    $parts = explode('-', $month);
                                    $monthLabel = $monthNames[(int) $parts[1]] . ' ' . $parts[0];
                                @endphp
                                <option value="{{ $month }}" {{ $month === $selectedMonth ? 'selected' : '' }}>
                                    {{ $monthLabel }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <span class="text-sm text-[#8fd89b]/70 whitespace-nowrap">Kelurahan:</span>
                    <select name="kelurahan_id" id="kelurahanSelect" class="px-3 py-2 rounded-xl bg-[#3d5c4c] border border-[#4a6a56] text-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">
                        <option value="" {{ !$selectedKelurahan ? 'selected' : '' }}>Semua Kelurahan</option>
                        @foreach ($kelurahans as $kelurahan)
                            <option value="{{ $kelurahan->kelurahan_id }}" {{ $selectedKelurahan == $kelurahan->kelurahan_id ? 'selected' : '' }}>
                                {{ $kelurahan->nama }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-500 transition-colors whitespace-nowrap">Tampilkan</button>
                    @if (request()->filled('month') || request()->filled('kelurahan_id'))
                        <a href="{{ route('statistics') }}" class="px-4 py-2 rounded-xl bg-[#a63d3d] text-white text-sm font-semibold hover:bg-[#8f3333] transition-colors whitespace-nowrap">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        @if ($availableMonths->isEmpty())
            <div class="bg-[#3d5c4c] rounded-2xl p-12 text-center border border-[#4a6a56]">
                <p class="text-white/50 text-lg">Belum ada laporan dengan tanggal kajian.</p>
            </div>
        @else

            <!-- Statistics Cards Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Pie Chart — Insiden per RT -->
                <div class="bg-[#2d4a3a] border border-[#4a6a56] rounded-2xl p-5 shadow-xl">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-[#3d5c4c] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10a2 2 0 100-4 2 2 0 000 4z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 18h1a2 2 0 002-2 2 2 0 012-2v-6a2 2 0 012-2 2 2 0 012 2v6a2 2 0 01-2 2h-1"></path>
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-white">Insiden per RT</h3>
                        <p class="text-xs text-[#8fd89b]/70 ml-auto">RT dengan jumlah insiden terbanyak</p>
                    </div>

                    <div class="h-64 w-full flex items-center justify-center">
                        <canvas id="rtPieChart"></canvas>
                    </div>

                    <div class="mt-4 text-xs text-[#8fd89b]/60">
                        <span class="font-medium">{{ $rtTotal }} total insiden</span> di bulan
                        <span class="font-medium text-white">
                            @php
                                $parts = explode('-', $selectedMonth ?? '0000-00');
                                echo ($monthNames[(int) $parts[1]] ?? '-') . ' ' . $parts[0];
                            @endphp
                        </span>
                    </div>
                </div>

                <!-- Line Chart — Insiden per Hari -->
                <div class="bg-[#2d4a3a] border border-[#4a6a56] rounded-2xl p-5 shadow-xl">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-[#3d5c4c] flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-white">Insiden per Hari</h3>
                        <p class="text-xs text-[#8fd89b]/70 ml-auto">Jumlah laporan yang dikirim setiap hari</p>
                    </div>

                    <div class="h-64 w-full">
                        <canvas id="incidentLineChart"></canvas>
                    </div>

                    <div class="mt-4 flex items-center justify-between text-xs text-[#8fd89b]/60">
                        <span>Garis = total laporan pada tanggal tersebut</span>
                        <span class="font-medium">
                            @if (count($dates) > 0)
                                Periode: {{ $dates[0] }} s.d. {{ $dates[array_key_last($dates)]}}
                            @else
                                Periode: —
                            @endif
                        </span>
                    </div>
                </div>

            </div>
        @endif

    </div>

@endsection
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const palette = [
            '#3b82f6', '#22d3ee', '#ef4444', '#f59e0b',
            '#a855f7', '#10b981', '#fb923c', '#8b5cf6', '#ec4899', '#14b8a6'
        ];

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: { color: '#c9e3cb', font: { size: 11 }, padding: 16 }
                },
                title: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(21, 42, 32, 0.9)',
                    titleColor: '#fff',
                    bodyColor: '#c9e3cb',
                    borderColor: '#4a6a56',
                    borderWidth: 1,
                    padding: 10,
                },
            },
            animation: { duration: 1200, easing: 'easeOutQuart' },
        };

        // =====================================================================
        // PIE CHART — Insiden per RT
        // =====================================================================
        const pieCtx = document.getElementById('rtPieChart');
        if (pieCtx) {
            const rtLabels = @json($rtLabels);
            const rtData = @json($rtData);

            new Chart(pieCtx.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: rtLabels,
                    datasets: [{
                        data: rtData,
                        backgroundColor: rtLabels.map((_, i) => palette[i % palette.length]),
                        borderColor: '#152a20',
                        borderWidth: 2,
                        hoverOffset: 24,
                    }]
                },
                options: Object.assign({}, commonOptions, {
                    plugins: Object.assign({}, commonOptions.plugins, {
                        tooltip: {
                            callbacks: {
                                label: function (ctx) {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const value = ctx.parsed;
                                    const pct = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return ctx.label + ': ' + value + ' (' + pct + '%)';
                                }
                            }
                        }
                    })
                })
            });
        }

        // =====================================================================
        // LINE CHART — Insiden per Hari (bulan terpilih)
        // =====================================================================
        const lineCtx = document.getElementById('incidentLineChart');
        if (lineCtx) {
            const dates = @json($dates);
            const lineData = @json($lineData);

            const displayDates = dates.map(function (d) {
                const parts = d.split('-');
                return parts[2] + '.' + parts[1];
            });

            new Chart(lineCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: displayDates,
                    datasets: [{
                        label: 'Laporan per Hari',
                        data: lineData,
                        borderColor: '#8fd89b',
                        backgroundColor: 'rgba(143, 216, 155, 0.15)',
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#8fd89b',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        fill: true,
                        tension: 0.35,
                    }]
                },
                options: Object.assign({}, commonOptions, {
                    scales: {
                        x: {
                            grid: { color: 'rgba(74, 106, 86, 0.3)' },
                            ticks: { color: '#a6d189', font: { size: 10 }, maxRotation: 0 },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(74, 106, 86, 0.3)' },
                            ticks: { color: '#a6d189', stepSize: 1, font: { size: 10 } },
                            title: {
                                display: true,
                                text: 'Jumlah laporan',
                                color: '#a6d189',
                                font: { size: 12, weight: '600' }
                            }
                        }
                    },
                })
            });
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const palette = [
            '#3b82f6', '#22d3ee', '#ef4444', '#f59e0b',
            '#a855f7', '#10b981', '#fb923c', '#8b5cf6', '#ec4899', '#14b8a6'
        ];

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: { color: '#c9e3cb', font: { size: 11 }, padding: 16 }
                },
                title: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(21, 42, 32, 0.9)',
                    titleColor: '#fff',
                    bodyColor: '#c9e3cb',
                    borderColor: '#4a6a56',
                    borderWidth: 1,
                    padding: 10,
                },
            },
            animation: { duration: 1200, easing: 'easeOutQuart' },
        };

        // =====================================================================
        // PIE CHART — Insiden per RT
        // =====================================================================
        const pieCtx = document.getElementById('rtPieChart');
        if (pieCtx) {
            const rtLabels = @json($rtLabels);
            const rtData = @json($rtData);

            new Chart(pieCtx.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: rtLabels,
                    datasets: [{
                        data: rtData,
                        backgroundColor: rtLabels.map((_, i) => palette[i % palette.length]),
                        borderColor: '#152a20',
                        borderWidth: 2,
                        hoverOffset: 24,
                    }]
                },
                options: Object.assign({}, commonOptions, {
                    plugins: Object.assign({}, commonOptions.plugins, {
                        tooltip: {
                            callbacks: {
                                label: function (ctx) {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const value = ctx.parsed;
                                    const pct = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return ctx.label + ': ' + value + ' (' + pct + '%)';
                                }
                            }
                        }
                    })
                })
            });
        }

        // =====================================================================
        // LINE CHART — Insiden per Hari (bulan terpilih)
        // =====================================================================
        const lineCtx = document.getElementById('incidentLineChart');
        if (lineCtx) {
            const dates = @json($dates);
            const lineData = @json($lineData);

            const displayDates = dates.map(function (d) {
                const parts = d.split('-');
                return parts[2] + '.' + parts[1];
            });

            new Chart(lineCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: displayDates,
                    datasets: [{
                        label: 'Laporan per Hari',
                        data: lineData,
                        borderColor: '#8fd89b',
                        backgroundColor: 'rgba(143, 216, 155, 0.15)',
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#8fd89b',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        fill: true,
                        tension: 0.35,
                    }]
                },
                options: Object.assign({}, commonOptions, {
                    scales: {
                        x: {
                            grid: { color: 'rgba(74, 106, 86, 0.3)' },
                            ticks: { color: '#a6d189', font: { size: 10 }, maxRotation: 0 },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(74, 106, 86, 0.3)' },
                            ticks: { color: '#a6d189', stepSize: 1, font: { size: 10 } },
                            title: {
                                display: true,
                                text: 'Jumlah laporan',
                                color: '#a6d189',
                                font: { size: 12, weight: '600' }
                            }
                        }
                    },
                })
            });
        }
    });
</script>

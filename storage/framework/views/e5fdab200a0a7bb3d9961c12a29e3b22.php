<?php $__env->startSection('content'); ?>

    <?php
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    ?>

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
                <span class="text-sm text-[#8fd89b]/70 whitespace-nowrap">Pilih bulan:</span>
                <form method="GET" action="<?php echo e(route('statistics')); ?>" class="flex items-center gap-2">
                    <?php echo csrf_field(); ?>
                    <select name="month" id="monthSelect" class="px-3 py-2 rounded-xl bg-[#3d5c4c] border border-[#4a6a56] text-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors">
                        <?php if($availableMonths->isEmpty()): ?>
                            <option value="" disabled>Belum ada data</option>
                        <?php else: ?>
                            <?php $__currentLoopData = $availableMonths; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $parts = explode('-', $month);
                                    $monthLabel = $monthNames[(int) $parts[1]] . ' ' . $parts[0];
                                ?>
                                <option value="<?php echo e($month); ?>" <?php echo e($month === $selectedMonth ? 'selected' : ''); ?>>
                                    <?php echo e($monthLabel); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </select>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-500 transition-colors">
                        Tampilkan
                    </button>
                </form>
            </div>
        </div>

        <?php if($availableMonths->isEmpty()): ?>
            <div class="bg-[#3d5c4c] rounded-2xl p-12 text-center border border-[#4a6a56]">
                <p class="text-white/50 text-lg">Belum ada laporan dengan tanggal kajian.</p>
            </div>
        <?php else: ?>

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
                        <span class="font-medium"><?php echo e($rtTotal); ?> total insiden</span> di bulan
                        <span class="font-medium text-white">
                            <?php
                                $parts = explode('-', $selectedMonth ?? '0000-00');
                                echo ($monthNames[(int) $parts[1]] ?? '-') . ' ' . $parts[0];
                            ?>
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
                            <?php if(count($dates) > 0): ?>
                                Periode: <?php echo e($dates[0]); ?> s.d. <?php echo e($dates[array_key_last($dates)]); ?>

                            <?php else: ?>
                                Periode: —
                            <?php endif; ?>
                        </span>
                    </div>
                </div>

            </div>
        <?php endif; ?>

    </div>

<?php $__env->stopSection(); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dates = <?php echo json_encode($dates, 15, 512) ?>;
        const lineData = <?php echo json_encode($lineData, 15, 512) ?>;
        const columnDatasets = <?php echo json_encode($columnDatasets, 15, 512) ?>;
        const palette = <?php echo json_encode($palette, 15, 512) ?>;

        // Format tanggal untuk sum X: dd.mm.yyyy (seperti desain)
        const displayDates = dates.map(function (d) {
            const parts = d.split('-');
            return parts[2] + '.' + parts[1] + '.' + parts[0];
        });

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                title: { display: false },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(21, 42, 32, 0.9)',
                    titleColor: '#fff',
                    bodyColor: '#c9e3cb',
                    borderColor: '#4a6a56',
                    borderWidth: 1,
                    padding: 10,
                },
            },
            animation: {
                duration: 1200,
                easing: 'easeOutQuart',
            },
        };

        // =====================================================================
        // LINE CHART — RT (laporan per hari)
        // =====================================================================
        const rtCtx = document.getElementById('rtLineChart');
        if (rtCtx) {
            new Chart(rtCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: displayDates,
                    datasets: [{
                        label: 'Laporan per Hari',
                        data: lineData,
                        borderColor: '#8fd89b',
                        backgroundColor: 'rgba(143, 216, 155, 0.15)',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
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
                            ticks: { color: '#a6d189', font: { size: 11 } },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(74, 106, 86, 0.3)' },
                            ticks: { color: '#a6d189', stepSize: 1, font: { size: 11 } },
                        }
                    },
                })
            });
        }

        // =====================================================================
        // STACKED COLUMN CHART — Kasus (per kategori, tumpang tindih per hari)
        // =====================================================================
        const kasusCtx = document.getElementById('kasusColumnChart');
        if (kasusCtx) {
            const datasets = columnDatasets.map(function (ds, i) {
                return {
                    label: ds.label,
                    data: ds.data,
                    backgroundColor: ds.backgroundColor || palette[i % palette.length],
                    borderWidth: 0,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8,
                };
            });

            new Chart(kasusCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: displayDates,
                    datasets: datasets,
                },
                options: Object.assign({}, commonOptions, {
                    scales: {
                        x: {
                            stacked: true,
                            grid: { color: 'rgba(74, 106, 86, 0.3)' },
                            ticks: { color: '#a6d189', font: { size: 11 } },
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            grid: { color: 'rgba(74, 106, 86, 0.3)' },
                            ticks: { color: '#a6d189', stepSize: 1, font: { size: 11 } },
                            title: {
                                display: true,
                                text: 'Jumlah laporan',
                                color: '#a6d189',
                                font: { size: 12, weight: '600' },
                            }
                        }
                    },
                })
            });
        }
    });
</script>
<?php $__env->stopSection(); ?>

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
            const rtLabels = <?php echo json_encode($rtLabels, 15, 512) ?>;
            const rtData = <?php echo json_encode($rtData, 15, 512) ?>;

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
            const dates = <?php echo json_encode($dates, 15, 512) ?>;
            const lineData = <?php echo json_encode($lineData, 15, 512) ?>;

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

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rplsm\Downloads\sapa-trantib\resources\views\statistics\statistics.blade.php ENDPATH**/ ?>
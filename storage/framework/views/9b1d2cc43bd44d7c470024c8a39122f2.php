<?php $__env->startSection('title', 'Peta Insiden - SapaTrantib'); ?>

<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #peta-map { height: 600px; width: 100%; border-radius: 1rem; border: 1px solid #4a6a56; }
</style>

<div class="min-h-screen w-full relative overflow-hidden flex">
    <!-- Main Content -->
    <div class="flex-1 p-8 md:p-16 bg-[#1a3326] min-h-screen">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-1">Peta Insiden</h1>
                    <p class="text-white/80 text-sm">
                        Sebaran laporan masyarakat berdasarkan lokasi GPS.
                    </p>
                </div>
                <span class="bg-[#3d5c4c] text-white px-3 py-1 rounded-full text-xs font-medium mt-4 md:mt-0">
                    <?php echo e($reports->count()); ?> laporan berbentuk peta
                </span>
            </div>

            <?php if(session('success')): ?>
                <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-xl text-emerald-200 text-sm">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($reports->isEmpty()): ?>
                <div class="bg-[#3d5c4c] rounded-2xl p-12 text-center border border-[#4a6a56]">
                    <p class="text-white/50 text-lg">Belum ada laporan dengan koordinat GPS.</p>
                    <a href="<?php echo e(route('reports.index')); ?>" class="mt-4 inline-block px-6 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-lg text-white text-sm font-medium transition-colors">
                        Kembali ke daftar laporan
                    </a>
                </div>
            <?php else: ?>
                <!-- Map -->
                <div id="peta-map"></div>

                <div class="mt-6 space-y-2">
                    <p class="text-white/60 text-sm">
                        Klik marker pada peta untuk melihat detail laporan.
                    </p>
                </div>
            <?php endif; ?>

            <div class="mt-6 flex justify-end">
                <a href="<?php echo e(route('reports.index')); ?>" class="bg-[#a63d3d] text-white px-6 py-3 rounded-lg font-medium hover:bg-[#8f3333] transition-all">← Kembali ke daftar</a>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var map = L.map('peta-map').setView([-6.2, 106.8], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        var markers = [];
        var reports = <?php echo json_encode($reports, 15, 512) ?>;

        reports.forEach(function (report) {
            if (!report.latitude || !report.longitude) return;

            var marker = L.marker([parseFloat(report.latitude), parseFloat(report.longitude)]).addTo(map);

            var statusColor = report.status === 'resolved' ? '#10b981' :
                              report.status === 'rejected' ? '#ef4444' : '#f59e0b';

            var popupContent =
                '<div style="min-width: 200px; font-family: inherit;">' +
                '<h4 style="margin: 0 0 6px 0; font-size: 1rem; color: #1a3326;">' + (report.title || '-') + '</h4>' +
                '<p style="margin: 0 0 4px 0; color: #475569; font-size: 0.875rem;">' + (report.description || '-') + '</p>' +
                '<span style="display: inline-block; padding: 2px 8px; border-radius: 12px; background: ' + statusColor + '; color: #fff; font-size: 0.75rem; font-weight: 600;">' + (report.status || '-') + '</span>' +
                (report.category ? '<br><strong>Kategori:</strong> ' + report.category.name : '') +
                (report.sub_category ? '<br><strong>Subkategori:</strong> ' + report.sub_category.name : '') +
                '</div>';

            marker.bindPopup(popupContent);
            markers.push(marker);
        });

        if (markers.length > 0) {
            var group = L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.15));
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rplsm\Downloads\sapa-trantib\resources\views\reports\peta-insiden.blade.php ENDPATH**/ ?>
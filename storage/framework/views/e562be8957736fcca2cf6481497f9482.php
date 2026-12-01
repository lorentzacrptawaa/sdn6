

<?php $__env->startSection('title', 'Dashboard Admin SD Negeri 6 Tondano'); ?>

<?php $__env->startSection('content'); ?>

<?php
    // Normalisasi data hasil SAW (aman dipakai baik Collection maupun array)
    $hasilLabelsArr = isset($labelHasilSaw)
        ? (is_array($labelHasilSaw) ? array_values($labelHasilSaw) : $labelHasilSaw->values()->all())
        : [];
    $hasilDataArr = isset($dataHasilSaw)
        ? (is_array($dataHasilSaw) ? array_values($dataHasilSaw) : $dataHasilSaw->values()->all())
        : [];
    $hasilTotal = array_sum($hasilDataArr);

    // Palet warna nuansa maroon, otomatis menyesuaikan jumlah status apa pun
    $hasilPalette = ['#9c3b3b', '#e8c6c6', '#c98686', '#7a2e2e', '#d9a3a3'];
    $hasilColorsArr = [];
    foreach ($hasilLabelsArr as $i => $lbl) {
        $hasilColorsArr[] = $hasilPalette[$i % count($hasilPalette)];
    }
?>

<style>
    .dashboard-wrapper {
        text-align: center;
        padding: 10px;
        font-family: 'Poppins', 'Segoe UI', sans-serif;
    }

    .dashboard-title {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 5px;
        color: var(--text-dark, #2b1e1e);
    }

    .dashboard-subtitle {
        font-size: 15px;
        color: var(--text-muted, #8a7a7a);
        margin-bottom: 30px;
    }

    /* ===== DATE/TIME BADGE ===== */
    .datetime-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border: 1px solid var(--border, #f0e0dc);
        border-radius: 30px;
        padding: 10px 22px;
        margin-bottom: 30px;
        box-shadow: 0 4px 14px rgba(43, 30, 30, 0.05);
        font-size: 13px;
        color: var(--text-dark, #2b1e1e);
    }

    .datetime-badge i {
        color: var(--primary, #9c3b3b);
        font-size: 15px;
    }

    .datetime-badge .date-text {
        font-weight: 600;
    }

    .datetime-badge .divider-dot {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: var(--border, #f0e0dc);
    }

    .datetime-badge .time-text {
        font-weight: 700;
        color: var(--primary, #9c3b3b);
        min-width: 62px;
        text-align: left;
    }

    /* ===== NOTIFIKASI PENDAFTAR BARU ===== */
    .notif-card {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #fff;
        border: 1px solid #f3d9d9;
        border-left: 4px solid #9c3b3b;
        border-radius: 14px;
        padding: 16px 22px;
        margin: 0 auto 30px;
        max-width: 620px;
        box-shadow: 0 4px 14px rgba(156, 59, 59, 0.08);
        text-align: left;
    }

    .notif-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: rgba(156, 59, 59, 0.1);
        color: #9c3b3b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .notif-text {
        flex: 1;
    }

    .notif-text strong {
        display: block;
        font-size: 14.5px;
        color: #2b1e1e;
        margin-bottom: 2px;
    }

    .notif-text p {
        margin: 0;
        font-size: 13px;
        color: var(--text-muted, #8a7a7a);
    }

    .notif-btn {
        flex-shrink: 0;
        background: #9c3b3b;
        color: #fff;
        font-size: 13.5px;
        font-weight: 600;
        padding: 9px 18px;
        border-radius: 10px;
        text-decoration: none;
        white-space: nowrap;
        transition: 0.2s ease;
    }

    .notif-btn:hover {
        background: #7a2e2e;
        color: #fff;
        transform: translateY(-2px);
    }

    /* ===== STATS ROW ===== */
    .stats-row {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 25px;
        margin-bottom: 35px;
        text-align: left;
    }

    .stat-card {
        background: #fff;
        border: 1px solid var(--border, #f0e0dc);
        border-radius: 14px;
        padding: 22px 26px;
        box-shadow: 0 4px 14px rgba(43, 30, 30, 0.05);
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 220px;
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
        color: #fff;
    }

    .stat-icon.icon-total { background: #9c3b3b; }
    .stat-icon.icon-laki { background: #a6c8f0; }
    .stat-icon.icon-perempuan { background: #f4a6a6; }
    .stat-icon.icon-guru { background:  #be5e5e; }

    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark, #2b1e1e);
        line-height: 1.2;
    }

    .stat-label {
        font-size: 13px;
        color: var(--text-muted, #8a7a7a);
    }

    /* ===== CHART GRID (modern, rapi, sejajar) ===== */
    .chart-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        margin-bottom: 40px;
        align-items: stretch;
    }

    @media (max-width: 1100px) {
        .chart-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .chart-grid {
            grid-template-columns: 1fr;
        }
    }

    .chart-card {
        background: #fff;
        border: 1px solid var(--border, #f0e0dc);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 14px rgba(43, 30, 30, 0.05);
        text-align: left;
        display: flex;
        flex-direction: column;
        min-height: 380px;
        transition: box-shadow .2s ease, transform .2s ease;
    }

    .chart-card:hover {
        box-shadow: 0 8px 22px rgba(43, 30, 30, 0.09);
        transform: translateY(-2px);
    }

    .chart-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 18px;
    }

    .chart-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chart-icon-badge {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        color: #fff;
        flex-shrink: 0;
    }

    .chart-icon-badge.badge-gender { background: #a6c8f0; }
    .chart-icon-badge.badge-kelas { background: #9c3b3b; }
    .chart-icon-badge.badge-hasil { background: #7a2e2e; }

    .chart-card h3 {
        font-size: 15.5px;
        font-weight: 700;
        color: var(--text-dark, #2b1e1e);
        margin: 0;
        line-height: 1.3;
    }

    .chart-card .chart-sub {
        font-size: 12px;
        color: var(--text-muted, #8a7a7a);
        margin: 2px 0 0;
    }

    .chart-badge-count {
        flex-shrink: 0;
        background: #fbeaea;
        color: #9c3b3b;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .chart-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .chart-legend {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-top: 16px;
        font-size: 13px;
        color: var(--text-muted, #8a7a7a);
    }

    .chart-legend span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    .dot-laki { background: #a6c8f0; }
    .dot-perempuan { background: #f4a6a6; }

    .empty-state {
        text-align: center;
        padding: 30px 10px;
        color: var(--text-muted, #8a7a7a);
        font-size: 13px;
        margin: auto 0;
    }

    /* ===== Chart Hasil Pendaftaran (detail) ===== */
    .hasil-donut-wrap {
        position: relative;
        max-width: 200px;
        margin: 0 auto;
    }

    .hasil-donut-center {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        pointer-events: none;
    }

    .hasil-donut-center .hasil-total-number {
        display: block;
        font-size: 22px;
        font-weight: 700;
        color: var(--text-dark, #2b1e1e);
        line-height: 1.1;
    }

    .hasil-donut-center .hasil-total-label {
        display: block;
        font-size: 10.5px;
        color: var(--text-muted, #8a7a7a);
        margin-top: 2px;
    }

    .hasil-detail-list {
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .hasil-detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        flex-wrap: wrap;
    }

    .hasil-detail-item .dot {
        width: 9px;
        height: 9px;
    }

    .hasil-detail-label {
        flex: 1;
        color: var(--text-dark, #2b1e1e);
        font-weight: 500;
    }

    .hasil-detail-value {
        font-weight: 700;
        color: var(--text-dark, #2b1e1e);
        min-width: 26px;
        text-align: right;
    }

    .hasil-detail-percent {
        min-width: 42px;
        text-align: right;
        color: var(--text-muted, #8a7a7a);
        font-size: 12px;
    }

    .hasil-detail-bar-track {
        flex-basis: 100%;
        height: 5px;
        border-radius: 6px;
        background: #f3e6e6;
        overflow: hidden;
        margin-top: -4px;
    }

    .hasil-detail-bar-fill {
        height: 100%;
        border-radius: 6px;
    }

    /* ===== MENU CARDS ===== */
    .card-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 25px;
        margin-top: 20px;
    }

    .menu-card {
        width: 260px;
        padding: 25px;
        border-radius: 12px;
        background: white;
        border: 1px solid var(--border, #f0e0dc);
        box-shadow: 0 4px 12px rgba(43, 30, 30, 0.06);
        transition: all .3s ease;
        cursor: pointer;
        text-decoration: none;
        color: var(--text-dark, #2b1e1e);
        display: block;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 18px rgba(43, 30, 30, 0.12);
        border-color: var(--primary, #9c3b3b);
    }

    .menu-icon {
        font-size: 45px;
        margin-bottom: 15px;
    }

    .menu-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .menu-desc {
        font-size: 14px;
        color: var(--text-muted, #8a7a7a);
    }

    @media (max-width: 576px) {
        .notif-card {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="dashboard-wrapper">

    <h2 class="dashboard-title">Selamat Datang di Dashboard Admin</h2>

    <!-- TANGGAL & WAKTU -->
    <div class="datetime-badge">
        <i class="bi bi-calendar3"></i>
        <span class="date-text" id="currentDate">Memuat tanggal...</span>
        <span class="divider-dot"></span>
        <i class="bi bi-clock"></i>
        <span class="time-text" id="currentTime">--:--:--</span>
    </div>

    <?php if(($jumlahPendaftarBaru ?? 0) > 0): ?>
        <div class="notif-card">
            <div class="notif-icon">
                <i class="bi bi-bell-fill"></i>
            </div>
            <div class="notif-text">
                <strong><?php echo e($jumlahPendaftarBaru); ?> pendaftar baru</strong>
                <p>Menunggu diproses seleksi SAW.</p>
            </div>
            <a href="<?php echo e(route('admin.saw.index')); ?>" class="notif-btn">
                Proses Sekarang
            </a>
        </div>
    <?php endif; ?>

    <!-- KARTU RINGKASAN -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon icon-total"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-number"><?php echo e($jumlahSiswaTotal ?? (($jumlahSiswaLaki ?? 0) + ($jumlahSiswaPerempuan ?? 0))); ?></div>
                <div class="stat-label">Jumlah Siswa</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-laki"><i class="bi bi-gender-male"></i></div>
            <div>
                <div class="stat-number"><?php echo e($jumlahSiswaLaki ?? 0); ?></div>
                <div class="stat-label">Siswa Laki-laki</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-perempuan"><i class="bi bi-gender-female"></i></div>
            <div>
                <div class="stat-number"><?php echo e($jumlahSiswaPerempuan ?? 0); ?></div>
                <div class="stat-label">Siswa Perempuan</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-guru"><i class="bi bi-person-workspace"></i></div>
            <div>
                <div class="stat-number"><?php echo e($jumlahGuru ?? 0); ?></div>
                <div class="stat-label">Jumlah Guru</div>
            </div>
        </div>
    </div>

    <!-- CHART GRID -->
    <div class="chart-grid">

        <!-- PIE CHART: Gender -->
        <div class="chart-card">
            <div class="chart-card-header">
                <div class="chart-card-heading">
                    <div class="chart-icon-badge badge-gender"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <h3>Jumlah Siswa</h3>
                        <p class="chart-sub">Berdasarkan jenis kelamin</p>
                    </div>
                </div>
            </div>
            <div class="chart-body">
                <canvas id="genderChart" height="200"></canvas>
                <div class="chart-legend">
                    <span><i class="dot dot-laki"></i> Laki-laki (<?php echo e($jumlahSiswaLaki ?? 0); ?>)</span>
                    <span><i class="dot dot-perempuan"></i> Perempuan (<?php echo e($jumlahSiswaPerempuan ?? 0); ?>)</span>
                </div>
            </div>
        </div>

        <!-- BAR CHART: Per Kelas -->
        <div class="chart-card">
            <div class="chart-card-header">
                <div class="chart-card-heading">
                    <div class="chart-icon-badge badge-kelas"><i class="bi bi-bar-chart-steps"></i></div>
                    <div>
                        <h3>Siswa per Kelas</h3>
                        <p class="chart-sub">Jumlah siswa tiap kelas</p>
                    </div>
                </div>
            </div>
            <div class="chart-body">
                <?php if(isset($labelKelas) && count($labelKelas) > 0): ?>
                    <canvas id="kelasChart" height="200"></canvas>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-bar-chart" style="font-size:28px; display:block; margin-bottom:8px;"></i>
                        Belum ada data siswa per kelas.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- DOUGHNUT CHART: Hasil Seleksi SAW (detail) -->
        <div class="chart-card">
            <div class="chart-card-header">
                <div class="chart-card-heading">
                    <div class="chart-icon-badge badge-hasil"><i class="bi bi-clipboard-check-fill"></i></div>
                    <div>
                        <h3>Hasil Pendaftaran</h3>
                        <p class="chart-sub">Status hasil seleksi SAW</p>
                    </div>
                </div>
                <?php if($hasilTotal > 0): ?>
                    <span class="chart-badge-count"><?php echo e($hasilTotal); ?> diproses</span>
                <?php endif; ?>
            </div>

            <div class="chart-body">
                <?php if(count($hasilLabelsArr) > 0): ?>
                    <div class="hasil-donut-wrap">
                        <canvas id="hasilSawChart" height="200"></canvas>
                        <div class="hasil-donut-center">
                            <span class="hasil-total-number"><?php echo e($hasilTotal); ?></span>
                            <span class="hasil-total-label">Pendaftar</span>
                        </div>
                    </div>

                    <div class="hasil-detail-list">
                        <?php $__currentLoopData = $hasilLabelsArr; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $value = $hasilDataArr[$i] ?? 0;
                                $percent = $hasilTotal > 0 ? round(($value / $hasilTotal) * 100) : 0;
                                $color = $hasilColorsArr[$i] ?? '#ccc';
                            ?>
                            <div class="hasil-detail-item">
                                <span class="dot" style="background: <?php echo e($color); ?>"></span>
                                <span class="hasil-detail-label"><?php echo e($label); ?></span>
                                <span class="hasil-detail-value"><?php echo e($value); ?></span>
                                <span class="hasil-detail-percent"><?php echo e($percent); ?>%</span>
                                <div class="hasil-detail-bar-track">
                                    <div class="hasil-detail-bar-fill" style="width: <?php echo e($percent); ?>%; background: <?php echo e($color); ?>;"></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-clipboard-data" style="font-size:28px; display:block; margin-bottom:8px;"></i>
                        Belum ada hasil seleksi yang diproses.
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ===== TANGGAL & WAKTU REAL-TIME =====
    const hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jumat", 'Sabtu'];
    const bulanList = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function updateDateTime() {
        const now = new Date();

        const hari = hariList[now.getDay()];
        const tanggal = now.getDate();
        const bulan = bulanList[now.getMonth()];
        const tahun = now.getFullYear();

        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');

        document.getElementById('currentDate').textContent =
            `${hari}, ${tanggal} ${bulan} ${tahun}`;
        document.getElementById('currentTime').textContent =
            `${jam}:${menit}:${detik}`;
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);

// ===== PIE CHART: Gender =====
    const ctxGender = document.getElementById('genderChart');

    new Chart(ctxGender, {
        type: 'pie',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [<?php echo e($jumlahSiswaLaki ?? 0); ?>, <?php echo e($jumlahSiswaPerempuan ?? 0); ?>],
                backgroundColor: ['#a6c8f0', '#f4a6a6'],
                borderColor: '#ffffff',
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + ' siswa';
                        }
                    }
                }
            }
        }
    });

// ===== BAR CHART: Siswa per Kelas =====
    <?php if(isset($labelKelas) && count($labelKelas) > 0): ?>
    const ctxKelas = document.getElementById('kelasChart');
    const pastelColors = [
        '#f0d9a6',
        '#c9a6f0',
        '#a6e0c0',
        '#a6e8e8',
        '#f0c2a6',
        '#f0a6a0',
        '#b8e0a6',
        '#e0c9a6',
    ];
    const kelasLabels = <?php echo json_encode($labelKelas); ?>;
    const kelasData = <?php echo json_encode($jumlahPerKelas); ?>;
    const kelasColors = kelasLabels.map((_, i) => pastelColors[i % pastelColors.length]);
    new Chart(ctxKelas, {
        type: 'bar',
        data: {
            labels: kelasLabels,
            datasets: [{
                label: 'Jumlah Siswa',
                data: kelasData,
                backgroundColor: kelasColors,
                borderRadius: 8,
                maxBarThickness: 42,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' siswa';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    grid: { color: '#f0e0dc' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
    <?php endif; ?>

// ===== DOUGHNUT CHART: Hasil Seleksi SAW =====
    <?php if(count($hasilLabelsArr) > 0): ?>
    const ctxHasilSaw = document.getElementById('hasilSawChart');
    new Chart(ctxHasilSaw, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($hasilLabelsArr); ?>,
            datasets: [{
                data: <?php echo json_encode($hasilDataArr); ?>,
                backgroundColor: <?php echo json_encode($hasilColorsArr); ?>,
                borderColor: '#ffffff',
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? Math.round((context.parsed / total) * 100) : 0;
                            return context.label + ': ' + context.parsed + ' (' + pct + '%)';
                        }
                    }
                }
            }
        }
    });
    <?php endif; ?>
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>


<?php $__env->startSection('title', 'Hasil Perhitungan SAW - Admin'); ?>

<?php $__env->startSection('content'); ?>

<div class="admin-container container-admin-limit">

    <!-- HERO SECTION -->
    <div class="hero-card mb-5">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-clipboard-data"></i>
            </div>
            <div>
                <h1 class="hero-title">Hasil Pendaftaran Siswa Baru</h1>
                <p class="hero-subtitle mb-0">Simple Additive Weighting (SAW) — Seleksi Pendaftaran</p>
            </div>
        </div>
    </div>

    <!-- TOMBOL PROSES -->
    <div class="saw-action-bar mb-4">
        <form action="<?php echo e(route('admin.saw.proses')); ?>" method="POST" id="formProsesSaw">
            <?php echo csrf_field(); ?>
            <button type="submit" class="admin-btn admin-btn-primary btn-proses-saw" id="btnProsesSaw">
                <svg class="btn-proses-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 4V2M12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20C16.4183 20 20 16.4183 20 12C20 9.5286 18.8641 7.32311 17.0919 5.87868" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 8V12L14.5 14.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Proses Seleksi SAW</span>
            </button>
        </form>
    </div>

    <script>
    document.getElementById('formProsesSaw').addEventListener('submit', function () {
        const btn = document.getElementById('btnProsesSaw');
        btn.disabled = true;
        btn.classList.add('is-loading');
        btn.querySelector('span').textContent = 'Memproses...';
    });
    </script>

    <?php if(session('success')): ?>
        <div class="alert-modern alert-success-modern mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert-modern alert-danger-modern mb-4">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?>

    <?php if(!empty($warnings)): ?>
        <?php $__currentLoopData = $warnings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warning): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="alert-modern alert-warning-modern mb-4">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?php echo e($warning); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    
    <div class="admin-card saw-card">
        <div class="admin-card-header">
            <span class="saw-step">1</span>
            <span>Data Pendaftar</span>
        </div>

        <div class="admin-card-body admin-table">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal Lahir</th>
                            <th>Jarak Rumah (Km)</th>
                            <th>Tanggal Pendaftaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="guru-name-text"><?php echo e($d['nama']); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($d['tanggal_lahir'])->format('d-m-Y')); ?></td>
                            <td><?php echo e($d['jarak_rumah']); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($d['tanggal_pendaftaran'])->format('d-m-Y')); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4">
                                <div class="empty-state-inline">
                                    <i class="bi bi-inbox"></i>
                                    <p class="mb-0">Belum ada data pendaftar.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if($sudahDiproses): ?>

        
        <div class="admin-card saw-card">
            <div class="admin-card-header">
                <span class="saw-step">2</span>
                <span>Normalisasi (Rij)</span>
            </div>

            <div class="admin-card-body admin-table">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>R(Tanggal Lahir)</th>
                                <th>R(Jarak Rumah)</th>
                                <th>R(Tanggal Pendaftaran)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $normalisasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="guru-name-text"><?php echo e($n['nama']); ?></td>
                                <td><?php echo e(number_format($n['r_tanggal_lahir'],6)); ?></td>
                                <td><?php echo e(number_format($n['r_jarak'],6)); ?></td>
                                <td><?php echo e(number_format($n['r_tanggal_pendaftaran'],6)); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state-inline">
                                        <i class="bi bi-inbox"></i>
                                        <p class="mb-0">Belum ada data normalisasi.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="admin-card saw-card">
            <div class="admin-card-header">
                <span class="saw-step">3</span>
                <span>Nilai Akhir (Si)</span>
            </div>

            <div class="admin-card-body admin-table">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Nilai Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $hasil; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="guru-name-text"><?php echo e($h['nama']); ?></td>
                                <td><?php echo e(number_format($h['nilai'],6)); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="2">
                                    <div class="empty-state-inline">
                                        <i class="bi bi-inbox"></i>
                                        <p class="mb-0">Belum ada nilai akhir.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="admin-card saw-card saw-card-final">
            <div class="admin-card-header saw-card-header-final">
                <span class="saw-step saw-step-final">4</span>
                <span>Ranking Akhir</span>
            </div>

            <div class="admin-card-body admin-table">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Ranking</th>
                                <th class="text-start">Nama</th>
                                <th>Nilai SAW</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $ranking; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo e($loop->iteration <= 3 ? 'saw-row-top' : ''); ?>">
                                <td>
                                    <span class="saw-rank-badge saw-rank-<?php echo e($loop->iteration); ?>">
                                        <?php echo e($loop->iteration); ?>

                                    </span>
                                </td>
                                <td class="text-start guru-name-text"><?php echo e($r['nama']); ?></td>
                                <td><strong><?php echo e(number_format($r['nilai'],6)); ?></strong></td>
                                <td>
                                    <?php if(!empty($r['status']) && $r['status'] == 'Diterima'): ?>
                                        <span class="status-badge status-publish">
                                            <i class="bi bi-check-circle-fill"></i> Diterima
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-draft">
                                            <i class="bi bi-x-circle-fill"></i> Ditolak
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state-inline">
                                        <i class="bi bi-inbox"></i>
                                        <p class="mb-0">Belum ada ranking.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php else: ?>

        
        <div class="admin-card">
            <div class="admin-card-body">
                <div class="empty-state-inline">
                    <i class="bi bi-hourglass-split"></i>
                    <p class="mb-0">
                        Data pendaftar sudah tersedia. Klik tombol <strong>"Proses Seleksi SAW"</strong> di atas untuk menghitung normalisasi, nilai akhir, dan ranking.
                    </p>
                </div>
            </div>
        </div>

    <?php endif; ?>

</div>


<style>
.admin-container {
    padding: 40px 15px;
    font-family: 'Poppins', sans-serif;
}
.container-admin-limit {
    max-width: 1150px;
    margin: auto;
}

/* ===== HERO ===== */
.hero-card {
    background: #fff;
    border-left: 4px solid #9c3b3b;
    padding: 18px 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    margin-bottom: 32px;
}
.hero-left { display: flex; align-items: center; gap: 14px; }
.hero-icon {
    width: 42px; height: 42px; flex-shrink: 0;
    background: rgba(156, 59, 59, 0.1);
    color: #9c3b3b;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 19px;
}
.hero-title { font-weight: 700; font-size: 19px; color: #2c2c2c; margin-bottom: 2px; }
.hero-subtitle { font-size: 13px; color: #888; }

/* ===== ALERT ===== */
.alert-modern {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 20px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
}
.alert-success-modern {
    background: #eafaf1;
    border: 1px solid #a9e5c1;
    color: #1e7e46;
}
.alert-danger-modern {
    background: #fdecec;
    border: 1px solid #f3b8b8;
    color: #a12626;
}
.alert-warning-modern {
    background: #fff8e6;
    border: 1px solid #f3dfa0;
    color: #8a6a15;
}
.alert-modern i { font-size: 18px; margin-top: 2px; }

/* ===== CARD ===== */
.admin-card {
    border-radius: 16px;
    background: #fff;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    border: 1px solid rgba(0,0,0,0.04);
    margin-bottom: 24px;
}
.admin-card-header {
    padding: 15px 22px;
    font-weight: 700;
    background: linear-gradient(135deg, #9c3b3b, #7a2e2e);
    color: #fff;
    font-size: 14.5px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.admin-card-body { padding: 6px 8px 8px; }

/* Kartu ranking akhir sedikit ditonjolkan */
.saw-card-final {
    border-color: #e3d3d3;
    box-shadow: 0 8px 22px rgba(156, 59, 59, 0.12);
}
.saw-card-header-final {
    background: linear-gradient(135deg, #9c3b3b, #6b2323);
}

.saw-step {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
}
.saw-step-final { background: rgba(255,255,255,0.25); }

/* ===== TABEL ===== */
.admin-table table {
    border-collapse: separate;
    border-spacing: 0;
}
.admin-table table thead th {
    background: #fbeaea;
    padding: 12px 14px;
    font-weight: 700;
    font-size: 12px;
    color: #9c3b3b;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    border: none;
    text-align: center;
    white-space: nowrap;
}
.admin-table table thead th:first-child { border-radius: 10px 0 0 10px; }
.admin-table table thead th:last-child { border-radius: 0 10px 10px 0; }

.admin-table td {
    padding: 14px 14px;
    vertical-align: middle;
    font-size: 14px;
    text-align: center;
    color: #444;
}
.admin-table tbody tr {
    border-bottom: 1px solid #f2eeee;
}
.admin-table tbody tr:last-child { border-bottom: none; }
.admin-table tbody tr:nth-child(even) { background: #fcf8f8; }
.admin-table tbody tr:hover { background: #fbeaea; }

.guru-name-text {
    font-weight: 600;
    color: #2c2c2c;
}

/* Baris top 3 ranking */
.saw-row-top td { background: #fdf6ec !important; }

.saw-rank-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #f1f1f1;
    color: #444;
    font-weight: 700;
    font-size: 13px;
}
.saw-rank-1 { background: #f4e2b8; color: #8a6a15; }
.saw-rank-2 { background: #e6e6e6; color: #5a5a5a; }
.saw-rank-3 { background: #e8d3bd; color: #8a5a2b; }

/* ===== STATUS BADGE ===== */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.status-publish { background: #eafaf1; color: #1e7e46; }
.status-draft { background: #fdecec; color: #a12626; }

/* ===== EMPTY STATE ===== */
.empty-state-inline {
    text-align: center;
    padding: 36px 20px;
}
.empty-state-inline i {
    font-size: 32px;
    color: #ccc;
    margin-bottom: 10px;
    display: block;
}
.empty-state-inline p { color: #888; font-size: 14px; }

/* ===== TOMBOL PROSES ===== */
.saw-action-bar {
    display: flex;
    justify-content: center;
}

.admin-btn {
    border: none;
    padding: 11px 26px;
    font-weight: 600;
    font-size: 14.5px;
    border-radius: 999px;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    cursor: pointer;
}
.admin-btn-primary {
    background: linear-gradient(135deg, #b34747, #9c3b3b);
    color: #fff;
    box-shadow: 0 6px 16px rgba(156, 59, 59, 0.28);
}
.admin-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(156, 59, 59, 0.35);
}
.admin-btn-primary:active {
    transform: translateY(0);
    box-shadow: 0 4px 10px rgba(156, 59, 59, 0.3);
}
.btn-proses-saw:disabled,
.btn-proses-saw.is-loading {
    opacity: 0.75;
    cursor: not-allowed;
    transform: none;
}
.btn-proses-icon { flex-shrink: 0; }
.btn-proses-saw.is-loading .btn-proses-icon {
    animation: saw-spin 0.9s linear infinite;
}
@keyframes saw-spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* ===== RESPONSIVE ===== */
@media (max-width: 576px) {
    .admin-card-body { padding: 6px 6px 6px; }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/admin/saw/index.blade.php ENDPATH**/ ?>
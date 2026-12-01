

<?php $__env->startSection('title','Jadwal Pelajaran - SD Negeri'); ?>

<?php $__env->startSection('content'); ?>

<section class="jadwal-section pb-5">
    <div class="container" style="max-width: 1100px; margin:auto;">

        <!-- Compact Breadcrumb Header -->
        <div class="jadwal-header mb-4">
            <p class="text-muted mb-1 small">
                <a href="<?php echo e(route('home')); ?>" class="text-decoration-none text-muted">Beranda</a>
                <i class="bi bi-chevron-right mx-1" style="font-size:0.65rem;"></i>
                Jadwal Pelajaran
            </p>
            <div class="d-flex align-items-center gap-2">
                <div class="jadwal-icon-badge">
                    <i class="bi bi-calendar3"></i>
                </div>
                <div>
                    <h1 class="fw-bold mb-0" style="color:#9c3b3b; font-size:1.7rem;">Jadwal Pelajaran</h1>
                    <p class="text-muted small mb-0">Lihat jadwal mengajar per kelas dan per guru</p>
                </div>
            </div>
        </div>

        <!-- Filter Kelas & Guru -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 filter-card">
            <div class="card-body p-4">
                <form method="GET" action="<?php echo e(route('jadwal.index')); ?>">
                    <div class="row justify-content-center g-3 align-items-end">

                        <div class="col-md-5">
                            <label for="kelas" class="form-label fw-semibold">
                                <i class="bi bi-door-open me-1"></i> Kelas
                            </label>
                            <select id="kelas" name="kelas" class="form-select select-modern" onchange="this.form.submit()">
                                <option value="">-- Semua Kelas --</option>
                                <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($kelas); ?>" <?php echo e(request('kelas') == $kelas ? 'selected' : ''); ?>>
                                        <?php echo e($kelas); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-5">
                            <label for="guru" class="form-label fw-semibold">
                                <i class="bi bi-person-badge me-1"></i> Guru
                            </label>
                            <select id="guru" name="guru" class="form-select select-modern" onchange="this.form.submit()">
                                <option value="">-- Semua Guru --</option>
                                <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($guru->id); ?>" <?php echo e(request('guru') == $guru->id ? 'selected' : ''); ?>>
                                        <?php echo e($guru->nama); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <?php if(request('kelas') || request('guru')): ?>
                        <div class="col-md-2 d-grid">
                            <a href="<?php echo e(route('jadwal.index')); ?>" class="btn btn-reset-filter">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </a>
                        </div>
                        <?php endif; ?>

                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Jadwal -->
        <div class="card border-0 shadow-lg rounded-4 jadwal-card">
            <div class="jadwal-card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h2 class="fw-semibold mb-0" style="font-size:1.15rem;">
                    <i class="bi bi-table me-2"></i>Jadwal Mengajar
                </h2>
                <?php $today = \Carbon\Carbon::now()->locale('id')->isoFormat('dddd'); ?>
                <span class="today-badge">
                    <i class="bi bi-clock-history me-1"></i> Hari ini: <?php echo e($today); ?>

                </span>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 jadwal-tabel-modern">
                        <thead>
                            <tr>
                                <th><i class="bi bi-clock"></i> Jam</th>
                                <th class="<?php echo e($today === 'Senin' ? 'col-today' : ''); ?>">Senin</th>
                                <th class="<?php echo e($today === 'Selasa' ? 'col-today' : ''); ?>">Selasa</th>
                                <th class="<?php echo e($today === 'Rabu' ? 'col-today' : ''); ?>">Rabu</th>
                                <th class="<?php echo e($today === 'Kamis' ? 'col-today' : ''); ?>">Kamis</th>
                                <th class="<?php echo e($today === 'Jumat' ? 'col-today' : ''); ?>">Jumat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $jadwals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="fw-semibold jam-cell"><?php echo e($jadwal->jam); ?></td>
                                    <td class="<?php echo e($today === 'Senin' ? 'col-today' : ''); ?>"><?php echo e($jadwal->senin ?? '-'); ?></td>
                                    <td class="<?php echo e($today === 'Selasa' ? 'col-today' : ''); ?>"><?php echo e($jadwal->selasa ?? '-'); ?></td>
                                    <td class="<?php echo e($today === 'Rabu' ? 'col-today' : ''); ?>"><?php echo e($jadwal->rabu ?? '-'); ?></td>
                                    <td class="<?php echo e($today === 'Kamis' ? 'col-today' : ''); ?>"><?php echo e($jadwal->kamis ?? '-'); ?></td>
                                    <td class="<?php echo e($today === 'Jumat' ? 'col-today' : ''); ?>"><?php echo e($jadwal->jumat ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="bi bi-calendar-x"></i>
                                            <p class="mb-0 mt-2">Belum ada data jadwal</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <p class="text-muted small mb-0">
                <i class="bi bi-info-circle-fill me-1"></i>
                Untuk menambah jadwal, silakan login ke halaman admin.
            </p>
        </div>

    </div>
</section>


<style>
.jadwal-section, .jadwal-section * {
    font-family: 'Poppins', sans-serif;
}

.jadwal-icon-badge {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #9c3b3b, #7a2e2e);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.filter-card {
    border: 1px solid #f1e4e4;
}

.select-modern {
    border: 1px solid #e8d8d8;
    border-radius: 10px;
    background-color: #fdf8f6;
}

.select-modern:focus {
    border-color: #9c3b3b;
    box-shadow: 0 0 0 0.2rem rgba(156,59,59,0.12);
}

.btn-reset-filter {
    border: 1px solid #e8d8d8;
    border-radius: 10px;
    background-color: #fff;
    color: #9c3b3b;
    font-weight: 600;
    font-size: 0.9rem;
    padding: 0.5rem 0.75rem;
    transition: all 0.2s ease;
}

.btn-reset-filter:hover {
    background-color: #9c3b3b;
    color: #fff;
}

.jadwal-card {
    overflow: hidden;
}

.jadwal-card-header {
    background: linear-gradient(135deg, #9c3b3b, #7a2e2e);
    color: #fff;
    padding: 16px 24px;
}

.today-badge {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.3);
    color: #fff;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 500;
}

.jadwal-tabel-modern {
    border-collapse: separate;
    border-spacing: 0;
}

.jadwal-tabel-modern thead th {
    background: #fdf8f6;
    color: #9c3b3b;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    padding: 14px;
    text-align: center;
    border-bottom: 2px solid #f1e4e4;
}

.jadwal-tabel-modern td {
    padding: 12px 14px;
    border-bottom: 1px solid #f5eded;
    text-align: center;
}

.jadwal-tabel-modern .jam-cell {
    color: #9c3b3b;
}

.jadwal-tabel-modern tbody tr:nth-child(even) {
    background: #fdf8f6;
}

.jadwal-tabel-modern tbody tr:hover {
    background: #fbeaea;
}

.col-today {
    background-color: rgba(156,59,59,0.06);
    position: relative;
}

.jadwal-tabel-modern thead th.col-today {
    background-color: #9c3b3b;
    color: #fff;
}

.empty-state {
    color: #b98f8f;
}

.empty-state i {
    font-size: 2.2rem;
}

@media (max-width: 767px) {
    .jadwal-tabel-modern {
        font-size: 0.82rem;
    }
    .jadwal-tabel-modern th,
    .jadwal-tabel-modern td {
        padding: 8px 6px;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/jadwal.blade.php ENDPATH**/ ?>
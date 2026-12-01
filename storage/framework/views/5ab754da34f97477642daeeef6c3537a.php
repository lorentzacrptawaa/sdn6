

<?php $__env->startSection('title', 'Data Siswa - SD Negeri'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $totalSiswa = $siswas->count();
    $totalKelas = $siswas->pluck('kelas')->unique()->count();
    $totalL = $siswas->where('gender', 'L')->count();
    $totalP = $siswas->where('gender', 'P')->count();
    $grouped = $siswas->groupBy('kelas');
?>

<section class="siswa-section pb-5">
    <div class="container siswa-table" style="max-width: 1100px; margin:auto;">

        <!-- Compact Breadcrumb Header -->
        <div class="siswa-header mb-4">
            <p class="text-muted mb-1 small">
                <a href="<?php echo e(route('home')); ?>" class="text-decoration-none text-muted">Beranda</a>
                <i class="bi bi-chevron-right mx-1" style="font-size:0.65rem;"></i>
                Siswa
            </p>
            <div class="d-flex align-items-center gap-2">
                <div class="siswa-icon-badge">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <h1 class="fw-bold mb-0" style="color:#9c3b3b; font-size:1.7rem;">Data Siswa</h1>
                    <p class="text-muted small mb-0">Daftar siswa aktif di SD Negeri 6 Tondano</p>
                </div>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="alert-modern alert-success-modern mb-4">
                <i class="bi bi-check-circle-fill"></i>
                <span><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                    <div class="stat-value"><?php echo e($totalSiswa); ?></div>
                    <div class="stat-label">Total Siswa</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-collection-fill"></i></div>
                    <div class="stat-value"><?php echo e($totalKelas); ?></div>
                    <div class="stat-label">Jumlah Kelas</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-gender-male"></i></div>
                    <div class="stat-value"><?php echo e($totalL); ?></div>
                    <div class="stat-label">Laki-laki</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-gender-female"></i></div>
                    <div class="stat-value"><?php echo e($totalP); ?></div>
                    <div class="stat-label">Perempuan</div>
                </div>
            </div>
        </div>

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <h2 class="fw-semibold mb-1" style="color:#9c3b3b; font-size:1.4rem;">Daftar Siswa</h2>
                    </div>
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="cariSiswa" class="form-control" placeholder="Cari nama siswa...">
                    </div>
                </div>

                <?php if($grouped->isEmpty()): ?>
                    <p class="text-muted text-center py-4 mb-0">Belum ada data siswa yang tersedia.</p>
                <?php else: ?>
                    <!-- Nav Tabs per Kelas -->
                    <ul class="nav nav-pills kelas-pills mb-3 flex-nowrap overflow-auto" id="kelasTab" role="tablist">
                        <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelas => $siswaPerKelas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo e($loop->first ? 'active' : ''); ?>"
                                        id="tab-kelas-<?php echo e($kelas); ?>"
                                        data-bs-toggle="tab"
                                        data-bs-target="#pane-kelas-<?php echo e($kelas); ?>"
                                        type="button" role="tab">
                                    Kelas <?php echo e($kelas); ?>

                                    <span class="count-badge"><?php echo e($siswaPerKelas->count()); ?></span>
                                </button>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>

                    <div class="tab-content">
                        <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelas => $siswaPerKelas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="tab-pane fade <?php echo e($loop->first ? 'show active' : ''); ?>"
                                 id="pane-kelas-<?php echo e($kelas); ?>" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 siswa-tabel-modern">
                                        <thead>
                                            <tr>
                                                <th style="width:60px;">No</th>
                                                <th>Nama</th>
                                                <th style="width:150px;">NIS</th>
                                                <th style="width:130px;">Gender</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $siswaPerKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr class="baris-siswa">
                                                    <td><?php echo e($index + 1); ?></td>
                                                    <td class="nama-siswa fw-medium"><?php echo e($siswa->nama); ?></td>
                                                    <td><?php echo e($siswa->nis); ?></td>
                                                    <td>
                                                        <?php if($siswa->gender === 'L'): ?>
                                                            <span class="badge-gender badge-l"><i class="bi bi-gender-male"></i> Laki-laki</span>
                                                        <?php else: ?>
                                                            <span class="badge-gender badge-p"><i class="bi bi-gender-female"></i> Perempuan</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </div>
</section>


<style>
.siswa-section, .siswa-section * {
    font-family: 'Poppins', sans-serif;
}

/* Header */
.siswa-icon-badge {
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

/* Alert */
.alert-modern {
    display: flex;
    align-items: center;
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
.alert-success-modern i { font-size: 18px; }

/* Stat Cards */
.stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 18px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(156,59,59,0.08);
    border: 1px solid #f1e4e4;
    height: 100%;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(156,59,59,0.15);
}

.stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #f7ebeb;
    color: #9c3b3b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    margin: 0 auto 10px;
}

.stat-value {
    font-size: 1.6rem;
    font-weight: 700;
    color: #3a2f2f;
    line-height: 1.1;
}

.stat-label {
    font-size: 0.8rem;
    color: #8a7a7a;
    margin-top: 4px;
}

/* Search box */
.search-box {
    position: relative;
    min-width: 240px;
}

.search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #b08a8a;
}

.search-box input {
    padding-left: 38px;
    border-radius: 999px;
    border: 1px solid #e8d8d8;
    background: #fdf8f6;
}

.search-box input:focus {
    border-color: #9c3b3b;
    box-shadow: 0 0 0 0.2rem rgba(156,59,59,0.12);
}

/* Kelas nav pills */
.kelas-pills {
    gap: 8px;
    padding-bottom: 4px;
}

.kelas-pills .nav-link {
    color: #9c3b3b;
    background: #f7ebeb;
    border-radius: 999px;
    padding: 8px 18px;
    font-weight: 600;
    font-size: 0.9rem;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.kelas-pills .nav-link:hover {
    background: #f0dcdc;
}

.kelas-pills .nav-link.active {
    background: #9c3b3b;
    color: #fff;
}

.count-badge {
    background: rgba(255,255,255,0.25);
    color: inherit;
    font-size: 0.72rem;
    padding: 1px 8px;
    border-radius: 999px;
    margin-left: 6px;
}

.kelas-pills .nav-link:not(.active) .count-badge {
    background: #e6cccc;
    color: #9c3b3b;
}

/* Table modern */
.siswa-tabel-modern {
    border-collapse: separate;
    border-spacing: 0;
}

.siswa-tabel-modern thead th {
    background: #fdf8f6;
    color: #7a2e2e;
    font-weight: 600;
    font-size: 0.82rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    border-bottom: 2px solid #f1e4e4;
    padding: 12px 14px;
}

.siswa-tabel-modern td {
    padding: 12px 14px;
    border-bottom: 1px solid #f5eded;
    font-size: 0.92rem;
}

.siswa-tabel-modern tbody tr:hover {
    background: #fdf5f5;
}

.badge-gender {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
}

.badge-l {
    background: #eaf2fb;
    color: #2b5d9c;
}

.badge-p {
    background: #fbeaf2;
    color: #9c2b6e;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('cariSiswa');
    if (!input) return;

    input.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        document.querySelectorAll('.baris-siswa').forEach(function (row) {
            const nama = row.querySelector('.nama-siswa').textContent.toLowerCase();
            row.style.display = nama.includes(keyword) ? '' : 'none';
        });
    });
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/siswa.blade.php ENDPATH**/ ?>
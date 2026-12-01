
<?php $__env->startSection('title', 'Kelola Data Siswa - SD Negeri 6 Tondano'); ?>
<?php $__env->startSection('content'); ?>
<div class="admin-container container-admin-limit">
    <!-- HERO SECTION -->
    <div class="hero-card mb-5">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <h1 class="hero-title">Kelola Data Siswa</h1>
                <p class="hero-subtitle mb-0">Manajemen Data Siswa SD Negeri</p>
            </div>
        </div>
        <a href="<?php echo e(route('admin.siswa.create')); ?>" class="hero-btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Siswa
        </a>
    </div>

    <!-- NOTIFIKASI SUCCESS -->
    <?php if(session('success')): ?>
        <div class="alert-modern alert-success-modern mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <?php
        $grouped = $siswas->groupBy('kelas')->sortKeys();
        $totalSiswa = $siswas->count();
        $totalKelas = $grouped->count();
        $totalL = $siswas->where('gender', 'L')->count();
        $totalP = $siswas->where('gender', 'P')->count();
    ?>

    <!-- RINGKASAN STATISTIK -->
    <div class="stats-row mb-4">
        <div class="stat-box">
            <div class="stat-icon" style="background:rgba(156,59,59,0.1); color:#9c3b3b;">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="stat-number"><?php echo e($totalSiswa); ?></div>
                <div class="stat-label">Total Siswa</div>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="background:rgba(41,128,185,0.1); color:#2980b9;">
                <i class="bi bi-diagram-3"></i>
            </div>
            <div>
                <div class="stat-number"><?php echo e($totalKelas); ?></div>
                <div class="stat-label">Jumlah Kelas</div>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="background:rgba(52,152,219,0.1); color:#3498db;">
                <i class="bi bi-gender-male"></i>
            </div>
            <div>
                <div class="stat-number"><?php echo e($totalL); ?></div>
                <div class="stat-label">Laki-laki</div>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="background:rgba(233,30,99,0.1); color:#e91e63;">
                <i class="bi bi-gender-female"></i>
            </div>
            <div>
                <div class="stat-number"><?php echo e($totalP); ?></div>
                <div class="stat-label">Perempuan</div>
            </div>
        </div>
    </div>

    <!-- SEARCH BOX -->
    <div class="search-box mb-4">
        <i class="bi bi-search search-icon"></i>
        <input
            type="text"
            id="searchSiswa"
            class="search-input"
            placeholder="Cari nama siswa..."
            autocomplete="off">
        <button type="button" id="clearSearch" class="clear-search" style="display:none;">
            <i class="bi bi-x-circle-fill"></i>
        </button>
    </div>

    <!-- PESAN TIDAK DITEMUKAN -->
    <div id="noResult" class="empty-state" style="display:none;">
        <i class="bi bi-search"></i>
        <p>Tidak ada siswa dengan nama tersebut.</p>
    </div>

    <?php if($grouped->isEmpty()): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>Belum ada data siswa yang tersedia.</p>
            <a href="<?php echo e(route('admin.siswa.create')); ?>" class="admin-btn-add">+ Tambah Siswa</a>
        </div>
    <?php else: ?>
        <!-- KELOMPOK PER KELAS -->
        <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelas => $daftarSiswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="class-card mb-4">
                <div class="class-card-header">
                    <div class="class-title">
                        <i class="bi bi-bookmark-star-fill"></i>
                        <span>Kelas <?php echo e($kelas); ?></span>
                    </div>
                    <span class="class-count"><?php echo e($daftarSiswa->count()); ?> siswa</span>
                </div>
                <div class="admin-table">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th class="text-start">Nama</th>
                                    <th style="width: 140px;">NIS</th>
                                    <th style="width: 130px;">Gender</th>
                                    <th style="width: 150px;" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $daftarSiswa->values(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr data-nama="<?php echo e(strtolower($siswa->nama)); ?>">
                                        <td><?php echo e($index + 1); ?></td>
                                        <td class="text-start">
                                            <div class="siswa-name">
                                                <span class="avatar-initial <?php echo e($siswa->gender == 'L' ? 'avatar-l' : 'avatar-p'); ?>">
                                                    <?php echo e(strtoupper(substr($siswa->nama, 0, 1))); ?>

                                                </span>
                                                <span class="siswa-name-text"><?php echo e($siswa->nama); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo e($siswa->nis ?? '-'); ?></td>
                                        <td>
                                            <span class="badge-gender <?php echo e($siswa->gender == 'L' ? 'badge-l' : 'badge-p'); ?>">
                                                <?php echo e($siswa->gender == 'L' ? 'Laki-laki' : 'Perempuan'); ?>

                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="aksi-group">
                                                <a href="<?php echo e(route('admin.siswa.edit', $siswa->id)); ?>" class="btn-edit" title="Edit">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </a>
                                                <form action="<?php echo e(route('admin.siswa.destroy', $siswa->id)); ?>" method="POST" class="aksi-form" onsubmit="return confirm('Yakin ingin menghapus siswa ini?');">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn-delete" title="Hapus">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>


<style>
.admin-container {
    padding: 40px 15px;
    font-family: 'Poppins', sans-serif;
}
/* ===== HERO ===== */
.hero-card {
    background: #fff;
    border-left: 4px solid #9c3b3b;
    padding: 18px 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 32px;
}
.hero-left {
    display: flex;
    align-items: center;
    gap: 14px;
}
.hero-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    background: rgba(156, 59, 59, 0.1);
    color: #9c3b3b;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}
.hero-title {
    font-weight: 700;
    font-size: 19px;
    color: #2c2c2c;
    margin-bottom: 2px;
}
.hero-subtitle {
    font-size: 13px;
    color: #888;
}
.hero-btn-add {
    background: #9c3b3b;
    color: #fff;
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: 0.25s;
    box-shadow: 0 4px 12px rgba(156,59,59,0.25);
}
.hero-btn-add:hover {
    background: #7a2e2e;
    color: #fff;
    transform: translateY(-2px);
}
/* ===== ALERT ===== */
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
/* ===== STATS ===== */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
.stat-box {
    background: #fff;
    border-radius: 14px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    margin-bottom: 32px;
}
.stat-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.stat-number {
    font-size: 20px;
    font-weight: 700;
    color: #2c2c2c;
    line-height: 1.1;
}
.stat-label {
    font-size: 12.5px;
    color: #888;
    margin-top: 2px;
}
/* ===== SEARCH BOX ===== */
.search-box {
    position: relative;
    display: flex;
    align-items: center;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    padding: 4px 16px;
    margin-bottom: 32px;
}
.search-icon {
    color: #9c3b3b;
    font-size: 16px;
    margin-right: 10px;
}
.search-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 12px 4px;
    font-size: 14.5px;
    background: transparent;
    color: #333;
}
.search-input::placeholder {
    color: #aaa;
}
.clear-search {
    background: none;
    border: none;
    color: #bbb;
    font-size: 17px;
    cursor: pointer;
    padding: 4px;
    display: flex;
    align-items: center;
    transition: 0.2s;
}
.clear-search:hover {
    color: #9c3b3b;
}
.highlight {
    background: #ffe9a8;
    border-radius: 3px;
    padding: 0 2px;
}
/* ===== EMPTY STATE ===== */
.empty-state {
    background: #fff;
    border-radius: 16px;
    padding: 60px 20px;
    text-align: center;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}
.empty-state i {
    font-size: 42px;
    color: #ccc;
    margin-bottom: 12px;
    display: block;
}
.empty-state p {
    color: #888;
    margin-bottom: 18px;
}
/* ===== CLASS CARD (grup per kelas) ===== */
.class-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    border: 1px solid rgba(0,0,0,0.04);
    margin-bottom: 32px;
}
.class-card-header {
    background: linear-gradient(135deg, #9c3b3b, #7a2e2e);
    color: #fff;
    padding: 16px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.class-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 16px;
}
.class-count {
    background: rgba(255,255,255,0.18);
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 12.5px;
    font-weight: 600;
}
/* ===== TABEL ===== */
.admin-table { padding: 8px 20px 20px; }
.admin-table table thead {
    background: #fbeaea;
}
.admin-table th {
    padding: 15px 60px;
    font-weight: 600;
    font-size: 12.5px;
    color: #9c3b3b;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border: none;
    text-align: center;
}
.admin-table td {
    padding: 12px 14px;
    vertical-align: middle;
    font-size: 14px;
    border-bottom: 1px solid #f2f2f2;
    text-align: center;
    color: #444;
}
.admin-table tbody tr:last-child td { border-bottom: none; }
.admin-table tbody tr:hover { background: #fdf6f6; }
.siswa-name {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
    color: #333;
}
.avatar-initial {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12.5px;
    font-weight: 700;
    color: #fff;
    flex-shrink: 0;
}
.avatar-l { background: #3498db; }
.avatar-p { background: #e91e63; }
.badge-gender {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.badge-l { background: rgba(52,152,219,0.12); color: #2980b9; }
.badge-p { background: rgba(233,30,99,0.12); color: #c2185b; }
/* AKSI */
.aksi-group {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
}
.aksi-form { display: inline-flex; margin: 0; }
.btn-edit,
.btn-delete {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    color: #fff;
    border: none;
    font-size: 13px;
    transition: 0.25s;
    cursor: pointer;
}
.btn-edit { background: #c98a3b; }
.btn-edit:hover { background: #a86e28; transform: translateY(-2px); }
.btn-delete { background: #9c3b3b; }
.btn-delete:hover { background: #7a2e2e; transform: translateY(-2px); }
/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .stats-row { grid-template-columns: repeat(2, 1fr); }
    .hero-card { flex-direction: column; align-items: flex-start; }
    .hero-btn-add { width: 100%; justify-content: center; }
}
@media (max-width: 480px) {
    .stats-row { grid-template-columns: 1fr; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchSiswa');
    const clearBtn = document.getElementById('clearSearch');
    const noResult = document.getElementById('noResult');
    const classCards = document.querySelectorAll('.class-card');

    function filterSiswa() {
        const keyword = searchInput.value.toLowerCase().trim();
        clearBtn.style.display = keyword ? 'flex' : 'none';

        let totalVisible = 0;

        classCards.forEach(function (card) {
            const rows = card.querySelectorAll('tbody tr');
            let visibleInClass = 0;

            rows.forEach(function (row) {
                const nama = row.getAttribute('data-nama') || '';
                const nameSpan = row.querySelector('.siswa-name-text');
                const isMatch = nama.includes(keyword);

                if (isMatch) {
                    row.style.display = '';
                    visibleInClass++;
                    totalVisible++;

                    if (nameSpan) {
                        const original = nameSpan.getAttribute('data-original') || nameSpan.textContent.trim();
                        nameSpan.setAttribute('data-original', original);

                        if (keyword) {
                            const escaped = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                            const regex = new RegExp('(' + escaped + ')', 'gi');
                            nameSpan.innerHTML = original.replace(regex, '<span class="highlight">$1</span>');
                        } else {
                            nameSpan.textContent = original;
                        }
                    }
                } else {
                    row.style.display = 'none';
                }
            });

            card.style.display = visibleInClass > 0 ? '' : 'none';
        });

        noResult.style.display = (keyword && totalVisible === 0) ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterSiswa);

    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        filterSiswa();
        searchInput.focus();
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/admin/index.blade.php ENDPATH**/ ?>


<?php $__env->startSection('title', 'Kelola Berita - Admin'); ?>

<?php $__env->startSection('content'); ?>

<div class="admin-container container-admin-limit">

    <!-- HERO SECTION -->
    <div class="hero-card">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-newspaper"></i>
            </div>
            <div>
                <h1 class="hero-title">Kelola Berita</h1>
                <p class="hero-subtitle mb-0">Tambah, ubah, dan hapus berita yang akan ditampilkan pada halaman Beranda.</p>
            </div>
        </div>
        <a href="<?php echo e(route('admin.berita.create')); ?>" class="hero-btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Berita
        </a>
    </div>

    <!-- NOTIFIKASI SUCCESS -->
    <?php if(session('success')): ?>
        <div class="alert-modern alert-success-modern mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <!-- SEARCH BOX -->
    <div class="search-box mb-4">
        <i class="bi bi-search search-icon"></i>
        <input
            type="text"
            id="searchBerita"
            class="search-input"
            placeholder="Cari judul berita..."
            autocomplete="off">
        <button type="button" id="clearSearch" class="clear-search" style="display:none;">
            <i class="bi bi-x-circle-fill"></i>
        </button>
    </div>

    <!-- TABEL DATA BERITA -->
    <div class="admin-card">
        <div class="admin-card-header">
            <i class="bi bi-list-ul"></i>
            <span>Daftar Berita</span>
            <span class="header-count"><?php echo e($beritas->count()); ?> berita</span>
        </div>

        <div class="admin-card-body admin-table">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 90px;">Gambar</th>
                            <th class="text-start">Judul</th>
                            <th style="width: 140px;">Tanggal</th>
                            <th style="width: 110px;">Status</th>
                            <th style="width: 110px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="beritaTableBody">
                        <?php $__empty_1 = true; $__currentLoopData = $beritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr data-judul="<?php echo e(strtolower($berita->judul)); ?>">
                                <td class="col-no"><?php echo e($index + 1); ?></td>

                                <td>
                                    <?php if($berita->gambar): ?>
                                        <img src="<?php echo e(asset('uploads/berita/'.$berita->gambar)); ?>" class="admin-photo admin-photo-square">
                                    <?php else: ?>
                                        <span class="avatar-initial-guru">
                                            <i class="bi bi-image"></i>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-start">
                                    <span class="guru-name-text"><?php echo e($berita->judul); ?></span>
                                </td>

                                <td>
                                    <?php echo e(\Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y')); ?>

                                </td>

                                <td>
                                    <?php if($berita->status == 'publish'): ?>
                                        <span class="status-badge status-publish">
                                            <i class="bi bi-check-circle-fill"></i> Publish
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-draft">
                                            <i class="bi bi-pencil-square"></i> Draft
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-end">
                                    <div class="aksi-group">
                                        <a href="<?php echo e(route('admin.berita.edit', $berita->id)); ?>" class="btn-edit" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="<?php echo e(route('admin.berita.destroy', $berita->id)); ?>"
                                              method="POST"
                                              class="aksi-form"
                                              onsubmit="return confirm('Hapus berita ini?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-delete" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state-inline">
                                        <i class="bi bi-inbox"></i>
                                        <p class="mb-0">Belum ada berita.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div id="noResult" class="empty-state-inline" style="display:none;">
                <i class="bi bi-search"></i>
                <p class="mb-0">Tidak ada berita dengan judul tersebut.</p>
            </div>
        </div>
    </div>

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

/* ===== CARD ===== */
.admin-card {
    border-radius: 16px;
    background: #fff;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    border: 1px solid rgba(0,0,0,0.04);
    margin-bottom: 32px;
}

.admin-card-header {
    padding: 16px 24px;
    font-weight: 700;
    background: linear-gradient(135deg, #9c3b3b, #7a2e2e);
    color: #fff;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.header-count {
    margin-left: auto;
    background: rgba(255,255,255,0.18);
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 12.5px;
    font-weight: 600;
}

.admin-card-body { padding: 28px; }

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
.search-input::placeholder { color: #aaa; }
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
.clear-search:hover { color: #9c3b3b; }
.highlight {
    background: #ffe9a8;
    border-radius: 3px;
    padding: 0 2px;
}

/* ===== TABEL ===== */
.admin-table { padding: 6px 8px 8px; }

.admin-table table {
    border-collapse: separate;
    border-spacing: 0;
}

.admin-table table thead th {
    background: #fbeaea;
    padding: 13px 56px;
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
    padding: 18px 16px;
    vertical-align: middle;
    font-size: 14px;
    text-align: center;
    color: #444;
}

.admin-table tbody tr {
    border-bottom: 1px solid #f2eeee;
    transition: background 0.15s ease;
}
.admin-table tbody tr:last-child { border-bottom: none; }
.admin-table tbody tr:nth-child(even) { background: #fcf8f8; }
.admin-table tbody tr:hover { background: #fbeaea; }

.col-no {
    color: #b3b3b3;
    font-weight: 600;
    font-size: 13px;
}

.guru-name-text {
    font-weight: 600;
    color: #2c2c2c;
    font-size: 14.5px;
}

.admin-photo-square {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid #f4dede;
    display: block;
    margin: 0 auto;
}

.avatar-initial-guru {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(156, 59, 59, 0.12);
    color: #9c3b3b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
    margin: 0 auto;
}

/* STATUS BADGE */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.status-publish {
    background: #eafaf1;
    color: #1e7e46;
}
.status-draft {
    background: #f5f5f5;
    color: #777;
}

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

/* EMPTY / NO RESULT */
.empty-state-inline {
    text-align: center;
    padding: 40px 20px;
}
.empty-state-inline i {
    font-size: 34px;
    color: #ccc;
    margin-bottom: 10px;
    display: block;
}
.empty-state-inline p {
    color: #888;
    font-size: 14px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .hero-card { flex-direction: column; align-items: flex-start; }
    .hero-btn-add { width: 100%; justify-content: center; }
}
@media (max-width: 576px) {
    .admin-card-body { padding: 20px 16px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchBerita');
    const clearBtn = document.getElementById('clearSearch');
    const noResult = document.getElementById('noResult');
    const rows = document.querySelectorAll('#beritaTableBody tr[data-judul]');

    function filterBerita() {
        const keyword = searchInput.value.toLowerCase().trim();
        clearBtn.style.display = keyword ? 'flex' : 'none';

        let totalVisible = 0;

        rows.forEach(function (row) {
            const judul = row.getAttribute('data-judul') || '';
            const titleSpan = row.querySelector('.guru-name-text');
            const isMatch = judul.includes(keyword);

            if (isMatch) {
                row.style.display = '';
                totalVisible++;

                if (titleSpan) {
                    const original = titleSpan.getAttribute('data-original') || titleSpan.textContent.trim();
                    titleSpan.setAttribute('data-original', original);

                    if (keyword) {
                        const escaped = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                        const regex = new RegExp('(' + escaped + ')', 'gi');
                        titleSpan.innerHTML = original.replace(regex, '<span class="highlight">$1</span>');
                    } else {
                        titleSpan.textContent = original;
                    }
                }
            } else {
                row.style.display = 'none';
            }
        });

        noResult.style.display = (keyword && totalVisible === 0 && rows.length > 0) ? 'block' : 'none';
    }

    if (rows.length > 0) {
        searchInput.addEventListener('input', filterBerita);
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            filterBerita();
            searchInput.focus();
        });
    }
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/admin/berita/index.blade.php ENDPATH**/ ?>
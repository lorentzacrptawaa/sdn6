

<?php $__env->startSection('title', 'Kelola Data Guru - Admin'); ?>

<?php $__env->startSection('content'); ?>

<div class="admin-container container-admin-limit">

    <!-- HERO SECTION -->
    <div class="hero-card mb-5">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-person-workspace"></i>
            </div>
            <div>
                <h1 class="hero-title">Kelola Data Guru</h1>
                <p class="hero-subtitle mb-0">Manajemen Data Guru SD Negeri</p>
            </div>
        </div>
    </div>

    <!-- NOTIFIKASI SUCCESS -->
    <?php if(session('success')): ?>
        <div class="alert-modern alert-success-modern mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <!-- =========================
     FORM TAMBAH GURU
    ========================== -->
    <div class="admin-card form-card mb-4">
        <div class="admin-card-header">
            <i class="bi bi-person-plus-fill"></i>
            <span>Tambah Guru Baru</span>
        </div>

        <div class="admin-card-body admin-form">
            <form action="<?php echo e(route('admin.guru.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="row g-4">

                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-image"></i> Foto Guru
                        </label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-person"></i> Nama Guru
                        </label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-upc-scan"></i> NIP
                        </label>
                        <input type="text" name="nip" class="form-control" placeholder="Masukkan NIP" required>
                    </div>

                </div>

                <div class="form-actions mt-4">
                    <button type="submit" class="admin-btn admin-btn-primary">
                        <i class="bi bi-plus-lg"></i> Tambah Guru
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- SEARCH BOX -->
    <div class="search-box mb-4">
        <i class="bi bi-search search-icon"></i>
        <input
            type="text"
            id="searchGuru"
            class="search-input"
            placeholder="Cari nama atau NIP guru..."
            autocomplete="off">
        <button type="button" id="clearSearch" class="clear-search" style="display:none;">
            <i class="bi bi-x-circle-fill"></i>
        </button>
    </div>

<!-- =========================
         TABEL DATA GURU
    ========================== -->
    <div class="admin-card">
        <div class="admin-card-header">
            <i class="bi bi-people-fill"></i>
            <span>Daftar Guru</span>
            <span class="header-count"><?php echo e($gurus->count()); ?> guru</span>
        </div>

        <div class="admin-card-body admin-table">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 64px;">Foto</th>
                            <th class="text-start">Nama Guru</th>
                            <th style="width: 190px;">NIP</th>
                            <th style="width: 110px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="guruTableBody">
                        <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr data-nama="<?php echo e(strtolower($guru->nama)); ?>" data-nip="<?php echo e(strtolower($guru->nip)); ?>">
                                <td class="col-no"><?php echo e($index + 1); ?></td>

                                <td>
                                    <?php if($guru->gambar): ?>
                                        <img src="<?php echo e(asset('storage/'.$guru->gambar)); ?>" class="admin-photo">
                                    <?php else: ?>
                                        <span class="avatar-initial-guru">
                                            <?php echo e(strtoupper(substr($guru->nama, 0, 1))); ?>

                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-start">
                                    <span class="guru-name-text"><?php echo e($guru->nama); ?></span>
                                </td>
                                <td>
                                    <span class="nip-badge"><?php echo e($guru->nip); ?></span>
                                </td>

                                <td class="text-end">
                                    <div class="aksi-group">
                                        <a href="<?php echo e(route('admin.guru.edit', $guru->id)); ?>" class="btn-edit" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="<?php echo e(route('admin.guru.destroy', $guru->id)); ?>"
                                              method="POST"
                                              class="aksi-form"
                                              onsubmit="return confirm('Yakin ingin menghapus guru ini?');">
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
                                <td colspan="5">
                                    <div class="empty-state-inline">
                                        <i class="bi bi-inbox"></i>
                                        <p class="mb-0">Belum ada data guru.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- PESAN TIDAK DITEMUKAN -->
            <div id="noResult" class="empty-state-inline" style="display:none;">
                <i class="bi bi-search"></i>
                <p class="mb-0">Tidak ada guru dengan nama/NIP tersebut.</p>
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

/* ===== FORM ===== */
.admin-form .form-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13.5px;
    font-weight: 600;
    color: #4a4a4a;
    margin-bottom: 8px;
}
.admin-form .form-label i {
    color: #9c3b3b;
    font-size: 14px;
}

.admin-form .form-control {
    width: 100%;
    border-radius: 10px;
    border: 1.5px solid #e5e5e5;
    padding: 10px 14px;
    font-size: 14.5px;
    background: #fafafa;
    transition: all 0.25s ease;
}
.admin-form .form-control::placeholder {
    color: #b3b3b3;
}
.admin-form .form-control:focus {
    border-color: #9c3b3b;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(156, 59, 59, 0.12);
    outline: none;
}
input[type="file"].form-control {
    padding: 8px 12px;
    cursor: pointer;
}

.form-actions {
    border-top: 1px solid #f0f0f0;
    padding-top: 20px;
}

/* ===== BUTTONS ===== */
.admin-btn {
    border: none;
    padding: 11px 26px;
    font-weight: 600;
    font-size: 14.5px;
    border-radius: 10px;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}
.admin-btn-primary {
    background: #9c3b3b;
    color: #fff;
    box-shadow: 0 4px 14px rgba(156, 59, 59, 0.3);
}
.admin-btn-primary:hover {
    background: #7a2e2e;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(156, 59, 59, 0.4);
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
    padding: 13px 16px;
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
    padding: 35px 50px;
    vertical-align: middle;
    font-size: 14px;
    text-align: center;
    color: #444;
    height: 62px;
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

.nip-badge {
    display: inline-block;
    background: #f5f5f5;
    color: #666;
    font-family: 'Courier New', monospace;
    font-size: 13px;
    letter-spacing: 0.3px;
    padding: 5px 12px;
    border-radius: 6px;
}

.admin-photo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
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
@media (max-width: 576px) {
    .admin-card-body { padding: 20px 16px; }
    .form-actions { text-align: center; }
    .admin-btn { width: 100%; justify-content: center; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchGuru');
    const clearBtn = document.getElementById('clearSearch');
    const noResult = document.getElementById('noResult');
    const rows = document.querySelectorAll('#guruTableBody tr[data-nama]');

    function filterGuru() {
        const keyword = searchInput.value.toLowerCase().trim();
        clearBtn.style.display = keyword ? 'flex' : 'none';

        let totalVisible = 0;

        rows.forEach(function (row) {
            const nama = row.getAttribute('data-nama') || '';
            const nip = row.getAttribute('data-nip') || '';
            const nameSpan = row.querySelector('.guru-name-text');
            const isMatch = nama.includes(keyword) || nip.includes(keyword);

            if (isMatch) {
                row.style.display = '';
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

        noResult.style.display = (keyword && totalVisible === 0 && rows.length > 0) ? 'block' : 'none';
    }

    if (rows.length > 0) {
        searchInput.addEventListener('input', filterGuru);
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            filterGuru();
            searchInput.focus();
        });
    }
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/admin/guru.blade.php ENDPATH**/ ?>
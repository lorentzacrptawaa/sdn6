

<?php $__env->startSection('title', 'Edit Guru - Admin'); ?>

<?php $__env->startSection('content'); ?>

<div class="admin-container container-admin-limit">

    <!-- HERO SECTION -->
    <div class="hero-card mb-5">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h1 class="hero-title">Edit Data Guru</h1>
                <p class="hero-subtitle mb-0">Perbarui informasi data guru.</p>
            </div>
        </div>
    </div>

    <!-- FORM EDIT GURU -->
    <div class="admin-card form-card mb-4">
        <div class="admin-card-header">
            <i class="bi bi-person-workspace"></i>
            <span>Form Edit Guru</span>
        </div>

        <div class="admin-card-body admin-form">

            <form action="<?php echo e(route('admin.guru.update', $guru->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="row g-4">

                    <!-- FOTO -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-image"></i> Foto Guru Saat Ini
                        </label>

                        <div class="mb-3">
                            <?php if($guru->gambar): ?>
                                <img src="<?php echo e(asset('storage/'.$guru->gambar)); ?>" class="admin-photo">
                            <?php else: ?>
                                <span class="avatar-initial-guru avatar-initial-lg">
                                    <?php echo e(strtoupper(substr($guru->nama, 0, 1))); ?>

                                </span>
                            <?php endif; ?>
                        </div>

                        <label class="form-label">
                            <i class="bi bi-upload"></i> Ganti Foto Baru
                        </label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="form-hint">Kosongkan jika tidak ingin mengganti foto.</small>
                    </div>

                    <!-- NAMA -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-person"></i> Nama Guru
                        </label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="<?php echo e(old('nama', $guru->nama)); ?>"
                               required>
                    </div>

                    <!-- NIP -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-upc-scan"></i> NIP
                        </label>
                        <input type="text"
                               name="nip"
                               class="form-control"
                               value="<?php echo e(old('nip', $guru->nip)); ?>"
                               required>
                    </div>

                </div>

                <div class="form-actions mt-4 d-flex justify-content-end gap-2">
                    <a href="<?php echo e(route('admin.guru.index')); ?>" class="admin-btn admin-btn-outline">
                        Kembali
                    </a>
                    <button type="submit" class="admin-btn admin-btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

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
.form-hint {
    display: block;
    margin-top: 6px;
    font-size: 12.5px;
    color: #999;
}

.form-actions {
    border-top: 1px solid #f0f0f0;
    padding-top: 20px;
}

/* FOTO GURU */
.admin-photo {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #f4dede;
    display: block;
}

.avatar-initial-guru {
    border-radius: 50%;
    background: rgba(156, 59, 59, 0.12);
    color: #9c3b3b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}
.avatar-initial-lg {
    width: 90px;
    height: 90px;
    font-size: 28px;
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
.admin-btn-outline {
    background: #fff;
    color: #9c3b3b;
    border: 1.5px solid #e5c9c9;
}
.admin-btn-outline:hover {
    background: #fbeaea;
    color: #7a2e2e;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 576px) {
    .admin-card-body { padding: 20px 16px; }
    .form-actions { flex-direction: column-reverse; }
    .admin-btn { width: 100%; justify-content: center; }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/admin/guru_edit.blade.php ENDPATH**/ ?>
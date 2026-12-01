

<?php $__env->startSection('title', 'Tambah Data Siswa'); ?>

<?php $__env->startSection('content'); ?>

<div class="admin-container container-admin-limit">

    <!-- HERO SECTION -->
    <div class="hero-card mb-5">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <div>
                <h1 class="hero-title">Tambah Data Siswa</h1>
                <p class="hero-subtitle mb-0">Daftarkan siswa baru ke sistem SD Negeri</p>
            </div>
        </div>
    </div>

    <!-- ERROR VALIDASI -->
    <?php if($errors->any()): ?>
        <div class="alert-modern alert-danger-modern mb-4">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                Mohon periksa kembali input di bawah ini.
                <ul class="mb-0 mt-1 ps-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH SISWA -->
    <div class="admin-card">
        <div class="admin-card-header">
            <i class="bi bi-person-vcard"></i>
            <span>Form Tambah Siswa</span>
        </div>

        <div class="admin-card-body admin-form">
            <form action="<?php echo e(route('admin.siswa.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="row g-4">

                    <!-- Nama -->
                    <div class="col-md-6">
                        <label for="nama" class="form-label">
                            <i class="bi bi-person"></i> Nama Siswa
                        </label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            class="form-control"
                            value="<?php echo e(old('nama')); ?>"
                            placeholder="Masukkan nama lengkap siswa"
                            required>
                    </div>

                    <!-- NIS -->
                    <div class="col-md-6">
                        <label for="nis" class="form-label">
                            <i class="bi bi-upc-scan"></i> NIS
                        </label>
                        <input
                            type="text"
                            id="nis"
                            name="nis"
                            class="form-control"
                            value="<?php echo e(old('nis')); ?>"
                            placeholder="Masukkan Nomor Induk Siswa"
                            required>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="col-md-6">
                        <label for="gender" class="form-label">
                            <i class="bi bi-gender-ambiguous"></i> Jenis Kelamin
                        </label>
                        <select
                            id="gender"
                            name="gender"
                            class="form-control"
                            required>
                            <option value="">-- Pilih Gender --</option>
                            <option value="L" <?php echo e(old('gender') == 'L' ? 'selected' : ''); ?>>
                                Laki-laki
                            </option>
                            <option value="P" <?php echo e(old('gender') == 'P' ? 'selected' : ''); ?>>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <!-- Kelas -->
                    <div class="col-md-6">
                        <label for="kelas" class="form-label">
                            <i class="bi bi-diagram-3"></i> Kelas
                        </label>
                        <input
                            type="text"
                            id="kelas"
                            name="kelas"
                            class="form-control"
                            value="<?php echo e(old('kelas')); ?>"
                            placeholder="Contoh: 5A"
                            required>
                    </div>

                </div>

                <div class="form-actions mt-5 d-flex justify-content-end gap-2">
                    <a href="<?php echo e(route('admin.siswa.index')); ?>" class="admin-btn admin-btn-outline">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="admin-btn admin-btn-primary">
                        <i class="bi bi-check2-circle"></i> Simpan Data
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
    max-width: 1000px;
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
    align-items: flex-start;
    gap: 12px;
    padding: 14px 20px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
}
.alert-danger-modern {
    background: #fdecec;
    border: 1px solid #f3b8b8;
    color: #a12626;
}
.alert-danger-modern i { font-size: 18px; margin-top: 2px; }
.alert-danger-modern ul { padding-left: 18px; }

/* ===== CARD ===== */
.admin-card {
    border-radius: 16px;
    background: #fff;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    border: 1px solid rgba(0,0,0,0.04);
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
.admin-card-header i {
    font-size: 18px;
}

.admin-card-body { padding: 28px; }

/* ===== FORM ===== */
.admin-form .form-label {
    font-weight: 600;
    font-size: 13.5px;
    color: #4a4a4a;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.admin-form .form-label i {
    color: #9c3b3b;
    font-size: 14px;
}

.admin-form .form-control {
    width: 100%;
    border-radius: 10px;
    padding: 10px 14px;
    border: 1.5px solid #e5e5e5;
    font-size: 14.5px;
    transition: all 0.25s ease;
    background: #fafafa;
}

.admin-form .form-control:focus {
    border-color: #9c3b3b;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(156, 59, 59, 0.12);
    outline: none;
}

.admin-form .form-control::placeholder {
    color: #b3b3b3;
}

/* ===== BUTTONS ===== */
.form-actions {
    border-top: 1px solid #f0f0f0;
    padding-top: 20px;
}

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
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/admin/create.blade.php ENDPATH**/ ?>
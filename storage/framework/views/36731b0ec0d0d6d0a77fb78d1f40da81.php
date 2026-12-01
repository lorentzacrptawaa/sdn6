

<?php $__env->startSection('title', 'Edit Berita - Admin'); ?>

<?php $__env->startSection('content'); ?>

<div class="admin-container container-admin-limit">

    <!-- HERO SECTION -->
    <div class="hero-card mb-5">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h1 class="hero-title">Edit Berita</h1>
                <p class="hero-subtitle mb-0">Perbarui informasi berita yang telah dipublikasikan.</p>
            </div>
        </div>
    </div>

    <!-- ERROR -->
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

    <!-- FORM EDIT BERITA -->
    <div class="admin-card form-card mb-4">
        <div class="admin-card-header">
            <i class="bi bi-newspaper"></i>
            <span>Detail Berita</span>
        </div>

        <div class="admin-card-body admin-form">
            <form action="<?php echo e(route('admin.berita.update', $berita->id)); ?>"
                  method="POST"
                  enctype="multipart/form-data">

                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="row g-4">

                    <!-- Judul -->
                    <div class="col-md-8">
                        <label class="form-label">
                            <i class="bi bi-card-text"></i> Judul Berita
                        </label>
                        <input type="text"
                               name="judul"
                               value="<?php echo e(old('judul', $berita->judul)); ?>"
                               class="form-control"
                               placeholder="Masukkan judul berita"
                               required>
                    </div>

                    <!-- Tanggal -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-calendar3"></i> Tanggal
                        </label>
                        <input type="date"
                               name="tanggal"
                               value="<?php echo e(old('tanggal', \Carbon\Carbon::parse($berita->tanggal)->format('Y-m-d'))); ?>"
                               class="form-control"
                               required>
                    </div>

                    <!-- Status -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-toggle-on"></i> Status
                        </label>
                        <select name="status" class="form-control" required>
                            <option value="draft" <?php echo e(old('status', $berita->status) == 'draft' ? 'selected' : ''); ?>>
                                Draft
                            </option>
                            <option value="publish" <?php echo e(old('status', $berita->status) == 'publish' ? 'selected' : ''); ?>>
                                Publish
                            </option>
                        </select>
                    </div>

                    <!-- Gambar -->
                    <div class="col-md-8">
                        <label class="form-label">
                            <i class="bi bi-image"></i> Gambar Berita
                        </label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="form-hint">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>

                    <?php if($berita->gambar): ?>
                    <div class="col-12">
                        <label class="form-label d-block">
                            <i class="bi bi-file-earmark-image"></i> Gambar Saat Ini
                        </label>
                        <img src="<?php echo e(asset('uploads/berita/'.$berita->gambar)); ?>" class="current-image-preview">
                    </div>
                    <?php endif; ?>

                    <!-- Pemisah -->
                    <div class="col-12">
                        <div class="section-divider">
                            <span>ISI BERITA</span>
                        </div>
                    </div>

                    <!-- Isi -->
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-text-paragraph"></i> Konten
                        </label>
                        <textarea name="isi"
                                  rows="8"
                                  class="form-control"
                                  placeholder="Tulis isi berita di sini..."><?php echo e(old('isi', $berita->isi ?? '')); ?></textarea>
                    </div>

                </div>

                <div class="form-actions mt-4 d-flex justify-content-end gap-2">
                    <a href="<?php echo e(route('admin.berita.index')); ?>" class="admin-btn admin-btn-outline">
                        Batal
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

.admin-form .form-control,
.admin-form .form-select{
    margin-bottom: 8px;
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
select.form-control {
    cursor: pointer;
}
.form-hint {
    display: block;
    margin-top: 6px;
    font-size: 12.5px;
    color: #999;
}

.current-image-preview {
    max-width: 220px;
    border-radius: 10px;
    border: 2px solid #f4dede;
    display: block;
}

.section-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 6px 0;
}
.section-divider::before,
.section-divider::after {
    content: '';
    flex: 1;
    border-top: 1px dashed #e3caca;
}
.section-divider span {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.4px;
    color: #9c3b3b;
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
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/admin/berita/edit.blade.php ENDPATH**/ ?>
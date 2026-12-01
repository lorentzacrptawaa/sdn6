

<?php $__env->startSection('title','Cek Status Kelulusan'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<section class="cek-hero position-relative overflow-hidden">
  <div class="hero-dots"></div>
  <div class="container position-relative text-center text-white py-5">
    <span class="eyebrow-badge mb-3 d-inline-block">Pengumuman</span>
    <h1 class="cek-title mb-2">Cek Status Kelulusan</h1>
    <p class="cek-tagline mx-auto mb-0">
      Masukkan nomor HP dan nama siswa untuk melihat hasil seleksi.
    </p>
  </div>
</section>

<section class="cek-content py-5">
  <div class="container" style="max-width: 560px;">

    <?php if(session('gagal')): ?>
      <div class="alert-cek alert-cek-danger">
        <i class="bi bi-x-circle-fill me-2"></i><?php echo e(session('gagal')); ?>

      </div>
    <?php endif; ?>

    <?php if(session('belum')): ?>
      <div class="alert-cek alert-cek-warning">
        <i class="bi bi-hourglass-split me-2"></i><?php echo e(session('belum')); ?>

      </div>
    <?php endif; ?>

    <?php if(isset($pendaftaran)): ?>
      <?php $diterima = strtolower($pendaftaran->status) === 'diterima'; ?>

      <div class="hasil-card <?php echo e($diterima ? 'hasil-diterima' : 'hasil-tidak'); ?>">
        <i class="bi <?php echo e($diterima ? 'bi-check-circle-fill' : 'bi-info-circle-fill'); ?> hasil-icon"></i>

        <p class="hasil-label mb-1">Nama Siswa</p>
        <h4 class="fw-bold mb-3"><?php echo e($pendaftaran->nama); ?></h4>

        <p class="hasil-label mb-1">Status Seleksi</p>
        <h2 class="fw-bold mb-0"><?php echo e($pendaftaran->status); ?></h2>

        <?php if(!is_null($pendaftaran->skor_akhir)): ?>
          <p class="hasil-skor mt-2 mb-0">Skor akhir: <?php echo e(number_format($pendaftaran->skor_akhir, 2, ',', '.')); ?></p>
        <?php endif; ?>

        <?php if($diterima): ?>
          <div class="berkas-pemberitahuan mt-4 text-start">
            <div class="berkas-header"><i class="bi bi-megaphone-fill me-2"></i>Selamat, Anda Diterima!</div>
            <p class="mb-2">Bawa berkas berikut ke sekolah untuk registrasi:</p>
            <ul class="mb-0">
              <li>Fotokopi Akte Kelahiran</li>
              <li>Fotokopi Kartu Keluarga (KK)</li>
              <li>Fotokopi KTP Orang Tua/Wali</li>
            </ul>
          </div>
        <?php else: ?>
          <div class="pesan-ditolak mt-3">
            <i class="bi bi-info-circle-fill me-2"></i>
            Mohon maaf, coba cek kembali nanti.
          </div>
        <?php endif; ?>
      </div>

      <div class="text-center mt-3">
        <a href="<?php echo e(route('hasil-seleksi.index')); ?>" class="cek-lagi-link">
          <i class="bi bi-arrow-counterclockwise me-1"></i>Cek nomor lain
        </a>
      </div>
    <?php else: ?>
      <form action="<?php echo e(route('hasil-seleksi.cek')); ?>" method="POST" class="cek-form mt-4">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
          <label for="no_hp" class="form-label fw-semibold">Nomor HP</label>
          <input type="text" name="no_hp" id="no_hp"
                 class="form-control cek-input <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                 value="<?php echo e(old('no_hp')); ?>" placeholder="Contoh: 081234567890">
          <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-4">
          <label for="nama" class="form-label fw-semibold">Nama Siswa</label>
          <input type="text" name="nama" id="nama"
                 class="form-control cek-input <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                 value="<?php echo e(old('nama')); ?>" placeholder="Sesuai data pendaftaran">
          <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <button type="submit" class="btn cek-btn-submit w-100 fw-semibold py-2 rounded-pill">
          <i class="bi bi-search me-2"></i>Cek Status
        </button>
      </form>
    <?php endif; ?>

  </div>
</section>

<style>
  :root {
    --brand: #9c3b3b;
    --brand-dark: #6b2a2a;
    --brand-light: #f7ebeb;
    --muted: #8a7a7a;
  }

  .cek-hero, .cek-content { font-family: 'Poppins', sans-serif; }

  .cek-hero {
    background: linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
    padding-top: 20px;
    padding-bottom: 50px;
  }

  .hero-dots {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255,255,255,0.08) 1.5px, transparent 1.5px);
    background-size: 24px 24px;
    pointer-events: none;
  }

  .eyebrow-badge {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.3);
    padding: 5px 16px;
    border-radius: 999px;
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 600;
  }

  .cek-title { font-weight: 800; font-size: clamp(1.6rem, 4vw, 2.4rem); }
  .cek-tagline { max-width: 420px; opacity: 0.9; }

  .cek-form {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(107,42,42,0.12);
    padding: 28px;
    margin-top: -60px;
    position: relative;
    z-index: 2;
  }

  .cek-input {
    border: 1.5px solid #f1e4e4;
    border-radius: 12px;
    padding: 10px 14px;
  }

  .cek-input:focus {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(156,59,59,0.12);
  }

  .cek-btn-submit {
    background: var(--brand);
    color: #fff;
    border: none;
    transition: 0.2s ease;
  }

  .cek-btn-submit:hover {
    background: var(--brand-dark);
    color: #fff;
  }

 .alert-cek {
    border-radius: 14px;
    padding: 14px 18px;
    font-weight: 500;
    margin-top: 0;
    margin-bottom: 20px;
    position: relative;
    z-index: 2;
  }

  .alert-cek-danger {
    background: #fdecea;
    color: #9c3b3b;
    border: 1px solid #f3c2c2;
  }

  .alert-cek-warning {
    background: #fff8e6;
    color: #8a6a1e;
    border: 1px solid #f0dfa8;
  }

  .hasil-card {
    border-radius: 20px;
    padding: 28px;
    text-align: center;
    margin-top: 20px;
    position: relative;
    z-index: 2;
    box-shadow: 0 15px 40px rgba(107,42,42,0.12);
  }

  .hasil-diterima {
    background: linear-gradient(135deg, #eafaf0, #ffffff);
    border: 1.5px solid #b6e6c8;
  }

  .hasil-diterima h2 { color: #1e8a4c; }
  .hasil-diterima .hasil-icon { color: #1e8a4c; font-size: 2.4rem; }

  .hasil-tidak {
    background: linear-gradient(135deg, var(--brand-light), #ffffff);
    border: 1.5px solid #e6c8c8;
  }

  .hasil-tidak h2 { color: var(--brand); }
  .hasil-tidak .hasil-icon { color: var(--brand); font-size: 2.4rem; }

  .hasil-label {
    color: var(--muted);
    font-size: 0.82rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .hasil-skor { color: var(--muted); font-size: 0.9rem; }

  .berkas-pemberitahuan {
    background: #fffaf0;
    border: 1px solid #ead7a7;
    border-radius: 15px;
    padding: 18px 20px;
    color: #5f4b22;
  }

  .berkas-header {
    color: var(--brand);
    font-weight: 700;
    font-size: 1rem;
    margin-bottom: 10px;
  }

  .berkas-pemberitahuan p { font-size: 0.92rem; line-height: 1.6; }
  .berkas-pemberitahuan ul { padding-left: 1.4rem; }
  .berkas-pemberitahuan li { margin-bottom: 6px; font-size: 0.92rem; }

  .pesan-ditolak {
    background: #fdecea;
    border: 1px solid #f3c2c2;
    color: var(--brand);
    border-radius: 12px;
    padding: 12px 15px;
    font-size: 0.9rem;
  }

  .cek-lagi-link {
    color: var(--brand);
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
  }

  .cek-lagi-link:hover { color: var(--brand-dark); }

  @media (max-width: 575px) {
    .cek-form, .hasil-card, .alert-cek { margin-top: -40px; }
  }
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/hasilseleksi.blade.php ENDPATH**/ ?>
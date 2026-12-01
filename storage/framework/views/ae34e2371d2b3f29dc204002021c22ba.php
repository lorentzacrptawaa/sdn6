

<?php $__env->startSection('title','SD Negeri - Beranda'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

  <!-- ================================
       🏫 HERO SECTION
  ================================= -->
  <section class="hero-beranda position-relative overflow-hidden">
    <div class="hero-dots"></div>
    <div class="container position-relative text-center text-white py-5">
      <span class="eyebrow-badge mb-3 d-inline-block">Sekolah Dasar</span>
      <h1 class="hero-title mb-3">SD NEGERI 6 TONDANO</h1>
      <p class="hero-tagline mx-auto mb-4">
        Anak Indonesia Berakhlak, Berilmu, dan Berbudaya.
      </p>
      <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
        <a href="<?php echo e(route('pendaftaran.index')); ?>" class="btn btn-cta-primary px-4 py-2 rounded-pill fw-semibold">
          <i class="bi bi-pencil-square me-2"></i>Daftar Sekarang
        </a>
      </div>

      <!-- ================================
           📢 BANNER PENGUMUMAN HASIL SELEKSI
      ================================= -->
      <?php if($sudahAdaPengumuman ?? false): ?>
      <div class="pengumuman-bar mt-4 d-inline-flex align-items-center justify-content-center mx-auto">
        <a href="<?php echo e(route('hasil-seleksi.index')); ?>" class="btn btn-sm pengumuman-btn fw-semibold rounded-pill px-3">
          Cek Hasil Seleksi <i class="bi bi-arrow-right-short"></i>
        </a>
      </div>
      <?php endif; ?>
    </div>

    <!-- Stat Strip mengambang -->
    <div class="container position-relative">
      <div class="stat-strip">
        <div class="stat-strip-item">
          <div class="stat-strip-value">1970</div>
          <div class="stat-strip-label">Tahun Berdiri</div>
        </div>
        <div class="stat-strip-divider"></div>
        <div class="stat-strip-item">
          <div class="stat-strip-value">101</div>
          <div class="stat-strip-label">Siswa Aktif</div>
        </div>
        <div class="stat-strip-divider"></div>
        <div class="stat-strip-item">
          <div class="stat-strip-value">9</div>
          <div class="stat-strip-label">Guru</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================================
       👨‍🏫 SAMBUTAN KEPALA SEKOLAH
  ================================= -->
  <section id="sambutan" class="py-5 sambutan-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-md-4 text-center">
          <div class="foto-frame mx-auto">
            <img src="<?php echo e(asset('images/kepsek.jpeg')); ?>" alt="Kepala Sekolah" class="img-fluid">
          </div>
        </div>
        <div class="col-md-8">
          <i class="bi bi-quote quote-icon"></i>
          <p class="sambutan-text">
            Puji dan syukur mari kita panjatkan kehadirat Tuhan Yang Maha Esa yang senantiasa dengan kasih dan sayangnya banyak memberikan nikmat kepada kita semua.
            Pendidikan adalah pilar utama dalam membentuk generasi penerus bangsa yang unggul, cerdas, dan berakhlak mulia.
          </p>
          <div class="mt-4">
            <h2 class="fw-bold mb-0" style="color:#9c3b3b; font-size:1.3rem;">Mareska M. Paoki, S.Pd</h2>
            <p class="text-muted mb-0 small">Kepala Sekolah SD N 6 Tondano</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================================
       🏫 PROFIL SEKOLAH
  ================================= -->
  <section id="profil" class="profil-sekolah py-5 position-relative overflow-hidden">
    <div class="bg-profil-merah"></div>
    <div class="container position-relative">
      <div class="row align-items-center g-4">
        <div class="col-md-4">
          <h2 class="fw-bold mb-3" style="color:#9c3b3b;">Tentang Sekolah</h2>
          <p>
            SD N 6 Tondano berkomitmen menciptakan lingkungan belajar yang nyaman, aktif, dan menyenangkan untuk mendukung perkembangan siswa secara optimal.
          </p>
        </div>

        <!-- 🏫 SEJARAH SEKOLAH -->
        <div class="col-md-8">
          <div class="row align-items-center g-4">
            <div class="col-md-6 text-center">
              <div class="image-frame">
                <img src="<?php echo e(asset('images/sekolah.jpeg')); ?>" alt="Gedung Sekolah" class="img-fluid rounded-4 shadow">
              </div>
            </div>
            <div class="col-md-6">
              <h4 class="fw-bold text-dark">Sejarah Sekolah</h4>
              <p class="mb-0">
               SD NEGERI 6 TONDANO merupakan salah satu sekolah jenjang SD berstatus Negeri yang berada di wilayah Kec. Tondano Timur, Kab. Minahasa, Sulawesi Utara. SD NEGERI 6 TONDANO didirikan pada tanggal 1 Januari 1970 dengan Nomor SK Pendirian yang berada dalam naungan Kementerian Pendidikan dan Kebudayaan. Dalam kegiatan pembelajaran, sekolah yang memiliki 101 siswa ini dibimbing oleh guru-guru yang profesional di bidangnya. Kepala Sekolah SD NEGERI 6 TONDANO saat ini adalah Mareska M. Paoki S,Pd.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================================
     📰 BERITA
================================= -->
<section id="berita-agenda" class="py-5 position-relative overflow-hidden">
  <div class="bg-shape"></div>
  <div class="container position-relative">
    <span class="eyebrow-label d-block text-center mb-2">Update Terkini</span>
    <h2 class="fw-bold text-center mb-5" style="color:#9c3b3b;">Berita</h2>

    <div class="row g-4">

 <!-- ================================
     📰 BERITA 
================================= -->
<section id="berita-agenda" class="py-5">
  <div class="container">
    <span class="eyebrow-label d-block mb-2">Info Sekolah</span>
    <h2 class="fw-bold mb-4" style="color:#9c3b3b;">Berita</h2>
  </div>

  <div class="berita-marquee-wrap">
    <div class="berita-marquee-track">

        <?php if($beritaUtama): ?>
        <a href="#" class="berita-mini-card text-decoration-none">
            <div class="berita-mini-img">
                <img src="<?php echo e(asset('uploads/berita/' . $beritaUtama->gambar)); ?>"
                     alt="<?php echo e($beritaUtama->judul); ?>">
                <span class="berita-mini-tag">Terbaru</span>
            </div>
            <div class="berita-mini-body">
                <h6 class="berita-mini-judul"><?php echo e($beritaUtama->judul); ?></h6>
                <small class="berita-mini-tanggal">
                    <i class="bi bi-calendar3 me-1"></i>
                    <?php echo e(\Carbon\Carbon::parse($beritaUtama->tanggal)->translatedFormat('d F Y')); ?>

                </small>
            </div>
        </a>
        <?php endif; ?>

        <?php $__currentLoopData = $beritaLain; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="#" class="berita-mini-card text-decoration-none">
            <div class="berita-mini-img">
                <?php if($item->gambar): ?>
                <img src="<?php echo e(asset('uploads/berita/' . $item->gambar)); ?>" alt="<?php echo e($item->judul); ?>">
                <?php else: ?>
                <div class="berita-mini-noimg"><i class="bi bi-newspaper"></i></div>
                <?php endif; ?>
            </div>
            <div class="berita-mini-body">
                <h6 class="berita-mini-judul"><?php echo e($item->judul); ?></h6>
                <small class="berita-mini-tanggal">
                    <i class="bi bi-calendar3 me-1"></i>
                    <?php echo e(\Carbon\Carbon::parse($item->tanggal)->translatedFormat('d - m - Y')); ?>

                </small>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($beritaUtama): ?>
        <a href="#" class="berita-mini-card text-decoration-none" aria-hidden="true">
            <div class="berita-mini-img">
                <img src="<?php echo e(asset('uploads/berita/' . $beritaUtama->gambar)); ?>" alt="">
                <span class="berita-mini-tag">Terbaru</span>
            </div>
            <div class="berita-mini-body">
                <h6 class="berita-mini-judul"><?php echo e($beritaUtama->judul); ?></h6>
                <small class="berita-mini-tanggal">
                    <i class="bi bi-calendar3 me-1"></i>
                    <?php echo e(\Carbon\Carbon::parse($beritaUtama->tanggal)->translatedFormat('d F Y')); ?>

                </small>
            </div>
        </a>
        <?php endif; ?>

        <?php $__currentLoopData = $beritaLain; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="#" class="berita-mini-card text-decoration-none" aria-hidden="true">
            <div class="berita-mini-img">
                <?php if($item->gambar): ?>
                <img src="<?php echo e(asset('uploads/berita/' . $item->gambar)); ?>" alt="">
                <?php else: ?>
                <div class="berita-mini-noimg"><i class="bi bi-newspaper"></i></div>
                <?php endif; ?>
            </div>
            <div class="berita-mini-body">
                <h6 class="berita-mini-judul"><?php echo e($item->judul); ?></h6>
                <small class="berita-mini-tanggal">
                    <i class="bi bi-calendar3 me-1"></i>
                    <?php echo e(\Carbon\Carbon::parse($item->tanggal)->translatedFormat('d - m - Y')); ?>

                </small>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
  </div>
</section>


  <!-- ================================
       🖼️ GALLERY
  ================================= -->
  <section id="gallery" class="gallery py-5 bg-light">
    <div class="container text-center">
      <h2 class="fw-bold mb-5" style="color:#9c3b3b;">Gallery</h2>
      <div class="gallery-grid">

    <?php $__empty_1 = true; $__currentLoopData = $galeries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <div class="gallery-item">

            <img src="<?php echo e(asset('uploads/galery/' . $galery->gambar)); ?>"
                 alt="<?php echo e($galery->judul); ?>">

            <div class="overlay">
                <div class="text">
                    <?php echo e($galery->judul); ?>

                </div>
            </div>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <p>Belum ada gambar galeri.</p>

    <?php endif; ?>

</div>
    </div>
  </section>

  <!-- ================================
       ✨ STYLING
  ================================= -->
  <style>
    :root {
      --brand: #9c3b3b;
      --brand-dark: #6b2a2a;
      --brand-light: #f7ebeb;
      --gold: #c99a4e;
      --ink: #2f2a28;
      --muted: #8a7a7a;
    }

    #sambutan, #profil, #berita-agenda, #gallery, .hero-beranda, .pengumuman-bar {
      font-family: 'Poppins', sans-serif;
    }

    /* === BANNER PENGUMUMAN === */
    .pengumuman-bar {
      animation: pengumuman-fade 0.4s ease;
    }

    .pengumuman-btn {
      background: #fff;
      color: var(--brand-dark);
      transition: 0.2s ease;
      white-space: nowrap;
    }

    .pengumuman-btn:hover {
      background: var(--brand);
      color: #fff;
    }

    @keyframes pengumuman-fade {
      from { opacity: 0; transform: translateY(-8px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* === HERO === */
    .hero-beranda {
      background: linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
      padding-top: 30px;
      padding-bottom: 70px;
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

    .hero-title {
      font-weight: 800;
      font-size: clamp(2rem, 5vw, 3.2rem);
      letter-spacing: -0.02em;
    }

    .hero-tagline {
      font-size: 1.15rem;
      max-width: 520px;
      opacity: 0.9;
    }

    .btn-cta-primary {
      background: #fff;
      color: var(--brand);
      border: none;
      transition: 0.25s ease;
    }

    .btn-cta-primary:hover {
      background: var(--gold);
      color: #fff;
      transform: translateY(-2px);
    }

    .btn-cta-outline {
      background: transparent;
      color: #fff;
      border: 1.5px solid rgba(255,255,255,0.6);
      transition: 0.25s ease;
    }

    .btn-cta-outline:hover {
      background: rgba(255,255,255,0.15);
      color: #fff;
      border-color: #fff;
    }

    /* === STAT STRIP === */
    .stat-strip {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 15px 40px rgba(107,42,42,0.25);
      padding: 24px 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 10px;
      margin-bottom: -60px;
      position: relative;
      z-index: 2;
    }

    .stat-strip-item {
      flex: 1;
      text-align: center;
      padding: 0 12px;
    }

    .stat-strip-value {
      font-size: 1.7rem;
      font-weight: 800;
      color: var(--brand);
      line-height: 1.1;
    }

    .stat-strip-label {
      font-size: 0.78rem;
      color: var(--muted);
      margin-top: 2px;
    }

    .stat-strip-divider {
      width: 1px;
      height: 40px;
      background: #f1e4e4;
    }

    /* === SAMBUTAN === */
    .sambutan-section {
      padding-top: 100px;
    }

    .foto-frame {
      width: 220px;
      height: 220px;
      border-radius: 50%;
      overflow: hidden;
      border: 6px solid var(--brand-light);
      box-shadow: 0 10px 30px rgba(156,59,59,0.15);
    }

    .foto-frame img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .quote-icon {
      font-size: 2.2rem;
      color: var(--gold);
      opacity: 0.6;
      line-height: 1;
    }

    .sambutan-text {
      font-size: 1.05rem;
      color: var(--ink);
      line-height: 1.7;
    }

    #profil .container {
      position: relative;
      z-index: 1;
    }

    .eyebrow-label {
      color: var(--gold);
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }

    /* === GAYA GAMBAR SEKOLAH === */
    .image-frame {
      position: relative;
      display: inline-block;
      padding: 10px;
      border-radius: 20px;
      background: linear-gradient(135deg, #fff5f5, #ffffff);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .image-frame:hover {
      transform: translateY(-5px);
    }

    .image-frame img {
      border-radius: 16px;
      transition: transform 0.3s ease;
    }

    .image-frame:hover img {
      transform: scale(1.03);
    }

    #berita-agenda .container { position: relative; z-index: 1; }

/* === BERITA MARQUEE === */
.berita-marquee-wrap {
  overflow: hidden;
  position: relative;
  -webkit-mask-image: linear-gradient(90deg, transparent, #000 5%, #000 95%, transparent);
          mask-image: linear-gradient(90deg, transparent, #000 5%, #000 95%, transparent);
}

.berita-marquee-track {
  display: flex;
  gap: 20px;
  width: max-content;
  animation: berita-scroll 30s linear infinite;
  padding: 4px 0 12px;
}

.berita-marquee-wrap:hover .berita-marquee-track {
  animation-play-state: paused;
}

@keyframes berita-scroll {
  from { transform: translateX(0); }
  to   { transform: translateX(-50%); }
}

.berita-mini-card {
  flex: 0 0 280px;
  background: #fff;
  border-radius: 16px;
  overflow: hidden;
  border: 1px solid #f1e4e4;
  box-shadow: 0 4px 14px rgba(156,59,59,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.berita-mini-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 24px rgba(156,59,59,0.16);
}

.berita-mini-img {
  position: relative;
  height: 150px;
}

.berita-mini-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.berita-mini-noimg {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--brand-light);
  color: var(--brand);
  font-size: 1.6rem;
}

.berita-mini-tag {
  position: absolute;
  top: 10px;
  left: 10px;
  background: var(--brand);
  color: #fff;
  font-size: 0.65rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  padding: 3px 10px;
  border-radius: 999px;
}

.berita-mini-body {
  padding: 14px 16px;
}

.berita-mini-judul {
  font-weight: 700;
  color: var(--ink);
  font-size: 0.92rem;
  line-height: 1.35;
  margin-bottom: 6px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.berita-mini-tanggal {
  color: var(--muted);
  font-size: 0.78rem;
}

    /* === GALLERY === */
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .gallery-item {
      position: relative;
      overflow: hidden;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      background-color: #fff;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .gallery-item img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 16px;
      transition: transform 0.4s ease;
    }

    .gallery-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .gallery-item:hover img { transform: scale(1.08); }

    .overlay {
      position: absolute;
      inset: 0;
      background: rgba(156, 59, 59, 0.75);
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: opacity 0.4s ease;
      border-radius: 16px;
    }

    .gallery-item:hover .overlay { opacity: 1; }

    .overlay .text {
      color: #fff;
      font-weight: 600;
      font-size: 1.1rem;
      background: rgba(255, 255, 255, 0.15);
      padding: 6px 12px;
      border-radius: 8px;
      backdrop-filter: blur(4px);
    }

    /* === RESPONSIVE === */
    @media (max-width: 767px) {
      .berita-card { flex-direction: column; }
      .berita-img-wrap { flex: none; height: 200px; }
      .stat-strip { flex-wrap: wrap; margin-bottom: -40px; }
      .stat-strip-divider { display: none; }
      .stat-strip-item { flex: 1 1 30%; }
      .sambutan-section { padding-top: 70px; }
      .pengumuman-bar { flex-direction: column; }
    }
  </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/home.blade.php ENDPATH**/ ?>
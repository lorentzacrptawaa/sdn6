<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo $__env->yieldContent('title','SD Negeri'); ?></title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Custom site CSS -->
  <link href="<?php echo e(asset('css/site.css')); ?>" rel="stylesheet">

  <?php echo $__env->yieldPushContent('styles'); ?>

  <style>
/* ===== Navbar ===== */
.navbar {
  background-color: #9c3b3b;
  padding-top: 10px;
  padding-bottom: 20px;
  box-shadow: 0 2px 16px rgba(0,0,0,0.12);
}

.navbar-brand {
  display: flex;
  align-items: center;
  gap: 10px;
}

.navbar-brand img {
  border-radius: 6px;
}

.brand-text {
  display: flex;
  flex-direction: column;
  line-height: 1.15;
}

.brand-text .brand-main {
  font-size: 1rem;
  font-weight: 700;
  color: #fff;
}

.brand-text .brand-sub {
  font-size: 0.7rem;
  font-weight: 400;
  color: rgba(255,255,255,0.75);
  letter-spacing: 0.03em;
}

.navbar .nav-link {
  position: relative;
  color: rgba(255,255,255,0.9) !important;
  font-weight: 600;
  font-size: 0.92rem;
  padding: 8px 14px !important;
  margin: 0 2px;
  border-radius: 999px;
  transition: 0.25s ease;
}

.navbar .nav-link:hover {
  color: #fff !important;
  background: rgba(255,255,255,0.12);
}

.navbar .nav-link.active {
  color: #fff !important;
  background: rgba(255,255,255,0.18);
}

.navbar .nav-link.active::after {
  content: "";
  position: absolute;
  left: 14px;
  right: 14px;
  bottom: 3px;
  height: 2px;
  background: #ffd700;
  border-radius: 2px;
}

.navbar-toggler {
  border: none;
  box-shadow: none !important;
}

@media (max-width: 991px) {
  .navbar-collapse {
    background: #8a3434;
    border-radius: 14px;
    margin-top: 12px;
    padding: 10px 14px;
  }

  .navbar .nav-link {
    margin: 3px 0;
  }

  .navbar .nav-link.active::after {
    display: none;
  }

  .navbar .nav-item.ms-lg-3 {
    margin-top: 8px;
  }
}

/* Dropdown styling */
.dropdown-menu .dropdown-item {
  color: #9c3b3b;
  font-weight: 500;
  transition: 0.3s;
}

.dropdown-menu .dropdown-item:hover {
  background-color: #f5e6e6;
  color: #7a2e2e;
  font-weight: bold;
}

/* Footer */
footer {
  background: #9c3b3b;
  color: white;
  text-align: center;
  padding: 20px 0;
  margin-top: 60px;
  font-weight: bold;
}

    /* Hero */
    .hero-siswa {
      position: relative;
      background-image: linear-gradient(135deg, rgba(156,59,59,0.92), rgba(122,46,46,0.92)), url("/images/school-bg.jpg");
      background-repeat: no-repeat;
      background-position: center;
      background-size: cover;
      color: white;
      text-align: center;
      padding: 120px 20px 80px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero-siswa h1 {
      font-size: 48px;
      font-weight: 700;
    }

    .hero-siswa p {
      font-size: 20px;
      margin-top: 10px;
    }

    /* Main content */
    main {
      min-height: 80vh;
    }

/* Admin button style */
.btn-admin {
  background-color: #7a2e2e;
  color: white !important;
  font-weight: bold;
  transition: 0.3s;
}

.btn-admin:hover {
  background-color: #5e2323;
  color: white !important;
}
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" width="46" height="50" class="d-inline-block align-text-top">
        <span class="brand-text">
          <span class="brand-main">SD Negeri 6 Tondano</span>
          <span class="brand-sub">Tondano Timur, Minahasa</span>
        </span>
      </a>

      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

<div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-lg-center">

          <li class="nav-item">
            <a href="<?php echo e(route('home')); ?>"
               class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
              Home
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo e(route('guru.index')); ?>"
               class="nav-link <?php echo e(request()->routeIs('guru.index') ? 'active' : ''); ?>">
              Guru
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo e(route('siswa.index')); ?>"
               class="nav-link <?php echo e(request()->routeIs('siswa.index') ? 'active' : ''); ?>">
              Siswa
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo e(url('/jadwal-pelajaran')); ?>"
               class="nav-link <?php echo e(request()->is('jadwal-pelajaran') ? 'active' : ''); ?>">
              Jadwal Pelajaran
            </a>
          </li>

          <li class="nav-item ms-lg-3">
            <a href="<?php echo e(route('admin.login')); ?>" class="btn btn-admin btn-sm px-2">
              <i class="bi bi-shield-lock me-1"></i> Login
            </a>
          </li>

        </ul>
      </div>

    </div>
  </nav>

  <!-- Main content -->
  <main style="margin-top: 90px;">
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <!-- Footer -->
  <footer>
    <p>Wengkol, Kec. Tondano Timur, Kabupaten Minahasa, Sulawesi Utara</p>
    <p>Email: info@sdn6.sch.id | sdn6@yahoo.co.id</p>
    <p>&copy; <?php echo e(date('Y')); ?> SDN6TONDANO</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html><?php /**PATH D:\Riset\sdn\resources\views/layouts/app.blade.php ENDPATH**/ ?>
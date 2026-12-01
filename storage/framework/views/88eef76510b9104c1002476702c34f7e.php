<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo $__env->yieldContent('title'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <?php echo $__env->yieldPushContent('styles'); ?>

    <style>
        :root {
            --primary: #9c3b3b;
            --primary-dark: #7a2e2e;
            --primary-light: #f7ece9;
            --text-dark: #2b1e1e;
            --text-muted: #8a7a7a;
            --bg: #fdf8f6;
            --card-bg: #ffffff;
            --border: #f0e0dc;
            --sidebar-width: 260px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            color: var(--text-dark);
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--card-bg);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px 20px;
            border-bottom: 1px solid var(--border);
        }

        .logo-box {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(156, 59, 59, 0.15);
        }
        .logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sidebar-brand .brand-text { line-height: 1.25; }
        .sidebar-brand .brand-text strong {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
        }
        .sidebar-brand .brand-text span {
            display: block;
            font-size: 11.5px;
            color: var(--text-muted);
        }

        .sidebar-nav {
            flex: 1;
            padding: 18px 12px;
            display: flex;
            flex-direction: column;
            gap: 3px;
            overflow-y: auto;
        }

        .sidebar-nav .nav-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 10px 16px 8px;
        }

        .sidebar-nav a {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            border-radius: 10px;
            text-decoration: none;
            color: #5c4a4a;
            font-weight: 500;
            font-size: 14px;
            transition: .2s ease;
        }

        .sidebar-nav a i {
            font-size: 16.5px;
            width: 20px;
            text-align: center;
        }

        .sidebar-nav a:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .sidebar-nav a.active {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(156, 59, 59, 0.28);
        }

        .sidebar-footer {
            padding: 16px 20px 20px;
            border-top: 1px solid var(--border);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            font-size: 14px;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            background: var(--primary-light);
            padding: 10px 16px;
            border-radius: 10px;
            border: 1px solid var(--border);
            transition: .2s ease;
            cursor: pointer;
        }
        .logout-btn:hover {
            background: var(--primary);
            color: #fff;
        }

        /* ===== MAIN AREA ===== */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 16px 28px;
            display: flex;
            align-items: center;
            gap: 14px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .topbar .menu-toggle {
            display: none;
            border: none;
            background: var(--primary-light);
            color: var(--primary);
            width: 38px;
            height: 38px;
            border-radius: 10px;
            font-size: 18px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .topbar .page-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .content-wrapper {
            max-width: 1150px;
            width: 100%;
            margin: 28px auto;
            padding: 0 4px;
        }

        /* ===== OVERLAY (mobile) ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(43, 30, 30, 0.35);
            z-index: 90;
        }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .topbar .menu-toggle { display: flex; }
            .sidebar-overlay.open { display: block; }
            .content-wrapper { margin: 18px 12px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="logo-box">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo SD">
            </div>
            <div class="brand-text">
                <strong>Admin</strong>
                <span>SD Negeri 6 Tondano</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-label">Menu</span>

            <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-house-door-fill"></i> Dashboard
            </a>
            <a href="<?php echo e(route('admin.siswa.index')); ?>" class="<?php echo e(request()->routeIs('admin.siswa.*') ? 'active' : ''); ?>">
                <i class="bi bi-mortarboard"></i> Kelola Data Siswa
            </a>
            <a href="<?php echo e(route('admin.guru.index')); ?>" class="<?php echo e(request()->routeIs('admin.guru.*') ? 'active' : ''); ?>">
                <i class="bi bi-person-workspace"></i> Kelola Data Guru
            </a>
            <a href="<?php echo e(route('admin.jadwal.index')); ?>" class="<?php echo e(request()->routeIs('admin.jadwal.*') ? 'active' : ''); ?>">
                <i class="bi bi-calendar3"></i> Kelola Jadwal Pelajaran
            </a>
            <a href="<?php echo e(route('admin.galery.index')); ?>" class="<?php echo e(request()->routeIs('admin.galery.*') ? 'active' : ''); ?>">
                <i class="bi bi-images"></i> Kelola Galeri
            </a>
            <a href="<?php echo e(route('admin.berita.index')); ?>" class="<?php echo e(request()->routeIs('admin.berita.*') ? 'active' : ''); ?>">
                <i class="bi bi-newspaper"></i> Kelola Berita
            </a>
            <a href="<?php echo e(route('admin.saw.index')); ?>" class="<?php echo e(request()->routeIs('admin.saw.*') ? 'active' : ''); ?>">
                <i class="bi bi-clipboard-check"></i> Hasil Pendaftaran Siswa Baru
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="#" class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
            <form id="logout-form" action="<?php echo e(route('admin.logout')); ?>" method="POST" style="display: none;">
                <?php echo csrf_field(); ?>
            </form>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN -->
    <div class="main-wrapper">
        <div class="topbar">
            <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <div class="page-title"><?php echo $__env->yieldContent('title'); ?></div>
        </div>

        <div class="content-wrapper">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('menuToggle');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('open');
        }
        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
        }

        toggle.addEventListener('click', () => {
            sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
        });
        overlay.addEventListener('click', closeSidebar);
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html><?php /**PATH D:\Riset\sdn\resources\views/layouts/admin.blade.php ENDPATH**/ ?>
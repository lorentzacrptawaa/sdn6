<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - SDN 6 Tondano</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --marun: #9c3b3b;
            --marun-dark: #7a2e2e;
            --marun-light: #fdf3f3;
            --gold: #d4a017;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--marun) 0%, var(--marun-dark) 100%);
            position: relative;
            overflow: hidden;
            padding: 20px;
        }

        /* dekorasi lingkaran background */
        body::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
            top: -160px;
            left: -140px;
        }

        body::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
            bottom: -140px;
            right: -100px;
        }

        .login-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 22px;
            padding: 40px 34px 32px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }

        .login-icon {
            width: 66px;
            height: 66px;
            margin: 0 auto 18px;
            border-radius: 18px;
            background: var(--marun-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: var(--marun);
        }

        .login-card h3 {
            text-align: center;
            font-weight: 800;
            font-size: 22px;
            margin: 0 0 4px;
            color: #222;
        }

        .login-card p.subtitle {
            text-align: center;
            font-size: 13px;
            color: #888;
            margin: 0 0 26px;
        }

        .alert-custom {
            background: #fdecec;
            color: #b42318;
            border: 1px solid #f5c2c2;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--marun);
            font-size: 15px;
        }

        .input-wrap input {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border-radius: 12px;
            border: 1.5px solid #e8e0e0;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
            background: #fafafa;
        }

        .input-wrap input:focus {
            border-color: var(--marun);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(156,59,59,0.12);
        }

        .btn-login {
            width: 100%;
            border: none;
            padding: 13px;
            border-radius: 12px;
            background: var(--marun);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 6px;
            box-shadow: 0 8px 20px rgba(156,59,59,0.35);
        }

        .btn-login:hover {
            background: var(--marun-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(156,59,59,0.4);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
            color: #888;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--marun);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-icon">
            <i class="bi bi-shield-lock-fill"></i>
        </div>

        <h3>Login Admin</h3>
        <p class="subtitle">SD Negeri 6 Tondano</p>

        <?php if($errors->any()): ?>
            <div class="alert-custom">
                <i class="bi bi-exclamation-circle-fill"></i>
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.login.submit')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label>Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope-fill"></i>
                    <input type="email" name="email" placeholder="admin@sdn6.sch.id" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>

        <a href="<?php echo e(url('/')); ?>" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

</body>
</html><?php /**PATH D:\Riset\sdn\resources\views/admin/login.blade.php ENDPATH**/ ?>
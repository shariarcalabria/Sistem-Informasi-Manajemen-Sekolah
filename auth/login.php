<?php
require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

// Kalau sudah login, langsung redirect ke dashboard
if (isset($_SESSION['ssLogin'])) {
    header("location: ../index.php");
    exit;
}

// Ambil data sekolah untuk ditampilkan di halaman login
$sekolah     = mysqli_query($conn, "SELECT * FROM tbl_sekolah WHERE id = 1");
$dataSekolah = mysqli_fetch_assoc($sekolah);

$msgError = '';

// ===== PROSES LOGIN =====
if (isset($_POST['submit'])) {

    $username = trim(htmlspecialchars($_POST['username']));
    $password = trim(htmlspecialchars($_POST['password']));

    // Cek username — perbaikan: kutip penutup sudah benar
    $result = mysqli_query($conn, "SELECT * FROM tbl_user WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            // Simpan session
            $_SESSION['ssLogin']       = true;
            $_SESSION['ssUser'] = $username;
            header("location: ../index.php");
            exit;
        } else {
            $msgError = 'Password yang Anda masukkan salah.';
        }
    } else {
        $msgError = 'Username tidak ditemukan.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login - <?= htmlspecialchars($dataSekolah['nama_sekolah'] ?? 'SMP Negeri 01 Bogor') ?></title>
    <link href="<?= $main_url ?>asset/sb-admin/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        /* ===== BACKGROUND ===== */
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #4f46e5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* ===== WRAPPER ===== */
        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 1rem;
        }

        /* ===== LOGO SEKOLAH ===== */
        .school-logo {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #e0e7ff;
            border: 3px solid #c7d2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
        }

        /* ===== CARD ===== */
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .25);
        }

        .login-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
            text-align: center;
            margin-bottom: 4px;
        }

        .login-subtitle {
            font-size: 0.82rem;
            color: #94a3b8;
            text-align: center;
            margin-bottom: 1.8rem;
        }

        /* ===== INPUT ===== */
        .input-group-text {
            background: #f8fafc;
            border-right: none;
            color: #94a3b8;
        }

        .form-control {
            border-left: none;
            padding-left: 0;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
        }

        .form-control:focus+.input-group-text,
        .input-group:focus-within .input-group-text {
            border-color: #4f46e5;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }

        /* ===== TOMBOL LOGIN ===== */
        .btn-login {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            color: #fff;
            width: 100%;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, .35);
        }

        /* ===== TOGGLE PASSWORD ===== */
        .toggle-password {
            cursor: pointer;
            background: #f8fafc;
            border-left: none;
            color: #94a3b8;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #4f46e5;
        }

        /* ===== ALERT ERROR ===== */
        .alert-login {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            color: #b91c1c;
            font-size: 0.85rem;
            padding: 10px 14px;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ===== FOOTER ===== */
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, .5);
        }
    </style>
</head>

<body>
    <div class="login-wrapper">

        <!-- ===== CARD LOGIN ===== -->
        <div class="login-card">

            <!-- Logo & Judul -->
            <div class="school-logo">
                <i class="fa-solid fa-school fa-2x text-primary"></i>
            </div>
            <h1 class="login-title">
                <?= htmlspecialchars($dataSekolah['nama_sekolah'] ?? 'SMP Negeri 01 Bogor') ?>
            </h1>
            <p class="login-subtitle">Silakan masuk untuk melanjutkan</p>

            <!-- Notifikasi Error -->
            <?php if (!empty($msgError)): ?>
                <div class="alert-login">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= $msgError ?>
                </div>
            <?php endif; ?>

            <!-- Form Login -->
            <form action="" method="POST" autocomplete="off">

                <!-- Username -->
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-user fa-sm"></i>
                        </span>
                        <input type="text"
                            class="form-control"
                            id="username"
                            name="username"
                            placeholder="Masukkan username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            required
                            autofocus>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-lock fa-sm"></i>
                        </span>
                        <input type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required>
                        <span class="input-group-text toggle-password" onclick="togglePassword()">
                            <i class="fa-solid fa-eye fa-sm" id="eye-icon"></i>
                        </span>
                    </div>
                </div>

                <!-- Tombol Login -->
                <button type="submit" name="submit" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk
                </button>

            </form>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            &copy; <?= date('Y') ?>
            <?= htmlspecialchars($dataSekolah['nama_sekolah'] ?? 'SMP Negeri 01 Bogor') ?>
            &mdash; All rights reserved
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="<?= $main_url ?>asset/sb-admin/js/scripts.js"></script>
    <script>
        // Toggle show/hide password
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            const isHide = input.type === 'password';

            input.type = isHide ? 'text' : 'password';
            icon.className = isHide ?
                'fa-solid fa-eye-slash fa-sm' :
                'fa-solid fa-eye fa-sm';
        }
    </script>
</body>

</html>
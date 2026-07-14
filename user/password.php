<?php

require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title = "Ganti Password - SMP Negeri 01 Bogor";
$msg     = '';
$msgType = '';

// ===== PROSES GANTI PASSWORD =====
if (isset($_POST['submit'])) {

    $passwordLama = $_POST['password_lama'];
    $passwordBaru = $_POST['password_baru'];
    $konfirmasi   = $_POST['konfirmasi'];

    // Ambil data user yang sedang login
    $username = $_SESSION['ssUser'];
    $result   = mysqli_query($conn, "SELECT * FROM tbl_user WHERE username = '$username'");
    $user     = mysqli_fetch_assoc($result);

    if (!password_verify($passwordLama, $user['password'])) {
        $msg     = 'Password lama yang Anda masukkan salah.';
        $msgType = 'danger';
    } elseif ($passwordBaru !== $konfirmasi) {
        $msg     = 'Konfirmasi password tidak cocok.';
        $msgType = 'danger';
    } elseif (strlen($passwordBaru) < 6) {
        $msg     = 'Password baru minimal 6 karakter.';
        $msgType = 'danger';
    } else {
        $passBaru = password_hash($passwordBaru, PASSWORD_DEFAULT);
        $update   = mysqli_query(
            $conn,
            "UPDATE tbl_user SET password = '$passBaru' WHERE username = '$username'"
        );

        if ($update) {
            $msg     = 'Password berhasil diubah.';
            $msgType = 'success';
        } else {
            $msg     = 'Gagal mengubah password. Silakan coba lagi.';
            $msgType = 'danger';
        }
    }
}


require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Ganti Password</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item active">Ganti Password</li>
            </ol>

            <!-- ===== NOTIFIKASI ===== -->
            <?php if (!empty($msg)): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-<?= $msgType == 'success' ? 'circle-check' : 'circle-exclamation' ?>"></i>
                    <span><?= $msg ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
                <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                    <i class="fa-solid fa-key text-primary"></i>
                    <strong>Ganti Password</strong>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <div class="col-lg-6">

                            <!-- Password Lama -->
                            <div class="mb-3">
                                <label for="password_lama" class="form-label fw-semibold text-secondary small">
                                    Password Lama <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fa-solid fa-lock text-secondary"></i>
                                    </span>
                                    <input type="password"
                                        name="password_lama"
                                        id="password_lama"
                                        class="form-control border-start-0 ps-0"
                                        placeholder="Masukkan password lama"
                                        required>
                                    <span class="input-group-text bg-light border-start-0"
                                        style="cursor:pointer"
                                        onclick="togglePass('password_lama', 'eye1')">
                                        <i class="fa-solid fa-eye text-secondary" id="eye1"></i>
                                    </span>
                                </div>
                            </div>

                            <!-- Password Baru -->
                            <div class="mb-3">
                                <label for="password_baru" class="form-label fw-semibold text-secondary small">
                                    Password Baru <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fa-solid fa-lock text-secondary"></i>
                                    </span>
                                    <input type="password"
                                        name="password_baru"
                                        id="password_baru"
                                        class="form-control border-start-0 ps-0"
                                        placeholder="Masukkan password baru"
                                        required>
                                    <span class="input-group-text bg-light border-start-0"
                                        style="cursor:pointer"
                                        onclick="togglePass('password_baru', 'eye2')">
                                        <i class="fa-solid fa-eye text-secondary" id="eye2"></i>
                                    </span>
                                </div>
                                <small class="text-muted">Minimal 6 karakter</small>
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="mb-4">
                                <label for="konfirmasi" class="form-label fw-semibold text-secondary small">
                                    Konfirmasi Password Baru <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fa-solid fa-shield-halved text-secondary"></i>
                                    </span>
                                    <input type="password"
                                        name="konfirmasi"
                                        id="konfirmasi"
                                        class="form-control border-start-0 ps-0"
                                        placeholder="Ulangi password baru"
                                        required>
                                    <span class="input-group-text bg-light border-start-0"
                                        style="cursor:pointer"
                                        onclick="togglePass('konfirmasi', 'eye3')">
                                        <i class="fa-solid fa-eye text-secondary" id="eye3"></i>
                                    </span>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Tombol -->
                            <div class="d-flex gap-2">
                                <button type="reset" class="btn btn-outline-secondary px-4">
                                    <i class="fa-solid fa-arrow-rotate-right me-1"></i> Reset
                                </button>
                                <button type="submit" name="submit" class="btn btn-primary px-4">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php require_once '../template/footer.php'; ?>
</div>

<script>
    // ===== Auto dismiss notifikasi setelah 2 detik =====
    document.querySelectorAll('.auto-dismiss').forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 2000);
    });

    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        const hide = input.type === 'password';

        input.type = hide ? 'text' : 'password';
        icon.className = hide ?
            'fa-solid fa-eye-slash text-secondary' :
            'fa-solid fa-eye text-secondary';
    }
</script>
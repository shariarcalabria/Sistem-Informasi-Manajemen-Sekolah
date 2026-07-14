<?php
require_once '../koneksi.php';

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

/** @var mysqli $conn */
/** @var string $main_url */

$title = "Tambah User - SMP Negeri Bogor 02";

// ===== PROSES FORM =====
$msg = '';

if (isset($_POST['submit'])) {

    // Sanitasi input
    $username = trim(htmlspecialchars($_POST['username']));
    $nama     = trim(htmlspecialchars($_POST['nama']));
    $jabatan  = trim(htmlspecialchars($_POST['jabatan']));
    $domisili = trim(htmlspecialchars($_POST['domisili']));

    // Default password
    $password = 'admin';
    $pass     = password_hash($password, PASSWORD_DEFAULT);

    // Cek username sudah ada atau belum
    $cekUsername = mysqli_query($conn, "SELECT * FROM tbl_user WHERE username = '$username'");

    if (mysqli_num_rows($cekUsername) > 0) {
        // Username sudah dipakai
        $msg = 'Username sudah digunakan, silakan pilih username lain.';
    } else {

        // ===== Proses Upload Foto =====
        $namaGambar = '';
        if (!empty($_FILES['image']['name'])) {

            $namaFile    = $_FILES['image']['name'];
            $ukuranFile  = $_FILES['image']['size'];
            $tmpFile     = $_FILES['image']['tmp_name'];
            $ekstensiIzin = ['jpg', 'jpeg', 'png'];
            $ekstensi    = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensiIzin)) {
                $msg = 'Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.';
            } elseif ($ukuranFile > 1048576) { // 1 MB
                $msg = 'Ukuran file melebihi 1 MB.';
            } else {
                // Beri nama unik agar tidak bentrok
                $namaGambar = time() . '_' . $namaFile;
                $tujuan     = '../asset/image/' . $namaGambar;
                move_uploaded_file($tmpFile, $tujuan);
            }
        }

        // ===== Simpan ke Database =====
        if (empty($msg)) {
            $query = mysqli_query(
                $conn,
                "INSERT INTO tbl_user (username, nama_user, jabatan, domisili, password, foto)
                 VALUES ('$username', '$nama', '$jabatan', '$domisili', '$pass', '$namaGambar')"
            );

            if ($query) {
                header("location: tambah_user.php?msg=success");
                exit;
            } else {
                $msg = 'Gagal menyimpan data. Silakan coba lagi.';
            }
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
            <h1 class="mt-4">Tambah User</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item active">Tambah User</li>
            </ol>

            <!-- ===== NOTIFIKASI ===== -->
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Data user berhasil disimpan.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($msg)): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= $msg ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
                <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                    <i class="fa-solid fa-user-plus text-primary"></i>
                    <strong>Tambah User</strong>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">

                            <!-- ===== KOLOM KIRI: FORM ===== -->
                            <div class="col-lg-8">

                                <!-- Username -->
                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold text-secondary small">
                                        Username <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-at text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="username"
                                            id="username"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan username"
                                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Nama -->
                                <div class="mb-3">
                                    <label for="nama" class="form-label fw-semibold text-secondary small">
                                        Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-user text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="nama"
                                            id="nama"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan nama lengkap"
                                            value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Jabatan -->
                                <div class="mb-3">
                                    <label for="jabatan" class="form-label fw-semibold text-secondary small">
                                        Jabatan <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-briefcase text-secondary"></i>
                                        </span>
                                        <select name="jabatan"
                                            id="jabatan"
                                            class="form-select border-start-0"
                                            required>
                                            <option value="" selected>— Pilih Jabatan —</option>
                                            <option value="Kepala Sekolah" <?= ($_POST['jabatan'] ?? '') == 'Kepala Sekolah' ? 'selected' : '' ?>>Kepala Sekolah</option>
                                            <option value="Staff Tata Usaha" <?= ($_POST['jabatan'] ?? '') == 'Staff Tata Usaha'  ? 'selected' : '' ?>>Staff Tata Usaha</option>
                                            <option value="Guru" <?= ($_POST['jabatan'] ?? '') == 'Guru'   ? 'selected' : '' ?>>Guru</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Domisili -->
                                <div class="mb-4">
                                    <label for="domisili" class="form-label fw-semibold text-secondary small">
                                        Domisili <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-location-dot text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="domisili"
                                            id="domisili"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan domisili"
                                            value="<?= htmlspecialchars($_POST['domisili'] ?? '') ?>"
                                            required>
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

                            <!-- ===== KOLOM KANAN: FOTO ===== -->
                            <div class="col-lg-4">
                                <div class="h-100 d-flex flex-column align-items-center justify-content-center text-center p-4 rounded-3"
                                    style="background: #f8f9ff; border: 1.5px dashed #c7d2fe;">

                                    <div class="mb-3"
                                        style="width:110px; height:110px; border-radius:50%; overflow:hidden;
                                                background:#e0e7ff; border: 3px solid #c7d2fe;
                                                display:flex; align-items:center; justify-content:center;">
                                        <img id="preview"
                                            src="../asset/image/usercowo.jpg"
                                            alt="Foto User"
                                            style="width:100%; height:100%; object-fit:cover; display:none;">
                                        <i class="fa-solid fa-user fa-3x text-primary opacity-50" id="placeholder-icon"></i>
                                    </div>

                                    <p class="fw-semibold text-secondary small mb-2">Foto Profil</p>

                                    <label for="image"
                                        class="btn btn-outline-primary btn-sm px-3 mb-2"
                                        style="cursor:pointer;">
                                        <i class="fa-solid fa-upload me-1"></i> Pilih Foto
                                    </label>
                                    <input type="file"
                                        name="image"
                                        id="image"
                                        accept="image/png, image/jpg, image/jpeg"
                                        class="d-none">

                                    <small class="text-muted">Format PNG, JPG, JPEG</small>
                                    <small class="text-muted">Maksimal 1 MB</small>
                                </div>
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

    // Script preview foto
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(ev) {
            const preview = document.getElementById('preview');
            const icon = document.getElementById('placeholder-icon');
            preview.src = ev.target.result;
            preview.style.display = 'block';
            icon.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
</script>
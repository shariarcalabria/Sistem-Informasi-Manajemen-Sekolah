<?php

require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title = "Tambah Siswa - SMP Negeri 01 Bogor";
$msg     = '';
$msgType = '';

// ===== PROSES FORM =====
if (isset($_POST['submit'])) {

    $nis     = trim(htmlspecialchars($_POST['nis']));
    $nama    = trim(htmlspecialchars($_POST['nama']));
    $kelas   = trim(htmlspecialchars($_POST['kelas']));
    $jurusan = trim(htmlspecialchars($_POST['jurusan']));
    $alamat  = trim(htmlspecialchars($_POST['alamat']));

    // ===== Cek NIS sudah ada =====
    $cekNis = mysqli_query($conn, "SELECT nis FROM tbl_siswa WHERE nis = '$nis'");
    if (mysqli_num_rows($cekNis) > 0) {
        $msg     = 'NIS sudah terdaftar, gunakan NIS yang berbeda.';
        $msgType = 'danger';
    } else {

        // ===== Upload Foto =====
        $namaFoto = '';
        if (!empty($_FILES['foto']['name'])) {

            $namaFile     = $_FILES['foto']['name'];
            $ukuranFile   = $_FILES['foto']['size'];
            $tmpFile      = $_FILES['foto']['tmp_name'];
            $ekstensiIzin = ['jpg', 'jpeg', 'png'];
            $ekstensi     = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensiIzin)) {
                $msg     = 'Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.';
                $msgType = 'danger';
            } elseif ($ukuranFile > 1048576) {
                $msg     = 'Ukuran file melebihi 1 MB.';
                $msgType = 'danger';
            } else {
                $namaFoto = time() . '_' . $namaFile;
                move_uploaded_file($tmpFile, '../asset/image/' . $namaFoto);
            }
        }

        // ===== Simpan ke Database =====
        if (empty($msg)) {
            $query = mysqli_query(
                $conn,
                "INSERT INTO tbl_siswa (nis, nama_siswa, kelas, jurusan, alamat, foto_siswa)
                 VALUES ('$nis', '$nama', '$kelas', '$jurusan', '$alamat', '$namaFoto')"
            );

            if ($query) {
                header("Location: siswa.php?msg=success");
                exit;
            } else {
                $msg     = 'Gagal menyimpan data. Silakan coba lagi.';
                $msgType = 'danger';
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
        <div class="container-fluid px-4 mb-4">
            <h1 class="mt-4">Tambah Siswa</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="siswa.php" class="text-decoration-none fw-semibold">Data Siswa</a>
                </li>
                <li class="breadcrumb-item active">Tambah Siswa</li>
            </ol>

            <!-- ===== NOTIFIKASI ===== -->
            <?php if (!empty($msg)): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= $msg ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
                <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                    <i class="fa-solid fa-user-plus text-primary"></i>
                    <strong>Tambah Data Siswa</strong>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">

                            <!-- ===== KOLOM KIRI: FORM ===== -->
                            <div class="col-lg-8">

                                <!-- NIS -->
                                <div class="mb-3">
                                    <label for="nis" class="form-label fw-semibold text-secondary small">
                                        NIS <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-id-card text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="nis" id="nis"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan NIS siswa"
                                            value="<?= htmlspecialchars($_POST['nis'] ?? '') ?>"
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
                                            name="nama" id="nama"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan nama lengkap siswa"
                                            value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Kelas -->
                                <div class="mb-3">
                                    <label for="kelas" class="form-label fw-semibold text-secondary small">
                                        Kelas <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-door-open text-secondary"></i>
                                        </span>
                                        <select name="kelas" id="kelas"
                                            class="form-select border-start-0" required>
                                            <option value="">— Pilih Kelas —</option>
                                            <option value="10" <?= ($_POST['kelas'] ?? '') == '10' ? 'selected' : '' ?>>10</option>
                                            <option value="11" <?= ($_POST['kelas'] ?? '') == '11' ? 'selected' : '' ?>>11</option>
                                            <option value="12" <?= ($_POST['kelas'] ?? '') == '12' ? 'selected' : '' ?>>12</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Jurusan -->
                                <div class="mb-3">
                                    <label for="jurusan" class="form-label fw-semibold text-secondary small">
                                        Jurusan <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-book text-secondary"></i>
                                        </span>
                                        <select name="jurusan" id="jurusan"
                                            class="form-select border-start-0" required>
                                            <option value="">— Pilih Jurusan —</option>
                                            <option value="Telekomunikasi Jaringan" <?= ($_POST['jurusan'] ?? '') == 'Telekomunikasi Jaringan' ? 'selected' : '' ?>>Telekomunikasi Jaringan</option>
                                            <option value="Teknik Kimia" <?= ($_POST['jurusan'] ?? '') == 'Teknik Kimia'            ? 'selected' : '' ?>>Teknik Kimia</option>
                                            <option value="Analyst Sistem" <?= ($_POST['jurusan'] ?? '') == 'Analyst Sistem'          ? 'selected' : '' ?>>Analyst Sistem</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Alamat -->
                                <div class="mb-3">
                                    <label for="alamat" class="form-label fw-semibold text-secondary small">
                                        Alamat <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 pt-2">
                                            <i class="fa-solid fa-location-dot text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="alamat" id="alamat"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan Alamat siswa"
                                            value="<?= htmlspecialchars($_POST['alamat'] ?? '') ?>"
                                            required>
                                    </div>
                                </div>


                                <hr class="my-4">

                                <!-- Tombol -->
                                <div class="d-flex gap-2">
                                    <button type="reset" class="btn btn-outline-danger px-4">
                                        <i class="fa-solid fa-arrow-rotate-right me-1"></i> Reset
                                    </button>
                                    <button type="submit" name="submit" class="btn btn-primary px-4">
                                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                                    </button>
                                </div>
                            </div>

                            <!-- ===== KOLOM KANAN: FOTO ===== -->
                            <div class="col-lg-4">
                                <div class="h-100 d-flex flex-column align-items-center
                                            justify-content-center text-center p-4 rounded-3"
                                    style="background:#f8f9ff; border:1.5px dashed #c7d2fe;">

                                    <!-- Preview foto -->
                                    <div class="mb-3"
                                        style="width:120px; height:120px; border-radius:50%;
                                                overflow:hidden; background:#e0e7ff;
                                                border:3px solid #c7d2fe; display:flex;
                                                align-items:center; justify-content:center;">
                                        <img id="preview" src="" alt="Foto Siswa"
                                            style="width:100%; height:100%; object-fit:cover; display:none;">
                                        <i class="fa-solid fa-user fa-3x text-primary opacity-50"
                                            id="placeholder-icon"></i>
                                    </div>

                                    <p class="fw-semibold text-secondary small mb-1">Foto Siswa</p>
                                    <p class="text-muted" style="font-size:11px; margin-bottom:12px;">
                                        Foto akan tampil di halaman data siswa
                                    </p>

                                    <label for="foto"
                                        class="btn btn-outline-primary btn-sm px-3 mb-2"
                                        style="cursor:pointer;">
                                        <i class="fa-solid fa-upload me-1"></i> Pilih Foto
                                    </label>
                                    <input type="file"
                                        name="foto" id="foto"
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
    document.getElementById('foto').addEventListener('change', function(e) {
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
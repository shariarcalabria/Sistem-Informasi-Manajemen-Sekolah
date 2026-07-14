<?php
require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title   = "Tambah Guru - SMP Negeri 01 Bogor";
$msg     = '';
$msgType = '';

// ===== PROSES TAMBAH DATA GURU =====
if (isset($_POST['submit'])) {

    $nip      = trim(htmlspecialchars($_POST['nip']));
    $nama     = trim(htmlspecialchars($_POST['nama']));    // ✅ pakai 'nama' bukan 'nama_guru'
    $domisili = trim(htmlspecialchars($_POST['domisili']));
    $telepon  = trim(htmlspecialchars($_POST['telepon']));
    $agama    = trim(htmlspecialchars($_POST['agama']));

    // Cek NIP sudah ada
    $cekNip = mysqli_query($conn, "SELECT nip FROM tbl_guru WHERE nip = '$nip'");
    if (mysqli_num_rows($cekNip) > 0) {
        $msg     = 'NIP sudah terdaftar, gunakan NIP yang berbeda.';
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
                "INSERT INTO tbl_guru (nip, nama_guru, domisili, telepon, agama, foto_guru)
                 VALUES ('$nip', '$nama', '$domisili', '$telepon', '$agama', '$namaFoto')"
            );

            if ($query) {
                header("Location: guru.php?msg=success");
                exit;
            } else {
                $msg     = 'Gagal menyimpan data. Silakan coba lagi.';
                $msgType = 'danger';
            }
        }
    }
}

// ✅ Urutan yang benar: header → navbar → sidebar
require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mb-4">
            <h1 class="mt-4">Tambah Guru</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="guru.php" class="text-decoration-none fw-semibold">Data Guru</a>
                </li>
                <li class="breadcrumb-item active">Tambah Guru</li>
            </ol>

            <!-- ===== NOTIFIKASI ===== -->
            <?php if (!empty($msg)): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= $msg ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
                <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                    <i class="fa-solid fa-user-plus text-primary"></i>
                    <strong>Tambah Data Guru</strong>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">

                            <!-- ===== KOLOM KIRI: FORM ===== -->
                            <div class="col-lg-8">

                                <!-- NIP -->
                                <div class="mb-3">
                                    <label for="nip" class="form-label fw-semibold text-secondary small">
                                        NIP <span class="text-danger">*</span>
                                        <span class="text-muted fw-normal">(Nomor Induk Pegawai)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-id-card text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="nip" id="nip"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan NIP guru"
                                            value="<?= htmlspecialchars($_POST['nip'] ?? '') ?>"
                                            required>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fa-solid fa-circle-info me-1"></i>
                                        NIP digunakan sebagai identitas utama dan tidak boleh sama
                                    </small>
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
                                            placeholder="Masukkan nama lengkap guru"
                                            value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Domisili -->
                                <div class="mb-3">
                                    <label for="domisili" class="form-label fw-semibold text-secondary small">
                                        Domisili <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-location-dot text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="domisili" id="domisili"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan domisili guru"
                                            value="<?= htmlspecialchars($_POST['domisili'] ?? '') ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Telepon -->
                                <div class="mb-3">
                                    <label for="telepon" class="form-label fw-semibold text-secondary small">
                                        Telepon <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-phone text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="telepon" id="telepon"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Contoh: 08123456789"
                                            value="<?= htmlspecialchars($_POST['telepon'] ?? '') ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Agama: dropdown agar konsisten -->
                                <div class="mb-4">
                                    <label for="agama" class="form-label fw-semibold text-secondary small">
                                        Agama <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-peace text-secondary"></i>
                                        </span>
                                        <select name="agama" id="agama"
                                            class="form-select border-start-0" required>
                                            <option value="">— Pilih Agama —</option>
                                            <option value="Islam" <?= ($_POST['agama'] ?? '') == 'Islam'     ? 'selected' : '' ?>>Islam</option>
                                            <option value="Kristen" <?= ($_POST['agama'] ?? '') == 'Kristen'   ? 'selected' : '' ?>>Kristen</option>
                                            <option value="Katolik" <?= ($_POST['agama'] ?? '') == 'Katolik'   ? 'selected' : '' ?>>Katolik</option>
                                            <option value="Hindu" <?= ($_POST['agama'] ?? '') == 'Hindu'     ? 'selected' : '' ?>>Hindu</option>
                                            <option value="Buddha" <?= ($_POST['agama'] ?? '') == 'Buddha'    ? 'selected' : '' ?>>Buddha</option>
                                            <option value="Konghuchu" <?= ($_POST['agama'] ?? '') == 'Konghuchu' ? 'selected' : '' ?>>Konghuchu</option>
                                        </select>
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

                                    <div class="mb-3"
                                        style="width:120px; height:120px; border-radius:50%;
                                                overflow:hidden; background:#e0e7ff;
                                                border:3px solid #c7d2fe; display:flex;
                                                align-items:center; justify-content:center;">
                                        <img id="preview" src="" alt="Foto Guru"
                                            style="width:100%; height:100%; object-fit:cover; display:none;">
                                        <i class="fa-solid fa-user fa-3x text-primary opacity-50"
                                            id="placeholder-icon"></i>
                                    </div>

                                    <p class="fw-semibold text-secondary small mb-1">Foto Guru</p>
                                    <p class="text-muted" style="font-size:11px; margin-bottom:12px;">
                                        Foto akan tampil di halaman data guru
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

<!-- Script preview foto -->
<script>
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
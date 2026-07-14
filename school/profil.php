<?php
require_once '../koneksi.php';

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location : ../auth/login.php");
    exit;
}

/** @var mysqli $conn */
/** @var string $main_url */

$title = 'Profil Sekolah - SMP Negeri 01 Bogor';

// ===== AMBIL DATA PROFIL DARI DATABASE =====
$dataProfil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_sekolah LIMIT 1"));

$msg     = '';
$msgType = '';

// ===== PROSES FORM =====
if (isset($_POST['submit'])) {

    $nama   = trim(htmlspecialchars($_POST['nama']));
    $status = trim(htmlspecialchars($_POST['status']));
    $akre   = trim(htmlspecialchars($_POST['akre']));
    $email  = trim(htmlspecialchars($_POST['email']));
    $alamat = trim(htmlspecialchars($_POST['alamat']));
    $visi   = trim(htmlspecialchars($_POST['visi']));

    // ===== Proses Upload Foto =====
    // Kalau tidak upload foto baru, pakai foto lama
    $namaGambar = $dataProfil['gambar'] ?? '';

    if (!empty($_FILES['gambar']['name'])) {

        $namaFile     = $_FILES['gambar']['name'];
        $ukuranFile   = $_FILES['gambar']['size'];
        $tmpFile      = $_FILES['gambar']['tmp_name'];
        $ekstensiIzin = ['jpg', 'jpeg', 'png'];
        $ekstensi     = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if (!in_array($ekstensi, $ekstensiIzin)) {
            $msg     = 'Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.';
            $msgType = 'danger';
        } elseif ($ukuranFile > 1048576) {
            $msg     = 'Ukuran file melebihi 1 MB.';
            $msgType = 'danger';
        } else {
            $namaGambar = time() . '_' . $namaFile;
            $tujuan     = '../asset/image/' . $namaGambar;
            move_uploaded_file($tmpFile, $tujuan);

            // Hapus foto lama jika ada
            if (!empty($dataProfil['gambar']) && file_exists('../asset/image/' . $dataProfil['gambar'])) {
                unlink('../asset/image/' . $dataProfil['gambar']);
            }
        }
    }

    // ===== Simpan / Update ke Database =====
    if (empty($msg)) {

        // Cek apakah data sudah ada → UPDATE, belum ada → INSERT
        if ($dataProfil) {
            $query = mysqli_query(
                $conn,
                "UPDATE tbl_sekolah SET
                    nama = '$nama',
                    status       = '$status',
                    akreditasi   = '$akre',
                    email        = '$email',
                    alamat       = '$alamat',
                    visimisi    = '$visi',
                    gambar       = '$namaGambar'
                 WHERE id = '{$dataProfil['id']}'"
            );
        } else {
            $query = mysqli_query(
                $conn,
                "INSERT INTO tbl_sekolah (nama, status, akreditasi, email, alamat, visimisi, gambar)
                 VALUES ('$nama', '$status', '$akre', '$email', '$alamat', '$visi', '$namaGambar')"
            );
        }

        if ($query) {
            header("location: profil.php?msg=success");
            exit;
        } else {
            $msg     = 'Gagal menyimpan data. Silakan coba lagi.';
            $msgType = 'danger';
        }
    }
}

// Nilai yang ditampilkan di form:
// Prioritas → $_POST (kalau baru submit & error), lalu data dari DB
$valNama   = htmlspecialchars($_POST['nama']   ?? $dataProfil['nama'] ?? '');
$valStatus = htmlspecialchars($_POST['status'] ?? $dataProfil['status']       ?? '');
$valAkre   = htmlspecialchars($_POST['akre']   ?? $dataProfil['akreditasi']   ?? '');
$valEmail  = htmlspecialchars($_POST['email']  ?? $dataProfil['email']        ?? '');
$valAlamat = htmlspecialchars($_POST['alamat'] ?? $dataProfil['alamat']       ?? '');
$valVisi   = htmlspecialchars($_POST['visi']   ?? $dataProfil['visimisi']    ?? '');
$valFoto   = $dataProfil['gambar'] ?? '';

require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Profile Sekolah</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item active">Profile Sekolah</li>
            </ol>

            <!-- ===== NOTIFIKASI ===== -->
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Data profil sekolah berhasil disimpan.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($msg)): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= $msg ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
                <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                    <i class="fa-solid fa-school text-primary"></i>
                    <strong>Profile Sekolah</strong>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">

                            <!-- ===== KOLOM KIRI: FORM ===== -->
                            <div class="col-lg-8">

                                <!-- Nama Sekolah -->
                                <div class="mb-3">
                                    <label for="nama" class="form-label fw-semibold text-secondary small">
                                        Nama Sekolah <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-school text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="nama" id="nama"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan nama sekolah"
                                            value="<?= $valNama ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="mb-3">
                                    <label for="status" class="form-label fw-semibold text-secondary small">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-building-columns text-secondary"></i>
                                        </span>
                                        <select name="status" id="status" class="form-select border-start-0" required>
                                            <option value="">— Pilih Status Sekolah —</option>
                                            <option value="negeri" <?= $valStatus == 'negeri' ? 'selected' : '' ?>>Sekolah Negeri</option>
                                            <option value="swasta" <?= $valStatus == 'swasta' ? 'selected' : '' ?>>Sekolah Swasta</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Akreditasi -->
                                <div class="mb-3">
                                    <label for="akre" class="form-label fw-semibold text-secondary small">
                                        Akreditasi <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-star text-secondary"></i>
                                        </span>
                                        <select name="akre" id="akre" class="form-select border-start-0" required>
                                            <option value="">— Pilih Akreditasi —</option>
                                            <option value="A" <?= $valAkre == 'A' ? 'selected' : '' ?>>A</option>
                                            <option value="B" <?= $valAkre == 'B' ? 'selected' : '' ?>>B</option>
                                            <option value="C" <?= $valAkre == 'C' ? 'selected' : '' ?>>C</option>
                                            <option value="D" <?= $valAkre == 'D' ? 'selected' : '' ?>>D</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold text-secondary small">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-envelope text-secondary"></i>
                                        </span>
                                        <input type="email"
                                            name="email" id="email"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan email sekolah"
                                            value="<?= $valEmail ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Alamat -->
                                <div class="mb-3">
                                    <label for="alamat" class="form-label fw-semibold text-secondary small">
                                        Alamat Sekolah <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group align-items-start">

                                        <textarea name="alamat" id="alamat"
                                            class="form-control "
                                            placeholder="Masukkan alamat sekolah"
                                            rows="3"
                                            required><?= $valAlamat ?></textarea>
                                    </div>
                                </div>

                                <!-- Visi Misi -->
                                <div class="mb-4">
                                    <label for="visi" class="form-label fw-semibold text-secondary small">
                                        Visi &amp; Misi <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group align-items-start">
                                        <textarea name="visi" id="visi"
                                            class="form-control "
                                            placeholder="Masukkan visi dan misi sekolah"
                                            rows="4"
                                            required><?= $valVisi ?></textarea>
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

                                    <!-- Preview: tampilkan foto dari DB jika ada -->
                                    <div class="mb-3"
                                        style="width:130px; height:130px; border-radius:16px; overflow:hidden;
                                                background:#e0e7ff; border: 3px solid #c7d2fe;
                                                display:flex; align-items:center; justify-content:center;">

                                        <?php if (!empty($valFoto)): ?>
                                            <!-- Foto sudah ada di database: langsung tampilkan -->
                                            <img id="preview"
                                                src="<?= $main_url ?>asset/image/<?= htmlspecialchars($valFoto) ?>"
                                                alt="Foto Sekolah"
                                                style="width:100%; height:100%; object-fit:cover;">
                                        <?php else: ?>
                                            <!-- Belum ada foto: tampilkan ikon placeholder -->
                                            <img id="preview"
                                                src=""
                                                alt="Foto Sekolah"
                                                style="width:100%; height:100%; object-fit:cover; display:none;">
                                            <i class="fa-solid fa-school fa-3x text-primary opacity-50" id="placeholder-icon"></i>
                                        <?php endif; ?>
                                    </div>

                                    <p class="fw-semibold text-secondary small mb-1">Logo / Foto Sekolah</p>

                                    <?php if (!empty($valFoto)): ?>
                                        <small class="text-success mb-2">
                                            <i class="fa-solid fa-circle-check me-1"></i>Foto tersimpan
                                        </small>
                                    <?php endif; ?>

                                    <label for="gambar"
                                        class="btn btn-outline-primary btn-sm px-3 mb-2"
                                        style="cursor:pointer;">
                                        <i class="fa-solid fa-upload me-1"></i>
                                        <?= !empty($valFoto) ? 'Ganti Foto' : 'Pilih Foto' ?>
                                    </label>
                                    <input type="file"
                                        name="gambar"
                                        id="gambar"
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

<!-- Script preview foto baru sebelum disimpan -->
<script>
    document.getElementById('gambar').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(ev) {
            const preview = document.getElementById('preview');
            const icon = document.getElementById('placeholder-icon');

            preview.src = ev.target.result;
            preview.style.display = 'block';
            if (icon) icon.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
</script>
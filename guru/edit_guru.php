<?php
require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title   = "Update Guru - SMP Negeri 01 Bogor";
$msg     = '';
$msgType = '';

// ===== Validasi NIP dari URL =====
if (!isset($_GET['nip']) || trim($_GET['nip']) === '') {
    header("Location: guru.php?msg=error");
    exit;
}

$nip = trim($_GET['nip']);

// ===== Ambil data guru dari database =====
$queryGuru = mysqli_query($conn, "SELECT * FROM tbl_guru WHERE nip = '$nip'");

if (!$queryGuru || mysqli_num_rows($queryGuru) === 0) {
    header("Location: guru.php?msg=notfound");
    exit;
}

$data = mysqli_fetch_assoc($queryGuru);

// ===== PROSES UPDATE =====
if (isset($_POST['submit'])) {

    $namaBaru     = trim(htmlspecialchars($_POST['nama']));
    $domisilieBaru = trim(htmlspecialchars($_POST['domisili']));
    $teleponBaru  = trim(htmlspecialchars($_POST['telepon']));
    $agamaBaru    = trim(htmlspecialchars($_POST['agama']));

    // ===== Proses Upload Foto Baru =====
    // Kalau tidak upload foto baru, pakai foto lama
    $namaFoto = $data['foto_guru'];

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
            // Hapus foto lama jika ada
            if (!empty($data['foto_guru'])) {
                $pathLama = '../asset/image/' . $data['foto_guru'];
                if (file_exists($pathLama)) {
                    unlink($pathLama);
                }
            }
            $namaFoto = time() . '_' . $namaFile;
            move_uploaded_file($tmpFile, '../asset/image/' . $namaFoto);
        }
    }

    // ===== Jalankan UPDATE ke database =====
    if (empty($msg)) {
        $update = mysqli_query(
            $conn,
            "UPDATE tbl_guru SET
                nama_guru  = '$namaBaru',
                domisili   = '$domisilieBaru',
                telepon    = '$teleponBaru',
                agama      = '$agamaBaru',
                foto_guru  = '$namaFoto'
             WHERE nip = '$nip'"
        );

        if ($update && mysqli_affected_rows($conn) >= 0) {
            header("Location: guru.php?msg=update");
            exit;
        } else {
            $msg     = 'Gagal menyimpan perubahan. Silakan coba lagi.';
            $msgType = 'danger';
        }
    }

    // Refresh $data agar form tampil nilai terbaru setelah error
    $data['nama_guru'] = $namaBaru;
    $data['domisili']  = $domisilieBaru;
    $data['telepon']   = $teleponBaru;
    $data['agama']     = $agamaBaru;
}

require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mb-4">
            <h1 class="mt-4">Update Guru</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="guru.php" class="text-decoration-none fw-semibold">Data Guru</a>
                </li>
                <li class="breadcrumb-item active">Update Guru</li>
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
                    <i class="fa-solid fa-user-pen text-primary"></i>
                    <strong>Update Data Guru</strong>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">

                            <!-- ===== KOLOM KIRI: FORM ===== -->
                            <div class="col-lg-8">

                                <!-- NIP: readonly karena primary key -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-secondary small">
                                        NIP
                                        <span class="badge ms-1"
                                            style="background:#fef9c3; color:#854d0e; font-size:10px;">
                                            Tidak dapat diubah
                                        </span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-id-card text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            class="form-control border-start-0 ps-0 bg-light"
                                            value="<?= htmlspecialchars($data['nip']) ?>"
                                            readonly>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fa-solid fa-circle-info me-1"></i>
                                        NIP adalah identitas utama guru dan tidak dapat diubah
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
                                            value="<?= htmlspecialchars($data['nama_guru']) ?>"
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
                                            value="<?= htmlspecialchars($data['domisili']) ?>"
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
                                            value="<?= htmlspecialchars($data['telepon']) ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Agama -->
                                <div class="mb-4">
                                    <label for="agama" class="form-label fw-semibold text-secondary small">
                                        Agama <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-peace text-secondary"></i>
                                        </span>
                                        <!-- ✅ pakai $data['agama'] agar nilai lama terpilih -->
                                        <select name="agama" id="agama"
                                            class="form-select border-start-0" required>
                                            <option value="">— Pilih Agama —</option>
                                            <option value="Islam" <?= $data['agama'] == 'Islam'     ? 'selected' : '' ?>>Islam</option>
                                            <option value="Kristen" <?= $data['agama'] == 'Kristen'   ? 'selected' : '' ?>>Kristen</option>
                                            <option value="Katolik" <?= $data['agama'] == 'Katolik'   ? 'selected' : '' ?>>Katolik</option>
                                            <option value="Hindu" <?= $data['agama'] == 'Hindu'     ? 'selected' : '' ?>>Hindu</option>
                                            <option value="Buddha" <?= $data['agama'] == 'Buddha'    ? 'selected' : '' ?>>Buddha</option>
                                            <option value="Konghuchu" <?= $data['agama'] == 'Konghuchu' ? 'selected' : '' ?>>Konghuchu</option>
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

                                        <!-- ✅ Tampilkan foto lama dari database -->
                                        <?php if (!empty($data['foto_guru'])): ?>
                                            <img id="preview"
                                                src="<?= $main_url ?>asset/image/<?= htmlspecialchars($data['foto_guru']) ?>"
                                                alt="Foto Guru"
                                                style="width:100%; height:100%; object-fit:cover;">
                                        <?php else: ?>
                                            <img id="preview" src="" alt="Foto Guru"
                                                style="width:100%; height:100%; object-fit:cover; display:none;">
                                            <i class="fa-solid fa-user fa-3x text-primary opacity-50"
                                                id="placeholder-icon"></i>
                                        <?php endif; ?>
                                    </div>

                                    <p class="fw-semibold text-secondary small mb-1">Foto Guru</p>

                                    <?php if (!empty($data['foto_guru'])): ?>
                                        <small class="text-success mb-2">
                                            <i class="fa-solid fa-circle-check me-1"></i>Foto tersimpan
                                        </small>
                                    <?php endif; ?>

                                    <label for="foto"
                                        class="btn btn-outline-primary btn-sm px-3 mb-2"
                                        style="cursor:pointer;">
                                        <i class="fa-solid fa-upload me-1"></i>
                                        <?= !empty($data['foto_guru']) ? 'Ganti Foto' : 'Pilih Foto' ?>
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


    document.getElementById('foto').addEventListener('change', function(e) {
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
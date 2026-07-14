<?php
require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title   = "Update Siswa - SMP Negeri 01 Bogor";
$msg     = '';
$msgType = '';

// ===== Validasi NIS dari URL =====
if (!isset($_GET['nis']) || trim($_GET['nis']) === '') {
    header("Location: siswa.php?msg=error");
    exit;
}

$nis = trim($_GET['nis']);

// ===== Ambil data siswa dari database =====
$querySiswa = mysqli_query($conn, "SELECT * FROM tbl_siswa WHERE nis = '$nis'");

if (!$querySiswa || mysqli_num_rows($querySiswa) === 0) {
    header("Location: siswa.php?msg=notfound");
    exit;
}

$data = mysqli_fetch_assoc($querySiswa);

// ===== PROSES UPDATE =====
if (isset($_POST['submit'])) {

    $namaBaru    = trim(htmlspecialchars($_POST['nama']));
    $kelasBaru   = trim(htmlspecialchars($_POST['kelas']));
    $jurusanBaru = trim(htmlspecialchars($_POST['jurusan']));
    $alamatBaru  = trim(htmlspecialchars($_POST['alamat']));

    // ===== Proses Upload Foto Baru =====
    // Kalau tidak upload foto baru, pakai foto lama
    $namaFoto = $data['foto_siswa'];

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
            if (!empty($data['foto_siswa'])) {
                $pathLama = '../asset/image/' . $data['foto_siswa'];
                if (file_exists($pathLama)) {
                    unlink($pathLama);
                }
            }
            // Simpan foto baru
            $namaFoto = time() . '_' . $namaFile;
            move_uploaded_file($tmpFile, '../asset/image/' . $namaFoto);
        }
    }

    // ===== Jalankan UPDATE ke database =====
    if (empty($msg)) {
        $update = mysqli_query(
            $conn,
            "UPDATE tbl_siswa SET
                nama_siswa  = '$namaBaru',
                kelas       = '$kelasBaru',
                jurusan     = '$jurusanBaru',
                alamat      = '$alamatBaru',
                foto_siswa  = '$namaFoto'
             WHERE nis = '$nis'"
        );

        if ($update && mysqli_affected_rows($conn) >= 0) {
            header("Location: siswa.php?msg=update");
            exit;
        } else {
            $msg     = 'Gagal menyimpan perubahan. Silakan coba lagi.';
            $msgType = 'danger';
        }
    }

    // Refresh $data agar form tampil nilai terbaru setelah error
    $data['nama_siswa'] = $namaBaru;
    $data['kelas']      = $kelasBaru;
    $data['jurusan']    = $jurusanBaru;
    $data['alamat']     = $alamatBaru;
}

require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mb-4">
            <h1 class="mt-4">Update Siswa</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="siswa.php" class="text-decoration-none fw-semibold">Data Siswa</a>
                </li>
                <li class="breadcrumb-item active">Update Siswa</li>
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
                    <strong>Update Data Siswa</strong>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">

                            <!-- ===== KOLOM KIRI: FORM ===== -->
                            <div class="col-lg-8">

                                <!-- NIS: readonly karena primary key, tidak boleh diubah -->
                                <div class="mb-3">
                                    <label for="nis" class="form-label fw-semibold text-secondary small">
                                        NIS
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
                                            value="<?= htmlspecialchars($data['nis']) ?>"
                                            readonly>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fa-solid fa-circle-info me-1"></i>
                                        NIS adalah identitas utama siswa dan tidak dapat diubah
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
                                            placeholder="Masukkan nama lengkap siswa"
                                            value="<?= htmlspecialchars($data['nama_siswa']) ?>"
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
                                            <option value="10" <?= $data['kelas'] == '10' ? 'selected' : '' ?>>10</option>
                                            <option value="11" <?= $data['kelas'] == '11' ? 'selected' : '' ?>>11</option>
                                            <option value="12" <?= $data['kelas'] == '12' ? 'selected' : '' ?>>12</option>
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
                                            <option value="Telekomunikasi Jaringan" <?= $data['jurusan'] == 'Telekomunikasi Jaringan' ? 'selected' : '' ?>>Telekomunikasi Jaringan</option>
                                            <option value="Teknik Kimia" <?= $data['jurusan'] == 'Teknik Kimia'            ? 'selected' : '' ?>>Teknik Kimia</option>
                                            <option value="Analyst Sistem" <?= $data['jurusan'] == 'Analyst Sistem'          ? 'selected' : '' ?>>Analyst Sistem</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Alamat -->
                                <div class="mb-3">
                                    <label for="alamat" class="form-label fw-semibold text-secondary small">
                                        Alamat <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-location-dot text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="alamat" id="alamat"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Masukkan alamat siswa"
                                            value="<?= htmlspecialchars($data['alamat']) ?>"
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

                                    <!-- Tampilkan foto lama atau placeholder -->
                                    <div class="mb-3"
                                        style="width:120px; height:120px; border-radius:50%;
                                                overflow:hidden; background:#e0e7ff;
                                                border:3px solid #c7d2fe; display:flex;
                                                align-items:center; justify-content:center;">

                                        <?php if (!empty($data['foto_siswa'])): ?>
                                            <img id="preview"
                                                src="<?= $main_url ?>asset/image/<?= htmlspecialchars($data['foto_siswa']) ?>"
                                                alt="Foto Siswa"
                                                style="width:100%; height:100%; object-fit:cover;">
                                        <?php else: ?>
                                            <img id="preview" src="" alt="Foto Siswa"
                                                style="width:100%; height:100%; object-fit:cover; display:none;">
                                            <i class="fa-solid fa-user fa-3x text-primary opacity-50"
                                                id="placeholder-icon"></i>
                                        <?php endif; ?>
                                    </div>

                                    <p class="fw-semibold text-secondary small mb-1">Foto Siswa</p>

                                    <?php if (!empty($data['foto_siswa'])): ?>
                                        <small class="text-success mb-2">
                                            <i class="fa-solid fa-circle-check me-1"></i>Foto tersimpan
                                        </small>
                                    <?php endif; ?>

                                    <label for="foto"
                                        class="btn btn-outline-primary btn-sm px-3 mb-2"
                                        style="cursor:pointer;">
                                        <i class="fa-solid fa-upload me-1"></i>
                                        <?= !empty($data['foto_siswa']) ? 'Ganti Foto' : 'Pilih Foto' ?>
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
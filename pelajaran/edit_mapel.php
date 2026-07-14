<?php
require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title   = "Edit Mata Pelajaran - SMP Negeri 01 Bogor";
$msg     = '';
$msgType = '';

// ===== Validasi ID dari URL =====
if (!isset($_GET['id']) || trim($_GET['id']) === '') {
    header("Location: pelajaran.php?msg=error");
    exit;
}

$id = (int) $_GET['id'];

// ===== Ambil data mapel dari database =====
$queryMapel = mysqli_query($conn, "SELECT * FROM tbl_pelajaran WHERE id = '$id'");

if (!$queryMapel || mysqli_num_rows($queryMapel) === 0) {
    header("Location: pelajaran.php?msg=notfound");
    exit;
}

$data = mysqli_fetch_assoc($queryMapel);

// ===== PROSES UPDATE =====
if (isset($_POST['submit'])) {

    $mapelBaru   = trim(htmlspecialchars($_POST['mapel']));
    $jurusanBaru = trim(htmlspecialchars($_POST['jurusan']));
    $guruBaru    = trim(htmlspecialchars($_POST['guru']));

    // Cek duplikat (kecuali data ini sendiri)
    $cek = mysqli_query(
        $conn,
        "SELECT * FROM tbl_pelajaran
         WHERE pelajaran = '$mapelBaru' AND jurusan = '$jurusanBaru' AND id != '$id'"
    );

    if (mysqli_num_rows($cek) > 0) {
        $msg     = 'Mata pelajaran sudah ada di jurusan tersebut.';
        $msgType = 'danger';
    } else {
        $update = mysqli_query(
            $conn,
            "UPDATE tbl_pelajaran SET
                pelajaran = '$mapelBaru',
                jurusan    = '$jurusanBaru',
                guru  = '$guruBaru'
             WHERE id = '$id'"
        );

        if ($update) {
            header("Location: pelajaran.php?msg=update");
            exit;
        } else {
            $msg     = 'Gagal menyimpan perubahan. Silakan coba lagi.';
            $msgType = 'danger';
        }
    }

    // Refresh data form jika gagal
    $data['nama_mapel'] = $mapelBaru;
    $data['jurusan']    = $jurusanBaru;
    $data['nama_guru']  = $guruBaru;
}

// Ambil data guru untuk dropdown
$queryGuru = mysqli_query($conn, "SELECT * FROM tbl_guru ORDER BY nama_guru ASC");

require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mb-4">
            <h1 class="mt-4">Edit Mata Pelajaran</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="pelajaran.php" class="text-decoration-none fw-semibold">Data Mata Pelajaran</a>
                </li>
                <li class="breadcrumb-item active">Edit Mata Pelajaran</li>
            </ol>

            <!-- ===== NOTIFIKASI ===== -->
            <?php if (!empty($msg)): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= $msg ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
                        <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                            <i class="fa-solid fa-pen-to-square text-primary"></i>
                            <strong>Edit Mata Pelajaran</strong>
                        </div>
                        <div class="card-body p-4">
                            <form action="" method="POST">

                                <!-- Mata Pelajaran -->
                                <div class="mb-3">
                                    <label for="mapel" class="form-label fw-semibold text-secondary small">
                                        Mata Pelajaran <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-book text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="mapel" id="mapel"
                                            class="form-control border-start-0 ps-0"
                                            value="<?= htmlspecialchars($data['pelajaran']) ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Jurusan -->
                                <div class="mb-3">
                                    <label for="jurusan" class="form-label fw-semibold text-secondary small">
                                        Jurusan <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-graduation-cap text-secondary"></i>
                                        </span>
                                        <select name="jurusan" id="jurusan"
                                            class="form-select border-start-0" required>
                                            <option value="">— Pilih Jurusan —</option>
                                            <option value="Umum" <?= $data['jurusan'] == 'Umum' ? 'selected' : '' ?>>Umum</option>
                                            <option value="Telekomunikasi Jaringan" <?= $data['jurusan'] == 'Telekomunikasi Jaringan' ? 'selected' : '' ?>>Telekomunikasi Jaringan</option>
                                            <option value="Teknik Kimia" <?= $data['jurusan'] == 'Teknik Kimia'            ? 'selected' : '' ?>>Teknik Kimia</option>
                                            <option value="Analyst Sistem" <?= $data['jurusan'] == 'Analyst Sistem'          ? 'selected' : '' ?>>Analyst Sistem</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Guru -->
                                <div class="mb-4">
                                    <label for="guru" class="form-label fw-semibold text-secondary small">
                                        Nama Guru <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-chalkboard-user text-secondary"></i>
                                        </span>
                                        <select name="guru" id="guru"
                                            class="form-select border-start-0" required>
                                            <option value="">— Pilih Guru —</option>
                                            <?php while ($dataGuru = mysqli_fetch_assoc($queryGuru)): ?>
                                                <option value="<?= htmlspecialchars($dataGuru['nama_guru']) ?>"
                                                    <?= $data['guru'] == $dataGuru['nama_guru'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($dataGuru['nama_guru']) ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <!-- Tombol -->
                                <div class="d-flex gap-2">
                                    <button type="submit" name="submit" class="btn btn-primary px-3">
                                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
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
</script>
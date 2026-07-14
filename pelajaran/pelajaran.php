<?php
require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title   = "Mata Pelajaran - SMP Negeri 01 Bogor";
$msg     = '';
$msgType = '';

// ===== PROSES SIMPAN =====
if (isset($_POST['submit'])) {
    $mapel   = trim(htmlspecialchars($_POST['mapel']));
    $jurusan = trim(htmlspecialchars($_POST['jurusan']));
    $guru    = trim(htmlspecialchars($_POST['guru']));

    $cek = mysqli_query(
        $conn,
        "SELECT * FROM tbl_pelajaran
         WHERE pelajaran = '$mapel' AND jurusan = '$jurusan'"
    );

    if (mysqli_num_rows($cek) > 0) {
        $msg     = 'Mata pelajaran sudah ada di jurusan tersebut.';
        $msgType = 'danger';
    } else {
        $query = mysqli_query(
            $conn,
            "INSERT INTO tbl_pelajaran (pelajaran, jurusan, guru)
             VALUES ('$mapel', '$jurusan', '$guru')"
        );

        if ($query) {
            header("Location: pelajaran.php?msg=success");
            exit;
        } else {
            $msg     = 'Gagal menyimpan data. Silakan coba lagi.';
            $msgType = 'danger';
        }
    }
}

// ===== PROSES HAPUS =====
if (isset($_GET['hapus'])) {
    $hapusId = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tbl_pelajaran WHERE id = '$hapusId'");
    header("Location: pelajaran.php?msg=delete");
    exit;
}

// ===== PAGINATION =====
$perPage     = 5;
$currentPage = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offSet      = ($currentPage - 1) * $perPage;


$totalMapel = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM tbl_pelajaran"));
$totalPages = ceil($totalMapel / $perPage);


$queryMapel = mysqli_query(
    $conn,
    "SELECT * FROM tbl_pelajaran ORDER BY id ASC LIMIT $perPage OFFSET $offSet"
);

// Ambil data guru untuk dropdown
$queryGuru = mysqli_query($conn, "SELECT * FROM tbl_guru ORDER BY nama_guru ASC");

require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Mata Pelajaran</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item active">Data Mata Pelajaran</li>
            </ol>

            <!-- ===== NOTIFIKASI ===== -->
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Mata pelajaran berhasil disimpan.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'delete'): ?>
                <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Mata pelajaran berhasil dihapus.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'update'): ?>
                <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Mata pelajaran berhasil diperbarui.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (!empty($msg)): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= $msg ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4">

                <!-- ===== KOLOM KIRI: FORM TAMBAH ===== -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
                        <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                            <i class="fa-solid fa-plus-circle text-primary"></i>
                            <strong>Tambah Mata Pelajaran</strong>
                        </div>
                        <div class="card-body p-4">
                            <form action="" method="POST">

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
                                            placeholder="Masukkan mata pelajaran"
                                            value="<?= htmlspecialchars($_POST['mapel'] ?? '') ?>"
                                            required>
                                    </div>
                                </div>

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
                                            <option value="Umum" <?= ($_POST['jurusan'] ?? '') == 'Umum'                  ? 'selected' : '' ?>>Umum</option>
                                            <option value="Telekomunikasi Jaringan" <?= ($_POST['jurusan'] ?? '') == 'Telekomunikasi Jaringan' ? 'selected' : '' ?>>Telekomunikasi Jaringan</option>
                                            <option value="Teknik Kimia" <?= ($_POST['jurusan'] ?? '') == 'Teknik Kimia'          ? 'selected' : '' ?>>Teknik Kimia</option>
                                            <option value="Analyst Sistem" <?= ($_POST['jurusan'] ?? '') == 'Analyst Sistem'        ? 'selected' : '' ?>>Analyst Sistem</option>
                                        </select>
                                    </div>
                                </div>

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
                                                    <?= ($_POST['guru'] ?? '') == $dataGuru['nama_guru'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($dataGuru['nama_guru']) ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <div class="d-flex gap-2">
                                    <button type="reset" class="btn btn-outline-danger px-3">
                                        <i class="fa-solid fa-arrow-rotate-right me-1"></i> Reset
                                    </button>
                                    <button type="submit" name="submit" class="btn btn-primary px-3">
                                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- ===== KOLOM KANAN: TABEL ===== -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">

                        <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                            <i class="fa-solid fa-book text-primary"></i>
                            <strong>Data Mata Pelajaran</strong>
                            <span class="badge rounded-pill ms-1"
                                style="background:#ede9fe; color:#5b21b6; font-size:11px;">
                                <?= $totalMapel ?> mata pelajaran
                            </span>
                        </div>

                        <!-- Search & info -->
                        <div class="px-4 py-3 border-bottom bg-white d-flex align-items-center justify-content-between">
                            <div class="input-group" style="max-width:240px;">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fa-solid fa-search text-secondary fa-sm"></i>
                                </span>
                                <input type="text"
                                    id="searchInput"
                                    class="form-control border-start-0 ps-0"
                                    placeholder="Cari mata pelajaran..."
                                    onkeyup="filterTable()">
                            </div>
                            <small class="text-muted">
                                Menampilkan
                                <strong><?= $offSet + 1 ?>–<?= min($offSet + $perPage, $totalMapel) ?></strong>
                                dari <strong><?= $totalMapel ?></strong> data
                            </small>
                        </div>

                        <!-- Tabel -->
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="tableMapel">
                                    <thead style="background:#f8fafc;">
                                        <tr>
                                            <th class="px-4 py-3 text-uppercase"
                                                style="font-size:11px; color:#64748b; letter-spacing:.5px; width:50px;">No</th>
                                            <th class="py-3 text-uppercase"
                                                style="font-size:11px; color:#64748b; letter-spacing:.5px;">Mata Pelajaran</th>
                                            <th class="py-3 text-uppercase"
                                                style="font-size:11px; color:#64748b; letter-spacing:.5px;">Jurusan</th>
                                            <th class="py-3 text-uppercase"
                                                style="font-size:11px; color:#64748b; letter-spacing:.5px;">Guru</th>
                                            <th class="py-3 text-center text-uppercase"
                                                style="font-size:11px; color:#64748b; letter-spacing:.5px; width:140px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($totalMapel == 0): ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-5 text-muted">
                                                    <i class="fa-solid fa-book fa-2x mb-2 d-block opacity-25"></i>
                                                    Belum ada data mata pelajaran
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php
                                            $no = $offSet + 1;
                                            while ($mapel = mysqli_fetch_assoc($queryMapel)):
                                            ?>
                                                <tr>
                                                    <td class="px-4"
                                                        style="color:#94a3b8; font-size:12px; font-weight:600; vertical-align:middle;">
                                                        <?= str_pad($no, 2, '0', STR_PAD_LEFT) ?>
                                                    </td>
                                                    <td style="vertical-align:middle;">
                                                        <div style="font-weight:500; color:#1e293b; font-size:13px;">
                                                            <?= htmlspecialchars($mapel['pelajaran']) ?>
                                                        </div>
                                                    </td>
                                                    <td style="vertical-align:middle;">
                                                        <span style="display:inline-block; padding:3px 10px;
                                                                     background:#ede9fe; color:#5b21b6;
                                                                     border-radius:6px; font-size:11px; font-weight:500;">
                                                            <?= htmlspecialchars($mapel['jurusan']) ?>
                                                        </span>
                                                    </td>
                                                    <td style="font-size:13px; color:#475569; vertical-align:middle;">
                                                        <i class="fa-solid fa-chalkboard-user text-secondary me-1"
                                                            style="font-size:11px;"></i>
                                                        <?= htmlspecialchars($mapel['guru']) ?>
                                                    </td>

                                                    <td class="text-center" style="vertical-align:middle;">
                                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                                            <a href="<?= $main_url ?>pelajaran/edit_mapel.php?id=<?= $mapel['id'] ?>"
                                                                style="display:inline-flex; align-items:center; gap:4px;
                                                                      padding:5px 10px; background:#ede9fe; color:#5b21b6;
                                                                      border-radius:6px; font-size:12px; font-weight:500;
                                                                      text-decoration:none;">
                                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                                            </a>
                                                            <a href="<?= $main_url ?>pelajaran/hapus_mapel.php?id=<?= $mapel['id'] ?>"
                                                                onclick="return confirm('Yakin ingin menghapus mata pelajaran <?= htmlspecialchars($mapel['pelajaran']) ?>?')"
                                                                style="display:inline-flex; align-items:center; gap:4px;
                                                                      padding:5px 10px; background:#fef2f2; color:#b91c1c;
                                                                      border-radius:6px; font-size:12px; font-weight:500;
                                                                      text-decoration:none;">
                                                                <i class="fa-solid fa-trash"></i> Hapus
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php $no++;
                                            endwhile; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- ===== PAGINATION ===== -->
                        <?php if ($totalPages > 1): ?>
                            <div class="card-footer bg-white border-top d-flex align-items-center justify-content-between py-3 px-4">
                                <small class="text-muted">
                                    Halaman <strong><?= $currentPage ?></strong>
                                    dari <strong><?= $totalPages ?></strong>
                                </small>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0 gap-1">


                                        <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
                                            <a class="page-link" href="?page=1"
                                                style="border-radius:6px !important; font-size:12px;">&laquo;</a>
                                        </li>


                                        <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
                                            <a class="page-link" href="?page=<?= $currentPage - 1 ?>"
                                                style="border-radius:6px !important; font-size:12px;">&lsaquo;</a>
                                        </li>

                                        <!-- Nomor halaman -->
                                        <?php
                                        $start = max(1, $currentPage - 2);
                                        $end   = min($totalPages, $currentPage + 2);
                                        if ($end - $start < 4) {
                                            if ($start == 1) $end   = min($totalPages, $start + 4);
                                            else             $start = max(1, $end - 4);
                                        }
                                        for ($i = $start; $i <= $end; $i++): ?>
                                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                                <a class="page-link" href="?page=<?= $i ?>"
                                                    style="border-radius:6px !important; font-size:12px;
                                                      <?= $i == $currentPage
                                                            ? 'background:#4f46e5; border-color:#4f46e5; color:#fff;'
                                                            : '' ?>">
                                                    <?= $i ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>


                                        <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
                                            <a class="page-link" href="?page=<?= $currentPage + 1 ?>"
                                                style="border-radius:6px !important; font-size:12px;">&rsaquo;</a>
                                        </li>


                                        <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
                                            <a class="page-link" href="?page=<?= $totalPages ?>"
                                                style="border-radius:6px !important; font-size:12px;">&raquo;</a>
                                        </li>

                                    </ul>
                                </nav>
                            </div>
                        <?php endif; ?>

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

    // ===== Search real-time =====
    function filterTable() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#tableMapel tbody tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
        });
    }
</script>
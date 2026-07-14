<?php
session_start();
require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title = "Siswa - SMP Negeri 01 Bogor";

// ===== PAGINATION =====
$perPage     = 10;
$currentPage = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset      = ($currentPage - 1) * $perPage;

// Hitung total data
$totalSiswa  = mysqli_num_rows(mysqli_query($conn, "SELECT nis FROM tbl_siswa"));
$totalPages  = ceil($totalSiswa / $perPage);


$querySiswa  = mysqli_query(
    $conn,
    "SELECT * FROM tbl_siswa ORDER BY nis ASC LIMIT $perPage OFFSET $offset"
);

require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Siswa</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item active">Data Siswa</li>
            </ol>

            <!-- ===== NOTIFIKASI ===== -->
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Data siswa berhasil disimpan.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'delete'): ?>
                <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Data siswa berhasil dihapus.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'update'): ?>
                <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Data siswa berhasil diperbarui.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">

                <!-- ===== HEADER CARD ===== -->
                <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-users text-primary"></i>
                        <strong>Data Siswa</strong>
                        <span class="badge rounded-pill"
                            style="background:#ede9fe; color:#5b21b6; font-size:11px;">
                            <?= $totalSiswa ?> siswa
                        </span>
                    </div>
                    <a href="<?= $main_url ?>siswa/tambah_siswa.php"
                        class="btn btn-primary btn-sm d-flex align-items-center gap-1 px-3">
                        <i class="fa-solid fa-plus"></i> Tambah Siswa
                    </a>
                </div>

                <!-- ===== SEARCH BAR & INFO ===== -->
                <div class="px-4 py-3 border-bottom bg-white d-flex align-items-center justify-content-between">
                    <div class="input-group" style="max-width:280px;">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa-solid fa-search text-secondary fa-sm"></i>
                        </span>
                        <input type="text"
                            id="searchInput"
                            class="form-control border-start-0 ps-0"
                            placeholder="Cari nama atau NIS..."
                            onkeyup="filterTable()">
                    </div>
                    <small class="text-muted">
                        Menampilkan
                        <strong><?= $offset + 1 ?>–<?= min($offset + $perPage, $totalSiswa) ?></strong>
                        dari <strong><?= $totalSiswa ?></strong> data
                    </small>
                </div>

                <!-- ===== TABEL ===== -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="tableSiswa">
                            <thead style="background:#f8fafc;">
                                <tr>
                                    <th class="px-4 py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:50px;">No</th>
                                    <th class="py-3 text-center text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:80px;">Foto</th>
                                    <th class="py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px;">NIS</th>
                                    <th class="py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px;">Nama</th>
                                    <th class="py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:100px;">Kelas</th>
                                    <th class="py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px;">Jurusan</th>
                                    <th class="py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px;">Alamat</th>
                                    <th class="py-3 text-center text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($totalSiswa == 0): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-users-slash fa-2x mb-2 d-block opacity-25"></i>
                                            Belum ada data siswa
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = $offset + 1;
                                    while ($siswa = mysqli_fetch_assoc($querySiswa)): ?>
                                        <tr>
                                            <!-- No -->
                                            <td class="px-4" style="color:#94a3b8; font-size:12px; font-weight:600; vertical-align:middle;">
                                                <?= str_pad($no, 2, '0', STR_PAD_LEFT) ?>
                                            </td>

                                            <!-- Foto -->
                                            <td class="text-center" style="vertical-align:middle;">
                                                <?php if (!empty($siswa['foto_siswa'])): ?>
                                                    <img src="<?= $main_url ?>asset/image/<?= htmlspecialchars($siswa['foto_siswa']) ?>"
                                                        alt="<?= htmlspecialchars($siswa['nama_siswa']) ?>"
                                                        style="width:42px; height:42px; border-radius:50%;
                                                                object-fit:cover; border:2px solid #e0e7ff;">
                                                <?php else: ?>
                                                    <div style="width:42px; height:42px; border-radius:50%;
                                                                background:#e0e7ff; display:flex; align-items:center;
                                                                justify-content:center; margin:0 auto;">
                                                        <i class="fa-solid fa-user text-primary opacity-50"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>

                                            <!-- NIS -->
                                            <td style="vertical-align:middle;">
                                                <span style="display:inline-block; padding:3px 10px;
                                                             background:#ede9fe; color:#5b21b6;
                                                             border-radius:6px; font-size:12px; font-weight:500;">
                                                    <?= htmlspecialchars($siswa['nis']) ?>
                                                </span>
                                            </td>

                                            <!-- Nama -->
                                            <td style="vertical-align:middle;">
                                                <div style="font-weight:500; color:#1e293b; font-size:13px;">
                                                    <?= htmlspecialchars($siswa['nama_siswa']) ?>
                                                </div>
                                            </td>

                                            <!-- Kelas -->
                                            <td style="vertical-align:middle;">
                                                <span style="display:inline-block; padding:3px 10px;
                                                             background:#ede9fe; color:#5b21b6;
                                                             border-radius:6px; font-size:12px; font-weight:500;">
                                                    <?= htmlspecialchars($siswa['kelas']) ?>
                                                </span>
                                            </td>

                                            <!-- Jurusan -->
                                            <td style="vertical-align:middle;">
                                                <span style="display:inline-block; padding:3px 10px;
                                                             background:#f0fdf4; color:#166534;
                                                             border-radius:6px; font-size:12px; font-weight:500;">
                                                    <?= htmlspecialchars($siswa['jurusan']) ?>
                                                </span>
                                            </td>

                                            <!-- Alamat -->
                                            <td style="font-size:12px; color:#64748b; vertical-align:middle;">
                                                <?= htmlspecialchars($siswa['alamat']) ?>
                                            </td>

                                            <!-- Aksi -->
                                            <td class="text-center" style="vertical-align:middle;">
                                                <div class="d-flex align-items-center justify-content-center gap-1">
                                                    <a href="<?= $main_url ?>siswa/edit_siswa.php?nis=<?= $siswa['nis'] ?>"
                                                        style="display:inline-flex; align-items:center; gap:4px;
                                                              padding:5px 12px; background:#ede9fe; color:#5b21b6;
                                                              border-radius:6px; font-size:12px; font-weight:500;
                                                              text-decoration:none;">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </a>
                                                    <a href="<?= $main_url ?>siswa/hapus_siswa.php?nis=<?= $siswa['nis'] ?>"
                                                        onclick="return confirm('Yakin ingin menghapus data siswa <?= htmlspecialchars($siswa['nama_siswa']) ?>?')"
                                                        style="display:inline-flex; align-items:center; gap:4px;
                                                              padding:5px 12px; background:#fef2f2; color:#b91c1c;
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
                            Halaman <strong><?= $currentPage ?></strong> dari <strong><?= $totalPages ?></strong>
                        </small>
                        <nav>
                            <ul class="pagination pagination-sm mb-0 gap-1">

                                <!-- Tombol Pertama -->
                                <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
                                    <a class="page-link rounded"
                                        href="?page=1"
                                        style="border-radius:6px !important; font-size:12px;">
                                        &laquo;
                                    </a>
                                </li>

                                <!-- Tombol Sebelumnya -->
                                <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
                                    <a class="page-link rounded"
                                        href="?page=<?= $currentPage - 1 ?>"
                                        style="border-radius:6px !important; font-size:12px;">
                                        &lsaquo;
                                    </a>
                                </li>

                                <!-- Nomor Halaman -->
                                <?php
                                // Tampilkan max 5 halaman di sekitar halaman aktif
                                $start = max(1, $currentPage - 2);
                                $end   = min($totalPages, $currentPage + 2);

                                // Pastikan selalu tampil 5 halaman jika memungkinkan
                                if ($end - $start < 4) {
                                    if ($start == 1) $end   = min($totalPages, $start + 4);
                                    else             $start = max(1, $end - 4);
                                }

                                for ($i = $start; $i <= $end; $i++): ?>
                                    <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                        <a class="page-link"
                                            href="?page=<?= $i ?>"
                                            style="border-radius:6px !important; font-size:12px;
                                              <?= $i == $currentPage
                                                    ? 'background:#4f46e5; border-color:#4f46e5; color:#fff;'
                                                    : '' ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <!-- Tombol Selanjutnya -->
                                <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?page=<?= $currentPage + 1 ?>"
                                        style="border-radius:6px !important; font-size:12px;">
                                        &rsaquo;
                                    </a>
                                </li>

                                <!-- Tombol Terakhir -->
                                <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
                                    <a class="page-link"
                                        href="?page=<?= $totalPages ?>"
                                        style="border-radius:6px !important; font-size:12px;">
                                        &raquo;
                                    </a>
                                </li>

                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>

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
        const rows = document.querySelectorAll('#tableSiswa tbody tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
        });
    }
</script>
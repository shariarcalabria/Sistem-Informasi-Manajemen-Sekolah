<?php
require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title = "Ujian - SMP Negeri 01 Bogor";

// Hitung total untuk kartu ringkasan
$totalUjian = mysqli_num_rows(mysqli_query($conn, "SELECT no_ujian FROM tbl_ujian"));
$totalLulus = mysqli_num_rows(mysqli_query($conn, "SELECT no_ujian FROM tbl_ujian WHERE hasil_ujian = 'LULUS'"));
$totalGagal = mysqli_num_rows(mysqli_query($conn, "SELECT no_ujian FROM tbl_ujian WHERE hasil_ujian = 'GAGAL'"));

require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Ujian</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item">
                    <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                </li>
                <li class="breadcrumb-item active">Data Ujian</li>
            </ol>

            <!-- ===== KARTU RINGKASAN ===== -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-body d-flex align-items-center gap-3 py-3">
                            <div style="width:46px; height:46px; border-radius:10px; background:#ede9fe;
                                        display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <i class="fa-solid fa-file-circle-check fa-lg text-primary"></i>
                            </div>
                            <div>
                                <div style="font-size:11px; color:#94a3b8; font-weight:500;
                                            text-transform:uppercase; letter-spacing:.5px;">Total Ujian</div>
                                <div style="font-size:24px; font-weight:700; color:#1e293b; line-height:1.2;">
                                    <?= $totalUjian ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-body d-flex align-items-center gap-3 py-3">
                            <div style="width:46px; height:46px; border-radius:10px; background:#f0fdf4;
                                        display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <i class="fa-solid fa-circle-check fa-lg" style="color:#166534;"></i>
                            </div>
                            <div>
                                <div style="font-size:11px; color:#94a3b8; font-weight:500;
                                            text-transform:uppercase; letter-spacing:.5px;">Lulus</div>
                                <div style="font-size:24px; font-weight:700; color:#166534; line-height:1.2;">
                                    <?= $totalLulus ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-body d-flex align-items-center gap-3 py-3">
                            <div style="width:46px; height:46px; border-radius:10px; background:#fef2f2;
                                        display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <i class="fa-solid fa-circle-xmark fa-lg" style="color:#b91c1c;"></i>
                            </div>
                            <div>
                                <div style="font-size:11px; color:#94a3b8; font-weight:500;
                                            text-transform:uppercase; letter-spacing:.5px;">Tidak Lulus</div>
                                <div style="font-size:24px; font-weight:700; color:#b91c1c; line-height:1.2;">
                                    <?= $totalGagal ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== CARD TABEL ===== -->
            <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">

                <!-- Header card -->
                <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-file-circle-check text-primary"></i>
                        <strong>Data Nilai Ujian Siswa</strong>
                        <span class="badge rounded-pill"
                            style="background:#ede9fe; color:#5b21b6; font-size:11px;">
                            <?= $totalUjian ?> data
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <!-- Tombol Cetak -->
                        <div class="dropdown">
                            <button type="button"
                                class="btn btn-outline-secondary btn-sm dropdown-toggle d-flex align-items-center gap-1"
                                data-bs-toggle="dropdown">
                                <i class="fa-solid fa-print"></i> Cetak
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <button type="button"
                                        onclick="printDoc()"
                                        class="dropdown-item d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-file-alt text-primary"></i> Hasil Ujian
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <!-- Tombol Tambah -->
                        <a href="../ujian/nilai_ujian.php"
                            class="btn btn-primary btn-sm d-flex align-items-center gap-1 px-3">
                            <i class="fa-solid fa-plus"></i> Tambah Nilai Ujian
                        </a>
                    </div>
                </div>

                <!-- Search bar -->
                <div class="px-4 py-3 border-bottom bg-white">
                    <div class="input-group" style="max-width:280px;">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fa-solid fa-search text-secondary fa-sm"></i>
                        </span>
                        <input type="text"
                            id="searchInput"
                            class="form-control border-start-0 ps-0"
                            placeholder="Cari NIS atau no ujian..."
                            onkeyup="filterTable()">
                    </div>
                </div>

                <!-- Tabel -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="tableUjian">
                            <thead style="background:#f8fafc;">
                                <tr>
                                    <th class="px-4 py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:50px;">No</th>
                                    <th class="py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:120px;">No Ujian</th>
                                    <th class="py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px;">NIS</th>
                                    <th class="py-3 text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px;">Jurusan</th>
                                    <th class="py-3 text-center text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:110px;">Terendah</th>
                                    <th class="py-3 text-center text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:110px;">Tertinggi</th>
                                    <th class="py-3 text-center text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:110px;">Rata-rata</th>
                                    <th class="py-3 text-center text-uppercase"
                                        style="font-size:11px; color:#64748b; letter-spacing:.5px; width:130px;">Hasil Ujian</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $queryUjian = mysqli_query($conn, "SELECT * FROM tbl_ujian");

                                if (mysqli_num_rows($queryUjian) == 0): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-file-circle-xmark fa-2x mb-2 d-block opacity-25"></i>
                                            Belum ada data nilai ujian
                                        </td>
                                    </tr>
                                    <?php
                                else:
                                    $no = 1;
                                    while ($ujian = mysqli_fetch_array($queryUjian)):
                                        // Warna rata-rata
                                        $rata = $ujian['nilai_rata'];
                                        if ($rata >= 75) {
                                            $rataColor = '#166534';
                                            $rataBg = '#f0fdf4';
                                        } elseif ($rata >= 60) {
                                            $rataColor = '#854d0e';
                                            $rataBg = '#fefce8';
                                        } else {
                                            $rataColor = '#b91c1c';
                                            $rataBg = '#fef2f2';
                                        }
                                    ?>
                                        <tr>
                                            <!-- No -->
                                            <td class="px-4"
                                                style="color:#94a3b8; font-size:12px; font-weight:600; vertical-align:middle;">
                                                <?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?>
                                            </td>

                                            <!-- No Ujian -->
                                            <td style="vertical-align:middle;">
                                                <span style="display:inline-block; padding:3px 10px;
                                                         background:#f1f5f9; color:#475569;
                                                         border-radius:6px; font-size:12px; font-weight:600;
                                                         font-family:monospace;">
                                                    <?= htmlspecialchars($ujian['no_ujian']) ?>
                                                </span>
                                            </td>

                                            <!-- NIS -->
                                            <td style="vertical-align:middle;">
                                                <div style="font-weight:500; color:#1e293b; font-size:13px;">
                                                    <?= htmlspecialchars($ujian['nis']) ?>
                                                </div>
                                                <div style="font-size:11px; color:#94a3b8; margin-top:2px;">
                                                    <i class="fa-solid fa-calendar fa-xs me-1"></i>
                                                    <?= htmlspecialchars($ujian['tanggal_ujian']) ?>
                                                </div>
                                            </td>

                                            <!-- Jurusan -->
                                            <td style="vertical-align:middle;">
                                                <span style="display:inline-block; padding:3px 10px;
                                                         background:#ede9fe; color:#5b21b6;
                                                         border-radius:6px; font-size:11px; font-weight:500;">
                                                    <?= htmlspecialchars($ujian['jurusan']) ?>
                                                </span>
                                            </td>

                                            <!-- Nilai Terendah -->
                                            <td class="text-center" style="vertical-align:middle;">
                                                <span style="display:inline-block; padding:3px 12px;
                                                         background:#fef2f2; color:#b91c1c;
                                                         border-radius:6px; font-size:13px; font-weight:600;">
                                                    <?= htmlspecialchars($ujian['nilai_terendah']) ?>
                                                </span>
                                            </td>

                                            <!-- Nilai Tertinggi -->
                                            <td class="text-center" style="vertical-align:middle;">
                                                <span style="display:inline-block; padding:3px 12px;
                                                         background:#f0fdf4; color:#166534;
                                                         border-radius:6px; font-size:13px; font-weight:600;">
                                                    <?= htmlspecialchars($ujian['nilai_tertinggi']) ?>
                                                </span>
                                            </td>

                                            <!-- Rata-rata -->
                                            <td class="text-center" style="vertical-align:middle;">
                                                <span style="display:inline-block; padding:3px 12px;
                                                         background:<?= $rataBg ?>; color:<?= $rataColor ?>;
                                                         border-radius:6px; font-size:13px; font-weight:600;">
                                                    <?= number_format($ujian['nilai_rata'], 1) ?>
                                                </span>
                                            </td>

                                            <!-- Hasil Ujian -->
                                            <td class="text-center" style="vertical-align:middle;">
                                                <?php if ($ujian['hasil_ujian'] == 'LULUS'): ?>
                                                    <span style="display:inline-flex; align-items:center; gap:5px;
                                                             padding:5px 14px; background:#f0fdf4; color:#166534;
                                                             border-radius:20px; font-size:12px; font-weight:600;">
                                                        <i class="fa-solid fa-circle-check" style="font-size:11px;"></i>
                                                        LULUS
                                                    </span>
                                                <?php else: ?>
                                                    <span style="display:inline-flex; align-items:center; gap:5px;
                                                             padding:5px 14px; background:#fef2f2; color:#b91c1c;
                                                             border-radius:20px; font-size:12px; font-weight:600;">
                                                        <i class="fa-solid fa-circle-xmark" style="font-size:11px;"></i>
                                                        GAGAL
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                <?php endwhile;
                                endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>


    <script>
        function printDoc() {
            const myWindow = window.open("../report/report_ujian.php", "",
                "width=900, height=900, left=100");
        }

        function filterTable() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#tableUjian tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
            });
        }

        let noUjian = document.getElementById("no");

        function previewPDF() {
            if (noUjian.value != '') {
                const myWindow = window.open("../report/report_nilai.php?noUjian=" + noUjian.value);
            }
        }
    </script>

    <?php require_once '../template/footer.php'; ?>
</div>
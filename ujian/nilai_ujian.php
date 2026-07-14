<?php
require_once '../koneksi.php';

/** @var mysqli $conn */
/** @var string $main_url */

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title   = "Nilai Ujian - SMP Negeri 01 Bogor";
$msg     = '';
$msgType = '';

// ===== Generate nomor ujian otomatis =====
$queryNilai = mysqli_query($conn, "SELECT MAX(no_ujian) AS maxno FROM tbl_ujian");
$nilaiMax   = mysqli_fetch_assoc($queryNilai);
$maxno      = $nilaiMax['maxno'] ?? 'UTS-000';
$noUrut     = (int) substr($maxno, 4, 3);
$noUrut++;
$maxno = "UTS-" . sprintf("%03d", $noUrut);

// ===== PROSES SIMPAN =====
if (isset($_POST['submit'])) {

    $no_ujian = htmlspecialchars($_POST['noujian']);
    $tanggal  = htmlspecialchars($_POST['tanggal']);
    $nis      = htmlspecialchars($_POST['nis']);
    $jurusan  = htmlspecialchars($_POST['jurusan']);
    $sum      = htmlspecialchars($_POST['sum']);
    $min      = htmlspecialchars($_POST['min']);
    $max      = htmlspecialchars($_POST['max']);
    $avg      = htmlspecialchars($_POST['avg']);

    $hasilUjian = ($min < 50 || $avg < 60) ? 'GAGAL' : 'LULUS';

    $mapel = $_POST['mapel']  ?? [];
    $nilai = $_POST['nilai']  ?? [];
    $jur1  = $_POST['jrsan']  ?? [];

    // Simpan ke tbl_ujian
    mysqli_query(
        $conn,
        "INSERT INTO tbl_ujian
            (no_ujian, tanggal_ujian, nis, jurusan, total_nilai, nilai_terendah, nilai_tertinggi, nilai_rata, hasil_ujian)
         VALUES
            ('$no_ujian', '$tanggal', '$nis', '$jurusan', $sum, $min, $max, $avg, '$hasilUjian')"
    );


    foreach ($mapel as $index => $namMapel) {
        $nilaiMapel  = isset($nilai[$index]) ? (int) $nilai[$index] : 0;
        $jurusanMapel = isset($jur1[$index])  ? mysqli_real_escape_string($conn, $jur1[$index]) : '';
        $namMapel    = mysqli_real_escape_string($conn, $namMapel);


        mysqli_query(
            $conn,
            "INSERT INTO tbl_nilai_ujian (no_ujian, pelajaran, jurusan, nilai_ujian)
             VALUES ('$no_ujian', '$namMapel', '$jurusanMapel', $nilaiMapel)"
        );
    }

    header("Location: nilai_ujian.php?msg=$hasilUjian&nis=$nis");
    exit;
}

require_once '../template/header.php';
require_once '../template/navbar.php';
require_once '../template/sidebar.php';
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mb-4">

            <!-- ===== HEADER ===== -->
            <div class="row align-items-start mt-4 mb-3">
                <div class="col-lg-7">
                    <h1 class="mb-1">Nilai Ujian</h1>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="../index.php" class="text-decoration-none fw-semibold">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="ujian.php" class="text-decoration-none fw-semibold">Data Nilai Ujian</a>
                        </li>
                        <li class="breadcrumb-item active">Input Nilai</li>
                    </ol>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0 mt-2"
                        style="background:#fefce8; border-left:4px solid #f59e0b !important; border-radius:10px;">
                        <div class="card-body py-2 px-3">
                            <div class="fw-semibold text-warning-emphasis mb-1">
                                <i class="fa-solid fa-circle-exclamation me-1"></i>Syarat Kelulusan
                            </div>
                            <ul class="mb-0 ps-3" style="font-size:12px; color:#92400e;">
                                <li>Nilai tiap mata pelajaran tidak boleh di bawah <strong>50</strong></li>
                                <li>Nilai rata-rata tidak boleh di bawah <strong>60</strong></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== NOTIFIKASI ===== -->
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'LULUS'): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>
                        Selamat! Siswa dengan NIS <strong><?= htmlspecialchars($_GET['nis'] ?? '') ?></strong>
                        dinyatakan <strong>LULUS</strong> ujian.
                    </span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'GAGAL'): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 auto-dismiss" role="alert">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <span>
                        Siswa dengan NIS <strong><?= htmlspecialchars($_GET['nis'] ?? '') ?></strong>
                        dinyatakan <strong>TIDAK LULUS</strong> ujian.
                    </span>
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

            <!-- ===== FORM ===== -->
            <form action="" method="POST">
                <div class="row g-4">

                    <!-- ===== KOLOM KIRI ===== -->
                    <div class="col-lg-4">

                        <!-- Data Peserta -->
                        <div class="card border-0 shadow-sm mb-3" style="border-radius:14px; overflow:hidden;">
                            <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                                <i class="fa-solid fa-users text-primary"></i>
                                <strong>Data Peserta Ujian</strong>
                            </div>
                            <div class="card-body p-4">

                                <!-- No Ujian -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-secondary small">No Ujian</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-hashtag text-secondary"></i>
                                        </span>
                                        <input type="text"
                                            name="noujian" id="noUjian"
                                            class="form-control border-start-0 ps-0 bg-light"
                                            value="<?= $maxno ?>"
                                            readonly>
                                    </div>
                                </div>

                                <!-- Tanggal -->
                                <div class="mb-3">
                                    <label for="tanggal" class="form-label fw-semibold text-secondary small">
                                        Tanggal Ujian <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-calendar-days text-secondary"></i>
                                        </span>
                                        <input type="date"
                                            name="tanggal" id="tanggal"
                                            class="form-control border-start-0 ps-0"
                                            required>
                                    </div>
                                </div>

                                <!-- NIS Siswa -->
                                <div class="mb-3">
                                    <label for="nis" class="form-label fw-semibold text-secondary small">
                                        Siswa <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-user-graduate text-secondary"></i>
                                        </span>
                                        <select name="nis" id="nis" class="form-select border-start-0" required>
                                            <option value="">— Pilih Siswa —</option>
                                            <?php
                                            $querySiswa = mysqli_query($conn, "SELECT * FROM tbl_siswa ORDER BY nama_siswa ASC");
                                            while ($siswa = mysqli_fetch_assoc($querySiswa)): ?>
                                                <option value="<?= htmlspecialchars($siswa['nis']) ?>">
                                                    <?= htmlspecialchars($siswa['nis'] . ' - ' . $siswa['nama_siswa']) ?>
                                                </option>
                                            <?php endwhile; ?>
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
                                            <i class="fa-solid fa-graduation-cap text-secondary"></i>
                                        </span>
                                        <select name="jurusan" id="jurusan" class="form-select border-start-0" required>
                                            <option value="">— Pilih Jurusan —</option>
                                            <option value="Telekomunikasi Jaringan">Telekomunikasi Jaringan</option>
                                            <option value="Teknik Kimia">Teknik Kimia</option>
                                            <option value="Analyst Sistem">Analyst Sistem</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Rekap Nilai -->
                        <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
                            <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 py-3 px-4">
                                <i class="fa-solid fa-chart-simple text-primary"></i>
                                <strong>Rekap Nilai</strong>
                            </div>
                            <div class="card-body p-4">

                                <?php
                                $rekap = [
                                    ['id' => 'sum', 'label' => 'Total Nilai',    'icon' => 'fa-sigma',        'placeholder' => 'Total semua nilai'],
                                    ['id' => 'min', 'label' => 'Nilai Terendah', 'icon' => 'fa-arrow-down',   'placeholder' => 'Nilai paling rendah'],
                                    ['id' => 'max', 'label' => 'Nilai Tertinggi', 'icon' => 'fa-arrow-up',     'placeholder' => 'Nilai paling tinggi'],
                                    ['id' => 'avg', 'label' => 'Nilai Rata-rata', 'icon' => 'fa-calculator',   'placeholder' => 'Rata-rata semua nilai'],
                                ];
                                foreach ($rekap as $r): ?>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-secondary small">
                                            <?= $r['label'] ?>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fa-solid <?= $r['icon'] ?> text-secondary"></i>
                                            </span>
                                            <input type="text"
                                                name="<?= $r['id'] ?>"
                                                id="<?= $r['id'] ?>"
                                                class="form-control border-start-0 ps-0 bg-light"
                                                placeholder="<?= $r['placeholder'] ?>"
                                                required readonly>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                            </div>
                        </div>
                    </div>

                    <!-- ===== KOLOM KANAN ===== -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm h-100" style="border-radius:14px; overflow:hidden;">
                            <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 px-4">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-pen-to-square text-primary"></i>
                                    <strong>Input Nilai Ujian</strong>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="reset" class="btn btn-outline-secondary btn-sm px-3">
                                        <i class="fa-solid fa-arrow-rotate-right me-1"></i> Reset
                                    </button>
                                    <button type="submit" name="submit" class="btn btn-primary btn-sm px-3">
                                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead style="background:#f8fafc;">
                                            <tr>
                                                <th class="px-4 py-3 text-uppercase"
                                                    style="font-size:11px; color:#64748b; letter-spacing:.5px; width:50px;">
                                                    No
                                                </th>
                                                <th class="py-3 text-uppercase"
                                                    style="font-size:11px; color:#64748b; letter-spacing:.5px;">
                                                    Mata Pelajaran
                                                </th>
                                                <th class="py-3 text-uppercase"
                                                    style="font-size:11px; color:#64748b; letter-spacing:.5px; width:140px;">
                                                    Jurusan
                                                </th>
                                                <th class="py-3 text-center text-uppercase"
                                                    style="font-size:11px; color:#64748b; letter-spacing:.5px; width:130px;">
                                                    Nilai Ujian
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="kejuruan">
                                            <tr>
                                                <td colspan="4" class="text-center py-5 text-muted">
                                                    <i class="fa-solid fa-arrow-pointer fa-2x mb-2 d-block opacity-25"></i>
                                                    Pilih jurusan terlebih dahulu
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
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


    const jurusan = document.getElementById("jurusan");
    const kejuruan = document.getElementById("kejuruan");
    const sumValue = document.getElementById("sum");
    const minValue = document.getElementById("min");
    const maxValue = document.getElementById("max");
    const avgValue = document.getElementById("avg");

    // ===== Load mata pelajaran saat jurusan dipilih =====
    jurusan.addEventListener("change", function() {
        if (!jurusan.value) {
            kejuruan.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="fa-solid fa-arrow-pointer fa-2x mb-2 d-block opacity-25"></i>
                        Pilih jurusan terlebih dahulu
                    </td>
                </tr>`;
            resetRekap();
            return;
        }

        kejuruan.innerHTML = `
            <tr>
                <td colspan="4" class="text-center py-3 text-muted">
                    <i class="fa-solid fa-spinner fa-spin me-1"></i> Memuat data...
                </td>
            </tr>`;

        let ajax = new XMLHttpRequest();
        ajax.onreadystatechange = function() {
            if (ajax.readyState == 4 && ajax.status == 200) {
                kejuruan.innerHTML = ajax.responseText;


                const inputNilai = document.getElementsByClassName("nilai");
                for (let i = 0; i < inputNilai.length; i++) {
                    inputNilai[i].addEventListener("input", fnHitung);
                }
                fnHitung();
            }
        };
        ajax.open("GET", "ajax-mapel.php?jurusan=" + jurusan.value, true);
        ajax.send();
    });

    // ===== Hitung rekap nilai =====
    function fnHitung() {
        const inputNilai = document.getElementsByClassName("nilai");
        if (inputNilai.length === 0) return;

        let totalNilai = 0;
        let listNilai = [];

        for (let i = 0; i < inputNilai.length; i++) {
            const val = parseInt(inputNilai[i].value) || 0;
            totalNilai += val;
            listNilai.push(val);
        }

        listNilai.sort((a, b) => a - b);

        sumValue.value = totalNilai;
        minValue.value = listNilai[0];
        maxValue.value = listNilai[listNilai.length - 1];
        avgValue.value = Math.round(totalNilai / listNilai.length);
    }

    function resetRekap() {
        sumValue.value = '';
        minValue.value = '';
        maxValue.value = '';
        avgValue.value = '';
    }
</script>
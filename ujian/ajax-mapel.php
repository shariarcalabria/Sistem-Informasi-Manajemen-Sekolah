<?php
require_once '../koneksi.php';

/** @var mysqli $conn */

if (!isset($_GET['jurusan']) || trim($_GET['jurusan']) === '') {
    echo '<tr><td colspan="4" class="text-center text-muted py-3">Jurusan tidak ditemukan.</td></tr>';
    exit;
}

$jurusan = trim(mysqli_real_escape_string($conn, $_GET['jurusan']));

$queryPelajaran = mysqli_query(
    $conn,
    "SELECT * FROM tbl_pelajaran
     WHERE jurusan = 'Umum' OR jurusan = '$jurusan'
     ORDER BY jurusan ASC, pelajaran ASC"
);

if (!$queryPelajaran) {
    echo '<tr><td colspan="4" class="text-center text-danger py-3">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            Gagal mengambil data pelajaran.
          </td></tr>';
    exit;
}

if (mysqli_num_rows($queryPelajaran) === 0) {
    echo '<tr><td colspan="4" class="text-center text-muted py-3">
            <i class="fa-solid fa-book-open me-1"></i>
            Tidak ada mata pelajaran untuk jurusan ini.
          </td></tr>';
    exit;
}

$no = 1;
while ($pelajaran = mysqli_fetch_assoc($queryPelajaran)): ?>
    <tr>
        <!-- No -->
        <td class="text-center px-3"
            style="color:#94a3b8; font-size:12px; font-weight:600; vertical-align:middle;">
            <?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?>
        </td>

        <!-- Mata Pelajaran -->
        <td style="vertical-align:middle;">
            <input type="text"
                name="mapel[]"
                value="<?= htmlspecialchars($pelajaran['pelajaran']) ?>"
                class="border-0 w-100 bg-transparent"
                style="font-size:13px; color:#1e293b;"
                readonly>
        </td>

        <!-- Jurusan -->
        <td style="vertical-align:middle;">
            <?php
            $isUmum = $pelajaran['jurusan'] === 'Umum';
            $bg     = $isUmum ? '#f0fdf4' : '#ede9fe';
            $color  = $isUmum ? '#166534' : '#5b21b6';
            ?>
            <span style="display:inline-block; padding:3px 10px;
                         background:<?= $bg ?>; color:<?= $color ?>;
                         border-radius:6px; font-size:11px; font-weight:500;">
                <?= htmlspecialchars($pelajaran['jurusan']) ?>
            </span>
            <input type="hidden"
                name="jrsan[]"
                value="<?= htmlspecialchars($pelajaran['jurusan']) ?>">
        </td>

        <!-- Nilai -->
        <td style="vertical-align:middle;">
            <input type="number"
                name="nilai[]"
                value="0"
                min="0"
                max="100"
                step="5"
                class="form-control nilai text-center"
                onchange="fnHitung()"
                style="width:90px; margin:0 auto; font-weight:600;">
        </td>
    </tr>
<?php endwhile; ?>
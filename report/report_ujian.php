<?php
session_start();

require_once '../koneksi.php';

/** @var mysqli $conn */

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data ujian
$dataUjian  = mysqli_query($conn, "SELECT * FROM tbl_ujian ORDER BY no_ujian ASC");
$totalData  = mysqli_num_rows($dataUjian);
$totalLulus = mysqli_num_rows(mysqli_query($conn, "SELECT no_ujian FROM tbl_ujian WHERE hasil_ujian = 'LULUS'"));
$totalGagal = mysqli_num_rows(mysqli_query($conn, "SELECT no_ujian FROM tbl_ujian WHERE hasil_ujian = 'GAGAL'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Ujian - SMP Negeri 01 Bogor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
            color: #000;
            background: #f0f0f0;
            padding: 20px;
        }

        .page {
            background: #fff;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 20mm 20mm 15mm 25mm;
            box-shadow: 0 0 15px rgba(0, 0, 0, .15);
        }

        /* ===== HEADER ===== */
        .header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 8px;
        }

        .header-logo {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #e0e7ff;
            border: 2px solid #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
        }

        .header-text {
            flex: 1;
            text-align: center;
        }

        .header-text h1 {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .header-text p {
            font-size: 11px;
            color: #444;
            line-height: 1.5;
        }

        .divider-top {
            border: none;
            border-top: 3px solid #000;
            margin: 6px 0 1px;
        }

        .divider-thin {
            border: none;
            border-top: 1px solid #000;
            margin: 1px 0 10px;
        }

        /* ===== JUDUL LAPORAN ===== */
        .report-title {
            text-align: center;
            margin: 10px 0 12px;
        }

        .report-title h2 {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: underline;
        }

        /* ===== RINGKASAN ===== */
        .summary {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
        }

        .summary-item {
            flex: 1;
            border: 1px solid #ccc;
            padding: 6px 10px;
            text-align: center;
            border-radius: 4px;
        }

        .summary-item .label {
            font-size: 10px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .summary-item .value {
            font-size: 18px;
            font-weight: bold;
            line-height: 1.2;
        }

        .value-total {
            color: #1e293b;
        }

        .value-lulus {
            color: #166534;
        }

        .value-gagal {
            color: #b91c1c;
        }

        /* ===== TABEL ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 11px;
        }

        thead th {
            background: #1e293b;
            color: #fff;
            padding: 7px 8px;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .4px;
            font-size: 10px;
        }

        thead th:first-child {
            border-radius: 0;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:hover {
            background: #eff6ff;
        }

        tbody td {
            padding: 6px 8px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .td-center {
            text-align: center;
        }

        .badge-lulus {
            display: inline-block;
            padding: 2px 10px;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 20px;
            font-weight: bold;
            font-size: 10px;
        }

        .badge-gagal {
            display: inline-block;
            padding: 2px 10px;
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 20px;
            font-weight: bold;
            font-size: 10px;
        }

        .badge-nilai {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 11px;
        }

        .nilai-rendah {
            background: #fee2e2;
            color: #b91c1c;
        }

        .nilai-tinggi {
            background: #dcfce7;
            color: #166534;
        }

        .nilai-rata-ok {
            background: #dcfce7;
            color: #166534;
        }

        .nilai-rata-mid {
            background: #fef9c3;
            color: #854d0e;
        }

        .nilai-rata-bad {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* ===== FOOTER LAPORAN ===== */
        .report-footer {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            font-size: 11px;
        }

        .footer-left {
            font-size: 11px;
            color: #555;
        }

        .sign-block {
            text-align: center;
            min-width: 160px;
        }

        .sign-block .sign-space {
            height: 50px;
        }

        .sign-block .sign-name {
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-size: 11px;
        }

        /* ===== TOMBOL CETAK (tidak tampil saat print) ===== */
        .no-print {
            text-align: center;
            margin-bottom: 16px;
        }

        .btn-print {
            padding: 10px 28px;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back {
            padding: 10px 20px;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            margin-right: 8px;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .page {
                box-shadow: none;
                margin: 0;
                padding: 15mm 15mm 10mm 20mm;
                width: 100%;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <!-- Tombol cetak (tidak tampil saat print) -->
    <div class="no-print">
        <a href="javascript:history.back()" class="btn-back">
            &#8592; Kembali
        </a>
        <button class="btn-print" onclick="window.print()">
            &#128424; Cetak Laporan
        </button>
    </div>

    <div class="page">

        <!-- ===== KOP SURAT ===== -->
        <div class="header">
            <div class="header-logo">🏫</div>
            <div class="header-text">
                <h1>SMP Negeri 01 Bogor</h1>
                <p>Jl. Contoh No. 01, Bogor, Jawa Barat</p>
                <p>Telp: (0251) 123456 &nbsp;|&nbsp; Email: smpn01bogor@gmail.com</p>
            </div>
        </div>

        <hr class="divider-top">
        <hr class="divider-thin">

        <!-- ===== JUDUL ===== -->
        <div class="report-title">
            <h2>Laporan Hasil Ujian Siswa</h2>
            <p style="font-size:11px; color:#555; margin-top:3px;">
                Tahun Pelajaran <?= date('Y') . '/' . (date('Y') + 1) ?>
            </p>
        </div>

        <!-- ===== RINGKASAN ===== -->
        <div class="summary">
            <div class="summary-item">
                <div class="label">Total Peserta</div>
                <div class="value value-total"><?= $totalData ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Lulus</div>
                <div class="value value-lulus"><?= $totalLulus ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Tidak Lulus</div>
                <div class="value value-gagal"><?= $totalGagal ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Persentase Lulus</div>
                <div class="value value-lulus">
                    <?= $totalData > 0 ? number_format(($totalLulus / $totalData) * 100, 1) : 0 ?>%
                </div>
            </div>
        </div>

        <!-- ===== TABEL ===== -->
        <table>
            <thead>
                <tr>
                    <th style="width:35px;">No</th>
                    <th style="width:80px;">No Ujian</th>
                    <th style="width:70px;">NIS</th>
                    <th>Jurusan</th>
                    <th style="width:80px;">Terendah</th>
                    <th style="width:80px;">Tertinggi</th>
                    <th style="width:80px;">Rata-rata</th>
                    <th style="width:90px;">Hasil</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Reset pointer query
                $dataUjian = mysqli_query($conn, "SELECT * FROM tbl_ujian ORDER BY no_ujian ASC");
                while ($data = mysqli_fetch_array($dataUjian)):
                    $rata = $data['nilai_rata'];
                    if ($rata >= 75) {
                        $rataClass = 'nilai-rata-ok';
                    } elseif ($rata >= 60) {
                        $rataClass = 'nilai-rata-mid';
                    } else {
                        $rataClass = 'nilai-rata-bad';
                    }
                ?>
                    <tr>
                        <td class="td-center"><?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></td>
                        <td class="td-center" style="font-family:monospace; font-weight:600;">
                            <?= htmlspecialchars($data['no_ujian']) ?>
                        </td>
                        <td class="td-center"><?= htmlspecialchars($data['nis']) ?></td>
                        <td><?= htmlspecialchars($data['jurusan']) ?></td>
                        <td class="td-center">
                            <span class="badge-nilai nilai-rendah">
                                <?= htmlspecialchars($data['nilai_terendah']) ?>
                            </span>
                        </td>
                        <td class="td-center">
                            <span class="badge-nilai nilai-tinggi">
                                <?= htmlspecialchars($data['nilai_tertinggi']) ?>
                            </span>
                        </td>
                        <td class="td-center">
                            <span class="badge-nilai <?= $rataClass ?>">
                                <?= number_format($data['nilai_rata'], 1) ?>
                            </span>
                        </td>
                        <td class="td-center">
                            <?php if ($data['hasil_ujian'] == 'LULUS'): ?>
                                <span class="badge-lulus">&#10003; LULUS</span>
                            <?php else: ?>
                                <span class="badge-gagal">&#10007; GAGAL</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- ===== FOOTER LAPORAN ===== -->
        <div class="report-footer">
            <div class="footer-left">
                <p>Dicetak pada: <?= date('d F Y, H:i') ?> WIB</p>
                <p style="margin-top:4px; font-size:10px; color:#888;">
                    * Dokumen ini dicetak secara otomatis oleh sistem
                </p>
            </div>
            <div class="sign-block">
                <p>Bogor, <?= date('d F Y') ?></p>
                <p>Dewan Guru</p>
                <div class="sign-space"></div>
                <div class="sign-name">SMP Negeri 01 Bogor</div>
            </div>
        </div>

    </div>

</body>

</html>
<?php
require_once '../koneksi.php';

/** @var mysqli $conn */

session_start();

// ===== Proteksi halaman =====
if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

// ===== Validasi parameter NIS =====
if (!isset($_GET['nis']) || trim($_GET['nis']) === '') {
    header("Location: siswa.php?msg=error");
    exit;
}

$nis = trim($_GET['nis']);

// ===== Cek apakah siswa ada di database =====
$cekSiswa = mysqli_query($conn, "SELECT * FROM tbl_siswa WHERE nis = '$nis'");

if (!$cekSiswa || mysqli_num_rows($cekSiswa) === 0) {
    header("Location: siswa.php?msg=notfound");
    exit;
}

$siswa = mysqli_fetch_assoc($cekSiswa);
$foto  = $siswa['foto_siswa'] ?? '';

// ===== Hapus dari database =====
$hapus = mysqli_query($conn, "DELETE FROM tbl_siswa WHERE nis = '$nis'");

if ($hapus && mysqli_affected_rows($conn) > 0) {
    // Hapus foto dari folder jika ada
    if (!empty($foto)) {
        $pathFoto = '../asset/image/' . $foto;
        if (file_exists($pathFoto)) {
            unlink($pathFoto);
        }
    }
    header("Location: siswa.php?msg=delete");
    exit;
} else {
    header("Location: siswa.php?msg=error");
    exit;
}

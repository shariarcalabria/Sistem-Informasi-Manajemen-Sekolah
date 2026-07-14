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
if (!isset($_GET['nip']) || trim($_GET['nip']) === '') {
    header("Location: guru.php?msg=error");
    exit;
}

$nip = trim($_GET['nip']);

// ===== Cek apakah siswa ada di database =====
$cekGuru = mysqli_query($conn, "SELECT * FROM tbl_guru WHERE nip = '$nip'");

if (!$cekGuru || mysqli_num_rows($cekGuru) === 0) {
    header("Location: guru.php?msg=notfound");
    exit;
}

$guru = mysqli_fetch_assoc($cekGuru);
$foto  = $siswa['foto_siswa'] ?? '';

// ===== Hapus dari database =====
$hapus = mysqli_query($conn, "DELETE FROM tbl_guru WHERE nip = '$nip'");

if ($hapus && mysqli_affected_rows($conn) > 0) {
    // Hapus foto dari folder jika ada
    if (!empty($foto)) {
        $pathFoto = '../asset/image/' . $foto;
        if (file_exists($pathFoto)) {
            unlink($pathFoto);
        }
    }
    header("Location: guru.php?msg=delete");
    exit;
} else {
    header("Location: guru.php?msg=error");
    exit;
}

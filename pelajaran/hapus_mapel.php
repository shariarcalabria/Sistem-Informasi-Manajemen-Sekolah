<?php
require_once '../koneksi.php';

/** @var mysqli $conn */

session_start();

// ===== Proteksi halaman =====
if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = trim($_GET['id']);

// ===== Hapus dari database =====
$hapus = mysqli_query($conn, "DELETE FROM tbl_pelajaran WHERE id = '$id'");

if ($hapus && mysqli_affected_rows($conn) > 0) {
    header("Location: pelajaran.php?msg=delete");
    exit;
} else {
    header("Location: pelajaran.php?msg=error");
    exit;
}

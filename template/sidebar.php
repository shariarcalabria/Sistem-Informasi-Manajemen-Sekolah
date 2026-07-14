<?php

/** @var string $main_url */

$current = basename($_SERVER['PHP_SELF']);

function isActive(string ...$pages): string
{
    global $current;
    return in_array($current, $pages) ? 'active' : '';
}
?>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion bg-light" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Home</div>
                    <a class="nav-link <?= isActive('index.php') ?>" href="<?= $main_url ?>index.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>
                    <hr class="mb-0">

                    <div class="sb-sidenav-menu-heading">Admin</div>
                    <a class="nav-link <?= isActive('tambah_user.php', 'user.php', 'edit_user.php') ?>" href="<?= $main_url ?>user/tambah_user.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-user"></i></div>
                        User
                    </a>
                    <hr class="mb-0">
                    <a class="nav-link <?= isActive('password.php') ?>" href="<?= $main_url ?>user/password.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-key"></i></div>
                        Ganti Password
                    </a>
                    <hr class="mb-0">

                    <div class="sb-sidenav-menu-heading">Data</div>
                    <a class="nav-link <?= isActive('siswa.php', 'tambah_siswa.php', 'edit_siswa.php') ?>" href="<?= $main_url ?>siswa/siswa.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-users"></i></div>
                        Siswa
                    </a>
                    <hr class="mb-0">
                    <a class="nav-link <?= isActive('guru.php', 'tambah_guru.php', 'edit_guru.php') ?>" href="<?= $main_url ?>guru/guru.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                        Guru
                    </a>
                    <hr class="mb-0">
                    <a class="nav-link <?= isActive('matapelajaran.php', 'tambah_mapel.php', 'edit_mapel.php') ?>" href="<?= $main_url ?>pelajaran/pelajaran.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                        Mata Pelajaran
                    </a>
                    <hr class="mb-0">
                    <a class="nav-link <?= isActive('ujian.php', 'nilai_ujian.php', 'edit_ujian.php') ?>" href="<?= $main_url ?>ujian/ujian.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-user-graduate"></i></div>
                        Ujian
                    </a>
                    <hr class="mb-0">
                </div>
            </div>
            <div class="sb-sidenav-footer border">
                <div class="small">Logged in as:</div>
                <?= $_SESSION['ssUser'] ?>
            </div>
        </nav>
    </div>
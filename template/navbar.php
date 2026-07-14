<?php

/** @var mysqli $conn */
/** @var string $main_url */
?>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="<?= $main_url ?>">SMP Negeri 01 Bogor</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <span class="text-white text-capitalize"><?= $_SESSION['ssUser'] ?></span>
        </form>
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" data-bs-toggle="modal" href="#modalUser">Profile User</a></li>
                    <li><a class="dropdown-item" href="<?= $main_url ?>school/profil.php">Profile Sekolah</a></li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item" href="<?= $main_url ?>auth/logout.php">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <?php
    $username = $_SESSION['ssUser'];
    $query = mysqli_query($conn, "SELECT * FROM tbl_user WHERE username = '$username'");
    $profile = mysqli_fetch_array($query);

    ?>

    <div class="modal" tabindex="-1" id="modalUser">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Profile User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="card mb-3 border-0" style="max-width: 540px;">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="<?= $main_url ?>asset/image/<?= $profile['foto']; ?>" class="img-fluid rounded-start" alt="foto User">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title text-capitalize"><?= $profile['username']; ?></h5>
                                        <div class="row">
                                            <label for="nama" class="col-sm-4 col-form-label">Nama :</label>
                                            <div class="col-sm-8">
                                                <input type="text" readonly class="form-control-plaintext border-0" id="nama" value="<?= $profile['nama_user']; ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label for="jabatan" class="col-sm-4 col-form-label pe-0">Jabatan :</label>
                                            <div class="col-sm-8">
                                                <input type="text" readonly class="form-control-plaintext border-0" id="jabatan" value="<?= $profile['jabatan']; ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label for="domisili" class="col-sm-4 col-form-label pe-0">Domisili :</label>
                                            <div class="col-sm-8">
                                                <input type="text" readonly class="form-control-plaintext border-0" id="domisili" value="<?= $profile['domisili']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
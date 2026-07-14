<?php

require_once 'koneksi.php';

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title = "Dashboard - SMP Negeri 01 Bogor";

$siswa = mysqli_query($conn, "SELECT * FROM tbl_siswa");
$jml_siswa = mysqli_num_rows($siswa);

$guru = mysqli_query($conn, "SELECT * FROM tbl_guru");
$jml_guru = mysqli_num_rows($guru);

$ujianLulus = mysqli_query($conn, "SELECT * FROM tbl_ujian WHERE hasil_ujian = 'LULUS'");
$jml_ujianL = mysqli_num_rows($ujianLulus);

$ujianGagal = mysqli_query($conn, "SELECT * FROM tbl_ujian WHERE hasil_ujian = 'GAGAL'");
$jml_ujianG = mysqli_num_rows($ujianGagal);

$nis = array();
$totalNilai = array();
while ($data = mysqli_fetch_array($ujianLulus)) {
    $nis[] = $data['nis'];
    $totalNilai[] = $data['total_nilai'];
}

require_once 'template/header.php';
require_once 'template/navbar.php';
require_once 'template/sidebar.php';

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Dashboard</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Home</li>
            </ol>
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-primary text-white mb-4 shadow-sm">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-uppercase small">Jumlah Siswa</div>
                                <div class="fs-3"><?= $jml_siswa; ?></div>
                            </div>
                            <i class="fas fa-user-graduate fa-2x opacity-50"></i>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="<?= $main_url ?>siswa/siswa.php">Lihat Detail</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-warning text-white mb-4 shadow-sm">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-uppercase small">Jumlah Guru</div>
                                <div class="fs-3"><?= $jml_guru; ?></div>
                            </div>
                            <i class="fas fa-chalkboard-user fa-2x opacity-50"></i>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="<?= $main_url ?>guru/guru.php">Lihat Detail</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-success text-white mb-4 shadow-sm">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-uppercase small">Lulus Ujian</div>
                                <div class="fs-3"><?= $jml_ujianL; ?></div>
                            </div>
                            <i class="fas fa-circle-check fa-2x opacity-50"></i>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="<?= $main_url ?>ujian/ujian.php">Lihat Detail</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card dashboard-card bg-danger text-white mb-4 shadow-sm">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-uppercase small">Gagal Ujian</div>
                                <div class="fs-3"><?= $jml_ujianG; ?></div>
                            </div>
                            <i class="fas fa-circle-xmark fa-2x opacity-50"></i>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="<?= $main_url ?>ujian/ujian.php">Lihat Detail</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl">
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header">
                            <i class="fas fa-chart-bar me-1"></i>
                            Ranking Siswa
                        </div>
                        <div class="card-body"><canvas id="myBarChart" height="70"></canvas></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>

    <script>
        // Set new default font family and font color to mimic Bootstrap's default styling
        Chart.defaults.global.defaultFontFamily = '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
        Chart.defaults.global.defaultFontColor = '#292b2c';

        // Bar Chart Example
        var ctx = document.getElementById("myBarChart");
        var myLineChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($nis) ?>,
                datasets: [{
                    label: "Revenue",
                    backgroundColor: "rgba(2,117,216,1)",
                    borderColor: "rgba(2,117,216,1)",
                    data: <?= json_encode($totalNilai) ?>,
                }],
            },
            options: {
                scales: {
                    xAxes: [{
                        time: {
                            unit: 'month'
                        },
                        gridLines: {
                            display: false
                        },
                        ticks: {
                            maxTicksLimit: 6
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            min: 0,
                            max: 800,
                            maxTicksLimit: 5
                        },
                        gridLines: {
                            display: true
                        }
                    }],
                },
                legend: {
                    display: false
                }
            }
        });
    </script>

    <?php
    require_once 'template/footer.php';
    ?>
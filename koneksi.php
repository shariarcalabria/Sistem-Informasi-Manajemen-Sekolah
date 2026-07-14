<?php


// koneksi ke database

$conn = mysqli_connect("localhost", "root", "", "db_sekolah");



// // cek koneksi
// if (mysqli_connect_errno()) {
//     echo "Gagal Koneksi Ke Database";
// } else {
//     echo "Berhasil Koneksi ke Database";
// }


// url website
$main_url = "http://" . $_SERVER['HTTP_HOST'] . "/sekolah/";

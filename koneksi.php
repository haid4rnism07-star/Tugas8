<?php
$koneksi = mysqli_connect("localhost", "xiirpl3-4", "0076558304", "db_xiirpl3-4_2");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
session_start();
?>

<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $merk = $_POST['merk'];
    $tahun = $_POST['tahun'];
    $harga = $_POST['harga'];
    $warna = $_POST['warna'];

    mysqli_query($koneksi, "INSERT INTO supercar VALUES('', '$nama', '$merk', '$tahun', '$harga', '$warna')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Supercar</title>
<style>
body{font-family:Poppins;background:linear-gradient(135deg,#141e30,#243b55);color:white;display:flex;justify-content:center;align-items:center;height:100vh;}
form{background:rgba(255,255,255,0.1);padding:30px 40px;border-radius:20px;}
input,button{width:100%;padding:10px;margin:10px 0;border:none;border-radius:10px;}
button{background:#00c6ff;color:white;font-weight:bold;cursor:pointer;}
button:hover{background:#0072ff;}
</style>
</head>
<body>
<form method="post">
<h2>Tambah Supercar</h2>
<input type="text" name="nama" placeholder="Nama" required>
<input type="text" name="merk" placeholder="Merk" required>
<input type="number" name="tahun" placeholder="Tahun" required>
<input type="number" name="harga" placeholder="Harga" required>
<input type="text" name="warna" placeholder="Warna" required>
<button name="tambah">Simpan</button>
<a href="index.php" style="color:#fff;text-decoration:none;">Kembali</a>
</form>
</body>
</html>

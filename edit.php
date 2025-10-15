<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM supercar WHERE id_supercar='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['edit'])) {
    $nama = $_POST['nama'];
    $merk = $_POST['merk'];
    $tahun = $_POST['tahun'];
    $harga = $_POST['harga'];
    $warna = $_POST['warna'];

    mysqli_query($koneksi, "UPDATE supercar SET nama='$nama', merk='$merk', tahun='$tahun', harga='$harga', warna='$warna' WHERE id_supercar='$id'");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Supercar</title>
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
<h2>Edit Supercar</h2>
<input type="text" name="nama" value="<?= $d['nama'] ?>" required>
<input type="text" name="merk" value="<?= $d['merk'] ?>" required>
<input type="number" name="tahun" value="<?= $d['tahun'] ?>" required>
<input type="number" name="harga" value="<?= $d['harga'] ?>" required>
<input type="text" name="warna" value="<?= $d['warna'] ?>" required>
<button name="edit">Update</button>
<a href="index.php" style="color:#fff;text-decoration:none;">Kembali</a>
</form>
</body>
</html>

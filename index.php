<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$data = mysqli_query($koneksi, "SELECT * FROM supercar");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Supercar</title>
<style>
body{font-family:Poppins;background:linear-gradient(135deg,#141e30,#243b55);color:#fff;margin:0;padding:20px;}
h1{text-align:center;}
a{color:white;text-decoration:none;background:#00c6ff;padding:8px 15px;border-radius:10px;}
a:hover{background:#0072ff;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:10px;border:1px solid #ccc;text-align:center;}
tr:nth-child(even){background:rgba(255,255,255,0.1);}
.logout{float:right;background:red;}
.container{max-width:1000px;margin:auto;}
</style>
</head>
<body>
<div class="container">
<h1>🏎️ Data Supercar</h1>
<a href="tambah.php">+ Tambah Supercar</a>
<a href="logout.php" class="logout">Logout</a>
<table>
  <tr>
    <th>ID</th><th>Nama</th><th>Merk</th><th>Tahun</th><th>Harga</th><th>Warna</th><th>Aksi</th>
  </tr>
  <?php while($d = mysqli_fetch_array($data)){ ?>
  <tr>
    <td><?= $d['id_supercar'] ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['merk'] ?></td>
    <td><?= $d['tahun'] ?></td>
    <td>Rp<?= number_format($d['harga'],0,',','.') ?></td>
    <td><?= $d['warna'] ?></td>
    <td>
      <a href="edit.php?id=<?= $d['id_supercar'] ?>">Edit</a> |
      <a href="hapus.php?id=<?= $d['id_supercar'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
    </td>
  </tr>
  <?php } ?>
</table>
</div>
</body>
</html>

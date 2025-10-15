<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM supercar WHERE id_supercar='$id'");
header("Location: index.php");
?>

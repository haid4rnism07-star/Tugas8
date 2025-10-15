<?php
include 'koneksi.php';
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM login WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['login'] = $user;
        header("Location: index.php");
    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Supercar</title>
<style>
body{
  font-family: Poppins, sans-serif;
  background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
  height: 100vh;display:flex;align-items:center;justify-content:center;
}
form{
  background:rgba(255,255,255,0.1);
  padding:40px 50px;
  border-radius:20px;
  backdrop-filter:blur(10px);
  box-shadow:0 0 15px rgba(0,0,0,0.3);
  color:#fff;
}
input[type=text],input[type=password]{
  width:100%;
  padding:10px;
  margin:10px 0;
  border:none;
  border-radius:10px;
  background:rgba(255,255,255,0.2);
  color:#fff;
}
button{
  width:100%;
  padding:10px;
  border:none;
  border-radius:10px;
  background:#00c6ff;
  color:white;
  font-weight:bold;
  cursor:pointer;
}
button:hover{background:#0072ff;}
h2{text-align:center;margin-bottom:20px;}
</style>
</head>
<body>
<form method="post">
  <h2>LOGIN SUPERCAR</h2>
  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>
  <button name="login">Login</button>
</form>
</body>
</html>

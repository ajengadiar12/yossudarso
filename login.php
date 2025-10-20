<?php
session_start();
include 'koneksi.php'; // pastikan koneksi database sudah benar

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Query cek username dan password dari tabel admin
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama_admin'] = $data['nama']; // kalau tabel admin ada kolom nama

        header("Location: dashboardadmin.php");
        exit();
    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login OSIS YOS SUDARSO METRO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(135deg, #f8fafc, #c7d2fe);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
    }
    .window-frame {
      width: 380px;
      background: white;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }
    .top-bar {
      background: #fab500;
      color: white;
      text-align: center;
      padding: 8px;
      font-weight: 600;
      letter-spacing: 1px;
    }
    .login-container {
      padding: 20px;
    }
    .logo {
      display: block;
      margin: 0 auto 10px;
      width: 90px;
    }
    .login-btn {
      background-color: #fab500;
      color: white;
      border: none;
      width: 100%;
      margin-top: 10px;
      border-radius: 8px;
      padding: 10px;
      font-weight: 500;
    }
    .login-btn:hover {
      background-color: #e5a400;
    }
  </style>
</head>
<body>
  <div class="window-frame">
    <div class="top-bar">OSIS YOS SUDARSO METRO</div>
    <div class="login-container">
      <img src="img/logo.png" alt="Logo OSIS" class="logo">
      <h4 class="text-center mb-3">LOGIN</h4>
      <form action="" method="POST">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <button type="submit" name="login" class="btn login-btn">Masuk</button>
      </form>
    </div>
  </div>
</body>
</html>

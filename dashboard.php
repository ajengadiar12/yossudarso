<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OSIS YOS SUDARSO METRO</title>
  <link rel="stylesheet" href="style.css">
  <style>
  .dropdown {
    position: relative;
    display: inline-block;
  }

  .dropdown-content {
    display: none;
    position: absolute;
    background-color: #fff;
    min-width: 180px;
    border: 2px solid #000;
    box-shadow: 2px 2px 0 #000;
    z-index: 10;
  }

  .dropdown-content a {
    color: black;
    padding: 10px;
    text-decoration: none;
    display: block;
    font-weight: bold;
  }

  .dropdown-content a:hover {
    background-color: orange;
    color: #fff;
  }

  .dropdown:hover .dropdown-content {
    display: block;
  }

  .dropbtn {
    color: orange;
    text-decoration: none;
    font-weight: bold;
  }
</style>
</head>
<body>
  <header>
    <h1>OSIS YOS SUDARSO METRO</h1>
    <nav>
  <a href="dashboard.php">HOME</a>
  <div class="dropdown">
    <a href="dashboard.php" class="dropbtn">ADMIN ▾</a>
    <div class="dropdown-content">
      <a href="login.php">➕ Tambah Pengguna Baru</a>
      <a href="login.php">📄 Tambah Hasil Seleksi</a>
    </div>
  </div>
</nav>
  </header>

  <main class="content">
    <img src="img/logo.png" alt="Logo OSIS" class="logo">
    <h2>OSIS<br><small>SMA YOS SUDARSO METRO</small></h2>
    <p>Selamat Datang di Sistem Pengumuman Seleksi<br><strong>OSIS YOS SUDARSO METRO</strong></p>
    <a href="dashboardseleksi.php" class="btn">HASIL SELEKSI!</a>
  </main>

  <footer>
    <p>©devisimetalosis angkatan 2025</p>
  </footer>
</body>
</html>

<?php
include 'koneksi.php'; // pastikan file koneksi sudah benar
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OSIS YOS SUDARSO METRO</title>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #fff;
    margin: 0;
    padding: 0;
  }

  header {
    background-color: #000;
    color: #fff;
    width: 100%;
    text-align: center;
    padding: 40px 0;
    font-weight: bold;
    letter-spacing: 1.5px;
    font-size: 28px;
    border-bottom: 4px solid #f0b800;
    box-shadow: 0 4px 8px rgba(0,0,0,0.4);
  }

  nav {
    width: 100%;
    background-color: #fff;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding: 15px 30px;
    gap: 40px;
    border-bottom: 2px solid #000;
  }

  nav a {
    color: orange;
    text-decoration: none;
    font-weight: bold;
    font-size: 16px;
    transition: 0.3s;
  }

  nav a:hover {
    text-decoration: underline;
  }

  .dropdown {
    position: relative;
  }

  .dropdown-content {
    display: none;
    position: absolute;
    background-color: #fff;
    border: 2px solid #000;
    min-width: 200px;
    z-index: 1;
    top: 30px;
    left: 0;
    box-shadow: 3px 3px 0 #000;
  }

  .dropdown-content a {
    color: #000;
    padding: 10px 15px;
    text-decoration: none;
    display: block;
    text-align: left;
    font-weight: normal;
  }

  .dropdown-content a:hover {
    background-color: orange;
    color: #fff;
  }

  .dropdown:hover .dropdown-content {
    display: block;
  }

  .frame {
    border: 3px solid #000;
    width: 90%;
    max-width: 950px;
    margin: 40px auto;
    background-color: #fff;
    box-shadow: 6px 6px #000;
    border-radius: 10px;
    padding: 50px 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
    animation: fadeIn 1.5s ease;
  }

  .frame img {
    position: absolute;
    top: 25%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 300px;
    opacity: 0.07;
    pointer-events: none;
  }

  h2 {
    font-weight: bold;
    margin-bottom: 15px;
    font-size: 22px;
  }

  input[type="text"] {
    border: 2px solid #000;
    padding: 10px;
    width: 60%;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: 14px;
  }

  button {
    background-color: #f0b800;
    border: 2px solid #000;
    color: #000;
    font-weight: bold;
    padding: 10px 30px;
    cursor: pointer;
    box-shadow: 3px 3px #000;
    transition: all 0.3s ease;
  }

  button:hover {
    transform: scale(1.05);
    background-color: #ffd84d;
  }

  .result {
    margin-top: 25px;
    padding: 15px;
    border: 2px solid #000;
    font-weight: bold;
    font-size: 16px;
    display: none;
    animation: slideDown 0.8s ease;
  }

  .lolos {
    background-color: #6dcff6;
    color: #000;
  }

  .tidak-lolos {
    background-color: #ff6b6b;
    color: #000;
  }

  footer {
    margin-top: 15px;
    font-size: 12px;
    color: #333;
    text-align: center;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 768px) {
    header { font-size: 22px; padding: 30px 0; }
    nav { flex-direction: column; align-items: flex-start; gap: 15px; }
    .frame { width: 95%; padding: 25px 15px; }
    input[type="text"] { width: 90%; }
    h2 { font-size: 18px; }
    button { width: 90%; }
  }
</style>
</head>
<body>

<header>OSIS YOS SUDARSO METRO</header>

<nav>
  <a href="dashboard.php">HOME</a>
  <div class="dropdown">
    <a href="#" class="dropbtn">ADMIN ▾</a>
    <div class="dropdown-content">
      <a href="login.php">➕ Tambah Pengguna Baru</a>
      <a href="login.php">📄 Tambah Hasil Seleksi</a>
    </div>
  </div>
</nav>

<div class="frame">
  <img src="img/logo.png" alt="Logo OSIS">
  <h2>Silakan Masukkan Nama Anda</h2>

  <form method="POST">
    <input type="text" name="nama" placeholder="Nama Kandidat" required>
    <br>
    <button type="submit">CEK HASIL SELEKSI</button>
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nama'])) {
    $nama = mysqli_real_escape_string($koneksi, strtolower(trim($_POST['nama'])));
    $query = mysqli_query($koneksi, "SELECT * FROM hasil_seleksi WHERE LOWER(nama_peserta)='$nama'");

    if (mysqli_num_rows($query) > 0) {
      $data = mysqli_fetch_assoc($query);
      $hasil = strtolower($data['hasil']);
      if ($hasil == "lolos") {
        echo "<div class='result lolos'>Selamat <b>{$data['nama_peserta']}</b>, Anda <b>LOLOS</b> Seleksi 🎉</div>";
      } else {
        echo "<div class='result tidak-lolos'>Mohon maaf <b>{$data['nama_peserta']}</b>, Anda <b>TIDAK LOLOS</b> Seleksi 😢</div>";
      }
    } else {
      echo "<div class='result tidak-lolos'>Nama tidak ditemukan di database hasil seleksi.</div>";
    }

    echo "<script>document.querySelector('.result').style.display = 'block';</script>";
  }
  ?>
</div>

<footer>
  <p>©devisimetalosis angkatan 2025</p>
</footer>

</body>
</html>

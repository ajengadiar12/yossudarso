<?php
include 'koneksi.php'; // koneksi ke database

// Proses simpan data admin baru
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'])) {
  $username = mysqli_real_escape_string($koneksi, $_POST['username']);
  $password = mysqli_real_escape_string($koneksi, $_POST['password']);
  $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
  $level = mysqli_real_escape_string($koneksi, $_POST['level']);

  // Simpan ke database
  $query = "INSERT INTO admin (username, password, nama_lengkap, level) VALUES ('$username', '$password', '$nama_lengkap', '$level')";
  if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('✅ Data admin berhasil disimpan!');</script>";
  } else {
    echo "<script>alert('❌ Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin | OSIS YOS SUDARSO METRO</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .dropdown { position: relative; display: inline-block; }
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
    .dropdown:hover .dropdown-content { display: block; }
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
        <a href="#" class="dropbtn">ADMIN ▾</a>
        <div class="dropdown-content">
          <a href="admin.php">➕ Tambah Pengguna Baru</a>
          <a href="hasil.php">📄 Tambah Hasil Seleksi</a>
        </div>
      </div>
    </nav>
  </header>

  <main class="content">
    <div class="admin-box">
      <h2>PENGGUNA</h2>

      <!-- FORM TAMBAH ADMIN -->
      <form method="POST" autocomplete="off">
        <div class="form-row">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" autocomplete="off" required>
        </div>

        <div class="form-row">
        <input type="password" name="password" placeholder="Password" autocomplete="new-password" required>
        <select name="level" required>
        <option value="">Pilih Level</option>
        <option value="admin">Admin</option>
        <option value="petugas">Petugas</option>
      </select>
        </div>

        <div class="btn-group">
        <button type="submit" class="btn black">SIMPAN</button>
        <button type="button" class="btn gray" onclick="keluar()">KELUAR</button>
        </div>
      </form>


      <!-- TABEL PENGGUNA DARI DATABASE -->
      <table id="tabelPengguna">
        <thead>
          <tr>
            <th>Nama Lengkap</th>
            <th>Username</th>
            <th>Password</th>
            <th>Level</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $result = mysqli_query($koneksi, "SELECT * FROM admin ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$row['nama_lengkap']}</td>
                      <td>{$row['username']}</td>
                      <td>{$row['password']}</td>
                      <td>{$row['level']}</td>
                    </tr>";
            }
          ?>
        </tbody>
      </table>
    </div>
  </main>

  <footer>
    <p>©devisimetalosis angkatan 2025</p>
  </footer>

  <script>
    function keluar() {
      if (confirm("Yakin ingin keluar dari halaman admin?")) {
        window.location.href = "login.php";
      }
    }
  </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Hasil Seleksi | OSIS Yos Sudarso Metro</title>
<link rel="stylesheet" href="style.css">
<style>
.admin-box {
  border: 3px solid #000;
  background-color: #f0b800;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 5px 5px #000;
  width: 90%;
  max-width: 900px;
  margin: 50px auto;
  animation: fadeIn 1.5s ease;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 30px;
  margin-bottom: 20px;
  background-color: #fff;
  border: 2px solid #000;
}

table th, table td {
  border: 1px solid #000;
  padding: 8px;
  text-align: center;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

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

/* RESPONSIVE */
@media (max-width: 768px) {
  table {
    font-size: 12px;
    display: block;
    overflow-x: auto;
    white-space: nowrap;
  }
}
</style>
</head>
<body>

<header>
  <h1>OSIS YOS SUDARSO METRO</h1>
</header>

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

<main>
  <section class="admin-box">
    <h2>Tambah Hasil Seleksi</h2>

    <!-- FORM UNTUK TAMBAH DATA -->
    <form action="simpan_hasil.php" method="POST">
      <div class="form-row">
        <input type="text" name="nama" placeholder="Nama Peserta" required>
        <input type="text" name="kelas" placeholder="Kelas" required>
      </div>

      <div class="form-row">
        <select name="kelamin" required>
          <option value="">Jenis Kelamin</option>
          <option value="Laki-laki">Laki-laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
        <select name="hasil" required>
          <option value="">Hasil Seleksi</option>
          <option value="Lolos">Lolos</option>
          <option value="Tidak Lolos">Tidak Lolos</option>
        </select>
      </div>

      <div class="btn-group">
        <button type="submit" class="btn black">SIMPAN</button>
        <button type="button" class="btn gray" onclick="keluar()">KELUAR</button>
      </div>
    </form>

    <!-- TABEL UNTUK MENAMPILKAN DATA -->
    <table>
      <thead>
        <tr>
          <th>Nama Kandidat</th>
          <th>Jenis Kelamin</th>
          <th>Kelas</th>
          <th>Hasil Seleksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include 'koneksi.php';
        $data = mysqli_query($koneksi, "SELECT * FROM hasil_seleksi ORDER BY id DESC");
        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
          <td><?php echo $d['nama_peserta']; ?></td>
          <td><?php echo $d['jenis_kelamin']; ?></td>
          <td><?php echo $d['kelas']; ?></td>
          <td><?php echo $d['hasil']; ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>

  </section>
</main>

<footer>
  <p>© devisimetalosis angkatan 2025</p>
</footer>
 <script>
    function keluar() {
      if (confirm("Yakin ingin keluar?")) {
        window.location.href = "login.php";
      }
    }
  </script>
</body>
</html>

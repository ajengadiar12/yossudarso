<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_peserta = $_POST['nama']; // disesuaikan dengan form
    $kelas = $_POST['kelas'];
    $jenis_kelamin = $_POST['kelamin']; // disesuaikan dengan form
    $hasil = $_POST['hasil'];

    $query = "INSERT INTO hasil_seleksi (nama_peserta, kelas, jenis_kelamin, hasil)
              VALUES ('$nama_peserta', '$kelas', '$jenis_kelamin', '$hasil')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='hasil.php';</script>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>

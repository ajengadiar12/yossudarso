<?php
$host = "localhost";
$user = "root"; // default user XAMPP
$pass = "";     // kosongkan kalau tidak pakai password
$db   = "seleksi_db"; // nama database yang tadi dibuat

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

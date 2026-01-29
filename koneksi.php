<?php
// Konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$db = "usk-f2";  // Sesuaikan dengan nama database kamu

// Membuat koneksiq
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke utf8 untuk mendukung karakter Indonesia
mysqli_set_charset($koneksi, "utf8");
?>
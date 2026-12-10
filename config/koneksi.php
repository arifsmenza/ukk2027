<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "parkir27-1"; // Sesuai nama database pada gambar

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset agar aman
mysqli_set_charset($koneksi, "utf8mb4");
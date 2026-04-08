<?php
// Konfigurasi Database
$host = "localhost";
$user = "root";
$password = "";
$database = "db_tabungan";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8
mysqli_set_charset($conn, "utf8");

// Tangkap session jika belum ada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

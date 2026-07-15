<?php
// Konfigurasi Database Lokal
$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_paud_harapan";

// Membuat Koneksi ke MySQL
$koneksi = mysqli_connect($host, $user, $password, $database);

// Memeriksa Apakah Koneksi Berhasil
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
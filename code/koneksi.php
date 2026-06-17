<?php
$host = "localhost";
$user = "root";       // default user XAMPP
$pass = "";           // kosongkan jika tidak ada password
$dbname = "perpustakaan_spd"; // ganti sesuai nama database kamu

$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

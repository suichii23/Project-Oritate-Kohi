
<?php
// require 'koneksi.php';
// require 'auth.php';
$host = 'localhost';
$user = 'root';
$pass = ''; // isi jika MySQL di Laragon memakai password
$db   = 'kohi_track'; // sesuaikan dengan nama database yang kamu pakai

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

<?php

// Mulai session (dipakai untuk menyimpan pesan setelah redirect dan data login)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi ke database kohi_track
$host = "localhost";
$user = "root";
$password = "";
$database = "kohi_track";

$koneksi = new mysqli($host, $user, $password, $database);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
$koneksi->set_charset("utf8mb4");

// Fungsi bantu: simpan pesan ke session, lalu pindah halaman
if (!function_exists('redirect')) {
    function redirect($url, $tipe, $teks)
    {
        $_SESSION['pesan'] = [
            'tipe' => $tipe, // success, danger, warning, info (warna alert Bootstrap)
            'teks' => $teks
        ];
        header("Location: $url");
        exit;
    }
}

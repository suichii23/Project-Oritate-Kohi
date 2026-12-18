<?php
require 'koneksi.php';

// Jika file ini dibuka langsung tanpa mengirim form
if (!isset($_POST['login'])) {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi input kosong
if ($email === '') {
    redirect('login.php', 'danger', 'Email tidak boleh kosong.');
}

if ($password === '') {
    $_SESSION['email_lama'] = $email;
    redirect('login.php', 'danger', 'Kata sandi tidak boleh kosong.');
}

// 1. Cari pengguna berdasarkan email (prepared statement)
$stmt = $koneksi->prepare("SELECT id_user, nama, email, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// 2. Cocokkan password yang diketik dengan hash di database
if ($user && password_verify($password, $user['password'])) {
    // Login berhasil: ganti ID session, lalu simpan data pengguna
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id_user' => $user['id_user'],
        'nama' => $user['nama'],
        'email' => $user['email'],
        'role' => $user['role']
    ];
    $nama = htmlspecialchars($user['nama']);
    redirect('index.php', 'success', "Selamat datang, $nama!");
}

// 3. Login gagal: simpan email terakhir agar tidak perlu mengetik ulang
$_SESSION['email_lama'] = $email;
redirect('login.php', 'danger', 'Email atau kata sandi salah.');

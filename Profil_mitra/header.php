<?php
$menu = [
    'beranda'  => ['index.php',    'house-door',      'Beranda'],
    'stok'     => ['stok.php',     'box',             'Kartu Stok'],
    'presensi' => ['presensi.php', 'clipboard-check', 'Data Presensi'],
    'laporan'  => ['laporan.php',  'bar-chart',       'Laporan Presensi'],
];
$nama    = $_SESSION['nama'] ?? 'Nadia Rahma';
$peran   = $_SESSION['peran'] ?? 'Owner';
$inisial = '';
foreach (array_slice(explode(' ', $nama), 0, 2) as $kata) {
    $inisial .= strtoupper(substr($kata, 0, 1));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judul_halaman) ?> - Kohi Track</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
    <div class="brand"><span class="logo"><i class="bi bi-cup-hot"></i></span> Kohi Track</div>
    <nav class="menu">
        <?php foreach ($menu as $kunci => [$url, $ikon, $label]): ?>
            <a href="<?= $url ?>" class="<?= $menu_aktif == $kunci ? 'active' : '' ?>">
                <i class="bi bi-<?= $ikon ?>"></i> <?= $label ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <a href="logout.php" class="keluar"><i class="bi bi-box-arrow-right"></i> Keluar</a>
</aside>

<div class="konten">
    <header class="topbar">
        <button class="btn d-lg-none" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#sidebar" aria-label="Buka menu"><i class="bi bi-list fs-4"></i></button>
        <h1><?= htmlspecialchars($judul_halaman) ?></h1>
        <div class="user">
            <span class="avatar"><?= htmlspecialchars($inisial) ?></span>
            <div><strong><?= htmlspecialchars($nama) ?></strong><small><?= htmlspecialchars($peran) ?></small></div>
        </div>
    </header>
    <main>

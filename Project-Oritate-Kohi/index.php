<?php
require 'koneksi.php';
require 'auth.php';
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda | Kohi Track</title>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #674431;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Kohi Track</a>
            <div class="ms-auto d-flex align-items-center">
                <span class="navbar-text text-white me-3">
                    Halo, <b><?= htmlspecialchars($_SESSION['user']['nama']) ?></b>
                    (<?= htmlspecialchars($_SESSION['user']['role']) ?>)
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm"
                    onclick="return confirm('Yakin ingin keluar?')">Keluar</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_SESSION['pesan'])) : ?>
            <div class="alert alert-<?= htmlspecialchars($_SESSION['pesan']['tipe']) ?> alert-dismissible fade show">
                <?= htmlspecialchars($_SESSION['pesan']['teks']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['pesan']); ?>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-1">Beranda Kohi Track</h4>
                <p class="text-muted mb-0">
                    Anda masuk sebagai <strong><?= htmlspecialchars($_SESSION['user']['role']) ?></strong>
                    (<?= htmlspecialchars($_SESSION['user']['email']) ?>).
                </p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
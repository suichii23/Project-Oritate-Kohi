<?php
require 'koneksi.php';
$judul_halaman = 'Beranda';
$menu_aktif    = 'beranda';

$jenis_bahan    = $conn->query("SELECT COUNT(*) AS total FROM stok")->fetch_assoc()['total'];
$total_karyawan = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'karyawan'")->fetch_assoc()['total'];
$sudah_presensi = $conn->query("SELECT COUNT(DISTINCT id_user) AS total FROM presensi WHERE tanggal = CURDATE()")->fetch_assoc()['total'];

$stok_menipis = $conn->query("SELECT nama_stok, stok_saat_ini, batas_minimum, satuan
                              FROM stok
                              WHERE stok_saat_ini <= batas_minimum")->fetch_all(MYSQLI_ASSOC);

$presensi = $conn->query("SELECT u.nama, p.tanggal, p.waktu_masuk, p.status
                          FROM presensi p
                          JOIN users u ON p.id_user = u.id_user
                          ORDER BY p.tanggal DESC, p.waktu_masuk DESC
                          LIMIT 3")->fetch_all(MYSQLI_ASSOC);

require 'Profil_mitra/header.php';
?>

<section class="kartu profil">
    <span class="logo besar"><i class="bi bi-cup-hot"></i></span>
    <div class="flex-grow-1">
        <small>Profil Mitra</small>
        <h2>Oritate Kohi</h2>
        <small>Kota Padang · Berdiri 13 Oktober 2024</small>
    </div>
    <a href="edit_profil.php" class="btn btn-kopi">Edit Profil</a>
    <p>Oritate Kohi adalah kafe di Kota Padang yang menyajikan kopi pilihan, mulai dari espresso dan kopi susu aren hingga seduhan manual, ditemani aneka makanan ringan untuk menikmati waktu santai.</p>
</section>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="kartu angka h-100">
            <span class="ikon coklat"><i class="bi bi-box"></i></span>
            <div>
                <small>Jenis bahan baku</small>
                <b><?= $jenis_bahan ?></b>
                <small>Terdaftar di stok</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kartu angka h-100">
            <span class="ikon kuning"><i class="bi bi-exclamation-triangle"></i></span>
            <div>
                <small>Mencapai batas minimum</small>
                <b><?= count($stok_menipis) ?></b>
                <small>Perlu segera dicek</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kartu angka h-100">
            <span class="ikon hijau"><i class="bi bi-clipboard-check"></i></span>
            <div>
                <small>Sudah presensi hari ini</small>
                <b><?= $sudah_presensi ?></b>
                <small>Dari <?= $total_karyawan ?> karyawan</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="kartu h-100">
            <div class="judul mb-2">
                <h3>Stok Menipis</h3>
                <a href="stok.php">Lihat semua</a>
            </div>
            <?php if (empty($stok_menipis)): ?>
                <small class="py-3">Belum ada stok yang mencapai batas minimum.</small>
            <?php else: ?>
                <?php foreach ($stok_menipis as $item): ?>
                    <div class="baris">
                        <div>
                            <strong><?= htmlspecialchars($item['nama_stok']) ?></strong>
                            <small>Batas min: <?= htmlspecialchars($item['batas_minimum']) ?> <?= htmlspecialchars($item['satuan']) ?></small>
                        </div>
                        <span class="label-status kuning">
                            Sisa <?= htmlspecialchars($item['stok_saat_ini']) ?> <?= htmlspecialchars($item['satuan']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="kartu h-100">
            <div class="judul mb-2">
                <h3>Presensi Terbaru</h3>
                <a href="presensi.php">Lihat semua</a>
            </div>
            <?php if (empty($presensi)): ?>
                <small class="py-3">Belum ada data presensi.</small>
            <?php else: ?>
                <?php foreach ($presensi as $p): ?>
                    <div class="baris">
                        <div>
                            <strong><?= htmlspecialchars($p['nama']) ?></strong>
                            <small><?= htmlspecialchars($p['tanggal']) ?> · <?= htmlspecialchars($p['waktu_masuk']) ?></small>
                        </div>
                        <span class="label-status hijau"><?= htmlspecialchars($p['status']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>

-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2026 at 01:58 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kohi_track`
--

-- --------------------------------------------------------

--
-- Table structure for table `kartu_stok`
--

CREATE TABLE `kartu_stok` (
  `id_ktStok` int NOT NULL,
  `id_produk` int NOT NULL,
  `id_user` int NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('masuk','keluar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `keterangan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stok_sebelum` decimal(10,2) NOT NULL,
  `stok_sesudah` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kartu_stok`
--

INSERT INTO `kartu_stok` (`id_ktStok`, `id_produk`, `id_user`, `tanggal`, `jenis`, `jumlah`, `keterangan`, `stok_sebelum`, `stok_sesudah`) VALUES
(1, 1, 1, '2026-12-01', 'masuk', '4.00', 'stok_awal', '0.00', '4.00'),
(2, 2, 1, '2026-12-01', 'masuk', '6.00', 'stok_awal', '0.00', '6.00'),
(3, 3, 1, '2026-12-01', 'masuk', '3.00', 'stok_awal', '0.00', '3.00'),
(4, 4, 1, '2026-12-01', 'masuk', '6.00', 'stok_awal', '0.00', '6.00'),
(5, 5, 1, '2026-12-01', 'masuk', '150.00', 'stok_awal', '0.00', '150.00'),
(6, 6, 1, '2026-12-01', 'masuk', '5.00', 'stok_awal', '0.00', '5.00'),
(7, 3, 3, '2026-12-05', 'keluar', '1.00', 'pemakaian', '3.00', '2.00'),
(8, 2, 2, '2026-12-06', 'keluar', '3.00', 'pemakaian', '6.00', '3.00');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id_karyawan` int NOT NULL,
  `id_user` int NOT NULL,
  `posisi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id_karyawan`, `id_user`, `posisi`) VALUES
(5, 2, 'Barista'),
(6, 3, 'Kasir'),
(7, 4, 'Barista'),
(8, 5, 'Staf Dapur');

-- --------------------------------------------------------

--
-- Table structure for table `presensi`
--

CREATE TABLE `presensi` (
  `id_presensi` int NOT NULL,
  `id_user` int NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_masuk` time NOT NULL,
  `waktu_pulang` time DEFAULT NULL,
  `status` enum('hadir','izin','sakit') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_presensi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `presensi`
--

INSERT INTO `presensi` (`id_presensi`, `id_user`, `tanggal`, `waktu_masuk`, `waktu_pulang`, `status`, `keterangan`, `foto_presensi`) VALUES
(1, 2, '2026-11-30', '07:45:00', NULL, 'hadir', NULL, 'presensi/2026-11-30_rani-putri.jpg'),
(2, 3, '2026-11-30', '07:52:00', NULL, 'hadir', NULL, 'presensi/2026-11-30_dimas-pratama.jpg'),
(3, 4, '2026-11-30', '08:02:00', NULL, 'hadir', NULL, 'presensi/2026-11-30_siti-aisyah.jpg'),
(4, 5, '2026-11-30', '08:30:00', NULL, 'izin', 'Keperluan keluarga', 'presensi/2026-11-30_budi-santoso.jpg'),
(5, 3, '2026-12-17', '07:50:00', NULL, 'hadir', NULL, 'presensi/hari-ini_dimas-pratama.jpg'),
(6, 4, '2026-12-17', '08:05:00', NULL, 'hadir', NULL, 'presensi/hari-ini_siti-aisyah.jpg'),
(7, 5, '2026-12-17', '08:20:00', NULL, 'sakit', 'Demam', 'presensi/hari-ini_budi-santoso.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `stok`
--

CREATE TABLE `stok` (
  `id_produk` int NOT NULL,
  `nama_produk` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batas_minimum` decimal(10,2) NOT NULL DEFAULT '0.00',
  `stok_saat_ini` decimal(10,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stok`
--

INSERT INTO `stok` (`id_produk`, `nama_produk`, `satuan`, `batas_minimum`, `stok_saat_ini`) VALUES
(1, 'Biji kopi', 'kg', '2.00', '4.00'),
(2, 'Susu UHT', 'liter', '5.00', '3.00'),
(3, 'Sirup aren', 'botol', '3.00', '2.00'),
(4, 'Gula pasir', 'kg', '3.00', '6.00'),
(5, 'Cup plastik', 'pcs', '100.00', '150.00'),
(6, 'Tepung terigu', 'kg', '2.00', '5.00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('owner','karyawan') COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Nadia Rahma', 'owner@oritatekohi.id', 'owner123', 'owner'),
(2, 'Rani Putri', 'rani@oritatekohi.id', 'rani123', 'karyawan'),
(3, 'Dimas Pratama', 'dimas@oritatekohi.id', 'dimas123', 'karyawan'),
(4, 'Siti Aisyah', 'siti@oritatekohi.id', 'siti123', 'karyawan'),
(5, 'Budi Santoso', 'budi@oritatekohi.id', 'budi123', 'karyawan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kartu_stok`
--
ALTER TABLE `kartu_stok`
  ADD PRIMARY KEY (`id_ktStok`),
  ADD KEY `id_stok` (`id_produk`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id_karyawan`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `presensi`
--
ALTER TABLE `presensi`
  ADD PRIMARY KEY (`id_presensi`),
  ADD UNIQUE KEY `id_user` (`id_user`,`tanggal`);

--
-- Indexes for table `stok`
--
ALTER TABLE `stok`
  ADD PRIMARY KEY (`id_produk`),
  ADD UNIQUE KEY `nama_stok` (`nama_produk`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kartu_stok`
--
ALTER TABLE `kartu_stok`
  MODIFY `id_ktStok` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id_karyawan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `presensi`
--
ALTER TABLE `presensi`
  MODIFY `id_presensi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `stok`
--
ALTER TABLE `stok`
  MODIFY `id_produk` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kartu_stok`
--
ALTER TABLE `kartu_stok`
  ADD CONSTRAINT `kartu_stok_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `stok` (`id_produk`) ON DELETE CASCADE,
  ADD CONSTRAINT `kartu_stok_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `presensi`
--
ALTER TABLE `presensi`
  ADD CONSTRAINT `presensi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

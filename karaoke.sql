-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 11:15 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `karaoke`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `nama_menu` varchar(80) NOT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `nama_menu`, `harga`) VALUES
(1, 'Kentang Goreng', 15000),
(2, 'Nasi Goreng', 20000),
(3, 'Es Teh', 5000),
(4, 'Kopi Susu', 12000);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `reservasi_id` int(11) NOT NULL,
  `nominal` int(11) NOT NULL DEFAULT 0,
  `status` enum('belum_bayar','menunggu_verifikasi','lunas','ditolak') NOT NULL DEFAULT 'belum_bayar',
  `bukti` varchar(255) DEFAULT NULL,
  `catatan_admin` varchar(500) DEFAULT NULL,
  `waktu_kirim` datetime DEFAULT NULL,
  `waktu_verifikasi` datetime DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `reservasi_id`, `nominal`, `status`, `bukti`, `catatan_admin`, `waktu_kirim`, `waktu_verifikasi`, `dibuat_pada`) VALUES
(1, 5, 50000, 'lunas', 'bukti_5_d1d9b8ff49ff43f9caa3600d.jpg', '', '2026-12-12 14:12:55', '2026-12-12 14:13:21', '2026-12-12 13:12:55'),
(2, 7, 120000, 'lunas', 'bukti_7_8818246c09009c71102c634c.png', '', '2026-12-13 16:30:31', '2026-12-13 16:31:25', '2026-12-13 15:30:31');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `isipengumuman` varchar(255) NOT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isipengumuman`, `waktu`) VALUES
(1, 'Tes Pengumuman', 'Ini isi pengumumanIni isi pengumumanIni isi pengumumanIni isi pengumumanIni isi pengumumanIni isi pengumumanIni isi pengumumanIni isi pengumumanIni isi pengumuman', '2026-11-09 07:27:08'),
(2, 'Tes 2', 'akosdjaksdnkoad andkoandkandk nakdn a', '2026-11-09 07:36:22'),
(3, 'tes3', ',asndkasndasdasda', '2026-11-21 10:18:46'),
(4, 'tes4', 'sdfbklsbfksdbfs', '2026-11-21 10:18:58'),
(5, 'tes5', 'sdfbklsbfksdbfs', '2026-11-21 10:28:29');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `reservasi_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `reservasi_id`, `menu_id`, `jumlah`) VALUES
(1, 1, 1, 1),
(2, 1, 3, 1),
(3, 2, 1, 1),
(4, 3, 1, 1),
(5, 5, 1, 13),
(6, 6, 1, 1),
(7, 7, 1, 1),
(8, 7, 3, 1),
(9, 8, 1, 2),
(10, 8, 4, 1),
(11, 8, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ruangan_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` tinyint(4) NOT NULL,
  `durasi_jam` tinyint(4) NOT NULL DEFAULT 1,
  `status` enum('menunggu','dikonfirmasi','selesai','batal') NOT NULL DEFAULT 'menunggu',
  `catatan_kerusakan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id`, `user_id`, `ruangan_id`, `tanggal`, `jam_mulai`, `durasi_jam`, `status`, `catatan_kerusakan`) VALUES
(1, 5, 1, '2026-12-11', 10, 1, 'batal', ''),
(2, 5, 4, '2026-12-17', 10, 1, 'batal', ''),
(3, 5, 1, '2026-12-18', 10, 1, 'batal', ''),
(4, 5, 1, '2026-12-19', 10, 1, 'batal', NULL),
(5, 5, 1, '2026-12-17', 10, 5, 'batal', NULL),
(6, 5, 1, '2026-12-14', 10, 1, 'menunggu', NULL),
(7, 8, 1, '2026-12-16', 10, 2, 'dikonfirmasi', ''),
(8, 8, 1, '2026-12-14', 12, 12, 'batal', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE `ruangan` (
  `id` int(11) NOT NULL,
  `nama_ruangan` varchar(50) NOT NULL,
  `tipe` varchar(50) NOT NULL DEFAULT 'Reguler',
  `kapasitas` int(11) NOT NULL,
  `harga_per_jam` int(11) NOT NULL,
  `status` enum('kosong','terpakai','perawatan') NOT NULL DEFAULT 'kosong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id`, `nama_ruangan`, `tipe`, `kapasitas`, `harga_per_jam`, `status`) VALUES
(1, 'Room 1', 'Small', 4, 50000, 'kosong'),
(2, 'Room 2', 'Reguler', 6, 75000, 'kosong'),
(3, 'Room 3', 'VIP', 8, 100000, 'kosong'),
(4, 'Room 4 VIP', 'Reguler', 15, 120000, 'perawatan');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `user` varchar(20) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('admin','pengguna') NOT NULL DEFAULT 'pengguna'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `no_hp`, `user`, `pass`, `role`) VALUES
(4, 'Administrator', '081234567890', 'admin', '0192023a7bbd73250516f069df18b500', 'admin'),
(5, 'Tes Pengguna', '081111111111', 'budi', '9c5fa085ce256c7c598f6710584ab25d', 'pengguna'),
(6, 'A', '1', 'A', '7fc56270e7a70fa81a5935b72eacbe29', 'pengguna'),
(7, 'il', '00', 'il', '25bc6654798eb508fa0b6343212a74fe', 'pengguna'),
(8, 'ilham', '08000000000', 'ilham', '202cb962ac59075b964b07152d234b70', 'pengguna');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reservasi_id` (`reservasi_id`),
  ADD KEY `idx_pembayaran_status` (`status`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

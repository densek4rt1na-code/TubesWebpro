-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2026 at 09:20 AM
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
-- Database: `smart_maritim`
--

-- --------------------------------------------------------

--
-- Table structure for table `cuaca`
--

CREATE TABLE `cuaca` (
  `id` int(11) NOT NULL,
  `suhu` decimal(5,2) DEFAULT NULL,
  `kondisi` varchar(50) DEFAULT NULL,
  `kecepatan_angin` varchar(50) DEFAULT NULL,
  `kelembapan` varchar(50) DEFAULT NULL,
  `update_terakhir` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cuaca`
--

INSERT INTO `cuaca` (`id`, `suhu`, `kondisi`, `kecepatan_angin`, `kelembapan`, `update_terakhir`) VALUES
(1, 31.00, 'Cerah Berawan', '16 Km/Jam', '72%', '2026-06-21 07:19:35');

-- --------------------------------------------------------

--
-- Table structure for table `kapal`
--

CREATE TABLE `kapal` (
  `id` int(11) NOT NULL,
  `nama_kapal` varchar(100) NOT NULL,
  `jenis_kapal` varchar(50) NOT NULL,
  `nama_kapten` varchar(100) NOT NULL,
  `status` enum('Berlayar','Bersandar','Maintenance') DEFAULT 'Bersandar',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kapal`
--

INSERT INTO `kapal` (`id`, `nama_kapal`, `jenis_kapal`, `nama_kapten`, `status`, `foto`, `created_at`) VALUES
(1, 'KM Nusantara 01', 'Penangkap Ikan', 'Budi Santoso', 'Berlayar', NULL, '2026-06-21 07:19:35'),
(2, 'KM Bahari Jaya', 'Penangkap Ikan', 'Andi Wijaya', 'Bersandar', NULL, '2026-06-21 07:19:35'),
(3, 'KM Laut Timur', 'Penangkap Ikan', 'Usman Raja', 'Berlayar', NULL, '2026-06-21 07:19:35'),
(4, 'KM Sejahtera', 'Penangkap Ikan', 'Joko Prasetyo', 'Maintenance', NULL, '2026-06-21 07:19:35');

-- --------------------------------------------------------

--
-- Table structure for table `monitoring`
--

CREATE TABLE `monitoring` (
  `id` int(11) NOT NULL,
  `kapal_id` int(11) NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `status_monitoring` enum('Aman','Waspada','Darurat') DEFAULT 'Aman',
  `waktu_monitoring` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `monitoring`
--

INSERT INTO `monitoring` (`id`, `kapal_id`, `lokasi`, `status_monitoring`, `waktu_monitoring`) VALUES
(1, 1, '2.3 Km dari Pelabuhan Kupang', 'Aman', '2026-06-21 14:19:35'),
(2, 2, 'Pelabuhan Tenau', 'Aman', '2026-06-21 14:19:35'),
(3, 3, '4.1 Km dari Pelabuhan Kupang', 'Waspada', '2026-06-21 14:19:35'),
(4, 4, 'Dock Pelabuhan', 'Aman', '2026-06-21 14:19:35');

-- --------------------------------------------------------

--
-- Table structure for table `tangkapan`
--

CREATE TABLE `tangkapan` (
  `id` int(11) NOT NULL,
  `kapal_id` int(11) NOT NULL,
  `jenis_ikan` varchar(100) NOT NULL,
  `berat` decimal(10,2) NOT NULL,
  `tanggal_tangkap` date NOT NULL,
  `lokasi_tangkap` varchar(100) DEFAULT NULL,
  `foto_bukti` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tangkapan`
--

INSERT INTO `tangkapan` (`id`, `kapal_id`, `jenis_ikan`, `berat`, `tanggal_tangkap`, `lokasi_tangkap`, `foto_bukti`) VALUES
(1, 1, 'Tuna', 1250.00, '2026-06-21', 'Perairan Kupang', NULL),
(2, 2, 'Tongkol', 850.00, '2026-06-20', 'Perairan Semau', NULL),
(3, 3, 'Cakalang', 1100.00, '2026-06-19', 'Perairan Rote', NULL),
(4, 4, 'Kembung', 620.00, '2026-06-18', 'Perairan Alor', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `parking`
--

CREATE TABLE `parking` (
  `id` int(11) NOT NULL,
  `kapal_id` int(11) NOT NULL,
  `lokasi_parkir` varchar(150) NOT NULL,
  `waktu_masuk` datetime NOT NULL,
  `waktu_keluar` datetime DEFAULT NULL,
  `status` enum('Parkir','Selesai') NOT NULL DEFAULT 'Parkir',
  `biaya` decimal(12,2) NOT NULL DEFAULT 0.00,
  `foto_bukti` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fish_price`
--

CREATE TABLE `fish_price` (
  `id` int(11) NOT NULL,
  `jenis_ikan` varchar(100) NOT NULL,
  `harga_per_kg` decimal(12,2) NOT NULL,
  `lokasi_pasar` varchar(150) NOT NULL,
  `tanggal_update` date NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `email`, `password`, `role`, `jenis_kelamin`, `tanggal_lahir`, `no_hp`, `created_at`) VALUES
(1, 'Administrator', 'admin', 'admin@smartmaritim.com', 'admin123', 'admin', 'L', NULL, '081234567890', '2026-06-21 07:19:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cuaca`
--
ALTER TABLE `cuaca`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kapal`
--
ALTER TABLE `kapal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monitoring`
--
ALTER TABLE `monitoring`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_monitoring_kapal` (`kapal_id`);

--
-- Indexes for table `tangkapan`
--
ALTER TABLE `tangkapan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tangkapan_kapal` (`kapal_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `parking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_parking_kapal` (`kapal_id`);

ALTER TABLE `fish_price`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cuaca`
--
ALTER TABLE `cuaca`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kapal`
--
ALTER TABLE `kapal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `monitoring`
--
ALTER TABLE `monitoring`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tangkapan`
--
ALTER TABLE `tangkapan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `parking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `fish_price`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `monitoring`
--
ALTER TABLE `monitoring`
  ADD CONSTRAINT `fk_monitoring_kapal` FOREIGN KEY (`kapal_id`) REFERENCES `kapal` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tangkapan`
--
ALTER TABLE `tangkapan`
  ADD CONSTRAINT `fk_tangkapan_kapal` FOREIGN KEY (`kapal_id`) REFERENCES `kapal` (`id`) ON DELETE CASCADE;

ALTER TABLE `parking`
  ADD CONSTRAINT `fk_parking_kapal` FOREIGN KEY (`kapal_id`) REFERENCES `kapal` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

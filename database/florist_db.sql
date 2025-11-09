-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 09, 2025 at 08:47 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `florist_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$E0ZuhBkjBeRH3Kk4kDVreOFy3suKMXhOjREua7rSSrVIPqPkmqDsS', '2025-11-09 08:25:31');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `deskripsi` text,
  `harga_lama` decimal(10,2) DEFAULT NULL,
  `harga_baru` decimal(10,2) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` enum('indoor','outdoor','pots') DEFAULT 'indoor',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `deskripsi`, `harga_lama`, `harga_baru`, `gambar`, `kategori`, `created_at`) VALUES
(1, 'Cactus Plant Mini', 'Tanaman kaktus mini cocok untuk dekorasi meja', 10.00, 8.00, 'p1.png', 'indoor', '2025-11-09 08:25:31'),
(2, 'Succulent Mix', 'Koleksi succulent beragam warna', 15.00, 12.00, 'p2.png', 'indoor', '2025-11-09 08:25:31'),
(3, 'Snake Plant', 'Tanaman lidah mertua pembersih udara', 20.00, 16.00, 'p3.png', 'indoor', '2025-11-09 08:25:31'),
(4, 'Aloe Vera', 'Lidah buaya segar untuk perawatan', 12.00, 10.00, 'p4.png', 'outdoor', '2025-11-09 08:25:31'),
(5, 'Monstera Deliciosa', 'Tanaman hias tropis populer', 25.00, 20.00, 'p1.png', 'indoor', '2025-11-09 08:25:31'),
(6, 'Peace Lily', 'Bunga lily damai untuk indoor', 18.00, 15.00, 'p2.png', 'indoor', '2025-11-09 08:25:31'),
(7, 'Pothos Golden', 'Tanaman rambat mudah perawatan', 10.00, 8.00, 'p3.png', 'indoor', '2025-11-09 08:25:31'),
(8, 'Spider Plant', 'Tanaman laba-laba untuk gantung', 14.00, 11.00, 'p4.png', 'indoor', '2025-11-09 08:25:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

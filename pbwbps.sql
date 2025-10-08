-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2025 at 05:38 PM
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
-- Database: `pbwbps`
--
CREATE DATABASE IF NOT EXISTS `pbwbps` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pbwbps`;

-- --------------------------------------------------------

--
-- Table structure for table `publikasi`
--

CREATE TABLE `publikasi` (
  `no` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `sampul` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `publikasi`
--

INSERT INTO `publikasi` (`no`, `judul`, `tanggal`, `sampul`) VALUES
(1, 'Provinsi Jawa Tengah Dalam Angka 2025', '2025-02-28', 'jawaTengahDalamAngka.jpg'),
(2, 'Analisis Kualitas Pembangunan Manusia Provinsi Jawa Tengah 2024', '2025-02-28', 'AnalisisKualitasPMJateng.jpg'),
(3, 'Katalog Publikasi BPS Provinsi Jawa Tengah 2024', '2025-02-05', 'KatalogPublikasiBPSJateng2024.webp'),
(4, 'Ringkasan Eksekutif Luas Panen dan Produksi Padi 2024', '2025-06-05', 'cover4.webp');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`) VALUES
(5, 'zaki', '$2y$10$88eVhdMCbbboie90T1SX5OiN9w64J3rVPnjK/lWOjQkrLBQleTvqi'),
(9, 'haykal', '$2y$10$xxNfEv762by5klTmAsZ8re2nstKBU7HqWGSPVijRHVsTUO7KC7oT6'),
(10, 'udin', '$2y$10$jdOLwLqIMffUDf/pJ6IIXeBgN0D/JvcJYGplIkjonCfCvDq./Bk0m'),
(11, 'padil', '$2y$10$pRe.D8ix7n7j0Q9zpK6VsuD/T5DD7I4qb6F21nCo.AxRhjwEeuKwK'),
(12, 'tm', '$2y$10$cdk3UvVHKq0OwZudfGsQc.vugkpxvdDR/7/sj4ropERJfoYjZQdOi'),
(13, 'admin', '$2y$10$ttxbvFkp0ExyFa7SAQRhxuXlAq3EoIpX9h7XPPoy1QgYJ4XL9bQEO');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `publikasi`
--
ALTER TABLE `publikasi`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `publikasi`
--
ALTER TABLE `publikasi`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

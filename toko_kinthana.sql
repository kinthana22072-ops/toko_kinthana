-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2025 at 11:14 AM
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
-- Database: `toko_kinthana`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `stok`, `harga`, `created_at`) VALUES
(1, 'Pulpen', 10, 1000.00, '2025-10-12 19:02:22'),
(3, 'Buku Gambar', 924, 1500.00, '2025-10-12 19:13:38'),
(4, 'Penghapus', 20, 1000.00, '2025-10-12 19:14:02'),
(5, 'Kertas HVS', 15, 35000.00, '2025-10-12 19:14:22'),
(6, 'Tipe X', 15, 3500.00, '2025-10-12 19:14:40'),
(7, 'Kotak Pensil', 45, 15000.00, '2025-10-12 19:15:00'),
(8, 'Rautan', 10, 1500.00, '2025-10-12 19:15:40'),
(9, 'Map', 60, 1000.00, '2025-10-12 19:15:59'),
(10, 'Kertas Kado', 3, 3000.00, '2025-10-12 19:16:26'),
(11, 'Sampul Plastik', 90, 1000.00, '2025-10-12 19:16:40');

-- --------------------------------------------------------

--
-- Table structure for table `pembeli`
--

CREATE TABLE `pembeli` (
  `id_pembeli` int(11) NOT NULL,
  `nama_pembeli` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembeli`
--

INSERT INTO `pembeli` (`id_pembeli`, `nama_pembeli`, `email`, `no_hp`, `alamat`, `created_at`) VALUES
(1, 'Kinthana Diaz', NULL, '098765677', 'Jl Cempaka', '2025-10-12 19:34:57'),
(2, 'Caraka Rizky', NULL, '098765435', 'Jl Melati', '2025-10-12 19:35:22'),
(3, 'Rafansya Pratama', NULL, '03857687707', 'Jl Mawar', '2025-10-12 19:35:45'),
(4, 'Yudhistira Eka', NULL, '09765434567', 'Jl Anggrek', '2025-10-12 19:36:17'),
(5, 'Khinara Dhiar', NULL, '09876543', 'Jl Semarang', '2025-10-12 19:38:35'),
(6, 'Endah Widayati', NULL, '09876543', 'Jl Kepatihan', '2025-10-12 19:39:01'),
(7, 'Rudi Praptomo', NULL, '0987654', 'Jl Srinayan', '2025-10-12 19:39:27');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_pembeli` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `tanggal` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_pembeli`, `id_barang`, `jumlah`, `total_harga`, `tanggal`) VALUES
(6, 1, 1, 10, 10000.00, '2025-10-12 00:00:00'),
(7, 3, 11, 10, 10000.00, '2025-10-12 00:00:00'),
(8, 6, 1, 10, 10000.00, '2025-10-12 00:00:00'),
(9, 3, 3, 2, 3000.00, '2025-10-13 03:08:52'),
(10, 7, 5, 5, 175000.00, '2025-10-13 03:15:55'),
(11, 4, 5, 10, 350000.00, '2025-10-13 14:57:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `pembeli`
--
ALTER TABLE `pembeli`
  ADD PRIMARY KEY (`id_pembeli`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `fk_transaksi_pembeli` (`id_pembeli`),
  ADD KEY `fk_transaksi_barang` (`id_barang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pembeli`
--
ALTER TABLE `pembeli`
  MODIFY `id_pembeli` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_pembeli` FOREIGN KEY (`id_pembeli`) REFERENCES `pembeli` (`id_pembeli`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

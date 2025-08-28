-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2021 at 03:18 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uas_laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` char(5) NOT NULL,
  `jenis_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(20) NOT NULL,
  `harga` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `jenis_barang`, `nama_barang`, `harga`) VALUES
('B001', 'Crewneck', 'Tea Treea', 100000),
('B002', 'Hoodie', 'Guess', 95000),
('B003', 'Zip Hoodie', 'Free Beat', 60000),
('B004', 'Crewneck', 'Em Polham', 80000),
('B005', 'Hoodie', 'GU', 70000),
('B006', 'Zip Hoodie', 'Under Armour', 85000),
('B007', 'Crewneck', 'Disney', 110000);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id_customer` char(5) NOT NULL,
  `nama_customer` varchar(20) NOT NULL,
  `notelp` varchar(20) NOT NULL,
  `alamat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id_customer`, `nama_customer`, `notelp`, `alamat`) VALUES
('C001', 'Customer 1', '0321', 'Sidoarjo'),
('C002', 'Customer 2', '0321', 'Surabaya'),
('C003', 'Customer 3', '0321', 'Mojokerto'),
('C004', 'Customer 4', '0321', 'Jombang'),
('C005', 'Customer 5', '0321', 'Bandung');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` char(5) NOT NULL,
  `nama_supplier` varchar(20) NOT NULL,
  `notelp` varchar(20) NOT NULL,
  `alamat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `notelp`, `alamat`) VALUES
('S001', 'Supplier 1', '0321', 'Mojokerto'),
('S002', 'Supplier 2', '0321', 'Mojokerto');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_jual` char(5) NOT NULL,
  `id_barang` char(5) NOT NULL,
  `id_supplier` char(5) NOT NULL,
  `id_customer` char(5) NOT NULL,
  `jenis_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(20) NOT NULL,
  `nama_supplier` varchar(20) NOT NULL,
  `nama_customer` varchar(20) NOT NULL,
  `harga` double NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_jual`, `id_barang`, `id_supplier`, `id_customer`, `jenis_barang`, `nama_barang`, `nama_supplier`, `nama_customer`, `harga`, `tanggal`, `created_at`, `updated_at`) VALUES
('J001', 'B001', 'S001', 'C001', 'Crewneck', 'Tea Treea', 'S001', 'C001', 100000, '2021-01-29', '2021-01-29 02:16:16', '2021-01-29 02:16:16'),
('J002', 'B002', 'S002', 'C002', 'Hoodie', 'Guess', 'S002', 'C002', 95000, '2021-01-28', '2021-01-29 02:20:08', '2021-01-29 02:20:08'),
('J003', 'B003', 'S001', 'C003', 'Zip Hoodie', 'Free Beat', 'S001', 'C003', 60000, '2021-01-30', '2021-01-29 12:00:25', '2021-01-29 12:00:25'),
('J004', 'B004', 'S001', 'C005', 'Crewneck', 'Em Polham', 'S001', 'C005', 80000, '2021-01-30', '2021-01-30 01:22:36', '2021-01-30 01:22:36'),
('J005', 'B005', 'S002', 'C004', 'Hoodie', 'GU', 'S002', 'C004', 70000, '2021-06-27', '2021-06-26 13:37:20', '2021-06-26 13:37:20'),
('J006', 'B001', 'S001', 'C001', 'Crewneck', 'Tea Treea', 'S001', 'C001', 100000, '2021-06-27', '2021-06-27 09:55:18', '2021-06-27 09:55:18'),
('J007', 'B007', 'S001', 'C005', 'Crewneck', 'Disney', 'S001', 'C005', 110000, '2021-06-28', '2021-06-28 00:53:03', '2021-06-28 00:53:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(10) DEFAULT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(10) NOT NULL,
  `tipe_user` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `tipe_user`) VALUES
(NULL, 'admin', 'admin', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id_customer`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_jual`),
  ADD KEY `FK_Idbarang` (`id_barang`),
  ADD KEY `FK_Idsupplier` (`id_supplier`),
  ADD KEY `FK_Idcustomer` (`id_customer`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `FK_Idbarang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`),
  ADD CONSTRAINT `FK_Idcustomer` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id_customer`),
  ADD CONSTRAINT `FK_Idsupplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

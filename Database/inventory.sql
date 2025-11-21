-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 01, 2024 at 10:25 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `kodebarang` char(4) NOT NULL,
  `namabarang` varchar(35) NOT NULL,
  `harga` int(15) DEFAULT NULL,
  `stok` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`kodebarang`, `namabarang`, `harga`, `stok`) VALUES
(' T70', 'Pulpen Joyko', 3000, 15),
('A470', 'HVS A4 70', 25000, 10),
('A570', 'HVS A5 70', 15000, 15),
('E330', 'Penghapus Joyko', 2000, 5),
('F470', 'HVS F4 70', 30000, 12),
('M704', 'Map Biola Merah', 5000, 13),
('M705', 'Map Biola Biru', 5000, 15),
('P543', 'mobil', 10000, 5),
('P550', 'Pensil 2B', 4000, 15);

-- --------------------------------------------------------

--
-- Table structure for table `detailfaktur`
--

CREATE TABLE `detailfaktur` (
  `id` int(5) NOT NULL,
  `nofaktur` char(5) NOT NULL,
  `kodebarang` char(5) DEFAULT NULL,
  `kuantum` int(10) DEFAULT NULL,
  `total` int(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detailfaktur`
--

INSERT INTO `detailfaktur` (`id`, `nofaktur`, `kodebarang`, `kuantum`, `total`) VALUES
(1, '0325', 'A470', 2000, 50000),
(2, '0325', 'A570', 1500, 22000),
(3, '0325', 'F470', 2500, 75000),
(4, '0326', 'P550', 300, 120000),
(5, '0326', 'P543', 250, 750000),
(6, '0327', 'E330', 300, 600000),
(7, '0328', 'M704', 100, 500000),
(8, '0328', 'M705', 100, 500000);

-- --------------------------------------------------------

--
-- Table structure for table `faktur`
--

CREATE TABLE `faktur` (
  `nofaktur` char(4) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `kodesupplier` char(4) DEFAULT NULL,
  `jumlah` int(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faktur`
--

INSERT INTO `faktur` (`nofaktur`, `tanggal`, `kodesupplier`, `jumlah`) VALUES
('0325', '2006-05-12', 'T011', 147000),
('0326', '2006-05-18', 'H023', 870000),
('0327', '2006-08-13', 'B041', 600000),
('0328', '2006-08-19', 'R056', 1000),
('0329', '2008-11-10', 'J022', 14400);

-- --------------------------------------------------------

--
-- Table structure for table `slogin`
--

CREATE TABLE `slogin` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nickname` varchar(20) NOT NULL,
  `role` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `slogin`
--

INSERT INTO `slogin` (`id`, `username`, `password`, `nickname`, `role`) VALUES
(7, 'guest', 'd489a3289ecdc847cb67f7a480e6f9fa', 'Stock', 'stock');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `kodesupplier` char(4) NOT NULL,
  `namasupplier` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`kodesupplier`, `namasupplier`) VALUES
('0000', 'NNn'),
('B041', 'PT.Denmas'),
('H023', 'PT.Ciberia'),
('J022', 'Bono Comp'),
('R056', 'PT.Permana'),
('T011', 'PT.Pusaka jaya');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`kodebarang`);

--
-- Indexes for table `detailfaktur`
--
ALTER TABLE `detailfaktur`
  ADD PRIMARY KEY (`id`),
  ADD KEY `No_Faktur` (`nofaktur`),
  ADD KEY `Kode_Barang` (`kodebarang`);

--
-- Indexes for table `faktur`
--
ALTER TABLE `faktur`
  ADD PRIMARY KEY (`nofaktur`),
  ADD KEY `Kode_Supplier` (`kodesupplier`);

--
-- Indexes for table `slogin`
--
ALTER TABLE `slogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`kodesupplier`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detailfaktur`
--
ALTER TABLE `detailfaktur`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `slogin`
--
ALTER TABLE `slogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detailfaktur`
--
ALTER TABLE `detailfaktur`
  ADD CONSTRAINT `detailfaktur_ibfk_1` FOREIGN KEY (`nofaktur`) REFERENCES `faktur` (`nofaktur`),
  ADD CONSTRAINT `detailfaktur_ibfk_2` FOREIGN KEY (`kodebarang`) REFERENCES `barang` (`kodebarang`);

--
-- Constraints for table `faktur`
--
ALTER TABLE `faktur`
  ADD CONSTRAINT `faktur_ibfk_1` FOREIGN KEY (`kodesupplier`) REFERENCES `supplier` (`kodesupplier`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

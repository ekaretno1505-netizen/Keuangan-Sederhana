-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 15, 2026 at 07:16 AM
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
-- Database: `ta`
--

-- --------------------------------------------------------

--
-- Table structure for table `bank`
--

CREATE TABLE `bank` (
  `bank_id` int(11) NOT NULL,
  `bank_nama` varchar(255) NOT NULL,
  `bank_pemilik` varchar(255) NOT NULL,
  `bank_nomor` varchar(255) NOT NULL,
  `bank_saldo` bigint(20) NOT NULL,
  `bank_tgl` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank`
--

INSERT INTO `bank` (`bank_id`, `bank_nama`, `bank_pemilik`, `bank_nomor`, `bank_saldo`, `bank_tgl`) VALUES
(12, 'BRI', 'Eka Retno ', '21219847343542', 290776000, '2023-12-01 01:31:00');

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `barang_id` varchar(255) NOT NULL,
  `barang_jenis_id` int(11) NOT NULL,
  `barang_nama` varchar(255) NOT NULL,
  `barang_harga` int(11) NOT NULL,
  `barang_satuan` varchar(255) NOT NULL,
  `barang_stok` int(11) NOT NULL,
  `barang_tgl_input` datetime NOT NULL,
  `barang_tgl_update` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`barang_id`, `barang_jenis_id`, `barang_nama`, `barang_harga`, `barang_satuan`, `barang_stok`, `barang_tgl_input`, `barang_tgl_update`) VALUES
('BRG001', 3, 'Sil Gardan PS. T A', 110000, 'PCS', 0, '2023-11-01 19:04:57', '2025-05-23 18:01:00'),
('BRG002', 3, 'Seat rem 1 1/8 ', 135000, 'PCS', 5, '2025-05-01 12:12:00', '2025-07-03 16:44:00');

-- --------------------------------------------------------

--
-- Table structure for table `dana`
--

CREATE TABLE `dana` (
  `dana_id` int(11) NOT NULL,
  `dana_ref` int(11) NOT NULL,
  `dana_tanggal` datetime NOT NULL,
  `dana_jenis` enum('Pengeluaran','Pemasukan') NOT NULL,
  `dana_nominal` int(11) NOT NULL,
  `dana_keterangan` text NOT NULL,
  `dana_foto` varchar(255) NOT NULL,
  `dana_bank` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dana`
--

INSERT INTO `dana` (`dana_id`, `dana_ref`, `dana_tanggal`, `dana_jenis`, `dana_nominal`, `dana_keterangan`, `dana_foto`, `dana_bank`) VALUES
(35, 121211, '2024-05-15 00:20:00', 'Pemasukan', 50000000, '-', 'Copilot_20260515_130017.png', 12),
(36, 0, '2024-02-01 13:21:00', 'Pengeluaran', 10224000, 'Pembayaran Pembelian Barang', 'abcd.jpg', 12),
(37, 1212, '2024-04-30 02:10:00', 'Pemasukan', 250000000, '-', 'Copilot_20260515_130302.png', 12),
(39, 99999, '2025-07-07 13:27:00', 'Pemasukan', 500000, 'eka ', 'Copilot_20260515_125940.png', 12);

-- --------------------------------------------------------

--
-- Table structure for table `histori`
--

CREATE TABLE `histori` (
  `histori_id` int(11) NOT NULL,
  `histori_bank` int(11) NOT NULL,
  `histori_tgl` datetime NOT NULL,
  `histori_nominal` int(11) NOT NULL,
  `histori_jenis` varchar(255) NOT NULL,
  `histori_data` varchar(255) NOT NULL,
  `histori_ref` int(11) NOT NULL,
  `histori_foto` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `histori`
--

INSERT INTO `histori` (`histori_id`, `histori_bank`, `histori_tgl`, `histori_nominal`, `histori_jenis`, `histori_data`, `histori_ref`, `histori_foto`) VALUES
(93, 2147483647, '2024-05-15 00:20:00', 50000000, 'Pemasukan', 'Dana', 121211, '0'),
(94, 2147483647, '2024-05-16 00:21:00', 10224000, 'Pengeluaran', 'Dana', 0, '0'),
(95, 2147483647, '2024-04-30 02:10:00', 250000000, 'Pemasukan', 'Dana', 1212, '0'),
(109, 2147483647, '2025-07-07 13:27:00', 500000, 'Pemasukan', 'Dana', 99999, '1061432012_Alternatif-lain-untuk-Surat-Kuasa-Pengambilan-BPKB-Umum-Mekari-Sign.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `jenis`
--

CREATE TABLE `jenis` (
  `jenis_id` int(11) NOT NULL,
  `jenis_nama` varchar(225) NOT NULL,
  `jenis_tgl_input` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis`
--

INSERT INTO `jenis` (`jenis_id`, `jenis_nama`, `jenis_tgl_input`) VALUES
(3, 'Sperpart Truk', '2025-01-01'),
(7, 'Sperpart Mobil', '2025-01-01');

-- --------------------------------------------------------

--
-- Table structure for table `nota`
--

CREATE TABLE `nota` (
  `n_id` int(11) NOT NULL,
  `n_nota` varchar(255) NOT NULL,
  `n_barang` varchar(255) NOT NULL,
  `n_supir` varchar(255) NOT NULL,
  `n_jumlah` int(11) NOT NULL,
  `n_harga` int(11) NOT NULL,
  `n_subtotal` int(11) NOT NULL,
  `n_total` int(11) NOT NULL,
  `n_tgl` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nota`
--

INSERT INTO `nota` (`n_id`, `n_nota`, `n_barang`, `n_supir`, `n_jumlah`, `n_harga`, `n_subtotal`, `n_total`, `n_tgl`) VALUES
(531, 'NT230625155359', 'BRG001', 'Sugeng', 1, 110000, 110000, 245000, '2025-06-23 16:41:06'),
(532, 'NT230625155359', 'BRG002', 'Sugeng', 1, 135000, 135000, 245000, '2025-06-23 16:41:06'),
(533, 'NT40725194520', 'BRG001', 'budi', 1, 110000, 110000, 110000, '2025-07-04 19:48:35'),
(534, 'NT70725124441', 'BRG001', 'budi', 1, 110000, 110000, 245000, '2025-07-07 12:45:33'),
(535, 'NT70725124441', 'BRG002', 'budi', 1, 135000, 135000, 245000, '2025-07-07 12:45:33'),
(536, 'NT70725124620', 'BRG001', 'SAPI', 2, 110000, 220000, 355000, '2025-07-07 12:47:06'),
(537, 'NT70725124620', 'BRG002', 'SAPI', 1, 135000, 135000, 355000, '2025-07-07 12:47:06');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `p_id` int(11) NOT NULL,
  `p_nota` varchar(255) DEFAULT NULL,
  `p_barang` varchar(255) NOT NULL,
  `p_supir` varchar(255) DEFAULT NULL,
  `p_jumlah` int(11) NOT NULL,
  `p_harga` int(11) NOT NULL,
  `p_subtotal` int(11) NOT NULL,
  `p_total` int(11) DEFAULT NULL,
  `p_tgl` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `piutang`
--

CREATE TABLE `piutang` (
  `piutang_id` int(11) NOT NULL,
  `piutang_nama` varchar(255) NOT NULL,
  `piutang_tanggal` date NOT NULL,
  `piutang_nominal` int(11) NOT NULL,
  `piutang_keterangan` text NOT NULL,
  `piutang_status` enum('Lunas','Belum') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `piutang`
--

INSERT INTO `piutang` (`piutang_id`, `piutang_nama`, `piutang_tanggal`, `piutang_nominal`, `piutang_keterangan`, `piutang_status`) VALUES
(6, 'Alus', '2024-05-03', 500000, '-\r\n', 'Lunas'),
(7, 'aaa', '2025-05-07', 100000, '-\r\n', 'Lunas'),
(8, 'anton', '2025-02-01', 500000, 'memenuhi kebutuhan rumah', 'Belum');

-- --------------------------------------------------------

--
-- Table structure for table `ppsupir`
--

CREATE TABLE `ppsupir` (
  `ppsupir_id` int(11) NOT NULL,
  `ppsupir_tanggal` date NOT NULL,
  `ppsupir_keterangan` text NOT NULL,
  `ppsupir_jenis` enum('Pengeluaran','Pendapatan') NOT NULL,
  `ppsupir_nominal` int(11) NOT NULL,
  `ppsupir_gaji` int(11) DEFAULT NULL,
  `ppsupir_foto` varchar(255) NOT NULL,
  `ppsupir_supir` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ppsupir`
--

INSERT INTO `ppsupir` (`ppsupir_id`, `ppsupir_tanggal`, `ppsupir_keterangan`, `ppsupir_jenis`, `ppsupir_nominal`, `ppsupir_gaji`, `ppsupir_foto`, `ppsupir_supir`) VALUES
(103, '2025-05-04', '-', 'Pendapatan', 1289250, 429750, '', 3),
(104, '2025-05-06', '-', 'Pendapatan', 763125, 254375, '', 6),
(105, '2025-05-08', '-', 'Pendapatan', 736500, 245500, '', 5),
(106, '2025-05-12', '-\r\n', 'Pendapatan', 405000, 135000, '', 2),
(108, '2025-05-16', '-', 'Pendapatan', 352500, 117500, '', 7),
(109, '2025-05-18', '-', 'Pendapatan', 738750, 246250, '', 6),
(110, '2025-05-20', '-', 'Pendapatan', 752250, 250750, '', 6),
(111, '2025-06-09', '-', 'Pendapatan', 1010250, 336750, '', 6),
(112, '2025-06-10', '-', 'Pendapatan', 1161750, 387250, '', 6),
(113, '2025-05-10', '-', 'Pendapatan', 631500, 210500, '', 5),
(114, '2025-07-01', '-', 'Pendapatan', 658500, 219500, '', 5);

-- --------------------------------------------------------

--
-- Table structure for table `supir`
--

CREATE TABLE `supir` (
  `supir_id` int(11) NOT NULL,
  `supir_nomor` varchar(255) NOT NULL,
  `supir_nama` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supir`
--

INSERT INTO `supir` (`supir_id`, `supir_nomor`, `supir_nama`) VALUES
(2, '02', 'Aluss'),
(3, '03', 'Julak'),
(4, '04', 'Robet'),
(5, '05', 'Ardi'),
(6, '06', 'Roni'),
(7, '07', 'Akbar');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `user_nama` varchar(100) NOT NULL,
  `user_username` varchar(100) NOT NULL,
  `user_password` varchar(100) NOT NULL,
  `user_pass` varchar(100) NOT NULL,
  `user_nomor` varchar(100) NOT NULL,
  `user_foto` varchar(100) DEFAULT NULL,
  `user_token` text NOT NULL,
  `user_level` varchar(20) NOT NULL,
  `user_waktu` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_nama`, `user_username`, `user_password`, `user_pass`, `user_nomor`, `user_foto`, `user_token`, `user_level`, `user_waktu`) VALUES
(2, 'Direktur', 'direktur', '$2y$10$x4tuM1MDbvJ9GPqOoXnhfumCbyCeF8qE9yZf248ONuGNzwEB5iCWC', 'direktur', '08525252525', '1215276191_NBLSTORELOGO.jpg', '', 'direktur', ''),
(13, 'Eka Retno', 'admin', '$2y$10$j2JRKbIhYwAcfCtGuWUL9exmmRdxKgdF6A.dcqK9fRYuaHcGxXvDO', 'admin', '085751834326', NULL, '241042', 'administrator', '1751796169');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bank`
--
ALTER TABLE `bank`
  ADD PRIMARY KEY (`bank_id`);

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`barang_id`),
  ADD KEY `barang_jenis_id` (`barang_jenis_id`);

--
-- Indexes for table `dana`
--
ALTER TABLE `dana`
  ADD PRIMARY KEY (`dana_id`),
  ADD UNIQUE KEY `dana_ref_2` (`dana_ref`),
  ADD KEY `dana_bank` (`dana_bank`),
  ADD KEY `dana_ref` (`dana_ref`);

--
-- Indexes for table `histori`
--
ALTER TABLE `histori`
  ADD PRIMARY KEY (`histori_id`),
  ADD KEY `histori_bank` (`histori_bank`),
  ADD KEY `histori_ref` (`histori_ref`);

--
-- Indexes for table `jenis`
--
ALTER TABLE `jenis`
  ADD PRIMARY KEY (`jenis_id`);

--
-- Indexes for table `nota`
--
ALTER TABLE `nota`
  ADD PRIMARY KEY (`n_id`),
  ADD KEY `n_barang` (`n_barang`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`p_id`),
  ADD KEY `p_barang` (`p_barang`);

--
-- Indexes for table `piutang`
--
ALTER TABLE `piutang`
  ADD PRIMARY KEY (`piutang_id`);

--
-- Indexes for table `ppsupir`
--
ALTER TABLE `ppsupir`
  ADD PRIMARY KEY (`ppsupir_id`),
  ADD KEY `ppsupir_supir` (`ppsupir_supir`);

--
-- Indexes for table `supir`
--
ALTER TABLE `supir`
  ADD PRIMARY KEY (`supir_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bank`
--
ALTER TABLE `bank`
  MODIFY `bank_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `dana`
--
ALTER TABLE `dana`
  MODIFY `dana_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `histori`
--
ALTER TABLE `histori`
  MODIFY `histori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `jenis`
--
ALTER TABLE `jenis`
  MODIFY `jenis_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `nota`
--
ALTER TABLE `nota`
  MODIFY `n_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=538;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=231;

--
-- AUTO_INCREMENT for table `piutang`
--
ALTER TABLE `piutang`
  MODIFY `piutang_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ppsupir`
--
ALTER TABLE `ppsupir`
  MODIFY `ppsupir_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `supir`
--
ALTER TABLE `supir`
  MODIFY `supir_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`barang_jenis_id`) REFERENCES `jenis` (`jenis_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dana`
--
ALTER TABLE `dana`
  ADD CONSTRAINT `dana_ibfk_1` FOREIGN KEY (`dana_bank`) REFERENCES `bank` (`bank_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ppsupir`
--
ALTER TABLE `ppsupir`
  ADD CONSTRAINT `ppsupir_ibfk_1` FOREIGN KEY (`ppsupir_supir`) REFERENCES `supir` (`supir_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

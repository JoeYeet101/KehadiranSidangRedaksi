-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2024 at 03:28 PM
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
-- Database: `kehadiransidangredaksi`
--

-- --------------------------------------------------------

--
-- Table structure for table `ahli`
--

CREATE TABLE `ahli` (
  `no_kp` int(12) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `bidang` varchar(9) NOT NULL,
  `e-mail` varchar(320) NOT NULL,
  `id_kelas` varchar(2) NOT NULL,
  `tingkatan` int(1) NOT NULL,
  `nama_kelas` varchar(9) NOT NULL,
  `tahap` varchar(5) NOT NULL,
  `kata laluan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kehadiran`
--

CREATE TABLE `kehadiran` (
  `id_tugas` int(5) NOT NULL,
  `no_kp` int(12) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `bidang` varchar(9) NOT NULL,
  `nama_tugas` varchar(100) NOT NULL,
  `tarikh_bertugas` date NOT NULL,
  `masa_bertugas` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` varchar(2) NOT NULL,
  `tingkatan` int(1) NOT NULL,
  `nama_kelas` varchar(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `tingkatan`, `nama_kelas`) VALUES
('1A', 1, 'Angsi'),
('1B', 1, 'Brincang'),
('1C', 1, 'Chamah'),
('1G', 1, 'Gayung'),
('1J', 1, 'Jerai'),
('1K', 1, 'Kinabalu'),
('1L', 1, 'Ledang'),
('1M', 1, 'Murud'),
('1N', 1, 'Nuang'),
('1S', 1, 'Santubong'),
('1T', 1, 'Tahan'),
('2A', 2, 'Angsi'),
('2B', 2, 'Brincang'),
('2C', 2, 'Chamah'),
('2G', 2, 'Gayung'),
('2J', 2, 'Jerai'),
('2K', 2, 'Kinabalu'),
('2L', 2, 'Ledang'),
('2M', 2, 'Murud'),
('2N', 2, 'Nuang'),
('2S', 2, 'Santubong'),
('2T', 2, 'Tahan'),
('3A', 3, 'Angsi'),
('3B', 3, 'Brincang'),
('3C', 3, 'Chamah'),
('3G', 3, 'Gayung'),
('3J', 3, 'Jerai'),
('3K', 3, 'Kinabalu'),
('3L', 3, 'Ledang'),
('3M', 3, 'Murud'),
('3N', 3, 'Nuang'),
('3S', 3, 'Santubong'),
('3T', 3, 'Tahan'),
('4A', 4, 'Angsi'),
('4B', 4, 'Brincang'),
('4C', 4, 'Chamah'),
('4G', 4, 'Gayung'),
('4J', 4, 'Jerai'),
('4K', 4, 'Kinabalu'),
('4L', 4, 'Ledang'),
('4M', 4, 'Murud'),
('4N', 4, 'Nuang'),
('4S', 4, 'Santubong'),
('4T', 4, 'Tahan'),
('5A', 5, 'Angsi'),
('5B', 5, 'Brincang'),
('5C', 5, 'Chamah'),
('5G', 5, 'Gayung'),
('5J', 5, 'Jerai'),
('5K', 5, 'Kinabalu'),
('5L', 5, 'Ledang'),
('5M', 5, 'Murud'),
('5N', 5, 'Nuang'),
('5S', 5, 'Santubong'),
('5T', 5, 'Tahan');

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id_tugas` int(5) NOT NULL,
  `nama_tugas` varchar(100) NOT NULL,
  `tarikh_bertugas` date NOT NULL,
  `masa_bertugas` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ahli`
--
ALTER TABLE `ahli`
  ADD PRIMARY KEY (`no_kp`),
  ADD KEY `id_kelas` (`id_kelas`);

--
-- Indexes for table `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD PRIMARY KEY (`id_tugas`,`no_kp`),
  ADD KEY `no_kp` (`no_kp`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id_tugas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kehadiran`
--
ALTER TABLE `kehadiran`
  MODIFY `id_tugas` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id_tugas` int(5) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ahli`
--
ALTER TABLE `ahli`
  ADD CONSTRAINT `ahli_ibfk_1` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`);

--
-- Constraints for table `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD CONSTRAINT `kehadiran_ibfk_1` FOREIGN KEY (`no_kp`) REFERENCES `ahli` (`no_kp`),
  ADD CONSTRAINT `kehadiran_ibfk_2` FOREIGN KEY (`id_tugas`) REFERENCES `tugas` (`id_tugas`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 05:54 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_capaian_akademik_kelompok3`
--

-- --------------------------------------------------------

--
-- Table structure for table `capaian_prestasi`
--

CREATE TABLE `capaian_prestasi` (
  `id` int(11) NOT NULL,
  `npm` varchar(15) NOT NULL,
  `nama_prestasi` varchar(150) NOT NULL,
  `tingkat_juara` varchar(100) NOT NULL,
  `tahun` year(4) NOT NULL,
  `file_sertifikat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `capaian_prestasi`
--

INSERT INTO `capaian_prestasi` (`id`, `npm`, `nama_prestasi`, `tingkat_juara`, `tahun`, `file_sertifikat`) VALUES
(1, '11523041', 'Kompetisi Badminton Mahasiswa', 'Juara 1', '2026', 'sertif_badminton_olivia.pdf'),
(2, '11523041', 'Lomba Inovasi Digital', 'Juara 2', '2025', 'sertif_inovasi_olivia.pdf'),
(3, '11523008', 'Olimpiade Sistem Informasi', 'Juara 3', '2026', 'sertif_olimpiade_marlinawati.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `npm` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `prodi` varchar(60) NOT NULL,
  `kelas` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`npm`, `nama`, `prodi`, `kelas`) VALUES
('11523008', 'Marlinawati', 'Sistem Informasi', 'SI-A'),
('11523041', 'Olivia Aldisa', 'Sistem Informasi', 'SI-A'),
('11523062', 'Nabila Fadillah', 'Sistem Informasi', 'SI-A');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `capaian_prestasi`
--
ALTER TABLE `capaian_prestasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `npm` (`npm`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`npm`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `capaian_prestasi`
--
ALTER TABLE `capaian_prestasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `capaian_prestasi`
--
ALTER TABLE `capaian_prestasi`
  ADD CONSTRAINT `capaian_prestasi_ibfk_1` FOREIGN KEY (`npm`) REFERENCES `mahasiswa` (`npm`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

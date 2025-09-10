-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Sep 10, 2025 at 08:45 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_studiomusik`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun_admin`
--

CREATE TABLE `akun_admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `akun_admin`
--

INSERT INTO `akun_admin` (`id`, `username`, `password`, `created_at`, `updated_at`) VALUES
(6, 'almaasd101', '$2y$10$PisDPPITK/rr/KNIyPA1wuLbBcAyh.4ffL/loQ1iZ/OCeSKWxpkea', '2025-06-13 22:06:53', '2025-06-13 22:06:53'),
(7, 'daffaalmaas', '$2y$10$QH739LNXNloXGHTrgZTvSe5p/MRQtCAQ2U7XMSaYyxTsSamLHWp3G', '2025-07-29 22:29:45', '2025-07-29 22:29:45');

-- --------------------------------------------------------

--
-- Table structure for table `penyewaan`
--

CREATE TABLE `penyewaan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `studio_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `status` enum('request','approved') NOT NULL DEFAULT 'request'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penyewaan`
--

INSERT INTO `penyewaan` (`id`, `nama`, `no_telp`, `studio_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `status`) VALUES
(18, 'Daffa', '085694737918', 13, '2025-06-14', '14:00:00', '16:00:00', 'approved'),
(19, 'Almaas', '1223122', 14, '2025-06-14', '13:00:00', '18:00:00', 'request'),
(20, 'Syakbana', '0856931231212', 15, '2025-06-12', '12:00:00', '15:00:00', 'approved'),
(21, 'Daffa Syakbana', '082444555', 12, '2025-06-14', '19:00:00', '22:00:00', 'approved'),
(22, 'Daffa Almaas', '0841312', 13, '2025-06-12', '16:00:00', '20:00:00', 'approved'),
(23, 'Almaas Syakbana', '085694737918', 12, '2025-06-14', '17:00:00', '19:00:00', 'approved'),
(25, 'Daffa Almaas Syakbana', '0381293412', 13, '2025-06-15', '12:00:00', '17:00:00', 'approved'),
(26, 'Sapphire', '085694737918', 12, '2025-08-01', '13:00:00', '15:00:00', 'request');

-- --------------------------------------------------------

--
-- Table structure for table `studio`
--

CREATE TABLE `studio` (
  `id` int(11) NOT NULL,
  `nama_studio` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `gambar1` varchar(255) DEFAULT NULL,
  `gambar2` varchar(255) DEFAULT NULL,
  `gambar3` varchar(255) DEFAULT NULL,
  `spesifikasi` text NOT NULL,
  `status` enum('aktif','tidak_aktif') NOT NULL,
  `status_terhapus` enum('yes','no') NOT NULL DEFAULT 'no'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `studio`
--

INSERT INTO `studio` (`id`, `nama_studio`, `harga`, `gambar1`, `gambar2`, `gambar3`, `spesifikasi`, `status`, `status_terhapus`) VALUES
(12, 'Studio Bold', 1458000, 'uploads/studio/1749877844_21b4220d0ba2cfc59abc.jpg', 'uploads/studio/1749877844_4fd7f05ecce321eb55cd.jpg', 'uploads/studio/1749877844_c23a32cad8b59e413ff3.jpg', 'Ukuran Ruangan : 7x7 M \r\nAlat :\r\nYamaha Tour Custom drum kit\r\nMarshall JCM 900\r\nRoland JC 120\r\nFender Twin Reverb\r\nFender Deville\r\nPeavey Mark III Bass Amp\r\nPA System: Mackie 8 channel digital mixer (graphic EQ, onboard effects, gain control, phantom powered)\r\nShure SM58 Microphones\r\nRoland VR-730 Keyboard', 'aktif', 'no'),
(13, 'Studio Crunch', 130000, 'uploads/studio/1749877879_9903c3d3a8ecf6794130.jpg', 'uploads/studio/1749877879_6b80d08c264b71642c95.jpg', 'uploads/studio/1749877879_39a324fe5431c46d8057.jpg', 'Ukuran Ruangan : 7x7 M \r\nAlat :\r\nYamaha Tour Custom drum kit\r\nMarshall JCM 900\r\nRoland JC 120\r\nFender Twin Reverb\r\nFender Deville\r\nPeavey Mark III Bass Amp\r\nPA System: Mackie 8 channel digital mixer (graphic EQ, onboard effects, gain control, phantom powered)\r\nShure SM58 Microphones\r\nRoland VR-730 Keyboard', 'aktif', 'no'),
(14, 'studio testing', 1212121, 'uploads/studio/1749881559_5f013f6e51566228be84.jpg', 'uploads/studio/1749881559_146b0bee291e6cd75c82.jpg', 'uploads/studio/1749881559_2f5aecac13224bce3603.jpg', 'asdasdasascz', 'aktif', 'yes'),
(15, 'studio testing2', 140222, 'uploads/studio/1749882610_d92185235b47ef65fa6e.jpg', 'uploads/studio/1749882610_00c4b619cec803ab4558.jpg', 'uploads/studio/1749882610_133e94c58a6af61a5b0e.jpg', 'xzczcxczxcas', 'aktif', 'yes'),
(16, 'testingstudio3', 1458000, 'uploads/studio/1749889631_43c9c770de7f0206fcd6.jpg', 'uploads/studio/1749889631_c99d5f2332ff5798887a.jpg', 'uploads/studio/1749889631_4c9beaa3143b0c339906.jpeg', 'test test test', 'aktif', 'yes');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun_admin`
--
ALTER TABLE `akun_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `studio_id` (`studio_id`);

--
-- Indexes for table `studio`
--
ALTER TABLE `studio`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akun_admin`
--
ALTER TABLE `akun_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `penyewaan`
--
ALTER TABLE `penyewaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `studio`
--
ALTER TABLE `studio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD CONSTRAINT `penyewaan_ibfk_1` FOREIGN KEY (`studio_id`) REFERENCES `studio` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

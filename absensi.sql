-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2024 at 06:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensi`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_berita`
--

CREATE TABLE `tb_berita` (
  `id_berita` int(11) NOT NULL,
  `isi_berita` text NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_berita`
--

INSERT INTO `tb_berita` (`id_berita`, `isi_berita`, `status`) VALUES
(1, 'Nulla neque urna, lobortis eu maximus ac, malesuada nec libero. Ut quis fringilla turpis. Maecenas ullamcorper erat eu imperdiet interdum. Lorem ipsum dolor sit amet, consectetur adipiscing elit. In elementum quam ultrices justo lobortis, sed imperdiet felis consequat. Nunc maximus ligula sem, vel porta enim tempus in. Nulla condimentum rhoncus tempor. Aenean risus ipsum, ullamcorper eget finibus aliquet, commodo et justo. Nulla elementum ex ligula, non fringilla ipsum tempor eu. Vestibulum consectetur pulvinar augue id blandit.', '1'),
(2, '12312\r\n123123\r\n123123', '1'),
(4, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis sollicitudin viverra leo, eu auctor ligula luctus et. Nunc et nisi ac nisl vestibulum fringilla. Nam placerat mattis neque ac sagittis. Aliquam maximus ultrices aliquam. Vestibulum elementum neque eget nibh vestibulum interdum. Sed vel dui enim. Sed sit amet eros a ligula scelerisque iaculis quis id erat.', '1');

-- --------------------------------------------------------

--
-- Table structure for table `tb_hadir`
--

CREATE TABLE `tb_hadir` (
  `id_hadir` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_keluar` time NOT NULL,
  `tgl_masuk` date NOT NULL,
  `status` enum('Hadir','Sakit','Izin','Dispen') NOT NULL,
  `status_data` enum('on','off') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_hadir`
--

INSERT INTO `tb_hadir` (`id_hadir`, `id_siswa`, `jam_masuk`, `jam_keluar`, `tgl_masuk`, `status`, `status_data`) VALUES
(125, 67, '11:03:56', '00:00:00', '2024-08-26', 'Dispen', 'off');

-- --------------------------------------------------------

--
-- Table structure for table `tb_hari`
--

CREATE TABLE `tb_hari` (
  `id_hari` int(11) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_hari`
--

INSERT INTO `tb_hari` (`id_hari`, `tgl`) VALUES
(58, '2024-08-26');

-- --------------------------------------------------------

--
-- Table structure for table `tb_jurusan`
--

CREATE TABLE `tb_jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `nama_jurusan` varchar(100) NOT NULL,
  `inisial` varchar(10) NOT NULL,
  `kaprog` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_jurusan`
--

INSERT INTO `tb_jurusan` (`id_jurusan`, `nama_jurusan`, `inisial`, `kaprog`) VALUES
(1, 'Rekayasa Perangkat Lunak', 'RPL', 'Bagus Abdul Karim'),
(2, 'Teknik Bisnis Sepeda Motor', 'TBSM', 'D'),
(3, 'Teknik Kendaraan Ringan Otomotif', 'TKRO', 'C'),
(4, 'Teknik Audio Video', 'TAV', 'B'),
(5, 'Desain Pemodelan dan Informasi Bangunan', 'DPIB', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kelas`
--

CREATE TABLE `tb_kelas` (
  `id_kelas` int(11) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `tingkatan` enum('X','XI','XII') NOT NULL,
  `nama_kelas` varchar(15) NOT NULL,
  `wali_kelas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kelas`
--

INSERT INTO `tb_kelas` (`id_kelas`, `id_jurusan`, `tingkatan`, `nama_kelas`, `wali_kelas`) VALUES
(1, 1, 'X', '1', 'AD'),
(2, 1, 'X', '2', 'AE'),
(3, 1, 'X', '3', 'AF'),
(4, 1, 'XI', '1', 'AG'),
(5, 1, 'XI', '2', 'AH'),
(6, 1, 'XI', '3', 'AI'),
(7, 1, 'XII', '1', 'I'),
(8, 1, 'XII', '2', 'J'),
(9, 1, 'XII', '3', 'K'),
(10, 2, 'X', '1', 'M'),
(11, 2, 'X', '2', 'N'),
(12, 2, 'X', '3', 'O'),
(13, 2, 'XI', '1', 'P'),
(14, 2, 'XI', '2', 'Q'),
(15, 2, 'XI', '3', 'R'),
(16, 2, 'XII', '1', 'Asep Gehu'),
(17, 2, 'XII', '2', 'S'),
(18, 2, 'XII', '3', 'AJ'),
(19, 3, 'X', '1', 'Bambang Martabak'),
(20, 3, 'X', '2', 'AK'),
(21, 3, 'X', '3', 'AL'),
(22, 3, 'XI', '1', 'AM'),
(23, 3, 'XI', '2', 'AN'),
(24, 3, 'XI', '3', 'AO'),
(25, 3, 'XII', '1', 'Budi Lontong'),
(26, 3, 'XII', '2', 'T'),
(27, 3, 'XII', '3', 'U'),
(30, 4, 'X', '1', 'V'),
(31, 4, 'X', '2', 'W'),
(32, 4, 'X', '3', 'X'),
(33, 4, 'XI', '1', 'Y'),
(34, 4, 'XI', '2', 'Z'),
(35, 4, 'XI', '3', 'AA'),
(36, 4, 'XII', '1', 'AB'),
(37, 4, 'XII', '2', 'AC'),
(38, 4, 'XII', '3', 'I'),
(39, 5, 'X', '1', 'H'),
(40, 5, 'X', '2', 'G'),
(41, 5, 'XI', '1', 'F'),
(42, 5, 'XI', '2', 'E'),
(43, 5, 'XII', '1', 'D'),
(44, 5, 'XII', '2', 'C'),
(49, 5, 'XII', '5', 'ghkftdfg123');

-- --------------------------------------------------------

--
-- Table structure for table `tb_sekolah`
--

CREATE TABLE `tb_sekolah` (
  `id_sekolah` int(11) NOT NULL,
  `nama_sekolah` varchar(100) NOT NULL,
  `foto_sekolah` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_sekolah`
--

INSERT INTO `tb_sekolah` (`id_sekolah`, `nama_sekolah`, `foto_sekolah`) VALUES
(2, 'SMK NEGERI SEKIAN', '992310688_Sekolah1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_siswa`
--

CREATE TABLE `tb_siswa` (
  `id_siswa` int(11) NOT NULL,
  `pin` varchar(10) NOT NULL,
  `nis` char(15) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_siswa`
--

INSERT INTO `tb_siswa` (`id_siswa`, `pin`, `nis`, `nama_siswa`, `id_jurusan`, `id_kelas`, `foto`) VALUES
(67, '12345678', '123456789', 'ASasAS', 4, 33, 'user.png'),
(68, '1241241', '213562343', 'Jajang', 1, 1, 'user.png');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `email` text NOT NULL,
  `username` char(20) NOT NULL,
  `password` text NOT NULL,
  `passconf` text NOT NULL,
  `nama_user` varchar(100) NOT NULL,
  `level` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `email`, `username`, `password`, `passconf`, `nama_user`, `level`) VALUES
(4, 'Asep@gmail.com', '123', '202cb962ac59075b964b07152d234b70', '123', 'Asep', '1'),
(6, 'WW@gmail.com', 'admin', 'caf1a3dfb505ffed0d024130f58c5cfa', '321', 'Walter H. White', '0');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_berita`
--
ALTER TABLE `tb_berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `tb_hadir`
--
ALTER TABLE `tb_hadir`
  ADD PRIMARY KEY (`id_hadir`),
  ADD KEY `kehadiran dengan siswa` (`id_siswa`);

--
-- Indexes for table `tb_hari`
--
ALTER TABLE `tb_hari`
  ADD PRIMARY KEY (`id_hari`);

--
-- Indexes for table `tb_jurusan`
--
ALTER TABLE `tb_jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indexes for table `tb_kelas`
--
ALTER TABLE `tb_kelas`
  ADD PRIMARY KEY (`id_kelas`),
  ADD KEY `kelas dengan jurusan` (`id_jurusan`);

--
-- Indexes for table `tb_sekolah`
--
ALTER TABLE `tb_sekolah`
  ADD PRIMARY KEY (`id_sekolah`);

--
-- Indexes for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD KEY `siswa dengan jurusan` (`id_jurusan`),
  ADD KEY `siswa dengan kelas` (`id_kelas`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_berita`
--
ALTER TABLE `tb_berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_hadir`
--
ALTER TABLE `tb_hadir`
  MODIFY `id_hadir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=126;

--
-- AUTO_INCREMENT for table `tb_hari`
--
ALTER TABLE `tb_hari`
  MODIFY `id_hari` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `tb_jurusan`
--
ALTER TABLE `tb_jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_kelas`
--
ALTER TABLE `tb_kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `tb_sekolah`
--
ALTER TABLE `tb_sekolah`
  MODIFY `id_sekolah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_hadir`
--
ALTER TABLE `tb_hadir`
  ADD CONSTRAINT `kehadiran dengan siswa` FOREIGN KEY (`id_siswa`) REFERENCES `tb_siswa` (`id_siswa`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_kelas`
--
ALTER TABLE `tb_kelas`
  ADD CONSTRAINT `kelas dengan jurusan` FOREIGN KEY (`id_jurusan`) REFERENCES `tb_jurusan` (`id_jurusan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  ADD CONSTRAINT `siswa dengan jurusan` FOREIGN KEY (`id_jurusan`) REFERENCES `tb_jurusan` (`id_jurusan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `siswa dengan kelas` FOREIGN KEY (`id_kelas`) REFERENCES `tb_kelas` (`id_kelas`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

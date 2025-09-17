-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2024 at 07:34 AM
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
-- Database: `perpus`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `logo` text NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `nama`, `logo`, `deskripsi`) VALUES
(1, 'PUSTAKA 7', 'smkn7.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi eget tortor ante. Integer vitae nulla sed ante euismod ullamcorper. Quisque lacinia orci lorem. Fusce consequat neque at massa ullamcorper efficitur. Pellentesque vel nibh nisl. Sed tristique nec sem at ullamcorper. Curabitur at dolor tortor. Proin tempor bibendum commodo. Nam volutpat pellentesque dolor, ac iaculis massa tincidunt vitae. Donec consequat ante nec lorem mattis, a faucibus lorem elementum. Fusce consequat feugiat risus. Duis laoreet sapien sit amet augue vestibulum dapibus. Maecenas hendrerit auctor turpis.');

-- --------------------------------------------------------

--
-- Table structure for table `alamat`
--

CREATE TABLE `alamat` (
  `id` int(11) NOT NULL,
  `alamat` text NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alamat`
--

INSERT INTO `alamat` (`id`, `alamat`, `link`) VALUES
(1, 'JL. Laswi Raya No.171, Manggahang, Kec. Baleendah, Kabupaten Bandung, Jawa Barat 40375 Gedung C, Lantai 2', 'https://www.bing.com/maps?osid=669777f5-aa5e-4044-b6eb-d97088bcf927&cp=-7.015478~107.656531&lvl=16&pi=0&v=2&sV=2&form=S00027');

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id_biodata` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `tlp` int(15) DEFAULT NULL,
  `kelamin` enum('l','p') DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id_biodata`, `id_user`, `tgl_lahir`, `tlp`, `kelamin`, `alamat`) VALUES
(1, 23, '2023-07-23', 1412412412, 'l', '1323123'),
(3, 24, NULL, NULL, NULL, NULL),
(4, 25, '2023-07-23', 2147483647, 'l', 'JALAN SILIWANGI 40375 MANGGAHANG JAWA BARAT LANTAI 2 GEDUNG C'),
(18, 15, NULL, NULL, NULL, NULL),
(19, 16, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `tahun_terbit` int(4) NOT NULL,
  `sinopsis` text NOT NULL,
  `skor_total` double DEFAULT NULL,
  `stok` int(11) NOT NULL,
  `gambar` text NOT NULL,
  `file` text DEFAULT NULL,
  `tgl_add` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `sinopsis`, `skor_total`, `stok`, `gambar`, `file`, `tgl_add`) VALUES
(63, 'BUKU PANDUAN GURU: Cerdas Cergas Berbahasa dan Ber Berbahasa dan Bersastra Indonesia', 'Heny Marwati', 'Pusat Perbukuan Kemdikbud', 2021, 'Buku teks ini merupakan salah satu sumber belajar utama untuk \r\ndigunakan pada satuan pendidikan. Adapun acuan penyusunan buku adalah \r\nKeputusan Menteri Pendidikan dan Kebudayaan Republik Indonesia Nomor \r\n958/P/2020 tentang Capaian Pembelajaran pada Pendidikan Anak Usia \r\nDini, Pendidikan Dasar, dan Pendidikan Menengah. Sajian buku dirancang \r\ndalam bentuk berbagai aktivitas pembelajaran untuk mencapai kompetensi \r\ndalam Capaian Pembelajaran tersebut. Penggunaan buku teks ini dilakukan \r\nsecara bertahap pada Sekolah Penggerak dan SMK Pusat Keunggulan, \r\nsesuai dengan Keputusan Menteri Pendidikan dan Kebudayaan Nomor \r\n162/M/2021 tentang Program Sekolah Penggerak.', 8, 11, '1157264478_27082024.jpg', 'file_1653727359_26082024.pdf', '2024-08-26 22:01:06'),
(64, 'Dasar-Dasar Desain Komunikasi Visual', 'Maylinda Ambarwati', 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi', 2022, 'Sebagai dokumen hidup, buku ini tentu dapat diperbaiki dan disesuaikan \r\ndengan kebutuhan dan perkembangan keilmuan dan teknologi. Oleh karena itu, \r\nsaran dan masukan dari para guru, peserta didik, orang tua, dan masyarakat \r\nsangat dibutuhkan untuk pengembangan buku ini di masa yang akan datang. \r\nPada kesempatan ini, Pusat Perbukuan menyampaikan terima kasih kepada \r\nsemua pihak yang telah terlibat dalam penyusunan buku ini, mulai dari penulis, \r\npenelaah, editor, ilustrator, desainer, dan kontributor terkait lainnya. Semoga \r\nbuku ini dapat bermanfaat khususnya bagi peserta didik dan guru dalam \r\nmeningkatkan mutu pembelajaran.', 10, 10, '1372223150_27082024.jpg', 'file_1898021713_26082024.pdf', '2024-08-26 22:03:51');

-- --------------------------------------------------------

--
-- Table structure for table `buku_kategori`
--

CREATE TABLE `buku_kategori` (
  `id_buku_kategori` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku_kategori`
--

INSERT INTO `buku_kategori` (`id_buku_kategori`, `id_buku`, `id_kategori`) VALUES
(250, 64, 19),
(251, 64, 15),
(252, 63, 19),
(253, 63, 10),
(254, 63, 15);

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `keterangan` varchar(200) NOT NULL,
  `tanggal` datetime NOT NULL,
  `gambar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `keterangan`, `tanggal`, `gambar`) VALUES
(8, 'Keterangan 123', '2024-08-18 11:18:55', '1990106048_27082024.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `informasi`
--

CREATE TABLE `informasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `isi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `informasi`
--

INSERT INTO `informasi` (`id`, `judul`, `isi`) VALUES
(4, 'asd', '<p>asd</p>'),
(5, 'asdasda', '<p>dasda</p>'),
(6, 'qweq2', '<p>dhfhdgfgs</p>'),
(7, 'asdfasdf', '<p>weqweqw</p>'),
(8, 'ewrwer', '<p>werwer</p>'),
(9, 'ghkfhkf', '<p>5635ty</p>'),
(10, '123123', '<p>djdyjr</p>'),
(11, '123', '<p>123</p>'),
(12, '345', '<p>345</p>'),
(13, '678', '<p>678</p>'),
(14, '901', '<p>901</p>'),
(15, 'qwerty', '<p>qwerty</p>'),
(16, 'zxc', '<p>xc</p>'),
(17, 'asdasd', 'asdasd'),
(18, '123123', 'asdasd'),
(19, 'asdasd', 'asdadss');

-- --------------------------------------------------------

--
-- Table structure for table `jam_pelayanan`
--

CREATE TABLE `jam_pelayanan` (
  `id` int(11) NOT NULL,
  `buka` time NOT NULL,
  `tutup` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jam_pelayanan`
--

INSERT INTO `jam_pelayanan` (`id`, `buka`, `tutup`) VALUES
(1, '07:30:00', '15:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Horror'),
(3, 'Aksi'),
(5, 'Romance'),
(6, 'Fantasi'),
(7, 'Science Fiction'),
(8, 'Misteri'),
(9, 'Thriller'),
(10, 'Inspiratif'),
(11, 'Sejarah'),
(12, 'Psikologi'),
(13, 'Petualangan'),
(15, 'Teknologi'),
(16, 'Website'),
(19, 'Edukasi');

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kontak`
--

INSERT INTO `kontak` (`id`, `nama`, `link`) VALUES
(10, 'Telepon', '09183901'),
(11, 'Email', 'lorem@gmail.com'),
(12, 'Whatsapp', 'https://api.whatsapp.com/send?phone=628981234567'),
(13, 'Instagram', 'https://www.instagram.com/'),
(14, 'Youtube', 'https://www.youtube.com/');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` datetime NOT NULL,
  `gambar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `judul`, `isi`, `tanggal`, `gambar`) VALUES
(15, 'berita 12', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec sollicitudin tempus ullamcorper. Cras tellus massa, commodo et elit ut, dictum tristique ante. Etiam dapibus mattis iaculis. Donec pharetra pharetra tortor, sit amet placerat ante ornare nec. Donec a augue ac quam faucibus convallis. Cras hendrerit tortor non pulvinar venenatis. Maecenas in ornare ex. Pellentesque id sollicitudin dui. Etiam lobortis augue non massa auctor, quis tristique tortor lacinia. Nullam massa risus, hendrerit sed ante vel, molestie tempus lectus. In nisi elit, porta a elementum ac, sagittis eu nulla. Morbi et leo interdum, congue metus ac, finibus mauris. Morbi sagittis hendrerit ipsum sit amet tristique. Integer pharetra rutrum iaculis. Donec at ex urna.</p>\r\n<p>Etiam ullamcorper, metus quis imperdiet semper, ipsum nunc ornare ligula, eget ultricies nibh nunc in est. Etiam condimentum accumsan turpis porta pulvinar. Phasellus pretium leo non ante ullamcorper ullamcorper. Aliquam suscipit accumsan neque et lobortis. Etiam laoreet in ex at dictum. Aliquam convallis finibus varius. Vestibulum vitae eros sapien. Nam malesuada nec turpis eu luctus. Mauris iaculis, mauris nec pharetra pretium, leo nunc condimentum augue, a maximus nunc turpis at neque. Vestibulum libero diam, elementum ut nisl et, sollicitudin fringilla tellus. Nam finibus vestibulum libero, sed fermentum nulla convallis mattis. Praesent sodales ex diam. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus arcu enim, finibus non interdum sed, rhoncus ac elit. Morbi sed sodales libero, vestibulum elementum massa. Sed eget lobortis lorem.</p>', '2024-08-17 06:23:00', '196529337_27082024.jpg'),
(16, 'Berita 13', '<p>In vehicula neque vel ligula molestie rhoncus. Etiam nec nibh nec lectus iaculis rhoncus. Maecenas vehicula, sapien eget pharetra consequat, turpis nibh varius purus, nec posuere nisl augue vel enim. Nam eget tincidunt eros. Proin quis diam lacus. Cras facilisis vestibulum justo, in tincidunt velit scelerisque sed. In varius porta feugiat. Ut magna nisi, congue eu tincidunt mattis, bibendum eget arcu.</p>\r\n<p>Cras ante metus, lacinia ut sodales a, accumsan ullamcorper justo. Curabitur in eros sagittis, tincidunt lectus ut, tempus orci. Nulla facilisi. Sed rutrum diam quis ex facilisis, id cursus ex eleifend. Etiam aliquet malesuada hendrerit. Curabitur vel fringilla neque. Aliquam gravida arcu vitae nulla posuere varius. Sed quis risus eu enim porta tempus. Ut sit amet suscipit ex. Mauris ultrices porta sapien, vitae aliquam felis dictum at. Nunc pretium libero sed commodo fringilla.</p>', '2024-08-27 12:31:19', '1680463529_27082024.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `status` enum('dipinjamkan','dikembalikan') NOT NULL,
  `tgl_pinjam` datetime NOT NULL,
  `tgl_kembali` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_buku`, `id_user`, `status`, `tgl_pinjam`, `tgl_kembali`) VALUES
(112, 63, 15, 'dikembalikan', '2024-08-26 22:13:54', '2024-09-05 22:13:54'),
(113, 63, 15, 'dipinjamkan', '2024-08-26 22:14:53', '2024-09-05 22:14:53'),
(114, 64, 15, 'dipinjamkan', '2024-08-26 22:28:33', '2024-09-05 22:28:33'),
(115, 64, 16, 'dikembalikan', '2024-08-27 05:10:53', '2024-09-06 05:10:53');

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan`
--

CREATE TABLE `tanggapan` (
  `id_tanggapan` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `komentar` text DEFAULT NULL,
  `skor` enum('1','2','3','4','5','6','7','8','9','10') NOT NULL,
  `tgl` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggapan`
--

INSERT INTO `tanggapan` (`id_tanggapan`, `id_pengguna`, `id_buku`, `komentar`, `skor`, `tgl`) VALUES
(39, 15, 63, 'Lumayan Bagus', '8', '2024-08-26 22:28:21'),
(40, 15, 64, 'Keren', '10', '2024-08-26 22:28:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nis` char(20) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `password` text NOT NULL,
  `passconf` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `nama_user` varchar(200) NOT NULL,
  `gambar` text NOT NULL,
  `level` enum('0','1','2') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nis`, `username`, `password`, `passconf`, `email`, `nama_user`, `gambar`, `level`) VALUES
(1, '', 'admin', '202cb962ac59075b964b07152d234b70', '123', 'admin@gmail.com', 'Admin 2', 'user.png', '0'),
(15, '123456789', '123', '202cb962ac59075b964b07152d234b70', '123', 'yosua@gmail.com', 'Yosua Adriel Tamba', 'user.png', '1'),
(16, '213562343', 'jajang', '202cb962ac59075b964b07152d234b70', '123', 'jajang@gmail.com', 'Jajang', 'user.png', '1');

-- --------------------------------------------------------

--
-- Table structure for table `youtube`
--

CREATE TABLE `youtube` (
  `id` int(11) NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `youtube`
--

INSERT INTO `youtube` (`id`, `link`) VALUES
(3, 'yuySYEJe6Ik'),
(8, 'Y9i3OIMitRQ'),
(9, 'Bsq5cKkS33I');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alamat`
--
ALTER TABLE `alamat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id_biodata`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `buku_kategori`
--
ALTER TABLE `buku_kategori`
  ADD PRIMARY KEY (`id_buku_kategori`),
  ADD KEY `id_buku` (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `informasi`
--
ALTER TABLE `informasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jam_pelayanan`
--
ALTER TABLE `jam_pelayanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_buku` (`id_buku`),
  ADD KEY `peminjaman_ibfk_2` (`id_user`);

--
-- Indexes for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD PRIMARY KEY (`id_tanggapan`),
  ADD KEY `id_buku` (`id_buku`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `youtube`
--
ALTER TABLE `youtube`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `alamat`
--
ALTER TABLE `alamat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id_biodata` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `buku_kategori`
--
ALTER TABLE `buku_kategori`
  MODIFY `id_buku_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=255;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `jam_pelayanan`
--
ALTER TABLE `jam_pelayanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `tanggapan`
--
ALTER TABLE `tanggapan`
  MODIFY `id_tanggapan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `youtube`
--
ALTER TABLE `youtube`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `biodata`
--
ALTER TABLE `biodata`
  ADD CONSTRAINT `biodata_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `buku_kategori`
--
ALTER TABLE `buku_kategori`
  ADD CONSTRAINT `buku_kategori_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `buku_kategori_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD CONSTRAINT `tanggapan_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tanggapan_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

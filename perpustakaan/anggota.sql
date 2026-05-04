-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Bulan Mei 2026 pada 18.25
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int(11) NOT NULL,
  `kode_anggota` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `pekerjaan` varchar(50) DEFAULT NULL,
  `tanggal_daftar` date NOT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `kode_anggota`, `nama`, `email`, `telepon`, `alamat`, `tanggal_lahir`, `jenis_kelamin`, `pekerjaan`, `tanggal_daftar`, `status`, `created_at`, `updated_at`, `foto`) VALUES
(1, 'AGT-001', 'Budi Santoso', 'budi.santoso@email.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta', '1995-05-15', 'Laki-laki', 'Mahasiswa', '2024-01-10', 'Aktif', '2026-04-27 14:04:44', '2026-04-27 14:04:44', NULL),
(2, 'AGT-002', 'Siti Nurhaliza', 'siti.nur@email.com', '081234567891', 'Jl. Sudirman No. 25, Bandung', '1998-08-20', 'Perempuan', 'Pegawai', '2024-01-15', 'Aktif', '2026-04-27 14:04:44', '2026-04-27 14:04:44', NULL),
(3, 'AGT-003', 'Ahmad Dhani', 'ahmad.dhani@email.com', '081234567892', 'Jl. Gatot Subroto No. 5, Surabaya', '1992-03-10', 'Laki-laki', 'Pegawai', '2024-02-01', 'Aktif', '2026-04-27 14:04:44', '2026-04-27 14:04:44', NULL),
(4, 'AGT-004', 'Dewi Lestari', 'dewi.lestari@email.com', '081234567893', 'Jl. Ahmad Yani No. 30, Yogyakarta', '2000-12-05', 'Perempuan', 'Mahasiswa', '2024-02-10', 'Aktif', '2026-04-27 14:04:44', '2026-04-27 14:04:44', NULL),
(5, 'AGT-005', 'Rizky Febian', 'rizky.feb@email.com', '081234567894', 'Jl. Diponegoro No. 15, Semarang', '1997-07-18', 'Laki-laki', 'Pelajar', '2024-02-15', 'Nonaktif', '2026-04-27 14:04:44', '2026-04-27 14:04:44', NULL),
(6, 'AG006', 'Andi', 'andi@email.com', '081111111112', 'Semarang', '2004-02-01', 'Laki-laki', 'Mahasiswa', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(7, 'AG007', 'Rina', 'rina@email.com', '081111111113', 'Solo', '2003-03-02', 'Perempuan', 'Pelajar', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(8, 'AG008', 'Doni', 'doni@email.com', '081111111114', 'Jogja', '2002-04-03', 'Laki-laki', 'Karyawan', '2026-05-04', 'Nonaktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(9, 'AG009', 'Lina', 'lina@email.com', '081111111115', 'Jakarta', '2001-05-04', 'Perempuan', 'Mahasiswa', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(10, 'AG010', 'Fajar', 'fajar@email.com', '081111111116', 'Bandung', '2000-06-05', 'Laki-laki', 'Karyawan', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(11, 'AG011', 'Sari', 'sari@email.com', '081111111117', 'Surabaya', '2002-07-06', 'Perempuan', 'Pelajar', '2026-05-04', 'Nonaktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(12, 'AG012', 'Rudi', 'rudi@email.com', '081111111118', 'Malang', '2001-08-07', 'Laki-laki', 'Mahasiswa', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(13, 'AG013', 'Nina', 'nina@email.com', '081111111119', 'Bekasi', '2003-09-08', 'Perempuan', 'Pelajar', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(14, 'AG014', 'Agus', 'agus@email.com', '081111111120', 'Depok', '2002-10-09', 'Laki-laki', 'Karyawan', '2026-05-04', 'Nonaktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(15, 'AG015', 'Dewi', 'dewi@email.com', '081111111121', 'Bogor', '2001-11-10', 'Perempuan', 'Mahasiswa', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(16, 'AG016', 'Bayu', 'bayu@email.com', '081111111122', 'Tegal', '2000-12-11', 'Laki-laki', 'Karyawan', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(17, 'AG017', 'Wulan', 'wulan@email.com', '081111111123', 'Kudus', '2002-01-12', 'Perempuan', 'Pelajar', '2026-05-04', 'Nonaktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(18, 'AG018', 'Hendra', 'hendra@email.com', '081111111124', 'Pati', '2001-02-13', 'Laki-laki', 'Mahasiswa', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(19, 'AG019', 'Maya', 'maya@email.com', '081111111125', 'Magelang', '2003-03-14', 'Perempuan', 'Pelajar', '2026-05-04', 'Aktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(20, 'AG020', 'Yusuf', 'yusuf@email.com', '081111111126', 'Purwokerto', '2002-04-15', 'Laki-laki', 'Karyawan', '2026-05-04', 'Nonaktif', '2026-05-04 15:39:28', '2026-05-04 15:39:28', NULL),
(21, '21', 'Jenniee', 'jennie20@gmail.com', '085876457890', 'Jakarta barat', '2008-01-26', 'Perempuan', 'mahasiswa', '2026-05-04', 'Aktif', '2026-05-04 16:14:24', '2026-05-04 16:14:24', '1777911264_WhatsApp Image 2026-05-04 at 23.04.52.jpeg'),
(22, '22', 'Jaemin', 'jaemin25@gmail.com', '081375456289', 'Bogor', '2015-07-30', 'Laki-laki', 'pelajar', '2026-05-04', 'Aktif', '2026-05-04 16:21:10', '2026-05-04 16:21:10', '1777911670_jaemin.jpg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`),
  ADD UNIQUE KEY `kode_anggota` (`kode_anggota`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

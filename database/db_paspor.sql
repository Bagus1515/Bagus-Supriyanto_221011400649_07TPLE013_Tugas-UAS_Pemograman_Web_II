-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Jan 2026 pada 18.50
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
-- Database: `db_paspor`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar`
--

CREATE TABLE `daftar` (
  `id` int(11) NOT NULL,
  `no_daftar` varchar(20) DEFAULT NULL,
  `nama_pemohon` varchar(100) DEFAULT NULL,
  `hari` varchar(20) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `daftar`
--

INSERT INTO `daftar` (`id`, `no_daftar`, `nama_pemohon`, `hari`, `tanggal`, `jam`) VALUES
(1, 'DFT001', 'Bagus Supriyanto', 'Kamis', '2026-01-08', '10:00'),
(2, 'DFT002', 'Bagus Supriyanto', 'Kamis', '2026-01-08', '11:00'),
(3, 'DFT003', 'Asyaka Putra Hidayanto ', 'Kamis', '2026-01-08', '12:00'),
(4, 'DFT004', 'Asyaka Putra Hidayanto ', 'Kamis', '2026-01-08', '13:00'),
(5, 'DFT005', 'Hidayatul Marfuaiyah', 'Kamis', '2026-01-08', '14:00'),
(6, 'DFT006', 'Hidayatul Marfuaiyah', 'Jumat', '2026-01-09', '08:00'),
(7, 'DFT007', 'Bagus Supriyanto', 'Jumat', '2026-01-09', '12:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar_ulang`
--

CREATE TABLE `daftar_ulang` (
  `id` int(11) NOT NULL,
  `no_daftar` varchar(10) NOT NULL,
  `nama_pemohon` varchar(100) NOT NULL,
  `keperluan` varchar(50) NOT NULL,
  `hari` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `ktp` enum('Ada','Tidak') NOT NULL,
  `kk` enum('Ada','Tidak') NOT NULL,
  `ijazah` enum('Ada','Tidak') NOT NULL,
  `keterangan` enum('OK','Tidak') NOT NULL,
  `no_antrian` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `daftar_ulang`
--

INSERT INTO `daftar_ulang` (`id`, `no_daftar`, `nama_pemohon`, `keperluan`, `hari`, `tanggal`, `jam`, `ktp`, `kk`, `ijazah`, `keterangan`, `no_antrian`) VALUES
(1, 'DFT001', 'Bagus Supriyanto', 'Bekerja', 'Kamis', '2026-01-08', '10:00:00', 'Ada', 'Ada', 'Ada', 'OK', 1),
(2, 'DFT002', 'Bagus Supriyanto', 'Wisata', 'Kamis', '2026-01-08', '11:00:00', 'Ada', 'Ada', 'Ada', 'OK', 2),
(3, 'DFT003', 'Asyaka Putra Hidayanto ', 'Wisata', 'Kamis', '2026-01-08', '12:00:00', 'Ada', 'Ada', 'Ada', 'OK', 3),
(5, 'DFT004', 'Asyaka Putra Hidayanto ', 'Bekerja', 'Kamis', '2026-01-08', '13:00:00', 'Ada', 'Ada', 'Ada', 'OK', 5),
(6, 'DFT005', 'Hidayatul Marfuaiyah', 'Wisata', 'Kamis', '2026-01-08', '14:00:00', 'Ada', 'Ada', 'Ada', 'OK', 6),
(7, 'DFT006', 'Hidayatul Marfuaiyah', 'Bekerja', 'Jumat', '2026-01-09', '08:00:00', 'Ada', 'Ada', 'Ada', 'OK', 1),
(8, 'DFT007', 'Bagus Supriyanto', 'Bekerja', 'Jumat', '2026-01-09', '12:00:00', 'Ada', 'Ada', 'Tidak', 'Tidak', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengurusan`
--

CREATE TABLE `pengurusan` (
  `id` int(11) NOT NULL,
  `no_daftar` varchar(20) NOT NULL,
  `nama_pemohon` varchar(100) NOT NULL,
  `berkas` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `keterangan` varchar(10) NOT NULL,
  `pembayaran` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengurusan`
--

INSERT INTO `pengurusan` (`id`, `no_daftar`, `nama_pemohon`, `berkas`, `status`, `keterangan`, `pembayaran`) VALUES
(1, 'DFT001', 'Bagus Supriyanto', 'Lengkap', 'Diterima', 'OK', 355000),
(2, 'DFT002', 'Bagus Supriyanto', 'Lengkap', 'Diterima', 'OK', 355000),
(3, 'DFT005', 'Hidayatul Marfuaiyah', 'Lengkap', 'Diterima', 'OK', 355000),
(4, 'DFT006', 'Hidayatul Marfuaiyah', 'Lengkap', 'Diterima', 'OK', 355000),
(5, 'DFT007', 'Bagus Supriyanto', 'Tidak Lengkap', 'Ditolak', 'Tidak', 0);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `daftar`
--
ALTER TABLE `daftar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_daftar` (`no_daftar`);

--
-- Indeks untuk tabel `daftar_ulang`
--
ALTER TABLE `daftar_ulang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengurusan`
--
ALTER TABLE `pengurusan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `daftar`
--
ALTER TABLE `daftar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `daftar_ulang`
--
ALTER TABLE `daftar_ulang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pengurusan`
--
ALTER TABLE `pengurusan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

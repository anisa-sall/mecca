-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Mar 2025 pada 09.35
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
-- Database: `dbserviceatun2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer`
--

CREATE TABLE `customer` (
  `idcustomer` char(7) NOT NULL,
  `namacustomer` varchar(25) NOT NULL,
  `alamat` varchar(30) DEFAULT NULL,
  `nohp` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customer`
--

INSERT INTO `customer` (`idcustomer`, `namacustomer`, `alamat`, `nohp`) VALUES
('00001', 'Mawar', 'Jl.Merdeka', '081235579013'),
('00002', 'Fiona', 'Jl.Pegangsaan', '085895089000'),
('00003', 'Antariksa', 'Jl.Merpati', '089076089012');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detailtransaksi`
--

CREATE TABLE `detailtransaksi` (
  `idtransaksi` varchar(7) NOT NULL,
  `partsnumber` varchar(10) NOT NULL,
  `namaparts` varchar(30) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detailtransaksi`
--

INSERT INTO `detailtransaksi` (`idtransaksi`, `partsnumber`, `namaparts`, `qty`, `harga`) VALUES
('BT-1001', '001-SVC', 'Servis', 1, 90000),
('BT-1001', '005-KRM', 'Kuras Minyak Rem', 1, 35000),
('BT-1001', '120-MYRM', 'Minyak Rem', 1, 20000),
('BT-1001', '150-OMPX', 'Oli MPX2', 1, 58500),
('BT-1001', '210-CMTC', 'CVT', 1, 50000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kasir`
--

CREATE TABLE `kasir` (
  `idkasir` char(5) NOT NULL,
  `namakasir` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kasir`
--

INSERT INTO `kasir` (`idkasir`, `namakasir`) VALUES
('00002', 'Bintang'),
('00005', 'Angga'),
('00019', 'Syafei');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kendaraan`
--

CREATE TABLE `kendaraan` (
  `nopolisi` varchar(15) NOT NULL,
  `namapemilik` varchar(25) NOT NULL,
  `type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kendaraan`
--

INSERT INTO `kendaraan` (`nopolisi`, `namapemilik`, `type`) VALUES
('B 4093 TOG', 'Mawar', 'Beat'),
('B 4239 KAT', 'Antariksa', 'Vario 150'),
('B 5428 FAM', 'Fiona', 'Scoopy');

-- --------------------------------------------------------

--
-- Struktur dari tabel `part`
--

CREATE TABLE `part` (
  `partsnumber` varchar(10) NOT NULL,
  `namaparts` varchar(30) NOT NULL,
  `hargasatuan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `part`
--

INSERT INTO `part` (`partsnumber`, `namaparts`, `hargasatuan`) VALUES
('001-SVC', 'Servis', 90000),
('005-KRM', 'Kuras Minyak Rem', 35000),
('120-MYRM', 'Minyak Rem', 20000),
('150-OMPX', 'Oli MPX 2', 58500),
('210-CMTC', 'CVT', 50000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `idtransaksi` varchar(7) NOT NULL,
  `idkasir` char(5) NOT NULL,
  `idcustomer` char(7) NOT NULL,
  `nopolisi` varchar(15) NOT NULL,
  `tanggaltransaksi` date NOT NULL,
  `dp` int(11) NOT NULL,
  `total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`idtransaksi`, `idkasir`, `idcustomer`, `nopolisi`, `tanggaltransaksi`, `dp`, `total`) VALUES
('BT-1001', '00019', '00001', 'B 4093 TOG', '2024-06-27', 0, 253500),
('SC-1002', '00005', '00002', 'B 5428 FAM', '2024-06-28', 50000, 350000),
('VR-1003', '00002', '00003', 'B 4239 KAT', '2024-06-29', 100000, 400000);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`idcustomer`);

--
-- Indeks untuk tabel `detailtransaksi`
--
ALTER TABLE `detailtransaksi`
  ADD PRIMARY KEY (`idtransaksi`,`partsnumber`),
  ADD KEY `partsnumber` (`partsnumber`);

--
-- Indeks untuk tabel `kasir`
--
ALTER TABLE `kasir`
  ADD PRIMARY KEY (`idkasir`);

--
-- Indeks untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`nopolisi`);

--
-- Indeks untuk tabel `part`
--
ALTER TABLE `part`
  ADD PRIMARY KEY (`partsnumber`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`idtransaksi`),
  ADD KEY `idkasir` (`idkasir`),
  ADD KEY `idcustomer` (`idcustomer`),
  ADD KEY `nopolisi` (`nopolisi`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detailtransaksi`
--
ALTER TABLE `detailtransaksi`
  ADD CONSTRAINT `detailtransaksi_ibfk_1` FOREIGN KEY (`idtransaksi`) REFERENCES `transaksi` (`idtransaksi`),
  ADD CONSTRAINT `detailtransaksi_ibfk_2` FOREIGN KEY (`partsnumber`) REFERENCES `part` (`partsnumber`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`idkasir`) REFERENCES `kasir` (`idkasir`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`idcustomer`) REFERENCES `customer` (`idcustomer`),
  ADD CONSTRAINT `transaksi_ibfk_3` FOREIGN KEY (`nopolisi`) REFERENCES `kendaraan` (`nopolisi`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

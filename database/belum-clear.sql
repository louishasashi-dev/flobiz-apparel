-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 22, 2026 at 11:40 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bajuu_pos`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggaran_bahan`
--

CREATE TABLE `anggaran_bahan` (
  `id` int UNSIGNED NOT NULL,
  `periode` char(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` bigint UNSIGNED NOT NULL DEFAULT '0',
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diatur_oleh` int UNSIGNED DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `anggaran_pos`
--

CREATE TABLE `anggaran_pos` (
  `periode` char(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pos` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `persen` decimal(5,2) DEFAULT NULL,
  `jumlah` bigint UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggaran_pos`
--

INSERT INTO `anggaran_pos` (`periode`, `pos`, `mode`, `persen`, `jumlah`) VALUES
('2026-12', 'bahan_baku', 'otomatis', NULL, 161645877),
('2026-12', 'gaji', 'manual', NULL, 35000000),
('2026-12', 'insentif', 'otomatis', '30.00', 65541506),
('2026-12', 'marketing', 'otomatis', '30.00', 65541506),
('2026-12', 'produksi', 'otomatis', NULL, 34882437),
('2026-12', 'sales', 'otomatis', '30.00', 65541506),
('2026-12', 'tetap', 'manual', NULL, 0),
('2026-12', 'variabel', 'manual', NULL, 0),
('2027-01', 'bahan_baku', 'otomatis', NULL, 29608136),
('2027-01', 'gaji', 'manual', NULL, 0),
('2027-01', 'insentif', 'otomatis', '5.00', 2321378),
('2027-01', 'marketing', 'otomatis', '10.00', 4642756),
('2027-01', 'produksi', 'otomatis', NULL, 6389300),
('2027-01', 'sales', 'otomatis', '10.00', 4642756),
('2027-01', 'tetap', 'manual', NULL, 0),
('2027-01', 'variabel', 'manual', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `anggaran_utama`
--

CREATE TABLE `anggaran_utama` (
  `periode` char(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `acuan` bigint UNSIGNED NOT NULL DEFAULT '0',
  `rasio_hpp` decimal(5,4) NOT NULL DEFAULT '0.0000',
  `laba_min_persen` decimal(5,2) NOT NULL DEFAULT '10.00',
  `diatur_oleh` int UNSIGNED DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggaran_utama`
--

INSERT INTO `anggaran_utama` (`periode`, `acuan`, `rasio_hpp`, `laba_min_persen`, `diatur_oleh`, `updated_at`) VALUES
('2026-12', 500000000, '0.3931', '10.00', 1, '2026-12-16 08:11:59'),
('2027-01', 91583333, '0.3931', '10.00', 1, '2026-12-13 12:28:16');

-- --------------------------------------------------------

--
-- Table structure for table `aset`
--

CREATE TABLE `aset` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `tanggal_perolehan` date NOT NULL,
  `nilai_perolehan` bigint UNSIGNED NOT NULL,
  `umur_bulan` int UNSIGNED NOT NULL DEFAULT '48',
  `nilai_sisa` bigint UNSIGNED NOT NULL DEFAULT '0',
  `lokasi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aset`
--

INSERT INTO `aset` (`id`, `kode`, `nama`, `kategori`, `tanggal_perolehan`, `nilai_perolehan`, `umur_bulan`, `nilai_sisa`, `lokasi`, `kondisi`, `is_active`) VALUES
(1, 'AST-0001', 'Rak Display Toko', 'peralatan', '2026-02-10', 7500000, 60, 500000, 'Area Display', 'baik', 1),
(2, 'AST-0002', 'Laptop Kasir', 'elektronik', '2026-04-01', 12500000, 36, 1000000, 'Meja Kasir', 'baik', 1),
(3, 'AST-0003', 'Printer Struk Thermal', 'elektronik', '2026-06-15', 1850000, 36, 100000, 'Meja Kasir', 'baik', 1),
(4, 'AST-0004', 'Scanner Barcode', 'elektronik', '2026-07-05', 950000, 36, 50000, 'Meja Kasir', 'baik', 1),
(5, 'AST-0005', 'AC 1.5 PK', 'elektronik', '2026-03-20', 6500000, 60, 400000, 'Ruang Utama', 'baik', 1),
(6, 'AST-0006', 'Mesin Jahit', 'peralatan', '2026-09-10', 4200000, 60, 300000, 'Gudang', 'baik', 1),
(7, 'AS-261216-1948', 'Mitshubishi L300', 'kendaraan', '2026-12-16', 250000000, 48, 198000000, 'Garasi Pabrik Produksi Flobiz', 'baik', 1);

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'meter',
  `stok` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`id`, `nama`, `jenis`, `satuan`, `stok`, `is_active`, `created_at`) VALUES
(1, 'Katun Combed 24s', 'Katun', 'meter', '30251.60', 1, '2026-12-07 01:24:44'),
(2, 'Katun Combed 30s', 'Katun', 'meter', '30500.00', 1, '2026-12-07 01:24:44'),
(3, 'Katun Oxford', 'Katun', 'meter', '30500.00', 1, '2026-12-07 01:24:44'),
(4, 'Katun Linen', 'Linen', 'meter', '31260.00', 1, '2026-12-07 01:24:44'),
(5, 'Flanel', 'Flanel', 'meter', '30510.00', 1, '2026-12-07 01:24:44'),
(6, 'Denim Selvedge 14oz', 'Denim', 'meter', '30505.22', 1, '2026-12-07 01:24:44'),
(7, 'Twill Chino', 'Twill', 'meter', '30500.00', 1, '2026-12-07 01:24:44'),
(8, 'Ripstop', 'Ripstop', 'meter', '30500.00', 1, '2026-12-07 01:24:44'),
(9, 'Fleece Cotton', 'Fleece', 'meter', '29985.00', 1, '2026-12-07 01:24:44'),
(10, 'Baby Terry', 'Terry', 'meter', '30500.00', 1, '2026-12-07 01:24:44'),
(11, 'Wool Blend', 'Wool', 'meter', '30500.00', 1, '2026-12-07 01:27:40'),
(12, 'Katun Combed Reguler', 'Katun', 'meter', '30500.00', 1, '2026-12-07 01:47:23'),
(13, 'Cotton Combed 16s', 'Katun', 'kg', '30500.00', 1, '2026-12-12 15:56:38'),
(14, 'Cotton Combed 20s', 'Katun', 'kg', '30500.00', 1, '2026-12-12 15:56:38'),
(15, 'Cotton Bamboo', 'Katun', 'kg', '30500.00', 1, '2026-12-12 15:56:38'),
(16, 'CVC Pique', 'Pique', 'kg', '30500.00', 1, '2026-12-12 15:56:38'),
(17, 'Dryfit Milano', 'Dryfit', 'kg', '30500.00', 1, '2026-12-12 15:56:38'),
(18, 'Cotton French Terry', 'Terry', 'kg', '30500.00', 1, '2026-12-12 15:56:38'),
(19, 'CVC Fleece', 'Fleece', 'kg', '30500.00', 1, '2026-12-12 15:56:38'),
(20, 'Katun Poplin', 'Katun', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(21, 'Katun Toyobo', 'Katun', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(22, 'Rayon Twill', 'Rayon', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(23, 'Chambray 6oz', 'Denim', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(24, 'Katun Dobby', 'Katun', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(25, 'Japan Drill', 'Twill', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(26, 'High Twist', 'Polyester', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(27, 'Corduroy', 'Corduroy', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(28, 'Stretch Denim 13oz', 'Denim', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(29, 'Denim 8oz', 'Denim', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(30, 'Taslan Milky', 'Taslan', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(31, 'Parasut Despo', 'Parasut', 'meter', '30500.00', 1, '2026-12-12 15:56:38'),
(32, 'Baby Canvas', 'Canvas', 'meter', '30500.00', 1, '2026-12-12 15:56:38');

-- --------------------------------------------------------

--
-- Table structure for table `belanja_bahan`
--

CREATE TABLE `belanja_bahan` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` int UNSIGNED NOT NULL,
  `bahan_baku_id` int UNSIGNED NOT NULL,
  `qty` decimal(12,2) NOT NULL,
  `harga_satuan` int UNSIGNED NOT NULL,
  `total` int UNSIGNED NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dipesan',
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `diterima_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `belanja_bahan`
--

INSERT INTO `belanja_bahan` (`id`, `kode`, `supplier_id`, `bahan_baku_id`, `qty`, `harga_satuan`, `total`, `status`, `catatan`, `dibuat_oleh`, `tanggal`, `diterima_at`, `created_at`) VALUES
(18, 'PB-261213-0254', 4, 4, '250.00', 42000, 10500000, 'diterima', NULL, 1, '2026-12-13', '2026-12-13 11:48:30', '2026-12-13 11:48:21'),
(19, 'PB-261213-7123', 4, 4, '510.00', 42000, 21420000, 'diterima', NULL, 1, '2026-12-13', '2026-12-13 11:50:48', '2026-12-13 11:50:37'),
(20, 'PB-261213-7458', 6, 6, '5.00', 78000, 390000, 'diterima', NULL, 1, '2026-12-13', '2026-12-13 12:26:06', '2026-12-13 12:26:00'),
(21, 'PB-261213-6891', 6, 6, '0.22', 78000, 17160, 'diterima', NULL, 1, '2026-12-13', '2026-12-13 12:30:01', '2026-12-13 12:29:52'),
(22, 'PB-261216-9653', 5, 5, '10.00', 45000, 450000, 'diterima', NULL, 1, '2026-12-16', '2026-12-16 09:22:55', '2026-12-16 09:22:45');

-- --------------------------------------------------------

--
-- Table structure for table `biaya`
--

CREATE TABLE `biaya` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `kategori_id` int UNSIGNED NOT NULL,
  `jumlah` bigint UNSIGNED NOT NULL,
  `rekening_id` int UNSIGNED DEFAULT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `biaya`
--

INSERT INTO `biaya` (`id`, `kode`, `tanggal`, `kategori_id`, `jumlah`, `rekening_id`, `catatan`, `dibuat_oleh`, `created_at`) VALUES
(8, 'BY-261213-6920', '2026-12-13', 5, 100000, 4, 'biaya pengiriman yang ditanggung', 1, '2026-12-13 12:22:17'),
(9, 'BY-261213-9218', '2026-12-13', 5, 100000, 4, NULL, 1, '2026-12-13 12:24:41'),
(10, 'BY-261214-45321B', '2026-12-14', 10, 940543, 5, 'Emma Wilson - sales - 2026-12', 1, '2026-12-14 16:37:17'),
(11, 'BY-261214-2CC216', '2026-12-14', 10, 940543, 5, 'James Carter - sales - 2026-12', 1, '2026-12-14 16:37:17'),
(12, 'BY-261214-31A392', '2026-12-14', 10, 940543, 5, 'Lucas Meyer - sales - 2026-12', 1, '2026-12-14 16:37:17'),
(13, 'BY-261214-571DC8', '2026-12-14', 10, 1339382, 5, 'Fadil Ababil - manager - 2026-12', 1, '2026-12-14 16:37:17'),
(14, 'BY-261214-B9A4DF', '2026-12-14', 10, 2000, 5, 'Herman - kasir - 2026-12', 1, '2026-12-14 16:37:17'),
(15, 'BY-261214-936DE6', '2026-12-14', 10, 4000, 5, 'Tiara - kasir - 2026-12', 1, '2026-12-14 16:37:17'),
(16, 'BY-261214-914466', '2026-12-14', 10, 178500, 5, 'Ajid Sumbawa - gudang - 2026-12', 1, '2026-12-14 16:37:17'),
(18, 'BY-261216-6517', '2026-12-16', 9, 150000, 4, 'bayar air', 1, '2026-12-16 08:27:29'),
(19, 'BY-261216-0829', '2026-12-16', 11, 250000, 4, 'bayar biaya kampanye', 1, '2026-12-16 09:16:09'),
(20, 'BY-261220-3672', '2026-12-20', 5, 15000, 2, 'omgkos sales ke tempat survei papan reklame', 1, '2026-12-20 13:14:16'),
(21, 'BY-261220-8912', '2026-12-20', 12, 15000, 2, 'biaya admin pembayaran pajak usaha', 1, '2026-12-20 13:23:09');

-- --------------------------------------------------------

--
-- Table structure for table `cashier_shifts`
--

CREATE TABLE `cashier_shifts` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `user_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `opening_cash` decimal(14,0) NOT NULL DEFAULT '0',
  `closing_cash` decimal(14,0) DEFAULT NULL,
  `total_sales` decimal(14,0) NOT NULL DEFAULT '0',
  `opened_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `closed_at` datetime DEFAULT NULL,
  `status` enum('open','closed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bi-tag',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `created_at`) VALUES
(1, 'Kemeja', 'kemeja', 'bi-person-workwear', '2026-11-23 11:09:56'),
(2, 'Kaos', 'kaos', 'bi-person', '2026-11-23 11:09:56'),
(3, 'Celana Panjang', 'celana-panjang', 'bi-grid', '2026-11-23 11:09:56'),
(4, 'Celana Pendek', 'celana-pendek', 'bi-layout-text-window', '2026-11-23 11:09:56'),
(5, 'Hoodie', 'hoodie', 'bi-bag', '2026-12-01 04:06:10');

-- --------------------------------------------------------

--
-- Table structure for table `ekspedisi`
--

CREATE TABLE `ekspedisi` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reguler',
  `zona` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'semua',
  `kontak` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ekspedisi`
--

INSERT INTO `ekspedisi` (`id`, `nama`, `jenis`, `zona`, `kontak`, `is_active`, `created_at`) VALUES
(1, 'GoSend', 'instan', 'jabodetabek', '0800-1-500-500', 1, '2026-12-08 19:32:11'),
(2, 'Grab Express', 'instan', 'jabodetabek', '021-50663888', 1, '2026-12-08 19:32:11'),
(3, 'Lalamove', 'instan', 'jabodetabek', '021-50905999', 1, '2026-12-08 19:32:11'),
(4, 'JNE', 'reguler', 'luar', '021-29278888', 1, '2026-12-08 19:32:11'),
(5, 'J&T Express', 'reguler', 'luar', '021-80661888', 1, '2026-12-08 19:32:11'),
(6, 'SiCepat', 'reguler', 'luar', '021-50200050', 1, '2026-12-08 19:32:11'),
(22, 'Pos Indonesia', 'reguler', 'luar', NULL, 1, '2026-12-09 13:22:26'),
(23, 'TIKI', 'reguler', 'luar', NULL, 1, '2026-12-09 13:22:26'),
(24, 'Anteraja', 'reguler', 'luar', NULL, 1, '2026-12-09 13:22:26'),
(25, 'Wahana Prestasi Logistik', 'reguler', 'luar', NULL, 1, '2026-12-09 13:22:26'),
(26, 'Lion Parcel', 'reguler', 'luar', NULL, 1, '2026-12-09 13:22:26'),
(27, 'Ninja Xpress', 'reguler', 'luar', NULL, 1, '2026-12-09 13:22:26'),
(28, 'ID Express', 'reguler', 'luar', NULL, 1, '2026-12-09 13:22:26'),
(29, 'SAP Express', 'reguler', 'luar', NULL, 1, '2026-12-09 13:22:26'),
(30, 'Paxel', 'instan', 'semua', NULL, 1, '2026-12-09 13:22:26'),
(31, 'KirimAja', 'reguler', 'jabodetabek', NULL, 1, '2026-12-09 13:22:26'),
(32, 'JDL Express Indonesia', 'reguler', 'luar', NULL, 1, '2026-12-09 13:22:26'),
(33, 'BES Paket', 'reguler', 'jabodetabek', NULL, 1, '2026-12-09 13:22:26');

-- --------------------------------------------------------

--
-- Table structure for table `hutang_piutang`
--

CREATE TABLE `hutang_piutang` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pihak` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jatuh_tempo` date DEFAULT NULL,
  `jumlah` bigint UNSIGNED NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_batal` tinyint(1) NOT NULL DEFAULT '0',
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hutang_piutang`
--

INSERT INTO `hutang_piutang` (`id`, `kode`, `jenis`, `pihak`, `kontak`, `tanggal`, `jatuh_tempo`, `jumlah`, `keterangan`, `is_batal`, `dibuat_oleh`, `created_at`) VALUES
(5, 'PT-261216-3921', 'piutang', 'jajang', 'jajangganteng@gmail.co.id', '2026-12-16', '2027-01-09', 1000000, NULL, 0, 1, '2026-12-16 08:17:36'),
(6, 'PT-261216-0721', 'piutang', 'PT NUSA KEMBANGAN', 'nusakembangan@gmail.ac.id.com.wkwk', '2026-12-16', '2026-12-16', 2500000, 'pembelian produk custom, seragam tahanan', 0, 1, '2026-12-16 09:07:02'),
(7, 'HT-261216-7968', 'hutang', 'EasyCash', '02145368827', '2026-12-16', NULL, 500000, 'peminjaman untuk isi ulang air galon', 0, 1, '2026-12-16 09:08:45');

-- --------------------------------------------------------

--
-- Table structure for table `insentif_staf`
--

CREATE TABLE `insentif_staf` (
  `id` int UNSIGNED NOT NULL,
  `periode` char(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `peran` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dasar_nilai` bigint NOT NULL DEFAULT '0',
  `tarif` decimal(10,2) NOT NULL DEFAULT '0.00',
  `jumlah` bigint NOT NULL DEFAULT '0',
  `status` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `biaya_id` int DEFAULT NULL,
  `dihitung_oleh` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `insentif_staf`
--

INSERT INTO `insentif_staf` (`id`, `periode`, `user_id`, `peran`, `dasar_nilai`, `tarif`, `jumlah`, `status`, `biaya_id`, `dihitung_oleh`, `created_at`) VALUES
(51, '2026-12', 100005, 'sales', 282163000, '1.00', 940543, 'dibayar', 10, 1, '2026-12-14 16:36:50'),
(52, '2026-12', 100004, 'sales', 282163000, '1.00', 940543, 'dibayar', 11, 1, '2026-12-14 16:36:50'),
(53, '2026-12', 100006, 'sales', 282163000, '1.00', 940543, 'dibayar', 12, 1, '2026-12-14 16:36:50'),
(54, '2026-12', 100008, 'marketing', 0, '0.50', 0, 'final', NULL, 1, '2026-12-14 16:36:50'),
(55, '2026-12', 100007, 'marketing', 0, '0.50', 0, 'final', NULL, 1, '2026-12-14 16:36:50'),
(56, '2026-12', 100009, 'marketing', 0, '0.50', 0, 'final', NULL, 1, '2026-12-14 16:36:50'),
(57, '2026-12', 2, 'manager', 133938250, '1.00', 1339382, 'dibayar', 13, 1, '2026-12-14 16:36:50'),
(58, '2026-12', 3, 'kasir', 2, '1000.00', 2000, 'dibayar', 14, 1, '2026-12-14 16:36:50'),
(59, '2026-12', 9195, 'kasir', 4, '1000.00', 4000, 'dibayar', 15, 1, '2026-12-14 16:36:50'),
(60, '2026-12', 9129, 'gudang', 357, '500.00', 178500, 'dibayar', 16, 1, '2026-12-14 16:36:50');

-- --------------------------------------------------------

--
-- Table structure for table `kampanye`
--

CREATE TABLE `kampanye` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kanal` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `tujuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'awareness',
  `mulai` date NOT NULL,
  `selesai` date NOT NULL,
  `anggaran_usulan` bigint UNSIGNED NOT NULL DEFAULT '0',
  `anggaran` bigint UNSIGNED NOT NULL DEFAULT '0',
  `disetujui_oleh` int UNSIGNED DEFAULT NULL,
  `target_omzet` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rencana',
  `deskripsi` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kampanye`
--

INSERT INTO `kampanye` (`id`, `kode`, `nama`, `kanal`, `tujuan`, `mulai`, `selesai`, `anggaran_usulan`, `anggaran`, `disetujui_oleh`, `target_omzet`, `status`, `deskripsi`, `dibuat_oleh`, `created_at`) VALUES
(6, 'KP-261216-8042', 'Kerja sama branding dengan influencer', 'influencer', 'penjualan', '2026-12-16', '2027-01-15', 3000000, 3000000, 1, 20000000, 'berjalan', NULL, 1, '2026-12-16 09:14:27');

-- --------------------------------------------------------

--
-- Table structure for table `kampanye_biaya`
--

CREATE TABLE `kampanye_biaya` (
  `id` int UNSIGNED NOT NULL,
  `kampanye_id` int UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `kategori` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `uraian` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` bigint UNSIGNED NOT NULL DEFAULT '0',
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kampanye_biaya`
--

INSERT INTO `kampanye_biaya` (`id`, `kampanye_id`, `tanggal`, `kategori`, `uraian`, `jumlah`, `dibuat_oleh`, `created_at`) VALUES
(6, 6, '2026-12-16', 'konten', 'membuat konten, biaya konsumsi', 250000, 1, '2026-12-16 09:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_biaya`
--

CREATE TABLE `kategori_biaya` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tetap',
  `pos` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'umum',
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_biaya`
--

INSERT INTO `kategori_biaya` (`id`, `nama`, `jenis`, `pos`, `is_active`) VALUES
(1, 'Sewa Toko', 'tetap', 'umum', 1),
(2, 'Gaji dan Tunjangan', 'tetap', 'umum', 1),
(3, 'Internet dan Listrik', 'tetap', 'umum', 1),
(4, 'Packaging', 'variabel', 'umum', 1),
(5, 'Transportasi', 'variabel', 'umum', 1),
(6, 'Perbaikan', 'variabel', 'umum', 1),
(7, 'Iklan Digital', 'variabel', 'marketing', 1),
(8, 'Komisi Sales', 'variabel', 'sales', 1),
(9, 'PDAM', 'tetap', 'umum', 1),
(10, 'Insentif Staf', 'variabel', 'umum', 1),
(11, 'Kampanye Penasaran', 'variabel', 'marketing', 1),
(12, 'Admin Bank', 'variabel', 'umum', 1);

-- --------------------------------------------------------

--
-- Table structure for table `konten_sosmed`
--

CREATE TABLE `konten_sosmed` (
  `id` int UNSIGNED NOT NULL,
  `akun_id` int UNSIGNED NOT NULL,
  `kampanye_id` int UNSIGNED DEFAULT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'foto',
  `jadwal` datetime NOT NULL,
  `status` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ide',
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jangkauan` int UNSIGNED DEFAULT NULL,
  `interaksi` int UNSIGNED DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_throttle`
--

CREATE TABLE `login_throttle` (
  `id` int UNSIGNED NOT NULL,
  `identifier` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fail_count` int NOT NULL DEFAULT '0',
  `lock_level` int NOT NULL DEFAULT '0',
  `locked_until` datetime DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_throttle`
--

INSERT INTO `login_throttle` (`id`, `identifier`, `ip`, `fail_count`, `lock_level`, `locked_until`, `updated_at`) VALUES
(11, 'qa_admin', '::1', 1, 0, NULL, '2026-12-15 15:27:55'),
(13, 'daniel fischer', '::1', 1, 0, NULL, '2026-12-15 17:10:29');

-- --------------------------------------------------------

--
-- Table structure for table `media_reklame`
--

CREATE TABLE `media_reklame` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kampanye_id` int UNSIGNED DEFAULT NULL,
  `jenis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `lokasi` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mulai` date NOT NULL,
  `selesai` date NOT NULL,
  `status` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rencana',
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mutasi_rekening`
--

CREATE TABLE `mutasi_rekening` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `rekening_id` int UNSIGNED NOT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` bigint UNSIGNED NOT NULL,
  `sumber` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ref_id` int UNSIGNED DEFAULT NULL,
  `transfer_kode` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mutasi_rekening`
--

INSERT INTO `mutasi_rekening` (`id`, `kode`, `tanggal`, `rekening_id`, `jenis`, `jumlah`, `sumber`, `ref_id`, `transfer_kode`, `keterangan`, `dibuat_oleh`, `created_at`) VALUES
(41, 'MT-261213-0001', '2026-12-13', 4, 'keluar', 10500000, 'belanja', 18, NULL, 'Belanja PB-261213-0254 - Katun Linen', NULL, '2026-12-13 11:48:30'),
(42, 'MT-261213-0002', '2026-12-13', 4, 'keluar', 21420000, 'belanja', 19, NULL, 'Belanja PB-261213-7123 - Katun Linen', NULL, '2026-12-13 11:50:48'),
(43, 'MT-261213-0003', '2026-12-13', 1, 'masuk', 25850000, 'penjualan', 9249, NULL, 'Penjualan INV-261213-MTKEUA (Bayar di kasir)', NULL, '2026-12-13 11:53:37'),
(44, 'MT-261213-0004', '2026-12-13', 1, 'masuk', 15750000, 'penjualan', 9250, NULL, 'Penjualan INV-261213-D6L14Y (Bayar di kasir)', NULL, '2026-12-13 11:56:16'),
(45, 'MT-261213-0005', '2026-12-13', 1, 'masuk', 233100000, 'penjualan', 9251, NULL, 'Penjualan INV-261213-1JCLA0 (Bayar di kasir)', NULL, '2026-12-13 11:58:23'),
(46, 'MT-261213-0006', '2026-12-13', 4, 'keluar', 4000000, 'produksi', 8, NULL, 'Produksi PR-261213-9852', NULL, '2026-12-13 12:04:19'),
(47, 'MT-261213-0007', '2026-12-13', 4, 'keluar', 100000, 'biaya', 8, NULL, 'Transportasi - biaya pengiriman yang ditanggung', 1, '2026-12-13 12:22:17'),
(48, 'MT-261213-0008', '2026-12-13', 4, 'keluar', 100000, 'biaya', 9, NULL, 'Transportasi', 1, '2026-12-13 12:24:41'),
(49, 'MT-261213-0009', '2026-12-13', 4, 'keluar', 390000, 'belanja', 20, NULL, 'Belanja PB-261213-7458 - Denim Selvedge 14oz', NULL, '2026-12-13 12:26:06'),
(50, 'MT-261213-0010', '2026-12-13', 5, 'keluar', 17160, 'belanja', 21, NULL, 'Belanja PB-261213-6891 - Denim Selvedge 14oz', NULL, '2026-12-13 12:30:01'),
(51, 'MT-261213-0011', '2026-12-13', 1, 'masuk', 945000, 'penjualan', 9252, NULL, 'Penjualan INV-261213-NBCDW3 (Bayar di kasir)', NULL, '2026-12-13 13:19:32'),
(52, 'MT-261213-0012', '2026-12-13', 1, 'masuk', 438000, 'penjualan', 9253, NULL, 'Penjualan INV-261213-TD8PRW (Bayar di kasir)', NULL, '2026-12-13 13:35:05'),
(53, 'MT-261213-0013', '2026-12-13', 1, 'masuk', 1190000, 'penjualan', 9254, NULL, 'Penjualan INV-261213-094TJY (Bayar di kasir)', NULL, '2026-12-13 13:35:29'),
(54, 'MT-261213-0014', '2026-12-13', 1, 'masuk', 4890000, 'penjualan', 9255, NULL, 'Penjualan INV-261213-EESGW3 (Bayar di kasir)', NULL, '2026-12-13 13:37:12'),
(55, 'MT-261214-0001', '2026-12-14', 5, 'keluar', 1970000, 'produksi', 11, NULL, 'Produksi PR-261214-3980', NULL, '2026-12-14 16:36:21'),
(56, 'MT-261214-0002', '2026-12-14', 5, 'keluar', 940543, 'biaya', 10, NULL, 'Emma Wilson - sales - 2026-12', NULL, '2026-12-14 16:37:17'),
(57, 'MT-261214-0003', '2026-12-14', 5, 'keluar', 940543, 'biaya', 11, NULL, 'James Carter - sales - 2026-12', NULL, '2026-12-14 16:37:17'),
(58, 'MT-261214-0004', '2026-12-14', 5, 'keluar', 940543, 'biaya', 12, NULL, 'Lucas Meyer - sales - 2026-12', NULL, '2026-12-14 16:37:17'),
(59, 'MT-261214-0005', '2026-12-14', 5, 'keluar', 1339382, 'biaya', 13, NULL, 'Fadil Ababil - manager - 2026-12', NULL, '2026-12-14 16:37:17'),
(60, 'MT-261214-0006', '2026-12-14', 5, 'keluar', 2000, 'biaya', 14, NULL, 'Herman - kasir - 2026-12', NULL, '2026-12-14 16:37:17'),
(61, 'MT-261214-0007', '2026-12-14', 5, 'keluar', 4000, 'biaya', 15, NULL, 'Tiara - kasir - 2026-12', NULL, '2026-12-14 16:37:17'),
(62, 'MT-261214-0008', '2026-12-14', 5, 'keluar', 178500, 'biaya', 16, NULL, 'Ajid Sumbawa - gudang - 2026-12', NULL, '2026-12-14 16:37:17'),
(63, 'MT-261214-0009', '2026-12-14', 1, 'masuk', 71200000, 'penjualan', 9256, NULL, 'Penjualan INV-261214-Y7PXCW (Bayar di kasir)', NULL, '2026-12-14 17:06:45'),
(64, 'MT-261214-0010', '2026-12-14', 5, 'keluar', 100000, 'produksi', 12, NULL, 'Produksi PR-261214-1723', NULL, '2026-12-14 17:44:58'),
(65, 'MT-261214-0011', '2026-12-14', 1, 'masuk', 1195000, 'penjualan', 9257, NULL, 'Penjualan INV-261214-1YITVH (Bayar di kasir)', NULL, '2026-12-14 19:46:28'),
(66, 'MT-261214-0012', '2026-12-14', 1, 'masuk', 13090000, 'penjualan', 9259, NULL, 'Penjualan INV-261214-6RIWZA (Bayar di kasir)', NULL, '2026-12-14 20:15:21'),
(67, 'MT-261215-0001', '2026-12-15', 1, 'masuk', 893354000, 'penjualan', 9260, NULL, 'Penjualan INV-261215-NULFXT (Bayar di kasir)', NULL, '2026-12-15 15:22:29'),
(68, 'MT-261216-0001', '2026-12-16', 5, 'masuk', 991000000, 'manual', NULL, NULL, 'suntikan dana dari investor', 1, '2026-12-16 08:07:12'),
(72, 'MT-261216-0002', '2026-12-16', 4, 'keluar', 150000, 'biaya', 18, NULL, 'PDAM - bayar air', 1, '2026-12-16 08:27:29'),
(73, 'MT-261216-0003', '2026-12-16', 4, 'keluar', 100000, 'transfer', NULL, 'MT-261216-0003', 'Transfer ke Bank Negara Indonesia', 1, '2026-12-16 08:39:17'),
(74, 'MT-261216-0004', '2026-12-16', 6, 'masuk', 100000, 'transfer', NULL, 'MT-261216-0003', 'Transfer dari Bank Jatim', 1, '2026-12-16 08:39:17'),
(75, 'MT-261216-0005', '2026-12-16', 1, 'keluar', 500000, 'hutang', 5, NULL, 'Pembayaran hutang HT-261216-7968 - EasyCash (pelunasan)', NULL, '2026-12-16 09:09:20'),
(76, 'MT-261216-0006', '2026-12-16', 4, 'keluar', 250000, 'biaya', 19, NULL, 'Kampanye Penasaran - bayar biaya kampanye', 1, '2026-12-16 09:16:09'),
(77, 'MT-261216-0007', '2026-12-16', 1, 'keluar', 450000, 'belanja', 22, NULL, 'Belanja PB-261216-9653 - Flanel', NULL, '2026-12-16 09:22:55'),
(78, 'MT-261220-0001', '2026-12-20', 1, 'masuk', 1220000, 'penjualan', 9261, NULL, 'Penjualan INV-261220-BU5C2W (Bayar di kasir)', NULL, '2026-12-20 11:37:44'),
(79, 'MT-261220-0002', '2026-12-20', 1, 'keluar', 1195000, 'refund', 23, NULL, 'Refund retur RET-261220-H91W pesanan INV-261220-BU5C2W', NULL, '2026-12-20 11:42:38'),
(80, 'MT-261220-0003', '2026-12-20', 1, 'masuk', 119000, 'penjualan', 9262, NULL, 'Penjualan INV-261220-9KADC4 (Bayar di kasir)', NULL, '2026-12-20 11:49:49'),
(81, 'MT-261220-0004', '2026-12-20', 1, 'masuk', 119000, 'penjualan', 9263, NULL, 'Penjualan INV-261220-IJPXQE (Bayar di kasir)', NULL, '2026-12-20 11:59:58'),
(82, 'MT-261220-0005', '2026-12-20', 1, 'masuk', 189000, 'penjualan', 9264, NULL, 'Penjualan INV-261220-NSM1GJ (Bayar di kasir)', NULL, '2026-12-20 12:01:20'),
(83, 'MT-261220-0006', '2026-12-20', 1, 'masuk', 238000, 'penjualan', 9265, NULL, 'Penjualan INV-261220-M49S2T (Bayar di kasir)', NULL, '2026-12-20 12:05:52'),
(84, 'MT-261220-0007', '2026-12-20', 1, 'keluar', 119000, 'refund', 25, NULL, 'Refund retur RET-261220-TYKZ pesanan INV-261220-M49S2T', NULL, '2026-12-20 12:06:19'),
(85, 'MT-261220-0008', '2026-12-20', 1, 'masuk', 238000, 'penjualan', 9266, NULL, 'Penjualan INV-261220-5V8ES6 (Bayar di kasir)', NULL, '2026-12-20 12:09:32'),
(86, 'MT-261220-0009', '2026-12-20', 1, 'keluar', 119000, 'refund', 26, NULL, 'Refund retur RET-261220-DCH5 pesanan INV-261220-5V8ES6', NULL, '2026-12-20 12:10:53'),
(87, 'MT-261220-0010', '2026-12-20', 1, 'masuk', 209000, 'penjualan', 9267, NULL, 'Penjualan INV-261220-ZNYDFQ (Bayar di kasir)', NULL, '2026-12-20 12:45:49'),
(88, 'MT-261220-0011', '2026-12-20', 2, 'keluar', 15000, 'biaya', 20, NULL, 'Transportasi - omgkos sales ke tempat survei papan reklame', 1, '2026-12-20 13:14:16'),
(89, 'MT-261220-0012', '2026-12-20', 2, 'keluar', 15000, 'biaya', 21, NULL, 'Admin Bank - biaya admin pembayaran pajak usaha', 1, '2026-12-20 13:23:09');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int UNSIGNED NOT NULL,
  `code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `customer_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_type` enum('instore','pickup','delivery','dine_in','takeaway') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'instore',
  `table_no` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `address_province` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_district` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_region_code` varchar(8) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payment_method` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kasir',
  `ekspedisi_id` int UNSIGNED DEFAULT NULL,
  `no_resi` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dikirim_at` datetime DEFAULT NULL,
  `items_total` decimal(14,0) NOT NULL DEFAULT '0',
  `base_fee` decimal(12,0) NOT NULL DEFAULT '0',
  `delivery_fee` decimal(12,0) NOT NULL DEFAULT '0',
  `discount` decimal(12,0) NOT NULL DEFAULT '0',
  `total` decimal(14,0) NOT NULL DEFAULT '0',
  `points_awarded` int NOT NULL DEFAULT '0',
  `status` enum('pending','menunggu_konfirmasi','diproses','siap_diambil','selesai','batal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu_konfirmasi',
  `selesai_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `kasir_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `code`, `user_id`, `customer_name`, `phone`, `order_type`, `table_no`, `address`, `address_province`, `address_city`, `address_district`, `address_region_code`, `notes`, `payment_method`, `ekspedisi_id`, `no_resi`, `dikirim_at`, `items_total`, `base_fee`, `delivery_fee`, `discount`, `total`, `points_awarded`, `status`, `selesai_at`, `created_at`, `kasir_id`) VALUES
(9249, 'INV-261213-MTKEUA', 9194, 'Muhamad Reza Faurizky', '0881025514785', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '25900000', '0', '0', '50000', '25850000', 2585, 'selesai', '2026-12-13 11:52:22', '2026-12-13 11:52:22', 9195),
(9250, 'INV-261213-D6L14Y', NULL, 'Pelanggan Kasir', '081200000000', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '15750000', '0', '0', '0', '15750000', 0, 'selesai', '2026-12-13 11:56:16', '2026-12-13 11:56:16', 9195),
(9251, 'INV-261213-1JCLA0', NULL, 'willie salim', '089765241313', 'pickup', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '233100000', '0', '0', '0', '233100000', 0, 'selesai', '2026-12-13 11:58:06', '2026-12-13 11:58:06', 9195),
(9252, 'INV-261213-NBCDW3', NULL, 'Pelanggan Kasir', '081200000000', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '945000', '0', '0', '0', '945000', 0, 'selesai', '2026-12-13 13:19:32', '2026-12-13 13:19:32', 9195),
(9253, 'INV-261213-TD8PRW', NULL, 'Pelanggan Kasir', '081200000000', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '438000', '0', '0', '0', '438000', 0, 'selesai', '2026-12-13 13:35:05', '2026-12-13 13:35:05', 3),
(9254, 'INV-261213-094TJY', NULL, 'Pelanggan Kasir', '081200000000', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '1190000', '0', '0', '0', '1190000', 0, 'selesai', '2026-12-13 13:35:29', '2026-12-13 13:35:29', 3),
(9255, 'INV-261213-EESGW3', NULL, 'Pelanggan Kasir', '081200000000', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '4890000', '0', '0', '0', '4890000', 0, 'selesai', '2026-12-13 13:37:12', '2026-12-13 13:37:12', 1),
(9256, 'INV-261214-Y7PXCW', 9192, 'Rachman Maulana', '085692500625', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '71250000', '0', '0', '50000', '71200000', 7120, 'selesai', '2026-12-14 17:06:28', '2026-12-14 17:06:28', NULL),
(9257, 'INV-261214-1YITVH', 100001, 'aditya pratama', '087765369877', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '1245000', '0', '0', '50000', '1195000', 119, 'selesai', '2026-12-14 19:46:28', '2026-12-14 19:44:54', NULL),
(9258, 'INV-261214-ZZGKY6', 100001, 'aditya pratama', '087765369877', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '34965000', '0', '0', '0', '34965000', 0, 'batal', NULL, '2026-12-14 19:48:26', NULL),
(9259, 'INV-261214-6RIWZA', 100001, 'aditya pratama', '087765369877', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '13090000', '0', '0', '0', '13090000', 1309, 'selesai', '2026-12-14 20:15:21', '2026-12-14 20:14:48', NULL),
(9260, 'INV-261215-NULFXT', 9128, 'Louis Hasashi Halim', '083150323263', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '893404000', '0', '0', '50000', '893354000', 89335, 'selesai', '2026-12-15 15:22:29', '2026-12-15 15:21:48', NULL),
(9261, 'INV-261220-BU5C2W', 100002, 'muhammad adi setyawan', '0877325637', 'delivery', NULL, 'pasir awi, perumahan bonana', 'Banten', 'Kabupaten Tangerang', 'Pasar Kemis', '36.03.12', '', 'kasir', 31, '12345678900000', '2026-12-20 11:37:36', '1245000', '0', '25000', '50000', '1220000', 3, 'selesai', '2026-12-20 11:37:44', '2026-12-20 11:36:53', NULL),
(9262, 'INV-261220-9KADC4', 100002, 'muhammad adi setyawan', '0877325637', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '119000', '0', '0', '0', '119000', 11, 'selesai', '2026-12-20 11:49:49', '2026-12-20 11:49:22', NULL),
(9263, 'INV-261220-IJPXQE', NULL, 'Pelanggan Kasir', '081200000000', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '119000', '0', '0', '0', '119000', 0, 'selesai', '2026-12-20 11:59:58', '2026-12-20 11:59:58', 3),
(9264, 'INV-261220-NSM1GJ', 9128, 'Louis Hasashi Halim', '083150323263', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '189000', '0', '0', '0', '189000', 18, 'selesai', '2026-12-20 12:01:20', '2026-12-20 12:01:06', NULL),
(9265, 'INV-261220-M49S2T', 9128, 'Louis Hasashi Halim', '083150323263', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '238000', '0', '0', '0', '238000', 12, 'selesai', '2026-12-20 12:05:52', '2026-12-20 12:05:17', NULL),
(9266, 'INV-261220-5V8ES6', 100002, 'muhammad adi setyawan', '0877325637', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '238000', '0', '0', '0', '238000', 12, 'selesai', '2026-12-20 12:09:32', '2026-12-20 12:09:18', NULL),
(9267, 'INV-261220-ZNYDFQ', 9194, 'Muhamad Reza Faurizky', '0881025514785', 'delivery', NULL, 'dekat sd periuk', 'Banten', 'Kota Tangerang', 'Periuk', '36.71.08', '', 'kasir', NULL, NULL, NULL, '189000', '0', '20000', '0', '209000', 20, 'selesai', '2026-12-20 12:45:49', '2026-12-20 12:45:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int UNSIGNED NOT NULL,
  `order_id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED DEFAULT NULL,
  `product_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(12,0) NOT NULL,
  `cost` decimal(12,0) NOT NULL DEFAULT '0',
  `qty` int NOT NULL,
  `subtotal` decimal(14,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `size`, `price`, `cost`, `qty`, `subtotal`) VALUES
(282, 9249, 39, 'Hoodie Pullover Natal \"Merry Christmas\" Putih', '6XL', '259000', '140000', 100, '25900000'),
(283, 9250, 1, 'Kemeja Formal Oxford Slim Fit', 'S', '189000', '90150', 10, '1890000'),
(284, 9250, 2, 'Kemeja Flanel Casual Tartan', 'S', '219000', '96000', 10, '2190000'),
(285, 9250, 9, 'Celana Denim Raw Selvedge 14oz', 'S', '489000', '144800', 10, '4890000'),
(286, 9250, 4, 'Kemeja Batik Katun Parang', 'S', '329000', '90150', 10, '3290000'),
(287, 9250, 12, 'Celana Jeans Regular Straight Dark Wash', 'S', '349000', '144800', 10, '3490000'),
(288, 9251, 39, 'Hoodie Pullover Natal \"Merry Christmas\" Putih', '6XL', '259000', '140000', 900, '233100000'),
(289, 9252, 1, 'Kemeja Formal Oxford Slim Fit', 'S', '189000', '90150', 5, '945000'),
(290, 9253, 2, 'Kemeja Flanel Casual Tartan', 'S', '219000', '96000', 2, '438000'),
(291, 9254, 6, 'Kaos Heavyweight Combed 24s', 'S', '119000', '47500', 10, '1190000'),
(292, 9255, 9, 'Celana Denim Raw Selvedge 14oz', '3XL', '489000', '144800', 10, '4890000'),
(293, 9256, 38, 'Varsity Hoodie \"Half-Bear\" Hitam Putih', 'M', '249000', '135000', 160, '39840000'),
(294, 9256, 12, 'Celana Jeans Regular Straight Dark Wash', 'M', '349000', '144800', 90, '31410000'),
(295, 9257, 38, 'Varsity Hoodie \"Half-Bear\" Hitam Putih', '6XL', '249000', '135000', 5, '1245000'),
(296, 9258, 1, 'Kemeja Formal Oxford Slim Fit', 'S', '189000', '90150', 185, '34965000'),
(297, 9259, 6, 'Kaos Heavyweight Combed 24s', '3XL', '119000', '47500', 110, '13090000'),
(298, 9260, 7, 'Celana Pendek Chino Easy Shorts', 'S', '149000', '53000', 1000, '149000000'),
(299, 9260, 7, 'Celana Pendek Chino Easy Shorts', 'M', '149000', '53000', 1000, '149000000'),
(300, 9260, 7, 'Celana Pendek Chino Easy Shorts', 'L', '149000', '53000', 1000, '149000000'),
(301, 9260, 7, 'Celana Pendek Chino Easy Shorts', 'XL', '149000', '53000', 1000, '149000000'),
(302, 9260, 7, 'Celana Pendek Chino Easy Shorts', 'XXL', '149000', '53000', 1000, '149000000'),
(303, 9260, 7, 'Celana Pendek Chino Easy Shorts', '3XL', '149000', '53000', 996, '148404000'),
(304, 9261, 38, 'Varsity Hoodie \"Half-Bear\" Hitam Putih', 'S', '249000', '135000', 5, '1245000'),
(305, 9262, 6, 'Kaos Heavyweight Combed 24s', 'S', '119000', '47500', 1, '119000'),
(306, 9263, 6, 'Kaos Heavyweight Combed 24s', 'S', '119000', '47500', 1, '119000'),
(307, 9264, 1, 'Kemeja Formal Oxford Slim Fit', '3XL', '189000', '90150', 1, '189000'),
(308, 9265, 6, 'Kaos Heavyweight Combed 24s', 'S', '119000', '47500', 2, '238000'),
(309, 9266, 6, 'Kaos Heavyweight Combed 24s', 'M', '119000', '47500', 2, '238000'),
(310, 9267, 1, 'Kemeja Formal Oxford Slim Fit', '3XL', '189000', '90150', 1, '189000');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran_hp`
--

CREATE TABLE `pembayaran_hp` (
  `id` int UNSIGNED NOT NULL,
  `hp_id` int UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` bigint UNSIGNED NOT NULL,
  `rekening_id` int UNSIGNED NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran_hp`
--

INSERT INTO `pembayaran_hp` (`id`, `hp_id`, `tanggal`, `jumlah`, `rekening_id`, `keterangan`, `dibuat_oleh`, `created_at`) VALUES
(5, 7, '2026-12-16', 500000, 1, 'pelunasan', 1, '2026-12-16 09:09:20');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int UNSIGNED NOT NULL,
  `sku` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int UNSIGNED DEFAULT NULL,
  `bahan_baku_id` int UNSIGNED DEFAULT NULL,
  `bahan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pcs',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,0) NOT NULL DEFAULT '0',
  `cost` decimal(12,0) NOT NULL DEFAULT '0',
  `stock` int NOT NULL DEFAULT '0',
  `bahan_per_unit` decimal(10,2) DEFAULT NULL,
  `biaya_produksi` int UNSIGNED NOT NULL DEFAULT '0',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `sku`, `category_id`, `bahan_baku_id`, `bahan`, `name`, `unit`, `description`, `price`, `cost`, `stock`, `bahan_per_unit`, `biaya_produksi`, `image`, `is_active`, `created_at`) VALUES
(1, 'KMJ-001', 1, 3, NULL, 'Kemeja Formal Oxford Slim Fit', 'pcs', 'Kemeja formal pria Willen Menswear, potongan slim dan bahan Oxford.', '189000', '90150', 5983, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 1.jpg', 1, '2026-11-23 11:09:56'),
(2, 'KMJ-002', 1, 5, NULL, 'Kemeja Flanel Casual Tartan', 'pcs', 'Kemeja flanel motif tartan untuk gaya kasual sehari-hari.', '219000', '96000', 5988, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 2.jpg', 1, '2026-11-23 11:09:56'),
(3, 'KMJ-003', 1, 4, NULL, 'Kemeja Katun Linen Modern', 'pcs', '', '239000', '90600', 9000, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 3.png', 1, '2026-11-23 11:09:56'),
(4, 'KMJ-004', 1, 3, NULL, 'Kemeja Batik Katun Parang', 'pcs', 'Kemeja batik katun motif parang dengan kesan elegan.', '329000', '90150', 5990, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 4.jpg', 1, '2026-11-23 11:09:56'),
(5, 'KMJ-005', 1, 3, NULL, 'Kemeja Polos Pria Workwear', 'pcs', 'Kemeja polos pria yang cocok untuk aktivitas kerja dan kasual.', '179000', '90150', 6000, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 5.jpg', 1, '2026-11-23 11:09:56'),
(6, 'TSH-005', 2, 1, NULL, 'Kaos Heavyweight Combed 24s', 'pcs', 'Kaos heavyweight combed 24s dengan bahan tebal dan potongan nyaman.', '119000', '47500', 6083, '1.20', 10000, 'uploads/product/kaos/kaos5.jpg', 1, '2026-11-23 11:09:56'),
(7, 'CPD-004', 4, 7, NULL, 'Celana Pendek Chino Easy Shorts', 'pcs', 'Celana pendek chino yang ringan untuk aktivitas kasual.', '149000', '53000', 4, '1.00', 12000, 'uploads/product/celana/pendek/celana 4.jpg', 1, '2026-11-23 11:09:56'),
(8, 'CPD-005', 4, 8, NULL, 'Celana Pendek Cargo Ripstop Tactical', 'pcs', 'Celana pendek cargo ripstop dengan banyak saku dan material awet.', '169000', '51500', 6000, '1.00', 12000, 'uploads/product/celana/pendek/celana 5.jpg', 1, '2026-11-23 11:09:56'),
(9, 'CPJ-000', 3, 6, NULL, 'Celana Denim Raw Selvedge 14oz', 'pcs', 'Celana denim raw selvedge 14oz dengan karakter denim klasik.', '489000', '144800', 5980, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria.jpg', 1, '2026-11-23 11:09:56'),
(10, 'CPJ-001', 3, 7, NULL, 'Celana Panjang Chino Slim Fit Khaki', 'pcs', 'Celana chino slim fit warna khaki untuk tampilan rapi.', '249000', '85600', 6000, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 1.jpg', 1, '2026-11-23 11:09:56'),
(11, 'CPJ-002', 3, 11, NULL, 'Celana Wool Blend Formal Grey', 'pcs', 'Celana wool blend formal warna grey untuk acara resmi.', '299000', '156000', 9000, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 2.jpg', 1, '2026-11-23 11:09:56'),
(12, 'CPJ-003', 3, 6, NULL, 'Celana Jeans Regular Straight Dark Wash', 'pcs', 'Celana jeans regular straight dengan warna dark wash.', '349000', '144800', 5900, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 3.jpg', 1, '2026-11-23 11:09:56'),
(13, 'CPJ-004', 3, 7, NULL, 'Celana Ankle Trousers Smart Casual', 'pcs', 'Celana ankle trousers untuk gaya smart casual yang modern.', '259000', '85600', 6000, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 4.jpg', 1, '2026-11-23 11:09:56'),
(14, 'CPJ-005', 3, 8, NULL, 'Celana Panjang Cargo Monotone Black', 'pcs', 'Celana cargo monotone hitam dengan siluet yang maskulin.', '269000', '83200', 6000, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang 5.jpg', 1, '2026-11-23 11:09:56'),
(15, 'CPJ-006', 3, 6, NULL, 'Celana Jeans Slim Tapered Light Blue', 'pcs', 'Celana jeans slim tapered warna light blue yang mudah dipadukan.', '339000', '144800', 6000, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 6.jpg', 1, '2026-11-23 11:09:56'),
(19, 'PRD-019', 4, 8, NULL, 'Army Pants', 'pcs', 'celana dengan motif atau corak loreng hijau', '176500', '51500', 9000, '1.00', 12000, 'uploads/products/bc3fe2e236014bc03621612724ced1bb.jpeg', 1, '2026-12-01 04:05:22'),
(38, 'HOO-001', 5, 9, NULL, 'Varsity Hoodie \"Half-Bear\" Hitam Putih', 'pcs', 'Bahan: Fleece tebal dengan kancing jepret (snap button) depan, tudung putih, serta karet rib bergaris di pergelangan tangan dan pinggang.\r\n\r\nMotif & Desain: Memadukan gaya jaket varsity baseball bertudung dengan desain asimetris hitam-putih pada badan dan lengan. Bagian dada menampilkan ilustrasi wajah beruang bergaya streetwear (sisi hitam bermata petir, sisi putih bermata silang), ditambah motif huruf \"A\" berbintang di lengan kanan dan angka \"1\" di lengan kiri.', '249000', '135000', 8995, '2.50', 25000, 'uploads/products/504782ca4ae314f492abdfd8c3ce41c0.jpeg', 1, '2026-12-01 09:20:51'),
(39, 'HOO-002', 5, 9, NULL, 'Hoodie Pullover Natal \"Merry Christmas\" Putih', 'pcs', 'Bahan: Cotton fleece tebal berwarna putih bersih dengan cetakan sablon DTF (Digital Transfer Film) yang tajam.\r\n\r\nMotif & Desain: Mengusung tema perayaan Natal klasik dengan tipografi melengkung \"MERRY CHRISTMAS\" berwarna merah cerah di bagian tengah. Desainnya dibingkai hiasan daun holly hijau di atas dan bawah, serta siluet dua ekor rusa kutub (reindeer) berlari dan bintang kecil berwarna cokelat keemasan di sisi kiri dan kanan.', '259000', '140000', 8000, '2.50', 30000, 'uploads/products/c6239f57ccbb696f1b26df27e6b6cff4.jpeg', 1, '2026-12-01 09:22:29');

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

CREATE TABLE `product_sizes` (
  `product_id` int UNSIGNED NOT NULL,
  `size` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_sizes`
--

INSERT INTO `product_sizes` (`product_id`, `size`, `stock`) VALUES
(1, '3XL', 998),
(1, 'L', 1000),
(1, 'M', 1000),
(1, 'S', 985),
(1, 'XL', 1000),
(1, 'XXL', 1000),
(2, '3XL', 1000),
(2, 'L', 1000),
(2, 'M', 1000),
(2, 'S', 988),
(2, 'XL', 1000),
(2, 'XXL', 1000),
(3, '3XL', 1000),
(3, '4XL', 1000),
(3, '5XL', 1000),
(3, '6XL', 1000),
(3, 'L', 1000),
(3, 'M', 1000),
(3, 'S', 1000),
(3, 'XL', 1000),
(3, 'XXL', 1000),
(4, '3XL', 1000),
(4, 'L', 1000),
(4, 'M', 1000),
(4, 'S', 990),
(4, 'XL', 1000),
(4, 'XXL', 1000),
(5, '3XL', 1000),
(5, 'L', 1000),
(5, 'M', 1000),
(5, 'S', 1000),
(5, 'XL', 1000),
(5, 'XXL', 1000),
(6, '3XL', 900),
(6, 'L', 1020),
(6, 'M', 1019),
(6, 'S', 1008),
(6, 'XL', 1020),
(6, 'XXL', 1116),
(7, '3XL', 4),
(7, 'L', 0),
(7, 'M', 0),
(7, 'S', 0),
(7, 'XL', 0),
(7, 'XXL', 0),
(8, '3XL', 1000),
(8, 'L', 1000),
(8, 'M', 1000),
(8, 'S', 1000),
(8, 'XL', 1000),
(8, 'XXL', 1000),
(9, '3XL', 990),
(9, 'L', 1000),
(9, 'M', 1000),
(9, 'S', 990),
(9, 'XL', 1000),
(9, 'XXL', 1000),
(10, '3XL', 1000),
(10, 'L', 1000),
(10, 'M', 1000),
(10, 'S', 1000),
(10, 'XL', 1000),
(10, 'XXL', 1000),
(11, '3XL', 1000),
(11, '4XL', 1000),
(11, '5XL', 1000),
(11, '6XL', 1000),
(11, 'L', 1000),
(11, 'M', 1000),
(11, 'S', 1000),
(11, 'XL', 1000),
(11, 'XXL', 1000),
(12, '3XL', 1000),
(12, 'L', 1000),
(12, 'M', 910),
(12, 'S', 990),
(12, 'XL', 1000),
(12, 'XXL', 1000),
(13, '3XL', 1000),
(13, 'L', 1000),
(13, 'M', 1000),
(13, 'S', 1000),
(13, 'XL', 1000),
(13, 'XXL', 1000),
(14, '3XL', 1000),
(14, 'L', 1000),
(14, 'M', 1000),
(14, 'S', 1000),
(14, 'XL', 1000),
(14, 'XXL', 1000),
(15, '3XL', 1000),
(15, 'L', 1000),
(15, 'M', 1000),
(15, 'S', 1000),
(15, 'XL', 1000),
(15, 'XXL', 1000),
(19, '3XL', 1000),
(19, '4XL', 1000),
(19, '5XL', 1000),
(19, '6XL', 1000),
(19, 'L', 1000),
(19, 'M', 1000),
(19, 'S', 1000),
(19, 'XL', 1000),
(19, 'XXL', 1000),
(38, '3XL', 1005),
(38, '4XL', 1005),
(38, '5XL', 1005),
(38, '6XL', 1000),
(38, 'L', 1005),
(38, 'M', 900),
(38, 'S', 1005),
(38, 'XL', 1010),
(38, 'XXL', 1060),
(39, '3XL', 1000),
(39, '4XL', 1000),
(39, '5XL', 1000),
(39, '6XL', 0),
(39, 'L', 1000),
(39, 'M', 1000),
(39, 'S', 1000),
(39, 'XL', 1000),
(39, 'XXL', 1000);

-- --------------------------------------------------------

--
-- Stand-in structure for view `product_variants`
-- (See below for the actual view)
--
CREATE TABLE `product_variants` (
`product_id` int unsigned
,`size` varchar(5)
,`stock` int
);

-- --------------------------------------------------------

--
-- Table structure for table `produksi`
--

CREATE TABLE `produksi` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `bahan_baku_id` int UNSIGNED NOT NULL,
  `total_qty` int NOT NULL,
  `kebutuhan_bahan` decimal(12,2) NOT NULL,
  `biaya_per_unit` int UNSIGNED NOT NULL DEFAULT '0',
  `total_biaya` bigint UNSIGNED NOT NULL DEFAULT '0',
  `nilai_bahan` bigint DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'direncanakan',
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `diproses_at` datetime DEFAULT NULL,
  `tahap` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `selesai_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produksi`
--

INSERT INTO `produksi` (`id`, `kode`, `product_id`, `bahan_baku_id`, `total_qty`, `kebutuhan_bahan`, `biaya_per_unit`, `total_biaya`, `nilai_bahan`, `status`, `catatan`, `dibuat_oleh`, `tanggal`, `diproses_at`, `tahap`, `selesai_at`, `created_at`) VALUES
(8, 'PR-261213-9852', 38, 9, 160, '400.00', 25000, 4000000, NULL, 'selesai', NULL, 1, '2026-12-13', NULL, NULL, '2026-12-13 12:04:19', '2026-12-13 12:03:30'),
(9, 'PR-261213-1960', 3, 4, 700, '1260.00', 0, 0, NULL, 'batal', NULL, 1, '2026-12-13', NULL, NULL, NULL, '2026-12-13 12:07:42'),
(10, 'PR-261213-9627', 13, 7, 149, '238.40', 0, 0, NULL, 'batal', NULL, 1, '2026-12-13', NULL, NULL, NULL, '2026-12-13 12:58:30'),
(11, 'PR-261214-3980', 6, 1, 197, '236.40', 10000, 1970000, NULL, 'selesai', NULL, 9129, '2026-12-14', NULL, NULL, '2026-12-14 16:36:21', '2026-12-14 16:36:11'),
(12, 'PR-261214-1723', 6, 1, 10, '12.00', 10000, 100000, 375000, 'selesai', NULL, 1, '2026-12-14', '2026-12-14 17:40:57', NULL, '2026-12-14 17:44:58', '2026-12-14 17:40:20'),
(13, 'PR-261214-1635', 6, 1, 881, '1057.20', 10000, 8810000, 33037500, 'batal', NULL, 1, '2026-12-14', '2026-12-14 17:46:22', NULL, NULL, '2026-12-14 17:46:15'),
(14, 'PR-261214-2981', 38, 9, 46, '115.00', 25000, 1150000, 5060000, 'diproses', NULL, 1, '2026-12-14', '2026-12-14 17:52:30', 'potong', NULL, '2026-12-14 17:52:26'),
(15, 'PR-261215-3426', 7, 7, 2100, '2100.00', 0, 0, NULL, 'direncanakan', NULL, 9129, '2026-12-15', NULL, NULL, NULL, '2026-12-15 16:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `produksi_item`
--

CREATE TABLE `produksi_item` (
  `id` int UNSIGNED NOT NULL,
  `produksi_id` int UNSIGNED NOT NULL,
  `size` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produksi_item`
--

INSERT INTO `produksi_item` (`id`, `produksi_id`, `size`, `qty`) VALUES
(1, 8, '3XL', 5),
(2, 8, '4XL', 5),
(3, 8, '5XL', 5),
(4, 8, '6XL', 5),
(5, 8, 'L', 5),
(6, 8, 'M', 60),
(7, 8, 'S', 5),
(8, 8, 'XL', 10),
(9, 8, 'XXL', 60),
(10, 9, '3XL', 200),
(11, 9, '4XL', 100),
(12, 9, '5XL', 50),
(13, 9, 'L', 100),
(14, 9, 'M', 200),
(15, 9, 'S', 50),
(16, 10, '3XL', 149),
(17, 11, 'L', 20),
(18, 11, 'M', 20),
(19, 11, 'S', 20),
(20, 11, 'XL', 20),
(21, 11, 'XXL', 117),
(22, 12, '3XL', 10),
(23, 13, '3XL', 881),
(24, 14, '3XL', 46),
(25, 15, '3XL', 350),
(26, 15, 'L', 350),
(27, 15, 'M', 350),
(28, 15, 'S', 350),
(29, 15, 'XL', 350),
(30, 15, 'XXL', 350);

-- --------------------------------------------------------

--
-- Table structure for table `promos`
--

CREATE TABLE `promos` (
  `id` int UNSIGNED NOT NULL,
  `code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('percent','nominal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percent',
  `value` decimal(12,0) NOT NULL DEFAULT '0',
  `min_transaction` decimal(14,0) NOT NULL DEFAULT '0',
  `max_discount` decimal(14,0) NOT NULL DEFAULT '0',
  `quota` int NOT NULL DEFAULT '0',
  `used` int NOT NULL DEFAULT '0',
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promos`
--

INSERT INTO `promos` (`id`, `code`, `name`, `type`, `value`, `min_transaction`, `max_discount`, `quota`, `used`, `starts_at`, `ends_at`, `is_active`, `created_at`) VALUES
(1, 'WELCOME10', 'Diskon Member Baru 10%', 'percent', '10', '100000', '25000', 500, 0, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1, '2026-11-23 11:28:55'),
(2, 'GILDED15', 'Promo Gilded 15%', 'percent', '15', '300000', '50000', 200, 0, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1, '2026-11-23 11:28:55'),
(3, 'CELANA20', 'Celana Pilihan 20%', 'percent', '20', '250000', '60000', 150, 0, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1, '2026-11-23 11:28:55');

-- --------------------------------------------------------

--
-- Table structure for table `rekening_bank`
--

CREATE TABLE `rekening_bank` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kas',
  `bank` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `atas_nama` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `saldo_awal` bigint NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rekening_bank`
--

INSERT INTO `rekening_bank` (`id`, `nama`, `jenis`, `bank`, `no_rekening`, `atas_nama`, `saldo_awal`, `is_active`, `created_at`) VALUES
(1, 'Kas Toko', 'kas', NULL, NULL, NULL, 50000000, 1, '2026-12-11 08:34:17'),
(2, 'BCA', 'bank', 'BCA', '765342535256', 'Flobiz Apparel', 199985000, 1, '2026-12-11 08:34:17'),
(3, 'Mandiri', 'bank', 'Mandiri', NULL, 'Flobiz Apparel', 90000000, 1, '2026-12-11 08:34:17'),
(4, 'Bank Jatim', 'bank', 'BANK JATIM', '88776655443322', 'Flobiz Apparel', 126500000, 1, '2026-12-11 08:49:07'),
(5, 'Bank Rakyat Indonesia', 'bank', 'BRI', '871234567811', 'Flobiz Apparel', 9000000, 1, '2026-12-11 09:30:00'),
(6, 'Bank Negara Indonesia', 'bank', 'BNI', '9887723723237', 'flobiz apparel', 100000000, 1, '2026-12-16 08:09:45');

-- --------------------------------------------------------

--
-- Table structure for table `rekening_metode`
--

CREATE TABLE `rekening_metode` (
  `metode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rekening_id` int UNSIGNED NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rekening_metode`
--

INSERT INTO `rekening_metode` (`metode`, `rekening_id`, `updated_at`) VALUES
('*', 3, '2026-12-11 10:07:23'),
('cod', 5, '2026-12-11 10:12:49'),
('kasir', 1, '2026-12-11 10:05:59'),
('qris', 2, '2026-12-11 10:07:11'),
('transfer', 2, '2026-12-11 10:07:16');

-- --------------------------------------------------------

--
-- Table structure for table `rekonsiliasi_bank`
--

CREATE TABLE `rekonsiliasi_bank` (
  `id` int UNSIGNED NOT NULL,
  `rekening_id` int UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `saldo_bank` bigint NOT NULL DEFAULT '0',
  `saldo_buku` bigint NOT NULL DEFAULT '0',
  `selisih` bigint NOT NULL DEFAULT '0',
  `status` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selisih',
  `catatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rekonsiliasi_bank`
--

INSERT INTO `rekonsiliasi_bank` (`id`, `rekening_id`, `tanggal`, `saldo_bank`, `saldo_buku`, `selisih`, `status`, `catatan`, `dibuat_oleh`, `created_at`) VALUES
(1, 4, '2026-12-20', 89490000, 89490000, 0, 'cocok', NULL, 1, '2026-12-20 13:24:03'),
(2, 6, '2026-12-20', 100100000, 100100000, 0, 'cocok', NULL, 1, '2026-12-20 13:24:03'),
(3, 5, '2026-12-20', 993567329, 993567329, 0, 'cocok', NULL, 1, '2026-12-20 13:24:03'),
(4, 2, '2026-12-20', 199955000, 199955000, 0, 'cocok', 'biaya admin sudah dicatat', 1, '2026-12-20 13:24:03'),
(5, 1, '2026-12-20', 1310951000, 1310951000, 0, 'cocok', NULL, 1, '2026-12-20 13:24:03'),
(6, 3, '2026-12-20', 90000000, 90000000, 0, 'cocok', NULL, 1, '2026-12-20 13:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` int UNSIGNED NOT NULL,
  `return_no` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_id` int UNSIGNED NOT NULL,
  `order_item_id` int UNSIGNED DEFAULT NULL,
  `product_id` int UNSIGNED DEFAULT NULL,
  `type` enum('tukar_ukuran','refund_dana') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `size_from` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size_to` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `amount` decimal(14,0) NOT NULL DEFAULT '0',
  `points_reversed` int NOT NULL DEFAULT '0',
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('diproses','selesai') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `processed_by` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `returns`
--

INSERT INTO `returns` (`id`, `return_no`, `order_id`, `order_item_id`, `product_id`, `type`, `size_from`, `size_to`, `qty`, `amount`, `points_reversed`, `reason`, `status`, `processed_by`, `created_at`) VALUES
(23, 'RET-261220-H91W', 9261, 304, 38, 'refund_dana', 'S', NULL, 5, '1195000', 119, 'Saya gak suka sama bahan nya', 'selesai', 'Justin Putra Duha', '2026-12-20 11:42:38'),
(24, 'RET-261220-ODQG', 9262, 305, 6, 'tukar_ukuran', 'S', 'XXL', 1, '0', 0, 'kekecilan', 'selesai', 'Justin Putra Duha', '2026-12-20 11:51:04'),
(25, 'RET-261220-TYKZ', 9265, 308, 6, 'refund_dana', 'S', NULL, 1, '119000', 11, NULL, 'selesai', 'Justin Putra Duha', '2026-12-20 12:06:19'),
(26, 'RET-261220-DCH5', 9266, 309, 6, 'refund_dana', 'M', NULL, 1, '119000', 11, NULL, 'selesai', 'Justin Putra Duha', '2026-12-20 12:10:53');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role` enum('admin','manager','kasir','customer','gudang','sales','marketing') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `permission` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `allowed` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role`, `permission`, `allowed`) VALUES
('admin', 'bahan_baku.manage', 1),
('admin', 'dashboard.view', 1),
('admin', 'diskon.override', 1),
('admin', 'ekspedisi.manage', 1),
('admin', 'kasir.access', 1),
('admin', 'keuangan.manage', 1),
('admin', 'laporan.view', 1),
('admin', 'ongkir.manage', 1),
('admin', 'opname.manage', 1),
('admin', 'pelanggan.manage', 1),
('admin', 'pemasaran.anggaran', 1),
('admin', 'pemasaran.manage', 1),
('admin', 'pemasaran.view', 1),
('admin', 'pengguna.manage', 1),
('admin', 'penjualan.target', 1),
('admin', 'penjualan.view', 1),
('admin', 'pesanan.manage', 1),
('admin', 'produk.hpp', 1),
('admin', 'produk.manage', 1),
('admin', 'retur.process', 1),
('admin', 'riwayat.manage', 1),
('admin', 'shift.manage', 1),
('manager', 'bahan_baku.manage', 1),
('manager', 'dashboard.view', 1),
('manager', 'diskon.override', 1),
('manager', 'ekspedisi.manage', 1),
('manager', 'kasir.access', 1),
('manager', 'keuangan.manage', 1),
('manager', 'laporan.view', 1),
('manager', 'ongkir.manage', 1),
('manager', 'opname.manage', 1),
('manager', 'pelanggan.manage', 1),
('manager', 'pemasaran.anggaran', 1),
('manager', 'pemasaran.manage', 1),
('manager', 'pemasaran.view', 1),
('manager', 'pengguna.manage', 0),
('manager', 'penjualan.target', 1),
('manager', 'penjualan.view', 1),
('manager', 'pesanan.manage', 1),
('manager', 'produk.hpp', 1),
('manager', 'produk.manage', 1),
('manager', 'retur.process', 1),
('manager', 'riwayat.manage', 1),
('manager', 'shift.manage', 1),
('kasir', 'bahan_baku.manage', 0),
('kasir', 'dashboard.view', 0),
('kasir', 'diskon.override', 0),
('kasir', 'ekspedisi.manage', 0),
('kasir', 'kasir.access', 1),
('kasir', 'keuangan.manage', 0),
('kasir', 'laporan.view', 0),
('kasir', 'ongkir.manage', 0),
('kasir', 'opname.manage', 0),
('kasir', 'pelanggan.manage', 0),
('kasir', 'pemasaran.anggaran', 0),
('kasir', 'pemasaran.manage', 0),
('kasir', 'pemasaran.view', 0),
('kasir', 'pengguna.manage', 0),
('kasir', 'penjualan.target', 0),
('kasir', 'penjualan.view', 0),
('kasir', 'pesanan.manage', 0),
('kasir', 'produk.hpp', 0),
('kasir', 'produk.manage', 0),
('kasir', 'retur.process', 0),
('kasir', 'riwayat.manage', 1),
('kasir', 'shift.manage', 1),
('customer', 'bahan_baku.manage', 0),
('customer', 'dashboard.view', 0),
('customer', 'diskon.override', 0),
('customer', 'ekspedisi.manage', 0),
('customer', 'kasir.access', 0),
('customer', 'keuangan.manage', 0),
('customer', 'laporan.view', 0),
('customer', 'ongkir.manage', 0),
('customer', 'opname.manage', 0),
('customer', 'pelanggan.manage', 0),
('customer', 'pemasaran.anggaran', 0),
('customer', 'pemasaran.manage', 0),
('customer', 'pemasaran.view', 0),
('customer', 'pengguna.manage', 0),
('customer', 'penjualan.target', 0),
('customer', 'penjualan.view', 0),
('customer', 'pesanan.manage', 0),
('customer', 'produk.hpp', 0),
('customer', 'produk.manage', 0),
('customer', 'retur.process', 0),
('customer', 'riwayat.manage', 0),
('customer', 'shift.manage', 0),
('gudang', 'bahan_baku.manage', 1),
('gudang', 'dashboard.view', 0),
('gudang', 'diskon.override', 0),
('gudang', 'ekspedisi.manage', 0),
('gudang', 'kasir.access', 0),
('gudang', 'keuangan.manage', 0),
('gudang', 'laporan.view', 0),
('gudang', 'ongkir.manage', 0),
('gudang', 'opname.manage', 1),
('gudang', 'pelanggan.manage', 0),
('gudang', 'pemasaran.anggaran', 0),
('gudang', 'pemasaran.manage', 0),
('gudang', 'pemasaran.view', 0),
('gudang', 'pengguna.manage', 0),
('gudang', 'penjualan.target', 0),
('gudang', 'penjualan.view', 0),
('gudang', 'pesanan.manage', 0),
('gudang', 'produk.hpp', 0),
('gudang', 'produk.manage', 1),
('gudang', 'retur.process', 0),
('gudang', 'riwayat.manage', 0),
('gudang', 'shift.manage', 0),
('sales', 'bahan_baku.manage', 0),
('sales', 'dashboard.view', 0),
('sales', 'diskon.override', 0),
('sales', 'ekspedisi.manage', 0),
('sales', 'kasir.access', 0),
('sales', 'keuangan.manage', 0),
('sales', 'laporan.view', 0),
('sales', 'ongkir.manage', 0),
('sales', 'opname.manage', 0),
('sales', 'pelanggan.manage', 0),
('sales', 'pemasaran.anggaran', 0),
('sales', 'pemasaran.manage', 0),
('sales', 'pemasaran.view', 0),
('sales', 'pengguna.manage', 0),
('sales', 'penjualan.target', 0),
('sales', 'penjualan.view', 1),
('sales', 'pesanan.manage', 0),
('sales', 'produk.hpp', 0),
('sales', 'produk.manage', 0),
('sales', 'retur.process', 0),
('sales', 'riwayat.manage', 0),
('sales', 'shift.manage', 0),
('marketing', 'bahan_baku.manage', 0),
('marketing', 'dashboard.view', 0),
('marketing', 'diskon.override', 0),
('marketing', 'ekspedisi.manage', 0),
('marketing', 'kasir.access', 0),
('marketing', 'keuangan.manage', 0),
('marketing', 'laporan.view', 0),
('marketing', 'ongkir.manage', 0),
('marketing', 'opname.manage', 0),
('marketing', 'pelanggan.manage', 0),
('marketing', 'pemasaran.anggaran', 0),
('marketing', 'pemasaran.manage', 1),
('marketing', 'pemasaran.view', 1),
('marketing', 'pengguna.manage', 0),
('marketing', 'penjualan.target', 0),
('marketing', 'penjualan.view', 0),
('marketing', 'pesanan.manage', 0),
('marketing', 'produk.hpp', 0),
('marketing', 'produk.manage', 0),
('marketing', 'retur.process', 0),
('marketing', 'riwayat.manage', 0),
('marketing', 'shift.manage', 0);

-- --------------------------------------------------------

--
-- Table structure for table `sosmed_akun`
--

CREATE TABLE `sosmed_akun` (
  `id` int UNSIGNED NOT NULL,
  `platform` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `handle` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sosmed_akun`
--

INSERT INTO `sosmed_akun` (`id`, `platform`, `handle`, `url`, `is_active`) VALUES
(1, 'instagram', 'flobiz_apparel', 'https://instagram.com/flobiz_apparel', 1),
(2, 'tiktok', 'flobiz_apparel', 'https://tiktok.com/@flobiz_apparel', 1),
(3, 'whatsapp', 'flobiz_apparel', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sosmed_metrik`
--

CREATE TABLE `sosmed_metrik` (
  `id` int UNSIGNED NOT NULL,
  `akun_id` int UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `pengikut` int UNSIGNED NOT NULL DEFAULT '0',
  `jangkauan` int UNSIGNED NOT NULL DEFAULT '0',
  `interaksi` int UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_audits`
--

CREATE TABLE `stock_audits` (
  `id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `size` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `system_stock` int NOT NULL,
  `physical_stock` int NOT NULL,
  `status` enum('draft','adjusted') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `audited_by` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `store_settings`
--

CREATE TABLE `store_settings` (
  `setting_key` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `label` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `store_settings`
--

INSERT INTO `store_settings` (`setting_key`, `setting_value`, `label`, `description`, `updated_at`) VALUES
('max_kasir_discount_percent', '10', 'Batas Diskon Kasir', 'Maksimal diskon persentase yang boleh diberikan kasir tanpa persetujuan manager.', '2026-11-26 14:07:20'),
('ongkir_luar_jabodetabek', '40000', 'Tarif Ongkir Luar Jabodetabek', 'Tarif tetap ongkir untuk alamat di luar Jabodetabek.', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `strategi_marketing`
--

CREATE TABLE `strategi_marketing` (
  `id` int UNSIGNED NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `periode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draf',
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `kota` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahan_baku_id` int UNSIGNED NOT NULL,
  `harga_per_satuan` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id`, `nama`, `kontak`, `telepon`, `alamat`, `kota`, `bahan_baku_id`, `harga_per_satuan`, `is_active`, `created_at`) VALUES
(1, 'PT Tekstil Bandung Jaya', 'Hendra', '022-7301101', 'Jl. Cigondewah Kaler No. 12', 'Bandung', 1, 32000, 1, '2026-12-07 01:24:44'),
(2, 'CV Kaos Polos Majalaya', 'Rina', '022-5952202', 'Jl. Raya Majalaya No. 88', 'Majalaya', 1, 30500, 1, '2026-12-07 01:24:44'),
(3, 'CV Oxford Prima Bandung', 'Asep', '022-7203303', 'Jl. Holis No. 45', 'Bandung', 3, 38500, 1, '2026-12-07 01:24:44'),
(4, 'UD Solo Linen Sejahtera', 'Budi', '0271-734404', 'Jl. Dr. Rajiman No. 21', 'Solo', 4, 42000, 1, '2026-12-07 01:24:44'),
(5, 'CV Flanel Lembut Bandung', 'Dedi', '022-6035505', 'Jl. Cibaduyut Raya No. 77', 'Bandung', 5, 45000, 1, '2026-12-07 01:24:44'),
(6, 'PT Denim Nusantara Tangerang', 'Yusuf', '021-5906606', 'Jl. Industri Raya III No. 5', 'Tangerang', 6, 78000, 1, '2026-12-07 01:24:44'),
(7, 'CV Chino Makmur Solo', 'Slamet', '0271-655707', 'Jl. Ki Hajar Dewantara No. 14', 'Solo', 7, 41000, 1, '2026-12-07 01:24:44'),
(8, 'PT Ripstop Surabaya Mandiri', 'Agus', '031-8488808', 'Jl. Rungkut Industri No. 30', 'Surabaya', 8, 39500, 1, '2026-12-07 01:24:44'),
(9, 'PT Sinar Kain Nusantara', 'Ahman Nur Fikri', '08567847735', 'Jl. Prabu Kian Santang gg bajing No.Rt 05/015, RT.003/RW.015, Gebang Raya, Kec. Periuk, Kota Tangerang, Banten 15132', 'Tangerang', 12, 35500, 1, '2026-12-07 01:50:58'),
(10, 'PT Jayanusantara', 'Ajeng', '087727367822', 'Kp industri nomor 45', 'Tangerang', 10, 55000, 1, '2026-12-09 07:52:30'),
(11, 'CV Mitra Anak Rantau', 'Bagus', '087766554433', 'Kampung industry selatan', 'Tangerang Selatan', 9, 44000, 1, '2026-12-09 08:13:22'),
(12, 'PT Sutra Nusantara', 'Vikram', '08765241334', 'labuhan batu', 'Medan', 3, 45000, 1, '2026-12-09 08:57:51'),
(13, 'Toko Kain Katun Combed 30s Cibaduyut', 'Iwan Setiawan', '0812-8830-1001', 'Jl. Cibaduyut Lama No. 21', 'Bandung', 2, 36000, 1, '2026-12-09 13:22:26'),
(14, 'CV Wol Tekstil Cimahi', 'Agus Prasetyo', '0813-5520-4004', 'Jl. Kolonel Masturi No. 112', 'Cimahi', 11, 85000, 1, '2026-12-09 13:22:26'),
(15, 'CV Rajut Cigondewah', NULL, NULL, NULL, 'Bandung', 13, 113000, 1, '2026-12-12 15:56:38'),
(16, 'PT Kaos Majalaya Abadi', NULL, NULL, NULL, 'Majalaya', 14, 117000, 1, '2026-12-12 15:56:38'),
(17, 'CV Serat Bambu Sejahtera', NULL, NULL, NULL, 'Bandung', 15, 109000, 1, '2026-12-12 15:56:38'),
(18, 'PT Pique Tangerang Makmur', NULL, NULL, NULL, 'Tangerang', 16, 108000, 1, '2026-12-12 15:56:38'),
(19, 'CV Sporttex Jaya', NULL, NULL, NULL, 'Surabaya', 17, 65000, 1, '2026-12-12 15:56:38'),
(20, 'PT Terry Nusantara Prima', NULL, NULL, NULL, 'Tangerang', 18, 138000, 1, '2026-12-12 15:56:38'),
(21, 'CV Fleece Cimahi', NULL, NULL, NULL, 'Cimahi', 19, 117000, 1, '2026-12-12 15:56:38'),
(22, 'UD Poplin Pekalongan', NULL, NULL, NULL, 'Pekalongan', 20, 36100, 1, '2026-12-12 15:56:38'),
(23, 'Toko Toyobo Tanah Abang', NULL, NULL, NULL, 'Jakarta', 21, 23000, 1, '2026-12-12 15:56:38'),
(24, 'CV Rayon Solo Indah', NULL, NULL, NULL, 'Solo', 22, 27000, 1, '2026-12-12 15:56:38'),
(25, 'PT Chambray Bandung', NULL, NULL, NULL, 'Bandung', 23, 33000, 1, '2026-12-12 15:56:38'),
(26, 'UD Dobby Pekalongan', NULL, NULL, NULL, 'Pekalongan', 24, 43000, 1, '2026-12-12 15:56:38'),
(27, 'CV Drill Semarang', NULL, NULL, NULL, 'Semarang', 25, 40500, 1, '2026-12-12 15:56:38'),
(28, 'PT Twist Tekstil', NULL, NULL, NULL, 'Jakarta', 26, 58000, 1, '2026-12-12 15:56:38'),
(29, 'CV Corduroy Kreasi', NULL, NULL, NULL, 'Bandung', 27, 81000, 1, '2026-12-12 15:56:38'),
(30, 'PT Denim Lentur Jaya', NULL, NULL, NULL, 'Bandung', 28, 68500, 1, '2026-12-12 15:56:38'),
(31, 'CV Denim Ringan Solo', NULL, NULL, NULL, 'Solo', 29, 55000, 1, '2026-12-12 15:56:38'),
(32, 'PT Taslan Outdoor', NULL, NULL, NULL, 'Tangerang', 30, 37200, 1, '2026-12-12 15:56:38'),
(33, 'CV Parasut Surabaya', NULL, NULL, NULL, 'Surabaya', 31, 21900, 1, '2026-12-12 15:56:38'),
(34, 'UD Kanvas Yogya', NULL, NULL, NULL, 'Yogyakarta', 32, 41000, 1, '2026-12-12 15:56:38');

-- --------------------------------------------------------

--
-- Table structure for table `target_penjualan`
--

CREATE TABLE `target_penjualan` (
  `periode` char(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` bigint UNSIGNED NOT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diatur_oleh` int UNSIGNED DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `target_penjualan`
--

INSERT INTO `target_penjualan` (`periode`, `target`, `catatan`, `diatur_oleh`, `updated_at`) VALUES
('2026-12', 500000000, NULL, 1, '2026-12-14 17:08:24'),
('2027-01', 1000000000, NULL, 1, '2026-12-14 20:26:32'),
('2027-02', 150000000, 'minimal tercapai 85%', 1, '2026-12-16 09:11:13');

-- --------------------------------------------------------

--
-- Table structure for table `template_biaya`
--

CREATE TABLE `template_biaya` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` int UNSIGNED NOT NULL,
  `jumlah` bigint UNSIGNED NOT NULL DEFAULT '0',
  `rekening_id` int UNSIGNED DEFAULT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `template_biaya`
--

INSERT INTO `template_biaya` (`id`, `nama`, `kategori_id`, `jumlah`, `rekening_id`, `catatan`, `created_at`) VALUES
(1, 'Biaya Internet (wifi), dan listrik.', 3, 500000, 5, 'Listrik 250.000, internet 250.000', '2026-12-13 11:10:07'),
(2, 'biaya air minum di kantor untuk 1 bulan', 9, 150000, 5, 'pembayaran tagihan air minum untuk 1 bulan', '2026-12-13 11:12:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `address_province` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_district` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_region_code` varchar(8) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','manager','kasir','customer','gudang','sales','marketing') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `points` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `phone`, `address`, `address_province`, `address_city`, `address_district`, `address_region_code`, `password`, `role`, `is_active`, `points`, `created_at`, `last_login`) VALUES
(1, 'Justin Putra Duha', 'admin', 'admin@bajuu.test', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$Vdv8OG7Rnzu59rYgQ7IUr.B1ROwi3FgMYn164uGuqdUqjk2lPbSt.', 'admin', 1, 0, '2026-11-23 11:28:55', '2026-12-20 12:08:15'),
(2, 'Fadil Ababil', 'manager', 'fadil@manajerflobiz.ac.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$BVKRRMADiRrMxI307FTt9u0/SMoKNBt3oLzm0qg/o8li83R4OWCn6', 'manager', 1, 0, '2026-11-23 11:28:55', '2026-12-15 17:16:07'),
(3, 'Herman', 'kasir', 'herman@kasirflobiz.ac.id', '081200000003', NULL, NULL, NULL, NULL, NULL, '$2y$10$xpOLvkTDljmX6/Wn0AtkP.Fo3n0Bzii07nUd2Gwe6O3jwk9Och1wq', 'kasir', 1, 0, '2026-11-23 11:28:55', '2026-12-20 12:32:00'),
(10, 'Andi Pratama', 'andi', 'andi@flobizmember.ac.id', '081310000010', 'HV9H+WP5, Jl. Lembah Raya, RT.02/RW.04, Tapos, Kec. Tapos, Kota Depok, Jawa Barat 16457', 'Jawa Barat', 'Kota Depok', 'Tapos', '32.76.10', '$2y$10$rayQTjczVOXX/2WtDoBRwOeyjhaBSb7NJPvJMpUX9B3zLyJlUFJT.', 'customer', 1, 0, '2026-11-23 11:28:55', '2026-12-08 19:43:32'),
(11, 'Budi Santoso', 'budi', 'budi@bajuu.test', '081310000011', NULL, NULL, NULL, NULL, NULL, '$2y$10$Uuk4mf8KqhtEOJCXsidjtuMFuMtTnm4nuz0U4nAk3rcUQFd6HkelG', 'customer', 1, 0, '2026-11-23 11:28:55', '2026-11-26 18:14:44'),
(12, 'Rizky Ramadhan', 'rizky', 'rizky@bajuu.test', '081310000012', NULL, NULL, NULL, NULL, NULL, '$2y$10$G.199iVxUfhQrg6EHrlxdOfli7PUNkpcmji9SaEY.PIdFYPOKLnUa', 'customer', 1, 0, '2026-11-23 11:28:55', '2026-11-26 18:14:44'),
(9128, 'Louis Hasashi Halim', 'louishasashi', 'louishasashi@memberflobiz.ac.id', '083150323263', 'Bukit Golf Riverside Jl. Residence 1 kav A8/5 New, RT.001/RW.002, Bugel, Kec. Karawaci, Kota Tangerang, Banten 15113', 'Banten', 'Kota Tangerang', 'Karawaci', '36.71.07', '$2y$10$YcCLxRIJwpjW8pKhbVWMXuDznQQj24SQkFGMl.cEelBCQ8AFxthVO', 'customer', 1, 89365, '2026-12-01 09:01:44', '2026-12-20 12:04:46'),
(9129, 'Ajid Sumbawa', 'ajidgudang', 'ajidsumbawa@flobizgudang.co.id', '081310000010', NULL, NULL, NULL, NULL, NULL, '$2y$10$.fGDXBAD06V1XVVmSh1DuOI37vklGQcHJOcK2Kkcz/RjcKfwNQjMy', 'gudang', 1, 0, '2026-12-01 09:27:25', '2026-12-15 16:55:26'),
(9165, 'niken permatasari', 'niken99_', 'niken@flobizmember.co.id', '085199674910', 'Bugel, Karawaci', NULL, NULL, NULL, NULL, '$2y$10$5wF2bKMopybKBV9oQuCdfe3k9mJigGFwhw7UN4gW35UxsIRGJlUn2', 'customer', 1, 0, '2026-12-02 13:40:08', NULL),
(9192, 'Rachman Maulana', 'rachmaul88_', 'rachmanmaulana99@memberflobiz.ac.id', '085692500625', 'Perumahan rumah rumahan', 'Banten', 'Kabupaten Tangerang', 'Rajeg', '36.03.11', '$2y$10$OcA9vmRMCV5/L8H2LUWb5u5De7z43knwpgMg4uYL0eMZ9OczHp3yC', 'customer', 1, 7120, '2026-12-06 15:04:43', '2026-12-14 17:05:20'),
(9193, 'Bunaya Ardik Saputra', 'nayard_', 'bunaya@memberflobiz.ac.id', '0895637394487', NULL, NULL, NULL, NULL, NULL, '$2y$10$MKqAYvvjBwG1O6x9vjpfSe8KYHktr6iAgm/4Tl8k65Q3MKmUyOw7W', 'customer', 1, 0, '2026-12-06 15:07:09', NULL),
(9194, 'Muhamad Reza Faurizky', 'reza11_', 'rezafaurizky@memberflobiz.ac.id', '0881025514785', 'dekat sd periuk', 'Banten', 'Kota Tangerang', 'Periuk', '36.71.08', '$2y$10$g9kt5hQbez.3HL4YFapx9e3Ks5kbayoXnkOAIVlH0YqT/02jvrhXu', 'customer', 1, 2605, '2026-12-06 15:10:02', '2026-12-20 12:44:34'),
(9195, 'Tiara', 'tiarakasir02_', 'tiara@kasirflobiz.ac.id', '081234567654', NULL, NULL, NULL, NULL, NULL, '$2y$10$B6Dk1q0C4QAU0.If68/0s.Ea1S6sRd63090qTG7kGrHO3KBqH.UoC', 'kasir', 1, 0, '2026-12-06 15:14:18', '2026-12-15 16:36:20'),
(99999, 'yon prasetyo', 'valrest08_', 'yon.prasetyo@flobizmember.ac.id', '087766554455', 'kampung anggur', 'Banten', 'Kota Tangerang', 'Ciledug', '36.71.06', '$2y$10$1ljV2g0dYbpn1IVYjyyYG.jnwyGy.D2cRWOMfuO6OY536VGMkTmGC', 'customer', 1, 0, '2026-12-09 14:03:02', NULL),
(100000, 'Étienne O\'Brien!', 'eo10_', 'etienne.obrien@flobizmember.ac.id', '086654332612', 'kp bayur kali rt 03/04 no.77', 'Banten', 'Kabupaten Tangerang', 'Sepatan Timur', '36.03.30', '$2y$10$7Bsf8OzTHz8OTzFDVQ8uDeQUvHTPodi8SAgPOy/w8uLAHVyI6TPy.', 'customer', 1, 0, '2026-12-09 14:05:19', '2026-12-09 14:06:42'),
(100001, 'aditya pratama', 'aditsukamieayam', 'aditya.pratama@flobizmember.ac.id', '087765369877', NULL, NULL, NULL, NULL, NULL, '$2y$10$dT6XCDlbN/JDV0Ms6LliWuZQYAEF8.kKXi3W5MjA0zWanYXlDFxby', 'customer', 1, 1428, '2026-12-09 14:09:49', '2026-12-14 19:44:04'),
(100002, 'muhammad adi setyawan', 'bangaleng1_', 'muhammad.adi.setyawan@flobizmember.ac.id', '0877325637', 'pasir awi, perumahan bonana', 'Banten', 'Kabupaten Tangerang', 'Pasar Kemis', '36.03.12', '$2y$10$OHofKrnn2EM6sANUjKSrLu/ynzAASz7RgSHZSvP4AR5Cw9OVktMsO', 'customer', 1, 26, '2026-12-09 14:11:23', '2026-12-20 12:08:24'),
(100003, 'Intan hayashi halim', 'intanimut_', 'intan.hayashi.halim@flobizmember.ac.id', '085521213655', 'Kampung bandan', 'Daerah Khusus Ibukota Jakarta', 'Kota Administrasi Jakarta Utara', 'Penjaringan', '31.72.01', '$2y$10$Q4Jrs.4tr2Milys8ng3NReQzcwXu6cfyORtJCOBxe4/V9SY.f85ay', 'customer', 1, 0, '2026-12-09 15:16:06', NULL),
(100004, 'James Carter', 'james.carter', 'james.carter@flobizstaff.co.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$1xCpjwEoL7US1ipY8RK8iOvnFn4VK2DGrfwGCggm0RNFpz9P8.Nla', 'sales', 1, 0, '2026-12-11 15:18:58', '2026-12-15 16:36:49'),
(100005, 'Emma Wilson', 'emma.wilson', 'emma.wilson@flobizstaff.co.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$.Yp0NsN8gu7Nuy0gnB/8qOuRTBWRfMApdbYkBIpjxuN0bxdHxNgM2', 'sales', 1, 0, '2026-12-11 15:18:58', '2026-12-11 15:39:19'),
(100006, 'Lucas Meyer', 'lucas.meyer', 'lucas.meyer@flobizstaff.co.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$dVohPg86W6fECn0cRsqcpej57.FFpJfDRVCs6mFdFNdBWyL2lw4NO', 'sales', 1, 0, '2026-12-11 15:18:58', '2026-12-15 17:13:15'),
(100007, 'Olivia Bennett', 'olivia.bennett', 'olivia.bennett@flobizstaff.co.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$fW8TUyl5MAHZykiB31t6buPqv7A8im5xY2FoNiX8gkiBgS426d.ym', 'marketing', 1, 0, '2026-12-11 15:18:58', '2026-12-15 16:36:41'),
(100008, 'Daniel Fischer', 'daniel.fischer', 'daniel.fischer@flobizstaff.co.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$bTNBmhrtRdqFaftqEqfDluvmtD0pWDe5lReqn0grFoqVPakFKH/2C', 'marketing', 1, 0, '2026-12-11 15:18:58', '2026-12-15 17:11:05'),
(100009, 'Sophie Laurent', 'sophie.laurent', 'sophie.laurent@flobizstaff.co.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$UlDaPv2LkAeYbObWDjYnueV2idjtEd3IXIVFreei8Li896B6d3FrO', 'marketing', 1, 0, '2026-12-11 15:18:58', NULL),
(100010, 'Ferdyan Wilson', 'ferdyanwilson', 'ferdyanwilson@flobizsales.ac.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$Rx9w9f7dJ0ua69dBrt9TWeLdfhUVwamHdxfT7CI1l5ghrMkdtOJM.', 'sales', 1, 0, '2026-12-15 17:15:14', '2026-12-15 17:15:40');

-- --------------------------------------------------------

--
-- Table structure for table `wilayah_kecamatan`
--

CREATE TABLE `wilayah_kecamatan` (
  `kode` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota_kode` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ongkir` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wilayah_kecamatan`
--

INSERT INTO `wilayah_kecamatan` (`kode`, `kota_kode`, `nama`, `ongkir`, `is_active`) VALUES
('31.71.01', '31.71', 'Gambir', NULL, 1),
('31.71.02', '31.71', 'Sawah Besar', NULL, 1),
('31.71.03', '31.71', 'Kemayoran', NULL, 1),
('31.71.04', '31.71', 'Senen', NULL, 1),
('31.71.05', '31.71', 'Cempaka Putih', NULL, 1),
('31.71.06', '31.71', 'Menteng', NULL, 1),
('31.71.07', '31.71', 'Tanah Abang', NULL, 1),
('31.71.08', '31.71', 'Johar Baru', NULL, 1),
('31.72.01', '31.72', 'Penjaringan', NULL, 1),
('31.72.02', '31.72', 'Tanjung Priok', NULL, 1),
('31.72.03', '31.72', 'Koja', NULL, 1),
('31.72.04', '31.72', 'Cilincing', NULL, 1),
('31.72.05', '31.72', 'Pademangan', NULL, 1),
('31.72.06', '31.72', 'Kelapa Gading', NULL, 1),
('31.73.01', '31.73', 'Cengkareng', NULL, 1),
('31.73.02', '31.73', 'Grogol Petamburan', NULL, 1),
('31.73.03', '31.73', 'Taman Sari', NULL, 1),
('31.73.04', '31.73', 'Tambora', NULL, 1),
('31.73.05', '31.73', 'Kebon Jeruk', NULL, 1),
('31.73.06', '31.73', 'Kalideres', NULL, 1),
('31.73.07', '31.73', 'Pal Merah', NULL, 1),
('31.73.08', '31.73', 'Kembangan', NULL, 1),
('31.74.01', '31.74', 'Tebet', NULL, 1),
('31.74.02', '31.74', 'Setiabudi', NULL, 1),
('31.74.03', '31.74', 'Mampang Prapatan', NULL, 1),
('31.74.04', '31.74', 'Pasar Minggu', NULL, 1),
('31.74.05', '31.74', 'Kebayoran Lama', NULL, 1),
('31.74.06', '31.74', 'Cilandak', NULL, 1),
('31.74.07', '31.74', 'Kebayoran Baru', NULL, 1),
('31.74.08', '31.74', 'Pancoran', NULL, 1),
('31.74.09', '31.74', 'Jagakarsa', NULL, 1),
('31.74.10', '31.74', 'Pesanggrahan', NULL, 1),
('31.75.01', '31.75', 'Matraman', NULL, 1),
('31.75.02', '31.75', 'Pulogadung', NULL, 1),
('31.75.03', '31.75', 'Jatinegara', NULL, 1),
('31.75.04', '31.75', 'Kramatjati', NULL, 1),
('31.75.05', '31.75', 'Pasar Rebo', NULL, 1),
('31.75.06', '31.75', 'Cakung', NULL, 1),
('31.75.07', '31.75', 'Duren Sawit', NULL, 1),
('31.75.08', '31.75', 'Makasar', NULL, 1),
('31.75.09', '31.75', 'Ciracas', NULL, 1),
('31.75.10', '31.75', 'Cipayung', NULL, 1),
('32.01.01', '32.01', 'Cibinong', NULL, 1),
('32.01.02', '32.01', 'Gunungputri', NULL, 1),
('32.01.03', '32.01', 'Citeureup', NULL, 1),
('32.01.04', '32.01', 'Sukaraja', NULL, 1),
('32.01.05', '32.01', 'Babakan Madang', NULL, 1),
('32.01.06', '32.01', 'Jonggol', NULL, 1),
('32.01.07', '32.01', 'Cileungsi', NULL, 1),
('32.01.08', '32.01', 'Cariu', NULL, 1),
('32.01.09', '32.01', 'Sukamakmur', NULL, 1),
('32.01.10', '32.01', 'Parung', NULL, 1),
('32.01.11', '32.01', 'Gunungsindur', NULL, 1),
('32.01.12', '32.01', 'Kemang', NULL, 1),
('32.01.13', '32.01', 'Bojonggede', NULL, 1),
('32.01.14', '32.01', 'Leuwiliang', NULL, 1),
('32.01.15', '32.01', 'Ciampea', NULL, 1),
('32.01.16', '32.01', 'Cibungbulang', NULL, 1),
('32.01.17', '32.01', 'Pamijahan', NULL, 1),
('32.01.18', '32.01', 'Rumpin', NULL, 1),
('32.01.19', '32.01', 'Jasinga', NULL, 1),
('32.01.20', '32.01', 'Parungpanjang', NULL, 1),
('32.01.21', '32.01', 'Nanggung', NULL, 1),
('32.01.22', '32.01', 'Cigudeg', NULL, 1),
('32.01.23', '32.01', 'Tenjo', NULL, 1),
('32.01.24', '32.01', 'Ciawi', NULL, 1),
('32.01.25', '32.01', 'Cisarua', NULL, 1),
('32.01.26', '32.01', 'Megamendung', NULL, 1),
('32.01.27', '32.01', 'Caringin', NULL, 1),
('32.01.28', '32.01', 'Cijeruk', NULL, 1),
('32.01.29', '32.01', 'Ciomas', NULL, 1),
('32.01.30', '32.01', 'Dramaga', NULL, 1),
('32.01.31', '32.01', 'Tamansari', NULL, 1),
('32.01.32', '32.01', 'Klapanunggal', NULL, 1),
('32.01.33', '32.01', 'Ciseeng', NULL, 1),
('32.01.34', '32.01', 'Rancabungur', NULL, 1),
('32.01.35', '32.01', 'Sukajaya', NULL, 1),
('32.01.36', '32.01', 'Tanjungsari', NULL, 1),
('32.01.37', '32.01', 'Tajurhalang', NULL, 1),
('32.01.38', '32.01', 'Cigombong', NULL, 1),
('32.01.39', '32.01', 'Leuwisadeng', NULL, 1),
('32.01.40', '32.01', 'Tenjolaya', NULL, 1),
('32.16.01', '32.16', 'Tarumajaya', NULL, 1),
('32.16.02', '32.16', 'Babelan', NULL, 1),
('32.16.03', '32.16', 'Sukawangi', NULL, 1),
('32.16.04', '32.16', 'Tambelang', NULL, 1),
('32.16.05', '32.16', 'Tambun Utara', NULL, 1),
('32.16.06', '32.16', 'Tambun Selatan', NULL, 1),
('32.16.07', '32.16', 'Cibitung', NULL, 1),
('32.16.08', '32.16', 'Cikarang Barat', NULL, 1),
('32.16.09', '32.16', 'Cikarang Utara', NULL, 1),
('32.16.10', '32.16', 'Karang Bahagia', NULL, 1),
('32.16.11', '32.16', 'Cikarang Timur', NULL, 1),
('32.16.12', '32.16', 'Kedung Waringin', NULL, 1),
('32.16.13', '32.16', 'Pebayuran', NULL, 1),
('32.16.14', '32.16', 'Sukakarya', NULL, 1),
('32.16.15', '32.16', 'Sukatani', NULL, 1),
('32.16.16', '32.16', 'Cabangbungin', NULL, 1),
('32.16.17', '32.16', 'Muaragembong', NULL, 1),
('32.16.18', '32.16', 'Setu', NULL, 1),
('32.16.19', '32.16', 'Cikarang Selatan', NULL, 1),
('32.16.20', '32.16', 'Cikarang Pusat', NULL, 1),
('32.16.21', '32.16', 'Serang Baru', NULL, 1),
('32.16.22', '32.16', 'Cibarusah', NULL, 1),
('32.16.23', '32.16', 'Bojongmangu', NULL, 1),
('32.71.01', '32.71', 'Bogor Selatan', NULL, 1),
('32.71.02', '32.71', 'Bogor Timur', NULL, 1),
('32.71.03', '32.71', 'Bogor Tengah', NULL, 1),
('32.71.04', '32.71', 'Bogor Barat', NULL, 1),
('32.71.05', '32.71', 'Bogor Utara', NULL, 1),
('32.71.06', '32.71', 'Tanah Sareal', NULL, 1),
('32.75.01', '32.75', 'Bekasi Timur', NULL, 1),
('32.75.02', '32.75', 'Bekasi Barat', NULL, 1),
('32.75.03', '32.75', 'Bekasi Utara', NULL, 1),
('32.75.04', '32.75', 'Bekasi Selatan', NULL, 1),
('32.75.05', '32.75', 'Rawalumbu', NULL, 1),
('32.75.06', '32.75', 'Medansatria', NULL, 1),
('32.75.07', '32.75', 'Bantargebang', NULL, 1),
('32.75.08', '32.75', 'Pondokgede', NULL, 1),
('32.75.09', '32.75', 'Jatiasih', NULL, 1),
('32.75.10', '32.75', 'Jatisampurna', NULL, 1),
('32.75.11', '32.75', 'Mustikajaya', NULL, 1),
('32.75.12', '32.75', 'Pondokmelati', NULL, 1),
('32.76.01', '32.76', 'Pancoran Mas', NULL, 1),
('32.76.02', '32.76', 'Cimanggis', NULL, 1),
('32.76.03', '32.76', 'Sawangan', NULL, 1),
('32.76.04', '32.76', 'Limo', NULL, 1),
('32.76.05', '32.76', 'Sukmajaya', NULL, 1),
('32.76.06', '32.76', 'Beji', NULL, 1),
('32.76.07', '32.76', 'Cipayung', NULL, 1),
('32.76.08', '32.76', 'Cilodong', NULL, 1),
('32.76.09', '32.76', 'Cinere', NULL, 1),
('32.76.10', '32.76', 'Tapos', NULL, 1),
('32.76.11', '32.76', 'Bojongsari', NULL, 1),
('36.03.01', '36.03', 'Balaraja', NULL, 1),
('36.03.02', '36.03', 'Jayanti', NULL, 1),
('36.03.03', '36.03', 'Tigaraksa', NULL, 1),
('36.03.04', '36.03', 'Jambe', NULL, 1),
('36.03.05', '36.03', 'Cisoka', NULL, 1),
('36.03.06', '36.03', 'Kresek', NULL, 1),
('36.03.07', '36.03', 'Kronjo', NULL, 1),
('36.03.08', '36.03', 'Mauk', NULL, 1),
('36.03.09', '36.03', 'Kemiri', NULL, 1),
('36.03.10', '36.03', 'Sukadiri', NULL, 1),
('36.03.11', '36.03', 'Rajeg', NULL, 1),
('36.03.12', '36.03', 'Pasar Kemis', NULL, 1),
('36.03.13', '36.03', 'Teluknaga', NULL, 1),
('36.03.14', '36.03', 'Kosambi', NULL, 1),
('36.03.15', '36.03', 'Pakuhaji', NULL, 1),
('36.03.16', '36.03', 'Sepatan', NULL, 1),
('36.03.17', '36.03', 'Curug', NULL, 1),
('36.03.18', '36.03', 'Cikupa', NULL, 1),
('36.03.19', '36.03', 'Panongan', NULL, 1),
('36.03.20', '36.03', 'Legok', NULL, 1),
('36.03.22', '36.03', 'Pagedangan', NULL, 1),
('36.03.23', '36.03', 'Cisauk', NULL, 1),
('36.03.27', '36.03', 'Sukamulya', NULL, 1),
('36.03.28', '36.03', 'Kelapa Dua', NULL, 1),
('36.03.29', '36.03', 'Sindang Jaya', NULL, 1),
('36.03.30', '36.03', 'Sepatan Timur', NULL, 1),
('36.03.31', '36.03', 'Solear', NULL, 1),
('36.03.32', '36.03', 'Gunung Kaler', NULL, 1),
('36.03.33', '36.03', 'Mekar Baru', NULL, 1),
('36.71.01', '36.71', 'Tangerang', NULL, 1),
('36.71.02', '36.71', 'Jatiuwung', NULL, 1),
('36.71.03', '36.71', 'Batuceper', NULL, 1),
('36.71.04', '36.71', 'Benda', NULL, 1),
('36.71.05', '36.71', 'Cipondoh', NULL, 1),
('36.71.06', '36.71', 'Ciledug', NULL, 1),
('36.71.07', '36.71', 'Karawaci', NULL, 1),
('36.71.08', '36.71', 'Periuk', NULL, 1),
('36.71.09', '36.71', 'Cibodas', NULL, 1),
('36.71.10', '36.71', 'Neglasari', NULL, 1),
('36.71.11', '36.71', 'Pinang', NULL, 1),
('36.71.12', '36.71', 'Karang Tengah', NULL, 1),
('36.71.13', '36.71', 'Larangan', NULL, 1),
('36.74.01', '36.74', 'Serpong', NULL, 1),
('36.74.02', '36.74', 'Serpong Utara', NULL, 1),
('36.74.03', '36.74', 'Pondok Aren', NULL, 1),
('36.74.04', '36.74', 'Ciputat', NULL, 1),
('36.74.05', '36.74', 'Ciputat Timur', NULL, 1),
('36.74.06', '36.74', 'Pamulang', NULL, 1),
('36.74.07', '36.74', 'Setu', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `wilayah_kota`
--

CREATE TABLE `wilayah_kota` (
  `kode` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provinsi_kode` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ongkir` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wilayah_kota`
--

INSERT INTO `wilayah_kota` (`kode`, `provinsi_kode`, `nama`, `ongkir`, `is_active`) VALUES
('31.71', '31', 'Kota Administrasi Jakarta Pusat', 15000, 1),
('31.72', '31', 'Kota Administrasi Jakarta Utara', 15000, 1),
('31.73', '31', 'Kota Administrasi Jakarta Barat', 15000, 1),
('31.74', '31', 'Kota Administrasi Jakarta Selatan', 15000, 1),
('31.75', '31', 'Kota Administrasi Jakarta Timur', 15000, 1),
('32.01', '32', 'Kabupaten Bogor', 25000, 1),
('32.16', '32', 'Kabupaten Bekasi', 25000, 1),
('32.71', '32', 'Kota Bogor', 20000, 1),
('32.75', '32', 'Kota Bekasi', 20000, 1),
('32.76', '32', 'Kota Depok', 20000, 1),
('36.03', '36', 'Kabupaten Tangerang', 25000, 1),
('36.71', '36', 'Kota Tangerang', 20000, 1),
('36.74', '36', 'Kota Tangerang Selatan', 20000, 1);

-- --------------------------------------------------------

--
-- Table structure for table `wilayah_provinsi`
--

CREATE TABLE `wilayah_provinsi` (
  `kode` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wilayah_provinsi`
--

INSERT INTO `wilayah_provinsi` (`kode`, `nama`) VALUES
('31', 'Daerah Khusus Ibukota Jakarta'),
('32', 'Jawa Barat'),
('36', 'Banten');

-- --------------------------------------------------------

--
-- Structure for view `product_variants`
--
DROP TABLE IF EXISTS `product_variants`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `product_variants`  AS SELECT `product_sizes`.`product_id` AS `product_id`, `product_sizes`.`size` AS `size`, `product_sizes`.`stock` AS `stock` FROM `product_sizes``product_sizes`  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggaran_bahan`
--
ALTER TABLE `anggaran_bahan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_anggaran_periode` (`periode`);

--
-- Indexes for table `anggaran_pos`
--
ALTER TABLE `anggaran_pos`
  ADD PRIMARY KEY (`periode`,`pos`);

--
-- Indexes for table `anggaran_utama`
--
ALTER TABLE `anggaran_utama`
  ADD PRIMARY KEY (`periode`);

--
-- Indexes for table `aset`
--
ALTER TABLE `aset`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_aset_kode` (`kode`),
  ADD KEY `idx_aset_kategori` (`kategori`);

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bahan_baku_nama` (`nama`);

--
-- Indexes for table `belanja_bahan`
--
ALTER TABLE `belanja_bahan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_belanja_bahan_kode` (`kode`),
  ADD KEY `idx_belanja_supplier` (`supplier_id`),
  ADD KEY `idx_belanja_bahan` (`bahan_baku_id`),
  ADD KEY `idx_belanja_status` (`status`);

--
-- Indexes for table `biaya`
--
ALTER TABLE `biaya`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_biaya_kode` (`kode`),
  ADD KEY `idx_biaya_tanggal` (`tanggal`),
  ADD KEY `idx_biaya_kategori` (`kategori_id`);

--
-- Indexes for table `cashier_shifts`
--
ALTER TABLE `cashier_shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_shifts_user` (`user_id`,`opened_at`),
  ADD KEY `idx_shifts_status` (`status`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_categories_slug` (`slug`);

--
-- Indexes for table `ekspedisi`
--
ALTER TABLE `ekspedisi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ekspedisi_nama` (`nama`);

--
-- Indexes for table `hutang_piutang`
--
ALTER TABLE `hutang_piutang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hp_kode` (`kode`),
  ADD KEY `idx_hp_jenis` (`jenis`),
  ADD KEY `idx_hp_jatuh_tempo` (`jatuh_tempo`);

--
-- Indexes for table `insentif_staf`
--
ALTER TABLE `insentif_staf`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_insentif_periode_user` (`periode`,`user_id`),
  ADD KEY `idx_insentif_periode` (`periode`);

--
-- Indexes for table `kampanye`
--
ALTER TABLE `kampanye`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_kampanye_kode` (`kode`),
  ADD KEY `idx_kampanye_status` (`status`),
  ADD KEY `idx_kampanye_mulai` (`mulai`);

--
-- Indexes for table `kampanye_biaya`
--
ALTER TABLE `kampanye_biaya`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_biaya_kampanye` (`kampanye_id`);

--
-- Indexes for table `kategori_biaya`
--
ALTER TABLE `kategori_biaya`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_kategori_biaya_nama` (`nama`);

--
-- Indexes for table `konten_sosmed`
--
ALTER TABLE `konten_sosmed`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_konten_jadwal` (`jadwal`),
  ADD KEY `idx_konten_status` (`status`);

--
-- Indexes for table `login_throttle`
--
ALTER TABLE `login_throttle`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_throttle` (`identifier`,`ip`);

--
-- Indexes for table `media_reklame`
--
ALTER TABLE `media_reklame`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_reklame_kode` (`kode`);

--
-- Indexes for table `mutasi_rekening`
--
ALTER TABLE `mutasi_rekening`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_mutasi_kode` (`kode`),
  ADD KEY `idx_mutasi_rekening` (`rekening_id`),
  ADD KEY `idx_mutasi_tanggal` (`tanggal`),
  ADD KEY `idx_mutasi_sumber_ref` (`sumber`,`ref_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_orders_code` (`code`),
  ADD KEY `idx_orders_user` (`user_id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_ekspedisi` (`ekspedisi_id`),
  ADD KEY `idx_orders_kasir` (`kasir_id`),
  ADD KEY `idx_orders_selesai_at` (`selesai_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_items_order` (`order_id`),
  ADD KEY `idx_items_product` (`product_id`);

--
-- Indexes for table `pembayaran_hp`
--
ALTER TABLE `pembayaran_hp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_php_hp` (`hp_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_products_sku` (`sku`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_active` (`is_active`),
  ADD KEY `idx_products_bahan_baku` (`bahan_baku_id`);

--
-- Indexes for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD PRIMARY KEY (`product_id`,`size`);

--
-- Indexes for table `produksi`
--
ALTER TABLE `produksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_produksi_kode` (`kode`),
  ADD KEY `idx_produksi_product` (`product_id`),
  ADD KEY `idx_produksi_status` (`status`);

--
-- Indexes for table `produksi_item`
--
ALTER TABLE `produksi_item`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_produksi_item_size` (`produksi_id`,`size`),
  ADD KEY `idx_produksi_item_prod` (`produksi_id`);

--
-- Indexes for table `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_promos_code` (`code`),
  ADD KEY `idx_promos_active` (`is_active`,`ends_at`);

--
-- Indexes for table `rekening_bank`
--
ALTER TABLE `rekening_bank`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_rekening_nama` (`nama`);

--
-- Indexes for table `rekening_metode`
--
ALTER TABLE `rekening_metode`
  ADD PRIMARY KEY (`metode`);

--
-- Indexes for table `rekonsiliasi_bank`
--
ALTER TABLE `rekonsiliasi_bank`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_rekon_rekening_tanggal` (`rekening_id`,`tanggal`),
  ADD KEY `idx_rekon_tanggal` (`tanggal`),
  ADD KEY `idx_rekon_rekening` (`rekening_id`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_returns_no` (`return_no`),
  ADD KEY `idx_returns_order` (`order_id`),
  ADD KEY `idx_returns_type` (`type`,`created_at`),
  ADD KEY `fk_returns_item` (`order_item_id`),
  ADD KEY `fk_returns_product` (`product_id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role`,`permission`);

--
-- Indexes for table `sosmed_akun`
--
ALTER TABLE `sosmed_akun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sosmed_akun` (`platform`,`handle`);

--
-- Indexes for table `sosmed_metrik`
--
ALTER TABLE `sosmed_metrik`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sosmed_metrik` (`akun_id`,`tanggal`);

--
-- Indexes for table `stock_audits`
--
ALTER TABLE `stock_audits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_variant` (`product_id`,`size`),
  ADD KEY `idx_audit_status` (`status`);

--
-- Indexes for table `store_settings`
--
ALTER TABLE `store_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `strategi_marketing`
--
ALTER TABLE `strategi_marketing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_supplier_bahan_baku` (`bahan_baku_id`);

--
-- Indexes for table `target_penjualan`
--
ALTER TABLE `target_penjualan`
  ADD PRIMARY KEY (`periode`);

--
-- Indexes for table `template_biaya`
--
ALTER TABLE `template_biaya`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_template_biaya_nama` (`nama`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- Indexes for table `wilayah_kecamatan`
--
ALTER TABLE `wilayah_kecamatan`
  ADD PRIMARY KEY (`kode`),
  ADD KEY `idx_wilayah_kecamatan_kota` (`kota_kode`);

--
-- Indexes for table `wilayah_kota`
--
ALTER TABLE `wilayah_kota`
  ADD PRIMARY KEY (`kode`),
  ADD KEY `idx_wilayah_kota_provinsi` (`provinsi_kode`);

--
-- Indexes for table `wilayah_provinsi`
--
ALTER TABLE `wilayah_provinsi`
  ADD PRIMARY KEY (`kode`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggaran_bahan`
--
ALTER TABLE `anggaran_bahan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `aset`
--
ALTER TABLE `aset`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `belanja_bahan`
--
ALTER TABLE `belanja_bahan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `biaya`
--
ALTER TABLE `biaya`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `cashier_shifts`
--
ALTER TABLE `cashier_shifts`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `ekspedisi`
--
ALTER TABLE `ekspedisi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `hutang_piutang`
--
ALTER TABLE `hutang_piutang`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `insentif_staf`
--
ALTER TABLE `insentif_staf`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `kampanye`
--
ALTER TABLE `kampanye`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kampanye_biaya`
--
ALTER TABLE `kampanye_biaya`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kategori_biaya`
--
ALTER TABLE `kategori_biaya`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `konten_sosmed`
--
ALTER TABLE `konten_sosmed`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `login_throttle`
--
ALTER TABLE `login_throttle`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `media_reklame`
--
ALTER TABLE `media_reklame`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mutasi_rekening`
--
ALTER TABLE `mutasi_rekening`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9268;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=311;

--
-- AUTO_INCREMENT for table `pembayaran_hp`
--
ALTER TABLE `pembayaran_hp`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `produksi`
--
ALTER TABLE `produksi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `produksi_item`
--
ALTER TABLE `produksi_item`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `promos`
--
ALTER TABLE `promos`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rekening_bank`
--
ALTER TABLE `rekening_bank`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rekonsiliasi_bank`
--
ALTER TABLE `rekonsiliasi_bank`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `sosmed_akun`
--
ALTER TABLE `sosmed_akun`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sosmed_metrik`
--
ALTER TABLE `sosmed_metrik`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `stock_audits`
--
ALTER TABLE `stock_audits`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=958;

--
-- AUTO_INCREMENT for table `strategi_marketing`
--
ALTER TABLE `strategi_marketing`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `template_biaya`
--
ALTER TABLE `template_biaya`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100011;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `belanja_bahan`
--
ALTER TABLE `belanja_bahan`
  ADD CONSTRAINT `fk_belanja_bahan` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_belanja_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `cashier_shifts`
--
ALTER TABLE `cashier_shifts`
  ADD CONSTRAINT `fk_shifts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD CONSTRAINT `fk_sizes_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `produksi_item`
--
ALTER TABLE `produksi_item`
  ADD CONSTRAINT `fk_produksi_item` FOREIGN KEY (`produksi_id`) REFERENCES `produksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `fk_returns_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_returns_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_returns_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `stock_audits`
--
ALTER TABLE `stock_audits`
  ADD CONSTRAINT `fk_audit_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `supplier`
--
ALTER TABLE `supplier`
  ADD CONSTRAINT `fk_supplier_bahan_baku` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `wilayah_kecamatan`
--
ALTER TABLE `wilayah_kecamatan`
  ADD CONSTRAINT `fk_wilayah_kecamatan_kota` FOREIGN KEY (`kota_kode`) REFERENCES `wilayah_kota` (`kode`) ON UPDATE CASCADE;

--
-- Constraints for table `wilayah_kota`
--
ALTER TABLE `wilayah_kota`
  ADD CONSTRAINT `fk_wilayah_kota_provinsi` FOREIGN KEY (`provinsi_kode`) REFERENCES `wilayah_provinsi` (`kode`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

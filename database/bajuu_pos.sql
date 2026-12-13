-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 09, 2026 at 02:34 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

--
-- Cara impor ke database KOSONG:
-- 1. Buat database kosong dengan charset utf8mb4 (utf8mb4_unicode_ci).
-- 2. Pilih database tersebut di phpMyAdmin/klien SQL, lalu impor file ini.
-- File ini hanya berisi tabel dan data; tidak membuat atau memilih database
-- sendiri, dan tidak memuat akun uji.
--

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

--
-- Dumping data for table `anggaran_bahan`
--

INSERT INTO `anggaran_bahan` (`id`, `periode`, `jumlah`, `catatan`, `diatur_oleh`, `updated_at`) VALUES
(1, '2026-12', 250000000, 'anggaran belanja bahan baku, dan biaya produksi', 1, '2026-12-09 08:54:12');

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
(1, 'Katun Combed 24s', 'Katun', 'meter', '22.00', 1, '2026-12-07 01:24:44'),
(2, 'Katun Combed 30s', 'Katun', 'meter', '300.00', 1, '2026-12-07 01:24:44'),
(3, 'Katun Oxford', 'Katun', 'meter', '141.40', 1, '2026-12-07 01:24:44'),
(4, 'Katun Linen', 'Linen', 'meter', '1840.00', 1, '2026-12-07 01:24:44'),
(5, 'Flanel', 'Flanel', 'meter', '90.00', 1, '2026-12-07 01:24:44'),
(6, 'Denim Selvedge 14oz', 'Denim', 'meter', '300.00', 1, '2026-12-07 01:24:44'),
(7, 'Twill Chino', 'Twill', 'meter', '1000.00', 1, '2026-12-07 01:24:44'),
(8, 'Ripstop', 'Ripstop', 'meter', '750.00', 1, '2026-12-07 01:24:44'),
(9, 'Fleece Cotton', 'Fleece', 'meter', '642.50', 1, '2026-12-07 01:24:44'),
(10, 'Baby Terry', 'Terry', 'meter', '600.00', 1, '2026-12-07 01:24:44'),
(11, 'Wool Blend', 'Wool', 'meter', '300.00', 1, '2026-12-07 01:27:40'),
(12, 'Katun Combed Reguler', 'Katun', 'meter', '300.00', 1, '2026-12-07 01:47:23');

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
(1, 'PB-261201-0001', 1, 1, '100.00', 32000, 3200000, 'diterima', 'Isi ulang awal katun combed', 1, '2026-12-01', '2026-12-01 10:00:00', '2026-12-01 09:00:00'),
(2, 'PB-261205-0001', 3, 3, '50.00', 38500, 1925000, 'diterima', 'Pesanan oxford untuk produksi', 1, '2026-12-05', '2026-12-09 07:38:13', '2026-12-05 09:30:00'),
(3, 'PB-261203-0001', 5, 5, '30.00', 45000, 1350000, 'batal', 'Dibatalkan, ganti spesifikasi', 1, '2026-12-03', NULL, '2026-12-03 14:00:00'),
(4, 'PB-261209-0165', 7, 7, '1000.00', 41000, 41000000, 'diterima', 'pilih kualitas terbaik', 1, '2026-12-09', '2026-12-09 07:38:02', '2026-12-09 07:37:49'),
(5, 'PB-261209-8263', 5, 5, '90.00', 45000, 4050000, 'diterima', NULL, 1, '2026-12-09', '2026-12-09 07:39:20', '2026-12-09 07:39:12'),
(6, 'PB-261209-1079', 4, 4, '1800.00', 42000, 75600000, 'diterima', NULL, 1, '2026-12-09', '2026-12-09 07:41:47', '2026-12-09 07:41:40'),
(7, 'PB-261209-8593', 9, 12, '1000.00', 35500, 35500000, 'batal', NULL, 1, '2026-12-09', NULL, '2026-12-09 07:42:28'),
(8, 'PB-261209-8061', 10, 10, '600.00', 55000, 33000000, 'diterima', 'saya butuh bahan ini di 5 jam dari sekarang', 1, '2026-12-09', '2026-12-09 07:53:25', '2026-12-09 07:53:19'),
(9, 'PB-261209-6835', 8, 8, '750.00', 39500, 29625000, 'diterima', NULL, 1, '2026-12-09', '2026-12-09 07:54:23', '2026-12-09 07:54:16'),
(10, 'PB-261209-7204', 11, 9, '500.00', 44000, 22000000, 'diterima', NULL, 1, '2026-12-09', '2026-12-09 08:13:46', '2026-12-09 08:13:41'),
(11, 'PB-261209-9803', 4, 4, '40.00', 42000, 1680000, 'diterima', NULL, 1, '2026-12-09', '2026-12-09 08:56:22', '2026-12-09 08:56:15'),
(12, 'PB-261209-1387', 12, 3, '140.00', 45000, 6300000, 'diterima', NULL, 1, '2026-12-09', '2026-12-09 08:58:41', '2026-12-09 08:58:26'),
(13, 'PB-261209-8942', 1, 1, '17.00', 32000, 544000, 'batal', NULL, 1, '2026-12-09', NULL, '2026-12-09 09:02:14');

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

--
-- Dumping data for table `cashier_shifts`
--

INSERT INTO `cashier_shifts` (`id`, `user_id`, `user_name`, `opening_cash`, `closing_cash`, `total_sales`, `opened_at`, `closed_at`, `status`) VALUES
(3, 1, 'Administrator', '45000000', NULL, '0', '2026-11-23 11:41:56', NULL, 'open');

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
(6, 'SiCepat', 'reguler', 'luar', '021-50200050', 1, '2026-12-08 19:32:11');

-- 016 DATA DUMMY / referensi ekspedisi (idempoten). Dilewati: JNE Express, J&T Express, SiCepat Ekspres, Lalamove Indonesia (varian existing).
INSERT IGNORE INTO `ekspedisi` (`id`, `nama`, `jenis`, `zona`, `kontak`, `is_active`, `created_at`) VALUES
(7, 'Pos Indonesia', 'reguler', 'luar', NULL, 1, '2026-12-09 00:00:00'),
(8, 'TIKI', 'reguler', 'luar', NULL, 1, '2026-12-09 00:00:00'),
(9, 'Anteraja', 'reguler', 'luar', NULL, 1, '2026-12-09 00:00:00'),
(10, 'Wahana Prestasi Logistik', 'reguler', 'luar', NULL, 1, '2026-12-09 00:00:00'),
(11, 'Lion Parcel', 'reguler', 'luar', NULL, 1, '2026-12-09 00:00:00'),
(12, 'Ninja Xpress', 'reguler', 'luar', NULL, 1, '2026-12-09 00:00:00'),
(13, 'ID Express', 'reguler', 'luar', NULL, 1, '2026-12-09 00:00:00'),
(14, 'SAP Express', 'reguler', 'luar', NULL, 1, '2026-12-09 00:00:00'),
(15, 'Paxel', 'instan', 'semua', NULL, 1, '2026-12-09 00:00:00'),
(16, 'KirimAja', 'reguler', 'jabodetabek', NULL, 1, '2026-12-09 00:00:00'),
(17, 'JDL Express Indonesia', 'reguler', 'luar', NULL, 1, '2026-12-09 00:00:00'),
(18, 'BES Paket', 'reguler', 'jabodetabek', NULL, 1, '2026-12-09 00:00:00');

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
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `code`, `user_id`, `customer_name`, `phone`, `order_type`, `table_no`, `address`, `address_province`, `address_city`, `address_district`, `address_region_code`, `notes`, `payment_method`, `ekspedisi_id`, `no_resi`, `dikirim_at`, `items_total`, `base_fee`, `delivery_fee`, `discount`, `total`, `points_awarded`, `status`, `created_at`) VALUES
(9119, 'INV-261201-1DSTVF', 10, 'Andi Pratama', '081310000010', 'delivery', NULL, 'Kp Tanah Gocap', NULL, NULL, NULL, NULL, '', 'qris', NULL, NULL, NULL, '239000', '0', '15000', '47800', '206200', 0, 'batal', '2026-12-01 04:22:59'),
(9150, 'INV-261201-CN890D', 9128, 'Louis Hasashi Halim', '083150323263', 'instore', NULL, '', NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '239000', '0', '0', '47800', '191200', 0, 'selesai', '2026-12-01 09:10:07'),
(9151, 'INV-261201-CXBMSK', 9128, 'Louis Hasashi Halim', '083150323263', 'instore', NULL, 'Kp Tanah Gocap', NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '119000', '0', '0', '0', '119000', 11, 'selesai', '2026-12-01 09:11:31'),
(9156, 'INV-261201-C2NRWF', 9128, 'Louis Hasashi Halim', '083150323263', 'delivery', NULL, 'Bugel, Karawaci', NULL, NULL, NULL, NULL, 'Saya letakan di teras, atau dititip ke tetangga', 'kasir', NULL, NULL, NULL, '302000', '0', '15000', '0', '317000', 31, 'selesai', '2026-12-01 09:48:48'),
(9157, 'INV-261201-SUOKU3', 9128, 'Louis Hasashi Halim', '083150323263', 'delivery', NULL, 'Bugel, Karawaci', NULL, NULL, NULL, NULL, 'tolong dibungkus rapih, bungkus pakai papan awowowowkwowko', 'kasir', NULL, NULL, NULL, '345500', '0', '15000', '0', '360500', 36, 'selesai', '2026-12-01 09:52:54'),
(9158, 'INV-261201-H7LQGR', NULL, 'Ajeng Purnawaningsih', '089352625127', 'pickup', NULL, '', NULL, NULL, NULL, NULL, 'jam 5 sore saya ambil', 'kasir', NULL, NULL, NULL, '176500', '0', '0', '0', '176500', 0, 'menunggu_konfirmasi', '2026-12-01 09:56:12'),
(9159, 'INV-261201-R74HZV', NULL, 'Jensen Pratama Putin', '083145266273', 'pickup', NULL, '', NULL, NULL, NULL, NULL, 'jam 3 sore saya ambil, itu pun kalau inget awoawowowkowkowkowkowk', 'kasir', NULL, NULL, NULL, '876000', '0', '0', '0', '876000', 0, 'menunggu_konfirmasi', '2026-12-01 10:01:42'),
(9174, 'INV-261202-WTVG2E', NULL, 'bunaya', '0826356362', 'delivery', NULL, 'kampung ceria bahagia sejahtera', NULL, NULL, NULL, NULL, 'tolong dibungkus yang rapih', 'kasir', NULL, NULL, NULL, '169000', '0', '15000', '0', '184000', 0, 'menunggu_konfirmasi', '2026-12-02 12:31:38'),
(9176, 'INV-261202-2M5UBJ', NULL, 'Andi Pratama', '081310000010', 'pickup', NULL, '', NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '353000', '0', '0', '0', '353000', 0, 'menunggu_konfirmasi', '2026-12-02 13:35:34'),
(9177, 'INV-261202-KUWARU', 9165, 'niken permatasari', '085199674910', 'delivery', NULL, 'Bugel, Karawaci', NULL, NULL, NULL, NULL, 'bungkus rapih...', 'kasir', NULL, NULL, NULL, '489000', '0', '15000', '50000', '454000', 0, 'menunggu_konfirmasi', '2026-12-02 13:42:22'),
(9225, 'INV-261205-MWYCHT', NULL, 'nadrian', '081234567898', 'instore', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '167000', '0', '0', '0', '167000', 0, 'menunggu_konfirmasi', '2026-12-05 11:33:36'),
(9226, 'INV-261205-JYZAOG', NULL, 'Nur Fitri', '0895675455434', 'delivery', NULL, 'kampung bayur', 'Banten', 'Kabupaten Tangerang', 'Sepatan Timur', '36.03.30', '', 'kasir', NULL, NULL, NULL, '135000', '0', '25000', '0', '160000', 0, 'menunggu_konfirmasi', '2026-12-05 12:31:04'),
(9227, 'INV-261206-CNIVBJ', NULL, 'Nur maya', '089567357822', 'delivery', NULL, 'apart city park, nomor 112', 'Daerah Khusus Ibukota Jakarta', 'Kota Administrasi Jakarta Barat', 'Cengkareng', '31.73.01', 'tolong dibungkus rapih, dan dititip di post satpam, kalau satpam nya macem2 TONJOK aja.', 'kasir', NULL, NULL, NULL, '489000', '0', '15000', '0', '504000', 0, 'menunggu_konfirmasi', '2026-12-06 15:22:39'),
(9228, 'INV-261206-4DT0AG', NULL, 'Azzi Jolay', '087766554433', 'instore', NULL, '', '', '', '', NULL, 'tolong bungkus yang rapih', 'kasir', NULL, NULL, NULL, '438000', '0', '0', '0', '438000', 0, 'menunggu_konfirmasi', '2026-12-06 15:31:46'),
(9229, 'INV-261206-65HQSW', NULL, 'Hansen Vendi Agus', '09887868686', 'delivery', NULL, 'Bugel, deket global', 'Banten', 'Kota Tangerang', 'Karawaci', '36.71.07', 'Langusng lempar aja dijalan', 'kasir', NULL, NULL, NULL, '218330500', '0', '20000', '0', '218350500', 0, 'selesai', '2026-12-06 15:34:39'),
(9230, 'INV-261206-B3VH8N', NULL, 'Manan', '0876654543', 'delivery', NULL, 'Kampung Bakso Malang', 'Jawa timur', 'Kota Malang', 'Sukuarek', NULL, 'Bagiin ke orang2 dijalan', 'kasir', NULL, NULL, NULL, '19768000', '0', '40000', '0', '19808000', 0, 'menunggu_konfirmasi', '2026-12-06 15:41:35'),
(9231, 'INV-261206-ZEMJBG', 9128, 'Louis Hasashi Halim', '083150323263', 'delivery', NULL, 'Kp bayur rawa lele', 'Banten', 'Kota Tangerang', 'Karawaci', '36.71.07', 'lempar aja ke teras, nanti saya nyadar kok, nyadar kalau dia lebih suka sama yang lain.', 'kasir', 2, '91271237236196239', '2026-12-08 19:38:03', '1204500', '0', '20000', '0', '1224500', 122, 'selesai', '2026-12-06 15:51:38'),
(9232, 'INV-261206-EQWRKV', 9192, 'Rachman Maulana', '085692500625', 'delivery', NULL, 'Perumahan rumah rumahan', 'Banten', 'Kabupaten Tangerang', 'Rajeg', '36.03.11', 'Titipin ke tetangga saya, nama nya bu surti, hati-hati bu surti suka gigit', 'kasir', NULL, NULL, NULL, '2118000', '0', '25000', '50000', '2093000', 0, 'menunggu_konfirmasi', '2026-12-06 16:19:37'),
(9233, 'INV-261206-EFDNX7', 9192, 'Rachman Maulana', '085692500625', 'delivery', NULL, 'perumahan rajeg ahay', NULL, NULL, NULL, NULL, 'jangan suka melet2 ke saya ya rachman, saya risih', 'kasir', NULL, NULL, NULL, '378000', '0', '0', '0', '378000', 0, 'menunggu_konfirmasi', '2026-12-06 18:44:02'),
(9234, 'INV-261206-6JAPFA', NULL, 'Pelanggan Kasir', '081200000000', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '239000', '0', '0', '0', '239000', 0, 'selesai', '2026-12-06 19:05:36'),
(9235, 'INV-261206-IGSXOU', NULL, 'Pelanggan Kasir', '081200000000', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '189000', '0', '0', '0', '189000', 0, 'selesai', '2026-12-06 19:06:19'),
(9236, 'INV-261206-SXCUVK', 9128, 'Louis Hasashi Halim', '083150323263', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '1588500', '0', '0', '0', '1588500', 158, 'selesai', '2026-12-06 19:09:11'),
(9237, 'INV-261206-0WBFT3', 9192, 'Rachman Maulana', '085692500625', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '219000', '0', '0', '0', '219000', 21, 'selesai', '2026-12-06 19:11:08'),
(9238, 'INV-261206-VJHTMH', NULL, 'Pelanggan Kasir', '081200000000', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, '', 'kasir', NULL, NULL, NULL, '239000', '0', '0', '0', '239000', 0, 'selesai', '2026-12-06 19:12:11'),
(9239, 'INV-261206-E5PXH8', 10, 'Andi Pratama', '081310000010', 'instore', NULL, NULL, NULL, NULL, NULL, NULL, 'datang lagi ya andi!', 'kasir', NULL, NULL, NULL, '239000', '0', '0', '47800', '191200', 19, 'selesai', '2026-12-06 19:12:49'),
(9240, 'INV-261207-DR0FXS', NULL, 'Dasha', '083547368827', 'delivery', NULL, 'Jl. Citapen Bojong Nyocok, Citapen, Kec. Ciawi, Kabupaten Bogor, Jawa Barat 16720', 'Jawa Barat', 'Kabupaten Bogor', 'Ciawi', '32.01.24', 'tolong di bungkus yang rapih', 'kasir', NULL, NULL, NULL, '3173000', '0', '25000', '0', '3198000', 0, 'selesai', '2026-12-07 00:36:06'),
(9241, 'INV-261207-HFKFL7', 9128, 'Louis Hasashi Halim', '083150323263', 'delivery', NULL, 'Kp bayur rawa lele', 'Banten', 'Kota Tangerang', 'Karawaci', '36.71.07', 'taro diteras aja', 'kasir', NULL, NULL, NULL, '259000', '0', '20000', '0', '279000', 27, 'selesai', '2026-12-07 01:59:46'),
(9242, 'INV-261208-VOEHSK', 9194, 'Muhamad Reza Faurizky', '0881025514785', 'delivery', NULL, 'HV9H+WP5, Jl. Lembah Raya, RT.02/RW.04, Tapos, Kec. Tapos, Kota Depok, Jawa Barat 16457', 'Jawa timur', 'Kota Malang', 'Sukuarek', NULL, '', 'kasir', 6, '98787667676767677', '2026-12-08 20:04:56', '135000', '0', '40000', '27000', '148000', 14, 'selesai', '2026-12-08 19:59:37'),
(9243, 'INV-261208-B5PLTN', NULL, 'Fadilla Daffa Al Gaqih', '0877364672', 'delivery', NULL, 'kampung bayur', 'Banten', 'Kabupaten Tangerang', 'Sepatan Timur', '36.03.30', '', 'kasir', NULL, NULL, NULL, '1396000', '0', '25000', '0', '1421000', 0, 'menunggu_konfirmasi', '2026-12-08 20:01:41'),
(9244, 'INV-261208-J1KBUM', 9194, 'Muhamad Reza Faurizky', '0881025514785', 'pickup', NULL, '', '', '', '', NULL, '', 'kasir', NULL, NULL, NULL, '19768000', '0', '0', '0', '19768000', 0, 'menunggu_konfirmasi', '2026-12-08 20:03:09');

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
(125, 9119, 3, 'Kemeja Katun Linen Modern', '3XL', '239000', '143400', 1, '239000'),
(176, 9150, 3, 'Kemeja Katun Linen Modern', 'S', '239000', '143400', 1, '239000'),
(177, 9151, 6, 'Kaos Heavyweight Combed 24s', 'S', '119000', '71400', 1, '119000'),
(186, 9156, 39, 'Hoodie Pullover Natal \"Merry Christmas\" Putih', '6XL', '167000', '100200', 1, '167000'),
(187, 9156, 38, 'Varsity Hoodie \"Half-Bear\" Hitam Putih', '6XL', '135000', '81000', 1, '135000'),
(188, 9157, 19, 'Army Pants', 'XXL', '176500', '105900', 1, '176500'),
(189, 9157, 8, 'Celana Pendek Cargo Ripstop Tactical', '3XL', '169000', '101400', 1, '169000'),
(190, 9158, 19, 'Army Pants', 'XL', '176500', '105900', 1, '176500'),
(191, 9159, 2, 'Kemeja Flanel Casual Tartan', 'M', '219000', '131400', 4, '876000'),
(206, 9174, 8, 'Celana Pendek Cargo Ripstop Tactical', 'XXL', '169000', '101400', 1, '169000'),
(208, 9176, 19, 'Army Pants', '6XL', '176500', '105900', 2, '353000'),
(209, 9177, 9, 'Celana Denim Raw Selvedge 14oz', 'S', '489000', '293400', 1, '489000'),
(257, 9225, 39, 'Hoodie Pullover Natal \"Merry Christmas\" Putih', 'M', '167000', '100200', 1, '167000'),
(258, 9226, 38, 'Varsity Hoodie \"Half-Bear\" Hitam Putih', 'M', '135000', '81000', 1, '135000'),
(259, 9227, 9, 'Celana Denim Raw Selvedge 14oz', '3XL', '489000', '293400', 1, '489000'),
(260, 9228, 2, 'Kemeja Flanel Casual Tartan', 'S', '219000', '131400', 2, '438000'),
(261, 9229, 19, 'Army Pants', 'S', '176500', '105900', 1237, '218330500'),
(262, 9230, 19, 'Army Pants', 'M', '176500', '105900', 112, '19768000'),
(263, 9231, 19, 'Army Pants', '5XL', '176500', '105900', 3, '529500'),
(264, 9231, 38, 'Varsity Hoodie \"Half-Bear\" Hitam Putih', '3XL', '135000', '81000', 5, '675000'),
(265, 9232, 19, 'Army Pants', '4XL', '176500', '105900', 12, '2118000'),
(266, 9233, 1, 'Kemeja Formal Oxford Slim Fit', 'S', '189000', '113400', 2, '378000'),
(267, 9234, 3, 'Kemeja Katun Linen Modern', 'S', '239000', '143400', 1, '239000'),
(268, 9235, 1, 'Kemeja Formal Oxford Slim Fit', 'M', '189000', '113400', 1, '189000'),
(269, 9236, 19, 'Army Pants', 'S', '176500', '105900', 9, '1588500'),
(270, 9237, 2, 'Kemeja Flanel Casual Tartan', 'S', '219000', '131400', 1, '219000'),
(271, 9238, 3, 'Kemeja Katun Linen Modern', 'S', '239000', '143400', 1, '239000'),
(272, 9239, 3, 'Kemeja Katun Linen Modern', 'M', '239000', '143400', 1, '239000'),
(273, 9240, 39, 'Hoodie Pullover Natal \"Merry Christmas\" Putih', '6XL', '167000', '100200', 19, '3173000'),
(274, 9241, 13, 'Celana Ankle Trousers Smart Casual', '3XL', '259000', '155400', 1, '259000'),
(275, 9242, 38, 'Varsity Hoodie \"Half-Bear\" Hitam Putih', 'S', '135000', '81000', 1, '135000'),
(276, 9243, 12, 'Celana Jeans Regular Straight Dark Wash', 'M', '349000', '209400', 4, '1396000'),
(277, 9244, 19, 'Army Pants', 'M', '176500', '105900', 112, '19768000');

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
(1, 'KMJ-001', 1, 3, NULL, 'Kemeja Formal Oxford Slim Fit', 'pcs', 'Kemeja formal pria Willen Menswear, potongan slim dan bahan Oxford.', '189000', '113400', 15, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 1.jpg', 1, '2026-11-23 11:09:56'),
(2, 'KMJ-002', 1, 5, NULL, 'Kemeja Flanel Casual Tartan', 'pcs', 'Kemeja flanel motif tartan untuk gaya kasual sehari-hari.', '219000', '131400', 16, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 2.jpg', 1, '2026-11-23 11:09:56'),
(3, 'KMJ-003', 1, 4, NULL, 'Kemeja Katun Linen Modern', 'pcs', '', '239000', '143400', 15, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 3.png', 1, '2026-11-23 11:09:56'),
(4, 'KMJ-004', 1, 3, NULL, 'Kemeja Batik Katun Parang', 'pcs', 'Kemeja batik katun motif parang dengan kesan elegan.', '329000', '197400', 16, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 4.jpg', 1, '2026-11-23 11:09:56'),
(5, 'KMJ-005', 1, 3, NULL, 'Kemeja Polos Pria Workwear', 'pcs', 'Kemeja polos pria yang cocok untuk aktivitas kerja dan kasual.', '179000', '107400', 43, '1.80', 15000, 'uploads/product/kemeja/kemeja pria 5.jpg', 1, '2026-11-23 11:09:56'),
(6, 'TSH-005', 2, 1, NULL, 'Kaos Heavyweight Combed 24s', 'pcs', 'Kaos heavyweight combed 24s dengan bahan tebal dan potongan nyaman.', '119000', '71400', 102, '1.20', 10000, 'uploads/product/kaos/kaos5.jpg', 1, '2026-11-23 11:09:56'),
(7, 'CPD-004', 4, 7, NULL, 'Celana Pendek Chino Easy Shorts', 'pcs', 'Celana pendek chino yang ringan untuk aktivitas kasual.', '149000', '89400', 16, '1.00', 12000, 'uploads/product/celana/pendek/celana 4.jpg', 1, '2026-11-23 11:09:56'),
(8, 'CPD-005', 4, 8, NULL, 'Celana Pendek Cargo Ripstop Tactical', 'pcs', 'Celana pendek cargo ripstop dengan banyak saku dan material awet.', '169000', '101400', 16, '1.00', 12000, 'uploads/product/celana/pendek/celana 5.jpg', 1, '2026-11-23 11:09:56'),
(9, 'CPJ-000', 3, 6, NULL, 'Celana Denim Raw Selvedge 14oz', 'pcs', 'Celana denim raw selvedge 14oz dengan karakter denim klasik.', '489000', '293400', 16, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria.jpg', 1, '2026-11-23 11:09:56'),
(10, 'CPJ-001', 3, 7, NULL, 'Celana Panjang Chino Slim Fit Khaki', 'pcs', 'Celana chino slim fit warna khaki untuk tampilan rapi.', '249000', '149400', 16, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 1.jpg', 1, '2026-11-23 11:09:56'),
(11, 'CPJ-002', 3, 11, NULL, 'Celana Wool Blend Formal Grey', 'pcs', 'Celana wool blend formal warna grey untuk acara resmi.', '299000', '179400', 216, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 2.jpg', 1, '2026-11-23 11:09:56'),
(12, 'CPJ-003', 3, 6, NULL, 'Celana Jeans Regular Straight Dark Wash', 'pcs', 'Celana jeans regular straight dengan warna dark wash.', '349000', '209400', 16, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 3.jpg', 1, '2026-11-23 11:09:56'),
(13, 'CPJ-004', 3, 7, NULL, 'Celana Ankle Trousers Smart Casual', 'pcs', 'Celana ankle trousers untuk gaya smart casual yang modern.', '259000', '155400', 16, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 4.jpg', 1, '2026-11-23 11:09:56'),
(14, 'CPJ-005', 3, 8, NULL, 'Celana Panjang Cargo Monotone Black', 'pcs', 'Celana cargo monotone hitam dengan siluet yang maskulin.', '269000', '161400', 16, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang 5.jpg', 1, '2026-11-23 11:09:56'),
(15, 'CPJ-006', 3, 6, NULL, 'Celana Jeans Slim Tapered Light Blue', 'pcs', 'Celana jeans slim tapered warna light blue yang mudah dipadukan.', '339000', '203400', 16, '1.60', 20000, 'uploads/product/celana/panjang/celana panjang pria 6.jpg', 1, '2026-11-23 11:09:56'),
(19, 'PRD-019', 4, 8, NULL, 'Army Pants', 'pcs', 'celana dengan motif atau corak loreng hijau', '176500', '105900', 2028, '1.00', 12000, 'uploads/products/bc3fe2e236014bc03621612724ced1bb.jpeg', 1, '2026-12-01 04:05:22'),
(38, 'HOO-001', 5, 9, NULL, 'Varsity Hoodie \"Half-Bear\" Hitam Putih', 'pcs', 'Bahan: Fleece tebal dengan kancing jepret (snap button) depan, tudung putih, serta karet rib bergaris di pergelangan tangan dan pinggang.\r\n\r\nMotif & Desain: Memadukan gaya jaket varsity baseball bertudung dengan desain asimetris hitam-putih pada badan dan lengan. Bagian dada menampilkan ilustrasi wajah beruang bergaya streetwear (sisi hitam bermata petir, sisi putih bermata silang), ditambah motif huruf \"A\" berbintang di lengan kanan dan angka \"1\" di lengan kiri.', '135000', '81000', 21, '2.50', 25000, 'uploads/products/504782ca4ae314f492abdfd8c3ce41c0.jpeg', 1, '2026-12-01 09:20:51'),
(39, 'HOO-002', 5, 9, NULL, 'Hoodie Pullover Natal \"Merry Christmas\" Putih', 'pcs', 'Bahan: Cotton fleece tebal berwarna putih bersih dengan cetakan sablon DTF (Digital Transfer Film) yang tajam.\r\n\r\nMotif & Desain: Mengusung tema perayaan Natal klasik dengan tipografi melengkung \"MERRY CHRISTMAS\" berwarna merah cerah di bagian tengah. Desainnya dibingkai hiasan daun holly hijau di atas dan bawah, serta siluet dua ekor rusa kutub (reindeer) berlari dan bintang kecil berwarna cokelat keemasan di sisi kiri dan kanan.', '167000', '100200', 175, '2.50', 30000, 'uploads/products/c6239f57ccbb696f1b26df27e6b6cff4.jpeg', 1, '2026-12-01 09:22:29');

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
(1, '3XL', 1),
(1, 'L', 4),
(1, 'M', 3),
(1, 'S', 2),
(1, 'XL', 3),
(1, 'XXL', 2),
(2, '3XL', 1),
(2, 'L', 4),
(2, 'M', 4),
(2, 'S', 2),
(2, 'XL', 3),
(2, 'XXL', 2),
(3, '3XL', 0),
(3, '4XL', 0),
(3, '5XL', 0),
(3, '6XL', 0),
(3, 'L', 4),
(3, 'M', 4),
(3, 'S', 2),
(3, 'XL', 3),
(3, 'XXL', 2),
(4, '3XL', 1),
(4, 'L', 4),
(4, 'M', 4),
(4, 'S', 2),
(4, 'XL', 3),
(4, 'XXL', 2),
(5, '3XL', 11),
(5, 'L', 14),
(5, 'M', 9),
(5, 'S', 4),
(5, 'XL', 3),
(5, 'XXL', 2),
(6, '3XL', 1),
(6, 'L', 24),
(6, 'M', 29),
(6, 'S', 7),
(6, 'XL', 8),
(6, 'XXL', 33),
(7, '3XL', 1),
(7, 'L', 4),
(7, 'M', 4),
(7, 'S', 2),
(7, 'XL', 3),
(7, 'XXL', 2),
(8, '3XL', 1),
(8, 'L', 4),
(8, 'M', 4),
(8, 'S', 2),
(8, 'XL', 3),
(8, 'XXL', 2),
(9, '3XL', 1),
(9, 'L', 4),
(9, 'M', 4),
(9, 'S', 2),
(9, 'XL', 3),
(9, 'XXL', 2),
(10, '3XL', 1),
(10, 'L', 4),
(10, 'M', 4),
(10, 'S', 2),
(10, 'XL', 3),
(10, 'XXL', 2),
(11, '3XL', 1),
(11, '4XL', 0),
(11, '5XL', 0),
(11, '6XL', 200),
(11, 'L', 4),
(11, 'M', 4),
(11, 'S', 2),
(11, 'XL', 3),
(11, 'XXL', 2),
(12, '3XL', 1),
(12, 'L', 4),
(12, 'M', 4),
(12, 'S', 2),
(12, 'XL', 3),
(12, 'XXL', 2),
(13, '3XL', 1),
(13, 'L', 4),
(13, 'M', 4),
(13, 'S', 2),
(13, 'XL', 3),
(13, 'XXL', 2),
(14, '3XL', 1),
(14, 'L', 4),
(14, 'M', 4),
(14, 'S', 2),
(14, 'XL', 3),
(14, 'XXL', 2),
(15, '3XL', 1),
(15, 'L', 4),
(15, 'M', 4),
(15, 'S', 2),
(15, 'XL', 3),
(15, 'XXL', 2),
(19, '3XL', 298),
(19, '4XL', 12),
(19, '5XL', 3),
(19, '6XL', 2),
(19, 'L', 154),
(19, 'M', 112),
(19, 'S', 1237),
(19, 'XL', 99),
(19, 'XXL', 111),
(38, '3XL', 5),
(38, '4XL', 2),
(38, '5XL', 3),
(38, '6XL', 2),
(38, 'L', 1),
(38, 'M', 0),
(38, 'S', 1),
(38, 'XL', 3),
(38, 'XXL', 4),
(39, '3XL', 14),
(39, '4XL', 12),
(39, '5XL', 8),
(39, '6XL', 99),
(39, 'L', 7),
(39, 'M', 9),
(39, 'S', 10),
(39, 'XL', 8),
(39, 'XXL', 8);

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
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'direncanakan',
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `selesai_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produksi`
--

INSERT INTO `produksi` (`id`, `kode`, `product_id`, `bahan_baku_id`, `total_qty`, `kebutuhan_bahan`, `biaya_per_unit`, `total_biaya`, `status`, `catatan`, `dibuat_oleh`, `tanggal`, `selesai_at`, `created_at`) VALUES
(1, 'PR-261209-9836', 39, 9, 58, '145.00', 0, 0, 'selesai', NULL, 1, '2026-12-09', '2026-12-09 08:15:08', '2026-12-09 08:14:53'),
(2, 'PR-261209-7384', 38, 9, 5, '12.50', 0, 0, 'selesai', NULL, 1, '2026-12-09', '2026-12-09 08:16:45', '2026-12-09 08:16:37'),
(3, 'PR-261209-1964', 5, 3, 27, '48.60', 0, 0, 'selesai', NULL, 1, '2026-12-09', '2026-12-09 08:21:37', '2026-12-09 08:21:06'),
(4, 'PR-261209-3859', 6, 1, 60, '72.00', 0, 0, 'batal', NULL, 1, '2026-12-09', NULL, '2026-12-09 08:23:48'),
(5, 'PR-261209-8723', 6, 1, 65, '78.00', 10000, 650000, 'selesai', NULL, 1, '2026-12-09', '2026-12-09 09:00:44', '2026-12-09 09:00:17');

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
(1, 1, '3XL', 10),
(2, 1, '4XL', 10),
(3, 1, '5XL', 3),
(4, 1, '6XL', 10),
(5, 1, 'L', 5),
(6, 1, 'M', 5),
(7, 1, 'S', 5),
(8, 1, 'XL', 5),
(9, 1, 'XXL', 5),
(10, 2, '3XL', 5),
(11, 3, '3XL', 10),
(12, 3, 'L', 10),
(13, 3, 'M', 5),
(14, 3, 'S', 2),
(15, 4, '3XL', 10),
(16, 4, 'L', 2),
(17, 4, 'M', 8),
(18, 4, 'S', 10),
(19, 4, 'XL', 5),
(20, 4, 'XXL', 25),
(21, 5, 'L', 20),
(22, 5, 'M', 25),
(23, 5, 'S', 5),
(24, 5, 'XL', 5),
(25, 5, 'XXL', 10);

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
(11, 'RET-261201-YHVD', 9151, 177, 6, 'tukar_ukuran', 'S', 'XXL', 1, '0', 0, NULL, 'selesai', 'Manajer Toko', '2026-12-01 09:13:45'),
(16, 'RET-261201-ADW8', 9150, 176, 3, 'refund_dana', 'S', NULL, 1, '191200', 19, 'jelek bahan nya, kurang wow', 'selesai', 'Manajer Toko', '2026-12-01 09:58:48');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role` enum('admin','manager','kasir','customer','gudang') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
('admin', 'laporan.view', 1),
('admin', 'ongkir.manage', 1),
('admin', 'opname.manage', 1),
('admin', 'pelanggan.manage', 1),
('admin', 'pengguna.manage', 1),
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
('manager', 'laporan.view', 1),
('manager', 'ongkir.manage', 1),
('manager', 'opname.manage', 1),
('manager', 'pelanggan.manage', 1),
('manager', 'pengguna.manage', 0),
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
('kasir', 'laporan.view', 0),
('kasir', 'ongkir.manage', 0),
('kasir', 'opname.manage', 0),
('kasir', 'pelanggan.manage', 0),
('kasir', 'pengguna.manage', 0),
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
('customer', 'laporan.view', 0),
('customer', 'ongkir.manage', 0),
('customer', 'opname.manage', 0),
('customer', 'pelanggan.manage', 0),
('customer', 'pengguna.manage', 0),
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
('gudang', 'laporan.view', 0),
('gudang', 'ongkir.manage', 0),
('gudang', 'opname.manage', 1),
('gudang', 'pelanggan.manage', 0),
('gudang', 'pengguna.manage', 0),
('gudang', 'pesanan.manage', 0),
('gudang', 'produk.hpp', 0),
('gudang', 'produk.manage', 1),
('gudang', 'retur.process', 0),
('gudang', 'riwayat.manage', 0),
('gudang', 'shift.manage', 0);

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

--
-- Dumping data for table `stock_audits`
--

INSERT INTO `stock_audits` (`id`, `product_id`, `size`, `system_stock`, `physical_stock`, `status`, `note`, `audited_by`, `created_at`, `updated_at`) VALUES
(5, 1, 'S', 2, 2, 'draft', NULL, 'Administrator', '2026-12-01 04:27:09', '2026-12-01 04:27:09'),
(6, 1, 'S', 2, 2, 'draft', NULL, 'Administrator', '2026-12-01 04:27:11', '2026-12-01 04:27:11'),
(7, 1, 'M', 4, 4, 'draft', NULL, 'Administrator', '2026-12-01 04:27:13', '2026-12-01 04:27:13'),
(8, 1, 'S', 2, 2, 'draft', NULL, 'Administrator', '2026-12-01 04:27:21', '2026-12-01 04:27:21'),
(9, 1, 'M', 4, 4, 'draft', NULL, 'Administrator', '2026-12-01 04:27:25', '2026-12-01 04:27:25'),
(10, 1, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(11, 1, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(12, 1, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(13, 1, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(14, 1, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(15, 1, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(16, 2, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(17, 2, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(18, 2, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(19, 2, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(20, 2, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(21, 2, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(22, 3, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(23, 3, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(24, 3, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(25, 3, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(26, 3, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(27, 3, '3XL', 0, 0, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(28, 4, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(29, 4, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(30, 4, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(31, 4, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(32, 4, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(33, 4, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(34, 5, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(35, 5, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(36, 5, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(37, 5, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(38, 5, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(39, 5, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(40, 6, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(41, 6, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(42, 6, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(43, 6, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(44, 6, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(45, 6, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(46, 7, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(47, 7, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(48, 7, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(49, 7, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(50, 7, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(51, 7, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(52, 8, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(53, 8, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(54, 8, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(55, 8, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(56, 8, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(57, 8, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(58, 9, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(59, 9, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(60, 9, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(61, 9, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(62, 9, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(63, 9, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(64, 10, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(65, 10, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(66, 10, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(67, 10, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(68, 10, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(69, 10, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(70, 11, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(71, 11, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(72, 11, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(73, 11, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(74, 11, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(75, 11, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(76, 12, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(77, 12, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(78, 12, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(79, 12, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(80, 12, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(81, 12, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(82, 13, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(83, 13, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(84, 13, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(85, 13, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(86, 13, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(87, 13, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(88, 14, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(89, 14, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(90, 14, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(91, 14, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(92, 14, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(93, 14, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(94, 15, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(95, 15, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(96, 15, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(97, 15, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(98, 15, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(99, 15, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(100, 19, 'S', 1237, 1237, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(101, 19, 'M', 112, 112, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(102, 19, 'L', 154, 154, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(103, 19, 'XL', 99, 99, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(104, 19, 'XXL', 111, 111, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(105, 19, '3XL', 298, 298, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(106, 19, '4XL', 12, 12, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(107, 19, '5XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(108, 19, '6XL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:29', '2026-12-01 04:27:29'),
(109, 1, 'S', 2, 2, 'draft', NULL, 'Administrator', '2026-12-01 04:27:39', '2026-12-01 04:27:39'),
(110, 1, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(111, 1, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(112, 1, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(113, 1, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(114, 1, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(115, 1, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(116, 2, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(117, 2, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(118, 2, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(119, 2, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(120, 2, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(121, 2, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(122, 3, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(123, 3, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(124, 3, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(125, 3, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(126, 3, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(127, 3, '3XL', 0, 0, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(128, 4, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(129, 4, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(130, 4, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(131, 4, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(132, 4, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(133, 4, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(134, 5, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(135, 5, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(136, 5, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(137, 5, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(138, 5, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(139, 5, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(140, 6, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(141, 6, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(142, 6, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(143, 6, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(144, 6, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(145, 6, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(146, 7, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(147, 7, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(148, 7, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(149, 7, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(150, 7, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(151, 7, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(152, 8, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(153, 8, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(154, 8, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(155, 8, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(156, 8, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(157, 8, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(158, 9, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(159, 9, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(160, 9, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(161, 9, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(162, 9, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(163, 9, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(164, 10, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(165, 10, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(166, 10, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(167, 10, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(168, 10, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(169, 10, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(170, 11, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(171, 11, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(172, 11, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(173, 11, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(174, 11, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(175, 11, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(176, 12, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(177, 12, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(178, 12, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(179, 12, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(180, 12, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(181, 12, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(182, 13, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(183, 13, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(184, 13, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(185, 13, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(186, 13, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(187, 13, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(188, 14, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(189, 14, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(190, 14, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(191, 14, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(192, 14, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(193, 14, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(194, 15, 'S', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(195, 15, 'M', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(196, 15, 'L', 4, 4, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(197, 15, 'XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(198, 15, 'XXL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(199, 15, '3XL', 1, 1, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(200, 19, 'S', 1237, 1237, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(201, 19, 'M', 112, 112, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(202, 19, 'L', 154, 154, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(203, 19, 'XL', 99, 99, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(204, 19, 'XXL', 111, 111, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(205, 19, '3XL', 298, 298, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(206, 19, '4XL', 12, 12, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(207, 19, '5XL', 3, 3, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(208, 19, '6XL', 2, 2, 'adjusted', NULL, 'Administrator', '2026-12-01 04:27:42', '2026-12-01 04:27:42'),
(209, 1, 'M', 4, 3, 'draft', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:02', '2026-12-06 18:13:02'),
(210, 1, 'M', 4, 3, 'draft', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:04', '2026-12-06 18:13:04'),
(211, 1, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(212, 1, 'M', 4, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(213, 1, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(214, 1, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(215, 1, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(216, 1, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(217, 2, 'S', 0, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(218, 2, 'M', 0, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(219, 2, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(220, 2, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(221, 2, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(222, 2, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(223, 3, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(224, 3, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(225, 3, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(226, 3, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(227, 3, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(228, 3, '3XL', 1, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(229, 3, '4XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(230, 3, '5XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(231, 3, '6XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(232, 4, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(233, 4, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(234, 4, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(235, 4, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(236, 4, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(237, 4, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(238, 5, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(239, 5, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(240, 5, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(241, 5, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(242, 5, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(243, 5, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(244, 6, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(245, 6, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(246, 6, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(247, 6, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(248, 6, 'XXL', 1, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(249, 6, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(250, 7, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(251, 7, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(252, 7, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(253, 7, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(254, 7, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(255, 7, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(256, 8, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(257, 8, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(258, 8, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(259, 8, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(260, 8, 'XXL', 1, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(261, 8, '3XL', 0, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(262, 9, 'S', 1, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(263, 9, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(264, 9, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(265, 9, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(266, 9, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(267, 9, '3XL', 0, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(268, 10, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(269, 10, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(270, 10, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(271, 10, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(272, 10, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(273, 10, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(274, 11, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(275, 11, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(276, 11, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(277, 11, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(278, 11, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(279, 11, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(280, 12, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(281, 12, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(282, 12, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(283, 12, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(284, 12, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(285, 12, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(286, 13, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(287, 13, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(288, 13, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(289, 13, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(290, 13, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(291, 13, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(292, 14, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(293, 14, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(294, 14, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(295, 14, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(296, 14, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(297, 14, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(298, 15, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(299, 15, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(300, 15, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(301, 15, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(302, 15, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(303, 15, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(304, 19, 'S', 0, 1237, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(305, 19, 'M', 0, 112, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(306, 19, 'L', 154, 154, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(307, 19, 'XL', 98, 99, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(308, 19, 'XXL', 110, 111, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(309, 19, '3XL', 298, 298, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(310, 19, '4XL', 0, 12, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(311, 19, '5XL', 0, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(312, 19, '6XL', 990, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(313, 38, 'S', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(314, 38, 'M', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(315, 38, 'L', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(316, 38, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(317, 38, 'XXL', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(318, 38, '3XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(319, 38, '4XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(320, 38, '5XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(321, 38, '6XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(322, 39, 'S', 5, 5, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(323, 39, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(324, 39, 'L', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(325, 39, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(326, 39, 'XXL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(327, 39, '3XL', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(328, 39, '4XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(329, 39, '5XL', 5, 5, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(330, 39, '6XL', 89, 89, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-06 18:13:07', '2026-12-06 18:13:07'),
(331, 1, 'S', 0, 2, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:29:49', '2026-12-07 00:29:49'),
(332, 1, 'M', 2, 3, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:29:51', '2026-12-07 00:29:51'),
(333, 1, 'L', 4, 4, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:29:54', '2026-12-07 00:29:54'),
(334, 1, 'XL', 3, 3, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:29:56', '2026-12-07 00:29:56'),
(335, 1, 'XXL', 2, 2, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:01', '2026-12-07 00:30:01'),
(336, 1, '3XL', 1, 1, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:01', '2026-12-07 00:30:01'),
(337, 2, 'S', 1, 2, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:02', '2026-12-07 00:30:02'),
(338, 2, 'M', 4, 4, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:03', '2026-12-07 00:30:03'),
(339, 2, 'L', 4, 4, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:06', '2026-12-07 00:30:06'),
(340, 2, 'XL', 3, 3, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:09', '2026-12-07 00:30:09'),
(341, 2, 'XXL', 2, 2, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:15', '2026-12-07 00:30:15'),
(342, 2, '3XL', 1, 1, 'draft', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:16', '2026-12-07 00:30:16'),
(343, 1, 'S', 0, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(344, 1, 'M', 2, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(345, 1, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(346, 1, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(347, 1, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(348, 1, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(349, 2, 'S', 1, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(350, 2, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(351, 2, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(352, 2, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(353, 2, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(354, 2, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(355, 3, 'S', 0, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(356, 3, 'M', 3, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(357, 3, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(358, 3, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(359, 3, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(360, 3, '3XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(361, 3, '4XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(362, 3, '5XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(363, 3, '6XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(364, 4, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(365, 4, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(366, 4, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(367, 4, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(368, 4, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(369, 4, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(370, 5, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(371, 5, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(372, 5, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(373, 5, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(374, 5, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(375, 5, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(376, 6, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(377, 6, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(378, 6, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(379, 6, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(380, 6, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(381, 6, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(382, 7, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(383, 7, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(384, 7, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(385, 7, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(386, 7, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(387, 7, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(388, 8, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(389, 8, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(390, 8, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(391, 8, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(392, 8, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(393, 8, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(394, 9, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(395, 9, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(396, 9, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(397, 9, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(398, 9, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(399, 9, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(400, 10, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(401, 10, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(402, 10, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(403, 10, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(404, 10, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(405, 10, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(406, 11, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(407, 11, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(408, 11, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(409, 11, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(410, 11, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(411, 11, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(412, 12, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(413, 12, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(414, 12, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(415, 12, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(416, 12, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(417, 12, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(418, 13, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(419, 13, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(420, 13, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(421, 13, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(422, 13, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(423, 13, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(424, 14, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(425, 14, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(426, 14, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(427, 14, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(428, 14, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(429, 14, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(430, 15, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(431, 15, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(432, 15, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(433, 15, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(434, 15, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(435, 15, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(436, 19, 'S', 1228, 1237, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(437, 19, 'M', 112, 112, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(438, 19, 'L', 154, 154, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(439, 19, 'XL', 99, 99, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(440, 19, 'XXL', 111, 111, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(441, 19, '3XL', 298, 298, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(442, 19, '4XL', 12, 12, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(443, 19, '5XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(444, 19, '6XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(445, 38, 'S', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(446, 38, 'M', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(447, 38, 'L', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(448, 38, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(449, 38, 'XXL', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(450, 38, '3XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(451, 38, '4XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(452, 38, '5XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(453, 38, '6XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(454, 39, 'S', 5, 5, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(455, 39, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(456, 39, 'L', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(457, 39, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(458, 39, 'XXL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(459, 39, '3XL', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(460, 39, '4XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(461, 39, '5XL', 5, 5, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(462, 39, '6XL', 89, 89, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 00:30:17', '2026-12-07 00:30:17'),
(463, 1, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(464, 1, 'M', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(465, 1, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(466, 1, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(467, 1, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(468, 1, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(469, 2, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(470, 2, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(471, 2, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(472, 2, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(473, 2, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(474, 2, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(475, 3, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(476, 3, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(477, 3, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(478, 3, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(479, 3, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(480, 3, '3XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(481, 3, '4XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(482, 3, '5XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(483, 3, '6XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(484, 4, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(485, 4, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(486, 4, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(487, 4, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(488, 4, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(489, 4, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(490, 5, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(491, 5, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(492, 5, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(493, 5, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(494, 5, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(495, 5, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(496, 6, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(497, 6, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(498, 6, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(499, 6, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45');
INSERT INTO `stock_audits` (`id`, `product_id`, `size`, `system_stock`, `physical_stock`, `status`, `note`, `audited_by`, `created_at`, `updated_at`) VALUES
(500, 6, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(501, 6, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(502, 7, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(503, 7, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(504, 7, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(505, 7, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(506, 7, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(507, 7, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(508, 8, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(509, 8, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(510, 8, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(511, 8, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(512, 8, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(513, 8, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(514, 9, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(515, 9, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(516, 9, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(517, 9, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(518, 9, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(519, 9, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(520, 10, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(521, 10, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(522, 10, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(523, 10, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(524, 10, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(525, 10, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(526, 11, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(527, 11, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(528, 11, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(529, 11, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(530, 11, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(531, 11, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(532, 11, '4XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(533, 11, '5XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(534, 11, '6XL', 200, 200, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(535, 12, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(536, 12, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(537, 12, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(538, 12, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(539, 12, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(540, 12, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(541, 13, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(542, 13, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(543, 13, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(544, 13, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(545, 13, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(546, 13, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(547, 14, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(548, 14, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(549, 14, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(550, 14, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(551, 14, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(552, 14, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(553, 15, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(554, 15, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(555, 15, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(556, 15, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(557, 15, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(558, 15, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(559, 19, 'S', 1237, 1237, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(560, 19, 'M', 112, 112, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(561, 19, 'L', 154, 154, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(562, 19, 'XL', 99, 99, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(563, 19, 'XXL', 111, 111, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(564, 19, '3XL', 298, 298, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(565, 19, '4XL', 12, 12, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(566, 19, '5XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(567, 19, '6XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(568, 38, 'S', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(569, 38, 'M', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(570, 38, 'L', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(571, 38, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(572, 38, 'XXL', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(573, 38, '3XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(574, 38, '4XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(575, 38, '5XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(576, 38, '6XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(577, 39, 'S', 5, 5, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(578, 39, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(579, 39, 'L', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(580, 39, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(581, 39, 'XXL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(582, 39, '3XL', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(583, 39, '4XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(584, 39, '5XL', 5, 5, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(585, 39, '6XL', 70, 89, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:45', '2026-12-07 01:08:45'),
(586, 1, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:56', '2026-12-07 01:08:55'),
(587, 1, 'M', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:08:57', '2026-12-07 01:08:57'),
(588, 1, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-07 01:09:00', '2026-12-07 01:09:00'),
(589, 1, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(590, 1, 'M', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(591, 1, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(592, 1, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(593, 1, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(594, 1, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(595, 2, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(596, 2, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(597, 2, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(598, 2, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(599, 2, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(600, 2, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(601, 3, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(602, 3, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(603, 3, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(604, 3, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(605, 3, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(606, 3, '3XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(607, 3, '4XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(608, 3, '5XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(609, 3, '6XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(610, 4, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(611, 4, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(612, 4, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(613, 4, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(614, 4, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(615, 4, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(616, 5, 'S', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(617, 5, 'M', 9, 9, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(618, 5, 'L', 14, 14, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(619, 5, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(620, 5, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(621, 5, '3XL', 11, 11, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(622, 6, 'S', 7, 7, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(623, 6, 'M', 29, 29, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(624, 6, 'L', 24, 24, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(625, 6, 'XL', 8, 8, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(626, 6, 'XXL', 12, 33, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(627, 6, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(628, 7, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(629, 7, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(630, 7, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(631, 7, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(632, 7, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(633, 7, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(634, 8, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(635, 8, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(636, 8, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(637, 8, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(638, 8, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(639, 8, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(640, 9, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(641, 9, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(642, 9, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(643, 9, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(644, 9, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(645, 9, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(646, 10, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(647, 10, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(648, 10, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(649, 10, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(650, 10, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(651, 10, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(652, 11, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(653, 11, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(654, 11, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(655, 11, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(656, 11, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(657, 11, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(658, 11, '4XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(659, 11, '5XL', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(660, 11, '6XL', 200, 200, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(661, 12, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(662, 12, 'M', 0, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(663, 12, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(664, 12, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(665, 12, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(666, 12, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(667, 13, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(668, 13, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(669, 13, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(670, 13, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(671, 13, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(672, 13, '3XL', 0, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(673, 14, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(674, 14, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(675, 14, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(676, 14, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(677, 14, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(678, 14, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(679, 15, 'S', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(680, 15, 'M', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(681, 15, 'L', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(682, 15, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(683, 15, 'XXL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(684, 15, '3XL', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(685, 19, 'S', 1237, 1237, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(686, 19, 'M', 0, 112, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(687, 19, 'L', 154, 154, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(688, 19, 'XL', 99, 99, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(689, 19, 'XXL', 111, 111, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(690, 19, '3XL', 298, 298, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(691, 19, '4XL', 12, 12, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(692, 19, '5XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(693, 19, '6XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(694, 38, 'S', 0, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(695, 38, 'M', 0, 0, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(696, 38, 'L', 1, 1, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(697, 38, 'XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(698, 38, 'XXL', 4, 4, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(699, 38, '3XL', 5, 5, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(700, 38, '4XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(701, 38, '5XL', 3, 3, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(702, 38, '6XL', 2, 2, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(703, 39, 'S', 10, 10, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(704, 39, 'M', 9, 9, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(705, 39, 'L', 7, 7, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(706, 39, 'XL', 8, 8, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(707, 39, 'XXL', 8, 8, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(708, 39, '3XL', 14, 14, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(709, 39, '4XL', 12, 12, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(710, 39, '5XL', 8, 8, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36'),
(711, 39, '6XL', 99, 99, 'adjusted', NULL, 'Ajid Sumbawa', '2026-12-09 09:06:36', '2026-12-09 09:06:36');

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
(12, 'PT Sutra Nusantara', 'Vikram', '08765241334', 'labuhan batu', 'Medan', 3, 45000, 1, '2026-12-09 08:57:51');

-- 016 DATA DUMMY supplier (idempoten). Satu supplier = satu bahan baku. Hanya bahan yang belum punya supplier.
INSERT IGNORE INTO `supplier` (`id`, `nama`, `kontak`, `telepon`, `alamat`, `kota`, `bahan_baku_id`, `harga_per_satuan`, `is_active`, `created_at`) VALUES
(13, 'Toko Kain Katun Combed 30s Cibaduyut', 'Iwan Setiawan', '0812-8830-1001', 'Jl. Cibaduyut Lama No. 21', 'Bandung', 2, 36000, 1, '2026-12-09 00:00:00'),
(14, 'CV Denim Stretch Cigondewah', 'Rudi Hartono', '0813-7740-2002', 'Jl. Cigondewah Kidul No. 8', 'Bandung', 11, 68000, 1, '2026-12-09 00:00:00');
-- Baris id 15 dan 16 dihapus: merujuk bahan_baku_id 13 dan 14 yang tidak ada di dump,
-- dan bahannya sudah punya supplier lain (melanggar aturan satu supplier satu bahan).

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
  `role` enum('admin','manager','kasir','customer','gudang') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `points` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `phone`, `address`, `address_province`, `address_city`, `address_district`, `address_region_code`, `password`, `role`, `is_active`, `points`, `created_at`, `last_login`) VALUES
(1, 'Justin Putra Duha', 'admin', 'admin@bajuu.test', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$rj6bALRr2XXfeT5W76b3muOG3XwP.Uu6AM.SZUgQ.KtYp.qmJ5fNu', 'admin', 1, 0, '2026-11-23 11:28:55', '2026-12-09 09:26:37'),
(2, 'Fadil Ababil', 'manager', 'fadil@manajerflobiz.ac.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$BVKRRMADiRrMxI307FTt9u0/SMoKNBt3oLzm0qg/o8li83R4OWCn6', 'manager', 1, 0, '2026-11-23 11:28:55', '2026-12-08 20:36:26'),
(3, 'Herman', 'kasir', 'herman@kasirflobiz.ac.id', '081200000003', NULL, NULL, NULL, NULL, NULL, '$2y$10$xpOLvkTDljmX6/Wn0AtkP.Fo3n0Bzii07nUd2Gwe6O3jwk9Och1wq', 'kasir', 1, 0, '2026-11-23 11:28:55', '2026-12-09 09:26:17'),
(10, 'Andi Pratama', 'andi', 'andi@flobizmember.ac.id', '081310000010', 'HV9H+WP5, Jl. Lembah Raya, RT.02/RW.04, Tapos, Kec. Tapos, Kota Depok, Jawa Barat 16457', 'Jawa Barat', 'Kota Depok', 'Tapos', '32.76.10', '$2y$10$rayQTjczVOXX/2WtDoBRwOeyjhaBSb7NJPvJMpUX9B3zLyJlUFJT.', 'customer', 1, 359, '2026-11-23 11:28:55', '2026-12-08 19:43:32'),
(11, 'Budi Santoso', 'budi', 'budi@bajuu.test', '081310000011', NULL, NULL, NULL, NULL, NULL, '$2y$10$Uuk4mf8KqhtEOJCXsidjtuMFuMtTnm4nuz0U4nAk3rcUQFd6HkelG', 'customer', 1, 120, '2026-11-23 11:28:55', '2026-11-26 18:14:44'),
(12, 'Rizky Ramadhan', 'rizky', 'rizky@bajuu.test', '081310000012', NULL, NULL, NULL, NULL, NULL, '$2y$10$G.199iVxUfhQrg6EHrlxdOfli7PUNkpcmji9SaEY.PIdFYPOKLnUa', 'customer', 1, 40, '2026-11-23 11:28:55', '2026-11-26 18:14:44'),
(9128, 'Louis Hasashi Halim', 'louishasashi', 'louishasashi@memberflobiz.ac.id', '083150323263', 'Bukit Golf Riverside Jl. Residence 1 kav A8/5 New, RT.001/RW.002, Bugel, Kec. Karawaci, Kota Tangerang, Banten 15113', 'Banten', 'Kota Tangerang', 'Karawaci', '36.71.07', '$2y$10$YcCLxRIJwpjW8pKhbVWMXuDznQQj24SQkFGMl.cEelBCQ8AFxthVO', 'customer', 1, 385, '2026-12-01 09:01:44', '2026-12-08 20:03:46'),
(9129, 'Ajid Sumbawa', 'ajidgudang', 'ajidsumbawa@flobizgudang.co.id', '081310000010', NULL, NULL, NULL, NULL, NULL, '$2y$10$.fGDXBAD06V1XVVmSh1DuOI37vklGQcHJOcK2Kkcz/RjcKfwNQjMy', 'gudang', 1, 0, '2026-12-01 09:27:25', '2026-12-09 09:25:56'),
(9165, 'niken permatasari', 'niken99_', 'niken@flobizmember.co.id', '085199674910', 'Bugel, Karawaci', NULL, NULL, NULL, NULL, '$2y$10$5wF2bKMopybKBV9oQuCdfe3k9mJigGFwhw7UN4gW35UxsIRGJlUn2', 'customer', 1, 0, '2026-12-02 13:40:08', NULL),
(9192, 'Rachman Maulana', 'rachmaul88_', 'rachmanmaulana99@memberflobiz.ac.id', '085692500625', 'Perumahan rumah rumahan', 'Banten', 'Kabupaten Tangerang', 'Rajeg', '36.03.11', '$2y$10$OcA9vmRMCV5/L8H2LUWb5u5De7z43knwpgMg4uYL0eMZ9OczHp3yC', 'customer', 1, 21, '2026-12-06 15:04:43', '2026-12-06 17:15:09'),
(9193, 'Bunaya Ardik Saputra', 'nayard_', 'bunaya@memberflobiz.ac.id', '0895637394487', NULL, NULL, NULL, NULL, NULL, '$2y$10$MKqAYvvjBwG1O6x9vjpfSe8KYHktr6iAgm/4Tl8k65Q3MKmUyOw7W', 'customer', 1, 0, '2026-12-06 15:07:09', NULL),
(9194, 'Muhamad Reza Faurizky', 'reza11_', 'rezafaurizky@memberflobiz.ac.id', '0881025514785', 'dekat sd periuk', 'Banten', 'Kota Tangerang', 'Periuk', '36.71.08', '$2y$10$g9kt5hQbez.3HL4YFapx9e3Ks5kbayoXnkOAIVlH0YqT/02jvrhXu', 'customer', 1, 14, '2026-12-06 15:10:02', '2026-12-08 20:05:26'),
(9195, 'Tiara', 'tiarakasir02_', 'tiara@kasirflobiz.ac.id', '081234567654', NULL, NULL, NULL, NULL, NULL, '$2y$10$B6Dk1q0C4QAU0.If68/0s.Ea1S6sRd63090qTG7kGrHO3KBqH.UoC', 'kasir', 1, 0, '2026-12-06 15:14:18', '2026-12-09 08:26:14');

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

CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `product_variants`  AS SELECT `product_sizes`.`product_id` AS `product_id`, `product_sizes`.`size` AS `size`, `product_sizes`.`stock` AS `stock` FROM `product_sizes`  ;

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
-- Indexes for table `login_throttle`
--
ALTER TABLE `login_throttle`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_throttle` (`identifier`,`ip`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_orders_code` (`code`),
  ADD KEY `idx_orders_user` (`user_id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_ekspedisi` (`ekspedisi_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_items_order` (`order_id`),
  ADD KEY `idx_items_product` (`product_id`);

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
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_supplier_bahan_baku` (`bahan_baku_id`);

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
-- AUTO_INCREMENT for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `belanja_bahan`
--
ALTER TABLE `belanja_bahan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `login_throttle`
--
ALTER TABLE `login_throttle`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9245;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=278;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `produksi`
--
ALTER TABLE `produksi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `produksi_item`
--
ALTER TABLE `produksi_item`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `promos`
--
ALTER TABLE `promos`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `stock_audits`
--
ALTER TABLE `stock_audits`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=712;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99999;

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

-- --------------------------------------------------------

--
-- 017 Keuangan dasar: rekening bank, kategori biaya, biaya, aset.
-- Disamakan dengan database/migrations/017_keuangan_dasar.sql.
-- Tabel biaya TANPA foreign key; integritas lewat validasi server.
--

CREATE TABLE IF NOT EXISTS `rekening_bank` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kas',
  `bank` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rekening` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `atas_nama` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `saldo_awal` bigint(20) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rekening_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `rekening_bank` (`nama`, `jenis`, `bank`, `no_rekening`, `atas_nama`, `saldo_awal`, `is_active`) VALUES
('Kas Toko', 'kas', NULL, NULL, 'Flobiz Apparel', 50000000, 1),
('BCA Operasional', 'bank', 'BCA', NULL, 'Flobiz Apparel', 150000000, 1),
('Mandiri Cadangan', 'bank', 'Mandiri', NULL, 'Flobiz Apparel', 75000000, 1);

CREATE TABLE IF NOT EXISTS `kategori_biaya` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tetap',
  `pos` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'umum',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kategori_biaya_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `kategori_biaya` (`nama`, `jenis`, `pos`, `is_active`) VALUES
('Sewa Toko', 'tetap', 'umum', 1),
('Gaji dan Tunjangan', 'tetap', 'umum', 1),
('Internet dan Listrik', 'tetap', 'umum', 1),
('Packaging', 'variabel', 'umum', 1),
('Transportasi', 'variabel', 'umum', 1),
('Perbaikan', 'variabel', 'umum', 1),
('Iklan Digital', 'variabel', 'marketing', 1),
('Komisi Sales', 'variabel', 'sales', 1);

CREATE TABLE IF NOT EXISTS `biaya` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `kategori_id` int(10) unsigned NOT NULL,
  `jumlah` bigint(20) unsigned NOT NULL,
  `rekening_id` int(10) unsigned DEFAULT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_biaya_kode` (`kode`),
  KEY `idx_biaya_tanggal` (`tanggal`),
  KEY `idx_biaya_kategori` (`kategori_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `aset` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `tanggal_perolehan` date NOT NULL,
  `nilai_perolehan` bigint(20) unsigned NOT NULL,
  `umur_bulan` int(10) unsigned NOT NULL DEFAULT '48',
  `nilai_sisa` bigint(20) unsigned NOT NULL DEFAULT '0',
  `lokasi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_aset_kode` (`kode`),
  KEY `idx_aset_kategori` (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `aset` (`kode`, `nama`, `kategori`, `tanggal_perolehan`, `nilai_perolehan`, `umur_bulan`, `nilai_sisa`, `lokasi`, `kondisi`, `is_active`) VALUES
('AST-0001', 'Rak Display Toko', 'peralatan', '2026-02-10', 7500000, 60, 500000, 'Area Display', 'baik', 1),
('AST-0002', 'Laptop Kasir', 'elektronik', '2026-04-01', 12500000, 36, 1000000, 'Meja Kasir', 'baik', 1),
('AST-0003', 'Printer Struk Thermal', 'elektronik', '2026-06-15', 1850000, 36, 100000, 'Meja Kasir', 'baik', 1),
('AST-0004', 'Scanner Barcode', 'elektronik', '2026-07-05', 950000, 36, 50000, 'Meja Kasir', 'baik', 1),
('AST-0005', 'AC 1.5 PK', 'elektronik', '2026-03-20', 6500000, 60, 400000, 'Ruang Utama', 'baik', 1),
('AST-0006', 'Mesin Jahit', 'peralatan', '2026-09-10', 4200000, 60, 300000, 'Gudang', 'baik', 1);

INSERT IGNORE INTO `role_permissions` (`role`, `permission`, `allowed`) VALUES
('admin', 'keuangan.manage', 1),
('manager', 'keuangan.manage', 1),
('kasir', 'keuangan.manage', 0),
('customer', 'keuangan.manage', 0),
('gudang', 'keuangan.manage', 0);

-- --------------------------------------------------------

--
-- 018 BUKU KAS: mutasi rekening (masuk/keluar) dan saldo berjalan
-- Tabel tanpa foreign key; integritas lewat validasi server.
--

CREATE TABLE IF NOT EXISTS `mutasi_rekening` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `rekening_id` int(10) unsigned NOT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` bigint(20) unsigned NOT NULL,
  `sumber` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ref_id` int(10) unsigned DEFAULT NULL,
  `transfer_kode` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_mutasi_kode` (`kode`),
  KEY `idx_mutasi_rekening` (`rekening_id`),
  KEY `idx_mutasi_tanggal` (`tanggal`),
  KEY `idx_mutasi_sumber_ref` (`sumber`, `ref_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Backfill idempoten: biaya lama ber-rekening yang belum punya mutasi pasangan.
INSERT INTO mutasi_rekening (kode, tanggal, rekening_id, jenis, jumlah, sumber, ref_id, keterangan, dibuat_oleh, created_at)
SELECT
  CONCAT('MT-', DATE_FORMAT(b.tanggal, '%y%m%d'), '-', LPAD(b.id, 4, '0')),
  b.tanggal,
  b.rekening_id,
  'keluar',
  b.jumlah,
  'biaya',
  b.id,
  LEFT(CONCAT(COALESCE(k.nama, 'Biaya'), CASE WHEN b.catatan IS NULL OR b.catatan = '' THEN '' ELSE CONCAT(' - ', b.catatan) END), 255),
  b.dibuat_oleh,
  b.created_at
FROM biaya b
LEFT JOIN kategori_biaya k ON k.id = b.kategori_id
LEFT JOIN mutasi_rekening m ON m.sumber = 'biaya' AND m.ref_id = b.id
WHERE b.rekening_id IS NOT NULL
  AND m.id IS NULL;

-- ---------------------------------------------------------------------------
-- 020 ARUS KAS: pemetaan metode bayar penjualan ke rekening (rekening_metode).
-- Idempoten. Tanpa perintah khusus klien, procedure, trigger, atau view.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS rekening_metode (
  metode VARCHAR(30) NOT NULL,
  rekening_id INT(10) UNSIGNED NOT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (metode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY pemetaan awal (bukan data mutasi), dicari dari NAMA rekening seed.
-- Bila rekening tidak ada, baris tidak dibuat.
INSERT IGNORE INTO rekening_metode (metode, rekening_id)
SELECT 'kasir', id FROM rekening_bank WHERE nama = 'Kas Toko'
UNION ALL
SELECT 'cod', id FROM rekening_bank WHERE nama = 'Kas Toko'
UNION ALL
SELECT 'qris', id FROM rekening_bank WHERE nama = 'BCA Operasional'
UNION ALL
SELECT 'transfer', id FROM rekening_bank WHERE nama = 'BCA Operasional'
UNION ALL
SELECT '*', id FROM rekening_bank WHERE nama = 'BCA Operasional';

-- 019_hutang_piutang.sql
-- Hutang & piutang: kewajiban/tagihan ke satu pihak dan pembayarannya.
-- Idempoten, kompatibel MySQL dan MariaDB/hosting gratis.
-- ATURAN: hanya CREATE TABLE IF NOT EXISTS + INSERT IGNORE. Tanpa perintah
-- khusus klien, ALTER, ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS,
-- stored procedure, trigger, view, CTE/window function. Tidak menulis nama database.
-- Tabel sengaja TANPA foreign key: integritas lewat validasi server.
-- Mencatat hutang/piutang TIDAK menggerakkan kas. Kas bergerak saat pembayaran.

CREATE TABLE IF NOT EXISTS hutang_piutang (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(30) NOT NULL,
  jenis VARCHAR(10) NOT NULL,
  pihak VARCHAR(150) NOT NULL,
  kontak VARCHAR(100) DEFAULT NULL,
  tanggal DATE NOT NULL,
  jatuh_tempo DATE DEFAULT NULL,
  jumlah BIGINT(20) UNSIGNED NOT NULL,
  keterangan VARCHAR(255) DEFAULT NULL,
  is_batal TINYINT(1) NOT NULL DEFAULT 0,
  dibuat_oleh INT(10) UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_hp_kode (kode),
  KEY idx_hp_jenis (jenis),
  KEY idx_hp_jatuh_tempo (jatuh_tempo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pembayaran_hp (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  hp_id INT(10) UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  jumlah BIGINT(20) UNSIGNED NOT NULL,
  rekening_id INT(10) UNSIGNED NOT NULL,
  keterangan VARCHAR(255) DEFAULT NULL,
  dibuat_oleh INT(10) UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_php_hp (hp_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY contoh (bukan transaksi nyata, tanpa pembayaran dan tanpa mutasi kas).
-- Kode tetap agar INSERT IGNORE tidak menduplikasi saat file dijalankan ulang.
INSERT IGNORE INTO hutang_piutang (kode, jenis, pihak, kontak, tanggal, jatuh_tempo, jumlah, keterangan, is_batal) VALUES
('HT-260101-0001', 'hutang', 'PT Tekstil Bandung Jaya', '081200000101', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 12500000, 'Pembelian kain batch produksi', 0),
('HT-260101-0002', 'hutang', 'Pemilik Ruko', '081200000102', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 8000000, 'Sewa ruko bulan berjalan', 0),
('PT-260101-0001', 'piutang', 'Komunitas Grosir Bandung', '081200000201', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 4500000, 'Pesanan grosir komunitas', 0),
('PT-260101-0002', 'piutang', 'Kasbon Karyawan', '081200000202', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 20 DAY), 1500000, 'Kasbon karyawan toko', 0);


-- 021_peran_sales_marketing.sql
-- Peran baru: sales dan marketing, izin penjualan, target penjualan, 6 akun staf.
-- Idempoten, kompatibel MySQL 8 dan MariaDB (hosting gratis).
-- ATURAN: tanpa ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS, DELIMITER,
-- stored procedure, trigger, view, CTE/window function. Tidak menulis nama database.
-- ENUM diubah lewat information_schema + PREPARE, hanya bila nilai belum ada.
-- Nilai lama, urutan lama, charset, NOT NULL, dan DEFAULT dipertahankan.
-- CATATAN KEAMANAN: password akun tidak ditulis di sini maupun di komentar.
-- Hash bcrypt dibuat dengan password_hash (cost 10) dan sudah diverifikasi
-- password_verify di PHP lokal. Password asli: lihat catatan pengguna.

-- 1. ENUM users.role
SET @sql = (
  SELECT IF(
    LOCATE("'sales'", COLUMN_TYPE) > 0 AND LOCATE("'marketing'", COLUMN_TYPE) > 0,
    'SELECT 1',
    CONCAT(
      'ALTER TABLE `users` MODIFY COLUMN `role` ',
      LEFT(COLUMN_TYPE, CHAR_LENGTH(COLUMN_TYPE) - 1),
      IF(LOCATE("'sales'", COLUMN_TYPE) = 0, ",'sales'", ''),
      IF(LOCATE("'marketing'", COLUMN_TYPE) = 0, ",'marketing'", ''),
      ') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
      IF(IS_NULLABLE = 'NO', ' NOT NULL', ' NULL'),
      IF(COLUMN_DEFAULT IS NULL, '', CONCAT(' DEFAULT ', QUOTE(COLUMN_DEFAULT)))
    )
  )
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'role'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2. ENUM role_permissions.role (tanpa DEFAULT)
SET @sql = (
  SELECT IF(
    LOCATE("'sales'", COLUMN_TYPE) > 0 AND LOCATE("'marketing'", COLUMN_TYPE) > 0,
    'SELECT 1',
    CONCAT(
      'ALTER TABLE `role_permissions` MODIFY COLUMN `role` ',
      LEFT(COLUMN_TYPE, CHAR_LENGTH(COLUMN_TYPE) - 1),
      IF(LOCATE("'sales'", COLUMN_TYPE) = 0, ",'sales'", ''),
      IF(LOCATE("'marketing'", COLUMN_TYPE) = 0, ",'marketing'", ''),
      ') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
      IF(IS_NULLABLE = 'NO', ' NOT NULL', ' NULL'),
      IF(COLUMN_DEFAULT IS NULL, '', CONCAT(' DEFAULT ', QUOTE(COLUMN_DEFAULT)))
    )
  )
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'role_permissions' AND COLUMN_NAME = 'role'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 3. Tabel target penjualan per bulan (YYYY-MM).
CREATE TABLE IF NOT EXISTS target_penjualan (
  periode CHAR(7) NOT NULL,
  target BIGINT(20) UNSIGNED NOT NULL,
  catatan VARCHAR(255) DEFAULT NULL,
  diatur_oleh INT(10) UNSIGNED DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (periode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Izin baru. marketing sengaja 0: panel Pemasaran dibuat pada tugas terpisah.
INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
('admin', 'penjualan.view', 1),
('manager', 'penjualan.view', 1),
('sales', 'penjualan.view', 1),
('marketing', 'penjualan.view', 0),
('kasir', 'penjualan.view', 0),
('gudang', 'penjualan.view', 0),
('customer', 'penjualan.view', 0),
('admin', 'penjualan.target', 1),
('manager', 'penjualan.target', 1),
('sales', 'penjualan.target', 0),
('marketing', 'penjualan.target', 0),
('kasir', 'penjualan.target', 0),
('gudang', 'penjualan.target', 0),
('customer', 'penjualan.target', 0);

-- 5. Peran baru mendapat baris 0 untuk semua izin lain agar tidak ada izin
--    yang tidak terdefinisi. Baris yang sudah ada (mis. penjualan.view=1) tetap.
INSERT IGNORE INTO role_permissions (role, permission, allowed)
SELECT 'sales', permission, 0 FROM (SELECT DISTINCT permission FROM role_permissions) x;
INSERT IGNORE INTO role_permissions (role, permission, allowed)
SELECT 'marketing', permission, 0 FROM (SELECT DISTINCT permission FROM role_permissions) x;

-- 6. DATA DUMMY target contoh: bulan berjalan dan bulan lalu.
--    Bukan transaksi nyata; aman dijalankan ulang karena PRIMARY KEY periode.
INSERT IGNORE INTO target_penjualan (periode, target, catatan, diatur_oleh) VALUES
(DATE_FORMAT(CURDATE(), '%Y-%m'), 50000000, 'Target contoh bulan berjalan', NULL),
(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m'), 40000000, 'Target contoh bulan lalu', NULL);

-- 7. Enam akun staf. Password: lihat catatan pengguna (hash bcrypt cost 10).
--    Idempoten lewat WHERE NOT EXISTS pada username.
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'James Carter', 'james.carter', 'james.carter@flobizstaff.co.id', '$2y$10$1xCpjwEoL7US1ipY8RK8iOvnFn4VK2DGrfwGCggm0RNFpz9P8.Nla', 'sales', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'james.carter');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Emma Wilson', 'emma.wilson', 'emma.wilson@flobizstaff.co.id', '$2y$10$.Yp0NsN8gu7Nuy0gnB/8qOuRTBWRfMApdbYkBIpjxuN0bxdHxNgM2', 'sales', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'emma.wilson');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Lucas Meyer', 'lucas.meyer', 'lucas.meyer@flobizstaff.co.id', '$2y$10$dVohPg86W6fECn0cRsqcpej57.FFpJfDRVCs6mFdFNdBWyL2lw4NO', 'sales', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'lucas.meyer');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Olivia Bennett', 'olivia.bennett', 'olivia.bennett@flobizstaff.co.id', '$2y$10$fW8TUyl5MAHZykiB31t6buPqv7A8im5xY2FoNiX8gkiBgS426d.ym', 'marketing', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'olivia.bennett');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Daniel Fischer', 'daniel.fischer', 'daniel.fischer@flobizstaff.co.id', '$2y$10$hCa10yfrn.w7kIWzWkfe8.ZZJ/wX5YQ.rja.pHF32YL92mG2Znhzq', 'marketing', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'daniel.fischer');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Sophie Laurent', 'sophie.laurent', 'sophie.laurent@flobizstaff.co.id', '$2y$10$UlDaPv2LkAeYbObWDjYnueV2idjtEd3IXIVFreei8Li896B6d3FrO', 'marketing', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'sophie.laurent');


-- 022_pemasaran.sql
-- Panel Pemasaran: kampanye, biaya kampanye, media reklame, sosial media,
-- metrik, konten, strategi, dan izin. Idempoten, aman untuk MySQL 8 dan
-- MariaDB hosting gratis.
-- ATURAN: hanya CREATE TABLE IF NOT EXISTS dan INSERT IGNORE.
-- Tanpa ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS, DELIMITER,
-- stored procedure, trigger, view, CTE/window function, foreign key.
-- Tidak menulis nama database.
-- CATATAN: biaya di sini adalah pelacakan internal kampanye. Tidak menggerakkan
-- kas dan tidak membaca/menulis tabel keuangan. Tidak ada kolom HPP/margin.

-- 1. Kampanye pemasaran.
CREATE TABLE IF NOT EXISTS kampanye (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(30) NOT NULL,
  nama VARCHAR(150) NOT NULL,
  kanal VARCHAR(20) NOT NULL DEFAULT 'lainnya',
  tujuan VARCHAR(20) NOT NULL DEFAULT 'awareness',
  mulai DATE NOT NULL,
  selesai DATE NOT NULL,
  anggaran_usulan BIGINT UNSIGNED NOT NULL DEFAULT 0,
  anggaran BIGINT UNSIGNED NOT NULL DEFAULT 0,
  disetujui_oleh INT UNSIGNED DEFAULT NULL,
  target_omzet BIGINT UNSIGNED DEFAULT NULL,
  status VARCHAR(12) NOT NULL DEFAULT 'rencana',
  deskripsi VARCHAR(500) DEFAULT NULL,
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_kampanye_kode (kode),
  KEY idx_kampanye_status (status),
  KEY idx_kampanye_mulai (mulai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Biaya kampanye (pelacakan internal, bukan kas).
CREATE TABLE IF NOT EXISTS kampanye_biaya (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kampanye_id INT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  kategori VARCHAR(20) NOT NULL DEFAULT 'lainnya',
  uraian VARCHAR(150) NOT NULL,
  jumlah BIGINT UNSIGNED NOT NULL DEFAULT 0,
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_biaya_kampanye (kampanye_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Media reklame. Tanpa kolom biaya: biaya dicatat di kampanye_biaya
--    kategori media_reklame agar tidak terhitung dua kali.
CREATE TABLE IF NOT EXISTS media_reklame (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(30) NOT NULL,
  kampanye_id INT UNSIGNED DEFAULT NULL,
  jenis VARCHAR(20) NOT NULL DEFAULT 'lainnya',
  lokasi VARCHAR(150) NOT NULL,
  ukuran VARCHAR(40) DEFAULT NULL,
  vendor VARCHAR(100) DEFAULT NULL,
  mulai DATE NOT NULL,
  selesai DATE NOT NULL,
  status VARCHAR(12) NOT NULL DEFAULT 'rencana',
  catatan VARCHAR(255) DEFAULT NULL,
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_reklame_kode (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Akun sosial media.
CREATE TABLE IF NOT EXISTS sosmed_akun (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  platform VARCHAR(20) NOT NULL,
  handle VARCHAR(80) NOT NULL,
  url VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sosmed_akun (platform, handle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Metrik periodik per akun.
CREATE TABLE IF NOT EXISTS sosmed_metrik (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  akun_id INT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  pengikut INT UNSIGNED NOT NULL DEFAULT 0,
  jangkauan INT UNSIGNED NOT NULL DEFAULT 0,
  interaksi INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sosmed_metrik (akun_id, tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Konten sosial media.
CREATE TABLE IF NOT EXISTS konten_sosmed (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  akun_id INT UNSIGNED NOT NULL,
  kampanye_id INT UNSIGNED DEFAULT NULL,
  judul VARCHAR(150) NOT NULL,
  jenis VARCHAR(10) NOT NULL DEFAULT 'foto',
  jadwal DATETIME NOT NULL,
  status VARCHAR(12) NOT NULL DEFAULT 'ide',
  link VARCHAR(255) DEFAULT NULL,
  caption VARCHAR(500) DEFAULT NULL,
  jangkauan INT UNSIGNED DEFAULT NULL,
  interaksi INT UNSIGNED DEFAULT NULL,
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_konten_jadwal (jadwal),
  KEY idx_konten_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Strategi marketing.
CREATE TABLE IF NOT EXISTS strategi_marketing (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul VARCHAR(150) NOT NULL,
  jenis VARCHAR(15) NOT NULL DEFAULT 'lainnya',
  periode VARCHAR(20) DEFAULT NULL,
  isi TEXT,
  status VARCHAR(8) NOT NULL DEFAULT 'draf',
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Izin panel dan anggaran. Sales, kasir, gudang, customer: 0.
INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',     'pemasaran.view', 1),
  ('manager',   'pemasaran.view', 1),
  ('marketing', 'pemasaran.view', 1),
  ('sales',     'pemasaran.view', 0),
  ('kasir',     'pemasaran.view', 0),
  ('gudang',    'pemasaran.view', 0),
  ('customer',  'pemasaran.view', 0),
  ('admin',     'pemasaran.manage', 1),
  ('manager',   'pemasaran.manage', 1),
  ('marketing', 'pemasaran.manage', 1),
  ('sales',     'pemasaran.manage', 0),
  ('kasir',     'pemasaran.manage', 0),
  ('gudang',    'pemasaran.manage', 0),
  ('customer',  'pemasaran.manage', 0),
  ('admin',     'pemasaran.anggaran', 1),
  ('manager',   'pemasaran.anggaran', 1),
  ('marketing', 'pemasaran.anggaran', 0),
  ('sales',     'pemasaran.anggaran', 0),
  ('kasir',     'pemasaran.anggaran', 0),
  ('gudang',    'pemasaran.anggaran', 0),
  ('customer',  'pemasaran.anggaran', 0);

-- 9. DATA DUMMY untuk pengembangan. Bukan data nyata.
--    Id dan kode sengaja tetap agar INSERT IGNORE aman dijalankan ulang.
--    Tanggal memakai CURDATE()/NOW() agar relevan saat diimpor.
INSERT IGNORE INTO kampanye (id, kode, nama, kanal, tujuan, mulai, selesai, anggaran_usulan, anggaran, disetujui_oleh, target_omzet, status, deskripsi, dibuat_oleh, created_at) VALUES
(1, 'KP-260101-0001', 'Iklan Digital Jabodetabek', 'iklan_digital', 'penjualan', DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 5000000, 5000000, NULL, 25000000, 'berjalan', 'Contoh kampanye berjalan dengan anggaran disetujui.', NULL, NOW()),
(2, 'KP-260101-0002', 'Reklame Banner Pasar', 'reklame', 'awareness', DATE_ADD(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 35 DAY), 3000000, 0, NULL, 15000000, 'rencana', 'Contoh kampanye baru diusulkan, menunggu persetujuan anggaran.', NULL, NOW()),
(3, 'KP-260101-0003', 'Promo Toko Bulan Lalu', 'promo_toko', 'retensi', DATE_SUB(CURDATE(), INTERVAL 45 DAY), DATE_SUB(CURDATE(), INTERVAL 15 DAY), 2000000, 2000000, NULL, 10000000, 'selesai', 'Contoh kampanye selesai bulan lalu.', NULL, NOW());

INSERT IGNORE INTO kampanye_biaya (id, kampanye_id, tanggal, kategori, uraian, jumlah, dibuat_oleh, created_at) VALUES
(1, 1, DATE_SUB(CURDATE(), INTERVAL 18 DAY), 'iklan', 'Iklan berbayar platform digital', 1500000, NULL, NOW()),
(2, 1, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'konten', 'Produksi konten video pendek', 1000000, NULL, NOW()),
(3, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'lainnya', 'Materi pendukung kampanye', 500000, NULL, NOW()),
(4, 3, DATE_SUB(CURDATE(), INTERVAL 40 DAY), 'media_reklame', 'Cetak spanduk promo toko', 1200000, NULL, NOW()),
(5, 3, DATE_SUB(CURDATE(), INTERVAL 25 DAY), 'iklan', 'Iklan promo di radio lokal', 500000, NULL, NOW());

INSERT IGNORE INTO media_reklame (id, kode, kampanye_id, jenis, lokasi, ukuran, vendor, mulai, selesai, status, catatan, dibuat_oleh, created_at) VALUES
(1, 'MD-260101-0001', 1, 'spanduk', 'Depan toko Flobiz Apparel', '3m x 1m', 'Vendor Cetak Lokal', DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'terpasang', 'Spanduk promo utama.', NULL, NOW()),
(2, 'MD-260101-0002', 2, 'banner', 'Pasar Tradisional Bekasi', '2m x 1m', 'Vendor Cetak Lokal', DATE_ADD(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 20 DAY), 'rencana', 'Menunggu pemasangan.', NULL, NOW()),
(3, 'MD-260101-0003', 1, 'billboard', 'Jl. Raya Tangerang', '4m x 8m', 'Vendor Billboard', DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'terpasang', 'Perlu pengecekan masa tayang.', NULL, NOW());

INSERT IGNORE INTO sosmed_akun (id, platform, handle, url, is_active) VALUES
(1, 'instagram', 'flobiz_apparel', 'https://instagram.com/flobiz_apparel', 1),
(2, 'tiktok', 'flobiz_apparel', 'https://tiktok.com/@flobiz_apparel', 1),
(3, 'whatsapp', 'flobiz_apparel', NULL, 1);

-- Metrik mingguan 4 minggu terakhir untuk tiap akun.
INSERT IGNORE INTO sosmed_metrik (akun_id, tanggal, pengikut, jangkauan, interaksi)
SELECT a.id,
       DATE_SUB(CURDATE(), INTERVAL w.n WEEK),
       1200 + (a.id * 50) + (w.n * 80),
       5000 + (a.id * 200) + (w.n * 500),
       180 + (a.id * 10) + (w.n * 30)
FROM sosmed_akun a
JOIN (SELECT 0 AS n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3) w
WHERE a.platform IN ('instagram', 'tiktok', 'whatsapp');

INSERT IGNORE INTO konten_sosmed (id, akun_id, kampanye_id, judul, jenis, jadwal, status, link, caption, jangkauan, interaksi, dibuat_oleh, created_at) VALUES
(1, 1, 1, 'Ide lookbook pria rapi', 'carousel', DATE_ADD(NOW(), INTERVAL 2 DAY), 'ide', NULL, 'Konsep konten lookbook mingguan.', NULL, NULL, NULL, NOW()),
(2, 2, 1, 'Video tips padu padan', 'reels', DATE_ADD(NOW(), INTERVAL 3 DAY), 'dijadwalkan', NULL, 'Jadwal unggah video pendek.', NULL, NULL, NULL, NOW()),
(3, 1, 1, 'Postingan kemeja linen', 'foto', DATE_SUB(NOW(), INTERVAL 5 DAY), 'tayang', NULL, 'Kemeja linen nyaman untuk kerja.', 8200, 460, NULL, NOW()),
(4, 3, 1, 'Broadcast promo mingguan', 'teks', DATE_ADD(NOW(), INTERVAL 1 DAY), 'dijadwalkan', NULL, 'Pesan promo ke pelanggan.', NULL, NULL, NULL, NOW()),
(5, 2, NULL, 'Behind the scene produksi', 'video', DATE_SUB(NOW(), INTERVAL 12 DAY), 'tayang', NULL, 'Proses produksi kaos.', 12500, 780, NULL, NOW()),
(6, 1, NULL, 'Ide testimoni pelanggan', 'story', DATE_ADD(NOW(), INTERVAL 4 DAY), 'ide', NULL, 'Kumpulan testimoni pelanggan.', NULL, NULL, NULL, NOW());

INSERT IGNORE INTO strategi_marketing (id, judul, jenis, periode, isi, status, dibuat_oleh) VALUES
(1, 'Segmentasi target pasar pria 20-35 tahun Jabodetabek', 'segmentasi', DATE_FORMAT(CURDATE(), '%Y'), 'Target utama pria usia 20 sampai 35 tahun di Jabodetabek. Fokus pada pekerja kantoran dan mahasiswa yang mencari pakaian rapi untuk kerja dan kuliah. Prioritas kota: Jakarta, Bogor, Depok, Bekasi, Tangerang, dan Tangerang Selatan.', 'aktif', NULL),
(2, 'Positioning: rapi, nyaman, percaya diri', 'positioning', DATE_FORMAT(CURDATE(), '%Y'), 'Positioning merek: rapi, nyaman, dan percaya diri. Pesan utama menekankan bahan nyaman untuk aktivitas harian dengan tampilan rapi. Nada komunikasi hangat, sederhana, dan tidak berlebihan.', 'aktif', NULL);


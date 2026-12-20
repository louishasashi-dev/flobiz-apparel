-- 030_rekonsiliasi_bank.sql
-- Tabel rekonsiliasi saldo bank vs saldo buku. Idempoten.

CREATE TABLE IF NOT EXISTS `rekonsiliasi_bank` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `rekening_id` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `saldo_bank` bigint(20) NOT NULL DEFAULT 0,
  `saldo_buku` bigint(20) NOT NULL DEFAULT 0,
  `selisih` bigint(20) NOT NULL DEFAULT 0,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selisih',
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rekon_rekening_tanggal` (`rekening_id`, `tanggal`),
  KEY `idx_rekon_tanggal` (`tanggal`),
  KEY `idx_rekon_rekening` (`rekening_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

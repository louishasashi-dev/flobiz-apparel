-- Insentif staf (tahap 1): hitung, simpan draft, finalkan. Belum ada pembayaran.
CREATE TABLE IF NOT EXISTS `insentif_staf` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `periode` char(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int unsigned NOT NULL,
  `peran` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dasar_nilai` bigint NOT NULL DEFAULT '0',
  `tarif` decimal(10,2) NOT NULL DEFAULT '0.00',
  `jumlah` bigint NOT NULL DEFAULT '0',
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `biaya_id` int NULL DEFAULT NULL,
  `dihitung_oleh` int NULL DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_insentif_periode_user` (`periode`,`user_id`),
  KEY `idx_insentif_periode` (`periode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

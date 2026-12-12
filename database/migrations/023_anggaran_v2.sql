-- 023_anggaran_v2.sql
-- Anggaran v2 tahap 1: atur dan pantau saja, TANPA membatasi transaksi.
-- Tabel: anggaran_utama (pagu utama per bulan) + anggaran_pos (alokasi per pos).
-- Idempoten, MySQL/MariaDB. Tanpa ADD COLUMN IF NOT EXISTS, DELIMITER,
-- stored procedure, trigger, view, atau foreign key. Tidak menulis nama database.

CREATE TABLE IF NOT EXISTS anggaran_utama (
  periode CHAR(7) NOT NULL,
  acuan BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
  rasio_hpp DECIMAL(5,4) NOT NULL DEFAULT 0,
  laba_min_persen DECIMAL(5,2) NOT NULL DEFAULT 10.00,
  diatur_oleh INT(10) UNSIGNED DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (periode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS anggaran_pos (
  periode CHAR(7) NOT NULL,
  pos VARCHAR(20) NOT NULL,
  mode VARCHAR(10) NOT NULL DEFAULT 'manual',
  persen DECIMAL(5,2) DEFAULT NULL,
  jumlah BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (periode, pos)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

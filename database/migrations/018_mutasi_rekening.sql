-- 018_mutasi_rekening.sql
-- Buku kas: mutasi rekening (masuk/keluar) dan saldo berjalan. Idempoten, MySQL/MariaDB.
-- ATURAN: tanpa ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS, DELIMITER,
-- stored procedure, trigger, view, CTE/window function. Tidak menulis nama database.
-- Tabel mutasi_rekening sengaja TANPA foreign key: integritas lewat validasi server.

CREATE TABLE IF NOT EXISTS mutasi_rekening (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(30) NOT NULL,
  tanggal DATE NOT NULL,
  rekening_id INT(10) UNSIGNED NOT NULL,
  jenis VARCHAR(10) NOT NULL,
  jumlah BIGINT(20) UNSIGNED NOT NULL,
  sumber VARCHAR(20) NOT NULL,
  ref_id INT(10) UNSIGNED DEFAULT NULL,
  transfer_kode VARCHAR(30) DEFAULT NULL,
  keterangan VARCHAR(255) DEFAULT NULL,
  dibuat_oleh INT(10) UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_mutasi_kode (kode),
  KEY idx_mutasi_rekening (rekening_id),
  KEY idx_mutasi_tanggal (tanggal),
  KEY idx_mutasi_sumber_ref (sumber, ref_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Backfill idempoten: biaya lama yang sudah punya rekening tetapi belum punya
-- mutasi pasangan dibuatkan satu mutasi keluar. Biaya tanpa rekening dilewati.
-- Pemeriksaan NOT EXISTS mencegah duplikat saat file dijalankan ulang.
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

-- Tidak ada data dummy mutasi: mutasi hanya dari transaksi nyata.

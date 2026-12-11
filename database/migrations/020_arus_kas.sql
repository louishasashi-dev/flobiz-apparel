-- 020_arus_kas.sql
-- Arus kas: pemetaan metode bayar penjualan ke rekening (rekening_metode).
-- Idempoten, kompatibel MySQL dan MariaDB/hosting gratis.
-- ATURAN: hanya CREATE TABLE IF NOT EXISTS + INSERT IGNORE. Tanpa perintah khusus klien, ALTER,
-- ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS, stored procedure,
-- trigger, view, CTE/window function. Tidak menulis nama database.
-- Tabel sengaja TANPA foreign key: integritas lewat validasi server.

CREATE TABLE IF NOT EXISTS rekening_metode (
  metode VARCHAR(30) NOT NULL,
  rekening_id INT(10) UNSIGNED NOT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (metode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY pemetaan awal (bukan data mutasi): kas/COD ke rekening kas,
-- non-tunai ke rekening bank, sisanya ke '*' sebagai cadangan.
-- Dicari berdasarkan NAMA rekening seed, bukan id hardcode. Bila rekening tidak
-- ada, baris tidak dibuat (aman untuk instalasi berbeda).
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

-- Tidak ada mutasi dummy: mutasi hanya dari transaksi nyata.

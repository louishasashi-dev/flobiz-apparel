-- 010_bahan_baku_supplier.sql
-- R1: tabel bahan baku + supplier, relasi ke produk.
-- Idempoten (aman dijalankan ulang). Cocokkan tipe id dengan products/categories (INT UNSIGNED).

CREATE TABLE IF NOT EXISTS bahan_baku (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  jenis VARCHAR(50) DEFAULT NULL,
  satuan VARCHAR(20) NOT NULL DEFAULT 'meter',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_bahan_baku_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS supplier (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(150) NOT NULL,
  kontak VARCHAR(100) DEFAULT NULL,
  telepon VARCHAR(30) DEFAULT NULL,
  alamat TEXT NULL,
  kota VARCHAR(100) DEFAULT NULL,
  bahan_baku_id INT(10) UNSIGNED NOT NULL,
  harga_per_satuan INT(11) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_supplier_bahan_baku (bahan_baku_id),
  CONSTRAINT fk_supplier_bahan_baku FOREIGN KEY (bahan_baku_id) REFERENCES bahan_baku (id) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- MySQL/MariaDB aman: tambah kolom hanya jika belum ada (tanpa ADD COLUMN IF NOT EXISTS).
SET @col_ada := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'bahan_baku_id'
);
SET @sql_col := IF(@col_ada = 0,
  'ALTER TABLE products ADD COLUMN bahan_baku_id INT(10) UNSIGNED NULL DEFAULT NULL AFTER category_id',
  'SELECT 1'
);
PREPARE stmt_col FROM @sql_col;
EXECUTE stmt_col;
DEALLOCATE PREPARE stmt_col;

-- Index idempoten (tanpa CREATE INDEX IF NOT EXISTS).
SET @idx_ada := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND INDEX_NAME = 'idx_products_bahan_baku'
);
SET @sql_idx := IF(@idx_ada = 0,
  'CREATE INDEX idx_products_bahan_baku ON products (bahan_baku_id)',
  'SELECT 1'
);
PREPARE stmt_idx FROM @sql_idx;
EXECUTE stmt_idx;
DEALLOCATE PREPARE stmt_idx;

-- DATA DUMMY (demonstrasi). Aman diulang: INSERT IGNORE pakai nama unik / id tetap.
INSERT IGNORE INTO bahan_baku (id, nama, jenis, satuan, is_active) VALUES
  (1,  'Katun Combed 24s',    'Katun',   'meter', 1),
  (2,  'Katun Combed 30s',    'Katun',   'meter', 1),
  (3,  'Katun Oxford',        'Katun',   'meter', 1),
  (4,  'Katun Linen',         'Linen',   'meter', 1),
  (5,  'Flanel',              'Flanel',  'meter', 1),
  (6,  'Denim Selvedge 14oz', 'Denim',   'meter', 1),
  (7,  'Twill Chino',         'Twill',   'meter', 1),
  (8,  'Ripstop',             'Ripstop', 'meter', 1),
  (9,  'Fleece Cotton',       'Fleece',  'meter', 1),
  (10, 'Baby Terry',          'Terry',   'meter', 1);

-- DATA DUMMY supplier (satu supplier = satu bahan baku). Beberapa bahan punya 2 supplier.
INSERT IGNORE INTO supplier (id, nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active) VALUES
  (1, 'PT Tekstil Bandung Jaya',     'Hendra',  '022-7301101', 'Jl. Cigondewah Kaler No. 12',      'Bandung',   (SELECT id FROM bahan_baku WHERE nama='Katun Combed 24s' LIMIT 1),    32000, 1),
  (2, 'CV Kaos Polos Majalaya',      'Rina',    '022-5952202', 'Jl. Raya Majalaya No. 88',         'Majalaya',  (SELECT id FROM bahan_baku WHERE nama='Katun Combed 24s' LIMIT 1),    30500, 1),
  (3, 'CV Oxford Prima Bandung',     'Asep',    '022-7203303', 'Jl. Holis No. 45',                 'Bandung',   (SELECT id FROM bahan_baku WHERE nama='Katun Oxford' LIMIT 1),        38500, 1),
  (4, 'UD Solo Linen Sejahtera',     'Budi',    '0271-734404', 'Jl. Dr. Rajiman No. 21',           'Solo',      (SELECT id FROM bahan_baku WHERE nama='Katun Linen' LIMIT 1),         42000, 1),
  (5, 'CV Flanel Lembut Bandung',    'Dedi',    '022-6035505', 'Jl. Cibaduyut Raya No. 77',        'Bandung',   (SELECT id FROM bahan_baku WHERE nama='Flanel' LIMIT 1),              45000, 1),
  (6, 'PT Denim Nusantara Tangerang','Yusuf',   '021-5906606', 'Jl. Industri Raya III No. 5',      'Tangerang', (SELECT id FROM bahan_baku WHERE nama='Denim Selvedge 14oz' LIMIT 1), 78000, 1),
  (7, 'CV Chino Makmur Solo',        'Slamet',  '0271-655707', 'Jl. Ki Hajar Dewantara No. 14',    'Solo',      (SELECT id FROM bahan_baku WHERE nama='Twill Chino' LIMIT 1),         41000, 1),
  (8, 'PT Ripstop Surabaya Mandiri', 'Agus',    '031-8488808', 'Jl. Rungkut Industri No. 30',      'Surabaya',  (SELECT id FROM bahan_baku WHERE nama='Ripstop' LIMIT 1),             39500, 1);

-- Isi products.bahan_baku_id berdasarkan NAMA bahan/produk (tanpa id hardcode).
-- Aturan: cocokkan kata kunci nama produk dulu; jika tidak cocok, pakai default per kategori.
UPDATE products p
LEFT JOIN categories c ON c.id = p.category_id
SET p.bahan_baku_id = (
  SELECT bb.id FROM bahan_baku bb WHERE bb.nama = (
    CASE
      WHEN LOWER(p.name) LIKE '%flanel%' THEN 'Flanel'
      WHEN LOWER(p.name) LIKE '%linen%' THEN 'Katun Linen'
      WHEN LOWER(p.name) LIKE '%oxford%' THEN 'Katun Oxford'
      WHEN LOWER(p.name) LIKE '%denim%' OR LOWER(p.name) LIKE '%jeans%' OR LOWER(p.name) LIKE '%selvedge%' THEN 'Denim Selvedge 14oz'
      WHEN LOWER(p.name) LIKE '%ripstop%' THEN 'Ripstop'
      WHEN LOWER(p.name) LIKE '%chino%' THEN 'Twill Chino'
      WHEN LOWER(p.name) LIKE '%combed 24%' OR (LOWER(p.name) LIKE '%combed%' AND LOWER(p.name) LIKE '%24%') THEN 'Katun Combed 24s'
      WHEN LOWER(p.name) LIKE '%combed 30%' OR (LOWER(p.name) LIKE '%combed%' AND LOWER(p.name) LIKE '%30%') THEN 'Katun Combed 30s'
      WHEN LOWER(p.name) LIKE '%fleece%' OR LOWER(p.name) LIKE '%hoodie%' THEN 'Fleece Cotton'
      WHEN LOWER(p.name) LIKE '%terry%' THEN 'Baby Terry'
      ELSE (
        CASE
          WHEN LOWER(COALESCE(c.name,'')) = 'kemeja' THEN 'Katun Oxford'
          WHEN LOWER(COALESCE(c.name,'')) = 'kaos' THEN 'Katun Combed 24s'
          WHEN LOWER(COALESCE(c.name,'')) LIKE '%hoodie%' THEN 'Fleece Cotton'
          WHEN LOWER(COALESCE(c.name,'')) = 'celana panjang' THEN 'Twill Chino'
          WHEN LOWER(COALESCE(c.name,'')) = 'celana pendek' THEN 'Twill Chino'
          ELSE 'Katun Combed 24s'
        END
      )
    END
  ) LIMIT 1
)
WHERE p.bahan_baku_id IS NULL;

-- Verifikasi manual:
-- SELECT p.id, p.sku, p.name, c.name AS kategori, bb.nama AS bahan_baku
-- FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN bahan_baku bb ON bb.id=p.bahan_baku_id
-- ORDER BY p.id;
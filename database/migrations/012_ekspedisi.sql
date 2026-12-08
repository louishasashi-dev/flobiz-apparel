-- 012_ekspedisi.sql
-- Ekspedisi pihak ketiga + data pengiriman di pesanan (idempoten, MySQL/MariaDB).

CREATE TABLE IF NOT EXISTS ekspedisi (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  jenis VARCHAR(20) NOT NULL DEFAULT 'reguler',
  zona VARCHAR(20) NOT NULL DEFAULT 'semua',
  kontak VARCHAR(100) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_ekspedisi_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY ekspedisi. Aman diulang: nama unik + INSERT IGNORE.
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
  ('GoSend',       'instan',  'jabodetabek', '0800-1-500-500', 1),
  ('Grab Express', 'instan',  'jabodetabek', '021-50663888',   1),
  ('Lalamove',     'instan',  'jabodetabek', '021-50905999',   1),
  ('JNE',          'reguler', 'luar',        '021-29278888',   1),
  ('J&T Express',  'reguler', 'luar',        '021-80661888',   1),
  ('SiCepat',      'reguler', 'luar',        '021-50200050',   1);

-- MySQL/MariaDB aman: tambah kolom ke orders hanya jika belum ada.
SET @col_ekspedisi := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'ekspedisi_id'
);
SET @sql_ekspedisi := IF(@col_ekspedisi = 0,
  'ALTER TABLE orders ADD COLUMN ekspedisi_id INT(10) UNSIGNED NULL DEFAULT NULL AFTER payment_method',
  'SELECT 1'
);
PREPARE stmt_ekspedisi FROM @sql_ekspedisi;
EXECUTE stmt_ekspedisi;
DEALLOCATE PREPARE stmt_ekspedisi;

SET @col_resi := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'no_resi'
);
SET @sql_resi := IF(@col_resi = 0,
  'ALTER TABLE orders ADD COLUMN no_resi VARCHAR(60) NULL DEFAULT NULL AFTER ekspedisi_id',
  'SELECT 1'
);
PREPARE stmt_resi FROM @sql_resi;
EXECUTE stmt_resi;
DEALLOCATE PREPARE stmt_resi;

SET @col_dikirim := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'dikirim_at'
);
SET @sql_dikirim := IF(@col_dikirim = 0,
  'ALTER TABLE orders ADD COLUMN dikirim_at DATETIME NULL DEFAULT NULL AFTER no_resi',
  'SELECT 1'
);
PREPARE stmt_dikirim FROM @sql_dikirim;
EXECUTE stmt_dikirim;
DEALLOCATE PREPARE stmt_dikirim;

-- Index idempoten (tanpa CREATE INDEX IF NOT EXISTS).
SET @idx_ada := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND INDEX_NAME = 'idx_orders_ekspedisi'
);
SET @sql_idx := IF(@idx_ada = 0,
  'CREATE INDEX idx_orders_ekspedisi ON orders (ekspedisi_id)',
  'SELECT 1'
);
PREPARE stmt_idx FROM @sql_idx;
EXECUTE stmt_idx;
DEALLOCATE PREPARE stmt_idx;

-- Izin baru: hanya admin dan manager.
INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',    'ekspedisi.manage', 1),
  ('manager',  'ekspedisi.manage', 1),
  ('kasir',    'ekspedisi.manage', 0),
  ('customer', 'ekspedisi.manage', 0),
  ('gudang',   'ekspedisi.manage', 0);

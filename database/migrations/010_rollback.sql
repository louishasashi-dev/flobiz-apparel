-- 010_rollback.sql (R1 bahan baku/supplier)
-- Rollback aman: lepas FK/index/kolom produk lalu drop tabel.
-- MySQL/MariaDB aman via information_schema + prepared statement (tanpa IF EXISTS MariaDB-only).

-- Lepas FK jika ada (nama bisa beda; coba nama yang dipakai manual).
SET @fk_ada := (
  SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
  WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'products'
    AND CONSTRAINT_NAME = 'fk_products_bahan_baku' AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @sql_fk := IF(@fk_ada > 0,
  'ALTER TABLE products DROP FOREIGN KEY fk_products_bahan_baku',
  'SELECT 1'
);
PREPARE stmt_fk FROM @sql_fk;
EXECUTE stmt_fk;
DEALLOCATE PREPARE stmt_fk;

-- Lepas index jika ada.
SET @idx_ada := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND INDEX_NAME = 'idx_products_bahan_baku'
);
SET @sql_idx := IF(@idx_ada > 0,
  'DROP INDEX idx_products_bahan_baku ON products',
  'SELECT 1'
);
PREPARE stmt_idx FROM @sql_idx;
EXECUTE stmt_idx;
DEALLOCATE PREPARE stmt_idx;

-- Lepas kolom jika ada.
SET @col_ada := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'bahan_baku_id'
);
SET @sql_col := IF(@col_ada > 0,
  'ALTER TABLE products DROP COLUMN bahan_baku_id',
  'SELECT 1'
);
PREPARE stmt_col FROM @sql_col;
EXECUTE stmt_col;
DEALLOCATE PREPARE stmt_col;

DROP TABLE IF EXISTS supplier;
DROP TABLE IF EXISTS bahan_baku;
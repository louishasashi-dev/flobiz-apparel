-- 012_rollback.sql (ekspedisi pihak ketiga)
-- MySQL/MariaDB aman via information_schema + prepared statement.

SET @idx_ada := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND INDEX_NAME = 'idx_orders_ekspedisi'
);
SET @sql_idx := IF(@idx_ada > 0,
  'DROP INDEX idx_orders_ekspedisi ON orders',
  'SELECT 1'
);
PREPARE stmt_idx FROM @sql_idx;
EXECUTE stmt_idx;
DEALLOCATE PREPARE stmt_idx;

SET @col_dikirim := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'dikirim_at'
);
SET @sql_dikirim := IF(@col_dikirim > 0,
  'ALTER TABLE orders DROP COLUMN dikirim_at',
  'SELECT 1'
);
PREPARE stmt_dikirim FROM @sql_dikirim;
EXECUTE stmt_dikirim;
DEALLOCATE PREPARE stmt_dikirim;

SET @col_resi := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'no_resi'
);
SET @sql_resi := IF(@col_resi > 0,
  'ALTER TABLE orders DROP COLUMN no_resi',
  'SELECT 1'
);
PREPARE stmt_resi FROM @sql_resi;
EXECUTE stmt_resi;
DEALLOCATE PREPARE stmt_resi;

SET @col_ekspedisi := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'ekspedisi_id'
);
SET @sql_ekspedisi := IF(@col_ekspedisi > 0,
  'ALTER TABLE orders DROP COLUMN ekspedisi_id',
  'SELECT 1'
);
PREPARE stmt_ekspedisi FROM @sql_ekspedisi;
EXECUTE stmt_ekspedisi;
DEALLOCATE PREPARE stmt_ekspedisi;

DROP TABLE IF EXISTS ekspedisi;

DELETE FROM role_permissions WHERE permission = 'ekspedisi.manage';

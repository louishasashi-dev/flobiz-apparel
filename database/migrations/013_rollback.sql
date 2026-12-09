-- 013_rollback.sql (belanja bahan baku)
-- MySQL/MariaDB aman.

DROP TABLE IF EXISTS belanja_bahan;

SET @col_stok := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'bahan_baku' AND COLUMN_NAME = 'stok'
);
SET @sql_stok := IF(@col_stok > 0,
	'ALTER TABLE bahan_baku DROP COLUMN stok',
	'SELECT 1'
);
PREPARE stmt_stok FROM @sql_stok;
EXECUTE stmt_stok;
DEALLOCATE PREPARE stmt_stok;

-- 015_rollback.sql (anggaran belanja bahan + biaya produksi)
-- MySQL/MariaDB aman.

DROP TABLE IF EXISTS anggaran_bahan;

SET @col_bp := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'biaya_produksi'
);
SET @sql_bp := IF(@col_bp > 0, 'ALTER TABLE products DROP COLUMN biaya_produksi', 'SELECT 1');
PREPARE stmt_bp FROM @sql_bp;
EXECUTE stmt_bp;
DEALLOCATE PREPARE stmt_bp;

SET @col_tb := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produksi' AND COLUMN_NAME = 'total_biaya'
);
SET @sql_tb := IF(@col_tb > 0, 'ALTER TABLE produksi DROP COLUMN total_biaya', 'SELECT 1');
PREPARE stmt_tb FROM @sql_tb;
EXECUTE stmt_tb;
DEALLOCATE PREPARE stmt_tb;

SET @col_bu := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produksi' AND COLUMN_NAME = 'biaya_per_unit'
);
SET @sql_bu := IF(@col_bu > 0, 'ALTER TABLE produksi DROP COLUMN biaya_per_unit', 'SELECT 1');
PREPARE stmt_bu FROM @sql_bu;
EXECUTE stmt_bu;
DEALLOCATE PREPARE stmt_bu;

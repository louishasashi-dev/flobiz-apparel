-- 014_rollback.sql (produksi ulang produk)
-- MySQL/MariaDB aman. Urutan: child dulu, lalu parent, lalu kolom.

DROP TABLE IF EXISTS produksi_item;
DROP TABLE IF EXISTS produksi;

SET @col_bpu := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'bahan_per_unit'
);
SET @sql_bpu := IF(@col_bpu > 0,
	'ALTER TABLE products DROP COLUMN bahan_per_unit',
	'SELECT 1'
);
PREPARE stmt_bpu FROM @sql_bpu;
EXECUTE stmt_bpu;
DEALLOCATE PREPARE stmt_bpu;

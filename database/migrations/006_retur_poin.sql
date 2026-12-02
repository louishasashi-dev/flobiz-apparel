-- Tambah kolom poin yang ditarik saat refund. Aman dijalankan ulang.
SET @has_points_reversed = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'returns'
    AND COLUMN_NAME = 'points_reversed'
);

SET @sql = IF(
  @has_points_reversed = 0,
  'ALTER TABLE returns ADD COLUMN points_reversed INT(11) NOT NULL DEFAULT 0 AFTER amount',
  'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

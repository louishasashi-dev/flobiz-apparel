-- 015_anggaran_biaya_produksi.sql
-- Anggaran belanja bahan baku + biaya produksi per produk. Idempoten, MySQL/MariaDB.

CREATE TABLE IF NOT EXISTS anggaran_bahan (
	id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
	periode CHAR(7) NOT NULL,
	jumlah BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
	catatan VARCHAR(255) DEFAULT NULL,
	diatur_oleh INT(10) UNSIGNED DEFAULT NULL,
	updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (id),
	UNIQUE KEY uq_anggaran_periode (periode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- products.biaya_produksi (biaya produksi per pcs, rupiah).
SET @col_bp := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'biaya_produksi'
);
SET @sql_bp := IF(@col_bp = 0,
	'ALTER TABLE products ADD COLUMN biaya_produksi INT UNSIGNED NOT NULL DEFAULT 0 AFTER bahan_per_unit',
	'SELECT 1'
);
PREPARE stmt_bp FROM @sql_bp;
EXECUTE stmt_bp;
DEALLOCATE PREPARE stmt_bp;

-- produksi.biaya_per_unit (snapshot saat selesai).
SET @col_bu := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produksi' AND COLUMN_NAME = 'biaya_per_unit'
);
SET @sql_bu := IF(@col_bu = 0,
	'ALTER TABLE produksi ADD COLUMN biaya_per_unit INT UNSIGNED NOT NULL DEFAULT 0 AFTER kebutuhan_bahan',
	'SELECT 1'
);
PREPARE stmt_bu FROM @sql_bu;
EXECUTE stmt_bu;
DEALLOCATE PREPARE stmt_bu;

-- produksi.total_biaya (snapshot saat selesai).
SET @col_tb := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produksi' AND COLUMN_NAME = 'total_biaya'
);
SET @sql_tb := IF(@col_tb = 0,
	'ALTER TABLE produksi ADD COLUMN total_biaya BIGINT UNSIGNED NOT NULL DEFAULT 0 AFTER biaya_per_unit',
	'SELECT 1'
);
PREPARE stmt_tb FROM @sql_tb;
EXECUTE stmt_tb;
DEALLOCATE PREPARE stmt_tb;

-- DATA DUMMY / nilai awal (idempoten, aman diulang).
-- Anggaran bulan berjalan default Rp 50.000.000 (hanya jika belum ada).
INSERT IGNORE INTO anggaran_bahan (periode, jumlah, catatan, updated_at)
VALUES (DATE_FORMAT(CURDATE(), '%Y-%m'), 50000000, 'Anggaran awal bulan berjalan', NOW());

-- Biaya produksi per pcs berdasarkan kategori. Hanya isi yang masih 0.
UPDATE products p
JOIN categories c ON c.id = p.category_id
SET p.biaya_produksi = CASE
	WHEN c.name = 'Kemeja' THEN 15000
	WHEN c.name = 'Kaos' THEN 10000
	WHEN c.name = 'Hoodie' THEN 25000
	WHEN c.name = 'Celana Panjang' THEN 20000
	WHEN c.name = 'Celana Pendek' THEN 12000
	ELSE p.biaya_produksi
END
WHERE p.biaya_produksi = 0;

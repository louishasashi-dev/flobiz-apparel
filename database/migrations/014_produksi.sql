-- 014_produksi.sql
-- Produksi ulang produk (konsumsi bahan baku, tambah stok per ukuran). Idempoten, MySQL/MariaDB.

-- products.bahan_per_unit (kebutuhan bahan per pcs).
SET @col_bpu := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'bahan_per_unit'
);
SET @sql_bpu := IF(@col_bpu = 0,
	'ALTER TABLE products ADD COLUMN bahan_per_unit DECIMAL(10,2) NULL DEFAULT NULL AFTER stock',
	'SELECT 1'
);
PREPARE stmt_bpu FROM @sql_bpu;
EXECUTE stmt_bpu;
DEALLOCATE PREPARE stmt_bpu;

CREATE TABLE IF NOT EXISTS produksi (
	id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
	kode VARCHAR(30) NOT NULL,
	product_id INT(10) UNSIGNED NOT NULL,
	bahan_baku_id INT(10) UNSIGNED NOT NULL,
	total_qty INT(10) NOT NULL,
	kebutuhan_bahan DECIMAL(12,2) NOT NULL,
	status VARCHAR(20) NOT NULL DEFAULT 'direncanakan',
	catatan VARCHAR(255) DEFAULT NULL,
	dibuat_oleh INT(10) UNSIGNED DEFAULT NULL,
	tanggal DATE NOT NULL,
	selesai_at DATETIME DEFAULT NULL,
	created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (id),
	UNIQUE KEY uq_produksi_kode (kode),
	KEY idx_produksi_product (product_id),
	KEY idx_produksi_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS produksi_item (
	id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
	produksi_id INT(10) UNSIGNED NOT NULL,
	size VARCHAR(5) NOT NULL,
	qty INT(10) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE KEY uq_produksi_item_size (produksi_id, size),
	KEY idx_produksi_item_prod (produksi_id),
	CONSTRAINT fk_produksi_item FOREIGN KEY (produksi_id) REFERENCES produksi (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY / nilai awal (idempoten, aman diulang).
-- Kebutuhan bahan per pcs berdasarkan kategori. Hanya isi yang masih NULL.
UPDATE products p
JOIN categories c ON c.id = p.category_id
SET p.bahan_per_unit = CASE
	WHEN c.name = 'Kemeja' THEN 1.80
	WHEN c.name = 'Kaos' THEN 1.20
	WHEN c.name = 'Hoodie' THEN 2.50
	WHEN c.name = 'Celana Panjang' THEN 1.60
	WHEN c.name = 'Celana Pendek' THEN 1.00
	ELSE p.bahan_per_unit
END
WHERE p.bahan_per_unit IS NULL;

-- Naikkan stok bahan baku yang 0 menjadi 300 agar demo produksi bisa dijalankan.
-- Tidak menyentuh bahan yang sudah punya stok (> 0).
UPDATE bahan_baku SET stok = 300.00 WHERE stok = 0;

-- Tidak ada baris produksi dummy berstatus selesai (agar tidak mengubah stok produk secara tidak terlihat).

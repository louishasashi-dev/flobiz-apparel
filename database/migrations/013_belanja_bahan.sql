-- 013_belanja_bahan.sql
-- Belanja/isi ulang bahan baku per supplier. Idempoten, MySQL/MariaDB.
-- ATURAN: 1 supplier = 1 bahan baku. Stok bahan baku bertambah hanya saat status diterima.

-- Kolom stok bahan baku (belum ada di schema awal).
SET @col_stok := (
	SELECT COUNT(*) FROM information_schema.COLUMNS
	WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'bahan_baku' AND COLUMN_NAME = 'stok'
);
SET @sql_stok := IF(@col_stok = 0,
	'ALTER TABLE bahan_baku ADD COLUMN stok DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER satuan',
	'SELECT 1'
);
PREPARE stmt_stok FROM @sql_stok;
EXECUTE stmt_stok;
DEALLOCATE PREPARE stmt_stok;

CREATE TABLE IF NOT EXISTS belanja_bahan (
	id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
	kode VARCHAR(30) NOT NULL,
	supplier_id INT(10) UNSIGNED NOT NULL,
	bahan_baku_id INT(10) UNSIGNED NOT NULL,
	qty DECIMAL(12,2) NOT NULL,
	harga_satuan INT(10) UNSIGNED NOT NULL,
	total INT(10) UNSIGNED NOT NULL,
	status VARCHAR(20) NOT NULL DEFAULT 'dipesan',
	catatan VARCHAR(255) DEFAULT NULL,
	dibuat_oleh INT(10) UNSIGNED DEFAULT NULL,
	tanggal DATE NOT NULL,
	diterima_at DATETIME DEFAULT NULL,
	created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (id),
	UNIQUE KEY uq_belanja_bahan_kode (kode),
	KEY idx_belanja_supplier (supplier_id),
	KEY idx_belanja_bahan (bahan_baku_id),
	KEY idx_belanja_status (status),
	CONSTRAINT fk_belanja_supplier FOREIGN KEY (supplier_id) REFERENCES supplier (id) ON UPDATE CASCADE,
	CONSTRAINT fk_belanja_bahan FOREIGN KEY (bahan_baku_id) REFERENCES bahan_baku (id) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY belanja bahan. Aman diulang: kode unik + INSERT IGNORE.
-- id supplier/bahan mengacu seed bajuu_pos.sql: 1->bahan 1, 3->bahan 3, 5->bahan 5.
INSERT IGNORE INTO belanja_bahan
	(id, kode, supplier_id, bahan_baku_id, qty, harga_satuan, total, status, catatan, dibuat_oleh, tanggal, diterima_at, created_at)
VALUES
	(1, 'PB-261201-0001', 1, 1, 100.00, 32000, 3200000, 'diterima', 'Isi ulang awal katun combed', 1, '2026-12-01', '2026-12-01 10:00:00', '2026-12-01 09:00:00'),
	(2, 'PB-261205-0001', 3, 3, 50.00, 38500, 1925000, 'dipesan', 'Pesanan oxford untuk produksi', 1, '2026-12-05', NULL, '2026-12-05 09:30:00'),
	(3, 'PB-261203-0001', 5, 5, 30.00, 45000, 1350000, 'batal', 'Dibatalkan, ganti spesifikasi', 1, '2026-12-03', NULL, '2026-12-03 14:00:00');

-- Stok awal konsisten: jumlah qty transaksi diterima (tidak dobel, dihitung ulang).
UPDATE bahan_baku bb
SET bb.stok = COALESCE((
	SELECT SUM(bl.qty) FROM belanja_bahan bl
	WHERE bl.bahan_baku_id = bb.id AND bl.status = 'diterima'
), 0);

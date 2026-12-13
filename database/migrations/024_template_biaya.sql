-- 024_template_biaya.sql
-- Template biaya tetap: kerangka isian form Biaya, tidak mencatat uang keluar.
-- Idempoten, tanpa PREPARE/DELIMITER/trigger/view/foreign key.
CREATE TABLE IF NOT EXISTS template_biaya (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  kategori_id INT(10) UNSIGNED NOT NULL,
  jumlah BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
  rekening_id INT(10) UNSIGNED DEFAULT NULL,
  catatan VARCHAR(255) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_template_biaya_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

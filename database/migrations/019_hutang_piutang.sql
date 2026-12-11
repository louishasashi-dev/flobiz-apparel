-- 019_hutang_piutang.sql
-- Hutang & piutang: kewajiban/tagihan ke satu pihak dan pembayarannya.
-- Idempoten, kompatibel MySQL dan MariaDB/hosting gratis.
-- ATURAN: hanya CREATE TABLE IF NOT EXISTS + INSERT IGNORE. Tanpa perintah
-- khusus klien, ALTER, ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS,
-- stored procedure, trigger, view, CTE/window function. Tidak menulis nama database.
-- Tabel sengaja TANPA foreign key: integritas lewat validasi server.
-- Mencatat hutang/piutang TIDAK menggerakkan kas. Kas bergerak saat pembayaran.

CREATE TABLE IF NOT EXISTS hutang_piutang (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(30) NOT NULL,
  jenis VARCHAR(10) NOT NULL,
  pihak VARCHAR(150) NOT NULL,
  kontak VARCHAR(100) DEFAULT NULL,
  tanggal DATE NOT NULL,
  jatuh_tempo DATE DEFAULT NULL,
  jumlah BIGINT(20) UNSIGNED NOT NULL,
  keterangan VARCHAR(255) DEFAULT NULL,
  is_batal TINYINT(1) NOT NULL DEFAULT 0,
  dibuat_oleh INT(10) UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_hp_kode (kode),
  KEY idx_hp_jenis (jenis),
  KEY idx_hp_jatuh_tempo (jatuh_tempo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pembayaran_hp (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  hp_id INT(10) UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  jumlah BIGINT(20) UNSIGNED NOT NULL,
  rekening_id INT(10) UNSIGNED NOT NULL,
  keterangan VARCHAR(255) DEFAULT NULL,
  dibuat_oleh INT(10) UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_php_hp (hp_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY contoh (bukan transaksi nyata, tanpa pembayaran dan tanpa mutasi kas).
-- Kode tetap agar INSERT IGNORE tidak menduplikasi saat file dijalankan ulang.
INSERT IGNORE INTO hutang_piutang (kode, jenis, pihak, kontak, tanggal, jatuh_tempo, jumlah, keterangan, is_batal) VALUES
('HT-260101-0001', 'hutang', 'PT Tekstil Bandung Jaya', '081200000101', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 12500000, 'Pembelian kain batch produksi', 0),
('HT-260101-0002', 'hutang', 'Pemilik Ruko', '081200000102', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 8000000, 'Sewa ruko bulan berjalan', 0),
('PT-260101-0001', 'piutang', 'Komunitas Grosir Bandung', '081200000201', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 4500000, 'Pesanan grosir komunitas', 0),
('PT-260101-0002', 'piutang', 'Kasbon Karyawan', '081200000202', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 20 DAY), 1500000, 'Kasbon karyawan toko', 0);

-- 022_pemasaran.sql
-- Panel Pemasaran: kampanye, biaya kampanye, media reklame, sosial media,
-- metrik, konten, strategi, dan izin. Idempoten, aman untuk MySQL 8 dan
-- MariaDB hosting gratis.
-- ATURAN: hanya CREATE TABLE IF NOT EXISTS dan INSERT IGNORE.
-- Tanpa ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS, DELIMITER,
-- stored procedure, trigger, view, CTE/window function, foreign key.
-- Tidak menulis nama database.
-- CATATAN: biaya di sini adalah pelacakan internal kampanye. Tidak menggerakkan
-- kas dan tidak membaca/menulis tabel keuangan. Tidak ada kolom HPP/margin.

-- 1. Kampanye pemasaran.
CREATE TABLE IF NOT EXISTS kampanye (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(30) NOT NULL,
  nama VARCHAR(150) NOT NULL,
  kanal VARCHAR(20) NOT NULL DEFAULT 'lainnya',
  tujuan VARCHAR(20) NOT NULL DEFAULT 'awareness',
  mulai DATE NOT NULL,
  selesai DATE NOT NULL,
  anggaran_usulan BIGINT UNSIGNED NOT NULL DEFAULT 0,
  anggaran BIGINT UNSIGNED NOT NULL DEFAULT 0,
  disetujui_oleh INT UNSIGNED DEFAULT NULL,
  target_omzet BIGINT UNSIGNED DEFAULT NULL,
  status VARCHAR(12) NOT NULL DEFAULT 'rencana',
  deskripsi VARCHAR(500) DEFAULT NULL,
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_kampanye_kode (kode),
  KEY idx_kampanye_status (status),
  KEY idx_kampanye_mulai (mulai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Biaya kampanye (pelacakan internal, bukan kas).
CREATE TABLE IF NOT EXISTS kampanye_biaya (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kampanye_id INT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  kategori VARCHAR(20) NOT NULL DEFAULT 'lainnya',
  uraian VARCHAR(150) NOT NULL,
  jumlah BIGINT UNSIGNED NOT NULL DEFAULT 0,
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_biaya_kampanye (kampanye_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Media reklame. Tanpa kolom biaya: biaya dicatat di kampanye_biaya
--    kategori media_reklame agar tidak terhitung dua kali.
CREATE TABLE IF NOT EXISTS media_reklame (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(30) NOT NULL,
  kampanye_id INT UNSIGNED DEFAULT NULL,
  jenis VARCHAR(20) NOT NULL DEFAULT 'lainnya',
  lokasi VARCHAR(150) NOT NULL,
  ukuran VARCHAR(40) DEFAULT NULL,
  vendor VARCHAR(100) DEFAULT NULL,
  mulai DATE NOT NULL,
  selesai DATE NOT NULL,
  status VARCHAR(12) NOT NULL DEFAULT 'rencana',
  catatan VARCHAR(255) DEFAULT NULL,
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_reklame_kode (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Akun sosial media.
CREATE TABLE IF NOT EXISTS sosmed_akun (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  platform VARCHAR(20) NOT NULL,
  handle VARCHAR(80) NOT NULL,
  url VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sosmed_akun (platform, handle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Metrik periodik per akun.
CREATE TABLE IF NOT EXISTS sosmed_metrik (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  akun_id INT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  pengikut INT UNSIGNED NOT NULL DEFAULT 0,
  jangkauan INT UNSIGNED NOT NULL DEFAULT 0,
  interaksi INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sosmed_metrik (akun_id, tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Konten sosial media.
CREATE TABLE IF NOT EXISTS konten_sosmed (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  akun_id INT UNSIGNED NOT NULL,
  kampanye_id INT UNSIGNED DEFAULT NULL,
  judul VARCHAR(150) NOT NULL,
  jenis VARCHAR(10) NOT NULL DEFAULT 'foto',
  jadwal DATETIME NOT NULL,
  status VARCHAR(12) NOT NULL DEFAULT 'ide',
  link VARCHAR(255) DEFAULT NULL,
  caption VARCHAR(500) DEFAULT NULL,
  jangkauan INT UNSIGNED DEFAULT NULL,
  interaksi INT UNSIGNED DEFAULT NULL,
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_konten_jadwal (jadwal),
  KEY idx_konten_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Strategi marketing.
CREATE TABLE IF NOT EXISTS strategi_marketing (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul VARCHAR(150) NOT NULL,
  jenis VARCHAR(15) NOT NULL DEFAULT 'lainnya',
  periode VARCHAR(20) DEFAULT NULL,
  isi TEXT,
  status VARCHAR(8) NOT NULL DEFAULT 'draf',
  dibuat_oleh INT UNSIGNED DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Izin panel dan anggaran. Sales, kasir, gudang, customer: 0.
INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',     'pemasaran.view', 1),
  ('manager',   'pemasaran.view', 1),
  ('marketing', 'pemasaran.view', 1),
  ('sales',     'pemasaran.view', 0),
  ('kasir',     'pemasaran.view', 0),
  ('gudang',    'pemasaran.view', 0),
  ('customer',  'pemasaran.view', 0),
  ('admin',     'pemasaran.manage', 1),
  ('manager',   'pemasaran.manage', 1),
  ('marketing', 'pemasaran.manage', 1),
  ('sales',     'pemasaran.manage', 0),
  ('kasir',     'pemasaran.manage', 0),
  ('gudang',    'pemasaran.manage', 0),
  ('customer',  'pemasaran.manage', 0),
  ('admin',     'pemasaran.anggaran', 1),
  ('manager',   'pemasaran.anggaran', 1),
  ('marketing', 'pemasaran.anggaran', 0),
  ('sales',     'pemasaran.anggaran', 0),
  ('kasir',     'pemasaran.anggaran', 0),
  ('gudang',    'pemasaran.anggaran', 0),
  ('customer',  'pemasaran.anggaran', 0);

-- 9. DATA DUMMY untuk pengembangan. Bukan data nyata.
--    Id dan kode sengaja tetap agar INSERT IGNORE aman dijalankan ulang.
--    Tanggal memakai CURDATE()/NOW() agar relevan saat diimpor.
INSERT IGNORE INTO kampanye (id, kode, nama, kanal, tujuan, mulai, selesai, anggaran_usulan, anggaran, disetujui_oleh, target_omzet, status, deskripsi, dibuat_oleh, created_at) VALUES
(1, 'KP-260101-0001', 'Iklan Digital Jabodetabek', 'iklan_digital', 'penjualan', DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 5000000, 5000000, NULL, 25000000, 'berjalan', 'Contoh kampanye berjalan dengan anggaran disetujui.', NULL, NOW()),
(2, 'KP-260101-0002', 'Reklame Banner Pasar', 'reklame', 'awareness', DATE_ADD(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 35 DAY), 3000000, 0, NULL, 15000000, 'rencana', 'Contoh kampanye baru diusulkan, menunggu persetujuan anggaran.', NULL, NOW()),
(3, 'KP-260101-0003', 'Promo Toko Bulan Lalu', 'promo_toko', 'retensi', DATE_SUB(CURDATE(), INTERVAL 45 DAY), DATE_SUB(CURDATE(), INTERVAL 15 DAY), 2000000, 2000000, NULL, 10000000, 'selesai', 'Contoh kampanye selesai bulan lalu.', NULL, NOW());

INSERT IGNORE INTO kampanye_biaya (id, kampanye_id, tanggal, kategori, uraian, jumlah, dibuat_oleh, created_at) VALUES
(1, 1, DATE_SUB(CURDATE(), INTERVAL 18 DAY), 'iklan', 'Iklan berbayar platform digital', 1500000, NULL, NOW()),
(2, 1, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'konten', 'Produksi konten video pendek', 1000000, NULL, NOW()),
(3, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'lainnya', 'Materi pendukung kampanye', 500000, NULL, NOW()),
(4, 3, DATE_SUB(CURDATE(), INTERVAL 40 DAY), 'media_reklame', 'Cetak spanduk promo toko', 1200000, NULL, NOW()),
(5, 3, DATE_SUB(CURDATE(), INTERVAL 25 DAY), 'iklan', 'Iklan promo di radio lokal', 500000, NULL, NOW());

INSERT IGNORE INTO media_reklame (id, kode, kampanye_id, jenis, lokasi, ukuran, vendor, mulai, selesai, status, catatan, dibuat_oleh, created_at) VALUES
(1, 'MD-260101-0001', 1, 'spanduk', 'Depan toko Flobiz Apparel', '3m x 1m', 'Vendor Cetak Lokal', DATE_SUB(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'terpasang', 'Spanduk promo utama.', NULL, NOW()),
(2, 'MD-260101-0002', 2, 'banner', 'Pasar Tradisional Bekasi', '2m x 1m', 'Vendor Cetak Lokal', DATE_ADD(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 20 DAY), 'rencana', 'Menunggu pemasangan.', NULL, NOW()),
(3, 'MD-260101-0003', 1, 'billboard', 'Jl. Raya Tangerang', '4m x 8m', 'Vendor Billboard', DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'terpasang', 'Perlu pengecekan masa tayang.', NULL, NOW());

INSERT IGNORE INTO sosmed_akun (id, platform, handle, url, is_active) VALUES
(1, 'instagram', 'flobiz_apparel', 'https://instagram.com/flobiz_apparel', 1),
(2, 'tiktok', 'flobiz_apparel', 'https://tiktok.com/@flobiz_apparel', 1),
(3, 'whatsapp', 'flobiz_apparel', NULL, 1);

-- Metrik mingguan 4 minggu terakhir untuk tiap akun.
INSERT IGNORE INTO sosmed_metrik (akun_id, tanggal, pengikut, jangkauan, interaksi)
SELECT a.id,
       DATE_SUB(CURDATE(), INTERVAL w.n WEEK),
       1200 + (a.id * 50) + (w.n * 80),
       5000 + (a.id * 200) + (w.n * 500),
       180 + (a.id * 10) + (w.n * 30)
FROM sosmed_akun a
JOIN (SELECT 0 AS n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3) w
WHERE a.platform IN ('instagram', 'tiktok', 'whatsapp');

INSERT IGNORE INTO konten_sosmed (id, akun_id, kampanye_id, judul, jenis, jadwal, status, link, caption, jangkauan, interaksi, dibuat_oleh, created_at) VALUES
(1, 1, 1, 'Ide lookbook pria rapi', 'carousel', DATE_ADD(NOW(), INTERVAL 2 DAY), 'ide', NULL, 'Konsep konten lookbook mingguan.', NULL, NULL, NULL, NOW()),
(2, 2, 1, 'Video tips padu padan', 'reels', DATE_ADD(NOW(), INTERVAL 3 DAY), 'dijadwalkan', NULL, 'Jadwal unggah video pendek.', NULL, NULL, NULL, NOW()),
(3, 1, 1, 'Postingan kemeja linen', 'foto', DATE_SUB(NOW(), INTERVAL 5 DAY), 'tayang', NULL, 'Kemeja linen nyaman untuk kerja.', 8200, 460, NULL, NOW()),
(4, 3, 1, 'Broadcast promo mingguan', 'teks', DATE_ADD(NOW(), INTERVAL 1 DAY), 'dijadwalkan', NULL, 'Pesan promo ke pelanggan.', NULL, NULL, NULL, NOW()),
(5, 2, NULL, 'Behind the scene produksi', 'video', DATE_SUB(NOW(), INTERVAL 12 DAY), 'tayang', NULL, 'Proses produksi kaos.', 12500, 780, NULL, NOW()),
(6, 1, NULL, 'Ide testimoni pelanggan', 'story', DATE_ADD(NOW(), INTERVAL 4 DAY), 'ide', NULL, 'Kumpulan testimoni pelanggan.', NULL, NULL, NULL, NOW());

INSERT IGNORE INTO strategi_marketing (id, judul, jenis, periode, isi, status, dibuat_oleh) VALUES
(1, 'Segmentasi target pasar pria 20-35 tahun Jabodetabek', 'segmentasi', DATE_FORMAT(CURDATE(), '%Y'), 'Target utama pria usia 20 sampai 35 tahun di Jabodetabek. Fokus pada pekerja kantoran dan mahasiswa yang mencari pakaian rapi untuk kerja dan kuliah. Prioritas kota: Jakarta, Bogor, Depok, Bekasi, Tangerang, dan Tangerang Selatan.', 'aktif', NULL),
(2, 'Positioning: rapi, nyaman, percaya diri', 'positioning', DATE_FORMAT(CURDATE(), '%Y'), 'Positioning merek: rapi, nyaman, dan percaya diri. Pesan utama menekankan bahan nyaman untuk aktivitas harian dengan tampilan rapi. Nada komunikasi hangat, sederhana, dan tidak berlebihan.', 'aktif', NULL);

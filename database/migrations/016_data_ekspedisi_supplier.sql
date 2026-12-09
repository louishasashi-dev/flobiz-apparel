-- 016_data_ekspedisi_supplier.sql
-- DATA DUMMY / data referensi awal. Tambah ekspedisi dari docs/daftar_ekspedisi_lokal_indonesia.md
-- dan supplier dummy untuk bahan baku yang belum punya supplier.
-- Idempoten (aman dijalankan ulang). Kompatibel MySQL/MariaDB/phpMyAdmin (InfinityFree).
-- Tanpa: ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS, DELIMITER, stored procedure,
-- trigger, CREATE VIEW, window function, CTE WITH, ROW_NUMBER, JSON function.
-- Jangan menulis nama database; pakai DATABASE() bila perlu.

-- ============================================================
-- BAGIAN 1: Ekspedisi (referensi dari docs/daftar_ekspedisi_lokal_indonesia.md)
-- 6 ekspedisi existing (GoSend, Grab Express, Lalamove, JNE, J&T Express, SiCepat) tidak diubah.
-- Varian nama yang sama dilewati (SiCepat Ekspres ~ SiCepat, Lalamove Indonesia ~ Lalamove,
-- J&T Express/JNE Express sudah ada).
-- Kontak NULL: tidak ada di berkas sumber; tidak mengarang nomor telepon.
-- Pemetaan jenis/zona (berkas tidak memuat kolom jenis/zona eksplisit, dipetakan dengan aturan):
--   instan/same-day (GoSend/Grab/Lalamove sejenis) => instan + jabodetabek
--   reguler nasional                               => reguler + luar
--   reguler jelas fokus kota Jabodetabek           => reguler + jabodetabek
--   reguler nasional dengan layanan antar kota     => reguler + semua
-- ============================================================

-- Pos Indonesia: BUMN, jangkauan nasional sampai 3T (reguler nasional).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('Pos Indonesia', 'reguler', 'luar', NULL, 1);

-- TIKI: kurir swasta nasional, dokumen/paket korporat (reguler nasional).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('TIKI', 'reguler', 'luar', NULL, 1);

-- Anteraja: ekspedisi nasional marketplace (reguler nasional).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('Anteraja', 'reguler', 'luar', NULL, 1);

-- Wahana Prestasi Logistik: ekspedisi ekonomis antar kota/dalam kota (reguler nasional).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('Wahana Prestasi Logistik', 'reguler', 'luar', NULL, 1);

-- Lion Parcel: kargo/paket antar pulau via armada Lion Air (reguler nasional).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('Lion Parcel', 'reguler', 'luar', NULL, 1);

-- Ninja Xpress: logistik e-commerce/COD nasional (reguler nasional).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('Ninja Xpress', 'reguler', 'luar', NULL, 1);

-- ID Express: ekspedisi e-commerce paket kecil nasional (reguler nasional).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('ID Express', 'reguler', 'luar', NULL, 1);

-- SAP Express: kurir korporat/banking/COD, nasional (reguler nasional).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('SAP Express', 'reguler', 'luar', NULL, 1);

-- Paxel: same-day antar kota, spesialis makanan/frozen (same-day => instan; antar kota => semua).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('Paxel', 'instan', 'semua', NULL, 1);

-- KirimAja (PT Garuda Indonesia Tbk): agregator/kurir komunitas, terbatas kota besar tertentu
-- (belum jangkauan nasional penuh => reguler + jabodetabek sebagai batas aman).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('KirimAja', 'reguler', 'jabodetabek', NULL, 1);

-- JDL Express Indonesia: logistik e-commerce (Jingdong), berkembang nasional (reguler nasional).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('JDL Express Indonesia', 'reguler', 'luar', NULL, 1);

-- BES Paket (Blibli Express Service): layanan logistik internal Blibli dibuka untuk umum,
-- jangkauan gerai fisik masih terbatas (reguler + jabodetabek sebagai batas aman).
INSERT IGNORE INTO ekspedisi (nama, jenis, zona, kontak, is_active) VALUES
('BES Paket', 'reguler', 'jabodetabek', NULL, 1);

-- DILEWATI (sudah ada / varian nama sama): JNE Express, J&T Express, SiCepat Ekspres (~SiCepat),
-- Lalamove Indonesia (~Lalamove). Biteship/Shipper disebut sebagai agregator (bukan kurir lokal murni
-- bernama sendiri di entri 14), jadi tidak diinsert sebagai ekspedisi baru.

-- ============================================================
-- BAGIAN 2: Supplier dummy untuk bahan baku yang belum punya supplier
-- DATA DUMMY. Aturan: 1 supplier = 1 bahan baku (supplier.bahan_baku_id NOT NULL).
-- Jangan mengubah supplier existing. Nama supplier unik, beda dari 8 supplier existing:
-- CV Majalaya Textile, PT Bandung Kain Utama, UD Solo Oxford Jaya, Toko Linen Nusantara,
-- CV Flanel Sentosa, PT Denim Surabaya Prima, CV Tangerang Chino, UD Fleece Bandung.
-- ============================================================

-- Langkah A: pemetaan bahan baku yang dikenal (dari 010/bajuu_pos.sql).
-- Hanya insert bila bahan baku ada, belum punya supplier, dan nama supplier belum ada.

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'Toko Kain Katun Combed 30s Cibaduyut', 'Iwan Setiawan', '0812-8830-1001', 'Jl. Cibaduyut Lama No. 21', 'Bandung', b.id, 36000, 1
FROM bahan_baku b
WHERE b.nama = 'Katun Combed 30s'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'Toko Kain Katun Combed 30s Cibaduyut')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'CV Denim Stretch Cigondewah', 'Rudi Hartono', '0813-7740-2002', 'Jl. Cigondewah Kidul No. 8', 'Bandung', b.id, 68000, 1
FROM bahan_baku b
WHERE b.nama = 'Denim Stretch'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'CV Denim Stretch Cigondewah')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'UD Baby Terry Majalaya', 'Siti Aisyah', '0812-6650-3003', 'Jl. Raya Laswi No. 45', 'Majalaya', b.id, 38000, 1
FROM bahan_baku b
WHERE b.nama = 'Baby Terry'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'UD Baby Terry Majalaya')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'CV Wol Tekstil Cimahi', 'Agus Prasetyo', '0813-5520-4004', 'Jl. Kolonel Masturi No. 112', 'Cimahi', b.id, 85000, 1
FROM bahan_baku b
WHERE b.nama = 'Wool Blend'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'CV Wol Tekstil Cimahi')
LIMIT 1;

-- Pengaman untuk bahan "dikenal" lain yang kebetulan belum punya supplier (idempoten).
-- Harga perkiraan per satuan menurut jenis/satuan; hanya bila belum punya supplier.

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'UD Katun Combed 24s Pekalongan', 'Dewi Lestari', '0812-4410-5005', 'Jl. Hayam Wuruk No. 30', 'Pekalongan', b.id, 32000, 1
FROM bahan_baku b
WHERE b.nama = 'Katun Combed 24s'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'UD Katun Combed 24s Pekalongan')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'CV Oxford Solo Raya', 'Joko Susilo', '0813-3300-6006', 'Jl. Slamet Riyadi No. 88', 'Solo', b.id, 40000, 1
FROM bahan_baku b
WHERE b.nama = 'Katun Oxford'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'CV Oxford Solo Raya')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'UD Linen Semarang Indah', 'Rina Wulandari', '0812-2290-7007', 'Jl. Pemuda No. 55', 'Semarang', b.id, 45000, 1
FROM bahan_baku b
WHERE b.nama = 'Katun Linen'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'UD Linen Semarang Indah')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'Toko Flanel Bandung Sejahtera', 'Hendra Gunawan', '0813-1180-8008', 'Jl. Otto Iskandardinata No. 120', 'Bandung', b.id, 48000, 1
FROM bahan_baku b
WHERE b.nama = 'Flanel'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'Toko Flanel Bandung Sejahtera')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'CV Denim Selvedge Jakarta', 'Bambang Wijaya', '0812-9070-9009', 'Jl. Tanah Abang Blok A No. 12', 'Jakarta', b.id, 95000, 1
FROM bahan_baku b
WHERE b.nama = 'Denim Selvedge 14oz'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'CV Denim Selvedge Jakarta')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'CV Denim Selvedge Bandung', 'Dedi Kurniawan', '0813-7960-1010', 'Jl. Soekarno Hatta No. 210', 'Bandung', b.id, 90000, 1
FROM bahan_baku b
WHERE b.nama = 'Denim Selvedge'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'CV Denim Selvedge Bandung')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'UD Twill Chino Solo', 'Eko Prabowo', '0812-6850-1111', 'Jl. Honggowongso No. 17', 'Solo', b.id, 42000, 1
FROM bahan_baku b
WHERE b.nama = 'Twill Chino'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'UD Twill Chino Solo')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'PT Ripstop Tekstil Surabaya', 'Fajar Ramadhan', '0813-5740-1212', 'Jl. Margomulyo No. 44', 'Surabaya', b.id, 40000, 1
FROM bahan_baku b
WHERE b.nama = 'Ripstop'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'PT Ripstop Tekstil Surabaya')
LIMIT 1;

INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT 'CV Fleece Bandung Barat', 'Yuni Astuti', '0812-4630-1313', 'Jl. Raya Padalarang No. 9', 'Bandung', b.id, 55000, 1
FROM bahan_baku b
WHERE b.nama = 'Fleece Cotton'
  AND NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = 'CV Fleece Bandung Barat')
LIMIT 1;

-- Langkah B (cadangan generik): bahan baku apa pun yang masih tanpa supplier
-- (termasuk bahan yang ditambahkan pengguna sendiri). Satu supplier per bahan.
-- Nama = CONCAT('Toko Kain ', b.nama). Idempoten.
INSERT INTO supplier (nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active)
SELECT CONCAT('Toko Kain ', b.nama), 'Bagian Penjualan', '0812-0000-0000', 'Jl. Sentra Tekstil No. 1', 'Bandung', b.id, 50000, 1
FROM bahan_baku b
WHERE NOT EXISTS (SELECT 1 FROM supplier s WHERE s.bahan_baku_id = b.id)
  AND NOT EXISTS (SELECT 1 FROM supplier s2 WHERE s2.nama = CONCAT('Toko Kain ', b.nama));

-- Verifikasi (jalankan manual setelah import):
-- 1) Ekspedisi baru:
-- SELECT id, nama, jenis, zona, kontak, is_active FROM ekspedisi ORDER BY id;
-- 2) Bahan baku tanpa supplier (harus 0 baris):
-- SELECT b.id, b.nama FROM bahan_baku b LEFT JOIN supplier s ON s.bahan_baku_id = b.id WHERE s.id IS NULL;
-- 3) Supplier per bahan:
-- SELECT s.id, s.nama, s.kota, b.nama AS bahan_baku, s.harga_per_satuan FROM supplier s JOIN bahan_baku b ON b.id=s.bahan_baku_id ORDER BY b.nama, s.id;

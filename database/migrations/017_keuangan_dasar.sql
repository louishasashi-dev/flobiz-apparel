-- 017_keuangan_dasar.sql
-- Menu Keuangan dasar: rekening bank, kategori biaya, biaya, aset. Idempoten, MySQL/MariaDB.
-- ATURAN: tanpa ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS, DELIMITER,
-- stored procedure, trigger, view, CTE/window function. Tidak menulis nama database.
-- Tabel biaya sengaja TANPA foreign key: integritas lewat validasi server.
-- Rekening dan kategori biaya hanya bisa dinonaktifkan, tidak dihapus.

CREATE TABLE IF NOT EXISTS rekening_bank (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  jenis VARCHAR(10) NOT NULL DEFAULT 'kas',
  bank VARCHAR(60) DEFAULT NULL,
  no_rekening VARCHAR(40) DEFAULT NULL,
  atas_nama VARCHAR(100) DEFAULT NULL,
  saldo_awal BIGINT(20) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_rekening_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY rekening. Aman diulang: nama unik + INSERT IGNORE.
-- Nomor rekening dikosongkan (NULL) karena tidak ada sumber data nomor rekening asli.
INSERT IGNORE INTO rekening_bank (nama, jenis, bank, no_rekening, atas_nama, saldo_awal, is_active) VALUES
  ('Kas Toko',         'kas',  NULL,      NULL, 'Flobiz Apparel', 50000000,  1),
  ('BCA Operasional',  'bank', 'BCA',     NULL, 'Flobiz Apparel', 150000000, 1),
  ('Mandiri Cadangan', 'bank', 'Mandiri', NULL, 'Flobiz Apparel', 75000000,  1);

CREATE TABLE IF NOT EXISTS kategori_biaya (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  jenis VARCHAR(10) NOT NULL DEFAULT 'tetap',
  pos VARCHAR(20) NOT NULL DEFAULT 'umum',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_kategori_biaya_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY kategori biaya. Aman diulang: nama unik + INSERT IGNORE.
INSERT IGNORE INTO kategori_biaya (nama, jenis, pos, is_active) VALUES
  ('Sewa Toko',           'tetap',    'umum',      1),
  ('Gaji dan Tunjangan',  'tetap',    'umum',      1),
  ('Internet dan Listrik','tetap',    'umum',      1),
  ('Packaging',           'variabel', 'umum',      1),
  ('Transportasi',        'variabel', 'umum',      1),
  ('Perbaikan',           'variabel', 'umum',      1),
  ('Iklan Digital',       'variabel', 'marketing', 1),
  ('Komisi Sales',        'variabel', 'sales',     1);

CREATE TABLE IF NOT EXISTS biaya (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(30) NOT NULL,
  tanggal DATE NOT NULL,
  kategori_id INT(10) UNSIGNED NOT NULL,
  jumlah BIGINT(20) UNSIGNED NOT NULL,
  rekening_id INT(10) UNSIGNED DEFAULT NULL,
  catatan VARCHAR(255) DEFAULT NULL,
  dibuat_oleh INT(10) UNSIGNED DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_biaya_kode (kode),
  KEY idx_biaya_tanggal (tanggal),
  KEY idx_biaya_kategori (kategori_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tidak ada baris biaya dummy: biaya hanya dari transaksi nyata pengguna.

CREATE TABLE IF NOT EXISTS aset (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(30) NOT NULL,
  nama VARCHAR(150) NOT NULL,
  kategori VARCHAR(30) NOT NULL DEFAULT 'lainnya',
  tanggal_perolehan DATE NOT NULL,
  nilai_perolehan BIGINT(20) UNSIGNED NOT NULL,
  umur_bulan INT(10) UNSIGNED NOT NULL DEFAULT 48,
  nilai_sisa BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
  lokasi VARCHAR(100) DEFAULT NULL,
  kondisi VARCHAR(20) NOT NULL DEFAULT 'baik',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_aset_kode (kode),
  KEY idx_aset_kategori (kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA DUMMY aset tetap. Aman diulang: kode unik + INSERT IGNORE.
-- Nilai wajar contoh, tanggal perolehan beberapa bulan sebelum Desember 2026.
INSERT IGNORE INTO aset (kode, nama, kategori, tanggal_perolehan, nilai_perolehan, umur_bulan, nilai_sisa, lokasi, kondisi, is_active) VALUES
  ('AST-0001', 'Rak Display Toko',      'peralatan',  '2026-02-10', 7500000,  60, 500000,  'Area Display', 'baik', 1),
  ('AST-0002', 'Laptop Kasir',          'elektronik', '2026-04-01', 12500000, 36, 1000000, 'Meja Kasir',   'baik', 1),
  ('AST-0003', 'Printer Struk Thermal', 'elektronik', '2026-06-15', 1850000,  36, 100000,  'Meja Kasir',   'baik', 1),
  ('AST-0004', 'Scanner Barcode',       'elektronik', '2026-07-05', 950000,   36, 50000,   'Meja Kasir',   'baik', 1),
  ('AST-0005', 'AC 1.5 PK',             'elektronik', '2026-03-20', 6500000,  60, 400000,  'Ruang Utama',  'baik', 1),
  ('AST-0006', 'Mesin Jahit',           'peralatan',  '2026-09-10', 4200000,  60, 300000,  'Gudang',       'baik', 1);

-- Izin menu Keuangan. Hanya admin dan manager yang boleh mengelola.
-- Izin lama tidak diubah; baris ini hanya ditambahkan bila belum ada.
INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',    'keuangan.manage', 1),
  ('manager',  'keuangan.manage', 1),
  ('kasir',    'keuangan.manage', 0),
  ('customer', 'keuangan.manage', 0),
  ('gudang',   'keuangan.manage', 0);

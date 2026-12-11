-- 021_peran_sales_marketing.sql
-- Peran baru: sales dan marketing, izin penjualan, target penjualan, 6 akun staf.
-- Idempoten, kompatibel MySQL 8 dan MariaDB (hosting gratis).
-- ATURAN: tanpa ADD COLUMN IF NOT EXISTS, CREATE INDEX IF NOT EXISTS, DELIMITER,
-- stored procedure, trigger, view, CTE/window function. Tidak menulis nama database.
-- ENUM diubah lewat information_schema + PREPARE, hanya bila nilai belum ada.
-- Nilai lama, urutan lama, charset, NOT NULL, dan DEFAULT dipertahankan.
-- CATATAN KEAMANAN: password akun tidak ditulis di sini maupun di komentar.
-- Hash bcrypt dibuat dengan password_hash (cost 10) dan sudah diverifikasi
-- password_verify di PHP lokal. Password asli: lihat catatan pengguna.

-- 1. ENUM users.role
SET @sql = (
  SELECT IF(
    LOCATE("'sales'", COLUMN_TYPE) > 0 AND LOCATE("'marketing'", COLUMN_TYPE) > 0,
    'SELECT 1',
    CONCAT(
      'ALTER TABLE `users` MODIFY COLUMN `role` ',
      LEFT(COLUMN_TYPE, CHAR_LENGTH(COLUMN_TYPE) - 1),
      IF(LOCATE("'sales'", COLUMN_TYPE) = 0, ",'sales'", ''),
      IF(LOCATE("'marketing'", COLUMN_TYPE) = 0, ",'marketing'", ''),
      ') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
      IF(IS_NULLABLE = 'NO', ' NOT NULL', ' NULL'),
      IF(COLUMN_DEFAULT IS NULL, '', CONCAT(' DEFAULT ', QUOTE(COLUMN_DEFAULT)))
    )
  )
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'role'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2. ENUM role_permissions.role (tanpa DEFAULT)
SET @sql = (
  SELECT IF(
    LOCATE("'sales'", COLUMN_TYPE) > 0 AND LOCATE("'marketing'", COLUMN_TYPE) > 0,
    'SELECT 1',
    CONCAT(
      'ALTER TABLE `role_permissions` MODIFY COLUMN `role` ',
      LEFT(COLUMN_TYPE, CHAR_LENGTH(COLUMN_TYPE) - 1),
      IF(LOCATE("'sales'", COLUMN_TYPE) = 0, ",'sales'", ''),
      IF(LOCATE("'marketing'", COLUMN_TYPE) = 0, ",'marketing'", ''),
      ') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
      IF(IS_NULLABLE = 'NO', ' NOT NULL', ' NULL'),
      IF(COLUMN_DEFAULT IS NULL, '', CONCAT(' DEFAULT ', QUOTE(COLUMN_DEFAULT)))
    )
  )
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'role_permissions' AND COLUMN_NAME = 'role'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 3. Tabel target penjualan per bulan (YYYY-MM).
CREATE TABLE IF NOT EXISTS target_penjualan (
  periode CHAR(7) NOT NULL,
  target BIGINT(20) UNSIGNED NOT NULL,
  catatan VARCHAR(255) DEFAULT NULL,
  diatur_oleh INT(10) UNSIGNED DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (periode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Izin baru. marketing sengaja 0: panel Pemasaran dibuat pada tugas terpisah.
INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
('admin', 'penjualan.view', 1),
('manager', 'penjualan.view', 1),
('sales', 'penjualan.view', 1),
('marketing', 'penjualan.view', 0),
('kasir', 'penjualan.view', 0),
('gudang', 'penjualan.view', 0),
('customer', 'penjualan.view', 0),
('admin', 'penjualan.target', 1),
('manager', 'penjualan.target', 1),
('sales', 'penjualan.target', 0),
('marketing', 'penjualan.target', 0),
('kasir', 'penjualan.target', 0),
('gudang', 'penjualan.target', 0),
('customer', 'penjualan.target', 0);

-- 5. Peran baru mendapat baris 0 untuk semua izin lain agar tidak ada izin
--    yang tidak terdefinisi. Baris yang sudah ada (mis. penjualan.view=1) tetap.
INSERT IGNORE INTO role_permissions (role, permission, allowed)
SELECT 'sales', permission, 0 FROM (SELECT DISTINCT permission FROM role_permissions) x;
INSERT IGNORE INTO role_permissions (role, permission, allowed)
SELECT 'marketing', permission, 0 FROM (SELECT DISTINCT permission FROM role_permissions) x;

-- 6. DATA DUMMY target contoh: bulan berjalan dan bulan lalu.
--    Bukan transaksi nyata; aman dijalankan ulang karena PRIMARY KEY periode.
INSERT IGNORE INTO target_penjualan (periode, target, catatan, diatur_oleh) VALUES
(DATE_FORMAT(CURDATE(), '%Y-%m'), 50000000, 'Target contoh bulan berjalan', NULL),
(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m'), 40000000, 'Target contoh bulan lalu', NULL);

-- 7. Enam akun staf. Password: lihat catatan pengguna (hash bcrypt cost 10).
--    Idempoten lewat WHERE NOT EXISTS pada username.
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'James Carter', 'james.carter', 'james.carter@flobizstaff.co.id', '$2y$10$1xCpjwEoL7US1ipY8RK8iOvnFn4VK2DGrfwGCggm0RNFpz9P8.Nla', 'sales', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'james.carter');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Emma Wilson', 'emma.wilson', 'emma.wilson@flobizstaff.co.id', '$2y$10$.Yp0NsN8gu7Nuy0gnB/8qOuRTBWRfMApdbYkBIpjxuN0bxdHxNgM2', 'sales', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'emma.wilson');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Lucas Meyer', 'lucas.meyer', 'lucas.meyer@flobizstaff.co.id', '$2y$10$dVohPg86W6fECn0cRsqcpej57.FFpJfDRVCs6mFdFNdBWyL2lw4NO', 'sales', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'lucas.meyer');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Olivia Bennett', 'olivia.bennett', 'olivia.bennett@flobizstaff.co.id', '$2y$10$fW8TUyl5MAHZykiB31t6buPqv7A8im5xY2FoNiX8gkiBgS426d.ym', 'marketing', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'olivia.bennett');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Daniel Fischer', 'daniel.fischer', 'daniel.fischer@flobizstaff.co.id', '$2y$10$hCa10yfrn.w7kIWzWkfe8.ZZJ/wX5YQ.rja.pHF32YL92mG2Znhzq', 'marketing', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'daniel.fischer');
INSERT INTO users (name, username, email, password, role, is_active, points, created_at)
SELECT 'Sophie Laurent', 'sophie.laurent', 'sophie.laurent@flobizstaff.co.id', '$2y$10$UlDaPv2LkAeYbObWDjYnueV2idjtEd3IXIVFreei8Li896B6d3FrO', 'marketing', 1, 0, NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'sophie.laurent');

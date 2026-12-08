CREATE DATABASE IF NOT EXISTS bajuu_pos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bajuu_pos;

CREATE TABLE IF NOT EXISTS categories (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL,
  icon VARCHAR(50) NOT NULL DEFAULT 'bi-tag',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  sku VARCHAR(50) NOT NULL,
  category_id INT(10) UNSIGNED DEFAULT NULL,
  name VARCHAR(150) NOT NULL,
  unit VARCHAR(30) NOT NULL DEFAULT 'pcs',
  description TEXT NULL,
  price DECIMAL(12,0) NOT NULL DEFAULT 0,
  cost DECIMAL(12,0) NOT NULL DEFAULT 0,
  stock INT(11) NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_products_sku (sku),
  KEY idx_products_category (category_id),
  KEY idx_products_active (is_active),
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_sizes (
  product_id INT(10) UNSIGNED NOT NULL,
  size VARCHAR(5) NOT NULL,
  stock INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (product_id, size),
  CONSTRAINT fk_sizes_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(120) DEFAULT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  address TEXT NULL,
  address_province VARCHAR(100) DEFAULT NULL,
  address_city VARCHAR(100) DEFAULT NULL,
  address_district VARCHAR(100) DEFAULT NULL,
  address_region_code VARCHAR(8) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  points INT(11) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(30) NOT NULL,
  user_id INT(10) UNSIGNED DEFAULT NULL,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  order_type ENUM('instore','pickup','delivery','dine_in','takeaway') NOT NULL DEFAULT 'instore',
  table_no VARCHAR(10) DEFAULT NULL,
  address TEXT NULL,
  address_province VARCHAR(100) DEFAULT NULL,
  address_city VARCHAR(100) DEFAULT NULL,
  address_district VARCHAR(100) DEFAULT NULL,
  address_region_code VARCHAR(8) DEFAULT NULL,
  notes TEXT NULL,
  payment_method VARCHAR(30) NOT NULL DEFAULT 'kasir',
  items_total DECIMAL(14,0) NOT NULL DEFAULT 0,
  base_fee DECIMAL(12,0) NOT NULL DEFAULT 0,
  delivery_fee DECIMAL(12,0) NOT NULL DEFAULT 0,
  discount DECIMAL(12,0) NOT NULL DEFAULT 0,
  total DECIMAL(14,0) NOT NULL DEFAULT 0,
  points_awarded INT(11) NOT NULL DEFAULT 0,
  status ENUM('pending','menunggu_konfirmasi','diproses','siap_diambil','selesai','batal') NOT NULL DEFAULT 'menunggu_konfirmasi',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_orders_code (code),
  KEY idx_orders_user (user_id),
  KEY idx_orders_status (status),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id INT(10) UNSIGNED NOT NULL,
  product_id INT(10) UNSIGNED DEFAULT NULL,
  product_name VARCHAR(150) NOT NULL,
  size VARCHAR(5) DEFAULT NULL,
  price DECIMAL(12,0) NOT NULL,
  cost DECIMAL(12,0) NOT NULL DEFAULT 0,
  qty INT(11) NOT NULL,
  subtotal DECIMAL(14,0) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_items_order (order_id),
  KEY idx_items_product (product_id),
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stock_audits (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id INT(10) UNSIGNED NOT NULL,
  size VARCHAR(5) NOT NULL,
  system_stock INT(11) NOT NULL,
  physical_stock INT(11) NOT NULL,
  status ENUM('draft','adjusted') NOT NULL DEFAULT 'draft',
  note VARCHAR(255) DEFAULT NULL,
  audited_by VARCHAR(100) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL,
  PRIMARY KEY (id),
  KEY idx_audit_variant (product_id, size),
  KEY idx_audit_status (status),
  CONSTRAINT fk_audit_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @col_cost_p := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'cost'
);
SET @sql_cost_p := IF(@col_cost_p = 0,
  'ALTER TABLE products ADD COLUMN cost DECIMAL(12,0) NOT NULL DEFAULT 0 AFTER price',
  'SELECT 1'
);
PREPARE stmt_cost_p FROM @sql_cost_p;
EXECUTE stmt_cost_p;
DEALLOCATE PREPARE stmt_cost_p;

SET @col_cost_oi := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items' AND COLUMN_NAME = 'cost'
);
SET @sql_cost_oi := IF(@col_cost_oi = 0,
  'ALTER TABLE order_items ADD COLUMN cost DECIMAL(12,0) NOT NULL DEFAULT 0 AFTER price',
  'SELECT 1'
);
PREPARE stmt_cost_oi FROM @sql_cost_oi;
EXECUTE stmt_cost_oi;
DEALLOCATE PREPARE stmt_cost_oi;

-- R1: bahan baku + supplier (DATA DUMMY untuk demonstrasi; aman diulang)
CREATE TABLE IF NOT EXISTS bahan_baku (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  jenis VARCHAR(50) DEFAULT NULL,
  satuan VARCHAR(20) NOT NULL DEFAULT 'meter',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_bahan_baku_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS supplier (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(150) NOT NULL,
  kontak VARCHAR(100) DEFAULT NULL,
  telepon VARCHAR(30) DEFAULT NULL,
  alamat TEXT NULL,
  kota VARCHAR(100) DEFAULT NULL,
  bahan_baku_id INT(10) UNSIGNED NOT NULL,
  harga_per_satuan INT(11) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_supplier_bahan_baku (bahan_baku_id),
  CONSTRAINT fk_supplier_bahan_baku FOREIGN KEY (bahan_baku_id) REFERENCES bahan_baku (id) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- MySQL/MariaDB aman: tambah kolom hanya jika belum ada (tanpa ADD COLUMN IF NOT EXISTS).
SET @col_ada := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'bahan_baku_id'
);
SET @sql_col := IF(@col_ada = 0,
  'ALTER TABLE products ADD COLUMN bahan_baku_id INT(10) UNSIGNED NULL DEFAULT NULL AFTER category_id',
  'SELECT 1'
);
PREPARE stmt_col FROM @sql_col;
EXECUTE stmt_col;
DEALLOCATE PREPARE stmt_col;

-- Index idempoten (tanpa CREATE INDEX IF NOT EXISTS).
SET @idx_ada := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND INDEX_NAME = 'idx_products_bahan_baku'
);
SET @sql_idx := IF(@idx_ada = 0,
  'CREATE INDEX idx_products_bahan_baku ON products (bahan_baku_id)',
  'SELECT 1'
);
PREPARE stmt_idx FROM @sql_idx;
EXECUTE stmt_idx;
DEALLOCATE PREPARE stmt_idx;

INSERT IGNORE INTO bahan_baku (id, nama, jenis, satuan, is_active) VALUES
  (1,  'Katun Combed 24s',    'Katun',   'meter', 1),
  (2,  'Katun Combed 30s',    'Katun',   'meter', 1),
  (3,  'Katun Oxford',        'Katun',   'meter', 1),
  (4,  'Katun Linen',         'Linen',   'meter', 1),
  (5,  'Flanel',              'Flanel',  'meter', 1),
  (6,  'Denim Selvedge 14oz', 'Denim',   'meter', 1),
  (7,  'Twill Chino',         'Twill',   'meter', 1),
  (8,  'Ripstop',             'Ripstop', 'meter', 1),
  (9,  'Fleece Cotton',       'Fleece',  'meter', 1),
  (10, 'Baby Terry',          'Terry',   'meter', 1);

INSERT IGNORE INTO supplier (id, nama, kontak, telepon, alamat, kota, bahan_baku_id, harga_per_satuan, is_active) VALUES
  (1, 'PT Tekstil Bandung Jaya',     'Hendra',  '022-7301101', 'Jl. Cigondewah Kaler No. 12',      'Bandung',   (SELECT id FROM bahan_baku WHERE nama='Katun Combed 24s' LIMIT 1),    32000, 1),
  (2, 'CV Kaos Polos Majalaya',      'Rina',    '022-5952202', 'Jl. Raya Majalaya No. 88',         'Majalaya',  (SELECT id FROM bahan_baku WHERE nama='Katun Combed 24s' LIMIT 1),    30500, 1),
  (3, 'CV Oxford Prima Bandung',     'Asep',    '022-7203303', 'Jl. Holis No. 45',                 'Bandung',   (SELECT id FROM bahan_baku WHERE nama='Katun Oxford' LIMIT 1),        38500, 1),
  (4, 'UD Solo Linen Sejahtera',     'Budi',    '0271-734404', 'Jl. Dr. Rajiman No. 21',           'Solo',      (SELECT id FROM bahan_baku WHERE nama='Katun Linen' LIMIT 1),         42000, 1),
  (5, 'CV Flanel Lembut Bandung',    'Dedi',    '022-6035505', 'Jl. Cibaduyut Raya No. 77',        'Bandung',   (SELECT id FROM bahan_baku WHERE nama='Flanel' LIMIT 1),              45000, 1),
  (6, 'PT Denim Nusantara Tangerang','Yusuf',   '021-5906606', 'Jl. Industri Raya III No. 5',      'Tangerang', (SELECT id FROM bahan_baku WHERE nama='Denim Selvedge 14oz' LIMIT 1), 78000, 1),
  (7, 'CV Chino Makmur Solo',        'Slamet',  '0271-655707', 'Jl. Ki Hajar Dewantara No. 14',    'Solo',      (SELECT id FROM bahan_baku WHERE nama='Twill Chino' LIMIT 1),         41000, 1),
  (8, 'PT Ripstop Surabaya Mandiri', 'Agus',    '031-8488808', 'Jl. Rungkut Industri No. 30',      'Surabaya',  (SELECT id FROM bahan_baku WHERE nama='Ripstop' LIMIT 1),             39500, 1);

UPDATE products p
LEFT JOIN categories c ON c.id = p.category_id
SET p.bahan_baku_id = (
  SELECT bb.id FROM bahan_baku bb WHERE bb.nama = (
    CASE
      WHEN LOWER(p.name) LIKE '%flanel%' THEN 'Flanel'
      WHEN LOWER(p.name) LIKE '%linen%' THEN 'Katun Linen'
      WHEN LOWER(p.name) LIKE '%oxford%' THEN 'Katun Oxford'
      WHEN LOWER(p.name) LIKE '%denim%' OR LOWER(p.name) LIKE '%jeans%' OR LOWER(p.name) LIKE '%selvedge%' THEN 'Denim Selvedge 14oz'
      WHEN LOWER(p.name) LIKE '%ripstop%' THEN 'Ripstop'
      WHEN LOWER(p.name) LIKE '%chino%' THEN 'Twill Chino'
      WHEN LOWER(p.name) LIKE '%combed 24%' OR (LOWER(p.name) LIKE '%combed%' AND LOWER(p.name) LIKE '%24%') THEN 'Katun Combed 24s'
      WHEN LOWER(p.name) LIKE '%combed 30%' OR (LOWER(p.name) LIKE '%combed%' AND LOWER(p.name) LIKE '%30%') THEN 'Katun Combed 30s'
      WHEN LOWER(p.name) LIKE '%fleece%' OR LOWER(p.name) LIKE '%hoodie%' THEN 'Fleece Cotton'
      WHEN LOWER(p.name) LIKE '%terry%' THEN 'Baby Terry'
      ELSE (
        CASE
          WHEN LOWER(COALESCE(c.name,'')) = 'kemeja' THEN 'Katun Oxford'
          WHEN LOWER(COALESCE(c.name,'')) = 'kaos' THEN 'Katun Combed 24s'
          WHEN LOWER(COALESCE(c.name,'')) LIKE '%hoodie%' THEN 'Fleece Cotton'
          WHEN LOWER(COALESCE(c.name,'')) = 'celana panjang' THEN 'Twill Chino'
          WHEN LOWER(COALESCE(c.name,'')) = 'celana pendek' THEN 'Twill Chino'
          ELSE 'Katun Combed 24s'
        END
      )
    END
  ) LIMIT 1
)
WHERE p.bahan_baku_id IS NULL;

INSERT INTO categories (id, name, slug, icon) VALUES
  (1, 'Kemeja',         'kemeja',         'bi-person-workwear'),
  (2, 'Kaos',           'kaos',           'bi-person'),
  (3, 'Celana Panjang', 'celana-panjang', 'bi-grid'),
  (4, 'Celana Pendek',  'celana-pendek',  'bi-layout-text-window')
ON DUPLICATE KEY UPDATE name = VALUES(name), icon = VALUES(icon);

INSERT INTO products (id, sku, category_id, name, unit, description, price, cost, stock, image, is_active) VALUES
  (1,  'KMJ-001', 1, 'Kemeja Formal Oxford Slim Fit',          'pcs', 'Kemeja formal pria Flobiz Apparel, potongan slim dan bahan Oxford.',        189000, 113400, 16, 'uploads/product/kemeja/kemeja pria 1.jpg', 1),
  (2,  'KMJ-002', 1, 'Kemeja Flanel Casual Tartan',            'pcs', 'Kemeja flanel motif tartan untuk gaya kasual sehari-hari.',                  219000, 131400, 16, 'uploads/product/kemeja/kemeja pria 2.jpg', 1),
  (3,  'KMJ-003', 1, 'Kemeja Katun Linen Modern',              'pcs', 'Kemeja katun linen yang ringan dan nyaman untuk aktivitas harian.',         239000, 143400, 16, 'uploads/product/kemeja/kemeja pria 3.png', 1),
  (4,  'KMJ-004', 1, 'Kemeja Batik Katun Parang',              'pcs', 'Kemeja batik katun motif parang dengan kesan elegan.',                      329000, 197400, 16, 'uploads/product/kemeja/kemeja pria 4.jpg', 1),
  (5,  'KMJ-005', 1, 'Kemeja Polos Pria Workwear',             'pcs', 'Kemeja polos pria yang cocok untuk aktivitas kerja dan kasual.',            179000, 107400, 16, 'uploads/product/kemeja/kemeja pria 5.jpg', 1),
  (6,  'TSH-005', 2, 'Kaos Heavyweight Combed 24s',            'pcs', 'Kaos heavyweight combed 24s dengan bahan tebal dan potongan nyaman.',      119000,  71400, 16, 'uploads/product/kaos/kaos5.jpg', 1),
  (7,  'CPD-004', 4, 'Celana Pendek Chino Easy Shorts',        'pcs', 'Celana pendek chino yang ringan untuk aktivitas kasual.',                   149000,  89400, 16, 'uploads/product/celana/pendek/celana 4.jpg', 1),
  (8,  'CPD-005', 4, 'Celana Pendek Cargo Ripstop Tactical',   'pcs', 'Celana pendek cargo ripstop dengan banyak saku dan material awet.',         169000, 101400, 16, 'uploads/product/celana/pendek/celana 5.jpg', 1),
  (9,  'CPJ-000', 3, 'Celana Denim Raw Selvedge 14oz',         'pcs', 'Celana denim raw selvedge 14oz dengan karakter denim klasik.',             489000, 293400, 16, 'uploads/product/celana/panjang/celana panjang pria.jpg', 1),
  (10, 'CPJ-001', 3, 'Celana Panjang Chino Slim Fit Khaki',    'pcs', 'Celana chino slim fit warna khaki untuk tampilan rapi.',                    249000, 149400, 16, 'uploads/product/celana/panjang/celana panjang pria 1.jpg', 1),
  (11, 'CPJ-002', 3, 'Celana Wool Blend Formal Grey',          'pcs', 'Celana wool blend formal warna grey untuk acara resmi.',                    299000, 179400, 16, 'uploads/product/celana/panjang/celana panjang pria 2.jpg', 1),
  (12, 'CPJ-003', 3, 'Celana Jeans Regular Straight Dark Wash','pcs', 'Celana jeans regular straight dengan warna dark wash.',                     349000, 209400, 16, 'uploads/product/celana/panjang/celana panjang pria 3.jpg', 1),
  (13, 'CPJ-004', 3, 'Celana Ankle Trousers Smart Casual',     'pcs', 'Celana ankle trousers untuk gaya smart casual yang modern.',                 259000, 155400, 16, 'uploads/product/celana/panjang/celana panjang pria 4.jpg', 1),
  (14, 'CPJ-005', 3, 'Celana Panjang Cargo Monotone Black',    'pcs', 'Celana cargo monotone hitam dengan siluet yang maskulin.',                   269000, 161400, 16, 'uploads/product/celana/panjang/celana panjang 5.jpg', 1),
  (15, 'CPJ-006', 3, 'Celana Jeans Slim Tapered Light Blue',   'pcs', 'Celana jeans slim tapered warna light blue yang mudah dipadukan.',          339000, 203400, 16, 'uploads/product/celana/panjang/celana panjang pria 6.jpg', 1)
ON DUPLICATE KEY UPDATE
  category_id = VALUES(category_id),
  name = VALUES(name),
  unit = VALUES(unit),
  description = VALUES(description),
  price = VALUES(price),
  cost = VALUES(cost),
  image = VALUES(image),
  is_active = VALUES(is_active);

INSERT IGNORE INTO product_sizes (product_id, size, stock)
SELECT p.id, s.size, s.stock
FROM products p
CROSS JOIN (
  SELECT 'S' AS size, 2 AS stock
  UNION ALL SELECT 'M', 4
  UNION ALL SELECT 'L', 4
  UNION ALL SELECT 'XL', 3
  UNION ALL SELECT 'XXL', 2
  UNION ALL SELECT '3XL', 1
) s;

UPDATE product_sizes ps
JOIN (
  SELECT 'S' AS size, 2 AS stock
  UNION ALL SELECT 'M', 4
  UNION ALL SELECT 'L', 4
  UNION ALL SELECT 'XL', 3
  UNION ALL SELECT 'XXL', 2
  UNION ALL SELECT '3XL', 1
) s ON s.size = ps.size
SET ps.stock = s.stock;

UPDATE products p
SET p.stock = (SELECT COALESCE(SUM(ps.stock), 0) FROM product_sizes ps WHERE ps.product_id = p.id);

ALTER TABLE users MODIFY role ENUM('admin','manager','kasir','customer','gudang') NOT NULL DEFAULT 'customer';
SET @col_u_active := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'is_active'
);
SET @sql_u_active := IF(@col_u_active = 0,
  'ALTER TABLE users ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER role',
  'SELECT 1'
);
PREPARE stmt_u_active FROM @sql_u_active;
EXECUTE stmt_u_active;
DEALLOCATE PREPARE stmt_u_active;

SET @col_u_login := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'last_login'
);
SET @sql_u_login := IF(@col_u_login = 0,
  'ALTER TABLE users ADD COLUMN last_login DATETIME DEFAULT NULL AFTER created_at',
  'SELECT 1'
);
PREPARE stmt_u_login FROM @sql_u_login;
EXECUTE stmt_u_login;
DEALLOCATE PREPARE stmt_u_login;

CREATE TABLE IF NOT EXISTS role_permissions (
  role ENUM('admin','manager','kasir','customer','gudang') NOT NULL,
  permission VARCHAR(80) NOT NULL,
  allowed TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (role, permission)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',   'dashboard.view',     1), ('admin',   'pesanan.manage',     1), ('admin',   'kasir.access',       1), ('admin',   'laporan.view',       1), ('admin',   'opname.manage',      1),
  ('admin',   'pengguna.manage',    1), ('admin',   'pelanggan.manage',   1), ('admin',   'riwayat.manage',     1),
  ('admin',   'produk.manage',      1), ('admin',   'diskon.override',    1), ('admin',   'shift.manage',       1),
  ('admin',   'retur.process',      1),
  ('manager', 'dashboard.view',     1), ('manager', 'pesanan.manage',     1), ('manager', 'kasir.access',       1), ('manager', 'laporan.view',       1), ('manager', 'opname.manage',      1),
  ('manager', 'pengguna.manage',    0), ('manager', 'pelanggan.manage',   1), ('manager', 'riwayat.manage',     1),
  ('manager', 'produk.manage',      1), ('manager', 'diskon.override',    1), ('manager', 'shift.manage',       1),
  ('manager', 'retur.process',      1),
  ('kasir',   'dashboard.view',     0), ('kasir',   'pesanan.manage',     0), ('kasir',   'kasir.access',       1), ('kasir',   'laporan.view',       0), ('kasir',   'opname.manage',      0),
  ('kasir',   'pengguna.manage',    0), ('kasir',   'pelanggan.manage',   0), ('kasir',   'riwayat.manage',     1),
  ('kasir',   'produk.manage',      0), ('kasir',   'diskon.override',    0), ('kasir',   'shift.manage',       1),
  ('kasir',   'retur.process',      0),
  ('customer','dashboard.view',     0), ('customer','pesanan.manage',     0), ('customer','kasir.access',       0), ('customer','laporan.view',       0), ('customer','opname.manage',      0),
  ('customer','pengguna.manage',    0), ('customer','pelanggan.manage',   0), ('customer','riwayat.manage',     0),
  ('customer','produk.manage',      0), ('customer','diskon.override',    0), ('customer','shift.manage',       0),
  ('customer','retur.process',      0),
  ('gudang',  'dashboard.view',     0), ('gudang',  'pesanan.manage',     0), ('gudang',  'kasir.access',       0), ('gudang',  'laporan.view',       0), ('gudang',  'opname.manage',      1),
  ('gudang',  'pengguna.manage',    0), ('gudang',  'pelanggan.manage',   0), ('gudang',  'riwayat.manage',     0),
  ('gudang',  'produk.manage',      1), ('gudang',  'diskon.override',    0), ('gudang',  'shift.manage',       0),
  ('gudang',  'retur.process',      0);

INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',    'produk.hpp', 1),
  ('manager',  'produk.hpp', 1),
  ('kasir',    'produk.hpp', 0),
  ('customer', 'produk.hpp', 0),
  ('gudang',   'produk.hpp', 0);

INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',    'bahan_baku.manage', 1),
  ('manager',  'bahan_baku.manage', 1),
  ('gudang',   'bahan_baku.manage', 1),
  ('kasir',    'bahan_baku.manage', 0),
  ('customer', 'bahan_baku.manage', 0);

-- R2b: throttle login berbasis DB
CREATE TABLE IF NOT EXISTS login_throttle (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  identifier VARCHAR(190) NOT NULL,
  ip VARCHAR(45) NOT NULL,
  fail_count INT(11) NOT NULL DEFAULT 0,
  lock_level INT(11) NOT NULL DEFAULT 0,
  locked_until DATETIME NULL DEFAULT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_throttle (identifier, ip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS store_settings (
  setting_key VARCHAR(80) NOT NULL,
  setting_value VARCHAR(255) NOT NULL DEFAULT '',
  label VARCHAR(150) NOT NULL,
  description VARCHAR(255) DEFAULT NULL,
  updated_at DATETIME DEFAULT NULL,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO store_settings (setting_key, setting_value, label, description) VALUES
  ('max_kasir_discount_percent', '10', 'Batas Diskon Kasir', 'Maksimal diskon persentase yang boleh diberikan kasir tanpa persetujuan manager.');

CREATE TABLE IF NOT EXISTS promos (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(30) NOT NULL,
  name VARCHAR(150) NOT NULL,
  type ENUM('percent','nominal') NOT NULL DEFAULT 'percent',
  value DECIMAL(12,0) NOT NULL DEFAULT 0,
  min_transaction DECIMAL(14,0) NOT NULL DEFAULT 0,
  max_discount DECIMAL(14,0) NOT NULL DEFAULT 0,
  quota INT(11) NOT NULL DEFAULT 0,
  used INT(11) NOT NULL DEFAULT 0,
  starts_at DATETIME DEFAULT NULL,
  ends_at DATETIME DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_promos_code (code),
  KEY idx_promos_active (is_active, ends_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO promos (id, code, name, type, value, min_transaction, max_discount, quota, used, starts_at, ends_at, is_active) VALUES
  (1, 'WELCOME10', 'Diskon Member Baru 10%', 'percent', 10, 100000, 25000, 500, 0, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1),
  (2, 'GILDED15',  'Promo Gilded 15%',       'percent', 15, 300000, 50000, 200, 0, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1),
  (3, 'CELANA20',  'Celana Pilihan 20%',     'percent', 20, 250000, 60000, 150, 0, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1);

CREATE TABLE IF NOT EXISTS returns (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  return_no VARCHAR(30) NOT NULL,
  order_id INT(10) UNSIGNED NOT NULL,
  order_item_id INT(10) UNSIGNED DEFAULT NULL,
  product_id INT(10) UNSIGNED DEFAULT NULL,
  type ENUM('tukar_ukuran','refund_dana') NOT NULL,
  size_from VARCHAR(5) DEFAULT NULL,
  size_to VARCHAR(5) DEFAULT NULL,
  qty INT(11) NOT NULL DEFAULT 1,
  amount DECIMAL(14,0) NOT NULL DEFAULT 0,
  points_reversed INT(11) NOT NULL DEFAULT 0,
  reason VARCHAR(255) DEFAULT NULL,
  status ENUM('diproses','selesai') NOT NULL DEFAULT 'selesai',
  processed_by VARCHAR(100) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_returns_no (return_no),
  KEY idx_returns_order (order_id),
  KEY idx_returns_type (type, created_at),
  CONSTRAINT fk_returns_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_returns_item FOREIGN KEY (order_item_id) REFERENCES order_items (id) ON DELETE SET NULL,
  CONSTRAINT fk_returns_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cashier_shifts (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT(10) UNSIGNED DEFAULT NULL,
  user_name VARCHAR(100) NOT NULL,
  opening_cash DECIMAL(14,0) NOT NULL DEFAULT 0,
  closing_cash DECIMAL(14,0) DEFAULT NULL,
  total_sales DECIMAL(14,0) NOT NULL DEFAULT 0,
  opened_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  closed_at DATETIME DEFAULT NULL,
  status ENUM('open','closed') NOT NULL DEFAULT 'open',
  PRIMARY KEY (id),
  KEY idx_shifts_user (user_id, opened_at),
  KEY idx_shifts_status (status),
  CONSTRAINT fk_shifts_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW product_variants AS
SELECT product_id, size, stock FROM product_sizes;

INSERT IGNORE INTO users (id, name, username, email, phone, password, role, is_active, points, created_at) VALUES
  (1, 'Administrator', 'admin',   'admin@bajuu.test',   '081200000001', '$2y$10$rj6bALRr2XXfeT5W76b3muOG3XwP.Uu6AM.SZUgQ.KtYp.qmJ5fNu', 'admin',   1, 0, NOW()),
  (2, 'Manajer Toko',  'manager', 'manager@bajuu.test', '081200000002', '$2y$10$H2Gj.DbVgn3PHttMMlicTOIy9cSd5nXfKT7jLdJWMr8VEbElp2blK', 'manager', 1, 0, NOW()),
  (3, 'Kasir Satu',    'kasir',   'kasir@bajuu.test',   '081200000003', '$2y$10$W./EW6aJ1BNqQGfUJBWLkuEsEbzO.yGYTGE/KnNyCbx4RkSi.hRH6', 'kasir',   1, 0, NOW()),
  (10, 'Andi Pratama',  'andi',    'andi@bajuu.test',    '081310000010', '$2y$10$f/43z5fiwBIGUPuIChih9uhUUlKmo6XiYHElJsPr7zXAEyl94vb2G', 'customer',1, 340, NOW()),
  (11, 'Budi Santoso',  'budi',    'budi@bajuu.test',    '081310000011', '$2y$10$f/43z5fiwBIGUPuIChih9uhUUlKmo6XiYHElJsPr7zXAEyl94vb2G', 'customer',1, 120, NOW()),
  (12, 'Rizky Ramadhan','rizky',   'rizky@bajuu.test',   '081310000012', '$2y$10$f/43z5fiwBIGUPuIChih9uhUUlKmo6XiYHElJsPr7zXAEyl94vb2G', 'customer',0, 40,  NOW());

-- R1: data wilayah Jabodetabek, tarif ongkir, pengaturan, dan izin ongkir.manage.
-- Idempoten: aman dijalankan ulang. Sumber: dataset Kemendagri (cahyadsn/wilayah).

CREATE TABLE IF NOT EXISTS wilayah_provinsi (
  kode VARCHAR(2) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  PRIMARY KEY (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wilayah_kota (
  kode VARCHAR(5) NOT NULL,
  provinsi_kode VARCHAR(2) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  ongkir INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (kode),
  KEY idx_wilayah_kota_provinsi (provinsi_kode),
  CONSTRAINT fk_wilayah_kota_provinsi FOREIGN KEY (provinsi_kode) REFERENCES wilayah_provinsi (kode) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wilayah_kecamatan (
  kode VARCHAR(8) NOT NULL,
  kota_kode VARCHAR(5) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  ongkir INT DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (kode),
  KEY idx_wilayah_kecamatan_kota (kota_kode),
  CONSTRAINT fk_wilayah_kecamatan_kota FOREIGN KEY (kota_kode) REFERENCES wilayah_kota (kode) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO wilayah_provinsi (kode, nama) VALUES
  ('31', 'Daerah Khusus Ibukota Jakarta'),
  ('32', 'Jawa Barat'),
  ('36', 'Banten');

INSERT IGNORE INTO wilayah_kota (kode, provinsi_kode, nama, ongkir, is_active) VALUES
  ('31.71', '31', 'Kota Administrasi Jakarta Pusat', 0, 1),
  ('31.72', '31', 'Kota Administrasi Jakarta Utara', 0, 1),
  ('31.73', '31', 'Kota Administrasi Jakarta Barat', 0, 1),
  ('31.74', '31', 'Kota Administrasi Jakarta Selatan', 0, 1),
  ('31.75', '31', 'Kota Administrasi Jakarta Timur', 0, 1),
  ('32.01', '32', 'Kabupaten Bogor', 0, 1),
  ('32.16', '32', 'Kabupaten Bekasi', 0, 1),
  ('32.71', '32', 'Kota Bogor', 0, 1),
  ('32.75', '32', 'Kota Bekasi', 0, 1),
  ('32.76', '32', 'Kota Depok', 0, 1),
  ('36.03', '36', 'Kabupaten Tangerang', 0, 1),
  ('36.71', '36', 'Kota Tangerang', 0, 1),
  ('36.74', '36', 'Kota Tangerang Selatan', 0, 1);

INSERT IGNORE INTO wilayah_kecamatan (kode, kota_kode, nama, ongkir, is_active) VALUES
  ('31.71.01', '31.71', 'Gambir', NULL, 1),
  ('31.71.02', '31.71', 'Sawah Besar', NULL, 1),
  ('31.71.03', '31.71', 'Kemayoran', NULL, 1),
  ('31.71.04', '31.71', 'Senen', NULL, 1),
  ('31.71.05', '31.71', 'Cempaka Putih', NULL, 1),
  ('31.71.06', '31.71', 'Menteng', NULL, 1),
  ('31.71.07', '31.71', 'Tanah Abang', NULL, 1),
  ('31.71.08', '31.71', 'Johar Baru', NULL, 1),
  ('31.72.01', '31.72', 'Penjaringan', NULL, 1),
  ('31.72.02', '31.72', 'Tanjung Priok', NULL, 1),
  ('31.72.03', '31.72', 'Koja', NULL, 1),
  ('31.72.04', '31.72', 'Cilincing', NULL, 1),
  ('31.72.05', '31.72', 'Pademangan', NULL, 1),
  ('31.72.06', '31.72', 'Kelapa Gading', NULL, 1),
  ('31.73.01', '31.73', 'Cengkareng', NULL, 1),
  ('31.73.02', '31.73', 'Grogol Petamburan', NULL, 1),
  ('31.73.03', '31.73', 'Taman Sari', NULL, 1),
  ('31.73.04', '31.73', 'Tambora', NULL, 1),
  ('31.73.05', '31.73', 'Kebon Jeruk', NULL, 1),
  ('31.73.06', '31.73', 'Kalideres', NULL, 1),
  ('31.73.07', '31.73', 'Pal Merah', NULL, 1),
  ('31.73.08', '31.73', 'Kembangan', NULL, 1),
  ('31.74.01', '31.74', 'Tebet', NULL, 1),
  ('31.74.02', '31.74', 'Setiabudi', NULL, 1),
  ('31.74.03', '31.74', 'Mampang Prapatan', NULL, 1),
  ('31.74.04', '31.74', 'Pasar Minggu', NULL, 1),
  ('31.74.05', '31.74', 'Kebayoran Lama', NULL, 1),
  ('31.74.06', '31.74', 'Cilandak', NULL, 1),
  ('31.74.07', '31.74', 'Kebayoran Baru', NULL, 1),
  ('31.74.08', '31.74', 'Pancoran', NULL, 1),
  ('31.74.09', '31.74', 'Jagakarsa', NULL, 1),
  ('31.74.10', '31.74', 'Pesanggrahan', NULL, 1),
  ('31.75.01', '31.75', 'Matraman', NULL, 1),
  ('31.75.02', '31.75', 'Pulogadung', NULL, 1),
  ('31.75.03', '31.75', 'Jatinegara', NULL, 1),
  ('31.75.04', '31.75', 'Kramatjati', NULL, 1),
  ('31.75.05', '31.75', 'Pasar Rebo', NULL, 1),
  ('31.75.06', '31.75', 'Cakung', NULL, 1),
  ('31.75.07', '31.75', 'Duren Sawit', NULL, 1),
  ('31.75.08', '31.75', 'Makasar', NULL, 1),
  ('31.75.09', '31.75', 'Ciracas', NULL, 1),
  ('31.75.10', '31.75', 'Cipayung', NULL, 1),
  ('32.01.01', '32.01', 'Cibinong', NULL, 1),
  ('32.01.02', '32.01', 'Gunungputri', NULL, 1),
  ('32.01.03', '32.01', 'Citeureup', NULL, 1),
  ('32.01.04', '32.01', 'Sukaraja', NULL, 1),
  ('32.01.05', '32.01', 'Babakan Madang', NULL, 1),
  ('32.01.06', '32.01', 'Jonggol', NULL, 1),
  ('32.01.07', '32.01', 'Cileungsi', NULL, 1),
  ('32.01.08', '32.01', 'Cariu', NULL, 1),
  ('32.01.09', '32.01', 'Sukamakmur', NULL, 1),
  ('32.01.10', '32.01', 'Parung', NULL, 1),
  ('32.01.11', '32.01', 'Gunungsindur', NULL, 1),
  ('32.01.12', '32.01', 'Kemang', NULL, 1),
  ('32.01.13', '32.01', 'Bojonggede', NULL, 1),
  ('32.01.14', '32.01', 'Leuwiliang', NULL, 1),
  ('32.01.15', '32.01', 'Ciampea', NULL, 1),
  ('32.01.16', '32.01', 'Cibungbulang', NULL, 1),
  ('32.01.17', '32.01', 'Pamijahan', NULL, 1),
  ('32.01.18', '32.01', 'Rumpin', NULL, 1),
  ('32.01.19', '32.01', 'Jasinga', NULL, 1),
  ('32.01.20', '32.01', 'Parungpanjang', NULL, 1),
  ('32.01.21', '32.01', 'Nanggung', NULL, 1),
  ('32.01.22', '32.01', 'Cigudeg', NULL, 1),
  ('32.01.23', '32.01', 'Tenjo', NULL, 1),
  ('32.01.24', '32.01', 'Ciawi', NULL, 1),
  ('32.01.25', '32.01', 'Cisarua', NULL, 1),
  ('32.01.26', '32.01', 'Megamendung', NULL, 1),
  ('32.01.27', '32.01', 'Caringin', NULL, 1),
  ('32.01.28', '32.01', 'Cijeruk', NULL, 1),
  ('32.01.29', '32.01', 'Ciomas', NULL, 1),
  ('32.01.30', '32.01', 'Dramaga', NULL, 1),
  ('32.01.31', '32.01', 'Tamansari', NULL, 1),
  ('32.01.32', '32.01', 'Klapanunggal', NULL, 1),
  ('32.01.33', '32.01', 'Ciseeng', NULL, 1),
  ('32.01.34', '32.01', 'Rancabungur', NULL, 1),
  ('32.01.35', '32.01', 'Sukajaya', NULL, 1),
  ('32.01.36', '32.01', 'Tanjungsari', NULL, 1),
  ('32.01.37', '32.01', 'Tajurhalang', NULL, 1),
  ('32.01.38', '32.01', 'Cigombong', NULL, 1),
  ('32.01.39', '32.01', 'Leuwisadeng', NULL, 1),
  ('32.01.40', '32.01', 'Tenjolaya', NULL, 1),
  ('32.16.01', '32.16', 'Tarumajaya', NULL, 1),
  ('32.16.02', '32.16', 'Babelan', NULL, 1),
  ('32.16.03', '32.16', 'Sukawangi', NULL, 1),
  ('32.16.04', '32.16', 'Tambelang', NULL, 1),
  ('32.16.05', '32.16', 'Tambun Utara', NULL, 1),
  ('32.16.06', '32.16', 'Tambun Selatan', NULL, 1),
  ('32.16.07', '32.16', 'Cibitung', NULL, 1),
  ('32.16.08', '32.16', 'Cikarang Barat', NULL, 1),
  ('32.16.09', '32.16', 'Cikarang Utara', NULL, 1),
  ('32.16.10', '32.16', 'Karang Bahagia', NULL, 1),
  ('32.16.11', '32.16', 'Cikarang Timur', NULL, 1),
  ('32.16.12', '32.16', 'Kedung Waringin', NULL, 1),
  ('32.16.13', '32.16', 'Pebayuran', NULL, 1),
  ('32.16.14', '32.16', 'Sukakarya', NULL, 1),
  ('32.16.15', '32.16', 'Sukatani', NULL, 1),
  ('32.16.16', '32.16', 'Cabangbungin', NULL, 1),
  ('32.16.17', '32.16', 'Muaragembong', NULL, 1),
  ('32.16.18', '32.16', 'Setu', NULL, 1),
  ('32.16.19', '32.16', 'Cikarang Selatan', NULL, 1),
  ('32.16.20', '32.16', 'Cikarang Pusat', NULL, 1),
  ('32.16.21', '32.16', 'Serang Baru', NULL, 1),
  ('32.16.22', '32.16', 'Cibarusah', NULL, 1),
  ('32.16.23', '32.16', 'Bojongmangu', NULL, 1),
  ('32.71.01', '32.71', 'Bogor Selatan', NULL, 1),
  ('32.71.02', '32.71', 'Bogor Timur', NULL, 1),
  ('32.71.03', '32.71', 'Bogor Tengah', NULL, 1),
  ('32.71.04', '32.71', 'Bogor Barat', NULL, 1),
  ('32.71.05', '32.71', 'Bogor Utara', NULL, 1),
  ('32.71.06', '32.71', 'Tanah Sareal', NULL, 1),
  ('32.75.01', '32.75', 'Bekasi Timur', NULL, 1),
  ('32.75.02', '32.75', 'Bekasi Barat', NULL, 1),
  ('32.75.03', '32.75', 'Bekasi Utara', NULL, 1),
  ('32.75.04', '32.75', 'Bekasi Selatan', NULL, 1),
  ('32.75.05', '32.75', 'Rawalumbu', NULL, 1),
  ('32.75.06', '32.75', 'Medansatria', NULL, 1),
  ('32.75.07', '32.75', 'Bantargebang', NULL, 1),
  ('32.75.08', '32.75', 'Pondokgede', NULL, 1),
  ('32.75.09', '32.75', 'Jatiasih', NULL, 1),
  ('32.75.10', '32.75', 'Jatisampurna', NULL, 1),
  ('32.75.11', '32.75', 'Mustikajaya', NULL, 1),
  ('32.75.12', '32.75', 'Pondokmelati', NULL, 1),
  ('32.76.01', '32.76', 'Pancoran Mas', NULL, 1),
  ('32.76.02', '32.76', 'Cimanggis', NULL, 1),
  ('32.76.03', '32.76', 'Sawangan', NULL, 1),
  ('32.76.04', '32.76', 'Limo', NULL, 1),
  ('32.76.05', '32.76', 'Sukmajaya', NULL, 1),
  ('32.76.06', '32.76', 'Beji', NULL, 1),
  ('32.76.07', '32.76', 'Cipayung', NULL, 1),
  ('32.76.08', '32.76', 'Cilodong', NULL, 1),
  ('32.76.09', '32.76', 'Cinere', NULL, 1),
  ('32.76.10', '32.76', 'Tapos', NULL, 1),
  ('32.76.11', '32.76', 'Bojongsari', NULL, 1),
  ('36.03.01', '36.03', 'Balaraja', NULL, 1),
  ('36.03.02', '36.03', 'Jayanti', NULL, 1),
  ('36.03.03', '36.03', 'Tigaraksa', NULL, 1),
  ('36.03.04', '36.03', 'Jambe', NULL, 1),
  ('36.03.05', '36.03', 'Cisoka', NULL, 1),
  ('36.03.06', '36.03', 'Kresek', NULL, 1),
  ('36.03.07', '36.03', 'Kronjo', NULL, 1),
  ('36.03.08', '36.03', 'Mauk', NULL, 1),
  ('36.03.09', '36.03', 'Kemiri', NULL, 1),
  ('36.03.10', '36.03', 'Sukadiri', NULL, 1),
  ('36.03.11', '36.03', 'Rajeg', NULL, 1),
  ('36.03.12', '36.03', 'Pasar Kemis', NULL, 1),
  ('36.03.13', '36.03', 'Teluknaga', NULL, 1),
  ('36.03.14', '36.03', 'Kosambi', NULL, 1),
  ('36.03.15', '36.03', 'Pakuhaji', NULL, 1),
  ('36.03.16', '36.03', 'Sepatan', NULL, 1),
  ('36.03.17', '36.03', 'Curug', NULL, 1),
  ('36.03.18', '36.03', 'Cikupa', NULL, 1),
  ('36.03.19', '36.03', 'Panongan', NULL, 1),
  ('36.03.20', '36.03', 'Legok', NULL, 1),
  ('36.03.22', '36.03', 'Pagedangan', NULL, 1),
  ('36.03.23', '36.03', 'Cisauk', NULL, 1),
  ('36.03.27', '36.03', 'Sukamulya', NULL, 1),
  ('36.03.28', '36.03', 'Kelapa Dua', NULL, 1),
  ('36.03.29', '36.03', 'Sindang Jaya', NULL, 1),
  ('36.03.30', '36.03', 'Sepatan Timur', NULL, 1),
  ('36.03.31', '36.03', 'Solear', NULL, 1),
  ('36.03.32', '36.03', 'Gunung Kaler', NULL, 1),
  ('36.03.33', '36.03', 'Mekar Baru', NULL, 1),
  ('36.71.01', '36.71', 'Tangerang', NULL, 1),
  ('36.71.02', '36.71', 'Jatiuwung', NULL, 1),
  ('36.71.03', '36.71', 'Batuceper', NULL, 1),
  ('36.71.04', '36.71', 'Benda', NULL, 1),
  ('36.71.05', '36.71', 'Cipondoh', NULL, 1),
  ('36.71.06', '36.71', 'Ciledug', NULL, 1),
  ('36.71.07', '36.71', 'Karawaci', NULL, 1),
  ('36.71.08', '36.71', 'Periuk', NULL, 1),
  ('36.71.09', '36.71', 'Cibodas', NULL, 1),
  ('36.71.10', '36.71', 'Neglasari', NULL, 1),
  ('36.71.11', '36.71', 'Pinang', NULL, 1),
  ('36.71.12', '36.71', 'Karang Tengah', NULL, 1),
  ('36.71.13', '36.71', 'Larangan', NULL, 1),
  ('36.74.01', '36.74', 'Serpong', NULL, 1),
  ('36.74.02', '36.74', 'Serpong Utara', NULL, 1),
  ('36.74.03', '36.74', 'Pondok Aren', NULL, 1),
  ('36.74.04', '36.74', 'Ciputat', NULL, 1),
  ('36.74.05', '36.74', 'Ciputat Timur', NULL, 1),
  ('36.74.06', '36.74', 'Pamulang', NULL, 1),
  ('36.74.07', '36.74', 'Setu', NULL, 1);

-- tarif contoh, ubah sesuai kebutuhan
UPDATE wilayah_kota SET ongkir = 15000 WHERE kode IN ('31.71','31.72','31.73','31.74','31.75');
UPDATE wilayah_kota SET ongkir = 20000 WHERE kode IN ('32.71','32.76','32.75','36.71','36.74');
UPDATE wilayah_kota SET ongkir = 25000 WHERE kode IN ('32.01','32.16','36.03');

INSERT IGNORE INTO store_settings (setting_key, setting_value, label, description) VALUES
  ('ongkir_luar_jabodetabek', '40000', 'Tarif Ongkir Luar Jabodetabek', 'Tarif tetap ongkir untuk alamat di luar Jabodetabek.');

INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',    'ongkir.manage', 1),
  ('manager',  'ongkir.manage', 1),
  ('kasir',    'ongkir.manage', 0),
  ('gudang',   'ongkir.manage', 0),
  ('customer', 'ongkir.manage', 0);

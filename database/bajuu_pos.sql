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

ALTER TABLE products ADD COLUMN IF NOT EXISTS cost DECIMAL(12,0) NOT NULL DEFAULT 0 AFTER price;
ALTER TABLE order_items ADD COLUMN IF NOT EXISTS cost DECIMAL(12,0) NOT NULL DEFAULT 0 AFTER price;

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
ALTER TABLE users ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER role;
ALTER TABLE users ADD COLUMN IF NOT EXISTS last_login DATETIME DEFAULT NULL AFTER created_at;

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

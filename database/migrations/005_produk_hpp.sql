-- Tambah izin produk.hpp (lihat/ubah HPP). Aman dijalankan ulang.
INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',    'produk.hpp', 1),
  ('manager',  'produk.hpp', 1),
  ('kasir',    'produk.hpp', 0),
  ('customer', 'produk.hpp', 0),
  ('gudang',   'produk.hpp', 0);

INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',   'dashboard.view',     1), ('admin',   'pesanan.manage',     1), ('admin',   'pengguna.manage',    1),
  ('manager', 'dashboard.view',     1), ('manager', 'pesanan.manage',     1), ('manager', 'pengguna.manage',    0),
  ('kasir',   'dashboard.view',     0), ('kasir',   'pesanan.manage',     0), ('kasir',   'pengguna.manage',    0),
  ('customer','dashboard.view',     0), ('customer','pesanan.manage',     0), ('customer','pengguna.manage',    0),
  ('gudang',  'dashboard.view',     0), ('gudang',  'pesanan.manage',     0), ('gudang',  'pengguna.manage',    0);

UPDATE role_permissions SET allowed = 0
WHERE permission = 'pengguna.manage' AND role <> 'admin';

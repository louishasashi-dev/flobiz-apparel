-- 011_izin_bahan_baku.sql
-- R2a: izin kelola bahan baku/supplier (idempoten). MySQL-compatible.
INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',    'bahan_baku.manage', 1),
  ('manager',  'bahan_baku.manage', 1),
  ('gudang',   'bahan_baku.manage', 1),
  ('kasir',    'bahan_baku.manage', 0),
  ('customer', 'bahan_baku.manage', 0);
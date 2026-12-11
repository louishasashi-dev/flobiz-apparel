-- 017_rollback.sql (keuangan dasar: rekening, kategori biaya, biaya, aset)
-- Hapus tabel anak lebih dulu. Idempoten.
DROP TABLE IF EXISTS biaya;
DROP TABLE IF EXISTS aset;
DROP TABLE IF EXISTS kategori_biaya;
DROP TABLE IF EXISTS rekening_bank;

DELETE FROM role_permissions WHERE permission = 'keuangan.manage';

-- 024_rollback.sql
-- Membatalkan 024_template_biaya.sql. Hanya satu tabel baru; tidak ada
-- kolom lama, izin RBAC, atau data biaya yang diubah.
DROP TABLE IF EXISTS template_biaya;

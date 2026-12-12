-- 023_rollback.sql
-- Membatalkan 023_anggaran_v2.sql. Hanya dua tabel baru; tidak ada ENUM,
-- kolom lama, atau izin RBAC yang diubah.
DROP TABLE IF EXISTS anggaran_pos;
DROP TABLE IF EXISTS anggaran_utama;

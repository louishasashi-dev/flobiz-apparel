-- 018_rollback.sql
-- Membatalkan 018_mutasi_rekening.sql. Idempoten, MySQL/MariaDB.
-- Menghapus tabel mutasi_rekening; tabel biaya dan datanya tidak diubah.

DROP TABLE IF EXISTS mutasi_rekening;

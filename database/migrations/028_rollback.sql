-- 028_rollback.sql
-- Rollback kolom produksi diproses (jalankan manual sekali bila perlu).
ALTER TABLE produksi DROP COLUMN nilai_bahan;
ALTER TABLE produksi DROP COLUMN tahap;
ALTER TABLE produksi DROP COLUMN diproses_at;

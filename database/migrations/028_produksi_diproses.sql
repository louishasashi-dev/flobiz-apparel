-- 028_produksi_diproses.sql
-- Status diproses produksi + snapshot nilai bahan. Idempoten (ADD COLUMN aman jika belum ada; jalankan sekali).
ALTER TABLE produksi ADD COLUMN diproses_at DATETIME NULL AFTER tanggal;
ALTER TABLE produksi ADD COLUMN tahap VARCHAR(20) NULL AFTER diproses_at;
ALTER TABLE produksi ADD COLUMN nilai_bahan BIGINT NULL AFTER total_biaya;

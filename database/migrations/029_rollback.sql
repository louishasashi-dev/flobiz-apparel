-- 029_rollback.sql
-- Rollback kolom selesai_at orders (jalankan manual sekali bila perlu).
ALTER TABLE orders DROP INDEX idx_orders_selesai_at;
ALTER TABLE orders DROP COLUMN selesai_at;

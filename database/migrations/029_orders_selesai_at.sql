-- 029_orders_selesai_at.sql
-- Tanggal selesai pesanan (omzet/pendapatan nanti pakai ini). Idempoten (jalankan sekali).
ALTER TABLE orders ADD COLUMN selesai_at DATETIME NULL AFTER status;
ALTER TABLE orders ADD INDEX idx_orders_selesai_at (selesai_at);
UPDATE orders SET selesai_at = created_at WHERE status = 'selesai' AND selesai_at IS NULL;

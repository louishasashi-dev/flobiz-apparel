-- 019_rollback.sql
-- Membatalkan migration 019_hutang_piutang.sql.
DROP TABLE IF EXISTS pembayaran_hp;
DROP TABLE IF EXISTS hutang_piutang;

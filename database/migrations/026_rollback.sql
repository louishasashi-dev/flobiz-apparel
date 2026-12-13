-- Rollback atribusi kasir. Data kasir_id pada pesanan ikut terhapus.
ALTER TABLE `orders` DROP COLUMN `kasir_id`;

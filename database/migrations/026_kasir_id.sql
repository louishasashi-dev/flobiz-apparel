-- Atribusi kasir pada pesanan POS. Jalankan sekali; ALTER tidak idempoten.
ALTER TABLE `orders` ADD COLUMN `kasir_id` int NULL DEFAULT NULL;
ALTER TABLE `orders` ADD KEY `idx_orders_kasir` (`kasir_id`);

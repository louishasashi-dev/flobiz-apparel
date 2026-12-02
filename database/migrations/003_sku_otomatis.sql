-- Isi SKU kosong/NULL dengan PRD-<id 3 digit>. Aman dijalankan ulang.
UPDATE products
SET sku = CONCAT('PRD-', LPAD(id, GREATEST(3, CHAR_LENGTH(id)), '0'))
WHERE sku IS NULL OR sku = '';

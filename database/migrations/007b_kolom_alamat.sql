-- R1: kolom alamat terstruktur. JALAN SEKALI pada database yang sudah ada.
-- Kolom baru boleh NULL; data lama tidak diubah. Kolom address tetap dipakai sebagai alamat jalan/detail.
ALTER TABLE users
  ADD COLUMN address_province VARCHAR(100) DEFAULT NULL AFTER address,
  ADD COLUMN address_city VARCHAR(100) DEFAULT NULL AFTER address_province,
  ADD COLUMN address_district VARCHAR(100) DEFAULT NULL AFTER address_city,
  ADD COLUMN address_region_code VARCHAR(8) DEFAULT NULL AFTER address_district;

ALTER TABLE orders
  ADD COLUMN address_province VARCHAR(100) DEFAULT NULL AFTER address,
  ADD COLUMN address_city VARCHAR(100) DEFAULT NULL AFTER address_province,
  ADD COLUMN address_district VARCHAR(100) DEFAULT NULL AFTER address_city,
  ADD COLUMN address_region_code VARCHAR(8) DEFAULT NULL AFTER address_district;

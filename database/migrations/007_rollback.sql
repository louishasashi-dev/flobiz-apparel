-- R1: rollback hanya bila perlu. JALAN SEKALI; tidak dipakai pada instalasi normal.
DROP TABLE IF EXISTS wilayah_kecamatan;
DROP TABLE IF EXISTS wilayah_kota;
DROP TABLE IF EXISTS wilayah_provinsi;

ALTER TABLE users
  DROP COLUMN address_province,
  DROP COLUMN address_city,
  DROP COLUMN address_district,
  DROP COLUMN address_region_code;

ALTER TABLE orders
  DROP COLUMN address_province,
  DROP COLUMN address_city,
  DROP COLUMN address_district,
  DROP COLUMN address_region_code;

DELETE FROM store_settings WHERE setting_key = 'ongkir_luar_jabodetabek';
DELETE FROM role_permissions WHERE permission = 'ongkir.manage';

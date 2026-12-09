-- 016_rollback.sql
-- Rollback DATA DUMMY 016 (ekspedisi + supplier). Aman dijalankan ulang.
-- Hanya menghapus baris yang dibuat 016 (berdasarkan nama) dan supplier yang tidak dipakai belanja_bahan.

-- Supplier dummy 016: hapus hanya bila tidak direferensikan belanja_bahan.
DELETE s FROM supplier s
LEFT JOIN belanja_bahan bb ON bb.supplier_id = s.id
WHERE bb.id IS NULL
  AND (
    s.nama IN (
      'Toko Kain Katun Combed 30s Cibaduyut',
      'CV Denim Stretch Cigondewah',
      'UD Baby Terry Majalaya',
      'CV Wol Tekstil Cimahi',
      'UD Katun Combed 24s Pekalongan',
      'CV Oxford Solo Raya',
      'UD Linen Semarang Indah',
      'Toko Flanel Bandung Sejahtera',
      'CV Denim Selvedge Jakarta',
      'CV Denim Selvedge Bandung',
      'UD Twill Chino Solo',
      'PT Ripstop Tekstil Surabaya',
      'CV Fleece Bandung Barat'
    )
    OR s.nama LIKE 'Toko Kain %'
  );

-- Ekspedisi dummy/referensi 016.
DELETE FROM ekspedisi
WHERE nama IN (
  'Pos Indonesia',
  'TIKI',
  'Anteraja',
  'Wahana Prestasi Logistik',
  'Lion Parcel',
  'Ninja Xpress',
  'ID Express',
  'SAP Express',
  'Paxel',
  'KirimAja',
  'JDL Express Indonesia',
  'BES Paket'
);

-- Verifikasi manual:
-- SELECT nama FROM ekspedisi WHERE nama IN ('Pos Indonesia','TIKI','Anteraja','Wahana Prestasi Logistik','Lion Parcel','Ninja Xpress','ID Express','SAP Express','Paxel','KirimAja','JDL Express Indonesia','BES Paket');
-- SELECT b.nama FROM bahan_baku b LEFT JOIN supplier s ON s.bahan_baku_id=b.id WHERE s.id IS NULL;

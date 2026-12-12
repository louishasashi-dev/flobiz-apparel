-- 022_rollback.sql
-- Membatalkan 022_pemasaran.sql pada database pengembangan.
-- Tabel pemasaran dihapus dan izin pemasaran.* dihapus dari role_permissions.
-- Tidak ada ENUM/skema lama yang diubah, jadi tidak ada yang perlu dikembalikan.
DROP TABLE IF EXISTS sosmed_metrik;
DROP TABLE IF EXISTS konten_sosmed;
DROP TABLE IF EXISTS sosmed_akun;
DROP TABLE IF EXISTS kampanye_biaya;
DROP TABLE IF EXISTS media_reklame;
DROP TABLE IF EXISTS strategi_marketing;
DROP TABLE IF EXISTS kampanye;
DELETE FROM role_permissions WHERE permission IN ('pemasaran.view', 'pemasaran.manage', 'pemasaran.anggaran');

-- 021_rollback.sql
-- Membatalkan migration 021_peran_sales_marketing.sql.
-- ENUM users.role dan role_permissions.role TIDAK dikembalikan: nilai 'sales'
-- dan 'marketing' dibiarkan agar akun lain tidak rusak bila masih memakainya.
DELETE FROM role_permissions WHERE role IN ('sales', 'marketing');
DELETE FROM users WHERE username IN ('james.carter', 'emma.wilson', 'lucas.meyer', 'olivia.bennett', 'daniel.fischer', 'sophie.laurent');
DROP TABLE IF EXISTS target_penjualan;

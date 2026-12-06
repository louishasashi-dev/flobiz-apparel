-- 011_rollback.sql (R2a bahan baku/supplier permission)
DELETE FROM role_permissions WHERE permission = 'bahan_baku.manage';
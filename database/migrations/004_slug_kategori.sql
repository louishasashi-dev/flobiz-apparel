-- Isi slug kategori kosong/NULL dari nama.
-- Huruf kecil, spasi/tanda baca jadi '-'. Jika bentrok, tambah '-<id>'.
-- Aman dijalankan ulang.

DROP TEMPORARY TABLE IF EXISTS tmp_cat_slug;
CREATE TEMPORARY TABLE tmp_cat_slug AS
SELECT id,
       COALESCE(
         NULLIF(
           TRIM(BOTH '-' FROM REGEXP_REPLACE(LOWER(name), '[^a-z0-9]+', '-')),
           ''
         ),
         CONCAT('kategori-', id)
       ) AS base_slug
FROM categories
WHERE slug IS NULL OR slug = '';

DROP TEMPORARY TABLE IF EXISTS tmp_cat_dupe;
CREATE TEMPORARY TABLE tmp_cat_dupe AS
SELECT base_slug
FROM tmp_cat_slug
GROUP BY base_slug
HAVING COUNT(*) > 1;

DROP TEMPORARY TABLE IF EXISTS tmp_cat_final;
CREATE TEMPORARY TABLE tmp_cat_final AS
SELECT t.id,
       CASE
         WHEN d.base_slug IS NOT NULL
           OR EXISTS (SELECT 1 FROM categories c WHERE c.slug = t.base_slug)
         THEN CONCAT(t.base_slug, '-', t.id)
         ELSE t.base_slug
       END AS final_slug
FROM tmp_cat_slug t
LEFT JOIN tmp_cat_dupe d ON d.base_slug = t.base_slug;

UPDATE categories c
JOIN tmp_cat_final f ON f.id = c.id
SET c.slug = f.final_slug
WHERE c.slug IS NULL OR c.slug = '';

DROP TEMPORARY TABLE IF EXISTS tmp_cat_slug;
DROP TEMPORARY TABLE IF EXISTS tmp_cat_dupe;
DROP TEMPORARY TABLE IF EXISTS tmp_cat_final;

-- Rollback kategori biaya insentif. Tidak menghapus kategori bila sudah dipakai biaya.
DELETE FROM `kategori_biaya`
 WHERE `nama` = 'Insentif Staf'
   AND NOT EXISTS (SELECT 1 FROM `biaya` b WHERE b.kategori_id = `kategori_biaya`.`id`);

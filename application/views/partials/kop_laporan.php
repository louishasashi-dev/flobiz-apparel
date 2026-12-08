<?php
/**
 * Kop surat laporan (tampil hanya saat cetak, lihat assets/css/cetak.css).
 * Sumber data sama dengan struk: config site_name/site_address/site_phone
 * (application/config/config.php, dipakai juga oleh views/pos/cetak_struk.php).
 * Logo memakai aset sidebar: assets/img/logo/flobiz-logo-all.png.
 */
$judul_kop = isset($judul) ? $judul : 'Laporan';
$meta_kop = isset($meta) ? $meta : '';
?>
<div class="kop-cetak">
  <div class="kop-baris">
    <img src="<?= base_url('assets/img/logo/flobiz-logo-all.png') ?>" alt="Logo" class="kop-logo">
    <div class="kop-tengah">
      <div class="kop-nama"><?= html_escape(site('name')) ?></div>
      <div class="kop-alamat"><?= html_escape(site('address')) ?></div>
      <div class="kop-kontak">Telp <?= html_escape(site('phone')) ?> &middot; <?= html_escape(site('tagline')) ?></div>
    </div>
    <div class="kop-kanan"></div>
  </div>
  <div class="kop-garis"></div>
  <div class="kop-judul">
    <strong><?= html_escape($judul_kop) ?></strong>
    <span><?= html_escape($meta_kop) ?></span>
  </div>
</div>

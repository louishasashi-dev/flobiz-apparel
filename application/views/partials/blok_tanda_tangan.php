<?php
/**
 * Blok tanda tangan cetak (tampil hanya saat print, lihat assets/css/cetak.css).
 * Nama diambil dari akun aktif per peran lewat User_model (read-only).
 */
$CI =& get_instance();
if (!isset($CI->user_model)) {
    $CI->load->model('user_model');
}
$nama_ttd = $CI->user_model->nama_penandatangan();
$nama_admin = !empty($nama_ttd['admin']) ? $nama_ttd['admin'] : '(Nama jelas)';
$nama_manager = !empty($nama_ttd['manager']) ? $nama_ttd['manager'] : '(Nama jelas)';
$nama_gudang = !empty($nama_ttd['gudang']) ? $nama_ttd['gudang'] : '(Nama jelas)';
?>
<div class="blok-ttd">
  <div class="ttd-row">
    <div class="ttd-col">
      <div class="ttd-role">Admin (Owner)</div>
      <div class="ttd-garis"></div>
      <div class="ttd-nama"><?= html_escape($nama_admin) ?></div>
      <div class="ttd-tanggal">Tanggal: ____</div>
    </div>
    <div class="ttd-col">
      <div class="ttd-role">Manajer</div>
      <div class="ttd-garis"></div>
      <div class="ttd-nama"><?= html_escape($nama_manager) ?></div>
      <div class="ttd-tanggal">Tanggal: ____</div>
    </div>
    <div class="ttd-col">
      <div class="ttd-role">Kepala Gudang</div>
      <div class="ttd-garis"></div>
      <div class="ttd-nama"><?= html_escape($nama_gudang) ?></div>
      <div class="ttd-tanggal">Tanggal: ____</div>
    </div>
  </div>
</div>

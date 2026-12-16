<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0c0e12">
<title><?= html_escape(isset($title) ? $title : site('name')) ?></title>
<?php if (!empty($meta)): ?>
<?php foreach ($meta as $m): ?>
<meta <?= isset($m['property']) ? 'property="'.html_escape($m['property']).'"' : 'name="'.html_escape($m['name']).'"' ?> content="<?= html_escape($m['content']) ?>">
<?php endforeach; ?>
<?php endif; ?>
<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon.svg') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
<script defer src="<?= base_url('assets/js/format-rupiah.js') ?>"></script>
<?php if ($this->config->item('mobile_lock')): ?>
<script>
(function(){
  var seg=(<?= json_encode(strtolower((string) $this->uri->segment(1))) ?>||'');
  var staff={admin:1,pos:1,laporan:1,opname:1,'bahan-baku':1,bahan_baku:1,'belanja-bahan':1,belanja_bahan:1,produksi:1,ekspedisi:1,riwayat:1,pelanggan:1,pengguna:1,staff:1,penjualan:1,pemasaran:1,keuangan:1,hutang_piutang:1,'hutang-piutang':1};
  if(staff[seg]&&matchMedia('(pointer: coarse)').matches&&Math.min(screen.width,screen.height)<=600&&!/\/mobile-lock\/?$/.test(location.pathname))location.replace(<?= json_encode(base_url('mobile-lock')) ?>);
})();
</script>
<?php endif; ?>
</head>

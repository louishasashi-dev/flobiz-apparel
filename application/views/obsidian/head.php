<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0c0e12">
<title><?= html_escape(isset($title) ? $title : site('name')) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="<?= base_url('assets/js/format-rupiah.js') ?>"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
        boxShadow: {
          panel: '0 18px 45px rgba(0,0,0,.28)',
          glow: '0 0 0 1px rgba(229,37,42,.35), 0 12px 30px rgba(229,37,42,.18)'
        }
      }
    }
  }
</script>
<?php if ($this->config->item('mobile_lock')): ?>
<script>
(function(){
  var seg=(<?= json_encode(strtolower((string) $this->uri->segment(1))) ?>||'');
  var staff={admin:1,pos:1,laporan:1,opname:1,'bahan-baku':1,bahan_baku:1,'belanja-bahan':1,belanja_bahan:1,produksi:1,ekspedisi:1,riwayat:1,pelanggan:1,pengguna:1,staff:1,penjualan:1,pemasaran:1,keuangan:1,hutang_piutang:1,'hutang-piutang':1};
  if(staff[seg]&&matchMedia('(pointer: coarse)').matches&&Math.min(screen.width,screen.height)<=600&&!/\/mobile-lock\/?$/.test(location.pathname))location.replace(<?= json_encode(base_url('mobile-lock')) ?>);
})();
</script>
<?php endif; ?>
<style>
  html { background: #0c0e12; }
  body { background: #0c0e12; }
  ::-webkit-scrollbar { width: 8px; height: 8px; }
  ::-webkit-scrollbar-track { background: #111317; }
  ::-webkit-scrollbar-thumb { background: #282b32; border-radius: 9999px; }
  ::-webkit-scrollbar-thumb:hover { background: #22252b; }
  :root { color-scheme: dark; }
  input[type="date"]::-webkit-calendar-picker-indicator,
  input[type="month"]::-webkit-calendar-picker-indicator,
  input[type="datetime-local"]::-webkit-calendar-picker-indicator { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23e5252a' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='4' width='18' height='18' rx='2'/%3E%3Cline x1='16' y1='2' x2='16' y2='6'/%3E%3Cline x1='8' y1='2' x2='8' y2='6'/%3E%3Cline x1='3' y1='10' x2='21' y2='10'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: center; background-size: contain; opacity: 1; cursor: pointer; }
  input[type="date"]::-webkit-calendar-picker-indicator:hover,
  input[type="month"]::-webkit-calendar-picker-indicator:hover,
  input[type="datetime-local"]::-webkit-calendar-picker-indicator:hover { opacity: .8; filter: brightness(1.2); }
  kbd { font-family: Inter, ui-sans-serif, system-ui; }
  /* pagination bawaan CodeIgniter */
  ul.pagination { display: flex; flex-wrap: wrap; gap: 6px; list-style: none; padding: 0; margin: 0; justify-content: center; }
  ul.pagination .page-link { display: inline-grid; min-width: 32px; height: 32px; place-items: center; padding: 0 10px; border-radius: 8px; border: 1px solid #282b32; background: #1a1c20; color: #cbd5e1; font-size: 12px; font-weight: 700; text-decoration: none; }
  ul.pagination a.page-link:hover { background: #22252b; color: #fff; }
  ul.pagination .active .page-link { background: #e5252a; border-color: #e5252a; color: #fff; }
</style>
</head>
<body class="min-h-screen bg-[#0c0e12] text-slate-200 antialiased">

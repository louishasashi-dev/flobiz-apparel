<?php
$current_key = strtolower(trim((string) (isset($active) ? $active : $this->uri->segment(1))));
$current_map = array(
    'admin' => 'overview',
    'admin_dashboard' => 'overview',
    'admin_produk' => 'produk',
    'admin_kategori' => 'kategori',
    'admin_pesanan' => 'pesanan',
    'pos' => 'pos',
    'opname' => 'opname',
    'laporan' => 'laporan',
    'keuangan' => 'keuangan',
    'pelanggan' => 'promo',
    'riwayat' => 'riwayat',
    'pengguna' => 'akses',
    'bahan_baku' => 'bahan_baku',
    'belanja_bahan' => 'bahan_baku',
    'produksi' => 'bahan_baku',
    'ekspedisi' => 'ekspedisi',
);
if (empty($admin_area) && isset($current_map[$current_key])) {
    $current_key = $current_map[$current_key];
}
$staff_name = trim((string) $this->session->userdata('staff_name'));
if ($staff_name === '') {
    $staff_name = 'Staf';
}
$staff_role = strtolower(trim((string) $this->session->userdata('staff_role')));
$role_labels = array('admin' => 'Store Head', 'manager' => 'Store Manager', 'kasir' => 'Cashier', 'gudang' => 'Warehouse Staff', 'sales' => 'Sales', 'marketing' => 'Marketing');
$role_text = isset($role_labels[$staff_role]) ? $role_labels[$staff_role] : 'Staff';
$initials = strtoupper(substr($staff_name, 0, 1));
if (strpos($staff_name, ' ') !== FALSE) {
    $parts = explode(' ', $staff_name);
    $initials = strtoupper(substr($parts[0], 0, 1).substr($parts[count($parts) - 1], 0, 1));
}
$nav_items = array(
    array('overview', 'Overview', site_url('admin'), '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'),
    array('pesanan', 'Pesanan', site_url('admin/pesanan'), '<path d="M21 8.5 12 3 3 8.5 12 14l9-5.5Z"/><path d="M3 8.5V16l9 5 9-5V8.5"/><path d="M12 14v7"/>'),
    array('penjualan', 'Penjualan', site_url('penjualan'), '<path d="M3 17l6-6 4 4 7-8"/><path d="M14 7h6v6"/>'),
    array('pemasaran', 'Pemasaran', site_url('pemasaran'), '<path d="M3 11v2a1 1 0 0 0 1 1h2l4 4V6L6 10H4a1 1 0 0 0-1 1Z"/><path d="M14 9a3 3 0 0 1 0 6"/><path d="M17 6a7 7 0 0 1 0 12"/>'),
    array('produk', 'Produk', site_url('admin/produk'), '<path d="M8 4h8l3 3-2 3v10H7V10L5 7l3-3Z"/><path d="M9 4a3 3 0 0 0 6 0"/><path d="M7 10h10"/>'),
    array('kategori', 'Kategori', site_url('admin/kategori'), '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/>'),
    array('bahan_baku', 'Bahan Baku', site_url('bahan_baku'), '<path d="M6 4c-1.1 0-2 .9-2 2s.9 2 2 2h12V4H6Z"/><path d="M4 6v12c0 1.1.9 2 2 2h12V8"/><path d="M8 12h6M8 16h4"/>'),
    array('ekspedisi', 'Ekspedisi', site_url('ekspedisi'), '<path d="M3 7h11v8H3z"/><path d="M14 10h4l3 3v2h-7z"/><circle cx="7.5" cy="18" r="1.5"/><circle cx="17.5" cy="18" r="1.5"/>'),
    array('pos', 'Kasir', site_url('pos'), '<rect x="3" y="7" width="18" height="10" rx="1"/><path d="M7 7V5h10v2"/><path d="M7 12h2M11 12h2M15 12h2M7 15h6"/>'),
    array('opname', 'Opname', site_url('opname'), '<rect x="6" y="4" width="12" height="16" rx="1"/><path d="M9 4V3h6v1"/><path d="m9 12 2 2 4-4"/><path d="M9 17h6"/>'),
    array('laporan', 'Laporan', site_url('laporan'), '<path d="M4 20h16"/><path d="M7 16V9"/><path d="M12 16V5"/><path d="M17 16v-7"/>'),
    array('keuangan', 'Keuangan', site_url('keuangan'), '<path d="M3 7.5A2.5 2.5 0 0 1 5.5 5H20v12H5.5A2.5 2.5 0 0 1 3 14.5v-7Z"/><path d="M3 7.5A2.5 2.5 0 0 1 5.5 5H20v4H5.5A2.5 2.5 0 0 1 3 6.5"/><path d="M16 12h2"/>'),
    array('promo', 'Pelanggan', site_url('pelanggan'), '<path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Z"/><path d="M4 20c0-4 3-6 8-6s8 2 8 6"/>'),
    array('riwayat', 'Riwayat', site_url('riwayat'), '<path d="M3 12a9 9 0 1 0 3-6.4"/><path d="M3 4v5h5"/><path d="M12 7v5l3 2"/>'),
    array('akses', 'Akses', site_url('pengguna'), '<circle cx="9" cy="10" r="3"/><path d="M12 10h9l-2 2 2 2-2 2-2-2-2 2"/>'),
);
$nav_permission = array(
    'overview' => 'dashboard.view',
    'pesanan'  => 'pesanan.manage',
    'penjualan' => 'penjualan.view',
    'pemasaran' => 'pemasaran.view',
    'produk'   => 'produk.manage',
    'kategori' => 'produk.manage',
    'bahan_baku' => 'bahan_baku.manage',
    'ekspedisi' => 'ekspedisi.manage',
    'pos'      => 'kasir.access',
    'opname'   => 'opname.manage',
    'laporan'  => 'laporan.view',
    'keuangan' => 'keuangan.manage',
    'promo'    => 'pelanggan.manage',
    'riwayat'  => 'riwayat.manage',
    'akses'    => 'pengguna.manage',
);
$role_menus = array(
    'admin'   => array('overview', 'pesanan', 'penjualan', 'pemasaran', 'produk', 'kategori', 'bahan_baku', 'ekspedisi', 'pos', 'opname', 'laporan', 'keuangan', 'promo', 'riwayat', 'akses'),
    'manager' => array('overview', 'pesanan', 'penjualan', 'pemasaran', 'produk', 'kategori', 'bahan_baku', 'ekspedisi', 'pos', 'opname', 'laporan', 'keuangan', 'promo', 'riwayat'),
    'kasir'   => array('pos', 'riwayat'),
    'gudang'  => array('opname', 'produk', 'kategori', 'bahan_baku'),
    'sales'   => array('penjualan'),
    'marketing' => array('pemasaran'),
);
$nav_by_key = array();
foreach ($nav_items as $item) { $nav_by_key[$item[0]] = $item; }
$allowed_keys = isset($role_menus[$staff_role]) ? $role_menus[$staff_role] : array();
$allowed = array();
foreach ($allowed_keys as $key) {
    if (!isset($nav_by_key[$key])) { continue; }
    $need = isset($nav_permission[$key]) ? $nav_permission[$key] : NULL;
    if ($need !== NULL && !has_permission($need)) { continue; }
    $allowed[$key] = $nav_by_key[$key];
}
$nav_groups = array(
    array('UTAMA', array('overview')),
    array('OPERASIONAL', array('pesanan', 'pos', 'riwayat', 'promo')),
    array('GUDANG', array('produk', 'kategori', 'bahan_baku', 'opname', 'ekspedisi')),
    array('KOMERSIAL', array('penjualan', 'pemasaran')),
    array('KEUANGAN', array('keuangan', 'laporan')),
    array('SISTEM', array('akses')),
);
$group_icons = array(
    'UTAMA' => '<path d="m3 10 9-7 9 7"/><path d="M5 10v10h14V10"/>',
    'OPERASIONAL' => '<path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/>',
    'GUDANG' => '<path d="M3 9 9 3 9 6"/><path d="M5 9v11h14V9"/><path d="M9 20v-6h6v6"/>',
    'KOMERSIAL' => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="1.2"/>',
    'KEUANGAN' => '<ellipse cx="12" cy="6.5" rx="6.5" ry="2.5"/><path d="M5.5 6.5v4c0 1.4 2.9 2.5 6.5 2.5s6.5-1.1 6.5-2.5v-4"/><path d="M5.5 10.5v4c0 1.4 2.9 2.5 6.5 2.5s6.5-1.1 6.5-2.5v-4"/>',
    'SISTEM' => '<circle cx="12" cy="12" r="2.8"/><path d="M12 2v2.2M12 19.8V22M4.2 12H2M22 12h-2.2M5 5l1.6 1.6M17.4 17.4 19 19M19 5l-1.6 1.6M6.6 17.4 5 19"/>',
);
?>
<div class="min-h-screen bg-[#0c0e12] text-slate-200 antialiased">
  <aside class="fixed inset-y-0 left-0 z-40 flex w-[168px] flex-col border-r border-[#282b32] bg-[#111317] py-3">
    <a href="<?= site_url(staff_home()) ?>" class="flex w-full flex-col items-center px-3" title="Flobiz Apparel">
      <img src="<?= base_url('assets/img/logo/flobiz-logo-all.png') ?>" alt="Flobiz Apparel" class="h-11 w-auto object-contain">
      <span class="mt-1.5 max-w-full px-1 text-center text-[11px] font-bold uppercase leading-tight tracking-[0.08em] text-slate-500 break-words"><?= html_escape(strtoupper($role_text)) ?></span>
    </a>
    <nav class="mt-2 flex w-full flex-1 flex-col gap-0.5 overflow-y-auto px-2">
      <?php $gi = 0; foreach ($nav_groups as $group): ?>
        <?php $items = array(); $has_active = FALSE; foreach ($group[1] as $k) { if (isset($allowed[$k])) { $items[] = $allowed[$k]; if ($current_key === $k) { $has_active = TRUE; } } } ?>
        <?php if (empty($items)) { continue; } $gi++; $gid = 'navg-'.$gi; $gicon = isset($group_icons[$group[0]]) ? $group_icons[$group[0]] : ''; ?>
        <div class="mt-1 w-full border-t border-[#282b32] pt-1 first:mt-0 first:border-t-0 first:pt-0">
          <button type="button" data-nav-group aria-expanded="<?= $has_active ? 'true' : 'false' ?>" aria-controls="<?= $gid ?>" class="flex w-full items-center gap-2 px-2 py-1.5 <?= $has_active ? 'text-slate-300' : 'text-slate-600 hover:text-slate-300' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0"><?= $gicon ?></svg>
            <span class="min-w-0 flex-1 text-left text-[11px] font-black uppercase tracking-[0.04em] leading-none"><?= html_escape($group[0]) ?></span>
            <svg data-nav-arrow viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3 shrink-0 transition-transform <?= $has_active ? '' : '-rotate-90' ?>"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div id="<?= $gid ?>" data-nav-panel class="flex flex-col gap-0.5 px-1">
            <?php foreach ($items as $item): ?>
              <?php $is_active = $current_key === $item[0]; ?>
              <a href="<?= $item[2] ?>" title="<?= html_escape($item[1]) ?>" class="group relative flex h-9 w-full items-center gap-2.5 rounded-xl px-2 transition <?= $is_active ? 'bg-[#e5252a] text-white shadow-glow' : 'text-slate-500 hover:bg-[#22252b] hover:text-slate-200' ?>">
                <?php if ($is_active): ?><span class="absolute -left-1 h-5 w-1 rounded-r-full bg-[#ffb300]"></span><?php endif; ?>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-[18px] w-[18px] shrink-0"><?= $item[3] ?></svg>
                <span class="truncate text-[12px] font-semibold leading-none"><?= html_escape($item[1]) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </nav>
    <a href="<?= site_url('auth/logout') ?>" title="Keluar" class="mx-2 mt-2 flex h-9 items-center gap-2.5 rounded-xl border border-[#282b32] px-2 text-slate-500 transition hover:border-[#ef4444]/50 hover:bg-[#ef4444]/10 hover:text-[#ef4444]">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-[18px] w-[18px] shrink-0"><path d="M10 4H5v16h5"/><path d="M15 8l4 4-4 4M19 12H9"/></svg>
      <span class="text-[12px] font-semibold leading-none">Keluar</span>
    </a>
  </aside>

  <script>
  (function () {
    var groups = document.querySelectorAll('[data-nav-group]');
    for (var i = 0; i < groups.length; i++) {
      (function (btn) {
        var panel = document.getElementById(btn.getAttribute('aria-controls'));
        var arrow = btn.querySelector('[data-nav-arrow]');
        if (!panel) { return; }
        if (btn.getAttribute('aria-expanded') !== 'true') { panel.classList.add('hidden'); }
        btn.addEventListener('click', function () {
          var open = btn.getAttribute('aria-expanded') === 'true';
          btn.setAttribute('aria-expanded', open ? 'false' : 'true');
          panel.classList.toggle('hidden', open);
          if (arrow) { arrow.classList.toggle('-rotate-90', open); }
        });
      })(groups[i]);
    }
  })();
  </script>

  <div class="pl-[168px] min-w-0">
    <header class="sticky top-0 z-30 grid h-16 grid-cols-[minmax(0,1fr)_minmax(280px,440px)_minmax(0,1fr)] items-center gap-4 border-b border-[#282b32] bg-[#111317]/95 px-5 backdrop-blur">
      <div class="min-w-0">
        <div class="truncate text-sm font-extrabold tracking-tight text-slate-100">Flobiz Apparel POS</div>
        <div class="truncate text-[11px] text-slate-500">Men's Wear Store Terminal</div>
      </div>
      <form id="global-barcode-form" class="relative" autocomplete="off">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"><path d="M4 5v14M8 5v14M12 5v14M16 5v14M20 5v14"/></svg>
        <input id="global-barcode" type="search" data-f2-global placeholder="Quick Barcode Scanner..." class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] pl-9 pr-16 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10">
        <kbd class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 rounded border border-[#282b32] bg-[#1a1c20] px-1.5 py-0.5 text-[10px] font-bold text-slate-500">[F2]</kbd>
      </form>
      <div class="flex items-center justify-end gap-3">
        <button type="button" class="relative grid h-9 w-9 place-items-center rounded-lg border border-[#282b32] bg-[#1a1c20] text-slate-400 transition hover:bg-[#22252b] hover:text-slate-100" title="Notifikasi">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" class="h-4 w-4"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
          <span class="absolute right-1.5 top-1.5 h-1.5 w-1.5 rounded-full bg-[#e5252a]"></span>
        </button>
        <a href="<?= site_url('staff/password') ?>" title="Ganti password" class="flex items-center gap-2">
          <div class="grid h-9 w-9 place-items-center rounded-lg bg-[#e5252a] text-xs font-black text-white"><?= html_escape($initials) ?></div>
          <div class="hidden leading-tight sm:block">
            <div class="text-xs font-bold text-slate-100"><?= html_escape($staff_name) ?></div>
            <div class="text-[10px] text-slate-500"><?= html_escape($role_text) ?></div>
          </div>
        </a>
      </div>
    </header>

    <main class="mx-auto w-full max-w-[1680px] px-5 py-6">

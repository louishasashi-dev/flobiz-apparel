<?php $this->load->view('layouts/head'); ?>
<body class="fb-store">
<?php
$seg = (string) $this->uri->segment(1);
$logged = !empty($auth_user_id);
$initial = $logged ? strtoupper(substr($auth_user_name, 0, 1)) : '';
$svg = function ($d) { return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" width="20" height="20">'.$d.'</svg>'; };
$rail = array(
  array('', 'Beranda', array(''), '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>'),
  array('produk', 'Katalog', array('produk'), '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'),
  array('keranjang', 'Keranjang', array('keranjang', 'checkout'), '<circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M3 4h2l2.6 11h10.8L21 7H6"/>'),
  array('rewards', 'Rewards', array('rewards'), '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9L12 3Z"/>'),
  array('cek-pesanan', 'Lacak', array('cek-pesanan'), '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>'),
);
$acct_url = $logged ? 'akun' : ($auth_is_admin ? 'admin' : 'login');
?>
<aside class="fb-rail">
  <a href="<?= site_url() ?>" class="fb-logo" title="<?= html_escape(site('name')) ?>"><img src="<?= base_url('assets/img/logo/flobiz-logo-all.png') ?>" alt="FB"></a>
  <div class="fb-rail-sep"></div>
  <nav class="fb-rail-nav">
    <?php foreach ($rail as $r): $on = in_array($seg, $r[2], TRUE); ?>
      <a href="<?= site_url($r[0]) ?>" class="fb-item <?= $on ? 'on' : '' ?>" title="<?= html_escape($r[1]) ?>">
        <?php if ($on): ?><span class="fb-bar"></span><?php endif; ?>
        <?= $svg($r[3]) ?><span><?= html_escape($r[1]) ?></span>
        <?php if ($r[0] === 'keranjang' && $cart_count > 0): ?><em class="fb-dot"><?= (int) $cart_count ?></em><?php endif; ?>
      </a>
    <?php endforeach; ?>
    <a href="<?= site_url($acct_url) ?>" class="fb-item <?= in_array($seg, array('akun', 'login', 'daftar'), TRUE) ? 'on' : '' ?>" title="Akun">
      <?= $svg('<circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.6 3-5.5 7-5.5s7 1.9 7 5.5"/>') ?><span><?= $logged ? 'Akun' : ($auth_is_admin ? 'Admin' : 'Masuk') ?></span>
    </a>
  </nav>
  <?php if ($logged || $auth_is_admin): ?>
    <a href="<?= site_url('logout') ?>" class="fb-out" title="Keluar"><?= $svg('<path d="M10 4H5v16h5"/><path d="M15 8l4 4-4 4M19 12H9"/>') ?></a>
  <?php endif; ?>
</aside>
<div class="fb-main">
<header class="fb-top">
  <a class="fb-brand" href="<?= site_url() ?>">
    <img class="d-lg-none" src="<?= base_url('assets/img/logo/flobiz-logo-all.png') ?>" alt="">
    <span><strong><?= html_escape(site('name')) ?></strong><small>Men's Wear Store</small></span>
  </a>
  <form class="fb-search d-none d-md-block" action="<?= site_url('produk') ?>" method="get" autocomplete="off">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" width="16" height="16"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    <input type="search" name="q" placeholder="Cari kemeja, kaos, celana, jaket..." value="<?= html_escape($this->input->get('q')) ?>">
    <kbd>/</kbd>
  </form>
  <div class="fb-actions">
    <a class="fb-pill position-relative" href="<?= site_url('keranjang') ?>" title="Keranjang">
      <?= $svg('<circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M3 4h2l2.6 11h10.8L21 7H6"/>') ?>
      <span class="d-none d-sm-inline">Keranjang</span>
      <?php if ($cart_count > 0): ?><b class="fb-count"><?= (int) $cart_count ?></b><?php endif; ?>
    </a>
    <?php if ($auth_is_admin): ?>
      <a class="fb-pill fb-pill-red" href="<?= site_url('admin') ?>">Admin</a>
    <?php elseif ($logged): ?>
      <div class="dropdown">
        <button class="fb-user dropdown-toggle" data-bs-toggle="dropdown" type="button">
          <span class="fb-av"><?= html_escape($initial) ?></span>
          <span class="d-none d-md-block text-start"><b><?= html_escape(character_limiter($auth_user_name, 14, '…')) ?></b><small>Member</small></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?= site_url('akun') ?>">Profil Saya</a></li>
          <li><a class="dropdown-item" href="<?= site_url('akun/pesanan') ?>">Pesanan Saya</a></li>
          <li><a class="dropdown-item" href="<?= site_url('rewards') ?>">Rewards</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Keluar</a></li>
        </ul>
      </div>
    <?php else: ?>
      <a class="fb-pill" href="<?= site_url('login') ?>">Masuk</a>
      <a class="fb-pill fb-pill-red d-none d-sm-inline-flex" href="<?= site_url('daftar') ?>">Daftar</a>
    <?php endif; ?>
  </div>
</header>
<main class="fb-content">
<div class="container-xxl px-3 px-lg-4 pt-3">
  <?php $this->load->view('layouts/flash'); ?>
</div>

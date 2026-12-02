<?php
$pct = (int) site('first_discount');
$n_cat = count($categories); $n_prod = 0; foreach ($categories as $c) { $n_prod += (int) $c->total_produk; }
?>
<div class="container-xxl px-3 px-lg-4 pb-4">
  <section class="fb-hero">
    <div class="fb-hero-copy">
      <div class="mb-3"><span class="fb-eyebrow">Terminal Ritel Pria</span><span class="fb-sub">&bull; <?= html_escape(site('name')) ?></span></div>
      <h1>Akselerasi gaya pria <span>modern</span> tanpa batas.</h1>
      <p><?= !empty($auth_user_id) ? 'Selamat datang kembali, '.html_escape($auth_user_name).'. ' : '' ?>Kaos, kemeja, hoodie, dan celana dengan potongan rapi dan bahan nyaman. Pilih ukuran, pesan online, ambil atau dikirim.</p>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('produk') ?>" class="btn btn-brand btn-lg px-4">Lihat Koleksi &rarr;</a>
        <?php if (empty($auth_user_id) && empty($auth_is_admin)): ?>
          <a href="<?= site_url('daftar') ?>" class="btn btn-outline-brand btn-lg">Gabung Member</a>
        <?php else: ?>
          <a href="<?= site_url('cek-pesanan') ?>" class="btn btn-outline-brand btn-lg">Lacak Pesanan</a>
        <?php endif; ?>
      </div>
      <div class="fb-tags"><span>Stok Real-Time</span><span>Bayar Kasir / Tunai</span><span>Poin Member</span></div>
    </div>
    <div class="fb-hero-side">
      <div class="fb-kpi"><small>Produk Aktif</small><b><?= (int) $n_prod ?></b><em>di <?= (int) $n_cat ?> kategori</em></div>
      <div class="fb-kpi"><small>Diskon Pesanan Pertama</small><b class="y"><?= $pct > 0 ? $pct.'%' : '-' ?></b><em>khusus member baru</em></div>
      <div class="fb-kpi wide"><small>Jam Buka</small><b class="sm"><?= html_escape(site('hours')) ?></b><em><?= html_escape(site('address')) ?></em></div>
    </div>
  </section>

  <div class="fb-chips mt-4">
    <a href="<?= site_url('produk') ?>" class="on">Semua</a>
    <?php foreach ($categories as $c): ?>
      <a href="<?= site_url('produk?kategori='.$c->id) ?>"><?= html_escape($c->name) ?> <em><?= (int) $c->total_produk ?></em></a>
    <?php endforeach; ?>
  </div>

  <?php if (!empty($feature)): ?>
  <section class="promo my-4">
    <div class="row align-items-center g-3">
      <div class="col-md-8">
        <div class="small fw-bold text-uppercase" style="letter-spacing:2px">Produk Pilihan</div>
        <h3 class="mb-1"><?= html_escape($feature->name) ?></h3>
        <p class="mb-3"><?= html_escape(character_limiter((string) $feature->description, 110, '…')) ?><?php if ($pct > 0): ?> <strong>Diskon <?= $pct ?>% untuk pesanan pertama member.</strong><?php endif; ?></p>
        <a href="<?= site_url('produk/detail/'.$feature->id) ?>" class="btn btn-dark px-4">Pilih Ukuran &amp; Beli</a>
      </div>
      <div class="col-md-4 text-center d-none d-md-block"><i class="bi bi-box-seam" style="font-size:5.5rem;opacity:.85"></i></div>
    </div>
  </section>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
    <h2 class="fb-h2 mb-0">Produk Terbaru</h2>
    <a href="<?= site_url('produk') ?>" class="btn btn-outline-brand btn-sm">Lihat Semua &rarr;</a>
  </div>
  <?php if (empty($latest)): ?>
    <div class="panel p-5 text-center text-muted">Belum ada produk. Silakan tambahkan lewat halaman admin.</div>
  <?php else: ?>
  <div class="row g-3">
    <?php foreach ($latest as $p): ?>
      <div class="col-6 col-md-4 col-xl-3"><?php $this->load->view('produk/_card', array('p' => $p)); ?></div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="row g-3 mt-3">
    <div class="col-md-4"><div class="panel p-4 h-100"><div class="fb-ico"><i class="bi bi-bag"></i></div><div class="fw-bold mt-3">Bahan Nyaman</div><div class="small text-muted">Katun tebal dan fleece lembut untuk dipakai seharian.</div></div></div>
    <div class="col-md-4"><div class="panel p-4 h-100"><div class="fb-ico"><i class="bi bi-gem"></i></div><div class="fw-bold mt-3">Rewards Member</div><div class="small text-muted">Kumpulkan poin dari setiap pesanan selesai.</div></div></div>
    <div class="col-md-4"><div class="panel p-4 h-100"><div class="fb-ico"><i class="bi bi-bicycle"></i></div><div class="fw-bold mt-3">Ambil atau Dikirim</div><div class="small text-muted">Buka <?= html_escape(site('hours')) ?>. Ongkir kirim flat <?= rupiah(site('delivery_fee')) ?>.</div></div></div>
  </div>
</div>

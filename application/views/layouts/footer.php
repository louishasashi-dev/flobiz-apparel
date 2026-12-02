<?php $seg = (string) $this->uri->segment(1); $hide_wa_float = $seg === 'checkout' && (string) $this->uri->segment(2) === 'sukses'; ?>
</main>
<footer class="fb-footer">
  <div class="container-xxl px-3 px-lg-4">
    <div class="row g-4 py-4">
      <div class="col-md-5">
        <div class="d-flex align-items-center gap-2 mb-2"><img src="<?= base_url('assets/img/logo/flobiz-logo-all.png') ?>" alt="" width="44" height="38" style="object-fit:contain"><strong class="text-white"><?= html_escape(site('name')) ?></strong></div>
        <p class="mb-0 small"><?= html_escape(site('tagline')) ?>. Fashion pria dengan potongan rapi dan bahan nyaman.</p>
      </div>
      <div class="col-6 col-md-3">
        <h6>Jelajahi</h6>
        <ul class="list-unstyled mb-0 small">
          <li><a href="<?= site_url('produk') ?>">Katalog</a></li>
          <li><a href="<?= site_url('rewards') ?>">Rewards</a></li>
          <li><a href="<?= site_url('cek-pesanan') ?>">Lacak Pesanan</a></li>
          <li><a href="<?= site_url('login') ?>">Masuk / Daftar</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6>Kontak</h6>
        <ul class="list-unstyled mb-0 small">
          <li><?= html_escape(site('address')) ?></li>
          <li><?= html_escape(site('phone')) ?> &bull; <?= html_escape(site('email')) ?></li>
          <li><?= html_escape(site('hours')) ?></li>
        </ul>
      </div>
    </div>
    <div class="border-top py-3 small text-center" style="border-color:#282b32 !important">&copy; <?= date('Y') ?> <?= html_escape(site('name')) ?></div>
  </div>
</footer>
</div><!-- /.fb-main -->
<?php if (!$hide_wa_float): ?>
<a class="wa-float" target="_blank" rel="noopener" href="https://wa.me/<?= html_escape(site('wa')) ?>" title="Chat WhatsApp"><i class="bi bi-whatsapp"></i></a>
<?php endif; ?>
<nav class="bottom-nav" aria-label="Navigasi bawah">
  <a href="<?= site_url() ?>" class="<?= $seg == '' ? 'active' : '' ?>"><i class="bi bi-house-door"></i>Home</a>
  <a href="<?= site_url('produk') ?>" class="<?= $seg == 'produk' ? 'active' : '' ?>"><i class="bi bi-grid"></i>Katalog</a>
  <a href="<?= site_url('keranjang') ?>" class="<?= in_array($seg, array('keranjang', 'checkout'), TRUE) ? 'active' : '' ?>"><i class="bi bi-bag"></i>Keranjang<?php if ($cart_count > 0): ?><span class="badge rounded-pill bg-danger"><?= (int) $cart_count ?></span><?php endif; ?></a>
  <a href="<?= site_url('rewards') ?>" class="<?= $seg == 'rewards' ? 'active' : '' ?>"><i class="bi bi-gem"></i>Rewards</a>
  <a href="<?= site_url(!empty($auth_user_id) ? 'akun' : (!empty($auth_is_admin) ? 'admin' : 'login')) ?>" class="<?= in_array($seg, array('akun', 'login', 'daftar'), TRUE) ? 'active' : '' ?>"><i class="bi bi-person"></i>Profil</a>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('keydown', function (e) {
  if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test((document.activeElement || {}).tagName || '')) {
    var s = document.querySelector('.fb-search input'); if (s) { e.preventDefault(); s.focus(); }
  }
});
</script>
</body>
</html>

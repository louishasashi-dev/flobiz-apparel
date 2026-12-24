<div class="container">
  <h3 class="section-title mb-4">Keranjang Belanja</h3>
  <?php
  $selected_keys = isset($selected_keys) && is_array($selected_keys)
    ? $selected_keys
    : array_keys($cart['items']);
  $selected_lookup = array_fill_keys($selected_keys, TRUE);
  $selected_qty = 0;
  $selected_subtotal = 0;

  foreach ($cart['items'] as $it) {
    if (isset($selected_lookup[$it->key])) {
      $selected_qty += (int) $it->qty;
      $selected_subtotal += (int) $it->subtotal;
    }
  }
  ?>
  <?php if (empty($cart['items'])): ?>
    <div class="panel p-5 text-center">
      <i class="bi bi-bag-x fs-1 text-muted"></i>
      <p class="mt-2">Keranjang Anda masih kosong.</p>
      <a href="<?= site_url('produk') ?>" class="btn btn-brand">Lihat Katalog</a>
    </div>
  <?php else: ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <?= form_open('keranjang/ubah', array('id' => 'cart-form')) ?>
      <div class="panel table-responsive">
        <table class="table align-middle mb-0" style="min-width:680px;">
          <thead class="table-light"><tr><th style="width:50px"><input type="checkbox" class="form-check-input" id="select-all" aria-label="Pilih semua"></th><th>Produk</th><th class="text-center">Ukuran</th><th class="text-end">Harga</th><th style="width:140px">Jumlah</th><th class="text-end">Subtotal</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($cart['items'] as $it): $p = $it->product; $img = product_image($p->image); ?>
            <tr>
              <td>
                <input
                  type="checkbox"
                  class="form-check-input cart-select"
                  name="selected[]"
                  value="<?= html_escape($it->key) ?>"
                  data-qty="<?= (int) $it->qty ?>"
                  data-subtotal="<?= (int) $it->subtotal ?>"
                  aria-label="Pilih <?= html_escape($p->name) ?>"
                  <?= isset($selected_lookup[$it->key]) ? 'checked' : '' ?>
                >
              </td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <?php if ($img): ?><img class="thumb-sm" src="<?= $img ?>" alt=""><?php else: ?><div class="thumb-sm d-flex align-items-center justify-content-center text-brand"><i class="bi bi-bag"></i></div><?php endif; ?>
                  <a class="text-decoration-none fw-semibold" href="<?= site_url('produk/detail/'.$p->id) ?>"><?= html_escape($p->name) ?></a>
                </div>
              </td>
              <td class="text-center"><span class="badge bg-secondary"><?= html_escape($it->size) ?></span></td>
              <td class="text-end"><?= rupiah($p->price) ?></td>
              <td><input type="number" class="form-control form-control-sm" name="qty[<?= html_escape($it->key) ?>]" value="<?= (int) $it->qty ?>" min="0" max="<?= (int) $it->size_stock ?>"></td>
              <td class="text-end fw-semibold"><?= rupiah($it->subtotal) ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-danger" type="submit" formaction="<?= site_url('keranjang/hapus/'.rawurlencode($it->key)) ?>" title="Hapus"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="d-flex flex-wrap gap-2 mt-3">
        <a href="<?= site_url('produk') ?>" class="btn btn-outline-light"><i class="bi bi-arrow-left"></i> Tambah Produk</a>
        <button class="btn btn-outline-brand"><i class="bi bi-arrow-repeat"></i> Perbarui Jumlah</button>
        <button class="btn btn-outline-danger ms-auto" type="submit" formaction="<?= site_url('keranjang/kosongkan') ?>" onclick="return confirm('Kosongkan pesanan?')">Kosongkan</button>
      </div>
      <?= form_close() ?>
    </div>
    <div class="col-lg-4">
      <div class="panel p-4">
        <h5 class="brand-font">Ringkasan Pesanan</h5>
        <div class="d-flex justify-content-between mt-3"><span>Jumlah item</span><span id="selected-count"><?= (int) $selected_qty ?> item</span></div>
        <div class="d-flex justify-content-between"><span>Subtotal</span><span id="selected-subtotal"><?= rupiah($selected_subtotal) ?></span></div>
        <div class="d-flex justify-content-between"><span>Biaya layanan</span><span><?= rupiah(site('base_fee')) ?></span></div>
        <div class="d-flex justify-content-between text-success <?= empty($discount) ? 'd-none' : '' ?>" id="row-discount">
          <span>Diskon pesanan pertama</span>
          <span id="selected-discount">- <?= rupiah((int) $discount) ?></span>
        </div>
        <hr>
        <div class="d-flex justify-content-between mb-3"><span class="fw-bold">Estimasi Total</span><span class="price fs-4" id="selected-total"><?= rupiah($selected_subtotal + site('base_fee') - (int) $discount) ?></span></div>
        <?php if (empty($auth_user_id) && (int) site('first_discount') > 0): ?>
          <div class="alert alert-warning py-2 small"><i class="bi bi-gem"></i> <a href="<?= site_url('daftar') ?>">Daftar</a> atau <a href="<?= site_url('login') ?>">masuk</a> untuk diskon <?= (int) site('first_discount') ?>% pesanan pertama dan poin rewards.</div>
        <?php endif; ?>
        <div class="small text-muted mb-3">Ongkir (jika diantar) dihitung saat checkout.</div>
        <button
          type="submit"
          form="cart-form"
          formaction="<?= site_url('keranjang/pilih') ?>"
          class="btn btn-brand w-100 btn-lg"
          id="checkout-selected"
          <?= empty($selected_keys) ? 'disabled' : '' ?>
        >Lanjut ke Checkout <i class="bi bi-arrow-right"></i></button>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
(function () {
  'use strict';

  var checks = Array.prototype.slice.call(
    document.querySelectorAll('.cart-select')
  );
  var all = document.getElementById('select-all');
  var count = document.getElementById('selected-count');
  var subtotal = document.getElementById('selected-subtotal');
  var discountRow = document.getElementById('row-discount');
  var discount = document.getElementById('selected-discount');
  var total = document.getElementById('selected-total');
  var button = document.getElementById('checkout-selected');

  var fee = <?= (int) site('base_fee') ?>;
  var discountPct = <?= (int) site('first_discount') ?>;
  var discountMax = <?= (int) site('first_discount_max') ?>;
  var discountActive = <?= !empty($discount) ? 'true' : 'false' ?>;

  function rp(n) {
    return 'Rp ' + (Number(n) || 0).toLocaleString('id-ID');
  }

  function refresh() {
    var qty = 0;
    var sub = 0;
    var picked = 0;

    checks.forEach(function (box) {
      if (!box.checked) {
        return;
      }

      picked++;
      qty += Number(box.dataset.qty) || 0;
      sub += Number(box.dataset.subtotal) || 0;
    });

    var potongan = 0;

    if (discountActive && discountPct > 0 && sub > 0) {
      potongan = Math.floor(sub * discountPct / 100);

      if (discountMax > 0) {
        potongan = Math.min(potongan, discountMax);
      }
    }

    if (count) {
      count.textContent = qty + ' item';
    }
    if (subtotal) {
      subtotal.textContent = rp(sub);
    }
    if (discount) {
      discount.textContent = '- ' + rp(potongan);
    }
    if (discountRow) {
      discountRow.classList.toggle('d-none', potongan <= 0);
    }
    if (total) {
      total.textContent = rp(sub + fee - potongan);
    }
    if (button) {
      button.disabled = picked === 0;
    }
    if (all) {
      all.checked = checks.length > 0 && picked === checks.length;
      all.indeterminate = picked > 0 && picked < checks.length;
    }
  }

  checks.forEach(function (box) {
    box.addEventListener('change', refresh);
  });

  if (all) {
    all.addEventListener('change', function () {
      checks.forEach(function (box) {
        box.checked = all.checked;
      });
      refresh();
    });
  }

  refresh();
})();
</script>

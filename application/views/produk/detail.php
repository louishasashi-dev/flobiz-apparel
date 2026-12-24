<?php $img = product_image($product->image); $icon = !empty($product->category_icon) ? $product->category_icon : 'bi-bag'; ?>
<div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= site_url() ?>">Beranda</a></li>
    <li class="breadcrumb-item"><a href="<?= site_url('produk') ?>">Katalog</a></li>
    <?php if ($product->category_id): ?><li class="breadcrumb-item"><a href="<?= site_url('produk?kategori='.$product->category_id) ?>"><?= html_escape($product->category_name) ?></a></li><?php endif; ?>
    <li class="breadcrumb-item active"><?= html_escape($product->name) ?></li>
  </ol></nav>

  <div class="row g-4">
    <div class="col-md-5">
      <div class="detail-img"><?php if ($img): ?><img src="<?= $img ?>" alt="<?= html_escape($product->name) ?>"><?php else: ?><i class="bi <?= html_escape($icon) ?> ph"></i><?php endif; ?></div>
    </div>
    <div class="col-md-7">
      <div class="panel p-4">
        <div class="text-muted small"><?= html_escape($product->category_name ? $product->category_name : 'Umum') ?></div>
        <h2 class="gold-grad"><?= html_escape($product->name) ?></h2>
        <?php if (!empty($product->bahan_baku_name)): ?><div class="mb-2"><span class="badge text-bg-light border text-secondary fw-normal">Bahan: <?= html_escape($product->bahan_baku_name) ?></span></div><?php endif; ?>
        <div class="price display-6 my-3"><?= rupiah($product->price) ?> <span class="fs-5 text-muted">/ <?= html_escape($product->unit) ?></span></div>
        <p class="mb-3">
          <?php if ($product->stock > 0): ?>
            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Tersedia</span> <span class="text-muted small ms-1">Total stok: <?= (int) $product->stock ?></span>
          <?php else: ?>
            <span class="badge bg-dark">Stok Habis</span>
          <?php endif; ?>
        </p>
        <?php if ($product->stock > 0): ?>
          <?= form_open('keranjang/tambah/'.$product->id, array('id' => 'add-form')) ?>
            <div class="mb-3">
              <div class="fw-semibold mb-2">Pilih Ukuran <span id="size-info" class="small text-muted fw-normal ms-1">&nbsp;</span></div>
              <div class="d-flex flex-wrap gap-2">
                <?php foreach (size_list() as $sz): $st = isset($sizes[$sz]) ? (int) $sizes[$sz] : 0; ?>
                  <input type="radio" class="btn-check size-radio" name="size" id="size-<?= $sz ?>" value="<?= $sz ?>" data-stock="<?= $st ?>" autocomplete="off" <?= $st < 1 ? 'disabled' : '' ?>>
                  <label class="btn btn-outline-brand size-btn <?= $st < 1 ? 'sold' : '' ?>" for="size-<?= $sz ?>" title="<?= $st < 1 ? 'Habis' : 'Stok: '.$st ?>"><?= $sz ?></label>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="d-flex gap-2 align-items-center">
              <label for="qty" class="visually-hidden">Jumlah</label>
              <input type="number" name="qty" id="qty" class="form-control qty-input" value="1" min="1" max="1">
              <button class="btn btn-brand btn-lg" style="min-width:44px;min-height:44px" aria-label="Tambah ke keranjang" title="Tambah ke keranjang"><i class="bi bi-cart-plus"></i></button>
            </div>
          <?= form_close() ?>
          <script>
          (function () {
            var form = document.getElementById('add-form');
            var info = document.getElementById('size-info');
            var qty = document.getElementById('qty');
            var radios = form.querySelectorAll('.size-radio');
            Array.prototype.forEach.call(radios, function (r) {
              r.addEventListener('change', function () {
                var st = parseInt(r.getAttribute('data-stock'), 10) || 1;
                info.textContent = 'Ukuran ' + r.value + ' - stok ' + st;
                qty.max = st;
                if (parseInt(qty.value, 10) > st) { qty.value = st; }
              });
            });
            form.addEventListener('submit', function (e) {
              if (!form.querySelector('.size-radio:checked')) {
                e.preventDefault();
                info.textContent = 'Pilih ukuran dulu';
                info.className = 'small text-danger fw-normal ms-1';
              }
            });
          })();
          </script>
        <?php endif; ?>
        <a target="_blank" rel="noopener" class="btn btn-outline-success mt-3" href="https://wa.me/<?= html_escape(site('wa')) ?>?text=<?= rawurlencode('Halo Flobiz Apparel, saya ingin tanya produk: '.$product->name) ?>"><i class="bi bi-whatsapp"></i> Tanya via WhatsApp</a>
        <hr>
        <h6 class="fw-bold">Deskripsi</h6>
        <p class="mb-0"><?= nl2br(html_escape($product->description ? $product->description : 'Belum ada deskripsi.')) ?></p>
      </div>
    </div>
  </div>

  <?php if (!empty($related)): ?>
    <h4 class="section-title mt-5 mb-3">Produk Lainnya</h4>
    <div class="row g-3">
      <?php foreach ($related as $p): ?>
        <div class="col-6 col-md-3"><?php $this->load->view('produk/_card', array('p' => $p)); ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

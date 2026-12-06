<?php $img = product_image($p->image); $icon = !empty($p->category_icon) ? $p->category_icon : 'bi-bag'; ?>
<div class="pcard">
  <a href="<?= site_url('produk/detail/'.$p->id) ?>" class="pcard-img">
    <?php if ($img): ?><img src="<?= $img ?>" alt="<?= html_escape($p->name) ?>" loading="lazy"><?php else: ?><i class="bi <?= html_escape($icon) ?> ph"></i><?php endif; ?>
    <?php if ($p->stock < 1): ?><span class="pcard-stock out">Habis</span>
    <?php elseif ($p->stock <= 5): ?><span class="pcard-stock low">Sisa <?= (int) $p->stock ?></span>
    <?php else: ?><span class="pcard-stock">Stok: <?= (int) $p->stock ?></span><?php endif; ?>
  </a>
  <div class="pcard-body">
    <div class="pcard-cat"><?= html_escape($p->category_name ? $p->category_name : 'Umum') ?></div>
    <a class="pcard-name" href="<?= site_url('produk/detail/'.$p->id) ?>"><?= html_escape($p->name) ?></a>
    <?php if (!empty($p->bahan_baku_name)): ?><div class="mb-1"><span class="badge text-bg-light border text-secondary fw-normal" style="font-size:.68rem;"><?= html_escape($p->bahan_baku_name) ?></span></div><?php endif; ?>
    <div class="pcard-price"><?= rupiah($p->price) ?> <small>/ <?= html_escape($p->unit) ?></small></div>
    <?php if ($p->stock > 0): ?>
      <a href="<?= site_url('produk/detail/'.$p->id) ?>" class="pcard-btn">+ Pilih Ukuran</a>
    <?php else: ?>
      <span class="pcard-btn disabled">Stok Habis</span>
    <?php endif; ?>
  </div>
</div>

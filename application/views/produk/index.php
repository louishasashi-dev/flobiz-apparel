<div class="container-xxl px-3 px-lg-4 pb-4">
  <div class="fb-head">
    <div><span class="fb-eyebrow">Katalog Utama</span><span class="fb-sub">Pilih ukuran, bayar di kasir</span></div>
    <h1>Katalog Pakaian Pria</h1>
    <p>Temukan kemeja, kaos, celana, dan jaket dengan stok per ukuran yang selalu diperbarui.</p>
  </div>
  <form method="get" action="<?= site_url('produk') ?>" class="fb-toolbar">
    <input type="search" name="q" class="form-control" placeholder="Cari nama produk..." value="<?= html_escape($filters['q']) ?>">
    <select name="urut" class="form-select">
      <?php foreach (array('terbaru' => 'Terbaru', 'termurah' => 'Harga Terendah', 'termahal' => 'Harga Tertinggi', 'nama' => 'Nama A-Z') as $k => $v): ?>
        <option value="<?= $k ?>" <?= $sort == $k ? 'selected' : '' ?>><?= $v ?></option>
      <?php endforeach; ?>
    </select>
    <?php if ($filters['category_id']): ?><input type="hidden" name="kategori" value="<?= (int) $filters['category_id'] ?>"><?php endif; ?>
    <button class="btn btn-brand">Terapkan</button>
  </form>
  <div class="fb-chips">
    <a href="<?= site_url('produk') ?>" class="<?= empty($filters['category_id']) ? 'on' : '' ?>">Semua</a>
    <?php foreach ($categories as $c): ?>
      <a href="<?= site_url('produk?kategori='.$c->id) ?>" class="<?= $filters['category_id'] == $c->id ? 'on' : '' ?>"><?= html_escape($c->name) ?> <em><?= (int) $c->total_produk ?></em></a>
    <?php endforeach; ?>
  </div>
  <p class="text-muted small mb-3"><?= (int) $total ?> produk ditemukan</p>
  <?php if (empty($products)): ?>
    <div class="panel p-5 text-center text-muted"><i class="bi bi-search fs-1"></i><p class="mt-2 mb-0">Produk tidak ditemukan.</p></div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($products as $p): ?>
        <div class="col-6 col-md-4 col-xl-3"><?php $this->load->view('produk/_card', array('p' => $p)); ?></div>
      <?php endforeach; ?>
    </div>
    <div class="mt-4"><?= $pagination ?></div>
  <?php endif; ?>
</div>

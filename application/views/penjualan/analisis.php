<?php
$active = 'penjualan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_penjualan', array('tab_active' => 'analisis'));
$label_jenis = array(
	'instore' => 'Instore (datang ke toko)',
	'pickup' => 'Pickup (ambil sendiri)',
	'delivery' => 'Delivery (dikirim)',
	'dine_in' => 'Dine in (lama)',
	'takeaway' => 'Takeaway (lama)',
);
?>
<link rel="stylesheet" href="<?= base_url('assets/css/cetak.css') ?>">

<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Analisis Penjualan</h1>
    <p class="mt-1 text-xs text-slate-500">Periode <?= html_escape($dari) ?> s/d <?= html_escape($sampai) ?>. Hanya pesanan yang tidak dibatalkan.</p>
  </div>
  <div class="flex flex-wrap items-end gap-2 no-print">
    <form method="get" action="<?= site_url('penjualan/analisis') ?>" class="flex flex-wrap items-end gap-2">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Dari</label>
        <input type="date" name="dari" value="<?= html_escape($dari) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Sampai</label>
        <input type="date" name="sampai" value="<?= html_escape($sampai) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <button class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Filter</button>
    </form>
    <a href="<?= site_url('penjualan/export_csv') ?>?mode=analisis&amp;dari=<?= rawurlencode($dari) ?>&amp;sampai=<?= rawurlencode($sampai) ?>" class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Export CSV</a>
    <button type="button" onclick="window.print()" class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Cetak</button>
  </div>
</div>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
  <section class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <h2 class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis Pesanan</h2>
    <table class="mt-3 w-full text-left text-xs">
      <thead class="text-[10px] uppercase tracking-wider text-slate-500"><tr><th class="py-1">Jenis</th><th class="py-1 text-right">Pesanan</th><th class="py-1 text-right">Omzet</th></tr></thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($jenis)): ?>
          <tr><td colspan="3" class="py-3 text-slate-500">Belum ada data.</td></tr>
        <?php else: foreach ($jenis as $j): ?>
          <tr>
            <td class="py-2 text-slate-200"><?= html_escape(isset($label_jenis[$j->order_type]) ? $label_jenis[$j->order_type] : $j->order_type) ?></td>
            <td class="py-2 text-right text-slate-300"><?= (int) $j->jumlah ?></td>
            <td class="py-2 text-right font-bold text-slate-100"><?= rupiah((int) $j->omzet) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <h2 class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Metode Bayar</h2>
    <table class="mt-3 w-full text-left text-xs">
      <thead class="text-[10px] uppercase tracking-wider text-slate-500"><tr><th class="py-1">Metode</th><th class="py-1 text-right">Pesanan</th><th class="py-1 text-right">Omzet</th></tr></thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($bayar)): ?>
          <tr><td colspan="3" class="py-3 text-slate-500">Belum ada data.</td></tr>
        <?php else: foreach ($bayar as $b): ?>
          <tr>
            <td class="py-2 text-slate-200"><?= html_escape($b->nama) ?></td>
            <td class="py-2 text-right text-slate-300"><?= (int) $b->jumlah ?></td>
            <td class="py-2 text-right font-bold text-slate-100"><?= rupiah((int) $b->omzet) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <h2 class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Wilayah Pengiriman</h2>
    <table class="mt-3 w-full text-left text-xs">
      <thead class="text-[10px] uppercase tracking-wider text-slate-500"><tr><th class="py-1">Kota</th><th class="py-1 text-right">Pesanan</th><th class="py-1 text-right">Omzet</th></tr></thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($wilayah)): ?>
          <tr><td colspan="3" class="py-3 text-slate-500">Belum ada data.</td></tr>
        <?php else: foreach ($wilayah as $w): ?>
          <tr>
            <td class="py-2 text-slate-200"><?= html_escape($w->nama) ?></td>
            <td class="py-2 text-right text-slate-300"><?= (int) $w->jumlah ?></td>
            <td class="py-2 text-right font-bold text-slate-100"><?= rupiah((int) $w->omzet) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </section>
</div>

<div class="mb-5 grid grid-cols-1 gap-4 xl:grid-cols-2">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Produk Terlaris</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">10 teratas berdasarkan omzet.</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr><th class="px-4 py-2">Produk</th><th class="px-4 py-2 text-right">Qty</th><th class="px-4 py-2 text-right">Omzet</th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($produk)): ?>
            <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Belum ada data.</td></tr>
          <?php else: foreach ($produk as $p): ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-2 font-bold text-slate-100"><?= html_escape($p->product_name) ?></td>
              <td class="px-4 py-2 text-right text-slate-300"><?= (int) $p->qty ?></td>
              <td class="px-4 py-2 text-right text-slate-200"><?= rupiah((int) $p->omzet) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Kategori</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Kontribusi qty dan omzet per kategori.</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr><th class="px-4 py-2">Kategori</th><th class="px-4 py-2 text-right">Qty</th><th class="px-4 py-2 text-right">Omzet</th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($kategori)): ?>
            <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Belum ada data.</td></tr>
          <?php else: foreach ($kategori as $c): ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-2 font-bold text-slate-100"><?= html_escape($c->nama) ?></td>
              <td class="px-4 py-2 text-right text-slate-300"><?= (int) $c->qty ?></td>
              <td class="px-4 py-2 text-right text-slate-200"><?= rupiah((int) $c->omzet) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<section class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
  <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Tren Harian</h2>
  <p class="mt-0.5 text-[11px] text-slate-500">Tinggi batang relatif terhadap omzet tertinggi pada periode ini.</p>
  <?php if (empty($tren)): ?>
    <p class="mt-4 text-xs text-slate-500">Belum ada data.</p>
  <?php else: ?>
    <div class="mt-4 flex h-40 items-end gap-1 overflow-x-auto border-b border-[#282b32] pb-1">
      <?php foreach ($tren as $t): ?>
        <?php $tinggi = $max_tren > 0 ? max(3, round((int) $t->omzet * 100 / $max_tren)) : 3; ?>
        <div class="flex min-w-[14px] flex-1 flex-col items-center justify-end gap-1" title="<?= html_escape($t->tanggal) ?>: <?= rupiah((int) $t->omzet) ?> (<?= (int) $t->jumlah ?> pesanan)">
          <div class="w-full bg-[#e5252a]/70" style="height: <?= $tinggi ?>%"></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="mt-2 flex justify-between text-[10px] text-slate-500">
      <span><?= html_escape($tren[0]->tanggal) ?></span>
      <span><?= html_escape($tren[count($tren) - 1]->tanggal) ?></span>
    </div>
  <?php endif; ?>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

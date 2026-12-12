<?php
$active = 'pemasaran';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_pemasaran', array('tab_active' => 'analisis'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Analisis Pemasaran</h1>
    <p class="mt-1 text-xs text-slate-500">Baca-saja dari data pesanan. Tidak menampilkan data biaya internal.</p>
  </div>
  <form method="get" action="<?= site_url('pemasaran/analisis') ?>" class="flex flex-wrap items-end gap-2 no-print">
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Dari</label>
      <input type="date" name="dari" value="<?= html_escape($dari) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Sampai</label>
      <input type="date" name="sampai" value="<?= html_escape($sampai) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <button class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Terapkan</button>
  </form>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Omzet (tanpa batal)</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah((int) $omzet) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= html_escape($dari) ?> s/d <?= html_escape($sampai) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Jumlah Pesanan</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= (int) $jumlah ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Rata-rata Nilai Pesanan</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah((int) $rata) ?></div>
  </div>
</div>

<div class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Tren Harian</h2>
  </div>
  <div class="p-5">
    <?php if (empty($tren)): ?>
      <p class="text-xs text-slate-500">Tidak ada pesanan pada periode ini.</p>
    <?php else: ?>
      <div class="flex h-32 items-end gap-1">
        <?php foreach ($tren as $t): $h = (int) $max_tren > 0 ? max(2, (int) round((int) $t->omzet * 100 / (int) $max_tren)) : 2; ?>
          <div class="flex-1" title="<?= html_escape($t->tanggal) ?>: <?= rupiah((int) $t->omzet) ?> (<?= (int) $t->jumlah ?> pesanan)">
            <div class="w-full bg-[#e5252a]/70" style="height: <?= $h ?>%"></div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="mt-2 flex justify-between text-[10px] text-slate-500"><span><?= html_escape(reset($tren)->tanggal) ?></span><span><?= html_escape(end($tren)->tanggal) ?></span></div>
    <?php endif; ?>
  </div>
</div>

<div class="mb-5 grid grid-cols-1 gap-4 xl:grid-cols-2">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Produk Teratas</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Berdasarkan omzet item, 10 teratas.</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500"><tr><th class="px-4 py-2.5">Produk</th><th class="px-4 py-2.5 text-right">Qty</th><th class="px-4 py-2.5 text-right">Omzet</th></tr></thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($produk)): ?><tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr><?php endif; ?>
          <?php foreach ($produk as $p): ?>
            <tr><td class="px-4 py-2.5 font-bold text-slate-100"><?= html_escape($p->product_name) ?></td><td class="px-4 py-2.5 text-right text-slate-300"><?= (int) $p->qty ?></td><td class="px-4 py-2.5 text-right text-slate-100"><?= rupiah((int) $p->omzet) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Perkiraan Kanal Penjualan</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Data pesanan tidak punya kolom kanal. Angka ini perkiraan dari jenis pesanan.</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500"><tr><th class="px-4 py-2.5">Kanal</th><th class="px-4 py-2.5 text-right">Pesanan</th><th class="px-4 py-2.5 text-right">Omzet</th></tr></thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($kanal)): ?><tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr><?php endif; ?>
          <?php foreach ($kanal as $k): ?>
            <tr><td class="px-4 py-2.5 text-slate-300"><?= html_escape($k->nama) ?></td><td class="px-4 py-2.5 text-right text-slate-300"><?= (int) $k->jumlah ?></td><td class="px-4 py-2.5 text-right text-slate-100"><?= rupiah((int) $k->omzet) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Jenis Pesanan</h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500"><tr><th class="px-4 py-2.5">Jenis</th><th class="px-4 py-2.5 text-right">Pesanan</th><th class="px-4 py-2.5 text-right">Omzet</th></tr></thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($jenis)): ?><tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr><?php endif; ?>
          <?php foreach ($jenis as $j): ?>
            <tr><td class="px-4 py-2.5 text-slate-300"><?= html_escape(order_type_label($j->order_type)) ?></td><td class="px-4 py-2.5 text-right text-slate-300"><?= (int) $j->jumlah ?></td><td class="px-4 py-2.5 text-right text-slate-100"><?= rupiah((int) $j->omzet) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Wilayah Pengiriman</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Dari kolom kota pada alamat pesanan.</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500"><tr><th class="px-4 py-2.5">Kota</th><th class="px-4 py-2.5 text-right">Pesanan</th><th class="px-4 py-2.5 text-right">Omzet</th></tr></thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($wilayah)): ?><tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr><?php endif; ?>
          <?php foreach ($wilayah as $w): ?>
            <tr><td class="px-4 py-2.5 text-slate-300"><?= html_escape($w->nama) ?></td><td class="px-4 py-2.5 text-right text-slate-300"><?= (int) $w->jumlah ?></td><td class="px-4 py-2.5 text-right text-slate-100"><?= rupiah((int) $w->omzet) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Efektivitas Kampanye</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Omzet tambahan per Rp 1 biaya kampanye bersifat indikatif, tanpa atribusi per pesanan.</p>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Kampanye</th><th class="px-4 py-3">Periode</th><th class="px-4 py-3 text-right">Omzet Periode</th><th class="px-4 py-3 text-right">Omzet Sebelumnya</th><th class="px-4 py-3 text-right">Perubahan</th><th class="px-4 py-3 text-right">Biaya</th><th class="px-4 py-3 text-right">Omzet Tambahan / Rp 1 Biaya</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($efektivitas)): ?>
          <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada kampanye berjalan atau selesai.</td></tr>
        <?php else: foreach ($efektivitas as $ef): ?>
          <tr class="align-top">
            <td class="px-4 py-3"><div class="font-bold text-slate-100"><?= html_escape($ef['nama']) ?></div><div class="font-mono text-[10px] text-[#ffb300]"><?= html_escape($ef['kode']) ?></div></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape($ef['mulai']) ?><div class="text-[10px] text-slate-500">s/d <?= html_escape($ef['selesai']) ?></div></td>
            <td class="px-4 py-3 text-right text-slate-100"><?= rupiah((int) $ef['omzet']) ?></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= rupiah((int) $ef['prev']) ?></td>
            <td class="px-4 py-3 text-right font-bold <?= $ef['pertumbuhan'] === NULL ? 'text-slate-500' : ((float) $ef['pertumbuhan'] >= 0 ? 'text-[#10b981]' : 'text-[#ff8a8e]') ?>"><?= $ef['pertumbuhan'] === NULL ? '-' : html_escape($ef['pertumbuhan']).'%' ?></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= rupiah((int) $ef['biaya']) ?></td>
            <td class="px-4 py-3 text-right text-[#ffb300]"><?= $ef['per_biaya'] === NULL ? '-' : html_escape($ef['per_biaya']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

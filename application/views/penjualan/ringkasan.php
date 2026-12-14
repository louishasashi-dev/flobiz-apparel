<?php
$active = 'penjualan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_penjualan', array('tab_active' => 'ringkasan'));
$growth_ok = ($growth !== NULL && $growth >= 0);
?>
<link rel="stylesheet" href="<?= base_url('assets/css/cetak.css') ?>">

<div class="mb-5">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Ringkasan Penjualan</h1>
    <p class="mt-1 text-xs text-slate-500">Periode <?= html_escape($dari) ?> s/d <?= html_escape($sampai) ?>. Hanya pesanan yang tidak dibatalkan.</p>
  </div>
</div>
<div class="mb-5 flex flex-wrap items-end gap-2 no-print">
  <form method="get" action="<?= site_url('penjualan') ?>" class="flex flex-wrap items-end gap-2">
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
  <div class="ml-auto flex flex-wrap items-end gap-2">
    <a href="<?= site_url('penjualan/export_csv') ?>?mode=ringkasan&amp;dari=<?= rawurlencode($dari) ?>&amp;sampai=<?= rawurlencode($sampai) ?>" class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Export CSV</a>
    <button type="button" onclick="window.print()" class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Cetak</button>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<?php $proses=(int)(isset($proses_orders)?$proses_orders:0); $proses_nilai=(int)(isset($proses_total)?$proses_total:0); $proses_oldest=isset($proses_oldest)?$proses_oldest:NULL; ?>
<div class="mb-3 rounded-none border border-amber-500/30 bg-amber-500/5 px-4 py-3 text-xs text-amber-200">Pesanan dalam proses (bukan omzet): <span class="font-bold"><?= number_format($proses,0,',','.') ?></span> pesanan, nilai <span class="font-bold"><?= rupiah($proses_nilai) ?></span><?php if ($proses > 0 && !empty($proses_oldest)): ?>, tertua <?= html_escape(date('d M Y H:i', strtotime($proses_oldest))) ?><?php endif; ?></div>
<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Omzet</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($omzet) ?></div>
    <div class="mt-1 text-[10px] <?= $growth === NULL ? 'text-slate-500' : ($growth_ok ? 'text-emerald-300' : 'text-[#ff8a8e]') ?>">
      <?php if ($growth === NULL): ?>
        Belum ada pembanding
      <?php else: ?>
        <?= $growth_ok ? '+' : '' ?><?= html_escape($growth) ?>% vs <?= rupiah($prev_omzet) ?>
      <?php endif; ?>
    </div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Jumlah Pesanan</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= number_format($jumlah, 0, ',', '.') ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Pembanding <?= $prev_dari ?> s/d <?= $prev_sampai ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Rata-rata Nilai Pesanan</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($rata) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Omzet / jumlah pesanan</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Item Terjual</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= number_format($item, 0, ',', '.') ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Total qty semua item</div>
  </div>
</div>

<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Pencapaian Target <?= html_escape($target['periode']) ?></h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Realisasi bulan penuh dihitung dari pesanan non-batal pada bulan tersebut.</p>
    </div>
    <div class="text-right">
      <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Target</div>
      <div class="text-sm font-black text-slate-100"><?= $target['target'] > 0 ? rupiah($target['target']) : 'Belum diatur' ?></div>
    </div>
  </div>
  <div class="mt-4 h-3 w-full overflow-hidden border border-[#282b32] bg-[#0c0e12]">
    <?php $lebar = $target['persen'] === NULL ? 0 : min(100, max(0, $target['persen'])); ?>
    <div class="h-full <?= $target['persen'] !== NULL && $target['persen'] >= 100 ? 'bg-[#10b981]' : 'bg-[#e5252a]' ?>" style="width: <?= html_escape($lebar) ?>%"></div>
  </div>
  <div class="mt-2 flex flex-wrap justify-between gap-2 text-[11px] text-slate-400">
    <span>Realisasi <?= rupiah($target['realisasi']) ?></span>
    <span>
      <?php if ($target['persen'] === NULL): ?>
        Target belum diatur. Form target hanya untuk admin dan manajer.
      <?php else: ?>
        <?= html_escape($target['persen']) ?>% &middot; sisa <?= rupiah($target['sisa']) ?>
      <?php endif; ?>
    </span>
  </div>
</section>

<section class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
  <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Catatan Angka</h2>
  <ul class="mt-2 space-y-1 text-[11px] text-slate-400">
    <li>Omzet = jumlah kolom total pesanan yang tidak dibatalkan pada rentang tanggal.</li>
    <li>Pembanding memakai rentang hari yang sama tepat sebelum periode ini.</li>
    <li>Panel ini hanya menampilkan data penjualan dan pelanggan.</li>
  </ul>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

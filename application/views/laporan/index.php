<?php
$active = 'laporan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$is_gudang = strtolower(trim((string) $this->session->userdata('staff_role'))) === 'gudang';
$json = function ($value) {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
};
$top_names = array();
$top_qty = array();
foreach ($top_products as $product) {
    $top_names[] = $product->sku;
    $top_qty[] = (int) $product->qty;
}
$trend_labels = isset($trend_labels) ? $trend_labels : array();
$trend_omzet = isset($trend_omzet) ? $trend_omzet : array();
$trend_orders = isset($trend_orders) ? $trend_orders : array();
$category_labels = isset($category_labels) ? $category_labels : array();
$category_values = isset($category_values) ? $category_values : array();
?>
<link rel="stylesheet" href="<?= base_url('assets/css/cetak.css') ?>">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<div class="mb-5 flex flex-wrap items-end justify-between gap-4 no-print">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Laporan & Analitik</h1>
    <p class="mt-1 text-xs text-slate-500">Ringkasan penjualan <?= html_escape($dari) ?> s/d <?= html_escape($sampai) ?> &middot; performa kasir dan perimeter toko.</p>
  </div>
  <div class="flex flex-wrap items-end gap-2 no-print">
    <form method="get" action="<?= site_url('laporan') ?>" class="flex flex-wrap items-end gap-2">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Dari</label>
        <input type="date" name="dari" value="<?= html_escape($dari) ?>" class="rounded-md border border-[#282b32] bg-[#1a1c20] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Sampai</label>
        <input type="date" name="sampai" value="<?= html_escape($sampai) ?>" class="rounded-md border border-[#282b32] bg-[#1a1c20] px-3 py-2 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <button type="submit" class="rounded-md bg-[#e5252a] px-4 py-2 text-sm font-black text-white transition hover:bg-[#d01e23]">Terapkan</button>
    </form>
    <a href="<?= site_url('laporan/export_csv') ?>?dari=<?= rawurlencode($dari) ?>&amp;sampai=<?= rawurlencode($sampai) ?>" class="rounded-md border border-[#282b32] bg-[#1a1c20] px-4 py-2 text-sm font-black text-slate-200 transition hover:bg-[#22252b]">Export CSV</a>
    <button type="button" onclick="window.print()" class="rounded-md border border-[#282b32] bg-[#1a1c20] px-4 py-2 text-sm font-black text-slate-200 transition hover:bg-[#22252b]">Cetak</button>
  </div>
</div>

<?php
$pagu_periode = isset($pagu_periode) ? $pagu_periode : date('Y-m');
$pagu_tersimpan = !empty($pagu_tersimpan);
$pagu_acuan = isset($pagu_acuan) ? $pagu_acuan : NULL;
$pagu_total = isset($pagu_total) ? $pagu_total : NULL;
$pencetak = trim((string) $this->session->userdata('staff_name'));
if ($pencetak === '') {
    $pencetak = 'Staf';
}
$this->load->view('partials/kop_laporan', array(
    'judul' => 'Laporan Keuangan',
    'meta'  => 'Periode '.$dari.' s/d '.$sampai.' · Dicetak '.date('d/m/Y H:i').' · Oleh '.$pencetak,
));
?>
<table class="ringkasan-cetak print-only">
  <tbody>
    <tr>
      <th>Omzet Kotor</th><td><?= rupiah($omzet_kotor) ?></td>
      <th>Total Transaksi</th><td><?= (int) $orders ?></td>
    </tr>
    <tr>
      <th>Diskon</th><td><?= rupiah($total_diskon) ?></td>
      <th>Refund</th><td><?= rupiah($total_refund) ?></td>
    </tr>
    <tr>
      <th>Pendapatan Bersih</th><td><?= rupiah($pendapatan) ?></td>
      <?php if (!empty($can_hpp) && !$is_gudang): ?>
        <th>COGS / HPP</th><td><?= rupiah($total_hpp) ?></td>
      <?php else: ?>
        <th></th><td></td>
      <?php endif; ?>
    </tr>
    <?php if (!empty($can_hpp) && !$is_gudang): ?>
    <tr>
      <th>HPP Kembali</th><td><?= rupiah($total_hpp_kembali) ?></td>
      <th>Laba Kotor</th><td><?= rupiah($laba_kotor) ?></td>
    </tr>
    <?php endif; ?>
    <?php if (!empty($can_margin) && !$is_gudang): ?>
    <tr>
      <th>Margin</th><td><?= number_format((float) $margin, 1, ',', '.') ?>%</td>
      <th></th><td></td>
    </tr>
    <?php if (!empty($show_biaya_operasional)): ?>
    <?php $ops = isset($biaya_ops) && is_array($biaya_ops) ? $biaya_ops : array(); ?>
    <tr>
      <th>Biaya Gaji</th><td><?= rupiah(isset($ops['gaji']) ? $ops['gaji'] : 0) ?></td>
      <th>Biaya Tetap</th><td><?= rupiah(isset($ops['tetap']) ? $ops['tetap'] : 0) ?></td>
    </tr>
    <tr>
      <th>Biaya Variabel</th><td><?= rupiah(isset($ops['variabel']) ? $ops['variabel'] : 0) ?></td>
      <th>Biaya Sales</th><td><?= rupiah(isset($ops['sales']) ? $ops['sales'] : 0) ?></td>
    </tr>
    <tr>
      <th>Biaya Marketing</th><td><?= rupiah(isset($ops['marketing']) ? $ops['marketing'] : 0) ?></td>
      <th>Biaya Insentif</th><td><?= rupiah(isset($ops['insentif']) ? $ops['insentif'] : 0) ?></td>
    </tr>
    <tr>
      <th>Total Biaya Operasional</th><td><?= rupiah(isset($total_biaya_operasional) ? $total_biaya_operasional : 0) ?></td>
      <th></th><td></td>
    </tr>
    <tr>
      <th>Laba Bersih</th><td><?= rupiah(isset($laba_bersih) ? $laba_bersih : 0) ?></td>
      <th>Margin Bersih</th><td><?= number_format((float) (isset($margin_bersih) ? $margin_bersih : 0), 1, ',', '.') ?>%</td>
    </tr>
    <tr>
      <th>Pengeluaran Stok (arus kas)</th><td><?= rupiah(isset($pengeluaran_stok) ? $pengeluaran_stok : 0) ?></td>
      <th></th><td></td>
    </tr>
    <?php endif; ?>
    <?php endif; ?>
  </tbody>
</table>

<div class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel no-print">
  <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#282b32] px-5 py-4">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Pagu Anggaran <?= html_escape($pagu_periode) ?></h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Ringkasan baca saja (bulan tanggal "Sampai"). Pagu bahan baku dan produksi menjadi batas transaksi.</p>
    </div>
    <a href="<?= site_url('keuangan/anggaran') ?>?periode=<?= rawurlencode($pagu_periode) ?>" class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-200 hover:bg-[#22252b]">Buka Keuangan &gt; Anggaran</a>
  </div>
  <div class="p-5">
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
      <div class="rounded-lg border border-[#282b32] bg-[#0c0e12] p-3">
        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Acuan</div>
        <div class="mt-2 text-lg font-black text-slate-100"><?= $pagu_acuan !== NULL ? rupiah($pagu_acuan) : '-' ?></div>
      </div>
      <div class="rounded-lg border border-[#282b32] bg-[#0c0e12] p-3">
        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Pagu Pos</div>
        <div class="mt-2 text-lg font-black text-slate-100"><?= $pagu_total !== NULL ? rupiah($pagu_total) : '-' ?></div>
      </div>
      <div class="rounded-lg border border-[#282b32] bg-[#0c0e12] p-3">
        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Status</div>
        <div class="mt-2 text-lg font-black <?= $pagu_tersimpan ? 'text-emerald-300' : 'text-amber-300' ?>"><?= $pagu_tersimpan ? 'Sudah disimpan' : 'Belum disimpan' ?></div>
      </div>
    </div>
    <?php if (!$pagu_tersimpan): ?>
      <div class="mt-3 rounded-lg border border-amber-500/40 bg-amber-500/10 px-3 py-2 text-[11px] text-amber-300">Belum disimpan, batas belum aktif.</div>
    <?php endif; ?>
  </div>
</div>

<?php $proses=(int)(isset($proses_orders)?$proses_orders:0); $proses_nilai=(int)(isset($proses_total)?$proses_total:0); ?>
<div class="mb-3 rounded-none border border-amber-500/30 bg-amber-500/5 px-4 py-3 text-xs text-amber-200 no-print">Pesanan dalam proses (bukan omzet): <span class="font-bold"><?= number_format($proses,0,',','.') ?></span> pesanan, nilai <span class="font-bold"><?= rupiah($proses_nilai) ?></span></div>
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 no-print">
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Omzet Kotor</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-[#ffb300]"><?= rupiah($omzet_kotor) ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Barang + ongkir, sebelum diskon &amp; refund</div>
  </div>
  <?php if (!empty($can_hpp)): ?>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="cursor-help text-[10px] font-black uppercase tracking-[0.22em] text-slate-500" title="HPP = cost produk &times; qty, dikurangi HPP barang yang direfund (snapshot order_items.cost)">COGS / HPP</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-[#ef4444]"><?= rupiah($total_hpp) ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Biaya pokok terjual (net retur)</div>
    <div class="mt-1 text-[11px] text-slate-500">HPP kembali <?= rupiah($total_hpp_kembali) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Laba Kotor</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-[#10b981]"><?= rupiah($laba_kotor) ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Pendapatan bersih = omzet kotor &minus; diskon &minus; refund</div>
    <div class="mt-1 text-[11px] text-slate-500">Diskon <?= rupiah($total_diskon) ?> &middot; Refund <?= rupiah($total_refund) ?> &middot; Pendapatan bersih <?= rupiah($pendapatan) ?></div>
    <div class="mt-1 text-[11px] text-slate-500">Margin <?= number_format((float) $margin, 1, ',', '.') ?>% dari pendapatan bersih</div>
  </div>
  <?php endif; ?>
  <?php if (!empty($can_margin) && !empty($show_biaya_operasional)): ?>
  <?php $ops = isset($biaya_ops) && is_array($biaya_ops) ? $biaya_ops : array(); ?>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Biaya Operasional</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-[#f97316]"><?= rupiah(isset($total_biaya_operasional) ? $total_biaya_operasional : 0) ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Gaji <?= rupiah(isset($ops['gaji']) ? $ops['gaji'] : 0) ?> &middot; Tetap <?= rupiah(isset($ops['tetap']) ? $ops['tetap'] : 0) ?> &middot; Variabel <?= rupiah(isset($ops['variabel']) ? $ops['variabel'] : 0) ?></div>
    <div class="mt-1 text-[11px] text-slate-500">Sales <?= rupiah(isset($ops['sales']) ? $ops['sales'] : 0) ?> &middot; Marketing <?= rupiah(isset($ops['marketing']) ? $ops['marketing'] : 0) ?> &middot; Insentif <?= rupiah(isset($ops['insentif']) ? $ops['insentif'] : 0) ?></div>
    <div class="mt-1 text-[11px] text-slate-500">Total <span class="font-bold text-slate-200"><?= rupiah(isset($total_biaya_operasional) ? $total_biaya_operasional : 0) ?></span></div>
    <div class="mt-1 text-[11px] text-slate-500">Laba bersih <span class="font-bold text-slate-200"><?= rupiah(isset($laba_bersih) ? $laba_bersih : 0) ?></span> &middot; Margin bersih <?= number_format((float) (isset($margin_bersih) ? $margin_bersih : 0), 1, ',', '.') ?>%</div>
    <div class="mt-2 text-[10px] text-slate-500">Dari tabel biaya pada rentang filter; pos bahan baku dan produksi tidak dihitung.</div>
    <div class="mt-1 text-[10px] text-slate-500">Pengeluaran stok (arus kas, tidak mengurangi laba): <span class="font-bold text-slate-300"><?= rupiah(isset($pengeluaran_stok) ? $pengeluaran_stok : 0) ?></span></div>
  </div>
  <?php endif; ?>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Total Transaksi</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-slate-100"><?= (int) $orders ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Struk berhasil</div>
  </div>
</div>

<div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.8fr)_minmax(300px,1fr)]">
  <section class="no-print rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Tren Penjualan Harian</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Pendapatan bersih per tanggal retur &middot; lonjakan transaksi merah</p>
      </div>
      <div class="flex items-center gap-3 text-[11px] text-slate-400">
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-[#ffb300]"></span>Pendapatan bersih</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-[#e5252a]"></span>Transaksi</span>
      </div>
    </div>
    <div class="h-[320px]"><canvas id="trendChart"></canvas></div>
  </section>

  <section class="no-print rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="mb-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Kategori Busana</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Kontribusi pendapatan per kategori (net refund)</p>
    </div>
    <div class="h-[260px]"><canvas id="categoryChart"></canvas></div>
  </section>
</div>

<div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(320px,0.7fr)]">
    <section class="overflow-hidden rounded-none border border-[#282b32] bg-[#1a1c20] shadow-panel <?= $is_gudang ? 'print-tanpa-hpp' : '' ?>">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Ranking 10 Fast-Moving</h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-[#111317] text-[10px] font-bold uppercase tracking-wider text-slate-500">
          <tr><th class="px-5 py-3">#</th><th class="px-5 py-3">SKU</th><th class="px-5 py-3">Produk</th><th class="px-5 py-3 text-right">Qty</th><th class="px-5 py-3 text-right">Penjualan</th><th class="px-5 py-3 text-right">Diskon</th><th class="px-5 py-3 text-right">Refund</th><?php if (!empty($can_hpp)): ?><th class="px-5 py-3 text-right kolom-hpp">Laba</th><?php endif; ?></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($top_products)): ?>
            <tr><td colspan="<?= !empty($can_hpp) ? 8 : 7 ?>" class="px-5 py-10 text-center text-slate-500">Belum ada transaksi pada rentang ini.</td></tr>
          <?php else: ?>
            <?php foreach ($top_products as $index => $product): ?>
              <?php $diskon = (int) $product->discount; $refund = (int) $product->refund; $laba = (int) $product->revenue - $diskon - $refund - ((int) $product->hpp - (int) $product->hpp_kembali); ?>
              <tr class="transition hover:bg-[#22252b]">
                <td class="px-5 py-3 text-xs font-black text-[#ffb300]"><?= (int) $index + 1 ?></td>
                <td class="px-5 py-3 font-mono text-xs text-[#ffb300]"><?= html_escape($product->sku) ?></td>
                <td class="px-5 py-3 text-slate-200"><?= html_escape($product->name) ?></td>
                <td class="px-5 py-3 text-right font-black"><?= (int) $product->qty ?></td>
                <td class="px-5 py-3 text-right"><?= rupiah($product->revenue) ?></td>
                <td class="px-5 py-3 text-right"><?= rupiah($diskon) ?></td>
                <td class="px-5 py-3 text-right"><?= rupiah($refund) ?></td>
                <?php if (!empty($can_hpp)): ?><td class="px-5 py-3 text-right font-bold text-[#10b981] kolom-hpp"><?= rupiah($laba) ?></td><?php endif; ?>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="border-t border-[#282b32] px-5 py-3 text-[11px] text-slate-500 kolom-hpp"><?php if (!empty($can_hpp)): ?>Ongkir tidak dialokasikan ke produk, sehingga total laba produk berbeda dari Laba Kotor sebesar ongkir. <?php endif; ?>HPP/laba produk dihitung dari snapshot biaya item transaksi (order_items.cost).</div>
  </section>

  <section class="no-print rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="mb-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Produk Terlaris</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Jumlah unit terjual</p>
    </div>
    <div class="h-[320px]"><canvas id="topChart"></canvas></div>
  </section>
</div>

<?php if (!empty($can_inventory) && !empty($inventory)): ?>
<table class="ringkasan-cetak print-only">
  <tbody>
    <tr>
      <?php if (!empty($can_hpp) && !$is_gudang): ?>
        <th>Total Nilai Stok (HPP)</th><td><?= rupiah($inventory['total_nilai_stok']) ?></td>
      <?php endif; ?>
      <th>Potensi Nilai Jual</th><td><?= rupiah($inventory['total_potensi_jual']) ?></td>
    </tr>
    <?php if (!empty($can_margin) && !$is_gudang): ?>
    <tr>
      <th>Potensi Laba</th><td><?= rupiah($inventory['potensi_laba']) ?></td>
      <th>Rata-rata Margin</th><td><?= number_format((float) $inventory['avg_margin_pct'], 1, ',', '.') ?>%</td>
    </tr>
    <?php endif; ?>
  </tbody>
</table>
<div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 no-print">
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Total Nilai Stok (HPP)</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-slate-100"><?= !empty($can_hpp) ? rupiah($inventory['total_nilai_stok']) : '-' ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Stok x HPP produk saat ini</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Potensi Nilai Jual</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-[#ffb300]"><?= rupiah($inventory['total_potensi_jual']) ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Stok x harga jual saat ini</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Potensi Laba</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-[#10b981]"><?= !empty($can_margin) ? rupiah($inventory['potensi_laba']) : '-' ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Potensi jual - nilai stok</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Rata-rata Margin</div>
    <div class="mt-2 text-2xl font-black tracking-tight text-slate-100"><?= !empty($can_margin) ? number_format((float) $inventory['avg_margin_pct'], 1, ',', '.').'%' : '-' ?></div>
    <div class="mt-2 text-[11px] text-slate-500">Berdasarkan HPP &amp; harga jual saat ini</div>
  </div>
</div>

<section class="mt-5 overflow-hidden rounded-none border border-[#282b32] bg-[#1a1c20] shadow-panel <?= $is_gudang ? 'print-tanpa-hpp' : '' ?>">
  <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Nilai Stok &amp; Margin Produk</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">20 produk teratas berdasarkan nilai stok. HPP/margin/nilai stok memakai HPP (cost) produk saat ini.</p>
    </div>
    <a href="<?= site_url('admin/produk') ?>" class="text-xs font-bold text-[#ffb300] hover:underline no-print">Lihat semua produk</a>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-[#111317] text-[10px] font-bold uppercase tracking-wider text-slate-500">
        <tr>
          <th class="px-5 py-3">Produk</th>
          <?php if (!empty($can_hpp)): ?><th class="px-5 py-3 text-right kolom-hpp">HPP</th><?php endif; ?>
          <th class="px-5 py-3 text-right">Harga Jual</th>
          <?php if (!empty($can_margin)): ?><th class="px-5 py-3 text-right kolom-hpp">Margin</th><th class="px-5 py-3 text-right kolom-hpp">Margin %</th><?php endif; ?>
          <th class="px-5 py-3 text-right">Stok</th>
          <?php if (!empty($can_hpp)): ?><th class="px-5 py-3 text-right kolom-hpp">Nilai Stok</th><?php endif; ?>
          <th class="px-5 py-3 text-right">Potensi Jual</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($inventory['items'])): ?>
          <?php $cols = 3 + (!empty($can_hpp)?1:0) + (!empty($can_margin)?2:0) + (!empty($can_hpp)?1:0); ?>
          <tr><td colspan="<?= $cols ?>" class="px-5 py-10 text-center text-slate-500">Belum ada data produk.</td></tr>
        <?php else: ?>
          <?php foreach ($inventory['items'] as $it): ?>
            <?php $jual_label = ((float)$it['harga_min'] === (float)$it['harga_max']) ? rupiah($it['harga_min']) : (rupiah($it['harga_min']).' - '.rupiah($it['harga_max'])); ?>
            <tr class="transition hover:bg-[#22252b]">
              <td class="px-5 py-3"><div class="font-mono text-[10px] text-[#ffb300]"><?= html_escape($it['sku']) ?></div><div class="text-slate-200"><?= html_escape($it['name']) ?></div></td>
              <?php if (!empty($can_hpp) && $it['hpp'] !== null): ?><td class="px-5 py-3 text-right text-slate-300 kolom-hpp"><?= rupiah($it['hpp']) ?></td><?php elseif (!empty($can_hpp)): ?><td class="px-5 py-3 text-right text-slate-500 kolom-hpp">-</td><?php endif; ?>
              <td class="px-5 py-3 text-right text-slate-200"><?= $jual_label ?></td>
              <?php if (!empty($can_margin) && $it['margin_rp'] !== null): ?><td class="px-5 py-3 text-right kolom-hpp <?= $it['margin_rp'] < 0 ? 'text-[#ef4444]' : 'text-[#10b981]' ?>"><?= rupiah($it['margin_rp']) ?></td><td class="px-5 py-3 text-right text-slate-300 kolom-hpp"><?= number_format((float)$it['margin_pct'], 1, ',', '.') ?>%</td><?php elseif (!empty($can_margin)): ?><td class="px-5 py-3 text-right text-slate-500 kolom-hpp">-</td><td class="px-5 py-3 text-right text-slate-500 kolom-hpp">-</td><?php endif; ?>
              <td class="px-5 py-3 text-right font-black text-slate-100"><?= (int) $it['stok'] ?></td>
              <?php if (!empty($can_hpp) && $it['nilai_stok'] !== null): ?><td class="px-5 py-3 text-right text-slate-200 kolom-hpp"><?= rupiah($it['nilai_stok']) ?></td><?php elseif (!empty($can_hpp)): ?><td class="px-5 py-3 text-right text-slate-500 kolom-hpp">-</td><?php endif; ?>
              <td class="px-5 py-3 text-right text-[#ffb300]"><?= rupiah($it['potensi_jual']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>

<script>
  const money = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
  const gridColor = 'rgba(148, 163, 184, 0.10)';
  const tickColor = '#64748b';
  const trendLabels = <?= $json($trend_labels) ?>;

  new Chart(document.getElementById('trendChart'), {
    data: {
      labels: trendLabels,
      datasets: [
        {
          type: 'bar',
          label: 'Transaksi',
          data: <?= $json($trend_orders) ?>,
          backgroundColor: trendLabels.map(function (label) {
            return String(label).indexOf('26') !== -1 ? '#e5252a' : 'rgba(229, 37, 42, 0.35)';
          }),
          hoverBackgroundColor: '#ef4444',
          borderRadius: 4,
          yAxisID: 'y1',
          order: 2
        },
        {
          type: 'line',
          label: 'Pendapatan (setelah diskon & refund)',
          data: <?= $json($trend_omzet) ?>,
          borderColor: '#ffb300',
          backgroundColor: 'rgba(255, 179, 0, 0.12)',
          fill: true,
          tension: 0.35,
          pointRadius: 0,
          pointHoverRadius: 4,
          borderWidth: 2,
          yAxisID: 'y',
          order: 1
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: { callbacks: { label: function (ctx) { return ctx.dataset.label + ': ' + (ctx.dataset.label === 'Transaksi' ? ctx.parsed.y + ' struk' : money.format(ctx.parsed.y)); } } }
      },
      scales: {
        x: { grid: { color: gridColor }, ticks: { color: tickColor, maxTicksLimit: 10 } },
        y: { beginAtZero: false, position: 'left', grid: { color: gridColor }, ticks: { color: '#ffb300', callback: function (v) { return money.format(v); } } },
        y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { color: '#e5252a', precision: 0 } }
      }
    }
  });

  new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
      labels: <?= $json($category_labels) ?>,
      datasets: [{
        data: <?= $json($category_values) ?>,
        backgroundColor: ['#ffb300', '#e5252a', '#10b981', '#f59e0b', '#ef4444', '#64748b', '#a855f7', '#0ea5e9'],
        borderColor: '#1a1c20',
        borderWidth: 3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '62%',
      plugins: {
        legend: { position: 'right', labels: { color: '#94a3b8', boxWidth: 10, font: { size: 10 } } },
        tooltip: { callbacks: { label: function (ctx) { return ctx.label + ': ' + money.format(ctx.parsed); } } }
      }
    }
  });

  new Chart(document.getElementById('topChart'), {
    type: 'bar',
    data: {
      labels: <?= $json($top_names) ?>,
      datasets: [{
        label: 'Terjual',
        data: <?= $json($top_qty) ?>,
        backgroundColor: 'rgba(255, 179, 0, 0.75)',
        hoverBackgroundColor: '#f59e0b',
        borderRadius: 6,
        borderSkipped: false
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: { callbacks: { label: function (ctx) { return ctx.parsed.x + ' pcs'; } } }
      },
      scales: {
        x: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor, precision: 0 } },
        y: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 } } }
      }
    }
  });
</script>
<?php $this->load->view('partials/blok_tanda_tangan'); ?>
<?php $this->load->view('obsidian/shell_close'); ?>

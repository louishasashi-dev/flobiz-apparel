<?php
$active = 'produksi';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_bahan', array('tab_active' => 'produksi'));
$prod_json = array();
$cats = array();
foreach ($products as $p) {
	$pid = (int) $p->id;
	$prod_json[(string) $pid] = array(
		'id' => $pid,
		'name' => (string) $p->name,
		'sku' => (string) $p->sku,
		'category_id' => (int) $p->category_id,
		'category_name' => (string) $p->category_name,
		'bahan_baku_id' => $p->bahan_baku_id ? (int) $p->bahan_baku_id : 0,
		'bahan_nama' => (string) $p->bahan_nama,
		'bahan_satuan' => (string) $p->bahan_satuan,
		'bahan_stok' => (float) $p->bahan_stok,
		'bahan_per_unit' => $p->bahan_per_unit !== NULL ? (float) $p->bahan_per_unit : 0,
		'biaya_produksi' => isset($p->biaya_produksi) ? (int) $p->biaya_produksi : 0,
		'sizes' => isset($size_map[$pid]) ? $size_map[$pid] : array(),
	);
	$cid = (int) $p->category_id;
	if ($cid && !isset($cats[$cid])) { $cats[$cid] = (string) $p->category_name; }
}
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4 no-print">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Produksi</h1>
    <p class="mt-1 text-xs text-slate-500">Alur: direncanakan -> diproses (bahan keluar) -> selesai (stok produk naik, kas keluar).</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300 no-print"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e] no-print"><?= html_escape($error) ?></div>
<?php endif; ?>
<?php if (empty($has_diproses_cols)): ?>
  <div class="mb-4 rounded-lg border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-sm text-amber-300 no-print">Kolom status diproses belum ada. Jalankan <code>database/migrations/028_produksi_diproses.sql</code> sekali, lalu muat ulang halaman.</div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-2 no-print">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-4 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Produksi Direncanakan</div>
    <div class="mt-2 text-2xl font-black text-amber-300"><?= (int) $count_direncanakan ?></div>
    <div class="mt-1 text-[11px] text-slate-500">Menunggu diselesaikan</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-4 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Pcs Selesai (Bulan Ini)</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= number_format((int) $total_selesai_bulan, 0, ',', '.') ?> pcs</div>
    <div class="mt-1 text-[11px] text-slate-500">Berdasarkan produksi berstatus selesai</div>
  </div>
</div>

<?php $pagu_produksi = isset($pagu_produksi) ? $pagu_produksi : array('pagu' => NULL, 'terpakai' => 0, 'sisa' => NULL); ?>
<div class="mb-5 rounded-none border border-[#282b32] bg-[#111317] px-4 py-3 text-[11px] text-slate-400 no-print">
  <span class="font-bold uppercase tracking-widest text-slate-500">Pagu produksi <?= html_escape(date('Y-m')) ?> (terpakai = diproses + selesai):</span>
  <?php if ($pagu_produksi['pagu'] === NULL): ?>
    belum diatur. Batas transaksi hanya stok bahan.
  <?php else: ?>
    <?= rupiah($pagu_produksi['pagu']) ?> | Terpakai <?= rupiah($pagu_produksi['terpakai']) ?> | Sisa <span class="font-bold <?= $pagu_produksi['sisa'] <= 0 ? 'text-[#ff8a8e]' : 'text-emerald-300' ?>"><?= rupiah($pagu_produksi['sisa']) ?></span>
  <?php endif; ?>
</div>

<div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel no-print">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Buat Produksi</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Pilih produk, isi qty per ukuran. Stok berubah saat diselesaikan.</p>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('produksi/simpan') ?>" class="space-y-3" id="form-produksi">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Filter Kategori</label>
          <select id="filter_kategori" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="">Semua kategori</option>
            <?php foreach ($cats as $cid => $cname): ?>
              <option value="<?= (int) $cid ?>"><?= html_escape($cname) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Produk *</label>
          <select name="product_id" id="product_id" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="">- pilih produk -</option>
            <?php foreach ($products as $p): $siap = (!empty($p->bahan_baku_id) && (float)$p->bahan_per_unit > 0); ?>
              <option value="<?= (int) $p->id ?>" data-cat="<?= (int) $p->category_id ?>" <?= $siap ? '' : 'disabled' ?>>
                <?= html_escape($p->name) ?><?= $p->sku ? ' ('.html_escape($p->sku).')' : '' ?><?= $siap ? '' : ' — lengkapi bahan/kebutuhan' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="rounded-lg border border-[#282b32] bg-[#0c0e12] p-3 text-[11px] text-slate-400">
          <div>Bahan baku: <span id="info_bahan" class="font-bold text-slate-200">-</span></div>
          <div class="mt-1">Kebutuhan / pcs: <span id="info_bpu" class="font-bold text-slate-200">-</span></div>
          <div class="mt-1">Stok bahan tersedia: <span id="info_stok" class="font-bold text-slate-200">-</span></div>
          <div class="mt-1">Biaya produksi / pcs: <span id="info_biaya" class="font-bold text-slate-200">-</span></div>
          <div class="mt-1">Maks qty dari bahan: <span id="info_maks_bahan" class="font-bold text-slate-200">-</span></div>
          <div class="mt-1">Maks qty dari anggaran: <span id="info_maks_anggaran" class="font-bold text-slate-200">-</span></div>
          <div class="mt-1">Maks qty produksi: <span id="info_maks" class="font-bold text-amber-300">-</span></div>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Qty per Ukuran</label>
          <div id="size_inputs" class="grid grid-cols-3 gap-2 sm:grid-cols-4"></div>
          <p class="mt-1 text-[10px] text-slate-500">Isi ukuran yang diproduksi. Kosongkan/0 jika tidak diproduksi.</p>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Qty</label>
            <input id="total_qty_preview" type="text" readonly class="h-10 w-full rounded-lg border border-[#282b32] bg-[#1a1c20] px-3 text-xs font-bold text-slate-100" value="0 pcs">
          </div>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kebutuhan Bahan</label>
            <input id="kebutuhan_preview" type="text" readonly class="h-10 w-full rounded-lg border border-[#282b32] bg-[#1a1c20] px-3 text-xs font-bold text-slate-100" value="-">
          </div>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Estimasi Biaya Produksi</label>
          <input id="biaya_preview" type="text" readonly class="h-10 w-full rounded-lg border border-[#282b32] bg-[#1a1c20] px-3 text-xs font-bold text-slate-100" value="Rp 0">
          <p class="mt-1 text-[10px] text-slate-500">Estimasi = total qty x biaya produksi/pcs. Nilai final disimpan saat selesai.</p>
        </div>
        <div id="warning_stok" class="hidden rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-3 py-2 text-[11px] text-[#ff8a8e]"></div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal *</label>
          <input name="tanggal" type="date" required value="<?= html_escape(date('Y-m-d')) ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Catatan</label>
          <textarea name="catatan" rows="2" maxlength="255" class="w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 py-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Opsional"></textarea>
        </div>
        <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Simpan (Direncanakan)</button>
      </form>
    </div>
  </section>

  <section class="xl:col-span-2 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Riwayat Produksi</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Selesaikan untuk menerapkan perubahan stok.</p>
      </div>
      <form method="get" action="<?= site_url('produksi') ?>" class="flex flex-wrap items-end gap-2 no-print">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status</label>
          <select name="status" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100">
            <option value="" <?= $filter_status === '' ? 'selected' : '' ?>>Semua</option>
            <option value="direncanakan" <?= $filter_status === 'direncanakan' ? 'selected' : '' ?>>Direncanakan</option>
            <option value="diproses" <?= $filter_status === 'diproses' ? 'selected' : '' ?>>Diproses</option>
            <option value="selesai" <?= $filter_status === 'selesai' ? 'selected' : '' ?>>Selesai</option>
            <option value="batal" <?= $filter_status === 'batal' ? 'selected' : '' ?>>Batal</option>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Dari</label>
          <input type="date" name="dari" value="<?= html_escape($filter_dari) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Sampai</label>
          <input type="date" name="sampai" value="<?= html_escape($filter_sampai) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100">
        </div>
        <button class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-200 hover:bg-[#22252b]">Filter</button>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr>
            <th class="px-4 py-3">Kode / Tanggal</th>
            <th class="px-4 py-3">Produk</th>
            <th class="px-4 py-3">Bahan Baku</th>
            <th class="px-4 py-3 text-right">Qty</th>
            <th class="px-4 py-3 text-right">Kebutuhan</th>
            <th class="px-4 py-3 text-right">Biaya</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 no-print">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($rows)): ?>
            <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada data produksi.</td></tr>
          <?php else: foreach ($rows as $r): ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-3">
                <div class="font-bold text-slate-100"><?= html_escape($r->kode) ?></div>
                <div class="text-[10px] text-slate-500"><?= html_escape($r->tanggal) ?></div>
              </td>
              <td class="px-4 py-3 text-slate-200">
                <?= html_escape($r->product_name ?: '-') ?>
                <div class="text-[10px] text-slate-500"><?= html_escape($r->product_sku ?: '') ?></div>
              </td>
              <td class="px-4 py-3 text-slate-300"><?= html_escape($r->bahan_nama ?: '-') ?></td>
              <td class="px-4 py-3 text-right font-bold text-slate-100"><?= (int) $r->total_qty ?> pcs</td>
              <td class="px-4 py-3 text-right text-slate-300"><?= number_format((float) $r->kebutuhan_bahan, 2, ',', '.') ?> <?= html_escape($r->bahan_satuan ?: '') ?></td>
              <td class="px-4 py-3 text-right text-slate-300">
                <?php if ((string)$r->status === 'selesai'): ?>
                  <?= rupiah((int) (isset($r->total_biaya) ? $r->total_biaya : 0)) ?>
                  <div class="text-[10px] text-slate-500">@ <?= rupiah((int) (isset($r->biaya_per_unit) ? $r->biaya_per_unit : 0)) ?></div>
                <?php else: ?>
                  <span class="text-slate-500">~ <?= rupiah((int)$r->total_qty * (int) (isset($r->product_biaya_produksi) ? $r->product_biaya_produksi : 0)) ?></span>
                  <div class="text-[10px] text-slate-500">estimasi</div>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3">
                <?php if ($r->status === 'selesai'): ?>
                  <span class="rounded bg-[#10b981]/15 px-2 py-0.5 text-[10px] font-bold text-[#10b981]">Selesai</span>
                  <div class="mt-1 text-[10px] text-slate-500"><?= html_escape($r->selesai_at ?: '') ?></div>
                <?php elseif ($r->status === 'diproses'): ?>
                  <span class="rounded bg-sky-500/15 px-2 py-0.5 text-[10px] font-bold text-sky-300">Diproses</span>
                  <div class="mt-1 text-[10px] text-slate-500">Tahap: <?= html_escape(isset($r->tahap) && $r->tahap ? $r->tahap : '-') ?></div>
                <?php elseif ($r->status === 'batal'): ?>
                  <span class="rounded bg-[#282b32] px-2 py-0.5 text-[10px] font-bold text-slate-400">Batal</span>
                <?php else: ?>
                  <span class="rounded bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold text-amber-300">Direncanakan</span>
                <?php endif; ?>
                <?php if (!empty($r->catatan)): ?><div class="mt-1 max-w-[180px] truncate text-[10px] text-slate-500" title="<?= html_escape($r->catatan) ?>"><?= html_escape($r->catatan) ?></div><?php endif; ?>
                <?php if (!empty($r->dibuat_oleh_nama)): ?><div class="mt-1 text-[10px] text-slate-600">oleh <?= html_escape($r->dibuat_oleh_nama) ?></div><?php endif; ?>
              </td>
              <td class="px-4 py-3 no-print">
                <?php if ($r->status === 'direncanakan'): ?>
                  <div class="flex flex-wrap gap-2">
                    <form method="post" action="<?= site_url('produksi/diproses/'.$r->id) ?>" class="inline" onsubmit="return confirm('Proses produksi? Bahan baku akan dikurangi dan pagu produksi dihitung.')">
                      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                      <button class="inline-flex h-8 items-center rounded-xl border border-sky-500/40 px-3 text-[11px] font-bold text-sky-300 hover:bg-sky-500/10">Proses</button>
                    </form>
                    <form method="post" action="<?= site_url('produksi/batal/'.$r->id) ?>" class="inline" onsubmit="return confirm('Batalkan produksi ini?')">
                      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                      <button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-[11px] font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Batal</button>
                    </form>
                  </div>
                <?php elseif ($r->status === 'diproses'): ?>
                  <div class="space-y-1">
                    <form method="post" action="<?= site_url('produksi/ubah_tahap/'.$r->id) ?>" class="flex items-center gap-1">
                      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                      <select name="tahap" class="h-8 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100">
                        <?php foreach (array('potong','jahit','finishing') as $t): ?><option value="<?= $t ?>" <?= (isset($r->tahap)?$r->tahap:'')==$t?'selected':'' ?>><?= ucfirst($t) ?></option><?php endforeach; ?>
                      </select>
                      <button class="h-8 rounded-lg border border-[#282b32] px-2 text-[11px] text-slate-300">Ubah</button>
                    </form>
                    <form method="post" action="<?= site_url('produksi/selesai/'.$r->id) ?>" class="inline" onsubmit="return confirm('Selesaikan produksi? Stok produk bertambah dan saldo rekening berkurang bila ada biaya.')">
                      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                      <?php $butuh_rekening = ((int) (isset($r->total_biaya)?$r->total_biaya:0)) > 0; ?>
                      <select name="rekening_id" <?= $butuh_rekening ? 'required' : '' ?> class="mb-1 block h-8 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100 outline-none">
                        <option value="">- Rekening biaya<?= $butuh_rekening ? '' : ' (opsional)' ?> -</option>
                        <?php foreach ($rekening_aktif as $rk): ?><option value="<?= (int) $rk->id ?>"><?= html_escape($rk->nama) ?> (<?= rupiah((int) $rk->saldo) ?>)</option><?php endforeach; ?>
                      </select>
                      <button class="inline-flex h-8 items-center rounded-xl border border-[#10b981]/40 px-3 text-[11px] font-bold text-emerald-300 hover:bg-[#10b981]/10">Selesai</button>
                    </form>
                    <form method="post" action="<?= site_url('produksi/batal/'.$r->id) ?>" class="inline" onsubmit="return confirm('Batalkan produksi diproses? Bahan akan dikembalikan.')">
                      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                      <button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-[11px] font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Batal</button>
                    </form>
                  </div>
                <?php else: ?>
                  <span class="text-[10px] text-slate-600">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<section class="mt-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4 flex items-center justify-between gap-3">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Barang Dalam Proses</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Produksi status diproses. Nilai bahan = kebutuhan x rata-rata harga supplier aktif.</p>
    </div>
    <div class="text-xs font-bold text-slate-300">Total nilai: <?= rupiah((int) (isset($wip_total_nilai)?$wip_total_nilai:0)) ?></div>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500"><tr>
        <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Produk</th><th class="px-4 py-3 text-right">Qty</th><th class="px-4 py-3">Tahap</th><th class="px-4 py-3 text-right">Nilai Bahan</th>
      </tr></thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($wip_rows)): ?><tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Tidak ada barang dalam proses.</td></tr>
        <?php else: foreach ($wip_rows as $w): ?><tr class="hover:bg-[#1a1c20]/60">
          <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($w->kode) ?></td>
          <td class="px-4 py-3 text-slate-200"><?= html_escape($w->product_name ?: '-') ?></td>
          <td class="px-4 py-3 text-right text-slate-100"><?= (int) $w->total_qty ?> pcs</td>
          <td class="px-4 py-3 text-sky-300"><?= html_escape(isset($w->tahap) && $w->tahap ? $w->tahap : '-') ?></td>
          <td class="px-4 py-3 text-right text-slate-100"><?= rupiah((int) (isset($w->nilai_bahan)?$w->nilai_bahan:0)) ?></td>
        </tr><?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>

<script>
(function () {
  var products = <?= json_encode($prod_json, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
  var cat = document.getElementById('filter_kategori');
  var sel = document.getElementById('product_id');
  var sizeWrap = document.getElementById('size_inputs');
  var infoBahan = document.getElementById('info_bahan');
  var infoBpu = document.getElementById('info_bpu');
  var infoStok = document.getElementById('info_stok');
  var infoBiaya = document.getElementById('info_biaya');
  var totalPrev = document.getElementById('total_qty_preview');
  var butuhPrev = document.getElementById('kebutuhan_preview');
  var biayaPrev = document.getElementById('biaya_preview');
  var warn = document.getElementById('warning_stok');
  var paguProduksi = <?= json_encode($pagu_produksi, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
  var infoMaksBahan = document.getElementById('info_maks_bahan');
  var infoMaksAnggaran = document.getElementById('info_maks_anggaran');
  var infoMaks = document.getElementById('info_maks');

  function fmt(n, d) { return Number(n||0).toLocaleString('id-ID', {minimumFractionDigits:d, maximumFractionDigits:d}); }

  function filterProducts() {
    var v = cat.value;
    Array.prototype.forEach.call(sel.options, function (opt) {
      if (!opt.value) return;
      var ok = !v || opt.getAttribute('data-cat') === v;
      opt.hidden = !ok;
    });
    if (sel.options[sel.selectedIndex] && sel.options[sel.selectedIndex].hidden) { sel.value = ''; }
    render();
  }

  function render() {
    var p = products[sel.value];
    sizeWrap.innerHTML = '';
    if (!p) {
      infoBahan.textContent = '-'; infoBpu.textContent = '-'; infoStok.textContent = '-'; infoBiaya.textContent = '-';
      infoMaksBahan.textContent = '-'; infoMaksAnggaran.textContent = '-'; infoMaks.textContent = '-';
      totalPrev.value = '0 pcs'; butuhPrev.value = '-'; biayaPrev.value = 'Rp 0'; warn.className = 'hidden rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-3 py-2 text-[11px] text-[#ff8a8e]'; warn.textContent='';
      return;
    }
    infoBahan.textContent = p.bahan_nama || '-';
    infoBpu.textContent = fmt(p.bahan_per_unit,2) + ' ' + (p.bahan_satuan || '');
    infoStok.textContent = fmt(p.bahan_stok,2) + ' ' + (p.bahan_satuan || '');
    infoBiaya.textContent = 'Rp ' + Number(p.biaya_produksi || 0).toLocaleString('id-ID');
    var maksBahan = null, maksAnggaran = null;
    if (parseFloat(p.bahan_per_unit) > 0) {
      maksBahan = Math.floor((parseFloat(p.bahan_stok) || 0) / parseFloat(p.bahan_per_unit));
      infoMaksBahan.textContent = fmt(maksBahan, 0) + ' pcs';
    } else {
      infoMaksBahan.textContent = 'tidak bisa dihitung';
    }
    if (paguProduksi.pagu === null) {
      infoMaksAnggaran.textContent = 'tidak bisa dihitung (pagu produksi belum diatur)';
    } else if (parseInt(p.biaya_produksi, 10) > 0) {
      maksAnggaran = Math.floor((parseFloat(paguProduksi.sisa) || 0) / parseInt(p.biaya_produksi, 10));
      infoMaksAnggaran.textContent = fmt(maksAnggaran, 0) + ' pcs';
    } else {
      infoMaksAnggaran.textContent = 'tidak bisa dihitung (biaya produksi / pcs 0)';
    }
    if (paguProduksi.pagu === null) {
      infoMaks.textContent = maksBahan === null ? 'tidak bisa dihitung' : fmt(maksBahan, 0) + ' pcs (dibatasi bahan; pagu produksi belum diatur)';
    } else {
      var kandidat = [];
      if (maksBahan !== null) { kandidat.push(['bahan', maksBahan]); }
      if (maksAnggaran !== null) { kandidat.push(['anggaran', maksAnggaran]); }
      if (!kandidat.length) {
        infoMaks.textContent = 'tidak bisa dihitung';
      } else {
        kandidat.sort(function (a, b) { return a[1] - b[1]; });
        infoMaks.textContent = fmt(kandidat[0][1], 0) + ' pcs (dibatasi ' + kandidat[0][0] + ')';
      }
    }
    (p.sizes || []).forEach(function (s) {
      var div = document.createElement('div');
      div.className = 'flex overflow-hidden rounded-lg border border-[#282b32] bg-[#0c0e12] focus-within:border-[#e5252a]/70';
      div.innerHTML = '<span class="grid w-10 place-items-center bg-[#1a1c20] text-[10px] font-black text-slate-300"></span>' +
        '<input type="number" min="0" max="100000" step="1" class="h-9 w-full bg-transparent px-2 text-xs text-slate-100 outline-none qty-size" value="0">';
      div.querySelector('span').textContent = s.size;
      var inp = div.querySelector('input');
      inp.name = 'qty[' + s.size + ']';
      inp.addEventListener('input', calc);
      sizeWrap.appendChild(div);
    });
    calc();
  }

  function calc() {
    var p = products[sel.value];
    var total = 0;
    Array.prototype.forEach.call(sizeWrap.querySelectorAll('.qty-size'), function (inp) {
      var v = parseInt(inp.value, 10); if (!isNaN(v) && v > 0) total += v;
    });
    totalPrev.value = total + ' pcs';
    if (!p) { butuhPrev.value = '-'; return; }
    var butuh = total * (parseFloat(p.bahan_per_unit) || 0);
    butuhPrev.value = fmt(butuh,2) + ' ' + (p.bahan_satuan || '');
    biayaPrev.value = 'Rp ' + Math.round(total * (parseInt(p.biaya_produksi,10) || 0)).toLocaleString('id-ID');
    if (butuh > 0 && butuh > (parseFloat(p.bahan_stok) || 0) + 0.00001) {
      var kurang = butuh - (parseFloat(p.bahan_stok) || 0);
      warn.className = 'rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-3 py-2 text-[11px] text-[#ff8a8e]';
      warn.textContent = 'Stok bahan kurang ' + fmt(kurang,2) + ' ' + (p.bahan_satuan || '') + '. Produksi tetap bisa disimpan (direncanakan), tapi tidak bisa diselesaikan sebelum stok bahan cukup.';
    } else {
      warn.className = 'hidden rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-3 py-2 text-[11px] text-[#ff8a8e]';
      warn.textContent = '';
    }
  }

  cat.addEventListener('change', filterProducts);
  sel.addEventListener('change', render);
  render();
})();
</script>

<?php $this->load->view('obsidian/shell_close'); ?>

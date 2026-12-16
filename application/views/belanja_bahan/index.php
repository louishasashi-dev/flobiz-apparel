<?php
$active = 'belanja_bahan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_bahan', array('tab_active' => 'belanja'));
$supplier_json = array();
foreach ($suppliers as $s) {
	$supplier_json[(string) $s->id] = array(
		'bahan_baku_id' => (int) $s->bahan_baku_id,
		'bahan_nama' => (string) $s->bahan_nama,
		'bahan_satuan' => (string) $s->bahan_satuan,
		'harga' => $s->harga_per_satuan !== NULL ? (int) $s->harga_per_satuan : 0,
	);
}
?>
<link rel="stylesheet" href="<?= base_url('assets/css/cetak.css') ?>">
<div class="mb-5 flex flex-wrap items-end justify-between gap-4 no-print">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Belanja Bahan Baku</h1>
    <p class="mt-1 text-xs text-slate-500">Catat pembelian bahan baku dari supplier. Stok bertambah hanya saat status diterima.</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300 no-print"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e] no-print"><?= html_escape($error) ?></div>
<?php endif; ?>
<?php if ($anggaran_jumlah !== NULL && $anggaran_sisa !== NULL && !empty($harga_rata_supplier) && $anggaran_sisa < $harga_rata_supplier): ?>
  <div class="mb-4 rounded-lg border-2 border-[#e5252a] bg-[#e5252a]/15 px-4 py-3 text-sm font-black text-[#ff8a8e] no-print">
    Anggaran tersisa terlalu kecil: sisa <?= rupiah(max(0, $anggaran_sisa)) ?> lebih kecil dari rata-rata harga satuan supplier aktif <?= rupiah($harga_rata_supplier) ?>. Produksi terancam berhenti.
  </div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-3 no-print">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-4 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Transaksi Dipesan</div>
    <div class="mt-2 text-2xl font-black text-amber-300"><?= (int) $count_dipesan ?></div>
    <div class="mt-1 text-[11px] text-slate-500">Menunggu diterima</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-4 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Belanja Periode</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= rupiah($total_periode) ?></div>
    <div class="mt-1 text-[11px] text-slate-500">Tanpa transaksi batal</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-4 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Stok Bahan Terendah</div>
    <div class="mt-2 space-y-1">
      <?php if (empty($stok_rendah)): ?>
        <div class="text-xs text-slate-500">-</div>
      <?php else: foreach ($stok_rendah as $sr): ?>
        <div class="flex items-center justify-between gap-2 text-[11px]">
          <span class="truncate text-slate-300"><?= html_escape($sr->nama) ?></span>
          <span class="font-bold text-slate-100"><?= number_format((float) $sr->stok, 2, ',', '.') ?> <?= html_escape($sr->satuan) ?></span>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>

<div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel no-print">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Buat Belanja</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Pilih supplier, bahan baku terisi otomatis.</p>
      <p class="mt-1 text-[11px] text-slate-400">
        <?php if ($anggaran_jumlah === NULL): ?>
          Pagu bahan baku <?= html_escape($periode_anggaran) ?> belum diatur.
        <?php else: ?>
          Pagu bahan baku <?= html_escape($periode_anggaran) ?>: <?= rupiah($anggaran_jumlah) ?> | Terpakai <?= rupiah($anggaran_terpakai) ?> | Sisa <span class="font-bold <?= $anggaran_sisa < 0 ? 'text-[#ff8a8e]' : 'text-emerald-300' ?>"><?= rupiah($anggaran_sisa) ?></span>
        <?php endif; ?>
      </p>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('belanja_bahan/simpan') ?>" class="space-y-3" id="form-belanja">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Supplier *</label>
          <select name="supplier_id" id="supplier_id" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="">- pilih supplier aktif -</option>
            <?php foreach ($suppliers as $s): ?>
              <option value="<?= (int) $s->id ?>"><?= html_escape($s->nama) ?><?= $s->kota ? ' - '.html_escape($s->kota) : '' ?> (<?= html_escape($s->bahan_nama) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Bahan Baku (otomatis)</label>
          <input id="bahan_nama" type="text" readonly class="h-10 w-full rounded-lg border border-[#282b32] bg-[#1a1c20] px-3 text-xs text-slate-300" placeholder="Pilih supplier dulu">
          <p class="mt-1 text-[10px] text-slate-500">Bahan baku mengikuti supplier. Tidak bisa diubah manual.</p>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Qty *</label>
            <input name="qty" id="qty" type="number" min="0.01" step="0.01" max="1000000" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="0">
          </div>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Satuan</label>
            <input id="bahan_satuan" type="text" readonly class="h-10 w-full rounded-lg border border-[#282b32] bg-[#1a1c20] px-3 text-xs text-slate-300" placeholder="-">
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Harga Satuan (Rp) *</label>
            <input name="harga_satuan" id="harga_satuan" type="text" inputmode="numeric" autocomplete="off" data-rupiah required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="0">
          </div>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal *</label>
            <input name="tanggal" type="date" required value="<?= html_escape(date('Y-m-d')) ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          </div>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Total (otomatis)</label>
          <input id="total_preview" type="text" readonly class="h-10 w-full rounded-lg border border-[#282b32] bg-[#1a1c20] px-3 text-xs font-bold text-slate-100" value="Rp 0">
          <p id="maks_beli" class="mt-1 text-[10px] text-slate-500">Maks qty dari sisa pagu: -</p>
        </div>
        <div id="anggaran_warn" class="hidden rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-3 py-2 text-[11px] text-[#ff8a8e]"></div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Catatan</label>
          <textarea name="catatan" rows="2" maxlength="255" class="w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 py-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Opsional"></textarea>
        </div>
        <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Simpan (Dipesan)</button>
      </form>
    </div>
  </section>

  <section class="xl:col-span-2 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Riwayat Belanja</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Total tampil (non-batal): <?= rupiah($total_periode) ?></p>
      </div>
      <form method="get" action="<?= site_url('belanja_bahan') ?>" class="flex flex-wrap items-end gap-2 no-print">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status</label>
          <select name="status" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100">
            <option value="" <?= $filter_status === '' ? 'selected' : '' ?>>Semua</option>
            <option value="dipesan" <?= $filter_status === 'dipesan' ? 'selected' : '' ?>>Dipesan</option>
            <option value="diterima" <?= $filter_status === 'diterima' ? 'selected' : '' ?>>Diterima</option>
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
            <th class="px-4 py-3">Supplier</th>
            <th class="px-4 py-3">Bahan Baku</th>
            <th class="px-4 py-3 text-right">Qty</th>
            <th class="px-4 py-3 text-right">Harga</th>
            <th class="px-4 py-3 text-right">Total</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 no-print">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($rows)): ?>
            <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada transaksi belanja.</td></tr>
          <?php else: foreach ($rows as $r): ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-3">
                <div class="font-bold text-slate-100"><?= html_escape($r->kode) ?></div>
                <div class="text-[10px] text-slate-500"><?= html_escape($r->tanggal) ?></div>
              </td>
              <td class="px-4 py-3 text-slate-200">
                <?= html_escape($r->supplier_nama ?: '-') ?>
                <div class="text-[10px] text-slate-500"><?= html_escape($r->supplier_kota ?: '') ?></div>
              </td>
              <td class="px-4 py-3 text-slate-300"><?= html_escape($r->bahan_nama ?: '-') ?></td>
              <td class="px-4 py-3 text-right text-slate-200"><?= number_format((float) $r->qty, 2, ',', '.') ?> <?= html_escape($r->bahan_satuan ?: '') ?></td>
              <td class="px-4 py-3 text-right text-slate-300"><?= rupiah($r->harga_satuan) ?></td>
              <td class="px-4 py-3 text-right font-bold text-slate-100"><?= rupiah($r->total) ?></td>
              <td class="px-4 py-3">
                <?php if ($r->status === 'diterima'): ?>
                  <span class="rounded bg-[#10b981]/15 px-2 py-0.5 text-[10px] font-bold text-[#10b981]">Diterima</span>
                  <div class="mt-1 text-[10px] text-slate-500"><?= html_escape($r->diterima_at ?: '') ?></div>
                <?php elseif ($r->status === 'batal'): ?>
                  <span class="rounded bg-[#282b32] px-2 py-0.5 text-[10px] font-bold text-slate-400">Batal</span>
                <?php else: ?>
                  <span class="rounded bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold text-amber-300">Dipesan</span>
                <?php endif; ?>
                <?php if (!empty($r->catatan)): ?><div class="mt-1 max-w-[180px] truncate text-[10px] text-slate-500" title="<?= html_escape($r->catatan) ?>"><?= html_escape($r->catatan) ?></div><?php endif; ?>
                <?php if (!empty($r->dibuat_oleh_nama)): ?><div class="mt-1 text-[10px] text-slate-600">oleh <?= html_escape($r->dibuat_oleh_nama) ?></div><?php endif; ?>
              </td>
              <td class="px-4 py-3 no-print">
                <?php if ($r->status === 'dipesan'): ?>
                  <div class="flex flex-wrap gap-2">
                    <form method="post" action="<?= site_url('belanja_bahan/terima/'.$r->id) ?>" class="inline" onsubmit="return confirm('Terima barang ini? Stok bahan baku akan bertambah dan saldo rekening berkurang.')">
                      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                      <select name="rekening_id" required class="mb-1 block h-8 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100 outline-none focus:border-[#10b981]/70">
                        <option value="">- Rekening bayar -</option>
                        <?php foreach ($rekening_aktif as $rk): ?>
                          <option value="<?= (int) $rk->id ?>"><?= html_escape($rk->nama) ?> (<?= rupiah((int) $rk->saldo) ?>)</option>
                        <?php endforeach; ?>
                      </select>
                      <button class="inline-flex h-8 items-center rounded-xl border border-[#10b981]/40 px-3 text-[11px] font-bold text-emerald-300 hover:bg-[#10b981]/10">Terima</button>
                    </form>
                    <form method="post" action="<?= site_url('belanja_bahan/batal/'.$r->id) ?>" class="inline" onsubmit="return confirm('Batalkan transaksi ini?')">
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

<script>
(function () {
  var suppliers = <?= json_encode($supplier_json, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
  var anggaranSisa = <?= isset($anggaran_sisa) && $anggaran_sisa !== NULL ? (int)$anggaran_sisa : 'null' ?>;
  var anggaranJumlah = <?= isset($anggaran_jumlah) && $anggaran_jumlah !== NULL ? (int)$anggaran_jumlah : 'null' ?>;
  var sel = document.getElementById('supplier_id');
  var bahanNama = document.getElementById('bahan_nama');
  var bahanSatuan = document.getElementById('bahan_satuan');
  var harga = document.getElementById('harga_satuan');
  var qty = document.getElementById('qty');
  var total = document.getElementById('total_preview');
  var warn = document.getElementById('anggaran_warn');
  var maksBeli = document.getElementById('maks_beli');
  function qty2(n) { return Number(n||0).toLocaleString('id-ID', {minimumFractionDigits:2, maximumFractionDigits:2}); }
  function rupiah(n) {
    n = Math.round(Number(n) || 0);
    return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }
  function sync() {
    var s = suppliers[sel.value];
    if (s) {
      bahanNama.value = s.bahan_nama || '';
      bahanSatuan.value = s.bahan_satuan || '';
      if (!harga.dataset.touched || harga.value === '') {
        harga.value = s.harga || 0;
      }
    } else {
      bahanNama.value = '';
      bahanSatuan.value = '';
    }
    var hargaNum = parseInt(String(harga.value || '').replace(/[^0-9]/g, ''), 10) || 0;
    var n = Math.round((parseFloat(qty.value) || 0) * hargaNum);
    total.value = rupiah(n);
    if (maksBeli) {
      var h = hargaNum;
      if (anggaranSisa === null) {
        maksBeli.textContent = 'Maks qty dari sisa pagu: pagu bahan baku belum diatur.';
      } else if (h <= 0) {
        maksBeli.textContent = 'Maks qty dari sisa pagu: tidak bisa dihitung (harga satuan 0).';
      } else {
        var maks = Math.floor(Math.max(0, anggaranSisa) / h * 100) / 100;
        maksBeli.textContent = 'Maks qty dari sisa pagu: ' + qty2(maks) + ' ' + (s ? (s.bahan_satuan || '') : '');
      }
    }
    if (warn) {
      if (anggaranJumlah === null) {
        warn.className = 'rounded-lg border border-amber-500/40 bg-amber-500/10 px-3 py-2 text-[11px] text-amber-300';
        warn.textContent = 'Pagu bahan baku bulan ini belum diatur. Belanja akan ditolak sampai anggaran diatur di Laporan.';
      } else if (n > 0 && n > anggaranSisa) {
        var kurang = n - anggaranSisa;
        warn.className = 'rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-3 py-2 text-[11px] text-[#ff8a8e]';
        warn.textContent = 'Melebihi sisa pagu bahan baku. Sisa Rp ' + Math.max(0,anggaranSisa).toLocaleString('id-ID') + ', kurang Rp ' + kurang.toLocaleString('id-ID') + '. Simpan akan ditolak server.';
      } else {
        warn.className = 'hidden rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-3 py-2 text-[11px] text-[#ff8a8e]';
        warn.textContent = '';
      }
    }
  }
  sel.addEventListener('change', function () { harga.dataset.touched = ''; harga.value = ''; sync(); });
  harga.addEventListener('input', function () { harga.dataset.touched = '1'; sync(); });
  qty.addEventListener('input', sync);
  sync();
})();
</script>

<?php $this->load->view('obsidian/shell_close'); ?>

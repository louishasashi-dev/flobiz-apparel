<?php
$active = 'keuangan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_keuangan', array('tab_active' => 'anggaran'));
$h = $hitung;
$acuan_label = $h['acuan_sumber'] === 'target' ? 'target penjualan' : ($h['acuan_sumber'] === 'omzet_3_bulan' ? 'rata-rata omzet 3 bulan sebelumnya' : 'belum ada acuan');
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Anggaran</h1>
    <p class="mt-1 text-xs text-slate-500">Pagu bulanan per pos. Pagu bahan baku dan produksi menjadi batas transaksi; pos lain hanya perencanaan dan pemantauan.</p>
  </div>
  <form method="get" action="<?= site_url('keuangan/anggaran') ?>" class="flex items-end gap-2">
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Periode</label>
      <input type="month" name="periode" value="<?= html_escape($periode) ?>" class="h-10 rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <button type="submit" class="inline-flex h-10 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 hover:bg-[#22252b]">Tampilkan</button>
  </form>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Acuan</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= $h['acuan'] > 0 ? rupiah($h['acuan']) : '-' ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= html_escape($acuan_label) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Laba Minimum</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($h['laba_min']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= number_format((float) $h['laba_min_persen'], 2, ',', '.') ?>% dari acuan</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Sisa untuk Pos</div>
    <div class="mt-1 text-xl font-black <?= $h['sisa'] < 0 ? 'text-[#ff8a8e]' : 'text-emerald-300' ?>"><?= rupiah($h['sisa']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Acuan - laba min - 5 pos dasar</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Pagu Pos</div>
    <div class="mt-1 text-xl font-black text-[#ffb300]"><?= rupiah($h['total']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Sisa setelah pos <?= rupiah($h['sisa_setelah_pos']) ?></div>
  </div>
</div>

<div class="mb-5 rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
  <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Rincian Hitungan Server</div>
  <div class="mt-2 grid grid-cols-1 gap-2 text-[11px] text-slate-400 sm:grid-cols-2 xl:grid-cols-4">
    <div>Rasio HPP: <span class="font-bold text-slate-200"><?= number_format((float) $h['rasio_hpp'] * 100, 2, ',', '.') ?>%</span> dari harga produk aktif</div>
    <div>Pagu HPP gabungan: <span class="font-bold text-slate-200"><?= rupiah(round($h['acuan'] * (float) $h['rasio_hpp'])) ?></span></div>
    <div>Bobot bahan baku: <span class="font-bold text-slate-200"><?= rupiah($h['rows']['bahan_baku']['otomatis']) ?></span></div>
    <div>Bobot produksi: <span class="font-bold text-slate-200"><?= rupiah($h['rows']['produksi']['otomatis']) ?></span></div>
  </div>
  <p class="mt-2 text-[10px] text-slate-500">Pembanding kampanye_biaya bulan ini: <?= rupiah($kampanye) ?> (tidak dihitung ke pagu).</p>
</div>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Form Anggaran <?= html_escape($periode) ?></h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Bahan baku, produksi, sales, marketing, insentif selalu otomatis (input manual diabaikan server). Gaji, biaya tetap, dan variabel bisa manual atau otomatis.</p>
    <?php if (empty($h['utama'])): ?>
      <p class="mt-1 text-[11px] font-bold text-amber-300">Belum disimpan, batas belum aktif.</p>
    <?php else: ?>
      <p class="mt-1 text-[11px] font-bold text-emerald-300">Sudah disimpan, batas aktif.</p>
    <?php endif; ?>
  </div>
  <form method="post" action="<?= site_url('keuangan/simpan_anggaran_utama') ?>" class="p-5">
    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
    <input type="hidden" name="periode" value="<?= html_escape($periode) ?>">
    <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Laba Minimum (%)</label>
        <input type="number" name="laba_min_persen" min="0" max="100" step="0.01" value="<?= html_escape(number_format((float) $h['laba_min_persen'], 2, '.', '')) ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        <p class="mt-1 text-[10px] text-slate-500">Default 10%. Dipakai untuk batas atas total pagu pos.</p>
      </div>
      <div class="text-[11px] text-slate-400">
        <div class="font-bold text-slate-300">Acuan</div>
        <div><?= $h['acuan'] > 0 ? rupiah($h['acuan']).' ('.$acuan_label.')' : 'Belum ada target maupun omzet 3 bulan sebelumnya.' ?></div>
        <div class="mt-1">Maksimal total pos: <?= $h['acuan'] > 0 ? rupiah($h['acuan'] - $h['laba_min']) : '-' ?></div>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr>
            <th class="px-3 py-3">Pos</th>
            <th class="px-3 py-3">Mode</th>
            <th class="px-3 py-3">Persen</th>
            <th class="px-3 py-3">Pagu (Rp)</th>
            <th class="px-3 py-3 text-right">Otomatis</th>
            <th class="px-3 py-3 text-right">Terpakai</th>
            <th class="px-3 py-3 text-right">Sisa</th>
            <th class="px-3 py-3">Pemakaian</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php foreach ($h['rows'] as $key => $r): ?>
            <?php
            $terpakai = isset($realisasi[$key]) ? (int) $realisasi[$key] : 0;
            $sisa = (int) $r['jumlah'] - $terpakai;
            $persen_pakai = (int) $r['jumlah'] > 0 ? min(100, round($terpakai * 100 / (int) $r['jumlah'])) : 0;
            $boleh_persen = in_array($key, array('sales', 'marketing', 'insentif'), TRUE);
            $paksa = !empty($r['paksa']);
            ?>
            <tr class="align-top hover:bg-[#1a1c20]/60">
              <td class="px-3 py-3 font-bold text-slate-100"><?= html_escape($r['label']) ?></td>
              <td class="px-3 py-3">
                <?php if ($paksa): ?>
                  <span class="text-[11px] font-bold text-slate-300">Otomatis</span>
                <?php else: ?>
                  <select name="mode[<?= html_escape($key) ?>]" data-pos="<?= html_escape($key) ?>" class="mode-pos h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100 outline-none focus:border-[#e5252a]/70">
                    <option value="otomatis" <?= $r['mode'] === 'otomatis' ? 'selected' : '' ?>>Otomatis</option>
                    <option value="manual" <?= $r['mode'] === 'manual' ? 'selected' : '' ?>>Manual</option>
                  </select>
                <?php endif; ?>
              </td>
              <td class="px-3 py-3">
                <?php if ($boleh_persen): ?>
                  <input type="number" name="persen[<?= html_escape($key) ?>]" min="0" max="100" step="1" value="<?= (int) $r['persen'] ?>" class="h-9 w-16 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100 outline-none focus:border-[#e5252a]/70">
                <?php else: ?>
                  <span class="text-[10px] text-slate-500">-</span>
                <?php endif; ?>
              </td>
              <td class="px-3 py-3">
                <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="jumlah[<?= html_escape($key) ?>]" value="<?= (int) $r['jumlah'] ?>" data-pos="<?= html_escape($key) ?>" class="jumlah-pos h-9 w-32 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100 outline-none focus:border-[#e5252a]/70"<?= $paksa ? ' disabled' : '' ?>>
              </td>
              <td class="px-3 py-3 text-right text-slate-400"><?= rupiah($r['otomatis']) ?></td>
              <td class="px-3 py-3 text-right text-slate-200"><?= rupiah($terpakai) ?></td>
              <td class="px-3 py-3 text-right font-bold <?= $sisa < 0 ? 'text-[#ff8a8e]' : 'text-emerald-300' ?>"><?= rupiah($sisa) ?></td>
              <td class="px-3 py-3">
                <div class="h-2 w-24 bg-[#22252b]"><div class="h-2 <?= $persen_pakai >= 100 ? 'bg-[#ef4444]' : 'bg-[#10b981]' ?>" style="width:<?= (int) $persen_pakai ?>%"></div></div>
                <div class="mt-1 text-[10px] text-slate-500"><?= (int) $persen_pakai ?>%</div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
      <p class="text-[10px] text-slate-500">Ditolak bila acuan kosong, sisa negatif, total pos melebihi acuan - laba minimum, atau total persen sales/marketing/insentif di atas 100. Pagu bahan baku dan produksi dipakai sebagai batas belanja/produksi.</p>
      <button type="submit" class="inline-flex h-10 items-center rounded-xl bg-[#e5252a] px-5 text-xs font-extrabold text-white hover:bg-[#d01e23]">Simpan Anggaran</button>
    </div>
  </form>
</section>

<script>
(function () {
  var modes = document.querySelectorAll('.mode-pos');
  function sync(sel) {
    var key = sel.getAttribute('data-pos');
    var input = document.querySelector('.jumlah-pos[data-pos="' + key + '"]');
    if (!input) { return; }
    input.disabled = sel.value === 'otomatis';
  }
  Array.prototype.forEach.call(modes, function (sel) {
    sync(sel);
    sel.addEventListener('change', function () { sync(sel); });
  });
})();
</script>
<?php $this->load->view('obsidian/shell_close'); ?>

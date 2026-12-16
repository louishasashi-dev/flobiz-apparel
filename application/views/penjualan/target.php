<?php
$active = 'penjualan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_penjualan', array('tab_active' => 'target'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Target Penjualan</h1>
    <p class="mt-1 text-xs text-slate-500">12 bulan terakhir, 6 bulan ke depan, dan semua periode yang punya target. Realisasi dihitung dari pesanan non-batal per bulan.</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<?php if ($can_target): ?>
<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Atur Target</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Hanya admin dan manajer. Sales tidak dapat mengubah target.</p>
  </div>
  <div class="p-5">
    <form method="post" action="<?= site_url('penjualan/simpan_target') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Periode (YYYY-MM) *</label>
        <input id="target-periode" name="periode" required maxlength="7" pattern="\d{4}-(0[1-9]|1[0-2])" value="<?= html_escape($default_periode) ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="2026-12">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Target (Rp) *</label>
        <input id="target-nilai" type="text" inputmode="numeric" autocomplete="off" data-rupiah name="target" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="0">
      </div>
      <div class="xl:col-span-2">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Catatan</label>
        <input id="target-catatan" name="catatan" maxlength="255" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Opsional">
      </div>
      <div class="sm:col-span-2 xl:col-span-4">
        <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Simpan Target</button>
      </div>
    </form>
  </div>
</section>
<?php else: ?>
  <div class="mb-5 rounded-lg border border-[#282b32] bg-[#111317] px-4 py-3 text-[11px] text-slate-400">Anda dapat melihat target, tetapi hanya admin dan manajer yang dapat mengubahnya.</div>
<?php endif; ?>

<?php if ($can_target): ?>
<script>
  (function () {
    var periode = document.getElementById('target-periode');
    var nilai = document.getElementById('target-nilai');
    var catatan = document.getElementById('target-catatan');
    if (!periode || !nilai || !catatan) return;
    function isiDariPeriode() {
      var baris = document.querySelector('tr[data-periode="' + periode.value.trim() + '"]');
      if (!baris) return;
      nilai.value = baris.getAttribute('data-target') || '0';
      catatan.value = baris.getAttribute('data-catatan') || '';
    }
    periode.addEventListener('change', isiDariPeriode);
    isiDariPeriode();
  })();
</script>
<?php endif; ?>
<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Periode</th><th class="px-4 py-3 text-right">Target</th><th class="px-4 py-3 text-right">Realisasi</th><th class="px-4 py-3 text-right">Pencapaian</th><th class="px-4 py-3">Catatan</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php foreach ($bulan as $k => $v): ?>
          <tr class="hover:bg-[#1a1c20]/60 <?= $k === $default_periode ? 'bg-[#1a1c20]/40' : '' ?>" data-periode="<?= html_escape($v['periode']) ?>" data-target="<?= (int) $v['target'] ?>" data-catatan="<?= html_escape((string) $v['catatan']) ?>">
            <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($v['periode']) ?></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= $v['target'] > 0 ? rupiah($v['target']) : '-' ?></td>
            <td class="px-4 py-3 text-right text-slate-200"><?= rupiah($v['realisasi']) ?></td>
            <td class="px-4 py-3 text-right font-black <?= $v['persen'] === NULL ? 'text-slate-500' : ($v['persen'] >= 100 ? 'text-emerald-300' : 'text-[#ffb300]') ?>"><?= $v['persen'] === NULL ? '-' : html_escape($v['persen']).'%' ?></td>
            <td class="px-4 py-3 text-slate-400"><?= html_escape($v['catatan'] ? $v['catatan'] : '-') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

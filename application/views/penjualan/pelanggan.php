<?php
$active = 'penjualan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_penjualan', array('tab_active' => 'pelanggan'));
?>
<div class="mb-5">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Pelanggan</h1>
    <p class="mt-1 text-xs text-slate-500">Periode <?= html_escape($dari) ?> s/d <?= html_escape($sampai) ?>. Hanya pesanan yang tidak dibatalkan.</p>
  </div>
</div>
<div class="mb-5 flex flex-wrap items-end gap-2 no-print">
  <form method="get" action="<?= site_url('penjualan/pelanggan') ?>" class="flex flex-wrap items-end gap-2">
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
</div>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Member Pembeli</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= (int) $member_pembeli ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Omzet <?= rupiah($member_omzet) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pesanan Tamu</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= (int) $guest_jumlah ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Omzet <?= rupiah($guest_omzet) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pembeli Ulang</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= (int) $member_ulang ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Member dengan lebih dari satu pesanan</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Rasio Pembeli Ulang</div>
    <div class="mt-1 text-xl font-black text-[#ffb300]"><?= $rasio_ulang === NULL ? '-' : html_escape($rasio_ulang).'%' ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Pembeli ulang / member pembeli</div>
  </div>
</div>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Member Teratas</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">10 member dengan omzet tertinggi pada periode ini.</p>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-2">Member</th><th class="px-4 py-2">Email</th><th class="px-4 py-2 text-right">Pesanan</th><th class="px-4 py-2 text-right">Omzet</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($member)): ?>
          <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada pesanan member pada periode ini.</td></tr>
        <?php else: foreach ($member as $m): ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-2 font-bold text-slate-100"><?= html_escape($m->name) ?></td>
            <td class="px-4 py-2 text-slate-400"><?= html_escape($m->email ? $m->email : '-') ?></td>
            <td class="px-4 py-2 text-right text-slate-300"><?= (int) $m->jumlah ?></td>
            <td class="px-4 py-2 text-right text-slate-200"><?= rupiah((int) $m->omzet) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

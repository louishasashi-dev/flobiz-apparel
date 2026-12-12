<?php
$active = 'penjualan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_penjualan', array('tab_active' => 'pesanan'));
$status_badge = array(
	'pending' => array('Pending', 'bg-[#282b32] text-slate-300'),
	'menunggu_konfirmasi' => array('Menunggu konfirmasi', 'bg-[#ffb300]/15 text-[#ffb300]'),
	'diproses' => array('Diproses', 'bg-[#38bdf8]/15 text-[#38bdf8]'),
	'siap_diambil' => array('Siap diambil', 'bg-[#a78bfa]/15 text-[#a78bfa]'),
	'selesai' => array('Selesai', 'bg-[#10b981]/15 text-[#10b981]'),
	'batal' => array('Batal', 'bg-[#ef4444]/15 text-[#ff8a8e]'),
);
$label_jenis = array(
	'instore' => 'Instore',
	'pickup' => 'Pickup',
	'delivery' => 'Delivery',
	'dine_in' => 'Dine in',
	'takeaway' => 'Takeaway',
);
?>
<div class="mb-5">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Pesanan</h1>
    <p class="mt-1 text-xs text-slate-500">Periode <?= html_escape($dari) ?> s/d <?= html_escape($sampai) ?>. Baca-saja, maksimal 200 baris terbaru.</p>
  </div>
</div>
<div class="mb-5 flex flex-wrap items-end gap-2 no-print">
  <form method="get" action="<?= site_url('penjualan/pesanan') ?>" class="flex flex-wrap items-end gap-2">
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Dari</label>
      <input type="date" name="dari" value="<?= html_escape($dari) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Sampai</label>
      <input type="date" name="sampai" value="<?= html_escape($sampai) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status</label>
      <select name="status" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        <option value="">Semua</option>
        <?php foreach ($status_pesanan as $s): ?>
          <option value="<?= html_escape($s) ?>" <?= $filter_status === $s ? 'selected' : '' ?>><?= html_escape($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis</label>
      <select name="jenis" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        <option value="">Semua</option>
        <?php foreach ($jenis_pesanan as $j): ?>
          <option value="<?= html_escape($j) ?>" <?= $filter_jenis === $j ? 'selected' : '' ?>><?= html_escape(isset($label_jenis[$j]) ? $label_jenis[$j] : $j) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Filter</button>
  </form>
</div>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Pelanggan</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Bayar</th><th class="px-4 py-3 text-right">Total</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($rows)): ?>
          <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Tidak ada pesanan pada filter ini.</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <?php
            $b = isset($status_badge[$r->status]) ? $status_badge[$r->status] : array($r->status, 'bg-[#282b32] text-slate-400');
            $jp = isset($label_jenis[$r->order_type]) ? $label_jenis[$r->order_type] : $r->order_type;
          ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 font-mono text-[11px] font-bold text-[#ffb300]"><?= html_escape($r->code) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape(date('d/m/Y H:i', strtotime($r->created_at))) ?></td>
            <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($r->customer_name) ?><div class="text-[10px] font-normal text-slate-500"><?= html_escape($r->phone_masked) ?> &middot; <?= $r->user_id ? 'Member' : 'Tamu' ?></div></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape($jp) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape($r->payment_method) ?></td>
            <td class="px-4 py-3 text-right font-bold text-slate-100"><?= rupiah((int) $r->total) ?></td>
            <td class="px-4 py-3"><span class="rounded px-2 py-0.5 text-[10px] font-bold <?= $b[1] ?>"><?= html_escape($b[0]) ?></span></td>
            <td class="px-4 py-3 text-right">
              <a href="<?= site_url('penjualan/detail/'.$r->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Rincian</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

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
$b = isset($status_badge[$row->status]) ? $status_badge[$row->status] : array($row->status, 'bg-[#282b32] text-slate-400');
$label_jenis = array('instore' => 'Instore', 'pickup' => 'Pickup', 'delivery' => 'Delivery', 'dine_in' => 'Dine in', 'takeaway' => 'Takeaway');
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100"><?= html_escape($row->code) ?> <span class="rounded px-2 py-0.5 align-middle text-[10px] font-bold <?= $b[1] ?>"><?= html_escape($b[0]) ?></span></h1>
    <p class="mt-1 text-xs text-slate-500">Rincian baca-saja. Tidak ada tombol ubah status di panel Penjualan.</p>
  </div>
  <a href="<?= site_url('penjualan/pesanan') ?>" class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Kembali</a>
</div>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal</div>
    <div class="mt-1 text-sm font-black text-slate-100"><?= html_escape(date('d/m/Y H:i', strtotime($row->created_at))) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= html_escape(date('l', strtotime($row->created_at))) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pelanggan</div>
    <div class="mt-1 text-sm font-black text-slate-100"><?= html_escape($row->customer_name) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= html_escape($row->phone_masked) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis &amp; Bayar</div>
    <div class="mt-1 text-sm font-black text-slate-100"><?= html_escape(isset($label_jenis[$row->order_type]) ? $label_jenis[$row->order_type] : $row->order_type) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= html_escape($row->payment_method) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Pesanan</div>
    <div class="mt-1 text-lg font-black text-[#ffb300]"><?= rupiah((int) $row->total) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Subtotal item <?= rupiah((int) $row->items_total) ?></div>
  </div>
</div>

<div class="mb-5 grid grid-cols-1 gap-4 xl:grid-cols-2">
  <section class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Pengiriman</h2>
    <dl class="mt-3 space-y-2 text-xs">
      <div class="flex justify-between gap-4"><dt class="text-slate-500">Alamat</dt><dd class="text-right text-slate-200"><?= html_escape($row->address ? $row->address : '-') ?></dd></div>
      <div class="flex justify-between gap-4"><dt class="text-slate-500">Provinsi</dt><dd class="text-right text-slate-200"><?= html_escape($row->address_province ? $row->address_province : '-') ?></dd></div>
      <div class="flex justify-between gap-4"><dt class="text-slate-500">Kota</dt><dd class="text-right text-slate-200"><?= html_escape($row->address_city ? $row->address_city : '-') ?></dd></div>
      <div class="flex justify-between gap-4"><dt class="text-slate-500">Kecamatan</dt><dd class="text-right text-slate-200"><?= html_escape($row->address_district ? $row->address_district : '-') ?></dd></div>
      <div class="flex justify-between gap-4"><dt class="text-slate-500">Catatan</dt><dd class="text-right text-slate-200"><?= html_escape($row->notes ? $row->notes : '-') ?></dd></div>
    </dl>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Nilai Pesanan</h2>
    <dl class="mt-3 space-y-2 text-xs">
      <div class="flex justify-between gap-4"><dt class="text-slate-500">Subtotal item</dt><dd class="text-right text-slate-200"><?= rupiah((int) $row->items_total) ?></dd></div>
      <div class="flex justify-between gap-4"><dt class="text-slate-500">Diskon</dt><dd class="text-right text-slate-200"><?= rupiah((int) $row->discount) ?></dd></div>
      <div class="flex justify-between gap-4"><dt class="text-slate-500">Ongkos kirim</dt><dd class="text-right text-slate-200"><?= rupiah((int) $row->delivery_fee) ?></dd></div>
      <div class="flex justify-between gap-4 border-t border-[#282b32] pt-2"><dt class="font-bold text-slate-300">Total</dt><dd class="text-right font-black text-slate-100"><?= rupiah((int) $row->total) ?></dd></div>
    </dl>
  </section>
</div>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Item Pesanan</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Rincian item pesanan.</p>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Produk</th><th class="px-4 py-3">Ukuran</th><th class="px-4 py-3 text-right">Harga</th><th class="px-4 py-3 text-right">Qty</th><th class="px-4 py-3 text-right">Subtotal</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($items)): ?>
          <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada item.</td></tr>
        <?php else: foreach ($items as $it): ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($it->product_name) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape($it->size ? $it->size : '-') ?></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= rupiah((int) $it->price) ?></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= (int) $it->qty ?></td>
            <td class="px-4 py-3 text-right font-bold text-slate-100"><?= rupiah((int) $it->subtotal) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

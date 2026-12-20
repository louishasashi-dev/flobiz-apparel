<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <div class="mb-2 flex items-center gap-2"><span class="rounded border border-[#e5252a]/40 bg-[#e5252a]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-[#ff5a5f]">Detail Pesanan</span><span class="text-[11px] text-slate-500">Panel Admin</span></div>
    <h1 class="text-2xl font-black tracking-tight text-white"><?= html_escape($order->code) ?></h1>
    <p class="mt-1 text-xs text-slate-500"><?= date('d M Y H:i', strtotime($order->created_at)) ?> &bull; <?= html_escape(order_type_label($order->order_type)) ?></p>
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <a href="<?= site_url('admin/pesanan') ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">&larr; Kembali</a>
    <?php if (has_permission('kasir.access')): ?>
      <a href="<?= site_url('pos/cetak_struk/' . rawurlencode($order->code)) ?>" target="_blank" rel="noopener" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">Cetak struk</a>
    <?php endif; ?>
    <a href="<?= site_url('admin/pesanan/cetak_invoice/' . (int) $order->id) ?>" target="_blank" rel="noopener" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">Cetak Invoice</a>
    <?php if ($wa_link !== ''): ?>
      <a href="<?= html_escape($wa_link) ?>" target="_blank" rel="noopener" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 text-xs font-extrabold text-white transition hover:bg-emerald-400">Kirim konfirmasi via WhatsApp</a>
    <?php else: ?>
      <button type="button" disabled class="inline-flex h-10 cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-[#282b32] px-4 text-xs font-extrabold text-slate-500">Kirim konfirmasi via WhatsApp</button>
    <?php endif; ?>
  </div>
</div>
<?php $wa_flash = $this->session->flashdata('wa_link'); ?>
<?php if ($wa_flash): ?>
  <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs font-semibold text-emerald-300"><a href="<?= html_escape($wa_flash) ?>" target="_blank" rel="noopener" class="underline">Kirim kabar ke pelanggan via WhatsApp</a></div>
<?php endif; ?>
<div class="grid gap-4 lg:grid-cols-3">
  <section class="rounded-none border border-[#282b32] bg-[#111317] overflow-hidden lg:col-span-2">
    <div class="flex items-center justify-between border-b border-[#282b32] px-5 py-4"><h2 class="text-sm font-extrabold text-white">Item Pesanan</h2><?= status_pill($order->status) ?></div>
    <table class="w-full text-left text-xs">
      <thead class="bg-[#0c0e12]/60"><tr><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Produk</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-right">Harga</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-right">Qty</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 text-right">Subtotal</th></tr></thead>
      <tbody class="divide-y divide-[#282b32]">
      <?php foreach ($items as $it): ?>
        <tr><td class="px-4 py-3 font-bold text-slate-200"><?= html_escape(item_label($it)) ?></td><td class="px-4 py-3 text-right text-slate-400"><?= rupiah($it->price) ?></td><td class="px-4 py-3 text-right text-slate-300"><?= (int) $it->qty ?></td><td class="px-4 py-3 text-right font-extrabold text-slate-100"><?= rupiah($it->subtotal) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div class="space-y-1.5 border-t border-[#282b32] px-5 py-4 text-xs">
      <div class="flex justify-between text-slate-400"><span>Biaya layanan</span><span><?= rupiah($order->base_fee) ?></span></div>
      <?php if ($order->delivery_fee > 0): ?><div class="flex justify-between text-slate-400"><span>Ongkir</span><span><?= rupiah($order->delivery_fee) ?></span></div><?php endif; ?>
      <?php if ($order->discount > 0): ?><div class="flex justify-between text-emerald-400"><span>Diskon pesanan pertama</span><span>- <?= rupiah($order->discount) ?></span></div><?php endif; ?>
      <div class="flex justify-between pt-2 text-base font-black text-white"><span>Total</span><span class="text-[#ffb300]"><?= rupiah($order->total) ?></span></div>
    </div>
  </section>
  <div class="space-y-4">
    <section class="rounded-none border border-[#282b32] bg-[#111317] p-5 text-xs">
      <h2 class="mb-3 text-sm font-extrabold text-white">Pelanggan</h2>
      <div class="flex items-center gap-2 font-bold text-slate-100"><?= html_escape($order->customer_name) ?> <?= $order->user_id ? '<span class="rounded-md bg-[#ffb300]/15 px-2 py-0.5 text-[10px] font-extrabold uppercase text-[#ffb300]">Member</span>' : '<span class="rounded-md bg-slate-500/15 px-2 py-0.5 text-[10px] font-extrabold uppercase text-slate-400">Tamu</span>' ?></div>
      <?php if (!empty($order->phone)): ?><div class="mt-3 text-[10px] font-bold uppercase text-slate-500">No. HP</div><div class="text-slate-300"><?= html_escape($order->phone) ?></div><?php endif; ?>
      <?php if ($order->order_type === 'delivery'): ?>
        <?php $alamat_wilayah = implode(', ', array_filter(array($order->address_district, $order->address_city, $order->address_province), 'strlen')); ?>
        <div class="mt-3 text-[10px] font-bold uppercase text-slate-500">Alamat Pengiriman</div>
        <div class="text-slate-300"><?= nl2br(html_escape($order->address)) ?></div>
        <?php if ($alamat_wilayah !== ''): ?><div class="mt-1 text-slate-400"><?= html_escape($alamat_wilayah) ?></div><?php endif; ?>
      <?php elseif ($order->address): ?>
        <div class="mt-3 text-[10px] font-bold uppercase text-slate-500">Alamat</div><div class="text-slate-300"><?= nl2br(html_escape($order->address)) ?></div>
      <?php endif; ?>
      <?php if ($order->notes): ?><div class="mt-3 text-[10px] font-bold uppercase text-slate-500">Catatan</div><div class="text-slate-300"><?= nl2br(html_escape($order->notes)) ?></div><?php endif; ?>
      <div class="mt-3 text-[10px] font-bold uppercase text-slate-500">Pembayaran</div><div class="text-slate-300"><?= html_escape(payment_label($order->payment_method, $order->order_type)) ?></div>
    </section>
    <section class="rounded-none border border-[#282b32] bg-[#111317] p-5">
      <h2 class="mb-3 text-sm font-extrabold text-white">Ubah Status</h2>
      <?php if ($order->status === 'batal'): ?>
        <p class="text-xs text-slate-500">Pesanan dibatalkan, status tidak dapat diubah.</p>
      <?php else: ?>
        <?= form_open('admin/pesanan/status/'.$order->id, array('class' => 'space-y-3')) ?>
          <select name="status" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10">
            <?php foreach ($statuses as $s): $l = status_label($s); ?><option value="<?= $s ?>" <?= $order->status === $s ? 'selected' : '' ?>><?= $l[0] ?></option><?php endforeach; ?>
          </select>
          <button class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white shadow-glow transition hover:bg-[#d01e23] w-full" onclick="return this.form.status.value !== 'batal' || confirm('Batalkan pesanan? Stok akan dikembalikan.')">Simpan Status</button>
        <?= form_close() ?>
      <?php endif; ?>
    </section>
    <?php if ($order->order_type === 'delivery' && !empty($ekspedisi_ready)): ?>
      <?php $ekspedisi_terpilih = ekspedisi_nama($order); ?>
      <section class="rounded-none border border-[#282b32] bg-[#111317] p-5">
        <h2 class="mb-3 text-sm font-extrabold text-white">Pengiriman</h2>
        <?php if (!empty($ekspedisi_terpilih)): ?>
          <div class="mb-1 text-[10px] font-bold uppercase text-slate-500">Ekspedisi</div>
          <div class="text-slate-300"><?= html_escape($ekspedisi_terpilih) ?></div>
          <?php if (!empty($order->no_resi)): ?>
            <div class="mb-1 mt-3 text-[10px] font-bold uppercase text-slate-500">No. resi</div>
            <div class="font-mono text-slate-300"><?= html_escape($order->no_resi) ?></div>
          <?php endif; ?>
          <div class="mb-3 mt-3 border-t border-[#282b32]"></div>
        <?php endif; ?>
        <?= form_open('admin/pesanan/ekspedisi/'.$order->id, array('class' => 'space-y-3')) ?>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase text-slate-500">Ekspedisi</label>
            <select name="ekspedisi_id" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10">
              <option value="">- tanpa ekspedisi -</option>
              <?php $ekspedisi_now = isset($order->ekspedisi_id) ? (int) $order->ekspedisi_id : 0; ?>
              <?php foreach ($ekspedisi_list as $eks): ?>
                <option value="<?= (int) $eks->id ?>" <?= $ekspedisi_now === (int) $eks->id ? 'selected' : '' ?>><?= html_escape($eks->nama) ?> (<?= $eks->jenis === 'instan' ? 'Instan' : 'Reguler' ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase text-slate-500">No. resi</label>
            <input name="no_resi" maxlength="60" pattern="[A-Za-z0-9-]*" value="<?= html_escape(isset($order->no_resi) ? $order->no_resi : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none transition placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10" placeholder="Huruf, angka, tanda hubung">
          </div>
          <button class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white shadow-glow transition hover:bg-[#d01e23]">Simpan Pengiriman</button>
        <?= form_close() ?>
      </section>
    <?php endif; ?>
  </div>
</div>
<?php if (!empty($returns)): ?>
  <section class="mt-4 overflow-hidden rounded-none border border-[#282b32] bg-[#111317]">
    <div class="border-b border-[#282b32] px-5 py-4"><h2 class="text-sm font-extrabold text-white">Riwayat Retur</h2></div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-[#0c0e12]/60"><tr><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">No. Retur</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Tipe</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Item</th><th class="px-4 py-3 text-right text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Qty</th><th class="px-4 py-3 text-right text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Refund</th><th class="px-4 py-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Tanggal</th></tr></thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php foreach ($returns as $retur): ?>
            <?php
            $size = (string) $retur->size_from;
            if ($retur->type === 'tukar_ukuran') {
              $size .= ' → '.$retur->size_to;
            }
            ?>
            <tr>
              <td class="px-4 py-3 font-mono font-extrabold text-[#ffb300]"><?= html_escape($retur->return_no) ?></td>
              <td class="px-4 py-3 text-slate-300"><?= $retur->type === 'refund_dana' ? 'Refund Dana' : 'Tukar Ukuran' ?></td>
              <td class="px-4 py-3 font-bold text-slate-200"><?= html_escape($retur->product_name) ?> <span class="text-slate-500">(<?= html_escape($size) ?>)</span></td>
              <td class="px-4 py-3 text-right text-slate-300"><?= (int) $retur->qty ?></td>
              <td class="px-4 py-3 text-right text-slate-300"><?= $retur->type === 'refund_dana' ? rupiah($retur->amount) : '-' ?></td>
              <td class="px-4 py-3 text-slate-400"><?= date('d/m/Y H:i', strtotime($retur->created_at)) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>

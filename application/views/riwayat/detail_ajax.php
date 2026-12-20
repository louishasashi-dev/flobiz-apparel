<?php
$json = function ($value) {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
};
?>
<div data-invoice="<?= html_escape($order->code) ?>" class="space-y-3">
  <div class="grid grid-cols-2 gap-3 rounded-none border border-[#282b32] bg-[#1a1c20] p-3 text-[11px]">
    <div><div class="text-slate-500">Waktu</div><div class="mt-0.5 font-bold text-slate-100"><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></div></div>
    <div><div class="text-slate-500">Pembeli</div><div class="mt-0.5 font-bold text-slate-100"><?= html_escape($order->customer_name) ?></div></div>
    <div><div class="text-slate-500">Total</div><div class="mt-0.5 font-black text-[#ffb300]"><?= rupiah($order->total) ?></div></div>
    <div><div class="text-slate-500">No. HP</div><div class="mt-0.5 text-slate-300"><?= html_escape(!empty($can_view_phone) ? $order->phone : mask_phone($order->phone)) ?></div></div>
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <?php if (has_permission('kasir.access')): ?>
      <a href="<?= site_url('pos/cetak_struk/' . rawurlencode($order->code)) ?>" target="_blank" rel="noopener" class="inline-flex h-9 items-center justify-center gap-2 rounded-lg border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">Cetak struk</a>
    <?php endif; ?>
    <a href="<?= site_url('riwayat/cetak_invoice/' . (int) $order->id) ?>" target="_blank" rel="noopener" class="inline-flex h-9 items-center justify-center gap-2 rounded-lg border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 transition hover:bg-[#22252b] hover:text-white">Cetak Invoice</a>
  </div>
  <?php if ($order->order_type === 'delivery'): ?>
    <?php $alamat_wilayah = implode(', ', array_filter(array($order->address_district, $order->address_city, $order->address_province), 'strlen')); ?>
    <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-3 text-[11px]">
      <div class="text-slate-500">Alamat Pengiriman</div>
      <div class="mt-0.5 font-bold text-slate-100"><?= html_escape($order->customer_name) ?></div>
      <div class="mt-0.5 text-slate-300"><?= nl2br(html_escape($order->address)) ?></div>
      <?php if ($alamat_wilayah !== ''): ?><div class="mt-0.5 text-slate-400"><?= html_escape($alamat_wilayah) ?></div><?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if (!empty($order->notes)): ?>
    <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-3 text-[11px]">
      <div class="text-slate-500">Catatan</div>
      <div class="mt-0.5 text-slate-300"><?= nl2br(html_escape($order->notes)) ?></div>
    </div>
  <?php endif; ?>

  <div class="space-y-2">
    <?php foreach ($items as $item): ?>
      <?php
      $sisa = (int) $item->qty - (int) $item->returned_qty;
      $variants = isset($variant_stocks[(int) $item->product_id]) ? $variant_stocks[(int) $item->product_id] : array();
      $disabled = (!$can_process || $sisa <= 0) ? 'disabled' : '';
      ?>
      <label class="flex cursor-pointer items-start gap-2 rounded-lg border border-[#282b32] bg-[#1a1c20] p-3 transition hover:border-[#e5252a]/50 hover:bg-[#22252b] <?= $disabled ? 'cursor-not-allowed opacity-60' : '' ?>">
        <input type="checkbox" data-retur-item
          data-order-id="<?= (int) $order->id ?>"
          data-item-id="<?= (int) $item->id ?>"
          data-product-name="<?= html_escape($item->product_name) ?>"
          data-size-from="<?= html_escape($item->size) ?>"
          data-max-qty="<?= $sisa ?>"
          data-item-qty="<?= (int) $item->qty ?>"
          data-net-item="<?= number_format((float) $item->net_item, 4, '.', '') ?>"
          data-refunded="<?= number_format((float) $item->refunded_amount, 4, '.', '') ?>"
          data-variants="<?= html_escape($json($variants)) ?>"
          <?= $disabled ?>>
        <span class="min-w-0 flex-1">
          <span class="block truncate text-xs font-bold text-slate-100"><?= html_escape(item_label($item)) ?></span>
          <span class="mt-0.5 block font-mono text-[10px] text-[#ffb300]"><?= html_escape($item->sku) ?> &middot; <?= rupiah($item->price) ?></span>
          <span class="mt-1 block text-[11px] text-slate-500">Qty <?= (int) $item->qty ?> &middot; sisa <?= $sisa ?> pcs &middot; <?= rupiah($item->subtotal) ?></span>
        </span>
      </label>
    <?php endforeach; ?>
  </div>

  <div>
    <div class="mb-2 text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Riwayat Retur</div>
    <?php if (empty($returns)): ?>
      <p class="text-xs text-slate-500">Belum ada retur untuk transaksi ini.</p>
    <?php else: ?>
      <div class="space-y-2">
        <?php foreach ($returns as $retur): ?>
          <div class="flex flex-wrap justify-between gap-2 rounded-none border border-[#282b32] bg-[#111317] px-3 py-2 text-[11px]">
            <span class="font-mono font-bold text-[#ffb300]"><?= html_escape($retur->return_no) ?></span>
            <span class="text-slate-400"><?= $retur->type === 'tukar_ukuran' ? 'Tukar '.$retur->size_from.' &rarr; '.$retur->size_to : 'Refund Dana' ?> &middot; <?= (int) $retur->qty ?> pcs</span>
            <span class="text-slate-500"><?= date('d/m/Y H:i', strtotime($retur->created_at)) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= html_escape($title) ?></title>
<link href="<?= base_url('assets/css/cetak.css') ?>" rel="stylesheet">
<style>
@page { size: A4 portrait; margin: 10mm; }
* { box-sizing: border-box; }
body { margin:0; font-family: Arial, sans-serif; font-size:10pt; color:#111; background:#f3f4f6; }
.sheet { max-width: 190mm; margin: 10px auto; background:#fff; padding: 8mm; }
.no-print { margin: 10px auto; max-width:190mm; font-size:12px; }
.no-print button { padding:6px 12px; border:0; background:#fcd34d; color:#12100a; font-weight:700; cursor:pointer; }
h1.inv { margin: 2mm 0 1mm; font-size: 16pt; letter-spacing:.5px; }
.meta { width:100%; border-collapse:collapse; margin: 2mm 0 4mm; }
.meta td { padding:2px 0; vertical-align:top; }
.meta .k { width:28mm; color:#555; }
table.items { width:100%; border-collapse:collapse; margin: 3mm 0; }
table.items th, table.items td { border:1px solid #777; padding:4px 6px; vertical-align:top; }
table.items th { background:#f3f4f6; text-align:left; }
.r { text-align:right; white-space:nowrap; }
.sum { width:70mm; margin-left:auto; border-collapse:collapse; }
.sum td { padding:2px 0; }
.sum .k { color:#444; }
.sum .total td { border-top:1px solid #777; font-weight:700; padding-top:4px; }
.muted { color:#555; }
.box { margin-top:3mm; }
.retur { margin-top:4mm; font-size:9.5pt; }
.foot { margin-top:6mm; font-size:9pt; color:#555; }
@media print { body{background:#fff;} .sheet{margin:0;padding:0;max-width:none;} .no-print{display:none!important;} }
</style>
</head>
<body>
<div class="no-print"><button type="button" onclick="window.print()">Cetak Invoice</button></div>
<div class="sheet">
<?php $this->load->view('partials/kop_laporan', array('judul' => '', 'meta' => '')); ?>
<h1 class="inv">INVOICE</h1>
<table class="meta">
  <tr><td class="k">Nomor</td><td>: <strong><?= html_escape($order->code) ?></strong></td><td class="k">Status</td><td>: <?= html_escape(status_label($order->status)[0]) ?></td></tr>
  <tr><td class="k">Tanggal</td><td>: <?= date('d/m/Y H:i', strtotime($order->created_at)) ?></td><td class="k">Tipe</td><td>: <?= html_escape(order_type_label($order->order_type)) ?></td></tr>
  <tr><td class="k">Metode bayar</td><td colspan="3">: <?= html_escape(payment_label(isset($order->payment_method)?$order->payment_method:'kasir')) ?></td></tr>
</table>
<div class="box">
  <strong>Pemesan</strong><br>
  <?= html_escape($order->customer_name) ?><br>
  <span class="muted">Telp:</span> <?= html_escape(!empty($can_view_phone) ? $order->phone : mask_phone($order->phone)) ?><br>
  <?php $alamat_wilayah = implode(', ', array_filter(array($order->address_district, $order->address_city, $order->address_province), 'strlen')); $alamat_jalan = trim((string)$order->address); ?>
  <span class="muted">Alamat:</span> <?php if ($alamat_jalan === '' && $alamat_wilayah === ''): ?>-<?php else: ?><?= nl2br(html_escape($alamat_jalan)) ?><?php if ($alamat_wilayah !== ''): ?><?= $alamat_jalan !== '' ? '<br>' : '' ?><?= html_escape($alamat_wilayah) ?><?php endif; ?><?php endif; ?>
</div>
<table class="items">
  <thead><tr><th>Produk</th><th>Ukuran</th><th class="r">Qty</th><th class="r">Harga</th><th class="r">Subtotal</th></tr></thead>
  <tbody>
  <?php foreach ($items as $it): $sub = (float)$it->price * (int)$it->qty; ?>
    <tr>
      <td><?= html_escape($it->product_name) ?></td>
      <td><?= html_escape($it->size ?: '-') ?></td>
      <td class="r"><?= (int)$it->qty ?></td>
      <td class="r"><?= rupiah($it->price) ?></td>
      <td class="r"><?= rupiah($sub) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php $total_refund = 0; foreach ($returns as $rr) { if (isset($rr->type) && $rr->type === 'refund_dana') { $total_refund += (float) $rr->amount; } } ?>
<table class="sum">
  <tr><td class="k">Subtotal</td><td class="r"><?= rupiah($order->items_total) ?></td></tr>
  <?php if ((float)$order->base_fee > 0): ?><tr><td class="k">Biaya layanan</td><td class="r"><?= rupiah($order->base_fee) ?></td></tr><?php endif; ?>
  <?php if ((float)$order->delivery_fee > 0): ?><tr><td class="k">Ongkir</td><td class="r"><?= rupiah($order->delivery_fee) ?></td></tr><?php endif; ?>
  <?php if ((float)$order->discount > 0): ?><tr><td class="k">Diskon</td><td class="r">- <?= rupiah($order->discount) ?></td></tr><?php endif; ?>
  <tr class="total"><td class="k">Total</td><td class="r"><?= rupiah($order->total) ?></td></tr>
  <?php if ($total_refund > 0): ?>
  <tr><td class="k">Total Refund</td><td class="r">- <?= rupiah($total_refund) ?></td></tr>
  <tr class="total"><td class="k">Total Setelah Refund</td><td class="r"><?= rupiah((float) $order->total - $total_refund) ?></td></tr>
  <?php if ((float) $order->delivery_fee > 0): ?><tr><td colspan="2" style="padding-top:3px;font-size:8.5pt;font-style:italic;color:#555;">Catatan: refund mengembalikan nilai barang. Ongkos kirim tidak dikembalikan karena jasa pengiriman sudah digunakan.</td></tr><?php endif; ?>
  <?php endif; ?>
</table>
<?php $eksp = function_exists('ekspedisi_nama') ? ekspedisi_nama($order) : ''; $resi = isset($order->no_resi) ? trim((string)$order->no_resi) : ''; ?>
<?php if ($eksp || $resi || !empty($order->shipping_note)): ?>
<div class="box">
  <strong>Pengiriman</strong><br>
  <?php if ($eksp): ?><span class="muted">Ekspedisi:</span> <?= html_escape($eksp) ?><br><?php endif; ?>
  <?php if ($resi): ?><span class="muted">No. Resi:</span> <?= html_escape($resi) ?><br><?php endif; ?>
  <?php if (!empty($order->shipping_note)): ?><span class="muted">Catatan:</span> <?= html_escape($order->shipping_note) ?><?php endif; ?>
</div>
<?php endif; ?>
<?php if (!empty($returns)): ?>
<div class="retur">
  <strong>Retur</strong>
  <table class="items" style="margin-top:2mm;">
    <thead><tr><th>No. Retur</th><th>Jenis</th><th class="r">Qty</th><th class="r">Nominal</th><th>Tanggal</th></tr></thead>
    <tbody>
    <?php foreach ($returns as $r): ?>
      <tr>
        <td><?= html_escape($r->return_no) ?></td>
        <td><?= $r->type === 'refund_dana' ? 'Refund dana' : 'Tukar ukuran' ?></td>
        <td class="r"><?= (int)$r->qty ?></td>
        <td class="r"><?= ((float)$r->amount > 0) ? rupiah($r->amount) : '-' ?></td>
        <td><?= date('d/m/Y H:i', strtotime($r->created_at)) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<?php $this->load->view('partials/blok_tanda_tangan'); ?>
<div class="foot">Dokumen ini dicetak dari sistem <?= html_escape(site('name')) ?> pada <?= date('d/m/Y H:i') ?>. Simpan sebagai bukti transaksi.</div>
</div>
<script>setTimeout(function(){ window.print(); }, 300);</script>
</body>
</html>

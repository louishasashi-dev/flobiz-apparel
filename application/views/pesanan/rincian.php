<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= html_escape($title) ?></title>
<?php foreach ($meta as $m): ?>
<meta <?= isset($m['property']) ? 'property="'.html_escape($m['property']).'"' : 'name="'.html_escape($m['name']).'"' ?> content="<?= html_escape($m['content']) ?>">
<?php endforeach; ?>
<style>
@import url("<?= base_url('assets/css/style.css') ?>");
* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; }
body {
  padding-bottom: 0 !important;
  background: #0c0e12 radial-gradient(900px 360px at 80% -10%, rgba(229,37,42,.10), transparent 60%) !important;
}
.sheet { width: 100%; max-width: 720px; margin: 24px auto 32px; padding: 0 16px; }
.card { background: var(--ink-2, #111317); border: 1px solid var(--line, #282b32); padding: 24px; }
.brand { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
.brand img { display: block; width: auto; height: 48px; }
.brand-name { font-size: 16px; font-weight: 800; letter-spacing: .02em; }
h1 { margin: 0 0 6px; font-size: 22px; line-height: 1.25; }
.code { font-size: 18px; font-weight: 800; color: #ffb300; overflow-wrap: anywhere; }
.date { margin-top: 3px; font-size: 12px; color: #8b93a1; }
.meta { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 18px; margin: 18px 0 0; }
.meta-label { margin-bottom: 3px; font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #8b93a1; }
.meta-value { font-size: 14px; font-weight: 700; color: #e2e8f0; overflow-wrap: anywhere; }
.status { display: inline-block; border: 1px solid rgba(255,179,0,.35); background: rgba(255,179,0,.10); padding: 2px 8px; font-size: 11px; font-weight: 800; color: #ffb300; }
.section-title { margin: 24px 0 10px; font-size: 13px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #ffb300; }
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 13px; }
th, td { padding: 9px 6px; border-bottom: 1px solid #282b32; text-align: left; vertical-align: top; }
th { font-size: 10px; letter-spacing: .06em; text-transform: uppercase; color: #8b93a1; }
.num { text-align: right; white-space: nowrap; }
.items-mobile { display: none; }
.item-row { padding: 10px 0; border-bottom: 1px solid #282b32; }
.item-name { font-weight: 700; overflow-wrap: anywhere; }
.item-meta { margin-top: 3px; font-size: 12px; color: #8b93a1; }
.item-sub { margin-top: 4px; font-weight: 800; color: #ffb300; }
.summary { max-width: 320px; margin: 16px 0 0 auto; font-size: 13px; }
.sum-line { display: flex; justify-content: space-between; gap: 16px; padding: 3px 0; }
.sum-line span:last-child { text-align: right; white-space: nowrap; }
.sum-total { margin-top: 8px; padding-top: 10px; border-top: 1px solid #282b32; font-size: 18px; font-weight: 800; color: #ffb300; }
.print-row { margin-top: 22px; text-align: center; }
.print-btn { border: 0; background: #e5252a; color: #fff; cursor: pointer; padding: 11px 20px; font-family: inherit; font-size: 12px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
.contact { margin-top: 24px; text-align: center; font-size: 11px; line-height: 1.6; color: #8b93a1; }
.returns { margin-top: 24px; }
@media (max-width: 599px) {
  .sheet { margin-top: 14px; padding: 0 12px; }
  .card { padding: 18px; }
  .meta { grid-template-columns: 1fr; gap: 10px; }
  .items-table { display: none; }
  .items-mobile { display: block; }
  .summary { max-width: none; }
}
@media print {
  @page { margin: 12mm; }
  body { background: #fff !important; color: #111 !important; padding: 0 !important; }
  .sheet { max-width: none; margin: 0; padding: 0; }
  .card { background: #fff; border: 0; padding: 0; }
  .brand-name, h1, .code, .meta-value, .item-name, .item-sub, .sum-total { color: #111 !important; }
  .date, .meta-label, th, .item-meta, .contact { color: #555 !important; }
  th, td, .item-row { border-color: #ddd !important; }
  .meta { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
  .items-table { display: table !important; }
  .items-mobile { display: none !important; }
  .no-print { display: none !important; }
}
</style>
</head>
<body>
<main class="sheet">
  <div class="card">
    <div class="brand">
      <img src="<?= base_url('assets/img/logo/flobiz-logo-all.png') ?>" alt="Flobiz Apparel">
      <div class="brand-name">Flobiz Apparel</div>
    </div>

    <h1>Rincian Pesanan</h1>
    <div class="code"><?= html_escape($order->code) ?></div>
    <div class="date"><?= date('d M Y H:i', strtotime($order->created_at)) ?></div>

    <div class="meta">
      <div><div class="meta-label">Nama Pelanggan</div><div class="meta-value"><?= html_escape($order->customer_name) ?></div></div>
      <div><div class="meta-label">Status</div><div class="meta-value"><span class="status"><?= html_escape(status_label($order->status)[0]) ?></span></div></div>
      <div><div class="meta-label">Jenis Pesanan</div><div class="meta-value"><?= html_escape(order_type_label($order->order_type)) ?></div></div>
      <div><div class="meta-label">Metode Pembayaran</div><div class="meta-value"><?= html_escape(payment_label($order->payment_method, $order->order_type)) ?></div></div>
    </div>

    <?php if ($order->order_type === 'delivery'): ?>
      <?php $alamat_wilayah = implode(', ', array_filter(array($order->address_district, $order->address_city, $order->address_province), 'strlen')); ?>
      <div class="section-title">Alamat Pengiriman</div>
      <div class="meta" style="margin-top:0">
        <div><div class="meta-label">Penerima</div><div class="meta-value"><?= html_escape($order->customer_name) ?><?php if ($order->phone !== ''): ?> (<?= html_escape($order->phone) ?>)<?php endif; ?></div></div>
        <div><div class="meta-label">Alamat</div><div class="meta-value"><?= nl2br(html_escape($order->address)) ?></div></div>
        <?php if ($alamat_wilayah !== ''): ?>
          <div><div class="meta-label">Wilayah</div><div class="meta-value"><?= html_escape($alamat_wilayah) ?></div></div>
        <?php endif; ?>
        <?php if ($order->ekspedisi_nama !== ''): ?>
          <div><div class="meta-label">Ekspedisi</div><div class="meta-value"><?= html_escape($order->ekspedisi_nama) ?></div></div>
        <?php endif; ?>
        <?php if ($order->ekspedisi_nama !== '' && $order->no_resi !== ''): ?>
          <div><div class="meta-label">No. resi</div><div class="meta-value"><?= html_escape($order->no_resi) ?></div></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($order->notes)): ?>
      <div class="section-title">Catatan</div>
      <div class="meta" style="margin-top:0">
        <div style="grid-column:1/-1"><div class="meta-value"><?= nl2br(html_escape($order->notes)) ?></div></div>
      </div>
    <?php endif; ?>

    <div class="section-title">Item Pesanan</div>
    <div class="table-wrap">
      <table class="items-table">
        <thead>
          <tr><th>Produk</th><th>Ukuran</th><th class="num">Qty</th><th class="num">Harga</th><th class="num">Subtotal</th></tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <tr>
              <td><?= html_escape($item->product_name) ?></td>
              <td><?= html_escape($item->size) ?></td>
              <td class="num"><?= (int) $item->qty ?></td>
              <td class="num"><?= rupiah($item->price) ?></td>
              <td class="num"><?= rupiah($item->subtotal) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="items-mobile">
      <?php foreach ($items as $item): ?>
        <div class="item-row">
          <div class="item-name"><?= html_escape($item->product_name) ?></div>
          <div class="item-meta">Ukuran <?= html_escape($item->size) ?> &middot; <?= (int) $item->qty ?> &times; <?= rupiah($item->price) ?></div>
          <div class="item-sub">Subtotal <?= rupiah($item->subtotal) ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="summary">
      <div class="sum-line"><span>Subtotal</span><span><?= rupiah($order->subtotal) ?></span></div>
      <div class="sum-line"><span>Biaya layanan</span><span><?= rupiah($order->base_fee) ?></span></div>
      <div class="sum-line"><span>Ongkir</span><span><?= rupiah($order->delivery_fee) ?></span></div>
      <?php if ($order->discount > 0): ?>
        <div class="sum-line"><span>Diskon pesanan pertama</span><span>- <?= rupiah($order->discount) ?></span></div>
      <?php endif; ?>
      <div class="sum-line sum-total"><span>Total</span><span><?= rupiah($order->total) ?></span></div>
    </div>

    <?php if (!empty($returns)): ?>
      <div class="returns">
        <div class="section-title">Riwayat Retur</div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>No. Retur</th><th>Tipe</th><th>Item</th><th class="num">Qty</th><th class="num">Refund</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
              <?php foreach ($returns as $retur): ?>
                <?php
                $size = (string) $retur->size_from;
                if ($retur->type === 'tukar_ukuran') {
                  $size .= ' → '.$retur->size_to;
                }
                ?>
                <tr>
                  <td><?= html_escape($retur->return_no) ?></td>
                  <td><?= $retur->type === 'refund_dana' ? 'Refund Dana' : 'Tukar Ukuran' ?></td>
                  <td><?= html_escape($retur->product_name) ?> <span>(<?= html_escape($size) ?>)</span></td>
                  <td class="num"><?= (int) $retur->qty ?></td>
                  <td class="num"><?= $retur->type === 'refund_dana' ? rupiah($retur->amount) : '-' ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($retur->created_at)) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <div class="print-row no-print">
      <button type="button" class="print-btn" onclick="window.print()">Simpan / Cetak</button>
    </div>

    <div class="contact">
      <?= html_escape(site('name')) ?> &middot; <?= html_escape(site('phone')) ?><br>
      <?= html_escape(site('address')) ?>
    </div>
  </div>
</main>
</body>
</html>

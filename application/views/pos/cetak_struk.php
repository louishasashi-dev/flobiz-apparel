<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= html_escape($title) ?></title>
<link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
<style>
  @page { size: <?= (int) $paper ?>mm auto; margin: 0; }
  * { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; background: #e5e7eb; color: #111; }
  body {
    font-family: "Courier New", Courier, monospace;
    font-size: 12px;
    line-height: 1.35;
  }
  .no-print {
    max-width: <?= (int) $paper ?>mm;
    margin: 10px auto 8px;
    padding: 8px 10px;
    background: #0e1015;
    color: #fcd34d;
    font-family: Arial, sans-serif;
    font-size: 12px;
  }
  .no-print button {
    margin-top: 6px;
    padding: 6px 10px;
    border: 0;
    background: #fcd34d;
    color: #12100a;
    font-weight: 700;
    cursor: pointer;
  }
  .receipt {
    width: <?= (int) $paper === 58 ? '50mm' : '72mm' ?>;
    max-width: 100%;
    margin: 0 auto;
    padding: 4mm;
    background: #fff;
    overflow: hidden;
  }
  .receipt * { box-sizing: border-box; max-width: 100%; }
  .center { text-align: center; }
  .right { text-align: right; }
  .bold { font-weight: 700; }
  .store {
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  .muted { color: #555; }
  .line { border-top: 1px dashed #333; margin: 6px 0; }
  .double { border-top: 3px double #222; margin: 6px 0; }
  .item { padding: 2px 0; }
  .item-name { overflow-wrap: anywhere; word-break: break-word; }
  .row-between {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 6px;
  }
  .row-left { flex: 1 1 auto; min-width: 0; overflow-wrap: anywhere; word-break: break-word; }
  .row-right { flex: 0 0 auto; text-align: right; white-space: nowrap; }
  .row-label { flex: 0 0 auto; white-space: nowrap; }
  .row-value { flex: 1 1 auto; min-width: 0; text-align: right; overflow-wrap: anywhere; word-break: break-word; }
  .row-value.money { white-space: nowrap; overflow-wrap: normal; word-break: normal; }
  .total-row { padding-top: 4px; font-size: 13px; }
  .footer { margin-top: 8px; }
  @media print {
    html, body { background: #fff; }
    body { width: <?= (int) $paper === 58 ? '50mm' : '72mm' ?>; margin: 0 auto; padding: 4mm; }
    .no-print { display: none !important; }
    .receipt { width: auto; margin: 0; padding: 0; background: #fff; overflow: visible; }
  }
</style>
</head>
<body class="<?= (int) $paper === 80 ? 'paper-80' : '' ?>">
  <div class="no-print">
    Struk <?= (int) $paper ?>mm &mdash; jendela cetak akan terbuka otomatis.
    <br><button type="button" onclick="window.print()">Cetak Ulang</button>
  </div>

  <div class="receipt">
    <div class="center store"><?= html_escape(site('name')) ?></div>
    <div class="center muted"><?= html_escape(site('tagline')) ?></div>
    <div class="center muted"><?= html_escape(site('address')) ?></div>
    <div class="center muted">Telp <?= html_escape(site('phone')) ?></div>

    <div class="line"></div>
    <div class="center bold"><?= html_escape($order->code) ?></div>
    <div class="center muted"><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></div>
    <div class="center muted">Kasir: POS Flobiz</div>
    <div class="line"></div>

    <?php foreach ($items as $item): ?>
      <div class="item">
        <div class="item-name bold"><?= html_escape($item->product_name) ?></div>
        <div class="row-between muted">
          <span class="row-left"><?= html_escape($item->size) ?> <?= (int) $item->qty ?> x <?= number_format((int) $item->price, 0, ',', '.') ?></span>
          <span class="row-right"><?= number_format((int) $item->subtotal, 0, ',', '.') ?></span>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="line"></div>
    <div class="row-between"><span class="row-label">Subtotal</span><span class="row-value money">Rp <?= number_format((int) $order->items_total, 0, ',', '.') ?></span></div>
    <?php if ((int) $order->base_fee > 0): ?>
      <div class="row-between"><span class="row-label">Biaya layanan</span><span class="row-value money">Rp <?= number_format((int) $order->base_fee, 0, ',', '.') ?></span></div>
    <?php endif; ?>
    <?php if ((int) $order->delivery_fee > 0): ?>
      <div class="row-between"><span class="row-label">Ongkir</span><span class="row-value money">Rp <?= number_format((int) $order->delivery_fee, 0, ',', '.') ?></span></div>
    <?php endif; ?>
    <?php if ((int) $order->discount > 0): ?>
      <div class="row-between"><span class="row-label">Diskon</span><span class="row-value money">-Rp <?= number_format((int) $order->discount, 0, ',', '.') ?></span></div>
    <?php endif; ?>

    <div class="double"></div>
    <div class="row-between total-row bold"><span class="row-label">TOTAL</span><span class="row-value money">Rp <?= number_format((int) $order->total, 0, ',', '.') ?></span></div>
    <div class="double"></div>

    <div class="row-between"><span class="row-label muted">Pembeli</span><span class="row-value"><?= html_escape($order->customer_name) ?></span></div>
    <div class="row-between"><span class="row-label muted">No. HP</span><span class="row-value"><?= html_escape($order->phone) ?></span></div>
    <div class="row-between"><span class="row-label muted">Jenis</span><span class="row-value"><?= html_escape(order_type_label($order->order_type)) ?></span></div>
    <div class="row-between"><span class="row-label muted">Bayar</span><span class="row-value"><?= html_escape(payment_label($order->payment_method, $order->order_type)) ?></span></div>
    <?php if (!empty($order->notes)): ?>
      <div class="muted" style="margin-top:4px">Catatan:</div>
      <div style="overflow-wrap:anywhere;word-break:break-word;"><?= nl2br(html_escape($order->notes)) ?></div>
    <?php endif; ?>

    <?php if ($order->order_type === 'delivery'): ?>
      <?php $alamat_wilayah = implode(', ', array_filter(array($order->address_district, $order->address_city, $order->address_province), 'strlen')); ?>
      <div class="line"></div>
      <div class="bold">ALAMAT PENGIRIMAN</div>
      <div style="overflow-wrap:anywhere;word-break:break-word;"><?= html_escape($order->customer_name) ?> (<?= html_escape($order->phone) ?>)</div>
      <div style="overflow-wrap:anywhere;word-break:break-word;"><?= nl2br(html_escape($order->address)) ?></div>
      <?php if ($alamat_wilayah !== ''): ?>
        <div class="muted" style="overflow-wrap:anywhere;word-break:break-word;"><?= html_escape($alamat_wilayah) ?></div>
      <?php endif; ?>
    <?php endif; ?>

    <div class="footer center">
      <div>Terima kasih telah berbelanja.</div>
      <div class="muted">Barang yang sudah dibeli tidak dapat ditukar.</div>
      <div class="muted">Cetak: <?= date('d/m/Y H:i', strtotime($printed_at)) ?></div>
    </div>
  </div>

  <script>
    window.addEventListener('load', function () {
      setTimeout(function () { window.print(); }, 300);
    });
  </script>
</body>
</html>

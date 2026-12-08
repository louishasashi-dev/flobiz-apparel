<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3"><?php $this->load->view('akun/_nav'); ?></aside>
    <div class="col-lg-9">
      <h3 class="section-title mb-4">Order Tracking</h3>
      <div class="panel p-4">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="brand-font mb-0"><?= html_escape($order->code) ?></h5><?= status_badge($order->status) ?>
        </div>
        <div class="text-muted small mb-3"><?= date('d M Y H:i', strtotime($order->created_at)) ?> &bull; <?= html_escape(order_type_label($order->order_type)) ?></div>
        <?php $this->load->view('pesanan/_tracker', array('order' => $order)); ?>
        <?php if ($order->order_type === 'delivery'): ?>
          <?php $alamat_wilayah = implode(', ', array_filter(array($order->address_district, $order->address_city, $order->address_province), 'strlen')); ?>
          <div class="mt-3 small">
            <div class="text-muted text-uppercase fw-semibold" style="font-size:.72rem">Alamat Pengiriman</div>
            <div><?= html_escape($order->customer_name) ?><?php if (!empty($order->phone)): ?> (<?= html_escape($order->phone) ?>)<?php endif; ?></div>
            <div><?= nl2br(html_escape($order->address)) ?></div>
            <?php if ($alamat_wilayah !== ''): ?><div class="text-muted"><?= html_escape($alamat_wilayah) ?></div><?php endif; ?>
            <?php if (ekspedisi_nama($order) !== NULL): ?><div class="text-muted">Ekspedisi: <?= html_escape(ekspedisi_nama($order)) ?></div><?php endif; ?>
            <?php if (ekspedisi_nama($order) !== NULL && !empty($order->no_resi)): ?><div class="text-muted">No. resi: <?= html_escape($order->no_resi) ?></div><?php endif; ?>
          </div>
        <?php elseif ($order->address): ?>
          <div class="mt-3 small"><i class="bi bi-geo-alt text-brand"></i> <?= nl2br(html_escape($order->address)) ?></div>
        <?php endif; ?>
        <?php if (!empty($order->notes)): ?>
          <div class="mt-3 small">
            <div class="text-muted text-uppercase fw-semibold" style="font-size:.72rem">Catatan</div>
            <div><?= nl2br(html_escape($order->notes)) ?></div>
          </div>
        <?php endif; ?>
        <hr>
        <?php $this->load->view('pesanan/_summary', array('order' => $order, 'items' => $items)); ?>
        <div class="mt-3 small text-muted">Pembayaran: <?= html_escape(payment_label($order->payment_method, $order->order_type)) ?><?php if ((int) $order->points_awarded > 0): ?> &bull; <span class="text-brand">+<?= (int) $order->points_awarded ?> poin</span><?php endif; ?></div>
      </div>
      <?php if (!empty($returns)): ?>
        <div class="panel p-4 mt-4">
          <h5 class="brand-font mb-3">Riwayat Retur</h5>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
              <thead class="table-light"><tr><th>No. Retur</th><th>Tipe</th><th>Item</th><th class="text-end">Qty</th><th class="text-end">Refund</th><th>Tanggal</th></tr></thead>
              <tbody>
                <?php foreach ($returns as $retur): ?>
                  <?php
                  $size = (string) $retur->size_from;
                  if ($retur->type === 'tukar_ukuran') {
                    $size .= ' → '.$retur->size_to;
                  }
                  ?>
                  <tr>
                    <td class="font-monospace small"><?= html_escape($retur->return_no) ?></td>
                    <td><span class="badge bg-<?= $retur->type === 'refund_dana' ? 'danger' : 'warning' ?>"><?= $retur->type === 'refund_dana' ? 'Refund Dana' : 'Tukar Ukuran' ?></span></td>
                    <td class="small"><?= html_escape($retur->product_name) ?> <span class="text-muted">(<?= html_escape($size) ?>)</span></td>
                    <td class="text-end small"><?= (int) $retur->qty ?></td>
                    <td class="text-end small"><?= $retur->type === 'refund_dana' ? rupiah($retur->amount) : '-' ?></td>
                    <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($retur->created_at)) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>
      <a href="<?= site_url('akun/pesanan') ?>" class="btn btn-link mt-2">&larr; Semua pesanan</a>
    </div>
  </div>
</div>

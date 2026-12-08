<div class="container" style="max-width:760px">
  <h3 class="section-title mb-4">Lacak Pesanan</h3>
  <?= validation_errors('<div class="alert alert-danger py-2">', '</div>') ?>
  <?php if (!empty($throttle_message)): ?><div class="alert alert-danger"><?= html_escape($throttle_message) ?></div><?php elseif (!empty($not_found)): ?><div class="alert alert-danger">Pesanan tidak ditemukan. Periksa kode pesanan dan nomor telepon.</div><?php endif; ?>
  <?= form_open('cek-pesanan', array('class' => 'panel p-4 mb-4')) ?>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Kode Pesanan</label><input type="text" name="code" class="form-control" placeholder="INV-250101-ABC123" value="<?= set_value('code') ?>" required></div>
      <div class="col-md-6"><label class="form-label">No. Telepon saat memesan</label><input type="text" name="phone" class="form-control" value="<?= set_value('phone') ?>" required></div>
    </div>
    <button class="btn btn-brand mt-3"><i class="bi bi-search"></i> Lacak</button>
  <?= form_close() ?>

  <?php if ($order): ?>
  <div class="panel p-4">
    <div class="d-flex justify-content-between align-items-center">
      <h5 class="brand-font mb-0"><?= html_escape($order->code) ?></h5><?= status_badge($order->status) ?>
    </div>
    <div class="text-muted small mb-3"><?= date('d M Y H:i', strtotime($order->created_at)) ?> &bull; a.n. <?= html_escape($order->customer_name) ?></div>
    <?php $this->load->view('pesanan/_tracker', array('order' => $order)); ?>
    <hr>
    <p class="mb-2"><i class="bi bi-bag-check text-brand"></i> <?= html_escape(order_type_label($order->order_type)) ?></p>
    <p class="mb-2"><i class="bi bi-credit-card text-brand"></i> <?= html_escape(payment_label($order->payment_method, $order->order_type)) ?></p>
    <?php if ($order->order_type === 'delivery'): ?>
      <?php $alamat_wilayah = implode(', ', array_filter(array($order->address_district, $order->address_city, $order->address_province), 'strlen')); ?>
      <div class="mb-3 small">
        <div class="text-muted text-uppercase fw-semibold" style="font-size:.72rem">Alamat Pengiriman</div>
        <div><?= html_escape($order->customer_name) ?></div>
        <div><?= nl2br(html_escape($order->address)) ?></div>
        <?php if ($alamat_wilayah !== ''): ?><div class="text-muted"><?= html_escape($alamat_wilayah) ?></div><?php endif; ?>
        <?php if (ekspedisi_nama($order) !== NULL): ?><div class="text-muted">Ekspedisi: <?= html_escape(ekspedisi_nama($order)) ?></div><?php endif; ?>
        <?php if (ekspedisi_nama($order) !== NULL && !empty($order->no_resi)): ?><div class="text-muted">No. resi: <?= html_escape($order->no_resi) ?></div><?php endif; ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($order->notes)): ?>
      <div class="mb-3 small">
        <div class="text-muted text-uppercase fw-semibold" style="font-size:.72rem">Catatan</div>
        <div><?= nl2br(html_escape($order->notes)) ?></div>
      </div>
    <?php endif; ?>
    <?php $this->load->view('pesanan/_summary', array('order' => $order, 'items' => $items)); ?>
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
  </div>
  <?php endif; ?>
</div>

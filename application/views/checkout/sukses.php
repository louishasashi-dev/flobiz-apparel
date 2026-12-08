<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="text-center mb-4">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width:64px;height:64px;background:#198754;color:#fff;font-size:32px;">&#10003;</div>
        <h1 class="h3 mb-2">Pesanan Berhasil</h1>
        <p class="text-muted mb-0">Simpan rincian pesanan Anda. Status pesanan dapat dipantau lewat halaman lacak.</p>
      </div>

      <div class="card border-0 shadow-sm rounded-0 mb-4">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between border-bottom pb-3 mb-4">
            <div>
              <div class="small text-muted text-uppercase">Kode Pesanan</div>
              <div class="fs-4 fw-bold text-primary"><?= html_escape($order->code) ?></div>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-outline-secondary rounded-0" href="<?= site_url('cek-pesanan') ?>">Lacak Pesanan</a>
              <?php $rincian_link = rincian_url($order); ?>
              <?php if ($rincian_link !== ''): ?>
                <a class="btn btn-primary rounded-0" href="<?= html_escape($rincian_link) ?>">Simpan / Cetak Rincian Pesanan</a>
              <?php endif; ?>
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-sm-6">
              <div class="small text-muted text-uppercase">Nama Pelanggan</div>
              <div class="fw-semibold"><?= html_escape($order->customer_name) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="small text-muted text-uppercase">Tanggal</div>
              <div class="fw-semibold"><?= date('d M Y H:i', strtotime($order->created_at)) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="small text-muted text-uppercase">Jenis Pesanan</div>
              <div class="fw-semibold"><?= html_escape(order_type_label($order->order_type)) ?></div>
            </div>
            <div class="col-sm-6">
              <div class="small text-muted text-uppercase">Pembayaran</div>
              <div class="fw-semibold"><?= html_escape(payment_label($order->payment_method, $order->order_type)) ?></div>
            </div>
          </div>

          <?php if ($order->order_type === 'delivery'): ?>
            <?php $alamat_wilayah = implode(', ', array_filter(array($order->address_district, $order->address_city, $order->address_province), 'strlen')); ?>
            <div class="border rounded-0 p-3 mb-4">
              <div class="small text-muted text-uppercase mb-2">Alamat Pengiriman</div>
              <div class="fw-semibold"><?= html_escape($order->customer_name) ?><?php if (!empty($order->phone)): ?> (<?= html_escape($order->phone) ?>)<?php endif; ?></div>
              <div><?= nl2br(html_escape($order->address)) ?></div>
              <?php if ($alamat_wilayah !== ''): ?>
                <div class="text-muted small"><?= html_escape($alamat_wilayah) ?></div>
              <?php endif; ?>
              <?php if (ekspedisi_nama($order) !== NULL): ?>
                <div class="text-muted small">Ekspedisi: <?= html_escape(ekspedisi_nama($order)) ?></div>
              <?php endif; ?>
              <?php if (ekspedisi_nama($order) !== NULL && !empty($order->no_resi)): ?>
                <div class="text-muted small">No. resi: <?= html_escape($order->no_resi) ?></div>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php if (!empty($order->notes)): ?>
            <div class="border rounded-0 p-3 mb-4">
              <div class="small text-muted text-uppercase mb-2">Catatan</div>
              <div><?= nl2br(html_escape($order->notes)) ?></div>
            </div>
          <?php endif; ?>

          <h2 class="h6 mb-3">Item Pesanan</h2>
          <div class="table-responsive mb-4">
            <table class="table align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Produk</th>
                  <th class="text-center">Qty</th>
                  <th class="text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($items as $item): ?>
                  <tr>
                    <td class="fw-semibold"><?= html_escape(item_label($item)) ?></td>
                    <td class="text-center"><?= (int) $item->qty ?></td>
                    <td class="text-end"><?= rupiah($item->subtotal) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="ms-auto border-top pt-3" style="max-width:320px;">
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span><?= rupiah($order->items_total) ?></span></div>
            <?php if ((int) $order->base_fee > 0): ?><div class="d-flex justify-content-between mb-2"><span class="text-muted">Biaya layanan</span><span><?= rupiah($order->base_fee) ?></span></div><?php endif; ?>
            <?php if ((int) $order->delivery_fee > 0): ?><div class="d-flex justify-content-between mb-2"><span class="text-muted">Ongkir</span><span><?= rupiah($order->delivery_fee) ?></span></div><?php endif; ?>
            <?php if ((int) $order->discount > 0): ?><div class="d-flex justify-content-between mb-2 text-success"><span>Diskon pesanan pertama</span><span>- <?= rupiah($order->discount) ?></span></div><?php endif; ?>
            <div class="d-flex justify-content-between mb-2"><span class="fw-bold">Total</span><span class="fw-bold"><?= rupiah($order->total) ?></span></div>
          </div>
        </div>
      </div>

      <?php if ($order->order_type !== 'instore'): ?>
        <div class="alert alert-info rounded-0 small mb-4">
          Metode pembayaran: <?= html_escape(payment_label($order->payment_method, $order->order_type)) ?>. Petugas akan memproses pesanan Anda.
        </div>
      <?php endif; ?>

      <div class="card border-0 shadow-sm rounded-0 mb-4">
        <div class="card-body p-4" style="background:#f8fafc;">
          <h2 class="h6 mb-4 fw-black">Order Tracking</h2>
          <div class="webflow-tracker-wrapper">
            <?php $steps = tracker_steps($order->status, $order->order_type); ?>
            <?php foreach ($steps as $s): ?>
              <div class="wf-step <?= $s[2] ?>">
                <div class="wf-icon"><i class="bi <?= $s[1] ?>"></i></div>
                <div class="wf-label"><?= html_escape($s[0]) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-success rounded-0" href="<?= site_url('produk') ?>">Pesan Lagi</a>
        <?php if (!empty($order->user_id) && (int) $this->session->userdata('user_id') === (int) $order->user_id): ?>
          <a class="btn btn-outline-primary rounded-0" href="<?= site_url('akun/pesanan') ?>">Lihat di Akun</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

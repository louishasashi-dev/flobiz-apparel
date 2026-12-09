<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3"><?php $this->load->view('akun/_nav'); ?></aside>
    <div class="col-lg-9">
      <h3 class="section-title mb-4">Profil Saya</h3>
      <div class="panel p-4">
        <?= validation_errors('<div class="alert alert-danger py-2 mb-2">', '</div>') ?>
        <?= form_open('akun') ?>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input type="text" name="name" class="form-control" value="<?= set_value('name', $me->name) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Username</label><input type="text" class="form-control" value="<?= html_escape($me->username) ?>" disabled><div class="form-text">Username dipakai untuk login.</div></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" value="<?= html_escape($me->email) ?>" disabled><div class="form-text">Email dibuat otomatis dan dipakai sebagai login cadangan.</div></div>
            <div class="col-md-6"><label class="form-label">No. WhatsApp</label><input type="text" name="phone" class="form-control" value="<?= set_value('phone', $me->phone) ?>" required></div>
            <div class="col-12">
              <?php $this->load->view('partials/form_alamat', array(
                'wilayah_json' => $wilayah_json,
                'alamat' => $me,
                'alamat_mode' => $alamat_mode,
              )); ?>
            </div>
          </div>
          <div class="mt-4 d-flex gap-2"><button class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button></div>
        <?= form_close() ?>
      </div>
      <div class="row g-3 mt-1">
        <div class="col-sm-6"><div class="panel p-3 text-center"><div class="text-muted small">Total Pesanan</div><div class="fs-3 price"><?= (int) $orders_total ?></div></div></div>
        <div class="col-sm-6"><div class="panel p-3 text-center"><div class="text-muted small">Poin Rewards</div><div class="fs-3 price"><?= (int) $me->points ?></div></div></div>
      </div>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/js/alamat.js') . '?v=' . @filemtime(FCPATH . 'assets/js/alamat.js') ?>"></script>

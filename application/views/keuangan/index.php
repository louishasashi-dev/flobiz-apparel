<?php
$active = 'keuangan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_keuangan', array('tab_active' => 'rekening'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Keuangan</h1>
    <p class="mt-1 text-xs text-slate-500">Rekening kas dan bank beserta saldo berjalan dari buku kas.</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Kas</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($total_kas) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Bank</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($total_bank) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Kas + Bank</div>
    <div class="mt-1 text-xl font-black text-[#ffb300]"><?= rupiah($total_kas + $total_bank) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Saldo berjalan rekening aktif</div>
  </div>
</div>

<div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200"><?= $edit_rekening ? 'Ubah Rekening' : 'Tambah Rekening' ?></h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Rekening tidak bisa dihapus, hanya dinonaktifkan.</p>
      </div>
      <?php if ($edit_rekening): ?><a href="<?= site_url('keuangan') ?>" class="text-xs font-bold text-slate-400 hover:text-white">Batal edit</a><?php endif; ?>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('keuangan/simpan_rekening') ?>" class="grid grid-cols-1 gap-3">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <input type="hidden" name="id" value="<?= $edit_rekening ? (int) $edit_rekening->id : 0 ?>">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nama *</label>
          <input name="nama" required maxlength="100" value="<?= html_escape($edit_rekening ? $edit_rekening->nama : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Contoh: BCA Operasional">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis *</label>
          <select name="jenis" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php $jenis_edit = $edit_rekening ? (string) $edit_rekening->jenis : 'kas'; ?>
            <option value="kas" <?= $jenis_edit === 'kas' ? 'selected' : '' ?>>Kas</option>
            <option value="bank" <?= $jenis_edit === 'bank' ? 'selected' : '' ?>>Bank</option>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Bank</label>
          <input name="bank" maxlength="60" value="<?= html_escape($edit_rekening ? (string) $edit_rekening->bank : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Hanya untuk jenis bank">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nomor Rekening</label>
          <input name="no_rekening" maxlength="40" value="<?= html_escape($edit_rekening ? (string) $edit_rekening->no_rekening : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Atas Nama</label>
          <input name="atas_nama" maxlength="100" value="<?= html_escape($edit_rekening ? (string) $edit_rekening->atas_nama : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Saldo Awal (Rp) *</label>
          <input name="saldo_awal" type="text" inputmode="numeric" autocomplete="off" data-rupiah required value="<?= $edit_rekening ? (int) $edit_rekening->saldo_awal : 0 ?>" <?= !empty($edit_rekening_bermutasi) ? 'readonly' : '' ?> class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70 <?= !empty($edit_rekening_bermutasi) ? 'opacity-60' : '' ?>">
          <?php if (!empty($edit_rekening_bermutasi)): ?><p class="mt-1 text-[10px] text-[#ffb300]">Saldo awal terkunci karena rekening sudah memiliki mutasi.</p><?php endif; ?>
        </div>
        <label class="inline-flex items-center gap-2 text-xs text-slate-300">
          <input type="checkbox" name="is_active" value="1" <?= (!$edit_rekening || (int) $edit_rekening->is_active === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-[#e5252a]">
          Aktif
        </label>
        <div>
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]"><?= $edit_rekening ? 'Simpan Perubahan' : 'Tambah Rekening' ?></button>
        </div>
      </form>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel xl:col-span-2">
    <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Daftar Rekening</h2>
        <p class="mt-0.5 text-[11px] text-slate-500"><?= count($rekening) ?> rekening terdaftar.</p>
      </div>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr><th class="px-4 py-3">Rekening</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Bank</th><th class="px-4 py-3">No. Rekening</th><th class="px-4 py-3 text-right">Saldo Awal</th><th class="px-4 py-3 text-right">Masuk</th><th class="px-4 py-3 text-right">Keluar</th><th class="px-4 py-3 text-right">Saldo Berjalan</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($rekening)): ?>
            <tr><td colspan="10" class="px-4 py-8 text-center text-slate-500">Belum ada rekening.</td></tr>
          <?php else: foreach ($rekening as $r): ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($r->nama) ?><div class="text-[10px] font-normal text-slate-500"><?= html_escape($r->atas_nama ? $r->atas_nama : '-') ?></div></td>
              <td class="px-4 py-3 text-slate-300"><?= $r->jenis === 'kas' ? 'Kas' : 'Bank' ?></td>
              <td class="px-4 py-3 text-slate-300"><?= html_escape($r->bank ? $r->bank : '-') ?></td>
              <td class="px-4 py-3 font-mono text-[11px] text-slate-400"><?= html_escape($r->no_rekening ? $r->no_rekening : '-') ?></td>
              <td class="px-4 py-3 text-right font-bold text-slate-100"><?= rupiah((int) $r->saldo_awal) ?></td>
              <td class="px-4 py-3 text-right text-emerald-300"><?= rupiah((int) $r->total_masuk) ?></td>
              <td class="px-4 py-3 text-right text-[#ff8a8e]"><?= rupiah((int) $r->total_keluar) ?></td>
              <td class="px-4 py-3 text-right font-black text-[#ffb300]"><?= rupiah((int) $r->saldo_berjalan) ?></td>
              <td class="px-4 py-3"><?php if ((int) $r->is_active === 1): ?><span class="rounded bg-[#10b981]/15 px-2 py-0.5 text-[10px] font-bold text-[#10b981]">Aktif</span><?php else: ?><span class="rounded bg-[#282b32] px-2 py-0.5 text-[10px] font-bold text-slate-400">Nonaktif</span><?php endif; ?></td>
              <td class="px-4 py-3">
                <div class="flex flex-wrap justify-end gap-2">
                  <a href="<?= site_url('keuangan?edit='.$r->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Edit</a>
                  <form method="post" action="<?= site_url('keuangan/nonaktif_rekening/'.$r->id) ?>" class="inline">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button class="inline-flex h-8 items-center rounded-xl border border-[#282b32] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]"><?= (int) $r->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php if (!empty($rekening_metode_ada)): ?>
<section class="mt-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Pemetaan Rekening Penjualan</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Pemasukan penjualan dicatat otomatis ke rekening metode bayar saat pesanan selesai. Baris * adalah cadangan bila metode tidak terpetakan.</p>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Metode Bayar</th><th class="px-4 py-3">Rekening</th><th class="px-4 py-3"></th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php
          $metode_label = array(
            'kasir' => 'Bayar di kasir',
            'cod' => 'COD (Bayar di tempat)',
            'qris' => 'QRIS / Transfer',
            'transfer' => 'Transfer',
            '*' => 'Default (cadangan)',
          );
          foreach ($metode_label as $metode => $label):
            $terpilih = isset($metode_map[$metode]) ? (int) $metode_map[$metode] : 0;
        ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($label) ?><div class="text-[10px] font-mono font-normal text-slate-500"><?= html_escape($metode) ?></div></td>
            <td class="px-4 py-3" colspan="2">
              <form method="post" action="<?= site_url('keuangan/simpan_metode') ?>" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                <input type="hidden" name="metode" value="<?= html_escape($metode) ?>">
                <select name="rekening_id" required class="h-9 min-w-[200px] rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
                  <option value="">- Pilih rekening aktif -</option>
                  <?php foreach ($rekening as $r): ?>
                    <?php if ((int) $r->is_active !== 1) { continue; } ?>
                    <option value="<?= (int) $r->id ?>" <?= $terpilih === (int) $r->id ? 'selected' : '' ?>><?= html_escape($r->nama) ?><?= (string) $r->jenis === 'kas' ? ' (kas)' : ' (bank)' ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Simpan</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>
<?php $this->load->view('obsidian/shell_close'); ?>

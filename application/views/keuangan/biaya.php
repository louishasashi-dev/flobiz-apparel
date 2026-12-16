<?php
$active = 'keuangan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_keuangan', array('tab_active' => 'biaya'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Biaya</h1>
    <p class="mt-1 text-xs text-slate-500">Catat biaya tetap dan variabel. Biaya tidak bisa diubah nominalnya; koreksi dengan hapus lalu catat ulang.</p>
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
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Biaya Tetap</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($total_tetap) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Biaya Variabel</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($total_variabel) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Periode</div>
    <div class="mt-1 text-xl font-black text-[#ffb300]"><?= rupiah($total_periode) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= html_escape($filter_dari ? $filter_dari : 'awal') ?> s/d <?= html_escape($filter_sampai ? $filter_sampai : 'sekarang') ?></div>
  </div>
</div>

<div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Catat Biaya</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Kode BY dibuat otomatis oleh server.</p>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('keuangan/catat_biaya') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal *</label>
          <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jumlah (Rp) *</label>
          <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="jumlah" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="0">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kategori *</label>
          <select name="kategori_id" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="">- Pilih kategori -</option>
            <?php foreach ($kategori_aktif as $k): ?>
              <option value="<?= (int) $k->id ?>"><?= html_escape($k->nama.' ('.$k->jenis.'/'.$k->pos.')') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Rekening *</label>
          <select name="rekening_id" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="">- Pilih rekening aktif -</option>
            <?php foreach ($rekening_aktif as $r): ?>
              <option value="<?= (int) $r->id ?>"><?= html_escape($r->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Catatan</label>
          <input name="catatan" maxlength="255" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Opsional">
        </div>
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nama Template</label>
          <input name="nama_template" maxlength="100" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Opsional. Isi bila isian ini ingin disimpan sebagai template.">
        </div>
        <div class="flex flex-wrap gap-2 sm:col-span-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Catat Biaya</button>
          <button type="submit" formaction="<?= site_url('keuangan/simpan_template') ?>" class="inline-flex h-10 items-center justify-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 hover:bg-[#22252b]">Simpan sebagai Template</button>
        </div>
      </form>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Master Kategori</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Kategori hanya bisa dinonaktifkan.</p>
      </div>
      <?php if ($edit_kategori): ?><a href="<?= site_url('keuangan/biaya') ?>" class="text-xs font-bold text-slate-400 hover:text-white">Batal edit</a><?php endif; ?>
    </div>
    <div class="border-b border-[#282b32] p-5">
      <form method="post" action="<?= site_url('keuangan/simpan_kategori') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <input type="hidden" name="id" value="<?= $edit_kategori ? (int) $edit_kategori->id : 0 ?>">
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nama *</label>
          <input name="nama" required maxlength="100" value="<?= html_escape($edit_kategori ? $edit_kategori->nama : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Contoh: Sewa Toko">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis *</label>
          <select name="jenis" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php $jk = $edit_kategori ? (string) $edit_kategori->jenis : 'tetap'; ?>
            <option value="tetap" <?= $jk === 'tetap' ? 'selected' : '' ?>>Tetap</option>
            <option value="variabel" <?= $jk === 'variabel' ? 'selected' : '' ?>>Variabel</option>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Pos *</label>
          <select name="pos" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php $pk = $edit_kategori ? (string) $edit_kategori->pos : 'umum'; ?>
            <?php foreach (array('umum', 'sales', 'marketing', 'produksi', 'bahan_baku') as $pos): ?>
              <option value="<?= $pos ?>" <?= $pk === $pos ? 'selected' : '' ?>><?= ucfirst($pos) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <label class="inline-flex items-center gap-2 text-xs text-slate-300 sm:col-span-2">
          <input type="checkbox" name="is_active" value="1" <?= (!$edit_kategori || (int) $edit_kategori->is_active === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-[#e5252a]">
          Aktif
        </label>
        <div class="sm:col-span-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]"><?= $edit_kategori ? 'Simpan Perubahan' : 'Tambah Kategori' ?></button>
        </div>
      </form>
    </div>
    <div class="max-h-72 overflow-y-auto">
      <table class="w-full text-left text-xs">
        <thead class="sticky top-0 border-b border-[#282b32] bg-[#0c0e12] text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Pos</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($kategori)): ?>
            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada kategori.</td></tr>
          <?php else: foreach ($kategori as $k): ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($k->nama) ?></td>
              <td class="px-4 py-3 text-slate-300"><?= $k->jenis === 'tetap' ? 'Tetap' : 'Variabel' ?></td>
              <td class="px-4 py-3 text-slate-300"><?= html_escape(ucfirst($k->pos)) ?></td>
              <td class="px-4 py-3"><?php if ((int) $k->is_active === 1): ?><span class="rounded bg-[#10b981]/15 px-2 py-0.5 text-[10px] font-bold text-[#10b981]">Aktif</span><?php else: ?><span class="rounded bg-[#282b32] px-2 py-0.5 text-[10px] font-bold text-slate-400">Nonaktif</span><?php endif; ?></td>
              <td class="px-4 py-3">
                <div class="flex flex-wrap justify-end gap-2">
                  <a href="<?= site_url('keuangan/biaya?edit_kategori='.$k->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Edit</a>
                  <form method="post" action="<?= site_url('keuangan/nonaktif_kategori/'.$k->id) ?>" class="inline">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button class="inline-flex h-8 items-center rounded-xl border border-[#282b32] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]"><?= (int) $k->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan' ?></button>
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

<section class="mt-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Template Biaya</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Template hanya mengisi form. Uang keluar tetap dicatat lewat tombol Catat Biaya.</p>
  </div>
  <?php if (!$template_siap): ?>
    <div class="px-5 py-6 text-xs text-slate-500">Tabel template_biaya belum tersedia. Jalankan migration 024_template_biaya.sql.</div>
  <?php elseif (empty($template)): ?>
    <div class="px-5 py-6 text-xs text-slate-500">Belum ada template. Isi form biaya, beri nama template, lalu simpan sebagai template.</div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Rekening</th><th class="px-4 py-3">Catatan</th><th class="px-4 py-3 text-right">Jumlah</th><th class="px-4 py-3">Bulan Ini</th><th class="px-4 py-3"></th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php foreach ($template as $t): ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($t->nama) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape($t->kategori_nama ? $t->kategori_nama : '(kategori terhapus)') ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape($t->rekening_nama ? $t->rekening_nama : '-') ?></td>
            <td class="px-4 py-3 text-slate-400"><?= html_escape($t->catatan ? $t->catatan : '-') ?></td>
            <td class="px-4 py-3 text-right font-bold text-slate-100"><?= rupiah((int) $t->jumlah) ?></td>
            <td class="px-4 py-3"><?php if ($t->bulan_ini): ?><span class="rounded bg-[#10b981]/15 px-2 py-0.5 text-[10px] font-bold text-[#10b981]">Sudah dicatat bulan ini</span><?php else: ?><span class="text-[10px] text-slate-500">Belum dicatat</span><?php endif; ?></td>
            <td class="px-4 py-3">
              <div class="flex flex-wrap justify-end gap-2">
                <button type="button" class="pakai-template inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]" data-jumlah="<?= (int) $t->jumlah ?>" data-kategori="<?= (int) $t->kategori_id ?>" data-rekening="<?= $t->rekening_id ? (int) $t->rekening_id : '' ?>" data-catatan="<?= html_escape($t->catatan ? $t->catatan : '') ?>">Pakai</button>
                <form method="post" action="<?= site_url('keuangan/hapus_template/'.$t->id) ?>" class="inline" onsubmit="return confirm('Hapus template ini?')">
                  <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                  <button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-[11px] font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>

<section class="mt-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="flex flex-wrap items-end justify-between gap-3 border-b border-[#282b32] px-5 py-4">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Daftar Biaya</h2>
      <p class="mt-0.5 text-[11px] text-slate-500"><?= count($rows) ?> baris pada periode terpilih.</p>
    </div>
    <form method="get" action="<?= site_url('keuangan/biaya') ?>" class="flex flex-wrap items-end gap-2">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Dari</label>
        <input type="date" name="dari" value="<?= html_escape($filter_dari) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Sampai</label>
        <input type="date" name="sampai" value="<?= html_escape($filter_sampai) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis</label>
        <select name="jenis" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <option value="">Semua</option>
          <option value="tetap" <?= $filter_jenis === 'tetap' ? 'selected' : '' ?>>Tetap</option>
          <option value="variabel" <?= $filter_jenis === 'variabel' ? 'selected' : '' ?>>Variabel</option>
        </select>
      </div>
      <button class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Filter</button>
    </form>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Rekening</th><th class="px-4 py-3">Catatan</th><th class="px-4 py-3 text-right">Jumlah</th><th class="px-4 py-3"></th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($rows)): ?>
          <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada biaya pada periode ini.</td></tr>
        <?php else: foreach ($rows as $b): ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 font-mono text-[11px] font-bold text-[#ffb300]"><?= html_escape($b->kode) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape(date('d/m/Y', strtotime($b->tanggal))) ?></td>
            <td class="px-4 py-3 text-slate-100"><?= html_escape($b->kategori_nama ? $b->kategori_nama : '(kategori terhapus)') ?><div class="text-[10px] text-slate-500"><?= html_escape($b->kategori_jenis ? $b->kategori_jenis : '-') ?> / <?= html_escape($b->kategori_pos ? $b->kategori_pos : '-') ?></div></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape($b->rekening_nama ? $b->rekening_nama : '-') ?></td>
            <td class="px-4 py-3 text-slate-400"><?= html_escape($b->catatan ? $b->catatan : '-') ?></td>
            <td class="px-4 py-3 text-right font-bold text-slate-100"><?= rupiah((int) $b->jumlah) ?></td>
            <td class="px-4 py-3 text-right">
              <form method="post" action="<?= site_url('keuangan/hapus_biaya/'.$b->id) ?>" class="inline" onsubmit="return confirm('Hapus biaya ini? Catat ulang bila perlu koreksi.')">
                <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                <button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-[11px] font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<script>
(function () {
  var form = document.querySelector('form[action="<?= site_url('keuangan/catat_biaya') ?>"]');
  if (!form) { return; }
  var isi = { jumlah: 'jumlah', kategori_id: 'kategori', rekening_id: 'rekening', catatan: 'catatan' };
  Array.prototype.forEach.call(document.querySelectorAll('.pakai-template'), function (btn) {
    btn.onclick = function () {
      form.elements['tanggal'].value = '<?= date('Y-m-d') ?>';
      for (var n in isi) { form.elements[n].value = btn.getAttribute('data-' + isi[n]); }
      form.scrollIntoView({ block: 'start' });
    };
  });
})();
</script>
<?php $this->load->view('obsidian/shell_close'); ?>

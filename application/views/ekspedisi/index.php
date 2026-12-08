<?php
$active = 'ekspedisi';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Ekspedisi</h1>
    <p class="mt-1 text-xs text-slate-500">Master ekspedisi pihak ketiga. Zona menentukan ekspedisi yang muncul saat mengisi resi pesanan delivery.</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Master Ekspedisi</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Instan untuk Jabodetabek, reguler untuk luar Jabodetabek.</p>
    </div>
    <?php if ($edit): ?><a href="<?= site_url('ekspedisi') ?>" class="text-xs font-bold text-slate-400 hover:text-white">Batal edit</a><?php endif; ?>
  </div>
  <div class="border-b border-[#282b32] p-5">
    <form method="post" action="<?= site_url('ekspedisi/simpan_ekspedisi') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <input type="hidden" name="id" value="<?= $edit ? (int) $edit->id : 0 ?>">
      <div class="xl:col-span-2">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nama *</label>
        <input name="nama" required maxlength="100" value="<?= html_escape($edit ? $edit->nama : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Contoh: JNE">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis *</label>
        <select name="jenis" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php $jenis_now = $edit ? $edit->jenis : 'reguler'; ?>
          <option value="instan" <?= $jenis_now === 'instan' ? 'selected' : '' ?>>Instan</option>
          <option value="reguler" <?= $jenis_now === 'reguler' ? 'selected' : '' ?>>Reguler</option>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Zona *</label>
        <select name="zona" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php $zona_now = $edit ? $edit->zona : 'semua'; ?>
          <option value="jabodetabek" <?= $zona_now === 'jabodetabek' ? 'selected' : '' ?>>Jabodetabek</option>
          <option value="luar" <?= $zona_now === 'luar' ? 'selected' : '' ?>>Luar Jabodetabek</option>
          <option value="semua" <?= $zona_now === 'semua' ? 'selected' : '' ?>>Semua</option>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kontak</label>
        <input name="kontak" maxlength="100" value="<?= html_escape($edit ? ($edit->kontak ?: '') : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Telepon / CS">
      </div>
      <label class="inline-flex items-center gap-2 text-xs text-slate-300 sm:col-span-2 xl:col-span-4">
        <input type="checkbox" name="is_active" value="1" <?= (!$edit || (int) $edit->is_active === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-[#e5252a]">
        Aktif
      </label>
      <div>
        <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]"><?= $edit ? 'Simpan Perubahan' : 'Tambah Ekspedisi' ?></button>
      </div>
    </form>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Zona</th><th class="px-4 py-3">Kontak</th><th class="px-4 py-3 text-center">Pesanan</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($ekspedisi)): ?>
          <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada ekspedisi.</td></tr>
        <?php else: foreach ($ekspedisi as $e): ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($e->nama) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= $e->jenis === 'instan' ? 'Instan' : 'Reguler' ?></td>
            <td class="px-4 py-3 text-slate-300"><?= $e->zona === 'jabodetabek' ? 'Jabodetabek' : ($e->zona === 'luar' ? 'Luar Jabodetabek' : 'Semua') ?></td>
            <td class="px-4 py-3 text-slate-400"><?= html_escape($e->kontak ?: '-') ?></td>
            <td class="px-4 py-3 text-center text-slate-300"><?= (int) $e->total_pesanan ?></td>
            <td class="px-4 py-3"><?php if ((int) $e->is_active === 1): ?><span class="rounded bg-[#10b981]/15 px-2 py-0.5 text-[10px] font-bold text-[#10b981]">Aktif</span><?php else: ?><span class="rounded bg-[#282b32] px-2 py-0.5 text-[10px] font-bold text-slate-400">Nonaktif</span><?php endif; ?></td>
            <td class="px-4 py-3">
              <div class="flex flex-wrap justify-end gap-2">
                <a href="<?= site_url('ekspedisi?edit='.$e->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Edit</a>
                <form method="post" action="<?= site_url('ekspedisi/nonaktif_ekspedisi/'.$e->id) ?>" class="inline">
                  <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                  <button class="inline-flex h-8 items-center rounded-xl border border-[#282b32] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]"><?= (int) $e->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                </form>
                <?php if ((int) $e->total_pesanan === 0): ?>
                  <form method="post" action="<?= site_url('ekspedisi/hapus_ekspedisi/'.$e->id) ?>" class="inline" onsubmit="return confirm('Hapus ekspedisi ini?')">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-[11px] font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Hapus</button>
                  </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

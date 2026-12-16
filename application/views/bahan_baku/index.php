<?php
$active = 'bahan_baku';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_bahan', array('tab_active' => 'bahan_baku'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Bahan Baku & Supplier</h1>
    <p class="mt-1 text-xs text-slate-500">Kelola master bahan baku dan supplier. Satu produk = satu bahan baku, satu supplier = satu bahan baku.</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Bahan Baku</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Master bahan untuk produk.</p>
      </div>
      <?php if ($edit_bahan): ?><a href="<?= site_url('bahan_baku') ?>" class="text-xs font-bold text-slate-400 hover:text-white">Batal edit</a><?php endif; ?>
    </div>
    <div class="border-b border-[#282b32] p-5">
      <form method="post" action="<?= site_url('bahan_baku/simpan_bahan') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <input type="hidden" name="id" value="<?= $edit_bahan ? (int) $edit_bahan->id : 0 ?>">
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nama *</label>
          <input name="nama" required maxlength="100" value="<?= html_escape($edit_bahan ? $edit_bahan->nama : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Contoh: Katun Combed 24s">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis</label>
          <input name="jenis" maxlength="50" value="<?= html_escape($edit_bahan ? ($edit_bahan->jenis ?: '') : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Katun / Denim / dll">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Satuan *</label>
          <input name="satuan" required maxlength="20" value="<?= html_escape($edit_bahan ? $edit_bahan->satuan : 'meter') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <label class="inline-flex items-center gap-2 text-xs text-slate-300 sm:col-span-2">
          <input type="checkbox" name="is_active" value="1" <?= (!$edit_bahan || (int)$edit_bahan->is_active === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-[#e5252a]">
          Aktif
        </label>
        <div class="sm:col-span-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]"><?= $edit_bahan ? 'Simpan Perubahan' : 'Tambah Bahan Baku' ?></button>
        </div>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr><th class="px-4 py-3">Bahan</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3 text-right">Stok</th><th class="px-4 py-3 text-center">Supplier</th><th class="px-4 py-3 text-center">Produk</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($bahan)): ?>
            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada bahan baku.</td></tr>
          <?php else: foreach ($bahan as $b): ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($b->nama) ?><div class="text-[10px] font-normal text-slate-500"><?= html_escape($b->satuan) ?></div></td>
              <td class="px-4 py-3 text-slate-300"><?= html_escape($b->jenis ?: '-') ?></td>
              <td class="px-4 py-3 text-right font-bold text-slate-100"><?= number_format((float) (isset($b->stok) ? $b->stok : 0), 2, ',', '.') ?> <span class="text-[10px] font-normal text-slate-500"><?= html_escape($b->satuan) ?></span></td>
              <td class="px-4 py-3 text-center text-slate-300"><?= (int) $b->total_supplier ?></td>
              <td class="px-4 py-3 text-center text-slate-300"><?= (int) $b->total_produk ?></td>
              <td class="px-4 py-3"><?php if ((int)$b->is_active === 1): ?><span class="rounded bg-[#10b981]/15 px-2 py-0.5 text-[10px] font-bold text-[#10b981]">Aktif</span><?php else: ?><span class="rounded bg-[#282b32] px-2 py-0.5 text-[10px] font-bold text-slate-400">Nonaktif</span><?php endif; ?></td>
              <td class="px-4 py-3">
                <div class="flex flex-wrap justify-end gap-2">
                  <a href="<?= site_url('bahan_baku?edit_bahan='.$b->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Edit</a>
                  <form method="post" action="<?= site_url('bahan_baku/nonaktif_bahan/'.$b->id) ?>" class="inline">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button class="inline-flex h-8 items-center rounded-xl border border-[#282b32] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]"><?= (int)$b->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                  </form>
                  <form method="post" action="<?= site_url('bahan_baku/hapus_bahan/'.$b->id) ?>" class="inline" onsubmit="return confirm('Hapus bahan baku ini? (hanya bisa jika tidak dipakai)')">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-[11px] font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Supplier</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Satu supplier menjual satu bahan baku.</p>
      </div>
      <?php if ($edit_supplier): ?><a href="<?= site_url('bahan_baku') ?>" class="text-xs font-bold text-slate-400 hover:text-white">Batal edit</a><?php endif; ?>
    </div>
    <div class="border-b border-[#282b32] p-5">
      <form method="post" action="<?= site_url('bahan_baku/simpan_supplier') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <input type="hidden" name="id" value="<?= $edit_supplier ? (int) $edit_supplier->id : 0 ?>">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nama Supplier *</label>
          <input name="nama" required maxlength="150" value="<?= html_escape($edit_supplier ? $edit_supplier->nama : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Bahan Baku Dijual *</label>
          <select name="bahan_baku_id" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="">- pilih -</option>
            <?php foreach ($bahan_aktif as $bb): ?>
              <option value="<?= (int)$bb->id ?>" <?= ($edit_supplier && (int)$edit_supplier->bahan_baku_id === (int)$bb->id) ? 'selected' : '' ?>><?= html_escape($bb->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kontak</label>
          <input name="kontak" maxlength="100" value="<?= html_escape($edit_supplier ? ($edit_supplier->kontak ?: '') : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Telepon</label>
          <input name="telepon" maxlength="30" value="<?= html_escape($edit_supplier ? ($edit_supplier->telepon ?: '') : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="08... / 022-...">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kota</label>
          <input name="kota" maxlength="100" value="<?= html_escape($edit_supplier ? ($edit_supplier->kota ?: '') : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Harga / Satuan (Rp)</label>
          <input name="harga_per_satuan" type="text" inputmode="numeric" autocomplete="off" data-rupiah value="<?= $edit_supplier && $edit_supplier->harga_per_satuan !== null ? (int)$edit_supplier->harga_per_satuan : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Alamat</label>
          <textarea name="alamat" rows="2" maxlength="500" class="w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 py-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70"><?= html_escape($edit_supplier ? ($edit_supplier->alamat ?: '') : '') ?></textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-xs text-slate-300 sm:col-span-2">
          <input type="checkbox" name="is_active" value="1" <?= (!$edit_supplier || (int)$edit_supplier->is_active === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-[#e5252a]">
          Aktif
        </label>
        <div class="sm:col-span-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]"><?= $edit_supplier ? 'Simpan Perubahan' : 'Tambah Supplier' ?></button>
        </div>
      </form>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr><th class="px-4 py-3">Supplier</th><th class="px-4 py-3">Bahan Baku</th><th class="px-4 py-3">Kota / Kontak</th><th class="px-4 py-3 text-right">Harga</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($suppliers)): ?>
            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada supplier.</td></tr>
          <?php else: foreach ($suppliers as $s): ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($s->nama) ?><div class="text-[10px] font-normal text-slate-500"><?= html_escape($s->telepon ?: '-') ?></div></td>
              <td class="px-4 py-3 text-slate-300"><?= html_escape($s->bahan_baku_nama ?: '-') ?></td>
              <td class="px-4 py-3 text-slate-300"><?= html_escape($s->kota ?: '-') ?><div class="text-[10px] text-slate-500"><?= html_escape($s->kontak ?: '') ?></div></td>
              <td class="px-4 py-3 text-right text-slate-200"><?= $s->harga_per_satuan !== null ? rupiah($s->harga_per_satuan) : '-' ?></td>
              <td class="px-4 py-3"><?php if ((int)$s->is_active === 1): ?><span class="rounded bg-[#10b981]/15 px-2 py-0.5 text-[10px] font-bold text-[#10b981]">Aktif</span><?php else: ?><span class="rounded bg-[#282b32] px-2 py-0.5 text-[10px] font-bold text-slate-400">Nonaktif</span><?php endif; ?></td>
              <td class="px-4 py-3">
                <div class="flex flex-wrap justify-end gap-2">
                  <a href="<?= site_url('bahan_baku?edit_supplier='.$s->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Edit</a>
                  <form method="post" action="<?= site_url('bahan_baku/nonaktif_supplier/'.$s->id) ?>" class="inline">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button class="inline-flex h-8 items-center rounded-xl border border-[#282b32] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]"><?= (int)$s->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan' ?></button>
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

<?php $this->load->view('obsidian/shell_close'); ?>
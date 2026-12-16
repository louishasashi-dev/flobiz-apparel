<?php
$active = 'keuangan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_keuangan', array('tab_active' => 'aset'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Aset</h1>
    <p class="mt-1 text-xs text-slate-500">Aset tetap dengan penyusutan garis lurus bulanan. Nilai buku = maks(nilai sisa, nilai perolehan - penyusutan x bulan berlalu).</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Kas & Bank</div>
    <div class="mt-1 text-lg font-black text-slate-100"><?= rupiah($ringkasan['kas_bank']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Saldo berjalan rekening aktif</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Persediaan</div>
    <div class="mt-1 text-lg font-black text-slate-100"><?= rupiah($ringkasan['persediaan']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Stok x HPP</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Aset Tetap</div>
    <div class="mt-1 text-lg font-black text-slate-100"><?= rupiah($ringkasan['aset_tetap']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Nilai buku saat ini</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Piutang</div>
    <div class="mt-1 text-lg font-black text-emerald-300"><?= rupiah($ringkasan['piutang']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Sisa piutang aktif</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Aset</div>
    <div class="mt-1 text-lg font-black text-[#ffb300]"><?= rupiah($ringkasan['total']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Kas + persediaan + aset tetap + piutang</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Hutang</div>
    <div class="mt-1 text-lg font-black text-[#ff8a8e]"><?= rupiah($ringkasan['hutang']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Sisa hutang aktif</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Posisi Bersih</div>
    <div class="mt-1 text-lg font-black <?= (int) $ringkasan['posisi_bersih'] < 0 ? 'text-[#ff8a8e]' : 'text-slate-100' ?>"><?= rupiah($ringkasan['posisi_bersih']) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Total Aset - Total Hutang</div>
  </div>
</div>

<div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200"><?= $edit_aset ? 'Ubah Aset' : 'Tambah Aset' ?></h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Kode aset dibuat otomatis oleh server.</p>
      </div>
      <?php if ($edit_aset): ?><a href="<?= site_url('keuangan/aset') ?>" class="text-xs font-bold text-slate-400 hover:text-white">Batal edit</a><?php endif; ?>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('keuangan/simpan_aset') ?>" class="grid grid-cols-1 gap-3">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <input type="hidden" name="id" value="<?= $edit_aset ? (int) $edit_aset->id : 0 ?>">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nama Aset *</label>
          <input name="nama" required maxlength="150" value="<?= html_escape($edit_aset ? $edit_aset->nama : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Contoh: Laptop Kasir">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kategori *</label>
          <select name="kategori" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php $ka = $edit_aset ? (string) $edit_aset->kategori : 'peralatan'; ?>
            <?php foreach (array('peralatan', 'elektronik', 'kendaraan', 'bangunan', 'furnitur', 'lainnya') as $kat): ?>
              <option value="<?= $kat ?>" <?= $ka === $kat ? 'selected' : '' ?>><?= ucfirst($kat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal Perolehan *</label>
          <input type="date" name="tanggal_perolehan" required value="<?= html_escape($edit_aset ? $edit_aset->tanggal_perolehan : date('Y-m-d')) ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nilai Perolehan (Rp) *</label>
          <input type="text" inputmode="numeric" autocomplete="off" data-rupiah required value="<?= $edit_aset ? (int) $edit_aset->nilai_perolehan : 0 ?>" name="nilai_perolehan" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Umur (bulan) *</label>
            <input type="number" name="umur_bulan" min="1" max="600" step="1" required value="<?= $edit_aset ? (int) $edit_aset->umur_bulan : 48 ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          </div>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nilai Sisa (Rp)</label>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nilai_sisa" value="<?= $edit_aset ? (int) $edit_aset->nilai_sisa : 0 ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          </div>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Lokasi</label>
          <input name="lokasi" maxlength="100" value="<?= html_escape($edit_aset ? (string) $edit_aset->lokasi : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kondisi *</label>
          <select name="kondisi" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php $kd = $edit_aset ? (string) $edit_aset->kondisi : 'baik'; ?>
            <option value="baik" <?= $kd === 'baik' ? 'selected' : '' ?>>Baik</option>
            <option value="rusak_ringan" <?= $kd === 'rusak_ringan' ? 'selected' : '' ?>>Rusak ringan</option>
            <option value="rusak_berat" <?= $kd === 'rusak_berat' ? 'selected' : '' ?>>Rusak berat</option>
          </select>
        </div>
        <label class="inline-flex items-center gap-2 text-xs text-slate-300">
          <input type="checkbox" name="is_active" value="1" <?= (!$edit_aset || (int) $edit_aset->is_active === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-[#e5252a]">
          Aktif
        </label>
        <div>
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]"><?= $edit_aset ? 'Simpan Perubahan' : 'Tambah Aset' ?></button>
        </div>
      </form>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel xl:col-span-2">
    <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
      <div>
        <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Daftar Aset</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Total perolehan aset aktif <?= rupiah($ringkasan['aset_perolehan']) ?>.</p>
      </div>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr><th class="px-4 py-3">Aset</th><th class="px-4 py-3">Perolehan</th><th class="px-4 py-3 text-right">Nilai Perolehan</th><th class="px-4 py-3 text-right">Susut/Bulan</th><th class="px-4 py-3 text-center">Bulan</th><th class="px-4 py-3 text-right">Nilai Buku</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($items)): ?>
            <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada aset.</td></tr>
          <?php else: foreach ($items as $it): $a = $it['row']; ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($a->nama) ?><div class="text-[10px] font-normal text-slate-500"><?= html_escape($a->kode) ?> &middot; <?= html_escape(ucfirst($a->kategori)) ?> &middot; <?= html_escape($a->lokasi ? $a->lokasi : '-') ?></div></td>
              <td class="px-4 py-3 text-slate-300"><?= html_escape(date('d/m/Y', strtotime($a->tanggal_perolehan))) ?><div class="text-[10px] text-slate-500"><?= (int) $a->umur_bulan ?> bulan &middot; sisa <?= rupiah((int) $a->nilai_sisa) ?></div></td>
              <td class="px-4 py-3 text-right text-slate-200"><?= rupiah((int) $a->nilai_perolehan) ?></td>
              <td class="px-4 py-3 text-right text-slate-300"><?= rupiah($it['susut_bulan']) ?></td>
              <td class="px-4 py-3 text-center text-slate-300"><?= (int) $it['bulan'] ?></td>
              <td class="px-4 py-3 text-right font-bold text-slate-100"><?= rupiah($it['nilai_buku']) ?></td>
              <td class="px-4 py-3">
                <?php if ((int) $a->is_active === 1): ?><span class="rounded bg-[#10b981]/15 px-2 py-0.5 text-[10px] font-bold text-[#10b981]">Aktif</span><?php else: ?><span class="rounded bg-[#282b32] px-2 py-0.5 text-[10px] font-bold text-slate-400">Nonaktif</span><?php endif; ?>
                <div class="mt-1 text-[10px] text-slate-500"><?= html_escape(str_replace('_', ' ', $a->kondisi)) ?></div>
              </td>
              <td class="px-4 py-3">
                <div class="flex flex-wrap justify-end gap-2">
                  <a href="<?= site_url('keuangan/aset?edit='.$a->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Edit</a>
                  <form method="post" action="<?= site_url('keuangan/nonaktif_aset/'.$a->id) ?>" class="inline">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button class="inline-flex h-8 items-center rounded-xl border border-[#282b32] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]"><?= (int) $a->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan' ?></button>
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

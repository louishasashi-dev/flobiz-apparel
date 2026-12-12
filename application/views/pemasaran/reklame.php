<?php
$active = 'pemasaran';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_pemasaran', array('tab_active' => 'reklame'));
$jenis_labels = array('billboard' => 'Billboard', 'baliho' => 'Baliho', 'spanduk' => 'Spanduk', 'banner' => 'Banner', 'brosur' => 'Brosur', 'poster' => 'Poster', 'branding_kendaraan' => 'Branding kendaraan', 'lainnya' => 'Lainnya');
$status_labels = array('rencana' => 'Rencana', 'terpasang' => 'Terpasang', 'selesai' => 'Selesai', 'dibongkar' => 'Dibongkar');
$e = $edit;
$hari_ini = date('Y-m-d');
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Iklan &amp; Reklame</h1>
    <p class="mt-1 text-xs text-slate-500">Media luar ruang dan cetak. Biaya reklame dicatat di biaya kampanye.</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Media Terpasang</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= (int) $terpasang ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Segera Berakhir (14 hari)</div>
    <div class="mt-1 text-xl font-black text-[#ffb300]"><?= (int) $segera_berakhir ?></div>
  </div>
</div>

<?php if ($can_manage): ?>
<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200"><?= $e ? 'Ubah Media Reklame' : 'Tambah Media Reklame' ?></h2>
  </div>
  <div class="p-5">
    <form method="post" action="<?= site_url('pemasaran/simpan_reklame') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <input type="hidden" name="id" value="<?= $e ? (int) $e->id : 0 ?>">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis *</label>
        <select name="jenis" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php foreach ($jenis_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $e && $e->jenis === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="xl:col-span-2">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Lokasi *</label>
        <input name="lokasi" required maxlength="150" value="<?= $e ? html_escape($e->lokasi) : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Ukuran</label>
        <input name="ukuran" maxlength="40" value="<?= $e ? html_escape((string) $e->ukuran) : '' ?>" placeholder="3m x 1m" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div class="xl:col-span-2">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Vendor</label>
        <input name="vendor" maxlength="100" value="<?= $e ? html_escape((string) $e->vendor) : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kampanye</label>
        <select name="kampanye_id" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <option value="0">Tanpa kampanye</option>
          <?php foreach ($kampanye_list as $k): ?><option value="<?= (int) $k->id ?>" <?= $e && (int) $e->kampanye_id === (int) $k->id ? 'selected' : '' ?>><?= html_escape($k->nama) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Mulai *</label>
        <input type="date" name="mulai" required value="<?= $e ? html_escape($e->mulai) : $hari_ini ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Selesai *</label>
        <input type="date" name="selesai" required value="<?= $e ? html_escape($e->selesai) : date('Y-m-d', strtotime('+30 days')) ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status *</label>
        <select name="status" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php foreach ($status_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $e && $e->status === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="sm:col-span-2 xl:col-span-4">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Catatan</label>
        <input name="catatan" maxlength="255" value="<?= $e ? html_escape((string) $e->catatan) : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div class="flex gap-2 sm:col-span-2 xl:col-span-4">
        <button type="submit" class="inline-flex h-10 items-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Simpan</button>
        <?php if ($e): ?><a href="<?= site_url('pemasaran/reklame') ?>" class="inline-flex h-10 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300">Batal Ubah</a><?php endif; ?>
      </div>
    </form>
  </div>
</section>
<?php endif; ?>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Jenis &amp; Lokasi</th><th class="px-4 py-3">Kampanye</th><th class="px-4 py-3">Periode</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($rows)): ?>
          <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada media reklame.</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <?php
            $lewat = ($r->status === 'terpasang' && $r->selesai < $hari_ini);
            $segera = ($r->status === 'terpasang' && !$lewat && $r->selesai <= date('Y-m-d', strtotime('+14 days')));
          ?>
          <tr class="align-top hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 font-mono text-[11px] font-bold text-[#ffb300]"><?= html_escape($r->kode) ?></td>
            <td class="px-4 py-3">
              <div class="font-bold text-slate-100"><?= html_escape($r->lokasi) ?></div>
              <div class="text-[10px] text-slate-500"><?= html_escape(isset($jenis_labels[$r->jenis]) ? $jenis_labels[$r->jenis] : $r->jenis) ?><?= $r->ukuran ? ' &middot; '.html_escape($r->ukuran) : '' ?><?= $r->vendor ? ' &middot; '.html_escape($r->vendor) : '' ?></div>
              <?php if ($lewat): ?><div class="mt-1 text-[10px] font-bold text-[#ff8a8e]">Lewat masa tayang, status belum diubah.</div><?php endif; ?>
              <?php if ($segera): ?><div class="mt-1 text-[10px] font-bold text-[#ffb300]">Berakhir dalam 14 hari.</div><?php endif; ?>
            </td>
            <td class="px-4 py-3 text-slate-300"><?= $r->kampanye_nama ? html_escape($r->kampanye_nama) : '-' ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape($r->mulai) ?><div class="text-[10px] text-slate-500">s/d <?= html_escape($r->selesai) ?></div></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape(isset($status_labels[$r->status]) ? $status_labels[$r->status] : $r->status) ?></td>
            <td class="px-4 py-3">
              <div class="flex flex-col items-end gap-2">
                <?php if ($can_manage): ?>
                  <a href="<?= site_url('pemasaran/reklame?edit='.$r->id) ?>" class="text-[11px] font-bold text-[#38bdf8]">Ubah</a>
                  <form method="post" action="<?= site_url('pemasaran/hapus_reklame/'.$r->id) ?>" onsubmit="return confirm('Hapus media reklame ini?')">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button type="submit" class="text-[11px] font-bold text-[#ff8a8e]">Hapus</button>
                  </form>
                <?php else: ?>
                  <span class="text-[10px] text-slate-600">-</span>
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

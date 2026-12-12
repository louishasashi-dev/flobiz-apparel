<?php
$active = 'pemasaran';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_pemasaran', array('tab_active' => 'strategi'));
$jenis_labels = array('segmentasi' => 'Segmentasi', 'positioning' => 'Positioning', 'bauran_4p' => 'Bauran 4P', 'swot' => 'SWOT', 'okr' => 'OKR', 'lainnya' => 'Lainnya');
$status_labels = array('draf' => 'Draf', 'aktif' => 'Aktif', 'arsip' => 'Arsip');
$e = $edit;
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Strategi Marketing</h1>
    <p class="mt-1 text-xs text-slate-500">Dokumen segmentasi, positioning, bauran, SWOT, dan OKR.</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<?php if ($can_manage): ?>
<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200"><?= $e ? 'Ubah Strategi' : 'Tambah Strategi' ?></h2>
  </div>
  <div class="p-5">
    <form method="post" action="<?= site_url('pemasaran/simpan_strategi') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <input type="hidden" name="id" value="<?= $e ? (int) $e->id : 0 ?>">
      <div class="sm:col-span-2">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Judul *</label>
        <input name="judul" required maxlength="150" value="<?= $e ? html_escape($e->judul) : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis *</label>
        <select name="jenis" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php foreach ($jenis_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $e && $e->jenis === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status *</label>
        <select name="status" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php foreach ($status_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $e && $e->status === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Periode</label>
        <input name="periode" maxlength="20" value="<?= $e ? html_escape((string) $e->periode) : '' ?>" placeholder="2026 / Q4 2026" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div class="sm:col-span-2 xl:col-span-4">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Isi</label>
        <textarea name="isi" maxlength="5000" rows="5" class="w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 py-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70"><?= $e ? html_escape((string) $e->isi) : '' ?></textarea>
      </div>
      <div class="flex gap-2 sm:col-span-2 xl:col-span-4">
        <button type="submit" class="inline-flex h-10 items-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Simpan</button>
        <?php if ($e): ?><a href="<?= site_url('pemasaran/strategi') ?>" class="inline-flex h-10 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300">Batal Ubah</a><?php endif; ?>
      </div>
    </form>
  </div>
</section>
<?php endif; ?>

<div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
  <?php if (empty($rows)): ?>
    <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 text-xs text-slate-500 shadow-panel">Belum ada strategi.</div>
  <?php else: foreach ($rows as $r): ?>
    <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
      <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#282b32] px-5 py-4">
        <div>
          <h2 class="text-sm font-black text-slate-100"><?= html_escape($r->judul) ?></h2>
          <p class="mt-0.5 text-[10px] text-slate-500"><?= html_escape(isset($jenis_labels[$r->jenis]) ? $jenis_labels[$r->jenis] : $r->jenis) ?><?= $r->periode ? ' &middot; '.html_escape($r->periode) : '' ?> &middot; <?= html_escape(isset($status_labels[$r->status]) ? $status_labels[$r->status] : $r->status) ?></p>
        </div>
        <?php if ($can_manage): ?>
          <div class="flex items-center gap-3">
            <a href="<?= site_url('pemasaran/strategi?edit='.$r->id) ?>" class="text-[11px] font-bold text-[#38bdf8]">Ubah</a>
            <form method="post" action="<?= site_url('pemasaran/hapus_strategi/'.$r->id) ?>" onsubmit="return confirm('Hapus strategi ini?')">
              <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
              <button type="submit" class="text-[11px] font-bold text-[#ff8a8e]">Hapus</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
      <div class="px-5 py-4 text-xs leading-relaxed text-slate-300">
        <?= nl2br(html_escape((string) $r->isi)) ?>
      </div>
    </section>
  <?php endforeach; endif; ?>
</div>
<?php $this->load->view('obsidian/shell_close'); ?>

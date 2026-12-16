<?php
$active = 'pemasaran';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_pemasaran', array('tab_active' => 'kampanye'));
$kanal_labels = array('iklan_digital' => 'Iklan digital', 'reklame' => 'Reklame', 'sosial_media' => 'Sosial media', 'influencer' => 'Influencer', 'promo_toko' => 'Promo toko', 'email_wa' => 'Email/WA', 'lainnya' => 'Lainnya');
$tujuan_labels = array('awareness' => 'Awareness', 'traffic' => 'Traffic', 'penjualan' => 'Penjualan', 'retensi' => 'Retensi');
$status_labels = array('rencana' => 'Rencana', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'batal' => 'Batal');
$status_badge = array(
	'rencana' => 'bg-[#ffb300]/15 text-[#ffb300]',
	'berjalan' => 'bg-[#38bdf8]/15 text-[#38bdf8]',
	'selesai' => 'bg-[#10b981]/15 text-[#10b981]',
	'batal' => 'bg-[#ef4444]/15 text-[#ff8a8e]',
);
$e = $edit;
$form_action = site_url('pemasaran/simpan_kampanye');
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Kampanye</h1>
    <p class="mt-1 text-xs text-slate-500">Marketing mengusulkan anggaran. Hanya admin dan manajer yang menyetujui.</p>
  </div>
  <form method="get" action="<?= site_url('pemasaran/kampanye') ?>" class="flex flex-wrap items-end gap-2 no-print">
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status</label>
      <select name="status" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        <option value="">Semua</option>
        <?php foreach ($status_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $filter_status === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kanal</label>
      <select name="kanal" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        <option value="">Semua</option>
        <?php foreach ($kanal_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $filter_kanal === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Periode (YYYY-MM)</label>
      <input name="periode" maxlength="7" value="<?= html_escape($filter_periode) ?>" placeholder="2026-12" class="h-9 w-28 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <button class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Filter</button>
  </form>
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
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200"><?= $e ? 'Ubah Kampanye' : 'Tambah Kampanye' ?></h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Perubahan data kampanye hanya selama status rencana.</p>
  </div>
  <?php if ($e && $e->status !== 'rencana'): ?>
    <div class="px-5 py-4 text-[11px] text-[#ffb300]">Kampanye berstatus <?= html_escape(isset($status_labels[$e->status]) ? $status_labels[$e->status] : $e->status) ?>. Data tidak dapat diubah lagi.</div>
  <?php else: ?>
  <div class="p-5">
    <form method="post" action="<?= $form_action ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <input type="hidden" name="id" value="<?= $e ? (int) $e->id : 0 ?>">
      <div class="xl:col-span-2">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Nama *</label>
        <input name="nama" required maxlength="150" value="<?= $e ? html_escape($e->nama) : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kanal *</label>
        <select name="kanal" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php foreach ($kanal_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $e && $e->kanal === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tujuan *</label>
        <select name="tujuan" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php foreach ($tujuan_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $e && $e->tujuan === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Mulai *</label>
        <input type="date" name="mulai" required value="<?= $e ? html_escape($e->mulai) : date('Y-m-d') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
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
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Anggaran Usulan (Rp) *</label>
        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="anggaran_usulan" required value="<?= $e ? (int) $e->anggaran_usulan : 0 ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Target Omzet (Rp)</label>
        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="target_omzet" value="<?= $e && $e->target_omzet !== NULL ? (int) $e->target_omzet : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div class="sm:col-span-2 xl:col-span-4">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Deskripsi</label>
        <textarea name="deskripsi" maxlength="500" rows="2" class="w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 py-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70"><?= $e ? html_escape($e->deskripsi) : '' ?></textarea>
      </div>
      <div class="flex gap-2 sm:col-span-2 xl:col-span-4">
        <button type="submit" class="inline-flex h-10 items-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Simpan</button>
        <?php if ($e): ?><a href="<?= site_url('pemasaran/kampanye') ?>" class="inline-flex h-10 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300">Batal Ubah</a><?php endif; ?>
      </div>
    </form>
  </div>
  <?php endif; ?>
</section>
<?php endif; ?>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Kanal</th><th class="px-4 py-3">Periode</th><th class="px-4 py-3 text-right">Usulan</th><th class="px-4 py-3 text-right">Disetujui</th><th class="px-4 py-3 text-right">Realisasi</th><th class="px-4 py-3 text-right">Sisa</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Anggaran</th><th class="px-4 py-3 text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($rows)): ?>
          <tr><td colspan="11" class="px-4 py-8 text-center text-slate-500">Belum ada kampanye pada filter ini.</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <?php
          $badge = isset($status_badge[$r->status]) ? $status_badge[$r->status] : 'bg-[#282b32] text-slate-400';
          if ($r->status === 'selesai') {
            $anggaran_badge = array((int) $r->anggaran > 0 ? 'Ditutup · '.rupiah((int) $r->anggaran) : 'Ditutup', 'bg-[#282b32] text-slate-400');
          } elseif ($r->status === 'batal') {
            $anggaran_badge = array('Dibatalkan', 'bg-[#ef4444]/15 text-[#ff8a8e]');
          } else {
            $anggaran_badge = (int) $r->anggaran > 0
              ? array('Disetujui '.rupiah((int) $r->anggaran), 'bg-[#10b981]/15 text-[#10b981]')
              : ((int) $r->anggaran_usulan > 0
                ? array('Menunggu persetujuan', 'bg-[#ffb300]/15 text-[#ffb300]')
                : array('Belum diusulkan', 'bg-[#282b32] text-slate-400'));
          }
          ?>
          <tr class="align-top hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 font-mono text-[11px] font-bold text-[#ffb300]"><?= html_escape($r->kode) ?></td>
            <td class="px-4 py-3"><div class="font-bold text-slate-100"><?= html_escape($r->nama) ?></div><div class="text-[10px] text-slate-500"><?= html_escape(isset($tujuan_labels[$r->tujuan]) ? $tujuan_labels[$r->tujuan] : $r->tujuan) ?></div></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape(isset($kanal_labels[$r->kanal]) ? $kanal_labels[$r->kanal] : $r->kanal) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape($r->mulai) ?><div class="text-[10px] text-slate-500">s/d <?= html_escape($r->selesai) ?></div></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= rupiah((int) $r->anggaran_usulan) ?></td>
            <td class="px-4 py-3 text-right font-bold text-slate-100"><?= (int) $r->anggaran > 0 ? rupiah((int) $r->anggaran) : '-' ?></td>
            <td class="px-4 py-3 text-right text-slate-200"><?= rupiah((int) $r->realisasi) ?></td>
            <td class="px-4 py-3 text-right text-slate-200"><?= rupiah(max(0, (int) $r->anggaran - (int) $r->realisasi)) ?></td>
            <td class="px-4 py-3"><span class="rounded px-2 py-0.5 text-[10px] font-bold <?= $badge ?>"><?= html_escape(isset($status_labels[$r->status]) ? $status_labels[$r->status] : $r->status) ?></span></td>
            <td class="px-4 py-3"><span class="rounded px-2 py-0.5 text-[10px] font-bold <?= $anggaran_badge[1] ?>"><?= html_escape($anggaran_badge[0]) ?></span></td>
            <td class="px-4 py-3">
              <div class="flex flex-col items-end gap-2">
                <a href="<?= site_url('pemasaran/detail/'.$r->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Detail</a>
                <?php if ($can_manage && $r->status === 'rencana'): ?>
                  <a href="<?= site_url('pemasaran/kampanye?edit='.$r->id) ?>" class="text-[11px] font-bold text-[#38bdf8]">Ubah</a>
                <?php endif; ?>
                <?php if ($can_anggaran && in_array($r->status, array('rencana', 'berjalan'), TRUE)): ?>
                  <form method="post" action="<?= site_url('pemasaran/setujui_anggaran') ?>" class="flex items-center gap-1">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <input type="hidden" name="id" value="<?= (int) $r->id ?>">
                    <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="anggaran" value="<?= (int) $r->anggaran > 0 ? (int) $r->anggaran : (int) $r->anggaran_usulan ?>" class="h-8 w-28 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100 outline-none focus:border-[#e5252a]/70">
                    <button type="submit" class="inline-flex h-8 items-center rounded-xl bg-[#e5252a] px-2 text-[10px] font-extrabold text-white hover:bg-[#d01e23]">Setujui</button>
                  </form>
                <?php elseif (!$can_anggaran && $r->status === 'rencana' && (int) $r->anggaran < 1): ?>
                  <span class="text-right text-[10px] text-slate-500">Menunggu persetujuan admin atau manajer</span>
                <?php endif; ?>
                <?php if ($can_manage && (int) $r->realisasi < 1 && in_array($r->status, array('rencana', 'berjalan'), TRUE)): ?>
                  <form method="post" action="<?= site_url('pemasaran/batalkan_kampanye') ?>" onsubmit="return confirm('Batalkan kampanye ini?')">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <input type="hidden" name="id" value="<?= (int) $r->id ?>">
                    <button type="submit" class="text-[11px] font-bold text-[#ff8a8e]">Batalkan</button>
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

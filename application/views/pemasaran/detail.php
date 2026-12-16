<?php
$active = 'pemasaran';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_pemasaran', array('tab_active' => 'kampanye'));
$status_labels = array('rencana' => 'Rencana', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'batal' => 'Batal');
$kategori_labels = array('iklan' => 'Iklan', 'media_reklame' => 'Media reklame', 'konten' => 'Konten', 'influencer' => 'Influencer', 'lainnya' => 'Lainnya');
$kanal_labels = array('iklan_digital' => 'Iklan digital', 'reklame' => 'Reklame', 'sosial_media' => 'Sosial media', 'influencer' => 'Influencer', 'promo_toko' => 'Promo toko', 'email_wa' => 'Email/WA', 'lainnya' => 'Lainnya');
$tujuan_labels = array('awareness' => 'Awareness', 'traffic' => 'Traffic', 'penjualan' => 'Penjualan', 'retensi' => 'Retensi');
?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
  <div>
    <a href="<?= site_url('pemasaran/kampanye') ?>" class="text-[11px] font-bold text-slate-500 hover:text-slate-200">&larr; Kembali ke Kampanye</a>
    <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-100"><?= html_escape($row->nama) ?></h1>
    <p class="mt-1 text-xs text-slate-500"><span class="font-mono font-bold text-[#ffb300]"><?= html_escape($row->kode) ?></span> &middot; <?= html_escape(isset($kanal_labels[$row->kanal]) ? $kanal_labels[$row->kanal] : $row->kanal) ?> &middot; <?= html_escape(isset($tujuan_labels[$row->tujuan]) ? $tujuan_labels[$row->tujuan] : $row->tujuan) ?></p>
  </div>
  <div class="text-right">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Status</div>
    <div class="mt-1 text-sm font-black text-slate-100"><?= html_escape(isset($status_labels[$row->status]) ? $status_labels[$row->status] : $row->status) ?></div>
  </div>
</div>

<?php
$anggaran_badge = $row->status === 'selesai'
  ? array((int) $row->anggaran > 0 ? 'Ditutup · '.rupiah((int) $row->anggaran) : 'Ditutup', 'bg-[#282b32] text-slate-400')
  : ($row->status === 'batal'
    ? array('Dibatalkan', 'bg-[#ef4444]/15 text-[#ff8a8e]')
    : ((int) $row->anggaran > 0
      ? array('Disetujui '.rupiah((int) $row->anggaran), 'bg-[#10b981]/15 text-[#10b981]')
      : ((int) $row->anggaran_usulan > 0
        ? array('Menunggu persetujuan', 'bg-[#ffb300]/15 text-[#ffb300]')
        : array('Belum diusulkan', 'bg-[#282b32] text-slate-400'))));
?>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Status Anggaran</div>
      <div class="mt-1"><span class="rounded px-2 py-0.5 text-[11px] font-bold <?= $anggaran_badge[1] ?>"><?= html_escape($anggaran_badge[0]) ?></span></div>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <?php if ($can_anggaran && in_array($row->status, array('rencana', 'berjalan'), TRUE)): ?>
        <form method="post" action="<?= site_url('pemasaran/setujui_anggaran') ?>" class="flex items-center gap-1">
          <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
          <input type="hidden" name="id" value="<?= (int) $row->id ?>">
          <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="anggaran" value="<?= (int) $row->anggaran > 0 ? (int) $row->anggaran : (int) $row->anggaran_usulan ?>" class="h-9 w-32 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100 outline-none focus:border-[#e5252a]/70">
          <button type="submit" class="inline-flex h-9 items-center rounded-xl bg-[#e5252a] px-3 text-[11px] font-extrabold text-white hover:bg-[#d01e23]">Setujui</button>
        </form>
      <?php elseif (!$can_anggaran && $row->status === 'rencana' && (int) $row->anggaran < 1): ?>
        <span class="text-[11px] text-slate-500">Menunggu persetujuan admin atau manajer.</span>
      <?php endif; ?>
      <?php if ($can_manage && $row->status === 'rencana' && (int) $row->anggaran > 0): ?>
        <form method="post" action="<?= site_url('pemasaran/jalankan_kampanye') ?>">
          <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
          <input type="hidden" name="id" value="<?= (int) $row->id ?>">
          <button type="submit" class="inline-flex h-9 items-center rounded-xl bg-[#e5252a] px-3 text-[11px] font-extrabold text-white hover:bg-[#d01e23]">Jalankan kampanye</button>
        </form>
      <?php endif; ?>
      <?php if ($can_manage && $row->status === 'berjalan'): ?>
        <form method="post" action="<?= site_url('pemasaran/selesaikan_kampanye') ?>" onsubmit="return confirm('Selesaikan kampanye ini?')">
          <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
          <input type="hidden" name="id" value="<?= (int) $row->id ?>">
          <button type="submit" class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Selesaikan kampanye</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Anggaran Disetujui</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah((int) $row->anggaran) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Usulan <?= rupiah((int) $row->anggaran_usulan) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Realisasi Biaya</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($realisasi) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Sisa <?= rupiah($sisa) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pemakaian Anggaran</div>
    <div class="mt-1 text-xl font-black text-[#ffb300]"><?= $persen === NULL ? '-' : html_escape($persen).'%' ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Realisasi dibagi anggaran</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Periode &amp; Penyetuju</div>
    <div class="mt-1 text-sm font-black text-slate-100"><?= html_escape($row->mulai) ?> s/d <?= html_escape($row->selesai) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= $row->penyetuju ? html_escape($row->penyetuju) : 'Belum disetujui' ?></div>
  </div>
</div>

<div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel xl:col-span-2">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Biaya Kampanye</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Pelacakan internal kampanye. Tidak menggerakkan kas.</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Uraian</th><th class="px-4 py-3 text-right">Jumlah</th><th class="px-4 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($biaya)): ?>
            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada biaya tercatat.</td></tr>
          <?php else: foreach ($biaya as $b): ?>
            <tr class="hover:bg-[#1a1c20]/60">
              <td class="px-4 py-3 text-slate-300"><?= html_escape($b->tanggal) ?></td>
              <td class="px-4 py-3 text-slate-300"><?= html_escape(isset($kategori_labels[$b->kategori]) ? $kategori_labels[$b->kategori] : $b->kategori) ?></td>
              <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($b->uraian) ?></td>
              <td class="px-4 py-3 text-right text-slate-100"><?= rupiah((int) $b->jumlah) ?></td>
              <td class="px-4 py-3 text-right">
                <?php if ($can_manage && $row->status !== 'selesai'): ?>
                  <form method="post" action="<?= site_url('pemasaran/hapus_biaya/'.$b->id) ?>" onsubmit="return confirm('Hapus biaya ini?')">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button type="submit" class="text-[11px] font-bold text-[#ff8a8e]">Hapus</button>
                  </form>
                <?php else: ?>
                  <span class="text-[10px] text-slate-600">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Tambah Biaya</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Hanya untuk kampanye berjalan dengan anggaran.</p>
    </div>
    <div class="p-5">
      <?php if ($row->status !== 'berjalan' || (int) $row->anggaran < 1): ?>
        <p class="text-[11px] text-[#ffb300]">Biaya hanya dapat dicatat saat kampanye berjalan dan anggaran sudah disetujui.</p>
      <?php elseif (!$can_manage): ?>
        <p class="text-[11px] text-slate-500">Anda tidak memiliki izin mencatat biaya.</p>
      <?php else: ?>
        <form method="post" action="<?= site_url('pemasaran/simpan_biaya') ?>" class="space-y-3">
          <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
          <input type="hidden" name="kampanye_id" value="<?= (int) $row->id ?>">
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal *</label>
            <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          </div>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kategori *</label>
            <select name="kategori" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
              <?php foreach ($kategori_labels as $k => $v): ?><option value="<?= html_escape($k) ?>"><?= html_escape($v) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Uraian *</label>
            <input name="uraian" required maxlength="150" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          </div>
          <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jumlah (Rp) *</label>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="jumlah" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          </div>
          <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Catat Biaya</button>
        </form>
      <?php endif; ?>
    </div>
  </section>
</div>
<?php $this->load->view('obsidian/shell_close'); ?>

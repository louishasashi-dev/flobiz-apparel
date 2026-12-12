<?php
$active = 'pemasaran';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_pemasaran', array('tab_active' => 'ringkasan'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Ringkasan Pemasaran</h1>
    <p class="mt-1 text-xs text-slate-500">Divisi pemasaran mengurus kampanye, iklan &amp; reklame, sosial media, dan strategi.</p>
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
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Kampanye Berjalan</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= (int) $kampanye_berjalan ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Status berjalan dengan anggaran disetujui</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Anggaran Disetujui</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($total_anggaran) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Realisasi bulan ini <?= rupiah($realisasi_bulan) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Konten Dijadwalkan Minggu Ini</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= (int) $konten_minggu ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Senin sampai Minggu berjalan</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Reklame Terpasang</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= (int) $reklame_terpasang ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Media dengan status terpasang</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pengikut Total</div>
    <div class="mt-1 text-xl font-black text-[#ffb300]"><?= number_format($total_pengikut, 0, ',', '.') ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Metrik terbaru tiap akun aktif</div>
  </div>
</div>

<div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Anggaran Menunggu Persetujuan</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Kampanye rencana dengan anggaran 0.</p>
    </div>
    <ul class="divide-y divide-[#282b32] text-xs">
      <?php if (empty($menunggu_anggaran)): ?>
        <li class="px-5 py-4 text-slate-500">Tidak ada.</li>
      <?php else: foreach ($menunggu_anggaran as $k): ?>
        <li class="flex items-center justify-between gap-3 px-5 py-3">
          <div><div class="font-bold text-slate-100"><?= html_escape($k->nama) ?></div><div class="text-[10px] text-slate-500"><?= html_escape($k->kode) ?> &middot; usulan <?= rupiah((int) $k->anggaran_usulan) ?></div></div>
          <a href="<?= site_url('pemasaran/kampanye') ?>" class="text-[11px] font-bold text-[#ffb300]">Buka</a>
        </li>
      <?php endforeach; endif; ?>
    </ul>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Media Segera Berakhir</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Status terpasang, selesai dalam 14 hari.</p>
    </div>
    <ul class="divide-y divide-[#282b32] text-xs">
      <?php if (empty($media_segera)): ?>
        <li class="px-5 py-4 text-slate-500">Tidak ada.</li>
      <?php else: foreach ($media_segera as $m): ?>
        <li class="flex items-center justify-between gap-3 px-5 py-3">
          <div><div class="font-bold text-slate-100"><?= html_escape($m->lokasi) ?></div><div class="text-[10px] text-slate-500"><?= html_escape($m->jenis) ?> &middot; selesai <?= html_escape($m->selesai) ?></div></div>
          <a href="<?= site_url('pemasaran/reklame') ?>" class="text-[11px] font-bold text-[#ffb300]">Buka</a>
        </li>
      <?php endforeach; endif; ?>
    </ul>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Konten Terlewat Jadwal</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Status dijadwalkan, jadwal sudah lewat.</p>
    </div>
    <ul class="divide-y divide-[#282b32] text-xs">
      <?php if (empty($konten_terlewat)): ?>
        <li class="px-5 py-4 text-slate-500">Tidak ada.</li>
      <?php else: foreach ($konten_terlewat as $c): ?>
        <li class="flex items-center justify-between gap-3 px-5 py-3">
          <div><div class="font-bold text-slate-100"><?= html_escape($c->judul) ?></div><div class="text-[10px] text-slate-500"><?= html_escape($c->jadwal) ?></div></div>
          <a href="<?= site_url('pemasaran/sosmed') ?>" class="text-[11px] font-bold text-[#ffb300]">Buka</a>
        </li>
      <?php endforeach; endif; ?>
    </ul>
  </section>
</div>
<?php $this->load->view('obsidian/shell_close'); ?>

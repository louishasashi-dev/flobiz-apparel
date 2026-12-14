<?php
$active = 'keuangan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_keuangan', array('tab_active' => 'insentif'));
$roles = $hitung['roles'];
$total_hitung = (int) $hitung['total'];
$total_baris = isset($total_tersimpan) ? (int) $total_tersimpan : 0;
$total_acuan = $total_baris > 0 ? $total_baris : $total_hitung;
$lewat_pagu = $pagu !== NULL && $total_acuan > $pagu;
$tarif_teks = function ($key, $tarif) {
	if ($key === 'kasir') { return rupiah((int) $tarif).' / pesanan'; }
	if ($key === 'gudang') { return rupiah((int) $tarif).' / pcs'; }
	return number_format((float) $tarif, 2, ',', '.').'%';
};
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Insentif Staf</h1>
    <p class="mt-1 text-xs text-slate-500">Hitung, simpan draft, finalkan, lalu bayar. Pembayaran dicatat sebagai biaya dan kas keluar.</p>
  </div>
  <form method="get" action="<?= site_url('keuangan/insentif') ?>" class="flex items-end gap-2">
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Periode</label>
      <input type="month" name="periode" value="<?= html_escape($periode) ?>" class="h-10 rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <button type="submit" class="inline-flex h-10 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300 hover:bg-[#22252b]">Tampilkan</button>
  </form>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>
<?php if (!empty($terkunci)): ?>
  <div class="mb-4 rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">Periode <?= html_escape($periode) ?> sudah final dan terkunci. Hitung ulang tidak tersedia.</div>
<?php endif; ?>
<?php if (!empty($lewat_pagu)): ?>
  <div class="mb-4 rounded-lg border-2 border-[#e5252a] bg-[#e5252a]/15 px-4 py-3 text-sm font-black text-[#ff8a8e]">Total insentif <?= rupiah($total_acuan) ?> melebihi pagu pos insentif <?= rupiah($pagu) ?> (selisih <?= rupiah($total_acuan - $pagu) ?>). Peringatan saja, bukan penolakan.</div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Insentif</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= rupiah($total_acuan) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= $total_baris > 0 ? 'Tersimpan ('.count($rows).' baris)' : 'Hasil hitung, belum disimpan' ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pagu Pos Insentif</div>
    <div class="mt-1 text-xl font-black <?= $lewat_pagu ? 'text-[#ff8a8e]' : 'text-slate-100' ?>"><?= $pagu !== NULL ? rupiah($pagu) : 'Belum diatur' ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Diatur di Keuangan &gt; Anggaran</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Status Periode</div>
    <div class="mt-1 text-xl font-black <?= !empty($terkunci) ? 'text-emerald-300' : 'text-amber-300' ?>"><?= !empty($terkunci) ? 'Final (terkunci)' : ($total_baris > 0 ? 'Draft' : 'Belum dihitung') ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= !empty($bulan_berjalan) && date('Y-m-d') < date('Y-m-t') ? 'Bulan belum berakhir; finalkan setelah bulan selesai.' : 'Periode '.html_escape($periode) ?></div>
  </div>
</div>

<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Rincian Dasar per Peran</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Total per peran dibagi rata ke user aktif peran itu, kecuali kasir: dihitung dari pesanan milik kasir masing-masing. Admin dan customer tidak dapat insentif.</p>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Peran</th><th class="px-4 py-3">Dasar</th><th class="px-4 py-3 text-right">Nilai Dasar</th><th class="px-4 py-3">Tarif</th><th class="px-4 py-3 text-right">Total Peran</th><th class="px-4 py-3 text-right">User Aktif</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php foreach ($roles as $key => $r): ?>
          <tr>
            <td class="px-4 py-3 font-bold text-slate-200"><?= html_escape($r['label']) ?></td>
            <td class="px-4 py-3 text-slate-400"><?= html_escape($r['dasar_label']) ?><?= $r['catatan'] !== '' ? '<div class="mt-0.5 text-[10px] text-amber-300">'.html_escape($r['catatan']).'</div>' : '' ?></td>
            <td class="px-4 py-3 text-right font-bold text-slate-100"><?= in_array($key, array('kasir', 'gudang'), TRUE) ? number_format((int) $r['dasar'], 0, ',', '.') : rupiah((int) $r['dasar']) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= $tarif_teks($key, $r['tarif']) ?></td>
            <td class="px-4 py-3 text-right font-black text-[#ffb300]"><?= rupiah((int) $r['total']) ?></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= count($r['users']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot class="border-t border-[#282b32] bg-[#0c0e12]/60">
        <tr><th class="px-4 py-3 text-[10px] uppercase tracking-wider text-slate-500" colspan="4">Total Insentif Hasil Hitung</th><th class="px-4 py-3 text-right font-black text-slate-100"><?= rupiah($total_hitung) ?></th><th class="px-4 py-3"></th></tr>
      </tfoot>
    </table>
  </div>
  <?php if (empty($terkunci)): ?>
  <div class="flex flex-wrap items-center gap-2 border-t border-[#282b32] px-5 py-4">
    <form method="post" action="<?= site_url('keuangan/simpan_insentif') ?>">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <input type="hidden" name="periode" value="<?= html_escape($periode) ?>">
      <button type="submit" class="inline-flex h-10 items-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Hitung Ulang &amp; Simpan Draft</button>
    </form>
    <form method="post" action="<?= site_url('keuangan/final_insentif') ?>" id="form-final-insentif">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <input type="hidden" name="periode" value="<?= html_escape($periode) ?>">
      <button type="submit" class="inline-flex h-10 items-center rounded-xl border border-emerald-500/40 px-4 text-xs font-extrabold text-emerald-300 hover:bg-emerald-500/10">Finalkan Periode</button>
    </form>
    <p class="text-[10px] text-slate-500">Hitung ulang hanya mengganti draft. Setelah final, periode terkunci.</p>
  </div>
  <?php endif; ?>
</section>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Daftar per Orang</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Peran lain dibagi rata (dibulatkan ke bawah). Kasir memakai jumlah pesanan miliknya sendiri.</p>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Peran</th><th class="px-4 py-3 text-right">Dasar</th><th class="px-4 py-3">Tarif</th><th class="px-4 py-3 text-right">Jumlah</th><th class="px-4 py-3">Status</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($rows)): ?>
          <tr><td colspan="6" class="px-4 py-4 text-slate-500">Belum ada draft. Klik "Hitung Ulang &amp; Simpan Draft".</td></tr>
        <?php else: foreach ($rows as $b): ?>
          <tr>
            <td class="px-4 py-3 font-bold text-slate-200"><?= html_escape($b->user_name !== NULL ? $b->user_name : '(user dihapus)') ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape(isset($roles[$b->peran]) ? $roles[$b->peran]['label'] : $b->peran) ?></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= in_array($b->peran, array('kasir', 'gudang'), TRUE) ? number_format((int) $b->dasar_nilai, 0, ',', '.') : rupiah((int) $b->dasar_nilai) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= $tarif_teks($b->peran, $b->tarif) ?></td>
            <td class="px-4 py-3 text-right font-black text-slate-100"><?= rupiah((int) $b->jumlah) ?></td>
            <td class="px-4 py-3"><span class="text-[10px] font-bold uppercase <?= $b->status === 'draft' ? 'text-amber-300' : 'text-emerald-300' ?>"><?= html_escape($b->status) ?></span></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
      <?php if (!empty($rows)): ?>
      <tfoot class="border-t border-[#282b32] bg-[#0c0e12]/60">
        <tr><th class="px-4 py-3 text-[10px] uppercase tracking-wider text-slate-500" colspan="4">Total Tersimpan</th><th class="px-4 py-3 text-right font-black text-slate-100"><?= rupiah($total_baris) ?></th><th class="px-4 py-3"></th></tr>
      </tfoot>
      <?php endif; ?>
    </table>
  </div>
</section>

<?php if (!empty($total_bayar) && empty($sudah_dibayar)): ?>
<section class="mt-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Pembayaran Insentif Final</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Satu biaya per orang, kas keluar dari rekening yang dipilih. Total <?= rupiah($total_bayar) ?>.</p>
  </div>
  <form method="post" action="<?= site_url('keuangan/bayar_insentif') ?>" class="flex flex-wrap items-end gap-3 px-5 py-4" onsubmit="return confirm('Bayar seluruh insentif final periode ini? Saldo kas akan berkurang <?= rupiah($total_bayar) ?> dan tidak bisa dibatalkan lewat hapus biaya.');">
    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
    <input type="hidden" name="periode" value="<?= html_escape($periode) ?>">
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal Bayar</label>
      <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" class="h-10 rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Rekening</label>
      <select name="rekening_id" required class="h-10 rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        <option value="">- Pilih rekening -</option>
        <?php foreach ($rekening_aktif as $rk): ?>
          <option value="<?= (int) $rk->id ?>"><?= html_escape($rk->nama) ?> (<?= rupiah((int) $rk->saldo) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="inline-flex h-10 items-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Bayar Insentif</button>
  </form>
</section>
<?php elseif (!empty($sudah_dibayar)): ?>
<div class="mt-5 rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">Insentif periode <?= html_escape($periode) ?> sudah dibayar. Tidak bisa dibayar dua kali.</div>
<?php endif; ?>

<?php if (empty($terkunci) && !empty($bulan_berjalan) && date('Y-m-d') < date('Y-m-t')): ?>
<script>
(function () {
  var f = document.getElementById('form-final-insentif');
  if (!f) { return; }
  f.addEventListener('submit', function (e) {
    if (!confirm('Bulan belum berakhir. Finalkan periode ini sekarang? Setelah final, periode terkunci dan tidak bisa dihitung ulang.')) {
      e.preventDefault();
    }
  });
})();
</script>
<?php endif; ?>

<?php $this->load->view('obsidian/shell_close'); ?>

<?php
$active = 'keuangan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_keuangan', array('tab_active' => 'hutang_piutang'));
$badge = array(
  'belum' => array('Belum', 'bg-[#282b32] text-slate-300'),
  'sebagian' => array('Sebagian', 'bg-[#ffb300]/15 text-[#ffb300]'),
  'lunas' => array('Lunas', 'bg-[#10b981]/15 text-[#10b981]'),
  'lewat' => array('Lewat tempo', 'bg-[#ef4444]/15 text-[#ff8a8e]'),
);
$b = isset($badge[$row->status]) ? $badge[$row->status] : array($row->status, 'bg-[#282b32] text-slate-400');
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100"><?= html_escape($row->kode) ?> <span class="rounded px-2 py-0.5 align-middle text-[10px] font-bold <?= $b[1] ?>"><?= html_escape($b[0]) ?></span></h1>
    <p class="mt-1 text-xs text-slate-500"><?= $row->jenis === 'hutang' ? 'Hutang' : 'Piutang' ?> kepada <?= html_escape($row->pihak) ?>. Pembayaran menggerakkan buku kas.</p>
  </div>
  <a href="<?= site_url('hutang_piutang') ?>" class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Kembali</a>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Jumlah</div>
    <div class="mt-1 text-lg font-black text-slate-100"><?= rupiah((int) $row->jumlah) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Tanggal <?= html_escape(date('d/m/Y', strtotime($row->tanggal))) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Terbayar</div>
    <div class="mt-1 text-lg font-black text-emerald-300"><?= rupiah((int) $row->terbayar) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= (int) $row->n_bayar ?> pembayaran</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Sisa</div>
    <div class="mt-1 text-lg font-black text-[#ffb300]"><?= rupiah((int) $row->sisa) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Tidak boleh dibayar melebihi ini</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Jatuh Tempo</div>
    <div class="mt-1 text-lg font-black <?= $row->status === 'lewat' ? 'text-[#ff8a8e]' : 'text-slate-100' ?>"><?= $row->jatuh_tempo ? html_escape(date('d/m/Y', strtotime($row->jatuh_tempo))) : '-' ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= $row->kontak ? html_escape($row->kontak) : 'Tanpa kontak' ?></div>
  </div>
</div>

<?php if ((int) $row->sisa > 0 && (int) $row->is_batal !== 1): ?>
<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200"><?= $row->jenis === 'hutang' ? 'Catat Pembayaran Hutang' : 'Catat Penerimaan Piutang' ?></h2>
    <p class="mt-0.5 text-[11px] text-slate-500"><?= $row->jenis === 'hutang' ? 'Mutasi keluar dari rekening; ditolak bila saldo kurang.' : 'Mutasi masuk ke rekening yang dipilih.' ?></p>
  </div>
  <div class="p-5">
    <form method="post" action="<?= site_url('hutang_piutang/bayar/'.$row->id) ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal *</label>
        <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jumlah (Rp) *</label>
        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="jumlah" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="0">
      </div>
      <div class="xl:col-span-2">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Rekening *</label>
        <select name="rekening_id" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <option value="">- Pilih rekening aktif -</option>
          <?php foreach ($rekening_aktif as $rk): ?>
            <option value="<?= (int) $rk->id ?>"><?= html_escape($rk->nama) ?> (<?= rupiah((int) $rk->saldo) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="sm:col-span-2 xl:col-span-4">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Keterangan</label>
        <input name="keterangan" maxlength="255" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Opsional">
      </div>
      <div class="sm:col-span-2 xl:col-span-4">
        <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]"><?= $row->jenis === 'hutang' ? 'Catat Pembayaran' : 'Catat Penerimaan' ?></button>
      </div>
    </form>
  </div>
</section>
<?php endif; ?>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Riwayat Pembayaran</h2>
    <p class="mt-0.5 text-[11px] text-slate-500">Hapus pembayaran untuk koreksi; mutasi kas pasangannya ikut dihapus.</p>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Rekening</th><th class="px-4 py-3">Keterangan</th><th class="px-4 py-3 text-right">Jumlah</th><th class="px-4 py-3"></th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($bayar)): ?>
          <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada pembayaran.</td></tr>
        <?php else: foreach ($bayar as $p): ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 text-slate-300"><?= html_escape(date('d/m/Y', strtotime($p->tanggal))) ?></td>
            <td class="px-4 py-3 text-slate-100"><?= html_escape($p->rekening_nama ? $p->rekening_nama : '(rekening terhapus)') ?></td>
            <td class="px-4 py-3 text-slate-400"><?= html_escape($p->keterangan ? $p->keterangan : '-') ?></td>
            <td class="px-4 py-3 text-right font-bold text-slate-100"><?= rupiah((int) $p->jumlah) ?></td>
            <td class="px-4 py-3 text-right">
              <form method="post" action="<?= site_url('hutang_piutang/hapus_bayar/'.$p->id) ?>" class="inline" onsubmit="return confirm('Hapus pembayaran ini? Mutasi kas pasangannya ikut dihapus dan status kembali dihitung.')">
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
<?php $this->load->view('obsidian/shell_close'); ?>

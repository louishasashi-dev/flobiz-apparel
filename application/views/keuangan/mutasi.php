<?php
$active = 'keuangan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_keuangan', array('tab_active' => 'mutasi'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Mutasi Rekening</h1>
    <p class="mt-1 text-xs text-slate-500">Buku kas: pemasukan manual, transfer antar rekening, dan mutasi otomatis dari biaya. Saldo berjalan = saldo awal + masuk - keluar.</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<?php if (!empty($penjualan_tertinggal)): ?>
  <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-[#ffb300]/40 bg-[#ffb300]/10 px-4 py-3">
    <div class="text-sm text-[#ffb300]"><?= (int) $penjualan_tertinggal ?> pesanan berstatus selesai belum punya mutasi penjualan.</div>
    <form method="post" action="<?= site_url('keuangan/catat_penjualan_tertinggal') ?>" onsubmit="return confirm('Catat mutasi penjualan untuk semua pesanan selesai yang belum tercatat?')">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <button class="inline-flex h-9 items-center rounded-xl bg-[#ffb300] px-3 text-[11px] font-extrabold text-black hover:bg-[#e0a000]">Catat sekarang</button>
    </form>
  </div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Masuk</div>
    <div class="mt-1 text-xl font-black text-emerald-300"><?= rupiah($total_masuk) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Keluar</div>
    <div class="mt-1 text-xl font-black text-[#ff8a8e]"><?= rupiah($total_keluar) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Selisih Periode</div>
    <div class="mt-1 text-xl font-black <?= $selisih_periode < 0 ? 'text-[#ff8a8e]' : 'text-[#ffb300]' ?>"><?= rupiah($selisih_periode) ?></div>
    <div class="mt-1 text-[10px] text-slate-500"><?= html_escape($filter_dari ? $filter_dari : 'awal') ?> s/d <?= html_escape($filter_sampai ? $filter_sampai : 'sekarang') ?></div>
  </div>
</div>

<div class="mb-5 grid grid-cols-1 gap-5 xl:grid-cols-2">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Pemasukan Manual</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Contoh: setoran modal. Kode MT dibuat otomatis oleh server.</p>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('keuangan/simpan_pemasukan') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal *</label>
          <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jumlah (Rp) *</label>
          <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="jumlah" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="0">
        </div>
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Rekening *</label>
          <select name="rekening_id" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="">- Pilih rekening aktif -</option>
            <?php foreach ($rekening_aktif as $r): ?>
              <option value="<?= (int) $r->id ?>"><?= html_escape($r->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Keterangan *</label>
          <input name="keterangan" required maxlength="255" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Contoh: Setoran modal">
        </div>
        <div class="sm:col-span-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Catat Pemasukan</button>
        </div>
      </form>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Transfer Antar Rekening</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Satu transaksi, dua mutasi. Ditolak bila saldo asal kurang.</p>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('keuangan/simpan_transfer') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal *</label>
          <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jumlah (Rp) *</label>
          <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="jumlah" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="0">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Dari Rekening *</label>
          <select name="asal_id" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="">- Pilih asal -</option>
            <?php foreach ($rekening_aktif as $r): ?>
              <option value="<?= (int) $r->id ?>"><?= html_escape($r->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Ke Rekening *</label>
          <select name="tujuan_id" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="">- Pilih tujuan -</option>
            <?php foreach ($rekening_aktif as $r): ?>
              <option value="<?= (int) $r->id ?>"><?= html_escape($r->nama) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Keterangan</label>
          <input name="keterangan" maxlength="255" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Opsional; bila kosong diisi otomatis">
        </div>
        <div class="sm:col-span-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Catat Transfer</button>
        </div>
      </form>
    </div>
  </section>
</div>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="flex flex-wrap items-end justify-between gap-3 border-b border-[#282b32] px-5 py-4">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Daftar Mutasi</h2>
      <p class="mt-0.5 text-[11px] text-slate-500"><?= count($rows) ?> baris pada periode terpilih.</p>
    </div>
    <form method="get" action="<?= site_url('keuangan/mutasi') ?>" class="flex flex-wrap items-end gap-2">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Rekening</label>
        <select name="rekening_id" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <option value="0">Semua</option>
          <?php foreach ($rekening_semua as $r): ?>
            <option value="<?= (int) $r->id ?>" <?= $filter_rekening === (int) $r->id ? 'selected' : '' ?>><?= html_escape($r->nama) ?><?= (int) $r->is_active === 1 ? '' : ' (nonaktif)' ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Dari</label>
        <input type="date" name="dari" value="<?= html_escape($filter_dari) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Sampai</label>
        <input type="date" name="sampai" value="<?= html_escape($filter_sampai) ?>" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis</label>
        <select name="jenis" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <option value="">Semua</option>
          <option value="masuk" <?= $filter_jenis === 'masuk' ? 'selected' : '' ?>>Masuk</option>
          <option value="keluar" <?= $filter_jenis === 'keluar' ? 'selected' : '' ?>>Keluar</option>
        </select>
      </div>
      <button class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Filter</button>
    </form>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Rekening</th><th class="px-4 py-3">Keterangan</th><th class="px-4 py-3 text-right">Masuk</th><th class="px-4 py-3 text-right">Keluar</th><th class="px-4 py-3 text-right">Saldo Setelah</th><th class="px-4 py-3"></th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($rows)): ?>
          <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada mutasi pada periode ini.</td></tr>
        <?php else: foreach ($rows as $m): ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 text-slate-300"><?= html_escape(date('d/m/Y', strtotime($m->tanggal))) ?></td>
            <td class="px-4 py-3 font-mono text-[11px] font-bold text-[#ffb300]"><?= html_escape($m->kode) ?></td>
            <td class="px-4 py-3 text-slate-100"><?= html_escape($m->rekening_nama ? $m->rekening_nama : '(rekening terhapus)') ?></td>
            <td class="px-4 py-3 text-slate-400"><?= html_escape($m->keterangan ? $m->keterangan : '-') ?><div class="mt-1"><?php
              $sumber = (string) $m->sumber;
              $badge = array(
                'penjualan' => array('Penjualan', 'bg-[#10b981]/15 text-[#10b981]'),
                'belanja' => array('Belanja', 'bg-[#38bdf8]/15 text-[#38bdf8]'),
                'produksi' => array('Produksi', 'bg-[#a78bfa]/15 text-[#a78bfa]'),
                'hutang' => array('Hutang', 'bg-[#ef4444]/15 text-[#ff8a8e]'),
                'piutang' => array('Piutang', 'bg-[#10b981]/15 text-[#10b981]'),
                'biaya' => array('Biaya', 'bg-[#282b32] text-slate-400'),
                'manual' => array('Manual', 'bg-[#282b32] text-slate-400'),
                'transfer' => array('Transfer', 'bg-[#ffb300]/15 text-[#ffb300]'),
              );
              $b = isset($badge[$sumber]) ? $badge[$sumber] : array($sumber, 'bg-[#282b32] text-slate-400');
            ?><span class="rounded px-1.5 py-0.5 text-[9px] font-bold <?= $b[1] ?>"><?= html_escape($b[0]) ?></span></div></td>
            <td class="px-4 py-3 text-right font-bold text-emerald-300"><?= $m->jenis === 'masuk' ? rupiah((int) $m->jumlah) : '-' ?></td>
            <td class="px-4 py-3 text-right font-bold text-[#ff8a8e]"><?= $m->jenis === 'keluar' ? rupiah((int) $m->jumlah) : '-' ?></td>
            <td class="px-4 py-3 text-right font-black text-slate-100"><?= rupiah((int) $m->saldo_after) ?></td>
            <td class="px-4 py-3 text-right">
              <?php if ((string) $m->sumber === 'manual'): ?>
                <form method="post" action="<?= site_url('keuangan/hapus_pemasukan/'.$m->id) ?>" class="inline" onsubmit="return confirm('Hapus pemasukan manual ini? Saldo akan disesuaikan.')">
                  <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                  <button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-[11px] font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Hapus</button>
                </form>
              <?php elseif ((string) $m->sumber === 'transfer' && (string) $m->jenis === 'keluar'): ?>
                <form method="post" action="<?= site_url('keuangan/batal_transfer/'.rawurlencode($m->transfer_kode)) ?>" class="inline" onsubmit="return confirm('Batalkan transfer ini? Kedua mutasi akan dihapus.')">
                  <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                  <button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-[11px] font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Batal Transfer</button>
                </form>
              <?php else: ?>
                <span class="text-[10px] text-slate-600">&mdash;</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

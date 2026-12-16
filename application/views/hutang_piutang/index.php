<?php
$active = 'keuangan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_keuangan', array('tab_active' => 'hutang_piutang'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Hutang &amp; Piutang</h1>
    <p class="mt-1 text-xs text-slate-500">Mencatat tidak menggerakkan kas. Kas bergerak saat pembayaran hutang (keluar) atau penerimaan piutang (masuk).</p>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Hutang Beredar</div>
    <div class="mt-1 text-xl font-black text-[#ff8a8e]"><?= rupiah($total_hutang) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Sisa hutang aktif</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Piutang Beredar</div>
    <div class="mt-1 text-xl font-black text-emerald-300"><?= rupiah($total_piutang) ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Sisa piutang aktif</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Lewat Jatuh Tempo</div>
    <div class="mt-1 text-xl font-black text-[#ffb300]"><?= (int) $jumlah_lewat ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Belum lunas dan sudah lewat tanggal</div>
  </div>
</div>

<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="flex items-center justify-between gap-3 border-b border-[#282b32] px-5 py-4">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200"><?= $edit ? 'Ubah Hutang / Piutang' : 'Tambah Hutang / Piutang' ?></h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Kode dibuat otomatis oleh server. Ubah/batal hanya bila belum ada pembayaran.</p>
    </div>
    <?php if ($edit): ?><a href="<?= site_url('hutang_piutang') ?>" class="text-xs font-bold text-slate-400 hover:text-white">Batal edit</a><?php endif; ?>
  </div>
  <div class="p-5">
    <form method="post" action="<?= site_url('hutang_piutang/simpan') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
      <input type="hidden" name="id" value="<?= $edit ? (int) $edit->id : 0 ?>">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis *</label>
        <select name="jenis" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php $jenis_edit = $edit ? (string) $edit->jenis : 'hutang'; ?>
          <option value="hutang" <?= $jenis_edit === 'hutang' ? 'selected' : '' ?>>Hutang (kewajiban kita)</option>
          <option value="piutang" <?= $jenis_edit === 'piutang' ? 'selected' : '' ?>>Piutang (tagihan kita)</option>
        </select>
      </div>
      <div class="xl:col-span-2">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Pihak *</label>
        <input name="pihak" required maxlength="150" value="<?= html_escape($edit ? $edit->pihak : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Nama supplier / pelanggan / karyawan">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kontak</label>
        <input name="kontak" maxlength="100" value="<?= html_escape($edit ? (string) $edit->kontak : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="No. HP / email">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal *</label>
        <input type="date" name="tanggal" required value="<?= html_escape($edit ? $edit->tanggal : date('Y-m-d')) ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jatuh Tempo</label>
        <input type="date" name="jatuh_tempo" value="<?= html_escape($edit ? (string) $edit->jatuh_tempo : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jumlah (Rp) *</label>
        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="jumlah" required value="<?= $edit ? (int) $edit->jumlah : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="0">
      </div>
      <div class="sm:col-span-2 xl:col-span-4">
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Keterangan</label>
        <input name="keterangan" maxlength="255" value="<?= html_escape($edit ? (string) $edit->keterangan : '') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Opsional">
      </div>
      <div class="sm:col-span-2 xl:col-span-4">
        <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]"><?= $edit ? 'Simpan Perubahan' : 'Catat' ?></button>
      </div>
    </form>
  </div>
</section>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="flex flex-wrap items-end justify-between gap-3 border-b border-[#282b32] px-5 py-4">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Daftar Hutang &amp; Piutang</h2>
      <p class="mt-0.5 text-[11px] text-slate-500"><?= count($rows) ?> baris aktif. Data batal tidak dihitung.</p>
    </div>
    <form method="get" action="<?= site_url('hutang_piutang') ?>" class="flex flex-wrap items-end gap-2">
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis</label>
        <select name="jenis" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <option value="">Semua</option>
          <option value="hutang" <?= $filter_jenis === 'hutang' ? 'selected' : '' ?>>Hutang</option>
          <option value="piutang" <?= $filter_jenis === 'piutang' ? 'selected' : '' ?>>Piutang</option>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status</label>
        <select name="status" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
          <option value="">Semua</option>
          <option value="belum" <?= $filter_status === 'belum' ? 'selected' : '' ?>>Belum</option>
          <option value="sebagian" <?= $filter_status === 'sebagian' ? 'selected' : '' ?>>Sebagian</option>
          <option value="lunas" <?= $filter_status === 'lunas' ? 'selected' : '' ?>>Lunas</option>
          <option value="lewat" <?= $filter_status === 'lewat' ? 'selected' : '' ?>>Lewat tempo</option>
        </select>
      </div>
      <div>
        <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Cari Pihak</label>
        <input name="q" value="<?= html_escape($filter_q) ?>" class="h-9 w-40 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Nama pihak">
      </div>
      <button class="inline-flex h-9 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Filter</button>
    </form>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Pihak</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3 text-right">Jumlah</th><th class="px-4 py-3 text-right">Terbayar</th><th class="px-4 py-3 text-right">Sisa</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($rows)): ?>
          <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada data pada filter ini.</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <?php
            $badge = array(
              'belum' => array('Belum', 'bg-[#282b32] text-slate-300'),
              'sebagian' => array('Sebagian', 'bg-[#ffb300]/15 text-[#ffb300]'),
              'lunas' => array('Lunas', 'bg-[#10b981]/15 text-[#10b981]'),
              'lewat' => array('Lewat tempo', 'bg-[#ef4444]/15 text-[#ff8a8e]'),
            );
            $b = isset($badge[$r->status]) ? $badge[$r->status] : array($r->status, 'bg-[#282b32] text-slate-400');
          ?>
          <tr class="hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 font-mono text-[11px] font-bold text-[#ffb300]"><?= html_escape($r->kode) ?><div class="text-[10px] font-normal text-slate-500"><?= $r->jenis === 'hutang' ? 'Hutang' : 'Piutang' ?></div></td>
            <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($r->pihak) ?><div class="text-[10px] font-normal text-slate-500"><?= html_escape($r->kontak ? $r->kontak : '-') ?><?= $r->keterangan ? ' &middot; '.html_escape($r->keterangan) : '' ?></div></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape(date('d/m/Y', strtotime($r->tanggal))) ?><div class="text-[10px] <?= $r->status === 'lewat' ? 'text-[#ff8a8e]' : 'text-slate-500' ?>">Tempo: <?= $r->jatuh_tempo ? html_escape(date('d/m/Y', strtotime($r->jatuh_tempo))) : '-' ?></div></td>
            <td class="px-4 py-3 text-right text-slate-200"><?= rupiah((int) $r->jumlah) ?></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= rupiah((int) $r->terbayar) ?></td>
            <td class="px-4 py-3 text-right font-bold text-slate-100"><?= rupiah((int) $r->sisa) ?></td>
            <td class="px-4 py-3"><span class="rounded px-2 py-0.5 text-[10px] font-bold <?= $b[1] ?>"><?= html_escape($b[0]) ?></span></td>
            <td class="px-4 py-3">
              <div class="flex flex-wrap justify-end gap-2">
                <a href="<?= site_url('hutang_piutang/detail/'.$r->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Detail / Bayar</a>
                <?php if ((int) $r->n_bayar < 1): ?>
                  <a href="<?= site_url('hutang_piutang?edit='.$r->id) ?>" class="inline-flex h-8 items-center rounded-xl border border-[#282b32] px-3 text-[11px] font-bold text-slate-300 hover:bg-[#22252b]">Edit</a>
                  <form method="post" action="<?= site_url('hutang_piutang/batal/'.$r->id) ?>" class="inline" onsubmit="return confirm('Batalkan data ini? Data batal tidak dihitung dan tidak bisa dipulihkan lewat halaman ini.')">
                    <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                    <button class="inline-flex h-8 items-center rounded-xl border border-[#e5252a]/40 px-3 text-[11px] font-bold text-[#ff5a5f] hover:bg-[#e5252a]/10">Batalkan</button>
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

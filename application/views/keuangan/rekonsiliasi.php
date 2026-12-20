<?php
$active = 'keuangan';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_keuangan', array('tab_active' => 'rekonsiliasi'));
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Rekonsiliasi Bank</h1>
    <p class="mt-1 text-xs text-slate-500">Bandingkan saldo bank (rekening koran) dengan saldo buku per tanggal. Rekonsiliasi tidak mengubah mutasi/saldo.</p>
  </div>
  <form method="get" action="<?= site_url('keuangan/rekonsiliasi') ?>" class="flex items-center gap-2">
    <input type="date" name="tanggal" value="<?= html_escape($tanggal) ?>" class="h-10 rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none">
    <button class="h-10 rounded-lg bg-[#e5252a] px-4 text-xs font-bold text-white">Tampilkan</button>
  </form>
</div>

<?php if (!empty($flash)): ?><div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div><?php endif; ?>
<?php if (!empty($error)): ?><div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-[#ff8a8e]"><?= html_escape($error) ?></div><?php endif; ?>
<?php if (!empty($butuh_migration)): ?><div class="mb-4 rounded-lg border border-[#ffb300]/40 bg-[#ffb300]/10 px-4 py-3 text-sm text-amber-200">Tabel <strong>rekonsiliasi_bank</strong> belum tersedia. Jalankan <strong>database/migrations/030_rekonsiliasi_bank.sql</strong> terlebih dahulu.</div><?php endif; ?>

<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Rekonsiliasi per <?= html_escape($tanggal) ?></h2>
    <p class="mt-1 text-[11px] text-slate-500">Saldo buku dihitung server-side (saldo awal + mutasi sampai tanggal). Isi saldo bank lalu simpan.</p>
  </div>
  <form method="post" action="<?= site_url('keuangan/simpan_rekonsiliasi') ?>">
    <input type="hidden" name="<?= $csrf_name ?>" value="<?= $csrf_hash ?>">
    <input type="hidden" name="tanggal" value="<?= html_escape($tanggal) ?>">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[980px] text-left text-xs">
        <thead class="bg-[#16181d] text-[10px] font-bold uppercase tracking-widest text-slate-500">
          <tr><th class="px-4 py-3">Rekening</th><th class="px-4 py-3 text-right">Saldo Buku (sistem)</th><th class="px-4 py-3 text-right">Saldo Bank (rekening koran)</th><th class="px-4 py-3 text-right">Selisih</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Catatan (wajib bila selisih)</th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($rows)): ?><tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada rekening aktif.</td></tr><?php endif; ?>
          <?php foreach ($rows as $r): $sel = (int)$r->saldo_bank - (int)$r->saldo_buku; ?>
            <tr class="hover:bg-[#171a1f]">
              <td class="px-4 py-3 font-semibold text-slate-100"><?= html_escape($r->nama) ?><div class="text-[10px] uppercase text-slate-500"><?= html_escape($r->jenis) ?></div></td>
              <td class="px-4 py-3 text-right font-bold text-slate-200"><?= rupiah($r->saldo_buku) ?></td>
              <td class="px-4 py-3 text-right">
                <input name="items[<?= (int)$r->id ?>][saldo_bank]" type="text" inputmode="numeric" autocomplete="off" data-rupiah value="<?= (int)$r->saldo_bank ?>" class="h-9 w-44 rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-right text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
              </td>
              <td class="px-4 py-3 text-right font-bold <?= $r->tersimpan ? ($sel===0?'text-emerald-400':'text-[#ff8a8e]') : 'text-slate-500' ?>"><?= $r->tersimpan ? rupiah($sel) : '-' ?></td>
              <td class="px-4 py-3">
                <?php if ($r->tersimpan): ?><span class="rounded border px-2 py-1 text-[10px] font-bold <?= $sel===0 ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-[#ef4444]/40 bg-[#ef4444]/10 text-[#ff8a8e]' ?>"><?= $sel===0 ? 'Cocok' : 'Selisih' ?></span>
                <?php else: ?><span class="text-[10px] text-slate-500">Belum disimpan</span><?php endif; ?>
              </td>
              <td class="px-4 py-3"><input name="items[<?= (int)$r->id ?>][catatan]" type="text" maxlength="255" value="<?= html_escape($r->catatan) ?>" class="h-9 w-full min-w-[220px] rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70" placeholder="Catatan selisih"></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="flex items-center justify-between gap-3 border-t border-[#282b32] px-5 py-4">
      <p class="text-[11px] text-slate-500">Simpan ulang tanggal & rekening yang sama akan memperbarui data (bukan dobel).</p>
      <button type="submit" class="h-10 rounded-xl bg-[#e5252a] px-5 text-xs font-bold text-white transition hover:bg-[#c81f24]" <?= !empty($butuh_migration) ? 'disabled' : '' ?>>Simpan Rekonsiliasi</button>
    </div>
  </form>
</section>

<section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4"><h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Riwayat Rekonsiliasi</h2></div>
  <div class="overflow-x-auto">
    <table class="w-full min-w-[980px] text-left text-xs">
      <thead class="bg-[#16181d] text-[10px] font-bold uppercase tracking-widest text-slate-500">
        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Rekening</th><th class="px-4 py-3 text-right">Saldo Bank</th><th class="px-4 py-3 text-right">Saldo Buku (snapshot)</th><th class="px-4 py-3 text-right">Selisih</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Catatan</th><th class="px-4 py-3">Pencatat</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($riwayat)): ?><tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada rekonsiliasi tersimpan.</td></tr><?php endif; ?>
        <?php foreach ($riwayat as $h): $beda = ((int)$h->buku_sekarang !== (int)$h->saldo_buku); ?>
          <tr class="hover:bg-[#171a1f]">
            <td class="px-4 py-3 text-slate-300"><?= html_escape($h->tanggal) ?></td>
            <td class="px-4 py-3 font-semibold text-slate-100"><?= html_escape($h->rekening_nama) ?></td>
            <td class="px-4 py-3 text-right text-slate-200"><?= rupiah((int)$h->saldo_bank) ?></td>
            <td class="px-4 py-3 text-right text-slate-200">
              <?= rupiah((int)$h->saldo_buku) ?>
              <?php if ($beda): ?><div class="mt-1 text-[10px] font-normal text-[#ffb300]">Buku sekarang: <?= rupiah((int)$h->buku_sekarang) ?></div><?php endif; ?>
            </td>
            <td class="px-4 py-3 text-right font-bold <?= ((int)$h->selisih===0)?'text-emerald-400':'text-[#ff8a8e]' ?>"><?= rupiah((int)$h->selisih) ?></td>
            <td class="px-4 py-3"><span class="rounded border px-2 py-1 text-[10px] font-bold <?= ((int)$h->selisih===0) ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-[#ef4444]/40 bg-[#ef4444]/10 text-[#ff8a8e]' ?>"><?= ((int)$h->selisih===0)?'Cocok':'Selisih' ?></span></td>
            <td class="px-4 py-3 text-slate-400"><?= html_escape((string)$h->catatan) ?></td>
            <td class="px-4 py-3 text-slate-500"><?= html_escape((string)$h->pembuat_nama) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php $this->load->view('obsidian/shell_close'); ?>

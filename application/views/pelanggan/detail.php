<?php
$active = 'promo';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$tier = member_tier($member->points);
$tier_badge = 'Regular';
$tier_class = 'bg-[#282b32] text-slate-400';
if ((int) $member->points >= 300) { $tier_badge = 'VIP Emas'; $tier_class = 'bg-[#ffb300]/15 text-[#ffb300]'; }
elseif ((int) $member->points >= 100) { $tier_badge = 'Silver'; $tier_class = 'bg-slate-400/15 text-slate-300'; }
$toggle_label = (int) $member->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan';
$toggle_confirm = (int) $member->is_active === 1 ? 'Nonaktifkan akun pelanggan ini?' : 'Aktifkan kembali akun pelanggan ini?';
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <a href="<?= site_url('pelanggan') ?>" class="text-[11px] font-bold text-slate-500 hover:text-slate-200">&larr; Kembali ke daftar</a>
    <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-100"><?= html_escape($member->name) ?></h1>
    <p class="mt-1 text-xs text-slate-500">@<?= html_escape($member->username) ?> &middot; <?= html_escape($member->email) ?></p>
  </div>
  <form method="post" action="<?= site_url('pelanggan/toggle_status') ?>" onsubmit="return confirm(<?= html_escape(json_encode($toggle_confirm)) ?>);">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="id" value="<?= (int) $member->id ?>">
    <button type="submit" class="rounded-md px-4 py-2 text-xs font-black transition <?= (int) $member->is_active === 1 ? 'border border-[#ef4444]/40 bg-[#ef4444]/10 text-red-300 hover:bg-[#ef4444]/20' : 'border border-[#10b981]/40 bg-[#10b981]/10 text-emerald-300 hover:bg-[#10b981]/20' ?>"><?= $toggle_label ?></button>
  </form>
</div>

<?php if (!empty($flash)): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="mb-4 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-red-300"><?= html_escape($error) ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Poin</div>
    <div class="mt-2 text-2xl font-black text-[#ffb300]"><?= number_format((int) $member->points, 0, ',', '.') ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Jumlah Pesanan</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= (int) $summary->order_count ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Belanja Selesai</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= rupiah($summary->total_spent) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Status</div>
    <div class="mt-2"><span class="rounded-md px-2 py-1 text-[10px] font-black <?= (int) $member->is_active === 1 ? 'bg-[#10b981]/15 text-[#10b981]' : 'bg-[#ef4444]/15 text-[#ef4444]' ?>"><?= (int) $member->is_active === 1 ? 'AKTIF' : 'NONAKTIF' ?></span></div>
  </div>
</div>

<div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(320px,0.9fr)_minmax(0,1.1fr)]">
  <section class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Profil & Alamat</h2>
    <div class="mt-4 space-y-3 text-sm">
      <div><div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Nama</div><div class="mt-1 text-slate-100"><?= html_escape($member->name) ?></div></div>
      <div><div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Email</div><div class="mt-1 text-slate-100"><?= html_escape($member->email) ?></div></div>
      <div><div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Telepon</div><div class="mt-1 text-slate-100"><?= html_escape($member->phone) ?></div></div>
      <div><div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Tier</div><div class="mt-1"><span class="rounded-md px-2 py-1 text-[10px] font-black <?= $tier_class ?>"><?= html_escape($tier_badge) ?></span></div></div>
      <div><div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Alamat</div><div class="mt-1 whitespace-pre-line text-slate-100"><?= html_escape(trim((string) $member->address) !== '' ? $member->address : '-') ?></div></div>
      <div><div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Wilayah</div><div class="mt-1 text-slate-100"><?= html_escape(trim(implode(', ', array_filter(array($member->address_district, $member->address_city, $member->address_province)))) ?: '-') ?></div></div>
      <div class="rounded-none border border-[#ffb300]/30 bg-[#ffb300]/5 p-4">
        <div class="flex justify-between text-[11px] text-slate-400"><span>Progress Poin</span><span class="font-black text-[#ffb300]"><?= (int) $member->points ?></span></div>
        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-[#282b32]"><div class="h-full rounded-full bg-[#ffb300]" style="width:<?= max(0, min(100, (int) $tier->percent)) ?>%"></div></div>
        <div class="mt-2 text-[11px] text-slate-500"><?= $tier->next ? 'Menuju '.$tier->next.' &middot; '.$tier->remaining.' poin lagi' : 'Tier tertinggi tercapai' ?></div>
      </div>
    </div>
  </section>

  <section class="overflow-hidden rounded-none border border-[#282b32] bg-[#1a1c20] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Riwayat Pesanan</h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-[#111317] text-[10px] font-black uppercase tracking-wider text-slate-500">
          <tr><th class="px-5 py-3">Kode</th><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3 text-center">Status</th><th class="px-5 py-3 text-right">Total</th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($orders)): ?>
            <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Belum ada pesanan.</td></tr>
          <?php else: ?>
            <?php foreach ($orders as $o): ?>
              <tr class="hover:bg-[#22252b]">
                <td class="px-5 py-3 font-mono text-slate-300"><?= html_escape($o->code) ?></td>
                <td class="px-5 py-3 text-slate-400"><?= date('d/m/Y H:i', strtotime($o->created_at)) ?></td>
                <td class="px-5 py-3 text-center"><?= status_pill($o->status) ?></td>
                <td class="px-5 py-3 text-right font-bold text-slate-100"><?= rupiah($o->total) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
<?php $this->load->view('obsidian/shell_close'); ?>

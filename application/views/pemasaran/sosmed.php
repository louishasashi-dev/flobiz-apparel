<?php
$active = 'pemasaran';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$this->load->view('partials/tab_pemasaran', array('tab_active' => 'sosmed'));
$status_labels = array('ide' => 'Ide', 'dijadwalkan' => 'Dijadwalkan', 'tayang' => 'Tayang', 'batal' => 'Batal');
$jenis_labels = array('foto' => 'Foto', 'video' => 'Video', 'reels' => 'Reels', 'carousel' => 'Carousel', 'story' => 'Story', 'teks' => 'Teks');
$platform_labels = array('instagram' => 'Instagram', 'tiktok' => 'TikTok', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'x' => 'X', 'whatsapp' => 'WhatsApp', 'marketplace' => 'Marketplace');
$ek = $edit_konten;
$em = $edit_metrik;
$jadwal_val = $ek ? str_replace(' ', 'T', substr($ek->jadwal, 0, 16)) : date('Y-m-d\TH:i');
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Sosial Media</h1>
    <p class="mt-1 text-xs text-slate-500">Akun, metrik periodik, dan jadwal konten.</p>
  </div>
  <form method="get" action="<?= site_url('pemasaran/sosmed') ?>" class="flex flex-wrap items-end gap-2 no-print">
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Akun</label>
      <select name="akun" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        <option value="0">Semua</option>
        <?php foreach ($akun as $a): ?><option value="<?= (int) $a->id ?>" <?= $filter_akun === (int) $a->id ? 'selected' : '' ?>><?= html_escape(isset($platform_labels[$a->platform]) ? $platform_labels[$a->platform] : $a->platform) ?> @<?= html_escape($a->handle) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status Konten</label>
      <select name="status" class="h-9 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        <option value="">Semua</option>
        <?php foreach ($status_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $filter_status === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
      </select>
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

<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Total Pengikut</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= number_format((int) $total_pengikut, 0, ',', '.') ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Metrik terbaru tiap akun aktif</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pertumbuhan 30 Hari</div>
    <div class="mt-1 text-xl font-black <?= (int) $pertumbuhan_30 >= 0 ? 'text-[#10b981]' : 'text-[#ff8a8e]' ?>"><?= (int) $pertumbuhan_30 >= 0 ? '+' : '' ?><?= number_format((int) $pertumbuhan_30, 0, ',', '.') ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Indikatif dari metrik tercatat</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Rata-rata Engagement</div>
    <div class="mt-1 text-xl font-black text-[#ffb300]"><?= $engagement === NULL ? '-' : html_escape($engagement).'%' ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Interaksi / jangkauan konten tayang</div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#111317] p-5 shadow-panel">
    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Jadwal 7 Hari</div>
    <div class="mt-1 text-xl font-black text-slate-100"><?= (int) $jadwal_7 ?></div>
    <div class="mt-1 text-[10px] text-slate-500">Konten berstatus dijadwalkan</div>
  </div>
</div>

<?php if ($can_manage): ?>
<div class="mb-5 grid grid-cols-1 gap-4 xl:grid-cols-2">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Tambah Akun</h2>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('pemasaran/simpan_akun') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Platform *</label>
          <select name="platform" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php foreach ($platform_labels as $k => $v): ?><option value="<?= html_escape($k) ?>"><?= html_escape($v) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Handle *</label>
          <input name="handle" required maxlength="80" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">URL</label>
          <input name="url" maxlength="255" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div class="sm:col-span-3">
          <button type="submit" class="inline-flex h-10 items-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Tambah Akun</button>
        </div>
      </form>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Catat Metrik</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Satu metrik per akun per tanggal; data lama diperbarui.</p>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('pemasaran/simpan_metrik') ?>" class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <div class="col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Akun *</label>
          <select name="akun_id" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php foreach ($akun as $a): ?><option value="<?= (int) $a->id ?>" <?= $em && (int) $em->akun_id === (int) $a->id ? 'selected' : '' ?>><?= html_escape(isset($platform_labels[$a->platform]) ? $platform_labels[$a->platform] : $a->platform) ?> @<?= html_escape($a->handle) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Tanggal *</label>
          <input type="date" name="tanggal" required value="<?= $em ? html_escape($em->tanggal) : date('Y-m-d') ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Pengikut *</label>
          <input type="number" name="pengikut" required min="0" max="999999999999" step="1" value="<?= $em ? (int) $em->pengikut : 0 ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jangkauan *</label>
          <input type="number" name="jangkauan" required min="0" max="999999999999" step="1" value="<?= $em ? (int) $em->jangkauan : 0 ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Interaksi *</label>
          <input type="number" name="interaksi" required min="0" max="999999999999" step="1" value="<?= $em ? (int) $em->interaksi : 0 ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div class="col-span-2 sm:col-span-4">
          <button type="submit" class="inline-flex h-10 items-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Simpan Metrik</button>
        </div>
      </form>
    </div>
  </section>
</div>
<?php endif; ?>

<div class="mb-5 grid grid-cols-1 gap-4 xl:grid-cols-3">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel <?= $can_manage ? 'xl:col-span-2' : 'xl:col-span-3' ?>">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200"><?= $ek ? 'Ubah Konten' : 'Tambah Konten' ?></h2>
    </div>
    <div class="p-5">
      <form method="post" action="<?= site_url('pemasaran/simpan_konten') ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <input type="hidden" name="id" value="<?= $ek ? (int) $ek->id : 0 ?>">
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Judul *</label>
          <input name="judul" required maxlength="150" value="<?= $ek ? html_escape($ek->judul) : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Akun *</label>
          <select name="akun_id" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php foreach ($akun as $a): ?><option value="<?= (int) $a->id ?>" <?= $ek && (int) $ek->akun_id === (int) $a->id ? 'selected' : '' ?>><?= html_escape(isset($platform_labels[$a->platform]) ? $platform_labels[$a->platform] : $a->platform) ?> @<?= html_escape($a->handle) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Kampanye</label>
          <select name="kampanye_id" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <option value="0">Tanpa kampanye</option>
            <?php foreach ($kampanye_list as $k): ?><option value="<?= (int) $k->id ?>" <?= $ek && (int) $ek->kampanye_id === (int) $k->id ? 'selected' : '' ?>><?= html_escape($k->nama) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jenis *</label>
          <select name="jenis" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php foreach ($jenis_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $ek && $ek->jenis === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Jadwal *</label>
          <input type="datetime-local" name="jadwal" required value="<?= html_escape($jadwal_val) ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div>
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Status *</label>
          <select name="status" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
            <?php foreach ($status_labels as $k => $v): ?><option value="<?= html_escape($k) ?>" <?= $ek && $ek->status === $k ? 'selected' : '' ?>><?= html_escape($v) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="sm:col-span-2">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Link</label>
          <input name="link" maxlength="255" value="<?= $ek ? html_escape((string) $ek->link) : '' ?>" class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70">
        </div>
        <div class="sm:col-span-2 xl:col-span-4">
          <label class="mb-1 block text-[10px] font-bold uppercase tracking-widest text-slate-500">Caption</label>
          <textarea name="caption" maxlength="500" rows="2" class="w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 py-2 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70"><?= $ek ? html_escape((string) $ek->caption) : '' ?></textarea>
        </div>
        <div class="flex gap-2 sm:col-span-2 xl:col-span-4">
          <button type="submit" class="inline-flex h-10 items-center rounded-xl bg-[#e5252a] px-4 text-xs font-extrabold text-white hover:bg-[#d01e23]">Simpan Konten</button>
          <?php if ($ek): ?><a href="<?= site_url('pemasaran/sosmed') ?>" class="inline-flex h-10 items-center rounded-xl border border-[#282b32] bg-[#1a1c20] px-4 text-xs font-bold text-slate-300">Batal Ubah</a><?php endif; ?>
        </div>
      </form>
    </div>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Rencana 7 Hari</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Kalender ringkas konten terjadwal.</p>
    </div>
    <ul class="divide-y divide-[#282b32] text-xs">
      <?php
      $ada_rencana = FALSE;
      for ($d = 0; $d < 7; $d++):
        $tgl = date('Y-m-d', strtotime('+'.$d.' days'));
        $items = array();
        foreach ($konten as $c) {
          if (substr($c->jadwal, 0, 10) === $tgl) {
            $items[] = $c;
          }
        }
        if (empty($items)) {
          continue;
        }
        $ada_rencana = TRUE;
      ?>
        <li class="px-5 py-3">
          <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500"><?= html_escape(date('d M Y', strtotime($tgl))) ?></div>
          <?php foreach ($items as $c): ?>
            <div class="mt-1 flex items-center justify-between gap-3">
              <div><span class="font-bold text-slate-100"><?= html_escape($c->judul) ?></span><div class="text-[10px] text-slate-500"><?= html_escape(substr($c->jadwal, 11, 5)) ?> &middot; @<?= html_escape($c->handle) ?> &middot; <?= html_escape(isset($status_labels[$c->status]) ? $status_labels[$c->status] : $c->status) ?></div></div>
            </div>
          <?php endforeach; ?>
        </li>
      <?php endfor; ?>
      <?php if (!$ada_rencana): ?><li class="px-5 py-4 text-slate-500">Tidak ada konten pada 7 hari ke depan.</li><?php endif; ?>
    </ul>
  </section>
</div>

<section class="mb-5 rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
  <div class="border-b border-[#282b32] px-5 py-4">
    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Daftar Konten</h2>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
        <tr><th class="px-4 py-3">Jadwal</th><th class="px-4 py-3">Judul</th><th class="px-4 py-3">Akun</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Jangkauan / Interaksi</th><th class="px-4 py-3 text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-[#282b32]">
        <?php if (empty($konten)): ?>
          <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada konten pada filter ini.</td></tr>
        <?php else: foreach ($konten as $c): ?>
          <tr class="align-top hover:bg-[#1a1c20]/60">
            <td class="px-4 py-3 text-slate-300"><?= html_escape($c->jadwal) ?></td>
            <td class="px-4 py-3 font-bold text-slate-100"><?= html_escape($c->judul) ?><div class="text-[10px] text-slate-500"><?= $c->kampanye_nama ? html_escape($c->kampanye_nama) : 'Tanpa kampanye' ?></div></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape(isset($platform_labels[$c->platform]) ? $platform_labels[$c->platform] : $c->platform) ?><div class="text-[10px] text-slate-500">@<?= html_escape($c->handle) ?></div></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape(isset($jenis_labels[$c->jenis]) ? $jenis_labels[$c->jenis] : $c->jenis) ?></td>
            <td class="px-4 py-3 text-slate-300"><?= html_escape(isset($status_labels[$c->status]) ? $status_labels[$c->status] : $c->status) ?></td>
            <td class="px-4 py-3 text-right text-slate-300"><?= $c->jangkauan !== NULL ? number_format((int) $c->jangkauan, 0, ',', '.') : '-' ?> / <?= $c->interaksi !== NULL ? number_format((int) $c->interaksi, 0, ',', '.') : '-' ?></td>
            <td class="px-4 py-3">
              <div class="flex flex-col items-end gap-2">
                <?php if ($can_manage): ?>
                  <a href="<?= site_url('pemasaran/sosmed?edit_konten='.$c->id) ?>" class="text-[11px] font-bold text-[#38bdf8]">Ubah</a>
                  <?php if ($c->status !== 'tayang'): ?>
                    <form method="post" action="<?= site_url('pemasaran/tayang_konten') ?>" class="flex items-center gap-1">
                      <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
                      <input type="hidden" name="id" value="<?= (int) $c->id ?>">
                      <input type="number" name="jangkauan" min="0" max="999999999999" step="1" placeholder="jangkauan" class="h-8 w-20 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100 outline-none focus:border-[#e5252a]/70">
                      <input type="number" name="interaksi" min="0" max="999999999999" step="1" placeholder="interaksi" class="h-8 w-20 rounded-lg border border-[#282b32] bg-[#0c0e12] px-2 text-[11px] text-slate-100 outline-none focus:border-[#e5252a]/70">
                      <button type="submit" class="inline-flex h-8 items-center rounded-xl bg-[#1a1c20] px-2 text-[10px] font-extrabold text-slate-200 hover:bg-[#22252b]">Tayang</button>
                    </form>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="text-[10px] text-slate-600">-</span>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>

<div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Akun Terdaftar</h2>
    </div>
    <ul class="divide-y divide-[#282b32] text-xs">
      <?php if (empty($akun)): ?><li class="px-5 py-4 text-slate-500">Belum ada akun.</li><?php endif; ?>
      <?php foreach ($akun as $a): ?>
        <li class="flex items-center justify-between gap-3 px-5 py-3">
          <div>
            <div class="font-bold text-slate-100"><?= html_escape(isset($platform_labels[$a->platform]) ? $platform_labels[$a->platform] : $a->platform) ?> @<?= html_escape($a->handle) ?></div>
            <div class="text-[10px] text-slate-500"><?= (int) $a->is_active === 1 ? 'Aktif' : 'Nonaktif' ?><?= $a->url ? ' &middot; '.html_escape($a->url) : '' ?></div>
          </div>
          <?php if ($can_manage): ?>
            <form method="post" action="<?= site_url('pemasaran/toggle_akun/'.$a->id) ?>">
              <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
              <button type="submit" class="text-[11px] font-bold <?= (int) $a->is_active === 1 ? 'text-[#ff8a8e]' : 'text-[#10b981]' ?>"><?= (int) $a->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan' ?></button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="rounded-none border border-[#282b32] bg-[#111317] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Metrik Terakhir</h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="border-b border-[#282b32] bg-[#0c0e12]/60 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
          <tr><th class="px-4 py-2.5">Tanggal</th><th class="px-4 py-2.5">Akun</th><th class="px-4 py-2.5 text-right">Pengikut</th><th class="px-4 py-2.5 text-right">Jangkauan</th><th class="px-4 py-2.5 text-right">Interaksi</th></tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php if (empty($metrik)): ?><tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada metrik.</td></tr><?php endif; ?>
          <?php foreach ($metrik as $m): ?>
            <tr>
              <td class="px-4 py-2.5 text-slate-300"><?= html_escape($m->tanggal) ?></td>
              <td class="px-4 py-2.5 text-slate-300"><?= html_escape(isset($platform_labels[$m->platform]) ? $platform_labels[$m->platform] : $m->platform) ?> @<?= html_escape($m->handle) ?></td>
              <td class="px-4 py-2.5 text-right text-slate-100"><?= number_format((int) $m->pengikut, 0, ',', '.') ?></td>
              <td class="px-4 py-2.5 text-right text-slate-300"><?= number_format((int) $m->jangkauan, 0, ',', '.') ?></td>
              <td class="px-4 py-2.5 text-right text-slate-300"><?= number_format((int) $m->interaksi, 0, ',', '.') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
<?php $this->load->view('obsidian/shell_close'); ?>

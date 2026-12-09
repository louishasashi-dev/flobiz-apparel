<?php $this->load->view('obsidian/head'); ?>
<?php $success_flash = $this->session->flashdata('success'); ?>
<?php
$site_name = trim((string) site('name'));
if ($site_name === '') { $site_name = 'Flobiz Apparel'; }
$site_tagline = trim((string) site('tagline'));
$site_address = trim((string) site('address'));
$site_phone = trim((string) site('phone'));
$stats = (isset($stats) && is_array($stats)) ? $stats : array();
$stat_products = isset($stats['products']) && $stats['products'] !== NULL ? (int) $stats['products'] : NULL;
$stat_categories = isset($stats['categories']) && $stats['categories'] !== NULL ? (int) $stats['categories'] : NULL;
?>
<div class="grid min-h-screen lg:grid-cols-2">
  <section class="relative hidden overflow-hidden border-r border-[#282b32] bg-gradient-to-br from-[#111317] via-[#0c0e12] to-[#1a130d] p-12 lg:flex lg:flex-col lg:justify-between">
    <div class="absolute -left-28 top-1/4 h-[420px] w-[420px] rounded-full bg-[#e5252a]/10 blur-[120px]"></div>
    <div class="absolute -bottom-32 -right-20 h-[420px] w-[420px] rounded-full bg-[#ffb300]/10 blur-[120px]"></div>

    <div class="relative flex items-center gap-3">
      <img src="<?= base_url('assets/img/logo/flobiz-logo-all.png') ?>" alt="<?= html_escape($site_name) ?>" class="h-12 w-16 object-contain">
      <div>
        <div class="text-sm font-black tracking-[0.3em] text-slate-100"><?= html_escape(strtoupper($site_name)) ?></div>
        <div class="text-[11px] text-slate-500">Retail Operating Console</div>
      </div>
    </div>

    <div class="relative max-w-xl">
      <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#ffb300]/30 bg-[#ffb300]/10 px-3 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-[#ffb300]">
        <span class="h-1.5 w-1.5 rounded-full bg-[#ffb300]"></span> Sistem Toko
      </div>
      <h1 class="text-5xl font-black leading-[1.08] tracking-tight text-slate-100">
        Kasir cepat.<br>
        <span class="text-[#e5252a]">Stok terkendali.</span><br>
        Laporan langsung.
      </h1>
      <p class="mt-6 max-w-md text-sm leading-7 text-slate-500"><?= $site_tagline !== '' ? html_escape($site_tagline) : 'Satu ruang kerja untuk transaksi, member, promo, opname, dan retur.' ?></p>

      <div class="mt-10 grid grid-cols-2 gap-4">
        <?php if ($stat_products !== NULL): ?>
        <div class="rounded-none border border-[#282b32] bg-[#1a1c20]/80 p-5 shadow-panel backdrop-blur">
          <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Produk Aktif</div>
          <div class="mt-2 text-3xl font-black text-[#ffb300]"><?= number_format($stat_products, 0, ',', '.') ?></div>
          <div class="mt-2 text-[11px] text-slate-500">Siap dijual di katalog & kasir</div>
        </div>
        <?php endif; ?>
        <?php if ($stat_categories !== NULL): ?>
        <div class="rounded-none border border-[#282b32] bg-[#1a1c20]/80 p-5 shadow-panel backdrop-blur">
          <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Kategori</div>
          <div class="mt-2 text-3xl font-black text-slate-100"><?= number_format($stat_categories, 0, ',', '.') ?></div>
          <div class="mt-2 text-[11px] text-slate-500">Koleksi tersusun rapi</div>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="relative space-y-1 text-[11px] text-slate-500">
      <?php if ($site_address !== ''): ?><div><?= html_escape($site_address) ?></div><?php endif; ?>
      <?php if ($site_phone !== ''): ?><div><?= html_escape($site_phone) ?></div><?php endif; ?>
    </div>
  </section>

  <section class="flex items-center justify-center px-5 py-10 sm:px-10">
    <div class="w-full max-w-md">
      <div class="mb-8 lg:hidden">
        <div class="flex items-center gap-3">
          <img src="<?= base_url('assets/img/logo/flobiz-logo-all.png') ?>" alt="<?= html_escape($site_name) ?>" class="h-11 w-14 object-contain">
          <div>
            <div class="text-sm font-black tracking-[0.28em] text-slate-100"><?= html_escape(strtoupper($site_name)) ?></div>
            <div class="text-[11px] text-slate-500"><?= html_escape($site_name) ?></div>
          </div>
        </div>
      </div>

      <h2 class="text-3xl font-black tracking-tight text-slate-100">Masuk ke Sistem</h2>
      <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan akun staf atau akun member untuk melanjutkan.</p>

      <?php if ($success_flash): ?>
        <div class="mt-5 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($success_flash) ?></div>
      <?php endif; ?>
      <?php $lock_seconds = isset($login_lock_seconds) ? (int) $login_lock_seconds : 0; ?>
      <?php if (!empty($login_error)): ?>
        <div class="mt-5 rounded-lg border border-[#ef4444]/40 bg-[#ef4444]/10 px-4 py-3 text-sm text-red-300"><span<?php if ($lock_seconds > 0): ?> id="login-lock-text" data-lock-seconds="<?= (int) $lock_seconds ?>"<?php endif; ?>><?= html_escape($login_error) ?></span></div>
      <?php endif; ?>

      <form method="post" action="<?= site_url('auth/proses_login') ?>" class="mt-8 space-y-5">
        <input type="hidden" name="<?= html_escape($csrf_name) ?>" value="<?= html_escape($csrf_hash) ?>">
        <div>
          <label for="login" class="mb-1.5 block text-[11px] font-black uppercase tracking-widest text-slate-400">Username atau Email</label>
          <div class="relative">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-600"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
            <input id="login" name="login" autocomplete="username" autofocus required placeholder="Masukkan username atau email" class="h-12 w-full rounded-lg border border-[#282b32] bg-[#1a1c20] pl-10 pr-3 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10">
          </div>
        </div>
        <div>
          <label for="password" class="mb-1.5 block text-[11px] font-black uppercase tracking-widest text-slate-400">Password</label>
          <div class="relative">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-600"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
            <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan password" class="h-12 w-full rounded-lg border border-[#282b32] bg-[#1a1c20] pl-10 pr-16 text-sm text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10">
            <button type="button" id="toggle-password" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-[10px] font-black text-slate-500 transition hover:text-[#ffb300]">LIHAT</button>
          </div>
        </div>
        <button type="submit" id="login-submit" class="w-full rounded-lg bg-[#e5252a] py-3.5 text-sm font-black text-white shadow-glow transition hover:bg-[#d01e23]">Masuk ke Sistem &rarr;</button>
      </form>

      <div class="mt-6 flex items-center justify-between gap-4 text-xs">
        <a href="<?= site_url('daftar') ?>" class="font-bold text-[#ffb300] hover:text-amber-300">Daftar sebagai member</a>
        <a href="<?= site_url() ?>" class="text-slate-500 hover:text-slate-300">&larr; Kembali ke toko</a>
      </div>
    </div>
  </section>
</div>
<script>
  document.getElementById('toggle-password').addEventListener('click', function () {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
    this.textContent = input.type === 'password' ? 'LIHAT' : 'SEMBUNYI';
  });

  (function () {
    const lockText = document.getElementById('login-lock-text');
    if (!lockText) return;
    const submit = document.getElementById('login-submit');
    const seconds = parseInt(lockText.getAttribute('data-lock-seconds'), 10) || 0;
    if (seconds <= 0) return;
    const deadline = Date.now() + seconds * 1000;
    const label = submit ? submit.innerHTML : '';
    let timer = null;
    function format(s) {
      if (s > 60) {
        return Math.floor(s / 60) + ' menit ' + (s % 60) + ' detik';
      }
      return s + ' detik';
    }
    function tick() {
      const sisa = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
      if (sisa <= 0) {
        lockText.textContent = 'Silakan coba lagi.';
        if (submit) {
          submit.disabled = false;
          submit.innerHTML = label;
        }
        if (timer) clearInterval(timer);
        return;
      }
      lockText.textContent = 'Terlalu banyak percobaan gagal. Coba lagi dalam ' + format(sisa) + '.';
      if (submit) {
        submit.disabled = true;
        submit.textContent = 'Tunggu ' + format(sisa);
      }
    }
    if (submit) {
      submit.disabled = true;
      submit.textContent = 'Tunggu ' + format(seconds);
    }
    tick();
    timer = setInterval(tick, 1000);
  })();
</script>
</body>
</html>

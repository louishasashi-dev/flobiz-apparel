<?php $this->load->view('obsidian/head'); ?>
<div class="relative grid min-h-screen place-items-center overflow-hidden px-4 py-10">
  <div class="absolute -left-28 top-1/4 h-[420px] w-[420px] rounded-full bg-[#e5252a]/10 blur-[120px]"></div>
  <div class="absolute -bottom-32 -right-20 h-[420px] w-[420px] rounded-full bg-[#ffb300]/10 blur-[120px]"></div>
  <div class="relative w-full max-w-lg rounded-none border border-[#282b32] bg-[#111317] p-7 shadow-panel sm:p-9">
    <a href="<?= site_url() ?>" class="mb-6 flex items-center gap-3">
      <img src="<?= base_url('assets/img/logo/flobiz-logo-all.png') ?>" alt="" class="h-11 w-12 object-contain">
      <div><div class="text-sm font-black tracking-[0.25em] text-slate-100">FLOBIZ APPAREL</div><div class="text-[11px] text-slate-500">Member Registration</div></div>
    </a>
    <div class="mb-1 inline-flex items-center gap-2 rounded-full border border-[#ffb300]/30 bg-[#ffb300]/10 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-[#ffb300]">Gabung Member</div>
    <h1 class="mt-3 text-2xl font-black tracking-tight text-white">Buat akun baru</h1>
    <p class="mt-1 text-xs text-slate-500">Diskon <?= (int) site('first_discount') ?>% pesanan pertama &amp; poin rewards setiap pesanan selesai.</p>
    <?php $__e = validation_errors('<div>', '</div>'); if (!empty($register_error) || $__e !== ''): ?>
      <div class="mt-4 rounded-xl border border-[#e5252a]/40 bg-[#e5252a]/10 px-4 py-3 text-xs font-semibold text-[#ff8a8e]"><?= !empty($register_error) ? html_escape($register_error) : '' ?><?= $__e ?></div>
    <?php endif; ?>
    <?= form_open('daftar', array('class' => 'mt-5 space-y-4')) ?>
      <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Nama Lengkap</label><input type="text" name="name" value="<?= set_value('name') ?>" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70 focus:ring-2 focus:ring-[#e5252a]/10"></div>
      <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Username</label><input type="text" name="username" value="<?= set_value('username') ?>" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70"><p class="mt-1 text-[10px] text-slate-600">Huruf, angka, _ dan -</p></div>
        <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">No. WhatsApp</label><input type="text" name="phone" value="<?= set_value('phone') ?>" placeholder="08xxxxxxxxxx" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none placeholder:text-slate-600 focus:border-[#e5252a]/70"></div>
      </div>
      <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Email</label><input type="email" name="email" value="<?= set_value('email') ?>" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70"></div>
      <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Password</label><input type="password" name="password" minlength="6" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70"><p class="mt-1 text-[10px] text-slate-600">Minimal 6 karakter</p></div>
        <div><label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-slate-500">Ulangi Password</label><input type="password" name="passconf" minlength="6" required class="h-10 w-full rounded-lg border border-[#282b32] bg-[#0c0e12] px-3 text-xs text-slate-100 outline-none focus:border-[#e5252a]/70"></div>
      </div>
      <button class="h-11 w-full rounded-xl bg-[#e5252a] text-sm font-extrabold text-white shadow-glow transition hover:bg-[#d01e23]">Buat Akun</button>
    <?= form_close() ?>
    <div class="mt-5 flex items-center justify-between text-xs">
      <span class="text-slate-500">Sudah punya akun? <a href="<?= site_url('login') ?>" class="font-bold text-[#ffb300] hover:text-amber-300">Masuk</a></span>
      <a href="<?= site_url() ?>" class="text-slate-500 hover:text-slate-300">&larr; Beranda</a>
    </div>
  </div>
</div>
</body>
</html>

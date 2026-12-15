<?php
$active = 'pengguna';
$this->load->view('obsidian/head');
$this->load->view('obsidian/shell_open');
$json = function ($value) {
    return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
};
$role_meta = array(
    'admin'     => array('Owner', 'bg-[#ffb300]/15 text-[#ffb300]'),
    'manager'   => array('Kepala Toko', 'bg-sky-400/15 text-sky-300'),
    'kasir'     => array('Kasir', 'bg-violet-400/15 text-violet-300'),
    'gudang'    => array('Gudang', 'bg-[#10b981]/15 text-[#10b981]'),
    'sales'     => array('Sales', 'bg-orange-400/15 text-orange-300'),
    'marketing' => array('Marketing', 'bg-pink-400/15 text-pink-300'),
);
$role_label = function ($role) use ($role_meta) {
    return isset($role_meta[$role]) ? $role_meta[$role] : array(ucwords(str_replace('_', ' ', $role)), 'bg-[#282b32] text-slate-400');
};
$active_users = 0;
$staff_count = 0;
foreach ($users as $u) {
    if ((int) $u->is_active === 1) $active_users++;
    $staff_count++;
}
$groups = array(
    array('Staf', array('admin', 'manager', 'gudang')),
    array('Kasir', array('kasir')),
    array('Sales', array('sales')),
    array('Marketing', array('marketing')),
);
$by_role = array();
foreach ($users as $u) { $by_role[$u->role][] = $u; }
$staff_roles = isset($staff_roles) ? $staff_roles : array('admin', 'manager', 'kasir', 'gudang', 'sales', 'marketing');
?>
<div class="mb-5 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-black tracking-tight text-slate-100">Akses & Wewenang</h1>
    <p class="mt-1 text-xs text-slate-500">Kelola staf dan matriks izin per peran.</p>
  </div>
  <div class="flex items-center gap-3">
    <div class="rounded-lg border border-[#282b32] bg-[#1a1c20] px-4 py-2 text-[11px] text-slate-500">
      Peran: <span class="font-bold text-[#ffb300]">Owner, Kepala Toko, Kasir, Gudang, Sales, Marketing</span>
    </div>
    <button type="button" data-open-add class="rounded-none border border-[#ffb300]/50 bg-[#ffb300]/10 px-4 py-2 text-xs font-black text-[#ffb300] transition hover:bg-[#ffb300]/20">Tambah Staf</button>
  </div>
</div>

<?php if ($flash): ?>
  <div class="mb-4 rounded-lg border border-[#10b981]/40 bg-[#10b981]/10 px-4 py-3 text-sm text-emerald-300"><?= html_escape($flash) ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Total Pengguna</div>
    <div class="mt-2 text-2xl font-black text-slate-100"><?= count($users) ?></div>
  </div>
  <div class="rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="text-[10px] font-black uppercase tracking-[0.22em] text-slate-500">Staf Aktif</div>
    <div class="mt-2 text-2xl font-black text-[#10b981]"><?= (int) $active_users ?> <span class="text-sm font-bold text-slate-500">/ <?= (int) $staff_count ?> staf</span></div>
  </div>
</div>

<section class="mt-5 rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
  <div class="mb-4 flex items-center justify-between">
    <div>
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Direktori Karyawan</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Hanya akun staf. Pelanggan dikelola di halaman Pelanggan.</p>
    </div>
    <span class="text-[11px] text-slate-500"><?= count($users) ?> staf</span>
  </div>
  <?php foreach ($groups as $g): ?>
    <?php $gusers = array(); foreach ($g[1] as $r) { if (!empty($by_role[$r])) { foreach ($by_role[$r] as $u) { $gusers[] = $u; } } } ?>
    <?php if (empty($gusers)) { continue; } ?>
    <div class="mt-4 first:mt-0">
      <div class="mb-2 flex items-center gap-3">
        <h3 class="text-[11px] font-black uppercase tracking-[0.16em] text-slate-400"><?= html_escape($g[0]) ?></h3>
        <span class="text-[10px] text-slate-600"><?= count($gusers) ?> akun</span>
        <div class="h-px flex-1 bg-[#282b32]"></div>
      </div>
      <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($gusers as $u): ?>
          <?php $meta = $role_label($u->role); ?>
          <div data-user-id="<?= (int) $u->id ?>" data-active="<?= (int) $u->is_active ?>" data-name="<?= html_escape($u->name) ?>" data-email="<?= html_escape($u->email) ?>" data-phone="<?= html_escape($u->phone) ?>" data-role="<?= html_escape($u->role) ?>" class="rounded-none border border-[#282b32] bg-[#111317] p-4 transition hover:border-[#e5252a]/40">
            <div class="flex items-start gap-3">
              <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#22252b] text-xs font-black text-[#ffb300]"><?= html_escape(strtoupper(substr($u->name, 0, 2))) ?></div>
              <div class="min-w-0 flex-1">
                <div class="truncate text-sm font-bold text-slate-100"><?= html_escape($u->name) ?></div>
                <div class="truncate text-[11px] text-slate-500">@<?= html_escape($u->username) ?></div>
                <div class="truncate text-[11px] text-slate-500"><?= html_escape($u->email ?: '-') ?></div>
                <div class="truncate text-[11px] text-slate-500"><?= html_escape($u->phone ?: '-') ?></div>
              </div>
              <span class="rounded-md px-2 py-1 text-[10px] font-black <?= $meta[1] ?>"><?= html_escape($meta[0]) ?></span>
            </div>
            <div class="mt-4 flex items-center justify-between gap-2 border-t border-[#282b32] pt-3">
              <div class="text-[11px] text-slate-500">Login: <?= $u->last_login ? date('d/m H:i', strtotime($u->last_login)) : '-' ?></div>
              <button type="button" data-toggle-status class="rounded-md px-3 py-1.5 text-[11px] font-black transition <?= (int) $u->is_active === 1 ? 'bg-[#10b981]/10 text-[#10b981] hover:bg-[#10b981]/20' : 'bg-[#ef4444]/10 text-[#ef4444] hover:bg-[#ef4444]/20' ?>" <?= (int) $u->id === (int) $me_id ? 'disabled title="Akun sendiri"' : '' ?>>
                <?= (int) $u->is_active === 1 ? 'AKTIF' : 'NONAKTIF' ?>
              </button>
            </div>
            <div class="mt-3 flex gap-2">
              <button type="button" data-edit-staff class="flex-1 rounded-none border border-[#282b32] bg-[#22252b] px-3 py-1.5 text-[11px] font-black text-slate-200 transition hover:border-[#ffb300]/50">Edit</button>
              <button type="button" data-reset-staff class="flex-1 rounded-none border border-[#282b32] bg-[#22252b] px-3 py-1.5 text-[11px] font-black text-slate-200 transition hover:border-[#e5252a]/50">Reset Password</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(320px,1fr)]">
  <section class="overflow-hidden rounded-none border border-[#282b32] bg-[#1a1c20] shadow-panel">
    <div class="border-b border-[#282b32] px-5 py-4">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Matriks Izin per Peran</h2>
      <p class="mt-0.5 text-[11px] text-slate-500">Centang = diizinkan. Owner memiliki akses penuh.</p>
    </div>
    <div class="max-h-[70vh] overflow-auto">
      <table class="w-full text-left text-xs">
        <thead class="sticky top-0 z-10 bg-[#111317] text-[10px] font-black uppercase tracking-wider text-slate-500">
          <tr>
            <th class="px-4 py-3">Izin</th>
            <?php foreach ($roles as $role): ?>
              <?php $meta = $role_label($role); ?>
              <th class="px-3 py-3 text-center"><span class="rounded-md px-2 py-1 <?= $meta[1] ?>"><?= html_escape($meta[0]) ?></span></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#282b32]">
          <?php foreach ($permissions as $permission): ?>
            <tr class="transition hover:bg-[#22252b]">
              <td class="px-4 py-2.5 font-mono text-slate-300"><?= html_escape($permission) ?></td>
              <?php foreach ($roles as $role): ?>
                <?php
                  $checked = !empty($matrix[$role][$permission]);
                  $locked = $permission === 'pengguna.manage' && in_array($role, array('manager', 'kasir', 'gudang'), TRUE);
                ?>
                <td class="px-3 py-2.5 text-center">
                  <input type="checkbox" data-permission="<?= html_escape($permission) ?>" data-role="<?= $role ?>" <?= $checked ? 'checked' : '' ?> <?= ($role === 'admin' || $locked) ? 'disabled title="'.($role === 'admin' ? 'Akses penuh bawaan' : 'Khusus admin').'"' : '' ?> class="h-4 w-4 cursor-pointer accent-[#ffb300] disabled:cursor-not-allowed disabled:opacity-50">
                  <?php if ($locked): ?><div class="mt-1 text-[9px] text-slate-600">Khusus admin</div><?php endif; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <div class="space-y-5">
    <section class="rounded-none border border-[#ffb300]/30 bg-gradient-to-br from-[#1a1c20] to-[#211d13] p-5 shadow-panel">
      <h2 class="text-xs font-black uppercase tracking-[0.22em] text-slate-200">Ringkasan Peran</h2>
      <div class="mt-4 space-y-3">
        <?php foreach (array('admin', 'manager', 'kasir', 'gudang', 'sales', 'marketing') as $role): ?>
          <?php $meta = $role_label($role); $total = 0; foreach ($users as $u) { if ($u->role === $role) $total++; } ?>
          <div class="flex items-center justify-between rounded-none border border-[#282b32] bg-[#111317] px-3 py-2.5">
            <span class="text-xs font-bold <?= $meta[1] ?>"><?= html_escape($meta[0]) ?></span>
            <span class="text-sm font-black text-slate-100"><?= (int) $total ?> akun</span>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</div>

<div id="staff-modal" class="fixed inset-0 z-[90] hidden items-center justify-center bg-black/70 p-4">
  <div class="w-full max-w-md rounded-none border border-[#282b32] bg-[#1a1c20] p-5 shadow-panel">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h2 id="staff-modal-title" class="text-sm font-black tracking-tight text-slate-100">Tambah Staf</h2>
        <p id="staff-modal-note" class="mt-1 text-[11px] text-slate-500">Buat akun staf baru dengan peran tertentu.</p>
      </div>
      <button type="button" data-close-staff class="rounded-none border border-[#282b32] px-2 py-1 text-xs font-black text-slate-400 transition hover:text-slate-100">TUTUP</button>
    </div>
    <form id="staff-form" class="mt-5 space-y-4">
      <input type="hidden" id="staff-id" name="id">
      <div>
        <label for="staff-name" class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500">Nama</label>
        <input id="staff-name" name="name" type="text" class="w-full rounded-none border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div id="staff-username-group">
        <label for="staff-username" class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500">Username</label>
        <input id="staff-username" name="username" type="text" autocomplete="off" class="w-full rounded-none border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label for="staff-email" class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500">Email (opsional)</label>
        <input id="staff-email" name="email" type="email" class="w-full rounded-none border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div>
        <label for="staff-phone" class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500">No. HP (opsional)</label>
        <input id="staff-phone" name="phone" type="text" class="w-full rounded-none border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div id="staff-role-group">
        <label for="staff-role" class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500">Role</label>
        <select id="staff-role" name="role" class="w-full rounded-none border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
          <?php foreach ((isset($staff_roles) ? $staff_roles : $roles) as $role): ?>
            <?php $meta = $role_label($role); ?>
            <option value="<?= html_escape($role) ?>"><?= html_escape($meta[0]) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div id="staff-password-group">
        <label id="staff-password-label" for="staff-password" class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500">Password</label>
        <input id="staff-password" name="password" type="password" autocomplete="new-password" class="w-full rounded-none border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <div id="staff-passconf-group">
        <label for="staff-passconf" class="mb-1.5 block text-[10px] font-black uppercase tracking-widest text-slate-500">Ulangi password</label>
        <input id="staff-passconf" name="passconf" type="password" autocomplete="new-password" class="w-full rounded-none border border-[#282b32] bg-[#111317] px-3 py-2.5 text-sm text-slate-100 outline-none focus:border-[#e5252a]/70">
      </div>
      <button type="submit" class="w-full rounded-none bg-[#e5252a] px-4 py-2.5 text-xs font-black text-white transition hover:bg-[#d01e23]">Simpan</button>
    </form>
  </div>
</div>

<div id="toast" class="fixed bottom-5 right-5 z-[80] hidden max-w-sm rounded-lg border border-[#10b981]/40 bg-[#12241d] px-4 py-3 text-sm text-emerald-300 shadow-panel"></div>

<script>
  const csrfName = <?= $json($csrf_name) ?>;
  const csrfHash = <?= $json($csrf_hash) ?>;
  const toast = document.getElementById('toast');
  const endpoints = {
    status: <?= $json(site_url('pengguna/toggle_status')) ?>,
    permission: <?= $json(site_url('pengguna/simpan_permission')) ?>,
    add: <?= $json(site_url('pengguna/tambah')) ?>,
    edit: <?= $json(site_url('pengguna/edit')) ?>,
    reset: <?= $json(site_url('pengguna/reset_password')) ?>
  };

  function showToast(message, danger) {
    toast.textContent = message;
    toast.className = 'fixed bottom-5 right-5 z-[80] max-w-sm rounded-lg border px-4 py-3 text-sm shadow-panel ' + (danger ? 'border-[#ef4444]/40 bg-[#2a1518] text-red-300' : 'border-[#10b981]/40 bg-[#12241d] text-emerald-300');
    toast.classList.remove('hidden');
    setTimeout(function () { toast.classList.add('hidden'); }, 3200);
  }

  async function post(url, data) {
    const body = new URLSearchParams();
    body.append(csrfName, csrfHash);
    Object.keys(data).forEach(function (key) { body.append(key, data[key]); });
    const response = await fetch(url, { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    return response.json();
  }

  document.querySelectorAll('[data-toggle-status]').forEach(function (button) {
    button.addEventListener('click', async function () {
      const card = button.closest('[data-user-id]');
      try {
        const result = await post(endpoints.status, { id: card.dataset.userId });
        if (!result.ok) throw new Error(result.message);
        card.dataset.active = String(result.is_active);
        button.textContent = result.is_active ? 'AKTIF' : 'NONAKTIF';
        button.className = 'rounded-md px-3 py-1.5 text-[11px] font-black transition ' + (result.is_active ? 'bg-[#10b981]/10 text-[#10b981] hover:bg-[#10b981]/20' : 'bg-[#ef4444]/10 text-[#ef4444] hover:bg-[#ef4444]/20');
        showToast(result.message, false);
      } catch (error) {
        showToast(error.message || 'Gagal memperbarui status.', true);
      }
    });
  });

  document.querySelectorAll('[data-permission]').forEach(function (checkbox) {
    checkbox.addEventListener('change', async function () {
      try {
        const result = await post(endpoints.permission, {
          role: checkbox.dataset.role,
          permission: checkbox.dataset.permission,
          allowed: checkbox.checked ? 1 : 0
        });
        if (!result.ok) throw new Error(result.message);
        showToast(result.message, false);
      } catch (error) {
        checkbox.checked = !checkbox.checked;
        showToast(error.message || 'Gagal memperbarui izin.', true);
      }
    });
  });

  const staffModal = document.getElementById('staff-modal');
  const staffForm = document.getElementById('staff-form');
  let staffMode = 'add';
  let staffId = 0;

  function showGroup(id, visible) {
    document.getElementById(id).classList.toggle('hidden', !visible);
  }

  function openStaff(mode, card) {
    staffMode = mode;
    staffId = card ? Number(card.dataset.userId) : 0;
    staffForm.reset();
    document.getElementById('staff-id').value = staffId ? String(staffId) : '';
    document.getElementById('staff-username-group').classList.toggle('hidden', mode !== 'add');
    document.getElementById('staff-role-group').classList.toggle('hidden', mode === 'reset');
    document.getElementById('staff-password-group').classList.toggle('hidden', mode === 'edit');
    document.getElementById('staff-passconf-group').classList.toggle('hidden', mode !== 'add');
    document.getElementById('staff-password-label').textContent = mode === 'reset' ? 'Password baru' : 'Password';

    if (mode === 'add') {
      document.getElementById('staff-modal-title').textContent = 'Tambah Staf';
      document.getElementById('staff-modal-note').textContent = 'Buat akun staf baru dengan peran tertentu.';
    } else if (mode === 'edit') {
      document.getElementById('staff-name').value = card.dataset.name || '';
      document.getElementById('staff-email').value = card.dataset.email || '';
      document.getElementById('staff-phone').value = card.dataset.phone || '';
      document.getElementById('staff-role').value = card.dataset.role || 'kasir';
      document.getElementById('staff-modal-title').textContent = 'Edit Staf';
      document.getElementById('staff-modal-note').textContent = 'Perubahan peran berlaku pada request berikutnya.';
    } else {
      document.getElementById('staff-modal-title').textContent = 'Reset Password';
      document.getElementById('staff-modal-note').textContent = 'Password baru untuk ' + (card.dataset.name || 'staf ini') + '.';
    }

    staffModal.classList.remove('hidden');
    staffModal.classList.add('flex');
  }

  function closeStaff() {
    staffModal.classList.add('hidden');
    staffModal.classList.remove('flex');
  }

  document.querySelector('[data-open-add]').addEventListener('click', function () { openStaff('add'); });
  document.querySelector('[data-close-staff]').addEventListener('click', closeStaff);
  staffModal.addEventListener('click', function (event) {
    if (event.target === staffModal) closeStaff();
  });
  document.querySelectorAll('[data-edit-staff]').forEach(function (button) {
    button.addEventListener('click', function () { openStaff('edit', button.closest('[data-user-id]')); });
  });
  document.querySelectorAll('[data-reset-staff]').forEach(function (button) {
    button.addEventListener('click', function () { openStaff('reset', button.closest('[data-user-id]')); });
  });

  staffForm.addEventListener('submit', async function (event) {
    event.preventDefault();
    const payload = {
      name: document.getElementById('staff-name').value,
      email: document.getElementById('staff-email').value,
      phone: document.getElementById('staff-phone').value
    };
    let url = endpoints.add;

    if (staffMode === 'edit') {
      url = endpoints.edit + '/' + staffId;
      payload.role = document.getElementById('staff-role').value;
    } else if (staffMode === 'reset') {
      url = endpoints.reset + '/' + staffId;
      payload.password = document.getElementById('staff-password').value;
    } else {
      payload.username = document.getElementById('staff-username').value;
      payload.password = document.getElementById('staff-password').value;
      payload.passconf = document.getElementById('staff-passconf').value;
      payload.role = document.getElementById('staff-role').value;
    }

    try {
      const result = await post(url, payload);
      if (!result.ok) throw new Error(result.message);
      window.location.reload();
    } catch (error) {
      showToast(error.message || 'Gagal menyimpan data staf.', true);
    }
  });
</script>
<?php $this->load->view('obsidian/shell_close'); ?>

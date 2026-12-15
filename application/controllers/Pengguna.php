<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_permission('pengguna.manage');
	}

	public function index()
	{
		$users = $this->db->select('id, name, username, email, phone, role, is_active, points, created_at, last_login')
			->where_in('role', array('admin', 'manager', 'kasir', 'gudang', 'sales', 'marketing'))
			->order_by("FIELD(role, 'admin', 'manager', 'kasir', 'gudang', 'sales', 'marketing')", '', FALSE)
			->order_by('id', 'ASC')
			->get('users')
			->result();

		$permission_rows = $this->db->order_by('permission', 'ASC')->get('role_permissions')->result();
		$hidden_permissions = array('diskon.override', 'shift.manage');
		$permissions = array();
		$matrix = array();

		foreach ($permission_rows as $row) {
			if (in_array($row->permission, $hidden_permissions, TRUE)) {
				continue;
			}
			if (!in_array($row->permission, $permissions, TRUE)) {
				$permissions[] = $row->permission;
			}
			$matrix[$row->role][$row->permission] = (int) $row->allowed;
		}

		$data = array(
			'title'         => 'Pengguna & RBAC - '.site('name'),
			'users'         => $users,
			'roles'         => array('admin', 'manager', 'kasir', 'gudang'),
			'staff_roles'   => array('admin', 'manager', 'kasir', 'gudang', 'sales', 'marketing'),
			'permissions'   => $permissions,
			'matrix'        => $matrix,
			'csrf_name'     => $this->security->get_csrf_token_name(),
			'csrf_hash'     => $this->security->get_csrf_hash(),
			'flash'         => $this->session->flashdata('success'),
			'me_id'         => (int) $this->session->userdata('staff_id'),
		);

		$this->load->view('pengguna/index', $data);
	}

	public function tambah()
	{
		$this->only_post();
		$this->form_validation->set_rules('name', 'Nama', 'trim|required|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('username', 'Username', 'trim|required|alpha_dash|min_length[4]|max_length[30]');
		$this->form_validation->set_rules('email', 'Email', 'trim|callback_cb_email_optional|max_length[120]',
			array('cb_email_optional' => 'Email tidak valid.'));
		$this->form_validation->set_rules('phone', 'No. HP', 'trim|callback_cb_phone_optional',
			array('cb_phone_optional' => 'No. HP tidak valid (8-20 karakter angka, +, -, atau spasi).'));
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|max_length[72]');
		$this->form_validation->set_rules('passconf', 'Ulangi password', 'required|matches[password]',
			array('matches' => 'Ulangi password tidak sama dengan password.'));
		$this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,manager,kasir,gudang,sales,marketing]');

		if ($this->form_validation->run() === FALSE) {
			$this->fail_json(strip_tags(validation_errors(' ', ' ')));
			return;
		}

		$name = trim((string) $this->input->post('name', TRUE));
		$username = strtolower(trim((string) $this->input->post('username', TRUE)));
		$email_raw = trim((string) $this->input->post('email', TRUE));
		$email = $email_raw !== '' ? strtolower($email_raw) : NULL;
		$phone_raw = trim((string) $this->input->post('phone', TRUE));
		$phone = $phone_raw !== '' ? $phone_raw : NULL;
		$role = (string) $this->input->post('role', TRUE);

		if ($this->db->where('username', $username)->count_all_results('users') > 0) {
			$this->fail_json('Username sudah dipakai.');
			return;
		}
		if ($email !== NULL && $this->db->where('email', $email)->count_all_results('users') > 0) {
			$this->fail_json('Email sudah terdaftar.');
			return;
		}

		$inserted = $this->db->insert('users', array(
			'name'       => $name,
			'username'   => $username,
			'email'      => $email,
			'phone'      => $phone,
			'password'   => password_hash((string) $this->input->post('password'), PASSWORD_DEFAULT),
			'role'       => $role,
			'is_active'  => 1,
			'points'     => 0,
			'created_at' => date('Y-m-d H:i:s'),
		));

		if (!$inserted) {
			$this->fail_json('Staf gagal ditambahkan.');
			return;
		}

		$message = 'Staf '.$name.' berhasil ditambahkan.';
		$this->session->set_flashdata('success', $message);
		$this->json(array('ok' => TRUE, 'message' => $message));
	}

	public function edit($id = 0)
	{
		$this->only_post();
		$user = $this->staff_target($id);
		if (!$user) {
			$this->fail_json('Staf tidak ditemukan.', 404);
			return;
		}

		$role = (string) $this->input->post('role', TRUE);
		if (!in_array($role, array('admin', 'manager', 'kasir', 'gudang', 'sales', 'marketing'), TRUE)) {
			$this->fail_json('Role tidak valid.');
			return;
		}
		if ((int) $user->id === (int) $this->session->userdata('staff_id') && $role !== $user->role) {
			$this->fail_json('Role akun sendiri tidak dapat diubah.');
			return;
		}
		if ($user->role === 'admin' && (int) $user->is_active === 1 && $role !== 'admin' && $this->active_admin_count() <= 1) {
			$this->fail_json('Admin aktif terakhir tidak dapat diturunkan.');
			return;
		}

		$this->form_validation->set_rules('name', 'Nama', 'trim|required|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('email', 'Email', 'trim|callback_cb_email_optional|max_length[120]',
			array('cb_email_optional' => 'Email tidak valid.'));
		$this->form_validation->set_rules('phone', 'No. HP', 'trim|callback_cb_phone_optional',
			array('cb_phone_optional' => 'No. HP tidak valid (8-20 karakter angka, +, -, atau spasi).'));

		if ($this->form_validation->run() === FALSE) {
			$this->fail_json(strip_tags(validation_errors(' ', ' ')));
			return;
		}

		$name = trim((string) $this->input->post('name', TRUE));
		$email_raw = trim((string) $this->input->post('email', TRUE));
		$email = $email_raw !== '' ? strtolower($email_raw) : NULL;
		$phone_raw = trim((string) $this->input->post('phone', TRUE));
		$phone = $phone_raw !== '' ? $phone_raw : NULL;

		if ($email !== NULL && $this->db->where('email', $email)->where('id !=', (int) $user->id)->count_all_results('users') > 0) {
			$this->fail_json('Email sudah terdaftar.');
			return;
		}

		$this->db->where('id', (int) $user->id)->update('users', array(
			'name'  => $name,
			'email' => $email,
			'phone' => $phone,
			'role'  => $role,
		));

		$message = 'Data staf '.$name.' diperbarui.';
		$this->session->set_flashdata('success', $message);
		$this->json(array('ok' => TRUE, 'message' => $message));
	}

	public function reset_password($id = 0)
	{
		$this->only_post();
		$user = $this->staff_target($id);
		if (!$user) {
			$this->fail_json('Staf tidak ditemukan.', 404);
			return;
		}
		if ((int) $user->id === (int) $this->session->userdata('staff_id')) {
			$this->fail_json('Gunakan halaman ganti password sendiri.');
			return;
		}

		$this->form_validation->set_rules('password', 'Password baru', 'required|min_length[6]|max_length[72]');
		if ($this->form_validation->run() === FALSE) {
			$this->fail_json(strip_tags(validation_errors(' ', ' ')));
			return;
		}

		$this->db->where('id', (int) $user->id)->update('users', array(
			'password' => password_hash((string) $this->input->post('password'), PASSWORD_DEFAULT),
		));

		$message = 'Password staf '.$user->name.' diperbarui.';
		$this->session->set_flashdata('success', $message);
		$this->json(array('ok' => TRUE, 'message' => $message));
	}

	public function cb_email_optional($value)
	{
		$value = trim((string) $value);
		return $value === '' || filter_var($value, FILTER_VALIDATE_EMAIL) !== FALSE;
	}

	public function cb_phone_optional($value)
	{
		$value = trim((string) $value);
		return $value === '' || (bool) preg_match('/^[0-9+\-\s]{8,20}$/', $value);
	}

	public function toggle_status()
	{
		$this->only_post();
		$id = (int) $this->input->post('id');

		if ($id === (int) $this->session->userdata('staff_id')) {
			$this->json(array('ok' => FALSE, 'message' => 'Tidak dapat menonaktifkan akun sendiri.'), 422);
			return;
		}

		$user = $this->db->get_where('users', array('id' => $id))->row();
		if (!$user) {
			$this->json(array('ok' => FALSE, 'message' => 'Pengguna tidak ditemukan.'), 404);
			return;
		}
		if ($user->role === 'customer') {
			$this->session->set_flashdata('error', 'Akun pelanggan dikelola di halaman Pelanggan.');
			$this->json(array('ok' => FALSE, 'message' => 'Akun pelanggan dikelola di halaman Pelanggan.'), 422);
			return;
		}
		if ($user->role === 'admin' && current_user_role() !== 'admin') {
			$this->json(array('ok' => FALSE, 'message' => 'Akun admin hanya dapat diubah admin.'), 403);
			return;
		}
		if ((int) $user->is_active === 1 && $user->role === 'admin' && $this->active_admin_count() <= 1) {
			$this->json(array('ok' => FALSE, 'message' => 'Admin aktif terakhir tidak dapat dinonaktifkan.'), 422);
			return;
		}

		$is_active = (int) $user->is_active === 1 ? 0 : 1;
		$this->db->where('id', $id)->update('users', array('is_active' => $is_active));

		$this->json(array('ok' => TRUE, 'is_active' => $is_active, 'message' => 'Status '.$user->name.' diperbarui.'));
	}

	public function simpan_permission()
	{
		$this->only_post();
		$role = (string) $this->input->post('role', TRUE);
		$permission = (string) $this->input->post('permission', TRUE);
		$allowed = (int) $this->input->post('allowed') === 1 ? 1 : 0;
		$roles = array('manager', 'kasir', 'gudang'); // admin selalu punya semua izin

		if (!in_array($role, $roles, TRUE) || $permission === '' || !preg_match('/^[a-z_]+\.[a-z_]+$/', $permission)) {
			$this->json(array('ok' => FALSE, 'message' => 'Role atau izin tidak valid.'), 422);
			return;
		}
		if ($permission === 'pengguna.manage') {
			$this->json(array('ok' => FALSE, 'message' => 'Izin pengguna.manage hanya untuk admin.'), 422);
			return;
		}

		$known = $this->db->where('permission', $permission)->count_all_results('role_permissions');
		if ($known < 1) {
			$this->json(array('ok' => FALSE, 'message' => 'Izin tidak dikenal.'), 422);
			return;
		}

		$this->db->replace('role_permissions', array('role' => $role, 'permission' => $permission, 'allowed' => $allowed));
		$this->json(array('ok' => TRUE, 'message' => 'Izin diperbarui.'));
	}

	public function simpan_diskon()
	{
		$this->only_post();
		$value = (int) $this->input->post('max_discount');

		if ($value < 0 || $value > 100) {
			$this->json(array('ok' => FALSE, 'message' => 'Batas diskon harus 0-100 persen.'), 422);
			return;
		}

		$this->db->where('setting_key', 'max_kasir_discount_percent')
			->update('store_settings', array('setting_value' => (string) $value, 'updated_at' => date('Y-m-d H:i:s')));

		$this->json(array('ok' => TRUE, 'message' => 'Batas diskon kasir disimpan.', 'value' => $value));
	}

	protected function staff_target($id)
	{
		$user = $this->db->get_where('users', array('id' => (int) $id))->row();
		if (!$user || !in_array($user->role, array('admin', 'manager', 'kasir', 'gudang', 'sales', 'marketing'), TRUE)) {
			return NULL;
		}
		return $user;
	}

	protected function active_admin_count()
	{
		return $this->db->where('role', 'admin')->where('is_active', 1)->count_all_results('users');
	}

	protected function fail_json($message, $status = 422)
	{
		$this->json(array('ok' => FALSE, 'message' => $message), $status);
	}

	protected function only_post()
	{
		if (strtolower((string) $this->input->method(TRUE)) !== 'post') {
			$this->json(array('ok' => FALSE, 'message' => 'Metode tidak diizinkan.'), 405);
			$this->output->_display();
			exit;
		}
	}

	protected function json($payload, $status = 200)
	{
		$this->output->set_status_header((int) $status);
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT));
	}
}

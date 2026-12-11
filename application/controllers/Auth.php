<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

	public function login()
	{
		if ($this->session->userdata('staff_id')) {
			if (staff_home() !== 'login') {
				redirect(staff_home());
			}
			$this->session->unset_userdata(array('admin_id', 'admin_name', 'staff_id', 'staff_name', 'staff_role'));
			$this->session->set_flashdata('login_error', 'Peran Anda belum memiliki izin akses apa pun. Hubungi admin.');
			redirect('login');
			return;
		}
		$staff_login_required = (bool) $this->session->flashdata('staff_login_required');
		if (!$staff_login_required && $this->session->userdata('user_id')) {
			redirect('akun');
		}

		// Statistik ringan read-only untuk tampilan login (bukan data bisnis sensitif).
		$stats = array('products' => NULL, 'categories' => NULL);
		if ($this->db->table_exists('products')) {
			$stats['products'] = (int) $this->db->where('is_active', 1)->count_all_results('products');
		}
		if ($this->db->table_exists('categories')) {
			$stats['categories'] = (int) $this->db->count_all_results('categories');
		}

		$data = array(
			'title'      => 'Masuk - '.site('name'),
			'login_error'=> $this->session->flashdata('login_error'),
			'login_lock_seconds' => (int) $this->session->flashdata('login_lock_seconds'),
			'stats'      => $stats,
			'csrf_name'  => $this->security->get_csrf_token_name(),
			'csrf_hash'  => $this->security->get_csrf_hash(),
		);

		$this->load->view('auth/login', $data);
	}

	public function proses_login()
	{
		if (strtolower((string) $this->input->method(TRUE)) !== 'post') {
			redirect('auth/login');
			return;
		}

		$this->form_validation->set_rules('login', 'Username / Email', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('login_error', validation_errors('', ' '));
			redirect('auth/login');
			return;
		}

		$this->load->model('login_throttle_model');
		$login_input = trim((string) $this->input->post('login', TRUE));
		$login_identifier = strtolower($login_input);
		$login_ip = $this->input->ip_address();
		$sisa_kunci = $this->login_throttle_model->sisa_kunci($login_identifier, $login_ip);
		if ($sisa_kunci > 0) {
			$this->session->set_flashdata('login_error', 'Terlalu banyak percobaan gagal. Coba lagi dalam '.$sisa_kunci.' detik.');
			$this->session->set_flashdata('login_lock_seconds', (int) $sisa_kunci);
			redirect('auth/login');
			return;
		}

		$user = $this->user_model->find_by_login($login_input);
		if (!$user || (int) $user->is_active !== 1 || !password_verify($this->input->post('password'), $user->password)) {
			$this->login_throttle_model->catat_gagal($login_identifier, $login_ip);
			$sisa_kunci = $this->login_throttle_model->sisa_kunci($login_identifier, $login_ip);
			$pesan = 'Username/email atau password salah, atau akun dinonaktifkan.';
			if ($sisa_kunci > 0) {
				$pesan = 'Terlalu banyak percobaan gagal. Coba lagi dalam '.$sisa_kunci.' detik.';
				$this->session->set_flashdata('login_lock_seconds', (int) $sisa_kunci);
			}
			$this->session->set_flashdata('login_error', $pesan);
			redirect('auth/login');
			return;
		}

		$this->login_throttle_model->reset($login_identifier, $login_ip);
		$this->session->sess_regenerate(TRUE);
		$this->db->where('id', $user->id)->update('users', array('last_login' => date('Y-m-d H:i:s')));

		if (in_array($user->role, array('admin', 'manager', 'kasir', 'gudang', 'sales', 'marketing'), TRUE)) {
			$this->session->unset_userdata(array('user_id', 'user_name', 'last_order', 'after_login', 'cart'));
			$this->session->set_userdata(array(
				'staff_id'   => (int) $user->id,
				'staff_name' => $user->name,
				'staff_role' => $user->role,
			));
			if ($user->role === 'admin') {
				$this->session->set_userdata(array('admin_id' => (int) $user->id, 'admin_name' => $user->name));
			}

			redirect(staff_home());
			return;
		}

		$this->start_customer_session($user);
		$this->session->set_flashdata('success', 'Selamat datang kembali, '.$user->name.'!');
		$this->redirect_after_login();
	}

	public function daftar()
	{
		if ($this->session->userdata('staff_id')) {
			redirect(staff_home());
		}
		if ($this->session->userdata('user_id')) {
			redirect('akun');
		}

		$this->form_validation->set_rules('name', 'Nama lengkap', 'trim|required|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('username', 'Username', 'trim|required|alpha_dash|min_length[4]|max_length[30]|is_unique[users.username]',
			array('is_unique' => 'Username sudah dipakai, silakan pilih yang lain.'));
		$this->form_validation->set_rules('email', 'Email member', 'trim|required|max_length[120]', array());
		// Bagian lokal divalidasi setelah domain kiriman klien dibuang (server menentukan domain tetap).
		$this->form_validation->set_rules('phone', 'No. WhatsApp', 'trim|required|regex_match[/^[0-9+\-\s]{8,20}$/]',
			array('regex_match' => 'No. WhatsApp tidak valid (8-20 digit angka).'));
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|max_length[72]');
		$this->form_validation->set_rules('passconf', 'Ulangi password', 'required|matches[password]',
			array('matches' => 'Ulangi password tidak sama dengan password.'));

		if ($this->form_validation->run()) {
			// Server SELALU menentukan email final; domain klien diabaikan/dipaksa.
			$name = trim((string) $this->input->post('name', TRUE));
			$raw_local = (string) $this->input->post('email', TRUE);
			$at = strpos($raw_local, '@');
			if ($at !== FALSE) {
				$raw_local = substr($raw_local, 0, $at); // buang domain kiriman klien
			}
			$local_source = $raw_local !== '' ? $raw_local : $name;
			$local = member_email_local($local_source);
			// Jika input lokal kosong/tidak bermakna tapi nama ada, pakai nama.
			if (($local === 'member' && trim($raw_local) !== '' && trim($name) !== '')) {
				$local = member_email_local($name);
			}
			if ($local === '' || ($local === 'member' && trim($name) === '')) {
				$data['register_error'] = 'Nama/email member tidak valid.';
			} else {
				$domain = member_email_domain();
				$email = $this->user_model->make_unique_member_email($local, $domain);
				$created = FALSE;
				for ($attempt = 0; $attempt < 5 && !$created; $attempt++) {
					$this->db->insert('users', array(
						'name'       => $name,
						'username'   => strtolower((string) $this->input->post('username', TRUE)),
						'email'      => $email,
						'phone'      => $this->input->post('phone', TRUE),
						'password'   => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
						'role'       => 'customer',
						'points'     => 0,
						'created_at' => date('Y-m-d H:i:s'),
					));
					$err = $this->db->error();
					if (empty($err['code'])) {
						$created = TRUE;
						break;
					}
					// Duplikat unik (balapan) -> coba kandidat berikutnya.
					if ((int) $err['code'] === 1062 || stripos((string) $err['message'], 'duplicate') !== FALSE) {
						$local = member_email_local($local.'2');
						$email = $this->user_model->make_unique_member_email($local, $domain);
						continue;
					}
					break;
				}
				if ($created) {
					$id = (int) $this->db->insert_id();
					$user = $this->user_model->find($id);
					if ($user) {
						$this->session->sess_regenerate(TRUE);
						$this->start_customer_session($user);
						$pct = (int) site('first_discount');
						$msg = 'Akun berhasil dibuat. Selamat datang di '.site('name').'!';
						if ($pct > 0) {
							$msg .= ' Nikmati diskon '.$pct.'% untuk pesanan pertama Anda.';
						}
						$this->session->set_flashdata('success', $msg);
						$this->redirect_after_login();
					}
					$data['register_error'] = 'Pendaftaran gagal, silakan coba lagi.';
				} else {
					$data['register_error'] = 'Email member sudah dipakai. Coba ubah nama/bagian email.';
				}
			}
		}

		$data['title'] = 'Daftar - '.site('name');
		$data['member_email_domain'] = member_email_domain();
		$this->load->view('auth/daftar', $data);
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('login');
	}

	protected function start_customer_session($user)
	{
		$this->session->unset_userdata(array('staff_id', 'staff_name', 'staff_role', 'admin_id', 'admin_name'));
		$this->session->set_userdata(array('user_id' => $user->id, 'user_name' => $user->name));
	}

	protected function redirect_after_login()
	{
		$to = (string) $this->session->userdata('after_login');
		$this->session->unset_userdata('after_login');
		if ($to !== '' && preg_match('#^[a-zA-Z0-9/_\-]+$#', $to)) {
			redirect($to);
		}
		redirect('akun');
	}

	protected function json($payload, $status = 200)
	{
		$this->output->set_status_header((int) $status);
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT));
	}
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller dasar untuk halaman publik.
 */
class MY_Controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	/** Tampilkan view dengan layout publik (header + footer). */
	protected function render($view, $data = array())
	{
		$data['cart_count'] = $this->shopping_cart->count();
		$data['nav_categories'] = $this->category_model->all();
		$data['auth_user_id']   = (int) $this->session->userdata('user_id');
		$data['auth_user_name'] = (string) $this->session->userdata('user_name');
		$data['auth_is_admin']  = (bool) $this->session->userdata('admin_id');
		$this->load->view('layouts/header', $data);
		$this->load->view($view, $data);
		$this->load->view('layouts/footer', $data);
	}

	protected function current_page()
	{
		return max(1, (int) $this->input->get('halaman'));
	}

	protected function paginate($base_url, $total, $per_page)
	{
		$this->load->library('pagination');
		$this->pagination->initialize(array(
			'base_url'   => $base_url,
			'total_rows' => $total,
			'per_page'   => $per_page,
		));
		return $this->pagination->create_links();
	}
}

/**
 * Controller dasar untuk halaman admin (wajib login).
 */
class Admin_Controller extends MY_Controller {

	protected $permission = 'admin.only';

	public function __construct()
	{
		parent::__construct();
		$staff = require_staff();

		if ($this->permission === 'admin.only') {
			if ($staff->role !== 'admin') {
				show_error('Peran Anda tidak memiliki akses ke halaman ini. <a href="'.site_url(staff_home()).'">Kembali</a>', 403, 'Akses ditolak');
			}
			return;
		}

		require_permission($this->permission);
	}

	protected function render_admin($view, $data = array())
	{
		$seg = (string) $this->uri->segment(2);
		$data['active']     = in_array($seg, array('produk', 'kategori', 'pesanan'), TRUE) ? $seg : 'overview';
		$data['admin_area'] = TRUE;
		$data['admin_name'] = $this->session->userdata('staff_name') ?: $this->session->userdata('admin_name');
		$data['new_orders'] = has_permission('pesanan.manage') ? $this->order_model->count_all('pending') : 0;
		$this->load->view('obsidian/head', $data);
		$this->load->view('obsidian/shell_open', $data);
		$this->load->view('obsidian/flash');
		$this->load->view($view, $data);
		$this->load->view('obsidian/shell_close', $data);
	}
}

/**
 * Controller dasar untuk halaman akun pelanggan (wajib login sebagai pelanggan).
 */
class Customer_Controller extends MY_Controller {

	protected $me; // objek user yang sedang login

	public function __construct()
	{
		parent::__construct();
		$uid = (int) $this->session->userdata('user_id');
		$this->me = $uid ? $this->user_model->find($uid) : NULL;
		if (!$this->me || (int) $this->me->is_active !== 1 || $this->me->role !== 'customer') {
			$this->session->unset_userdata(array('user_id', 'user_name'));
			$this->session->set_userdata('after_login', $this->uri->uri_string());
			$this->session->set_flashdata('error', 'Silakan login untuk membuka halaman akun.');
			redirect('login');
		}
	}
}

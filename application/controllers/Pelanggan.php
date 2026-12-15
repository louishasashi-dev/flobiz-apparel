<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		if ($this->router->fetch_method() === 'cari_member_ajax') {
			// Pencarian member di kasir: cukup izin kasir atau izin kelola pelanggan.
			require_staff();
			if (!has_permission('kasir.access') && !has_permission('pelanggan.manage')) {
				require_permission('kasir.access');
			}
		} else {
			require_permission('pelanggan.manage');
		}
	}

	public function index()
	{
		$q = trim((string) $this->input->get('q', TRUE));

		$this->db->select('u.id, u.name, u.username, u.phone, u.email, u.is_active, u.points, COUNT(o.id) AS order_count, COALESCE(SUM(CASE WHEN o.status = "selesai" THEN o.total ELSE 0 END), 0) AS total_spent', FALSE)
			->from('users u')
			->join('orders o', 'o.user_id = u.id', 'left')
			->where('u.role', 'customer');
		if ($q !== '') {
			$this->db->group_start()
				->like('u.name', $q)
				->or_like('u.username', $q)
				->or_like('u.phone', $q)
				->or_like('u.email', $q)
			->group_end();
		}
		$members = $this->db->group_by('u.id')->order_by('u.points', 'DESC')->get()->result();

		$promos = $this->db->where('is_active', 1)
			->group_start()
				->where('ends_at IS NULL', NULL, FALSE)
				->or_where('ends_at >=', date('Y-m-d H:i:s'))
			->group_end()
			->order_by('value', 'DESC')
			->get('promos')
			->result();

		$stats = $this->db->select(
				'COUNT(*) AS total,
				 SUM(is_active = 1) AS active,
				 COALESCE(SUM(points), 0) AS points,
				 (SELECT COUNT(*) FROM orders o WHERE o.user_id IN (SELECT id FROM users WHERE role = "customer")) AS transactions',
				FALSE
			)
			->get_where('users', array('role' => 'customer'))
			->row();

		$data = array(
			'title'     => 'Pelanggan & Promo - '.site('name'),
			'members'   => $members,
			'promos'    => $promos,
			'stats'     => $stats,
			'q'         => $q,
			'flash'     => $this->session->flashdata('success'),
			'error'     => $this->session->flashdata('error'),
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash(),
		);

		$this->load->view('pelanggan/index', $data);
	}

	public function detail($id = 0)
	{
		$member = $this->db->get_where('users', array('id' => (int) $id, 'role' => 'customer'))->row();
		if (!$member) {
			show_404();
			return;
		}

		$orders = $this->db->select('id, code, status, total, created_at')
			->where('user_id', (int) $member->id)
			->order_by('created_at', 'DESC')
			->limit(30)
			->get('orders')
			->result();

		$sum = $this->db->select('COUNT(*) AS order_count, COALESCE(SUM(CASE WHEN status = "selesai" THEN total ELSE 0 END), 0) AS total_spent', FALSE)
			->where('user_id', (int) $member->id)
			->get('orders')
			->row();

		$data = array(
			'title'     => 'Detail Pelanggan - '.site('name'),
			'member'    => $member,
			'orders'    => $orders,
			'summary'   => $sum,
			'flash'     => $this->session->flashdata('success'),
			'error'     => $this->session->flashdata('error'),
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash(),
		);
		$this->load->view('pelanggan/detail', $data);
	}

	public function toggle_status()
	{
		if (strtolower((string) $this->input->method(TRUE)) !== 'post') {
			$this->session->set_flashdata('error', 'Metode tidak diizinkan.');
			redirect('pelanggan');
			return;
		}
		$id = (int) $this->input->post('id');
		$member = $this->db->get_where('users', array('id' => $id, 'role' => 'customer'))->row();
		if (!$member) {
			$this->session->set_flashdata('error', 'Pelanggan tidak ditemukan.');
			redirect('pelanggan');
			return;
		}

		$is_active = (int) $member->is_active === 1 ? 0 : 1;
		$this->db->where('id', $id)->where('role', 'customer')->update('users', array('is_active' => $is_active));
		$this->session->set_flashdata('success', 'Status '.$member->name.' diperbarui.');
		redirect('pelanggan/detail/'.$id);
	}

	public function cari_member_ajax()
	{
		$q = trim((string) $this->input->get('q', TRUE));
		if ($q === '') {
			$this->json(array('found' => FALSE, 'message' => 'Masukkan nomor HP, username, atau nama member.'));
			return;
		}

		$member = $this->db->where('role', 'customer')
			->where('is_active', 1)
			->group_start()
				->like('phone', $q)
				->or_like('username', $q)
				->or_like('name', $q)
			->group_end()
			->order_by('points', 'DESC')
			->limit(1)
			->get('users')
			->row();

		if (!$member) {
			$this->json(array('found' => FALSE, 'message' => 'Member tidak ditemukan.'));
			return;
		}

		$tier = member_tier($member->points);
		$this->json(array(
			'found' => TRUE,
			'member' => array(
				'id' => (int) $member->id,
				'name' => $member->name,
				'username' => $member->username,
				'phone' => $member->phone,
				'email' => $member->email,
				'points' => (int) $member->points,
				'tier' => $tier->name,
			),
		));
	}

	protected function json($payload, $status = 200)
	{
		$this->output->set_status_header((int) $status);
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT));
	}
}

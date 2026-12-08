<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ekspedisi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_permission('ekspedisi.manage');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$this->_render($this->_base_data());
	}

	public function simpan_ekspedisi()
	{
		if ($this->input->method() !== 'post') {
			redirect('ekspedisi');
		}
		$this->form_validation->set_rules('nama', 'Nama ekspedisi', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('jenis', 'Jenis', 'trim|required|in_list[instan,reguler]');
		$this->form_validation->set_rules('zona', 'Zona', 'trim|required|in_list[jabodetabek,luar,semua]');
		$this->form_validation->set_rules('kontak', 'Kontak', 'trim|max_length[100]');
		$this->form_validation->set_rules('id', 'ID', 'trim|integer');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('ekspedisi');
		}
		$id = (int) $this->input->post('id');
		$nama = trim((string) $this->input->post('nama', TRUE));
		$row = array(
			'nama' => $nama,
			'jenis' => (string) $this->input->post('jenis', TRUE),
			'zona' => (string) $this->input->post('zona', TRUE),
			'kontak' => trim((string) $this->input->post('kontak', TRUE)) ?: NULL,
			'is_active' => $this->input->post('is_active') ? 1 : 0,
		);
		$dup = $this->db->where('nama', $nama);
		if ($id > 0) {
			$dup->where('id !=', $id);
		}
		if ($dup->count_all_results('ekspedisi') > 0) {
			$this->session->set_flashdata('error', 'Nama ekspedisi sudah ada.');
			redirect('ekspedisi');
		}
		if ($id > 0) {
			$ada = $this->db->where('id', $id)->count_all_results('ekspedisi');
			if ($ada < 1) { show_404(); return; }
			$this->db->where('id', $id)->update('ekspedisi', $row);
			$this->session->set_flashdata('success', 'Ekspedisi diperbarui.');
		} else {
			$row['created_at'] = date('Y-m-d H:i:s');
			$this->db->insert('ekspedisi', $row);
			$this->session->set_flashdata('success', 'Ekspedisi ditambahkan.');
		}
		redirect('ekspedisi');
	}

	public function nonaktif_ekspedisi($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('ekspedisi'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('ekspedisi')->row();
		if (!$row) { redirect('ekspedisi'); }
		$this->db->where('id', $id)->update('ekspedisi', array('is_active' => $row->is_active ? 0 : 1));
		$this->session->set_flashdata('success', $row->is_active ? 'Ekspedisi dinonaktifkan.' : 'Ekspedisi diaktifkan.');
		redirect('ekspedisi');
	}

	public function hapus_ekspedisi($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('ekspedisi'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('ekspedisi')->row();
		if (!$row) { redirect('ekspedisi'); }
		$pakai = $this->db->where('ekspedisi_id', $id)->count_all_results('orders');
		if ($pakai > 0) {
			$this->session->set_flashdata('error', 'Ekspedisi tidak bisa dihapus karena masih dipakai '.$pakai.' pesanan. Nonaktifkan saja.');
			redirect('ekspedisi');
		}
		$this->db->where('id', $id)->delete('ekspedisi');
		$this->session->set_flashdata('success', 'Ekspedisi dihapus.');
		redirect('ekspedisi');
	}

	protected function _base_data()
	{
		$rows = $this->db->select('e.*, (SELECT COUNT(*) FROM orders o WHERE o.ekspedisi_id = e.id) AS total_pesanan', FALSE)
			->from('ekspedisi e')->order_by('e.nama', 'ASC')->get()->result();
		$edit = null;
		$edit_id = (int) $this->input->get('edit');
		if ($edit_id > 0) {
			$edit = $this->db->where('id', $edit_id)->get('ekspedisi')->row();
		}
		return array(
			'title' => 'Ekspedisi - '.site('name'),
			'ekspedisi' => $rows,
			'edit' => $edit,
			'flash' => $this->session->flashdata('success'),
			'error' => $this->session->flashdata('error'),
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash(),
		);
	}

	protected function _render($data)
	{
		$this->load->view('ekspedisi/index', $data);
	}
}

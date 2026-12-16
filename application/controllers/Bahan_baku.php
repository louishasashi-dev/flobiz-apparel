<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bahan_baku extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_permission('bahan_baku.manage');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data = $this->_base_data();
		$this->_render($data);
	}

	public function simpan_bahan()
	{
		if ($this->input->method() !== 'post') {
			redirect('bahan_baku');
		}
		$this->form_validation->set_rules('nama', 'Nama bahan baku', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('jenis', 'Jenis', 'trim|max_length[50]');
		$this->form_validation->set_rules('satuan', 'Satuan', 'trim|required|max_length[20]');
		$this->form_validation->set_rules('id', 'ID', 'trim|integer');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('bahan_baku');
		}
		$id = (int) $this->input->post('id');
		$nama = trim((string) $this->input->post('nama', TRUE));
		$row = array(
			'nama' => $nama,
			'jenis' => trim((string) $this->input->post('jenis', TRUE)) ?: NULL,
			'satuan' => trim((string) $this->input->post('satuan', TRUE)),
			'is_active' => $this->input->post('is_active') ? 1 : 0,
		);
		$dup = $this->db->where('nama', $nama);
		if ($id > 0) {
			$dup->where('id !=', $id);
		}
		if ($dup->count_all_results('bahan_baku') > 0) {
			$this->session->set_flashdata('error', 'Nama bahan baku sudah ada.');
			redirect('bahan_baku');
		}
		if ($id > 0) {
			$ada = $this->db->where('id', $id)->count_all_results('bahan_baku');
			if ($ada < 1) { show_404(); return; }
			$this->db->where('id', $id)->update('bahan_baku', $row);
			$this->session->set_flashdata('success', 'Bahan baku diperbarui.');
		} else {
			$row['created_at'] = date('Y-m-d H:i:s');
			$this->db->insert('bahan_baku', $row);
			$this->session->set_flashdata('success', 'Bahan baku ditambahkan.');
		}
		redirect('bahan_baku');
	}

	public function nonaktif_bahan($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('bahan_baku'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('bahan_baku')->row();
		if (!$row) { redirect('bahan_baku'); }
		$this->db->where('id', $id)->update('bahan_baku', array('is_active' => $row->is_active ? 0 : 1));
		$this->session->set_flashdata('success', $row->is_active ? 'Bahan baku dinonaktifkan.' : 'Bahan baku diaktifkan.');
		redirect('bahan_baku');
	}

	public function hapus_bahan($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('bahan_baku'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('bahan_baku')->row();
		if (!$row) { redirect('bahan_baku'); }
		$pakai_produk = $this->db->where('bahan_baku_id', $id)->count_all_results('products');
		$pakai_supplier = $this->db->where('bahan_baku_id', $id)->count_all_results('supplier');
		if ($pakai_produk > 0 || $pakai_supplier > 0) {
			$this->session->set_flashdata('error', 'Bahan baku tidak bisa dihapus karena masih dipakai '.$pakai_produk.' produk dan '.$pakai_supplier.' supplier. Nonaktifkan saja.');
			redirect('bahan_baku');
		}
		$this->db->where('id', $id)->delete('bahan_baku');
		$this->session->set_flashdata('success', 'Bahan baku dihapus.');
		redirect('bahan_baku');
	}

	public function simpan_supplier()
	{
		if ($this->input->method() !== 'post') { redirect('bahan_baku'); }
		$this->form_validation->set_rules('nama', 'Nama supplier', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('kontak', 'Kontak', 'trim|max_length[100]');
		$this->form_validation->set_rules('telepon', 'Telepon', 'trim|max_length[30]|regex_match[/^[0-9+\-\s]*$/]');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|max_length[500]');
		$this->form_validation->set_rules('kota', 'Kota', 'trim|max_length[100]');
		$this->form_validation->set_rules('bahan_baku_id', 'Bahan baku', 'trim|required|integer|greater_than[0]');
		$_POST['harga_per_satuan'] = (string) rupiah_to_int($this->input->post('harga_per_satuan'));
		$this->form_validation->set_rules('harga_per_satuan', 'Harga per satuan', 'trim|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('id', 'ID', 'trim|integer');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('bahan_baku');
		}
		$id = (int) $this->input->post('id');
		$bahan_baku_id = (int) $this->input->post('bahan_baku_id');
		if ($this->db->where('id', $bahan_baku_id)->count_all_results('bahan_baku') < 1) {
			$this->session->set_flashdata('error', 'Bahan baku tidak valid.');
			redirect('bahan_baku');
		}
		$harga_raw = $this->input->post('harga_per_satuan');
		$harga = rupiah_to_int($harga_raw);
		$row = array(
			'nama' => trim((string) $this->input->post('nama', TRUE)),
			'kontak' => trim((string) $this->input->post('kontak', TRUE)) ?: NULL,
			'telepon' => trim((string) $this->input->post('telepon', TRUE)) ?: NULL,
			'alamat' => trim((string) $this->input->post('alamat', TRUE)) ?: NULL,
			'kota' => trim((string) $this->input->post('kota', TRUE)) ?: NULL,
			'bahan_baku_id' => $bahan_baku_id,
			'harga_per_satuan' => ($harga_raw === '' || $harga_raw === NULL) ? NULL : $harga,
			'is_active' => $this->input->post('is_active') ? 1 : 0,
		);
		if ($id > 0) {
			$ada = $this->db->where('id', $id)->count_all_results('supplier');
			if ($ada < 1) { show_404(); return; }
			$this->db->where('id', $id)->update('supplier', $row);
			$this->session->set_flashdata('success', 'Supplier diperbarui.');
		} else {
			$row['created_at'] = date('Y-m-d H:i:s');
			$this->db->insert('supplier', $row);
			$this->session->set_flashdata('success', 'Supplier ditambahkan.');
		}
		redirect('bahan_baku');
	}

	public function nonaktif_supplier($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('bahan_baku'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('supplier')->row();
		if (!$row) { redirect('bahan_baku'); }
		$this->db->where('id', $id)->update('supplier', array('is_active' => $row->is_active ? 0 : 1));
		$this->session->set_flashdata('success', $row->is_active ? 'Supplier dinonaktifkan.' : 'Supplier diaktifkan.');
		redirect('bahan_baku');
	}

	protected function _base_data()
	{
		$bahan = $this->db->select('bb.*, COALESCE(bb.stok,0) AS stok, (SELECT COUNT(*) FROM supplier s WHERE s.bahan_baku_id = bb.id) AS total_supplier, (SELECT COUNT(*) FROM products p WHERE p.bahan_baku_id = bb.id) AS total_produk', FALSE)
			->from('bahan_baku bb')->order_by('bb.nama', 'ASC')->get()->result();
		$suppliers = $this->db->select('s.*, bb.nama AS bahan_baku_nama')
			->from('supplier s')
			->join('bahan_baku bb', 'bb.id = s.bahan_baku_id', 'left')
			->order_by('s.nama', 'ASC')->get()->result();
		$bahan_aktif = $this->db->select('id,nama')->from('bahan_baku')->where('is_active', 1)->order_by('nama', 'ASC')->get()->result();
		$edit_bahan = null;
		$edit_supplier = null;
		$eb = (int) $this->input->get('edit_bahan');
		$es = (int) $this->input->get('edit_supplier');
		if ($eb > 0) { $edit_bahan = $this->db->where('id', $eb)->get('bahan_baku')->row(); }
		if ($es > 0) { $edit_supplier = $this->db->where('id', $es)->get('supplier')->row(); }
		return array(
			'title' => 'Bahan Baku & Supplier - '.site('name'),
			'bahan' => $bahan,
			'suppliers' => $suppliers,
			'bahan_aktif' => $bahan_aktif,
			'edit_bahan' => $edit_bahan,
			'edit_supplier' => $edit_supplier,
			'flash' => $this->session->flashdata('success'),
			'error' => $this->session->flashdata('error'),
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash(),
		);
	}

	protected function _render($data)
	{
		$this->load->view('bahan_baku/index', $data);
	}
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pesanan extends Admin_Controller {

	protected $permission = 'pesanan.manage';

	protected $per_page = 12;

	/** Cache guard ekspedisi: null=belum dicek, true/false=hasil. */
	protected $ekspedisi_ready = null;

	/**
	 * Guard ekspedisi: tabel + kolom orders harus ada (migration 012 sudah jalan).
	 * Mencegah error saat migration setengah jalan/belum dijalankan.
	 */
	protected function ekspedisi_ready()
	{
		if ($this->ekspedisi_ready === null) {
			$this->ekspedisi_ready = $this->db->table_exists('ekspedisi')
				&& $this->db->field_exists('ekspedisi_id', 'orders')
				&& $this->db->field_exists('no_resi', 'orders')
				&& $this->db->field_exists('dikirim_at', 'orders');
		}
		return $this->ekspedisi_ready;
	}

	public function index()
	{
		$status = $this->input->get('status', TRUE);
		$q      = trim((string) $this->input->get('q', TRUE));
		$total  = $this->order_model->count_all($status, $q);
		$page   = min($this->current_page(), max(1, (int) ceil($total / $this->per_page)));
		$offset = ($page - 1) * $this->per_page;

		$data['title']      = 'Pesanan Masuk';
		$data['orders']     = $this->order_model->get_all($status, $this->per_page, $offset, $q);
		$order_ids          = array();
		foreach ($data['orders'] as $order) {
			$order_ids[] = $order->id;
		}
		$data['return_counts'] = $this->order_model->return_counts($order_ids);
		$data['status']     = $status;
		$data['q']          = $q;
		$data['pagination'] = $this->paginate(site_url('admin/pesanan'), $total, $this->per_page);
		$this->render_admin('admin/pesanan/index', $data);
	}

	public function detail($id = 0)
	{
		$order = $this->order_model->find($id);
		if (!$order) {
			show_404();
		}
		$data['title']    = 'Pesanan '.$order->code;
		$data['order']    = $order;
		$data['items']    = $this->order_model->items($order->id);
		$data['returns']  = $this->order_model->returns($order->id);
		$data['statuses'] = $this->order_model->statuses;
		$data['ekspedisi_list'] = array();
		$data['ekspedisi_ready'] = $this->ekspedisi_ready();
		if ($order->order_type === 'delivery' && $data['ekspedisi_ready']) {
			$zona = !empty($order->address_region_code) ? array('jabodetabek', 'semua') : array('luar', 'semua');
			$data['ekspedisi_list'] = $this->db->where('is_active', 1)->where_in('zona', $zona)->order_by('nama', 'ASC')->get('ekspedisi')->result();
		}
		$data['wa_link']  = wa_kontak_url($order, $data['items']);
		$this->render_admin('admin/pesanan/detail', $data);
	}

	public function cetak_invoice($id = 0)
	{
		$order = $this->order_model->find($id);
		if (!$order) { show_404(); }
		$data = array(
			'title' => 'Invoice '.$order->code,
			'order' => $order,
			'items' => $this->order_model->items($order->id),
			'returns' => $this->order_model->returns($order->id),
			'can_view_phone' => TRUE,
		);
		$this->load->view('pesanan/cetak_invoice', $data);
	}

	public function status($id = 0)
	{
		if ($this->input->method() === 'post') {
			list($ok, $msg) = $this->order_model->update_status($id, $this->input->post('status'));
			$this->session->set_flashdata($ok ? 'success' : 'error', $msg);

			if ($ok) {
				$updated = $this->order_model->find($id);
				$wa_link = $updated ? wa_kontak_url($updated, $this->order_model->items($updated->id)) : '';
				if ($wa_link !== '') {
					$this->session->set_flashdata('wa_link', $wa_link);
				}
			}
		}
		redirect('admin/pesanan/detail/'.(int) $id);
	}

	public function ekspedisi($id = 0)
	{
		if ($this->input->method() !== 'post') {
			redirect('admin/pesanan/detail/'.(int) $id);
			return;
		}
		if (!$this->ekspedisi_ready()) {
			$this->session->set_flashdata('error', 'Fitur ekspedisi belum siap: jalankan migration 012_ekspedisi.sql lebih dulu.');
			redirect('admin/pesanan/detail/'.(int) $id);
			return;
		}
		$order = $this->order_model->find($id);
		if (!$order) {
			show_404();
			return;
		}
		if ($order->order_type !== 'delivery') {
			$this->session->set_flashdata('error', 'Data ekspedisi hanya untuk pesanan delivery.');
			redirect('admin/pesanan/detail/'.(int) $id);
			return;
		}

		$ekspedisi_id = (int) $this->input->post('ekspedisi_id');
		$no_resi = trim((string) $this->input->post('no_resi', TRUE));

		if ($ekspedisi_id > 0) {
			$zona = !empty($order->address_region_code) ? array('jabodetabek', 'semua') : array('luar', 'semua');
			$ada = $this->db->where('id', $ekspedisi_id)->where('is_active', 1)->where_in('zona', $zona)->count_all_results('ekspedisi');
			if ($ada < 1) {
				$this->session->set_flashdata('error', 'Ekspedisi tidak valid untuk zona alamat pesanan ini.');
				redirect('admin/pesanan/detail/'.(int) $id);
				return;
			}
		}

		if ($no_resi !== '' && !preg_match('/^[A-Za-z0-9-]{1,60}$/', $no_resi)) {
			$this->session->set_flashdata('error', 'Nomor resi maksimal 60 karakter, hanya huruf, angka, dan tanda hubung.');
			redirect('admin/pesanan/detail/'.(int) $id);
			return;
		}

		$update = array(
			'ekspedisi_id' => $ekspedisi_id > 0 ? $ekspedisi_id : NULL,
			'no_resi' => $no_resi !== '' ? $no_resi : NULL,
		);
		// Isi waktu kirim hanya saat resi pertama kali diisi.
		if ($no_resi !== '' && empty($order->dikirim_at)) {
			$update['dikirim_at'] = date('Y-m-d H:i:s');
		}
		$this->db->where('id', (int) $id)->update('orders', $update);
		$this->session->set_flashdata('success', 'Data ekspedisi disimpan.');
		redirect('admin/pesanan/detail/'.(int) $id);
	}
}

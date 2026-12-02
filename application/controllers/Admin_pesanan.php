<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pesanan extends Admin_Controller {

	protected $permission = 'pesanan.manage';

	protected $per_page = 12;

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
		$data['wa_link']  = wa_kontak_url($order, $data['items']);
		$this->render_admin('admin/pesanan/detail', $data);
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
}

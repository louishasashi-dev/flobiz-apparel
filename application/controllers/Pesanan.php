<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan extends MY_Controller {

	public function cek()
	{
		$data['title'] = 'Cek Pesanan - '.site('name');
		$data['order'] = NULL;
		$data['items'] = array();
		$data['returns'] = array();

		if ($this->input->method() === 'post') {
			$this->form_validation->set_rules('code', 'Kode pesanan', 'trim|required');
			$this->form_validation->set_rules('phone', 'No. telepon', 'trim|required');
			$key = 'cek_pesanan_'.sha1((string) $this->input->ip_address());

			if (throttle_blocked($key, 8, 15 * 60)) {
				$data['not_found'] = TRUE;
				$data['throttle_message'] = 'Terlalu banyak percobaan, coba lagi nanti';
			} elseif ($this->form_validation->run()) {
				$order = $this->order_model->find_by_code(strtoupper($this->input->post('code', TRUE)));
				$phone = preg_replace('/\D/', '', $this->input->post('phone', TRUE));
				if ($order && $phone !== '' && $phone === preg_replace('/\D/', '', $order->phone)) {
					$data['order'] = $order;
					$data['items'] = $this->order_model->items($order->id);
					$data['returns'] = $this->order_model->returns($order->id);
				} else {
					throttle_hit($key, 15 * 60);
					$data['not_found'] = TRUE;
				}
			}
		}
		$this->render('pesanan/cek', $data);
	}
}

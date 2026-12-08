<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman rincian pesanan publik berbasis tautan bertanda tangan.
 */
class Rincian extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('order_model');
	}

	public function detail($code = '', $token = '')
	{
		$this->output
			->set_header('Cache-Control: no-store')
			->set_header('X-Robots-Tag: noindex, nofollow')
			->set_header('Referrer-Policy: no-referrer')
			->set_header('X-Content-Type-Options: nosniff')
			->set_header('X-Frame-Options: DENY');

		if (strtoupper((string) $this->input->method()) !== 'GET') {
			show_404();
			return;
		}

		if (!(bool) $this->config->item('encryption_key_ready')) {
			show_404();
			return;
		}

		$code = rawurldecode((string) $code);
		$token = rawurldecode((string) $token);
		$throttle_key = 'rincian_fail_'.sha1((string) $this->input->ip_address());

		if (throttle_blocked($throttle_key, 20, 15 * 60)) {
			show_404();
			return;
		}

		if (!preg_match('/^INV-\d{6}-[A-Z0-9]{6}$/D', $code)
			|| !preg_match('/^[0-9a-f]{16}$/iD', $token)
			|| !rincian_token_valid($code, $token)) {
			throttle_hit($throttle_key, 15 * 60);
			show_404();
			return;
		}

		$order = $this->order_model->find_by_code($code);

		if (!$order) {
			throttle_hit($throttle_key, 15 * 60);
			show_404();
			return;
		}

		$data['title'] = 'Rincian Pesanan '.$order->code.' - '.site('name');
		$data['meta'] = array(
			array('property' => 'og:title', 'content' => 'Rincian Pesanan '.$order->code.' · Flobiz Apparel'),
			array('property' => 'og:description', 'content' => 'Total '.rupiah($order->total).' · Status '.status_label($order->status)[0]),
			array('property' => 'og:image', 'content' => base_url('assets/img/logo/flobiz-logo-all.png')),
			array('property' => 'og:url', 'content' => current_url()),
			array('property' => 'og:type', 'content' => 'website'),
			array('name' => 'robots', 'content' => 'noindex')
		);
		$data['order'] = $this->rincian_order($order);
		$data['items'] = $this->order_model->items((int) $order->id);
		$data['returns'] = $this->order_model->returns((int) $order->id);

		$this->load->view('pesanan/rincian', $data);
	}

	private function rincian_order($order)
	{
		return (object) array(
			'code'          => (string) $order->code,
			'created_at'    => (string) $order->created_at,
			'customer_name' => (string) $order->customer_name,
			'phone'         => (string) $order->phone,
			'order_type'    => (string) $order->order_type,
			'payment_method'=> (string) $order->payment_method,
			'status'        => (string) $order->status,
			'ekspedisi_nama'=> (string) ekspedisi_nama($order),
			'no_resi'       => (string) (isset($order->no_resi) ? $order->no_resi : ''),
			'address'       => (string) $order->address,
			'address_province' => (string) (isset($order->address_province) ? $order->address_province : ''),
			'address_city'  => (string) (isset($order->address_city) ? $order->address_city : ''),
			'address_district' => (string) (isset($order->address_district) ? $order->address_district : ''),
			'notes'         => (string) (isset($order->notes) ? $order->notes : ''),
			'subtotal'      => (int) $order->items_total,
			'base_fee'      => (int) $order->base_fee,
			'delivery_fee'  => (int) $order->delivery_fee,
			'discount'      => (int) $order->discount,
			'total'         => (int) $order->total
		);
	}
}

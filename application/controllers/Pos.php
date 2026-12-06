<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pos extends Admin_Controller {

	protected $permission = 'kasir.access';

	public function __construct()
	{
		parent::__construct();
		require_permission('kasir.access');
		$this->load->model(array('product_model', 'order_model', 'wilayah_model'));
		$this->load->library('form_validation');
	}

	public function index()
	{
		$cart = $this->cart_session();
		$items = $this->cart_items($cart);
		$total = 0;
		foreach ($items as $item) {
			$total += (int) $item['subtotal'];
		}

		$member = $this->session->userdata('pos_member');

		$data = array(
			'title'        => 'Kasir - Flobiz Apparel',
			'active_menu'  => 'pos',
			'products'     => $this->product_model->all(),
			'cart'         => $items,
			'total'        => $total,
			'member'       => is_array($member) ? $member : array(),
			'discount'     => $this->discount_for($items, $member),
			'wilayah_json' => json_encode($this->wilayah_model->peta(), JSON_UNESCAPED_UNICODE),
			'ongkir_luar'  => $this->wilayah_model->ongkir_luar(),
		);

		$this->render_obsidian('pos/index', $data);
	}

	public function cari_member()
	{
		only_post();
		$phone = $this->clean_phone($this->input->post('phone', TRUE));
		$member = $this->order_model->find_member_by_phone($phone);

		if (!$member) {
			$this->session->unset_userdata('pos_member');
			$this->session->set_flashdata('pos_error', 'Nomor member tidak ditemukan. Checkout tetap bisa tanpa member.');
			redirect('pos');
			return;
		}

		$this->session->set_userdata('pos_member', $member);
		$this->session->set_flashdata('pos_success', 'Member ditemukan: '.$member['name'].' ('.$member['points'].' poin).');
		redirect('pos');
	}

	public function reset_member()
	{
		only_post();
		$this->session->unset_userdata('pos_member');
		redirect('pos');
	}

	public function tambah()
	{
		only_post();
		$product_id = (int) $this->input->post('product_id', TRUE);
		$size = normalize_size($this->input->post('size', TRUE));
		$qty = (int) $this->input->post('qty', TRUE);
		if ($qty < 1) { $qty = 1; }

		$product = $this->product_model->find($product_id);
		if (!$product || !$this->product_model->is_active($product)) {
			$this->session->set_flashdata('pos_error', 'Produk tidak ditemukan.');
			redirect('pos');
			return;
		}

		$cart = $this->cart_session();
		$key = $product_id.'_'.$size;
		$available = $this->product_model->size_stock($product, $size);
		$current_qty = isset($cart[$key]) ? (int) $cart[$key]['qty'] : 0;
		$new_qty = $current_qty + $qty;

		if ($new_qty > $available) {
			$this->session->set_flashdata('pos_error', 'Stok ukuran '.$size.' tidak cukup. Tersedia '.$available.'.');
			$this->back();
			return;
		}

		$cart[$key] = array(
			'product_id' => $product_id,
			'name'       => $product->name,
			'price'      => (int) $product->price,
			'size'       => $size,
			'qty'        => $new_qty,
		);

		$this->session->set_userdata('pos_cart', $cart);
		redirect('pos');
	}

	public function ubah_qty()
	{
		only_post();
		$key = (string) $this->input->post('key', TRUE);
		$qty = (int) $this->input->post('qty', TRUE);
		$cart = $this->cart_session();

		if (!isset($cart[$key])) {
			redirect('pos');
			return;
		}

		if ($qty < 1) {
			unset($cart[$key]);
			$this->session->set_userdata('pos_cart', $cart);
			redirect('pos');
			return;
		}

		$product = $this->product_model->find((int) $cart[$key]['product_id']);
		$available = $product ? $this->product_model->size_stock($product, $cart[$key]['size']) : 0;
		if ($qty > $available) {
			$cart[$key]['qty'] = $available;
			$this->session->set_flashdata('pos_error', 'Qty disesuaikan ke stok tersedia: '.$available.'.');
		} else {
			$cart[$key]['qty'] = $qty;
		}

		$this->session->set_userdata('pos_cart', $cart);
		redirect('pos');
	}

	public function hapus($key = '')
	{
		only_post();
		$cart = $this->cart_session();
		$key = rawurldecode($key);
		unset($cart[$key]);
		$this->session->set_userdata('pos_cart', $cart);
		redirect('pos');
	}

	public function checkout()
	{
		only_post();

		$cart = $this->cart_session();
		if (empty($cart)) {
			$this->session->set_flashdata('pos_error', 'Keranjang POS masih kosong.');
			redirect('pos');
			return;
		}

		$items = $this->cart_items($cart);
		$order_type = trim((string) $this->input->post('order_type', TRUE));
		if (!in_array($order_type, array('instore', 'pickup', 'delivery'), TRUE)) {
			$order_type = 'instore';
		}

		$payment_method = trim((string) $this->input->post('payment_method', TRUE));
		if ($payment_method !== 'kasir') {
			$payment_method = 'kasir';
		}

		$member = $this->session->userdata('pos_member');
		$member_id = (is_array($member) && isset($member['id'])) ? (int) $member['id'] : NULL;
		$member_name = (is_array($member) && !empty($member['name'])) ? $member['name'] : '';
		$name = trim((string) $this->input->post('customer_name', TRUE));
		if ($name === '' && $member_name !== '') {
			$name = $member_name;
		}
		$phone = $this->clean_phone($this->input->post('phone', TRUE));
		if ($phone === '' && is_array($member) && !empty($member['phone'])) {
			$phone = $this->clean_phone($member['phone']);
		}

		$notes = trim((string) $this->input->post('notes', TRUE));
		$address = trim((string) $this->input->post('address', TRUE));
		$address_mode = trim((string) $this->input->post('address_mode', TRUE));
		if (!in_array($address_mode, array('jabodetabek', 'luar'), TRUE)) {
			$address_mode = 'jabodetabek';
		}
		$wilayah = array(
			'provinsi_kode' => trim((string) $this->input->post('provinsi_kode', TRUE)),
			'kota_kode'     => trim((string) $this->input->post('kota_kode', TRUE)),
			'kecamatan_kode' => trim((string) $this->input->post('kecamatan_kode', TRUE)),
		);
		$address_province = '';
		$address_city = '';
		$address_district = '';
		$address_region_code = NULL;
		$delivery_fee = 0;

		$this->form_validation->set_rules('customer_name', 'Nama pelanggan', 'trim|required|min_length[2]|max_length[120]');
		$this->form_validation->set_rules('phone', 'Nomor HP', 'trim|required|min_length[8]|max_length[30]');

		if ($order_type === 'delivery') {
			$this->form_validation->set_rules('address', 'Alamat', 'trim|required|min_length[8]');

			if ($address_mode === 'jabodetabek') {
				$detail = $this->wilayah_model->detail_valid(
					$wilayah['provinsi_kode'],
					$wilayah['kota_kode'],
					$wilayah['kecamatan_kode']
				);
				if (!$detail) {
					$this->session->set_flashdata('pos_error', 'Wilayah pengiriman Jabodetabek belum lengkap atau tidak valid.');
					redirect('pos');
					return;
				}
				$address_province = $detail['provinsi_nama'];
				$address_city = $detail['kota_nama'];
				$address_district = $detail['kecamatan_nama'];
				$address_region_code = $detail['kecamatan_kode'];
				$delivery_fee = $this->wilayah_model->ongkir($wilayah['kota_kode'], $wilayah['kecamatan_kode']);
			} else {
				$address_province = trim((string) $this->input->post('address_province', TRUE));
				$address_city = trim((string) $this->input->post('address_city', TRUE));
				$address_district = trim((string) $this->input->post('address_district', TRUE));
				if ($this->wilayah_model->is_nama_kota_jabodetabek($address_city)) {
					$this->session->set_flashdata('pos_error', 'Kota Jabodetabek harus dipilih dari daftar wilayah Jabodetabek.');
					redirect('pos');
					return;
				}
				if ($address_province === '' || $address_city === '' || $address_district === '') {
					$this->session->set_flashdata('pos_error', 'Provinsi, kota, dan kecamatan luar Jabodetabek wajib diisi.');
					redirect('pos');
					return;
				}
				$delivery_fee = $this->wilayah_model->ongkir_luar();
			}
		} else {
			$address = '';
			$address_province = '';
			$address_city = '';
			$address_district = '';
			$address_region_code = NULL;
			$delivery_fee = 0;
		}

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('pos_error', trim(strip_tags(validation_errors(' ', ' '))));
			redirect('pos');
			return;
		}

		$customer = array(
			'user_id'       => $member_id,
			'customer_name' => $name,
			'phone'         => $phone,
			'address'       => $address,
			'address_province' => $address_province,
			'address_city' => $address_city,
			'address_district' => $address_district,
			'address_region_code' => $address_region_code,
			'notes'         => $notes,
			'order_type'    => $order_type,
			'payment_method' => $payment_method,
			'base_fee'      => 0,
			'delivery_fee'  => $delivery_fee,
			'channel'       => 'pos',
		);

		$result = $this->order_model->create($customer, $items);
		if (!$result[0]) {
			$this->session->set_flashdata('pos_error', $result[1]);
			redirect('pos');
			return;
		}

		$this->session->unset_userdata('pos_cart');
		$this->session->set_flashdata('pos_success', 'Pesanan '.$result[1].' berhasil dibuat.');
		$this->session->set_flashdata('pos_invoice', $result[1]);
		redirect('pos');
	}

	public function cetak_struk($invoice_no = '')
	{
		$code = trim(rawurldecode((string) $invoice_no));
		$order = $code !== '' ? $this->order_model->find_by_code($code) : NULL;

		if (!$order) {
			show_404();
			return;
		}

		$paper = strtolower((string) $this->input->get('paper'));
		$width = (string) $this->input->get('w', TRUE);
		$paper_mm = 80;
		if ($paper === '58' || $width === '58') {
			$paper_mm = 58;
		} elseif ($paper === '80' || $width === '80') {
			$paper_mm = 80;
		}

		$data = array(
			'title'      => 'Struk '.$order->code,
			'order'      => $order,
			'items'      => $this->order_model->items((int) $order->id),
			'paper'      => $paper_mm,
			'printed_at' => date('Y-m-d H:i:s'),
		);

		$this->load->view('pos/cetak_struk', $data);
	}

	protected function back()
	{
		$params = array();
		$q = trim((string) $this->input->post('q', TRUE));
		if ($q !== '') {
			$params['q'] = $q;
		}
		$category = trim((string) $this->input->post('category', TRUE));
		if ($category !== '') {
			$params['category'] = $category;
		}

		if (!empty($params)) {
			redirect('pos?'.http_build_query($params));
			return;
		}
		redirect('pos');
	}

	protected function cart_session()
	{
		$cart = $this->session->userdata('pos_cart');
		return is_array($cart) ? $cart : array();
	}

	protected function cart_items($cart)
	{
		$items = array();
		foreach ($cart as $key => $row) {
			$qty = (int) $row['qty'];
			$price = (int) $row['price'];
			$items[] = array(
				'key'      => $key,
				'product_id' => (int) $row['product_id'],
				'name'     => $row['name'],
				'size'     => $row['size'],
				'price'    => $price,
				'qty'      => $qty,
				'subtotal' => $price * $qty,
			);
		}
		return $items;
	}

	protected function discount_for($items, $member)
	{
		$discount = 0;
		if (is_array($member) && !empty($member['id'])) {
			$total = 0;
			foreach ($items as $item) {
				$total += (int) $item['subtotal'];
			}
			$discount = (int) floor($total * 0.20);
			if ($discount > 50000) {
				$discount = 50000;
			}
		}
		return $discount;
	}

	protected function clean_phone($phone)
	{
		$phone = preg_replace('/[^0-9\+]/', '', (string) $phone);
		if (strpos($phone, '0') === 0) {
			$phone = '62'.substr($phone, 1);
		}
		if (strpos($phone, '+') === 0) {
			$phone = substr($phone, 1);
		}
		return $phone;
	}
}

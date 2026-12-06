<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends MY_Controller {

	public function index()
	{
		$cart = $this->checkout_cart();

		if (empty($cart['items'])) {
			$this->session->set_flashdata(
				'error',
				'Belum ada item yang dipilih untuk checkout.'
			);

			redirect('keranjang');
			return;
		}

		$me = $this->checkout_member();

		$data['title'] = 'Checkout - '.site('name');
		$data['cart']  = $cart;
		$data['me']    = $me;
		$data['wilayah_json'] = json_encode(
			$this->wilayah_model->peta(),
			JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
		);

		$user_id = $me ? (int) $me->id : 0;

		$data['discount'] = $this->order_model->first_order_discount(
			$user_id,
			(int) $cart['total']
		);

		$this->render('checkout/index', $data);
	}

	public function proses()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('checkout');
			return;
		}

		$cart = $this->checkout_cart();

		if (empty($cart['items'])) {
			$this->session->set_flashdata(
				'error',
				'Belum ada item yang dipilih untuk checkout.'
			);

			redirect('keranjang');
			return;
		}

		$me = $this->checkout_member();
		$customer_source = trim(
			(string) $this->input->post('customer_source', TRUE)
		);
		$use_account_data = $me && $customer_source !== 'other';

		/*
		 * Validasi data pelanggan.
		 */
		if (!$use_account_data) {
			$this->form_validation->set_rules(
				'customer_name',
				'Nama',
				'trim|required'
			);

			$this->form_validation->set_rules(
				'phone',
				'No. WhatsApp',
				'trim|required'
			);
		}

		$this->form_validation->set_rules(
			'order_type',
			'Tipe Pesanan',
			'trim|required|in_list[instore,pickup,delivery]'
		);

		$posted_order_type = trim(
			(string) $this->input->post('order_type', TRUE)
		);
		$posted_wilayah_mode = trim(
			(string) $this->input->post('wilayah_mode', TRUE)
		);

		if ($posted_order_type === 'delivery') {
			$this->form_validation->set_rules(
				'address',
				'Alamat Lengkap',
				'trim|required|max_length[500]'
			);

			$this->form_validation->set_rules(
				'wilayah_mode',
				'Wilayah Pengiriman',
				'trim|required|in_list[jabodetabek,luar]'
			);

			if ($posted_wilayah_mode === 'luar') {
				$this->form_validation->set_rules(
					'address_province_luar',
					'Provinsi',
					'trim|required|max_length[100]'
				);

				$this->form_validation->set_rules(
					'address_city_luar',
					'Kota/Kabupaten',
					'trim|required|max_length[100]|callback__cb_luar_kota'
				);

				$this->form_validation->set_rules(
					'address_region_code_luar',
					'Kecamatan',
					'trim|required|max_length[100]'
				);
			} else {
				$this->form_validation->set_rules(
					'address_province',
					'Provinsi',
					'trim|required|max_length[100]'
				);

				$this->form_validation->set_rules(
					'address_city',
					'Kota/Kabupaten',
					'trim|required|max_length[100]'
				);

				$this->form_validation->set_rules(
					'address_region_code',
					'Kecamatan',
					'trim|required|callback__cb_wilayah_kode'
				);
			}
		}

		$this->form_validation->set_rules(
			'notes',
			'Catatan',
			'trim'
		);

		/*
		 * Metode pembayaran yang diizinkan.
		 */
		$this->form_validation->set_rules(
			'payment_method',
			'Metode Pembayaran',
			'trim|required|in_list[kasir]'
		);

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata(
				'error',
				strip_tags(validation_errors())
			);

			redirect('checkout');
			return;
		}

		/*
		 * Jenis pesanan.
		 */
		$order_type = trim(
			(string) $this->input->post('order_type', TRUE)
		);


		/*
		 * Alamat dan ongkir dihitung ulang dari data server.
		 */
		$address_source = $use_account_data
			&& trim((string) $this->input->post('address_source', TRUE)) !== 'other'
			? 'account'
			: 'other';

		$wilayah_mode = trim((string) $this->input->post('wilayah_mode', TRUE));
		$address = trim((string) $this->input->post('address', TRUE));
		$address_province = '';
		$address_city = '';
		$address_district = '';
		$region_code = NULL;
		$delivery_fee = 0;

		if ($order_type === 'delivery' && $wilayah_mode === 'luar') {
			$address_province = trim((string) $this->input->post('address_province_luar', TRUE));
			$address_city = trim((string) $this->input->post('address_city_luar', TRUE));
			$address_district = trim((string) $this->input->post('address_region_code_luar', TRUE));
			$delivery_fee = $this->wilayah_model->ongkir_luar();
		} elseif ($order_type === 'delivery') {
			$region_code = trim((string) $this->input->post('address_region_code', TRUE));
			$kecamatan = $this->wilayah_model->detail_kecamatan($region_code);

			if (!$kecamatan) {
				$this->session->set_flashdata(
					'error',
					'Kecamatan tidak valid atau tidak sesuai dengan kota yang dipilih.'
				);

				redirect('checkout');
				return;
			}

			$address_province = $kecamatan->provinsi_nama;
			$address_city = $kecamatan->kota_nama;
			$address_district = $kecamatan->nama;
			$delivery_fee = $this->wilayah_model->ongkir($region_code);
		} else {
			$address = '';
		}

		/*
		 * Siapkan item pesanan.
		 */
		$items = array();
		$ordered_keys = array();

		foreach ($cart['items'] as $item) {
			if (
				!isset($item->product) ||
				!$item->product ||
				!isset($item->product->id) ||
				!isset($item->qty)
			) {
				continue;
			}

			$product_id = (int) $item->product->id;
			$qty = (int) $item->qty;

			if ($product_id <= 0 || $qty <= 0) {
				continue;
			}

			$size = isset($item->size) ? (string) $item->size : '';

			if (!in_array($size, size_list(), TRUE)) {
				continue;
			}

			$items[] = array(
				'id'   => $product_id,
				'size' => $size,
				'qty'  => $qty
			);

			if (!empty($item->key)) {
				$ordered_keys[] = (string) $item->key;
			}
		}

		if (empty($items)) {
			$this->session->set_flashdata(
				'error',
				'Produk di keranjang tidak valid.'
			);

			redirect('keranjang');
			return;
		}

		/*
		 * Siapkan data pelanggan dan pesanan.
		 */
		$user_id = $me ? (int) $me->id : 0;

		$customer = array(
			'user_id'        => $user_id,
			'customer_name'  => $use_account_data
				? trim((string) $me->name)
				: trim((string) $this->input->post('customer_name', TRUE)),
			'phone'          => $use_account_data
				? trim((string) $me->phone)
				: trim((string) $this->input->post('phone', TRUE)),
			'order_type'     => $order_type,
			'address'        => $address,
			'address_province'   => $address_province,
			'address_city'       => $address_city,
			'address_district'   => $address_district,
			'address_region_code' => $region_code,
			'delivery_fee'       => $delivery_fee,
			'notes'          => trim(
				(string) $this->input->post('notes', TRUE)
			),
			'payment_method' => trim(
				(string) $this->input->post('payment_method', TRUE)
			)
		);

		/*
		 * Buat pesanan melalui Order_model.
		 *
		 * Format hasil yang diharapkan:
		 * [TRUE, 'INV-xxxxxx']
		 * [FALSE, 'Pesan error']
		 */
		$result = $this->order_model->create(
			$customer,
			$items
		);

		if (!is_array($result) || count($result) < 2) {
			$this->session->set_flashdata(
				'error',
				'Terjadi kesalahan saat membuat pesanan.'
			);

			redirect('checkout');
			return;
		}

		$success = (bool) $result[0];

		$message = isset($result[1])
			? trim((string) $result[1])
			: '';

		if (!$success) {
			$this->session->set_flashdata(
				'error',
				$message !== ''
					? $message
					: 'Pesanan gagal dibuat.'
			);

			redirect('checkout');
			return;
		}

		/*
		 * Pastikan kode pesanan tersedia.
		 */
		if ($message === '') {
			$this->session->set_flashdata(
				'error',
				'Pesanan berhasil disimpan, tetapi kode pesanan tidak ditemukan.'
			);

			redirect('cek-pesanan');
			return;
		}

		$code = $message;

		/*
		 * Simpan kode pesanan ke session.
		 */
		$this->session->set_userdata(
			'last_order',
			$code
		);

		if (
			$me &&
			$address_source === 'other' &&
			$order_type === 'delivery' &&
			$address !== '' &&
			$this->input->post('save_address', TRUE)
		) {
			$this->user_model->update_profile(
				(int) $me->id,
				array(
					'address' => $address,
					'address_province' => $address_province,
					'address_city' => $address_city,
					'address_district' => $address_district,
					'address_region_code' => $region_code,
				)
			);
		}

		/*
		 * Hapus hanya item yang dipesan dari keranjang.
		 */
		foreach ($ordered_keys as $key) {
			$this->shopping_cart->remove($key);
		}
		$this->session->unset_userdata('checkout_keys');

		/*
		 * Arahkan ke halaman sukses.
		 */
		redirect(
			site_url('checkout/sukses/' . rawurlencode($code))
		);

		return;
	}

	/*
	 * Alias untuk kompatibilitas dengan form lama.
	 */
	public function buat_pesanan()
	{
		$this->proses();
		return;
	}

	public function sukses($code = '')
	{
		$code = trim(rawurldecode((string) $code));

		/*
		 * Ambil kode dari session jika URL kosong.
		 */
		if ($code === '') {
			$session_code = $this->session->userdata(
				'last_order'
			);

			if (is_string($session_code)) {
				$code = trim($session_code);
			}
		}

		if ($code === '') {
			$this->session->set_flashdata(
				'error',
				'Kode pesanan tidak ditemukan.'
			);

			redirect('cek-pesanan');
			return;
		}

		/*
		 * Cari pesanan berdasarkan kode.
		 */
		$order = $this->order_model->find_by_code($code);

		if (!$order) {
			$this->session->set_flashdata(
				'error',
				'Pesanan tidak ditemukan.'
			);

			redirect('cek-pesanan');
			return;
		}

		/*
		 * Halaman ini memuat nama, HP, dan alamat: hanya pembuat pesanan,
		 * pemilik akun, atau staf dengan izin pesanan.manage.
		 */
		$is_owner = $this->session->userdata('last_order') === $order->code
			|| (!empty($order->user_id) && (int) $order->user_id === (int) $this->session->userdata('user_id'));
		if (!$is_owner && !has_permission('pesanan.manage')) {
			$this->session->set_flashdata('error', 'Gunakan kode pesanan dan nomor HP untuk melihat pesanan Anda.');
			redirect('cek-pesanan');
			return;
		}

		/*
		 * Ambil detail item pesanan.
		 */
		$order_items = $this->order_model->items(
			(int) $order->id
		);

		$data['title'] = 'Pesanan Berhasil - '.site('name');
		$data['order'] = $order;
		$data['items'] = $order_items;

		$this->render(
			'checkout/sukses',
			$data
		);

		return;
	}


	public function _cb_wilayah_kode($value)
	{
		if (trim((string) $this->input->post('order_type', TRUE)) !== 'delivery') {
			return TRUE;
		}

		if (!$this->wilayah_model->validasi_jabodetabek(
			$value,
			trim((string) $this->input->post('address_province', TRUE)),
			trim((string) $this->input->post('address_city', TRUE))
		)) {
			$this->form_validation->set_message(
				'_cb_wilayah_kode',
				'Kecamatan tidak valid atau tidak sesuai dengan kota yang dipilih.'
			);

			return FALSE;
		}

		return TRUE;
	}

	public function _cb_luar_kota($value)
	{
		if (trim((string) $this->input->post('order_type', TRUE)) !== 'delivery') {
			return TRUE;
		}

		if ($this->wilayah_model->nama_kota_jabodetabek($value)) {
			$this->form_validation->set_message(
				'_cb_luar_kota',
				'Daerah ini termasuk Jabodetabek, silakan pilih dari daftar'
			);

			return FALSE;
		}

		return TRUE;
	}

	protected function checkout_cart()
	{
		$keys = $this->session->userdata('checkout_keys');

		if (is_array($keys)) {
			return $this->shopping_cart->detail($keys);
		}

		return $this->shopping_cart->detail();
	}

	protected function checkout_member()
	{
		$user_id = (int) $this->session->userdata('user_id');

		if ($user_id <= 0) {
			return NULL;
		}

		$me = $this->user_model->find($user_id);

		if (
			!$me ||
			(int) $me->is_active !== 1 ||
			$me->role !== 'customer'
		) {
			return NULL;
		}

		return $me;
	}

	protected function _cb_address($value)
	{
		if (
			trim(
				(string) $this->input->post('order_type', TRUE)
			) === 'delivery'
		) {
			if (trim((string) $value) === '') {
				$this->form_validation->set_message(
					'_cb_address',
					'Alamat wajib diisi untuk pesanan delivery.'
				);

				return FALSE;
			}
		}

		return TRUE;
	}
}

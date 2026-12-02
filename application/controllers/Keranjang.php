<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang extends MY_Controller {

	public function index()
	{
		$cart = $this->shopping_cart->detail();
		$data['title'] = 'Keranjang Belanja - '.site('name');
		$data['cart']  = $cart;
		$data['selected_keys'] = $this->selected_keys();
		$data['discount'] = $this->order_model->first_order_discount((int) $this->session->userdata('user_id'), $cart['total']);
		$this->render('keranjang/index', $data);
	}

	public function pilih()
	{
		if ($this->input->method() !== 'post') {
			redirect('keranjang');
			return;
		}

		$keys = $this->selected_keys(
			(array) $this->input->post('selected')
		);

		if (empty($keys)) {
			$this->session->set_flashdata(
				'error',
				'Pilih minimal satu item untuk checkout.'
			);

			redirect('keranjang');
			return;
		}

		$this->session->set_userdata('checkout_keys', $keys);

		redirect('checkout');
	}

	public function tambah($id = 0)
	{
		if ($this->input->method() !== 'post') {
			redirect('produk');
		}
		$product = $this->product_model->find($id);
		if (!$product || !$product->is_active || $product->stock < 1) {
			$this->session->set_flashdata('error', 'Produk tidak tersedia.');
			redirect('produk');
		}

		$size = strtoupper(trim((string) $this->input->post('size', TRUE)));
		if (!in_array($size, size_list(), TRUE)) {
			$this->session->set_flashdata('error', 'Pilih ukuran terlebih dahulu.');
			redirect('produk/detail/'.$product->id);
		}

		$size_stock = $this->product_model->size_stock($product->id, $size);
		if ($size_stock < 1) {
			$this->session->set_flashdata('error', 'Ukuran '.$size.' sedang habis.');
			redirect('produk/detail/'.$product->id);
		}

		$qty = max(1, (int) $this->input->post('qty'));
		$already = $this->shopping_cart->qty_of($product->id, $size);
		$qty = min($qty, $size_stock - $already);

		if ($qty < 1) {
			$this->session->set_flashdata('error', 'Jumlah ukuran '.$size.' di keranjang sudah mencapai stok yang tersedia.');
		} else {
			$this->shopping_cart->add($product->id, $size, $qty);
			$this->session->set_flashdata('success', '"'.$product->name.'" ukuran '.$size.' ditambahkan ke keranjang.');
		}

		$back = $this->input->server('HTTP_REFERER');
		if ($back && strpos($back, base_url()) === 0 && strpos($back, '/keranjang') === FALSE) {
			redirect($back);
		}
		redirect('keranjang');
	}

	public function ubah()
	{
		if ($this->input->method() === 'post') {
			$qtys = (array) $this->input->post('qty');
			$parsed = array();
			$ids = array();
			foreach ($qtys as $key => $qty) {
				$p = $this->shopping_cart->parse_key($key);
				if ($p !== NULL) {
					$parsed[$key] = $p;
					$ids[] = $p[0];
				}
			}
			$sizes = $this->product_model->sizes_for_many($ids);
			foreach ($parsed as $key => $p) {
				$stock = isset($sizes[$p[0]][$p[1]]) ? (int) $sizes[$p[0]][$p[1]] : 0;
				$this->shopping_cart->set($key, min((int) $qtys[$key], $stock));
			}

			$this->session->set_userdata(
				'checkout_keys',
				$this->selected_keys((array) $this->input->post('selected'))
			);
			$this->session->set_flashdata('success', 'Keranjang diperbarui.');
		}
		redirect('keranjang');
	}

	public function hapus($key = '')
	{
		if ($this->input->method() === 'post') {
			$key = rawurldecode((string) $key);
			$this->shopping_cart->remove($key);

			$selected = $this->session->userdata('checkout_keys');
			if (is_array($selected)) {
				$selected = array_values(array_filter(
					$selected,
					function ($item) use ($key) {
						return (string) $item !== $key;
					}
				));
				$this->session->set_userdata('checkout_keys', $selected);
			}

			$this->session->set_flashdata('success', 'Produk dihapus dari keranjang.');
		}
		redirect('keranjang');
	}

	public function kosongkan()
	{
		if ($this->input->method() === 'post') {
			$this->shopping_cart->clear();
			$this->session->unset_userdata('checkout_keys');
		}
		redirect('keranjang');
	}

	protected function selected_keys($posted = NULL)
	{
		$cart = $this->shopping_cart->items();

		if (is_array($posted)) {
			$keys = $posted;
		} else {
			$keys = $this->session->userdata('checkout_keys');
			if (!is_array($keys)) {
				return array_keys($cart);
			}
		}

		$result = array();

		foreach ($keys as $key) {
			$key = (string) $key;

			if (
				$this->shopping_cart->parse_key($key) === NULL ||
				!isset($cart[$key]) ||
				(int) $cart[$key] <= 0
			) {
				continue;
			}

			$result[] = $key;
		}

		return array_values(array_unique($result));
	}
}

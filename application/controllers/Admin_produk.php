<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_produk extends Admin_Controller {

	protected $permission = 'produk.manage';

	protected $per_page = 20;

	/** ID produk yang sedang diedit; dipakai callback SKU unik agar mengabaikan produk itu sendiri. */
	protected $sku_edit_id = 0;

	public function index()
	{
		$filters = array(
			'q'           => trim((string) $this->input->get('q', TRUE)),
			'category_id' => (int) $this->input->get('kategori'),
		);
		$total  = $this->product_model->count_all($filters);
		$page   = min($this->current_page(), max(1, (int) ceil($total / $this->per_page)));
		$offset = ($page - 1) * $this->per_page;

		$data['title']      = 'Kelola Produk';
		$data['products']   = $this->product_model->get_all($filters, $this->per_page, $offset);
		$data['sizes']      = $this->product_model->sizes_for_many(array_map(function ($p) { return $p->id; }, $data['products']));
		$data['filters']    = $filters;
		$data['categories'] = $this->category_model->all();
		$data['pagination'] = $this->paginate(site_url('admin/produk'), $total, $this->per_page);
		$this->render_admin('admin/produk/index', $data);
	}

	public function tambah()
	{
		$this->form(NULL);
	}

	public function edit($id = 0)
	{
		$product = $this->product_model->find($id);
		if (!$product) {
			show_404();
		}
		$this->form($product);
	}

	protected function form($product)
	{
		$this->sku_edit_id = $product ? (int) $product->id : 0;
		$this->form_validation->set_rules('name', 'Nama produk', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('unit', 'Satuan', 'trim|required|max_length[30]');
		$this->form_validation->set_rules('category_id', 'Kategori', 'trim|required|integer');
		$this->form_validation->set_rules('bahan_baku_id', 'Bahan baku', 'trim|integer');
		$this->form_validation->set_rules('sku', 'SKU', 'trim|max_length[50]|callback__sku_format|callback__sku_unique');
		$_POST['price'] = (string) rupiah_to_int($this->input->post('price'));
		$_POST['cost'] = ($this->input->post('cost') === '' || $this->input->post('cost') === NULL) ? '' : (string) rupiah_to_int($this->input->post('cost'));
		$_POST['biaya_produksi'] = (string) rupiah_to_int($this->input->post('biaya_produksi'));
		$this->form_validation->set_rules('price', 'Harga', 'trim|required|is_natural');
		$this->form_validation->set_rules('bahan_per_unit', 'Kebutuhan bahan per pcs', 'trim|numeric|greater_than_equal_to[0]');
		$this->form_validation->set_rules('biaya_produksi', 'Biaya produksi per pcs', 'trim|integer|greater_than_equal_to[0]');
		$can_hpp = has_permission('produk.hpp');
		if ($can_hpp) {
			$this->form_validation->set_rules('cost', 'HPP', 'trim|is_natural');
		}
		$this->form_validation->set_rules('description', 'Deskripsi', 'trim');

		$upload_error = NULL;
		$form_error   = NULL;
		if ($this->input->method() === 'post' && $this->form_validation->run()) {
			$image = $product ? $product->image : NULL;

			if (!empty($_FILES['image']['name'])) {
				if (!is_dir(FCPATH.'uploads/products/')) {
					@mkdir(FCPATH.'uploads/products/', 0755, TRUE);
				}
				$this->load->library('upload', array(
					'upload_path'   => FCPATH.'uploads/products/',
					'allowed_types' => 'jpg|jpeg|png|webp',
					'max_size'      => 2048,
					'encrypt_name'  => TRUE,
				));
				if ($this->upload->do_upload('image')) {
					$this->delete_uploaded_image($image);
					$image = 'uploads/products/'.$this->upload->data('file_name');
				} else {
					$upload_error = strip_tags($this->upload->display_errors('', ''));
				}
			}

			if ($upload_error === NULL) {
				$size_stocks = array();
				$posted = $this->input->post('sizes');
				foreach (size_list() as $sz) {
					$size_stocks[$sz] = (is_array($posted) && isset($posted[$sz])) ? max(0, (int) $posted[$sz]) : 0;
				}
				$sku = strtoupper(trim((string) $this->input->post('sku', TRUE)));
				$bahan_baku_id = trim((string) $this->input->post('bahan_baku_id', TRUE));
				$bahan_baku_id = ($bahan_baku_id !== '' && ctype_digit($bahan_baku_id) && (int) $bahan_baku_id > 0) ? (int) $bahan_baku_id : NULL;
				if ($bahan_baku_id !== NULL && $this->db->where('id', $bahan_baku_id)->count_all_results('bahan_baku') < 1) {
					$bahan_baku_id = NULL;
				}
				$bahan_per_unit = trim((string) $this->input->post('bahan_per_unit', TRUE));
				$bahan_per_unit_val = NULL;
				if ($bahan_per_unit !== '' && is_numeric($bahan_per_unit) && (float) $bahan_per_unit >= 0) {
					$bahan_per_unit_val = round((float) $bahan_per_unit, 2);
				}
				$biaya_produksi = rupiah_to_int($this->input->post('biaya_produksi'));
				$row = array(
					'category_id'  => (int) $this->input->post('category_id'),
					'bahan_baku_id'=> $bahan_baku_id,
					'name'         => $this->input->post('name', TRUE),
					'unit'         => $this->input->post('unit', TRUE),
					'description'  => $this->input->post('description', TRUE),
					'price'        => rupiah_to_int($this->input->post('price')),
					'stock'        => array_sum($size_stocks),
					'bahan_per_unit' => $bahan_per_unit_val,
					'biaya_produksi' => $biaya_produksi,
					'is_active'    => $this->input->post('is_active') ? 1 : 0,
					'image'        => $image,
				);
				if ($can_hpp) {
					$cost_post = $this->input->post('cost');
					if ($cost_post !== '' && $cost_post !== NULL) {
						$row['cost'] = rupiah_to_int($cost_post);
					}
				}
				if ($product) {
					if ($sku !== '') {
						$row['sku'] = $sku;
					}
					$this->product_model->update($product->id, $row);
					$this->product_model->save_sizes($product->id, $size_stocks);
					$this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
					redirect('admin/produk');
				} else {
					$row['sku'] = $sku;
					$new_id = $this->product_model->insert($row);
					if ($new_id) {
						$this->product_model->save_sizes($new_id, $size_stocks);
						$this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
						redirect('admin/produk');
					}
					$form_error = 'SKU otomatis gagal dibuat. Silakan isi SKU manual atau coba lagi.';
				}
			}
		}

		$data['title']        = $product ? 'Edit Produk' : 'Tambah Produk';
		$data['product']      = $product;
		$data['sizes']        = $product ? $this->product_model->sizes($product->id) : array();
		$data['categories']   = $this->category_model->all();
		$data['bahan_baku']   = $this->product_model->bahan_baku_aktif();
		$data['upload_error'] = $upload_error;
		$data['form_error']   = $form_error;
		$data['can_hpp']      = $can_hpp;
		$this->render_admin('admin/produk/form', $data);
	}

	/** Format SKU manual: hanya huruf, angka, dan tanda minus. */
	public function _sku_format($sku)
	{
		$sku = (string) $sku;
		if ($sku === '' || preg_match('/^[A-Z0-9-]+$/', strtoupper($sku))) {
			return TRUE;
		}
		$this->form_validation->set_message('_sku_format', 'SKU hanya boleh berisi huruf, angka, atau tanda minus.');
		return FALSE;
	}

	/** SKU manual harus unik; saat edit abaikan produk yang sedang diubah. */
	public function _sku_unique($sku)
	{
		$sku = strtoupper(trim((string) $sku));
		if ($sku === '') {
			return TRUE;
		}
		$this->db->where('sku', $sku);
		if ($this->sku_edit_id) {
			$this->db->where('id !=', $this->sku_edit_id);
		}
		if ($this->db->count_all_results('products') > 0) {
			$this->form_validation->set_message('_sku_unique', 'SKU "'.$sku.'" sudah dipakai produk lain. Gunakan SKU lain atau kosongkan untuk otomatis.');
			return FALSE;
		}
		return TRUE;
	}

	public function hapus($id = 0)
	{
		if ($this->input->method() === 'post') {
			$product = $this->product_model->find($id);
			if ($product) {
				$used = $this->db->where('product_id', (int) $product->id)->count_all_results('order_items');
				if ($used > 0) {
					// Produk yang pernah terjual tidak boleh dihapus (menjaga riwayat transaksi); cukup dinonaktifkan.
					$this->product_model->update($product->id, array('is_active' => 0));
					$this->session->set_flashdata('success', 'Produk \"'.$product->name.'\" sudah pernah terjual, jadi dinonaktifkan (tidak dihapus) agar riwayat transaksi tetap utuh.');
				} else {
					$this->delete_uploaded_image($product->image);
					$this->product_model->delete($product->id);
					$this->session->set_flashdata('success', 'Produk \"'.$product->name.'\" dihapus.');
				}
			}
		}
		redirect('admin/produk');
	}

	/** Hapus file hanya jika berasal dari unggahan admin (uploads/products/), bukan foto bawaan. */
	protected function delete_uploaded_image($image)
	{
		$image = (string) $image;
		if ($image === '') {
			return;
		}
		$file = strpos($image, 'uploads/') === 0 ? $image : 'uploads/products/'.$image;
		if (strpos($file, 'uploads/products/') !== 0 || strpos($file, '..') !== FALSE) {
			return;
		}
		if (is_file(FCPATH.$file)) {
			@unlink(FCPATH.$file);
		}
	}
}

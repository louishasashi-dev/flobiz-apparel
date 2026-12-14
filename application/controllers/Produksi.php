<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produksi extends CI_Controller {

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

	public function simpan()
	{
		if ($this->input->method() !== 'post') {
			redirect('produksi');
		}
		$this->form_validation->set_rules('product_id', 'Produk', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('produksi');
		}

		$product_id = (int) $this->input->post('product_id');
		$product = $this->db->select('id,name,category_id,bahan_baku_id,bahan_per_unit,is_active')
			->from('products')->where('id', $product_id)->get()->row();
		if (!$product || (int) $product->is_active !== 1) {
			$this->session->set_flashdata('error', 'Produk tidak valid atau tidak aktif.');
			redirect('produksi');
		}
		if (empty($product->bahan_baku_id) || (float) $product->bahan_per_unit <= 0) {
			$this->session->set_flashdata('error', 'Produk belum punya bahan baku / kebutuhan bahan per pcs. Lengkapi dulu di form produk.');
			redirect('produksi');
		}
		$bahan = $this->db->select('id,is_active')->from('bahan_baku')
			->where('id', (int) $product->bahan_baku_id)->get()->row();
		if (!$bahan || (int) $bahan->is_active !== 1) {
			$this->session->set_flashdata('error', 'Bahan baku produk tidak aktif/valid.');
			redirect('produksi');
		}

		$sizes = $this->db->select('size')->from('product_sizes')->where('product_id', $product_id)->get()->result();
		$valid_sizes = array();
		foreach ($sizes as $s) { $valid_sizes[] = (string) $s->size; }
		if (empty($valid_sizes)) {
			$this->session->set_flashdata('error', 'Produk belum punya data ukuran. Lengkapi ukuran/stok di form produk.');
			redirect('produksi');
		}

		$posted = $this->input->post('qty');
		if (!is_array($posted)) { $posted = array(); }
		$items = array();
		$total_qty = 0;
		foreach ($valid_sizes as $sz) {
			$q = isset($posted[$sz]) ? $posted[$sz] : 0;
			if ($q === '' || $q === null) { $q = 0; }
			if (!is_numeric($q) || (int) $q < 0 || (int) $q > 100000) {
				$this->session->set_flashdata('error', 'Qty ukuran '.$sz.' tidak valid (0-100000).');
				redirect('produksi');
			}
			$q = (int) $q;
			if ($q > 0) {
				$items[] = array('size' => $sz, 'qty' => $q);
				$total_qty += $q;
			}
		}
		if ($total_qty <= 0) {
			$this->session->set_flashdata('error', 'Isi minimal 1 ukuran dengan qty lebih dari 0.');
			redirect('produksi');
		}

		$tanggal = trim((string) $this->input->post('tanggal', TRUE));
		$dt = DateTime::createFromFormat('Y-m-d', $tanggal);
		if (!$dt || $dt->format('Y-m-d') !== $tanggal) {
			$this->session->set_flashdata('error', 'Tanggal tidak valid.');
			redirect('produksi');
		}
		$catatan = trim((string) $this->input->post('catatan', TRUE));
		if ($catatan === '') { $catatan = NULL; }

		$kebutuhan = round($total_qty * (float) $product->bahan_per_unit, 2);
		$kode = $this->_generate_kode($tanggal);
		$dibuat_oleh = (int) $this->session->userdata('staff_id');
		if ($dibuat_oleh < 1) { $dibuat_oleh = NULL; }

		$this->db->trans_begin();
		$this->db->insert('produksi', array(
			'kode' => $kode,
			'product_id' => (int) $product->id,
			'bahan_baku_id' => (int) $product->bahan_baku_id,
			'total_qty' => $total_qty,
			'kebutuhan_bahan' => $kebutuhan,
			'status' => 'direncanakan',
			'catatan' => $catatan,
			'dibuat_oleh' => $dibuat_oleh,
			'tanggal' => $tanggal,
			'created_at' => date('Y-m-d H:i:s'),
		));
		$produksi_id = (int) $this->db->insert_id();
		foreach ($items as $it) {
			$this->db->insert('produksi_item', array(
				'produksi_id' => $produksi_id,
				'size' => $it['size'],
				'qty' => $it['qty'],
			));
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Gagal menyimpan produksi.');
			redirect('produksi');
		}
		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Produksi '.$kode.' dibuat (direncanakan). Stok belum berubah.');
		redirect('produksi');
	}

	protected function _has_diproses_cols()
	{
		return $this->db->field_exists('diproses_at', 'produksi') && $this->db->field_exists('tahap', 'produksi') && $this->db->field_exists('nilai_bahan', 'produksi');
	}

	protected function _nilai_bahan($bahan_baku_id, $kebutuhan)
	{
		$row = $this->db->select('AVG(harga_per_satuan) AS avg_harga', FALSE)
			->from('supplier')->where('bahan_baku_id', (int) $bahan_baku_id)
			->where('is_active', 1)->where('harga_per_satuan IS NOT NULL', NULL, FALSE)->get()->row();
		$harga = ($row && $row->avg_harga !== NULL) ? (float) $row->avg_harga : 0.0;
		return (int) round($kebutuhan * $harga);
	}

	protected function _bulan_produksi_row($row)
	{
		$dt = $row->diproses_at ? $row->diproses_at : ($row->selesai_at ? $row->selesai_at : $row->tanggal);
		return date('Y-m', strtotime((string) $dt));
	}

	public function diproses($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('produksi'); }
		if (!$this->_has_diproses_cols()) {
			$this->session->set_flashdata('error', 'Kolom produksi diproses belum ada. Jalankan migration 028_produksi_diproses.sql.');
			redirect('produksi');
		}
		$this->db->trans_begin();
		$row = $this->db->query('SELECT * FROM produksi WHERE id = ? FOR UPDATE', array((int) $id))->row();
		if (!$row || (string) $row->status !== 'direncanakan') {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', $row ? 'Hanya produksi direncanakan yang bisa diproses.' : 'Produksi tidak ditemukan.');
			redirect('produksi');
		}
		$bahan = $this->db->query('SELECT id, nama, stok, satuan FROM bahan_baku WHERE id = ? FOR UPDATE', array((int) $row->bahan_baku_id))->row();
		if (!$bahan) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Bahan baku produksi tidak ditemukan.');
			redirect('produksi');
		}
		$butuh = (float) $row->kebutuhan_bahan;
		if ((float) $bahan->stok + 0.00001 < $butuh) {
			$kurang = $butuh - (float) $bahan->stok;
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Stok bahan "'.$bahan->nama.'" tidak cukup. Tersedia '.number_format((float)$bahan->stok,2,',','.').' '.($bahan->satuan ?: '').', butuh '.number_format($butuh,2,',','.').', kurang '.number_format($kurang,2,',','.').'.');
			redirect('produksi');
		}
		$prod = $this->db->select('biaya_produksi')->from('products')->where('id', (int) $row->product_id)->get()->row();
		$biaya_per_unit = ($prod && isset($prod->biaya_produksi)) ? max(0, (int) $prod->biaya_produksi) : 0;
		$total_biaya = (int) $row->total_qty * $biaya_per_unit;
		$nilai_bahan = $this->_nilai_bahan((int) $row->bahan_baku_id, $butuh);
		$this->load->model('anggaran_model');
		$periode = $this->_bulan_produksi_row((object) array('diproses_at' => date('Y-m-d H:i:s'), 'selesai_at' => NULL, 'tanggal' => $row->tanggal));
		$cek = $this->anggaran_model->cek_produksi($periode, $total_biaya);
		if ($cek !== NULL && !$cek[0]) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', $cek[1]);
			redirect('produksi');
		}
		$this->db->query("UPDATE produksi SET status = 'diproses', diproses_at = ?, tahap = 'potong', biaya_per_unit = ?, total_biaya = ?, nilai_bahan = ? WHERE id = ? AND status = 'direncanakan'", array(date('Y-m-d H:i:s'), $biaya_per_unit, $total_biaya, $nilai_bahan, (int) $id));
		if ($this->db->affected_rows() < 1) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Produksi sudah diproses sebelumnya.');
			redirect('produksi');
		}
		$this->db->query('UPDATE bahan_baku SET stok = stok - ? WHERE id = ? AND stok >= ?', array($butuh, (int) $bahan->id, $butuh));
		if ($this->db->affected_rows() < 1 || $this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Stok bahan berubah. Coba lagi.');
			redirect('produksi');
		}
		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Produksi '.$row->kode.' diproses (tahap potong). Bahan dikurangi.');
		redirect('produksi');
	}

	public function ubah_tahap($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('produksi'); }
		if (!$this->_has_diproses_cols()) { $this->session->set_flashdata('error', 'Jalankan migration 028_produksi_diproses.sql dulu.'); redirect('produksi'); }
		$tahap = trim((string) $this->input->post('tahap', TRUE));
		if (!in_array($tahap, array('potong', 'jahit', 'finishing'), TRUE)) { $this->session->set_flashdata('error', 'Tahap tidak valid.'); redirect('produksi'); }
		$this->db->trans_begin();
		$row = $this->db->query('SELECT id, status FROM produksi WHERE id = ? FOR UPDATE', array((int) $id))->row();
		if (!$row || (string) $row->status !== 'diproses') { $this->db->trans_rollback(); $this->session->set_flashdata('error', 'Tahap hanya bisa diubah saat produksi diproses.'); redirect('produksi'); }
		$this->db->query("UPDATE produksi SET tahap = ? WHERE id = ? AND status = 'diproses'", array($tahap, (int) $id));
		if ($this->db->affected_rows() < 1 || $this->db->trans_status() === FALSE) { $this->db->trans_rollback(); $this->session->set_flashdata('error', 'Tahap gagal diperbarui.'); redirect('produksi'); }
		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Tahap produksi diperbarui.');
		redirect('produksi');
	}

	public function selesai($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('produksi'); }
		if (!$this->_has_diproses_cols()) { $this->session->set_flashdata('error', 'Jalankan migration 028_produksi_diproses.sql dulu.'); redirect('produksi'); }
		$this->db->trans_begin();
		$row = $this->db->query('SELECT * FROM produksi WHERE id = ? FOR UPDATE', array((int) $id))->row();
		if (!$row || (string) $row->status !== 'diproses') {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', $row ? 'Hanya produksi diproses yang bisa diselesaikan.' : 'Produksi tidak ditemukan.');
			redirect('produksi');
		}
		$items = $this->db->select('size, qty')->from('produksi_item')->where('produksi_id', (int) $id)->get()->result();
		if (empty($items)) { $this->db->trans_rollback(); $this->session->set_flashdata('error', 'Item produksi kosong.'); redirect('produksi'); }
		$product_id = (int) $row->product_id;
		$this->db->query('SELECT id, stock FROM products WHERE id = ? FOR UPDATE', array($product_id));
		foreach ($items as $it) {
			$sz = strtoupper(trim((string) $it->size));
			$ps = $this->db->query('SELECT stock FROM product_sizes WHERE product_id = ? AND size = ? FOR UPDATE', array($product_id, $sz))->row();
			if (!$ps) { $this->db->trans_rollback(); $this->session->set_flashdata('error', 'Ukuran '.$sz.' tidak ditemukan pada produk.'); redirect('produksi'); }
		}
		$total_biaya = (int) $row->total_biaya;
		$this->db->query("UPDATE produksi SET status = 'selesai', selesai_at = ?, tahap = NULL WHERE id = ? AND status = 'diproses'", array(date('Y-m-d H:i:s'), (int) $id));
		if ($this->db->affected_rows() < 1) { $this->db->trans_rollback(); $this->session->set_flashdata('error', 'Produksi sudah diproses sebelumnya.'); redirect('produksi'); }
		if ($total_biaya > 0) {
			$this->load->model('kas_model');
			$kas = $this->kas_model->catat_keluar((int) $this->input->post('rekening_id'), $total_biaya, $row->tanggal, 'produksi', (int) $row->id, 'Produksi '.$row->kode);
			if (!$kas[0]) { $this->db->trans_rollback(); $this->session->set_flashdata('error', 'Produksi '.$row->kode.' ditolak: '.$kas[1].' Status tetap diproses.'); redirect('produksi'); }
		}
		foreach ($items as $it) {
			$qty = (int) $it->qty; if ($qty < 1) { continue; }
			$this->db->set('stock', 'stock + '.$qty, FALSE)->where('product_id', $product_id)->where('size', strtoupper(trim((string) $it->size)))->update('product_sizes');
		}
		$sum = $this->db->select_sum('stock')->get_where('product_sizes', array('product_id' => $product_id))->row();
		$this->db->where('id', $product_id)->update('products', array('stock' => $sum ? (int) $sum->stock : 0));
		if ($this->db->trans_status() === FALSE) { $this->db->trans_rollback(); $this->session->set_flashdata('error', 'Gagal menyelesaikan produksi.'); redirect('produksi'); }
		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Produksi '.$row->kode.' selesai. Stok produk bertambah.');
		redirect('produksi');
	}

	public function batal($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('produksi'); }
		$this->db->trans_begin();
		$row = $this->db->query('SELECT * FROM produksi WHERE id = ? FOR UPDATE', array((int) $id))->row();
		if (!$row || !in_array((string) $row->status, array('direncanakan', 'diproses'), TRUE)) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', $row ? 'Hanya produksi direncanakan/diproses yang bisa dibatalkan.' : 'Produksi tidak ditemukan.');
			redirect('produksi');
		}
		$status = (string) $row->status;
		$set = $this->_has_diproses_cols() ? "status = 'batal', tahap = NULL" : "status = 'batal'";
		$this->db->query("UPDATE produksi SET ".$set." WHERE id = ? AND status = ?", array((int) $id, $status));
		if ($this->db->affected_rows() < 1) { $this->db->trans_rollback(); $this->session->set_flashdata('error', 'Produksi sudah diproses sebelumnya.'); redirect('produksi'); }
		if ($status === 'diproses') {
			$butuh = (float) $row->kebutuhan_bahan;
			$this->db->query('UPDATE bahan_baku SET stok = stok + ? WHERE id = ?', array($butuh, (int) $row->bahan_baku_id));
		}
		if ($this->db->trans_status() === FALSE) { $this->db->trans_rollback(); $this->session->set_flashdata('error', 'Gagal membatalkan produksi.'); redirect('produksi'); }
		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Produksi '.$row->kode.' dibatalkan.'.($status === 'diproses' ? ' Bahan dikembalikan.' : ''));
		redirect('produksi');
	}

	protected function _generate_kode($tanggal)
	{
		$ymd = date('ymd', strtotime($tanggal));
		do {
			$kode = 'PR-' . $ymd . '-' . strtoupper(random_string('numeric', 4));
		} while ($this->db->where('kode', $kode)->count_all_results('produksi') > 0);
		return $kode;
	}
	// part 2
	protected function _base_data()
	{
		$this->load->model('kas_model');
		$status = trim((string) $this->input->get('status', TRUE));
		$dari = trim((string) $this->input->get('dari', TRUE));
		$sampai = trim((string) $this->input->get('sampai', TRUE));
		$allowed = array('', 'direncanakan', 'diproses', 'selesai', 'batal');
		if (!in_array($status, $allowed, TRUE)) { $status = ''; }
		$dt_dari = DateTime::createFromFormat('Y-m-d', $dari);
		$dt_sampai = DateTime::createFromFormat('Y-m-d', $sampai);
		if (!$dt_dari || $dt_dari->format('Y-m-d') !== $dari) { $dari = ''; }
		if (!$dt_sampai || $dt_sampai->format('Y-m-d') !== $sampai) { $sampai = ''; }
		if ($dari === '' && $sampai === '') { $dari = date('Y-m-01'); $sampai = date('Y-m-d'); }

		$has = $this->_has_diproses_cols();
		$this->db->select('pr.*, p.name AS product_name, p.sku AS product_sku, p.biaya_produksi AS product_biaya_produksi, bb.nama AS bahan_nama, bb.satuan AS bahan_satuan, u.name AS dibuat_oleh_nama')
			->from('produksi pr')
			->join('products p', 'p.id = pr.product_id', 'left')
			->join('bahan_baku bb', 'bb.id = pr.bahan_baku_id', 'left')
			->join('users u', 'u.id = pr.dibuat_oleh', 'left');
		if ($status !== '') { $this->db->where('pr.status', $status); }
		if ($dari !== '') { $this->db->where('pr.tanggal >=', $dari); }
		if ($sampai !== '') { $this->db->where('pr.tanggal <=', $sampai); }
		$rows = $this->db->order_by('pr.tanggal', 'DESC')->order_by('pr.id', 'DESC')->get()->result();

		$count_direncanakan = 0; $total_selesai_bulan = 0; $bulan = date('Y-m');
		$wip_rows = array(); $wip_total_nilai = 0;
		foreach ($rows as $r) {
			if ((string) $r->status === 'direncanakan') { $count_direncanakan++; }
			if ((string) $r->status === 'selesai' && strpos((string)$r->tanggal, $bulan) === 0) { $total_selesai_bulan += (int) $r->total_qty; }
			if ($has && (string) $r->status === 'diproses') { $wip_rows[] = $r; $wip_total_nilai += (int) (isset($r->nilai_bahan) ? $r->nilai_bahan : 0); }
		}

		$products = $this->db->select('p.id, p.name, p.sku, p.category_id, c.name AS category_name, p.bahan_baku_id, p.bahan_per_unit, p.biaya_produksi, bb.nama AS bahan_nama, bb.satuan AS bahan_satuan, bb.stok AS bahan_stok')
			->from('products p')
			->join('categories c', 'c.id = p.category_id', 'left')
			->join('bahan_baku bb', 'bb.id = p.bahan_baku_id', 'left')
			->where('p.is_active', 1)
			->order_by('c.name', 'ASC')->order_by('p.name', 'ASC')->get()->result();

		$this->load->model('anggaran_model');
		$pagu_produksi = $this->anggaran_model->ringkasan_produksi(date('Y-m'));

		$product_ids = array(); foreach ($products as $p) { $product_ids[] = (int) $p->id; }
		$size_map = array();
		if (!empty($product_ids)) {
			$szrows = $this->db->select('product_id, size, stock')->from('product_sizes')
				->where_in('product_id', $product_ids)->get()->result();
			foreach ($szrows as $sr) {
				$size_map[(int)$sr->product_id][] = array('size' => $sr->size, 'stock' => (int)$sr->stock);
			}
		}

		return array(
			'title' => 'Produksi - '.site('name'),
			'rows' => $rows,
			'products' => $products,
			'rekening_aktif' => $this->kas_model->rekening_aktif(),
			'size_map' => $size_map,
			'filter_status' => $status,
			'filter_dari' => $dari,
			'filter_sampai' => $sampai,
			'count_direncanakan' => $count_direncanakan,
			'total_selesai_bulan' => $total_selesai_bulan,
			'pagu_produksi' => $pagu_produksi,
			'wip_rows' => $wip_rows,
			'wip_total_nilai' => $wip_total_nilai,
			'has_diproses_cols' => $has,
			'flash' => $this->session->flashdata('success'),
			'error' => $this->session->flashdata('error'),
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash(),
		);
	}

	protected function _render($data)
	{
		$this->load->view('produksi/index', $data);
	}
}

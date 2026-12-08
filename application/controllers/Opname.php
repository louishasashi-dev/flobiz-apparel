<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Opname extends CI_Controller {

	/** Mode export: TRUE = index() mengirim CSV, bukan HTML. */
	protected $csv_mode = FALSE;

	public function __construct()
	{
		parent::__construct();
		require_permission('opname.manage');
	}

	public function index()
	{
		$q = trim((string) $this->input->get('q', TRUE));
		$sizes = size_list();
		$binds = array();
		$where = '';

		if ($q !== '') {
			$where = ' AND (p.sku LIKE ? OR p.name LIKE ? OR CONCAT(p.sku, "-", ps.size) LIKE ?)';
			$like = '%'.$q.'%';
			$binds = array($like, $like, $like);
		}

		$placeholders = implode(',', array_fill(0, count($sizes), '?'));
		$sql = 'SELECT ps.product_id, ps.size, ps.stock AS system_stock,
		               p.sku, p.name, p.price, p.cost AS product_cost, p.stock AS product_stock,
		               c.name AS category_name,
		               a.physical_stock AS audit_stock,
		               a.status AS audit_status,
		               a.note AS audit_note,
		               a.created_at AS audit_at
		        FROM product_sizes ps
		        JOIN products p ON p.id = ps.product_id
		        LEFT JOIN categories c ON c.id = p.category_id
		        LEFT JOIN stock_audits a ON a.id = (
		          SELECT MAX(a2.id) FROM stock_audits a2
		          WHERE a2.product_id = ps.product_id AND a2.size = ps.size
		        )
		        WHERE 1 = 1 '.$where.'
		        ORDER BY p.id ASC, FIELD(ps.size, '.$placeholders.') ASC';

		$variants = $this->db->query($sql, array_merge($binds, $sizes))->result();

		$diff_count = 0;
		$draft_count = 0;
		$audited_count = 0;
		$net_diff = 0;
		$impact = 0;
		foreach ($variants as $row) {
			if ($row->audit_stock !== NULL) {
				$audited_count++;
				$row_diff = (int) $row->audit_stock - (int) $row->system_stock;
				$net_diff += $row_diff;
				$impact += $row_diff * (int) $row->price;
				if ($row_diff !== 0) {
					$diff_count++;
				}
			}
			if ($row->audit_status === 'draft') {
				$draft_count++;
			}
		}
		$total_variants = count($variants);
		$audit_percent = $total_variants > 0 ? (int) round($audited_count / $total_variants * 100) : 0;

		// Stats nilai stok (read-only). Gudang: HPP/stok/nilai/potensi jual; tanpa margin/laba.
		$this->load->model('product_model');
		$can_margin = has_permission('produk.hpp');
		$can_hpp = $can_margin || has_permission('produk.manage');
		$inventory = $this->product_model->inventory_value_stats(20);
		if (!$can_margin) {
			foreach ($inventory['items'] as &$it) { $it['margin_rp'] = null; $it['margin_pct'] = null; }
			unset($it);
			$inventory['potensi_laba'] = null;
			$inventory['avg_margin_pct'] = null;
		}
		if (!$can_hpp) {
			foreach ($inventory['items'] as &$it) { $it['hpp'] = null; $it['nilai_stok'] = null; }
			unset($it);
			$inventory['total_nilai_stok'] = null;
		}

		$data = array(
			'title'        => 'Audit Stok Opname - '.site('name'),
			'variants'     => $variants,
			'q'            => $q,
			'diff_count'   => $diff_count,
			'draft_count'  => $draft_count,
			'total_variants'=> $total_variants,
			'audited_count'=> $audited_count,
			'audit_percent'=> $audit_percent,
			'net_diff'     => $net_diff,
			'impact'       => $impact,
			'csrf_name'    => $this->security->get_csrf_token_name(),
			'csrf_hash'    => $this->security->get_csrf_hash(),
			'audit_flash'  => $this->session->flashdata('audit_flash'),
			'can_hpp'      => $can_hpp,
			'can_margin'   => $can_margin,
			'inventory'    => $inventory,
		);

		if ($this->csv_mode) {
			$this->_send_csv($data);
			return;
		}

		$this->load->view('opname/index', $data);
	}

	/** Export CSV read-only; memakai perhitungan dan filter index() yang sama. */
	public function export_csv()
	{
		$this->csv_mode = TRUE;
		$this->index();
	}

	protected function _csv_text($value)
	{
		$value = trim((string) $value);
		if ($value !== '' && strpos('=+-@', $value[0]) !== FALSE) {
			$value = "'".$value;
		}
		return $value;
	}

	protected function _csv_num($value)
	{
		if ($value === NULL || $value === '') {
			return '';
		}
		return 0 + $value;
	}

	protected function _send_csv($data)
	{
		$rows = array();
		$rows[] = array('Laporan Gudang - Opname Stok', site('name'));
		$rows[] = array('Tanggal', date('Y-m-d H:i'));
		$rows[] = array('Filter', $data['q'] !== '' ? $data['q'] : 'Semua varian');
		$rows[] = array();
		$rows[] = array('RINGKASAN');
		$rows[] = array('Total SKU', (int) $data['total_variants']);
		$rows[] = array('Sudah Dihitung', (int) $data['audited_count']);
		$rows[] = array('Persentase Dihitung', (int) $data['audit_percent']);
		$rows[] = array('Akurasi Stok (Pcs)', (int) $data['net_diff']);
		$rows[] = array('Varian Berselisih', (int) $data['diff_count']);
		$rows[] = array('Dampak Nilai', (int) $data['impact']);
		$rows[] = array('Draft', (int) $data['draft_count']);
		if (!empty($data['inventory'])) {
			if (!empty($data['can_hpp'])) {
				$rows[] = array('Total Nilai Stok (HPP)', $this->_csv_num($data['inventory']['total_nilai_stok']));
			}
			$rows[] = array('Potensi Nilai Jual', $this->_csv_num($data['inventory']['total_potensi_jual']));
			if (!empty($data['can_margin'])) {
				$rows[] = array('Potensi Laba', $this->_csv_num($data['inventory']['potensi_laba']));
				$rows[] = array('Rata-rata Margin (%)', $this->_csv_num($data['inventory']['avg_margin_pct']));
			}
		}
		$rows[] = array();
		$rows[] = array('VARIAN PRODUK');
		$head = array('SKU', 'Produk', 'Ukuran', 'Stok Sistem', 'Stok Fisik', 'Selisih');
		if (!empty($data['can_hpp'])) {
			$head[] = 'Nilai Stok (HPP)';
		}
		$head[] = 'Status';
		$rows[] = $head;
		foreach ($data['variants'] as $row) {
			$system = (int) $row->system_stock;
			$last = $row->audit_stock !== NULL ? (int) $row->audit_stock : $system;
			$out = array(
				$this->_csv_text($row->sku.'-'.$row->size),
				$this->_csv_text($row->name),
				$this->_csv_text($row->size),
				$system,
				$last,
				$last - $system,
			);
			if (!empty($data['can_hpp'])) {
				$out[] = $this->_csv_num($last * (float) $row->product_cost);
			}
			$status = $row->audit_status === 'draft' ? 'Draft' : ($row->audit_status === 'adjusted' ? 'Final' : 'Belum dicek');
			$out[] = $status;
			$rows[] = $out;
		}
		$this->_csv_out('laporan-gudang_'.date('Y-m-d').'.csv', $rows);
	}

	protected function _csv_out($filename, $rows)
	{
		$this->output->set_content_type('text/csv', 'UTF-8');
		$this->output->set_header('Content-Disposition: attachment; filename="'.$filename.'"');
		$handle = fopen('php://output', 'w');
		fwrite($handle, "\xEF\xBB\xBF");
		foreach ($rows as $row) {
			fputcsv($handle, $row, ';', '"', '');
		}
		fclose($handle);
	}

	public function simpan_rekonsiliasi()
	{
		if (strtolower((string) $this->input->method(TRUE)) !== 'post') {
			$this->json(array('ok' => FALSE, 'message' => 'Metode tidak diizinkan.'), 405);
			return;
		}

		$items = json_decode((string) $this->input->post('items'), TRUE);
		if (!is_array($items)) {
			$this->json(array('ok' => FALSE, 'message' => 'Format item tidak valid.'), 422);
			return;
		}
		if (isset($items['product_id'])) {
			$items = array($items);
		}
		if (empty($items)) {
			$this->json(array('ok' => FALSE, 'message' => 'Tidak ada item yang disimpan.'), 422);
			return;
		}

		$mode = strtolower((string) $this->input->post('mode')) === 'adjust' ? 'adjusted' : 'draft';
		$note = trim((string) $this->input->post('note', TRUE));
		$audited_by = trim((string) $this->session->userdata('staff_name'));
		if ($audited_by === '') {
			$audited_by = 'Staf';
		}

		$sizes = size_list();
		$valid = array();

		foreach ($items as $item) {
			if (!is_array($item)) {
				$this->json(array('ok' => FALSE, 'message' => 'Item tidak valid.'), 422);
				return;
			}

			$product_id = (int) (isset($item['product_id']) ? $item['product_id'] : 0);
			$size = strtoupper(trim((string) (isset($item['size']) ? $item['size'] : '')));
			$physical_raw = isset($item['physical_stock']) ? $item['physical_stock'] : (isset($item['physical']) ? $item['physical'] : NULL);
			$item_mode = strtolower((string) (isset($item['mode']) ? $item['mode'] : '')) === 'adjust' ? 'adjusted' : $mode;

			if ($product_id <= 0 || !in_array($size, $sizes, TRUE)) {
				$this->json(array('ok' => FALSE, 'message' => 'Varian produk tidak valid.'), 422);
				return;
			}
			if (!is_numeric($physical_raw) || (int) $physical_raw < 0) {
				$this->json(array('ok' => FALSE, 'message' => 'Stok fisik harus berupa angka.'), 422);
				return;
			}

			$valid[] = array(
				'product_id'    => $product_id,
				'size'          => $size,
				'physical_stock'=> (int) $physical_raw,
				'status'        => $item_mode,
			);
		}

		$this->db->trans_start();
		$touched = array();
		$processed = 0;
		$adjusted = 0;

		foreach ($valid as $item) {
			$row = $this->db->query(
				'SELECT stock FROM product_sizes WHERE product_id = ? AND size = ? FOR UPDATE',
				array($item['product_id'], $item['size'])
			)->row();

			if (!$row) {
				$this->db->trans_rollback();
				$this->json(array('ok' => FALSE, 'message' => 'Varian tidak ditemukan di database.'), 422);
				return;
			}

			$system_stock = (int) $row->stock;
			$this->db->insert('stock_audits', array(
				'product_id'    => $item['product_id'],
				'size'          => $item['size'],
				'system_stock'  => $system_stock,
				'physical_stock'=> $item['physical_stock'],
				'status'        => $item['status'],
				'note'          => $note !== '' ? $note : NULL,
				'audited_by'    => $audited_by,
				'updated_at'    => date('Y-m-d H:i:s'),
			));

			if ($item['status'] === 'adjusted') {
				$this->db->where('product_id', $item['product_id'])
					->where('size', $item['size'])
					->update('product_sizes', array('stock' => $item['physical_stock']));
				$touched[$item['product_id']] = $item['product_id'];
				$adjusted++;
			}

			$processed++;
		}

		foreach ($touched as $product_id) {
			$sum = $this->db->select_sum('stock')
				->get_where('product_sizes', array('product_id' => $product_id))
				->row()->stock;
			$this->db->where('id', $product_id)->update('products', array('stock' => (int) $sum));
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$this->json(array('ok' => FALSE, 'message' => 'Gagal menyimpan rekonsiliasi.'), 500);
			return;
		}

		$this->json(array(
			'ok' => TRUE,
			'message' => $processed.' varian disimpan ('.$adjusted.' disesuaikan).',
			'processed' => $processed,
			'adjusted' => $adjusted,
		));
	}

	protected function json($payload, $status = 200)
	{
		$this->output->set_status_header((int) $status);
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT));
	}
}

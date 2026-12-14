<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

	/** Mode export: TRUE = index() mengirim CSV, bukan HTML. */
	protected $csv_mode = FALSE;

	public function __construct()
	{
		parent::__construct();
		require_permission('laporan.view');
	}

	public function index()
	{
		$dari   = (string) $this->input->get('dari');
		$sampai = (string) $this->input->get('sampai');

		if (!$this->valid_date($dari)) {
			$dari = date('Y-m-d', strtotime('-29 days'));
		}
		if (!$this->valid_date($sampai)) {
			$sampai = date('Y-m-d');
		}
		if ($dari > $sampai) {
			$tmp = $dari;
			$dari = $sampai;
			$sampai = $tmp;
		}

		$start = $dari.' 00:00:00';
		$end   = $sampai.' 23:59:59';
		$date_expr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(o.selesai_at, o.created_at)' : 'o.created_at';
		$dateExpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';

		$summary = $this->db->query(
			"SELECT COUNT(*) AS orders,
			        COALESCE(SUM(items_total), 0) AS items_total,
			        COALESCE(SUM(base_fee), 0) AS base_fee,
			        COALESCE(SUM(delivery_fee), 0) AS delivery_fee,
			        COALESCE(SUM(discount), 0) AS discount,
			        COALESCE(SUM(total), 0) AS total
			 FROM orders
			 WHERE $dateExpr BETWEEN ? AND ? AND status = ?",
			array($start, $end, 'selesai')
		)->row();

		$proses = $this->db->query(
			"SELECT COUNT(*) AS orders, COALESCE(SUM(total),0) AS total, MIN(created_at) AS oldest
			 FROM orders WHERE status NOT IN ('selesai','batal')"
		)->row();

		$hpp_row = $this->db->query(
			"SELECT COALESCE(SUM(oi.qty * oi.cost), 0) AS hpp
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 WHERE $date_expr BETWEEN ? AND ? AND o.status = ?",
			array($start, $end, 'selesai')
		)->row();

		$refund_row = $this->db->query(
			"SELECT COALESCE(SUM(r.amount), 0) AS refund,
			        COALESCE(SUM(r.qty * oi.cost), 0) AS hpp_kembali
			 FROM returns r
			 LEFT JOIN order_items oi ON oi.id = r.order_item_id
			 JOIN orders o ON o.id = r.order_id
			 WHERE r.created_at BETWEEN ? AND ? AND r.type = ? AND r.status = ? AND o.status = ?",
			array($start, $end, 'refund_dana', 'selesai', 'selesai')
		)->row();

		$omzet_kotor       = (int) $summary->items_total + (int) $summary->base_fee + (int) $summary->delivery_fee;
		$total_diskon      = (int) $summary->discount;
		$total_refund      = (int) $refund_row->refund;
		$total_hpp_kembali = (int) $refund_row->hpp_kembali;
		$total_hpp         = (int) $hpp_row->hpp - $total_hpp_kembali;
		$pendapatan        = $omzet_kotor - $total_diskon - $total_refund;
		$laba_kotor        = $pendapatan - $total_hpp;
		$margin            = $pendapatan > 0 ? round($laba_kotor / $pendapatan * 100, 1) : 0;

		$trend_start = date('Y-m-d', strtotime($sampai.' -29 days'));
		$trend_rows = $this->db->query(
			"SELECT DATE($date_expr) AS tanggal,
			        COUNT(*) AS orders,
			        COALESCE(SUM(o.total), 0) AS omzet,
			        COALESCE(SUM(line.hpp), 0) AS hpp
			 FROM orders o
			 LEFT JOIN (
			   SELECT order_id, SUM(qty * cost) AS hpp
			   FROM order_items
			   GROUP BY order_id
			 ) line ON line.order_id = o.id
			 WHERE $date_expr BETWEEN ? AND ? AND o.status = ?
			 GROUP BY DATE($date_expr)
			 ORDER BY tanggal ASC",
			array($trend_start.' 00:00:00', $sampai.' 23:59:59', 'selesai')
		)->result();

		$trend_refund_rows = $this->db->query(
			"SELECT DATE(r.created_at) AS tanggal,
			        COALESCE(SUM(r.amount), 0) AS refund,
			        COALESCE(SUM(r.qty * oi.cost), 0) AS hpp_kembali
			 FROM returns r
			 LEFT JOIN order_items oi ON oi.id = r.order_item_id
			 JOIN orders o ON o.id = r.order_id
			 WHERE r.created_at BETWEEN ? AND ? AND r.type = ? AND r.status = ? AND o.status = ?
			 GROUP BY DATE(r.created_at)",
			array($trend_start.' 00:00:00', $sampai.' 23:59:59', 'refund_dana', 'selesai', 'selesai')
		)->result();

		$by_date = array();
		foreach ($trend_rows as $row) {
			$by_date[$row->tanggal] = $row;
		}

		$refund_by_date = array();
		foreach ($trend_refund_rows as $row) {
			$refund_by_date[$row->tanggal] = $row;
		}

		$trend_labels = array();
		$trend_omzet = array();
		$trend_hpp = array();
		$trend_orders = array();
		$cursor = strtotime($trend_start);
		$last = strtotime($sampai);
		while ($cursor <= $last) {
			$key = date('Y-m-d', $cursor);
			$sold = isset($by_date[$key]) ? (int) $by_date[$key]->omzet : 0;
			$sold_hpp = isset($by_date[$key]) ? (int) $by_date[$key]->hpp : 0;
			$refund = isset($refund_by_date[$key]) ? (int) $refund_by_date[$key]->refund : 0;
			$refund_hpp = isset($refund_by_date[$key]) ? (int) $refund_by_date[$key]->hpp_kembali : 0;
			$trend_labels[] = date('d M', $cursor);
			$trend_omzet[] = $sold - $refund;
			$trend_hpp[] = $sold_hpp - $refund_hpp;
			$trend_orders[] = isset($by_date[$key]) ? (int) $by_date[$key]->orders : 0;
			$cursor = strtotime('+1 day', $cursor);
		}

		$top_products = $this->db->query(
			"SELECT oi.product_id AS product_id,
			        COALESCE(p.sku, CONCAT('ID-', oi.product_id)) AS sku,
			        COALESCE(p.name, oi.product_name) AS name,
			        SUM(oi.qty) AS qty,
			        SUM(oi.subtotal) AS revenue,
			        SUM(COALESCE(ROUND(o.discount * oi.subtotal / NULLIF(os.order_subtotal, 0)), 0)) AS discount,
			        SUM(oi.qty * oi.cost) AS hpp
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 LEFT JOIN (
			   SELECT order_id, SUM(subtotal) AS order_subtotal
			   FROM order_items
			   GROUP BY order_id
			 ) os ON os.order_id = o.id
			 LEFT JOIN products p ON p.id = oi.product_id
			 WHERE $date_expr BETWEEN ? AND ? AND o.status = ?
			 GROUP BY oi.product_id, oi.product_name
			 ORDER BY qty DESC, revenue DESC
			 LIMIT 10",
			array($start, $end, 'selesai')
		)->result();

		$product_refund_rows = $this->db->query(
			"SELECT r.product_id AS product_id,
			        COALESCE(p.sku, CONCAT('ID-', r.product_id)) AS sku,
			        COALESCE(p.name, CONCAT('Produk #', r.product_id)) AS name,
			        COALESCE(SUM(r.amount), 0) AS refund,
			        COALESCE(SUM(r.qty * oi.cost), 0) AS hpp_kembali
			 FROM returns r
			 LEFT JOIN order_items oi ON oi.id = r.order_item_id
			 LEFT JOIN products p ON p.id = r.product_id
			 JOIN orders o ON o.id = r.order_id
			 WHERE r.created_at BETWEEN ? AND ? AND r.type = ? AND r.status = ? AND o.status = ?
			 GROUP BY r.product_id, p.sku, p.name",
			array($start, $end, 'refund_dana', 'selesai', 'selesai')
		)->result();

		$refund_by_product = array();
		foreach ($product_refund_rows as $row) {
			$refund_by_product[(int) $row->product_id] = $row;
		}

		$seen_product = array();
		foreach ($top_products as $product) {
			$product_id = (int) $product->product_id;
			$product->refund = isset($refund_by_product[$product_id]) ? (int) $refund_by_product[$product_id]->refund : 0;
			$product->hpp_kembali = isset($refund_by_product[$product_id]) ? (int) $refund_by_product[$product_id]->hpp_kembali : 0;
			$seen_product[$product_id] = TRUE;
		}

		foreach ($product_refund_rows as $row) {
			if (!isset($seen_product[(int) $row->product_id])) {
				$top_products[] = (object) array(
					'product_id' => (int) $row->product_id,
					'sku' => $row->sku,
					'name' => $row->name,
					'qty' => 0,
					'revenue' => 0,
					'discount' => 0,
					'hpp' => 0,
					'refund' => (int) $row->refund,
					'hpp_kembali' => (int) $row->hpp_kembali,
				);
			}
		}

		usort($top_products, function ($a, $b) {
			if ((int) $a->qty === (int) $b->qty) {
				return (int) $b->revenue <=> (int) $a->revenue;
			}
			return (int) $b->qty <=> (int) $a->qty;
		});
		$top_products = array_slice($top_products, 0, 10);

		$category_rows = $this->db->query(
			"SELECT COALESCE(c.name, 'Lainnya') AS name,
			        SUM(oi.subtotal) AS revenue
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 LEFT JOIN products p ON p.id = oi.product_id
			 LEFT JOIN categories c ON c.id = p.category_id
			 WHERE $date_expr BETWEEN ? AND ? AND o.status = ?
			 GROUP BY COALESCE(c.name, 'Lainnya')
			 ORDER BY revenue DESC
			 LIMIT 8",
			array($start, $end, 'selesai')
		)->result();

		$category_refund_rows = $this->db->query(
			"SELECT COALESCE(c.name, 'Lainnya') AS name,
			        COALESCE(SUM(r.amount), 0) AS refund
			 FROM returns r
			 LEFT JOIN products p ON p.id = r.product_id
			 LEFT JOIN categories c ON c.id = p.category_id
			 JOIN orders o ON o.id = r.order_id
			 WHERE r.created_at BETWEEN ? AND ? AND r.type = ? AND r.status = ? AND o.status = ?
			 GROUP BY COALESCE(c.name, 'Lainnya')",
			array($start, $end, 'refund_dana', 'selesai', 'selesai')
		)->result();

		$refund_by_category = array();
		foreach ($category_refund_rows as $row) {
			$refund_by_category[$row->name] = (int) $row->refund;
		}

		$category_labels = array();
		$category_values = array();
		$seen_category = array();
		foreach ($category_rows as $category) {
			$category_labels[] = $category->name;
			$category_values[] = (int) $category->revenue - (isset($refund_by_category[$category->name]) ? $refund_by_category[$category->name] : 0);
			$seen_category[$category->name] = TRUE;
		}
		foreach ($refund_by_category as $name => $refund) {
			if (!isset($seen_category[$name])) {
				$category_labels[] = $name;
				$category_values[] = -$refund;
			}
		}

		// Gudang boleh lihat HPP/nilai stok/potensi jual (produk.manage) tapi bukan margin/laba; admin/manager boleh semua (produk.hpp).
		$can_margin = has_permission('produk.hpp');
		$can_hpp = $can_margin || has_permission('produk.manage');
		$can_inventory = $can_hpp || has_permission('opname.manage');

		// Biaya operasional dari tabel biaya (gaji/tetap/variabel/sales/marketing).
		// Pos bahan_baku & produksi dikecualikan; belanja dan produksi tampil sebagai arus kas.
		$biaya_ops = NULL;
		$total_biaya_operasional = NULL;
		$laba_bersih = NULL;
		$margin_bersih = NULL;
		$biaya_belanja_bahan = NULL;
		$biaya_produksi = NULL;
		$pengeluaran_stok = NULL;
		$show_biaya_operasional = FALSE;
		if ($can_margin) {
			$show_biaya_operasional = $this->db->table_exists('biaya') && $this->db->table_exists('kategori_biaya');
			$biaya_ops = array('gaji' => 0, 'tetap' => 0, 'variabel' => 0, 'insentif' => 0, 'sales' => 0, 'marketing' => 0);
			if ($show_biaya_operasional) {
				$row_ops = $this->db->query(
					'SELECT
					   COALESCE(SUM(CASE WHEN k.nama LIKE ? THEN b.jumlah ELSE 0 END),0) AS gaji,
					   COALESCE(SUM(CASE WHEN k.nama NOT LIKE ? AND k.pos = ? AND k.jenis = ? THEN b.jumlah ELSE 0 END),0) AS tetap,
					   COALESCE(SUM(CASE WHEN k.nama NOT LIKE ? AND k.nama <> ? AND k.pos = ? AND k.jenis = ? THEN b.jumlah ELSE 0 END),0) AS variabel,
					   COALESCE(SUM(CASE WHEN k.nama = ? THEN b.jumlah ELSE 0 END),0) AS insentif,
					   COALESCE(SUM(CASE WHEN k.pos = ? THEN b.jumlah ELSE 0 END),0) AS sales,
					   COALESCE(SUM(CASE WHEN k.pos = ? THEN b.jumlah ELSE 0 END),0) AS marketing
					 FROM biaya b
					 JOIN kategori_biaya k ON k.id = b.kategori_id
					 WHERE b.tanggal >= ? AND b.tanggal <= ? AND k.pos NOT IN (?, ?)',
					array('Gaji%', 'Gaji%', 'umum', 'tetap', 'Gaji%', 'Insentif Staf', 'umum', 'variabel', 'Insentif Staf', 'sales', 'marketing', $dari, $sampai, 'bahan_baku', 'produksi')
				)->row();
				foreach ($biaya_ops as $key => $n) {
					$biaya_ops[$key] = $row_ops ? (int) $row_ops->$key : 0;
				}
			}
			$total_biaya_operasional = array_sum($biaya_ops);
			$laba_bersih = (int) $laba_kotor - $total_biaya_operasional;
			$margin_bersih = $pendapatan > 0 ? round($laba_bersih / $pendapatan * 100, 1) : 0;

			// Pengeluaran stok = arus kas belanja diterima + produksi selesai (tidak mengurangi laba).
			$biaya_belanja_bahan = 0;
			$biaya_produksi = 0;
			if ($this->db->table_exists('belanja_bahan')) {
				$row_belanja = $this->db->select('COALESCE(SUM(total),0) AS total', FALSE)
					->from('belanja_bahan')
					->where('status', 'diterima')
					->where('tanggal >=', $dari)
					->where('tanggal <=', $sampai)
					->get()->row();
				$biaya_belanja_bahan = $row_belanja ? (int) $row_belanja->total : 0;
			}
			if ($this->db->table_exists('produksi') && $this->db->field_exists('total_biaya', 'produksi')) {
				$row_prod = $this->db->select('COALESCE(SUM(total_biaya),0) AS total', FALSE)
					->from('produksi')
					->where('status', 'selesai')
					->where('DATE(COALESCE(selesai_at, tanggal)) >=', $dari)
					->where('DATE(COALESCE(selesai_at, tanggal)) <=', $sampai)
					->get()->row();
				$biaya_produksi = $row_prod ? (int) $row_prod->total : 0;
			}
			$pengeluaran_stok = $biaya_belanja_bahan + $biaya_produksi;
		}
		$this->load->model('product_model');
		$inventory = $can_inventory ? $this->product_model->inventory_value_stats(20) : NULL;
		// Penjaga server-side: gudang dapat HPP/stok/nilai stok/potensi jual tapi bukan margin/laba; kasir tanpa data inventori sensitif.
		if ($inventory && !$can_margin) {
			foreach ($inventory['items'] as &$it) {
				$it['margin_rp'] = null;
				$it['margin_pct'] = null;
			}
			unset($it);
			$inventory['potensi_laba'] = null;
			$inventory['avg_margin_pct'] = null;
		}
		if ($inventory && !$can_hpp) {
			foreach ($inventory['items'] as &$it) {
				$it['hpp'] = null;
				$it['nilai_stok'] = null;
			}
			unset($it);
			$inventory['total_nilai_stok'] = null;
		}

		// Server-side: jangan kirim HPP/margin/laba ke peran tanpa izin.
		if (!$can_hpp) {
			$total_hpp = null;
			$total_hpp_kembali = null;
			$laba_kotor = null;
			$margin = null;
			$trend_hpp = array();
			foreach ($top_products as &$tp) { $tp->hpp = null; $tp->hpp_kembali = null; }
			unset($tp);
		} elseif (!$can_margin) {
			// (saat ini tidak dipakai: can_hpp mencakup gudang via produk.manage, tapi gudang tidak punya laporan.view)
			$laba_kotor = null;
			$margin = null;
		}

		// Ringkasan pagu Anggaran v2 bulan "Sampai" (baca saja; pengaturan di Keuangan > Anggaran).
		$pagu_periode = $this->_periode_anggaran($sampai);
		$pagu_tersimpan = FALSE;
		$pagu_acuan = NULL;
		$pagu_total = NULL;
		if ($this->db->table_exists('anggaran_utama') && $this->db->table_exists('anggaran_pos')) {
			$pagu_utama = $this->db->where('periode', $pagu_periode)->get('anggaran_utama')->row();
			$pagu_tersimpan = (bool) $pagu_utama;
			$pagu_acuan = $pagu_utama ? (int) $pagu_utama->acuan : NULL;
			$row_pagu = $this->db->select('COALESCE(SUM(jumlah),0) AS total', FALSE)
				->where('periode', $pagu_periode)->get('anggaran_pos')->row();
			$pagu_total = $row_pagu ? (int) $row_pagu->total : 0;
		}

		$data = array(
			'title'       => 'Laporan & Analitik - '.site('name'),
			'dari'        => $dari,
			'proses_orders' => $proses ? (int) $proses->orders : 0,
			'proses_total' => $proses ? (int) $proses->total : 0,
			'proses_oldest' => $proses ? $proses->oldest : NULL,
			'pagu_periode' => $pagu_periode,
			'pagu_tersimpan' => $pagu_tersimpan,
			'pagu_acuan' => $pagu_acuan,
			'pagu_total' => $pagu_total,
			'sampai'      => $sampai,
			'orders'      => (int) $summary->orders,
			'omzet_kotor' => $omzet_kotor,
			'total_hpp'   => $total_hpp,
			'total_diskon'=> $total_diskon,
			'total_refund'=> $total_refund,
			'total_hpp_kembali' => $total_hpp_kembali,
			'pendapatan'  => $pendapatan,
			'laba_kotor'  => $laba_kotor,
			'margin'      => $margin,
			'trend_labels'=> $trend_labels,
			'trend_omzet' => $trend_omzet,
			'trend_hpp'   => $trend_hpp,
			'trend_orders'=> $trend_orders,
			'top_products'=> $top_products,
			'category_labels' => $category_labels,
			'category_values' => $category_values,
			'can_hpp'     => $can_hpp,
			'can_margin'  => $can_margin,
			'show_biaya_operasional' => $show_biaya_operasional,
			'biaya_ops' => $biaya_ops,
			'biaya_belanja_bahan' => $biaya_belanja_bahan,
			'biaya_produksi' => $biaya_produksi,
			'total_biaya_operasional' => $total_biaya_operasional,
			'laba_bersih' => $laba_bersih,
			'margin_bersih' => $margin_bersih,
			'pengeluaran_stok' => $pengeluaran_stok,
			'can_inventory' => $can_inventory,
			'inventory'   => $inventory,
		);

		if ($this->csv_mode) {
			$this->_send_csv($data);
			return;
		}

		$this->load->view('laporan/index', $data);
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
		$rows[] = array('Laporan Keuangan', site('name'));
		$rows[] = array('Periode', $data['dari'].' s/d '.$data['sampai']);
		$rows[] = array('Dicetak', date('Y-m-d H:i'));
		$rows[] = array();
		$rows[] = array('RINGKASAN');
		$rows[] = array('Metrik', 'Nilai');
		$rows[] = array('Omzet Kotor', (int) $data['omzet_kotor']);
		$rows[] = array('Diskon', (int) $data['total_diskon']);
		$rows[] = array('Refund', (int) $data['total_refund']);
		$rows[] = array('Pendapatan Bersih', (int) $data['pendapatan']);
		if ($data['can_hpp']) {
			$rows[] = array('COGS / HPP', (int) $data['total_hpp']);
			$rows[] = array('HPP Kembali', (int) $data['total_hpp_kembali']);
			$rows[] = array('Laba Kotor', (int) $data['laba_kotor']);
		}
		if ($data['can_margin']) {
			$rows[] = array('Margin (%)', $this->_csv_num($data['margin']));
			if (!empty($data['show_biaya_operasional'])) {
				$rows[] = array();
				$rows[] = array('BIAYA OPERASIONAL (TABEL BIAYA)');
				$rincian = array('gaji' => 'Gaji', 'tetap' => 'Biaya Tetap', 'variabel' => 'Biaya Variabel', 'insentif' => 'Biaya Insentif', 'sales' => 'Sales', 'marketing' => 'Marketing');
				foreach ($rincian as $key => $label) {
					$rows[] = array($label, (int) $data['biaya_ops'][$key]);
				}
				$rows[] = array('Total Biaya Operasional', (int) $data['total_biaya_operasional']);
				$rows[] = array('Laba Bersih', (int) $data['laba_bersih']);
				$rows[] = array('Margin Bersih (%)', $this->_csv_num($data['margin_bersih']));
				$rows[] = array();
				$rows[] = array('PENGELUARAN STOK (ARUS KAS)');
				$rows[] = array('Belanja Bahan Baku', (int) $data['biaya_belanja_bahan']);
				$rows[] = array('Biaya Produksi', (int) $data['biaya_produksi']);
				$rows[] = array('Total Pengeluaran Stok', (int) $data['pengeluaran_stok']);
			}
		}
		$rows[] = array();
		$rows[] = array('RANKING 10 FAST-MOVING');
		$head = array('#', 'SKU', 'Produk', 'Qty', 'Penjualan', 'Diskon', 'Refund');
		if ($data['can_hpp']) {
			$head[] = 'Laba';
		}
		$rows[] = $head;
		foreach ($data['top_products'] as $index => $product) {
			$row = array(
				(int) $index + 1,
				$this->_csv_text($product->sku),
				$this->_csv_text($product->name),
				(int) $product->qty,
				(int) $product->revenue,
				(int) $product->discount,
				(int) $product->refund,
			);
			if ($data['can_hpp']) {
				$row[] = (int) $product->revenue - (int) $product->discount - (int) $product->refund - ((int) $product->hpp - (int) $product->hpp_kembali);
			}
			$rows[] = $row;
		}
		if (!empty($data['can_inventory']) && !empty($data['inventory'])) {
			$rows[] = array();
			$rows[] = array('NILAI STOK & MARGIN PRODUK');
			$head = array('SKU', 'Produk');
			if ($data['can_hpp']) {
				$head[] = 'HPP';
			}
			$head[] = 'Harga Jual Min';
			$head[] = 'Harga Jual Max';
			if ($data['can_margin']) {
				$head[] = 'Margin';
				$head[] = 'Margin %';
			}
			$head[] = 'Stok';
			if ($data['can_hpp']) {
				$head[] = 'Nilai Stok';
			}
			$head[] = 'Potensi Jual';
			$rows[] = $head;
			foreach ($data['inventory']['items'] as $it) {
				$row = array($this->_csv_text($it['sku']), $this->_csv_text($it['name']));
				if ($data['can_hpp']) {
					$row[] = $it['hpp'] !== NULL ? $this->_csv_num($it['hpp']) : '';
				}
				$row[] = $this->_csv_num($it['harga_min']);
				$row[] = $this->_csv_num($it['harga_max']);
				if ($data['can_margin']) {
					$row[] = $it['margin_rp'] !== NULL ? $this->_csv_num($it['margin_rp']) : '';
					$row[] = $it['margin_pct'] !== NULL ? $this->_csv_num($it['margin_pct']) : '';
				}
				$row[] = (int) $it['stok'];
				if ($data['can_hpp']) {
					$row[] = $it['nilai_stok'] !== NULL ? $this->_csv_num($it['nilai_stok']) : '';
				}
				$row[] = $this->_csv_num($it['potensi_jual']);
				$rows[] = $row;
			}
		}
		$this->_csv_out('laporan-keuangan_'.$data['dari'].'_'.$data['sampai'].'.csv', $rows);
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


	public function simpan_anggaran()
	{
		require_permission('laporan.view');
		if ($this->input->method() !== 'post') {
			redirect('laporan');
		}
		$periode = trim((string) $this->input->post('periode', TRUE));
		$jumlah_raw = trim((string) $this->input->post('jumlah', TRUE));
		$catatan = trim((string) $this->input->post('catatan', TRUE));
		if ($catatan === '') { $catatan = NULL; }
		$dt = DateTime::createFromFormat('Y-m', $periode);
		if (!$dt || $dt->format('Y-m') !== $periode) {
			$this->session->set_flashdata('anggaran_error', 'Periode anggaran tidak valid (format YYYY-MM).');
			redirect('laporan');
		}
		if ($jumlah_raw === '' || !preg_match('/^\d+$/', $jumlah_raw) || strlen($jumlah_raw) > 12) {
			$this->session->set_flashdata('anggaran_error', 'Jumlah anggaran harus angka bulat >= 0 (maks 12 digit).');
			redirect('laporan');
		}
		$jumlah = (int) $jumlah_raw;
		$diatur_oleh = (int) $this->session->userdata('staff_id');
		if ($diatur_oleh < 1) { $diatur_oleh = NULL; }
		if (!$this->db->table_exists('anggaran_bahan')) {
			$this->session->set_flashdata('anggaran_error', 'Tabel anggaran belum tersedia. Jalankan migration 015.');
			redirect('laporan');
		}
		$exists = $this->db->select('id')->from('anggaran_bahan')->where('periode', $periode)->limit(1)->get()->row();
		$row = array(
			'periode' => $periode,
			'jumlah' => $jumlah,
			'catatan' => $catatan,
			'diatur_oleh' => $diatur_oleh,
			'updated_at' => date('Y-m-d H:i:s'),
		);
		if ($exists) {
			$this->db->where('id', (int) $exists->id)->update('anggaran_bahan', $row);
		} else {
			$this->db->insert('anggaran_bahan', $row);
		}
		$this->session->set_flashdata('anggaran_flash', 'Anggaran bahan baku periode '.$periode.' disimpan.');
		redirect('laporan');
	}

	protected function _periode_anggaran($sampai)
	{
		$dt = DateTime::createFromFormat('Y-m-d', (string) $sampai);
		if (!$dt || $dt->format('Y-m-d') !== (string) $sampai) {
			return date('Y-m');
		}
		return $dt->format('Y-m');
	}

	protected function _get_anggaran($periode)
	{
		if (!$this->db->table_exists('anggaran_bahan')) {
			return NULL;
		}
		return $this->db->select('id,periode,jumlah,catatan,diatur_oleh,updated_at')
			->from('anggaran_bahan')->where('periode', $periode)->limit(1)->get()->row();
	}

	protected function _anggaran_terpakai($periode)
	{
		if (!$this->db->table_exists('belanja_bahan')) {
			return 0;
		}
		$start = $periode . '-01';
		$end = date('Y-m-t', strtotime($start));
		$row = $this->db->select('COALESCE(SUM(total),0) AS total', FALSE)
			->from('belanja_bahan')
			->where_in('status', array('dipesan', 'diterima'))
			->where('tanggal >=', $start)
			->where('tanggal <=', $end)
			->get()->row();
		return $row ? (int) $row->total : 0;
	}
	protected function valid_date($value)
	{
		return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $value)
			&& date('Y-m-d', strtotime((string) $value)) === (string) $value;
	}
}

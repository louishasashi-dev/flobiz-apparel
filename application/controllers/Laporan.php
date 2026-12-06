<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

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

		$summary = $this->db->query(
			'SELECT COUNT(*) AS orders,
			        COALESCE(SUM(items_total), 0) AS items_total,
			        COALESCE(SUM(base_fee), 0) AS base_fee,
			        COALESCE(SUM(delivery_fee), 0) AS delivery_fee,
			        COALESCE(SUM(discount), 0) AS discount,
			        COALESCE(SUM(total), 0) AS total
			 FROM orders
			 WHERE created_at BETWEEN ? AND ? AND status <> ?',
			array($start, $end, 'batal')
		)->row();

		$hpp_row = $this->db->query(
			'SELECT COALESCE(SUM(oi.qty * oi.cost), 0) AS hpp
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 WHERE o.created_at BETWEEN ? AND ? AND o.status <> ?',
			array($start, $end, 'batal')
		)->row();

		$refund_row = $this->db->query(
			'SELECT COALESCE(SUM(r.amount), 0) AS refund,
			        COALESCE(SUM(r.qty * oi.cost), 0) AS hpp_kembali
			 FROM returns r
			 LEFT JOIN order_items oi ON oi.id = r.order_item_id
			 WHERE r.created_at BETWEEN ? AND ? AND r.type = ? AND r.status = ?',
			array($start, $end, 'refund_dana', 'selesai')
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
			'SELECT DATE(o.created_at) AS tanggal,
			        COUNT(*) AS orders,
			        COALESCE(SUM(o.total), 0) AS omzet,
			        COALESCE(SUM(line.hpp), 0) AS hpp
			 FROM orders o
			 LEFT JOIN (
			   SELECT order_id, SUM(qty * cost) AS hpp
			   FROM order_items
			   GROUP BY order_id
			 ) line ON line.order_id = o.id
			 WHERE o.created_at BETWEEN ? AND ? AND o.status <> ?
			 GROUP BY DATE(o.created_at)
			 ORDER BY tanggal ASC',
			array($trend_start.' 00:00:00', $sampai.' 23:59:59', 'batal')
		)->result();

		$trend_refund_rows = $this->db->query(
			'SELECT DATE(r.created_at) AS tanggal,
			        COALESCE(SUM(r.amount), 0) AS refund,
			        COALESCE(SUM(r.qty * oi.cost), 0) AS hpp_kembali
			 FROM returns r
			 LEFT JOIN order_items oi ON oi.id = r.order_item_id
			 WHERE r.created_at BETWEEN ? AND ? AND r.type = ? AND r.status = ?
			 GROUP BY DATE(r.created_at)',
			array($trend_start.' 00:00:00', $sampai.' 23:59:59', 'refund_dana', 'selesai')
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
			'SELECT oi.product_id AS product_id,
			        COALESCE(p.sku, CONCAT("ID-", oi.product_id)) AS sku,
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
			 WHERE o.created_at BETWEEN ? AND ? AND o.status <> ?
			 GROUP BY oi.product_id, oi.product_name
			 ORDER BY qty DESC, revenue DESC
			 LIMIT 10',
			array($start, $end, 'batal')
		)->result();

		$product_refund_rows = $this->db->query(
			'SELECT r.product_id AS product_id,
			        COALESCE(p.sku, CONCAT("ID-", r.product_id)) AS sku,
			        COALESCE(p.name, CONCAT("Produk #", r.product_id)) AS name,
			        COALESCE(SUM(r.amount), 0) AS refund,
			        COALESCE(SUM(r.qty * oi.cost), 0) AS hpp_kembali
			 FROM returns r
			 LEFT JOIN order_items oi ON oi.id = r.order_item_id
			 LEFT JOIN products p ON p.id = r.product_id
			 WHERE r.created_at BETWEEN ? AND ? AND r.type = ? AND r.status = ?
			 GROUP BY r.product_id, p.sku, p.name',
			array($start, $end, 'refund_dana', 'selesai')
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
			'SELECT COALESCE(c.name, "Lainnya") AS name,
			        SUM(oi.subtotal) AS revenue
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 LEFT JOIN products p ON p.id = oi.product_id
			 LEFT JOIN categories c ON c.id = p.category_id
			 WHERE o.created_at BETWEEN ? AND ? AND o.status <> ?
			 GROUP BY COALESCE(c.name, "Lainnya")
			 ORDER BY revenue DESC
			 LIMIT 8',
			array($start, $end, 'batal')
		)->result();

		$category_refund_rows = $this->db->query(
			'SELECT COALESCE(c.name, "Lainnya") AS name,
			        COALESCE(SUM(r.amount), 0) AS refund
			 FROM returns r
			 LEFT JOIN products p ON p.id = r.product_id
			 LEFT JOIN categories c ON c.id = p.category_id
			 WHERE r.created_at BETWEEN ? AND ? AND r.type = ? AND r.status = ?
			 GROUP BY COALESCE(c.name, "Lainnya")',
			array($start, $end, 'refund_dana', 'selesai')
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

		$data = array(
			'title'       => 'Laporan & Analitik - '.site('name'),
			'dari'        => $dari,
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
			'can_inventory' => $can_inventory,
			'inventory'   => $inventory,
		);

		$this->load->view('laporan/index', $data);
	}

	protected function valid_date($value)
	{
		return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $value)
			&& date('Y-m-d', strtotime((string) $value)) === (string) $value;
	}
}

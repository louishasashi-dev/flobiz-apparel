<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

	/** Cache guard bahan baku: null=belum dicek, true/false=hasil. */
	protected $bahan_baku_ready = null;

	/**
	 * JOIN bahan_baku aman: tabel + kolom products.bahan_baku_id harus ada.
	 * Mencegah error "Unknown column p.bahan_baku_id" saat migration setengah jalan.
	 */
	protected function bahan_baku_ready()
	{
		if ($this->bahan_baku_ready === null) {
			$this->bahan_baku_ready = $this->db->table_exists('bahan_baku')
				&& $this->db->field_exists('bahan_baku_id', 'products');
		}
		return $this->bahan_baku_ready;
	}

	/**
	 * Filter: q, category_id, active_only, in_stock
	 */
	protected function apply($f)
	{
		if (!empty($f['active_only'])) {
			$this->db->where('p.is_active', 1);
		}
		if (!empty($f['in_stock'])) {
			$this->db->where('p.stock >', 0);
		}
		if (!empty($f['category_id'])) {
			$this->db->where('p.category_id', (int) $f['category_id']);
		}
		if (!empty($f['q'])) {
			$this->db->group_start()
				->like('p.name', $f['q'])
				->or_like('p.sku', $f['q'])
				->or_like('p.description', $f['q'])
				->group_end();
		}
	}

	public function get_all($f = array(), $limit = 12, $offset = 0, $order = 'p.id DESC')
	{
		$this->apply($f);
		$has_bahan = $this->bahan_baku_ready();
		$select = 'p.*, c.name AS category_name, c.icon AS category_icon';
		if ($has_bahan) {
			$select .= ', bb.nama AS bahan_baku_name';
		} else {
			$select .= ', NULL AS bahan_baku_name';
		}
		$this->db->select($select, FALSE)
			->from('products p')
			->join('categories c', 'c.id = p.category_id', 'left');
		if ($has_bahan) {
			$this->db->join('bahan_baku bb', 'bb.id = p.bahan_baku_id', 'left');
		}
		$this->db->limit($limit, $offset);
		if ($order === 'RANDOM') {
			$this->db->order_by('p.id', 'RANDOM');
		} else {
			$this->db->order_by($order);
		}
		return $this->db->get()->result();
	}

	/** Produk unggulan untuk banner: hoodie aktif & tersedia termahal; jika tidak ada, produk termahal. */
	public function featured()
	{
		$row = $this->db->select('p.*')->from('products p')
			->join('categories c', 'c.id = p.category_id', 'left')
			->where('p.is_active', 1)->where('p.stock >', 0)
			->like('c.name', 'Hoodie')
			->order_by('p.price', 'DESC')->limit(1)->get()->row();
		if ($row) {
			return $row;
		}
		return $this->db->where('is_active', 1)->where('stock >', 0)
			->order_by('price', 'DESC')->limit(1)->get('products')->row();
	}

	public function count_all($f = array())
	{
		$this->apply($f);
		return $this->db->from('products p')->count_all_results();
	}

	public function find($id)
	{
		$has_bahan = $this->bahan_baku_ready();
		$select = 'p.*, c.name AS category_name, c.icon AS category_icon';
		if ($has_bahan) {
			$select .= ', bb.nama AS bahan_baku_name';
		} else {
			$select .= ', NULL AS bahan_baku_name';
		}
		$this->db->select($select, FALSE)
			->from('products p')
			->join('categories c', 'c.id = p.category_id', 'left');
		if ($has_bahan) {
			$this->db->join('bahan_baku bb', 'bb.id = p.bahan_baku_id', 'left');
		}
		return $this->db->where('p.id', (int) $id)->get()->row();
	}

	/** Ambil banyak produk sekaligus, hasil di-index berdasarkan id. */
	public function get_many($ids)
	{
		if (empty($ids)) {
			return array();
		}
		$rows = $this->db->where_in('id', array_map('intval', $ids))->get('products')->result();
		$out = array();
		foreach ($rows as $r) {
			$out[$r->id] = $r;
		}
		return $out;
	}

	public function related($category_id, $exclude_id, $limit = 4)
	{
		return $this->get_all(array('active_only' => 1, 'category_id' => $category_id), $limit, 0, 'RANDOM');
	}

	public function low_stock($threshold = 5, $limit = 8)
	{
		return $this->db->where('stock <=', (int) $threshold)
			->order_by('stock', 'ASC')->limit($limit)
			->get('products')->result();
	}

	/** Stok per ukuran satu produk: array('S' => 4, 'M' => 0, ...) sesuai urutan size_list(). */
	public function sizes($product_id)
	{
		$all = $this->sizes_for_many(array($product_id));
		return isset($all[(int) $product_id]) ? $all[(int) $product_id] : array();
	}

	/** Stok per ukuran banyak produk: array(product_id => array(size => stock)). */
	public function sizes_for_many($ids)
	{
		$ids = array_values(array_unique(array_map('intval', (array) $ids)));
		if (empty($ids)) {
			return array();
		}
		$rows = $this->db->where_in('product_id', $ids)->get('product_sizes')->result();
		$raw = array();
		foreach ($rows as $r) {
			$raw[(int) $r->product_id][$r->size] = (int) $r->stock;
		}
		$out = array();
		foreach ($raw as $pid => $map) {
			foreach (size_list() as $sz) {
				if (isset($map[$sz])) {
					$out[$pid][$sz] = $map[$sz];
				}
			}
		}
		return $out;
	}

	/** Stok satu ukuran (0 jika ukuran tidak ada). */
	public function size_stock($product_id, $size)
	{
		$row = $this->db->select('stock')
			->where('product_id', (int) $product_id)->where('size', $size)
			->get('product_sizes')->row();
		return $row ? (int) $row->stock : 0;
	}

	/**
	 * Simpan stok semua ukuran lalu hitung ulang products.stock.
	 * $stocks: array('S' => 5, 'M' => 3, ...); ukuran yang tidak diisi dianggap 0.
	 */
	public function save_sizes($product_id, $stocks)
	{
		$product_id = (int) $product_id;
		$total = 0;
		foreach (size_list() as $sz) {
			$qty = isset($stocks[$sz]) ? max(0, (int) $stocks[$sz]) : 0;
			$total += $qty;
			$exists = $this->db->where('product_id', $product_id)->where('size', $sz)->count_all_results('product_sizes') > 0;
			if ($exists) {
				$this->db->where('product_id', $product_id)->where('size', $sz)->update('product_sizes', array('stock' => $qty));
			} else {
				$this->db->insert('product_sizes', array('product_id' => $product_id, 'size' => $sz, 'stock' => $qty));
			}
		}
		$this->db->where('id', $product_id)->update('products', array('stock' => $total));
		return $total;
	}

	public function insert($data)
	{
		if (!isset($data['cost'])) {
			$data['cost'] = round((float) (isset($data['price']) ? $data['price'] : 0) * 0.6);
		}
		$data['created_at'] = date('Y-m-d H:i:s');

		$manual_sku = isset($data['sku']) ? strtoupper(trim((string) $data['sku'])) : '';
		$prefix     = '';
		$start_seq  = 0;
		$attempts   = 1;
		if ($manual_sku === '') {
			$prefix    = $this->sku_prefix(isset($data['category_id']) ? $data['category_id'] : 0);
			$start_seq = $this->next_sku_seq($prefix);
			$attempts  = 5;
		}

		$debug = $this->db->db_debug;
		$this->db->db_debug = FALSE;
		for ($i = 0; $i < $attempts; $i++) {
			$data['sku'] = $manual_sku !== ''
				? $manual_sku
				: $prefix.'-'.sprintf('%03d', $start_seq + $i);
			if ($this->db->insert('products', $data)) {
				$id = $this->db->insert_id();
				$this->db->db_debug = $debug;
				return $id;
			}
		}
		$this->db->db_debug = $debug;
		return FALSE;
	}

	/** Awalan SKU dari nama kategori: 3 karakter alfanumerik kapital, fallback PRD. */
	protected function sku_prefix($category_id)
	{
		$row = $this->db->select('name')->get_where('categories', array('id' => (int) $category_id))->row();
		$base = $row ? preg_replace('/[^A-Z0-9]/', '', strtoupper($row->name)) : '';
		return strlen($base) >= 3 ? substr($base, 0, 3) : 'PRD';
	}

	/** Nomor urut berikutnya untuk awalan SKU tertentu (nomor terbesar + 1). */
	protected function next_sku_seq($prefix)
	{
		$rows = $this->db->select('sku')->like('sku', $prefix.'-', 'after')->get('products')->result();
		$max = 0;
		foreach ($rows as $r) {
			if (preg_match('/^'.preg_quote($prefix, '/').'-(\d+)$/', $r->sku, $m)) {
				$max = max($max, (int) $m[1]);
			}
		}
		return $max + 1;
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('products', $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete('products');
	}

	/** Daftar bahan baku aktif untuk form produk (read-only). */
	public function bahan_baku_aktif()
	{
		if (!$this->bahan_baku_ready()) {
			return array();
		}
		return $this->db->select('id, nama, jenis')
			->from('bahan_baku')
			->where('is_active', 1)
			->order_by('nama', 'ASC')
			->get()->result();
	}

	/**
	 * Statistik nilai inventori (HPP/cost, harga jual, stok, nilai).
	 * Hanya membaca data; tidak mengubah stok/order.
	 */
	public function inventory_value_stats($limit = 20)
	{
		$limit = max(1, (int) $limit);
		$rows = $this->db->select('p.id, p.sku, p.name, p.price, p.cost, p.stock,
				COALESCE(SUM(ps.stock), p.stock, 0) AS total_stok,
				MIN(p.price) AS harga_min, MAX(p.price) AS harga_max', FALSE)
			->from('products p')
			->join('product_sizes ps', 'ps.product_id = p.id', 'left')
			->group_by('p.id')
			->order_by('(COALESCE(SUM(ps.stock), p.stock, 0) * p.cost)', 'DESC', FALSE)
			->limit($limit)
			->get()->result();

		$items = array();
		foreach ($rows as $r) {
			$stok = (int) $r->total_stok;
			$hpp = (float) $r->cost;
			$jual = (float) $r->price;
			$margin_rp = $jual - $hpp;
			$margin_pct = $jual > 0 ? round(($margin_rp / $jual) * 100, 1) : 0.0;
			$nilai_stok = $stok * $hpp;
			$potensi_jual = $stok * $jual;
			$items[] = array(
				'id' => (int) $r->id,
				'sku' => $r->sku,
				'name' => $r->name,
				'hpp' => $hpp,
				'harga_min' => (float) $r->harga_min,
				'harga_max' => (float) $r->harga_max,
				'margin_rp' => $margin_rp,
				'margin_pct' => $margin_pct,
				'stok' => $stok,
				'nilai_stok' => $nilai_stok,
				'potensi_jual' => $potensi_jual,
			);
		}

		$agg = $this->db->query(
			'SELECT COALESCE(SUM(stok * cost),0) AS total_nilai_stok,
			        COALESCE(SUM(stok * price),0) AS total_potensi_jual,
			        COALESCE(AVG(CASE WHEN price > 0 THEN ((price - cost) / price) * 100 ELSE 0 END),0) AS avg_margin_pct,
			        COUNT(*) AS total_produk
			 FROM (
			   SELECT p.id, p.price, p.cost, COALESCE(SUM(ps.stock), p.stock, 0) AS stok
			   FROM products p
			   LEFT JOIN product_sizes ps ON ps.product_id = p.id
			   GROUP BY p.id
			 ) t'
		)->row();

		$total_nilai_stok = $agg ? (float) $agg->total_nilai_stok : 0.0;
		$total_potensi_jual = $agg ? (float) $agg->total_potensi_jual : 0.0;

		return array(
			'items' => $items,
			'total_nilai_stok' => $total_nilai_stok,
			'total_potensi_jual' => $total_potensi_jual,
			'potensi_laba' => $total_potensi_jual - $total_nilai_stok,
			'avg_margin_pct' => $agg ? round((float) $agg->avg_margin_pct, 1) : 0.0,
			'total_produk' => $agg ? (int) $agg->total_produk : 0,
		);
	}

	/**
	 * Ringkasan penjualan periode (omzet/HPP/laba) pakai snapshot order_items.cost.
	 * Catatan tampilan: HPP penjualan berdasarkan snapshot biaya item saat transaksi (order_items.cost).
	 */
	public function sales_margin_summary($start, $end)
	{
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

		$omzet_kotor = (int) $summary->items_total + (int) $summary->base_fee + (int) $summary->delivery_fee;
		$total_diskon = (int) $summary->discount;
		$total_refund = (int) $refund_row->refund;
		$total_hpp_kembali = (int) $refund_row->hpp_kembali;
		$total_hpp = (int) $hpp_row->hpp - $total_hpp_kembali;
		$pendapatan = $omzet_kotor - $total_diskon - $total_refund;
		$laba_kotor = $pendapatan - $total_hpp;
		$margin = $pendapatan > 0 ? round(($laba_kotor / $pendapatan) * 100, 1) : 0.0;

		return array(
			'orders' => (int) $summary->orders,
			'omzet_kotor' => $omzet_kotor,
			'total_hpp' => $total_hpp,
			'total_diskon' => $total_diskon,
			'total_refund' => $total_refund,
			'total_hpp_kembali' => $total_hpp_kembali,
			'pendapatan' => $pendapatan,
			'laba_kotor' => $laba_kotor,
			'margin' => $margin,
		);
	}
}

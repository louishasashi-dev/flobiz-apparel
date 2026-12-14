<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_dashboard extends Admin_Controller {

	protected $permission = 'dashboard.view';

	public function index()
	{
		$data['title']        = 'Dashboard';
		$data['stats']        = $this->order_model->stats();
		$data['total_produk'] = $this->product_model->count_all();
		$data['recent']       = $this->order_model->get_all(NULL, 6, 0);
		$data['low_stock']    = $this->product_model->low_stock(5, 8);
		$data['monthly']      = $this->monthly_revenue(12);
		$data['by_category']  = $this->db->query("SELECT COALESCE(c.name, 'Lainnya') AS name, SUM(oi.subtotal) AS total
			FROM order_items oi
			JOIN orders o ON o.id = oi.order_id AND o.status = 'selesai'
			LEFT JOIN products p ON p.id = oi.product_id
			LEFT JOIN categories c ON c.id = p.category_id
			GROUP BY c.id, c.name ORDER BY total DESC LIMIT 5")->result();
		$data['top_products'] = $this->db->query("SELECT oi.product_name AS name, SUM(oi.qty) AS qty, SUM(oi.subtotal) AS total
			FROM order_items oi JOIN orders o ON o.id = oi.order_id AND o.status = 'selesai'
			GROUP BY oi.product_id, oi.product_name ORDER BY qty DESC LIMIT 4")->result();
		$data['total_members'] = $this->db->where('role', 'customer')->count_all_results('users');
		$this->render_admin('admin/dashboard', $data);
	}

	/** Omzet per bulan (tanpa pesanan batal) untuk N bulan terakhir, bulan kosong diisi 0. */
	protected function monthly_revenue($n)
	{
		$date_expr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$rows = $this->db->query("SELECT DATE_FORMAT($date_expr, '%Y-%m') AS ym, SUM(total) AS total
			FROM orders WHERE status = 'selesai' AND $date_expr >= DATE_SUB(DATE_FORMAT(NOW(), '%Y-%m-01'), INTERVAL ".((int) $n - 1)." MONTH)
			GROUP BY ym")->result();
		$by = array();
		foreach ($rows as $r) { $by[$r->ym] = (float) $r->total; }
		$out = array();
		for ($i = $n - 1; $i >= 0; $i--) {
			$t = strtotime('first day of this month -'.$i.' month');
			$k = date('Y-m', $t);
			$out[] = array('label' => date('M', $t), 'value' => isset($by[$k]) ? $by[$k] : 0);
		}
		return $out;
	}
}


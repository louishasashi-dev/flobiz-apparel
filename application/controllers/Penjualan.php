<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Panel Penjualan: divisi sales mengelola, mengatur, dan menganalisis penjualan.
 * Bukan layanan transaksi (kasir). Semua data HANYA BACA dari pesanan/produk/
 * pelanggan/wilayah, kecuali tabel target_penjualan.
 * Dilarang menampilkan HPP, margin, laba, atau data keuangan apa pun.
 * Izin dasar: penjualan.view. Atur target: penjualan.target.
 */
class Penjualan extends CI_Controller {

	/** Mode CSV: method halaman mengirim CSV, bukan HTML. */
	protected $csv_mode = FALSE;
	protected $status_pesanan = array('pending', 'menunggu_konfirmasi', 'diproses', 'siap_diambil', 'selesai', 'batal');
	protected $jenis_pesanan = array('instore', 'pickup', 'delivery', 'dine_in', 'takeaway');

	public function __construct()
	{
		parent::__construct();
		require_permission('penjualan.view');
		$this->load->library('form_validation');
	}

	public function index()
	{
		list($dari, $sampai) = $this->_periode();
		$data = $this->_base_data($dari, $sampai, 'ringkasan');
		$data['title'] = 'Penjualan - '.site('name');
		$data = array_merge($data, $this->_ringkas($dari, $sampai));
		$data['target'] = $this->_target_bulan(date('Y-m', strtotime($sampai)));

		if ($this->csv_mode) {
			$this->_csv_ringkasan($data);
			return;
		}
		$this->load->view('penjualan/ringkasan', $data);
	}

	public function analisis()
	{
		list($dari, $sampai) = $this->_periode();
		$data = $this->_base_data($dari, $sampai, 'analisis');
		$data['title'] = 'Analisis Penjualan - '.site('name');
		$range = array($dari.' 00:00:00', $sampai.' 23:59:59');

		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(o.selesai_at, o.created_at)' : 'o.created_at';
		$data['produk'] = $this->db->query(
			"SELECT oi.product_id, oi.product_name, SUM(oi.qty) AS qty, SUM(oi.subtotal) AS omzet
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 WHERE o.status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY oi.product_id, oi.product_name
			 ORDER BY omzet DESC LIMIT 10",
			$range
		)->result();

		$data['kategori'] = $this->db->query(
			"SELECT COALESCE(c.name, 'Tanpa kategori') AS nama, SUM(oi.qty) AS qty, SUM(oi.subtotal) AS omzet
			 FROM order_items oi
			 JOIN orders o ON o.id = oi.order_id
			 LEFT JOIN products p ON p.id = oi.product_id
			 LEFT JOIN categories c ON c.id = p.category_id
			 WHERE o.status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY c.id, c.name
			 ORDER BY omzet DESC",
			$range
		)->result();

		$data['tren'] = $this->db->query(
			"SELECT DATE($dexpr) AS tanggal, COUNT(*) AS jumlah, COALESCE(SUM(o.total), 0) AS omzet
			 FROM orders o
			 WHERE o.status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY DATE($dexpr)
			 ORDER BY tanggal ASC",
			$range
		)->result();

		$data['jenis'] = $this->db->query(
			"SELECT order_type, COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders o
			 WHERE o.status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY order_type
			 ORDER BY omzet DESC",
			$range
		)->result();

		$data['wilayah'] = $this->db->query(
			"SELECT COALESCE(NULLIF(address_city, ''), '(tanpa kota)') AS nama, COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders o
			 WHERE o.status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY nama
			 ORDER BY omzet DESC LIMIT 10",
			$range
		)->result();

		$data['bayar'] = $this->db->query(
			"SELECT COALESCE(NULLIF(payment_method, ''), '(tidak dicatat)') AS nama, COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders o
			 WHERE o.status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY nama
			 ORDER BY omzet DESC",
			$range
		)->result();

		$max = 0;
		foreach ($data['tren'] as $t) {
			$max = max($max, (int) $t->omzet);
		}
		$data['max_tren'] = $max;

		if ($this->csv_mode) {
			$this->_csv_analisis($data);
			return;
		}
		$this->load->view('penjualan/analisis', $data);
	}

	public function pelanggan()
	{
		list($dari, $sampai) = $this->_periode();
		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(o.selesai_at, o.created_at)' : 'o.created_at';
		$dexprPlain = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$data = $this->_base_data($dari, $sampai, 'pelanggan');
		$data['title'] = 'Pelanggan - '.site('name');
		$range = array($dari.' 00:00:00', $sampai.' 23:59:59');

		$data['member'] = $this->db->query(
			"SELECT o.user_id, u.name, u.email, COUNT(*) AS jumlah, COALESCE(SUM(o.total), 0) AS omzet
			 FROM orders o
			 JOIN users u ON u.id = o.user_id
			 WHERE o.status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY o.user_id, u.name, u.email
			 ORDER BY omzet DESC LIMIT 10",
			$range
		)->result();

		$all = $this->db->query(
			"SELECT COUNT(DISTINCT user_id) AS pembeli, COALESCE(SUM(total), 0) AS omzet
			 FROM orders
			 WHERE status = 'selesai' AND user_id IS NOT NULL AND $dexprPlain BETWEEN ? AND ?",
			$range
		)->row();
		$guest = $this->db->query(
			"SELECT COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders
			 WHERE status = 'selesai' AND user_id IS NULL AND $dexprPlain BETWEEN ? AND ?",
			$range
		)->row();
		$ulang = $this->db->query(
			"SELECT COUNT(*) AS jumlah FROM (
				SELECT user_id FROM orders
				WHERE status = 'selesai' AND user_id IS NOT NULL AND $dexprPlain BETWEEN ? AND ?
				GROUP BY user_id HAVING COUNT(*) > 1
			) x",
			$range
		)->row();

		$data['member_pembeli'] = $all ? (int) $all->pembeli : 0;
		$data['member_omzet'] = $all ? (int) $all->omzet : 0;
		$data['guest_jumlah'] = $guest ? (int) $guest->jumlah : 0;
		$data['guest_omzet'] = $guest ? (int) $guest->omzet : 0;
		$data['member_ulang'] = $ulang ? (int) $ulang->jumlah : 0;
		$data['rasio_ulang'] = $data['member_pembeli'] > 0
			? round($data['member_ulang'] * 100 / $data['member_pembeli'], 1)
			: NULL;

		$this->load->view('penjualan/pelanggan', $data);
	}

	public function pesanan()
	{
		list($dari, $sampai) = $this->_periode();
		$data = $this->_base_data($dari, $sampai, 'pesanan');
		$data['title'] = 'Pesanan - '.site('name');

		$status = trim((string) $this->input->get('status', TRUE));
		if (!in_array($status, $this->status_pesanan, TRUE)) {
			$status = '';
		}
		$jenis = trim((string) $this->input->get('jenis', TRUE));
		if (!in_array($jenis, $this->jenis_pesanan, TRUE)) {
			$jenis = '';
		}

		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$this->db->select('id, code, customer_name, phone, order_type, status, total, payment_method, user_id, created_at')
			->from('orders')
			->where("$dexpr >=", $this->db->escape($dari.' 00:00:00'), FALSE)
			->where("$dexpr <=", $this->db->escape($sampai.' 23:59:59'), FALSE);
		if ($status !== '') {
			$this->db->where('status', $status);
		}
		if ($jenis !== '') {
			$this->db->where('order_type', $jenis);
		}
		$rows = $this->db->order_by('created_at', 'DESC')->limit(200)->get()->result();
		foreach ($rows as $r) {
			$r->phone_masked = mask_phone($r->phone);
		}

		$data['rows'] = $rows;
		$data['filter_status'] = $status;
		$data['filter_jenis'] = $jenis;
		$data['status_pesanan'] = $this->status_pesanan;
		$data['jenis_pesanan'] = $this->jenis_pesanan;
		$this->load->view('penjualan/pesanan', $data);
	}

	public function detail($id = 0)
	{
		$data = $this->_base_data(date('Y-m-01'), date('Y-m-d'), 'pesanan');
		$data['title'] = 'Detail Pesanan - '.site('name');
		$id = (int) $id;

		$row = $this->db->select('id, code, customer_name, phone, order_type, status, payment_method, address, address_province, address_city, address_district, notes, items_total, discount, delivery_fee, total, created_at')
			->where('id', $id)
			->get('orders')->row();
		if (!$row) {
			show_404();
			return;
		}
		$row->phone_masked = mask_phone($row->phone);
		$data['row'] = $row;
		$data['items'] = $this->db->select('product_name, size, price, qty, subtotal')
			->where('order_id', $id)->order_by('id', 'ASC')->get('order_items')->result();
		$this->load->view('penjualan/detail', $data);
	}

	public function target()
	{
		$this->_pastikan_target();
		$data = $this->_base_data(date('Y-m-01'), date('Y-m-d'), 'target');
		$data['title'] = 'Target Penjualan - '.site('name');

		$bulan = array();
		$dasar = strtotime(date('Y-m-01'));
		for ($i = 11; $i >= -6; $i--) {
			$periode = date('Y-m', strtotime(($i >= 0 ? '-' : '+').abs($i).' month', $dasar));
			$bulan[$periode] = array('periode' => $periode, 'target' => 0, 'realisasi' => 0, 'catatan' => NULL);
		}
		// Semua periode yang sudah punya target tetap tampil walau di luar rentang.
		$semua_target = $this->db->select('periode')->get('target_penjualan')->result();
		foreach ($semua_target as $r) {
			if (!isset($bulan[$r->periode])) {
				$bulan[$r->periode] = array('periode' => $r->periode, 'target' => 0, 'realisasi' => 0, 'catatan' => NULL);
			}
		}
		krsort($bulan);
		$rows = $this->db->where_in('periode', array_keys($bulan))->get('target_penjualan')->result();
		foreach ($rows as $r) {
			if (isset($bulan[$r->periode])) {
				$bulan[$r->periode]['target'] = (int) $r->target;
				$bulan[$r->periode]['catatan'] = $r->catatan;
			}
		}
		$awal = min(array_keys($bulan));
		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$real = $this->db->query(
			"SELECT DATE_FORMAT($dexpr, '%Y-%m') AS periode, COALESCE(SUM(total), 0) AS omzet
			 FROM orders
			 WHERE status = 'selesai' AND $dexpr >= ?
			 GROUP BY periode",
			array($awal.'-01 00:00:00')
		)->result();
		foreach ($real as $r) {
			if (isset($bulan[$r->periode])) {
				$bulan[$r->periode]['realisasi'] = (int) $r->omzet;
			}
		}
		foreach ($bulan as $k => $v) {
			$bulan[$k]['persen'] = $v['target'] > 0 ? round($v['realisasi'] * 100 / $v['target'], 1) : NULL;
		}

		$data['bulan'] = $bulan;
		$data['default_periode'] = date('Y-m');
		$this->load->view('penjualan/target', $data);
	}

	public function simpan_target()
	{
		if ($this->input->method() !== 'post') {
			redirect('penjualan/target');
		}
		// Server memeriksa ulang: sales dan marketing tidak boleh mengatur target.
		require_permission('penjualan.target');
		$this->_pastikan_target();

		$_POST['target'] = (string) rupiah_to_int($this->input->post('target'));
		// Catatan: CI3 memecah aturan pada '|', jadi alternatif regex tidak dipakai.
		$this->form_validation->set_rules('periode', 'Periode', 'trim|required|exact_length[7]');
		$this->form_validation->set_rules('target', 'Target omzet', 'trim|required|integer|greater_than_equal_to[0]|less_than_equal_to[999999999999]');
		$this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())) ?: 'Data target tidak valid.');
			redirect('penjualan/target');
		}

		$periode = (string) $this->input->post('periode', TRUE);
		$cek_periode = DateTime::createFromFormat('Y-m', $periode);
		if (!$cek_periode || $cek_periode->format('Y-m') !== $periode) {
			$this->session->set_flashdata('error', 'Periode harus berformat YYYY-MM.');
			redirect('penjualan/target');
		}
		$target = rupiah_to_int($this->input->post('target'));
		$catatan = trim((string) $this->input->post('catatan', TRUE));
		$staff_id = (int) $this->session->userdata('staff_id');
		$row = array(
			'target' => $target,
			'catatan' => $catatan === '' ? NULL : $catatan,
			'diatur_oleh' => $staff_id > 0 ? $staff_id : NULL,
			'updated_at' => date('Y-m-d H:i:s'),
		);

		$berhasil = FALSE;
		if ($this->db->where('periode', $periode)->count_all_results('target_penjualan') > 0) {
			$berhasil = $this->db->where('periode', $periode)->update('target_penjualan', $row);
		} else {
			$row['periode'] = $periode;
			$berhasil = $this->db->insert('target_penjualan', $row);
		}

		// Baca ulang baris: jangan laporkan sukses bila nilai tidak benar-benar tersimpan.
		$cek = $this->db->where('periode', $periode)->get('target_penjualan')->row();
		if (!$berhasil || !$cek || (int) $cek->target !== $target) {
			$this->session->set_flashdata('error', 'Target periode '.$periode.' gagal disimpan. Muat ulang halaman lalu coba lagi.');
		} else {
			$this->session->set_flashdata('success', 'Target periode '.$periode.' sebesar '.rupiah($target).' tersimpan.');
		}
		redirect('penjualan/target');
	}

	public function export_csv()
	{
		$mode = strtolower(trim((string) $this->input->get('mode')));
		$this->csv_mode = TRUE;
		if ($mode === 'analisis') {
			$this->analisis();
		} else {
			$this->index();
		}
	}

	/** Ringkasan satu periode: omzet, pesanan, rata-rata, item, pembanding. */
	protected function _ringkas($dari, $sampai)
	{
		$range = array($dari.' 00:00:00', $sampai.' 23:59:59');
		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$dexprO = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(o.selesai_at, o.created_at)' : 'o.created_at';
		$order = $this->db->query(
			"SELECT COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?",
			$range
		)->row();
		$item = $this->db->query(
			"SELECT COALESCE(SUM(oi.qty), 0) AS qty
			 FROM order_items oi JOIN orders o ON o.id = oi.order_id
			 WHERE o.status = 'selesai' AND $dexprO BETWEEN ? AND ?",
			$range
		)->row();

		$jumlah = $order ? (int) $order->jumlah : 0;
		$omzet = $order ? (int) $order->omzet : 0;
		$qty = $item ? (int) $item->qty : 0;

		$hari = (int) floor((strtotime($sampai) - strtotime($dari)) / 86400) + 1;
		$prev_sampai = date('Y-m-d', strtotime($dari.' -1 day'));
		$prev_dari = date('Y-m-d', strtotime($prev_sampai.' -'.($hari - 1).' days'));
		$prev = $this->db->query(
			"SELECT COALESCE(SUM(total), 0) AS omzet
			 FROM orders WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?",
			array($prev_dari.' 00:00:00', $prev_sampai.' 23:59:59')
		)->row();
		$prev_omzet = $prev ? (int) $prev->omzet : 0;
		$proses = $this->db->query("SELECT COUNT(*) AS orders, COALESCE(SUM(total),0) AS total, MIN(created_at) AS oldest FROM orders WHERE status NOT IN ('selesai','batal')")->row();

		return array(
			'dari' => $dari,
			'sampai' => $sampai,
			'omzet' => $omzet,
			'jumlah' => $jumlah,
			'rata' => $jumlah > 0 ? (int) round($omzet / $jumlah) : 0,
			'item' => $qty,
			'prev_dari' => $prev_dari,
			'prev_sampai' => $prev_sampai,
			'prev_omzet' => $prev_omzet,
			'growth' => $this->_persen($omzet, $prev_omzet),
			'proses_orders' => $proses ? (int) $proses->orders : 0,
			'proses_total' => $proses ? (int) $proses->total : 0,
			'proses_oldest' => $proses ? $proses->oldest : NULL,
		);
	}

	/** Target dan realisasi satu bulan (YYYY-MM). Aman bila tabel belum ada. */
	protected function _target_bulan($periode)
	{
		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$target = 0;
		$catatan = NULL;
		if ($this->db->table_exists('target_penjualan')) {
			$row = $this->db->where('periode', $periode)->get('target_penjualan')->row();
			if ($row) {
				$target = (int) $row->target;
				$catatan = $row->catatan;
			}
		}
		$mulai = $periode.'-01';
		$selesai = date('Y-m-t', strtotime($mulai));
		$real = $this->db->query(
			"SELECT COALESCE(SUM(total), 0) AS omzet
			 FROM orders WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?",
			array($mulai.' 00:00:00', $selesai.' 23:59:59')
		)->row();
		$realisasi = $real ? (int) $real->omzet : 0;

		return array(
			'periode' => $periode,
			'target' => $target,
			'realisasi' => $realisasi,
			'catatan' => $catatan,
			'persen' => $target > 0 ? round($realisasi * 100 / $target, 1) : NULL,
			'sisa' => max(0, $target - $realisasi),
		);
	}

	/** Periode GET: validasi Y-m-d, tukar bila terbalik, default bulan berjalan. */
	protected function _periode()
	{
		$dari = trim((string) $this->input->get('dari', TRUE));
		$sampai = trim((string) $this->input->get('sampai', TRUE));
		if (!$this->_tanggal_valid($dari)) {
			$dari = date('Y-m-01');
		}
		if (!$this->_tanggal_valid($sampai)) {
			$sampai = date('Y-m-d');
		}
		if ($dari > $sampai) {
			$tmp = $dari;
			$dari = $sampai;
			$sampai = $tmp;
		}
		return array($dari, $sampai);
	}

	protected function _tanggal_valid($nilai)
	{
		$dt = DateTime::createFromFormat('Y-m-d', (string) $nilai);
		return $dt && $dt->format('Y-m-d') === (string) $nilai;
	}

	/** Pertumbuhan dalam persen; NULL bila pembanding nol/kosong. */
	protected function _persen($sekarang, $sebelum)
	{
		if ((int) $sebelum < 1) {
			return NULL;
		}
		return round(((int) $sekarang - (int) $sebelum) * 100 / (int) $sebelum, 1);
	}

	protected function _base_data($dari, $sampai, $tab)
	{
		return array(
			'active' => 'penjualan',
			'tab_active' => $tab,
			'dari' => $dari,
			'sampai' => $sampai,
			'flash' => $this->session->flashdata('success'),
			'error' => $this->session->flashdata('error'),
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash(),
			'can_target' => has_permission('penjualan.target'),
		);
	}

	protected function _pastikan_target()
	{
		if (!$this->db->table_exists('target_penjualan')) {
			show_error('Tabel <strong>target_penjualan</strong> belum tersedia. Jalankan migration <strong>021_peran_sales_marketing.sql</strong> terlebih dahulu.', 500, 'Target penjualan belum siap');
		}
	}

	protected function _csv_text($value)
	{
		$value = trim((string) $value);
		if ($value !== '' && strpos('=+-@', $value[0]) !== FALSE) {
			$value = "'".$value;
		}
		return $value;
	}

	protected function _csv_ringkasan($data)
	{
		$rows = array();
		$rows[] = array('Ringkasan Penjualan', site('name'));
		$rows[] = array('Periode', $data['dari'].' s/d '.$data['sampai']);
		$rows[] = array('Pembanding', $data['prev_dari'].' s/d '.$data['prev_sampai']);
		$rows[] = array('Dicetak', date('Y-m-d H:i'));
		$rows[] = array();
		$rows[] = array('Metrik', 'Nilai');
		$rows[] = array('Omzet', (int) $data['omzet']);
		$rows[] = array('Jumlah Pesanan', (int) $data['jumlah']);
		$rows[] = array('Rata-rata Nilai Pesanan', (int) $data['rata']);
		$rows[] = array('Item Terjual', (int) $data['item']);
		$rows[] = array('Omzet Periode Sebelumnya', (int) $data['prev_omzet']);
		$rows[] = array('Pertumbuhan (%)', $data['growth'] === NULL ? '' : $data['growth']);
		$rows[] = array();
		$rows[] = array('Target Bulan', $data['target']['periode']);
		$rows[] = array('Target', (int) $data['target']['target']);
		$rows[] = array('Realisasi', (int) $data['target']['realisasi']);
		$rows[] = array('Pencapaian (%)', $data['target']['persen'] === NULL ? '' : $data['target']['persen']);
		$this->_csv_out('penjualan-ringkasan_'.$data['dari'].'_'.$data['sampai'].'.csv', $rows);
	}

	protected function _csv_analisis($data)
	{
		$rows = array();
		$rows[] = array('Analisis Penjualan', site('name'));
		$rows[] = array('Periode', $data['dari'].' s/d '.$data['sampai']);
		$rows[] = array('Dicetak', date('Y-m-d H:i'));
		$rows[] = array();
		$rows[] = array('PRODUK TERLARIS');
		$rows[] = array('Produk', 'Qty', 'Omzet');
		foreach ($data['produk'] as $p) {
			$rows[] = array($this->_csv_text($p->product_name), (int) $p->qty, (int) $p->omzet);
		}
		$rows[] = array();
		$rows[] = array('KATEGORI');
		$rows[] = array('Kategori', 'Qty', 'Omzet');
		foreach ($data['kategori'] as $c) {
			$rows[] = array($this->_csv_text($c->nama), (int) $c->qty, (int) $c->omzet);
		}
		$rows[] = array();
		$rows[] = array('JENIS PESANAN');
		$rows[] = array('Jenis', 'Jumlah', 'Omzet');
		foreach ($data['jenis'] as $j) {
			$rows[] = array($this->_csv_text($j->order_type), (int) $j->jumlah, (int) $j->omzet);
		}
		$rows[] = array();
		$rows[] = array('WILAYAH');
		$rows[] = array('Kota', 'Jumlah', 'Omzet');
		foreach ($data['wilayah'] as $w) {
			$rows[] = array($this->_csv_text($w->nama), (int) $w->jumlah, (int) $w->omzet);
		}
		$rows[] = array();
		$rows[] = array('METODE BAYAR');
		$rows[] = array('Metode', 'Jumlah', 'Omzet');
		foreach ($data['bayar'] as $b) {
			$rows[] = array($this->_csv_text($b->nama), (int) $b->jumlah, (int) $b->omzet);
		}
		$rows[] = array();
		$rows[] = array('TREN HARIAN');
		$rows[] = array('Tanggal', 'Jumlah', 'Omzet');
		foreach ($data['tren'] as $t) {
			$rows[] = array($t->tanggal, (int) $t->jumlah, (int) $t->omzet);
		}
		$this->_csv_out('penjualan-analisis_'.$data['dari'].'_'.$data['sampai'].'.csv', $rows);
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
}


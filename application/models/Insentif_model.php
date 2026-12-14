<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Insentif staf tahap 1: hitung, simpan draft, finalkan. Tidak menyentuh kas.
 * Periode = bulan. Pesanan memakai created_at dan status selesai.
 */
class Insentif_model extends CI_Model {

	protected $peran = array('sales', 'marketing', 'manager', 'kasir', 'gudang');

	public function siap()
	{
		return $this->db->table_exists('insentif_staf');
	}

	public function periode_valid($periode)
	{
		$dt = DateTime::createFromFormat('Y-m', (string) $periode);
		return $dt && $dt->format('Y-m') === (string) $periode;
	}

	/** Periode terkunci bila sudah ada baris final/dibayar. */
	public function terkunci($periode)
	{
		if (!$this->siap()) { return FALSE; }
		return $this->db->where('periode', $periode)
			->where_in('status', array('final', 'dibayar'))
			->count_all_results('insentif_staf') > 0;
	}

	/** Baris tersimpan (draft/final) untuk periode. */
	public function rows($periode)
	{
		if (!$this->siap()) { return array(); }
		return $this->db->select('i.*, u.name AS user_name')
			->from('insentif_staf i')
			->join('users u', 'u.id = i.user_id', 'left')
			->where('i.periode', $periode)
			->order_by('i.peran', 'ASC')->order_by('u.name', 'ASC')
			->get()->result();
	}

	/** Pagu pos insentif periode (NULL bila belum diatur). */
	public function pagu_insentif($periode)
	{
		if (!$this->db->table_exists('anggaran_pos')) { return NULL; }
		$row = $this->db->select('jumlah')->from('anggaran_pos')
			->where('periode', $periode)->where('pos', 'insentif')
			->limit(1)->get()->row();
		return $row ? (int) $row->jumlah : NULL;
	}

	/** Hitung ulang seluruh peran untuk periode (belum menyimpan). */
	public function hitung($periode)
	{
		$mulai = $periode.'-01';
		$selesai = date('Y-m-t', strtotime($mulai));

		$omzet_sales = $this->_omzet('selesai', NULL, $mulai, $selesai);
		list($target, $realisasi, $persen) = $this->_capaian($periode);
		$tercapai = $target > 0 && $realisasi >= $target;
		$catatan_sales = $target <= 0
			? 'Target penjualan belum diatur; insentif sales tidak diberikan.'
			: 'Capaian '.number_format($persen, 1, ',', '.').'% dari target '.$this->_rp($target).($tercapai ? ' (tercapai).' : ' (belum tercapai; insentif sales tidak diberikan).');

		$rows = array();
		$rows['sales'] = $this->_baris('Sales', 'Omzet pesanan selesai', $omzet_sales, 1.00, 'sales', $tercapai ? NULL : 0, $catatan_sales);
		$rows['marketing'] = $this->_baris('Marketing', 'Omzet pesanan delivery', $this->_omzet('selesai', 'delivery', $mulai, $selesai), 0.50, 'marketing');
		$rows['manager'] = $this->_baris('Manager', 'Laba kotor', $this->_laba_kotor($mulai, $selesai), 1.00, 'manager');
		$rows['kasir'] = $this->_baris_kasir($mulai, $selesai);
		$rows['gudang'] = $this->_baris('Gudang', 'Qty produksi selesai', $this->_produksi_qty($mulai, $selesai), 500, 'gudang');

		$total = 0;
		foreach ($rows as $r) { $total += (int) $r['total']; }

		return array('roles' => $rows, 'total' => $total);
	}

	/** Simpan/hitung ulang draft. Gagal bila periode sudah terkunci. */
	public function simpan($periode, $dihitung_oleh = NULL)
	{
		if (!$this->siap()) {
			return array(FALSE, 'Tabel insentif_staf belum tersedia. Jalankan migration 025_insentif.sql.');
		}
		if (!$this->periode_valid($periode)) {
			return array(FALSE, 'Periode insentif tidak valid (format YYYY-MM).');
		}
		if ($this->terkunci($periode)) {
			return array(FALSE, 'Periode '.$periode.' sudah final dan terkunci. Tidak bisa dihitung ulang.');
		}

		$hitung = $this->hitung($periode);
		$diatur = (int) $dihitung_oleh > 0 ? (int) $dihitung_oleh : NULL;
		$kini = date('Y-m-d H:i:s');
		$n = 0;

		$this->db->trans_begin();
		$this->db->where('periode', $periode)->where('status', 'draft')->delete('insentif_staf');
		foreach ($this->peran as $peran) {
			$r = $hitung['roles'][$peran];
			foreach ($r['users'] as $u) {
				$this->db->insert('insentif_staf', array(
					'periode' => $periode,
					'user_id' => (int) $u['id'],
					'peran' => $peran,
					'dasar_nilai' => (int) (isset($u['dasar']) ? $u['dasar'] : $r['dasar']),
					'tarif' => $r['tarif'],
					'jumlah' => (int) $u['jumlah'],
					'status' => 'draft',
					'dihitung_oleh' => $diatur,
					'created_at' => $kini,
				));
				$n++;
			}
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array(FALSE, 'Draft insentif gagal disimpan. Silakan coba lagi.');
		}
		$this->db->trans_commit();
		return array(TRUE, 'Draft insentif periode '.$periode.' disimpan ('.$n.' orang).');
	}

	/** Finalkan draft periode. Setelah final, periode terkunci. */
	public function finalkan($periode)
	{
		if (!$this->siap()) {
			return array(FALSE, 'Tabel insentif_staf belum tersedia. Jalankan migration 025_insentif.sql.');
		}
		if (!$this->periode_valid($periode)) {
			return array(FALSE, 'Periode insentif tidak valid (format YYYY-MM).');
		}
		if ($this->terkunci($periode)) {
			return array(FALSE, 'Periode '.$periode.' sudah final dan terkunci.');
		}
		$draft = $this->db->where('periode', $periode)->where('status', 'draft')->count_all_results('insentif_staf');
		if ($draft < 1) {
			return array(FALSE, 'Belum ada draft insentif untuk periode '.$periode.'. Hitung dan simpan draft dulu.');
		}

		$this->db->trans_begin();
		$this->db->where('periode', $periode)->where('status', 'draft')
			->update('insentif_staf', array('status' => 'final'));
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array(FALSE, 'Finalisasi insentif gagal. Silakan coba lagi.');
		}
		$this->db->trans_commit();
		return array(TRUE, 'Insentif periode '.$periode.' difinalkan ('.$draft.' orang).');
	}

	/** Bayar seluruh baris final satu periode: satu biaya per orang + kas keluar. */
	public function bayar($periode, $rekening_id, $tanggal, $dibuat_oleh = NULL)
	{
		if (!$this->periode_valid($periode)) {
			return array(FALSE, 'Periode insentif tidak valid (format YYYY-MM).');
		}
		if (!$this->siap() || !$this->db->table_exists('biaya') || !$this->db->table_exists('kategori_biaya') || !$this->db->table_exists('mutasi_rekening')) {
			return array(FALSE, 'Tabel biaya/kas belum tersedia. Jalankan migration keuangan terlebih dahulu.');
		}
		$kategori = $this->db->select('id')->from('kategori_biaya')
			->where('nama', 'Insentif Staf')->where('is_active', 1)->get()->row();
		if (!$kategori) {
			return array(FALSE, 'Kategori biaya "Insentif Staf" belum ada. Jalankan migration 027_kategori_insentif.sql.');
		}
		$sudah = $this->db->where('periode', $periode)->where('status', 'dibayar')
			->count_all_results('insentif_staf');
		if ($sudah > 0) {
			return array(FALSE, 'Insentif periode '.$periode.' sudah dibayar dan tidak bisa dibayar dua kali.');
		}
		$this->load->model('kas_model');
		if (!$this->kas_model->siap()) {
			return array(FALSE, 'Buku kas belum siap. Jalankan migration 018.');
		}

		$this->db->trans_begin();
		$rows = $this->db->query(
			'SELECT i.id, i.user_id, i.peran, i.jumlah, u.name
			 FROM insentif_staf i LEFT JOIN users u ON u.id = i.user_id
			 WHERE i.periode = ? AND i.status = ? AND i.jumlah > 0 FOR UPDATE',
			array($periode, 'final')
		)->result();
		if (empty($rows)) {
			$this->db->trans_rollback();
			return array(FALSE, 'Tidak ada baris final berjumlah lebih dari 0 untuk periode '.$periode.'.');
		}

		$dibuat = (int) $dibuat_oleh > 0 ? (int) $dibuat_oleh : NULL;
		$kini = date('Y-m-d H:i:s');
		$total = 0;
		foreach ($rows as $r) {
			$nama = $r->name !== NULL ? $r->name : 'User #'.(int) $r->user_id;
			$ket = $this->potong($nama.' - '.$r->peran.' - '.$periode, 255);
			$this->db->insert('biaya', array(
				'kode' => 'BY-'.date('ymd', strtotime($tanggal)).'-'.strtoupper(bin2hex(random_bytes(3))),
				'tanggal' => $tanggal,
				'kategori_id' => (int) $kategori->id,
				'jumlah' => (int) $r->jumlah,
				'rekening_id' => (int) $rekening_id,
				'catatan' => $ket,
				'dibuat_oleh' => $dibuat,
				'created_at' => $kini,
			));
			$biaya_id = (int) $this->db->insert_id();
			if ($biaya_id < 1) {
				$this->db->trans_rollback();
				return array(FALSE, 'Biaya insentif gagal disimpan. Seluruh pembayaran dibatalkan.');
			}
			list($ok, $pesan) = $this->kas_model->catat_keluar($rekening_id, $r->jumlah, $tanggal, 'biaya', $biaya_id, $ket);
			if (!$ok) {
				$this->db->trans_rollback();
				return array(FALSE, 'Pembayaran dibatalkan: '.$pesan);
			}
			$this->db->where('id', (int) $r->id)->where('status', 'final')
				->update('insentif_staf', array('status' => 'dibayar', 'biaya_id' => $biaya_id));
			$total += (int) $r->jumlah;
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array(FALSE, 'Pembayaran insentif gagal. Seluruhnya dibatalkan.');
		}
		$this->db->trans_commit();
		return array(TRUE, 'Insentif periode '.$periode.' dibayar ('.count($rows).' orang, '.$this->_rp($total).').');
	}

	protected function potong($teks, $maks)
	{
		$teks = trim((string) $teks);
		return strlen($teks) > $maks ? substr($teks, 0, $maks) : $teks;
	}

	/** Satu baris peran: dasar, tarif, total peran, pembagian rata ke user aktif. */
	protected function _baris($label, $dasar_label, $dasar, $tarif, $peran, $total_paksa = NULL, $catatan = '')
	{
		$dasar = max(0, (int) $dasar);
		$total = $total_paksa === NULL
			? (int) floor($dasar * (float) $tarif / (in_array($peran, array('kasir', 'gudang'), TRUE) ? 1 : 100))
			: max(0, (int) $total_paksa);
		$users = $this->db->select('id, name')->from('users')
			->where('role', $peran)->where('is_active', 1)->order_by('name', 'ASC')->get()->result();
		$n = count($users);
		$bagi = $n > 0 ? intdiv($total, $n) : 0;
		$daftar = array();
		foreach ($users as $u) {
			$daftar[] = array('id' => (int) $u->id, 'name' => (string) $u->name, 'jumlah' => $bagi);
		}
		return array(
			'label' => $label,
			'dasar_label' => $dasar_label,
			'dasar' => $dasar,
			'tarif' => (float) $tarif,
			'total' => $total,
			'users' => $daftar,
			'catatan' => $catatan,
		);
	}

	protected function _omzet($status, $order_type, $mulai, $selesai)
	{
		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$dexprO = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(o.selesai_at, o.created_at)' : 'o.created_at';
		$sql = "SELECT COALESCE(SUM(total),0) AS total FROM orders WHERE $dexpr BETWEEN ? AND ?";
		$param = array($mulai.' 00:00:00', $selesai.' 23:59:59');
		if ($status !== NULL) {
			$sql .= ' AND status = ?';
			$param[] = $status;
		} else {
			$sql .= " AND status = 'selesai'";
		}
		if ($order_type !== NULL) {
			$sql .= ' AND order_type = ?';
			$param[] = $order_type;
		}
		$row = $this->db->query($sql, $param)->row();
		return $row ? (int) $row->total : 0;
	}

	/** Baris insentif kasir per orang: Rp 1.000 x pesanan selesai dengan kasir_id-nya. */
	protected function _baris_kasir($mulai, $selesai)
	{
		$users = $this->db->select('id, name')->from('users')
			->where('role', 'kasir')->where('is_active', 1)->order_by('name', 'ASC')->get()->result();
		$hitung = array();
		$lewat = 0;
		if ($this->db->field_exists('kasir_id', 'orders')) {
			$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
			$rows = $this->db->query(
				"SELECT kasir_id, COUNT(*) AS n FROM orders
				 WHERE status = ? AND order_type IN (?, ?) AND $dexpr BETWEEN ? AND ?
				 GROUP BY kasir_id",
				array('selesai', 'instore', 'pickup', $mulai.' 00:00:00', $selesai.' 23:59:59')
			)->result();
			$aktif = array();
			foreach ($users as $u) { $aktif[(int) $u->id] = TRUE; }
			foreach ($rows as $r) {
				$id = (int) $r->kasir_id;
				if ($id > 0 && isset($aktif[$id])) {
					$hitung[$id] = (int) $r->n;
				} else {
					$lewat += (int) $r->n;
				}
			}
		} else {
			$lewat = $this->_pesanan_kasir($mulai, $selesai);
		}
		$total = 0;
		$daftar = array();
		foreach ($users as $u) {
			$n = isset($hitung[(int) $u->id]) ? (int) $hitung[(int) $u->id] : 0;
			$total += $n * 1000;
			$daftar[] = array('id' => (int) $u->id, 'name' => (string) $u->name, 'jumlah' => $n * 1000, 'dasar' => $n);
		}
		return array(
			'label' => 'Kasir',
			'dasar_label' => 'Pesanan instore + pickup per kasir',
			'dasar' => intdiv($total, 1000),
			'tarif' => 1000.00,
			'total' => $total,
			'users' => $daftar,
			'catatan' => $lewat > 0 ? $lewat.' pesanan tanpa kasir_id atau kasir tidak aktif tidak dihitung.' : '',
		);
	}

	protected function _pesanan_kasir($mulai, $selesai)
	{
		return $this->db->where('status', 'selesai')
			->where_in('order_type', array('instore', 'pickup'))
			->where('created_at >=', $mulai.' 00:00:00')
			->where('created_at <=', $selesai.' 23:59:59')
			->count_all_results('orders');
	}

	protected function _produksi_qty($mulai, $selesai)
	{
		if (!$this->db->table_exists('produksi')) { return 0; }
		$row = $this->db->query(
			'SELECT COALESCE(SUM(total_qty),0) AS total FROM produksi
			 WHERE status = ? AND DATE(COALESCE(selesai_at, tanggal)) BETWEEN ? AND ?',
			array('selesai', $mulai, $selesai)
		)->row();
		return $row ? (int) $row->total : 0;
	}

	/** Capaian target sama seperti Penjualan: realisasi SUM(total) non-batal. */
	protected function _capaian($periode)
	{
		$target = 0;
		if ($this->db->table_exists('target_penjualan')) {
			$row = $this->db->where('periode', $periode)->get('target_penjualan')->row();
			if ($row) { $target = (int) $row->target; }
		}
		$mulai = $periode.'-01';
		$selesai = date('Y-m-t', strtotime($mulai));
		$realisasi = $this->_omzet(NULL, NULL, $mulai, $selesai);
		$persen = $target > 0 ? round($realisasi * 100 / $target, 1) : 0;
		return array($target, $realisasi, $persen);
	}

	/** Laba kotor definisi Laporan.php (baca saja), minimal 0. */
	protected function _laba_kotor($start, $end)
	{
		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$dexprO = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(o.selesai_at, o.created_at)' : 'o.created_at';
		$summary = $this->db->query(
			"SELECT COALESCE(SUM(items_total),0) AS items_total,
			        COALESCE(SUM(base_fee),0) AS base_fee,
			        COALESCE(SUM(delivery_fee),0) AS delivery_fee,
			        COALESCE(SUM(discount),0) AS discount
			 FROM orders WHERE $dexpr BETWEEN ? AND ? AND status = ?",
			array($start.' 00:00:00', $end.' 23:59:59', 'selesai')
		)->row();
		$hpp_row = $this->db->query(
			"SELECT COALESCE(SUM(oi.qty * oi.cost),0) AS hpp
			 FROM order_items oi JOIN orders o ON o.id = oi.order_id
			 WHERE $dexprO BETWEEN ? AND ? AND o.status = ?",
			array($start.' 00:00:00', $end.' 23:59:59', 'selesai')
		)->row();
		$refund = 0;
		$hpp_kembali = 0;
		if ($this->db->table_exists('returns')) {
			$ref = $this->db->query(
				"SELECT COALESCE(SUM(r.amount),0) AS refund, COALESCE(SUM(r.qty * oi.cost),0) AS hpp_kembali
				 FROM returns r LEFT JOIN order_items oi ON oi.id = r.order_item_id
				 JOIN orders o ON o.id = r.order_id
				 WHERE r.created_at BETWEEN ? AND ? AND r.type = ? AND r.status = ? AND o.status = ?",
				array($start.' 00:00:00', $end.' 23:59:59', 'refund_dana', 'selesai', 'selesai')
			)->row();
			if ($ref) { $refund = (int) $ref->refund; $hpp_kembali = (int) $ref->hpp_kembali; }
		}
		$omzet = (int) $summary->items_total + (int) $summary->base_fee + (int) $summary->delivery_fee;
		$pendapatan = $omzet - (int) $summary->discount - $refund;
		$hpp = (int) $hpp_row->hpp - $hpp_kembali;
		return max(0, $pendapatan - $hpp);
	}

	protected function _rp($n)
	{
		return 'Rp '.number_format((int) $n, 0, ',', '.');
	}
}

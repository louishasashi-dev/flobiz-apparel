<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Belanja_bahan extends CI_Controller {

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
			redirect('belanja_bahan');
		}

		$_POST['harga_satuan'] = (string) rupiah_to_int($this->input->post('harga_satuan'));
		$this->form_validation->set_rules('supplier_id', 'Supplier', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('qty', 'Qty', 'trim|required|numeric|greater_than[0]');
		$this->form_validation->set_rules('harga_satuan', 'Harga satuan', 'trim|required|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('belanja_bahan');
		}

		$supplier_id = (int) $this->input->post('supplier_id');
		$supplier = $this->db->select('id,bahan_baku_id,harga_per_satuan,is_active')
			->from('supplier')->where('id', $supplier_id)->get()->row();
		if (!$supplier || (int) $supplier->is_active !== 1) {
			$this->session->set_flashdata('error', 'Supplier tidak valid atau tidak aktif.');
			redirect('belanja_bahan');
		}

		$bahan = $this->db->select('id,is_active')->from('bahan_baku')
			->where('id', (int) $supplier->bahan_baku_id)->get()->row();
		if (!$bahan || (int) $bahan->is_active !== 1) {
			$this->session->set_flashdata('error', 'Bahan baku supplier tidak valid atau tidak aktif.');
			redirect('belanja_bahan');
		}

		$qty = (float) $this->input->post('qty');
		$harga_satuan = rupiah_to_int($this->input->post('harga_satuan'));
		if ($qty <= 0 || $qty > 1000000) {
			$this->session->set_flashdata('error', 'Qty harus lebih dari 0 dan wajar (maks 1.000.000).');
			redirect('belanja_bahan');
		}
		if ($harga_satuan < 0) {
			$this->session->set_flashdata('error', 'Harga satuan tidak valid.');
			redirect('belanja_bahan');
		}

		$tanggal = trim((string) $this->input->post('tanggal', TRUE));
		$dt = DateTime::createFromFormat('Y-m-d', $tanggal);
		if (!$dt || $dt->format('Y-m-d') !== $tanggal) {
			$this->session->set_flashdata('error', 'Tanggal tidak valid.');
			redirect('belanja_bahan');
		}

		$catatan = trim((string) $this->input->post('catatan', TRUE));
		if ($catatan === '') {
			$catatan = NULL;
		}

		$total = (int) round($qty * $harga_satuan);

		// Cek anggaran: pagu pos bahan baku periode; bila belum diatur, aturan lama anggaran_bahan.
		$periode = date('Y-m', strtotime($tanggal));
		$this->load->model('anggaran_model');
		$this->db->trans_begin();
		$cek = $this->anggaran_model->cek_belanja($periode, $total);
		if ($cek === NULL) {
			$anggaran = $this->_get_anggaran($periode);
			if (!$anggaran) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Belanja ditolak: anggaran bahan baku periode '.$periode.' belum diatur. Minta admin/manajer mengatur anggaran di Laporan.');
				redirect('belanja_bahan');
			}
			$terpakai = $this->_terpakai_periode($periode);
			$sisa = (int) $anggaran->jumlah - $terpakai;
			if (($terpakai + $total) > (int) $anggaran->jumlah) {
				$kurang = ($terpakai + $total) - (int) $anggaran->jumlah;
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Belanja ditolak: melebihi anggaran '.$periode.'. Anggaran '.number_format((float)$anggaran->jumlah,0,',','.').', terpakai '.number_format((float)$terpakai,0,',','.').', sisa '.number_format((float)max(0,$sisa),0,',','.').', transaksi ini '.number_format((float)$total,0,',','.').', kurang '.number_format((float)$kurang,0,',','.').'.');
				redirect('belanja_bahan');
			}
		} elseif (!$cek[0]) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', $cek[1]);
			redirect('belanja_bahan');
		}

		$kode = $this->_generate_kode($tanggal);
		$dibuat_oleh = (int) $this->session->userdata('staff_id');
		if ($dibuat_oleh < 1) {
			$dibuat_oleh = NULL;
		}

		$this->db->insert('belanja_bahan', array(
			'kode' => $kode,
			'supplier_id' => (int) $supplier->id,
			'bahan_baku_id' => (int) $supplier->bahan_baku_id,
			'qty' => $qty,
			'harga_satuan' => $harga_satuan,
			'total' => $total,
			'status' => 'dipesan',
			'catatan' => $catatan,
			'dibuat_oleh' => $dibuat_oleh,
			'tanggal' => $tanggal,
			'created_at' => date('Y-m-d H:i:s'),
		));
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Gagal menyimpan transaksi belanja. Silakan coba lagi.');
			redirect('belanja_bahan');
		}
		$this->db->trans_commit();

		$this->session->set_flashdata('success', 'Transaksi belanja '.$kode.' dibuat (status dipesan).');
		redirect('belanja_bahan');
	}

	public function terima($id = 0)
	{
		$this->_ubah_status((int) $id, 'diterima');
	}

	public function batal($id = 0)
	{
		$this->_ubah_status((int) $id, 'batal');
	}

	protected function _ubah_status($id, $target)
	{
		if ($this->input->method() !== 'post') {
			redirect('belanja_bahan');
		}
		if (!in_array($target, array('diterima', 'batal'), TRUE)) {
			redirect('belanja_bahan');
		}

		$this->db->trans_begin();

		$row = $this->db->from('belanja_bahan')->where('id', (int) $id)
			->limit(1)->get()->row();
		if (!$row) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Transaksi tidak ditemukan.');
			redirect('belanja_bahan');
		}
		if ((string) $row->status !== 'dipesan') {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Status tidak bisa diubah. Hanya transaksi dipesan yang bisa diproses.');
			redirect('belanja_bahan');
		}

		// Cek ulang pagu saat terima; baris ini dikecualikan agar tidak dihitung dobel.
		if ($target === 'diterima') {
			$periode = date('Y-m', strtotime($row->tanggal));
			$this->load->model('anggaran_model');
			$cek = $this->anggaran_model->cek_belanja($periode, (int) $row->total, (int) $row->id);
			if ($cek !== NULL && !$cek[0]) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', $cek[1]);
				redirect('belanja_bahan');
			}
		}

		$update = array('status' => $target);
		if ($target === 'diterima') {
			$update['diterima_at'] = date('Y-m-d H:i:s');
		}

		// Kunci baris status agar tidak diproses ganda.
		$this->db->query(
			'UPDATE belanja_bahan SET status = ?, diterima_at = ? WHERE id = ? AND status = ?',
			array($target, isset($update['diterima_at']) ? $update['diterima_at'] : NULL, (int) $id, 'dipesan')
		);
		$affected = $this->db->affected_rows();
		if ($affected < 1) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Transaksi sudah diproses sebelumnya.');
			redirect('belanja_bahan');
		}

		if ($target === 'diterima') {
			$this->load->model('kas_model');
			$bahan = $this->db->select('nama')->from('bahan_baku')->where('id', (int) $row->bahan_baku_id)->get()->row();
			$ket = 'Belanja '.$row->kode.($bahan && $bahan->nama ? ' - '.$bahan->nama : '');
			$kas = $this->kas_model->catat_keluar((int) $this->input->post('rekening_id'), (int) $row->total, $row->tanggal, 'belanja', (int) $row->id, $ket);
			if (!$kas[0]) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Belanja '.$row->kode.' ditolak: '.$kas[1]);
				redirect('belanja_bahan');
			}
		}

		if ($target === 'diterima') {
			$this->db->set('stok', 'stok + ' . $this->db->escape((float) $row->qty), FALSE)
				->where('id', (int) $row->bahan_baku_id)
				->update('bahan_baku');
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Gagal mengubah status transaksi.');
			redirect('belanja_bahan');
		}

		$this->db->trans_commit();
		$msg = $target === 'diterima'
			? 'Transaksi '.$row->kode.' diterima. Stok bahan baku bertambah.'
			: 'Transaksi '.$row->kode.' dibatalkan.';
		$this->session->set_flashdata('success', $msg);
		redirect('belanja_bahan');
	}


	protected function _get_anggaran($periode)
	{
		if (!$this->db->table_exists('anggaran_bahan')) {
			return NULL;
		}
		return $this->db->select('id,periode,jumlah')->from('anggaran_bahan')
			->where('periode', $periode)->limit(1)->get()->row();
	}

	protected function _terpakai_periode($periode)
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
	protected function _generate_kode($tanggal)
	{
		$ymd = date('ymd', strtotime($tanggal));
		do {
			$kode = 'PB-' . $ymd . '-' . strtoupper(random_string('numeric', 4));
		} while ($this->db->where('kode', $kode)->count_all_results('belanja_bahan') > 0);
		return $kode;
	}

	protected function _base_data()
	{
		$this->load->model('kas_model');
		$status = trim((string) $this->input->get('status', TRUE));
		$dari = trim((string) $this->input->get('dari', TRUE));
		$sampai = trim((string) $this->input->get('sampai', TRUE));
		$allowed = array('', 'dipesan', 'diterima', 'batal');
		if (!in_array($status, $allowed, TRUE)) {
			$status = '';
		}
		$dt_dari = DateTime::createFromFormat('Y-m-d', $dari);
		$dt_sampai = DateTime::createFromFormat('Y-m-d', $sampai);
		if (!$dt_dari || $dt_dari->format('Y-m-d') !== $dari) { $dari = ''; }
		if (!$dt_sampai || $dt_sampai->format('Y-m-d') !== $sampai) { $sampai = ''; }
		if ($dari === '' && $sampai === '') {
			$dari = date('Y-m-01');
			$sampai = date('Y-m-d');
		}

		$this->db->select('bl.*, s.nama AS supplier_nama, s.kota AS supplier_kota, bb.nama AS bahan_nama, bb.satuan AS bahan_satuan, u.name AS dibuat_oleh_nama')
			->from('belanja_bahan bl')
			->join('supplier s', 's.id = bl.supplier_id', 'left')
			->join('bahan_baku bb', 'bb.id = bl.bahan_baku_id', 'left')
			->join('users u', 'u.id = bl.dibuat_oleh', 'left');
		if ($status !== '') {
			$this->db->where('bl.status', $status);
		}
		if ($dari !== '') {
			$this->db->where('bl.tanggal >=', $dari);
		}
		if ($sampai !== '') {
			$this->db->where('bl.tanggal <=', $sampai);
		}
		$rows = $this->db->order_by('bl.tanggal', 'DESC')->order_by('bl.id', 'DESC')->get()->result();

		$total_periode = 0;
		$count_dipesan = 0;
		foreach ($rows as $r) {
			if ((string) $r->status !== 'batal') {
				$total_periode += (int) $r->total;
			}
			if ((string) $r->status === 'dipesan') {
				$count_dipesan++;
			}
		}

		$suppliers = $this->db->select('s.id, s.nama, s.kota, s.harga_per_satuan, s.bahan_baku_id, bb.nama AS bahan_nama, bb.satuan AS bahan_satuan')
			->from('supplier s')
			->join('bahan_baku bb', 'bb.id = s.bahan_baku_id', 'left')
			->where('s.is_active', 1)
			->where('bb.is_active', 1)
			->order_by('s.nama', 'ASC')->get()->result();

		$harga_rata_supplier = 0;
		$n_harga = 0;
		foreach ($suppliers as $s) {
			$h = (int) $s->harga_per_satuan;
			if ($h > 0) { $harga_rata_supplier += $h; $n_harga++; }
		}
		$harga_rata_supplier = $n_harga > 0 ? (int) round($harga_rata_supplier / $n_harga) : 0;

		$stok_rendah = $this->db->select('nama, satuan, COALESCE(stok,0) AS stok', FALSE)
			->from('bahan_baku')->where('is_active', 1)
			->order_by('stok', 'ASC')->order_by('nama', 'ASC')->limit(5)->get()->result();

		$periode_anggaran = date('Y-m');
		$this->load->model('anggaran_model');
		$pagu_pos = $this->anggaran_model->pagu_pos($periode_anggaran, 'bahan_baku');
		$anggaran_terpakai = $this->_terpakai_periode($periode_anggaran);
		if ($pagu_pos !== NULL) {
			$anggaran_jumlah = $pagu_pos;
		} else {
			$anggaran = $this->_get_anggaran($periode_anggaran);
			$anggaran_jumlah = $anggaran ? (int) $anggaran->jumlah : NULL;
		}

		return array(
			'title' => 'Belanja Bahan - '.site('name'),
			'rows' => $rows,
			'suppliers' => $suppliers,
			'rekening_aktif' => $this->kas_model->rekening_aktif(),
			'stok_rendah' => $stok_rendah,
			'filter_status' => $status,
			'filter_dari' => $dari,
			'filter_sampai' => $sampai,
			'total_periode' => $total_periode,
			'count_dipesan' => $count_dipesan,
			'periode_anggaran' => $periode_anggaran,
			'anggaran_jumlah' => $anggaran_jumlah,
			'anggaran_terpakai' => $anggaran_terpakai,
			'anggaran_sisa' => $anggaran_jumlah !== NULL ? ($anggaran_jumlah - $anggaran_terpakai) : NULL,
			'harga_rata_supplier' => $harga_rata_supplier,
			'flash' => $this->session->flashdata('success'),
			'error' => $this->session->flashdata('error'),
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash(),
		);
	}

	protected function _render($data)
	{
		$this->load->view('belanja_bahan/index', $data);
	}
}

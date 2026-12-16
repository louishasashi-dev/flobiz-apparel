<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Hutang & piutang: kewajiban (hutang) atau tagihan (piutang) kepada satu pihak.
 * Izin: keuangan.manage (admin, manager), sama dengan modul Keuangan.
 * Aturan: mencatat tidak menggerakkan kas. Kas bergerak saat pembayaran:
 * hutang = mutasi keluar, piutang = mutasi masuk, sumber = jenis, ref_id = id pembayaran.
 * Seluruh aksi tulis hanya POST + CSRF.
 */
class Hutang_piutang extends CI_Controller {

	protected $jenis_sah = array('hutang', 'piutang');
	protected $status_sah = array('belum', 'sebagian', 'lunas', 'lewat');
	protected $batas_rupiah = 999999999999;

	public function __construct()
	{
		parent::__construct();
		require_permission('keuangan.manage');
		$this->load->library('form_validation');
		$this->load->model('kas_model');
	}

	public function index()
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data();
		$data['title'] = 'Hutang & Piutang - '.site('name');

		$jenis = trim((string) $this->input->get('jenis', TRUE));
		if (!in_array($jenis, $this->jenis_sah, TRUE)) {
			$jenis = '';
		}
		$status = trim((string) $this->input->get('status', TRUE));
		if (!in_array($status, $this->status_sah, TRUE)) {
			$status = '';
		}
		$q = trim((string) $this->input->get('q', TRUE));

		// Yang batal tidak dihitung dan tidak ditampilkan.
		$this->db->select('h.*, COALESCE(SUM(p.jumlah), 0) AS terbayar, COUNT(p.id) AS n_bayar', FALSE)
			->from('hutang_piutang h')
			->join('pembayaran_hp p', 'p.hp_id = h.id', 'left')
			->where('h.is_batal', 0);
		if ($jenis !== '') {
			$this->db->where('h.jenis', $jenis);
		}
		if ($q !== '') {
			$this->db->like('h.pihak', $q);
		}
		$rows = $this->db->group_by('h.id')->order_by('h.tanggal', 'DESC')->order_by('h.id', 'DESC')->get()->result();

		$items = array();
		$total_hutang = 0;
		$total_piutang = 0;
		$jumlah_lewat = 0;
		foreach ($rows as $r) {
			$r->terbayar = (int) $r->terbayar;
			$r->sisa = (int) $r->jumlah - (int) $r->terbayar;
			$r->status = $this->_status($r);
			if ($r->sisa > 0) {
				if ((string) $r->jenis === 'hutang') {
					$total_hutang += $r->sisa;
				} else {
					$total_piutang += $r->sisa;
				}
			}
			if ($r->status === 'lewat') {
				$jumlah_lewat++;
			}
			if ($status !== '' && $r->status !== $status) {
				continue;
			}
			$items[] = $r;
		}
		$data['rows'] = $items;
		$data['total_hutang'] = $total_hutang;
		$data['total_piutang'] = $total_piutang;
		$data['jumlah_lewat'] = $jumlah_lewat;
		$data['filter_jenis'] = $jenis;
		$data['filter_status'] = $status;
		$data['filter_q'] = $q;

		$data['edit'] = NULL;
		$edit = (int) $this->input->get('edit');
		if ($edit > 0) {
			$row = $this->db->where('id', $edit)->where('is_batal', 0)->get('hutang_piutang')->row();
			if ($row && $this->_jumlah_bayar($edit) < 1) {
				$data['edit'] = $row;
			}
		}
		$this->load->view('hutang_piutang/index', $data);
	}

	public function detail($id = 0)
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data();
		$id = (int) $id;
		$data['title'] = 'Detail Hutang & Piutang - '.site('name');

		$row = $this->db->select('h.*, COALESCE(SUM(p.jumlah), 0) AS terbayar, COUNT(p.id) AS n_bayar', FALSE)
			->from('hutang_piutang h')
			->join('pembayaran_hp p', 'p.hp_id = h.id', 'left')
			->where('h.id', $id)
			->group_by('h.id')
			->get()->row();
		if (!$row) {
			show_404();
			return;
		}
		$row->terbayar = (int) $row->terbayar;
		$row->sisa = (int) $row->jumlah - (int) $row->terbayar;
		$row->status = $this->_status($row);
		$data['row'] = $row;
		$data['bayar'] = $this->db->select('p.*, r.nama AS rekening_nama')
			->from('pembayaran_hp p')
			->join('rekening_bank r', 'r.id = p.rekening_id', 'left')
			->where('p.hp_id', $id)
			->order_by('p.tanggal', 'DESC')->order_by('p.id', 'DESC')
			->get()->result();
		$data['rekening_aktif'] = $this->kas_model->rekening_aktif();
		$this->load->view('hutang_piutang/detail', $data);
	}

	public function simpan()
	{
		if ($this->input->method() !== 'post') {
			redirect('hutang_piutang');
		}
		$_POST['jumlah'] = (string) rupiah_to_int($this->input->post('jumlah'));
		$this->form_validation->set_rules('pihak', 'Pihak', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('kontak', 'Kontak', 'trim|max_length[100]');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('jatuh_tempo', 'Jatuh tempo', 'trim');
		$this->form_validation->set_rules('jumlah', 'Jumlah', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[255]');
		$this->form_validation->set_rules('id', 'ID', 'trim|integer');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('hutang_piutang');
		}

		$id = (int) $this->input->post('id');
		$jenis = trim((string) $this->input->post('jenis', TRUE));
		if (!in_array($jenis, $this->jenis_sah, TRUE)) {
			$this->session->set_flashdata('error', 'Jenis harus hutang atau piutang.');
			redirect('hutang_piutang');
		}
		$tanggal = $this->_tanggal_post('tanggal');
		if ($tanggal === '' || $tanggal > date('Y-m-d', strtotime('+1 day'))) {
			$this->session->set_flashdata('error', 'Tanggal tidak valid atau melebihi hari ini.');
			redirect('hutang_piutang');
		}
		$jatuh_tempo = $this->_tanggal_post('jatuh_tempo');
		if (trim((string) $this->input->post('jatuh_tempo')) !== '' && $jatuh_tempo === '') {
			$this->session->set_flashdata('error', 'Jatuh tempo tidak valid.');
			redirect('hutang_piutang');
		}
		if ($jatuh_tempo !== '' && $jatuh_tempo < $tanggal) {
			$this->session->set_flashdata('error', 'Jatuh tempo tidak boleh sebelum tanggal.');
			redirect('hutang_piutang');
		}
		$jumlah = (int) $this->input->post('jumlah');
		if ($jumlah < 1 || $jumlah > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Jumlah harus angka bulat 1 sampai 999.999.999.999.');
			redirect('hutang_piutang');
		}

		$kontak = trim((string) $this->input->post('kontak', TRUE));
		$keterangan = trim((string) $this->input->post('keterangan', TRUE));
		$dibuat_oleh = (int) $this->session->userdata('staff_id');
		if ($dibuat_oleh < 1) {
			$dibuat_oleh = NULL;
		}
		$row = array(
			'jenis' => $jenis,
			'pihak' => trim((string) $this->input->post('pihak', TRUE)),
			'kontak' => $kontak === '' ? NULL : $kontak,
			'tanggal' => $tanggal,
			'jatuh_tempo' => $jatuh_tempo === '' ? NULL : $jatuh_tempo,
			'jumlah' => $jumlah,
			'keterangan' => $keterangan === '' ? NULL : $keterangan,
		);

		if ($id > 0) {
			$ada = $this->db->where('id', $id)->where('is_batal', 0)->get('hutang_piutang')->row();
			if (!$ada) {
				$this->session->set_flashdata('error', 'Data tidak ditemukan atau sudah dibatalkan.');
				redirect('hutang_piutang');
			}
			if ($this->_jumlah_bayar($id) > 0) {
				$this->session->set_flashdata('error', 'Data yang sudah punya pembayaran tidak bisa diubah.');
				redirect('hutang_piutang/detail/'.$id);
			}
			if ((string) $ada->jenis !== $jenis) {
				$row['kode'] = $this->_kode_unik($jenis === 'hutang' ? 'HT' : 'PT', $tanggal);
			}
			$this->db->where('id', $id)->update('hutang_piutang', $row);
			$this->session->set_flashdata('success', 'Data '.$ada->kode.' diperbarui.');
			redirect('hutang_piutang');
		}

		$row['kode'] = $this->_kode_unik($jenis === 'hutang' ? 'HT' : 'PT', $tanggal);
		$row['is_batal'] = 0;
		$row['dibuat_oleh'] = $dibuat_oleh;
		$row['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert('hutang_piutang', $row);
		if ($this->db->affected_rows() < 1) {
			$this->session->set_flashdata('error', 'Data gagal dicatat. Silakan coba lagi.');
		} else {
			$this->session->set_flashdata('success', ($jenis === 'hutang' ? 'Hutang ' : 'Piutang ').$row['kode'].' dicatat.');
		}
		redirect('hutang_piutang');
	}

	public function batal($id = 0)
	{
		if ($this->input->method() !== 'post') {
			redirect('hutang_piutang');
		}
		$id = (int) $id;
		$row = $this->db->where('id', $id)->where('is_batal', 0)->get('hutang_piutang')->row();
		if (!$row) {
			$this->session->set_flashdata('error', 'Data tidak ditemukan atau sudah dibatalkan.');
			redirect('hutang_piutang');
		}
		if ($this->_jumlah_bayar($id) > 0) {
			$this->session->set_flashdata('error', 'Data yang sudah punya pembayaran tidak bisa dibatalkan. Hapus pembayarannya lebih dulu.');
			redirect('hutang_piutang/detail/'.$id);
		}
		$this->db->where('id', $id)->update('hutang_piutang', array('is_batal' => 1));
		$this->session->set_flashdata('success', 'Data '.$row->kode.' dibatalkan.');
		redirect('hutang_piutang');
	}

	public function bayar($id = 0)
	{
		if ($this->input->method() !== 'post') {
			redirect('hutang_piutang');
		}
		$id = (int) $id;
		$_POST['jumlah'] = (string) rupiah_to_int($this->input->post('jumlah'));
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('jumlah', 'Jumlah', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('rekening_id', 'Rekening', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('hutang_piutang/detail/'.$id);
		}

		$tanggal = $this->_tanggal_post('tanggal');
		if ($tanggal === '' || $tanggal > date('Y-m-d', strtotime('+1 day'))) {
			$this->session->set_flashdata('error', 'Tanggal tidak valid atau melebihi hari ini.');
			redirect('hutang_piutang/detail/'.$id);
		}
		$jumlah = (int) $this->input->post('jumlah');
		if ($jumlah < 1 || $jumlah > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Jumlah harus angka bulat 1 sampai 999.999.999.999.');
			redirect('hutang_piutang/detail/'.$id);
		}
		$rekening_id = (int) $this->input->post('rekening_id');
		$keterangan = trim((string) $this->input->post('keterangan', TRUE));
		$dibuat_oleh = (int) $this->session->userdata('staff_id');
		if ($dibuat_oleh < 1) {
			$dibuat_oleh = NULL;
		}

		$this->db->trans_begin();

		// Kunci baris induk: dua pembayaran bersamaan tidak bisa melampaui sisa.
		$hp = $this->db->query('SELECT * FROM hutang_piutang WHERE id = ? AND is_batal = 0 FOR UPDATE', array($id))->row();
		if (!$hp) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Data tidak ditemukan atau sudah dibatalkan.');
			redirect('hutang_piutang');
		}
		$terbayar = $this->_jumlah_bayar($id, TRUE);
		$sisa = (int) $hp->jumlah - $terbayar;
		if ($jumlah > $sisa) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Jumlah melebihi sisa. Sisa '.$hp->kode.' adalah '.rupiah(max(0, $sisa)).'.');
			redirect('hutang_piutang/detail/'.$id);
		}

		$this->db->insert('pembayaran_hp', array(
			'hp_id' => $id,
			'tanggal' => $tanggal,
			'jumlah' => $jumlah,
			'rekening_id' => $rekening_id,
			'keterangan' => $keterangan === '' ? NULL : $keterangan,
			'dibuat_oleh' => $dibuat_oleh,
			'created_at' => date('Y-m-d H:i:s'),
		));
		$bayar_id = (int) $this->db->insert_id();

		$ket = $this->_potong(($hp->jenis === 'hutang' ? 'Pembayaran hutang ' : 'Penerimaan piutang ').$hp->kode.' - '.$hp->pihak.($keterangan === '' ? '' : ' ('.$keterangan.')'), 255);
		if ((string) $hp->jenis === 'hutang') {
			$kas = $this->kas_model->catat_keluar($rekening_id, $jumlah, $tanggal, 'hutang', $bayar_id, $ket);
		} else {
			$kas = $this->kas_model->catat_masuk($rekening_id, $jumlah, $tanggal, 'piutang', $bayar_id, $ket);
		}
		if (!$kas[0]) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Pembayaran ditolak: '.$kas[1]);
			redirect('hutang_piutang/detail/'.$id);
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Pembayaran gagal dicatat. Silakan coba lagi.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Pembayaran '.rupiah($jumlah).' untuk '.$hp->kode.' dicatat.');
		}
		redirect('hutang_piutang/detail/'.$id);
	}

	public function hapus_bayar($id = 0)
	{
		if ($this->input->method() !== 'post') {
			redirect('hutang_piutang');
		}
		$id = (int) $id;
		$this->db->trans_begin();
		$p = $this->db->query('SELECT * FROM pembayaran_hp WHERE id = ? FOR UPDATE', array($id))->row();
		if (!$p) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Pembayaran tidak ditemukan.');
			redirect('hutang_piutang');
		}
		$hp = $this->db->query('SELECT * FROM hutang_piutang WHERE id = ? FOR UPDATE', array((int) $p->hp_id))->row();
		if (!$hp) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Data induk pembayaran tidak ditemukan.');
			redirect('hutang_piutang');
		}

		// Menghapus penerimaan piutang mengurangi saldo: tolak bila jadi negatif.
		if ((string) $hp->jenis === 'piutang') {
			$rek = $this->_rekening_terkunci((int) $p->rekening_id);
			if (!$rek) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Rekening pembayaran tidak ditemukan.');
				redirect('hutang_piutang/detail/'.(int) $p->hp_id);
			}
			if ($rek->saldo - (int) $p->jumlah < 0) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Penerimaan tidak bisa dihapus: saldo rekening '.$rek->nama.' akan negatif. Tersedia '.rupiah($rek->saldo).'.');
				redirect('hutang_piutang/detail/'.(int) $p->hp_id);
			}
		}

		$this->db->where('sumber', (string) $hp->jenis)->where('ref_id', $id)->delete('mutasi_rekening');
		$this->db->where('id', $id)->delete('pembayaran_hp');
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Pembayaran gagal dihapus. Silakan coba lagi.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Pembayaran dihapus. Status dan saldo sudah dipulihkan.');
		}
		redirect('hutang_piutang/detail/'.(int) $p->hp_id);
	}

	/** Status dihitung dari total pembayaran, bukan input klien. */
	protected function _status($row)
	{
		$jumlah = (int) $row->jumlah;
		$terbayar = (int) $row->terbayar;
		if ($jumlah > 0 && $terbayar >= $jumlah) {
			return 'lunas';
		}
		$status = $terbayar <= 0 ? 'belum' : 'sebagian';
		if (!empty($row->jatuh_tempo) && (string) $row->jatuh_tempo < date('Y-m-d')) {
			return 'lewat';
		}
		return $status;
	}

	/** Jumlah pembayaran (count) atau total nilai bila $sum = TRUE. */
	protected function _jumlah_bayar($hp_id, $sum = FALSE)
	{
		$row = $this->db->select($sum ? 'COALESCE(SUM(jumlah), 0) AS n' : 'COUNT(*) AS n', FALSE)
			->from('pembayaran_hp')->where('hp_id', (int) $hp_id)->get()->row();
		return $row ? (int) $row->n : 0;
	}

	protected function _rekening_terkunci($id)
	{
		$row = $this->db->query('SELECT id, nama, saldo_awal FROM rekening_bank WHERE id = ? FOR UPDATE', array((int) $id))->row();
		if (!$row) {
			return NULL;
		}
		$net = $this->db->select("COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END), 0) AS net", FALSE)
			->from('mutasi_rekening')->where('rekening_id', (int) $id)->get()->row();
		$row->saldo = (int) $row->saldo_awal + ($net ? (int) $net->net : 0);
		return $row;
	}

	protected function _kode_unik($prefix, $tanggal)
	{
		$ymd = date('ymd', strtotime($tanggal));
		do {
			$kode = $prefix.'-'.$ymd.'-'.strtoupper(random_string('numeric', 4));
		} while ($this->db->where('kode', $kode)->count_all_results('hutang_piutang') > 0);
		return $kode;
	}

	protected function _tanggal_post($key)
	{
		$val = trim((string) $this->input->post($key, TRUE));
		$dt = DateTime::createFromFormat('Y-m-d', $val);
		if (!$dt || $dt->format('Y-m-d') !== $val) {
			return '';
		}
		return $val;
	}

	protected function _potong($teks, $maks)
	{
		$teks = (string) $teks;
		return function_exists('mb_substr') ? mb_substr($teks, 0, (int) $maks, 'UTF-8') : substr($teks, 0, (int) $maks);
	}

	protected function _base_data()
	{
		return array(
			'flash' => $this->session->flashdata('success'),
			'error' => $this->session->flashdata('error'),
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash(),
		);
	}

	protected function _pastikan_tabel()
	{
		foreach (array('hutang_piutang', 'pembayaran_hp') as $tabel) {
			if (!$this->db->table_exists($tabel)) {
				show_error('Tabel <strong>'.$tabel.'</strong> belum tersedia. Jalankan migration <strong>019_hutang_piutang.sql</strong> terlebih dahulu.', 500, 'Hutang & Piutang belum siap');
			}
		}
	}
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Keuangan dasar: rekening bank/kas, kategori biaya, biaya, dan aset tetap.
 * Izin: keuangan.manage (admin, manager).
 * Aturan: seluruh aksi tulis hanya POST + CSRF. Rekening dan kategori hanya
 * bisa dinonaktifkan. Biaya tidak bisa diubah jumlahnya; koreksi = hapus lalu catat ulang.
 */
class Keuangan extends CI_Controller {

	protected $jenis_rekening = array('kas', 'bank');
	protected $jenis_biaya = array('tetap', 'variabel');
	protected $pos_biaya = array('umum', 'sales', 'marketing', 'produksi', 'bahan_baku');
	protected $kategori_aset = array('peralatan', 'elektronik', 'kendaraan', 'bangunan', 'furnitur', 'lainnya');
	protected $kondisi_aset = array('baik', 'rusak_ringan', 'rusak_berat');
	protected $batas_rupiah = 999999999999;

	public function __construct()
	{
		parent::__construct();
		require_permission('keuangan.manage');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data();
		$data['tab_active'] = 'rekening';
		$data['title'] = 'Keuangan - '.site('name');
		$data['rekening'] = $this->db->order_by('is_active', 'DESC')->order_by('nama', 'ASC')->get('rekening_bank')->result();
		$data['edit_rekening'] = NULL;
		$edit = (int) $this->input->get('edit');
		if ($edit > 0) {
			$data['edit_rekening'] = $this->db->where('id', $edit)->get('rekening_bank')->row();
		}
		$kas = 0;
		$bank = 0;
		foreach ($data['rekening'] as $r) {
			if ((int) $r->is_active !== 1) {
				continue;
			}
			if ((string) $r->jenis === 'kas') {
				$kas += (int) $r->saldo_awal;
			} else {
				$bank += (int) $r->saldo_awal;
			}
		}
		$data['total_kas'] = $kas;
		$data['total_bank'] = $bank;
		$this->load->view('keuangan/index', $data);
	}

	public function biaya()
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data();
		$data['tab_active'] = 'biaya';
		$data['title'] = 'Biaya - '.site('name');

		$jenis = trim((string) $this->input->get('jenis', TRUE));
		if (!in_array($jenis, $this->jenis_biaya, TRUE)) {
			$jenis = '';
		}
		$dari = $this->_tanggal_get('dari');
		$sampai = $this->_tanggal_get('sampai');
		if ($dari === '' && $sampai === '') {
			$dari = date('Y-m-01');
			$sampai = date('Y-m-d');
		}

		$this->db->select('b.*, k.nama AS kategori_nama, k.jenis AS kategori_jenis, k.pos AS kategori_pos, r.nama AS rekening_nama')
			->from('biaya b')
			->join('kategori_biaya k', 'k.id = b.kategori_id', 'left')
			->join('rekening_bank r', 'r.id = b.rekening_id', 'left');
		if ($dari !== '') {
			$this->db->where('b.tanggal >=', $dari);
		}
		if ($sampai !== '') {
			$this->db->where('b.tanggal <=', $sampai);
		}
		if ($jenis !== '') {
			$this->db->where('k.jenis', $jenis);
		}
		$data['rows'] = $this->db->order_by('b.tanggal', 'DESC')->order_by('b.id', 'DESC')->get()->result();

		$total_tetap = 0;
		$total_variabel = 0;
		foreach ($data['rows'] as $row) {
			if ((string) $row->kategori_jenis === 'tetap') {
				$total_tetap += (int) $row->jumlah;
			} else {
				$total_variabel += (int) $row->jumlah;
			}
		}
		$data['total_tetap'] = $total_tetap;
		$data['total_variabel'] = $total_variabel;
		$data['total_periode'] = $total_tetap + $total_variabel;
		$data['filter_jenis'] = $jenis;
		$data['filter_dari'] = $dari;
		$data['filter_sampai'] = $sampai;
		$data['kategori'] = $this->db->order_by('is_active', 'DESC')->order_by('nama', 'ASC')->get('kategori_biaya')->result();
		$data['kategori_aktif'] = $this->db->select('id,nama,jenis,pos')->from('kategori_biaya')->where('is_active', 1)->order_by('nama', 'ASC')->get()->result();
		$data['rekening_aktif'] = $this->db->select('id,nama,jenis')->from('rekening_bank')->where('is_active', 1)->order_by('nama', 'ASC')->get()->result();
		$data['edit_kategori'] = NULL;
		$edit = (int) $this->input->get('edit_kategori');
		if ($edit > 0) {
			$data['edit_kategori'] = $this->db->where('id', $edit)->get('kategori_biaya')->row();
		}
		$this->load->view('keuangan/biaya', $data);
	}

	public function aset()
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data();
		$data['tab_active'] = 'aset';
		$data['title'] = 'Aset - '.site('name');

		$rows = $this->db->order_by('is_active', 'DESC')->order_by('tanggal_perolehan', 'ASC')->get('aset')->result();
		$total_buku = 0;
		$total_perolehan = 0;
		$items = array();
		foreach ($rows as $r) {
			$susut = $this->_susut_bulanan((int) $r->nilai_perolehan, (int) $r->nilai_sisa, (int) $r->umur_bulan);
			$bulan = $this->_bulan_berlalu($r->tanggal_perolehan);
			$buku = max((int) $r->nilai_sisa, (int) $r->nilai_perolehan - ($susut * $bulan));
			$items[] = array(
				'row' => $r,
				'susut_bulan' => $susut,
				'bulan' => $bulan,
				'nilai_buku' => $buku,
			);
			if ((int) $r->is_active === 1) {
				$total_buku += $buku;
				$total_perolehan += (int) $r->nilai_perolehan;
			}
		}
		$data['items'] = $items;
		$data['edit_aset'] = NULL;
		$edit = (int) $this->input->get('edit');
		if ($edit > 0) {
			$data['edit_aset'] = $this->db->where('id', $edit)->get('aset')->row();
		}

		$kas_bank = $this->db->select('COALESCE(SUM(saldo_awal),0) AS total', FALSE)
			->from('rekening_bank')->where('is_active', 1)->get()->row();
		$persediaan = 0;
		if ($this->db->table_exists('products')) {
			$this->load->model('Product_model');
			$stok = $this->Product_model->inventory_value_stats(1);
			$persediaan = isset($stok['total_nilai_stok']) ? (int) round($stok['total_nilai_stok']) : 0;
		}
		$data['ringkasan'] = array(
			'kas_bank' => $kas_bank ? (int) $kas_bank->total : 0,
			'persediaan' => $persediaan,
			'aset_tetap' => $total_buku,
			'aset_perolehan' => $total_perolehan,
		);
		$data['ringkasan']['total'] = $data['ringkasan']['kas_bank'] + $persediaan + $total_buku;
		$this->load->view('keuangan/aset', $data);
	}

	public function simpan_rekening()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan');
		}
		$this->form_validation->set_rules('nama', 'Nama rekening', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('jenis', 'Jenis', 'trim|required|in_list[kas,bank]');
		$this->form_validation->set_rules('bank', 'Bank', 'trim|max_length[60]');
		$this->form_validation->set_rules('no_rekening', 'Nomor rekening', 'trim|max_length[40]');
		$this->form_validation->set_rules('atas_nama', 'Atas nama', 'trim|max_length[100]');
		$this->form_validation->set_rules('saldo_awal', 'Saldo awal', 'trim|required|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('id', 'ID', 'trim|integer');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan');
		}

		$id = (int) $this->input->post('id');
		$nama = trim((string) $this->input->post('nama', TRUE));
		$jenis = trim((string) $this->input->post('jenis', TRUE));
		$saldo = (int) $this->input->post('saldo_awal');
		if ($saldo < 0 || $saldo > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Saldo awal harus angka bulat 0 sampai 999.999.999.999.');
			redirect('keuangan');
		}
		if (!$this->_nama_unik('rekening_bank', $nama, $id)) {
			$this->session->set_flashdata('error', 'Nama rekening sudah ada.');
			redirect('keuangan');
		}

		$bank = trim((string) $this->input->post('bank', TRUE));
		$no_rekening = trim((string) $this->input->post('no_rekening', TRUE));
		$atas_nama = trim((string) $this->input->post('atas_nama', TRUE));
		$row = array(
			'nama' => $nama,
			'jenis' => $jenis,
			'bank' => $jenis === 'bank' && $bank !== '' ? $bank : NULL,
			'no_rekening' => $jenis === 'bank' && $no_rekening !== '' ? $no_rekening : NULL,
			'atas_nama' => $jenis === 'bank' && $atas_nama !== '' ? $atas_nama : NULL,
			'saldo_awal' => $saldo,
			'is_active' => $this->input->post('is_active') ? 1 : 0,
		);

		if ($id > 0) {
			$ada = $this->db->where('id', $id)->count_all_results('rekening_bank');
			if ($ada < 1) { show_404(); return; }
			$this->db->where('id', $id)->update('rekening_bank', $row);
			$this->session->set_flashdata('success', 'Rekening diperbarui.');
		} else {
			$row['created_at'] = date('Y-m-d H:i:s');
			$this->db->insert('rekening_bank', $row);
			$this->session->set_flashdata('success', 'Rekening ditambahkan.');
		}
		redirect('keuangan');
	}

	public function nonaktif_rekening($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('keuangan'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('rekening_bank')->row();
		if (!$row) { redirect('keuangan'); }
		if ((int) $row->is_active === 1) {
			$aktif = $this->db->where('is_active', 1)->count_all_results('rekening_bank');
			if ($aktif <= 1) {
				$this->session->set_flashdata('error', 'Minimal satu rekening harus tetap aktif.');
				redirect('keuangan');
			}
		}
		$this->db->where('id', $id)->update('rekening_bank', array('is_active' => $row->is_active ? 0 : 1));
		$this->session->set_flashdata('success', $row->is_active ? 'Rekening dinonaktifkan.' : 'Rekening diaktifkan.');
		redirect('keuangan');
	}

	public function simpan_kategori()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/biaya');
		}
		$this->form_validation->set_rules('nama', 'Nama kategori', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('jenis', 'Jenis', 'trim|required|in_list[tetap,variabel]');
		$this->form_validation->set_rules('pos', 'Pos', 'trim|required|in_list[umum,sales,marketing,produksi,bahan_baku]');
		$this->form_validation->set_rules('id', 'ID', 'trim|integer');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan/biaya');
		}

		$id = (int) $this->input->post('id');
		$nama = trim((string) $this->input->post('nama', TRUE));
		if (!$this->_nama_unik('kategori_biaya', $nama, $id)) {
			$this->session->set_flashdata('error', 'Nama kategori sudah ada.');
			redirect('keuangan/biaya');
		}
		$row = array(
			'nama' => $nama,
			'jenis' => trim((string) $this->input->post('jenis', TRUE)),
			'pos' => trim((string) $this->input->post('pos', TRUE)),
			'is_active' => $this->input->post('is_active') ? 1 : 0,
		);

		if ($id > 0) {
			$ada = $this->db->where('id', $id)->count_all_results('kategori_biaya');
			if ($ada < 1) { show_404(); return; }
			$this->db->where('id', $id)->update('kategori_biaya', $row);
			$this->session->set_flashdata('success', 'Kategori biaya diperbarui.');
		} else {
			$this->db->insert('kategori_biaya', $row);
			$this->session->set_flashdata('success', 'Kategori biaya ditambahkan.');
		}
		redirect('keuangan/biaya');
	}

	public function nonaktif_kategori($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('keuangan/biaya'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('kategori_biaya')->row();
		if (!$row) { redirect('keuangan/biaya'); }
		$this->db->where('id', $id)->update('kategori_biaya', array('is_active' => $row->is_active ? 0 : 1));
		$this->session->set_flashdata('success', $row->is_active ? 'Kategori dinonaktifkan.' : 'Kategori diaktifkan.');
		redirect('keuangan/biaya');
	}

	public function catat_biaya()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/biaya');
		}
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('kategori_id', 'Kategori', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('jumlah', 'Jumlah', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('rekening_id', 'Rekening', 'trim|integer');
		$this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan/biaya');
		}

		$tanggal = $this->_tanggal_get_post('tanggal');
		if ($tanggal === '') {
			$this->session->set_flashdata('error', 'Tanggal tidak valid.');
			redirect('keuangan/biaya');
		}
		$jumlah = (int) $this->input->post('jumlah');
		if ($jumlah < 1 || $jumlah > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Jumlah harus angka bulat 1 sampai 999.999.999.999.');
			redirect('keuangan/biaya');
		}

		$kategori_id = (int) $this->input->post('kategori_id');
		$kategori = $this->db->select('id,is_active')->from('kategori_biaya')->where('id', $kategori_id)->get()->row();
		if (!$kategori || (int) $kategori->is_active !== 1) {
			$this->session->set_flashdata('error', 'Kategori biaya tidak valid atau tidak aktif.');
			redirect('keuangan/biaya');
		}

		$rekening_id = (int) $this->input->post('rekening_id');
		if ($rekening_id > 0) {
			$rek = $this->db->where('id', $rekening_id)->count_all_results('rekening_bank');
			if ($rek < 1) {
				$this->session->set_flashdata('error', 'Rekening tidak valid.');
				redirect('keuangan/biaya');
			}
		} else {
			$rekening_id = NULL;
		}

		$catatan = trim((string) $this->input->post('catatan', TRUE));
		$dibuat_oleh = (int) $this->session->userdata('staff_id');
		if ($dibuat_oleh < 1) {
			$dibuat_oleh = NULL;
		}

		$kode = $this->_kode_unik('BY', $tanggal, 'biaya');
		$this->db->insert('biaya', array(
			'kode' => $kode,
			'tanggal' => $tanggal,
			'kategori_id' => $kategori_id,
			'jumlah' => $jumlah,
			'rekening_id' => $rekening_id,
			'catatan' => $catatan === '' ? NULL : $catatan,
			'dibuat_oleh' => $dibuat_oleh,
			'created_at' => date('Y-m-d H:i:s'),
		));
		$this->session->set_flashdata('success', 'Biaya '.$kode.' dicatat.');
		redirect('keuangan/biaya');
	}

	public function hapus_biaya($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('keuangan/biaya'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('biaya')->row();
		if (!$row) { redirect('keuangan/biaya'); }
		$this->db->where('id', $id)->delete('biaya');
		$this->session->set_flashdata('success', 'Biaya '.$row->kode.' dihapus. Silakan catat ulang bila perlu koreksi.');
		redirect('keuangan/biaya');
	}

	public function simpan_aset()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/aset');
		}
		$this->form_validation->set_rules('nama', 'Nama aset', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('kategori', 'Kategori', 'trim|required|in_list[peralatan,elektronik,kendaraan,bangunan,furnitur,lainnya]');
		$this->form_validation->set_rules('tanggal_perolehan', 'Tanggal perolehan', 'trim|required');
		$this->form_validation->set_rules('nilai_perolehan', 'Nilai perolehan', 'trim|required|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('umur_bulan', 'Umur (bulan)', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('nilai_sisa', 'Nilai sisa', 'trim|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('lokasi', 'Lokasi', 'trim|max_length[100]');
		$this->form_validation->set_rules('kondisi', 'Kondisi', 'trim|required|in_list[baik,rusak_ringan,rusak_berat]');
		$this->form_validation->set_rules('id', 'ID', 'trim|integer');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan/aset');
		}

		$id = (int) $this->input->post('id');
		$tanggal = $this->_tanggal_get_post('tanggal_perolehan');
		if ($tanggal === '' || $tanggal > date('Y-m-d')) {
			$this->session->set_flashdata('error', 'Tanggal perolehan tidak valid atau melebihi hari ini.');
			redirect('keuangan/aset');
		}
		$nilai = (int) $this->input->post('nilai_perolehan');
		$sisa = (int) $this->input->post('nilai_sisa');
		$umur = (int) $this->input->post('umur_bulan');
		if ($nilai < 0 || $nilai > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Nilai perolehan harus 0 sampai 999.999.999.999.');
			redirect('keuangan/aset');
		}
		if ($sisa < 0 || $sisa > $nilai) {
			$this->session->set_flashdata('error', 'Nilai sisa tidak boleh negatif atau melebihi nilai perolehan.');
			redirect('keuangan/aset');
		}
		if ($umur < 1 || $umur > 600) {
			$this->session->set_flashdata('error', 'Umur ekonomis harus 1 sampai 600 bulan.');
			redirect('keuangan/aset');
		}

		$lokasi = trim((string) $this->input->post('lokasi', TRUE));
		$row = array(
			'nama' => trim((string) $this->input->post('nama', TRUE)),
			'kategori' => trim((string) $this->input->post('kategori', TRUE)),
			'tanggal_perolehan' => $tanggal,
			'nilai_perolehan' => $nilai,
			'umur_bulan' => $umur,
			'nilai_sisa' => $sisa,
			'lokasi' => $lokasi === '' ? NULL : $lokasi,
			'kondisi' => trim((string) $this->input->post('kondisi', TRUE)),
			'is_active' => $this->input->post('is_active') ? 1 : 0,
		);

		if ($id > 0) {
			$ada = $this->db->where('id', $id)->get('aset')->row();
			if (!$ada) { show_404(); return; }
			$this->db->where('id', $id)->update('aset', $row);
			$this->session->set_flashdata('success', 'Aset diperbarui.');
		} else {
			$row['kode'] = $this->_kode_unik('AS', $tanggal, 'aset');
			$this->db->insert('aset', $row);
			$this->session->set_flashdata('success', 'Aset ditambahkan.');
		}
		redirect('keuangan/aset');
	}

	public function nonaktif_aset($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('keuangan/aset'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('aset')->row();
		if (!$row) { redirect('keuangan/aset'); }
		$this->db->where('id', $id)->update('aset', array('is_active' => $row->is_active ? 0 : 1));
		$this->session->set_flashdata('success', $row->is_active ? 'Aset dinonaktifkan.' : 'Aset diaktifkan.');
		redirect('keuangan/aset');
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
		foreach (array('rekening_bank', 'kategori_biaya', 'biaya', 'aset') as $tabel) {
			if (!$this->db->table_exists($tabel)) {
				show_error('Tabel <strong>'.$tabel.'</strong> belum tersedia. Jalankan migration <strong>017_keuangan_dasar.sql</strong> terlebih dahulu.', 500, 'Keuangan belum siap');
			}
		}
	}

	protected function _nama_unik($tabel, $nama, $id)
	{
		$q = $this->db->where('nama', $nama);
		if ($id > 0) {
			$q->where('id !=', $id);
		}
		return $q->count_all_results($tabel) < 1;
	}

	protected function _tanggal_get($key)
	{
		$val = trim((string) $this->input->get($key, TRUE));
		$dt = DateTime::createFromFormat('Y-m-d', $val);
		if (!$dt || $dt->format('Y-m-d') !== $val) {
			return '';
		}
		return $val;
	}

	protected function _tanggal_get_post($key)
	{
		$val = trim((string) $this->input->post($key, TRUE));
		$dt = DateTime::createFromFormat('Y-m-d', $val);
		if (!$dt || $dt->format('Y-m-d') !== $val) {
			return '';
		}
		return $val;
	}

	protected function _kode_unik($prefix, $tanggal, $tabel)
	{
		$ymd = date('ymd', strtotime($tanggal));
		do {
			$kode = $prefix.'-'.$ymd.'-'.strtoupper(random_string('numeric', 4));
		} while ($this->db->where('kode', $kode)->count_all_results($tabel) > 0);
		return $kode;
	}

	protected function _susut_bulanan($perolehan, $sisa, $umur)
	{
		$umur = max(1, (int) $umur);
		$dasar = max(0, (int) $perolehan - (int) $sisa);
		return (int) round($dasar / $umur);
	}

	protected function _bulan_berlalu($tanggal)
	{
		$mulai = new DateTime($tanggal);
		$kini = new DateTime(date('Y-m-d'));
		if ($kini < $mulai) {
			return 0;
		}
		$selisih = $mulai->diff($kini);
		return ($selisih->y * 12) + $selisih->m;
	}
}

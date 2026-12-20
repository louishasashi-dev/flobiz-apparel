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
	protected $metode_bayar = array('kasir', 'cod', 'qris', 'transfer', '*');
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
		$data['rekening'] = $this->_ringkas_rekening();
		$data['edit_rekening'] = NULL;
		$data['edit_rekening_bermutasi'] = FALSE;
		$edit = (int) $this->input->get('edit');
		if ($edit > 0) {
			$data['edit_rekening'] = $this->db->where('id', $edit)->get('rekening_bank')->row();
			$data['edit_rekening_bermutasi'] = $this->db->where('rekening_id', $edit)->count_all_results('mutasi_rekening') > 0;
		}
		$kas = 0;
		$bank = 0;
		foreach ($data['rekening'] as $r) {
			if ((int) $r->is_active !== 1) {
				continue;
			}
			if ((string) $r->jenis === 'kas') {
				$kas += (int) $r->saldo_berjalan;
			} else {
				$bank += (int) $r->saldo_berjalan;
			}
		}
		$data['total_kas'] = $kas;
		$data['total_bank'] = $bank;

		// Pemetaan metode bayar penjualan ke rekening (opsional bila 020 belum jalan).
		$data['rekening_metode_ada'] = $this->db->table_exists('rekening_metode');
		$data['metode_map'] = array();
		if ($data['rekening_metode_ada']) {
			$rows = $this->db->get('rekening_metode')->result();
			foreach ($rows as $m) {
				$data['metode_map'][(string) $m->metode] = (int) $m->rekening_id;
			}
		}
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
		$data['template_siap'] = $this->db->table_exists('template_biaya');
		$data['template'] = $data['template_siap'] ? $this->db->select("t.*, k.nama AS kategori_nama, r.nama AS rekening_nama,
			EXISTS(SELECT 1 FROM biaya b WHERE b.kategori_id = t.kategori_id AND b.jumlah = t.jumlah
			AND b.tanggal >= '".date('Y-m-01')."' AND b.tanggal <= '".date('Y-m-t')."') AS bulan_ini", FALSE)
			->from('template_biaya t')
			->join('kategori_biaya k', 'k.id = t.kategori_id', 'left')
			->join('rekening_bank r', 'r.id = t.rekening_id', 'left')
			->order_by('t.nama', 'ASC')->get()->result() : array();
		$data['edit_kategori'] = NULL;
		$edit = (int) $this->input->get('edit_kategori');
		if ($edit > 0) {
			$data['edit_kategori'] = $this->db->where('id', $edit)->get('kategori_biaya')->row();
		}
		$this->load->view('keuangan/biaya', $data);
	}

	public function mutasi()
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data();
		$data['tab_active'] = 'mutasi';
		$data['title'] = 'Mutasi - '.site('name');

		$rekening_id = (int) $this->input->get('rekening_id');
		$jenis = trim((string) $this->input->get('jenis', TRUE));
		if (!in_array($jenis, array('masuk', 'keluar'), TRUE)) {
			$jenis = '';
		}
		$dari = $this->_tanggal_get('dari');
		$sampai = $this->_tanggal_get('sampai');
		if ($dari === '' && $sampai === '') {
			$dari = date('Y-m-01');
			$sampai = date('Y-m-d');
		}

		$data['rekening_semua'] = $this->db->select('id,nama,jenis,saldo_awal,is_active')
			->from('rekening_bank')->order_by('is_active', 'DESC')->order_by('nama', 'ASC')->get()->result();
		$data['rekening_aktif'] = $this->db->select('id,nama,jenis')
			->from('rekening_bank')->where('is_active', 1)->order_by('nama', 'ASC')->get()->result();

		// Saldo berjalan dihitung dari seluruh mutasi sampai batas akhir filter,
		// bukan hanya baris yang tampil, agar saldo setelah tiap baris tetap benar.
		$saldo = array();
		foreach ($data['rekening_semua'] as $r) {
			$saldo[(int) $r->id] = (int) $r->saldo_awal;
		}

		$this->db->select('m.*, r.nama AS rekening_nama, r.jenis AS rekening_jenis')
			->from('mutasi_rekening m')
			->join('rekening_bank r', 'r.id = m.rekening_id', 'left');
		if ($rekening_id > 0) {
			$this->db->where('m.rekening_id', $rekening_id);
		}
		if ($sampai !== '') {
			$this->db->where('m.tanggal <=', $sampai);
		}
		$semua = $this->db->order_by('m.rekening_id', 'ASC')->order_by('m.tanggal', 'ASC')->order_by('m.id', 'ASC')->get()->result();

		$rows = array();
		$total_masuk = 0;
		$total_keluar = 0;
		foreach ($semua as $m) {
			$rid = (int) $m->rekening_id;
			if (!isset($saldo[$rid])) {
				$saldo[$rid] = 0;
			}
			$saldo[$rid] += $m->jenis === 'masuk' ? (int) $m->jumlah : -(int) $m->jumlah;
			$m->saldo_after = $saldo[$rid];
			if ($dari !== '' && $m->tanggal < $dari) {
				continue;
			}
			if ($jenis !== '' && (string) $m->jenis !== $jenis) {
				continue;
			}
			if ($m->jenis === 'masuk') {
				$total_masuk += (int) $m->jumlah;
			} else {
				$total_keluar += (int) $m->jumlah;
			}
			$rows[] = $m;
		}

		$data['rows'] = array_reverse($rows);
		$data['total_masuk'] = $total_masuk;
		$data['total_keluar'] = $total_keluar;
		$data['selisih_periode'] = $total_masuk - $total_keluar;
		$data['filter_rekening'] = $rekening_id;
		$data['filter_jenis'] = $jenis;
		$data['filter_dari'] = $dari;
		$data['filter_sampai'] = $sampai;

		// Peringatan: pesanan selesai yang belum punya mutasi penjualan.
		$data['penjualan_tertinggal'] = 0;
		if ($this->db->table_exists('rekening_metode')) {
			$row = $this->db->query(
				"SELECT COUNT(*) AS n FROM orders o
				 LEFT JOIN mutasi_rekening m ON m.sumber = 'penjualan' AND m.ref_id = o.id
				 WHERE o.status = 'selesai' AND m.id IS NULL"
			)->row();
			$data['penjualan_tertinggal'] = $row ? (int) $row->n : 0;
		}
		$this->load->view('keuangan/mutasi', $data);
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

		$kas_bank_total = 0;
		foreach ($this->_ringkas_rekening(TRUE) as $r) {
			$kas_bank_total += (int) $r->saldo_berjalan;
		}
		$persediaan = 0;
		if ($this->db->table_exists('products')) {
			$this->load->model('Product_model');
			$stok = $this->Product_model->inventory_value_stats(1);
			$persediaan = isset($stok['total_nilai_stok']) ? (int) round($stok['total_nilai_stok']) : 0;
		}
		// Piutang dan hutang aktif (opsional bila migration 019 belum jalan).
		$piutang_sisa = 0;
		$hutang_sisa = 0;
		if ($this->db->table_exists('hutang_piutang') && $this->db->table_exists('pembayaran_hp')) {
			foreach (array('piutang', 'hutang') as $jenis_hp) {
				$hp = $this->db->query(
					"SELECT COALESCE(SUM(h.jumlah), 0) - COALESCE(SUM(b.total), 0) AS sisa
					 FROM hutang_piutang h
					 LEFT JOIN (SELECT hp_id, SUM(jumlah) AS total FROM pembayaran_hp GROUP BY hp_id) b ON b.hp_id = h.id
					 WHERE h.is_batal = 0 AND h.jenis = ?",
					array($jenis_hp)
				)->row();
				$nilai = $hp ? max(0, (int) $hp->sisa) : 0;
				if ($jenis_hp === 'piutang') {
					$piutang_sisa = $nilai;
				} else {
					$hutang_sisa = $nilai;
				}
			}
		}
		$data['ringkasan'] = array(
			'kas_bank' => $kas_bank_total,
			'persediaan' => $persediaan,
			'aset_tetap' => $total_buku,
			'aset_perolehan' => $total_perolehan,
			'piutang' => $piutang_sisa,
			'hutang' => $hutang_sisa,
		);
		$data['ringkasan']['total'] = $data['ringkasan']['kas_bank'] + $persediaan + $total_buku + $piutang_sisa;
		$data['ringkasan']['posisi_bersih'] = $data['ringkasan']['total'] - $hutang_sisa;
		$this->load->view('keuangan/aset', $data);
	}

	public function anggaran()
	{
		$this->_pastikan_tabel();
		$this->load->model('anggaran_model');
		if (!$this->anggaran_model->siap()) {
			show_error('Tabel <strong>anggaran_utama</strong> / <strong>anggaran_pos</strong> belum tersedia. Jalankan migration <strong>023_anggaran_v2.sql</strong> terlebih dahulu.', 500, 'Anggaran belum siap');
		}
		$data = $this->_base_data();
		$data['tab_active'] = 'anggaran';
		$data['title'] = 'Anggaran - '.site('name');
		$periode = trim((string) $this->input->get('periode', TRUE));
		if (!$this->anggaran_model->periode_valid($periode)) {
			$periode = date('Y-m');
		}
		$data['periode'] = $periode;
		$data['hitung'] = $this->anggaran_model->hitung($periode);
		$data['realisasi'] = $this->anggaran_model->realisasi($periode);
		$data['kampanye'] = $this->anggaran_model->realisasi_kampanye($periode);
		$this->load->view('keuangan/anggaran', $data);
	}

	public function simpan_anggaran_utama()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/anggaran');
		}
		$this->load->model('anggaran_model');
		$periode = trim((string) $this->input->post('periode', TRUE));
		if (!$this->anggaran_model->periode_valid($periode)) {
			$this->session->set_flashdata('error', 'Periode anggaran tidak valid (format YYYY-MM).');
			redirect('keuangan/anggaran');
		}
		$post = $this->input->post(NULL, TRUE);
		if (is_array($post) && isset($post['jumlah']) && is_array($post['jumlah'])) {
			foreach ($post['jumlah'] as $k => $v) { $post['jumlah'][$k] = (string) rupiah_to_int($v); }
		}
		list($ok, $pesan) = $this->anggaran_model->simpan($periode, is_array($post) ? $post : array());
		$this->session->set_flashdata($ok ? 'success' : 'error', $pesan);
		redirect('keuangan/anggaran?periode='.rawurlencode($periode));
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
		$this->form_validation->set_rules('saldo_awal', 'Saldo awal', 'trim|required');
		$this->form_validation->set_rules('id', 'ID', 'trim|integer');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan');
		}

		$id = (int) $this->input->post('id');
		$nama = trim((string) $this->input->post('nama', TRUE));
		$jenis = trim((string) $this->input->post('jenis', TRUE));
		$saldo = rupiah_to_int($this->input->post('saldo_awal'));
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
			$lama = $this->db->where('id', $id)->get('rekening_bank')->row();
			if (!$lama) { show_404(); return; }
			$bermutasi = $this->db->where('rekening_id', $id)->count_all_results('mutasi_rekening') > 0;
			if ($bermutasi && $saldo !== (int) $lama->saldo_awal) {
				$this->session->set_flashdata('error', 'Saldo awal tidak bisa diubah karena rekening sudah memiliki mutasi.');
				redirect('keuangan');
			}
			if ((int) $lama->is_active === 1 && (int) $row['is_active'] === 0) {
				$saldo_kini = $bermutasi ? $this->_saldo_berjalan($id) : $saldo;
				if ($saldo_kini !== 0) {
					$this->session->set_flashdata('error', 'Rekening bersaldo '.rupiah($saldo_kini).' tidak bisa dinonaktifkan. Pindahkan saldo lewat transfer lebih dulu.');
					redirect('keuangan');
				}
				if ($this->db->where('is_active', 1)->count_all_results('rekening_bank') <= 1) {
					$this->session->set_flashdata('error', 'Minimal satu rekening harus tetap aktif.');
					redirect('keuangan');
				}
			}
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
			$saldo = $this->_saldo_berjalan($id);
			if ($saldo !== 0) {
				$this->session->set_flashdata('error', 'Rekening bersaldo '.rupiah($saldo).' tidak bisa dinonaktifkan. Pindahkan saldo lewat transfer lebih dulu.');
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

	public function simpan_metode()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan');
		}
		if (!$this->db->table_exists('rekening_metode')) {
			$this->session->set_flashdata('error', 'Tabel pemetaan metode belum tersedia. Jalankan migration 020_arus_kas.sql.');
			redirect('keuangan');
		}
		$metode = trim((string) $this->input->post('metode', TRUE));
		if (!in_array($metode, $this->metode_bayar, TRUE)) {
			$this->session->set_flashdata('error', 'Metode bayar tidak valid.');
			redirect('keuangan');
		}
		$rekening_id = (int) $this->input->post('rekening_id');
		$rek = $this->db->select('id')->from('rekening_bank')
			->where('id', $rekening_id)->where('is_active', 1)->get()->row();
		if (!$rek) {
			$this->session->set_flashdata('error', 'Rekening pemetaan tidak ditemukan atau tidak aktif.');
			redirect('keuangan');
		}
		$ada = $this->db->where('metode', $metode)->count_all_results('rekening_metode') > 0;
		if ($ada) {
			$this->db->where('metode', $metode)->update('rekening_metode', array('rekening_id' => $rekening_id));
		} else {
			$this->db->insert('rekening_metode', array('metode' => $metode, 'rekening_id' => $rekening_id));
		}
		$this->session->set_flashdata('success', 'Pemetaan metode '.($metode === '*' ? 'default' : $metode).' disimpan.');
		redirect('keuangan');
	}

	public function catat_penjualan_tertinggal()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/mutasi');
		}
		if (!$this->db->table_exists('rekening_metode')) {
			$this->session->set_flashdata('error', 'Pemetaan metode belum ada. Jalankan migration 020 lalu atur pemetaan di tab Rekening.');
			redirect('keuangan/mutasi');
		}
		$this->load->model('kas_model');
		$rows = $this->db->query(
			"SELECT o.id FROM orders o
			 LEFT JOIN mutasi_rekening m ON m.sumber = 'penjualan' AND m.ref_id = o.id
			 WHERE o.status = 'selesai' AND m.id IS NULL
			 ORDER BY o.id ASC"
		)->result();
		$tercatat = 0;
		$terlewat = 0;
		foreach ($rows as $o) {
			if ($this->kas_model->catat_penjualan((int) $o->id)) {
				$tercatat++;
			} else {
				$terlewat++;
			}
		}
		$msg = $tercatat.' pesanan dicatat';
		if ($terlewat > 0) {
			$msg .= ', '.$terlewat.' terlewat karena pemetaan rekening belum ada';
		}
		$this->session->set_flashdata($tercatat > 0 ? 'success' : 'error', $msg.'.');
		redirect('keuangan/mutasi');
	}

	public function catat_biaya()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/biaya');
		}
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('kategori_id', 'Kategori', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('jumlah', 'Jumlah', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('rekening_id', 'Rekening', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan/biaya');
		}

		$tanggal = $this->_tanggal_get_post('tanggal');
		if ($tanggal === '' || $tanggal > date('Y-m-d', strtotime('+1 day'))) {
			$this->session->set_flashdata('error', 'Tanggal tidak valid atau melebihi hari ini.');
			redirect('keuangan/biaya');
		}
		$jumlah = rupiah_to_int($this->input->post('jumlah'));
		if ($jumlah < 1 || $jumlah > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Jumlah harus angka bulat 1 sampai 999.999.999.999.');
			redirect('keuangan/biaya');
		}

		$kategori_id = (int) $this->input->post('kategori_id');
		$kategori = $this->db->select('id,nama,is_active')->from('kategori_biaya')->where('id', $kategori_id)->get()->row();
		if (!$kategori || (int) $kategori->is_active !== 1) {
			$this->session->set_flashdata('error', 'Kategori biaya tidak valid atau tidak aktif.');
			redirect('keuangan/biaya');
		}

		$rekening_id = (int) $this->input->post('rekening_id');
		$catatan = trim((string) $this->input->post('catatan', TRUE));
		$dibuat_oleh = (int) $this->session->userdata('staff_id');
		if ($dibuat_oleh < 1) {
			$dibuat_oleh = NULL;
		}

		$kode = $this->_kode_unik('BY', $tanggal, 'biaya');
		$keterangan = $this->_potong($kategori->nama.($catatan === '' ? '' : ' - '.$catatan), 255);

		$this->db->trans_begin();
		$rek = $this->_rekening_terkunci($rekening_id);
		if (!$rek || (int) $rek->is_active !== 1) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Rekening tidak valid atau tidak aktif.');
			redirect('keuangan/biaya');
		}
		if ($rek->saldo < $jumlah) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Saldo rekening '.$rek->nama.' tidak cukup. Saldo tersedia '.rupiah($rek->saldo).', kurang '.rupiah($jumlah - $rek->saldo).'.');
			redirect('keuangan/biaya');
		}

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
		$biaya_id = (int) $this->db->insert_id();
		$this->db->insert('mutasi_rekening', array(
			'kode' => $this->_kode_mutasi($tanggal),
			'tanggal' => $tanggal,
			'rekening_id' => $rekening_id,
			'jenis' => 'keluar',
			'jumlah' => $jumlah,
			'sumber' => 'biaya',
			'ref_id' => $biaya_id,
			'transfer_kode' => NULL,
			'keterangan' => $keterangan,
			'dibuat_oleh' => $dibuat_oleh,
			'created_at' => date('Y-m-d H:i:s'),
		));

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Biaya gagal dicatat. Silakan coba lagi.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Biaya '.$kode.' dicatat.');
		}
		redirect('keuangan/biaya');
	}

	public function simpan_template()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/biaya');
		}
		if (!$this->db->table_exists('template_biaya')) {
			$this->session->set_flashdata('error', 'Tabel template_biaya belum tersedia. Jalankan migration 024_template_biaya.sql.');
			redirect('keuangan/biaya');
		}
		$this->form_validation->set_rules('nama_template', 'Nama template', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('kategori_id', 'Kategori', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('jumlah', 'Jumlah', 'trim|required');
		$this->form_validation->set_rules('rekening_id', 'Rekening', 'trim|integer');
		$this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan/biaya');
		}
		$nama = trim((string) $this->input->post('nama_template', TRUE));
		$jumlah = rupiah_to_int($this->input->post('jumlah'));
		if ($jumlah < 1 || $jumlah > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Jumlah harus angka bulat 1 sampai 999.999.999.999.');
			redirect('keuangan/biaya');
		}
		if ($jumlah > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Jumlah template maksimal 999.999.999.999.');
			redirect('keuangan/biaya');
		}
		$kategori = $this->db->select('id,jenis,is_active')->from('kategori_biaya')->where('id', (int) $this->input->post('kategori_id'))->get()->row();
		if (!$kategori || (int) $kategori->is_active !== 1 || (string) $kategori->jenis !== 'tetap') {
			$this->session->set_flashdata('error', 'Template hanya untuk kategori tetap yang aktif.');
			redirect('keuangan/biaya');
		}
		$rekening_id = (int) $this->input->post('rekening_id');
		$rekening_id = $rekening_id > 0 ? $rekening_id : NULL;
		if ($this->db->where('nama', $nama)->count_all_results('template_biaya') > 0) {
			$this->session->set_flashdata('error', 'Nama template sudah dipakai. Pilih nama lain.');
			redirect('keuangan/biaya');
		}
		$catatan = trim((string) $this->input->post('catatan', TRUE));
		$this->db->insert('template_biaya', array(
			'nama' => $nama,
			'kategori_id' => (int) $kategori->id,
			'jumlah' => $jumlah,
			'rekening_id' => $rekening_id,
			'catatan' => $catatan === '' ? NULL : $catatan,
			'created_at' => date('Y-m-d H:i:s'),
		));
		$ok = $this->db->affected_rows() > 0;
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Template '.$nama.' disimpan.' : 'Template gagal disimpan.');
		redirect('keuangan/biaya');
	}

	public function hapus_template($id = 0)
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/biaya');
		}
		if (!$this->db->table_exists('template_biaya')) {
			$this->session->set_flashdata('error', 'Tabel template_biaya belum tersedia.');
			redirect('keuangan/biaya');
		}
		$this->db->where('id', (int) $id)->delete('template_biaya');
		$ok = $this->db->affected_rows() > 0;
		$this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Template dihapus.' : 'Template tidak ditemukan.');
		redirect('keuangan/biaya');
	}

	public function hapus_biaya($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('keuangan/biaya'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('biaya')->row();
		if (!$row) { redirect('keuangan/biaya'); }
		if ($this->db->table_exists('insentif_staf') && $this->db->where('biaya_id', $id)->count_all_results('insentif_staf') > 0) {
			$this->session->set_flashdata('error', 'Biaya ini terhubung ke pembayaran insentif dan tidak bisa dihapus.');
			redirect('keuangan/biaya');
		}
		$this->db->trans_begin();
		$this->db->where('sumber', 'biaya')->where('ref_id', $id)->delete('mutasi_rekening');
		$this->db->where('id', $id)->delete('biaya');
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Biaya gagal dihapus. Silakan coba lagi.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Biaya '.$row->kode.' dihapus. Silakan catat ulang bila perlu koreksi.');
		}
		redirect('keuangan/biaya');
	}

	public function simpan_pemasukan()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/mutasi');
		}
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('rekening_id', 'Rekening', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('jumlah', 'Jumlah', 'trim|required');
		$this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|required|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan/mutasi');
		}

		$tanggal = $this->_tanggal_get_post('tanggal');
		if ($tanggal === '' || $tanggal > date('Y-m-d', strtotime('+1 day'))) {
			$this->session->set_flashdata('error', 'Tanggal tidak valid atau melebihi hari ini.');
			redirect('keuangan/mutasi');
		}
		$jumlah = rupiah_to_int($this->input->post('jumlah'));
		if ($jumlah < 1 || $jumlah > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Jumlah harus angka bulat 1 sampai 999.999.999.999.');
			redirect('keuangan/mutasi');
		}
		$rekening_id = (int) $this->input->post('rekening_id');
		$keterangan = $this->_potong(trim((string) $this->input->post('keterangan', TRUE)), 255);
		$dibuat_oleh = (int) $this->session->userdata('staff_id');
		if ($dibuat_oleh < 1) {
			$dibuat_oleh = NULL;
		}

		$this->db->trans_begin();
		$rek = $this->_rekening_terkunci($rekening_id);
		if (!$rek || (int) $rek->is_active !== 1) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Rekening tidak valid atau tidak aktif.');
			redirect('keuangan/mutasi');
		}
		$this->db->insert('mutasi_rekening', array(
			'kode' => $this->_kode_mutasi($tanggal),
			'tanggal' => $tanggal,
			'rekening_id' => $rekening_id,
			'jenis' => 'masuk',
			'jumlah' => $jumlah,
			'sumber' => 'manual',
			'ref_id' => NULL,
			'transfer_kode' => NULL,
			'keterangan' => $keterangan,
			'dibuat_oleh' => $dibuat_oleh,
			'created_at' => date('Y-m-d H:i:s'),
		));
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Pemasukan gagal dicatat. Silakan coba lagi.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Pemasukan manual ke '.$rek->nama.' dicatat.');
		}
		redirect('keuangan/mutasi');
	}

	public function simpan_transfer()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/mutasi');
		}
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('asal_id', 'Rekening asal', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('tujuan_id', 'Rekening tujuan', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('jumlah', 'Jumlah', 'trim|required');
		$this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan/mutasi');
		}

		$tanggal = $this->_tanggal_get_post('tanggal');
		if ($tanggal === '' || $tanggal > date('Y-m-d', strtotime('+1 day'))) {
			$this->session->set_flashdata('error', 'Tanggal tidak valid atau melebihi hari ini.');
			redirect('keuangan/mutasi');
		}
		$jumlah = rupiah_to_int($this->input->post('jumlah'));
		if ($jumlah < 1 || $jumlah > $this->batas_rupiah) {
			$this->session->set_flashdata('error', 'Jumlah harus angka bulat 1 sampai 999.999.999.999.');
			redirect('keuangan/mutasi');
		}
		$asal_id = (int) $this->input->post('asal_id');
		$tujuan_id = (int) $this->input->post('tujuan_id');
		if ($asal_id === $tujuan_id) {
			$this->session->set_flashdata('error', 'Rekening asal dan tujuan harus berbeda.');
			redirect('keuangan/mutasi');
		}
		$keterangan = $this->_potong(trim((string) $this->input->post('keterangan', TRUE)), 255);
		$dibuat_oleh = (int) $this->session->userdata('staff_id');
		if ($dibuat_oleh < 1) {
			$dibuat_oleh = NULL;
		}

		$this->db->trans_begin();
		// Kunci rekening berurutan id agar dua transfer berlawanan arah tidak deadlock.
		$ids = array($asal_id, $tujuan_id);
		sort($ids);
		$locked = array();
		foreach ($ids as $rid) {
			$rek = $this->_rekening_terkunci($rid);
			if (!$rek || (int) $rek->is_active !== 1) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Rekening asal atau tujuan tidak valid atau tidak aktif.');
				redirect('keuangan/mutasi');
			}
			$locked[$rid] = $rek;
		}
		$asal = $locked[$asal_id];
		$tujuan = $locked[$tujuan_id];
		if ($asal->saldo < $jumlah) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Saldo rekening '.$asal->nama.' tidak cukup. Saldo tersedia '.rupiah($asal->saldo).', kurang '.rupiah($jumlah - $asal->saldo).'.');
			redirect('keuangan/mutasi');
		}

		$transfer_kode = $this->_kode_mutasi($tanggal);
		$this->db->insert('mutasi_rekening', array(
			'kode' => $transfer_kode,
			'tanggal' => $tanggal,
			'rekening_id' => $asal_id,
			'jenis' => 'keluar',
			'jumlah' => $jumlah,
			'sumber' => 'transfer',
			'ref_id' => NULL,
			'transfer_kode' => $transfer_kode,
			'keterangan' => $keterangan === '' ? $this->_potong('Transfer ke '.$tujuan->nama, 255) : $keterangan,
			'dibuat_oleh' => $dibuat_oleh,
			'created_at' => date('Y-m-d H:i:s'),
		));
		$this->db->insert('mutasi_rekening', array(
			'kode' => $this->_kode_mutasi($tanggal),
			'tanggal' => $tanggal,
			'rekening_id' => $tujuan_id,
			'jenis' => 'masuk',
			'jumlah' => $jumlah,
			'sumber' => 'transfer',
			'ref_id' => NULL,
			'transfer_kode' => $transfer_kode,
			'keterangan' => $keterangan === '' ? $this->_potong('Transfer dari '.$asal->nama, 255) : $keterangan,
			'dibuat_oleh' => $dibuat_oleh,
			'created_at' => date('Y-m-d H:i:s'),
		));

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Transfer gagal. Silakan coba lagi.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Transfer '.rupiah($jumlah).' dari '.$asal->nama.' ke '.$tujuan->nama.' dicatat.');
		}
		redirect('keuangan/mutasi');
	}

	public function batal_transfer($kode = '')
	{
		if ($this->input->method() !== 'post') { redirect('keuangan/mutasi'); }
		$kode = trim((string) $kode);
		$rows = $this->db->where('transfer_kode', $kode)->get('mutasi_rekening')->result();
		if (empty($rows)) {
			$this->session->set_flashdata('error', 'Transfer tidak ditemukan.');
			redirect('keuangan/mutasi');
		}

		$this->db->trans_begin();
		$ids = array();
		foreach ($rows as $m) {
			$ids[] = (int) $m->rekening_id;
		}
		$ids = array_unique($ids);
		sort($ids);
		$locked = array();
		foreach ($ids as $rid) {
			$rek = $this->_rekening_terkunci($rid);
			if (!$rek) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('error', 'Rekening transfer tidak ditemukan.');
				redirect('keuangan/mutasi');
			}
			$locked[$rid] = $rek;
		}
		foreach ($rows as $m) {
			if ((string) $m->jenis === 'masuk') {
				$sisa = $locked[(int) $m->rekening_id]->saldo - (int) $m->jumlah;
				if ($sisa < 0) {
					$this->db->trans_rollback();
					$this->session->set_flashdata('error', 'Transfer tidak bisa dibatalkan: saldo rekening tujuan akan negatif. Pindahkan dana kembali lebih dulu.');
					redirect('keuangan/mutasi');
				}
			}
		}
		$this->db->where('transfer_kode', $kode)->delete('mutasi_rekening');
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Pembatalan transfer gagal. Silakan coba lagi.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Transfer dibatalkan.');
		}
		redirect('keuangan/mutasi');
	}

	public function hapus_pemasukan($id = 0)
	{
		if ($this->input->method() !== 'post') { redirect('keuangan/mutasi'); }
		$id = (int) $id;
		$row = $this->db->where('id', $id)->where('sumber', 'manual')->where('jenis', 'masuk')->get('mutasi_rekening')->row();
		if (!$row) {
			$this->session->set_flashdata('error', 'Pemasukan manual tidak ditemukan.');
			redirect('keuangan/mutasi');
		}

		$this->db->trans_begin();
		$rek = $this->_rekening_terkunci((int) $row->rekening_id);
		if (!$rek) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Rekening tidak ditemukan.');
			redirect('keuangan/mutasi');
		}
		if ($rek->saldo - (int) $row->jumlah < 0) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Pemasukan tidak bisa dihapus: saldo rekening akan negatif.');
			redirect('keuangan/mutasi');
		}
		$this->db->where('id', $id)->delete('mutasi_rekening');
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Pemasukan gagal dihapus. Silakan coba lagi.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Pemasukan manual '.$row->kode.' dihapus.');
		}
		redirect('keuangan/mutasi');
	}

	public function simpan_aset()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/aset');
		}
		$this->form_validation->set_rules('nama', 'Nama aset', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('kategori', 'Kategori', 'trim|required|in_list[peralatan,elektronik,kendaraan,bangunan,furnitur,lainnya]');
		$this->form_validation->set_rules('tanggal_perolehan', 'Tanggal perolehan', 'trim|required');
		$this->form_validation->set_rules('nilai_perolehan', 'Nilai perolehan', 'trim|required');
		$this->form_validation->set_rules('umur_bulan', 'Umur (bulan)', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('nilai_sisa', 'Nilai sisa', 'trim');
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
		$nilai = rupiah_to_int($this->input->post('nilai_perolehan'));
		$sisa = rupiah_to_int($this->input->post('nilai_sisa'));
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

	public function insentif()
	{
		$this->load->model('insentif_model');
		if (!$this->insentif_model->siap()) {
			show_error('Tabel <strong>insentif_staf</strong> belum tersedia. Jalankan migration <strong>025_insentif.sql</strong> terlebih dahulu.', 500, 'Insentif belum siap');
		}
		$data = $this->_base_data();
		$data['tab_active'] = 'insentif';
		$data['title'] = 'Insentif Staf - '.site('name');
		$periode = trim((string) $this->input->get('periode', TRUE));
		if (!$this->insentif_model->periode_valid($periode)) {
			$periode = date('Y-m');
		}
		$data['periode'] = $periode;
		$data['hitung'] = $this->insentif_model->hitung($periode);
		$data['rows'] = $this->insentif_model->rows($periode);
		$data['pagu'] = $this->insentif_model->pagu_insentif($periode);
		$data['terkunci'] = $this->insentif_model->terkunci($periode);
		$data['bulan_berjalan'] = ($periode === date('Y-m'));
		$data['total_tersimpan'] = 0;
		$data['total_bayar'] = 0;
		$data['sudah_dibayar'] = FALSE;
		foreach ($data['rows'] as $r) {
			$data['total_tersimpan'] += (int) $r->jumlah;
			if ($r->status === 'final' && (int) $r->jumlah > 0) { $data['total_bayar'] += (int) $r->jumlah; }
			if ($r->status === 'dibayar') { $data['sudah_dibayar'] = TRUE; }
		}
		$data['rekening_aktif'] = array();
		if ($data['total_bayar'] > 0) {
			$this->load->model('kas_model');
			$data['rekening_aktif'] = $this->kas_model->rekening_aktif();
		}
		$this->load->view('keuangan/insentif', $data);
	}

	public function bayar_insentif()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/insentif');
		}
		$this->load->model('insentif_model');
		$this->form_validation->set_rules('periode', 'Periode', 'trim|required');
		$this->form_validation->set_rules('rekening_id', 'Rekening', 'trim|required|integer|greater_than[0]');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('keuangan/insentif?periode='.rawurlencode((string) $this->input->post('periode', TRUE)));
		}
		$periode = trim((string) $this->input->post('periode', TRUE));
		$tanggal = $this->_tanggal_get_post('tanggal');
		if (!$this->insentif_model->periode_valid($periode) || $tanggal === '' || $tanggal > date('Y-m-d')) {
			$this->session->set_flashdata('error', 'Periode atau tanggal pembayaran tidak valid.');
			redirect('keuangan/insentif?periode='.rawurlencode($periode));
		}
		list($ok, $pesan) = $this->insentif_model->bayar($periode, (int) $this->input->post('rekening_id'), $tanggal, (int) $this->session->userdata('staff_id'));
		$this->session->set_flashdata($ok ? 'success' : 'error', $pesan);
		redirect('keuangan/insentif?periode='.rawurlencode($periode));
	}

	public function simpan_insentif()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/insentif');
		}
		$this->load->model('insentif_model');
		$periode = trim((string) $this->input->post('periode', TRUE));
		if (!$this->insentif_model->periode_valid($periode)) {
			$this->session->set_flashdata('error', 'Periode insentif tidak valid (format YYYY-MM).');
			redirect('keuangan/insentif');
		}
		list($ok, $pesan) = $this->insentif_model->simpan($periode, (int) $this->session->userdata('staff_id'));
		$this->session->set_flashdata($ok ? 'success' : 'error', $pesan);
		redirect('keuangan/insentif?periode='.rawurlencode($periode));
	}

	public function final_insentif()
	{
		if ($this->input->method() !== 'post') {
			redirect('keuangan/insentif');
		}
		$this->load->model('insentif_model');
		$periode = trim((string) $this->input->post('periode', TRUE));
		if (!$this->insentif_model->periode_valid($periode)) {
			$this->session->set_flashdata('error', 'Periode insentif tidak valid (format YYYY-MM).');
			redirect('keuangan/insentif');
		}
		list($ok, $pesan) = $this->insentif_model->finalkan($periode);
		$this->session->set_flashdata($ok ? 'success' : 'error', $pesan);
		redirect('keuangan/insentif?periode='.rawurlencode($periode));
	}

	public function rekonsiliasi()
	{
		$data = $this->_base_data();
		$data['tab_active'] = 'rekonsiliasi';
		$data['title'] = 'Rekonsiliasi - '.site('name');
		$tanggal = $this->_tanggal_atau_hari_ini($this->input->get('tanggal', TRUE));
		$data['tanggal'] = $tanggal;
		$data['rows'] = array();
		$data['riwayat'] = array();
		$data['butuh_migration'] = !$this->db->table_exists('rekonsiliasi_bank');
		if ($this->db->table_exists('rekening_bank')) {
			$reks = $this->db->select('id,nama,jenis,saldo_awal')->from('rekening_bank')->where('is_active', 1)->order_by('nama', 'ASC')->get()->result();
			$snap = array();
			if (!$data['butuh_migration']) {
				$q = $this->db->where('tanggal', $tanggal)->get('rekonsiliasi_bank')->result();
				foreach ($q as $r) { $snap[(int) $r->rekening_id] = $r; }
			}
			foreach ($reks as $r) {
				$buku = $this->_saldo_buku_tanggal((int) $r->id, $tanggal, (int) $r->saldo_awal);
				$s = isset($snap[(int) $r->id]) ? $snap[(int) $r->id] : NULL;
				$data['rows'][] = (object) array(
					'id' => (int) $r->id,
					'nama' => $r->nama,
					'jenis' => $r->jenis,
					'saldo_buku' => $buku,
					'saldo_bank' => $s ? (int) $s->saldo_bank : $buku,
					'selisih' => $s ? (int) $s->selisih : 0,
					'status' => $s ? (string) $s->status : '',
					'catatan' => $s ? (string) $s->catatan : '',
					'tersimpan' => $s ? TRUE : FALSE,
				);
			}
		}
		if (!$data['butuh_migration']) {
			$data['riwayat'] = $this->db->select('rb.*, r.nama AS rekening_nama, r.saldo_awal, u.name AS pembuat_nama')
				->from('rekonsiliasi_bank rb')
				->join('rekening_bank r', 'r.id = rb.rekening_id', 'left')
				->join('users u', 'u.id = rb.dibuat_oleh', 'left')
				->order_by('rb.tanggal', 'DESC')->order_by('rb.id', 'DESC')->limit(50)->get()->result();
			foreach ($data['riwayat'] as $h) {
				$h->buku_sekarang = $this->_saldo_buku_tanggal((int) $h->rekening_id, (string) $h->tanggal, (int) $h->saldo_awal);
			}
		}
		$this->load->view('keuangan/rekonsiliasi', $data);
	}

	public function simpan_rekonsiliasi()
	{
		if ($this->input->method() !== 'post') { redirect('keuangan/rekonsiliasi'); }
		if (!$this->db->table_exists('rekonsiliasi_bank')) {
			$this->session->set_flashdata('error', 'Tabel rekonsiliasi belum tersedia. Jalankan migration 030_rekonsiliasi_bank.sql terlebih dahulu.');
			redirect('keuangan/rekonsiliasi');
		}
		$tanggal = $this->_tanggal_atau_hari_ini($this->input->post('tanggal', TRUE));
		$items = $this->input->post('items');
		if (!is_array($items) || empty($items)) {
			$this->session->set_flashdata('error', 'Data rekonsiliasi tidak ditemukan.');
			redirect('keuangan/rekonsiliasi?tanggal='.rawurlencode($tanggal));
		}
		$this->db->trans_start();
		$okn = 0; $err = '';
		foreach ($items as $rekening_id => $row) {
			$rekening_id = (int) $rekening_id;
			$rek = $this->db->select('id,saldo_awal,is_active')->from('rekening_bank')->where('id', $rekening_id)->get()->row();
			if (!$rek || (int) $rek->is_active !== 1) { continue; }
			$saldo_bank = (int) rupiah_to_int(isset($row['saldo_bank']) ? $row['saldo_bank'] : '0');
			$catatan = trim((string) (isset($row['catatan']) ? $row['catatan'] : ''));
			if ($saldo_bank < 0 || $saldo_bank > $this->batas_rupiah) { $err = 'Saldo bank harus 0 sampai 999.999.999.999.'; break; }
			$saldo_buku = $this->_saldo_buku_tanggal($rekening_id, $tanggal, (int) $rek->saldo_awal);
			$selisih = $saldo_bank - $saldo_buku;
			$status = ($selisih === 0) ? 'cocok' : 'selisih';
			if ($selisih !== 0 && $catatan === '') { $err = 'Catatan wajib diisi bila ada selisih.'; break; }
			$payload = array(
				'rekening_id' => $rekening_id,
				'tanggal' => $tanggal,
				'saldo_bank' => $saldo_bank,
				'saldo_buku' => $saldo_buku,
				'selisih' => $selisih,
				'status' => $status,
				'catatan' => $catatan !== '' ? $this->_potong($catatan, 255) : NULL,
				'dibuat_oleh' => $this->session->userdata('staff_id') ? (int) $this->session->userdata('staff_id') : NULL,
				'created_at' => date('Y-m-d H:i:s'),
			);
			$ada = $this->db->select('id')->from('rekonsiliasi_bank')->where('rekening_id', $rekening_id)->where('tanggal', $tanggal)->get()->row();
			if ($ada) { unset($payload['rekening_id'], $payload['tanggal']); $this->db->where('id', (int) $ada->id)->update('rekonsiliasi_bank', $payload); }
			else { $this->db->insert('rekonsiliasi_bank', $payload); }
			$okn++;
		}
		if ($err !== '') { $this->db->trans_rollback(); $this->session->set_flashdata('error', $err); redirect('keuangan/rekonsiliasi?tanggal='.rawurlencode($tanggal)); return; }
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) { $this->session->set_flashdata('error', 'Gagal menyimpan rekonsiliasi.'); redirect('keuangan/rekonsiliasi?tanggal='.rawurlencode($tanggal)); return; }
		$this->session->set_flashdata('success', 'Rekonsiliasi tersimpan ('.$okn.' rekening).');
		redirect('keuangan/rekonsiliasi?tanggal='.rawurlencode($tanggal));
	}

	protected function _saldo_buku_tanggal($rekening_id, $tanggal, $saldo_awal = NULL)
	{
		if ($saldo_awal === NULL) {
			$row = $this->db->select('saldo_awal')->from('rekening_bank')->where('id', (int) $rekening_id)->get()->row();
			$saldo_awal = $row ? (int) $row->saldo_awal : 0;
		}
		$net = $this->db->select("COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE -CAST(jumlah AS SIGNED) END), 0) AS net", FALSE)
			->from('mutasi_rekening')->where('rekening_id', (int) $rekening_id)->where('tanggal <=', $tanggal)->get()->row();
		return (int) $saldo_awal + ($net ? (int) $net->net : 0);
	}

	protected function _tanggal_atau_hari_ini($val)
	{
		$val = trim((string) $val);
		if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $val) && date('Y-m-d', strtotime($val)) === $val) { return $val; }
		return date('Y-m-d');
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
		foreach (array('rekening_bank', 'kategori_biaya', 'biaya', 'aset', 'mutasi_rekening') as $tabel) {
			if (!$this->db->table_exists($tabel)) {
				show_error('Tabel <strong>'.$tabel.'</strong> belum tersedia. Jalankan migration <strong>017_keuangan_dasar.sql</strong> terlebih dahulu.', 500, 'Keuangan belum siap');
			}
		}
	}

	protected function _ringkas_rekening($hanya_aktif = FALSE)
	{
		$this->db->select("r.id, r.nama, r.jenis, r.bank, r.no_rekening, r.atas_nama, r.saldo_awal, r.is_active,
			COALESCE(SUM(CASE WHEN m.jenis = 'masuk' THEN m.jumlah ELSE 0 END), 0) AS total_masuk,
			COALESCE(SUM(CASE WHEN m.jenis = 'keluar' THEN m.jumlah ELSE 0 END), 0) AS total_keluar", FALSE)
			->from('rekening_bank r')
			->join('mutasi_rekening m', 'm.rekening_id = r.id', 'left')
			->group_by('r.id');
		if ($hanya_aktif) {
			$this->db->where('r.is_active', 1);
		}
		$rows = $this->db->order_by('r.is_active', 'DESC')->order_by('r.nama', 'ASC')->get()->result();
		foreach ($rows as $r) {
			$r->saldo_berjalan = (int) $r->saldo_awal + (int) $r->total_masuk - (int) $r->total_keluar;
		}
		return $rows;
	}

	protected function _saldo_berjalan($rekening_id)
	{
		$row = $this->db->select('saldo_awal')->from('rekening_bank')->where('id', (int) $rekening_id)->get()->row();
		if (!$row) {
			return 0;
		}
		$net = $this->db->select("COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END), 0) AS net", FALSE)
			->from('mutasi_rekening')->where('rekening_id', (int) $rekening_id)->get()->row();
		return (int) $row->saldo_awal + ($net ? (int) $net->net : 0);
	}

	// Kunci baris rekening lebih dulu, lalu hitung saldo berjalan. Semua penulis
	// mutasi memakai urutan lock yang sama sehingga saldo tidak bisa minus.
	protected function _rekening_terkunci($id)
	{
		$row = $this->db->query('SELECT id, nama, jenis, saldo_awal, is_active FROM rekening_bank WHERE id = ? FOR UPDATE', array((int) $id))->row();
		if (!$row) {
			return NULL;
		}
		$net = $this->db->select("COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END), 0) AS net", FALSE)
			->from('mutasi_rekening')->where('rekening_id', (int) $id)->get()->row();
		$row->saldo = (int) $row->saldo_awal + ($net ? (int) $net->net : 0);
		return $row;
	}

	protected function _kode_mutasi($tanggal)
	{
		$prefix = 'MT-'.date('ymd', strtotime($tanggal)).'-';
		$row = $this->db->select('kode')->like('kode', $prefix, 'after')->order_by('kode', 'DESC')->limit(1)->get('mutasi_rekening')->row();
		$urut = 1;
		if ($row && preg_match('/-(\d+)$/', $row->kode, $m)) {
			$urut = (int) $m[1] + 1;
		}
		return $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
	}

	protected function _potong($teks, $maks)
	{
		$teks = (string) $teks;
		return function_exists('mb_substr') ? mb_substr($teks, 0, (int) $maks, 'UTF-8') : substr($teks, 0, (int) $maks);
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

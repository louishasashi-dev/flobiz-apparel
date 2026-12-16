<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Panel Pemasaran: kampanye, iklan/reklame, sosial media, strategi, analisis.
 * Divisi pemasaran mengusulkan anggaran kampanye; hanya pemegang
 * pemasaran.anggaran yang menyetujui.
 * Data biaya di sini adalah pelacakan internal kampanye: tidak menggerakkan
 * kas dan tidak membaca/menulis tabel keuangan. Tidak ada HPP/margin/laba.
 * Izin dasar: pemasaran.view. Semua tulis: pemasaran.manage (POST + CSRF).
 */
class Pemasaran extends CI_Controller {

	protected $kanal = array('iklan_digital', 'reklame', 'sosial_media', 'influencer', 'promo_toko', 'email_wa', 'lainnya');
	protected $tujuan = array('awareness', 'traffic', 'penjualan', 'retensi');
	protected $status_kampanye = array('rencana', 'berjalan', 'selesai', 'batal');
	protected $kategori_biaya = array('iklan', 'media_reklame', 'konten', 'influencer', 'lainnya');
	protected $jenis_reklame = array('billboard', 'baliho', 'spanduk', 'banner', 'brosur', 'poster', 'branding_kendaraan', 'lainnya');
	protected $status_reklame = array('rencana', 'terpasang', 'selesai', 'dibongkar');
	protected $platform = array('instagram', 'tiktok', 'facebook', 'youtube', 'x', 'whatsapp', 'marketplace');
	protected $jenis_konten = array('foto', 'video', 'reels', 'carousel', 'story', 'teks');
	protected $status_konten = array('ide', 'dijadwalkan', 'tayang', 'batal');
	protected $jenis_strategi = array('segmentasi', 'positioning', 'bauran_4p', 'swot', 'okr', 'lainnya');
	protected $status_strategi = array('draf', 'aktif', 'arsip');

	public function __construct()
	{
		parent::__construct();
		require_permission('pemasaran.view');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$this->_pastikan_tabel();
		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$dexpra = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(o.selesai_at, o.created_at)' : 'o.created_at';
		$data = $this->_base_data('ringkasan');
		$data['title'] = 'Pemasaran - '.site('name');

		$data['kampanye_berjalan'] = (int) $this->db->where('status', 'berjalan')->count_all_results('kampanye');
		$anggaran = $this->db->query("SELECT COALESCE(SUM(anggaran), 0) AS total FROM kampanye")->row();
		$data['total_anggaran'] = $anggaran ? (int) $anggaran->total : 0;

		$bulan = $this->db->query(
			"SELECT COALESCE(SUM(jumlah), 0) AS total FROM kampanye_biaya
			 WHERE tanggal BETWEEN ? AND ?",
			array(date('Y-m-01'), date('Y-m-t'))
		)->row();
		$data['realisasi_bulan'] = $bulan ? (int) $bulan->total : 0;

		$minggu_dari = date('Y-m-d', strtotime('monday this week'));
		$minggu_sampai = date('Y-m-d', strtotime('sunday this week'));
		$data['konten_minggu'] = (int) $this->db->where('status', 'dijadwalkan')
			->where('jadwal >=', $minggu_dari.' 00:00:00')
			->where('jadwal <=', $minggu_sampai.' 23:59:59')
			->count_all_results('konten_sosmed');

		$data['reklame_terpasang'] = (int) $this->db->where('status', 'terpasang')->count_all_results('media_reklame');
		$data['total_pengikut'] = $this->_total_pengikut();

		$data['menunggu_anggaran'] = $this->db->where('status', 'rencana')
			->where('anggaran <=', 0)
			->order_by('mulai', 'ASC')->limit(10)->get('kampanye')->result();

		$data['media_segera'] = $this->db->where('status', 'terpasang')
			->where('selesai >=', date('Y-m-d'))
			->where('selesai <=', date('Y-m-d', strtotime('+14 days')))
			->order_by('selesai', 'ASC')->limit(10)->get('media_reklame')->result();

		$data['konten_terlewat'] = $this->db->where('status', 'dijadwalkan')
			->where('jadwal <', date('Y-m-d H:i:s'))
			->order_by('jadwal', 'ASC')->limit(10)->get('konten_sosmed')->result();

		$this->load->view('pemasaran/ringkasan', $data);
	}

	public function kampanye()
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data('kampanye');
		$data['title'] = 'Kampanye - '.site('name');

		$status = trim((string) $this->input->get('status', TRUE));
		if (!in_array($status, $this->status_kampanye, TRUE)) {
			$status = '';
		}
		$kanal = trim((string) $this->input->get('kanal', TRUE));
		if (!in_array($kanal, $this->kanal, TRUE)) {
			$kanal = '';
		}
		$periode = trim((string) $this->input->get('periode', TRUE));
		if ($periode !== '' && !$this->_periode_valid($periode)) {
			$periode = '';
		}

		$sql = "SELECT k.*, COALESCE(b.total, 0) AS realisasi, u.name AS penyetuju
			FROM kampanye k
			LEFT JOIN (SELECT kampanye_id, SUM(jumlah) AS total FROM kampanye_biaya GROUP BY kampanye_id) b ON b.kampanye_id = k.id
			LEFT JOIN users u ON u.id = k.disetujui_oleh
			WHERE 1 = 1";
		$arg = array();
		if ($status !== '') {
			$sql .= " AND k.status = ?";
			$arg[] = $status;
		}
		if ($kanal !== '') {
			$sql .= " AND k.kanal = ?";
			$arg[] = $kanal;
		}
		if ($periode !== '') {
			$sql .= " AND DATE_FORMAT(k.mulai, '%Y-%m') = ?";
			$arg[] = $periode;
		}
		$sql .= " ORDER BY k.mulai DESC, k.id DESC LIMIT 200";
		$data['rows'] = $this->db->query($sql, $arg)->result();

		$data['filter_status'] = $status;
		$data['filter_kanal'] = $kanal;
		$data['filter_periode'] = $periode;
		$data['edit'] = NULL;
		$edit_id = (int) $this->input->get('edit');
		if ($edit_id > 0) {
			$data['edit'] = $this->db->where('id', $edit_id)->get('kampanye')->row();
		}

		$this->load->view('pemasaran/kampanye', $data);
	}

	public function simpan_kampanye()
	{
		$this->_wajib_post('pemasaran/kampanye');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$this->form_validation->set_rules('nama', 'Nama kampanye', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[500]');
		$_POST['anggaran_usulan'] = (string) rupiah_to_int($this->input->post('anggaran_usulan'));
		$this->form_validation->set_rules('anggaran_usulan', 'Anggaran usulan', 'trim|required|max_length[12]|integer|greater_than_equal_to[0]');
		$to = $this->input->post('target_omzet');
		$_POST['target_omzet'] = ($to === '' || $to === NULL) ? '' : (string) rupiah_to_int($to);
		$this->form_validation->set_rules('target_omzet', 'Target omzet', 'trim|max_length[12]|integer|greater_than_equal_to[0]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('pemasaran/kampanye');
		}

		$id = (int) $this->input->post('id');
		$kanal = (string) $this->input->post('kanal', TRUE);
		$tujuan = (string) $this->input->post('tujuan', TRUE);
		$status = (string) $this->input->post('status', TRUE);
		$mulai = trim((string) $this->input->post('mulai', TRUE));
		$selesai = trim((string) $this->input->post('selesai', TRUE));
		if (!in_array($kanal, $this->kanal, TRUE) || !in_array($tujuan, $this->tujuan, TRUE)
			|| !in_array($status, $this->status_kampanye, TRUE)) {
			$this->session->set_flashdata('error', 'Kanal, tujuan, atau status kampanye tidak valid.');
			redirect('pemasaran/kampanye');
		}
		if (!$this->_tanggal_valid($mulai) || !$this->_tanggal_valid($selesai) || $selesai < $mulai) {
			$this->session->set_flashdata('error', 'Tanggal mulai/selesai tidak valid. Selesai tidak boleh sebelum mulai.');
			redirect('pemasaran/kampanye');
		}

		$row = array(
			'nama' => trim((string) $this->input->post('nama', TRUE)),
			'kanal' => $kanal,
			'tujuan' => $tujuan,
			'mulai' => $mulai,
			'selesai' => $selesai,
			'anggaran_usulan' => rupiah_to_int($this->input->post('anggaran_usulan')),
			'target_omzet' => $this->input->post('target_omzet') === '' ? NULL : rupiah_to_int($this->input->post('target_omzet')),
			'status' => $status,
			'deskripsi' => trim((string) $this->input->post('deskripsi', TRUE)) ?: NULL,
		);

		if ($id > 0) {
			$lama = $this->db->where('id', $id)->get('kampanye')->row();
			if (!$lama) {
				show_404();
				return;
			}
			// Perubahan data kampanye hanya selama status masih 'rencana'.
			if ($lama->status !== 'rencana') {
				$this->session->set_flashdata('error', 'Kampanye yang sudah diproses tidak dapat diubah. Hanya kampanye berstatus rencana yang dapat diubah.');
				redirect('pemasaran/kampanye');
			}
			// Status berjalan wajib punya anggaran disetujui.
			if ($status === 'berjalan' && (int) $lama->anggaran < 1) {
				$this->session->set_flashdata('error', 'Kampanye tidak dapat berjalan sebelum anggaran disetujui.');
				redirect('pemasaran/kampanye');
			}
			$this->db->where('id', $id)->update('kampanye', $row);
			$cek = $this->db->where('id', $id)->get('kampanye')->row();
			if (!$cek || $cek->nama !== $row['nama'] || (int) $cek->anggaran_usulan !== (int) $row['anggaran_usulan']) {
				$this->session->set_flashdata('error', 'Kampanye gagal diperbarui. Muat ulang halaman lalu coba lagi.');
			} else {
				$this->session->set_flashdata('success', 'Kampanye diperbarui.');
			}
		} else {
			if ($status === 'berjalan') {
				$this->session->set_flashdata('error', 'Kampanye baru harus berstatus rencana sampai anggarannya disetujui.');
				redirect('pemasaran/kampanye');
			}
			$row['kode'] = $this->_kode_baru('kampanye', 'KP');
			$row['anggaran'] = 0;
			$row['dibuat_oleh'] = $this->_staff_id();
			$row['created_at'] = date('Y-m-d H:i:s');
			$this->db->insert('kampanye', $row);
			$baru = (int) $this->db->insert_id();
			$cek = $baru > 0 ? $this->db->where('id', $baru)->get('kampanye')->row() : NULL;
			if (!$cek || $cek->nama !== $row['nama'] || (int) $cek->anggaran_usulan !== (int) $row['anggaran_usulan']) {
				$this->session->set_flashdata('error', 'Kampanye gagal ditambahkan. Muat ulang halaman lalu coba lagi.');
			} else {
				$this->session->set_flashdata('success', 'Kampanye ditambahkan.');
			}
		}
		redirect('pemasaran/kampanye');
	}

	public function setujui_anggaran()
	{
		$this->_wajib_post('pemasaran/kampanye');
		// Persetujuan hanya untuk pemegang pemasaran.anggaran.
		require_permission('pemasaran.anggaran');
		$this->_pastikan_tabel();

		$id = (int) $this->input->post('id');
		$anggaran = (string) rupiah_to_int($this->input->post('anggaran', TRUE));
		if ($id < 1 || $anggaran === '' || !ctype_digit($anggaran) || strlen($anggaran) > 12) {
			$this->session->set_flashdata('error', 'Anggaran tidak valid. Isi bilangan bulat 0 sampai 12 digit.');
			redirect('pemasaran/kampanye');
		}
		$row = $this->db->where('id', $id)->get('kampanye')->row();
		if (!$row) {
			show_404();
			return;
		}
		if (!in_array($row->status, array('rencana', 'berjalan'), TRUE)) {
			$this->session->set_flashdata('error', 'Anggaran hanya dapat disetujui untuk kampanye berstatus rencana atau berjalan.');
			redirect('pemasaran/kampanye');
		}
		if ($row->status === 'berjalan') {
			$real = $this->db->query("SELECT COALESCE(SUM(jumlah), 0) AS total FROM kampanye_biaya WHERE kampanye_id = ?", array($id))->row();
			$realisasi = $real ? (int) $real->total : 0;
			if ((int) $anggaran < $realisasi) {
				$this->session->set_flashdata('error', 'Anggaran tidak boleh di bawah realisasi biaya ('.rupiah($realisasi).').');
				redirect('pemasaran/kampanye');
			}
		}
		$this->db->where('id', $id)->update('kampanye', array(
			'anggaran' => (int) $anggaran,
			'disetujui_oleh' => $this->_staff_id(),
		));

		// Baca ulang: jangan laporkan sukses bila anggaran tidak benar-benar tersimpan.
		$cek = $this->db->where('id', $id)->get('kampanye')->row();
		if (!$cek || (int) $cek->anggaran !== (int) $anggaran || (int) $cek->disetujui_oleh !== (int) $this->_staff_id()) {
			$this->session->set_flashdata('error', 'Anggaran kampanye gagal disimpan. Muat ulang halaman lalu coba lagi.');
			redirect('pemasaran/kampanye');
		}
		if ($cek->status === 'rencana') {
			$this->session->set_flashdata('success', 'Anggaran disetujui '.rupiah((int) $anggaran).'. Kampanye masih berstatus rencana; klik Jalankan kampanye untuk memulai.');
		} else {
			$this->session->set_flashdata('success', 'Anggaran kampanye diperbarui menjadi '.rupiah((int) $anggaran).'.');
		}
		redirect('pemasaran/kampanye');
	}

	public function jalankan_kampanye()
	{
		$this->_wajib_post('pemasaran/kampanye');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$id = (int) $this->input->post('id');
		$row = $this->db->where('id', $id)->get('kampanye')->row();
		if (!$row) {
			show_404();
			return;
		}
		if ($row->status !== 'rencana') {
			$this->session->set_flashdata('error', 'Hanya kampanye berstatus rencana yang dapat dijalankan.');
			redirect('pemasaran/detail/'.$id);
		}
		if ((int) $row->anggaran < 1) {
			$this->session->set_flashdata('error', 'Kampanye tidak dapat dijalankan sebelum anggaran disetujui.');
			redirect('pemasaran/detail/'.$id);
		}
		$this->db->where('id', $id)->update('kampanye', array('status' => 'berjalan'));
		$cek = $this->db->where('id', $id)->get('kampanye')->row();
		if (!$cek || $cek->status !== 'berjalan') {
			$this->session->set_flashdata('error', 'Kampanye gagal dijalankan. Muat ulang halaman lalu coba lagi.');
		} else {
			$this->session->set_flashdata('success', 'Kampanye dijalankan.');
		}
		redirect('pemasaran/detail/'.$id);
	}

	public function selesaikan_kampanye()
	{
		$this->_wajib_post('pemasaran/kampanye');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$id = (int) $this->input->post('id');
		$row = $this->db->where('id', $id)->get('kampanye')->row();
		if (!$row) {
			show_404();
			return;
		}
		if ($row->status !== 'berjalan') {
			$this->session->set_flashdata('error', 'Hanya kampanye berjalan yang dapat diselesaikan.');
			redirect('pemasaran/detail/'.$id);
		}
		$this->db->where('id', $id)->update('kampanye', array('status' => 'selesai'));
		$cek = $this->db->where('id', $id)->get('kampanye')->row();
		if (!$cek || $cek->status !== 'selesai') {
			$this->session->set_flashdata('error', 'Kampanye gagal diselesaikan. Muat ulang halaman lalu coba lagi.');
		} else {
			$this->session->set_flashdata('success', 'Kampanye diselesaikan.');
		}
		redirect('pemasaran/detail/'.$id);
	}

	public function batalkan_kampanye()
	{
		$this->_wajib_post('pemasaran/kampanye');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$id = (int) $this->input->post('id');
		$row = $this->db->where('id', $id)->get('kampanye')->row();
		if (!$row) {
			show_404();
			return;
		}
		if (!in_array($row->status, array('rencana', 'berjalan'), TRUE)) {
			$this->session->set_flashdata('error', 'Hanya kampanye berstatus rencana atau berjalan yang dapat dibatalkan.');
			redirect('pemasaran/kampanye');
		}
		$biaya = (int) $this->db->where('kampanye_id', $id)->count_all_results('kampanye_biaya');
		if ($biaya > 0) {
			$this->session->set_flashdata('error', 'Kampanye tidak dapat dibatalkan karena sudah memiliki biaya.');
			redirect('pemasaran/kampanye');
		}
		$this->db->where('id', $id)->where_in('status', array('rencana', 'berjalan'))->update('kampanye', array('status' => 'batal'));
		$cek = $this->db->where('id', $id)->get('kampanye')->row();
		$biaya_cek = (int) $this->db->where('kampanye_id', $id)->count_all_results('kampanye_biaya');
		if (!$cek || $cek->status !== 'batal' || $biaya_cek > 0) {
			$this->session->set_flashdata('error', 'Kampanye gagal dibatalkan. Muat ulang halaman lalu coba lagi.');
		} else {
			$this->session->set_flashdata('success', 'Kampanye dibatalkan.');
		}
		redirect('pemasaran/kampanye');
	}

	public function detail($id = 0)
	{
		$this->_pastikan_tabel();
		$id = (int) $id;
		$data = $this->_base_data('kampanye');
		$row = $this->db->select('k.*, u.name AS penyetuju')
			->from('kampanye k')
			->join('users u', 'u.id = k.disetujui_oleh', 'left')
			->where('k.id', $id)->get()->row();
		if (!$row) {
			show_404();
			return;
		}
		$data['title'] = 'Detail Kampanye - '.site('name');
		$data['row'] = $row;
		$data['biaya'] = $this->db->where('kampanye_id', $id)->order_by('tanggal', 'DESC')->order_by('id', 'DESC')->get('kampanye_biaya')->result();
		$real = $this->db->query("SELECT COALESCE(SUM(jumlah), 0) AS total FROM kampanye_biaya WHERE kampanye_id = ?", array($id))->row();
		$realisasi = $real ? (int) $real->total : 0;
		$data['realisasi'] = $realisasi;
		$data['sisa'] = max(0, (int) $row->anggaran - $realisasi);
		$data['persen'] = (int) $row->anggaran > 0 ? round($realisasi * 100 / (int) $row->anggaran, 1) : NULL;
		$this->load->view('pemasaran/detail', $data);
	}

	public function simpan_biaya()
	{
		$this->_wajib_post('pemasaran/kampanye');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$this->form_validation->set_rules('uraian', 'Uraian', 'trim|required|max_length[150]');
		$_POST['jumlah'] = (string) rupiah_to_int($this->input->post('jumlah'));
		$this->form_validation->set_rules('jumlah', 'Jumlah biaya', 'trim|required|integer|greater_than[0]|less_than_equal_to[999999999999]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('pemasaran/kampanye');
		}

		$kampanye_id = (int) $this->input->post('kampanye_id');
		$tanggal = trim((string) $this->input->post('tanggal', TRUE));
		$kategori = (string) $this->input->post('kategori', TRUE);
		$jumlah = rupiah_to_int($this->input->post('jumlah'));
		if (!$this->_tanggal_valid($tanggal) || !in_array($kategori, $this->kategori_biaya, TRUE)) {
			$this->session->set_flashdata('error', 'Tanggal atau kategori biaya tidak valid.');
			redirect('pemasaran/kampanye');
		}

		// Transaksi + kunci baris kampanye agar dua pencatatan paralel tidak
		// melampaui anggaran.
		$this->db->trans_begin();
		$row = $this->db->query("SELECT * FROM kampanye WHERE id = ? FOR UPDATE", array($kampanye_id))->row();
		if (!$row) {
			$this->db->trans_rollback();
			show_404();
			return;
		}
		if ($row->status !== 'berjalan' || (int) $row->anggaran < 1) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Biaya hanya dapat dicatat pada kampanye berjalan dengan anggaran disetujui.');
			redirect('pemasaran/detail/'.$kampanye_id);
		}
		$sum = $this->db->query("SELECT COALESCE(SUM(jumlah), 0) AS total FROM kampanye_biaya WHERE kampanye_id = ?", array($kampanye_id))->row();
		$realisasi = $sum ? (int) $sum->total : 0;
		if ($realisasi + $jumlah > (int) $row->anggaran) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Biaya melebihi anggaran disetujui. Sisa anggaran: '.rupiah(max(0, (int) $row->anggaran - $realisasi)).'.');
			redirect('pemasaran/detail/'.$kampanye_id);
		}
		$this->db->insert('kampanye_biaya', array(
			'kampanye_id' => $kampanye_id,
			'tanggal' => $tanggal,
			'kategori' => $kategori,
			'uraian' => trim((string) $this->input->post('uraian', TRUE)),
			'jumlah' => $jumlah,
			'dibuat_oleh' => $this->_staff_id(),
			'created_at' => date('Y-m-d H:i:s'),
		));
		$this->db->trans_commit();
		$this->session->set_flashdata('success', 'Biaya kampanye dicatat.');
		redirect('pemasaran/detail/'.$kampanye_id);
	}

	public function hapus_biaya($id = 0)
	{
		$this->_wajib_post('pemasaran/kampanye');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('kampanye_biaya')->row();
		if (!$row) {
			show_404();
			return;
		}
		$kampanye = $this->db->where('id', (int) $row->kampanye_id)->get('kampanye')->row();
		if (!$kampanye || $kampanye->status === 'selesai') {
			$this->session->set_flashdata('error', 'Biaya tidak dapat dihapus karena kampanye sudah selesai.');
			redirect('pemasaran/detail/'.(int) $row->kampanye_id);
		}
		$this->db->where('id', $id)->delete('kampanye_biaya');
		$this->session->set_flashdata('success', 'Biaya kampanye dihapus.');
		redirect('pemasaran/detail/'.(int) $row->kampanye_id);
	}

	public function reklame()
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data('reklame');
		$data['title'] = 'Iklan & Reklame - '.site('name');

		$data['rows'] = $this->db->select('m.*, k.nama AS kampanye_nama')
			->from('media_reklame m')
			->join('kampanye k', 'k.id = m.kampanye_id', 'left')
			->order_by('m.mulai', 'DESC')->order_by('m.id', 'DESC')->limit(200)->get()->result();
		$data['terpasang'] = (int) $this->db->where('status', 'terpasang')->count_all_results('media_reklame');
		$data['segera_berakhir'] = (int) $this->db->where('status', 'terpasang')
			->where('selesai >=', date('Y-m-d'))
			->where('selesai <=', date('Y-m-d', strtotime('+14 days')))
			->count_all_results('media_reklame');
		$data['kampanye_list'] = $this->db->select('id, nama')->order_by('nama', 'ASC')->get('kampanye')->result();
		$data['edit'] = NULL;
		$edit_id = (int) $this->input->get('edit');
		if ($edit_id > 0) {
			$data['edit'] = $this->db->where('id', $edit_id)->get('media_reklame')->row();
		}
		$this->load->view('pemasaran/reklame', $data);
	}

	public function simpan_reklame()
	{
		$this->_wajib_post('pemasaran/reklame');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$this->form_validation->set_rules('lokasi', 'Lokasi', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('ukuran', 'Ukuran', 'trim|max_length[40]');
		$this->form_validation->set_rules('vendor', 'Vendor', 'trim|max_length[100]');
		$this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('pemasaran/reklame');
		}
		$jenis = (string) $this->input->post('jenis', TRUE);
		$status = (string) $this->input->post('status', TRUE);
		$mulai = trim((string) $this->input->post('mulai', TRUE));
		$selesai = trim((string) $this->input->post('selesai', TRUE));
		$kampanye_id = (int) $this->input->post('kampanye_id');
		if (!in_array($jenis, $this->jenis_reklame, TRUE) || !in_array($status, $this->status_reklame, TRUE)) {
			$this->session->set_flashdata('error', 'Jenis atau status reklame tidak valid.');
			redirect('pemasaran/reklame');
		}
		if (!$this->_tanggal_valid($mulai) || !$this->_tanggal_valid($selesai) || $selesai < $mulai) {
			$this->session->set_flashdata('error', 'Tanggal reklame tidak valid. Selesai tidak boleh sebelum mulai.');
			redirect('pemasaran/reklame');
		}
		if ($kampanye_id > 0 && $this->db->where('id', $kampanye_id)->count_all_results('kampanye') < 1) {
			$this->session->set_flashdata('error', 'Kampanye yang dipilih tidak ditemukan.');
			redirect('pemasaran/reklame');
		}

		$row = array(
			'kampanye_id' => $kampanye_id > 0 ? $kampanye_id : NULL,
			'jenis' => $jenis,
			'lokasi' => trim((string) $this->input->post('lokasi', TRUE)),
			'ukuran' => trim((string) $this->input->post('ukuran', TRUE)) ?: NULL,
			'vendor' => trim((string) $this->input->post('vendor', TRUE)) ?: NULL,
			'mulai' => $mulai,
			'selesai' => $selesai,
			'status' => $status,
			'catatan' => trim((string) $this->input->post('catatan', TRUE)) ?: NULL,
		);
		$id = (int) $this->input->post('id');
		if ($id > 0) {
			if ($this->db->where('id', $id)->count_all_results('media_reklame') < 1) {
				show_404();
				return;
			}
			$this->db->where('id', $id)->update('media_reklame', $row);
			$this->session->set_flashdata('success', 'Media reklame diperbarui.');
		} else {
			$row['kode'] = $this->_kode_baru('media_reklame', 'MD');
			$row['dibuat_oleh'] = $this->_staff_id();
			$row['created_at'] = date('Y-m-d H:i:s');
			$this->db->insert('media_reklame', $row);
			$this->session->set_flashdata('success', 'Media reklame ditambahkan.');
		}
		redirect('pemasaran/reklame');
	}

	public function hapus_reklame($id = 0)
	{
		$this->_wajib_post('pemasaran/reklame');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();
		$id = (int) $id;
		if ($this->db->where('id', $id)->count_all_results('media_reklame') < 1) {
			show_404();
			return;
		}
		$this->db->where('id', $id)->delete('media_reklame');
		$this->session->set_flashdata('success', 'Media reklame dihapus.');
		redirect('pemasaran/reklame');
	}

	public function sosmed()
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data('sosmed');
		$data['title'] = 'Sosial Media - '.site('name');

		$data['akun'] = $this->db->order_by('platform', 'ASC')->order_by('handle', 'ASC')->get('sosmed_akun')->result();

		$filter_akun = (int) $this->input->get('akun');
		$filter_status = trim((string) $this->input->get('status', TRUE));
		if (!in_array($filter_status, $this->status_konten, TRUE)) {
			$filter_status = '';
		}
		$sql = "SELECT c.*, a.platform, a.handle, k.nama AS kampanye_nama
			FROM konten_sosmed c
			JOIN sosmed_akun a ON a.id = c.akun_id
			LEFT JOIN kampanye k ON k.id = c.kampanye_id
			WHERE 1 = 1";
		$arg = array();
		if ($filter_akun > 0) {
			$sql .= " AND c.akun_id = ?";
			$arg[] = $filter_akun;
		}
		if ($filter_status !== '') {
			$sql .= " AND c.status = ?";
			$arg[] = $filter_status;
		}
		$sql .= " ORDER BY c.jadwal ASC, c.id ASC LIMIT 200";
		$data['konten'] = $this->db->query($sql, $arg)->result();
		$data['filter_akun'] = $filter_akun;
		$data['filter_status'] = $filter_status;

		$data['metrik'] = $this->db->select('m.*, a.platform, a.handle')
			->from('sosmed_metrik m')
			->join('sosmed_akun a', 'a.id = m.akun_id')
			->order_by('m.tanggal', 'DESC')->order_by('m.id', 'DESC')->limit(24)->get()->result();
		$data['kampanye_list'] = $this->db->select('id, nama')->order_by('nama', 'ASC')->get('kampanye')->result();

		$data['total_pengikut'] = $this->_total_pengikut();
		$data['pertumbuhan_30'] = $this->_pertumbuhan_pengikut(30);
		$eng = $this->db->query("SELECT COALESCE(SUM(interaksi), 0) AS interaksi, COALESCE(SUM(jangkauan), 0) AS jangkauan FROM konten_sosmed WHERE status = 'tayang'")->row();
		$data['engagement'] = ($eng && (int) $eng->jangkauan > 0) ? round((int) $eng->interaksi * 100 / (int) $eng->jangkauan, 2) : NULL;
		$data['jadwal_7'] = (int) $this->db->where('status', 'dijadwalkan')
			->where('jadwal >=', date('Y-m-d H:i:s'))
			->where('jadwal <=', date('Y-m-d H:i:s', strtotime('+7 days')))
			->count_all_results('konten_sosmed');

		$data['edit_konten'] = NULL;
		$edit_id = (int) $this->input->get('edit_konten');
		if ($edit_id > 0) {
			$data['edit_konten'] = $this->db->where('id', $edit_id)->get('konten_sosmed')->row();
		}
		$data['edit_metrik'] = NULL;
		$edit_metrik = (int) $this->input->get('edit_metrik');
		if ($edit_metrik > 0) {
			$data['edit_metrik'] = $this->db->where('id', $edit_metrik)->get('sosmed_metrik')->row();
		}
		$this->load->view('pemasaran/sosmed', $data);
	}

	public function simpan_akun()
	{
		$this->_wajib_post('pemasaran/sosmed');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$this->form_validation->set_rules('handle', 'Handle', 'trim|required|max_length[80]');
		$this->form_validation->set_rules('url', 'URL', 'trim|max_length[255]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('pemasaran/sosmed');
		}
		$platform = (string) $this->input->post('platform', TRUE);
		$handle = trim((string) $this->input->post('handle', TRUE));
		if (!in_array($platform, $this->platform, TRUE)) {
			$this->session->set_flashdata('error', 'Platform tidak valid.');
			redirect('pemasaran/sosmed');
		}
		if ($this->db->where('platform', $platform)->where('handle', $handle)->count_all_results('sosmed_akun') > 0) {
			$this->session->set_flashdata('error', 'Akun platform dan handle tersebut sudah ada.');
			redirect('pemasaran/sosmed');
		}
		$this->db->insert('sosmed_akun', array(
			'platform' => $platform,
			'handle' => $handle,
			'url' => trim((string) $this->input->post('url', TRUE)) ?: NULL,
			'is_active' => 1,
		));
		$this->session->set_flashdata('success', 'Akun sosial media ditambahkan.');
		redirect('pemasaran/sosmed');
	}

	public function toggle_akun($id = 0)
	{
		$this->_wajib_post('pemasaran/sosmed');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();
		$id = (int) $id;
		$row = $this->db->where('id', $id)->get('sosmed_akun')->row();
		if (!$row) {
			show_404();
			return;
		}
		$this->db->where('id', $id)->update('sosmed_akun', array('is_active' => (int) $row->is_active === 1 ? 0 : 1));
		$this->session->set_flashdata('success', 'Status akun sosial media diubah.');
		redirect('pemasaran/sosmed');
	}

	public function simpan_metrik()
	{
		$this->_wajib_post('pemasaran/sosmed');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$this->form_validation->set_rules('pengikut', 'Pengikut', 'trim|required|max_length[12]|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('jangkauan', 'Jangkauan', 'trim|required|max_length[12]|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('interaksi', 'Interaksi', 'trim|required|max_length[12]|integer|greater_than_equal_to[0]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('pemasaran/sosmed');
		}
		$akun_id = (int) $this->input->post('akun_id');
		$tanggal = trim((string) $this->input->post('tanggal', TRUE));
		if ($akun_id < 1 || $this->db->where('id', $akun_id)->count_all_results('sosmed_akun') < 1 || !$this->_tanggal_valid($tanggal)) {
			$this->session->set_flashdata('error', 'Akun atau tanggal metrik tidak valid.');
			redirect('pemasaran/sosmed');
		}
		$row = array(
			'pengikut' => (int) $this->input->post('pengikut'),
			'jangkauan' => (int) $this->input->post('jangkauan'),
			'interaksi' => (int) $this->input->post('interaksi'),
		);
		$ada = $this->db->where('akun_id', $akun_id)->where('tanggal', $tanggal)->get('sosmed_metrik')->row();
		if ($ada) {
			$this->db->where('id', (int) $ada->id)->update('sosmed_metrik', $row);
			$this->session->set_flashdata('success', 'Metrik periodik diperbarui.');
		} else {
			$row['akun_id'] = $akun_id;
			$row['tanggal'] = $tanggal;
			$this->db->insert('sosmed_metrik', $row);
			$this->session->set_flashdata('success', 'Metrik periodik dicatat.');
		}
		redirect('pemasaran/sosmed');
	}

	public function simpan_konten()
	{
		$this->_wajib_post('pemasaran/sosmed');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$this->form_validation->set_rules('judul', 'Judul', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('link', 'Link', 'trim|max_length[255]');
		$this->form_validation->set_rules('caption', 'Caption', 'trim|max_length[500]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('pemasaran/sosmed');
		}
		$akun_id = (int) $this->input->post('akun_id');
		$kampanye_id = (int) $this->input->post('kampanye_id');
		$jenis = (string) $this->input->post('jenis', TRUE);
		$status = (string) $this->input->post('status', TRUE);
		$jadwal_raw = trim((string) $this->input->post('jadwal', TRUE));
		$jadwal = str_replace('T', ' ', $jadwal_raw);
		if (strlen($jadwal) === 16) {
			$jadwal .= ':00';
		}
		$dt = DateTime::createFromFormat('Y-m-d H:i:s', $jadwal);
		if ($akun_id < 1 || $this->db->where('id', $akun_id)->count_all_results('sosmed_akun') < 1
			|| !in_array($jenis, $this->jenis_konten, TRUE) || !in_array($status, $this->status_konten, TRUE)
			|| !$dt || $dt->format('Y-m-d H:i:s') !== $jadwal) {
			$this->session->set_flashdata('error', 'Akun, jenis, status, atau jadwal konten tidak valid.');
			redirect('pemasaran/sosmed');
		}
		if ($kampanye_id > 0 && $this->db->where('id', $kampanye_id)->count_all_results('kampanye') < 1) {
			$this->session->set_flashdata('error', 'Kampanye konten tidak ditemukan.');
			redirect('pemasaran/sosmed');
		}
		$row = array(
			'akun_id' => $akun_id,
			'kampanye_id' => $kampanye_id > 0 ? $kampanye_id : NULL,
			'judul' => trim((string) $this->input->post('judul', TRUE)),
			'jenis' => $jenis,
			'jadwal' => $jadwal,
			'status' => $status,
			'link' => trim((string) $this->input->post('link', TRUE)) ?: NULL,
			'caption' => trim((string) $this->input->post('caption', TRUE)) ?: NULL,
		);
		$id = (int) $this->input->post('id');
		if ($id > 0) {
			if ($this->db->where('id', $id)->count_all_results('konten_sosmed') < 1) {
				show_404();
				return;
			}
			$this->db->where('id', $id)->update('konten_sosmed', $row);
			$this->session->set_flashdata('success', 'Konten diperbarui.');
		} else {
			$row['dibuat_oleh'] = $this->_staff_id();
			$row['created_at'] = date('Y-m-d H:i:s');
			$this->db->insert('konten_sosmed', $row);
			$this->session->set_flashdata('success', 'Konten ditambahkan.');
		}
		redirect('pemasaran/sosmed');
	}

	public function tayang_konten()
	{
		$this->_wajib_post('pemasaran/sosmed');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$this->form_validation->set_rules('jangkauan', 'Jangkauan', 'trim|max_length[12]|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('interaksi', 'Interaksi', 'trim|max_length[12]|integer|greater_than_equal_to[0]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('pemasaran/sosmed');
		}
		$id = (int) $this->input->post('id');
		$row = $this->db->where('id', $id)->get('konten_sosmed')->row();
		if (!$row) {
			show_404();
			return;
		}
		$this->db->where('id', $id)->update('konten_sosmed', array(
			'status' => 'tayang',
			'jangkauan' => (int) $this->input->post('jangkauan'),
			'interaksi' => (int) $this->input->post('interaksi'),
		));
		$this->session->set_flashdata('success', 'Konten ditandai tayang.');
		redirect('pemasaran/sosmed');
	}

	public function strategi()
	{
		$this->_pastikan_tabel();
		$data = $this->_base_data('strategi');
		$data['title'] = 'Strategi Marketing - '.site('name');
		$data['rows'] = $this->db->order_by('id', 'DESC')->limit(100)->get('strategi_marketing')->result();
		$data['edit'] = NULL;
		$edit_id = (int) $this->input->get('edit');
		if ($edit_id > 0) {
			$data['edit'] = $this->db->where('id', $edit_id)->get('strategi_marketing')->row();
		}
		$this->load->view('pemasaran/strategi', $data);
	}

	public function simpan_strategi()
	{
		$this->_wajib_post('pemasaran/strategi');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();

		$this->form_validation->set_rules('judul', 'Judul', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('periode', 'Periode', 'trim|max_length[20]');
		$this->form_validation->set_rules('isi', 'Isi', 'trim|max_length[5000]');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
			redirect('pemasaran/strategi');
		}
		$jenis = (string) $this->input->post('jenis', TRUE);
		$status = (string) $this->input->post('status', TRUE);
		if (!in_array($jenis, $this->jenis_strategi, TRUE) || !in_array($status, $this->status_strategi, TRUE)) {
			$this->session->set_flashdata('error', 'Jenis atau status strategi tidak valid.');
			redirect('pemasaran/strategi');
		}
		$row = array(
			'judul' => trim((string) $this->input->post('judul', TRUE)),
			'jenis' => $jenis,
			'periode' => trim((string) $this->input->post('periode', TRUE)) ?: NULL,
			'isi' => (string) $this->input->post('isi'),
			'status' => $status,
			'updated_at' => date('Y-m-d H:i:s'),
		);
		$id = (int) $this->input->post('id');
		if ($id > 0) {
			if ($this->db->where('id', $id)->count_all_results('strategi_marketing') < 1) {
				show_404();
				return;
			}
			$this->db->where('id', $id)->update('strategi_marketing', $row);
			$this->session->set_flashdata('success', 'Strategi diperbarui.');
		} else {
			$row['dibuat_oleh'] = $this->_staff_id();
			$this->db->insert('strategi_marketing', $row);
			$this->session->set_flashdata('success', 'Strategi ditambahkan.');
		}
		redirect('pemasaran/strategi');
	}

	public function hapus_strategi($id = 0)
	{
		$this->_wajib_post('pemasaran/strategi');
		require_permission('pemasaran.manage');
		$this->_pastikan_tabel();
		$id = (int) $id;
		if ($this->db->where('id', $id)->count_all_results('strategi_marketing') < 1) {
			show_404();
			return;
		}
		$this->db->where('id', $id)->delete('strategi_marketing');
		$this->session->set_flashdata('success', 'Strategi dihapus.');
		redirect('pemasaran/strategi');
	}

	public function analisis()
	{
		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$dexpra = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(o.selesai_at, o.created_at)' : 'o.created_at';
		$data = $this->_base_data('analisis');
		$data['title'] = 'Analisis Pemasaran - '.site('name');

		$dari = trim((string) $this->input->get('dari', TRUE));
		$sampai = trim((string) $this->input->get('sampai', TRUE));
		if (!$this->_tanggal_valid($dari)) {
			$dari = date('Y-m-d', strtotime('-29 days'));
		}
		if (!$this->_tanggal_valid($sampai)) {
			$sampai = date('Y-m-d');
		}
		if ($dari > $sampai) {
			$tmp = $dari;
			$dari = $sampai;
			$sampai = $tmp;
		}
		$range = array($dari.' 00:00:00', $sampai.' 23:59:59');
		$data['dari'] = $dari;
		$data['sampai'] = $sampai;

		$order = $this->db->query(
			"SELECT COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?",
			$range
		)->row();
		$jumlah = $order ? (int) $order->jumlah : 0;
		$omzet = $order ? (int) $order->omzet : 0;
		$data['omzet'] = $omzet;
		$data['jumlah'] = $jumlah;
		$data['rata'] = $jumlah > 0 ? (int) round($omzet / $jumlah) : 0;

		$data['produk'] = $this->db->query(
			"SELECT oi.product_name, SUM(oi.qty) AS qty, SUM(oi.subtotal) AS omzet
			 FROM order_items oi JOIN orders o ON o.id = oi.order_id
			 WHERE o.status = 'selesai' AND $dexpra BETWEEN ? AND ?
			 GROUP BY oi.product_id, oi.product_name ORDER BY omzet DESC LIMIT 10",
			$range
		)->result();

		// Tidak ada kolom kanal di orders. Pembagian ini perkiraan dari jenis pesanan.
		$data['kanal'] = $this->db->query(
			"SELECT CASE order_type
				WHEN 'instore' THEN 'POS (instore)'
				WHEN 'delivery' THEN 'Web (delivery)'
				WHEN 'pickup' THEN 'Pickup (POS atau web)'
				ELSE CONCAT('Lainnya (', order_type, ')') END AS nama,
				COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY nama ORDER BY omzet DESC",
			$range
		)->result();

		$data['jenis'] = $this->db->query(
			"SELECT order_type, COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY order_type ORDER BY omzet DESC",
			$range
		)->result();

		$data['wilayah'] = $this->db->query(
			"SELECT COALESCE(NULLIF(address_city, ''), '(tanpa kota)') AS nama, COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY nama ORDER BY omzet DESC LIMIT 10",
			$range
		)->result();

		$data['tren'] = $this->db->query(
			"SELECT DATE(created_at) AS tanggal, COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet
			 FROM orders WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?
			 GROUP BY DATE(created_at) ORDER BY tanggal ASC",
			$range
		)->result();
		$max = 0;
		foreach ($data['tren'] as $t) {
			$max = max($max, (int) $t->omzet);
		}
		$data['max_tren'] = $max;

		// Efektivitas kampanye: indikatif, tanpa atribusi per pesanan.
		$data['efektivitas'] = array();
		$kampanye = $this->db->where_in('status', array('berjalan', 'selesai'))->order_by('mulai', 'DESC')->get('kampanye')->result();
		foreach ($kampanye as $k) {
			$awal = $k->mulai;
			$akhir = $k->selesai;
			$hari = (int) floor((strtotime($akhir) - strtotime($awal)) / 86400) + 1;
			if ($hari < 1) {
				$hari = 1;
			}
			$prev_akhir = date('Y-m-d', strtotime($awal.' -1 day'));
			$prev_awal = date('Y-m-d', strtotime($prev_akhir.' -'.($hari - 1).' days'));
			$now = $this->db->query(
				"SELECT COALESCE(SUM(total), 0) AS omzet FROM orders
				 WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?",
				array($awal.' 00:00:00', $akhir.' 23:59:59')
			)->row();
			$prev = $this->db->query(
				"SELECT COALESCE(SUM(total), 0) AS omzet FROM orders
				 WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?",
				array($prev_awal.' 00:00:00', $prev_akhir.' 23:59:59')
			)->row();
			$biaya = $this->db->query("SELECT COALESCE(SUM(jumlah), 0) AS total FROM kampanye_biaya WHERE kampanye_id = ?", array((int) $k->id))->row();
			$omzet_k = $now ? (int) $now->omzet : 0;
			$prev_k = $prev ? (int) $prev->omzet : 0;
			$biaya_k = $biaya ? (int) $biaya->total : 0;
			$data['efektivitas'][] = array(
				'kode' => $k->kode,
				'nama' => $k->nama,
				'status' => $k->status,
				'mulai' => $k->mulai,
				'selesai' => $k->selesai,
				'omzet' => $omzet_k,
				'prev' => $prev_k,
				'pertumbuhan' => $prev_k > 0 ? round(($omzet_k - $prev_k) * 100 / $prev_k, 1) : NULL,
				'biaya' => $biaya_k,
				'per_biaya' => $biaya_k > 0 ? round(($omzet_k - $prev_k) / $biaya_k, 2) : NULL,
			);
		}

		$this->load->view('pemasaran/analisis', $data);
	}

	/** Kartu dasar setiap halaman. */
	protected function _base_data($tab)
	{
		return array(
			'active' => 'pemasaran',
			'tab_active' => $tab,
			'flash' => $this->session->flashdata('success'),
			'error' => $this->session->flashdata('error'),
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash(),
			'can_manage' => has_permission('pemasaran.manage'),
			'can_anggaran' => has_permission('pemasaran.anggaran'),
		);
	}

	protected function _staff_id()
	{
		$id = (int) $this->session->userdata('staff_id');
		return $id > 0 ? $id : NULL;
	}

	protected function _wajib_post($redirect)
	{
		if ($this->input->method() !== 'post') {
			redirect($redirect);
		}
	}

	protected function _pastikan_tabel()
	{
		if (!$this->db->table_exists('kampanye')) {
			show_error('Tabel pemasaran belum tersedia. Jalankan migration <strong>022_pemasaran.sql</strong> terlebih dahulu.', 500, 'Pemasaran belum siap');
		}
	}

	protected function _tanggal_valid($nilai)
	{
		$dt = DateTime::createFromFormat('Y-m-d', (string) $nilai);
		return $dt && $dt->format('Y-m-d') === (string) $nilai;
	}

	protected function _periode_valid($nilai)
	{
		$dt = DateTime::createFromFormat('Y-m', (string) $nilai);
		return $dt && $dt->format('Y-m') === (string) $nilai;
	}

	/** Kode berurutan buatan server, unik per tabel. */
	protected function _kode_baru($table, $prefix)
	{
		$awal = $prefix.'-'.date('ymd').'-';
		for ($i = 0; $i < 50; $i++) {
			$kode = $awal.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
			if ($this->db->where('kode', $kode)->count_all_results($table) < 1) {
				return $kode;
			}
		}
		return $awal.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
	}

	/** Total pengikut dari metrik terbaru tiap akun aktif. */
	protected function _total_pengikut()
	{
		$row = $this->db->query(
			"SELECT COALESCE(SUM(m.pengikut), 0) AS total
			 FROM sosmed_akun a
			 LEFT JOIN (SELECT akun_id, MAX(tanggal) AS tgl FROM sosmed_metrik GROUP BY akun_id) lm ON lm.akun_id = a.id
			 LEFT JOIN sosmed_metrik m ON m.akun_id = a.id AND m.tanggal = lm.tgl
			 WHERE a.is_active = 1"
		)->row();
		return $row ? (int) $row->total : 0;
	}

	/** Pertumbuhan pengikut dalam N hari terakhir (indikatif). */
	protected function _pertumbuhan_pengikut($hari)
	{
		$akun = $this->db->where('is_active', 1)->get('sosmed_akun')->result();
		$tumbuh = 0;
		foreach ($akun as $a) {
			$akhir = $this->db->where('akun_id', (int) $a->id)->order_by('tanggal', 'DESC')->order_by('id', 'DESC')->limit(1)->get('sosmed_metrik')->row();
			$awal = $this->db->where('akun_id', (int) $a->id)
				->where('tanggal <=', date('Y-m-d', strtotime('-'.$hari.' days')))
				->order_by('tanggal', 'DESC')->order_by('id', 'DESC')->limit(1)->get('sosmed_metrik')->row();
			if (!$awal) {
				$awal = $this->db->where('akun_id', (int) $a->id)->order_by('tanggal', 'ASC')->order_by('id', 'ASC')->limit(1)->get('sosmed_metrik')->row();
			}
			if ($akhir && $awal) {
				$tumbuh += (int) $akhir->pengikut - (int) $awal->pengikut;
			}
		}
		return $tumbuh;
	}
}

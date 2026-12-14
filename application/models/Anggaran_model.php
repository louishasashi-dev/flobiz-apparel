<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Anggaran v2 tahap 1: atur dan pantau pagu bulanan per pos.
 * TIDAK membatasi transaksi; hanya perencanaan dan perbandingan realisasi.
 * Acuan: target_penjualan periode, jika kosong rata-rata omzet kotor 3 bulan
 * sebelumnya (definisi Laporan: items_total + base_fee + delivery_fee).
 */
class Anggaran_model extends CI_Model {

	/** Definisi pos: label, mode default, dan persen default (khusus bagi sisa). */
	protected $pos_definisi = array(
		'bahan_baku' => array('label' => 'Bahan Baku', 'mode' => 'otomatis', 'persen' => NULL),
		'produksi'   => array('label' => 'Produksi', 'mode' => 'otomatis', 'persen' => NULL),
		'gaji'       => array('label' => 'Gaji', 'mode' => 'manual', 'persen' => NULL),
		'tetap'      => array('label' => 'Biaya Tetap', 'mode' => 'manual', 'persen' => NULL),
		'variabel'   => array('label' => 'Biaya Variabel', 'mode' => 'manual', 'persen' => NULL),
		'sales'      => array('label' => 'Sales', 'mode' => 'otomatis', 'persen' => 30),
		'marketing'  => array('label' => 'Marketing', 'mode' => 'otomatis', 'persen' => 30),
		'insentif'   => array('label' => 'Insentif', 'mode' => 'otomatis', 'persen' => 30),
	);

	protected $pos_sisa = array('sales', 'marketing', 'insentif');

	/** Pos yang hanya boleh otomatis; input manual diabaikan server. */
	protected $pos_otomatis = array('bahan_baku', 'produksi', 'sales', 'marketing', 'insentif');

	public function siap()
	{
		return $this->db->table_exists('anggaran_utama') && $this->db->table_exists('anggaran_pos');
	}

	public function pos_definisi()
	{
		return $this->pos_definisi;
	}

	public function periode_valid($periode)
	{
		$dt = DateTime::createFromFormat('Y-m', (string) $periode);
		return (bool) ($dt && $dt->format('Y-m') === (string) $periode);
	}

	/**
	 * Hitung pagu per pos. $laba_override dipakai simpan() agar validasi memakai
	 * laba minimum yang baru diisi, bukan nilai tersimpan.
	 */
	public function hitung($periode, $laba_override = NULL)
	{
		if (!$this->periode_valid($periode)) {
			$periode = date('Y-m');
		}
		$utama = $this->siap() ? $this->db->where('periode', $periode)->get('anggaran_utama')->row() : NULL;
		list($acuan, $sumber) = $this->_acuan($periode);
		$rasio = $this->_rasio_hpp();
		$laba_persen = $laba_override !== NULL
			? (float) $laba_override
			: ($utama ? (float) $utama->laba_min_persen : 10.0);
		$laba_nilai = (int) round($acuan * $laba_persen / 100);

		$auto = array();
		$hpp_total = (int) round($acuan * $rasio);
		list($dasar_bahan, $dasar_produksi) = $this->_bobot_bahan_produksi();
		$bobot = $dasar_bahan + $dasar_produksi;
		$auto['bahan_baku'] = $bobot > 0 ? (int) round($hpp_total * $dasar_bahan / $bobot) : 0;
		$auto['produksi'] = $bobot > 0 ? $hpp_total - $auto['bahan_baku'] : 0;
		$auto['gaji'] = $this->_rata_biaya($periode, 'gaji');
		$auto['tetap'] = $this->_rata_biaya($periode, 'tetap');
		$auto['variabel'] = $this->_rata_biaya($periode, 'variabel');

		$dasar_pos = $auto['bahan_baku'] + $auto['produksi'] + $auto['gaji'] + $auto['tetap'] + $auto['variabel'];
		$sisa = $acuan - $laba_nilai - $dasar_pos;
		$sisa_pos = max(0, $sisa);

		$saved = array();
		if ($this->siap()) {
			foreach ($this->db->where('periode', $periode)->get('anggaran_pos')->result() as $r) {
				$saved[(string) $r->pos] = $r;
			}
		}

		$rows = array();
		$total = 0;
		foreach ($this->pos_definisi as $key => $def) {
			$mode = isset($saved[$key]) ? (string) $saved[$key]->mode : $def['mode'];
			if (!in_array($mode, array('manual', 'otomatis'), TRUE)) {
				$mode = $def['mode'];
			}
			if (in_array($key, $this->pos_otomatis, TRUE)) {
				$mode = 'otomatis';
			}
			$persen = isset($saved[$key]) && $saved[$key]->persen !== NULL
				? (float) $saved[$key]->persen
				: $def['persen'];
			if (in_array($key, $this->pos_sisa, TRUE)) {
				$auto[$key] = (int) round($sisa_pos * (float) $persen / 100);
				$jumlah = $mode === 'manual'
					? (isset($saved[$key]) ? (int) $saved[$key]->jumlah : 0)
					: $auto[$key];
			} else {
				$jumlah = ($mode === 'manual' && isset($saved[$key])) ? (int) $saved[$key]->jumlah : (int) $auto[$key];
			}
			$rows[$key] = array(
				'pos' => $key,
				'label' => $def['label'],
				'mode' => $mode,
				'persen' => $persen,
				'jumlah' => $jumlah,
				'otomatis' => (int) $auto[$key],
				'paksa' => in_array($key, $this->pos_otomatis, TRUE),
			);
			$total += $jumlah;
		}

		return array(
			'periode' => $periode,
			'acuan' => $acuan,
			'acuan_sumber' => $sumber,
			'rasio_hpp' => $rasio,
			'laba_min_persen' => $laba_persen,
			'laba_min' => $laba_nilai,
			'sisa' => $sisa,
			'total' => $total,
			'sisa_setelah_pos' => $acuan - $laba_nilai - $total,
			'rows' => $rows,
			'utama' => $utama,
		);
	}

	/** Realisasi bulan berjalan per pos (angka pembanding, bukan pembatas). */
	public function realisasi($periode)
	{
		$mulai = $periode.'-01';
		$akhir = date('Y-m-t', strtotime($mulai));
		$out = array_fill_keys(array_keys($this->pos_definisi), 0);

		if ($this->db->table_exists('belanja_bahan')) {
			$row = $this->db->select('COALESCE(SUM(total),0) AS total', FALSE)->from('belanja_bahan')
				->where_in('status', array('dipesan', 'diterima'))
				->where('tanggal >=', $mulai)->where('tanggal <=', $akhir)->get()->row();
			$out['bahan_baku'] = $row ? (int) $row->total : 0;
		}
		if ($this->db->table_exists('produksi') && $this->db->field_exists('total_biaya', 'produksi')) {
			$expr = $this->_produksi_bulan_expr();
			$row = $this->db->query(
				"SELECT COALESCE(SUM(total_biaya),0) AS total FROM produksi
				 WHERE status IN ('diproses','selesai') AND DATE($expr) >= ? AND DATE($expr) <= ?",
				array($mulai, $akhir)
			)->row();
			$out['produksi'] = $row ? (int) $row->total : 0;
		}
		$out['gaji'] = $this->_sum_biaya($mulai, $akhir, 'gaji');
		$out['tetap'] = $this->_sum_biaya($mulai, $akhir, 'tetap');
		$out['variabel'] = $this->_sum_biaya($mulai, $akhir, 'variabel');
		$out['sales'] = $this->_sum_biaya($mulai, $akhir, 'sales');
		$out['marketing'] = $this->_sum_biaya($mulai, $akhir, 'marketing');
		$out['insentif'] = $this->_sum_biaya($mulai, $akhir, 'insentif');
		return $out;
	}

	/** Total kampanye_biaya bulan itu, hanya untuk pembanding. */
	public function realisasi_kampanye($periode)
	{
		if (!$this->db->table_exists('kampanye_biaya')) {
			return 0;
		}
		$row = $this->db->select('COALESCE(SUM(jumlah),0) AS total', FALSE)->from('kampanye_biaya')
			->where('tanggal >=', $periode.'-01')
			->where('tanggal <=', date('Y-m-t', strtotime($periode.'-01')))
			->get()->row();
		return $row ? (int) $row->total : 0;
	}

	/**
	 * Pagu pos periode; NULL bila belum diatur. $kunci = FOR UPDATE (wajib di
	 * dalam transaksi pemanggil) agar dua transaksi tidak melewati pagu bersamaan.
	 */
	public function pagu_pos($periode, $pos, $kunci = FALSE)
	{
		if (!$this->siap() || !$this->periode_valid($periode)) {
			return NULL;
		}
		$sql = 'SELECT jumlah FROM anggaran_pos WHERE periode = ? AND pos = ? LIMIT 1';
		if ($kunci) {
			$sql .= ' FOR UPDATE';
		}
		$row = $this->db->query($sql, array($periode, $pos))->row();
		return $row ? (int) $row->jumlah : NULL;
	}

	/**
	 * Cek pagu pos bahan baku. NULL = pagu belum diatur (pemanggil pakai aturan lama).
	 * $kecuali_id: baris belanja yang tidak dihitung (dipakai saat terima).
	 */
	public function cek_belanja($periode, $total, $kecuali_id = 0)
	{
		$pagu = $this->pagu_pos($periode, 'bahan_baku', TRUE);
		if ($pagu === NULL || !$this->db->table_exists('belanja_bahan')) {
			return NULL;
		}
		$mulai = $periode.'-01';
		$sql = 'SELECT COALESCE(SUM(total),0) AS total FROM belanja_bahan
			WHERE status IN (?,?) AND tanggal >= ? AND tanggal <= ?';
		$param = array('dipesan', 'diterima', $mulai, date('Y-m-t', strtotime($mulai)));
		if ((int) $kecuali_id > 0) {
			$sql .= ' AND id <> ?';
			$param[] = (int) $kecuali_id;
		}
		$row = $this->db->query($sql, $param)->row();
		$terpakai = $row ? (int) $row->total : 0;
		return $this->_batas('Belanja', 'bahan baku', $periode, $pagu, $terpakai, (int) $total);
	}

	protected function _produksi_bulan_expr()
	{
		$has = $this->db->field_exists('diproses_at', 'produksi');
		return $has ? 'COALESCE(diproses_at, selesai_at, tanggal)' : 'COALESCE(selesai_at, tanggal)';
	}

	/** Cek pagu pos produksi; NULL = pagu belum diatur (lolos). Terpakai: diproses+selesai. */
	public function cek_produksi($periode, $total)
	{
		$pagu = $this->pagu_pos($periode, 'produksi', TRUE);
		if ($pagu === NULL || !$this->db->table_exists('produksi')) {
			return NULL;
		}
		$mulai = $periode.'-01'; $akhir = date('Y-m-t', strtotime($mulai));
		$expr = $this->_produksi_bulan_expr();
		$row = $this->db->query(
			"SELECT COALESCE(SUM(total_biaya),0) AS total FROM produksi
			 WHERE status IN ('diproses','selesai') AND DATE($expr) >= ? AND DATE($expr) <= ?",
			array($mulai, $akhir)
		)->row();
		$terpakai = $row ? (int) $row->total : 0;
		return $this->_batas('Produksi', 'produksi', $periode, $pagu, $terpakai, (int) $total);
	}

	/** Ringkasan pagu + terpakai + sisa pos produksi. Terpakai: diproses+selesai. */
	public function ringkasan_produksi($periode)
	{
		$pagu = $this->pagu_pos($periode, 'produksi');
		$terpakai = 0;
		if ($pagu !== NULL && $this->db->table_exists('produksi')) {
			$mulai = $periode.'-01'; $akhir = date('Y-m-t', strtotime($mulai));
			$expr = $this->_produksi_bulan_expr();
			$row = $this->db->query(
				"SELECT COALESCE(SUM(total_biaya),0) AS total FROM produksi
				 WHERE status IN ('diproses','selesai') AND DATE($expr) >= ? AND DATE($expr) <= ?",
				array($mulai, $akhir)
			)->row();
			$terpakai = $row ? (int) $row->total : 0;
		}
		return array('pagu' => $pagu, 'terpakai' => $terpakai, 'sisa' => $pagu !== NULL ? max(0, $pagu - $terpakai) : NULL);
	}

	/** Pesan tolak seragam: pagu, terpakai, sisa, transaksi. */
	protected function _batas($label, $pos, $periode, $pagu, $terpakai, $tambahan)
	{
		if ($terpakai + $tambahan <= $pagu) {
			return array(TRUE, '');
		}
		$sisa = max(0, $pagu - $terpakai);
		return array(FALSE, $label.' ditolak: melebihi pagu '.$pos.' '.$periode.'. Pagu '.$this->_rp($pagu).', terpakai '.$this->_rp($terpakai).', sisa '.$this->_rp($sisa).', transaksi ini '.$this->_rp($tambahan).'.');
	}

	/**
	 * Simpan anggaran utama + pos dalam satu transaksi.
	 * Return array($ok, $pesan, $data).
	 */
	public function simpan($periode, $post)
	{
		if (!$this->periode_valid($periode)) {
			return array(FALSE, 'Periode anggaran tidak valid (format YYYY-MM).', NULL);
		}
		if (!$this->siap()) {
			return array(FALSE, 'Tabel anggaran belum tersedia. Jalankan migration 023_anggaran_v2.sql.', NULL);
		}
		$laba = trim((string) $this->input_post($post, 'laba_min_persen'));
		if ($laba === '' || !preg_match('/^\d{1,3}(\.\d{1,2})?$/', $laba) || (float) $laba > 100) {
			return array(FALSE, 'Laba minimum harus angka 0-100 (maks 2 desimal).', NULL);
		}

		$data = $this->hitung($periode, (float) $laba);
		if ($data['acuan'] < 1) {
			return array(FALSE, 'Acuan kosong: isi target penjualan periode ini atau pastikan ada omzet 3 bulan sebelumnya.', $data);
		}

		$mode_in = $this->input_post($post, 'mode');
		$persen_in = $this->input_post($post, 'persen');
		$jumlah_in = $this->input_post($post, 'jumlah');
		$mode_in = is_array($mode_in) ? $mode_in : array();
		$persen_in = is_array($persen_in) ? $persen_in : array();
		$jumlah_in = is_array($jumlah_in) ? $jumlah_in : array();

		$rows = array();
		$total = 0;
		$persen_sisa = 0;
		$mode_pos = array();
		foreach ($this->pos_definisi as $key => $def) {
			$mode = isset($mode_in[$key]) ? trim((string) $mode_in[$key]) : $def['mode'];
			if (!in_array($mode, array('manual', 'otomatis'), TRUE)) {
				return array(FALSE, 'Mode pos '.$def['label'].' tidak valid.', $data);
			}
			if (in_array($key, $this->pos_otomatis, TRUE)) {
				$mode = 'otomatis';
			}
			$mode_pos[$key] = $mode;
		}

		/* Tahap 1: pos dasar. Diisi lebih dulu agar sisa untuk pos berikutnya
		   memakai angka manual yang baru dikirim, bukan angka otomatis lama. */
		foreach ($this->pos_definisi as $key => $def) {
			if (in_array($key, $this->pos_sisa, TRUE)) {
				continue;
			}
			$mode = $mode_pos[$key];
			if ($mode === 'manual') {
				$raw = isset($jumlah_in[$key]) ? trim((string) $jumlah_in[$key]) : '0';
				if ($raw === '') {
					$raw = '0';
				}
				if (!preg_match('/^\d{1,12}$/', $raw)) {
					return array(FALSE, 'Jumlah pos '.$def['label'].' harus angka bulat 0-12 digit.', $data);
				}
				$jumlah = (int) $raw;
			} else {
				$jumlah = (int) $data['rows'][$key]['otomatis'];
			}
			$rows[$key] = array('pos' => $key, 'mode' => $mode, 'persen' => NULL, 'jumlah' => $jumlah);
			$total += $jumlah;
		}

		$sisa_aktual = (int) $data['acuan'] - (int) $data['laba_min'] - $total;
		if ($sisa_aktual < 0) {
			return array(FALSE, 'Sisa negatif: pagu pos dasar melebihi acuan dikurangi laba minimum ('.$this->_rp($sisa_aktual).').', $data);
		}

		/* Tahap 2: pos sisa (sales, marketing, insentif). */
		foreach ($this->pos_definisi as $key => $def) {
			if (!in_array($key, $this->pos_sisa, TRUE)) {
				continue;
			}
			$mode = $mode_pos[$key];
			$raw = isset($persen_in[$key]) ? trim((string) $persen_in[$key]) : (string) $def['persen'];
			if ($raw === '' || !preg_match('/^\d{1,3}$/', $raw) || (int) $raw > 100) {
				return array(FALSE, 'Persen pos '.$def['label'].' harus angka 0-100.', $data);
			}
			$persen = (int) $raw;
			if ($mode === 'manual') {
				$raw = isset($jumlah_in[$key]) ? trim((string) $jumlah_in[$key]) : '0';
				if ($raw === '') {
					$raw = '0';
				}
				if (!preg_match('/^\d{1,12}$/', $raw)) {
					return array(FALSE, 'Jumlah pos '.$def['label'].' harus angka bulat 0-12 digit.', $data);
				}
				$jumlah = (int) $raw;
			} else {
				$jumlah = (int) round($sisa_aktual * $persen / 100);
				$persen_sisa += $persen;
			}
			$rows[$key] = array('pos' => $key, 'mode' => $mode, 'persen' => $persen, 'jumlah' => $jumlah);
			$total += $jumlah;
		}

		if ($persen_sisa > 100) {
			return array(FALSE, 'Total persen sales + marketing + insentif maksimal 100 (sekarang '.$persen_sisa.').', $data);
		}
		if ($total > $data['acuan'] - $data['laba_min']) {
			return array(FALSE, 'Total semua pos ('.$this->_rp($total).') melebihi acuan dikurangi laba minimum ('.$this->_rp($data['acuan'] - $data['laba_min']).').', $data);
		}

		$utama = array(
			'periode' => $periode,
			'acuan' => (int) $data['acuan'],
			'rasio_hpp' => round((float) $data['rasio_hpp'], 4),
			'laba_min_persen' => round((float) $laba, 2),
			'diatur_oleh' => $this->_staff_id(),
			'updated_at' => date('Y-m-d H:i:s'),
		);

		$this->db->trans_begin();
		$ada = $this->db->where('periode', $periode)->count_all_results('anggaran_utama') > 0;
		if ($ada) {
			$this->db->where('periode', $periode)->update('anggaran_utama', $utama);
		} else {
			$this->db->insert('anggaran_utama', $utama);
		}
		$this->db->where('periode', $periode)->delete('anggaran_pos');
		foreach ($rows as $r) {
			$this->db->insert('anggaran_pos', array(
				'periode' => $periode,
				'pos' => $r['pos'],
				'mode' => $r['mode'],
				'persen' => $r['persen'],
				'jumlah' => $r['jumlah'],
			));
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array(FALSE, 'Anggaran gagal disimpan. Silakan coba lagi.', $data);
		}
		$this->db->trans_commit();

		$cek = $this->db->where('periode', $periode)->get('anggaran_utama')->row();
		if (!$cek || (int) $cek->acuan !== (int) $data['acuan']) {
			return array(FALSE, 'Anggaran gagal diverifikasi setelah disimpan. Muat ulang halaman.', NULL);
		}
		return array(TRUE, 'Anggaran periode '.$periode.' disimpan. Total pagu pos '.$this->_rp($total).'.', NULL);
	}

	/** Acuan: target penjualan, atau rata-rata omzet kotor 3 bulan sebelumnya. */
	protected function _acuan($periode)
	{
		if ($this->db->table_exists('target_penjualan')) {
			$row = $this->db->where('periode', $periode)->get('target_penjualan')->row();
			if ($row && (int) $row->target > 0) {
				return array((int) $row->target, 'target');
			}
		}
		list($mulai, $akhir) = $this->_rentang_3bulan($periode);
		$dexpr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
		$row = $this->db->query(
			"SELECT COALESCE(SUM(items_total + base_fee + delivery_fee), 0) AS total
			 FROM orders WHERE status = 'selesai' AND $dexpr BETWEEN ? AND ?",
			array($mulai.' 00:00:00', $akhir.' 23:59:59')
		)->row();
		$total = $row ? (int) $row->total : 0;
		return array((int) round($total / 3), $total > 0 ? 'omzet_3_bulan' : 'kosong');
	}

	protected function _rentang_3bulan($periode)
	{
		$dasar = strtotime($periode.'-01');
		$mulai = date('Y-m-01', strtotime('-3 months', $dasar));
		$akhir = date('Y-m-t', strtotime('-1 month', $dasar));
		return array($mulai, $akhir);
	}

	/** rasio_hpp = SUM(cost) / SUM(price) produk aktif. */
	protected function _rasio_hpp()
	{
		$row = $this->db->select('COALESCE(SUM(cost),0) AS cost, COALESCE(SUM(price),0) AS price', FALSE)
			->from('products')->where('is_active', 1)->get()->row();
		if (!$row || (float) $row->price <= 0) {
			return 0;
		}
		return (float) $row->cost / (float) $row->price;
	}

	/** Bobot pembagi HPP antara bahan baku dan biaya produksi (produk aktif). */
	protected function _bobot_bahan_produksi()
	{
		$harga = array();
		if ($this->db->table_exists('supplier')) {
			$rows = $this->db->select('bahan_baku_id, AVG(harga_per_satuan) AS harga', FALSE)
				->from('supplier')->where('is_active', 1)->group_by('bahan_baku_id')->get()->result();
			foreach ($rows as $r) {
				$harga[(int) $r->bahan_baku_id] = (float) $r->harga;
			}
		}
		$dasar_bahan = 0.0;
		$dasar_produksi = 0.0;
		$produk = $this->db->select('bahan_baku_id, bahan_per_unit, biaya_produksi')
			->from('products')->where('is_active', 1)->get()->result();
		foreach ($produk as $p) {
			$id = (int) $p->bahan_baku_id;
			if ($id > 0 && isset($harga[$id])) {
				$dasar_bahan += (float) $p->bahan_per_unit * $harga[$id];
			}
			$dasar_produksi += (float) $p->biaya_produksi;
		}
		return array($dasar_bahan, $dasar_produksi);
	}

	/** Rata-rata realisasi biaya 3 bulan sebelum periode untuk pos gaji/tetap/variabel. */
	protected function _rata_biaya($periode, $pos)
	{
		list($mulai, $akhir) = $this->_rentang_3bulan($periode);
		return (int) round($this->_sum_biaya($mulai, $akhir, $pos) / 3);
	}

	protected function _sum_biaya($mulai, $akhir, $pos)
	{
		$kondisi = $this->_kondisi_biaya($pos);
		if ($kondisi === NULL || !$this->db->table_exists('biaya') || !$this->db->table_exists('kategori_biaya')) {
			return 0;
		}
		$row = $this->db->query(
			'SELECT COALESCE(SUM(b.jumlah),0) AS total FROM biaya b
			 JOIN kategori_biaya k ON k.id = b.kategori_id
			 WHERE b.tanggal >= ? AND b.tanggal <= ? AND '.$kondisi,
			array($mulai, $akhir)
		)->row();
		return $row ? (int) $row->total : 0;
	}

	/** Kondisi SQL statis per pos; gaji dikeluarkan dari tetap/variabel. */
	protected function _kondisi_biaya($pos)
	{
		if ($pos === 'gaji') {
			return "k.nama LIKE 'Gaji%'";
		}
		if ($pos === 'tetap') {
			return "k.pos = 'umum' AND k.jenis = 'tetap' AND k.nama NOT LIKE 'Gaji%'";
		}
		if ($pos === 'variabel') {
			return "k.pos = 'umum' AND k.jenis = 'variabel' AND k.nama NOT LIKE 'Gaji%' AND k.nama <> 'Insentif Staf'";
		}
		if ($pos === 'insentif') {
			return "k.nama = 'Insentif Staf'";
		}
		if ($pos === 'sales') {
			return "k.pos = 'sales'";
		}
		if ($pos === 'marketing') {
			return "k.pos = 'marketing'";
		}
		return NULL;
	}

	protected function _staff_id()
	{
		$id = (int) $this->session->userdata('staff_id');
		return $id > 0 ? $id : NULL;
	}

	protected function input_post($post, $key)
	{
		return isset($post[$key]) ? $post[$key] : NULL;
	}

	protected function _rp($nilai)
	{
		return 'Rp '.number_format((float) $nilai, 0, ',', '.');
	}
}

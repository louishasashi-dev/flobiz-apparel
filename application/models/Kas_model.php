<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kas: pencatatan mutasi rekening dari penjualan, belanja bahan, dan produksi.
 * Semua tabel keuangan diperiksa dulu (table_exists) agar situs tetap jalan
 * ketika migration 017/018/020 belum dijalankan.
 */
class Kas_model extends CI_Model {

	protected $batas_rupiah = 999999999999;

	/** Tabel mutasi rekening sudah tersedia? */
	public function siap()
	{
		return $this->db->table_exists('mutasi_rekening');
	}

	/** Rekening untuk metode bayar: baris metode, lalu baris '*'. NULL bila tidak ada. */
	public function rekening_untuk_metode($metode)
	{
		if (!$this->db->table_exists('rekening_metode')) {
			return NULL;
		}
		$metode = trim((string) $metode);
		$row = $this->db->where('metode', $metode)->get('rekening_metode')->row();
		if (!$row) {
			$row = $this->db->where('metode', '*')->get('rekening_metode')->row();
		}
		return $row ? (int) $row->rekening_id : NULL;
	}

	/** Daftar rekening aktif beserta saldo berjalan, untuk pilihan di form. */
	public function rekening_aktif()
	{
		if (!$this->db->table_exists('rekening_bank')) {
			return array();
		}
		$rows = $this->db->select('id, nama, jenis, saldo_awal')
			->from('rekening_bank')->where('is_active', 1)
			->order_by('nama', 'ASC')->get()->result();

		$net = array();
		if ($this->siap()) {
			$q = $this->db->select("rekening_id, COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE -CAST(jumlah AS SIGNED) END), 0) AS net", FALSE)
				->from('mutasi_rekening')->group_by('rekening_id')->get()->result();
			foreach ($q as $n) {
				$net[(int) $n->rekening_id] = (int) $n->net;
			}
		}
		foreach ($rows as $r) {
			$r->saldo = (int) $r->saldo_awal + (isset($net[(int) $r->id]) ? $net[(int) $r->id] : 0);
		}
		return $rows;
	}

	/**
	 * Catat mutasi masuk penjualan untuk satu pesanan berstatus selesai.
	 * Dipanggil SESUDAH transaksi pesanan commit; memakai transaksi kecil sendiri.
	 * Aman/gagal senyap (return FALSE) bila tabel atau pemetaan belum ada.
	 */
	public function catat_penjualan($order_id)
	{
		$order_id = (int) $order_id;
		if ($order_id < 1 || !$this->siap() || !$this->db->table_exists('rekening_metode')) {
			return FALSE;
		}

		$order = $this->db->select('id, code, total, payment_method, status, created_at')
			->from('orders')->where('id', $order_id)->get()->row();
		if (!$order || (string) $order->status !== 'selesai' || (int) $order->total < 1) {
			return FALSE;
		}
		$rekening_id = $this->rekening_untuk_metode((string) $order->payment_method);
		if (!$rekening_id) {
			return FALSE;
		}

		$this->db->trans_begin();

		// Kunci rekening: semua penulis mutasi memakai urutan lock yang sama.
		$rek = $this->db->query('SELECT id FROM rekening_bank WHERE id = ? AND is_active = 1 FOR UPDATE', array($rekening_id))->row();
		if (!$rek) {
			$this->db->trans_rollback();
			return FALSE;
		}

		// Cegah duplikat: cek (sumber, ref_id) di dalam transaksi, setelah lock.
		$ada = $this->db->query("SELECT id FROM mutasi_rekening WHERE sumber = 'penjualan' AND ref_id = ? FOR UPDATE", array($order_id))->row();
		if ($ada) {
			$this->db->trans_commit();
			return TRUE;
		}

		$tanggal = substr((string) $order->created_at, 0, 10);
		if ($tanggal === '') {
			$tanggal = date('Y-m-d');
		}
		$metode = function_exists('payment_label') ? payment_label((string) $order->payment_method) : (string) $order->payment_method;

		$this->db->insert('mutasi_rekening', array(
			'kode' => $this->kode_mutasi($tanggal),
			'tanggal' => $tanggal,
			'rekening_id' => $rekening_id,
			'jenis' => 'masuk',
			'jumlah' => min((int) $order->total, $this->batas_rupiah),
			'sumber' => 'penjualan',
			'ref_id' => $order_id,
			'keterangan' => $this->potong('Penjualan '.$order->code.' ('.$metode.')', 255),
			'dibuat_oleh' => NULL,
			'created_at' => date('Y-m-d H:i:s'),
		));

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		}
		$this->db->trans_commit();
		return TRUE;
	}

	/**
	 * Catat mutasi keluar di dalam transaksi pemanggil (belanja/produksi).
	 * Kunci rekening, tolak bila saldo berjalan kurang. Return array(ok, pesan).
	 */
	public function catat_keluar($rekening_id, $jumlah, $tanggal, $sumber, $ref_id, $keterangan)
	{
		$jumlah = (int) $jumlah;
		if (!$this->siap()) {
			return array(FALSE, 'Tabel buku kas belum tersedia. Jalankan migration 018 terlebih dahulu.');
		}
		if ($jumlah < 1 || $jumlah > $this->batas_rupiah) {
			return array(FALSE, 'Jumlah mutasi tidak valid.');
		}

		$rek = $this->db->query('SELECT id, nama, saldo_awal FROM rekening_bank WHERE id = ? AND is_active = 1 FOR UPDATE', array((int) $rekening_id))->row();
		if (!$rek) {
			return array(FALSE, 'Rekening tidak ditemukan atau tidak aktif.');
		}

		$net = $this->db->select("COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE -CAST(jumlah AS SIGNED) END), 0) AS net", FALSE)
			->from('mutasi_rekening')->where('rekening_id', (int) $rek->id)->get()->row();
		$saldo = (int) $rek->saldo_awal + ($net ? (int) $net->net : 0);
		if ($saldo < $jumlah) {
			return array(FALSE, 'Saldo rekening "'.$rek->nama.'" tidak cukup. Tersedia '.rupiah($saldo).', butuh '.rupiah($jumlah).', kurang '.rupiah($jumlah - $saldo).'.');
		}

		$this->db->insert('mutasi_rekening', array(
			'kode' => $this->kode_mutasi($tanggal),
			'tanggal' => $tanggal,
			'rekening_id' => (int) $rek->id,
			'jenis' => 'keluar',
			'jumlah' => $jumlah,
			'sumber' => (string) $sumber,
			'ref_id' => (int) $ref_id,
			'keterangan' => $this->potong((string) $keterangan, 255),
			'dibuat_oleh' => NULL,
			'created_at' => date('Y-m-d H:i:s'),
		));

		return array(TRUE, '');
	}

	/**
	 * Catat mutasi masuk di dalam transaksi pemanggil (hutang/piutang).
	 * Tetap mengunci baris rekening; tanpa cek saldo minimum. Return array(ok, pesan).
	 */
	public function catat_masuk($rekening_id, $jumlah, $tanggal, $sumber, $ref_id, $keterangan)
	{
		$jumlah = (int) $jumlah;
		if (!$this->siap()) {
			return array(FALSE, 'Tabel buku kas belum tersedia. Jalankan migration 018 terlebih dahulu.');
		}
		if ($jumlah < 1 || $jumlah > $this->batas_rupiah) {
			return array(FALSE, 'Jumlah mutasi tidak valid.');
		}

		$rek = $this->db->query('SELECT id, nama FROM rekening_bank WHERE id = ? AND is_active = 1 FOR UPDATE', array((int) $rekening_id))->row();
		if (!$rek) {
			return array(FALSE, 'Rekening tidak ditemukan atau tidak aktif.');
		}

		$this->db->insert('mutasi_rekening', array(
			'kode' => $this->kode_mutasi($tanggal),
			'tanggal' => $tanggal,
			'rekening_id' => (int) $rek->id,
			'jenis' => 'masuk',
			'jumlah' => $jumlah,
			'sumber' => (string) $sumber,
			'ref_id' => (int) $ref_id,
			'keterangan' => $this->potong((string) $keterangan, 255),
			'dibuat_oleh' => NULL,
			'created_at' => date('Y-m-d H:i:s'),
		));

		return array(TRUE, '');
	}

	/**
	 * Catat mutasi keluar refund retur di dalam transaksi pemanggil.
	 * Idempotensi: (sumber='refund', ref_id=return_id). Return array(ok,pesan).
	 */
	public function catat_refund($return_id, $order_id, $order_code, $payment_method, $amount, $tanggal, $return_no)
	{
		$return_id = (int) $return_id; $order_id = (int) $order_id; $amount = (int) $amount;
		if ($return_id < 1 || $order_id < 1 || $amount < 1 || $amount > $this->batas_rupiah) {
			return array(FALSE, 'Data refund tidak valid.');
		}
		if (!$this->siap()) {
			return array(FALSE, 'Tabel buku kas belum tersedia. Jalankan migration 018 terlebih dahulu.');
		}
		$ada = $this->db->query("SELECT id FROM mutasi_rekening WHERE sumber = 'refund' AND ref_id = ? FOR UPDATE", array($return_id))->row();
		if ($ada) { return array(TRUE, ''); }

		$rekening_id = 0;
		$asal = $this->db->query("SELECT rekening_id FROM mutasi_rekening WHERE sumber = 'penjualan' AND ref_id = ? ORDER BY id DESC LIMIT 1", array($order_id))->row();
		if ($asal && (int) $asal->rekening_id > 0) {
			$rekening_id = (int) $asal->rekening_id;
		} else {
			$map = $this->rekening_untuk_metode((string) $payment_method);
			if ($map) { $rekening_id = (int) $map; }
		}
		if ($rekening_id < 1) {
			return array(FALSE, 'Rekening asal penjualan tidak ditemukan. Atur pemetaan metode bayar atau pastikan mutasi penjualan ada sebelum refund.');
		}

		$rek = $this->db->query('SELECT id, nama, saldo_awal FROM rekening_bank WHERE id = ? AND is_active = 1 FOR UPDATE', array($rekening_id))->row();
		if (!$rek) { return array(FALSE, 'Rekening refund tidak ditemukan atau tidak aktif.'); }
		$net = $this->db->select("COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE -CAST(jumlah AS SIGNED) END), 0) AS net", FALSE)
			->from('mutasi_rekening')->where('rekening_id', (int) $rek->id)->get()->row();
		$saldo = (int) $rek->saldo_awal + ($net ? (int) $net->net : 0);
		if ($saldo < $amount) {
			return array(FALSE, 'Saldo rekening "'.$rek->nama.'" tidak cukup untuk refund. Tersedia '.rupiah($saldo).', butuh '.rupiah($amount).', kurang '.rupiah($amount - $saldo).'.');
		}

		$tanggal = trim((string) $tanggal);
		if ($tanggal === '') { $tanggal = date('Y-m-d'); }
		$ket = $this->potong('Refund retur '.$return_no.' pesanan '.$order_code, 255);
		$this->db->insert('mutasi_rekening', array(
			'kode' => $this->kode_mutasi($tanggal),
			'tanggal' => $tanggal,
			'rekening_id' => (int) $rek->id,
			'jenis' => 'keluar',
			'jumlah' => $amount,
			'sumber' => 'refund',
			'ref_id' => $return_id,
			'keterangan' => $ket,
			'dibuat_oleh' => NULL,
			'created_at' => date('Y-m-d H:i:s'),
		));
		return array(TRUE, '');
	}

	/** Kode mutasi berurutan per tanggal: MT-YYMMDD-####. */
	protected function kode_mutasi($tanggal)
	{
		$prefix = 'MT-'.date('ymd', strtotime($tanggal)).'-';
		$row = $this->db->select('kode')->like('kode', $prefix, 'after')->order_by('kode', 'DESC')->limit(1)->get('mutasi_rekening')->row();
		$urut = 1;
		if ($row && preg_match('/-(\d+)$/', $row->kode, $m)) {
			$urut = (int) $m[1] + 1;
		}
		return $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
	}

	protected function potong($teks, $maks)
	{
		$teks = (string) $teks;
		return function_exists('mb_substr') ? mb_substr($teks, 0, (int) $maks, 'UTF-8') : substr($teks, 0, (int) $maks);
	}
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wilayah_model extends CI_Model {

	/** Peta wilayah aktif untuk ditanam sebagai JSON di halaman. */
	public function peta()
	{
		$provinsi = array();

		$rows = $this->db->order_by('kode', 'ASC')
			->get('wilayah_provinsi')
			->result();

		foreach ($rows as $row) {
			$kota = array();

			$kota_rows = $this->db->where('provinsi_kode', $row->kode)
				->where('is_active', 1)
				->order_by('nama', 'ASC')
				->get('wilayah_kota')
				->result();

			foreach ($kota_rows as $kota_row) {
				$kecamatan = array();

				$kec_rows = $this->db->where('kota_kode', $kota_row->kode)
					->where('is_active', 1)
					->order_by('nama', 'ASC')
					->get('wilayah_kecamatan')
					->result();

				foreach ($kec_rows as $kec_row) {
					$kecamatan[] = array(
						'kode'   => (string) $kec_row->kode,
						'nama'   => (string) $kec_row->nama,
						'ongkir' => is_null($kec_row->ongkir)
							? NULL
							: (int) $kec_row->ongkir,
					);
				}

				$kota[] = array(
					'kode'      => (string) $kota_row->kode,
					'nama'      => (string) $kota_row->nama,
					'ongkir'    => (int) $kota_row->ongkir,
					'kecamatan' => $kecamatan,
				);
			}

			$provinsi[] = array(
				'kode' => (string) $row->kode,
				'nama' => (string) $row->nama,
				'kota' => $kota,
			);
		}

		return array(
			'provinsi' => $provinsi,
			'luar'     => $this->ongkir_luar(),
		);
	}

	/** Ongkir kecamatan bila ada override, selain itu ongkir kota. */
	public function ongkir($region_code_kecamatan)
	{
		$kode = trim((string) $region_code_kecamatan);

		if ($kode === '') {
			return 0;
		}

		$row = $this->db->select(
				'k.ongkir AS kecamatan_ongkir, kt.ongkir AS kota_ongkir'
			)
			->from('wilayah_kecamatan k')
			->join('wilayah_kota kt', 'kt.kode = k.kota_kode')
			->where('k.kode', $kode)
			->where('k.is_active', 1)
			->where('kt.is_active', 1)
			->get()
			->row();

		if (!$row) {
			return 0;
		}

		return is_null($row->kecamatan_ongkir)
			? (int) $row->kota_ongkir
			: (int) $row->kecamatan_ongkir;
	}

	/** Tarif tetap untuk alamat di luar Jabodetabek. */
	public function ongkir_luar()
	{
		$row = $this->db->select('setting_value')
			->get_where('store_settings', array('setting_key' => 'ongkir_luar_jabodetabek'))
			->row();

		return $row ? (int) $row->setting_value : (int) $this->config->item('site_delivery_fee');
	}

	/** Nama kanonis kecamatan, kota, dan provinsi untuk disimpan di pesanan. */
	public function detail_kecamatan($kec_kode)
	{
		return $this->db->select('k.kode, k.nama, k.kota_kode, kt.nama AS kota_nama, kt.provinsi_kode, p.nama AS provinsi_nama')
			->from('wilayah_kecamatan k')
			->join('wilayah_kota kt', 'kt.kode = k.kota_kode')
			->join('wilayah_provinsi p', 'p.kode = kt.provinsi_kode')
			->where('k.kode', trim((string) $kec_kode))
			->where('k.is_active', 1)
			->where('kt.is_active', 1)
			->get()
			->row();
	}

	/** Kecamatan aktif, kotanya cocok, dan opsional cocok dengan provinsi/kota yang dipilih. */
	public function validasi_jabodetabek($kec_kode, $provinsi_kode = NULL, $kota_kode = NULL)
	{
		$kode = trim((string) $kec_kode);

		if ($kode === '' || strlen($kode) !== 8) {
			return FALSE;
		}

		$row = $this->db->select('k.kode, k.kota_kode, kt.provinsi_kode')
			->from('wilayah_kecamatan k')
			->join('wilayah_kota kt', 'kt.kode = k.kota_kode')
			->where('k.kode', $kode)
			->where('k.is_active', 1)
			->where('kt.is_active', 1)
			->get()
			->row();

		if (!$row || substr($kode, 0, 5) !== $row->kota_kode) {
			return FALSE;
		}

		if ($provinsi_kode !== NULL && trim((string) $provinsi_kode) !== $row->provinsi_kode) {
			return FALSE;
		}

		if ($kota_kode !== NULL && trim((string) $kota_kode) !== $row->kota_kode) {
			return FALSE;
		}

		return TRUE;
	}

	/** Nama kota Jabodetabek dipakai untuk menolak input mode luar. */
	public function nama_kota_jabodetabek($nama)
	{
		$nama = $this->normalisasi_nama($nama);

		if ($nama === '') {
			return FALSE;
		}

		$rows = $this->db->select('nama')
			->where('is_active', 1)
			->get('wilayah_kota')
			->result();

		foreach ($rows as $row) {
			if ($this->normalisasi_nama($row->nama) === $nama) {
				return TRUE;
			}
		}

		return FALSE;
	}

	protected function normalisasi_nama($nama)
	{
		$nama = strtolower(trim((string) $nama));
		$nama = preg_replace('/^(kota administrasi|kota|kabupaten|kab\.?)\s+/u', '', $nama);
		$nama = preg_replace('/\s+/u', ' ', $nama);

		return trim($nama);
	}
}

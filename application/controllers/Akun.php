<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Akun pelanggan: profil, ganti password, riwayat pesanan, rewards.
 */
class Akun extends Customer_Controller {

	public function index()
	{
		$this->form_validation->set_rules('name', 'Nama lengkap', 'trim|required|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[120]|callback__cb_email');
		$this->form_validation->set_rules('phone', 'No. WhatsApp', 'trim|required|regex_match[/^[0-9+\-\s]{8,20}$/]',
			array('regex_match' => 'No. WhatsApp tidak valid (8-20 digit angka).'));
		$address = trim((string) $this->input->post('address', TRUE));
		$wilayah_mode = trim((string) $this->input->post('wilayah_mode', TRUE));
		$luar_provinsi = trim((string) $this->input->post('address_province_luar', TRUE));
		$luar_kota = trim((string) $this->input->post('address_city_luar', TRUE));
		$luar_kecamatan = trim((string) $this->input->post('address_region_code_luar', TRUE));
		$region_code = trim((string) $this->input->post('address_region_code', TRUE));
		$has_address = $address !== ''
			|| $region_code !== ''
			|| $luar_provinsi !== ''
			|| $luar_kota !== ''
			|| $luar_kecamatan !== '';

		if ($has_address) {
			$this->form_validation->set_rules('address', 'Alamat Lengkap', 'trim|required|max_length[500]');
			$this->form_validation->set_rules('wilayah_mode', 'Wilayah', 'trim|required|in_list[jabodetabek,luar]');

			if ($wilayah_mode === 'luar') {
				$this->form_validation->set_rules('address_province_luar', 'Provinsi', 'trim|required|max_length[100]');
				$this->form_validation->set_rules('address_city_luar', 'Kota/Kabupaten', 'trim|required|max_length[100]|callback__cb_luar_kota');
				$this->form_validation->set_rules('address_region_code_luar', 'Kecamatan', 'trim|required|max_length[100]');
			} else {
				$this->form_validation->set_rules('address_province', 'Provinsi', 'trim|required|max_length[100]');
				$this->form_validation->set_rules('address_city', 'Kota/Kabupaten', 'trim|required|max_length[100]');
				$this->form_validation->set_rules('address_region_code', 'Kecamatan', 'trim|required|callback__cb_wilayah_kode');
			}
		} else {
			$this->form_validation->set_rules('address', 'Alamat', 'trim|max_length[500]');
		}

		if ($this->form_validation->run()) {
			$address_province = '';
			$address_city = '';
			$address_district = '';
			$address_region_code = NULL;

			if ($has_address && $wilayah_mode === 'luar') {
				$address_province = $luar_provinsi;
				$address_city = $luar_kota;
				$address_district = $luar_kecamatan;
			} elseif ($has_address) {
				$kecamatan = $this->wilayah_model->detail_kecamatan($region_code);

				if (!$kecamatan) {
					$this->session->set_flashdata('error', 'Kecamatan tidak valid atau tidak sesuai dengan kota yang dipilih.');
					redirect('akun');
					return;
				}

				$address_province = $kecamatan->provinsi_nama;
				$address_city = $kecamatan->kota_nama;
				$address_district = $kecamatan->nama;
				$address_region_code = $kecamatan->kode;
			}

			$this->user_model->update_profile($this->me->id, array(
				'name'    => $this->input->post('name', TRUE),
				'email'   => strtolower($this->input->post('email', TRUE)),
				'phone'   => $this->input->post('phone', TRUE),
				'address' => $address,
				'address_province' => $address_province,
				'address_city' => $address_city,
				'address_district' => $address_district,
				'address_region_code' => $address_region_code,
			));
			$this->session->set_userdata('user_name', $this->input->post('name', TRUE));
			$this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
			redirect('akun');
		}

		$data['title']  = 'Profil Saya - '.site('name');
		$data['me']     = $this->me;
		$data['tab']    = 'profil';
		$data['wilayah_json'] = json_encode(
			$this->wilayah_model->peta(),
			JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
		);
		$data['alamat_mode'] = !empty($this->me->address_region_code)
			? 'jabodetabek'
			: (!empty($this->me->address_province) || !empty($this->me->address_city) ? 'luar' : 'jabodetabek');
		$data['orders_total'] = $this->order_model->count_by_user($this->me->id);
		$this->render('akun/profil', $data);
	}

	public function password()
	{
		$this->form_validation->set_rules('old_password', 'Password lama', 'required');
		$this->form_validation->set_rules('new_password', 'Password baru', 'required|min_length[6]|max_length[72]');
		$this->form_validation->set_rules('confirm', 'Ulangi password baru', 'required|matches[new_password]');

		if ($this->form_validation->run()) {
			if (password_verify($this->input->post('old_password'), $this->me->password)) {
				$this->user_model->update_password($this->me->id, $this->input->post('new_password'));
				$this->session->set_flashdata('success', 'Password berhasil diganti.');
				redirect('akun/password');
			}
			$data['pw_error'] = 'Password lama salah.';
		}

		$data['title'] = 'Ganti Password - '.site('name');
		$data['me']    = $this->me;
		$data['tab']   = 'password';
		$this->render('akun/password', $data);
	}

	/** Daftar pesanan, atau detail + pelacakan bila kode diberikan. */
	public function pesanan($code = '')
	{
		$data['me']  = $this->me;
		$data['tab'] = 'pesanan';

		if ($code !== '') {
			$order = $this->order_model->find_by_user_code($this->me->id, $code);
			if (!$order) {
				show_404();
			}
			$data['title'] = 'Pesanan '.$order->code.' - '.site('name');
			$data['order'] = $order;
			$data['items'] = $this->order_model->items($order->id);
			$data['returns'] = $this->order_model->returns($order->id);
			$this->render('akun/pesanan_detail', $data);
			return;
		}

		$total  = $this->order_model->count_by_user($this->me->id);
		$per    = 10;
		$page   = min($this->current_page(), max(1, (int) ceil($total / $per)));
		$data['title']      = 'Pesanan Saya - '.site('name');
		$data['orders']     = $this->order_model->get_by_user($this->me->id, $per, ($page - 1) * $per);
		$data['pagination'] = $this->paginate(site_url('akun/pesanan'), $total, $per);
		$this->render('akun/pesanan', $data);
	}

	public function rewards()
	{
		$data['title'] = 'Rewards - '.site('name');
		$data['me']    = $this->me;
		$data['tab']   = 'rewards';
		$data['tier']  = member_tier($this->me->points);
		$data['first_order_eligible'] = $this->order_model->first_order_discount($this->me->id, 1000000) > 0;
		$this->render('akun/rewards', $data);
	}

	public function _cb_wilayah_kode($value)
	{
		if (!$this->wilayah_model->validasi_jabodetabek(
			$value,
			trim((string) $this->input->post('address_province', TRUE)),
			trim((string) $this->input->post('address_city', TRUE))
		)) {
			$this->form_validation->set_message(
				'_cb_wilayah_kode',
				'Kecamatan tidak valid atau tidak sesuai dengan kota yang dipilih.'
			);

			return FALSE;
		}

		return TRUE;
	}

	public function _cb_luar_kota($value)
	{
		if ($this->wilayah_model->nama_kota_jabodetabek($value)) {
			$this->form_validation->set_message(
				'_cb_luar_kota',
				'Daerah ini termasuk Jabodetabek, silakan pilih dari daftar'
			);

			return FALSE;
		}

		return TRUE;
	}

	/** Email tidak boleh dipakai akun lain. */
	public function _cb_email($val)
	{
		if ($this->user_model->email_exists(strtolower($val), $this->me->id)) {
			$this->form_validation->set_message('_cb_email', 'Email sudah dipakai akun lain.');
			return FALSE;
		}
		return TRUE;
	}
}

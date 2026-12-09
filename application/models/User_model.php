<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	public function find_by_username($username)
	{
		return $this->db->get_where('users', array('username' => $username))->row();
	}

	/** Cari berdasarkan username ATAU email. */
	public function find_by_login($login)
	{
		return $this->db->group_start()
				->where('username', $login)
				->or_where('email', $login)
			->group_end()
			->limit(1)
			->get('users')->row();
	}

	public function find($id)
	{
		return $this->db->get_where('users', array('id' => (int) $id))->row();
	}

	public function username_exists($username, $except_id = 0)
	{
		$this->db->where('username', $username);
		if ($except_id) {
			$this->db->where('id !=', (int) $except_id);
		}
		return $this->db->count_all_results('users') > 0;
	}

	public function email_exists($email, $except_id = 0)
	{
		$this->db->where('email', strtolower((string) $email));
		if ($except_id) {
			$this->db->where('id !=', (int) $except_id);
		}
		return $this->db->count_all_results('users') > 0;
	}

	/**
	 * Pastikan email member unik (case-insensitive). Jika sudah dipakai, tambah angka 2,3,...
	 * Hanya baca (read-only) untuk menentukan kandidat; tidak mengubah data.
	 */
	public function make_unique_member_email($local, $domain, $except_id = 0)
	{
		$local = member_email_local($local);
		$domain = strtolower(trim((string) $domain));
		$base = $local;
		$counter = 2;
		while (TRUE) {
			$email = $local.'@'.$domain;
			if (!$this->email_exists($email, $except_id)) {
				return $email;
			}
			$suffix = (string) $counter;
			$max = 40 - strlen($suffix);
			if ($max < 1) {
				$max = 1;
			}
			$local = substr($base, 0, $max);
			$local = rtrim($local, '.');
			if ($local === '') {
				$local = 'member';
				$local = substr($local, 0, $max);
			}
			$local = $local.$suffix;
			$counter++;
			if ($counter > 9999) {
				return $base.substr(md5(uniqid((string) mt_rand(), TRUE)), 0, 6).'@'.$domain;
			}
		}
	}

	public function create_customer($name, $username, $email, $phone, $plain_password)
	{
		$this->db->insert('users', array(
			'name'       => $name,
			'username'   => $username,
			'email'      => $email,
			'phone'      => $phone,
			'password'   => password_hash($plain_password, PASSWORD_DEFAULT),
			'role'       => 'customer',
			'points'     => 0,
			'created_at' => date('Y-m-d H:i:s'),
		));
		return $this->db->insert_id();
	}

	public function update_profile($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('users', $data);
	}

	public function update_password($id, $plain)
	{
		return $this->db->where('id', (int) $id)
			->update('users', array('password' => password_hash($plain, PASSWORD_DEFAULT)));
	}

	/** Tambah / kurangi poin (tidak pernah di bawah 0). */
	public function add_points($id, $delta)
	{
		$delta = (int) $delta;
		if ($delta === 0) {
			return;
		}
		if ($delta > 0) {
			$this->db->set('points', 'points + '.$delta, FALSE);
		} else {
			$this->db->set('points', 'GREATEST(points - '.abs($delta).', 0)', FALSE);
		}
		$this->db->where('id', (int) $id)->update('users');
	}

	/**
	 * Nama penandatangan laporan: akun aktif dengan id terkecil per peran.
	 * Read-only, hanya kolom name (tanpa email/password/hash). Cache per request.
	 */
	public function nama_penandatangan()
	{
		static $cache = NULL;
		if ($cache !== NULL) {
			return $cache;
		}

		$result = array('admin' => NULL, 'manager' => NULL, 'gudang' => NULL);
		foreach ($result as $role => $name) {
			$row = $this->db->select('name')
				->from('users')
				->where('role', $role)
				->where('is_active', 1)
				->order_by('id', 'ASC')
				->limit(1)
				->get()->row();
			if ($row) {
				$result[$role] = $row->name;
			}
		}

		$cache = $result;
		return $cache;
	}
}

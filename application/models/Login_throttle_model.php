<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Throttle login berbasis DB.
 * 5 gagal berturut-turut = kunci 60 detik; kunci berikutnya +30 detik (60, 90, 120, ...).
 * Identifier di-lowercase + trim; waktu memakai jam server (time()/date()).
 */
class Login_throttle_model extends CI_Model {

	protected $table = 'login_throttle';

	protected function normalize($identifier)
	{
		return strtolower(trim((string) $identifier));
	}

	protected function key_row($identifier, $ip)
	{
		return $this->db->where('identifier', $this->normalize($identifier))
			->where('ip', (string) $ip)
			->get($this->table)->row();
	}

	/** Sisa detik kunci (0 jika tidak terkunci). */
	public function sisa_kunci($identifier, $ip)
	{
		$row = $this->key_row($identifier, $ip);
		if (!$row || empty($row->locked_until)) {
			return 0;
		}
		$sisa = strtotime($row->locked_until) - time();
		return $sisa > 0 ? (int) $sisa : 0;
	}

	/** Catat satu kegagalan; naikkan level kunci saat mencapai 5 gagal berturut-turut. */
	public function catat_gagal($identifier, $ip)
	{
		$identifier = $this->normalize($identifier);
		$ip = (string) $ip;
		$row = $this->key_row($identifier, $ip);

		if (!$row) {
			$this->db->insert($this->table, array(
				'identifier'   => $identifier,
				'ip'           => $ip,
				'fail_count'   => 1,
				'lock_level'   => 0,
				'locked_until' => NULL,
				'updated_at'   => date('Y-m-d H:i:s'),
			));
			return 1;
		}

		$fail = (int) $row->fail_count + 1;
		if ($fail >= 5) {
			$level = (int) $row->lock_level + 1;
			$seconds = 60 + 30 * ($level - 1);
			$this->db->where('id', (int) $row->id)->update($this->table, array(
				'fail_count'   => 0,
				'lock_level'   => $level,
				'locked_until' => date('Y-m-d H:i:s', time() + $seconds),
			));
			return 0;
		}

		$this->db->where('id', (int) $row->id)->update($this->table, array('fail_count' => $fail));
		return $fail;
	}

	/** Reset hitungan dan level kunci setelah login sukses. */
	public function reset($identifier, $ip)
	{
		return $this->db->where('identifier', $this->normalize($identifier))
			->where('ip', (string) $ip)
			->delete($this->table);
	}
}
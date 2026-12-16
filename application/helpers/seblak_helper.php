<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('rupiah')) {
	function rupiah($n)
	{
		return 'Rp '.number_format((float) $n, 0, ',', '.');
	}
}

if (!function_exists('product_image')) {
	/**
	 * URL gambar produk, atau NULL bila belum ada gambar.
	 * Foto asli menang: jika di uploads/products ada file dengan nama dasar yang sama
	 * (mis. gyudon.jpg / .jpeg / .png / .webp), file itu dipakai menggantikan ilustrasi (gyudon.svg).
	 */
	function product_image($file)
	{
		if (!$file) {
			return NULL;
		}
		if (strpos($file, 'uploads/') === 0 && is_file(FCPATH.$file)) {
			return base_url(implode('/', array_map('rawurlencode', explode('/', $file))));
		}
		$dir  = FCPATH.'uploads/products/';
		$base = pathinfo($file, PATHINFO_FILENAME);
		foreach (array('jpg', 'jpeg', 'png', 'webp') as $ext) {
			if (is_file($dir.$base.'.'.$ext)) {
				return base_url('uploads/products/'.$base.'.'.$ext);
			}
		}
		if (is_file($dir.$file)) {
			return base_url('uploads/products/'.$file);
		}
		return NULL;
	}
}

if (!function_exists('status_label')) {
	function status_label($status)
	{
		$map = array(
			'pending'  => array('Menunggu', 'warning text-dark'),
			'menunggu_konfirmasi' => array('Menunggu Konfirmasi', 'warning text-dark'),
			'siap_diambil' => array('Siap Diambil / Dikirim', 'primary'),
			'diproses' => array('Diproses', 'info text-dark'),
			'selesai'  => array('Selesai', 'success'),
			'batal'    => array('Dibatalkan', 'danger'),
		);
		return isset($map[$status]) ? $map[$status] : array($status, 'secondary');
	}
}

if (!function_exists('status_badge')) {
	function status_badge($status)
	{
		$l = status_label($status);
		return '<span class="badge bg-'.$l[1].'">'.html_escape($l[0]).'</span>';
	}
}

if (!function_exists('status_pill')) {
	/** Lencana status gaya terminal Flobiz (Tailwind). */
	function status_pill($status)
	{
		$l = status_label($status);
		$map = array(
			'success'   => 'bg-emerald-500/15 text-emerald-400',
			'warning'   => 'bg-[#ffb300]/15 text-[#ffb300]',
			'danger'    => 'bg-[#e5252a]/15 text-[#ff5a5f]',
			'info'      => 'bg-sky-500/15 text-sky-400',
			'primary'   => 'bg-sky-500/15 text-sky-400',
			'secondary' => 'bg-slate-500/15 text-slate-400',
			'dark'      => 'bg-slate-500/15 text-slate-400',
		);
		$cls = isset($map[$l[1]]) ? $map[$l[1]] : $map['secondary'];
		return '<span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide '.$cls.'">'.html_escape($l[0]).'</span>';
	}
}

if (!function_exists('site')) {
	/** Ambil pengaturan toko dari config.php */
	function site($key)
	{
		$CI =& get_instance();
		return $CI->config->item('site_'.$key);
	}
}

if (!function_exists('member_email_domain')) {
	/** Domain email member otomatis (pendaftaran). Configurable, default tetap. */
	function member_email_domain()
	{
		$domain = strtolower(trim((string) site('member_email_domain')));
		if ($domain === '' || !preg_match('/^[a-z0-9][a-z0-9.-]*\.[a-z]{2,}$/', $domain)) {
			$domain = 'flobizmember.ac.id';
		}
		return $domain;
	}
}

if (!function_exists('member_email_local')) {
	/**
	 * Normalisasi bagian lokal email member dari nama/input.
	 * huruf kecil, hapus aksen, spasi/pemisah -> titik, buang selain a-z0-9., rapikan titik, batas 40.
	 */
	function member_email_local($value, $max = 40)
	{
		$value = trim((string) $value);
		if ($value === '') {
			return 'member';
		}
		if (function_exists('iconv')) {
			$converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
			if ($converted !== false && $converted !== '') {
				$value = $converted;
			}
		}
		$value = strtolower($value);
		$value = preg_replace('/[\s_\-]+/', '.', $value);
		$value = preg_replace('/[^a-z0-9.]+/', '', $value);
		$value = preg_replace('/\.+/', '.', $value);
		$value = trim($value, '.');
		if ($max > 0) {
			$value = substr($value, 0, $max);
			$value = rtrim($value, '.');
		}
		if ($value === '') {
			$value = 'member';
		}
		return $value;
	}
}

if (!function_exists('build_member_email')) {
	/** Bentuk email member final: local@domain tetap. Server-side, abaikan domain klien. */
	function build_member_email($local)
	{
		return member_email_local($local).'@'.member_email_domain();
	}
}

if (!function_exists('store_setting')) {
	function store_setting($key, $default = '')
	{
		static $cache = array();
		if (!array_key_exists($key, $cache)) {
			$CI =& get_instance();
			$row = $CI->db->select('setting_value')
				->get_where('store_settings', array('setting_key' => $key))
				->row();
			$cache[$key] = $row ? $row->setting_value : $default;
		}
		return $cache[$key];
	}
}

if (!function_exists('slugify')) {
	function slugify($text)
	{
		$text = strtolower(trim($text));
		$text = preg_replace('/[^a-z0-9]+/', '-', $text);
		return trim($text, '-');
	}
}


if (!function_exists('order_types')) {
	function order_types()
	{
		return array(
			'instore'  => 'Beli di Toko (Kasir)',
			'pickup'   => 'Ambil di Toko',
			'delivery' => 'Dikirim',
		);
	}
}

if (!function_exists('order_type_label')) {
	function order_type_label($t)
	{
		$l = order_types();
		return isset($l[$t]) ? $l[$t] : $t;
	}
}


if (!function_exists('member_tier')) {
	/** Tingkat keanggotaan berdasarkan poin. */
	function member_tier($points)
	{
		$points = (int) $points;
		$tiers = array(
			array('Gilded Bronze', 0),
			array('Gilded Silver', 100),
			array('Gilded Gold', 300),
			array('Gilded Platinum', 700),
		);
		$idx = 0;
		foreach ($tiers as $i => $t) {
			if ($points >= $t[1]) {
				$idx = $i;
			}
		}
		$next = isset($tiers[$idx + 1]) ? $tiers[$idx + 1] : NULL;
		$out = new stdClass();
		$out->name     = $tiers[$idx][0];
		$out->next     = $next ? $next[0] : NULL;
		$out->next_at  = $next ? $next[1] : NULL;
		$out->remaining = $next ? $next[1] - $points : 0;
		$span = $next ? ($next[1] - $tiers[$idx][1]) : 1;
		$out->percent  = $next ? (int) floor((($points - $tiers[$idx][1]) / $span) * 100) : 100;
		return $out;
	}
}

if (!function_exists('tracker_steps')) {
	/** Langkah pelacakan pesanan. Return array(label, ikon, state: done|active|todo). */
	function tracker_steps($status, $order_type)
	{
		$stepmap = array('pending' => 0, 'menunggu_konfirmasi' => 0, 'diproses' => 1, 'siap_diambil' => 1, 'selesai' => 2);
		$pos  = isset($stepmap[$status]) ? $stepmap[$status] : FALSE;
		$last = ($order_type === 'delivery') ? 'Dikirim / Selesai' : 'Siap Diambil / Selesai';
		$defs = array(
			array('Pesanan Diterima', 'bi-check-circle'),
			array('Sedang Dikemas', 'bi-box-seam'),
			array($last, $order_type === 'delivery' ? 'bi-bicycle' : 'bi-bag-check'),
		);
		$steps = array();
		foreach ($defs as $i => $d) {
			if ($pos === FALSE) {
				$state = 'todo';
			} elseif ($i < $pos || ($i === $pos && $status === 'selesai')) {
				$state = 'done';
			} elseif ($i === $pos) {
				$state = 'active';
			} else {
				$state = 'todo';
			}
			$steps[] = array($d[0], $d[1], $state);
		}
		return $steps;
	}
}

if (!function_exists('payment_label')) {
	function payment_label($m, $order_type = NULL)
	{
		if ($m === 'kasir') {
			return $order_type === 'delivery' ? 'COD (Bayar di tempat)' : 'Bayar di kasir';
		}
		$map = array('qris' => 'QRIS / Transfer', 'transfer' => 'QRIS / Transfer');
		return isset($map[$m]) ? $map[$m] : $m;
	}
}

if (!function_exists('size_list')) {
	/** Daftar ukuran yang dijual, dari kecil ke besar. */
	function size_list()
	{
		return array('S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL', '5XL', '6XL');
	}
}

if (!function_exists('item_label')) {
	/** Nama item pesanan + ukuran, mis. "Kaos Boxy Navy (Ukuran XL)". */
	function item_label($item)
	{
		$name = isset($item->product_name) ? $item->product_name : 'Produk';
		$size = isset($item->size) ? trim((string) $item->size) : '';
		return $size !== '' ? $name.' (Ukuran '.$size.')' : $name;
	}
}

if (!function_exists('mask_phone')) {
	function mask_phone($phone)
	{
		$digits = preg_replace('/\D+/', '', (string) $phone);
		$length = strlen($digits);
		if ($length === 0) {
			return '';
		}
		if ($length <= 7) {
			return str_repeat('*', $length);
		}
		return substr($digits, 0, 4).str_repeat('*', max(4, $length - 7)).substr($digits, -3);
	}
}

if (!function_exists('rincian_token')) {
	function rincian_token($code)
	{
		$CI =& get_instance();
		$key = (string) $CI->config->item('encryption_key');
		if (trim($key) === '') {
			return '';
		}
		return substr(hash_hmac('sha256', (string) $code, $key), 0, 16);
	}
}

if (!function_exists('rincian_token_valid')) {
	function rincian_token_valid($code, $token)
	{
		$expected = rincian_token($code);
		$token = strtolower(trim((string) $token));
		if ($expected === '' || $token === '') {
			return FALSE;
		}
		return hash_equals($expected, $token);
	}
}

if (!function_exists('rincian_url')) {
	function rincian_url($order)
	{
		$code = is_object($order) ? (string) $order->code : (string) $order;
		$token = rincian_token($code);
		if ($token === '') {
			return '';
		}
		return site_url('rincian/'.rawurlencode($code).'/'.$token);
	}
}

if (!function_exists('wa_number')) {
	function wa_number($phone)
	{
		$digits = preg_replace('/\D+/', '', (string) $phone);
		if ($digits === '') {
			return '';
		}
		if (substr($digits, 0, 1) === '0') {
			$digits = '62'.substr($digits, 1);
		} elseif (substr($digits, 0, 1) === '8') {
			$digits = '62'.$digits;
		} elseif (substr($digits, 0, 2) !== '62') {
			return '';
		}
		return strlen($digits) >= 10 && strlen($digits) <= 15 ? $digits : '';
	}
}

if (!function_exists('wa_pesan_status')) {
	function wa_pesan_status($order, $items)
	{
		$code = isset($order->code) ? (string) $order->code : '';
		$name = isset($order->customer_name) ? trim((string) $order->customer_name) : 'Pelanggan';
		$status = isset($order->status) ? (string) $order->status : '';
		$item_count = is_array($items) ? count($items) : 0;

		if ($status === 'menunggu_konfirmasi') {
			$kabar = 'Pesanan Anda telah kami terima dan menunggu konfirmasi.';
		} elseif ($status === 'diproses') {
			$kabar = 'Pesanan Anda sedang dikemas.';
		} elseif ($status === 'siap_diambil') {
			$kabar = isset($order->order_type) && $order->order_type === 'delivery'
				? 'Pesanan Anda sedang diantar. Pembayaran COD dibayar ke kurir saat pesanan tiba.'
				: 'Pesanan Anda siap diambil di toko.';
		} elseif ($status === 'selesai') {
			$kabar = 'Terima kasih, pesanan Anda telah selesai.';
			if (!empty($order->user_id) && (int) $order->points_awarded > 0) {
				$kabar .= "\nAnda mendapatkan ".(int) $order->points_awarded.' poin rewards.';
			}
		} elseif ($status === 'batal') {
			$kabar = 'Pesanan Anda dibatalkan. Stok produk telah dikembalikan.';
		} else {
			$label = status_label($status);
			$kabar = 'Status pesanan Anda: '.$label[0].'.';
		}

		$pesan = 'Halo '.$name.",\n\n"
			.$kabar."\n\n"
			.'Kode pesanan: '.$code."\n"
			.'Total: '.rupiah(isset($order->total) ? $order->total : 0)."\n"
			.'Jumlah item: '.$item_count."\n\n";
		$rincian = rincian_url($order);
		if ($rincian !== '') {
			$pesan .= 'Rincian pesanan: '.$rincian."\n\n";
		}
		return $pesan."Salam hangat,\nTim Flobiz Apparel";
	}
}

if (!function_exists('wa_kontak_url')) {
	function wa_kontak_url($order, $items)
	{
		$number = wa_number(isset($order->phone) ? $order->phone : '');
		if ($number === '') {
			return '';
		}
		return 'https://wa.me/'.$number.'?text='.rawurlencode(wa_pesan_status($order, $items));
	}
}

if (!function_exists('ekspedisi_nama')) {
	/**
	 * Nama ekspedisi pesanan (NULL bila kosong / tabel belum dimigrasi).
	 */
	function ekspedisi_nama($order)
	{
		if (empty($order) || empty($order->ekspedisi_id)) {
			return NULL;
		}
		$CI =& get_instance();
		static $siap = null;
		static $cache = array();
		if ($siap === null) {
			$siap = $CI->db->table_exists('ekspedisi') && $CI->db->field_exists('ekspedisi_id', 'orders');
		}
		if (!$siap) {
			return NULL;
		}
		$id = (int) $order->ekspedisi_id;
		if (!array_key_exists($id, $cache)) {
			if (!$CI->db->table_exists('ekspedisi')) {
				$cache[$id] = NULL;
			} else {
				$row = $CI->db->select('nama')->where('id', $id)->get('ekspedisi')->row();
				$cache[$id] = $row ? $row->nama : NULL;
			}
		}
		return $cache[$id];
	}
}

if (!function_exists('rupiah_to_int')) {
	function rupiah_to_int($v)
	{
		$digits = preg_replace('/\D+/', '', (string) $v);
		return $digits === '' ? 0 : (int) $digits;
	}
}

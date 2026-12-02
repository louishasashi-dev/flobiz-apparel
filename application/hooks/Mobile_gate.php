<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mobile_gate {

	public function handle()
	{
		global $CFG, $URI, $OUT;

		if (is_cli() || !(bool) $CFG->item('mobile_lock')) {
			return;
		}

		$first = strtolower((string) $URI->segment(1));
		if ($first === 'rincian' || $first === 'mobile-lock') {
			return;
		}

		$ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
		if (!preg_match('/iPhone|iPod|Android.*Mobile|Windows Phone|Opera Mini|IEMobile|BlackBerry|webOS/i', $ua)) {
			return;
		}

		$is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH'])
			&& strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

		if (strtoupper(isset($_SERVER['REQUEST_METHOD']) ? (string) $_SERVER['REQUEST_METHOD'] : 'GET') !== 'GET' || $is_ajax) {
			$OUT->set_status_header(403);
			$OUT->set_header('Content-Type: text/plain; charset=UTF-8');
			$OUT->set_header('Cache-Control: no-store');
			$OUT->set_header('X-Robots-Tag: noindex');
			$OUT->set_output('Akses mobile belum tersedia.');
			$OUT->_display();
			exit;
		}

		$base_url = rtrim((string) $CFG->config['base_url'], '/').'/';
		ob_start();
		include APPPATH.'views/mobile_lock.php';
		$html = ob_get_clean();

		$OUT->set_status_header(200);
		$OUT->set_header('Cache-Control: no-store');
		$OUT->set_header('X-Robots-Tag: noindex');
		$OUT->set_content_type('text/html');
		$OUT->set_output($html);
		$OUT->_display();
		exit;
	}
}

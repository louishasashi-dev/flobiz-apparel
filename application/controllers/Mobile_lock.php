<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mobile_lock extends CI_Controller {

	public function index()
	{
		$this->output
			->set_header('Cache-Control: no-store')
			->set_header('X-Robots-Tag: noindex');

		$this->load->view('mobile_lock', array(
			'base_url' => rtrim(base_url(), '/').'/'
		));
	}
}

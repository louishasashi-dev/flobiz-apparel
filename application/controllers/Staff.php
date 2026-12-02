<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_staff();
	}

	public function password()
	{
		$this->form_validation->set_rules('old_password', 'Password lama', 'required');
		$this->form_validation->set_rules('new_password', 'Password baru', 'required|min_length[6]');
		$this->form_validation->set_rules('confirm', 'Konfirmasi password', 'required|matches[new_password]');

		if ($this->form_validation->run()) {
			$user = $this->user_model->find($this->session->userdata('staff_id'));
			if ($user && password_verify($this->input->post('old_password'), $user->password)) {
				$this->user_model->update_password($user->id, $this->input->post('new_password'));
				$this->session->sess_regenerate(TRUE);
				$this->session->set_flashdata('success', 'Password berhasil diganti.');
				redirect($this->session->userdata('staff_role') === 'admin' ? 'admin' : staff_home());
			}
			$data['pw_error'] = 'Password lama salah.';
		}

		$data['title'] = 'Ganti Password';
		$this->load->view('obsidian/head', $data);
		$this->load->view('obsidian/shell_open', $data);
		$this->load->view('obsidian/flash');
		$this->load->view('admin/password', $data);
		$this->load->view('obsidian/shell_close', $data);
	}
}

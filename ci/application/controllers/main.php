<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Main extends CI_Controller
{
	public function image_upload()
	{
		$data['title'] = 'Upload Image using Ajax JQuery in CodeIgniter';
		$this->load->view('image_upload', $data);
	}

	public function ajax_upload()
	{
		if (!isset($_FILES['image_file']['name']) || $_FILES['image_file']['name'] === '') {
			return;
		}

		$this->config->load('upload', TRUE);
		$this->load->library('upload', $this->config->item('upload'));

		if (!$this->upload->do_upload('image_file')) {
			$this->output->set_output($this->upload->display_errors());
			return;
		}

		$data = $this->upload->data();
		$image_url = base_url() . 'images/' . $data['file_name'];
		$response = array(
			'image' => '<img src="' . $image_url . '" width="300" height="225" class="img-thumbnail" />',
			'data' => $data
		);

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}
}

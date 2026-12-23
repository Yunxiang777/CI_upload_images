<?php

/**
 * 一次上傳多張圖片
 */
defined('BASEPATH') or exit('No direct script access allowed');
/**
 * Class Images_upload
 * @property Images_model $Images_model
 */
class Images_upload extends CI_Controller
{
    public function image_upload()
    {
        $data['title'] = 'Upload Image using Ajax JQuery in CodeIgniter';
        $this->load->model('Images_model');
        $data["image_data"] = $this->Images_model->fetch_image();
        $this->load->view('images_upload', $data);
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
        $this->load->model('Images_model');
        $this->Images_model->insert_image(array('name' => $data['file_name']));
        $this->output->set_output($this->Images_model->fetch_image());
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Newslist extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('newslist_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['news'] = $this->newslist_model->getList();
        $this->load->view('news/list', $data);
	}

    public function save() {
        $post = $this->input->post();
        $this->setting_model->save($post);

        redirect('sliders');
    }
}
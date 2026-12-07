<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Career extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('career_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['careers'] = $this->career_model->getCareers();
        $this->load->view('career/list', $data);
	}
    
}

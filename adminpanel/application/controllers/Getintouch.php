<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Getintouch extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('career_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['booking_applications'] = $this->career_model->getProjectEnquiries();
        $this->load->view('applicationformlist/getintouch', $data);
	}
}
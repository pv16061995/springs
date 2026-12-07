<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Channelpartner extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('career_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['channel_partners'] = $this->career_model->getChannelPartners();
        $this->load->view('channelpartner/list', $data);
	}
    
}

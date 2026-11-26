<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Projects extends CI_Controller {

    function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        $data = array();
        $this->load->view('project_list/list', $data);
    }
}
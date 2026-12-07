<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Newslist_model extends CI_Model {

    public function getList()
    {
        $this->db->from('news_list');
        return $this->db->get()->result_array();
    }
}
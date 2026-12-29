<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Newslist_model extends CI_Model {

    public function getList()
    {
        $this->db->from('news_list');
        return $this->db->get()->result_array();
    }

    public function getlistById($id) {
        return $this->db
            ->select('*')
            ->from('news_list')
            ->where('id', $id)
            ->get()
            ->row_array();
    }
}
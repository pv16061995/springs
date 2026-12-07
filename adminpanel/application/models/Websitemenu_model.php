<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Websitemenu_model extends CI_Model {

    public function getList() {
        return $this->db->select('*')->from('website_menus')->get()->result_array();
    }

    public function getById($id) {
        return $this->db->select('*')->from('website_menus')->where('id', $id)->get()->row_array();
    }
    
}
?>
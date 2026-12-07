<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Footermenu_model extends CI_Model {

    public function get_footer_menus()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('menu_section', 'ASC')
            ->order_by('sort_order', 'ASC')
            ->get('footer_menus')
            ->result_array();
    }

    public function getById($id) {
        return $this->db->select('*')->from('footer_menus')->where('id', $id)->get()->row_array();
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sliders_model extends CI_Model {

    public function getList($page = '')
    {
        $this->db->from('sliders');
        if (!empty($page)) {
            $this->db->where('page_name', $page);
        }
        return $this->db->get()->result_array();
    }

    public function getSliderById($id)
    {
        return $this->db->where('id', $id)->get('sliders')->row_array();
    }
}
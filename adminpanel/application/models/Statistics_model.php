<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Statistics_model extends CI_Model {
	
	public function getList()
    {
        return $this->db
            ->select('*')
            ->from('home_statistics t')
            ->order_by('t.created_at', 'DESC')
            ->get()
            ->result_array();
    }
    public function getById($id) {
        return $this->db
            ->select('*')
            ->from('home_statistics')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

}
?>
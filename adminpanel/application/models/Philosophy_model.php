<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Philosophy_model extends CI_Model {
	
	public function getPhilosophiesList($page = '')
    {
            $this->db->select('*');
            $this->db->from('philosophies');
            if (!empty($page)) {
                $this->db->where('page_name', $page);
            }
            $this->db->order_by('created_at', 'DESC');
            $query = $this->db->get();
            return $query->result_array();
    }

    public function getPhilosophyById($id) {
        return $this->db
            ->select('*')
            ->from('philosophies')
            ->where('id', $id)
            ->get()
            ->row_array();
    }
}
?>
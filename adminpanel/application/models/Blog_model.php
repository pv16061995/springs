<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Blog_model extends CI_Model {
	
    public function getBlogs() {
        return $this->db
            ->select('*')
            ->from('blogs')
            ->get()
            ->result_array();
    }

    public function getBlogById($id) {
        return $this->db
            ->select('*')
            ->from('blogs')
            ->where('id', $id)
            ->get()
            ->row_array();
    }
}
?>
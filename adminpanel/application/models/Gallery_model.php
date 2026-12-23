<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Gallery_model extends CI_Model {
	
	public function getGalleryImages()
    {
            $this->db->select('*');
            $this->db->from('gallery_images');
            $this->db->order_by('created_at', 'DESC');
            $query = $this->db->get();
            return $query->result_array();
    }

    public function getGalleryImagesById($id) {
        return $this->db
            ->select('*')
            ->from('gallery_images')
            ->where('id', $id)
            ->get()
            ->row_array();
    }
}
?>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Home_model extends CI_Model {
	
    public function getHeroCaption() {
        return $this->db
            ->select('*')
            ->from('hero_caption_section')
            ->get()
            ->result_array();
    }

    public function getHeroCaptionById($id) {
        return $this->db
            ->select('*')
            ->from('hero_caption_section')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    public function getHeroCaptionUpdate($id, $data)
    {
        return $this->db
            ->where('id', (int)$id)
            ->update('hero_caption_section', $data);
    }

    public function getHeroAboutById($id) {
        return $this->db
            ->select('*')
            ->from('home_about_section')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    public function getHeroAboutUpdate($id, $data)
    {
        return $this->db
            ->where('id', (int)$id)
            ->update('home_about_section', $data);
    }

    public function getHeroAmenties() {
        return $this->db
            ->select('*')
            ->from('home_amenties_gallery')
            ->get()
            ->result_array();
    }

    public function getHeroAmentiesById($id) {
        return $this->db
            ->select('*')
            ->from('home_amenties_gallery')
            ->where('id', $id)
            ->get()
            ->row_array();
    }
}
?>
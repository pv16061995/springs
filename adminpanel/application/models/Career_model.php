<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Career_model extends CI_Model {
	
    public function getCareers() {
        return $this->db
            ->select('*')
            ->from('job_applications')
            ->get()
            ->result_array();
    }

    public function getChannelPartners() {
        return $this->db
            ->select('*')
            ->from('channel_partner_applications')
            ->get()
            ->result_array();
    }
}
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

    public function getBookingApplications() {
        return $this->db
            ->select('*')
            ->from('booking_applications')
            ->get()
            ->result_array();
    }

    public function getProjectEnquiries() {
        return $this->db
            ->select('*')
            ->from('project_enquiries')
            ->get()
            ->result_array();
    }

    public function getContactEnquiries() {
        return $this->db
            ->select('*')
            ->from('contact_enquiries')
            ->get()
            ->result_array();
    }

    public function getSiteVisitEnquiries() {
        return $this->db
            ->select('*')
            ->from('site_visit_enquiries')
            ->get()
            ->result_array();
    }

}
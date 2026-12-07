<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Invest_model extends CI_Model {
	
    public function getWhyInvest() {
        return $this->db
            ->select('*')
            ->from('why_invest')
            ->get()
            ->result_array();
    }

    public function getWhyInvestById($id) {
        return $this->db
            ->select('*')
            ->from('why_invest')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    public function getWhyInvestAdvantages() {
        return $this->db
            ->select('*')
            ->from('why_invest_advantages')
            ->get()
            ->result_array();
    }

    public function getWhyInvestAdvantagesById($id) {
        return $this->db
            ->select('*')
            ->from('why_invest_advantages')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    public function getWhyInvestHighlights() {
        return $this->db
            ->select('*')
            ->from('why_invest_highlights')
            ->get()
            ->result_array();
    }

    public function getWhyInvestHighlightsById($id) {
        return $this->db
            ->select('*')
            ->from('why_invest_highlights')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    public function getWhyInvestPages() {
        return $this->db
            ->select('*')
            ->from('why_invest_pages')
            ->get()
            ->result_array();
    }

    public function getWhyInvestPagesById($id) {
        return $this->db
            ->select('*')
            ->from('why_invest_pages')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    public function getWhyInvestStatistics() {
        return $this->db
            ->select('*')
            ->from('why_invest_statistics')
            ->get()
            ->result_array();
    }

    public function getWhyInvestStatisticsById($id) {
        return $this->db
            ->select('*')
            ->from('why_invest_statistics')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    public function getWhyInvestVideos() {
        return $this->db
            ->select('*')
            ->from('why_invest_videos')
            ->get()
            ->result_array();
    }

    public function getWhyInvestVideosById($id) {
        return $this->db
            ->select('*')
            ->from('why_invest_videos')
            ->where('id', $id)
            ->get()
            ->row_array();
    }
}
?>
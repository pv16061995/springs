<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Project_model extends CI_Model {
	
    // Project
    public function getProjects() {
        return $this->db
            ->select('*')
            ->from('projects')
            ->get()
            ->result_array();
    }

    public function getProjectById($id) {
        return $this->db
            ->select('*')
            ->from('projects')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    // Project Gallery
    public function getProjectGallery() {
        return $this->db
            ->select('*')
            ->from('project_gallery')
            ->get()
            ->result_array();
    }

    public function getProjectGalleryById($id) {
        return $this->db
            ->select('*')
            ->from('project_gallery')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    // Project Plot Options
    public function getProjectPlotOptions() {
        return $this->db
            ->select('*')
            ->from('project_plot_options')
            ->get()
            ->result_array();
    }

    public function getProjectPlotOptionsById($id) {
        return $this->db
            ->select('*')
            ->from('project_plot_options')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    // Project Location Points
    public function getProjectLocationPoints() {
        return $this->db
            ->select('*')
            ->from('project_location_points')
            ->get()
            ->result_array();
    }

    public function getProjectLocationPointsById($id) {
        return $this->db
            ->select('*')
            ->from('project_location_points')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    // Project Amenities
    public function getProjectAmenities() {
        return $this->db
            ->select('*')
            ->from('project_amenities')
            ->get()
            ->result_array();
    }

    public function getProjectAmenitiesById($id) {
        return $this->db
            ->select('*')
            ->from('project_amenities')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    // Project Specialities
    public function getProjectSpecialities() {
        return $this->db
            ->select('*')
            ->from('project_specialities')
            ->get()
            ->result_array();
    }

    public function getProjectSpecialitiesById($id) {
        return $this->db
            ->select('*')
            ->from('project_specialities')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    // Project Features
    public function getProjectFeatures() {
        return $this->db
            ->select('*')
            ->from('project_features')
            ->get()
            ->result_array();
    }

    public function getProjectFeaturesById($id) {
        return $this->db
            ->select('*')
            ->from('project_features')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    // Project Page Content
    public function getProjectPageContent() {
        return $this->db
            ->select('*')
            ->from('project_page_content')
            ->get()
            ->result_array();
    }

    public function getProjectPageContentById($id) {
        return $this->db
            ->select('*')
            ->from('project_page_content')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    // Project Highlights
    public function getHighlights() {
        return $this->db
            ->select('*')
            ->from('project_highlights')
            ->get()
            ->result_array();   
    }
    
    public function getHighlightById($id) {
        return $this->db
            ->select('*')
            ->from('project_highlights')
            ->where('id', $id)
            ->get()
            ->row_array();
    }
}
?>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projecthighlights extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['projects'] = $this->project_model->getHighlights();
        $this->load->view('projecthighlights/list', $data);
	}

    public function add() {
        $data = array('projects' => $this->project_model->getProjects(),'is_edit' => false);
        $this->load->view('projecthighlights/add', $data);
    }

    public function edit($id) {
        $data = array(
            'projects' => $this->project_model->getProjects(),
            'highlight' => $this->project_model->getHighlightById($id),
            'is_edit' => true
        );
        $this->load->view('projecthighlights/add', $data);
    }
    public function save()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Invalid request method.', 405);
            return;
        }

        $highlight_id = (int)$this->input->post('highlight_id');
        $project_id   = (int)$this->input->post('project_id');
        $highlight    = trim($this->input->post('highlight', TRUE));
        $sort_order   = (int)$this->input->post('sort_order');
        $display_status = $this->input->post('display_status');

        // Validate project
        $project = $this->db
            ->where('id', $project_id)
            ->get('projects')
            ->row();

        if (!$project) {
            $this->session->set_flashdata('error', 'Please select a valid project.');
            redirect($highlight_id ? 'projecthighlights/edit/' . $highlight_id : 'projecthighlights/add');
            return;
        }

        // Validate highlight
        if ($highlight === '' || strlen($highlight) > 255) {
            $this->session->set_flashdata('error', 'Please enter a valid highlight (maximum 255 characters).');
            redirect($highlight_id ? 'projecthighlights/edit/' . $highlight_id : 'projecthighlights/add');
            return;
        }

        // Validate status
        if (!in_array((string)$display_status, ['0', '1'], TRUE)) {
            $display_status = 1;
        }

        $save_data = [
            'project_id'     => $project_id,
            'highlight'      => $highlight,
            'sort_order'     => $sort_order,
            'display_status' => (int)$display_status
        ];

        if ($highlight_id > 0) {

            // Check existing record
            $existing = $this->db
                ->where('id', $highlight_id)
                ->get('project_highlights')
                ->row();

            if (!$existing) {
                $this->session->set_flashdata('error', 'Project highlight not found.');
                redirect('projecthighlights');
                return;
            }

            $this->db->where('id', $highlight_id);
            $updated = $this->db->update('project_highlights', $save_data);

            if ($updated) {
                $this->session->set_flashdata('success', 'Project highlight updated successfully.');
            } else {
                $this->session->set_flashdata('error', 'Unable to update project highlight.');
            }

        } else {

            $save_data['created_at'] = date('Y-m-d H:i:s');

            $inserted = $this->db->insert('project_highlights', $save_data);

            if ($inserted) {
                $this->session->set_flashdata('success', 'Project highlight added successfully.');
            } else {
                $this->session->set_flashdata('error', 'Unable to add project highlight.');
            }
        }

        redirect('projecthighlights');
    }

    
}
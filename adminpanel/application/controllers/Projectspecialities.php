<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projectspecialities extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['projects'] = $this->project_model->getProjectSpecialities();
        $this->load->view('projectspecialities/list', $data);
	}

    public function add() {
        $data = array('projects' => $this->project_model->getProjects());
        $this->load->view('projectspecialities/add', $data);
    }

    public function edit($id) {
        $data = array(
            'projects' => $this->project_model->getProjects(),
            'speciality' => $this->project_model->getProjectSpecialitiesById($id),
        );
        $this->load->view('projectspecialities/add', $data);
    }

    public function save()
    {
        $speciality_id = (int) $this->input->post('speciality_id');
        $project_id = (int) $this->input->post('project_id');

        // Validate project selection
        if (empty($project_id)) {
            $this->session->set_flashdata('error', 'Please select a project.');

            redirect($speciality_id
                ? 'projectspecialities/edit/' . $speciality_id
                : 'projectspecialities/add');

            return;
        }

        // Check project exists
        $project = $this->db->get_where('projects', [
            'id' => $project_id
        ])->row_array();

        if (!$project) {
            $this->session->set_flashdata('error', 'Selected project does not exist.');
            redirect('projectspecialities');
            return;
        }

        // Check existing record for edit
        if ($speciality_id > 0) {
            $old_record = $this->db->get_where('project_specialities', [
                'id' => $speciality_id
            ])->row_array();

            if (!$old_record) {
                $this->session->set_flashdata('error', 'Speciality not found.');
                redirect('projectspecialities');
                return;
            }
        }

        // Validate title
        $title = trim($this->input->post('title', TRUE));

        if ($title === '') {
            $this->session->set_flashdata('error', 'Please enter speciality title.');

            redirect($speciality_id
                ? 'projectspecialities/edit/' . $speciality_id
                : 'projectspecialities/add');

            return;
        }

        // Prepare database data
        $status = $this->input->post('status');

        $data = [
            'project_id'  => $project_id,
            'icon_class'  => trim($this->input->post('icon_class', TRUE)),
            'title'       => $title,
            'description' => $this->input->post('description', TRUE),
            'sort_order'  => (int) $this->input->post('sort_order'),
            'status'      => ($status === '0') ? 0 : 1
        ];

        if ($speciality_id > 0) {

            // Update speciality
            $this->db->where('id', $speciality_id);
            $updated = $this->db->update('project_specialities', $data);

            if ($updated) {
                $this->session->set_flashdata(
                    'success',
                    'Project speciality updated successfully.'
                );

                redirect('projectspecialities');
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Unable to update project speciality.'
                );

                redirect('projectspecialities/edit/' . $speciality_id);
            }

        } else {

            // Insert speciality
            $inserted = $this->db->insert('project_specialities', $data);

            if ($inserted) {
                $this->session->set_flashdata(
                    'success',
                    'Project speciality added successfully.'
                );

                redirect('projectspecialities');
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Unable to add project speciality.'
                );

                redirect('projectspecialities/add');
            }
        }
    }
}
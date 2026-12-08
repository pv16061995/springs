<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projectlocationpoints extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['projects'] = $this->project_model->getProjectLocationPoints();
        $this->load->view('projectlocationpoints/list', $data);
	}

    public function add() {
        $data = array('projects' => $this->project_model->getProjects());
        $this->load->view('projectlocationpoints/add', $data);
    }

    public function edit($id) {
        $data = array(
            'projects' => $this->project_model->getProjects(),
            'location_point' => $this->project_model->getProjectLocationPointsById($id),
        );
        $this->load->view('projectlocationpoints/add', $data);
    }

    public function save()
    {
        $location_point_id = (int) $this->input->post('location_point_id');
        $project_id = (int) $this->input->post('project_id');

        // Validate project selection
        if (empty($project_id)) {
            $this->session->set_flashdata('error', 'Please select a project.');

            redirect($location_point_id
                ? 'projectlocationpoints/edit/' . $location_point_id
                : 'projectlocationpoints/add');

            return;
        }

        // Check project exists
        $project = $this->db->get_where('projects', [
            'id' => $project_id
        ])->row_array();

        if (!$project) {
            $this->session->set_flashdata('error', 'Selected project does not exist.');
            redirect('projectlocationpoints');
            return;
        }

        // Check existing location point for edit
        $old_record = null;

        if ($location_point_id > 0) {
            $old_record = $this->db->get_where('project_location_points', [
                'id' => $location_point_id
            ])->row_array();

            if (!$old_record) {
                $this->session->set_flashdata('error', 'Location point not found.');
                redirect('projectlocationpoints');
                return;
            }
        }

        // Validate title
        $title = trim($this->input->post('title', TRUE));

        if ($title === '') {
            $this->session->set_flashdata('error', 'Please enter location point title.');

            redirect($location_point_id
                ? 'projectlocationpoints/edit/' . $location_point_id
                : 'projectlocationpoints/add');

            return;
        }

        // Prepare database data
        $status = $this->input->post('status');

        $data = [
            'project_id' => $project_id,
            'icon'       => trim($this->input->post('icon', TRUE)),
            'title'      => $title,
            'sort_order' => (int) $this->input->post('sort_order'),
            'status'     => ($status === '0') ? 0 : 1
        ];

        if ($location_point_id > 0) {

            // Update location point
            $this->db->where('id', $location_point_id);
            $updated = $this->db->update('project_location_points', $data);

            if ($updated) {
                $this->session->set_flashdata(
                    'success',
                    'Project location point updated successfully.'
                );

                redirect('projectlocationpoints');
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Unable to update project location point.'
                );

                redirect('projectlocationpoints/edit/' . $location_point_id);
            }

        } else {

            // Insert location point
            $inserted = $this->db->insert('project_location_points', $data);

            if ($inserted) {
                $this->session->set_flashdata(
                    'success',
                    'Project location point added successfully.'
                );

                redirect('projectlocationpoints');
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Unable to add project location point.'
                );

                redirect('projectlocationpoints/add');
            }
        }
    }
}
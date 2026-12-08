<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projectfeatures extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['projects'] = $this->project_model->getProjectFeatures();
        $this->load->view('projectfeatures/list', $data);
	}

    public function add() {
        $data = array('projects' => $this->project_model->getProjects());
        $this->load->view('projectfeatures/add', $data);
    }

    public function edit($id) {
        $data = array(
            'projects' => $this->project_model->getProjects(),
            'feature' => $this->project_model->getProjectFeaturesById($id),
        );
        $this->load->view('projectfeatures/add', $data);
    }


    public function save()
    {
        if ($this->input->method() !== 'post') {
            redirect('projectfeatures');
            return;
        }

        $feature_id = $this->input->post('feature_id');

        // -------------------------------
        // Form Validation
        // -------------------------------

        $this->form_validation->set_rules(
            'project_id',
            'Project',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'title',
            'Feature Title',
            'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect(
                !empty($feature_id)
                    ? 'projectfeatures/edit/' . $feature_id
                    : 'projectfeatures/add'
            );

            return;
        }

        // -------------------------------
        // Validate Project
        // -------------------------------

        $project_id = (int) $this->input->post('project_id');

        $project = $this->db
            ->get_where('projects', ['id' => $project_id])
            ->row_array();

        if (empty($project)) {

            $this->session->set_flashdata(
                'error',
                'Selected project not found.'
            );

            redirect('projectfeatures');
            return;
        }

        // -------------------------------
        // Check Existing Feature
        // -------------------------------

        if (!empty($feature_id)) {

            $existing_feature = $this->db
                ->get_where('project_features', [
                    'id' => $feature_id
                ])
                ->row_array();

            if (empty($existing_feature)) {

                $this->session->set_flashdata(
                    'error',
                    'Feature not found.'
                );

                redirect('projectfeatures');
                return;
            }
        }

        // -------------------------------
        // Prepare Feature Data
        // -------------------------------

        $data = [

            'project_id' => $project_id,

            'icon_class' => $this->input->post(
                'icon_class',
                TRUE
            ),

            'title' => $this->input->post(
                'title',
                TRUE
            ),

            'description' => $this->input->post(
                'description',
                FALSE
            ),

            'sort_order' => max(
                0,
                (int) $this->input->post('sort_order')
            ),

            'status' => (int) $this->input->post('status')
        ];

        // -------------------------------
        // Insert / Update Feature
        // -------------------------------

        if (!empty($feature_id)) {

            $this->db->where('id', $feature_id);

            $success = $this->db->update(
                'project_features',
                $data
            );

            $message = 'Project feature updated successfully.';

        } else {

            $success = $this->db->insert(
                'project_features',
                $data
            );

            $message = 'Project feature added successfully.';
        }

        // -------------------------------
        // Response
        // -------------------------------

        if ($success) {

            $this->session->set_flashdata(
                'success',
                $message
            );

        } else {

            $this->session->set_flashdata(
                'error',
                'Something went wrong while saving project feature.'
            );
        }

        redirect('projectfeatures');
    }

}
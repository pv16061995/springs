<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projectplotoptions extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['projects'] = $this->project_model->getProjectPlotOptions();
        $this->load->view('projectplotoptions/list', $data);
	}

    public function add() {
        $data = array('projects' => $this->project_model->getProjects());
        $this->load->view('projectplotoptions/add', $data);
    }

    public function edit($id) {
        $data = array(
            'projects' => $this->project_model->getProjects(),
            'plot_option' => $this->project_model->getProjectPlotOptionsById($id),
        );
        $this->load->view('projectplotoptions/add', $data);
    }

    public function save()
    {
        $plot_option_id = (int) $this->input->post('plot_option_id');
        $project_id = (int) $this->input->post('project_id');

        // Validate project selection
        if (empty($project_id)) {
            $this->session->set_flashdata('error', 'Please select a project.');

            redirect($plot_option_id
                ? 'projectplotoptions/edit/' . $plot_option_id
                : 'projectplotoptions/add');

            return;
        }

        // Check project exists
        $project = $this->db->get_where('projects', [
            'id' => $project_id
        ])->row_array();

        if (!$project) {
            $this->session->set_flashdata('error', 'Selected project does not exist.');
            redirect('projectplotoptions');
            return;
        }

        // Check existing record for edit
        if ($plot_option_id > 0) {
            $old_record = $this->db->get_where('project_plot_options', [
                'id' => $plot_option_id
            ])->row_array();

            if (!$old_record) {
                $this->session->set_flashdata('error', 'Plot option not found.');
                redirect('projectplotoptions');
                return;
            }
        }

        // Validate plot size
        $plot_size = trim($this->input->post('plot_size', TRUE));

        if ($plot_size === '') {
            $this->session->set_flashdata('error', 'Please enter plot size.');

            redirect($plot_option_id
                ? 'projectplotoptions/edit/' . $plot_option_id
                : 'projectplotoptions/add');

            return;
        }

        // Prepare database data
        $status = $this->input->post('status');

        $data = [
            'project_id' => $project_id,
            'plot_size'  => $plot_size,
            'sort_order' => (int) $this->input->post('sort_order'),
            'status'     => ($status === '0') ? 0 : 1
        ];

        if ($plot_option_id > 0) {

            // Update plot option
            $this->db->where('id', $plot_option_id);
            $updated = $this->db->update('project_plot_options', $data);

            if ($updated) {
                $this->session->set_flashdata(
                    'success',
                    'Project plot option updated successfully.'
                );

                redirect('projectplotoptions');
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Unable to update project plot option.'
                );

                redirect('projectplotoptions/edit/' . $plot_option_id);
            }

        } else {

            // Insert plot option
            $inserted = $this->db->insert('project_plot_options', $data);

            if ($inserted) {
                $this->session->set_flashdata(
                    'success',
                    'Project plot option added successfully.'
                );

                redirect('projectplotoptions');
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Unable to add project plot option.'
                );

                redirect('projectplotoptions/add');
            }
        }
    }
}
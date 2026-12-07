<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whyinvesthighlights extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('invest_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['why_invest'] = $this->invest_model->getWhyInvestHighlights();
        $this->load->view('why_invest_highlights/list', $data);
	}

    public function add() {
        $data = array('pages' => $this->invest_model->getWhyInvestPages());
        $this->load->view('why_invest_highlights/add', $data);
    }

    public function edit($id) {
        $data = array(
            'why_invest' => $this->invest_model->getWhyInvestHighlightsById($id),
            'pages' => $this->invest_model->getWhyInvestPages()
        );
        $this->load->view('why_invest_highlights/add', $data);
    }

    public function save()
    {
        $id = (int) $this->input->post('why_invest_id');

        $this->load->library('form_validation');

        $this->form_validation->set_rules(
            'page_id',
            'Page',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'description',
            'Description',
            'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect($id > 0
                ? 'whyinvesthighlights/edit/' . $id
                : 'whyinvesthighlights/add'
            );

            return;
        }

        $data = array(
            'page_id'     => (int) $this->input->post('page_id'),
            'description' => trim($this->input->post('description', TRUE)),
            'sort_order'  => (int) $this->input->post('sort_order'),
            'status'      => (int) $this->input->post('status')
        );

        if ($id > 0) {

            // Check existing record
            $exists = $this->db
                ->where('id', $id)
                ->get('why_invest_highlights')
                ->row_array();

            if (!$exists) {
                $this->session->set_flashdata(
                    'error',
                    'Highlight record not found.'
                );

                redirect('whyinvesthighlights');
                return;
            }

            // Update
            $this->db->where('id', $id);
            $result = $this->db->update(
                'why_invest_highlights',
                $data
            );

            $message = 'Highlight updated successfully.';

        } else {

            // Insert
            $data['created_date'] = date('Y-m-d H:i:s');

            $result = $this->db->insert(
                'why_invest_highlights',
                $data
            );

            $message = 'Highlight added successfully.';
        }

        if ($result) {
            $this->session->set_flashdata('success', $message);
        } else {
            $this->session->set_flashdata(
                'error',
                'Something went wrong. Please try again.'
            );
        }

        redirect('whyinvesthighlights');
    }

}
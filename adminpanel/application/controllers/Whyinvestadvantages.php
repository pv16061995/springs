<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whyinvestadvantages extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('invest_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['why_invest'] = $this->invest_model->getWhyInvestAdvantages();
        $this->load->view('why_invest_advantages/list', $data);
	}

    public function add() {
        $data = array('pages' => $this->invest_model->getWhyInvestPages());
        $this->load->view('why_invest_advantages/add', $data);
    }

    public function edit($id) {
        $data = array(
            'why_invest' => $this->invest_model->getWhyInvestAdvantagesById($id),
            'pages' => $this->invest_model->getWhyInvestPages()
        );
        $this->load->view('why_invest_advantages/add', $data);
    }

    public function save()
    {
        $id = (int) $this->input->post('why_invest_id');

        $this->form_validation->set_rules('page_id', 'Page', 'required|integer');
        $this->form_validation->set_rules('heading', 'Heading', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect($id > 0
                ? 'whyinvestadvantages/edit/' . $id
                : 'whyinvestadvantages/add'
            );
            return;
        }

        $data = array(
            'page_id'     => (int) $this->input->post('page_id'),
            'icon_svg'    => trim($this->input->post('icon_svg', FALSE)),
            'heading'     => trim($this->input->post('heading', TRUE)),
            'description' => trim($this->input->post('description', TRUE)),
            'sort_order'  => (int) $this->input->post('sort_order'),
            'status'      => (int) $this->input->post('status')
        );

        if ($id > 0) {

            // Update existing record
            $exists = $this->db
                ->where('id', $id)
                ->get('why_invest_advantages')
                ->row_array();

            if (!$exists) {
                $this->session->set_flashdata(
                    'error',
                    'Advantage record not found.'
                );

                redirect('whyinvestadvantages');
                return;
            }

            $this->db->where('id', $id);
            $result = $this->db->update('why_invest_advantages', $data);

            if ($result) {
                $this->session->set_flashdata(
                    'success',
                    'Advantage updated successfully.'
                );
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Failed to update advantage.'
                );
            }

        } else {

            // Insert new record
            $data['created_date'] = date('Y-m-d H:i:s');

            $result = $this->db->insert('why_invest_advantages', $data);

            if ($result) {
                $this->session->set_flashdata(
                    'success',
                    'Advantage added successfully.'
                );
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Failed to add advantage.'
                );
            }
        }

        redirect('whyinvestadvantages');
    }
}
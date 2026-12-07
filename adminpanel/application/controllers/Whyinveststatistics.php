<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whyinveststatistics extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('invest_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['why_invest'] = $this->invest_model->getWhyInvestStatistics();
        $this->load->view('why_invest_statistics/list', $data);
	}

    public function add() {
        $data = array('pages' => $this->invest_model->getWhyInvestPages());
        $this->load->view('why_invest_statistics/add', $data);
    }

    public function edit($id) {
        $data = array(
            'why_invest' => $this->invest_model->getWhyInvestStatisticsById($id),
            'pages' => $this->invest_model->getWhyInvestPages()
        );
        $this->load->view('why_invest_statistics/add', $data);
    }

    public function save()
    {
        $id = (int) $this->input->post('why_invest_id');

        $this->load->library('form_validation');

        $this->form_validation->set_rules('page_id', 'Page', 'required|integer');
        $this->form_validation->set_rules('stat_title', 'Statistics Title', 'required|trim');
        $this->form_validation->set_rules('stat_subtitle', 'Statistics Subtitle', 'required|trim');

        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata('error', validation_errors());

            redirect($id > 0
                ? 'whyinveststatistics/edit/' . $id
                : 'whyinveststatistics/add'
            );

            return;
        }

        $data = array(
            'page_id'       => (int) $this->input->post('page_id'),
            'icon_svg'      => trim($this->input->post('icon_svg', FALSE)),
            'stat_title'    => trim($this->input->post('stat_title', TRUE)),
            'stat_subtitle' => trim($this->input->post('stat_subtitle', TRUE)),
            'sort_order'    => (int) $this->input->post('sort_order'),
            'status'        => (int) $this->input->post('status')
        );

        if ($id > 0) {

            // Check existing record
            $exists = $this->db
                ->where('id', $id)
                ->get('why_invest_statistics')
                ->row_array();

            if (!$exists) {
                $this->session->set_flashdata('error', 'Statistics record not found.');
                redirect('whyinveststatistics');
                return;
            }

            // Update
            $this->db->where('id', $id);
            $result = $this->db->update('why_invest_statistics', $data);

            $message = 'Statistics updated successfully.';

        } else {

            // Insert
            $data['created_date'] = date('Y-m-d H:i:s');

            $result = $this->db->insert('why_invest_statistics', $data);

            $message = 'Statistics added successfully.';
        }

        if ($result) {
            $this->session->set_flashdata('success', $message);
        } else {
            $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
        }

        redirect('whyinveststatistics');
    }

}
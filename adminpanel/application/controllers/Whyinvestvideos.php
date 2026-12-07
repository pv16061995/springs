<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whyinvestvideos extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('invest_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['why_invest'] = $this->invest_model->getWhyInvestVideos();
        $this->load->view('why_invest_videos/list', $data);
	}

    public function add() {
        $data = array('pages' => $this->invest_model->getWhyInvestPages());
        $this->load->view('why_invest_videos/add', $data);
    }

    public function edit($id) {
        $data = array(
            'why_invest' => $this->invest_model->getWhyInvestVideosById($id),
            'pages' => $this->invest_model->getWhyInvestPages()
        );
        $this->load->view('why_invest_videos/add', $data);
    }


    public function save()
    {
        $id = (int) $this->input->post('why_invest_id');

        $this->load->library('form_validation');

        $this->form_validation->set_rules('page_id', 'Page', 'required|integer');
        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('sub_title', 'Subtitle', 'required|trim');
        $this->form_validation->set_rules('video_title', 'Video Title', 'required|trim');
        $this->form_validation->set_rules('vimeo_video_id', 'Vimeo Video ID', 'required|trim|alpha_numeric');

        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata('error', validation_errors());

            redirect($id > 0
                ? 'whyinvestvideos/edit/' . $id
                : 'whyinvestvideos/add'
            );

            return;
        }

        $data = array(
            'page_id'        => (int) $this->input->post('page_id'),
            'title'          => trim($this->input->post('title', TRUE)),
            'sub_title'      => trim($this->input->post('sub_title', TRUE)),
            'video_title'    => trim($this->input->post('video_title', TRUE)),
            'vimeo_video_id' => trim($this->input->post('vimeo_video_id', TRUE)),
            'sort_order'     => (int) $this->input->post('sort_order'),
            'status'         => (int) $this->input->post('status')
        );

        if ($id > 0) {

            // Check existing record
            $exists = $this->db
                ->where('id', $id)
                ->get('why_invest_videos')
                ->row_array();

            if (!$exists) {
                $this->session->set_flashdata('error', 'Video record not found.');
                redirect('whyinvestvideos');
                return;
            }

            // Update
            $this->db->where('id', $id);
            $result = $this->db->update('why_invest_videos', $data);

            $message = 'Video updated successfully.';

        } else {

            // Insert
            $data['created_date'] = date('Y-m-d H:i:s');

            $result = $this->db->insert('why_invest_videos', $data);

            $message = 'Video added successfully.';
        }

        if ($result) {
            $this->session->set_flashdata('success', $message);
        } else {
            $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
        }

        redirect('whyinvestvideos');
    }

}
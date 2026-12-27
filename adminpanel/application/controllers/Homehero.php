<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Homehero extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('home_model');
        is_login();
    }

	public function index()
	{
        $data = array(
            'hero_caption' => $this->home_model->getHeroCaptionById('1'),
        );
        $this->load->view('homehero/add', $data);
	}

    public function save()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Invalid request method', 405);
            return;
        }
        $id = $this->input->post('id');
        // Validation rules
        $this->form_validation->set_rules(
            'main_heading',
            'Main Heading',
            'required|trim'
        );
        $this->form_validation->set_rules(
            'video_link',
            'Video Link',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'sort_order',
            'Sort Order',
            'integer'
        );

        $this->form_validation->set_rules(
            'status',
            'Status',
            'required|in_list[0,1]'
        );

        if ($this->form_validation->run() === FALSE) {

            $data['hero_caption'] = !empty($id)
                ? $this->home_model->getHeroCaptionById($id)
                : array();

            $data['validation_errors'] = validation_errors();

            $this->load->view('adminpanel/header');
            $this->load->view('adminpanel/hero_caption_section/form', $data);
            $this->load->view('adminpanel/footer');

            return;
        }

        // Prepare data
        $data = array(
            'main_heading'          => $this->input->post('main_heading', FALSE),
            'sub_heading'           => $this->input->post('sub_heading', FALSE),
            'primary_button_text'   => $this->input->post('primary_button_text', TRUE),
            'primary_button_link'   => $this->input->post('primary_button_link', TRUE),
            'secondary_button_text' => $this->input->post('secondary_button_text', TRUE),
            'secondary_button_link' => $this->input->post('secondary_button_link', TRUE),
            'video_link'            => $this->input->post('video_link', TRUE),
            'sort_order'            => $this->input->post('sort_order') !== ''
                ? (int)$this->input->post('sort_order')
                : 1,
            'status'                => (int)$this->input->post('status')
        );

        // Update existing record
        if (!empty($id)) {

            $existing = $this->home_model->getHeroCaptionById($id);

            if (empty($existing)) {
                show_404();
                return;
            }

            $result = $this->home_model->getHeroCaptionUpdate($id, $data);

            $message = 'Hero caption updated successfully!';

        } else {

            // Insert new record
            $result = $this->home_model->insert($data);

            $message = 'Hero caption added successfully!';
        }

        if ($result) {
            $this->session->set_flashdata('success', $message);
        } else {
            $this->session->set_flashdata('error', 'Unable to save hero caption. Please try again.');
        }

        redirect('homehero');
    }

}
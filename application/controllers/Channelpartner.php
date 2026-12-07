<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Channelpartner extends CI_Controller {

    function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        // $data = array();
         $data = array(
            'hero'=>$this->common_model->getSliders('CHANNEL_PARTNERS_HERO','CHANNEL_PARTNERS'),
            // 'intro'=>$this->common_model->getSliders('ABOUT_INTRO','ABOUT'),
            // 'chairmen_msg'=>$this->common_model->getChairmenMsg(),
            // 'philosophies'=>$this->common_model->getPhilosophies('ABOUT'),
        );
        
        $this->load->view('channelpartner/index', $data);
    }

    public function submit()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        // Form validation
        $this->form_validation->set_rules('fullname', 'Full Name', 'required|trim');
        $this->form_validation->set_rules('mobile', 'Mobile Number', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('rera_no', 'RERA Number', 'required|trim');
        $this->form_validation->set_rules('region', 'Region', 'required|trim');
        $this->form_validation->set_rules('pan_no', 'PAN Number', 'required|trim');
        $this->form_validation->set_rules('firm_type', 'Firm Type', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );
        // print_r($this->input->post());die;

            print_r($this->upload->validation_errors());die;
            redirect($_SERVER['HTTP_REFERER'] ?? base_url());
            return;
        }
        // print_r($this->input->post());die;

        // Upload directory
        $upload_path = FCPATH . 'uploads/cv/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, TRUE);
        }

        $uploaded_files = [];

        // Upload configuration
        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|pdf',
            'max_size'      => 2048,
            'encrypt_name'  => TRUE
        ];

        $file_fields = [
            'gst_file'  => FALSE,
            'rera_file' => TRUE,
            'pan_file'  => TRUE
        ];

        foreach ($file_fields as $field => $required) {

            if (empty($_FILES[$field]['name'])) {

                if ($required) {
                    $this->session->set_flashdata(
                        'error',
                        ucfirst(str_replace('_', ' ', $field)) . ' is required.'
                    );
                    print_r($this->upload->display_errors());die;
                    redirect($_SERVER['HTTP_REFERER'] ?? base_url());
                    return;
                }

                $uploaded_files[$field] = NULL;
                continue;
            }

            $this->upload->initialize($config);

            if (!$this->upload->do_upload($field)) {

                // Remove files uploaded previously
                foreach ($uploaded_files as $file) {
                    if ($file) {
                        @unlink(FCPATH . $file);
                    }
                }

                $this->session->set_flashdata(
                    'error',
                    strip_tags($this->upload->display_errors())
                );
                print_r($this->upload->display_errors());die;
                redirect($_SERVER['HTTP_REFERER'] ?? base_url());
                return;
            }

            $file_data = $this->upload->data();

            $uploaded_files[$field] =
                'uploads/cv/' . $file_data['file_name'];
        }

        // Prepare database data
        $data = [
            'fullname'         => $this->input->post('fullname', TRUE),
            'address'          => $this->input->post('address', TRUE),
            'mobile'           => $this->input->post('mobile', TRUE),
            'city'             => $this->input->post('city', TRUE),
            'email'            => $this->input->post('email', TRUE),
            'state'            => $this->input->post('state', TRUE),
            'rera_no'          => $this->input->post('rera_no', TRUE),
            'region'           => $this->input->post('region', TRUE),
            'pan_no'           => strtoupper($this->input->post('pan_no', TRUE)),
            'member_of'        => $this->input->post('member_of', TRUE),
            'gst_file'         => $uploaded_files['gst_file'],
            'rera_file'        => $uploaded_files['rera_file'],
            'pan_file'         => $uploaded_files['pan_file'],
            'firm_name'        => $this->input->post('firm_name', TRUE),
            'sourcing_manager' => $this->input->post('sourcing_manager', TRUE),
            'firm_type'        => $this->input->post('firm_type', TRUE)
        ];

        // Save application
        $insert_id = $this->common_model->channelPartnerInsert($data);

        if ($insert_id) {

            $this->session->set_flashdata(
                'success',
                'Your channel partner application has been submitted successfully.'
            );

        } else {

            // Remove uploaded files if database insertion fails
            foreach ($uploaded_files as $file) {
                if ($file) {
                    @unlink(FCPATH . $file);
                }
            }

            $this->session->set_flashdata(
                'error',
                'Something went wrong. Please try again.'
            );
        }

        redirect($_SERVER['HTTP_REFERER'] ?? base_url());
    }
}
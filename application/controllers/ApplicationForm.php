<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Applicationform extends CI_Controller {

    function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        $data = array();
        
        $this->load->view('applicationform/index', $data);
    }


    public function submit()
    {
        // ----------------------------------
        // 1. REQUEST METHOD VALIDATION
        // ----------------------------------

        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        // ----------------------------------
        // 2. GET POST DATA
        // ----------------------------------

        $post = $this->input->post(NULL, TRUE);

        // ----------------------------------
        // 3. FORM VALIDATION
        // ----------------------------------

        $required_fields = [
            'first_applicant'       => 'First Applicant',
            'relation_1'            => 'First Applicant Relation',
            'relationof_1'          => 'Relation Name',
            'comm_house_1'          => 'Communication House Number',
            'comm_street_1'         => 'Communication Street',
            'comm_state_1'          => 'Communication State',
            'comm_locality_1'       => 'Communication Locality',
            'comm_city_1'           => 'Communication City',
            'comm_pincode_1'        => 'Communication Pincode',
            'mobile_1'              => 'Mobile Number',
            'email_1'               => 'Email ID',
            'nationality_1'         => 'Nationality',
            'pan_1'                 => 'PAN Number',
            'aadhar_1'              => 'Aadhaar Number',
            'residential_status_1'  => 'Residential Status',
            'perm_house_1'          => 'Permanent House Number',
            'perm_street_1'         => 'Permanent Street',
            'perm_state_1'          => 'Permanent State',
            'perm_locality_1'       => 'Permanent Locality',
            'perm_city_1'           => 'Permanent City',
            'perm_pincode_1'        => 'Permanent Pincode',
            'booking_amount'        => 'Booking Amount'
        ];

        foreach ($required_fields as $field => $label) {
            $this->form_validation->set_rules(
                $field,
                $label,
                'required|trim'
            );
        }

        // Email validation
        $this->form_validation->set_rules(
            'email_1',
            'Email ID',
            'required|trim|valid_email'
        );

        // // PAN validation
        // $this->form_validation->set_rules(
        //     'pan_1',
        //     'PAN Number',
        //     'required|trim|regex_match[/^[A-Z]{5}[0-9]{4}[A-Z]$/]'
        // );

        // // Aadhaar validation
        // $this->form_validation->set_rules(
        //     'aadhar_1',
        //     'Aadhaar Number',
        //     'required|trim|regex_match[/^[0-9]{12}$/]'
        // );

        // Booking amount
        $this->form_validation->set_rules(
            'booking_amount',
            'Booking Amount',
            'required|numeric|greater_than[0]'
        );

        // Co-applicant validation only when co-applicant is provided
        if (!empty(trim($post['co_applicant'] ?? ''))) {

            $co_required_fields = [
                'pan_2'    => 'Co-Applicant PAN Number',
                'aadhar_2' => 'Co-Applicant Aadhaar Number'
            ];

            foreach ($co_required_fields as $field => $label) {
                $this->form_validation->set_rules(
                    $field,
                    $label,
                    'required|trim'
                );
            }

            // $this->form_validation->set_rules(
            //     'pan_2',
            //     'Co-Applicant PAN Number',
            //     'regex_match[/^[A-Z]{5}[0-9]{4}[A-Z]$/]'
            // );

            // $this->form_validation->set_rules(
            //     'aadhar_2',
            //     'Co-Applicant Aadhaar Number',
            //     'regex_match[/^[0-9]{12}$/]'
            // );
        }
        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect('applicationform');
            return;
        }

        // ----------------------------------
        // 4. SAME ADDRESS HANDLING
        // ----------------------------------

        // First Applicant
        if (isset($post['same_address_1'])) {

            $post['perm_house_1']    = $post['comm_house_1'] ?? '';
            $post['perm_street_1']   = $post['comm_street_1'] ?? '';
            $post['perm_state_1']    = $post['comm_state_1'] ?? '';
            $post['perm_locality_1'] = $post['comm_locality_1'] ?? '';
            $post['perm_city_1']     = $post['comm_city_1'] ?? '';
            $post['perm_pincode_1']  = $post['comm_pincode_1'] ?? '';
        }

        // Co-Applicant
        if (isset($post['same_address_2'])) {

            $post['perm_house_2']    = $post['comm_house_2'] ?? '';
            $post['perm_street_2']   = $post['comm_street_2'] ?? '';
            $post['perm_state_2']    = $post['comm_state_2'] ?? '';
            $post['perm_locality_2'] = $post['comm_locality_2'] ?? '';
            $post['perm_city_2']     = $post['comm_city_2'] ?? '';
            $post['perm_pincode_2']  = $post['comm_pincode_2'] ?? '';
        }

        // ----------------------------------
        // 5. UPLOAD DIRECTORY
        // ----------------------------------

        $upload_path = FCPATH . 'uploads/booking/';

        if (!is_dir($upload_path)) {

            if (!mkdir($upload_path, 0755, TRUE)) {

                $this->session->set_flashdata(
                    'error',
                    'Unable to create upload directory.'
                );

                redirect('applicationform');
                return;
            }
        }

        if (!is_writable($upload_path)) {

            $this->session->set_flashdata(
                'error',
                'Upload directory is not writable.'
            );

            redirect('applicationform');
            return;
        }

        // ----------------------------------
        // 6. DOCUMENT UPLOAD
        // ----------------------------------

        $file_fields = [
            'pan_doc_1',
            'aadhar_doc_1',
            'pan_doc_2',
            'aadhar_doc_2',
            'cheque_1'
        ];

        $required_files = [
            'cheque_1'
        ];

        $uploaded_files = [];
       

        foreach ($file_fields as $field) {

            $uploaded_files[$field] = NULL;

            // Check required files
            if (
                in_array($field, $required_files) &&
                (
                    !isset($_FILES[$field]) ||
                    empty($_FILES[$field]['name'])
                )
            ) {

                $this->session->set_flashdata(
                    'error',
                    'Please upload the Cancelled Cheque.'
                );

                redirect('applicationform');
                return;
            }

            // Skip optional files
            if (
                !isset($_FILES[$field]) ||
                empty($_FILES[$field]['name'])
            ) {
                continue;
            }

            $config = [
                'upload_path'      => $upload_path,
                'allowed_types'    => 'jpg|jpeg|png|pdf',
                'max_size'         => 5120,
                'encrypt_name'     => TRUE,
                'remove_spaces'    => TRUE,
                'detect_mime'      => TRUE,
                'mod_mime_fix'     => TRUE
            ];

            $this->load->library('upload');
            $this->upload->initialize($config);
            if (!$this->upload->do_upload($field)) {
                $error = $this->upload->display_errors('', '');
                // Remove previously uploaded files
                foreach ($uploaded_files as $file) {
                    if ($file && file_exists(FCPATH . $file)) {
                        unlink(FCPATH . $file);
                    }
                }
                $this->session->set_flashdata(
                    'error',
                    $error
                );
                redirect('applicationform');
                return;
            }
            $file_data = $this->upload->data();
            $uploaded_files[$field] =
                'uploads/booking/' . $file_data['file_name'];
        }
 
        // ----------------------------------
        // 7. PREPARE DATABASE FIELDS
        // ----------------------------------

        $fields = [

            // First Applicant
            'first_applicant',
            'relation_1',
            'relationof_1',

            // Communication Address 1
            'comm_house_1',
            'comm_street_1',
            'comm_state_1',
            'comm_locality_1',
            'comm_city_1',
            'comm_pincode_1',

            // Contact Details 1
            'tel_1',
            'mobile_1',
            'email_1',
            'nationality_1',

            // Identification 1
            'pan_1',
            'aadhar_1',
            'residential_status_1',

            // Permanent Address 1
            'same_address_1',
            'perm_house_1',
            'perm_street_1',
            'perm_state_1',
            'perm_locality_1',
            'perm_city_1',
            'perm_pincode_1',

            // Customer Representative
            'cust_rep',
            'assoc_code',

            // Co-Applicant
            'co_applicant',
            'relation_2',
            'relationof_2',

            // Communication Address 2
            'comm_house_2',
            'comm_street_2',
            'comm_state_2',
            'comm_locality_2',
            'comm_city_2',
            'comm_pincode_2',

            // Contact Details 2
            'tel_2',
            'mobile_2',
            'email_2',
            'nationality_2',

            // Identification 2
            'pan_2',
            'aadhar_2',
            'residential_status_2',

            // Permanent Address 2
            'same_address_2',
            'perm_house_2',
            'perm_street_2',
            'perm_state_2',
            'perm_locality_2',
            'perm_city_2',
            'perm_pincode_2',

            // Representative Mobile
            'rep_mobile',

            // Booking Amount
            'booking_amount'
        ];

        $data = [];

        foreach ($fields as $field) {

            if (
                in_array(
                    $field,
                    ['same_address_1', 'same_address_2']
                )
            ) {

                $data[$field] = isset($post[$field]) ? 1 : 0;

            } else {

                $value = $post[$field] ?? NULL;

                $data[$field] = (
                    $value === '' || $value === NULL
                ) ? NULL : trim($value);
            }
        }

        // ----------------------------------
        // 8. ADD DOCUMENT PATHS
        // ----------------------------------

        $data['pan_doc_1']    = $uploaded_files['pan_doc_1'];
        $data['aadhar_doc_1'] = $uploaded_files['aadhar_doc_1'];

        $data['pan_doc_2']    = $uploaded_files['pan_doc_2'];
        $data['aadhar_doc_2'] = $uploaded_files['aadhar_doc_2'];

        $data['cheque_1']     = $uploaded_files['cheque_1'];

        // ----------------------------------
        // 9. APPLICATION STATUS
        // ----------------------------------

        $data['status'] = 1;

        $data['created_at'] = date('Y-m-d H:i:s');

        // ----------------------------------
        // 10. DATABASE INSERT
        // ----------------------------------

        $this->db->trans_begin();

        $this->db->insert('booking_applications', $data);

        $insert_id = $this->db->insert_id();

        if (
            $this->db->trans_status() === FALSE ||
            $insert_id <= 0
        ) {

            $this->db->trans_rollback();

            // Delete uploaded documents
            foreach ($uploaded_files as $file) {

                if ($file && file_exists(FCPATH . $file)) {
                    unlink(FCPATH . $file);
                }
            }

            $this->session->set_flashdata(
                'error',
                'Something went wrong. Please try again.'
            );

            redirect('applicationform');
            return;
        }

        $this->db->trans_commit();

        // ----------------------------------
        // 11. SUCCESS RESPONSE
        // ----------------------------------

        $this->session->set_flashdata(
            'success',
            'Your booking application has been submitted successfully. Application ID: ' . $insert_id
        );

        redirect('applicationform');
    }

    public function submit_old()
    {
        // echo "tt";die;
        // Only allow POST requests
        if ($this->input->method() !== 'post') {
            show_404();
        }

        // ----------------------------------
        // 1. FORM VALIDATION
        // ----------------------------------

        $this->form_validation->set_rules(
            'first_applicant',
            'First Applicant',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'relation_1',
            'Relation',
            'required'
        );

        $this->form_validation->set_rules(
            'relationof_1',
            'Relation Name',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'mobile_1',
            'Mobile Number',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'email_1',
            'Email ID',
            'required|trim|valid_email'
        );

        $this->form_validation->set_rules(
            'nationality_1',
            'Nationality',
            'required|trim'
        );

        // $this->form_validation->set_rules(
        //     'pan_1',
        //     'PAN Number',
        //     'required|trim|regex_match[/^[A-Z]{5}[0-9]{4}[A-Z]$/]'
        // );

        // $this->form_validation->set_rules(
        //     'aadhar_1',
        //     'Aadhaar Number',
        //     'required|trim|regex_match[/^[0-9]{12}$/]'
        // );

        $this->form_validation->set_rules(
            'residential_status_1',
            'Residential Status',
            'required'
        );

        $this->form_validation->set_rules(
            'booking_amount',
            'Booking Amount',
            'required|numeric|greater_than[0]'
        );
        // print_r($this->form_validation->run());
        // print_r(validation_errors());die;
        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect('applicationform');
            return;
        }

        // ----------------------------------
        // 2. GET POST DATA
        // ----------------------------------

        $post = $this->input->post(NULL, TRUE);

        // ----------------------------------
        // 3. SAME ADDRESS HANDLING
        // ----------------------------------

        // First Applicant
        if (isset($post['same_address_1'])) {

            $post['perm_house_1']    = $post['comm_house_1'] ?? '';
            $post['perm_street_1']   = $post['comm_street_1'] ?? '';
            $post['perm_state_1']    = $post['comm_state_1'] ?? '';
            $post['perm_locality_1'] = $post['comm_locality_1'] ?? '';
            $post['perm_city_1']     = $post['comm_city_1'] ?? '';
            $post['perm_pincode_1']  = $post['comm_pincode_1'] ?? '';
        }

        // Co-Applicant
        if (isset($post['same_address_2'])) {

            $post['perm_house_2']    = $post['comm_house_2'] ?? '';
            $post['perm_street_2']   = $post['comm_street_2'] ?? '';
            $post['perm_state_2']    = $post['comm_state_2'] ?? '';
            $post['perm_locality_2'] = $post['comm_locality_2'] ?? '';
            $post['perm_city_2']     = $post['comm_city_2'] ?? '';
            $post['perm_pincode_2']  = $post['comm_pincode_2'] ?? '';
        }

        // ----------------------------------
        // 4. UPLOAD DIRECTORY
        // ----------------------------------

        $upload_path = FCPATH . 'uploads/booking/';
        if (!is_dir($upload_path)) {

            if (!mkdir($upload_path, 0750, TRUE)) {

                $this->session->set_flashdata(
                    'error',
                    'Unable to create upload directory.'
                );

                redirect('applicationform');
                return;
            }
        }

        if (!is_writable($upload_path)) {

            $this->session->set_flashdata(
                'error',
                'Upload directory is not writable.'
            );

            redirect('applicationform');
            return;
        }

        // ----------------------------------
        // 5. DOCUMENT UPLOAD
        // ----------------------------------

        $uploaded_files = [
            'pan_doc_1'    => NULL,
            'aadhar_doc_1' => NULL,
            'cheque_1'     => NULL
        ];

        $required_files = [
            'pan_doc_1',
            'aadhar_doc_1',
            'cheque_1'
        ];

        $config = [
            'upload_path'      => $upload_path,
            'allowed_types'    => 'jpg|jpeg|png|pdf',
            'max_size'         => 5120,
            'encrypt_name'     => TRUE,
            'remove_spaces'    => TRUE,
            'detect_mime'      => TRUE,
            'mod_mime_fix'     => TRUE
        ];

        foreach ($required_files as $field) {

            if (
                !isset($_FILES[$field]) ||
                empty($_FILES[$field]['name']) ||
                !is_uploaded_file($_FILES[$field]['tmp_name'])
            ) {

                $this->session->set_flashdata(
                    'error',
                    'Please upload PAN, Aadhaar and Cancelled Cheque documents.'
                );
                echo "Please upload PAN, Aadhaar and Cancelled Cheque documents.";die;
                redirect('applicationform');
                return;
            }

            $this->upload->initialize($config);

            if (!$this->upload->do_upload($field)) {

                $error = $this->upload->display_errors('', '');

                // Remove previously uploaded files
                foreach ($uploaded_files as $file) {

                    if ($file && file_exists(FCPATH . $file)) {
                        unlink(FCPATH . $file);
                    }
                }

                $this->session->set_flashdata('error', $error);
                echo $error;
                echo "error : ";
                die;
                redirect('applicationform');
                return;
            }

            $file_data = $this->upload->data();

            $uploaded_files[$field] =
                'uploads/booking/' . $file_data['file_name'];
        }

        // ----------------------------------
        // 6. PREPARE DATABASE FIELDS
        // ----------------------------------

        $fields = [

            // First Applicant
            'first_applicant',
            'relation_1',
            'relationof_1',

            // Communication Address 1
            'comm_house_1',
            'comm_street_1',
            'comm_state_1',
            'comm_locality_1',
            'comm_city_1',
            'comm_pincode_1',

            // Contact Details 1
            'tel_1',
            'mobile_1',
            'email_1',
            'nationality_1',

            // Identification 1
            'pan_1',
            'aadhar_1',
            'residential_status_1',

            // Permanent Address 1
            'same_address_1',
            'perm_house_1',
            'perm_street_1',
            'perm_state_1',
            'perm_locality_1',
            'perm_city_1',
            'perm_pincode_1',

            // Associate Details
            'assoc_code',
            'cust_rep',
            'rep_mobile',

            // Co-Applicant
            'co_applicant',
            'relation_2',
            'relationof_2',

            // Communication Address 2
            'comm_house_2',
            'comm_street_2',
            'comm_state_2',
            'comm_locality_2',
            'comm_city_2',
            'comm_pincode_2',

            // Contact Details 2
            'tel_2',
            'mobile_2',
            'email_2',
            'nationality_2',

            // Identification 2
            'pan_2',
            'aadhar_2',
            'residential_status_2',

            // Permanent Address 2
            'same_address_2',
            'perm_house_2',
            'perm_street_2',
            'perm_state_2',
            'perm_locality_2',
            'perm_city_2',
            'perm_pincode_2',

            // Booking Amount
            'booking_amount'
        ];

        $data = [];

        foreach ($fields as $field) {

            if (in_array($field, ['same_address_1', 'same_address_2'])) {

                $data[$field] = isset($post[$field]) ? 1 : 0;

            } else {

                $value = $post[$field] ?? NULL;

                $data[$field] = ($value === '') ? NULL : $value;
            }
        }

        // ----------------------------------
        // 7. ADD UPLOADED FILE PATHS
        // ----------------------------------

        $data['pan_doc_1'] =
            $uploaded_files['pan_doc_1'];

        $data['aadhar_doc_1'] =
            $uploaded_files['aadhar_doc_1'];

        $data['cheque_1'] =
            $uploaded_files['cheque_1'];

        // Application status
        $data['status'] = 1;

        $data['created_at'] = date('Y-m-d H:i:s');

        // ----------------------------------
        // 8. DATABASE INSERT
        // ----------------------------------

        $this->db->trans_begin();

        $this->db->insert('booking_applications', $data);

        $insert_id = $this->db->insert_id();

        if (
            $this->db->trans_status() === FALSE ||
            $insert_id <= 0
        ) {

            $this->db->trans_rollback();

            // Delete uploaded documents
            foreach ($uploaded_files as $file) {

                if ($file && file_exists(FCPATH . $file)) {
                    unlink(FCPATH . $file);
                }
            }

            $this->session->set_flashdata(
                'error',
                'Something went wrong. Please try again.'
            );

            redirect('applicationform');
            return;
        }

        $this->db->trans_commit();

        // ----------------------------------
        // 9. SUCCESS RESPONSE
        // ----------------------------------

        $this->session->set_flashdata(
            'success',
            'Your booking application has been submitted successfully. Application ID: ' . $insert_id
        );

        redirect('applicationform');
    }

    public function getInTouch()
    {
        $this->simplemail();die;
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $this->form_validation->set_rules(
            'name',
            'Name',
            'required|trim|max_length[255]'
        );

        $this->form_validation->set_rules(
            'phone',
            'Phone',
            'required|trim|regex_match[/^[0-9]{10}$/]'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email|max_length[255]'
        );

        $this->form_validation->set_rules(
            'project_id',
            'Project',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'comments',
            'Comments',
            'trim'
        );

        if ($this->form_validation->run() === FALSE) {

            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect(base_url());
            return;
        }

        $project_id = (int) $this->input->post('project_id');

        // Verify selected project exists and is active.
        $project = $this->db
            ->where('id', $project_id)
            ->where('display_status', 1)
            ->get('projects')
            ->row_array();

        if (empty($project)) {
            $this->session->set_flashdata(
                'error',
                'Please select a valid project.'
            );

            redirect(base_url());
            return;
        }

        $insert_data = [
            'name'       => trim($this->input->post('name', TRUE)),
            'phone'      => trim($this->input->post('phone', TRUE)),
            'email'      => trim($this->input->post('email', TRUE)),
            'project_id' => $project_id,
            'comments'   => trim($this->input->post('comments', TRUE)),
            'status'     => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $insert = $this->db->insert('project_enquiries', $insert_data);

        if ($insert) {

            $this->session->set_flashdata(
                'success',
                'Thank you! Your enquiry has been submitted successfully.'
            );

        } else {

            $this->session->set_flashdata(
                'error',
                'Unable to submit your enquiry. Please try again.'
            );
        }

        redirect(base_url());
    }

    public function contactform()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        // Validation rules
        $this->form_validation->set_rules(
            'contact_name',
            'Name',
            'required|trim|max_length[50]'
        );

        $this->form_validation->set_rules(
            'contact_email',
            'Email',
            'required|trim|valid_email|max_length[100]'
        );

        $this->form_validation->set_rules(
            'contact_phone',
            'Phone',
            'required|trim|regex_match[/^[0-9+\-\s()]{7,20}$/]'
        );

        $this->form_validation->set_rules(
            'contact_subject',
            'Subject',
            'required|trim|max_length[150]'
        );

        $this->form_validation->set_rules(
            'contact_message',
            'Message',
            'required|trim|max_length[500]'
        );

        if ($this->form_validation->run() === FALSE) {

            $this->session->set_flashdata(
                'error',
                strip_tags(validation_errors())
            );

            redirect(base_url());
            return;
        }

        // Prepare data
        $insert_data = [
            'contact_name' => trim($this->input->post('contact_name', TRUE)),
            'contact_email' => trim($this->input->post('contact_email', TRUE)),
            'contact_phone' => trim($this->input->post('contact_phone', TRUE)),
            'contact_subject' => trim($this->input->post('contact_subject', TRUE)),
            'contact_message' => trim($this->input->post('contact_message', TRUE)),
            'utm' => trim($this->input->post('utm', TRUE)),
            'currentPageLink' => trim($this->input->post('currentPageLink', TRUE)),
            'status' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Insert enquiry
        $this->db->insert('contact_enquiries', $insert_data);

        if ($this->db->affected_rows() > 0) {

            $this->session->set_flashdata(
                'success',
                'Thank you! Your enquiry has been submitted successfully.'
            );

        } else {

            $this->session->set_flashdata(
                'error',
                'Something went wrong. Please try again.'
            );
        }

        redirect(base_url());
    }

    public function sitevisit()
    {
        print_r($this->input->post());
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        // Validation rules
       // Full Name
        $this->form_validation->set_rules(
            'site_name',
            'Full Name',
            'required|trim|min_length[2]|max_length[50]'
        );

        // Email (Optional)
        $this->form_validation->set_rules(
            'site_email',
            'Email',
            'trim|valid_email|max_length[100]'
        );

        // Phone
        $this->form_validation->set_rules(
            'site_phone',
            'Phone',
            'required|trim|regex_match[/^[0-9+\-\s()]{7,20}$/]'
        );

        // Preferred Date
        $this->form_validation->set_rules(
            'site_visit_date',
            'Preferred Date',
            'required|callback_valid_visit_date'
        );

        // Preferred Time
        $this->form_validation->set_rules(
            'visit_time',
            'Preferred Time',
            'required|in_list[09:00 - 11:00,11:00 - 01:00,01:00 - 03:00,03:00 - 05:00,05:00 - 07:00]'
        );

        // Project
        $this->form_validation->set_rules(
            'site_visit_project',
            'Project',
            'required|in_list[Project 1,Project 2,Project 3]'
        );

        // Number of Visitors
        $this->form_validation->set_rules(
            'site_visit_visitors',
            'Number of Visitors',
            'required|integer|in_list[1,2,3]'
        );

        // Message
        $this->form_validation->set_rules(
            'site_visit_message',
            'Message',
            'required|trim|max_length[500]'
        );
        // echo "test";
        // print_r($this->form_validation->run());
    // print_r(validation_errors());die;
        if ($this->form_validation->run() === FALSE) {

            $this->session->set_flashdata(
                'error',
                strip_tags(validation_errors())
            );

            redirect(base_url());
            return;
        }

         // Prepare data
        $insert_data = [
            'name' => trim($this->input->post('site_name', TRUE)),
            'email' => trim($this->input->post('site_email', TRUE)),
            'phone' => trim($this->input->post('site_phone', TRUE)),
            'project' => trim($this->input->post('site_visit_project', TRUE)),
            'visitors' => trim($this->input->post('site_visit_visitors', TRUE)),
            'visit_message' => trim($this->input->post('site_visit_message', TRUE)),
            'visit_date' => date('Y-m-d', strtotime($this->input->post('site_visit_date', TRUE))),
            'visit_time' => trim($this->input->post('visit_time', TRUE)),
            'status' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        // print_r($insert_data);die;
        // Insert enquiry
        $this->db->insert('site_visit_enquiries', $insert_data);

        if ($this->db->affected_rows() > 0) {

            $this->session->set_flashdata(
                'success',
                'Thank you! Your enquiry has been submitted successfully.'
            );

        } else {

            $this->session->set_flashdata(
                'error',
                'Something went wrong. Please try again.'
            );
        }

        redirect(base_url());
    }

    public function valid_visit_date($date)
    {
        if (empty($date)) {
            return TRUE; // Required rule handles empty values
        }

        $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

        if (
            !$dateObject ||
            $dateObject->format('Y-m-d') !== $date ||
            $date < date('Y-m-d')
        ) {
            $this->form_validation->set_message(
                'valid_visit_date',
                'Please select a valid date today or later.'
            );

            return FALSE;
        }

        return TRUE;
    }

    function simplemail(){
        $subject = 'Thank You for Your Enquiry';
        // $email = "prateekvermatech@gmail.com";
        $email = "prateekvermatech@gmail.com";
        $name = "tst";
        $project_name = "green bhoomi";
        $message = "
        <html>
        <body>
            <h2>Thank You, " . htmlspecialchars($name) . "!</h2>

            <p>We have successfully received your enquiry.</p>

            <p><strong>Project:</strong> " . htmlspecialchars($project_name) . "</p>

            <p>Our team will contact you shortly.</p>

            <br>
            <p>Regards,<br><strong>Your Company Name</strong></p>
        </body>
        </html>
        ";

        $customer_headers  = "MIME-Version: 1.0\r\n";
        $customer_headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $customer_headers .= "From: Your Company <pv16061995@gmail.com>\r\n";

        $customer_sent = mail($email, $subject, $message, $customer_headers);
        print_r($customer_sent);
    }

}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Homeamenties extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('home_model');
        is_login();
    }

	public function index()
	{
        $data = array(
            'amenties_gallery' => $this->home_model->getHeroAmenties(),
        );
        $this->load->view('homeamenties/list', $data);
	}

    public function add() {
        $data = array();
        $this->load->view('homeamenties/add', $data);
    }

    public function edit($id) {
        $data = array(
            'amenity' => $this->home_model->getHeroAmentiesById($id),
        );
        $this->load->view('homeamenties/add', $data);
    }

    public function save()
    {
        $this->load->library('upload');
        $this->load->library('form_validation');

        $id = $this->input->post('id');

        // Check existing record
        $existing = null;

        if (!empty($id)) {
            $existing = $this->db
                ->where('id', (int)$id)
                ->get('home_amenties_gallery')
                ->row_array();

            if (!$existing) {
                show_404();
                return;
            }
        }

        // Form validation
        $this->form_validation->set_rules(
            'title',
            'Title',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'description',
            'Description',
            'required'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect('homeamenties');
            return;
        }

        // Prepare data
        $data = [
            'title'         => $this->input->post('title', TRUE),
            'sub_title'     => $this->input->post('sub_title', TRUE),
            'description'   => $this->input->post('description', FALSE),
            'status'        => (int)$this->input->post('status'),
            'display_order' => (int)$this->input->post('display_order')
        ];

        // Image upload fields
        $upload_fields = [
            'image_xxxl' => 'uploads/home/amenties/',
            'image_xxl'  => 'uploads/home/amenties/',
            'image_md'   => 'uploads/home/amenties/',
            'image_xs'   => 'uploads/home/amenties/'
        ];

        // Process images
        foreach ($upload_fields as $field => $relative_path) {

            // Keep old image during update
            $data[$field] = $existing[$field] ?? '';

            if (!empty($_FILES[$field]['name'])) {

                $upload_path = FCPATH . $relative_path;

                // Create directory if not exists
                if (!is_dir($upload_path)) {
                    if (!mkdir($upload_path, 0755, TRUE) && !is_dir($upload_path)) {
                        $this->session->set_flashdata(
                            'error',
                            'Unable to create upload directory.'
                        );

                        redirect('homeamenties');
                        return;
                    }
                }

                // Upload configuration
                $config = [
                    'upload_path'      => $upload_path,
                    'allowed_types'    => 'jpg|jpeg|png|webp',
                    'max_size'         => 5120,
                    'encrypt_name'     => TRUE,
                    'remove_spaces'    => TRUE,
                    'file_ext_tolower' => TRUE
                ];

                $this->upload->initialize($config, TRUE);

                if (!$this->upload->do_upload($field)) {

                    $error = $this->upload->display_errors('', '');

                    $this->session->set_flashdata('error', $error);

                    redirect('homeamenties');
                    return;
                }

                $upload_data = $this->upload->data();

                // Store relative path
                $data[$field] = $relative_path . $upload_data['file_name'];

                // Delete previous image
                if (!empty($existing[$field])) {

                    $old_file = FCPATH . $existing[$field];

                    if (is_file($old_file)) {
                        unlink($old_file);
                    }
                }
            }
        }

        // Insert or Update
        if (!empty($id)) {

            $this->db->where('id', (int)$id);
            $this->db->update('home_amenties_gallery', $data);

            $this->session->set_flashdata(
                'success',
                'Amenity updated successfully.'
            );

        } else {

            $this->db->insert('home_amenties_gallery', $data);

            $this->session->set_flashdata(
                'success',
                'Amenity added successfully.'
            );
        }

        redirect('homeamenties');
    }
}
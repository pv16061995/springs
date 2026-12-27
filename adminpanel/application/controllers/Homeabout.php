<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Homeabout extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('home_model');
        is_login();
    }

	public function index()
	{
        $data = array(
            'home_about' => $this->home_model->getHeroAboutById('1'),
        );
        $this->load->view('homeabout/add', $data);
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
                ->get('home_about_section')
                ->row_array();

            if (!$existing) {
                show_404();
                return;
            }
        }

        // Form validation
        $this->form_validation->set_rules(
            'main_heading',
            'Main Heading',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'sub_heading',
            'Sub Heading',
            'required'
        );

        $this->form_validation->set_rules(
            'button_text',
            'Button Text',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'button_link',
            'Button Link',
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

            redirect('homeabout');
            return;
        }

        // Prepare form data
        $data = [
            'main_heading' => $this->input->post('main_heading', FALSE),
            'sub_heading'  => $this->input->post('sub_heading', FALSE),
            'button_text'  => $this->input->post('button_text', TRUE),
            'button_link'  => $this->input->post('button_link', TRUE),
            'description'  => $this->input->post('description', FALSE),
            'sort_order'   => (int)$this->input->post('sort_order'),
            'status'       => (int)$this->input->post('status')
        ];

        // Image upload configuration
        $upload_fields = [
            'image' => 'uploads/home/',
            'slider_1_xxxl' => 'uploads/home/about/',
            'slider_1_xxl'  => 'uploads/home/about/',
            'slider_1_md'   => 'uploads/home/about/',
            'slider_1_xs'   => 'uploads/home/about/',
            'slider_2_xxxl' => 'uploads/home/about/',
            'slider_2_xxl'  => 'uploads/home/about/',
            'slider_2_md'   => 'uploads/home/about/',
            'slider_2_xs'   => 'uploads/home/about/'
        ];

        // Upload each image
        foreach ($upload_fields as $field => $relative_path) {

            // Preserve existing image during update
            $data[$field] = $existing[$field] ?? '';

            if (!empty($_FILES[$field]['name'])) {

                // Upload directory
                $upload_path = FCPATH . $relative_path;

                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0755, TRUE);
                }

                $config = [
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|webp|gif',
                    'max_size'      => 5120,
                    'encrypt_name'  => TRUE,
                    'remove_spaces' => TRUE,
                    'file_ext_tolower' => TRUE
                ];

                $this->upload->initialize($config, TRUE);

                if (!$this->upload->do_upload($field)) {

                    $error = $this->upload->display_errors('', '');

                    $this->session->set_flashdata('error', $error);

                    redirect('homeabout');
                    return;
                }

                $upload_data = $this->upload->data();

                // Save relative image path
                $data[$field] = $relative_path . $upload_data['file_name'];

                // Delete previous image after successful upload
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

            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->db->where('id', (int)$id);
            $this->db->update('home_about_section', $data);

            $this->session->set_flashdata(
                'success',
                'Home About Section updated successfully.'
            );

        } else {

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->db->insert('home_about_section', $data);

            $this->session->set_flashdata(
                'success',
                'Home About Section added successfully.'
            );
        }

        redirect('homeabout');
    }



}
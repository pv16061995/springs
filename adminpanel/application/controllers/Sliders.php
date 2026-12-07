<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sliders extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('sliders_model');
        is_login();
    }

	public function index()
	{
        $page = !empty($this->input->get('page')) ? $this->input->get('page') : '';
        $data = array();
        $data['sliders'] = $this->sliders_model->getList($page);
        $this->load->view('sliders/list', $data);
	}

    public function add() {
        $data = array();
        $this->load->view('sliders/add', $data);
    }

    public function edit($id) {
        $data = array(
            'slider' => $this->sliders_model->getSliderById($id),
        );
        $this->load->view('sliders/add', $data);
    }

    public function save()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $slider_id = (int) $this->input->post('slider_id');

        $page_name = trim($this->input->post('page_name', TRUE));

        // Redirect URL with page parameter
        $redirect_url = $slider_id
            ? 'sliders/edit/' . $slider_id . '?page=' . urlencode($page_name)
            : 'sliders/add?page=' . urlencode($page_name);

        // Validation
        $this->form_validation->set_rules(
            'page_name',
            'Page Name',
            'required|trim|max_length[255]'
        );

        $this->form_validation->set_rules(
            'tag_name',
            'Tag Name',
            'required|trim|max_length[255]'
        );

        $this->form_validation->set_rules(
            'title',
            'Title',
            'required|trim|max_length[255]'
        );

        $this->form_validation->set_rules(
            'sub_title',
            'Sub Title',
            'trim|max_length[255]'
        );

        $this->form_validation->set_rules(
            'description',
            'Description',
            'required'
        );

        if ($this->form_validation->run() === FALSE) {

            $this->session->set_flashdata(
                'error',
                strip_tags(validation_errors())
            );

            redirect($redirect_url);
            return;
        }

        // Get existing slider
        $existing_slider = NULL;

        if ($slider_id > 0) {

            $existing_slider = $this->db
                ->get_where('sliders', ['id' => $slider_id])
                ->row_array();

            if (!$existing_slider) {
                $this->session->set_flashdata(
                    'error',
                    'Slider record not found.'
                );

                redirect('sliders?page=' . urlencode($page_name));
                return;
            }
        }

        // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Image upload directory
        $upload_path = $root_path . 'uploads/sliders/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, TRUE);
        }

        if (!is_dir($upload_path) || !is_writable($upload_path)) {

            $this->session->set_flashdata(
                'error',
                'Slider upload directory is not writable.'
            );

            redirect($redirect_url);
            return;
        }

        // Image fields
        $image_fields = [
            'image_xxxl',
            'image_xxl',
            'image_md',
            'image_xs'
        ];

        $image_data = [];
        $uploaded_files = [];

        // Retain existing images
        foreach ($image_fields as $field) {

            $image_data[$field] = !empty($existing_slider[$field])
                ? $existing_slider[$field]
                : '';
        }

        // Upload images
        foreach ($image_fields as $field) {

            if (empty($_FILES[$field]['name'])) {

                // Require images for new records
                if (!$existing_slider) {

                    $this->session->set_flashdata(
                        'error',
                        'Please upload all four slider images.'
                    );

                    redirect($redirect_url);
                    return;
                }

                continue;
            }

            $config = [
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE,
                'remove_spaces' => TRUE
            ];

            $this->upload->initialize($config, TRUE);

            if (!$this->upload->do_upload($field)) {

                // Remove newly uploaded files if another upload fails
                foreach ($uploaded_files as $file) {

                    if (file_exists($upload_path . $file)) {
                        unlink($upload_path . $file);
                    }
                }

                $error = strip_tags(
                    $this->upload->display_errors('', '')
                );

                $this->session->set_flashdata(
                    'error',
                    $field . ': ' . $error
                );

                redirect($redirect_url);
                return;
            }

            $upload_data = $this->upload->data();

            $uploaded_files[] = $upload_data['file_name'];

            $image_data[$field] =
                'uploads/sliders/' . $upload_data['file_name'];
        }

        // Prepare database data
        $data = [
            'page_name'     => $page_name,
            'tag_name'      => trim($this->input->post('tag_name', TRUE)),
            'title'         => trim($this->input->post('title', TRUE)),
            'sub_title'     => trim($this->input->post('sub_title', TRUE)),
            'description'   => $this->input->post('description', FALSE),

            'image_xxxl'    => $image_data['image_xxxl'],
            'image_xxl'     => $image_data['image_xxl'],
            'image_md'      => $image_data['image_md'],
            'image_xs'      => $image_data['image_xs'],

            'status'        => (int) $this->input->post('status'),
            'display_order' => (int) $this->input->post('display_order')
        ];

        // Insert or Update
        if ($slider_id > 0) {

            $this->db->where('id', $slider_id);
            $result = $this->db->update('sliders', $data);

        } else {

            $result = $this->db->insert('sliders', $data);
        }

        if ($result) {

            // Delete replaced old images after successful DB update
            if ($existing_slider) {

                foreach ($image_fields as $field) {

                    $old_image = $existing_slider[$field] ?? '';

                    if (
                        !empty($old_image) &&
                        $old_image !== $image_data[$field]
                    ) {
                        $old_image_path = $root_path . $old_image;

                        if (is_file($old_image_path)) {
                            unlink($old_image_path);
                        }
                    }
                }
            }

            $this->session->set_flashdata(
                'success',
                $slider_id > 0
                    ? 'Slider updated successfully.'
                    : 'Slider added successfully.'
            );

            redirect('sliders?page=' . urlencode($page_name));

        } else {

            // Remove newly uploaded files if DB operation fails
            foreach ($uploaded_files as $file) {

                if (file_exists($upload_path . $file)) {
                    unlink($upload_path . $file);
                }
            }

            $this->session->set_flashdata(
                'error',
                'Unable to save slider. Please try again.'
            );

            redirect($redirect_url);
        }
    }

}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Philosophy extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('philosophy_model');
        is_login();
    }

	public function index()
	{
        $page = !empty($this->input->get('page')) ? $this->input->get('page') : '';
        $data = array();
        $data['philosophies_list'] = $this->philosophy_model->getPhilosophiesList($page);
        $this->load->view('philosophy/list', $data);
	}
   
    public function add() {
        $data = array();
        $this->load->view('philosophy/add', $data);
    }

    public function edit($id) {
        $data = array();
        $data['philosophy'] = $this->philosophy_model->getPhilosophyById($id);
        $this->load->view('philosophy/add', $data);
    }

    public function save()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $id = (int) $this->input->post('id');
        $page_name = $this->input->post('page_name', TRUE);

        $redirect_url = $id
            ? 'philosophy/edit/' . $id . '?page=' . urlencode($page_name)
            : 'philosophy/add?page=' . urlencode($page_name);


        // Validation
        $this->form_validation->set_rules(
            'page_name',
            'Page Name',
            'required|trim|max_length[255]'
        );

        $this->form_validation->set_rules(
            'short_name',
            'Short Name',
            'required|trim|max_length[100]'
        );

        $this->form_validation->set_rules(
            'heading',
            'Heading',
            'required|trim|max_length[255]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'error',
                strip_tags(validation_errors())
            );

            redirect($redirect_url);
            return;
        }
        // Get existing record
        $existing = null;

        if ($id > 0) {
            $existing = $this->db
                ->get_where('philosophies', ['id' => $id])
                ->row_array();

            if (!$existing) {
                $this->session->set_flashdata('error', 'Philosophy record not found.');
                redirect('philosophy?page=' . urlencode($page_name));
                return;
            }
        }

        // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Upload directory
        $upload_path = $root_path . 'uploads/about/philosophies/';
        // print_r($upload_path);die;

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        if (!is_dir($upload_path) || !is_writable($upload_path)) {
            $this->session->set_flashdata('error', 'Upload directory is not writable.');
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

        // Retain existing image paths
        foreach ($image_fields as $field) {
            $image_data[$field] = !empty($existing[$field])
                ? $existing[$field]
                : '';
        }

        // Upload images
        foreach ($image_fields as $field) {

            if (empty($_FILES[$field]['name'])) {

                // All images are mandatory for new records
                if (!$existing) {
                    $this->session->set_flashdata(
                        'error',
                        'Please upload all four images.'
                    );

                    redirect('philosophy/add?page=' . urlencode($page_name));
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

                // Remove files uploaded in this submission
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
                'uploads/about/philosophies/' . $upload_data['file_name'];
        }

        // Prepare database data
        $data = [
            'page_name'      => trim($this->input->post('page_name', TRUE)),
            'short_name'     => trim($this->input->post('short_name', TRUE)),
            'heading'        => trim($this->input->post('heading', TRUE)),
            'description'    => $this->input->post('description', FALSE) ?: '',

            'image_xxxl'     => $image_data['image_xxxl'],
            'image_xxl'      => $image_data['image_xxl'],
            'image_md'       => $image_data['image_md'],
            'image_xs'       => $image_data['image_xs'],

            'display_status' => (int) $this->input->post('display_status'),
            'display_order'  => (int) $this->input->post('display_order')
        ];

        // Insert or update
        if ($id > 0) {
            $this->db->where('id', $id);
            $result = $this->db->update('philosophies', $data);
        } else {
            $result = $this->db->insert('philosophies', $data);
        }

        if ($result) {

            // Delete old images after successful update
            if ($existing) {
                foreach ($image_fields as $field) {

                    $old_image = $existing[$field] ?? '';

                    if (
                        !empty($old_image) &&
                        $old_image !== $image_data[$field]
                    ) {
                        $old_image_path = $root_path . $old_image;

                        if (file_exists($old_image_path)) {
                            unlink($old_image_path);
                        }
                    }
                }
            }

            $this->session->set_flashdata(
                'success',
                $id > 0
                    ? 'Philosophy updated successfully.'
                    : 'Philosophy added successfully.'
            );

            redirect('philosophy?page=' . urlencode($page_name));

        } else {

            // Delete newly uploaded images if DB operation fails
            foreach ($uploaded_files as $file) {
                if (file_exists($upload_path . $file)) {
                    unlink($upload_path . $file);
                }
            }

            $this->session->set_flashdata(
                'error',
                'Unable to save philosophy. Please try again.'
            );

            redirect($redirect_url);
        }
    }

}
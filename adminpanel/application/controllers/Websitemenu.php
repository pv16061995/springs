<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Websitemenu extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('websitemenu_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['website_menus'] = $this->websitemenu_model->getList();
        $this->load->view('websitemenu/list', $data);
	}

    public function add() {
        $data = array();
        $this->load->view('websitemenu/add', $data);
    }

    public function edit($id) {
        $data = array(
            'website_menu' => $this->websitemenu_model->getById($id),
        );
        $this->load->view('websitemenu/add', $data);
    }

    public function save()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $menu_id = $this->input->post('website_menu_id');

        // Validate menu ID
        if (!empty($menu_id) && (!is_numeric($menu_id) || (int)$menu_id <= 0)) {
            show_404();
        }

        // Form validation
        $this->form_validation->set_rules('name', 'Menu Name', 'required|trim');
        $this->form_validation->set_rules('link', 'Menu Link', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($menu_id ? 'websitemenu/edit/' . $menu_id : 'websitemenu/add');
            return;
        }

        // Get existing menu
        $existing_menu = NULL;

        if (!empty($menu_id)) {
            $existing_menu = $this->db
                ->where('id', (int)$menu_id)
                ->get('website_menus')
                ->row_array();

            if (!$existing_menu) {
                show_404();
            }
        }

        // Upload directory outside adminpanel
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        $upload_path = $root_path . 'uploads' . DIRECTORY_SEPARATOR .
                       'menu' . DIRECTORY_SEPARATOR;
        if (!is_dir($upload_path)) {
            if (!mkdir($upload_path, 0755, TRUE) && !is_dir($upload_path)) {
                $this->session->set_flashdata('error', 'Unable to create upload directory.');
                redirect($menu_id ? 'websitemenu/edit/' . $menu_id : 'websitemenu/add');
                return;
            }
        }

        if (!is_writable($upload_path)) {
            $this->session->set_flashdata('error', 'Website menu upload directory is not writable.');
            redirect($menu_id ? 'websitemenu/edit/' . $menu_id : 'websitemenu/add');
            return;
        }
        // print_r($upload_path);die;

        // Image fields
        $image_fields = [
            'image_xxxl',
            'image_xxl',
            'image_md',
            'image_xs'
        ];

        $data = [
            'name'       => $this->input->post('name', TRUE),
            'link'       => $this->input->post('link', TRUE),
            'status'     => (int)$this->input->post('status'),
            'sort_order' => (int)$this->input->post('sort_order')
        ];

        $newly_uploaded_files = [];
        $old_images = [];

        // Upload images
        foreach ($image_fields as $field) {

            $old_image = !empty($existing_menu[$field])
                ? $existing_menu[$field]
                : '';

            // Retain old image if no new file selected
            $data[$field] = $old_image;

            if (!empty($_FILES[$field]['name'])) {

                $config = [
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|webp',
                    'max_size'      => 2048,
                    'encrypt_name'  => TRUE
                ];

                $this->upload->initialize($config, TRUE);

                if (!$this->upload->do_upload($field)) {

                    // Remove files already uploaded in this request
                    foreach ($newly_uploaded_files as $file) {
                        if (is_file($file)) {
                            unlink($file);
                        }
                    }

                    $this->session->set_flashdata(
                        'error',
                        strip_tags($this->upload->display_errors())
                    );

                    redirect($menu_id ? 'websitemenu/edit/' . $menu_id : 'websitemenu/add');
                    return;
                }

                $upload_data = $this->upload->data();

                $data[$field] = 'uploads/menu/' . $upload_data['file_name'];

                $newly_uploaded_files[] = $upload_path . $upload_data['file_name'];

                if (!empty($old_image)) {
                    $old_images[] = $old_image;
                }
            }
        }

        // Insert or Update
        if (!empty($menu_id)) {

            $this->db->where('id', (int)$menu_id);
            $success = $this->db->update('website_menus', $data);

            if ($success) {

                // Delete replaced images after successful update
                foreach ($old_images as $old_image) {

                    $old_file = $root_path . $old_image;

                    if (is_file($old_file)) {
                        unlink($old_file);
                    }
                }

                $this->session->set_flashdata(
                    'success',
                    'Website menu updated successfully.'
                );

            } else {

                // Remove newly uploaded files if update fails
                foreach ($newly_uploaded_files as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }

                $this->session->set_flashdata(
                    'error',
                    'Unable to update website menu.'
                );
            }

        } else {

            $success = $this->db->insert('website_menus', $data);

            if ($success) {

                $this->session->set_flashdata(
                    'success',
                    'Website menu added successfully.'
                );

            } else {

                foreach ($newly_uploaded_files as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }

                $this->session->set_flashdata(
                    'error',
                    'Unable to save website menu.'
                );
            }
        }

        redirect('websitemenu');
    }
}
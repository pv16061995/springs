<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statistics extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('statistics_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['statistics_list'] = $this->statistics_model->getList();
        $this->load->view('statistics/list', $data);
	}
   
    public function add() {
        $data = array();
        $this->load->view('statistics/add', $data);
    }

    public function edit($id) {
        $data = array(
            'statistic' => $this->statistics_model->getById($id),
        );
        $this->load->view('statistics/add', $data);
    }

    public function save()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $statistic_id = (int) $this->input->post('statistic_id');

        // Validate form fields
        $this->form_validation->set_rules(
            'name',
            'Name',
            'required|trim|max_length[255]'
        );

        $this->form_validation->set_rules(
            'count',
            'Count',
            'required|trim|max_length[100]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'error',
                strip_tags(validation_errors())
            );

            redirect($statistic_id ? 'statistics/edit/' . $statistic_id : 'statistics/add');
            return;
        }

        // Fetch existing record for edit
        $existing_statistic = null;

        if ($statistic_id > 0) {
            $existing_statistic = $this->db
                ->get_where('home_statistics', ['id' => $statistic_id])
                ->row_array();

            if (!$existing_statistic) {
                $this->session->set_flashdata('error', 'Statistics record not found.');
                redirect('statistics');
                return;
            }
        }

        // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Upload directory
        $upload_path = $root_path . 'uploads/home/statistics/';
        // print_r($upload_path);die;
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        if (!is_dir($upload_path) || !is_writable($upload_path)) {
            $this->session->set_flashdata(
                'error',
                'Upload directory is not writable: ' . $upload_path
            );

            redirect($statistic_id ? 'statistics/edit/' . $statistic_id : 'statistics/add');
            return;
        }

        // Image fields
        $image_fields = [
            'image_xs',
            'image_md',
            'image_xxl',
            'image_xxxl'
        ];

        $uploaded_files = [];

        // Default image values: retain old images when editing
        $image_data = [];

        foreach ($image_fields as $field) {
            $image_data[$field] = !empty($existing_statistic[$field])
                ? $existing_statistic[$field]
                : '';
        }

        // Upload images
        foreach ($image_fields as $field) {

            if (
                empty($_FILES[$field]['name']) ||
                !isset($_FILES[$field]['name'])
            ) {
                continue;
            }

            $config = [
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE,
                'remove_spaces' => TRUE
            ];

            $this->upload->initialize($config);

            if (!$this->upload->do_upload($field)) {

                // Remove files already uploaded during this submission
                foreach ($uploaded_files as $file) {
                    if (file_exists($upload_path . $file)) {
                        unlink($upload_path . $file);
                    }
                }

                $error = strip_tags($this->upload->display_errors('', ''));

                $this->session->set_flashdata('error', $field . ': ' . $error);

                redirect($statistic_id ? 'statistics/edit/' . $statistic_id : 'statistics/add');
                return;
            }

            $upload_data = $this->upload->data();

            $uploaded_files[] = $upload_data['file_name'];

            $image_data[$field] = 'uploads/home/statistics/' . $upload_data['file_name'];
        }

        // Prepare database data
        $data = [
            'name'        => trim($this->input->post('name', TRUE)),
            'count'       => trim($this->input->post('count', TRUE)),
            'video_link'  => trim($this->input->post('video_link', TRUE)),
            'p_start'     => trim($this->input->post('p_start', TRUE)),
            'sort_order'  => (int) $this->input->post('sort_order'),
            'status'      => (int) $this->input->post('status'),

            'image_xs'    => $image_data['image_xs'],
            'image_md'    => $image_data['image_md'],
            'image_xxl'   => $image_data['image_xxl'],
            'image_xxxl'  => $image_data['image_xxxl']
        ];

        // Insert or update
        if ($statistic_id > 0) {

            $this->db->where('id', $statistic_id);
            $result = $this->db->update('home_statistics', $data);

        } else {

            $result = $this->db->insert('home_statistics', $data);
        }

        if ($result) {

            // Delete replaced old images after successful database update
            if ($existing_statistic) {

                foreach ($image_fields as $field) {

                    $old_image = $existing_statistic[$field] ?? '';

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
                $statistic_id > 0
                    ? 'Statistics updated successfully.'
                    : 'Statistics added successfully.'
            );

            redirect('statistics');

        } else {

            // Remove newly uploaded files if database operation fails
            foreach ($uploaded_files as $file) {
                if (file_exists($upload_path . $file)) {
                    unlink($upload_path . $file);
                }
            }

            $this->session->set_flashdata(
                'error',
                'Unable to save statistics. Please try again.'
            );

            redirect($statistic_id ? 'statistics/edit/' . $statistic_id : 'statistics/add');
        }
    }
}
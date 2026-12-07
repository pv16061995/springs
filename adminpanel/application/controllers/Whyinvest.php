<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whyinvest extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('invest_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['why_invest'] = $this->invest_model->getWhyInvest();
        $this->load->view('why_invest/list', $data);
	}

    public function add() {
        $data = array();
        $this->load->view('why_invest/add', $data);
    }

    public function edit($id) {
        $data = array(
            'why_invest' => $this->invest_model->getWhyInvestById($id),
        );
        $this->load->view('why_invest/add', $data);
    }

    public function save()
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $id = (int) $this->input->post('why_invest_id');

        // Validation
        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('subtitle', 'Subtitle', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required|trim');
        $this->form_validation->set_rules('button_title', 'Button Title', 'required|trim');
        $this->form_validation->set_rules('link', 'Link', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($id ? 'why_invest/edit/' . $id : 'why_invest/add');
            return;
        }

        // Fetch existing record
        $existing = [];

        if ($id > 0) {
            $existing = $this->db
                ->get_where('why_invest', ['id' => $id])
                ->row_array();

            if (empty($existing)) {
                show_404();
            }
        }

        // Upload directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;
        $upload_path = $root_path . 'uploads' . DIRECTORY_SEPARATOR . 'investor_guide' . DIRECTORY_SEPARATOR;

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        if (!is_dir($upload_path) || !is_writable($upload_path)) {
            $this->session->set_flashdata('error', 'Upload directory is not writable.');
            redirect($id ? 'why_invest/edit/' . $id : 'why_invest/add');
            return;
        }

        $uploaded_files = [];
        $old_files = [];

        $image_fields = ['image_1', 'image_2'];

        foreach ($image_fields as $field) {

            $uploaded_files[$field] = !empty($existing[$field])
                ? $existing[$field]
                : '';

            if (!empty($_FILES[$field]['name'])) {

                $config = [
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|webp',
                    'max_size'      => 4096,
                    'encrypt_name'  => TRUE,
                ];

                $this->upload->initialize($config);

                if (!$this->upload->do_upload($field)) {

                    // Remove files uploaded earlier in this request
                    foreach ($old_files as $file) {
                        $old_path = $root_path . $file;
                        if (is_file($old_path)) {
                            unlink($old_path);
                        }
                    }

                    $this->session->set_flashdata(
                        'error',
                        strip_tags($this->upload->display_errors())
                    );

                    redirect($id ? 'whyinvest/edit/' . $id : 'whyinvest/add');
                    return;
                }

                $upload_data = $this->upload->data();

                $uploaded_files[$field] = 'uploads/investor_guide/' . $upload_data['file_name'];

                // Track new files for cleanup if DB operation fails
                $old_files[] = $uploaded_files[$field];
            }
        }

        // Required images for new records
        if ($id == 0 && (empty($uploaded_files['image_1']) || empty($uploaded_files['image_2']))) {

            foreach ($old_files as $file) {
                $path = $root_path . $file;
                if (is_file($path)) {
                    unlink($path);
                }
            }

            $this->session->set_flashdata('error', 'Please upload both images.');
            redirect('whyinvest/add');
            return;
        }

        // Prepare database data
        $data = [
            'title'        => $this->input->post('title', TRUE),
            'subtitle'     => $this->input->post('subtitle', TRUE),
            'description'  => $this->input->post('description', TRUE),
            'button_title' => $this->input->post('button_title', TRUE),
            'link'         => $this->input->post('link', TRUE),
            'image_1'      => $uploaded_files['image_1'],
            'image_2'      => $uploaded_files['image_2'],
            'sort_order'   => (int) $this->input->post('sort_order'),
            'status'       => (int) $this->input->post('status'),
        ];

        // Insert or update
        if ($id > 0) {
            $success = $this->db->where('id', $id)->update('why_invest', $data);
        } else {
            $success = $this->db->insert('why_invest', $data);
        }

        if (!$success) {

            // Clean newly uploaded files
            foreach ($old_files as $file) {
                $path = $root_path . $file;
                if (is_file($path)) {
                    unlink($path);
                }
            }

            $this->session->set_flashdata('error', 'Unable to save Why Invest details.');
            redirect($id ? 'whyinvest/edit/' . $id : 'whyinvest/add');
            return;
        }

        // Delete replaced old images after successful update
        if ($id > 0) {
            foreach ($image_fields as $field) {

                if (
                    !empty($existing[$field]) &&
                    $existing[$field] !== $uploaded_files[$field]
                ) {
                    $old_path = $root_path . $existing[$field];

                    if (is_file($old_path)) {
                        unlink($old_path);
                    }
                }
            }
        }

        $this->session->set_flashdata('success', $id
            ? 'Why Invest details updated successfully.'
            : 'Why Invest details added successfully.'
        );

        redirect('whyinvest');
    }
}
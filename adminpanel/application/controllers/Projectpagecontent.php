<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projectpagecontent extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['projects'] = $this->project_model->getProjectPageContent();
        $this->load->view('projectpagecontent/list', $data);
	}

    public function add() {
        $data = array('projects' => $this->project_model->getProjects());
        $this->load->view('projectpagecontent/add', $data);
    }

    public function edit($id) {
        $data = array(
            'projects' => $this->project_model->getProjects(),
            'page_content' => $this->project_model->getProjectPageContentById($id),
        );
        $this->load->view('projectpagecontent/add', $data);
    }

    public function save()
    {
        $page_content_id = (int) $this->input->post('page_content_id');
        $project_id = (int) $this->input->post('project_id');

        $redirect_url = $page_content_id
            ? 'projectpagecontent/edit/' . $page_content_id
            : 'projectpagecontent/add';

        // Validate project
        if ($project_id <= 0) {
            $this->session->set_flashdata('error', 'Please select a project.');
            redirect($redirect_url);
            return;
        }

        $project = $this->db->get_where('projects', [
            'id' => $project_id
        ])->row_array();

        if (!$project) {
            $this->session->set_flashdata('error', 'Selected project not found.');
            redirect($redirect_url);
            return;
        }

        // Check existing record for edit
        $old_record = [];

        if ($page_content_id > 0) {
            $old_record = $this->db->get_where('project_page_content', [
                'id' => $page_content_id
            ])->row_array();

            if (empty($old_record)) {
                $this->session->set_flashdata('error', 'Page content not found.');
                redirect('projectpagecontent');
                return;
            }
        }

        // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Upload directory
        $upload_path = $root_path . 'uploads/projects/';

        if (!is_dir($upload_path)) {
            if (!mkdir($upload_path, 0755, true) && !is_dir($upload_path)) {
                $this->session->set_flashdata('error', 'Unable to create upload directory.');
                redirect($redirect_url);
                return;
            }
        }

        if (!is_writable($upload_path)) {
            $this->session->set_flashdata('error', 'Upload directory is not writable.');
            redirect($redirect_url);
            return;
        }

        /*
         * File fields and their allowed types.
         */
        $file_fields = [
            'brochure_file' => 'pdf',
            'location_map_image' => 'jpg|jpeg|png|webp',
            'plot_image_xs' => 'jpg|jpeg|png|webp',
            'plot_image_md' => 'jpg|jpeg|png|webp',
            'plot_image_xxl' => 'jpg|jpeg|png|webp',
            'plot_image_xxxl' => 'jpg|jpeg|png|webp'
        ];

        $uploaded_files = [];
        $new_file_paths = [];
        $old_file_paths = [];

        /*
         * Upload files.
         */
        foreach ($file_fields as $field => $allowed_types) {

            // Retain existing file during edit
            $uploaded_files[$field] = !empty($old_record[$field])
                ? $old_record[$field]
                : NULL;

            if (
                !isset($_FILES[$field]) ||
                empty($_FILES[$field]['name'])
            ) {
                continue;
            }

            $config = [
                'upload_path'   => $upload_path,
                'allowed_types' => $allowed_types,
                'max_size'      => ($field === 'brochure_file') ? 10240 : 5120,
                'encrypt_name'  => TRUE,
                'remove_spaces' => TRUE,
                'detect_mime'   => TRUE,
                'mod_mime_fix'  => TRUE
            ];

            $this->upload->initialize($config, TRUE);

            if (!$this->upload->do_upload($field)) {

                $error = strip_tags($this->upload->display_errors());

                // Remove files uploaded earlier in this request
                foreach ($new_file_paths as $new_file) {
                    if (is_file($new_file)) {
                        unlink($new_file);
                    }
                }

                $this->session->set_flashdata('error', $field . ': ' . $error);
                redirect($redirect_url);
                return;
            }

            $upload_data = $this->upload->data();

            $relative_path = 'uploads/projects/' . $upload_data['file_name'];

            $uploaded_files[$field] = $relative_path;

            $new_file_paths[] = $upload_path . $upload_data['file_name'];

            // Remember old file for deletion after successful DB update
            if (!empty($old_record[$field])) {
                $old_file_paths[] = $old_record[$field];
            }
        }

        /*
         * Prepare database data.
         */
        $data = [
            'project_id'             => $project_id,

            // Hero Section
            'hero_eyebrow'           => $this->input->post('hero_eyebrow', TRUE),
            'hero_title'              => $this->input->post('hero_title', TRUE),
            'hero_subtitle'           => $this->input->post('hero_subtitle', TRUE),
            'hero_location'           => $this->input->post('hero_location', TRUE),
            'hero_nearby_location'    => $this->input->post('hero_nearby_location', TRUE),
            'hero_plot_size'          => $this->input->post('hero_plot_size', TRUE),
            'hero_bg_class'           => $this->input->post('hero_bg_class', TRUE),

            // Brochure
            'brochure_file'           => $uploaded_files['brochure_file'],

            // About Section
            'about_title'             => $this->input->post('about_title', TRUE),
            'about_subtitle'          => $this->input->post('about_subtitle', TRUE),
            'about_description'       => $this->input->post('about_description', TRUE),

            // Location Section
            'location_title'          => $this->input->post('location_title', TRUE),
            'location_subtitle'       => $this->input->post('location_subtitle', TRUE),
            'location_description'    => $this->input->post('location_description', TRUE),
            'location_map_image'      => $uploaded_files['location_map_image'],
            'location_map_link'       => $this->input->post('location_map_link', TRUE),
            'location_button_text'    => $this->input->post('location_button_text', TRUE),

            // Plot Section
            'plot_title'              => $this->input->post('plot_title', TRUE),
            'plot_subtitle'           => $this->input->post('plot_subtitle', TRUE),
            'plot_note'               => $this->input->post('plot_note', TRUE),
            'plot_button_text'        => $this->input->post('plot_button_text', TRUE),

            // Plot Images
            'plot_image_xs'           => $uploaded_files['plot_image_xs'],
            'plot_image_md'           => $uploaded_files['plot_image_md'],
            'plot_image_xxl'          => $uploaded_files['plot_image_xxl'],
            'plot_image_xxxl'         => $uploaded_files['plot_image_xxxl'],

            // Gallery Section
            'gallery_title'           => $this->input->post('gallery_title', TRUE),
            'gallery_subtitle'        => $this->input->post('gallery_subtitle', TRUE),
            'gallery_button_text'     => $this->input->post('gallery_button_text', TRUE),
            'gallery_button_link'     => $this->input->post('gallery_button_link', TRUE),

            // CTA Section
            'cta_title'               => $this->input->post('cta_title', TRUE),
            'cta_description'         => $this->input->post('cta_description', TRUE),

            // Status
            'status'                  => ($this->input->post('status') === '0') ? 0 : 1
        ];

        /*
         * Insert / Update
         */
        if ($page_content_id > 0) {

            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->db->where('id', $page_content_id);
            $result = $this->db->update('project_page_content', $data);

        } else {

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');

            $result = $this->db->insert('project_page_content', $data);
        }

        /*
         * Database operation successful.
         */
        if ($result) {

            // Delete replaced old files only after successful database update
            foreach ($old_file_paths as $old_file) {

                $old_path = $root_path . ltrim($old_file, '/\\');

                $real_upload_path = realpath($upload_path);
                $real_old_path = realpath($old_path);

                if (
                    $real_upload_path &&
                    $real_old_path &&
                    strpos(
                        $real_old_path,
                        $real_upload_path . DIRECTORY_SEPARATOR
                    ) === 0 &&
                    is_file($real_old_path)
                ) {
                    unlink($real_old_path);
                }
            }

            $this->session->set_flashdata(
                'success',
                $page_content_id
                    ? 'Project page content updated successfully.'
                    : 'Project page content added successfully.'
            );

            redirect('projectpagecontent');

        } else {

            // Remove newly uploaded files if database operation failed
            foreach ($new_file_paths as $new_file) {
                if (is_file($new_file)) {
                    unlink($new_file);
                }
            }

            $this->session->set_flashdata(
                'error',
                'Unable to save project page content.'
            );

            redirect($redirect_url);
        }
    }
}
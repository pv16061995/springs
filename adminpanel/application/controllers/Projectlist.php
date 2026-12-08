<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projectlist extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['projects'] = $this->project_model->getProjects();
        $this->load->view('project/list', $data);
	}

    public function add() {
        $data = array();
        $this->load->view('project/add', $data);
    }

    public function edit($id) {
        $data = array(
            'project' => $this->project_model->getProjectById($id),
        );
        $this->load->view('project/add', $data);
    }


    public function save()
    {
        if ($this->input->method() !== 'post') {
            redirect('projectlist');
            return;
        }

        $project_id = $this->input->post('project_id');

        // -------------------------------
        // Form Validation
        // -------------------------------

        $this->form_validation->set_rules(
            'project_name',
            'Project Name',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'project_category',
            'Project Category',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'project_status',
            'Project Status',
            'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect(
                !empty($project_id)
                    ? 'projectlist/edit/' . $project_id
                    : 'projectlist/add'
            );
            return;
        }

        // -------------------------------
        // Get Existing Project
        // -------------------------------

        $existing_project = [];

        if (!empty($project_id)) {

            $existing_project = $this->db
                ->get_where('projects', ['id' => $project_id])
                ->row_array();

            if (empty($existing_project)) {

                $this->session->set_flashdata(
                    'error',
                    'Project not found.'
                );

                redirect('project');
                return;
            }
        }

        // -------------------------------
        // Generate Unique Slug
        // -------------------------------

        $project_name = trim(
            $this->input->post('project_name', TRUE)
        );

        $slug = trim($this->input->post('slug', TRUE));

        if (empty($slug)) {
            $slug = url_title($project_name, '-', TRUE);
        } else {
            $slug = url_title($slug, '-', TRUE);
        }

        $base_slug = $slug;
        $counter = 1;

        while (TRUE) {

            $this->db->where('slug', $slug);

            if (!empty($project_id)) {
                $this->db->where('id !=', $project_id);
            }

            $slug_exists = $this->db
                ->count_all_results('projects');

            if ($slug_exists == 0) {
                break;
            }

            $slug = $base_slug . '-' . $counter;
            $counter++;
        }

        // -------------------------------
        // Image Upload Configuration
        // -------------------------------

        // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Image upload directory
        $upload_path = $root_path . 'uploads/projects/';

        // Create directory if it does not exist
        if (!is_dir($upload_path)) {

            if (!mkdir($upload_path, 0755, TRUE) && !is_dir($upload_path)) {

                $this->session->set_flashdata(
                    'error',
                    'Unable to create project upload directory.'
                );

                redirect(
                    !empty($project_id)
                        ? 'project/edit/' . $project_id
                        : 'project/add'
                );
                return;
            }
        }

        $image_fields = [
            'image_xs',
            'image_md',
            'image_xxl',
            'image_xxxl'
        ];

        $uploaded_images = [];

        $newly_uploaded_files = [];

        $this->load->library('upload');

        foreach ($image_fields as $field) {

            // Keep existing image during edit
            $uploaded_images[$field] = !empty($existing_project[$field])
                ? $existing_project[$field]
                : NULL;

            if (!empty($_FILES[$field]['name'])) {

                $config = [];

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png|webp';
                $config['max_size']      = 5120;
                $config['encrypt_name']  = TRUE;
                $config['remove_spaces'] = TRUE;

                $this->upload->initialize($config, TRUE);

                if ($this->upload->do_upload($field)) {

                    $upload_data = $this->upload->data();

                    // Relative path for database
                    $uploaded_images[$field] =
                        'uploads/projects/' . $upload_data['file_name'];

                    $newly_uploaded_files[] =
                        $upload_data['full_path'];

                } else {

                    // Remove files uploaded earlier in this request
                    foreach ($newly_uploaded_files as $file) {
                        if (file_exists($file)) {
                            unlink($file);
                        }
                    }

                    $this->session->set_flashdata(
                        'error',
                        $this->upload->display_errors('', '')
                    );

                    redirect(
                        !empty($project_id)
                            ? 'project/edit/' . $project_id
                            : 'project/add'
                    );
                    return;
                }
            }
        }

        // -------------------------------
        // Prepare Project Data
        // -------------------------------

        $data = [

            'project_name'      => $project_name,

            'project_category'  => $this->input->post(
                'project_category',
                TRUE
            ),

            'project_status'    => $this->input->post(
                'project_status',
                TRUE
            ),

            'short_description' => $this->input->post(
                'short_description',
                FALSE
            ),

            'image_xs'          => $uploaded_images['image_xs'],

            'image_md'          => $uploaded_images['image_md'],

            'image_xxl'         => $uploaded_images['image_xxl'],

            'image_xxxl'        => $uploaded_images['image_xxxl'],

            'slug'              => $slug,

            'sort_order'        => max(
                0,
                (int) $this->input->post('sort_order')
            ),

            'display_status'    => (int) $this->input->post(
                'display_status'
            )
        ];

        // -------------------------------
        // Insert / Update Project
        // -------------------------------

        if (!empty($project_id)) {

            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->db->where('id', $project_id);
            $success = $this->db->update('projects', $data);

            $message = 'Project updated successfully.';

        } else {

            $data['created_at'] = date('Y-m-d H:i:s');

            $success = $this->db->insert('projects', $data);

            $message = 'Project added successfully.';
        }

        // -------------------------------
        // Database Result
        // -------------------------------

        if ($success) {

            // Delete replaced old images after successful update
            if (!empty($project_id)) {

                foreach ($image_fields as $field) {

                    $old_image = $existing_project[$field] ?? NULL;

                    if (
                        !empty($old_image) &&
                        $old_image !== $uploaded_images[$field]
                    ) {
                        $old_file = $root_path . $old_image;

                        // Delete only files inside project upload directory
                        $real_old_file = realpath($old_file);
                        $real_upload_path = realpath($upload_path);

                        if (
                            $real_old_file &&
                            $real_upload_path &&
                            strpos(
                                $real_old_file,
                                $real_upload_path . DIRECTORY_SEPARATOR
                            ) === 0 &&
                            is_file($real_old_file)
                        ) {
                            unlink($real_old_file);
                        }
                    }
                }
            }

            $this->session->set_flashdata(
                'success',
                $message
            );

        } else {

            // Remove newly uploaded files if database operation fails
            foreach ($newly_uploaded_files as $file) {

                if (file_exists($file)) {
                    unlink($file);
                }
            }

            $this->session->set_flashdata(
                'error',
                'Something went wrong while saving project.'
            );
        }

        redirect('projectlist');
    }

}
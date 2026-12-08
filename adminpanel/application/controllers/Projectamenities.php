<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projectamenities extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['projects'] = $this->project_model->getProjectAmenities();
        $this->load->view('projectamenities/list', $data);
	}

    public function add() {
        $data = array('projects' => $this->project_model->getProjects());
        $this->load->view('projectamenities/add', $data);
    }

    public function edit($id) {
        $data = array(
            'projects' => $this->project_model->getProjects(),
            'amenity' => $this->project_model->getProjectAmenitiesById($id),
        );
        $this->load->view('projectamenities/add', $data);
    }
    
    public function save()
    {
        if ($this->input->method() !== 'post') {
            redirect('projectamenities');
            return;
        }

        $amenity_id = $this->input->post('amenity_id');

        // -------------------------------
        // Form Validation
        // -------------------------------

        $this->form_validation->set_rules(
            'project_id',
            'Project',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'title',
            'Amenity Title',
            'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect(
                !empty($amenity_id)
                    ? 'projectamenities/edit/' . $amenity_id
                    : 'projectamenities/add'
            );

            return;
        }

        // -------------------------------
        // Validate Project
        // -------------------------------

        $project_id = (int) $this->input->post('project_id');

        $project = $this->db
            ->get_where('projects', ['id' => $project_id])
            ->row_array();

        if (empty($project)) {

            $this->session->set_flashdata(
                'error',
                'Selected project not found.'
            );

            redirect('projectamenities');
            return;
        }

        // -------------------------------
        // Get Existing Amenity
        // -------------------------------

        $existing_amenity = [];

        if (!empty($amenity_id)) {

            $existing_amenity = $this->db
                ->get_where('project_amenities', [
                    'id' => $amenity_id
                ])
                ->row_array();

            if (empty($existing_amenity)) {

                $this->session->set_flashdata(
                    'error',
                    'Amenity not found.'
                );

                redirect('projectamenities');
                return;
            }
        }

        // -------------------------------
        // Image Upload Path
        // -------------------------------

        // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Image upload directory
        $upload_path = $root_path . 'uploads/projects/';

        // Create directory if not exists
        if (!is_dir($upload_path)) {

            if (!mkdir($upload_path, 0755, TRUE) && !is_dir($upload_path)) {

                $this->session->set_flashdata(
                    'error',
                    'Unable to create amenity upload directory.'
                );

                redirect(
                    !empty($amenity_id)
                        ? 'projectamenities/edit/' . $amenity_id
                        : 'projectamenities/add'
                );

                return;
            }
        }

        // -------------------------------
        // Upload Images
        // -------------------------------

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
            $uploaded_images[$field] = !empty($existing_amenity[$field])
                ? $existing_amenity[$field]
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

                    // Relative path stored in database
                    $uploaded_images[$field] =
                        'uploads/projects/' . $upload_data['file_name'];

                    $newly_uploaded_files[] =
                        $upload_data['full_path'];

                } else {

                    // Remove previously uploaded files if another upload fails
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
                        !empty($amenity_id)
                            ? 'projectamenities/edit/' . $amenity_id
                            : 'projectamenities/add'
                    );

                    return;
                }
            }
        }

        // -------------------------------
        // Prepare Amenity Data
        // -------------------------------

        $data = [

            'project_id' => $project_id,

            'title' => $this->input->post('title', TRUE),

            'image_xs' => $uploaded_images['image_xs'],

            'image_md' => $uploaded_images['image_md'],

            'image_xxl' => $uploaded_images['image_xxl'],

            'image_xxxl' => $uploaded_images['image_xxxl'],

            'sort_order' => max(
                0,
                (int) $this->input->post('sort_order')
            ),

            'status' => (int) $this->input->post('status')
        ];

        // -------------------------------
        // Insert / Update
        // -------------------------------

        if (!empty($amenity_id)) {

            $this->db->where('id', $amenity_id);

            $success = $this->db->update(
                'project_amenities',
                $data
            );

            $message = 'Amenity updated successfully.';

        } else {

            $success = $this->db->insert(
                'project_amenities',
                $data
            );

            $message = 'Amenity added successfully.';
        }

        // -------------------------------
        // Database Result
        // -------------------------------

        if ($success) {

            // Delete replaced old images after successful update
            if (!empty($amenity_id)) {

                foreach ($image_fields as $field) {

                    $old_image = $existing_amenity[$field] ?? NULL;

                    if (
                        !empty($old_image) &&
                        $old_image !== $uploaded_images[$field]
                    ) {

                        $old_file = $root_path . $old_image;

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
                'Something went wrong while saving amenity.'
            );
        }

        redirect('projectamenities');
    }

}
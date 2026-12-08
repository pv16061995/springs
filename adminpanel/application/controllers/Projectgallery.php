<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projectgallery extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['projects'] = $this->project_model->getProjectGallery();
        $this->load->view('projectgallery/list', $data);
	}

    public function add() {
        $data = array('projects' => $this->project_model->getProjects());
        $this->load->view('projectgallery/add', $data);
    }

    public function edit($id) {
        $data = array(
            'projects' => $this->project_model->getProjects(),
            'gallery' => $this->project_model->getProjectGalleryById($id),
        );
        $this->load->view('projectgallery/add', $data);
    }

    public function save()
    {
        $gallery_id = (int) $this->input->post('gallery_id');
        $project_id = (int) $this->input->post('project_id');

        // Validate project
        if (empty($project_id)) {
            $this->session->set_flashdata('error', 'Please select a project.');
            redirect($gallery_id
                ? 'projectgallery/edit/' . $gallery_id
                : 'projectgallery/add');
            return;
        }

        $project = $this->db->get_where('projects', [
            'id' => $project_id
        ])->row_array();

        if (!$project) {
            $this->session->set_flashdata('error', 'Selected project does not exist.');
            redirect('projectgallery');
            return;
        }

        // Check existing gallery record for edit
        $old_record = null;

        if ($gallery_id > 0) {
            $old_record = $this->db->get_where('project_gallery', [
                'id' => $gallery_id
            ])->row_array();

            if (!$old_record) {
                $this->session->set_flashdata('error', 'Gallery record not found.');
                redirect('projectgallery');
                return;
            }
        }

        // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Image upload directory
        $upload_path = $root_path . 'uploads/projects/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $image_path = $old_record['image'] ?? '';
        $new_uploaded_file = '';

        // Upload image if selected
        if (!empty($_FILES['image']['name'])) {

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 5120; // 5 MB
            $config['encrypt_name']  = TRUE;
            $config['remove_spaces'] = TRUE;

            $this->upload->initialize($config, TRUE);

            if (!$this->upload->do_upload('image')) {

                $error = strip_tags($this->upload->display_errors());

                $this->session->set_flashdata('error', $error);

                redirect($gallery_id
                    ? 'projectgallery/edit/' . $gallery_id
                    : 'projectgallery/add');

                return;
            }

            $upload_data = $this->upload->data();

            $new_uploaded_file = $upload_data['file_name'];

            // Store relative path in database
            $image_path = 'uploads/projects/' . $new_uploaded_file;
        }

        // Image is required when adding a new gallery record
        if (empty($image_path)) {
            $this->session->set_flashdata('error', 'Please upload a gallery image.');
            redirect('projectgallery/add');
            return;
        }

        // Prepare database data
        $data = [
            'project_id' => $project_id,
            'image'      => $image_path,
            'alt_text'   => trim($this->input->post('alt_text', TRUE)),
            'sort_order' => (int) $this->input->post('sort_order'),
            'status'     => (int) $this->input->post('status')
        ];

        // Allow only status 0 or 1
        $data['status'] = ($data['status'] === 0) ? 0 : 1;

        if ($gallery_id > 0) {

            // Update gallery record
            $this->db->where('id', $gallery_id);
            $updated = $this->db->update('project_gallery', $data);

            if ($updated) {

                // Delete old image only after successful database update
                if (
                    !empty($new_uploaded_file) &&
                    !empty($old_record['image'])
                ) {
                    $old_image_file = $root_path . $old_record['image'];

                    $real_upload_path = realpath($upload_path);
                    $real_old_image = realpath($old_image_file);

                    // Ensure old image belongs to the gallery upload directory
                    if (
                        $real_upload_path &&
                        $real_old_image &&
                        strpos(
                            $real_old_image,
                            $real_upload_path . DIRECTORY_SEPARATOR
                        ) === 0 &&
                        is_file($real_old_image)
                    ) {
                        unlink($real_old_image);
                    }
                }

                $this->session->set_flashdata('success', 'Gallery image updated successfully.');
                redirect('projectgallery');

            } else {

                // Remove newly uploaded image if database update fails
                if (!empty($new_uploaded_file)) {
                    $new_file_path = $upload_path . $new_uploaded_file;

                    if (is_file($new_file_path)) {
                        unlink($new_file_path);
                    }
                }

                $this->session->set_flashdata('error', 'Unable to update gallery image.');
                redirect('projectgallery/edit/' . $gallery_id);
            }

        } else {

            // Insert new gallery record
            $inserted = $this->db->insert('project_gallery', $data);

            if ($inserted) {

                $this->session->set_flashdata('success', 'Gallery image added successfully.');
                redirect('projectgallery');

            } else {

                // Remove uploaded image if database insert fails
                if (!empty($new_uploaded_file)) {
                    $new_file_path = $upload_path . $new_uploaded_file;

                    if (is_file($new_file_path)) {
                        unlink($new_file_path);
                    }
                }

                $this->session->set_flashdata('error', 'Unable to add gallery image.');
                redirect('projectgallery/add');
            }
        }
    }

}
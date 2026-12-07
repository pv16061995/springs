<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('blog_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['blogs'] = $this->blog_model->getBlogs();
        $this->load->view('blog/list', $data);
	}
    

    public function delete_record($table, $id)
    {
        $this->db->where('id', (int) $id);
        $this->db->delete($table);

        // Redirect to previous URL
        redirect($_SERVER['HTTP_REFERER'] ?? base_url());
    }

    public function add() {
        $data = array();
        $this->load->view('blog/add', $data);
    }

    public function edit($id) {
        $data = array(
            'blog' => $this->blog_model->getBlogById($id),
        );
        $this->load->view('blog/add', $data);
    }

    public function save()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $blog_id = $this->input->post('blog_id');

        // Form validation
        $this->form_validation->set_rules('category', 'Category', 'required|trim');
        $this->form_validation->set_rules('heading', 'Heading', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            // print_r(validation_errors());die;
            $this->session->set_flashdata('error', validation_errors());
            redirect($blog_id ? 'blog/edit/' . $blog_id : 'blog/add');
            return;
        }

        // Get existing blog
        $existing_blog = NULL;

        if (!empty($blog_id)) {
            if (!is_numeric($blog_id) || (int)$blog_id <= 0) {
                show_404();
            }

            $existing_blog = $this->db
                ->where('id', (int)$blog_id)
                ->get('blogs')
                ->row_array();

            if (!$existing_blog) {
                show_404();
            }
        }

        // Project root (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Blog upload directory
        $upload_path = $root_path . 'uploads' . DIRECTORY_SEPARATOR . 'blog' . DIRECTORY_SEPARATOR;

        // Create directory if not exists
        if (!is_dir($upload_path)) {
            if (!mkdir($upload_path, 0755, TRUE) && !is_dir($upload_path)) {
                print_r($this->upload->display_errors());die;
                $this->session->set_flashdata('error', 'Unable to create upload directory.');
                redirect($blog_id ? 'blog/edit/' . $blog_id : 'blog/add');
                return;
            }
        }
        if (!is_writable($upload_path)) {
            $this->session->set_flashdata('error', 'Blog upload directory is not writable.');
            redirect($blog_id ? 'blog/edit/' . $blog_id : 'blog/add');
            return;
        }

        // Keep existing image
        $image = !empty($existing_blog['image'])
            ? $existing_blog['image']
            : NULL;

        // Upload new image
        if (!empty($_FILES['image']['name'])) {

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload');
            $this->upload->initialize($config, TRUE);

            if (!$this->upload->do_upload('image')) {

                $this->session->set_flashdata(
                    'error',
                    strip_tags($this->upload->display_errors())
                );
                redirect($blog_id ? 'blog/edit/' . $blog_id : 'blog/add');
                return;
            }
            $upload_data = $this->upload->data();
            $image = 'uploads/blog/' . $upload_data['file_name'];
        }

        // Prepare blog data
        $data = [
            'category'      => $this->input->post('category', TRUE),
            'heading'       => $this->input->post('heading', TRUE),
            'description'   => $this->input->post('description', TRUE),
            'image'         => $image,
            'status'        => (int)$this->input->post('status'),
            'display_order' => (int)$this->input->post('display_order')
        ];

        // Insert or Update
        if (!empty($blog_id)) {

            $this->db->where('id', (int)$blog_id);
            $success = $this->db->update('blogs', $data);

            if ($success) {

                // Delete old image after successful update
                if (
                    !empty($existing_blog['image']) &&
                    $existing_blog['image'] != $image
                ) {
                    $old_image = $root_path . $existing_blog['image'];

                    if (is_file($old_image)) {
                        unlink($old_image);
                    }
                }

                $this->session->set_flashdata('success', 'Blog updated successfully.');

            } else {
                $this->session->set_flashdata('error', 'Unable to update blog. Please try again.');
            }

        } else {

            $success = $this->db->insert('blogs', $data);

            if ($success) {
                $this->session->set_flashdata('success', 'Blog added successfully.');

            } else {

                // Delete newly uploaded image if database insert fails
                if (!empty($image)) {
                    $new_image = $root_path . $image;

                    if (is_file($new_image)) {
                        unlink($new_image);
                    }
                }

                $this->session->set_flashdata('error', 'Unable to save blog. Please try again.');
            }
        }

        redirect('blog');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Newslist extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('newslist_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['news'] = $this->newslist_model->getList();
        $this->load->view('news/list', $data);
	}

    public function add() {
        $data = array();
        $this->load->view('news/add', $data);
    }

    public function edit($id) {
        $data = array(
            'news' => $this->newslist_model->getlistById($id),
        );
        $this->load->view('news/add', $data);
    }

    public function save()
    {

    // print_r("test");die;
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $news_id = (int) $this->input->post('news_id');

        // Validate category
        $category = strtoupper(trim($this->input->post('category', TRUE)));

        if (!in_array($category, array('NEWS', 'FEATURED'), true)) {
            $this->session->set_flashdata('error', 'Invalid news category.');
            redirect($news_id ? 'newslist/edit/' . $news_id : 'newslist/add');
        }
        
        $title = trim($this->input->post('title', FALSE));
        $link = trim($this->input->post('link', TRUE));
        $date = $this->input->post('date', TRUE);

        $status = (int) $this->input->post('status');
        $display_order = (int) $this->input->post('display_order');
        $is_main = (int) $this->input->post('is_main');

        // Basic validation
        if ($title === '' || $link === '' || $date === '') {
            $this->session->set_flashdata('error', 'Please fill all required fields.');
            redirect($news_id ? 'newslist/edit/' . $news_id : 'newslist/add');
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ||
            !checkdate((int)substr($date, 5, 2), (int)substr($date, 8, 2), (int)substr($date, 0, 4))) {
            $this->session->set_flashdata('error', 'Invalid news date.');
            redirect($news_id ? 'newslist/edit/' . $news_id : 'newslist/add');
        }


        if (!filter_var($link, FILTER_VALIDATE_URL) && $link !== 'javascript:;') {
            $this->session->set_flashdata('error', 'Please enter a valid news URL.');
            redirect($news_id ? 'newslist/edit/' . $news_id : 'newslist/add');
        }

        if (!in_array($status, array(0, 1), true) ||
            !in_array($is_main, array(0, 1), true) ||
            $display_order < 0) {
            $this->session->set_flashdata('error', 'Invalid status or display order.');
            redirect($news_id ? 'newslist/edit/' . $news_id : 'newslist/add');
        }
       
       
        // Get existing record for update
        $existing_news = null;

        if ($news_id > 0) {
            $existing_news = $this->db
                ->get_where('news_list', array('id' => $news_id))
                ->row_array();

            if (!$existing_news) {
                show_404();
            }
        }

        // Retain old image
        $image = $existing_news ? $existing_news['image'] : '';

         // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Upload directory
        $upload_path = $root_path . 'uploads/news/';

        // Image upload
        if (!empty($_FILES['image']['name'])) {

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 5120;
            $config['encrypt_name']  = TRUE;
            $config['file_ext_tolower'] = TRUE;

            $this->upload->initialize($config);

            if (!$this->upload->do_upload('image')) {
                $this->session->set_flashdata(
                    'error',
                    strip_tags($this->upload->display_errors())
                );

                redirect($news_id ? 'newslist/edit/' . $news_id : 'newslist/add');
            }

            $upload_data = $this->upload->data();

            $image = 'uploads/news/' . $upload_data['file_name'];

            // Delete previous image after successful upload
            if ($existing_news && !empty($existing_news['image'])) {
                $old_file = $root_path = dirname(rtrim(FCPATH, '/\\')) .
                    DIRECTORY_SEPARATOR . $existing_news['image'];

                if (is_file($old_file)) {
                    unlink($old_file);
                }
            }
        }

        $data = array(
            'category'      => $category,
            'title'         => $title,
            'link'          => $link,
            'image'         => $image,
            'date'          => $date,
            'status'        => $status,
            'display_order' => $display_order,
            'is_main'       => $is_main,
            'updated_date'  => date('Y-m-d H:i:s')
        );

        // Insert / Update
        if ($news_id > 0) {

            // Ensure only one main news record
            $this->db->trans_start();

            if ($is_main == 1) {
                $this->db
                    ->where('id !=', $news_id)
                    ->update('news_list', array('is_main' => 0));
            }

            $this->db
                ->where('id', $news_id)
                ->update('news_list', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Unable to update news.');
            } else {
                $this->session->set_flashdata('success', 'News updated successfully.');
            }

        } else {

            $data['created_date'] = date('Y-m-d H:i:s');

            $this->db->trans_start();

            if ($is_main == 1) {
                $this->db->update('news_list', array('is_main' => 0));
            }

            $this->db->insert('news_list', $data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Unable to save news.');
            } else {
                $this->session->set_flashdata('success', 'News saved successfully.');
            }
        }

        redirect('newslist');
    }
}
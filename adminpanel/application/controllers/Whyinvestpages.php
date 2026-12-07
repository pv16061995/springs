<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whyinvestpages extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('invest_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['why_invest'] = $this->invest_model->getWhyInvestPages();
        $this->load->view('why_invest_pages/list', $data);
	}

    public function add() {
        $data = array('pages' => $this->invest_model->getWhyInvestPages());
        $this->load->view('why_invest_pages/add', $data);
    }

    public function edit($id) {
        $data = array(
            'why_invest' => $this->invest_model->getWhyInvestPagesById($id),
            'pages' => $this->invest_model->getWhyInvestPages()
        );
        $this->load->view('why_invest_pages/add', $data);
    }

    public function save()
    {
        $id = (int) $this->input->post('why_invest_id');

        $this->load->library('form_validation');

        $this->form_validation->set_rules('page_name', 'Page Name', 'required|trim');
        $this->form_validation->set_rules('tag_name', 'Tag Name', 'required|trim');
        $this->form_validation->set_rules('hero_heading', 'Hero Heading', 'required|trim');
        $this->form_validation->set_rules('hero_highlight', 'Hero Highlight', 'required|trim');
        $this->form_validation->set_rules('hero_description', 'Hero Description', 'required|trim');
        // print_r( $this->form_validation->run());
       
        // print_r( validation_errors());die;
        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata('error', validation_errors());

            redirect($id > 0
                ? 'whyinvestpages/edit/' . $id
                : 'whyinvestpages/add'
            );

            return;
        }
        // Check existing record
        $existing = NULL;

        if ($id > 0) {
            $existing = $this->db
                ->where('id', $id)
                ->get('why_invest_pages')
                ->row_array();

            if (!$existing) {
                $this->session->set_flashdata('error', 'Page record not found.');
                redirect('whyinvestpages');
                return;
            }
        }

        $data = array(
            'page_name'         => trim($this->input->post('page_name', TRUE)),
            'tag_name'          => trim($this->input->post('tag_name', TRUE)),
            'background_class'  => trim($this->input->post('background_class', TRUE)),
            'hero_heading'      => trim($this->input->post('hero_heading', TRUE)),
            'hero_highlight'    => trim($this->input->post('hero_highlight', TRUE)),
            'hero_description'  => trim($this->input->post('hero_description', TRUE)),
            'about_tag'         => trim($this->input->post('about_tag', TRUE)),
            'about_heading'     => trim($this->input->post('about_heading', TRUE)),
            'highlights_heading'=> trim($this->input->post('highlights_heading', TRUE)),
            'closing_statement' => trim($this->input->post('closing_statement', TRUE)),
            'sort_order'        => (int) $this->input->post('sort_order'),
            'status'            => (int) $this->input->post('status')
        );
        // Background image upload
        if (!empty($_FILES['background_image']['name'])) {
            $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

            $upload_path = $root_path . 'uploads/investor_guide/';

            if (!is_writable($upload_path)) {
                mkdir($upload_path, 0777, TRUE);
            }
            // print_r($upload_path);die;
            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 5120;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload');
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('background_image')) {

                $this->session->set_flashdata(
                    'error',
                    $this->upload->display_errors('', '')
                );

                redirect($id > 0
                    ? 'whyinvestpages/edit/' . $id
                    : 'whyinvestpages/add'
                );

                return;
            }

            $upload_data = $this->upload->data();

            $data['background_image'] =
                'uploads/investor_guide/' . $upload_data['file_name'];

            // Delete old image after successful replacement
            if ($existing && !empty($existing['background_image'])) {

                $old_image = FCPATH . $existing['background_image'];

                if (is_file($old_image)) {
                    unlink($old_image);
                }
            }
        }

        if ($id > 0) {

            // Update
            $this->db->where('id', $id);
            $result = $this->db->update('why_invest_pages', $data);

            $message = 'Page updated successfully.';

        } else {

            // Insert
            $data['created_date'] = date('Y-m-d H:i:s');

            $result = $this->db->insert('why_invest_pages', $data);

            $message = 'Page added successfully.';
        }

        if ($result) {
            $this->session->set_flashdata('success', $message);
        } else {
            $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
        }

        redirect('whyinvestpages');
    }

}
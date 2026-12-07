<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Footermenus extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('footermenu_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['footer_menus'] = $this->footermenu_model->get_footer_menus();
        $this->load->view('footermenu/list', $data);
	}

    public function add() {
        $data = array();
        $this->load->view('footermenu/add', $data);
    }

    public function edit($id) {
        $data = array(
            'footer_menu' => $this->footermenu_model->getById($id),
        );
        $this->load->view('footermenu/add', $data);
    }

    public function save()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $menu_id = $this->input->post('footer_menu_id');

        // Validate ID
        if (!empty($menu_id) && (!is_numeric($menu_id) || (int)$menu_id <= 0)) {
            show_404();
        }

        // Form validation
        $this->form_validation->set_rules(
            'menu_section',
            'Menu Section',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'menu_title',
            'Menu Title',
            'required|trim|max_length[150]'
        );

        $this->form_validation->set_rules(
            'menu_link',
            'Menu Link',
            'required|trim|max_length[500]'
        );

        if ($this->form_validation->run() == FALSE) {

            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect($menu_id ? 'footermenus/edit/' . $menu_id : 'footermenus/add');
            return;
        }

        // Check existing record
        if (!empty($menu_id)) {

            $existing_menu = $this->db
                ->where('id', (int)$menu_id)
                ->get('footer_menus')
                ->row_array();

            if (!$existing_menu) {
                show_404();
            }
        }

        // Prepare data
        $data = [
            'menu_section' => $this->input->post('menu_section', TRUE),
            'menu_title'   => $this->input->post('menu_title', TRUE),
            'menu_link'    => $this->input->post('menu_link', TRUE),
            'sort_order'   => (int)$this->input->post('sort_order'),
            'status'       => (int)$this->input->post('status')
        ];

        // Insert or Update
        if (!empty($menu_id)) {

            $this->db->where('id', (int)$menu_id);
            $success = $this->db->update('footer_menus', $data);

            if ($success) {

                $this->session->set_flashdata(
                    'success',
                    'Footer menu updated successfully.'
                );

            } else {

                $this->session->set_flashdata(
                    'error',
                    'Unable to update footer menu. Please try again.'
                );
            }

        } else {

            $success = $this->db->insert('footer_menus', $data);

            if ($success) {

                $this->session->set_flashdata(
                    'success',
                    'Footer menu added successfully.'
                );

            } else {

                $this->session->set_flashdata(
                    'error',
                    'Unable to save footer menu. Please try again.'
                );
            }
        }

        redirect('footermenus');
    }
}
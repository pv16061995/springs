<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chairmanmsg extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('chairmanmsg_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['chairmanmsg'] = $this->chairmanmsg_model->getChairmanMessage();
        // print_r($data['chairmanmsg']);die;
        $this->load->view('chairmanmsg/add', $data);
	}
    
    // public function update() {
    //     $data = $this->input->post();
    //     $this->chairmanmsg_model->update($data);
    //     redirect('chairmanmsg');
    // }


    public function update()
    {
        $data = $this->input->post();

        $id = isset($data['id']) ? (int) $data['id'] : 0;

        if (!$id) {
            redirect('chairmanmsg');
            return;
        }

        // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Upload directory
        $upload_path = $root_path . 'uploads/cmd/';

        // Image upload configuration
        // $upload_path = FCPATH . 'cmd/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $image_fields = [
            'image_xxxl',
            'image_xxl',
            'image_md',
            'image_xs'
        ];

        foreach ($image_fields as $field) {

            if (!empty($_FILES[$field]['name'])) {

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png|webp';
                $config['max_size']      = 5120;
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload($field)) {

                    $upload_data = $this->upload->data();

                    // Save relative image path
                    $data[$field] = 'uploads/cmd/' . $upload_data['file_name'];

                } else {
                    // Upload error
                    $this->session->set_flashdata(
                        'error',
                        $this->upload->display_errors('', '')
                    );

                    redirect('chairmanmsg');
                    return;
                }
            } else {
                // Preserve old image path
                $data[$field] = isset($data['old_' . $field])
                    ? $data['old_' . $field]
                    : '';
            }

            // Remove old image helper field
            unset($data['old_' . $field]);
        }

        // Update database
        $this->chairmanmsg_model->update($data);

        $this->session->set_flashdata('success', 'Chairman message updated successfully.');

        redirect('chairmanmsg');
    }

}

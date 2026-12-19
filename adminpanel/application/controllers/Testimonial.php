<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testimonial extends CI_Controller {
    function __construct() {
        parent::__construct();
        $this->load->model('testimonial_model');
        is_login();
    }
	public function index()
	{
        $data = array();
        $data['testimonials_list'] = $this->testimonial_model->getTestimonialsList();
        $this->load->view('testimonial/list', $data);
	}
    public function add() {
        $data = array(
            'property_types' => $this->testimonial_model->getPropertyTypesList(),
            'transaction_types' => $this->testimonial_model->getTransactionTypesList(),
            'project_properties' => $this->testimonial_model->getProjectPropertiesList(),
        );
        $this->load->view('testimonial/add', $data);
    }


    public function save()
    {
        $data = $this->input->post();

        // Project root directory (outside adminpanel)
        $root_path = dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR;

        // Upload directory
        $upload_path = $root_path . 'uploads/testimonials/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $image = $data['old_image'] ?? '';
        // print_r($upload_path);
       
        // Check if a new image is uploaded
        if (!empty($_FILES['image']['name'])) {

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 5120;
            $config['encrypt_name']  = TRUE;
            $config['remove_spaces']  = TRUE;
            

            $this->upload->initialize($config);
            if (!$this->upload->do_upload('image')) {
                $this->session->set_flashdata(
                    'error',
                    $this->upload->display_errors('', '')
                );

                redirect('testimonial');
                return;
            }
            
           
            $upload_data = $this->upload->data();

            $image = 'uploads/testimonials/' . $upload_data['file_name'];

            // Delete old image when updating
            if (
                !empty($data['old_image']) &&
                file_exists(FCPATH . '../' . $data['old_image'])
            ) {
                unlink(FCPATH . '../' . $data['old_image']);
            }
        }

        // Prepare data for database
        $save_data = [
            'client_name'          => $data['client_name'],
            'rating'               => $data['rating'],
            'image'                => $image,
            'property_type_id'     => $data['property_type_id'] ?? NULL,
            'transaction_type_id'  => $data['transaction_type_id'] ?? NULL,
            'project_property_id'  => $data['project_property_id'] ?? NULL,
            'testimonial'           => $data['testimonial'],
            'display_status'      => $data['display_status'] ?? 0,
            'display_order'       => $data['display_order'] ?? 0
        ];

        // Update or Insert
        if (!empty($data['testimonial_id'])) {

            $save_data['id'] = $data['testimonial_id'];

            $this->testimonial_model->update($save_data);

            $this->session->set_flashdata(
                'success',
                'Testimonial updated successfully.'
            );

        } else {

            $this->testimonial_model->save($save_data);

            $this->session->set_flashdata(
                'success',
                'Testimonial added successfully.'
            );
        }

        redirect('testimonial');
    }

    public function delete($id) {
        $this->testimonial_model->delete($id);
        redirect('testimonial');
    }

    public function edit($id) {
        $data = array(
            'property_types' => $this->testimonial_model->getPropertyTypesList(),
            'transaction_types' => $this->testimonial_model->getTransactionTypesList(),
            'project_properties' => $this->testimonial_model->getProjectPropertiesList(),
            'testimonial' => $this->testimonial_model->getTestimonialById($id),
        );
        $this->load->view('testimonial/add', $data);
    }

}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galleryimages extends CI_Controller
{
    function __construct() {
        parent::__construct();
        $this->load->model('gallery_model');
        is_login();
    }

	public function index()
	{
        $data = array();
        $data['gallery_images'] = $this->gallery_model->getGalleryImages();
        $this->load->view('gallery/list', $data);
	}

    public function add() {
        $data = array();
        $this->load->view('gallery/add', $data);
    }

    public function edit($id) {
        $data = array(
            'blog' => $this->gallery_model->getGalleryImagesById($id),
        );
        $this->load->view('gallery/add', $data);
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Testimonial_model extends CI_Model {
	
	public function getTestimonialsList()
    {
        return $this->db
            ->select([
                't.id as testimonial_id',
                't.client_name',
                't.image',
                't.testimonial',
                't.rating',
                'pt.property_type_name AS property_type',
                'tt.transaction_type_name AS transaction_type',
                'pp.id as project_property_id',
                'pp.project_name AS project_property',
                // 'pp.location',
                // 'pp.city',
                // 'pp.state',
                't.display_status',
                't.display_order',
                't.created_at',
                't.updated_at'
            ])
            ->from('testimonials t')
            ->join(
                'property_types pt',
                'pt.property_type_id = t.property_type_id',
                'INNER'
            )
            ->join(
                'transaction_types tt',
                'tt.transaction_type_id = t.transaction_type_id',
                'INNER'
            )
            ->join(
                'projects pp',
                'pp.id = t.project_property_id',
                'INNER'
            )
            // ->order_by('t.display_order', 'ASC')
            ->order_by('t.created_at', 'DESC')
            ->get()
            ->result_array();
    }

    public function getPropertyTypesList() {
        return $this->db
            ->select('property_type_id, property_type_name')
            ->from('property_types')
            ->where('status', 1)
            ->get()
            ->result_array();
    }
    
    public function getTransactionTypesList() {
        return $this->db
            ->select('transaction_type_id, transaction_type_name')
            ->from('transaction_types')
            ->where('status', 1)
            ->get()
            ->result_array();
    }

    public function getProjectPropertiesList() {
        return $this->db
            // ->select('id as project_property_id,project_name as property_name, location, city, state')
            ->select('id as project_property_id,project_name as property_name')
            ->from('projects')
            ->where('display_status', 1)
            ->get()
            ->result_array();
    }

    public function save($data) {
        $this->db->insert('testimonials', $data);
    }

    // public function delete($id) {
    //     $this->db->where('testimonial_id', $id)->delete('testimonials');
    // }

    public function getTestimonialById($id) {
        return $this->db
            ->select('*')
            ->from('testimonials')
            ->where('id', $id)
            ->get()
            ->row_array();
    }

    public function update($data) {
        $this->db->where('id', $data['id'])->update('testimonials', $data);
    }
}
?>
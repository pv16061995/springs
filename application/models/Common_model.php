<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common_model extends CI_Model
{
    public function getPreloaderGallery()
    {
        $this->db->select('
            gs.section_key,
            gi.image_xs,
            gi.image_md,
            gi.image_xxl,
            gi.image_xxxl,
            gi.alt_text
        ');

        $this->db->from('preloader_images gi');
        $this->db->join('preloader_sections gs','gs.id=gi.section_id');
        $this->db->where('gs.status',1);
        $this->db->where('gi.status',1);
        $this->db->order_by('gs.display_order','ASC');
        $this->db->order_by('gi.display_order','ASC');
        $result = $this->db->get()->result_array();

        $gallery=[];

        foreach($result as $row)
        {
            $gallery[$row['section_key']][]=$row;
        }

        return $gallery;
    }

    function getHeroSliderGallery()
    {
        $this->db->where('status', 1);
        $this->db->order_by('sort_order', 'ASC');
        $query = $this->db->get('hero_slider_section');
        return $query->result_array();
    }

    function getHomeAboutSection()
    {
        $this->db->where('status', 1);
        $this->db->order_by('sort_order', 'ASC');
        $query = $this->db->get('home_about_section');
        return $query->row_array();
    }

    
    function getHomeProjectCaption()
    {
        $this->db->where('status', 1);
        $this->db->order_by('sort_order', 'ASC');
        $query = $this->db->get('home_project_caption');
        return $query->row_array();
    }

     public function getHeroCaption()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->limit(1)
            ->get('hero_caption_section')
            ->row_array();
    }

    function getTestimonials()
    {
        $this->db->select('tst.*,pt.property_type_name');
        $this->db->from('testimonials tst');
        $this->db->join('property_types pt','pt.property_type_id=tst.property_type_id');
        $this->db->where('tst.display_status',1);
        $this->db->order_by('tst.display_order','ASC');
        // $this->db->limit(5);
        return $this->db->get()->result_array();
    }

    function getInteriorImages()
    {
        $this->db->where('status', 1);
        $this->db->order_by('display_order', 'DESC');
        $this->db->limit(5);
        return $this->db->get('interior_images')->result_array();
    }

    function getBlogs()
    {
        $this->db->where('status', 1);
        $this->db->order_by('display_order', 'DESC');
        $this->db->order_by('created_date', 'DESC');
        return $this->db->get('blogs')->result_array();
    }

    public function getSliders($tag_name,$page_name = 'HOME')
    {
        return $this->db
            ->where('status', 1)
            ->where('tag_name', $tag_name)
            ->where('page_name', $page_name)
            ->order_by('display_order', 'ASC')
            ->get('sliders')
            ->row_array();
    }

    public function getAmenitiesGallery()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('display_order', 'ASC')
            ->get('home_amenties_gallery')
            ->result_array();
    }

    public function getProjectImgSlider()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('display_order', 'ASC')
            ->get('home_project_img_slider')
            ->row_array();
    }

    public function getProjectImgGallery()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('display_order', 'ASC')
            ->get('home_project_img_gallery')
            ->result_array();
    }

    public function getChairmenMsg()
    {
        return $this->db
            ->get('chairman_msg')
            ->row_array();
    }

    public function getStatistic()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('home_statistics')
            ->result_array();
    }

    public function get_menus()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('website_menus')
            ->result_array();
    }

    public function getPhilosophies($page_name = 'HOME')
    {
        return $this->db
            ->where('display_status', 1)
            ->where('page_name', $page_name)
            ->order_by('display_order', 'ASC')
            ->get('philosophies')
            ->result_array();
    }

    public function save_application($data)
    {
        return $this->db->insert('job_applications', $data);
    }

     public function get_footer_menus()
    {
        return $this->db
            ->select('id, menu_section, menu_title, menu_link, sort_order,target')
            ->where('status', 1)
            ->order_by('menu_section', 'ASC')
            ->order_by('sort_order', 'ASC')
            ->get('footer_menus')
            ->result_array();
    }
    public function get_footer_groups()
    {
        return $this->db
            ->distinct()
            ->select('menu_section')
            ->where('status', 1)
            // ->order_by('MIN(sort_order)', '', false)
            ->get('footer_menus')
            ->result_array();
    }

    public function getFeaturedNewsIsMain()
    {
        return $this->db
            ->where('status', 1)
            ->where('category','FEATURED')
            ->where('is_main', 1)
            ->order_by('display_order', 'ASC')
            ->get('news_list')
            ->row_array();
    }

    public function getFeaturedNews()
    {
        return $this->db
            ->where('status', 1)
            ->where('category','FEATURED')
            ->where('is_main', 0)
            ->order_by('display_order', 'ASC')
            ->get('news_list')
            ->result_array();
    }

    public function getPressNews()
    {
        return $this->db
            ->where('status', 1)
            ->where('category','NEWS')
            ->order_by('display_order', 'ASC')
            ->get('news_list')
            ->result_array();
    }

    public function channelPartnerInsert($data)
    {
        $this->db->insert('channel_partner_applications', $data);

        return $this->db->insert_id();
    }

    public function getWhyInvest()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('why_invest')
            ->result_array();
    }

    public function whyInvestPages($page_name){
        return $this->db
                ->where('page_name', $page_name)
                ->where('status', 1)
                ->get('why_invest_pages')
                ->row_array();
    }

    public function getWhyInvestStatistics($page_id)
    {
        return $this->db
            ->where('page_id', $page_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('why_invest_statistics')
            ->result_array();
    }

    public function getWhyInvestAdvantages($page_id)
    {
        return  $this->db
            ->where('page_id', $page_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('why_invest_advantages')
            ->result_array();
    }

    public function getWhyInvestHighlights($page_id)
    {
        return  $this->db
            ->where('page_id', $page_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('why_invest_highlights')
            ->result_array();
    }

    public function getWhyInvestVideos($page_id)
    {
        return $this->db
            ->where('page_id', $page_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('why_invest_videos')
            ->result_array();
    }

    public function getProjects()
    {
        return $this->db
            ->where('display_status', 1)
            ->where('display_on_submission_form', 1)
            ->order_by('sort_order', 'ASC')
            ->get('projects')
            ->result_array();
    }

    public function getHighlights()
    {
        return $this->db
            ->where('display_status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('project_highlights')
            ->result_array();
    }

    public function getProjectPageContent($project_id)
    {
        return $this->db
            ->where('project_id', $project_id)
            ->where('status', 1)
            ->get('project_page_content')
            ->row_array();
    }

    public function getProjectFeatures($project_id)
    {
        return $this->db
            ->where('project_id', $project_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('project_features')
            ->result_array();
    }

    public function getProjectSpecialities($project_id)
    {
        return $this->db
            ->where('project_id', $project_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('project_specialities')
            ->result_array();
    }

    public function getProjectAmenities($project_id)
    {
        return $this->db
            ->where('project_id', $project_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('project_amenities')
            ->result_array();
    }

    public function getProjectLocationPoints($project_id)
    {
        return $this->db
            ->where('project_id', $project_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('project_location_points')
            ->result_array();
    }

    public function getProjectPlotOptions($project_id)
    {
        return $this->db
            ->where('project_id', $project_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('project_plot_options')
            ->result_array();
    }

    public function getProjectGallery($project_id)
    {
        return $this->db
            ->where('project_id', $project_id)
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('project_gallery')
            ->result_array();
    }

    public function getProjectsBySlug($slug)
    {
        return $this->db
            ->where('slug', $slug)
            ->get('projects')
            ->row_array();
    }

    public function getGalleryImages(){
        return $this->db
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('gallery_images')
            ->result_array();
    }

    public function get_setting($key)
    {
        $this->db->where('keys', $key);
        $query = $this->db->get('settings');

        $row = $query->row_array();

        return $row ? $row['value'] : null;
    }

}

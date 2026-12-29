<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends CI_Controller {

    function __construct()
    {
        parent::__construct();
    }
    
    public function index()
    {
        $projects = $this->common_model->getProjects();
        $highlights = $this->common_model->getHighlights();

        // Group highlights by project ID
        $projectHighlights = [];

        foreach ($highlights as $highlight) {
            $projectHighlights[$highlight['project_id']][] = $highlight;
        }

        $data = array(
            'preloader_gallery'=>$this->common_model->getPreloaderGallery(),
            'home_project_caption' =>  $this->common_model->getHomeProjectCaption(),
            'about_section'  => $this->common_model->getHomeAboutSection(),
            'hero_slider_gallery'=>$this->common_model->getHeroSliderGallery(),
            'hero_caption'=>$this->common_model->getHeroCaption(),
            'testimonials'=>$this->common_model->getTestimonials(),
            'interior_images'=>$this->common_model->getInteriorImages(),
            'blogs'=>$this->common_model->getBlogs(),
            'amenities_slider'=>$this->common_model->getSliders('HOME_AMENTIES','HOME'),
            'amenities_gallery'=>$this->common_model->getAmenitiesGallery(),
            'project_img_slider'=>$this->common_model->getProjectImgSlider(),
            'project_img_gallery'=>$this->common_model->getProjectImgGallery(),
            'chairmen_msg'=>$this->common_model->getChairmenMsg(),
            'statistics' => $this->common_model->getStatistic(),
            'green_boomi_slider'=>$this->common_model->getSliders('HOME_GREEN_BHOOMI','HOME'),
            'statistics_slider'=>$this->common_model->getSliders('HOME_STATISTICS','HOME'),
            'our_projects_slider'=>$this->common_model->getSliders('HOME_OUR_PROJECTS','HOME'),
            'philosophies'=> $this->common_model->getPhilosophies('HOME'),
            'projects' => $projects,
            'projectHighlights' => $projectHighlights,
            'statistics_mobile' => $this->common_model->getStatistic(),
        );

        $this->load->view('home/index', $data);
    }

    public function test($name = '')
    {
        $name = strtolower(trim($name));
        $data = [];

        switch ($name) {

            case 'home':
            case '':
                $projects = $this->common_model->getProjects();
                $highlights = $this->common_model->getHighlights();

                // Group highlights by project ID
                $projectHighlights = [];

                foreach ($highlights as $highlight) { $projectHighlights[$highlight['project_id']][] = $highlight; }
                $data = [
                    'preloader_gallery'  => $this->common_model->getPreloaderGallery(),
                    'home_project_caption' =>  $this->common_model->getHomeProjectCaption(),
                    'about_section'  => $this->common_model->getHomeAboutSection(),
                    'hero_slider_gallery'=> $this->common_model->getHeroSliderGallery(),
                    'hero_caption'       => $this->common_model->getHeroCaption(),
                    'testimonials'       => $this->common_model->getTestimonials(),
                    'interior_images'    => $this->common_model->getInteriorImages(),
                    'blogs'              => $this->common_model->getBlogs(),
                    'amenities_slider'   => $this->common_model->getSliders('HOME_AMENTIES', 'HOME'),
                    'amenities_gallery'  => $this->common_model->getAmenitiesGallery(),
                    'project_img_slider' => $this->common_model->getProjectImgSlider(),
                    'project_img_gallery'=> $this->common_model->getProjectImgGallery(),
                    'chairmen_msg'       => $this->common_model->getChairmenMsg(),
                    'statistics'         => $this->common_model->getStatistic(),
                    'green_boomi_slider' => $this->common_model->getSliders('HOME_GREEN_BHOOMI', 'HOME'),
                    'statistics_slider'  => $this->common_model->getSliders('HOME_STATISTICS', 'HOME'),
                    'our_projects_slider'=> $this->common_model->getSliders('HOME_OUR_PROJECTS', 'HOME'),
                    'philosophies'=> $this->common_model->getPhilosophies('HOME'),
                    'projects' => $projects,
                    'projectHighlights' => $projectHighlights
                ];
                $view = 'home/index';
                break;
            case 'about':
                $data = [
                    'hero'          => $this->common_model->getSliders('HERO', 'ABOUT'),
                    'intro'         => $this->common_model->getSliders('ABOUT_INTRO', 'ABOUT'),
                    'chairmen_msg'  => $this->common_model->getChairmenMsg(),
                    'philosophies'  => $this->common_model->getPhilosophies('ABOUT'),
                ];
                $view = 'about/index';
                break;
            case 'amenities':
                $view = 'amenities/index';
                $data = [
                    'interior_images'    => $this->common_model->getInteriorImages(),
                    'intro'         => $this->common_model->getSliders('HERO', 'AMENTIES'),
                ];
                break;
            case 'applicationform':
                $data = [
                    'intro' => $this->common_model->getSliders('HERO', 'APPLICATION_FORM'),
                ];
                $view = 'applicationform/index';
                break;
            
            case 'blog':
                $data = [
                    'intro' => $this->common_model->getSliders('HERO', 'BLOG'),
                    'blogs' => $this->common_model->getBlogs(),
                ];
                $view = 'blog/index';
                break;
            case 'blogdetail':
                $view = 'blog/detail';
                break;
            case 'career':
                $data = [
                    'hero'=>$this->common_model->getSliders('HERO','CAREERS')
                ];
                $view = 'career/index';
                break;
            case 'channelpartner':
                $data = [
                    'hero'=>$this->common_model->getSliders('HERO','CHANNEL_PARTNERS')
                ];
                $view = 'channelpartner/index';
                break;
            case 'greenbhoomi':
                $slug = 'greenbhoomi';
                $project = $this->common_model->getProjectsBySlug($slug);
                if (!$project) {
                    show_404();
                }
                $project_id = $project['id'];
                $data = [
                    'project' => $project,
                    'page_content' => $this->common_model->getProjectPageContent($project_id),
                    'features' => $this->common_model->getProjectFeatures($project_id),
                    'specialities' => $this->common_model->getProjectSpecialities($project_id),
                    'amenities' => $this->common_model->getProjectAmenities($project_id),
                    'location_points' => $this->common_model->getProjectLocationPoints($project_id),
                    'plot_options' => $this->common_model->getProjectPlotOptions($project_id),
                    'gallery' => $this->common_model->getProjectGallery($project_id)
                ];
                $view = 'investor/index';
                break;
            case 'greengold':
                // $view = 'investor/greengold';
                $slug = 'greengold';
                $project = $this->common_model->getProjectsBySlug($slug);
                if (!$project) {
                    show_404();
                }
                $project_id = $project['id'];
                $data = [
                    'project' => $project,
                    'page_content' => $this->common_model->getProjectPageContent($project_id),
                    'features' => $this->common_model->getProjectFeatures($project_id),
                    'specialities' => $this->common_model->getProjectSpecialities($project_id),
                    'amenities' => $this->common_model->getProjectAmenities($project_id),
                    'location_points' => $this->common_model->getProjectLocationPoints($project_id),
                    'plot_options' => $this->common_model->getProjectPlotOptions($project_id),
                    'gallery' => $this->common_model->getProjectGallery($project_id)
                ];
                $view = 'investor/index';
                break;

            case 'investor':
                $data = [
                    'why_invest'    => $this->common_model->getWhyInvest(),
                    'intro'         => $this->common_model->getSliders('HERO', 'INVESTOR_GUIDE'),
                ];
                $view = 'project/index';
                break;
            case 'why_bhiwadi':
                $view = 'bhiwadi/index';
                // $view = 'bhiwadi/gurgoan';
                $page_name = 'bhiwadi';
                $page = $this->common_model->whyInvestPages($page_name);
                $page_id = $page['id'];
                $data = [
                    'page'=>$page,
                    'statistics'=>$this->common_model->getWhyInvestStatistics($page_id),
                    'advantages'=>$this->common_model->getWhyInvestAdvantages($page_id),
                    'highlights'=>$this->common_model->getWhyInvestHighlights($page_id),
                    'videos'     => $this->common_model->getWhyInvestVideos($page_id)
                ];
                break;
            case 'why_gurgaon':
                $view = 'bhiwadi/gurgoan';
                $page_name = 'gurgaon';
                $page = $this->common_model->whyInvestPages($page_name);
                $page_id = $page['id'];
                $data = [
                    'page'=>$page,
                    'statistics'=>$this->common_model->getWhyInvestStatistics($page_id),
                    'advantages'=>$this->common_model->getWhyInvestAdvantages($page_id),
                    'highlights'=>$this->common_model->getWhyInvestHighlights($page_id)
                ];
                break;

            case 'why_jhajjar':
                $view = 'bhiwadi/jhajjar';
                // $view = 'bhiwadi/gurgaon';
                $page_name = 'jhajjar';
                $page = $this->common_model->whyInvestPages($page_name);
                $page_id = $page['id'];
                $data = [
                    'page'=>$page,
                    'statistics'=>$this->common_model->getWhyInvestStatistics($page_id),
                    'advantages'=>$this->common_model->getWhyInvestAdvantages($page_id),
                    'highlights'=>$this->common_model->getWhyInvestHighlights($page_id)
                ];
                break;
            case 'location':
                $data = [
                    'hero'=>$this->common_model->getSliders('HERO','LOCATION')
                ];
                $view = 'location/index';
                break;
            case 'news':
                $data = [
                    'intro' => $this->common_model->getSliders('HERO','NEWS'),
                    'featuredIsMain' => $this->common_model->getFeaturedNewsIsMain(),
                    'featuredNews' => $this->common_model->getFeaturedNews(),
                    'pressNews' => $this->common_model->getPressNews(),
                ];
                $view = 'news/index';
                break;
            case 'privacy':
                $view = 'privacy/index';
                break;
            case 'gallery':
                $data = [
                    'gallery_images'    => $this->common_model->getGalleryImages(),
                    'intro' => $this->common_model->getSliders('HERO', 'GALLERY'),
                ];
                // print_r($data);die;
                $view = 'galleries/index';
                break;
            case 'projects':
                $view = 'project_list/list';
                $data = [
                    'intro' => $this->common_model->getSliders('HERO', 'PROJECTS'),
                    'projects' => $this->common_model->getProjects()
                ];
                break;
            case 'disclaimer':
                $view = 'privacy/disclaimer';
                break;
            case 'terms_conditions':
                $view = 'privacy/terms_conditions';
                break;
            case 'faq':
                $view = 'privacy/faq';
                break;
            default:
                show_404();
                return;
        }

        $this->load->view($view, $data);
    }

}
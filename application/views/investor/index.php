<!DOCTYPE html>
<html dir="ltr" lang="en" class="has-hover no-js not-ready">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>BST Developers | Leading Real Estate Investment and Development Solutions</title>
    <!-- <link rel="preconnect" href="https://storage.googleapis.com/" crossorigin> -->
    <style>
        .js.not-ready,
        .js.not-ready * {
            transition: none !important;
        }
        .project-green-bhoomi .project-hero-section {
        position: relative;
        min-height: 100vh;
        overflow: hidden;
        background: var(--t-background);
        background-image: linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.45)), url(../assets/images/investorguide.webp);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    </style>

    <link rel="stylesheet" href="assets/stylesheets/jsSlider.css">
    <link rel="stylesheet" href="assets/stylesheets/theme.css">
    <link rel="stylesheet" href="assets/stylesheets/projects.css">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php $this->load->view('common/meta'); ?>
    <script>
        document.documentElement.classList.remove('no-js');
        document.documentElement.classList.add('js');

        if (navigator.platform.toUpperCase().indexOf('WIN') >= 0) {
            document.documentElement.classList.add('is-win');
        }
    </script>
</head>

<body data-barba="wrapper">
    <?php $this->load->view("common/preloader"); ?>
    <div class="page-content-wrapper ui-dark-background" data-barba="px-layout" data-barba-namespace="page"
        data-plugin="utmSave">
        <div class="page-content-wrapper__inner js-page-content-wrapper">
            <?php $this->load->view('common/header'); ?>

            <div class="page-content js-page-content">
                <main id="top">
                    <section class="section ui-dark" data-scroll-section data-themed-class="ui-dak">
                        <div class="project-green-bhoomi">
                            <?php if (!empty($page_content)) : ?>
                            <div class="project-hero-section">
                                <div class="row row--middle-lg <?php echo html_escape($page_content['hero_bg_class']); ?>">

                                    <div class="col col--lg-6 col--md-6 col--12 project-hero-content pl-1">

                                        <div class="project-eyebrow">
                                            <?php echo html_escape($page_content['hero_eyebrow']); ?>
                                        </div>

                                        <h1 class="h1 leading-trim">
                                            <?php echo html_escape($page_content['hero_title']); ?>
                                        </h1>

                                        <p class="h3 leading-trim pt-0.5 pb-0.5">
                                            <?php echo nl2br(html_escape($page_content['hero_subtitle'])); ?>
                                        </p>

                                        <div class="project-location-info">
                                            <span>
                                                📍 <?php echo html_escape($page_content['hero_location']); ?>
                                            </span>

                                            <span>
                                                <?php echo html_escape($page_content['hero_nearby_location']); ?>
                                            </span>
                                        </div>

                                        <div class="project-plot-size">
                                            <?php echo html_escape($page_content['hero_plot_size']); ?>
                                        </div>

                                        <div class="project-actions">

                                            <?php if (!empty($page_content['brochure_file'])) : ?>
                                            <!-- <a href="<?php echo base_url($page_content['brochure_file']); ?>"
                                            class="btn btn--secondary golden mobbtngolden">
                                                Download Brochure
                                                <span class="blogs-view-arrow">&#8594;</span>
                                            </a> -->
                                            <a href="<?php echo base_url($page_content['brochure_file']); ?>" class="btn btn--secondary  golden mobbtngolden" 
                                            style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                            Download Brochure   <span class="blogs-view-arrow">&#8594;</span>         
                                        </a>
                                            <?php endif; ?>

                                            <a href="#callback-modal"
                                            data-callback-tab="call"
                                            class="btn btn--secondary btn--clone call js-open-call-tab">

                                                <span class="btn__content">
                                                    <span class="btn__text btn__text--clone">
                                                        SCHEDULE A SITE VISIT
                                                    </span>
                                                </span>

                                            </a>

                                        </div>

                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="project-360">
                                <div class="row row--middle-lg">

                                    <div class="col col--lg-6 col--md-6 col--12 project-about-content pl-1">

                                        <h2 class="h2 leading-trim" style="color:#d7ab3e;">
                                            <?php echo html_escape($page_content['about_title']); ?>
                                        </h2>

                                        <div class="project-divider"></div>

                                        <h3>
                                            <?php echo html_escape($page_content['about_subtitle']); ?>
                                        </h3>

                                        <p>
                                            <?php echo nl2br(html_escape($page_content['about_description'])); ?>
                                        </p>

                                    </div>

                                    <div class="col col--lg-6 col--md-6 col--12 pr-1">

                                        <div class="project-feature-panel">

                                            <div class="row">

                                                <?php foreach ($features as $feature) : ?>

                                                <div class="col col--4 project-feature-item">

                                                    <div class="project-feature-icon">
                                                        <i class="<?php echo html_escape($feature['icon_class']); ?>"
                                                        style="font-size:5rem;"></i>
                                                    </div>

                                                    <h4 style="color:#dfd2b6;">
                                                        <?php echo nl2br(html_escape($feature['title'])); ?>
                                                    </h4>

                                                </div>

                                                <?php endforeach; ?>

                                            </div>

                                            <div class="project-feature-separator"></div>

                                            <p style="color:#dfd2b6;">
                                                Designed for a better tomorrow.
                                            </p>

                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="project-speciality pl-1 pr-1">
                                <div class="project-intro">
                                    <h2 class="h2 leading-trim" style="color:#d7ab3e;">
                                        Why <?php echo html_escape($project['project_name']); ?>?
                                    </h2>

                                    <p>More Than Just a Plot. A Better Way of Living.</p>
                                </div>

                                <div class="project-speciality-grid">

                                    <?php foreach ($specialities as $speciality) : ?>

                                    <div class="project-speciality-item">

                                        <div class="project-speciality-icon">
                                            <i class="<?php echo html_escape($speciality['icon_class']); ?>"></i>
                                        </div>

                                        <div>
                                            <h3>
                                                <?php echo html_escape($speciality['title']); ?>
                                            </h3>

                                            <p>
                                                <?php echo nl2br(html_escape($speciality['description'])); ?>
                                            </p>
                                        </div>

                                    </div>

                                    <?php endforeach; ?>

                                </div>
                            </div>

                            <div class="project-amenity">
                                <div class="project-intro">
                                    <h2 class="h2 leading-trim" style="color:#d7ab3e;">
                                        Amenities
                                    </h2>
                                    <p>Spaces Designed for Everyday Moments</p>
                                </div>
                                <div class="row g-3 pl-1 pr-1">

                                    <?php foreach ($amenities as $amenity) : ?>

                                    <div class="col col--lg-4 col--md-6 col--12">

                                        <div class="project-amenity-card">

                                            <div class="project-media">

                                                <picture>
                                                    <?php if (!empty($amenity['image_xxxl'])) : ?>
                                                    <source
                                                        srcset="<?php echo base_url($amenity['image_xxxl']); ?>"
                                                        media="(min-width:1920px)">
                                                    <?php endif; ?>

                                                    <?php if (!empty($amenity['image_xxl'])) : ?>
                                                    <source
                                                        srcset="<?php echo base_url($amenity['image_xxl']); ?>"
                                                        media="(min-width:1200px)">
                                                    <?php endif; ?>

                                                    <?php if (!empty($amenity['image_md'])) : ?>
                                                    <source
                                                        srcset="<?php echo base_url($amenity['image_md']); ?>"
                                                        media="(min-width:568px)">
                                                    <?php endif; ?>

                                                    <img
                                                        src="<?php echo base_url(
                                                            !empty($amenity['image_xs'])
                                                            ? $amenity['image_xs']
                                                            : $amenity['image_md']
                                                        ); ?>"
                                                        alt="<?php echo html_escape($amenity['title']); ?>"
                                                        style="width:100%;height:auto;">
                                                </picture>

                                            </div>

                                            <div class="project-amenity-title">
                                                <?php echo html_escape($amenity['title']); ?>
                                            </div>

                                        </div>

                                    </div>

                                    <?php endforeach; ?>

                                </div>
                            </div>

                            <div class="project-advantages">
                                <div class="row row--middle-lg">

                                    <div class="col col--lg-6 col--md-6 col--12 pl-1">

                                        <h2 class="h2 leading-trim">
                                            <?php echo html_escape($page_content['location_title']); ?>
                                        </h2>

                                        <div class="project-divider"></div>

                                        <h3>
                                            <?php echo html_escape($page_content['location_subtitle']); ?>
                                        </h3>

                                        <p>
                                            <?php echo nl2br(html_escape($page_content['location_description'])); ?>
                                        </p>

                                        <div class="project-location-list">

                                            <?php foreach ($location_points as $point) : ?>

                                            <div>
                                                <span>
                                                    <?php echo html_escape($point['icon']); ?>
                                                </span>

                                                <p>
                                                    <?php echo html_escape($point['title']); ?>
                                                </p>
                                            </div>

                                            <?php endforeach; ?>

                                        </div>

                                        <a target="_blank"
                                        rel="noopener noreferrer"
                                        href="<?php echo html_escape($page_content['location_map_link']); ?>"
                                        class="btn btn--secondary golden mobbtngolden" style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">

                                            <?php echo html_escape($page_content['location_button_text']); ?>

                                            <span class="blogs-view-arrow">&#8594;</span>
                                        </a>

                                    </div>

                                    <div class="col col--lg-6 col--md-6 col--12 pr-1">

                                        <div class="project-media project-location-map">

                                            <?php if (!empty($page_content['location_map_image'])) : ?>

                                            <img
                                                src="<?php echo base_url($page_content['location_map_image']); ?>"
                                                alt="Project Location Map"
                                                style="width:100%;height:auto;">

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="project-options">

                                <div class="row row--middle-lg">

                                    <div class="col col--lg-5 col--md-5 col--12 pl-1">

                                        <h2 class="h2 leading-trim">
                                            <?php echo html_escape($page_content['plot_title']); ?>
                                        </h2>

                                        <p>
                                            <?php echo html_escape($page_content['plot_subtitle']); ?>
                                        </p>

                                        <div class="project-plot-options">

                                            <?php foreach ($plot_options as $option) : ?>

                                            <span>
                                                <?php echo html_escape($option['plot_size']); ?>
                                            </span>

                                            <?php endforeach; ?>

                                        </div>

                                        <small>
                                            <?php echo html_escape($page_content['plot_note']); ?>
                                        </small>

                                        <div class="project-option-action">
                                            <a href="#callback-modal" class="btn btn--secondary golden mobbtngolden" style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                                <?php echo html_escape($page_content['plot_button_text']); ?>

                                                <span class="blogs-view-arrow">&#8594;</span>
                                            </a>
                                            
                                        </div>

                                    </div>

                                    <div class="col col--lg-7 col--md-7 col--12 pr-1">

                                        <div class="project-media project-plot-image">

                                            <picture>
                                                <?php if (!empty($page_content['plot_image_xxxl'])) : ?>
                                                <source
                                                    srcset="<?php echo base_url($page_content['plot_image_xxxl']); ?>"
                                                    media="(min-width:1440px)">
                                                <?php endif; ?>

                                                <?php if (!empty($page_content['plot_image_xxl'])) : ?>
                                                <source
                                                    srcset="<?php echo base_url($page_content['plot_image_xxl']); ?>"
                                                    media="(min-width:1200px)">
                                                <?php endif; ?>

                                                <?php if (!empty($page_content['plot_image_md'])) : ?>
                                                <source
                                                    srcset="<?php echo base_url($page_content['plot_image_md']); ?>"
                                                    media="(min-width:568px)">
                                                <?php endif; ?>

                                                <img
                                                    src="<?php echo base_url($page_content['plot_image_xs']); ?>"
                                                    alt="Plot Options"
                                                    style="width:100%;height:auto;">
                                            </picture>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="project-experience">
                                <div class="row g-3 pl-1 pr-1">

                                    <div class="col col--lg-3 col--md-6 col--12">

                                        <div class="project-experience-intro">

                                            <h2>
                                                <?php echo html_escape($page_content['gallery_title']); ?>
                                            </h2>

                                            <p>
                                                <?php echo html_escape($page_content['gallery_subtitle']); ?>
                                            </p>

                                            <!-- <a href="<?php echo base_url($page_content['gallery_button_link']); ?>"
                                            class="btn btn--secondary golden mobbtngolden">

                                                <?php echo html_escape($page_content['gallery_button_text']); ?>

                                                <span class="blogs-view-arrow">&#8594;</span>
                                            </a> -->
                                            <a href="<?php echo base_url($page_content['gallery_button_link']); ?>" class="btn btn--secondary golden mobbtngolden" 
                                                style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                                <?php echo html_escape($page_content['gallery_button_text']); ?>   <span class="blogs-view-arrow">&#8594;</span>         
                                            </a>
                                        </div>

                                    </div>

                                    <?php foreach ($gallery as $index => $image) : ?>

                                    <div class="<?php echo $index == 0
                                        ? 'col col--lg-3 col--md-6 col--12'
                                        : 'col col--lg-2 col--md-4 col--12'; ?>">

                                        <div class="project-media <?php echo $index == 0
                                            ? 'project-gallery-large'
                                            : 'project-gallery-small'; ?>">

                                            <img
                                                src="<?php echo base_url($image['image']); ?>"
                                                alt="<?php echo html_escape($image['alt_text']); ?>"
                                                style="width:100%;height:100%;object-fit:cover;">

                                        </div>

                                    </div>

                                    <?php endforeach; ?>

                                </div>
                            </div>

                            <div class="project-cta">
                                <div class="px-layout">

                                    <h2 class="h2 leading-trim" style="color:#d7ab3e;">
                                        <?php echo html_escape($page_content['cta_title']); ?>
                                    </h2>

                                    <p>
                                        <?php echo html_escape($page_content['cta_description']); ?>
                                    </p>

                                    <div class="project-actions project-actions-center">

                                        <!-- <a href="<?php echo base_url($page_content['brochure_file']); ?>"
                                        class="btn btn--secondary golden mobbtngolden">

                                            Download Brochure
                                            <span class="blogs-view-arrow">&#8594;</span>

                                        </a> -->
                                        <a href="<?php echo base_url($page_content['brochure_file']); ?>" class="btn btn--secondary  golden mobbtngolden" 
                                            style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                            Download Brochure   <span class="blogs-view-arrow">&#8594;</span> 

                                        <a href="#callback-modal"
                                        data-callback-tab="call"
                                        class="btn btn--secondary btn--clone call js-open-call-tab">

                                            SCHEDULE A SITE VISIT

                                        </a>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </section>
                </main>
                <style>
                    .project-gallery-large, 
                    .project-gallery-small {
                        overflow: hidden;
                        height: 150px; /* Adjust this height based on your design requirement */
                    }

                    .project-gallery-large img, 
                    .project-gallery-small img {
                        display: block;
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                    }
                </style>
                <?php $this->load->view('common/footer'); ?>
            </div>
            <div class="js-modal">
                <?php $this->load->view('common/modal/callback'); ?>
                <?php $this->load->view('common/modal/favorite'); ?>
                <?php $this->load->view('common/modal/subscribe'); ?>
                <?php $this->load->view('common/modal/subscribe_penthouse'); ?>
                <?php $this->load->view('common/modal/subscribe_townhouse'); ?>
                <?php $this->load->view('common/modal/favorite_email'); ?>
                <?php $this->load->view('common/modal/menu'); ?>
                <?php $this->load->view('common/modal/menu_picker'); ?>
            </div>
        </div>
    </div>
    <?php $this->load->view('common/cookies'); ?>

    <script fetchpriority="low" async src="assets/javascripts/browser-message/browser-message.js"></script>
    <script fetchpriority="low" src="assets/javascripts/shared.js"></script>
    <script>
        var LOCALES = {
            'errors': {
                'email': 'Please enter a valid email address',
                'required': 'This field is required',
                'tel': 'Please enter a valid phone number',
                'minlength': 'Please enter at least {0} characters',
                'generic': 'Connection error, please try again',
                'genericCode': 'Error occurred, please try again',
                // Passwords don't match
                'equalTo': 'Passwords don\'t match'
            }
        };
    </script>
    <script src="assets/javascripts/blogs.js"></script>
</body>

</html>
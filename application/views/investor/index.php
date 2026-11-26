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
                    <section class="section ui-dark" data-scroll-section
                        data-themed-class="ui-dak">
                        <div class="project-green-bhoomi">
                            <div class="project-hero-section">
                                <div class="row row--middle-lg hero_section_bg_green_bhoomi">
                                    <div class="col col--lg-6 col--md-6 col--12 project-hero-content pl-1">
                                        <div class="project-eyebrow">
                                            RESIDENTIAL PLOTS
                                        </div>
                                        <h1 class="h1 leading-trim">
                                            BST GREEN BHOOMI
                                        </h1>
                                        <p class="h3 leading-trim pt-0.5 pb-0.5">
                                            Where Your Plot Becomes the<br />
                                            Foundation of Better Living.
                                        </p>
                                        <div class="project-location-info">
                                            <span>📍 Sector 99A, Gurgaon</span>
                                            <span>Near Dwarka Expressway</span>
                                        </div>
                                        <div class="project-plot-size">
                                            Plot Sizes: 100 – 179 Sq. Yards
                                        </div>
                                        <div class="project-actions">
                                            <!-- <a href="#" class="btn btn--primary btn--clone btn--text-small is-hidden--sm-down btn--cloned" data-plugin=" button" data-button-clone-content="true">
                                                <span class="btn__content">
                                                    <span class="btn__text btn__text--clone">
                                                        Download Brochure
                                                        <svg class="icon icon-arrow-right" width="14" height="16" aria-hidden="true"
                                                            viewBox="0 0 14 16" style="--icon-width: 14; --icon-height: 16;">
                                                            <use href="assets/images/icons.svg#arrow-right"
                                                                xlink:href="assets/images/icons.svg#arrow-right"></use>
                                                        </svg>
                                                    </span>
                                                </span>
                                            </a> -->
                                            <a href="<?php echo base_url('assets/uploads/brochure.pdf'); ?>" class="btn btn--secondary  golden mobbtngolden" 
                                                style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                                Download Brochure   <span class="blogs-view-arrow">&#8594;</span>         
                                            </a>
                                            <a href="#callback-modal" data-callback-tab="call" class="btn btn--secondary btn--clone btn--text-small is-hidden--sm-down btn--cloned  call js-open-call-tab" data-plugin=" button" data-button-clone-content="true">
                                                <span class="btn__content">
                                                    <span class="btn__text btn__text--clone">
                                                        SCHEDULE A SITE VISIT
                                                        <svg class="icon icon-arrow-right" width="14" height="16" aria-hidden="true"
                                                            viewBox="0 0 14 16" style="--icon-width: 14; --icon-height: 16;">
                                                            <use href="assets/images/icons.svg#arrow-right"
                                                                xlink:href="assets/images/icons.svg#arrow-right"></use>
                                                        </svg>
                                                    </span>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                    <!-- <div class="col col--lg-6 col--md-6 col--12 project-hero-media-column pr-1">
                                        <div class="project-media project-media-hero">
                                            <div class="project-media-label">
                                                 <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                                                data-plugin="appear " draggable="false">
                                                    <source data-srcset="assets/images/media/green_bhomi/hero_xxxl.webp"
                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                                        media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                                    <source data-srcset="assets/images/media/green_bhomi/hero_xxl.webp"
                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                                        media="(min-width: 1200px) and (min-height: 500px)" width="720" height="900">
                                                    <source data-srcset="assets/images/media/green_bhomi/hero_md.webp"
                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                        width="720" height="900">
                                                    <img data-src="assets/images/media/green_bhomi/hero_xs.webp"
                                                        src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                                        alt="" width="720" height="900" data-plugin="parallax" data-parallax-clamp="true"
                                                        data-parallax--200-0="{&quot;transform&quot;: &quot;scale(1.2)&quot;}"
                                                        data-parallax--400-0="{&quot;transform&quot;: &quot;scale(1.0)&quot;}"
                                                        draggable="false">
                                                </picture>
                                                <noscript>
                                                    <picture class=" img-full parallax-image-move" draggable="false">
                                                        <source srcset="assets/images/media/green_bhomi/hero_xxxl.webp"
                                                        media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                                        <source srcset="assets/images/media/green_bhomi/hero_xxl.webp"
                                                        media="(min-width: 1200px) and (min-height: 500px)" width="720" height="900">
                                                        <source srcset="assets/images/media/green_bhomi/hero_md.webp"
                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                        width="720" height="900">
                                                        <img src="assets/images/media/green_bhomi/hero_xs.webp" alt="" width="720"
                                                        height="900" data-plugin="parallax" data-parallax-clamp="true"
                                                        data-parallax--200-0="{&quot;transform&quot;: &quot;scale(1.2)&quot;}"
                                                        data-parallax--400-0="{&quot;transform&quot;: &quot;scale(1.0)&quot;}"
                                                        draggable="false">
                                                    </picture>
                                                </noscript>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>

                            <div class="project-360">
                                <div class="row row--middle-lg">
                                    <div class="col col--lg-6 col--md-6 col--12 project-about-content pl-1">
                                        <h2 class="h2 leading-trim"  style="color: #d7ab3e;">
                                            360° About Green Bhoomi
                                        </h2>
                                        <div class="project-divider"></div>
                                        <h3>A community planned around the way you want to live.</h3>
                                        <p>
                                            BST Green Bhoomi brings together thoughtfully planned
                                            residential plots and everyday amenities in Sector 99A,
                                            Gurgaon. With plot options from 100 to 179 Sq. Yards, it gives
                                            you the freedom to build a home that reflects your
                                            lifestyle, while enjoying the advantages of a
                                            well-designed community.
                                        </p>
                                    </div>
                                    <div class="col col--lg-6 col--md-6 col--12 pr-1">
                                        <div class="project-feature-panel">
                                            <div class="row">
                                                <div class="col col--4 project-feature-item">
                                                    <div class="project-feature-icon">
                                                        <i class="fa-solid fa-location-dot" style="font-size: 5rem;"></i>
                                                    </div>
                                                    <h4 style="color: #dfd2b6;">Ideally<br>Located</h4>
                                                </div>

                                                <div class="col col--4 project-feature-item">
                                                    <div class="project-feature-icon">
                                                        <i class="fa-solid fa-ruler-combined" style="font-size: 5rem;"></i>
                                                    </div>
                                                    <h4 style="color: #dfd2b6;">Well-Planned<br>Plots</h4>
                                                </div>

                                                <div class="col col--4 project-feature-item">
                                                    <div class="project-feature-icon">
                                                        <i class="fa-solid fa-tree" style="font-size: 5rem;"></i>
                                                    </div>
                                                    <h4 style="color: #dfd2b6;">Green<br>Open Spaces</h4>
                                                </div>
                                            </div>
                                            <div class="project-feature-separator"></div>
                                            <p  style="color: #dfd2b6;">
                                                Designed for a better tomorrow.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="project-speciality pl-1 pr-1">
                                <div class="project-intro">
                                    <h2 class="h2 leading-trim" style="color: #d7ab3e;">Why Green Bhoomi?</h2>
                                    <p>
                                        More Than Just a Plot. A Better Way of Living.
                                    </p>
                                </div>
                                <div class="project-speciality-grid">

                                    <div class="project-speciality-item">
                                        <div class="project-speciality-icon">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div>
                                            <h3>Strategic Location</h3>
                                            <p>
                                                Located in Sector 99A, Gurgaon,
                                                with easy access to Dwarka Expressway.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="project-speciality-item">
                                        <div class="project-speciality-icon">
                                            <i class="fas fa-ruler-combined"></i>
                                        </div>
                                        <div>
                                            <h3>Thoughtfully Sized Plots</h3>
                                            <p>
                                                Choose from 100 – 179 Sq. Yards.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="project-speciality-item">
                                        <div class="project-speciality-icon">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div>
                                            <h3>A Community, Not Just an Address</h3>
                                            <p>
                                                Designed with shared spaces for
                                                an active, social lifestyle.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="project-speciality-item">
                                        <div class="project-speciality-icon">
                                            <i class="fas fa-road"></i>
                                        </div>
                                        <div>
                                            <h3>75-Metre Road Advantage</h3>
                                            <p>
                                                Prominent road frontage for
                                                easy accessibility.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="project-speciality-item">
                                        <div class="project-speciality-icon">
                                            <i class="fas fa-tree"></i>
                                        </div>
                                        <div>
                                            <h3>Green & Open Spaces</h3>
                                            <p>
                                                Parks and landscaped areas for
                                                a healthier, happier life.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="project-speciality-item">
                                        <div class="project-speciality-icon">
                                            <i class="fas fa-spa"></i>
                                        </div>
                                        <div>
                                            <h3>Lifestyle-Focused Amenities</h3>
                                            <p>
                                                Spaces for fitness, wellness,
                                                children and community living.
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="project-amenity">
                                <div class="project-intro">
                                    <h2 class="h2 leading-trim"  style="color: #d7ab3e;">
                                        Amenities
                                    </h2>
                                    <p>
                                        Spaces Designed for Everyday Moments
                                    </p>
                                </div>
                                <div class="row g-3 pl-1 pr-1">
                                    <div class="col col--lg-4 col--md-6 col--12">
                                        <div class="project-amenity-card">
                                            <div class="project-media">
                                            <img src="assets/images/media/infrastructure/openair/md.webp" alt="Open-Air Gym" style="width: 100%; height: auto;"> 
                                            </div>
                                            <div class="project-amenity-title">
                                                Open-Air Gym
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col col--lg-4 col--md-6 col--12">
                                        <div class="project-amenity-card">
                                            <div class="project-media">
                                                <img src="assets/images/media/infrastructure/community_park/design-bg@md.webp" alt="Parks" style="width: 100%; height: auto;">
                                            </div>
                                            <div class="project-amenity-title">
                                                Parks
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col col--lg-4 col--md-6 col--12">
                                        <div class="project-amenity-card">
                                            <div class="project-media">
                                                <img src="assets/images/media/infrastructure/childrenpark/md.webp" alt="Children's Play Playground" style="width: 100%; height: auto;">
                                            </div>
                                            <div class="project-amenity-title">
                                                Children's Play Playground
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col col--lg-4 col--md-6 col--12">
                                        <div class="project-amenity-card">
                                            <div class="project-media">
                                               <img src="assets/images/media/infrastructure/yogadeck/md.webp" alt="Yoga Deck" style="width: 100%; height: auto;">
                                            </div>
                                            <div class="project-amenity-title">
                                                Yoga Deck
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col col--lg-4 col--md-6 col--12">
                                        <div class="project-amenity-card">
                                            <div class="project-media">
                                                <img src="assets/images/media/infrastructure/amphitheatre/md.webp" alt="Amphitheatre" style="width: 100%; height: auto;">
                                            </div>
                                            <div class="project-amenity-title">
                                                Amphitheatre
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col col--lg-4 col--md-6 col--12">
                                        <div class="project-amenity-card">
                                            <div class="project-media">
                                                <img src="assets/images/media/infrastructure/basketball/md.webp" alt="Basketball Court" style="width: 100%; height: auto;">
                                            </div>

                                            <div class="project-amenity-title">
                                                Basketball Court
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="project-advantages">
                                <div class="row row--middle-lg">
                                    <div class="col col--lg-6 col--md-6 col--12 pl-1">
                                        <h2 class="h2 leading-trim">Location Advantage</h2>
                                        <div class="project-divider"></div>
                                        <h3>Connected to Gurgaon. Close to What's Next.</h3>
                                        <p>
                                            Strategically located in Sector 99A, Gurgaon,
                                            Green Bhoomi benefits from excellent connectivity
                                            to Dwarka Expressway and key destinations in the NCR.
                                        </p>
                                        <div class="project-location-list">
                                            <div>
                                                <span>◎</span>
                                                <p>Sector 99A, Gurgaon</p>
                                            </div>
                                            <div>
                                                <span>◎</span>
                                                <p>Near Dwarka Expressway</p>
                                            </div>
                                            <div>
                                                <span>◎</span>
                                                <p>75-Metre Road</p>
                                            </div>
                                            <div>
                                                <span>◇</span>
                                                <p>Excellent road connectivity</p>
                                            </div>
                                            <div>
                                                <span>◇</span>
                                                <p>Proximity to residential & commercial zones</p>
                                            </div>
                                        </div>
                                        <!-- <a href="#" class="btn btn--primary btn--clone btn--text-small is-hidden--sm-down btn--cloned" data-plugin=" button" data-button-clone-content="true">
                                            <span class="btn__content">
                                                <span class="btn__text btn__text--clone">
                                                    EXPLORE THE LOCATION
                                                    <svg class="icon icon-arrow-right" width="14" height="16" aria-hidden="true"
                                                        viewBox="0 0 14 16" style="--icon-width: 14; --icon-height: 16;">
                                                        <use href="assets/images/icons.svg#arrow-right"
                                                            xlink:href="assets/images/icons.svg#arrow-right"></use>
                                                    </svg>
                                                </span>
                                            </span>
                                        </a> -->
                                         <a target="_blank" href="https://maps.app.goo.gl/5KUW7YrQ5jdG7hhT7" class="btn btn--secondary  golden mobbtngolden" 
                                            style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                            EXPLORE THE LOCATION   <span class="blogs-view-arrow">&#8594;</span>         
                                        </a>
                                    </div>
                                    <div class="col col--lg-6 col--md-6 col--12 pr-1">
                                        <div class="project-media project-location-map">
                                            <!-- <span>LOCATION MAP</span> -->
                                             <div class="col col--md-9 col--xxxl-7 ui-light ui-background">
                                                <picture class="is-invisible--js is-hidden--no-js img-full" data-plugin="appear "
                                                    draggable="false">
                                                    <source data-srcset="assets/images/media/landing/5.map/map-eng@xxxl.webp"
                                                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22680%22%20height=%22416%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20680%20416%22%3E%3C/svg%3E"
                                                    media="(min-width: 1920px) and (min-height: 700px)" width="680" height="416">
                                                    <img data-src="assets/images/media/landing/5.map/map-eng@xxl.webp"
                                                    src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22680%22%20height=%22416%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20680%20416%22%3E%3C/svg%3E"
                                                    alt="" width="680" height="416" draggable="false">
                                                </picture>
                                                <noscript>
                                                    <picture class=" img-full" draggable="false">
                                                    <source srcset="assets/images/media/landing/5.map/map-eng@xxxl.webp"
                                                        media="(min-width: 1920px) and (min-height: 700px)" width="680" height="416">
                                                    <img src="assets/images/media/landing/5.map/map-eng%40xxl.webp" alt="" width="680"
                                                        height="416" draggable="false">
                                                    </picture>
                                                </noscript>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="project-options">
                                <div class="row row--middle-lg">
                                    <div class="col col--lg-5 col--md-5 col--12 pl-1">
                                        <h2 class="h2 leading-trim">Plot Options</h2>
                                        <p>
                                            A Plot That Gives You the Freedom to Build Your Way.
                                        </p>
                                        <div class="project-plot-options">
                                            <span>100 Sq. Yards</span>
                                            <span>125 Sq. Yards</span>
                                            <span>150 Sq. Yards</span>
                                            <span>179 Sq. Yards</span>
                                        </div>
                                        <small>
                                            *Plot sizes and availability subject to inventory.
                                        </small>
                                        <div class="project-option-action">
                                            <!-- <a href="#" class="btn btn--primary btn--clone btn--text-small is-hidden--sm-down btn--cloned" data-plugin=" button" data-button-clone-content="true">
                                                <span class="btn__content">
                                                    <span class="btn__text btn__text--clone">
                                                        CHECK AVAILABLE PLOTS
                                                        <svg class="icon icon-arrow-right" width="14" height="16" aria-hidden="true"
                                                            viewBox="0 0 14 16" style="--icon-width: 14; --icon-height: 16;">
                                                            <use href="assets/images/icons.svg#arrow-right"
                                                                xlink:href="assets/images/icons.svg#arrow-right"></use>
                                                        </svg>
                                                    </span>
                                                </span>
                                            </a> -->
                                            <a href="# class="btn btn--secondary  golden mobbtngolden" 
                                                style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                                CHECK AVAILABLE PLOTS   <span class="blogs-view-arrow">&#8594;</span>         
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col col--lg-7 col--md-7 col--12 pr-1">
                                        <div class="project-media project-plot-image">
                                            <!-- <span>PLOT IMAGE</span> -->
                                             <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                                                data-plugin="appear " draggable="false">
                                                <source data-srcset="assets/images/media/green_bhomi/xxxl.webp"
                                                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                                    media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                                <source data-srcset="assets/images/media/green_bhomi/xxl.webp"
                                                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                                    media="(min-width: 1200px) and (min-height: 500px)" width="720" height="900">
                                                <source data-srcset="assets/images/media/green_bhomi/md.webp"
                                                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                                    media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                    width="720" height="900">
                                                <img data-src="assets/images/media/green_bhomi/xs.webp"
                                                    src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                                    alt="" width="720" height="900" data-plugin="parallax" data-parallax-clamp="true"
                                                    data-parallax--200-0="{&quot;transform&quot;: &quot;scale(1.2)&quot;}"
                                                    data-parallax--400-0="{&quot;transform&quot;: &quot;scale(1.0)&quot;}"
                                                    draggable="false">
                                            </picture>
                                            <noscript>
                                                <picture class=" img-full parallax-image-move" draggable="false">
                                                    <source srcset="assets/images/media/green_bhomi/xxxl.webp"
                                                    media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                                    <source srcset="assets/images/media/green_bhomi/xxl.webp"
                                                    media="(min-width: 1200px) and (min-height: 500px)" width="720" height="900">
                                                    <source srcset="assets/images/media/green_bhomi/md.webp"
                                                    media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                    width="720" height="900">
                                                    <img src="assets/images/media/green_bhomi/xs.webp" alt="" width="720"
                                                    height="900" data-plugin="parallax" data-parallax-clamp="true"
                                                    data-parallax--200-0="{&quot;transform&quot;: &quot;scale(1.2)&quot;}"
                                                    data-parallax--400-0="{&quot;transform&quot;: &quot;scale(1.0)&quot;}"
                                                    draggable="false">
                                                </picture>
                                            </noscript>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                            <div class="project-experience">
                                <div class="row g-3 pl-1 pr-1">
                                    <div class="col col--lg-3 col--md-6 col--12">
                                        <div class="project-experience-intro">
                                            <h2>Experience<br>Green Gold</h2>
                                            <p> A Lifestyle Surrounded by Greenery </p>
                                            <a href="<?php echo base_url('gallery'); ?>" class="btn btn--secondary golden mobbtngolden" 
                                                style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                                VIEW GALLERY   <span class="blogs-view-arrow">&#8594;</span>         
                                            </a>
                                        </div>
                                    </div>
                                    
                                    <!-- Large Gallery Image (col--lg-3) -->
                                    <div class="col col--lg-3 col--md-6 col--12">
                                        <div class="project-media project-gallery-large">
                                            <img src="<?php echo base_url('assets/images/media/green_bhomi/gallery_1.webp'); ?>" alt="Gallery Image 01" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                    </div>
                                    
                                    <!-- Small Gallery Image 1 (col--lg-2) -->
                                    <div class="col col--lg-2 col--md-4 col--12">
                                        <div class="project-media project-gallery-small">
                                            <img src="<?php echo base_url('assets/images/media/green_bhomi/gallery_2.webp'); ?>" alt="Gallery Image 02" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                    </div>
                                    
                                    <!-- Small Gallery Image 2 (col--lg-2) -->
                                    <div class="col col--lg-2 col--md-4 col--12">
                                        <div class="project-media project-gallery-small">
                                            <img src="<?php echo base_url('assets/images/media/green_bhomi/gallery_3.webp'); ?>" alt="Gallery Image 03" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                    </div>
                                    
                                    <!-- Small Gallery Image 3 (col--lg-2) -->
                                    <div class="col col--lg-2 col--md-4 col--12">
                                        <div class="project-media project-gallery-small">
                                            <img src="<?php echo base_url('assets/images/media/green_bhomi/gallery_4.webp'); ?>" alt="Gallery Image 04" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="project-cta">
                                <div class="px-layout">
                                    <h2 class="h2 leading-trim"  style="color: #d7ab3e;">
                                        Your Plot. Your Plans. Your Future.
                                    </h2>
                                    <p>
                                        Join a thriving community at BST Green Bhoomi.
                                    </p>
                                    <div class="project-actions project-actions-center">
                                        <!-- <a href="#" class="btn btn--primary btn--clone btn--text-small is-hidden--sm-down btn--cloned" data-plugin=" button" data-button-clone-content="true">
                                            <span class="btn__content">
                                                <span class="btn__text btn__text--clone">
                                                    DOWNLOAD BROCHURE
                                                    <svg class="icon icon-arrow-right" width="14" height="16" aria-hidden="true"
                                                        viewBox="0 0 14 16" style="--icon-width: 14; --icon-height: 16;">
                                                        <use href="assets/images/icons.svg#arrow-right"
                                                            xlink:href="assets/images/icons.svg#arrow-right"></use>
                                                    </svg>
                                                </span>
                                            </span>
                                        </a> -->
                                        <a href="<?php echo base_url('assets/uploads/brochure.pdf'); ?>" class="btn btn--secondary  golden mobbtngolden" 
                                            style="border:none !important;display: inline-flex; align-items: center; justify-content: center; color: #2a2f31 !important;">
                                            Download Brochure   <span class="blogs-view-arrow">&#8594;</span>         
                                        </a>
                                        <a href="#callback-modal" data-callback-tab="call" class="btn btn--secondary btn--clone btn--text-small is-hidden--sm-down btn--cloned  call js-open-call-tab" data-plugin=" button" data-button-clone-content="true">
                                            <span class="btn__content">
                                                <span class="btn__text btn__text--clone">
                                                    SCHEDULE A SITE VISIT
                                                    <svg class="icon icon-arrow-right" width="14" height="16" aria-hidden="true"
                                                        viewBox="0 0 14 16" style="--icon-width: 14; --icon-height: 16;">
                                                        <use href="assets/images/icons.svg#arrow-right"
                                                            xlink:href="assets/images/icons.svg#arrow-right"></use>
                                                    </svg>
                                                </span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </main>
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
<!DOCTYPE html>
<html dir="ltr" lang="en" class="has-hover no-js not-ready">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>BST Developers | Residences</title>
    <style>
        .js.not-ready,
        .js.not-ready * {
            transition: none !important;
        }
    </style>
    <link rel="stylesheet" href="assets/stylesheets/theme.css">
    <link rel="stylesheet" href="assets/stylesheets/flats.css">
    <link rel="stylesheet" href="assets/stylesheets/news.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
    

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
    <div class="page-content-wrapper ui-light-background" data-barba="container" data-barba-namespace="page" data-plugin="utmSave">
        <div class="page-content-wrapper__inner js-page-content-wrapper">
            <?php $this->load->view("common/header"); ?>
            <div class="page-content js-page-content">
                <main id="top">
                    <section class="section ui-dark ui-background" data-scroll-section>
                        <?php if(!empty($intro)): ?>
                        <div class="a-intro sticky sticky--full-height sticky--under-next" id="intro" data-plugin="reveal" data-scroll-snap-point='[{ "viewport": 0, "element": 0 }]'>
                            <div class="sticky__layer sticky__layer--sticky" data-scroll data-scroll-sticky data-scroll-target="#intro">
                                <div class="a-intro__inner px-layout pb-layout">
                                    <div class="a-intro__background background background--bottom background--cover">
                                        <div class="dim dim--about"></div>
                                        <picture class="is-invisible--js is-hidden--no-js img-cover parallax-image-move" data-parallax-clamp="true" data-parallax-enable-mq="null" data-parallax-0-0="{&quot;transform&quot;: &quot;scale(1.1)&quot;}" data-parallax--100-0="{&quot;transform&quot;: &quot;scale(1)&quot;}"
                                        data-plugin="appear  parallax" draggable="false">
                                            <source data-srcset="<?php echo $intro['image_xxxl'];?>" srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                            media="(min-width: 1920px) and (min-height: 700px)" width="1440" height="900">
                                            <source data-srcset="<?php echo $intro['image_xxl'];?>" srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                            media="(min-width: 1440px) and (min-height: 700px)" width="1440" height="900">
                                            <source data-srcset="<?php echo $intro['image_md'];?>" srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                            media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)" width="1440" height="900">
                                            <img data-src="<?php echo $intro['image_xs'];?>" src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%221280%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%201280%22%3E%3C/svg%3E"
                                            alt="" width="720" height="1280" draggable="false">
                                        </picture>
                                        <noscript>
                                            <picture class=" img-cover parallax-image-move" data-parallax-clamp="true" data-parallax-enable-mq="null" data-parallax-0-0="{&quot;transform&quot;: &quot;scale(1.1)&quot;}" data-parallax--100-0="{&quot;transform&quot;: &quot;scale(1)&quot;}" data-plugin=" parallax"
                                            draggable="false">
                                                <source srcset="<?php echo $intro['image_xxxl'];?>" media="(min-width: 1920px) and (min-height: 700px)" width="1440" height="900">
                                                <source srcset="<?php echo $intro['image_xxl'];?>" media="(min-width: 1440px) and (min-height: 700px)" width="1440" height="900">
                                                <source srcset="<?php echo $intro['image_md'];?>" media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)" width="1440" height="900">
                                                <img src="<?php echo $intro['image_xs'];?>" alt="" width="720" height="1280" draggable="false">
                                            </picture>
                                        </noscript>
                                    </div>
                                    <div class="a-intro__content p-relative overlayshadow">
                                        <h1 class="h1-sm goldenColor leading-trim " data-reveal="title">
                                            <?php echo $intro['title'];?>
                                        </h1>
                                    
                                        <div class="a-intro__subtitle mt-1  pr-6">
                                            <p class="text-a1 leading-trim" data-reveal="title" data-reveal-distance="100px"><?php echo $intro['sub_title'];?></p>
                                        </div>
                                    </div>
                                    <a class="btn a-intro__next btn--outline btn--square btn--sm p-relative" href="#a-about" aria-label="К следующей секции">
                                        <span class="btn__content">
                                        <span class="btn__icon ">
                                            <svg class="icon icon-arrow-down" width="14" height="16"
                                                aria-hidden="true" viewBox="0 0 14 16"
                                                style="--icon-width: 14; --icon-height: 16;">
                                                <use href="assets/images/icons.svg#arrow-down"
                                                    xlink:href="assets/images/icons.svg#arrow-down">
                                                </use>
                                            </svg>
                                        </span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="flats pb-2:md pt-1" id="flats" data-themed-class="ui-dark">
                            <div class="flats__gradient background background--cover">
                                <div></div>
                                <div></div>
                                <div></div>
                                <div></div>
                            </div>
                            <div class="flats__content mt-1:lg">
                                    <form class="js-ajax-filters js-ajax-filters-inline">
                                        <div
                                            class="row"
                                            data-plugin="parallax"
                                            data-parallax-enable-mq="md-down"
                                            data-parallax-clamp="true"
                                            data-parallax-0-0='{"--opacity": "0", "--z-index": "-1"}'
                                            data-parallax-0-1='{"--opacity": "0", "--z-index": "2"}'
                                            data-parallax-0-2='{"--opacity": "1", "--z-index": "2"}'
                                            data-parallax-100-98='{"--opacity": "1", "--z-index": "2"}'
                                            data-parallax-100-99='{"--opacity": "0", "--z-index": "2"}'
                                            data-parallax-100-100='{"--opacity": "0", "--z-index": "-1"}'
                                        >
                                            <!-- PROJECT STATUS FILTER -->
                                            <div class="col col--xs-4 col--lg-12 flats__col pt-0.5 pt-0:lg pl-2:lg px-layout pl-0:lg pb-1 pb-0.5:lg p-relative project-filter">
                                                <button type="button" class="project-filter__btn active" data-filter="all">All Projects</button>
                                                <button type="button" class="project-filter__btn" data-filter="delivered">Delivered</button>
                                                <button type="button" class="project-filter__btn" data-filter="upcoming">Upcoming</button>
                                            </div>
                                            <div class="col col--xs-4 col--lg-12 flats__col pt-0.5 pt-0:lg pl-2:lg px-layout pl-0:lg pb-1 pb-0.5:lg p-relative">
                                                
                                                <ul class="blog-listing">

                                                    <?php if (!empty($projects)): ?>
                                                        <?php foreach ($projects as $project): ?>
                                                            <?php
                                                                $projectStatus = strtolower(trim($project['project_status']));

                                                                $projectUrl = !empty($project['slug'])
                                                                    ? base_url($project['slug'])
                                                                    : 'javascript:;';

                                                                $imageXs = !empty($project['image_xs'])
                                                                    ? base_url($project['image_xs']) : '';

                                                                $imageMd = !empty($project['image_md'])
                                                                    ? base_url($project['image_md']) : $imageXs;

                                                                $imageXxl = !empty($project['image_xxl'])
                                                                    ? base_url($project['image_xxl']) : $imageMd;

                                                                $imageXxxl = !empty($project['image_xxxl'])
                                                                    ? base_url($project['image_xxxl']) : $imageXxl;
                                                            ?>

                                                            <li class="blog-list-item"
                                                                data-status="<?= html_escape($projectStatus); ?>">

                                                                <a href="<?= html_escape($projectUrl); ?>"
                                                                class="blog-card"
                                                                target="<?= !empty($project['slug']) ? '_blank' : '_self'; ?>">

                                                                    <div class="blog-card__image">

                                                                        <picture
                                                                            class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                                                                            data-plugin="appear"
                                                                            draggable="false">

                                                                            <source
                                                                                data-srcset="<?= html_escape($imageXxxl); ?>"
                                                                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                                media="(min-width: 1920px) and (min-height: 700px)"
                                                                                width="640"
                                                                                height="854">

                                                                            <source
                                                                                data-srcset="<?= html_escape($imageXxl); ?>"
                                                                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                                media="(min-width: 1440px) and (min-height: 700px)"
                                                                                width="640"
                                                                                height="854">

                                                                            <source
                                                                                data-srcset="<?= html_escape($imageMd); ?>"
                                                                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                                width="640"
                                                                                height="854">

                                                                            <img
                                                                                data-src="<?= html_escape($imageXs); ?>"
                                                                                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                                alt="<?= html_escape($project['project_name']); ?>"
                                                                                width="640"
                                                                                height="854"
                                                                                draggable="false">

                                                                        </picture>

                                                                        <noscript>
                                                                            <picture class="img-full parallax-image-move"
                                                                                    draggable="false">

                                                                                <source
                                                                                    srcset="<?= html_escape($imageXxxl); ?>"
                                                                                    media="(min-width: 1920px) and (min-height: 700px)"
                                                                                    width="640"
                                                                                    height="854">

                                                                                <source
                                                                                    srcset="<?= html_escape($imageXxl); ?>"
                                                                                    media="(min-width: 1440px) and (min-height: 700px)"
                                                                                    width="640"
                                                                                    height="854">

                                                                                <source
                                                                                    srcset="<?= html_escape($imageMd); ?>"
                                                                                    media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                                    width="640"
                                                                                    height="854">

                                                                                <img
                                                                                    src="<?= html_escape($imageXs); ?>"
                                                                                    alt="<?= html_escape($project['project_name']); ?>"
                                                                                    width="640"
                                                                                    height="854"
                                                                                    draggable="false">

                                                                            </picture>
                                                                        </noscript>

                                                                    </div>

                                                                    <div class="blog-card__body">

                                                                        <div class="blog-card__category-wrapper">

                                                                            <div class="blog-card__category">
                                                                                <span>
                                                                                    <?= html_escape($project['project_category']); ?>
                                                                                </span>
                                                                            </div>

                                                                            <div class="blog-card__category blog-card__status">
                                                                                <span>
                                                                                    <?= html_escape($project['project_status']); ?>
                                                                                </span>
                                                                            </div>

                                                                        </div>

                                                                        <h2 class="blog-card__title">
                                                                            <?= html_escape($project['project_name']); ?>
                                                                        </h2>

                                                                        <p class="blog-card__description">
                                                                            <?= html_escape($project['short_description']); ?>
                                                                        </p>

                                                                    </div>

                                                                </a>

                                                            </li>

                                                        <?php endforeach; ?>

                                                    <?php else: ?>

                                                        <li class="blog-list-item">
                                                            <p>No projects available.</p>
                                                        </li>

                                                    <?php endif; ?>

                                                </ul>
   
                                            <!-- <ul class="blog-listing">
                                                    <li class="blog-list-item"  data-status="delivered">
                                                        <a href="<?= base_url('greenbhoomi') ?>" target="_blank" class="blog-card">
                                                            <div class="blog-card__image">
                                                                <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move" data-plugin="appear " draggable="false">
                                                                        <source
                                                                            data-srcset="<?= base_url('assets/images/media/landing/3.nature/green_bhoomi_xxxl.webp') ?>"
                                                                            srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                            media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                            height="854">
                                                                        <source
                                                                            data-srcset="<?= base_url('assets/images/media/landing/3.nature/green_bhoomi_xxl.webp') ?>"
                                                                            srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                            media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                            height="854">
                                                                        <source
                                                                            data-srcset="<?= base_url('assets/images/media/landing/3.nature/green_bhoomi_md.webp') ?>"
                                                                            srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                            media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                            width="640" height="854">
                                                                        <img
                                                                            data-src="<?= base_url('assets/images/media/landing/3.nature/green_bhoomi_xs.webp') ?>"
                                                                            src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                            alt="" width="640" height="854" draggable="false">
                                                                    </picture>
                                                                    <noscript>
                                                                        <picture class=" img-full parallax-image-move" draggable="false">
                                                                            <source
                                                                            srcset="<?= base_url('assets/images/media/landing/3.nature/green_bhoomi_xxxl.webp') ?>"
                                                                            media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                            height="854">
                                                                            <source
                                                                            srcset="<?= base_url('assets/images/media/landing/3.nature/green_bhoomi_xxl.webp') ?>"
                                                                            media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                            height="854">
                                                                            <source
                                                                            srcset="<?= base_url('assets/images/media/landing/3.nature/green_bhoomi_md.webp') ?>"
                                                                            media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                            width="640" height="854">
                                                                            <img
                                                                            src="<?= base_url('assets/images/media/landing/3.nature/green_bhoomi_xs.webp') ?>"
                                                                            alt="" width="640" height="854" draggable="false">
                                                                        </picture>
                                                                    </noscript>
                                                            </div>
                                                            <div class="blog-card__body">
                                                                <div class="blog-card__category-wrapper">
                                                                    <div class="blog-card__category">
                                                                        <span>Residential</span>
                                                                    </div>
                                                                    <div class="blog-card__category blog-card__status">
                                                                        <span>Delivered</span>
                                                                    </div>
                                                                </div>
                                                                <h2 class="blog-card__title">BST Green Bhoomi</h2>
                                                                <p class="blog-card__description">
                                                                    <?php
                                                                        $text = "A thoughtfully planned plotted development strategically located near the
                                                                            Dwarka Expressway, offering exceptional connectivity and long-term investment
                                                                            potential.";
                                                                        // echo truncateText($text, 200);
                                                                        echo $text;
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item"  data-status="delivered">
                                                        <a href="<?= base_url('greengold') ?>" target="_blank" class="blog-card">
                                                            <div class="blog-card__image">
                                                                <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move" data-plugin="appear " draggable="false">
                                                                    <source
                                                                        data-srcset="<?= base_url('assets/images/media/landing/3.nature/green_gold_xxxl.webp') ?>"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?= base_url('assets/images/media/landing/3.nature/green_gold_xxl.webp') ?>"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?= base_url('assets/images/media/landing/3.nature/green_gold_md.webp') ?>"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                    <img
                                                                        data-src="<?= base_url('assets/images/media/landing/3.nature/green_gold_xs.webp') ?>"
                                                                        src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                </picture>
                                                                <noscript>
                                                                    <picture class=" img-full parallax-image-move" draggable="false">
                                                                        <source
                                                                        srcset="<?= base_url('assets/images/media/landing/3.nature/green_gold_xxxl.webp') ?>"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?= base_url('assets/images/media/landing/3.nature/green_gold_xxl.webp') ?>"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?= base_url('assets/images/media/landing/3.nature/green_gold_md.webp') ?>"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                        <img
                                                                        src="<?= base_url('assets/images/media/landing/3.nature/green_gold_xs.webp') ?>"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                    </picture>
                                                                </noscript>
                                                            </div>
                                                            <div class="blog-card__body">
                                                                <div class="blog-card__category-wrapper">
                                                                    <div class="blog-card__category">
                                                                        <span>Residential</span>
                                                                    </div>
                                                                    <div class="blog-card__category blog-card__status">
                                                                        <span>Delivered</span>
                                                                    </div>
                                                                </div>
                                                                <h2 class="blog-card__title">BST Green Gold</h2>
                                                                <p class="blog-card__description">
                                                                    <?php
                                                                        $text = "Premium plotted spaces thoughtfully planned for those who value freedom, flexibility, and a well-connected lifestyle. Offering the opportunity to create a home or investment tailored to your vision.";
                                                                        // echo truncateText($text, 200);
                                                                        echo $text;
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item"  data-status="upcoming">
                                                        <a href="javascript:;" class="blog-card">
                                                            <div class="blog-card__image">
                                                                <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move" data-plugin="appear " draggable="false">
                                                                    <source
                                                                        data-srcset="<?php echo base_url('assets/images/media/landing/3.nature/entertainment_xxxl.webp'); ?>"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url('assets/images/media/landing/3.nature/entertainment_xxl.webp'); ?>"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url('assets/images/media/landing/3.nature/entertainment_md.webp'); ?>"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                    <img
                                                                        data-src="<?php echo base_url('assets/images/media/landing/3.nature/entertainment_xs.webp'); ?>"
                                                                        src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                </picture>
                                                                <noscript>
                                                                    <picture class=" img-full parallax-image-move" draggable="false">
                                                                        <source
                                                                        srcset="<?php echo base_url('assets/images/media/landing/3.nature/entertainment_xxxl.webp'); ?>"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url('assets/images/media/landing/3.nature/entertainment_xxl.webp'); ?>"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url('assets/images/media/landing/3.nature/entertainment_md.webp'); ?>"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                        <img
                                                                        src="<?php echo base_url('assets/images/media/landing/3.nature/entertainment_xs.webp'); ?>"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                    </picture>
                                                                </noscript>
                                                            </div>
                                                            <div class="blog-card__body">
                                                                <div class="blog-card__category-wrapper">
                                                                    <div class="blog-card__category">
                                                                        <span>Recreational</span>
                                                                    </div>
                                                                    <div class="blog-card__category blog-card__status">
                                                                        <span>Upcoming</span>
                                                                    </div>
                                                                </div>
                                                                <h2 class="blog-card__title">Entertainment Center</h2>
                                                                <p class="blog-card__description">
                                                                    <?php
                                                                        $text = "A vibrant entertainment destination designed for families and communities to enjoy leisure, recreation, dining, and memorable experiences in a lively modern environment.";
                                                                        // echo truncateText($text, 200);
                                                                        echo $text;
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item" data-status="upcoming">
                                                        <a href="javascript:;" class="blog-card">
                                                            <div class="blog-card__image">
                                                                <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move" data-plugin="appear " draggable="false">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/hospitality_xxxl.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/hospitality_xxl.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/hospitality_md.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                    <img
                                                                        data-src="<?php echo base_url(); ?>assets/images/media/landing/3.nature/hospitality_xs.webp"
                                                                        src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                </picture>
                                                                <noscript>
                                                                    <picture class=" img-full parallax-image-move" draggable="false">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/hospitality_xxxl.webp"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/hospitality_xxl.webp"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/hospitality_md.webp"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                        <img
                                                                        src="<?php echo base_url(); ?>assets/images/media/landing/3.nature/hospitality_xs.webp"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                    </picture>
                                                                </noscript>
                                                            </div>
                                                            <div class="blog-card__body">
                                                                <div class="blog-card__category-wrapper">
                                                                    <div class="blog-card__category">
                                                                        <span>Commercial</span>
                                                                    </div>
                                                                    <div class="blog-card__category blog-card__status">
                                                                        <span>Upcoming</span>
                                                                    </div>
                                                                </div>
                                                                <h2 class="blog-card__title">Hospitality</h2>
                                                                <p class="blog-card__description">
                                                                    <?php
                                                                        $text = "BST is expanding into hospitality by developing premium destinations that blend comfort, contemporary design, and memorable guest experiences, catering to both leisure and business travellers.";
                                                                        // echo truncateText($text, 200);
                                                                        echo $text;
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item" data-status="upcoming">
                                                        <a href="javascript:;" class="blog-card">
                                                            <div class="blog-card__image">
                                                                <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move" data-plugin="appear " draggable="false">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/luxury_villa_xxxl.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/luxury_villa_xxl.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/luxury_villa_md.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                    <img
                                                                        data-src="<?php echo base_url(); ?>assets/images/media/landing/3.nature/luxury_villa_xs.webp"
                                                                        src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                </picture>
                                                                <noscript>
                                                                    <picture class=" img-full parallax-image-move" draggable="false">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/luxury_villa_xxxl.webp"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/luxury_villa_xxl.webp"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/luxury_villa_md.webp"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                        <img
                                                                        src="<?php echo base_url(); ?>assets/images/media/landing/3.nature/luxury_villa_xs.webp"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                    </picture>
                                                                </noscript>
                                                            </div>
                                                            <div class="blog-card__body">
                                                                <div class="blog-card__category-wrapper">
                                                                    <div class="blog-card__category">
                                                                        <span>Residential</span>
                                                                    </div>
                                                                    <div class="blog-card__category blog-card__status">
                                                                        <span>Upcoming</span>
                                                                    </div>
                                                                </div>
                                                                <h2 class="blog-card__title">Luxury Villas</h2>
                                                                <p class="blog-card__description">
                                                                    <?php
                                                                        $text = "Exclusive luxury villas crafted for refined living, offering spacious interiors, elegant architecture, private outdoor spaces, and a sophisticated lifestyle within a thoughtfully planned community.";
                                                                        // echo truncateText($text, 200);
                                                                        echo $text;
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item" data-status="upcoming">
                                                        <a href="javascript:;" class="blog-card">
                                                            <div class="blog-card__image">
                                                                <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move" data-plugin="appear " draggable="false">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/sco_xxxl.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/sco_xxl.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/sco_md.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                    <img
                                                                        data-src="<?php echo base_url(); ?>assets/images/media/landing/3.nature/sco_xs.webp"
                                                                        src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                </picture>
                                                                <noscript>
                                                                    <picture class=" img-full parallax-image-move" draggable="false">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/sco_xxxl.webp"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/sco_xxl.webp"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/sco_md.webp"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                        <img
                                                                        src="<?php echo base_url(); ?>assets/images/media/landing/3.nature/sco_xs.webp"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                    </picture>
                                                                </noscript>
                                                            </div>
                                                            <div class="blog-card__body">
                                                                <div class="blog-card__category-wrapper">
                                                                    <div class="blog-card__category">
                                                                        <span>Commercial</span>
                                                                    </div>
                                                                    <div class="blog-card__category blog-card__status">
                                                                        <span>Upcoming</span>
                                                                    </div>
                                                                </div>
                                                                <h2 class="blog-card__title">High End SCOs</h2>
                                                                <p class="blog-card__description">
                                                                    <?php
                                                                        $text = "A premium commercial destination crafted for ambitious businesses, discerning investors, and modern brands. Designed to offer high visibility, flexible spaces, and an upscale environment for thriving retail and corporate experiences.";
                                                                        // echo truncateText($text, 200);
                                                                        echo $text;
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item" data-status="upcoming">
                                                        <a href="javascript:;" class="blog-card">
                                                            <div class="blog-card__image">
                                                                <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move" data-plugin="appear " draggable="false">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/highrise_xxxl.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/highrise_xxl.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                    <source
                                                                        data-srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/highrise_md.webp"
                                                                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                    <img
                                                                        data-src="<?php echo base_url(); ?>assets/images/media/landing/3.nature/highrise_xs.webp"
                                                                        src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                </picture>
                                                                <noscript>
                                                                    <picture class=" img-full parallax-image-move" draggable="false">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/highrise_xxxl.webp"
                                                                        media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/highrise_xxl.webp"
                                                                        media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                                                        height="854">
                                                                        <source
                                                                        srcset="<?php echo base_url(); ?>assets/images/media/landing/3.nature/highrise_md.webp"
                                                                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                                        width="640" height="854">
                                                                        <img
                                                                        src="<?php echo base_url(); ?>assets/images/media/landing/3.nature/highrise_xs.webp"
                                                                        alt="" width="640" height="854" draggable="false">
                                                                    </picture>
                                                                </noscript>
                                                            </div>
                                                            <div class="blog-card__body">
                                                                <div class="blog-card__category-wrapper">
                                                                    <div class="blog-card__category">
                                                                        <span>Residential</span>
                                                                    </div>
                                                                    <div class="blog-card__category blog-card__status">
                                                                        <span>Upcoming</span>
                                                                    </div>
                                                                </div>
                                                                <h2 class="blog-card__title">High Rise Cluster</h2>
                                                                <p class="blog-card__description">
                                                                    <?php
                                                                        $text = "A thoughtfully planned high-rise residential cluster designed to bring together contemporary architecture, elevated living, and vibrant community spaces. Offering panoramic views, modern amenities, and a refined lifestyle in a well-connected urban environment.";
                                                                        // echo truncateText($text, 200);
                                                                        echo $text;
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </a>
                                                    </li>
                                                </ul> -->
                                            </div>
                                            <!-- <div class="col col--xs-4 col--lg-12 text-center mt-0.5:lg pb-1 pb-0:lg px-layout pl-0:lg" data-themed-class="ui-dark">
                                                <a class="btn btn--outline btn--sm" tabindex="0" role="button">
                                                    <span class="btn__content"><span class="btn__text">show more</span></span>
                                                </a>
                                            </div> -->
                                        </div>
                                    </form>
                                </div>
                        </div>

                    </section>
                </main>
                <?php $this->load->view("common/footer"); ?>
            </div>
            <div class="js-modal">
                <?php $this->load->view("common/modal/callback"); ?>
                <?php $this->load->view("common/modal/favorite"); ?>
                <?php $this->load->view("common/modal/subscribe"); ?>
                <?php $this->load->view("common/modal/subscribe_penthouse"); ?>
                <?php $this->load->view("common/modal/subscribe_townhouse"); ?>
                <?php $this->load->view("common/modal/favorite_email"); ?>
                <?php $this->load->view("common/modal/menu"); ?>
                <?php $this->load->view("common/modal/menu_picker"); ?>
            </div>
        </div>
    </div>
    <?php $this->load->view("common/cookies"); ?>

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
    <script>
document.addEventListener("DOMContentLoaded", function () {

    const filterButtons = document.querySelectorAll(
        ".project-filter__btn"
    );

    const projectItems = document.querySelectorAll(
        ".blog-listing .blog-list-item"
    );

    filterButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            // Remove active class from all buttons
            filterButtons.forEach(function (btn) {
                btn.classList.remove("active");
            });

            // Add active class to clicked button
            this.classList.add("active");

            const selectedFilter = this.getAttribute("data-filter");

            // Filter projects
            projectItems.forEach(function (item) {

                const projectStatus = item.getAttribute("data-status");

                if (
                    selectedFilter === "all" ||
                    projectStatus === selectedFilter
                ) {
                    item.classList.remove("is-filtered");
                } else {
                    item.classList.add("is-filtered");
                }

            });

        });

    });

});
</script>
    <script fetchpriority="low" src="assets/javascripts/flats.js"></script>
</body>

</html>
<style>
/* ==========================================
   BLOG LISTING WRAPPER
========================================== */

/* Category Wrapper */
.blog-card__category-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    gap: 10px;
    margin-bottom: 12px;
}

/* Category */
.blog-card__category {
    margin-bottom: 0;
}


.blog-card__category span {
    display: inline-block;

    padding: 5px 12px;

    border: 1px solid rgba(190, 151, 70, 0.65);
    border-radius: 30px;

    color: #c5b99b;

    font-size: 13px;
    font-weight: 400;
    letter-spacing: 1.3px;
    text-transform: uppercase;
} 

/* Delivered Status */
.blog-card__status span {
    background: #e6f4ea;
    color: #218838;
    border: 1px solid #b7dfc1;
}

/* Mobile */
@media (max-width: 480px) {
    .blog-card__category-wrapper {
        gap: 6px;
    }

    .blog-card__category span {
        font-size: 11px;
        padding: 4px 8px;
    }
}

.blog-listing {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    padding: 0;
    margin: 0;
    list-style: none;
    width: 100%;
}

.blog-list-item {
    list-style: none;
    width: 100%;
    min-width: 0;
    height: 100%;
    margin: 0;
}

/* ==========================================
   BLOG CARD
========================================== */

.blog-card {
    display: flex;
    flex-direction: column;
    width: 100%;
    height: 100%;
    overflow: hidden;
    text-decoration: none !important;

    background: linear-gradient(
        145deg,
        #123a2c 0%,
        #092b20 55%,
        #06271d 100%
    );

    border: 1.5px solid rgba(190, 151, 70, 0.65);
    border-radius: 22px;

    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);

    transition: all 0.35s ease;
}

.blog-card:hover {
    border-color: #c99c42;

    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);

    transform: translateY(-5px);
}

/* ==========================================
   BLOG IMAGE
========================================== */

.blog-card__image {
    width: 100%;
    height: auto;
    overflow: hidden;
    background: #123a2c;
}

.blog-card__image img {
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 10;
    object-fit: cover;

    transition: transform 0.6s ease;
}

.blog-card:hover .blog-card__image img {
    transform: scale(1.04);
}

/* ==========================================
   BLOG BODY
========================================== */

.blog-card__body {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 25px 30px 22px;
    min-width: 0;
}


/* ==========================================
   BLOG TITLE
========================================== */

.blog-card__title {
    margin: 0 0 15px;

    color: #dcae40;

    font-size: 25px;
    font-weight: 400;
    line-height: 1.3;

    transition: color 0.3s ease;
}

.blog-card:hover .blog-card__title {
    color: #f0c45b;
}

/* ==========================================
   BLOG DESCRIPTION
========================================== */

.blog-card__description {
    margin: 0 0 25px;
    color: #c1c4bd;
    font-size: 18px;
    font-weight: 400;
    line-height: 1.65;
    text-align: justify;
}

/* ==========================================
   BLOG STATISTICS
========================================== */

.blog-card__statistics {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: flex-start;

    flex-wrap: nowrap;
    gap: 16px;

    width: 100%;
    margin-top: auto;
    padding-top: 15px;

    border-top: 1px solid rgba(190, 151, 70, 0.25);
}

.blog-stat {
    display: inline-flex;
    flex-direction: row;
    align-items: center;

    gap: 7px;

    white-space: nowrap;
    flex-shrink: 0;

    color: #bfc3bb;
    font-size: 15px;
    font-weight: 400;
}

.blog-stat i {
    font-size: 20px;
}

/* Likes */
.blog-stat__likes {
    color: #ff4545;
}

/* Comments */
.blog-stat__comments {
    color: #d6d6d6;
}

/* Views */
.blog-stat__views {
    color: #e8c16c;
}

/* Statistics Hover */
.blog-stat:hover i {
    transform: scale(1.15);
}

.blog-stat i {
    transition: transform 0.3s ease;
}

/* ==========================================
   TABLET RESPONSIVE
========================================== */
@media (max-width: 1199px) {
    .blog-listing {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }
}

@media (max-width: 991px) {

    .blog-listing {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .blog-card__body {
        padding: 20px;
    }

    .blog-card__title {
        font-size: 21px;
    }

    .blog-card__description {
        font-size: 15px;
    }

    .blog-card__statistics {
        gap: 12px;
    }

    .blog-stat {
        font-size: 13px;
        gap: 5px;
    }

    .blog-stat i {
        font-size: 17px;
    }
}

/* ==========================================
   MOBILE RESPONSIVE
========================================== */

@media (max-width: 767px) {

    .blog-listing {
        grid-template-columns: 1fr;
        gap: 22px;
    }

    .blog-card {
        border-radius: 15px;
    }

    .blog-card__image img {
        aspect-ratio: 16 / 9;
    }

    .blog-card__body {
        padding: 20px;
    }

    .blog-card__category span {
        font-size: 12px;
        padding: 6px 11px;
    }

    .blog-card__title {
        font-size: 21px;
        line-height: 1.35;
    }

    .blog-card__description {
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .blog-card__statistics {
        gap: 15px;
        padding-top: 13px;
    }

    .blog-stat {
        font-size: 13px;
        gap: 5px;
    }

    .blog-stat i {
        font-size: 16px;
    }
}

/* ==========================================
   SMALL MOBILE
========================================== */

@media (max-width: 380px) {

    .blog-card__body {
        padding: 15px;
    }

    .blog-card__statistics {
        gap: 9px;
    }

    .blog-stat {
        font-size: 11px;
        gap: 4px;
    }

    .blog-stat i {
        font-size: 14px;
    }

}
.blog-card__status {
    margin-left: auto;
    text-align: right;
}

.blog-card__status span {
    display: inline-block;
    padding: 5px 12px;
    background: #e8f5e9;
    color: #2e7d32;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
/* ==========================================
   PROJECT FILTER TABS
========================================== */

.project-filter {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin: 0 0 35px;
}

.project-filter__btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 12px 30px;

    background: #10372a;
    color: #d5c9a8;

    border: 1px solid rgba(190, 151, 70, 0.5);
    border-radius: 30px;

    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.5px;

    cursor: pointer;
    transition: all 0.3s ease;
}

.project-filter__btn:hover {
    color: #fff;
    border-color: #c9a44c;
    background: #174b38;
}

.project-filter__btn.active {
    background: #c5a052;
    color: #102d22;
    border-color: #c5a052;
}

/* ==========================================
   PROJECT FILTER ANIMATION
========================================== */

.blog-list-item {
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.blog-list-item.is-filtered {
    display: none !important;
}

/* ==========================================
   RESPONSIVE FILTER
========================================== */

@media (max-width: 767px) {

    .project-filter {
        gap: 8px;
        margin-bottom: 25px;
    }

    .project-filter__btn {
        padding: 10px 20px;
        font-size: 12px;
    }

}

</style>

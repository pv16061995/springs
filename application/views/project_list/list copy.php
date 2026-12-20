<!doctype html>
<html dir="ltr" lang="en" class="has-hover no-js not-ready">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
        <title>BST Developers | Residences</title>
        <style>
            .js.not-ready,
            .js.not-ready * {
                transition: none !important;
            }
        </style>
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/theme.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/flats.css" />
        <script>
            document.documentElement.classList.remove("no-js");
            document.documentElement.classList.add("js");

            if (navigator.platform.toUpperCase().indexOf("WIN") >= 0) {
                document.documentElement.classList.add("is-win");
            }
        </script>

        <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"> -->

    </head>

    <body data-barba="wrapper">
        <?php $this->load->view("common/preloader"); ?>
        <div
            class="page-content-wrapper ui-light-background"
            data-barba="container"
            data-barba-namespace="page"
            data-plugin="utmSave"
        >
            <div class="page-content-wrapper__inner js-page-content-wrapper">
                <?php $this->load->view("common/header"); ?>
                <div class="page-content js-page-content">
                    <main id="top">
                        <section class="section ui-dark ui-background" data-scroll-section>
                            <div class="flats pb-2:md pt-4 pt-2:lg" id="flats" data-themed-class="ui-dark">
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
                                           
                                            <div class="col col--xs-4 col--lg-12 flats__col pt-0.5 pt-0:lg pl-2:lg px-layout pl-0:lg pb-1 pb-0.5:lg p-relative">
                                                <ul class="col col--xs-4 col--lg-12 flats__listt ui-light" data-themed-class='{"left": "ui-dark", "right": "ui-light", "mobile-left": "ui-light"}' >
                                                    <li class="blog-list-item">
                                                        <a href="<?= base_url('greenbhoomi') ?>" target="_blank" class="card card--apartment blog-card"  data-ajax-page-ignore-prefetch>
                                                            <div class="card__sizer blogg"></div>
                                                            <div class="card__content">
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

                                                                    <div class="blog-card__meta">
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
                                                                            echo truncateText($text, 70);
                                                                            // echo $text;
                                                                        ?>
                                                                    </p>

                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item">
                                                        <a href="<?= base_url('greengold') ?>" target="_blank" class="card card--apartment blog-card"  data-ajax-page-ignore-prefetch>
                                                            <div class="card__sizer blogg"></div>
                                                            <div class="card__content">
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

                                                                    <div class="blog-card__meta">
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
                                                                            echo truncateText($text, 70);
                                                                            // echo $text;
                                                                        ?>
                                                                    </p>

                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item">
                                                        <a href="javascript:;" class="card card--apartment blog-card"  data-ajax-page-ignore-prefetch>
                                                            <div class="card__sizer blogg"></div>
                                                            <div class="card__content">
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

                                                                    <div class="blog-card__meta">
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
                                                                            echo truncateText($text, 70);
                                                                            // echo $text;
                                                                        ?>
                                                                    </p>

                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item">
                                                        <a href="javascript:;" class="card card--apartment blog-card"  data-ajax-page-ignore-prefetch>
                                                            <div class="card__sizer blogg"></div>
                                                            <div class="card__content">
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

                                                                    <div class="blog-card__meta">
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
                                                                            echo truncateText($text, 70);
                                                                            // echo $text;
                                                                        ?>
                                                                    </p>

                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item">
                                                        <a href="javascript:;" class="card card--apartment blog-card"  data-ajax-page-ignore-prefetch>
                                                            <div class="card__sizer blogg"></div>
                                                            <div class="card__content">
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

                                                                    <div class="blog-card__meta">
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
                                                                            echo truncateText($text, 70);
                                                                            // echo $text;
                                                                        ?>
                                                                    </p>

                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="blog-list-item">
                                                        <a href="javascript:;" class="card card--apartment blog-card"  data-ajax-page-ignore-prefetch>
                                                            <div class="card__sizer blogg"></div>
                                                            <div class="card__content">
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
                                                                    <div class="blog-card__meta">
                                                                        <div class="blog-card__category">
                                                                            <span>Commercial</span>
                                                                        </div>

                                                                        <div class="blog-card__category blog-card__status">
                                                                            <span>Upcoming</span>
                                                                        </div>
                                                                    </div>
                                                                    <h2 class="blog-card__title">Hign End SCOs</h2>
                                                                    <p class="blog-card__description">
                                                                        <?php
                                                                            $text = "A premium commercial destination crafted for ambitious businesses, discerning investors, and modern brands. Designed to offer high visibility, flexible spaces, and an upscale environment for thriving retail and corporate experiences.";
                                                                            echo truncateText($text, 70);
                                                                            // echo $text;
                                                                        ?>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>

                                                    <li class="blog-list-item">
                                                        <a href="javascript:;" class="card card--apartment blog-card"  data-ajax-page-ignore-prefetch>
                                                            <div class="card__sizer blogg"></div>
                                                            <div class="card__content">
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
                                                                    <div class="blog-card__meta">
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
                                                                            echo truncateText($text, 70);
                                                                            // echo $text;
                                                                        ?>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <!-- <div
                                                class="col col--xs-4 col--lg-12 text-center mt-0.5:lg pb-1 pb-0:lg px-layout pl-0:lg"
                                                data-themed-class="ui-dark"
                                            >
                                                <a class="btn btn--outline btn--sm" tabindex="0" role="button">
                                                    <span class="btn__content"
                                                        ><span class="btn__text">show more</span></span
                                                    >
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

        <script fetchpriority="low" async src="<?php echo base_url(); ?>assets/javascripts/browser-message/browser-message.js"></script>

        <script fetchpriority="low" src="<?php echo base_url(); ?>assets/javascripts/shared.js"></script>

        <script>
            var LOCALES = {
                errors: {
                    email: "Please enter a valid email address",
                    required: "This field is required",
                    tel: "Please enter a valid phone number",
                    minlength: "Please enter at least {0} characters",

                    generic: "Connection error, please try again",
                    genericCode: "Error occurred, please try again",

                    // Passwords don't match
                    equalTo: "Passwords don't match",
                },
            };
        </script>

        <script fetchpriority="low" src="<?php echo base_url(); ?>assets/javascripts/flats.js"></script>
    </body>
</html>
<style>

/* ==========================================
   BLOG LISTING CARD
========================================== */

.blog-list-item {
    list-style: none;
    height: auto;
    margin-bottom: 25px;
}

.blog-card {
    display: flex;
    flex-direction: column;
    width: 100%;
    height: auto;
    overflow: hidden;
    text-decoration: none;
    background: #fff;
    border-radius: 8px;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}

.blog-card:hover {
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.10);
    transform: translateY(-4px);
}

.blog-card .card__content {
    display: flex;
    flex-direction: column;
    height: auto;
}

/* ==========================================
   BLOG IMAGE
========================================== */

.blog-card__image {
    display: block;
    width: 100%;
    height: auto;
    /* overflow: hidden; */
    background: #f5f5f5;
}

.blog-card__image picture {
    display: block;
    width: 100%;
    height: auto;
}

.blog-card__image img {
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 9;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.blog-card:hover .blog-card__image img {
    transform: scale(1.05);
}

/* ==========================================
   BLOG BODY
========================================== */

.blog-card__body {
    display: flex;
    flex-direction: column;
    padding: 20px;
    height: auto;
    flex: 1;
}

/* ==========================================
   BLOG CATEGORY
========================================== */

.blog-card__category {
    margin-bottom: 12px;
}

.blog-card__category span {
    display: inline-block;
    padding: 5px 12px;
    background: #f5f0e7;
    color: #a68a55;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    border-radius: 3px;
}

/* ==========================================
   BLOG TITLE
========================================== */

.blog-card__title {
    font-size: 22px;
    line-height: 1.4;
    font-weight: 600;
    color: #222;
    margin: 0 0 12px;
    transition: color 0.3s ease;
}

.blog-card:hover .blog-card__title {
    color: #a68a55;
}

/* ==========================================
   BLOG DESCRIPTION
========================================== */

.blog-card__description {
    font-size: 20px;
    line-height: 1.7;
    color: #777;
    margin: 0 0 18px;
    font-weight: 400;
}

/* ==========================================
   BLOG STATISTICS
========================================== */

.blog-card__statistics {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 22px;
    padding: 14px 0;
    margin-top: 0;
    border-top: 1px solid #eaeaea;
    border-bottom: 1px solid #eaeaea;
}

.blog-stat {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 13px;
    font-weight: 500;
    color: #777;
    transition: all 0.3s ease;
}

.blog-stat i {
    font-size: 15px;
    transition: transform 0.3s ease;
}

/* Views - Blue */
.blog-stat__views {
    color: #3498db;
}

/* Likes - Red */
.blog-stat__likes {
    color: #e74c3c;
}

/* Comments - Green */
.blog-stat__comments {
    color: #27ae60;
}

/* Statistics Hover */
.blog-stat:hover i {
    transform: scale(1.2);
}

.blog-stat .stat-count {
    color: #555;
    font-size: 18px;
}

/* ==========================================
   BLOG FOOTER
========================================== */

.blog-card__footer {
    display: block;
    margin-top: 15px;
    padding-top: 0;
}

.blog-card__read-more {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 14px;
    font-weight: 600;
    color: #62aaf7;
    transition: color 0.3s ease;
}

.blog-card__read-more i {
    font-size: 13px;
    transition: transform 0.3s ease;
}

.blog-card:hover .blog-card__read-more {
    color: #2676c5;
}

.blog-card:hover .blog-card__read-more i {
    transform: translateX(5px);
}

/* ==========================================
   RESPONSIVE DESIGN
========================================== */

@media (max-width: 991px) {

    .blog-card__title {
        font-size: 20px;
    }

    .blog-card__body {
        padding: 18px;
    }

}

@media (max-width: 767px) {

    .blog-list-item {
        margin-bottom: 20px;
    }

    .blog-card__image img {
        aspect-ratio: 16 / 9;
    }

    .blog-card__body {
        padding: 16px;
    }

    .blog-card__title {
        font-size: 19px;
        line-height: 1.4;
    }

    .blog-card__description {
        font-size: 13px;
        line-height: 1.7;
    }

    .blog-card__statistics {
        gap: 16px;
        padding: 12px 0;
    }
    .blog-stat {
        font-size: 12px;
    }
}
@media (max-width: 480px) {

    .blog-card__title {
        font-size: 18px;
    }

    .blog-card__statistics {
        gap: 14px;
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
.blog-card__meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    gap: 10px;
    /* margin-bottom: 15px; */
}
</style>
<!DOCTYPE html>
<html dir="ltr" lang="en" class="has-hover no-js not-ready">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
   <title>BST Developers | Infrastructure and amenities</title>
   <style>
      .js.not-ready,
      .js.not-ready * {
         transition: none !important;
      }

      .header__background {
         transform: translateY(0) !important;
         backdrop-filter: blur(15px);
         background: transparent;
         box-shadow: 0 0 0 1px var(--t-line);
      }
   </style>
   <link rel="stylesheet" href="assets/stylesheets/theme.css">
   <link rel="stylesheet" href="assets/stylesheets/infrastructure.css">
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
   <div class="page-content-wrapper ui-light-background" data-barba="container" data-barba-namespace="page"
      data-plugin="utmSave">
      <div class="page-content-wrapper__inner js-page-content-wrapper">
         <?php $this->load->view('common/header'); ?>
         <div class="page-content js-page-content">
            <main id="top">
               <section class="section ui-dark-background" data-scroll-section data-plugin="reveal">
                 <?php if(!empty($intro)): ?>
                  <div class="ui-dark ui-light-background i-intro sticky sticky--full-height sticky--under-next sticky--under-next:lg-up" id="i-intro"
                     data-scroll-snap-point='[{ "viewport": 0, "element": 0}, { "viewport": 0, "element": 33}]'>
                     <div class="is-hidden--sm-down" data-themed-class="ui-dark"></div>
                     <div class="sticky__layer sticky__layer--sticky sticky--full-height" data-scroll data-scroll-sticky
                        data-scroll-target="#i-intro">
                        <div class="i-intro__content p-relative" data-plugin="parallax" data-parallax-clamp="true"
                           data-parallax-measure-selector=".sticky" data-parallax-enable-mq="md-down"
                           data-parallax-0-0='{"height": "100svh"}' data-parallax--50-0='{"height": "70svh"}'>
                           <div class="background background--cover" data-plugin="parallax"
                              data-parallax-pattern="introImage">
                              <picture class=" img-cover" data-parallax-enable-mq="lg-up"
                                 data-parallax-measure-selector=".sticky" data-parallax-clamp="true"
                                 data-parallax-0-0="{&quot;transform&quot;: &quot;translateX(0%) scale(1.2)&quot;}"
                                 data-parallax--200-0="{&quot;transform&quot;: &quot;translateX(-36%) scale(1.0)&quot;}"
                                 data-plugin=" parallax" draggable="false">
                                 <source srcset="<?php echo base_url($intro['image_xxxl']); ?>"
                                    media="(min-width: 1920px) and (min-height: 700px)" width="1440" height="900">
                                 <source srcset="<?php echo base_url($intro['image_xxl']); ?>"
                                    media="(min-width: 1440px) and (min-height: 700px)" width="1440" height="900">
                                 <source srcset="<?php echo base_url($intro['image_md']); ?>"
                                    media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                    width="1440" height="900">
                                 <img src="<?php echo base_url($intro['image_xs']); ?>" alt=""
                                    width="720" height="840" decoding="async" fetchpriority="high"
                                    data-reveal="image-zoom" draggable="false">
                              </picture>
                              <div class="dim" data-plugin="parallax" data-parallax-clamp="true"
                                 data-parallax-measure-selector=".sticky" data-parallax-enable-mq="null"
                                 data-parallax-0-0='{"opacity": "1"}' data-parallax--50-0='{"opacity": "0"}'></div>
                           </div>
                           <div class="i-intro__caption overlayshadow p-relative px-layout py-layout">
                              <h1 class="h1-sm leading-trim goldenColor mt-0.5 mt-0:lg is-hidden--md-down" data-reveal="text" style="color: #dfa015 !important;">
                                 <?php echo !empty($intro['title']) ? $intro['title'] : ''; ?>
                              </h1>
                              <div class="h0 leading-trim mt-0.5 mt-0:lg is-hidden--lg-up pr-2">
                                 <picture class="is-invisible--js is-hidden--no-js img-full" data-plugin="appear "
                                    draggable="false">
                                    <img data-src="assets/images/media/infrastructure/1.intro/title-en.svg"
                                       src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22320%22%20height=%2243%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20320%2043%22%3E%3C/svg%3E"
                                       alt="" width="320" height="43" draggable="false">
                                 </picture>
                                 <noscript>
                                    <picture class=" img-full" draggable="false">
                                       <img src="assets/images/media/infrastructure/1.intro/title-en.svg" alt=""
                                          width="320" height="43" draggable="false">
                                    </picture>
                                 </noscript>
                              </div>
                              <div class="a-intro__subtitle mt-1  pr-6">
                                  <p class="text-a1 leading-trim" data-reveal="title" data-reveal-distance="100px" style="font-size: 24px; ">
                                     <?php echo htmlspecialchars($intro['sub_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                 </p>
                              </div>
                             
                              <a class="btn i-intro__next btn--outline btn--square btn--sm is-hidden--lg-up"
                                 href="#i-next-mobile">
                                 <span class="btn__content">
                                    <span class="btn__icon ">
                                       <svg class="icon icon-arrow-down" width="14" height="16" aria-hidden="true"
                                          viewBox="0 0 14 16" style="--icon-width: 14; --icon-height: 16;">
                                          <use href="assets/images/icons.svg#arrow-down"
                                             xlink:href="assets/images/icons.svg#arrow-down"></use>
                                       </svg>
                                    </span>
                                 </span>
                              </a>
                           </div>
                        </div>
                        <div
                           class="i-intro__text  col col--md-6 mr-0 ml-auto ui-light px-layout py-layout is-hidden--md-down"
                           data-reveal="text" data-plugin="parallax" data-parallax-enable-mq="lg-up"
                           data-parallax-clamp="true" data-parallax-measure-selector=".sticky"
                           data-parallax-0-0='{"clip-path": "polygon(100% 0%, 100% 0%, 100% 100%, 100% 100%)"}'
                           data-parallax--100-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}'>
                           <!-- <h3 class="h3 leading-trim mb-1">
                              Luxury Clubhouse
                           </h3> -->
                           <p class="text-t1 leading-trim" style="margin-bottom:35%"> <?php echo htmlspecialchars($intro['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                     </div>
                     <div style="position: absolute; top: 100svh;" id="i-next"></div>
                  </div>
                  <div class="i-intro__text ui-light ui-background  is-hidden--lg-up" data-themed-class="ui-light"
                     id="i-next-mobile">
                     <div class="ui-light-background col col--md-7 col--xl-6 mr-0 ml-auto ui-light px-layout py-5">
                        <!-- <h3 class="h3 leading-trim mb-1">
                              Luxury Clubhouse
                           </h3> -->
                        <p class="text-t1 leading-trim">
                           A thoughtfully planned community where every amenity creates more opportunities to <b>move, connect, relax and grow.</b></br></br>
                           From peaceful green spaces to active recreational zones, BST brings everyday experiences closer to home—creating a neighbourhood designed for people of every age.
                        </p>
                     </div>
                  </div>
                  <?php endif; ?>
                  <div
                     class=" ui-dark ui-background i-video sticky sticky--full-height sticky--under-previous sticky--under-previous:lg-up sticky--under-next"
                     id="i-video"
                     data-scroll-snap-point='[{ "viewport": -100, "element": 0}, { "viewport": -300, "element": 0}, { "viewport": -400, "element": 0}]'
                     data-plugin="parallax" data-parallax-clamp="true" data-parallax-enable-mq="md-down"
                     data-parallax-100-0='{"transform": "translateY(-10%)"}'
                     data-parallax-0-0='{"transform": "translateY(0%)"}'>
                     <div data-themed-class="ui-dark" class="i-anchor"></div>
                     <div class="sticky__layer sticky__layer--sticky sticky--full-height" data-scroll data-scroll-sticky
                        data-scroll-target="#i-video">
                        <div class="background background--cover" data-plugin="parallax" data-parallax-enable-mq="md-up"
                           data-parallax-clamp="true" data-parallax-measure-selector=".sticky"
                           data-parallax--0-0='{"transform": "scale(1)"}'
                           data-parallax--150-0='{"transform": "scale(1.2)"}'>
                           <picture class="is-invisible--js is-hidden--no-js img-cover" data-plugin="appear "
                              draggable="false">
                              <source
                                 data-srcset="assets/images/media/infrastructure/community_park/design-bg@xxxl.webp"
                                 srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                 media="(min-width: 1920px) and (min-height: 700px)" width="1440" height="900">
                              <source
                                 data-srcset="assets/images/media/infrastructure/community_park/design-bg@xxl.webp"
                                 srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                 media="(min-width: 1440px) and (min-height: 700px)" width="1440" height="900">
                              <source
                                 data-srcset="assets/images/media/infrastructure/community_park/design-bg@md.webp"
                                 srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                 media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                 width="1440" height="900">
                              <img
                                 data-src="assets/images/media/infrastructure/community_park/design-bg@xs.webp"
                                 src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                 alt="" width="1440" height="900" draggable="false">
                           </picture>
                           <noscript>
                              <picture class=" img-cover" draggable="false">
                                 <source
                                    srcset="assets/images/media/infrastructure/community_park/design-bg@xxxl.webp"
                                    media="(min-width: 1920px) and (min-height: 700px)" width="1440" height="900">
                                 <source
                                    srcset="assets/images/media/infrastructure/community_park/design-bg@xxl.webp"
                                    media="(min-width: 1440px) and (min-height: 700px)" width="1440" height="900">
                                 <source
                                    srcset="assets/images/media/infrastructure/community_park/design-bg@md.webp"
                                    media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                    width="1440" height="900">
                                 <img
                                    src="assets/images/media/infrastructure/community_park/design-bg@md.webp"
                                    alt="" width="1440" height="900" draggable="false">
                              </picture>
                           </noscript>
                        </div>
                        <div class="i-video__video-wrapper background background--cover" data-plugin="parallax"
                           data-parallax-pattern="videoTranslate" data-parallax-enable-mq="sm-down">
                           <div class="i-video__video background background--cover" data-plugin="parallax"
                              data-parallax-pattern="videoZoom">
                              <div class="background background--cover is-hidden--sm-down">
                                 <picture class="is-invisible--js is-hidden--no-js img-cover" data-plugin="appear "
                                    draggable="false">
                                    <source data-srcset="assets/images/media/infrastructure/2.video/video-md@xxxl.webp"
                                       srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                       media="(min-width: 1920px) and (min-height: 700px)" width="1440" height="900">
                                    <source data-srcset="assets/images/media/infrastructure/2.video/video-md@xxl.webp"
                                       srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                       media="(min-width: 1440px) and (min-height: 700px)" width="1440" height="900">
                                    <img data-src="assets/images/media/infrastructure/2.video/video-md@md.webp"
                                       src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                       alt="" width="1440" height="900" draggable="false">
                                 </picture>
                                 <noscript>
                                    <picture class=" img-cover" draggable="false">
                                       <source srcset="assets/images/media/infrastructure/2.video/video-md@xxxl.webp"
                                          media="(min-width: 1920px) and (min-height: 700px)" width="1440" height="900">
                                       <source srcset="assets/images/media/infrastructure/2.video/video-md@xxl.webp"
                                          media="(min-width: 1440px) and (min-height: 700px)" width="1440" height="900">
                                       <img src="assets/images/media/infrastructure/2.video/video-md%40md.webp" alt=""
                                          width="1440" height="900" draggable="false">
                                    </picture>
                                 </noscript>
                              </div>
                              <div class="background background--cover is-hidden--md-up">
                                 <picture class="is-invisible--js is-hidden--no-js img-cover" data-plugin="appear "
                                    draggable="false">
                                    <img data-src="assets/images/media/infrastructure/2.video/video-xs@xs.webp"
                                       src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%221280%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%201280%22%3E%3C/svg%3E"
                                       alt="" width="720" height="1280" draggable="false">
                                 </picture>
                                 <noscript>
                                    <picture class=" img-cover" draggable="false">
                                       <img src="assets/images/media/infrastructure/2.video/video-xs%40xs.webp" alt=""
                                          width="720" height="1280" draggable="false">
                                    </picture>
                                 </noscript>
                              </div>
                              <div class="vimeo-background background background--cover is-hidden--sm-down">
                                 <iframe
                                    style="--ratio: 1.7777777777778; --aspect-ratio: 640 / 360; overflow: hidden; border: none;"
                                    width="640" height="360" loading="lazy"
                                    src="https://player.vimeo.com/video/1234987515?loop=1&amp;muted=1&amp;autoplay=1&amp;autopause=0&amp;background=1"
                                    allow="autoplay; encrypted-media" allowfullscreen></iframe>
                              </div>
                              <div class="vimeo-background background background--cover is-hidden--md-up">
                                 <iframe
                                    style="--ratio: 0.5625; --aspect-ratio: 360 / 640; overflow: hidden; border: none;"
                                    width="360" height="640" loading="lazy"
                                    src="https://player.vimeo.com/video/1234987515?loop=1&amp;muted=1&amp;autoplay=1&amp;autopause=0&amp;background=1"
                                    allow="autoplay; encrypted-media" allowfullscreen></iframe>
                              </div>
                           </div>
                        </div>
                        <div class="pt-2.5 i-video__text-container" data-plugin="parallax"
                           data-parallax-pattern="videoTitle">
                           <div class="text-t1 leading-trim ml-layout:lg i-video__text" data-reveal="text"
                              data-reveal-distance="0">
                              <p class="overlayshadow goldenColor" style="margin-top:27%; font-size: 24px; ">
                                 Green open spaces designed for morning walks, evening strolls and unhurried moments with nature.
                              </p>
                           </div>
                           <div class="mr-4:lg i-video__title pl-layout pl-0:lg h0" data-reveal="text">
                              <h2 class="h0 goldenColor overlayshadow  leading-trim text-right:lg">
                                 Community Park
                              </h2>
                           </div>
                        </div>
                        <div class="i-video__image background background--cover" data-plugin="parallax"
                           data-parallax-pattern="videoImage">
                           <picture class="is-invisible--js is-hidden--no-js img-cover parallax-image-move"
                              data-plugin="appear " draggable="false">
                              <source
                                 data-srcset="assets/images/media/infrastructure/amphitheatre/xxxl.webp"
                                 srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                 media="(min-width: 1920px) and (min-height: 700px)" width="1440" height="900">
                              <source
                                 data-srcset="assets/images/media/infrastructure/amphitheatre/xxl.webp"
                                 srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                 media="(min-width: 1440px) and (min-height: 700px)" width="1440" height="900">
                              <source
                                 data-srcset="assets/images/media/infrastructure/amphitheatre/md.webp"
                                 srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                 media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                 width="1440" height="900">
                              <img
                                 data-src="assets/images/media/infrastructure/amphitheatre/xs.webp"
                                 src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%20900%22%3E%3C/svg%3E"
                                 alt="" width="1440" height="900" data-plugin="parallax" data-parallax-enable-mq="null"
                                 data-parallax-clamp="true"
                                 data-parallax-100-0="{&quot;transform&quot;: &quot;scale(1.2)&quot;}"
                                 data-parallax-0-100="{&quot;transform&quot;: &quot;scale(1.0)&quot;}"
                                 draggable="false">
                           </picture>
                           <noscript>
                              <picture class=" img-cover parallax-image-move" draggable="false">
                                 <source
                                    srcset="assets/images/media/infrastructure/amphitheatre/xxxl.webp"
                                    media="(min-width: 1920px) and (min-height: 700px)" width="1440" height="900">
                                 <source
                                    srcset="assets/images/media/infrastructure/amphitheatre/xxl.webp"
                                    media="(min-width: 1440px) and (min-height: 700px)" width="1440" height="900">
                                 <source
                                    srcset="assets/images/media/infrastructure/amphitheatre/md.webp"
                                    media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                    width="1440" height="900">
                                 <img
                                    src="assets/images/media/infrastructure/amphitheatre/xs.webp"
                                    alt="" width="1440" height="900" data-plugin="parallax"
                                    data-parallax-enable-mq="null" data-parallax-clamp="true"
                                    data-parallax-100-0="{&quot;transform&quot;: &quot;scale(1.2)&quot;}"
                                    data-parallax-0-100="{&quot;transform&quot;: &quot;scale(1.0)&quot;}"
                                    draggable="false">
                              </picture>
                           </noscript>
                        </div>
                        <div
                           class="col col--lg-6 ui-dark ui-background i-video__caption px-layout pt-layout pb-1 pb-layout:md ml-layout ml-0:lg"
                           data-plugin="parallax" data-parallax-pattern="videoCaptionMoveUp" data-distance="1">
                           <div class="i-video__caption__title" data-reveal="text">
                              <h3 class="h3 goldenColor overlayshadow leading-trim">
                                 Amphitheatre
                              </h3>
                           </div>
                           <div class="i-video__caption__text mt-3.5" data-reveal="text">
                              <p class="text-t1 leading-trim">
                                 An open-air gathering space for performances, celebrations, community events and memorable evenings.
                              </p>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div
                     class="ui-dark i-slider sticky sticky--full-height sticky--under-next sticky--under-next:lg-up sticky--under-previous sticky--under-previous:lg-up is-hidden--md-down"
                     data-themed-class="ui-dark" id="i-slider">
                     <div class="sticky__layer sticky__layer--sticky sticky--full-height" data-scroll data-scroll-sticky
                        data-scroll-target="#i-slider">
                        <div class="i-slider__content row" data-plugin="parallax"
                           data-parallax-pattern="infrastructureSliderScroll">
                           <div
                              class="i-slider__caption ui-background col col--md-6 ui-dark px-layout py-layout p-relative"
                              data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                              data-parallax-measure-selector=".sticky"
                              data-parallax-0-0='{"clip-path": "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)"}'
                              data-parallax--100-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}'>
                              <div class="i-slider__gradient blur-fix">
                                 <div></div>
                                 <div></div>
                                 <div></div>
                              </div>
                              <div class="js-slider-content" data-plugin="contentAnimation"
                                 data-content-animation-animations='{
                                    "changeShow": {"name": "text"},
                                    "changeHide": {"name": "fadeOut", "duration": "normal"}
                                    }' data-content-animation-plugins="controller events height counter"
                                 class="js-wellness-controller-selector">
                                 <div class="content-animation">
                                    <div data-content-animation-item="1" class="" aria-hidden="false">
                                       <div class="i-slider__caption__title">
                                          <h3 class="h3 goldenColor overlayshadow leading-trim">
                                             Basketball Court
                                          </h3>
                                       </div>
                                       <div class="i-slider__caption__text">
                                          <p class="text-t1 leading-trim">
                                             A dedicated sporting zone for energetic games, friendly competition and an active lifestyle.
                                          </p>
                                       </div>
                                    </div>
                                    <div data-content-animation-item="2" class="is-hidden" aria-hidden="true">
                                       <div class="i-slider__caption__title">
                                          <h3 class="h3 goldenColor overlayshadow  leading-trim">
                                             Pergola
                                          </h3>
                                       </div>
                                       <div class="i-slider__caption__text">
                                          <p class="text-t1 leading-trim">
                                             A shaded social space to pause, unwind and enjoy conversations amidst the outdoors.
                                          </p>
                                       </div>
                                    </div>
                                    <div data-content-animation-item="3" class="is-hidden" aria-hidden="true">
                                       <div class="i-slider__caption__title">
                                          <h3 class="h3 goldenColor overlayshadow leading-trim">
                                             Yoga Deck
                                          </h3>
                                       </div>
                                       <div class="i-slider__caption__text">
                                          <p class="text-t1 leading-trim">
                                             A calm outdoor setting for yoga, meditation and mindful moments to begin your day.
                                          </p>
                                       </div>
                                    </div>
                                    <div data-content-animation-item="4" class="is-hidden" aria-hidden="true">
                                       <div class="i-slider__caption__title">
                                          <h3 class="h3 goldenColor overlayshadow leading-trim">
                                             Children<br>
                                             Park
                                          </h3>
                                       </div>
                                       <div class="i-slider__caption__text">
                                          <p class="text-t1 leading-trim">
                                             A playful, thoughtfully designed space where children can explore, play and make new friends.
                                          </p>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="i-slider__scrollbar mr-layout">
                                 <div class="i-slider__scrollbar__progress js-scroll-progress-line"></div>
                              </div>
                           </div>
                           <div class="i-slider__images col col--md-6 parallax-image-move" data-plugin="parallax"
                              data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                              data-parallax-measure-selector=".sticky"
                              data-parallax-0-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)"}'
                              data-parallax--100-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}'>
                              <div data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                                 data-parallax-measure-selector=".sticky"
                                 data-parallax--000-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "scale(1.2)"}'
                                 data-parallax--100-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "scale(1.1)"}'
                                 data-parallax--200-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "scale(1.0)"}'
                                 data-scroll-snap-point='[    { "viewport": 0, "element": 100 }]'>
                                 <div class=" background background--cover">
                                    <picture class="is-invisible--js is-hidden--no-js img-cover parallax-image-move"
                                       data-plugin="appear " draggable="false">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/basketball/xxxl.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 1920px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/basketball/xxl.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          data-srcset="assets/images/basketball/md.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                          width="720" height="900">
                                       <img
                                          data-src="assets/images/basketball/xs.webp"
                                          src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          alt="" width="720" height="900" draggable="false">
                                    </picture>
                                    <noscript>
                                       <picture class=" img-cover parallax-image-move" draggable="false">
                                          <source
                                             srcset="assets/images/media/infrastructure/basketball/xxxl.webp"
                                             media="(min-width: 1920px) and (min-height: 700px)" width="720"
                                             height="900">
                                          <source
                                             srcset="assets/images/media/infrastructure/basketball/xxl.webp"
                                             media="(min-width: 1440px) and (min-height: 700px)" width="720"
                                             height="900">
                                          <source
                                             srcset="assets/images/media/infrastructure/basketball/md.webp"
                                             media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                             width="720" height="900">
                                          <img
                                             src="assets/images/media/infrastructure/basketball/xs.webp"
                                             alt="" width="720" height="900" draggable="false">
                                       </picture>
                                    </noscript>
                                 </div>
                              </div>
                              <div data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                                 data-parallax-measure-selector=".sticky"
                                 data-parallax--100-0='{"clip-path": "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)", "transform": "scale(1.2)"}'
                                 data-parallax--200-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "scale(1.1)"}'
                                 data-parallax--300-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "scale(1.0)"}'
                                 data-scroll-snap-point='[    { "viewport": 0, "element": 200 }]'>
                                 <div class=" background background--cover">
                                    <picture class="is-invisible--js is-hidden--no-js img-cover parallax-image-move"
                                       data-plugin="appear " draggable="false">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/pergola/xxxl.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 1920px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/pergola/xxl.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/pergola/md.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                          width="720" height="900">
                                       <img
                                          data-src="assets/images/media/infrastructure/pergola/xs.webp"
                                          src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          alt="" width="720" height="900" draggable="false">
                                    </picture>
                                    <noscript>
                                       <picture class=" img-cover parallax-image-move" draggable="false">
                                          <source
                                             srcset="assets/images/media/infrastructure/pergola/xxxl.webp"
                                             media="(min-width: 1920px) and (min-height: 700px)" width="720"
                                             height="900">
                                          <source
                                             srcset="assets/images/media/infrastructure/pergola/xxl.webp"
                                             media="(min-width: 1440px) and (min-height: 700px)" width="720"
                                             height="900">
                                          <source
                                             srcset="assets/images/media/infrastructure/pergola/md.webp"
                                             media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                             width="720" height="900">
                                          <img
                                             src="assets/images/media/infrastructure/pergola/xs.webp"
                                             alt="" width="720" height="900" draggable="false">
                                       </picture>
                                    </noscript>
                                 </div>
                              </div>
                              <div data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                                 data-parallax-measure-selector=".sticky"
                                 data-parallax--200-0='{"clip-path": "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)", "transform": "scale(1.2)"}'
                                 data-parallax--300-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "scale(1.1)"}'
                                 data-parallax--400-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "scale(1.0)"}'
                                 data-scroll-snap-point='[    { "viewport": 0, "element": 300 }]'>
                                 <div class=" background background--cover">
                                    <picture class="is-invisible--js is-hidden--no-js img-cover parallax-image-move"
                                       data-plugin="appear " draggable="false">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/yogadeck/xxxl.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 1920px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/yogadeck/xxl.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/yogadeck/md.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                          width="720" height="900">
                                       <img
                                          data-src="assets/images/media/infrastructure/yogadeck/xs.webp"
                                          src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          alt="" width="720" height="900" draggable="false">
                                    </picture>
                                    <noscript>
                                       <picture class=" img-cover parallax-image-move" draggable="false">
                                          <source
                                             srcset="assets/images/media/infrastructure/yogadeck/xxxl.webp"
                                             media="(min-width: 1920px) and (min-height: 700px)" width="720"
                                             height="900">
                                          <source
                                             srcset="assets/images/media/infrastructure/yogadeck/xxl.webp"
                                             media="(min-width: 1440px) and (min-height: 700px)" width="720"
                                             height="900">
                                          <source
                                             srcset="assets/images/media/infrastructure/yogadeck/md.webp"
                                             media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                             width="720" height="900">
                                          <img
                                             src="assets/images/media/infrastructure/yogadeck/xs.webp"
                                             alt="" width="720" height="900" draggable="false">
                                       </picture>
                                    </noscript>
                                 </div>
                              </div>
                              <div data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                                 data-parallax-measure-selector=".sticky"
                                 data-parallax--300-0='{"clip-path": "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)", "transform": "scale(1.2)"}'
                                 data-parallax--400-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "scale(1.1)"}'
                                 data-parallax--500-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "scale(1.0)"}'
                                 data-scroll-snap-point='[    { "viewport": 0, "element": 400 }]'>
                                 <div class=" background background--cover">
                                    <picture class="is-invisible--js is-hidden--no-js img-cover parallax-image-move"
                                       data-plugin="appear " draggable="false">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/childrenpark/xxxl.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 1920px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/childrenpark/xxl.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          data-srcset="assets/images/media/infrastructure/childrenpark/md.webp"
                                          srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                          width="720" height="900">
                                       <img
                                          data-src="assets/images/media/infrastructure/childrenpark/xs.webp"
                                          src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                          alt="" width="720" height="900" draggable="false">
                                    </picture>
                                    <noscript>
                                       <picture class=" img-cover parallax-image-move" draggable="false">
                                          <source
                                             srcset="assets/images/media/infrastructure/childrenpark/xxxl.webp"
                                             media="(min-width: 1920px) and (min-height: 700px)" width="720"
                                             height="900">
                                          <source
                                             srcset="assets/images/media/infrastructure/childrenpark/xxl.webp"
                                             media="(min-width: 1440px) and (min-height: 700px)" width="720"
                                             height="900">
                                          <source
                                             srcset="assets/images/media/infrastructure/childrenpark/md.webp"
                                             media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                             width="720" height="900">
                                          <img
                                             src="assets/images/media/infrastructure/childrenpark/xs.webp"
                                             alt="" width="720" height="900" draggable="false">
                                       </picture>
                                    </noscript>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="i-slider__mobile-scrollable-container is-hidden--lg-up ui-dark ui-background">
                     <div class="i-slider__mobile-scrollable row pt-3">
                        <div class="i-slider__mobile-scrollable-gradient">
                           <div></div>
                           <div></div>
                           <div></div>
                        </div>
                        <div
                           class="i-slider__mobile-scrollable__images p-relative mx-layout js-wellness-content-animation-controller"
                           data-plugin="mobileScrollable">
                           <ul class="mobile-scrollable col col--md-auto mx-auto">
                              <li class="mobile-scrollable__item carousel__list__item--gradient-large ">
                                 <img class="img-cover is-invisible--js is-hidden--no-js" alt="" draggable="false"
                                    width="720" height="900"
                                    img="&#x7B;&quot;decoding&quot;&#x3A;&quot;async&quot;&#x7D;" data-plugin="appear "
                                    data-src="media/cache/infrastructure_slider_img_xs/assets/images/media/infrastructure/3.slider/slider-xs-1%40xs.webp"
                                    src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E">
                                 <noscript>
                                    <img class="img-cover " alt="" draggable="false" width="720" height="900"
                                       img="&#x7B;&quot;decoding&quot;&#x3A;&quot;async&quot;&#x7D;"
                                       src="media/cache/infrastructure_slider_img_xs/assets/images/media/infrastructure/3.slider/slider-xs-1%40xs.webp">
                                 </noscript>
                              </li>
                              <li class="mobile-scrollable__item carousel__list__item--gradient-large ">
                                 <img class="img-cover is-invisible--js is-hidden--no-js" alt="" draggable="false"
                                    width="720" height="900"
                                    img="&#x7B;&quot;decoding&quot;&#x3A;&quot;async&quot;&#x7D;" data-plugin="appear "
                                    data-src="media/cache/infrastructure_slider_img_xs/assets/images/media/infrastructure/3.slider/slider-xs-2%40xs.webp"
                                    src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E">
                                 <noscript>
                                    <img class="img-cover " alt="" draggable="false" width="720" height="900"
                                       img="&#x7B;&quot;decoding&quot;&#x3A;&quot;async&quot;&#x7D;"
                                       src="media/cache/infrastructure_slider_img_xs/assets/images/media/infrastructure/3.slider/slider-xs-2%40xs.webp">
                                 </noscript>
                              </li>
                              <li class="mobile-scrollable__item carousel__list__item--gradient-large ">
                                 <img class="img-cover is-invisible--js is-hidden--no-js" alt="" draggable="false"
                                    width="720" height="900"
                                    img="&#x7B;&quot;decoding&quot;&#x3A;&quot;async&quot;&#x7D;" data-plugin="appear "
                                    data-src="media/cache/infrastructure_slider_img_xs/assets/images/media/infrastructure/3.slider/slider-xs-3%40xs.webp"
                                    src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E">
                                 <noscript>
                                    <img class="img-cover " alt="" draggable="false" width="720" height="900"
                                       img="&#x7B;&quot;decoding&quot;&#x3A;&quot;async&quot;&#x7D;"
                                       src="media/cache/infrastructure_slider_img_xs/assets/images/media/infrastructure/3.slider/slider-xs-3%40xs.webp">
                                 </noscript>
                              </li>
                              <li class="mobile-scrollable__item carousel__list__item--gradient-large ">
                                 <img class="img-cover is-invisible--js is-hidden--no-js" alt="" draggable="false"
                                    width="720" height="900"
                                    img="&#x7B;&quot;decoding&quot;&#x3A;&quot;async&quot;&#x7D;" data-plugin="appear "
                                    data-src="media/cache/infrastructure_slider_img_xs/assets/images/media/infrastructure/3.slider/slider-xs-4%40xs.webp"
                                    src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E">
                                 <noscript>
                                    <img class="img-cover " alt="" draggable="false" width="720" height="900"
                                       img="&#x7B;&quot;decoding&quot;&#x3A;&quot;async&quot;&#x7D;"
                                       src="media/cache/infrastructure_slider_img_xs/assets/images/media/infrastructure/3.slider/slider-xs-4%40xs.webp">
                                 </noscript>
                              </li>
                           </ul>
                           <div class="carousel__thumb group group--nowrap px-layout">
                              <a role="button"
                                 class="col col--xs-2 text-c1 carousel__thumb__item js-mobile-scrollable-thumbnail leading-trim is-active">
                                 <span class="carousel__thumb__item__text">pool</span>
                              </a>
                              <a role="button"
                                 class="col col--xs-2 text-c1 carousel__thumb__item js-mobile-scrollable-thumbnail leading-trim ">
                                 <span class="carousel__thumb__item__text">Fitness</span>
                              </a>
                              <a role="button"
                                 class="col col--xs-2 text-c1 carousel__thumb__item js-mobile-scrollable-thumbnail leading-trim ">
                                 <span class="carousel__thumb__item__text">Beauty</span>
                              </a>
                              <a role="button"
                                 class="col col--xs-2 text-c1 carousel__thumb__item js-mobile-scrollable-thumbnail leading-trim ">
                                 <span class="carousel__thumb__item__text">hammam</span>
                              </a>
                           </div>
                        </div>
                        <div class="i-slider__mobile-scrollable__caption col col--xs-4 col--md-12 ui-dark">
                           <div data-plugin="contentAnimation" data-content-animation-fixed-height="false"
                              data-content-animation-animations='{
                                 "changeShow": {"name": "fadeIn"},
                                 "changeHide": {"name": "fadeOut", "duration": "fast"}
                                 }' data-content-animation-plugins="controller events height counter"
                              data-content-animation-controller-selector=":root .js-wellness-content-animation-controller">
                              <div class="i-slider__mobile-scrollable__caption-text content-animation col col--md-6">
                                 <div data-content-animation-item="1" class="" aria-hidden="false">
                                    <div class="mb-1.5">
                                       <p class="h3 goldenColor overlayshadow  leading-trim">
                                          Spacious<br>
                                          Swimming Pool
                                       </p>
                                    </div>
                                    <p class="text-t1 leading-trim">
                                       Imagine diving into&nbsp;a&nbsp;crystal-clear pool, feeling light and refreshed
                                       with&nbsp;every cell. Splashing water washes your worries away. Emerge and feel
                                       pleasant coolness on&nbsp;your skin.
                                    </p>
                                 </div>
                                 <div data-content-animation-item="2" class="is-hidden" aria-hidden="true">
                                    <div class="mb-1.5">
                                       <p class="h3 goldenColor overlayshadow  leading-trim">
                                          Fitness Center<br>
                                          with&nbsp;Panoramic Windows
                                       </p>
                                    </div>
                                    <p class="text-t1 leading-trim">
                                       Our state-of-the-art equipment supports your health and well-being. Panoramic
                                       windows and comfortable environment guarantee your full satisfaction.
                                    </p>
                                 </div>
                                 <div data-content-animation-item="3" class="is-hidden" aria-hidden="true">
                                    <div class="mb-1.5">
                                       <p class="h3 goldenColor overlayshadow  leading-trim">
                                          Beauty Lounge with&nbsp;Massage Parlour
                                       </p>
                                    </div>
                                    <p class="text-t1 leading-trim">
                                       BST Developers beauty lounge and its unique care programs help you end your day
                                       on&nbsp;a&nbsp;finest note.
                                    </p>
                                 </div>
                                 <div data-content-animation-item="4" class="is-hidden" aria-hidden="true">
                                    <div class="mb-1.5">
                                       <p class="h3 goldenColor overlayshadow   leading-trim">
                                          Luxurious<br>
                                          Stone Hammam
                                       </p>
                                    </div>
                                    <p class="text-t1 leading-trim">
                                       Soft light, delicate textures of&nbsp;natural stone walls, and warm glowing steam
                                       that can make your body light and your thoughts&nbsp;&mdash; airy.
                                    </p>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div
                     class="ui-dark i-opening sticky sticky--under-previous sticky--under-previous--after-next:lg-up sticky--under-next sticky--full-height"
                     data-themed-class="ui-dark" id="i-opening" data-scroll-snap-point='[
                        { "viewport": -100, "element": 0, "scrollable": true },
                        { "viewport": 200, "element": 100 }
                        ]'>
                     <div class="sticky__layer sticky__layer--sticky sticky--full-height" data-scroll data-scroll-sticky
                        data-scroll-target="#i-opening">
                        <div class="i-opening__content row" data-plugin="parallax" data-parallax-clamp="true"
                           data-parallax-measure-selector=".sticky" data-parallax-enable-mq="md-down"
                           data-parallax--100-0='{"height": "100svh"}' data-parallax--150-0='{"height": "70svh"}'>
                           <div class="i-opening__images col col--xs-4 col--lg-6  p-relative" data-plugin="parallax"
                              data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                              data-parallax-measure-selector=".sticky"
                              data-parallax-0-0='{"clip-path": "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)"}'
                              data-parallax--100-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}'>
                              <div class=" background background--cover">
                                 <picture class="is-invisible--js is-hidden--no-js img-cover parallax-image-move"
                                    data-plugin="appear " draggable="false">
                                    <source
                                       data-srcset="assets/images/media/infrastructure/openair/xxxl.webp"
                                       srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                       media="(min-width: 1920px) and (min-height: 700px)" width="720" height="900">
                                    <source
                                       data-srcset="assets/images/media/infrastructure/openair/xxl.webp"
                                       srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                       media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                    <source
                                       data-srcset="assets/images/media/infrastructure/openair/md.webp"
                                       srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                       media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                       width="720" height="900">
                                    <img
                                       data-src="assets/images/media/infrastructure/openair/xs.webp"
                                       src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                       alt="" width="720" height="900" data-plugin="parallax"
                                       data-parallax-enable-mq="null" data-parallax-clamp="true"
                                       data-parallax-measure-selector=".sticky"
                                       data-parallax-0-0="{&quot;transform&quot;: &quot;scale(1.2)&quot;}"
                                       data-parallax--300-0="{&quot;transform&quot;: &quot;scale(1.0)&quot;}"
                                       draggable="false">
                                 </picture>
                                 <noscript>
                                    <picture class=" img-cover parallax-image-move" draggable="false">
                                       <source
                                          srcset="assets/images/media/infrastructure/openair/xxxl.webp"
                                          media="(min-width: 1920px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          srcset="assets/images/media/infrastructure/openair/xxl.webp"
                                          media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                       <source
                                          srcset="assets/images/media/infrastructure/openair/md.webp"
                                          media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                          width="720" height="900">
                                       <img
                                          src="assets/images/media/infrastructure/openair/xs.webp"
                                          alt="" width="720" height="900" data-plugin="parallax"
                                          data-parallax-enable-mq="null" data-parallax-clamp="true"
                                          data-parallax-measure-selector=".sticky"
                                          data-parallax-0-0="{&quot;transform&quot;: &quot;scale(1.2)&quot;}"
                                          data-parallax--300-0="{&quot;transform&quot;: &quot;scale(1.0)&quot;}"
                                          draggable="false">
                                    </picture>
                                 </noscript>
                                 <div class="dim is-hidden--lg-up" data-plugin="parallax" data-parallax-clamp="true"
                                    data-parallax-measure-selector=".sticky" data-parallax-enable-mq="md-down"
                                    data-parallax--100-0='{"opacity": "1"}' data-parallax--150-0='{"opacity": "0"}'>
                                 </div>
                              </div>
                           </div>
                           <div class="i-opening__caption col col--xs-4 col--lg-6 ui-dark py-1 py-layout:lg p-relative"
                              data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                              data-parallax-measure-selector=".sticky"
                              data-parallax-0-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)"}'
                              data-parallax--100-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}'>
                              <div
                                 class="i-opening__caption__title text-right:lg col col--md-3 pl-layout pl-0:lg pr-layout"
                                 data-plugin="parallax" data-parallax-enable-mq="md-down" data-parallax-clamp="true"
                                 data-parallax-measure-selector=".sticky"
                                 data-parallax--100-0='{"opacity": "1", "transform": "translateY(0vh)"}'
                                 data-parallax--150-0='{"opacity": "0", "transform": "translateY(-30vh)"}'
                                 data-reveal="text">
                                 <h3 class="h1 goldenColor overlayshadowleading-trim">
                                    Open Air Gym
                                 </h3>
                              </div>
                              <div class="i-opening__gradient blur-fix is-hidden--md-down">
                                 <div></div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="sticky__layer ui-background is-hidden--md-down i-opening__right-column"
                        data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                        data-parallax-measure-selector=".sticky"
                        data-parallax-0-0='{"clip-path": "polygon(50vw 0vh, 100% 0vh, 100% 0vh, 50vw 0vh)"}'
                        data-parallax--100-0='{"clip-path": "polygon(50vw 100vh, 100% 100vh, 100% 200vh, 50vw 200vh)"}'
                        data-parallax--101-0='{"clip-path": "polygon(50vw 100vh, 100% 100vh, 100% 350vh, 50vw 350vh)"}'>
                        <div class="col col--lg-6 offset--lg-6 pt-2.5">
                           <div class="text-t1 leading-trim pl-0.5 i-opening__caption__text" data-reveal="text">
                              <p>
                                 Enjoy cultural performances, movie nights, and community events under the open sky. An
                                 inspiring space that brings entertainment and people together.
                              </p>
                           </div>
                           <div class="mt-5">
                              <?php
                              $i = 0;
                              foreach ($interior_images as $image):
                                 $i++;
                                 if ($i > 3) { break; }
                              ?>
                                 <div class="i-opening__list-item col col--md-2 pl-0.5" data-content-animation-item="<?php echo $i; ?>" aria-hidden="false">
                                       <picture class="is-invisible--js is-hidden--no-js img-full" data-plugin="appear" draggable="false">
                                          <source
                                             data-srcset="<?php echo $image['image']; ?>"
                                             srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22210%22%20height=%22257%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20210%20257%22%3E%3C/svg%3E"
                                             media="(min-width: 1920px) and (min-height: 700px)"
                                             width="210" height="257">
                                          <source
                                             data-srcset="<?php echo $image['image']; ?>"
                                             srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22210%22%20height=%22257%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20210%20257%22%3E%3C/svg%3E"
                                             media="(min-width: 1440px) and (min-height: 700px)"
                                             width="210" height="257">
                                          <source
                                             data-srcset="<?php echo $image['image']; ?>"
                                             srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22210%22%20height=%22257%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20210%20257%22%3E%3C/svg%3E"
                                             media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                             width="210" height="257">
                                          <img
                                             data-src="<?php echo $image['image']; ?>"
                                             src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22210%22%20height=%22257%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20210%20257%22%3E%3C/svg%3E"
                                             alt="<?php echo htmlspecialchars($image['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             width="210" height="257"
                                             draggable="false">
                                       </picture>
                                       <noscript>
                                          <picture class="img-full" draggable="false">
                                             <source
                                                   srcset="<?php echo $image['image']; ?>"
                                                   media="(min-width: 1920px) and (min-height: 700px)"
                                                   width="210" height="257">
                                             <source
                                                   srcset="<?php echo $image['image']; ?>"
                                                   media="(min-width: 1440px) and (min-height: 700px)"
                                                   width="210" height="257">
                                             <source
                                                   srcset="<?php echo $image['image']; ?>"
                                                   media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                   width="210" height="257">
                                             <img
                                                   src="<?php echo $image['image']; ?>"
                                                   alt="<?php echo htmlspecialchars($image['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                   width="210" height="257"
                                                   draggable="false">
                                          </picture>
                                       </noscript>
                                       <div class="i-opening__list-item__text text-c2 leading-trim ml-0.5">
                                          <?php //echo htmlspecialchars($image['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                       </div>
                                 </div>
                              <?php endforeach; ?>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="i-opening__caption__text-mobile is-hidden--lg-up ui-dark ui-background pb-2.5 p-relative">
                     <div class="pt-1">
                        <div class="px-layout text-t1 leading-trim i-opening__caption__text">
                           <p>
                              Enjoy cultural performances, movie nights, and community events under the open sky. An
                              inspiring space that brings entertainment and people together.
                           </p>
                        </div>
                        <ul class="mobile-scrollable mt-2">
                           <?php
                              $i = 0;
                              foreach ($interior_images as $image):
                                 $i++;
                                 if ($i > 3) { break; }
                              ?>
                           <li class="i-opening__list-item mobile-scrollable__item">
                              <picture class="is-invisible--js is-hidden--no-js img-cover" data-plugin="appear "
                                 draggable="false">
                                 <source
                                    data-srcset="<?php echo $image['image']; ?>"
                                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                    media="(min-width: 1920px) and (min-height: 700px)" width="720" height="900">
                                 <source
                                    data-srcset="<?php echo $image['image']; ?>"
                                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                    media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                 <source
                                    data-srcset="<?php echo $image['image']; ?>"
                                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%2２%２０width=%２２7２０％２０height=%２２9００％２０preserveAspectRatio=%２２xMinYMax％２０meet％２０viewBox=%２２0％２０0％２０7２０％２０9００％２２%３E%３C/svg%３E"
                                    media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                    width="720" height="900">
                                 <img
                                    data-src="<?php echo $image['image']; ?>"
                                    src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                    alt="" width="720" height="900" decoding="async" draggable="false">
                              </picture>
                              <noscript>
                                 <picture class=" img-cover" draggable="false">
                                    <source
                                       data-srcset="<?php echo $image['image']; ?>"
                                       media="(min-width: 1920px) and (min-height: 700px)" width="720" height="900">
                                    <source
                                       data-srcset="<?php echo $image['image']; ?>"
                                       media="(min-width: 1440px) and (min-height: 700px)" width="720" height="900">
                                    <source
                                       data-srcset="<?php echo $image['image']; ?>"
                                       media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                       width="720" height="900">
                                    <img
                                       data-src="<?php echo $image['image']; ?>"
                                       src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22900%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20900%22%3E%3C/svg%3E"
                                       alt="" width="720" height="900" decoding="async" draggable="false">
                                 </picture>
                              </noscript>
                              <div class="i-opening__list-item__text text-c2 leading-trim">
                                 <?php //echo htmlspecialchars($image['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                              </div>
                           </li>
                           <?php endforeach; ?>
                        </ul>
                     </div>
                     <div class="i-opening__gradient blur-fix">
                        <div></div>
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
   
   <script>
      document.addEventListener("DOMContentLoaded", function () {
         document.querySelectorAll("img").forEach(function (img) {
            img.src = img.src.replace(/(xs|sm|md|lg|xl|xxl|xxxl)assets/g, "$1/assets");
         });
         document.querySelectorAll("picture source, picture img").forEach(function (el) {
            ["src", "data-src", "srcset", "data-srcset"].forEach(function (attr) {
               let value = el.getAttribute(attr);

               if (value) {
                  value = value.replace(/(xs|sm|md|lg|xl|xxl|xxxl)assets/g, "$1/assets");
                  el.setAttribute(attr, value);
               }
            });

         });
      });
   </script>
   <script fetchpriority="low" async src="assets/javascripts/browser-message/browser-message.js"></script>
   <script fetchpriority="low" src="assets/javascripts/shared.js"></script>
   <script fetchpriority="low" src="assets/javascripts/infrastructure.js"></script>
</body>

</html>
<!DOCTYPE html>
<html dir="ltr" lang="en" class="has-hover no-js not-ready">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>BST Developers | Project Details</title>
    <!-- <link rel="preconnect" href="https://storage.googleapis.com/" crossorigin> -->
    <style>
        .js.not-ready,
        .js.not-ready * {
            transition: none !important;
        }
    </style>

    <link rel="stylesheet" href="assets/stylesheets/jsSlider.css">
    <link rel="stylesheet" href="assets/stylesheets/theme.css">
    <link rel="stylesheet" href="assets/stylesheets/projects.css">
    <link rel="stylesheet" href="assets/stylesheets/investorguide.css">
    <link rel="stylesheet" href="assets/stylesheets/investorguideslider.css">
    <link rel="stylesheet" href="assets/stylesheets/bhiwadi.css">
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
                        <div class="project-green-bhoomi ">
                            <div class="project-hero-section bgimage" style="background-image: linear-gradient(90deg,rgba(0, 75, 65, 0.95) 0%,rgba(0, 85, 72, 0.85) 25%,rgba(0, 85, 72, 0.65) 55%,transparent 71%) ,url('<?php echo base_url($page['background_image']); ?>') !important;">
                                <div class="row row--middle-lg">
                                    <div class="col col--lg-6 col--md-6 col--12 project-hero-content pl-1">
                                        <div class="tag-container">
                                            <span class="tag-line"></span>
                                            <span class="tag-text"> <?php echo html_escape($page['tag_name'] ?? ''); ?></span>
                                        </div>
                                        <h1 class="h1  ml-1 leading-trim" style="line-height: 1.4;" ><?php echo html_escape($page['hero_heading'] ?? ''); ?></h1>
                                        <h1 class="h1 ml-1 leading-trim" data-reveal="text" style="color: #d7ab3e !important;"> <?php echo html_escape($page['hero_highlight'] ?? ''); ?></h1>
                                        <p class="fs24 leading-trim  ml-1 pt-0.5 pb-0.5">
                                            <?php echo nl2br(html_escape($page['hero_description'] ?? '')); ?>
                                        </p>
                                            <div class="stats-container pt-1">
                                                <?php if (!empty($statistics)): ?>
                                                    <?php foreach ($statistics as $stat): ?>
                                                        <div class="stat-item">

                                                            <?php if (!empty($stat['icon_svg'])): ?>
                                                                <?php echo $stat['icon_svg']; ?>
                                                            <?php endif; ?>

                                                            <div class="stat-content">
                                                                <span class="stat-title">
                                                                    <?php echo html_escape($stat['stat_title']); ?>
                                                                </span>

                                                                <span class="stat-subtitle">
                                                                    <?php echo html_escape($stat['stat_subtitle']); ?>
                                                                </span>
                                                            </div>

                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                                <!-- Item 1: Distance -->
                                                <!-- <div class="stat-item">
                                                    <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 21s-6-5.33-6-10a6 6 0 0 1 12 0c0 4.67-6 10-6 10z"/>
                                                        <circle cx="12" cy="11" r="2"/>
                                                        <ellipse cx="12" cy="21" rx="7" ry="2"/>
                                                    </svg>
                                                    <div class="stat-content">
                                                        <span class="stat-title">~40 km</span>
                                                        <span class="stat-subtitle">from Gurugram</span>
                                                    </div>
                                                </div>

                                                <div class="stat-item">
                                                    <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M4 22L8 2h8l4 20"/>
                                                        <line x1="12" y1="4" x2="12" y2="7"/>
                                                        <line x1="12" y1="11" x2="12" y2="14"/>
                                                        <line x1="12" y1="18" x2="12" y2="21"/>
                                                    </svg>
                                                    <div class="stat-content">
                                                        <span class="stat-title">NH-48</span>
                                                        <span class="stat-subtitle">Excellent connectivity</span>
                                                    </div>
                                                </div>

                                                <div class="stat-item">
                                                    <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M2 20h20"/>
                                                        <path d="M6 20V10l4 3V10l4 3V6l6 4v10"/>
                                                        <circle cx="17" cy="4" r="1"/>
                                                        <circle cx="19" cy="2" r="1"/>
                                                    </svg>
                                                    <div class="stat-content">
                                                        <span class="stat-title">5,000+</span>
                                                        <span class="stat-subtitle">industrial units</span>
                                                    </div>
                                                </div> -->
                                            </div>
                                           
                                        

                                        <!-- <div class="project-actions  ml-1 ">
                                            <a href="#" class="btn btn--primary btn--clone btn--text-small is-hidden--sm-down btn--cloned" data-plugin=" button" data-button-clone-content="true">
                                                <span class="btn__content">
                                                    <span class="btn__text btn__text--clone">
                                                       Get Investor Guide
                                                        <svg class="icon icon-arrow-right" width="14" height="16" aria-hidden="true"
                                                            viewBox="0 0 14 16" style="--icon-width: 14; --icon-height: 16;">
                                                            <use href="assets/images/icons.svg#arrow-right"
                                                                xlink:href="assets/images/icons.svg#arrow-right"></use>
                                                        </svg>
                                                    </span>
                                                </span>
                                            </a>
                                            
                                        </div> -->
                                    </div>
                                   
                                </div>
                            </div>

                            <div class="project-360 bgclwht">
                                <div class="row row--middle-lg">
                                    <div class="col col--lg-12 col--md-12 col--12 pr-1 pt-0.5 project-about-content pl-1">
                                        <div class="tag-container">
                                            <span class="tag-text" style=" color: #162d24; border-bottom: 2px solid; padding: 5px;  font-size: 21px;"><?php echo html_escape($page['about_tag'] ?? ''); ?></span>
                                        </div>
                                        
                                        <h2 class="h1 leading-trim blkfc  pb-1">
                                            <?php echo nl2br(html_escape($page['about_heading'] ?? '')); ?>
                                        </h2>
                                        <div class="project-divider"></div>
                                       
                                        <div class="advantages-grid">
                                            <?php if (!empty($advantages)): ?>
                                                <?php foreach ($advantages as $advantage): ?>

                                                    <div class="advantage-box">

                                                        <div class="badge-icon">
                                                            <?php if (!empty($advantage['icon_svg'])): ?>
                                                                <?php echo $advantage['icon_svg']; ?>
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="advantage-details">
                                                            <h3>
                                                                <?php echo html_escape($advantage['heading']); ?>
                                                            </h3>

                                                            <p>
                                                                <?php echo nl2br(html_escape($advantage['description'])); ?>
                                                            </p>
                                                        </div>

                                                    </div>

                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            <!-- Item 1: Strategic NCR Location -->
                                            <!-- <div class="advantage-box">
                                                <div class="badge-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 21s-6-5.33-6-10a6 6 0 0 1 12 0c0 4.67-6 10-6 10z"/>
                                                    <circle cx="12" cy="11" r="2"/>
                                                </svg>
                                                </div>
                                                <div class="advantage-details">
                                                <h3 class="advantage-heading">Strategic NCR Location</h3>
                                                <p class="advantage-text">Just ~40 km from Gurugram and well connected via NH-48 and the NCR road network.</p>
                                                </div>
                                            </div>

                                            <div class="advantage-box">
                                                <div class="badge-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M2 20h20"/>
                                                    <path d="M6 20V10l4 3V10l4 3V6l6 4v10"/>
                                                    <circle cx="17" cy="4" r="1"/>
                                                    <circle cx="19" cy="2" r="1"/>
                                                </svg>
                                                </div>
                                                <div class="advantage-details">
                                                <h3 class="advantage-heading">Strong Industrial Ecosystem</h3>
                                                <p class="advantage-text">Home to around 14 industrial clusters and ~5,000 industrial units across sectors.</p>
                                                </div>
                                            </div>

                                            <div class="advantage-box">
                                                <div class="badge-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="6" y="6" width="12" height="12" rx="2"/>
                                                    <path d="M9 18v3M15 18v3M9 3v3M15 3v3M3 9h3M3 15h3M18 9h3M18 15h3"/>
                                                </svg>
                                                </div>
                                                <div class="advantage-details">
                                                <h3 class="advantage-heading">Emerging Semiconductor &amp; Electronics Hub</h3>
                                                <p class="advantage-text">New-age industries, including semiconductors and electronics manufacturing, are expanding in the region.</p>
                                                </div>
                                            </div>

                                            <div class="advantage-box">
                                                <div class="badge-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M4 22L8 2h8l4 20"/>
                                                    <line x1="12" y1="4" x2="12" y2="7"/>
                                                    <line x1="12" y1="11" x2="12" y2="14"/>
                                                    <line x1="12" y1="18" x2="12" y2="21"/>
                                                </svg>
                                                </div>
                                                <div class="advantage-details">
                                                <h3 class="advantage-heading">DMIC Advantage</h3>
                                                <p class="advantage-text">Part of the Khushkhera-Bhiwadi-Neemrana Investment Region (KBNIR), a 165 sq. km special investment region under development.</p>
                                                </div>
                                            </div>

                                            <div class="advantage-box">
                                                <div class="badge-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="1" y="3" width="15" height="13"/>
                                                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                                                    <circle cx="5.5" cy="18.5" r="2.5"/>
                                                    <circle cx="18.5" cy="18.5" r="2.5"/>
                                                </svg>
                                                </div>
                                                <div class="advantage-details">
                                                <h3 class="advantage-heading">Growing Logistics &amp; Commercial Opportunities</h3>
                                                <p class="advantage-text">Proximity to major highways and industrial centres supports warehousing, logistics and business growth.</p>
                                                </div>
                                            </div>

                                            <div class="advantage-box">
                                                <div class="badge-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="4" y="2" width="16" height="20" rx="2" ry="2"/>
                                                    <path d="M9 22v-4h6v4"/>
                                                    <path d="M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01"/>
                                                </svg>
                                                </div>
                                                <div class="advantage-details">
                                                <h3 class="advantage-heading">Scope for Planned Residential Development</h3>
                                                <p class="advantage-text">Increasing employment and industrial activity is creating demand for quality housing, retail, healthcare and lifestyle infrastructure.</p>
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php if (!empty($videos)): ?>   
                            <div class="project-advantages bgclwht">
                                <div class="gallery-container">
                                    <div class="gallery-header">
                                        <div class="header-title-wrapper">
                                            <div class="tag-container">
                                                  <span class="tag-text" style=" color: #162d24; border-bottom: 2px solid; padding: 5px;  font-size: 21px;"><?php echo $videos[0]['title']; ?></span>
                                            </div>
                                            <h2 class="main-title" style="color: #162d24;"><?php echo $videos[0]['sub_title']; ?></h2>
                                        </div>
                                    </div>

                                   
                                    <div class="video-grid">
                                        <?php if (!empty($videos)): ?>
                                            <?php foreach ($videos as $video): ?>
                                                <div class="video-card span-5"
                                                    onclick="openVideoModal('<?php echo html_escape($video['video_title']); ?>')">
                                                    <div class="vimeo-video">
                                                        <iframe
                                                            src="https://player.vimeo.com/video/<?php echo rawurlencode($video['vimeo_video_id']); ?>?autoplay=1&muted=1&loop=1&background=1"
                                                            title="<?php echo html_escape($video['video_title']); ?>"
                                                            allow="autoplay; fullscreen; picture-in-picture"
                                                            allowfullscreen>
                                                        </iframe>
                                                    </div>
                                                    <div class="card-footer">
                                                        <!--
                                                        <h3 class="card-title">
                                                            <?php echo html_escape($video['video_title']); ?>
                                                        </h3>
                                                        -->
                                                    </div>

                                                </div>

                                            <?php endforeach; ?>

                                        <?php endif; ?>
                                    </div>
                                </div>  
                            </div>
                            <?php endif; ?>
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

<script src="https://player.vimeo.com/api/player.js"></script>

<script>
document.querySelectorAll('.vimeo-video').forEach(function (container) {
    const iframe = container.querySelector('iframe');
    const player = new Vimeo.Player(iframe);

    container.addEventListener('mouseenter', function () {
        player.play();
    });

    container.addEventListener('mouseleave', function () {
        player.pause();
    });
});
<script>
function openVideoModal(event, title, videoId) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    const modal = document.getElementById('videoModal');
    const frame = document.getElementById('modalVideoFrame');

    frame.title = title;

    frame.src =
        'https://player.vimeo.com/video/' +
        videoId +
        '?autoplay=1&title=0&byline=0&portrait=0';

    modal.classList.add('active');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('video-modal-open');
}

function closeVideoModal() {
    const modal = document.getElementById('videoModal');
    const frame = document.getElementById('modalVideoFrame');

    modal.classList.remove('active');
    modal.setAttribute('aria-hidden', 'true');

    // Stop playback when closing
    frame.src = '';

    document.body.classList.remove('video-modal-open');
}

// Close with Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeVideoModal();
    }
});

// Close when clicking the modal background
document.getElementById('videoModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeVideoModal();
    }
});
</script>


</body>

</html>
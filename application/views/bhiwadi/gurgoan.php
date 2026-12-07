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
                    <section class="section ui-dark" data-scroll-section data-themed-class="ui-dak">
                        <div class="project-green-bhoomi ">
                            <div class="project-hero-section bgimage gurgoan_bg_img" style="background-image: linear-gradient(90deg,rgba(0, 75, 65, 0.95) 0%,rgba(0, 85, 72, 0.85) 25%,rgba(0, 85, 72, 0.65) 55%,transparent 71%) ,url('<?php echo base_url($page['background_image']); ?>') !important;">
                                <div class="row row--middle-lg">
                                    <div class="col col--lg-6 col--md-6 col--12 project-hero-content pl-1">
                                        <div class="tag-container">
                                            <span class="tag-line"></span>
                                            <span class="tag-text"><?php echo html_escape($page['tag_name']); ?></span>
                                        </div>
                                        <h1 class="h1  ml-1 leading-trim" style="line-height: 1.4;" ><?php echo html_escape($page['hero_heading']); ?></h1>
                                        <h1 class="h1 ml-1 leading-trim" data-reveal="text" style="color: #d7ab3e !important;"> <?php echo html_escape($page['hero_highlight']); ?></h1>
                                        <p class="fs24 leading-trim  ml-1 pt-0.5 pb-0.5"><?php echo nl2br(html_escape($page['hero_description'])); ?></p>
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
                                            <!-- <div class="stat-item">
                                                <svg class="stat-icon" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 21h18"/>
                                                    <path d="M5 21V8l7-5 7 5v13"/>
                                                    <path d="M9 21v-5h6v5"/>
                                                    <path d="M8 10h.01M12 10h.01M16 10h.01"/>
                                                </svg>
                                                <div class="stat-content">
                                                    <span class="stat-title">25 Lakh+</span>
                                                    <span class="stat-subtitle">Estimated city population</span>
                                                </div>
                                            </div>
                                            <div class="stat-item">
                                                <svg class="stat-icon" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M4 22L8 2h8l4 20"/>
                                                    <path d="M12 3v3"/>
                                                    <path d="M12 10v4"/>
                                                    <path d="M12 17v4"/>
                                                    <path d="M6 12h2M16 12h2"/>
                                                </svg>
                                                <div class="stat-content">
                                                    <span class="stat-title">NH-48</span>
                                                    <span class="stat-subtitle">Highway connectivity</span>
                                                </div>
                                            </div>
                                            <div class="stat-item">
                                                <svg class="stat-icon" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="4" y="3" width="16" height="15" rx="3"/>
                                                    <path d="M8 18l-2 3"/>
                                                    <path d="M16 18l2 3"/>
                                                    <path d="M8 21h8"/>
                                                    <path d="M8 8h8"/>
                                                    <path d="M8 13h.01M16 13h.01"/>
                                                </svg>
                                                <div class="stat-content">
                                                    <span class="stat-title">28.5 KM</span>
                                                    <span class="stat-subtitle">Planned Gurugram Metro</span>
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="project-360 bgclwht">
                                <div class="row row--middle-lg">
                                    <div class="col col--lg-12 col--md-12 col--12 pr-1 pt-0.5 project-about-content pl-1">
                                        <div class="tag-container">
                                            <span class="tag-text" style=" color: #162d24; border-bottom: 2px solid; padding: 5px;  font-size: 21px;"><?php echo html_escape($page['about_tag']); ?></span>
                                        </div>
                                        <h2 class="h1 leading-trim blkfc  pb-1"><?php echo nl2br(html_escape($page['about_heading'])); ?></h2>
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
                                                            <h3 class="advantage-heading">
                                                                <?php echo html_escape($advantage['heading']); ?>
                                                            </h3>
                                                            <p class="advantage-text">
                                                                <?php echo html_escape($advantage['description']); ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                        <!-- Latest Infrastructure & Development Highlights -->
                                        <div class="highlights-container" style="margin-top: 30px;">
                                            <h3 class="highlights-heading" style="font-size: 20px; font-weight: 600; margin-bottom: 15px;"><?php echo html_escape($page['highlights_heading']); ?></h3>
                                            <ul class="highlights-list" style="list-style-type: disc; padding-left: 20px; line-height: 1.6; color: #1b3229;">
                                                <?php if (!empty($highlights)): ?>
                                                    <?php foreach ($highlights as $highlight): ?>
                                                        <li><?php echo html_escape($highlight['description']); ?></li>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </ul>
                                            <?php if (!empty($page['closing_statement'])): ?>
                                                <p class="closing-statement" style="margin-top: 20px; font-weight: 500; font-style: italic; max-width: none;">
                                                    <?php echo html_escape($page['closing_statement']); ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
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
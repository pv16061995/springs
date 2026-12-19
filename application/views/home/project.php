<div class="l-nature sticky sticky--full-height sticky--under-previous sticky--under-next is-hidden--md-down" id="nature" data-plugin="reveal mouseAnimation" data-mouse-animation-use-css-variable="false" data-mouse-animation-target-selector=".l-place-webgl__spiral picture" data-mouse-animation-multiplier='{"unit": "%", "value": -5}'>
    <div class="l-place-anchor" id="place"></div>
    <div class="sticky__layer sticky__layer--sticky" data-scroll data-scroll-sticky data-scroll-target="#nature">
    <div class="l-nature-bg" data-scroll-snap-point='[    { "viewport": 0, "element": 100 }]'>
        <?php if (!empty($our_projects_slider)): ?>
        <div class="l-nature-bg-item background" data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true" data-parallax-measure-selector=".sticky" data-parallax--220-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}' data-parallax--320-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)"}'>
            <div class="background background--cover">
                <div data-plugin="webglNature parallax" data-parallax-pattern="webglNature">
                <canvas class="js-nature-canvas is-active"></canvas>
                <div class="l-wellness__webgl-circle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                </div>
            </div>
            <div class="col col--md-12 l-nature-bg-caption pt-6:md pt-4:xxxl pl-layout" data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true" data-parallax-measure-selector=".sticky" data-parallax--0-0='{"opacity": "1", "transform": "translateY(20%)"}' data-parallax--100-0='{"opacity": "1", "transform": "translateY(0%)"}' data-parallax--150-0='{"opacity": "0", "transform": "translateY(-20%)"}'>
                <h1 class="h1 overlayshadow  leading-trim" data-reveal="title"><?php echo $our_projects_slider['title']; ?></h1>
                <div class="mt-1">
                <p class="fs20 overlayshadow l-nature-bg-caption__subtitle text-c1 leading-trim" data-reveal="title" data-reveal-distance="100px">
                    <?php echo $our_projects_slider['sub_title']; ?>
                </p>
                </div>
                <div class="l-nature-bg-caption__text mr-0 ml-auto col col--md-4 mt-3">
                <p class="text-t1 overlayshadow ls2 leading-trim" data-reveal="text">
                    <?php echo $our_projects_slider['description']; ?>
                </p>
                </div>
            </div>
            <div class="l-nature-bg-gradient flicker-fix"></div>
        </div>
        <div class="l-nature-bg-item background">
            <picture class="is-invisible--js is-hidden--no-js img-full" data-plugin="appear" draggable="false">
                <source data-srcset="assets/images/media/landing/3.nature/nature-caption@xxxl.webp"
                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                media="(min-width: 1920px) and (min-height: 700px)" width="720" height="450">
                <source data-srcset="assets/images/media/landing/3.nature/nature-caption@xxl.webp"
                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                media="(min-width: 1440px) and (min-height: 700px)" width="720" height="450">
                <source data-srcset="assets/images/media/landing/3.nature/nature-caption@md.webp"
                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                width="720" height="450">
                <img data-src="assets/images/media/landing/3.nature/nature-caption-xs.webp"
                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                alt="" width="720" height="450" draggable="false">
            </picture>
            <noscript>
                <picture class=" img-full" draggable="false">
                <source srcset="assets/images/media/landing/3.nature/nature-caption@xxxl.webp"
                    media="(min-width: 1920px) and (min-height: 700px)" width="720" height="450">
                <source srcset="assets/images/media/landing/3.nature/nature-caption@xxl.webp"
                    media="(min-width: 1440px) and (min-height: 700px)" width="720" height="450">
                <source srcset="assets/images/media/landing/3.nature/nature-caption@md.webp"
                    media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                    width="720" height="450">
                <img src="assets/images/media/landing/3.nature/nature-caption-xs.webp" alt=""
                    width="720" height="450" draggable="false">
                </picture>
            </noscript>
        </div>
        <?php endif; ?>
        <div class="l-nature-bg-item background" data-plugin="parallax"
            data-parallax-enable-mq="md-up" data-parallax-clamp="true"
            data-parallax-measure-selector=".sticky"
            data-parallax--320-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)"}'
            data-parallax--420-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}'>
            <div class="l-nature-bg-item__gradient flicker-fix">
                <div data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                data-parallax-measure-selector=".sticky"
                data-parallax--550-0='{"opacity": "0", "transform": "translate(-29vw, -42vw) scale(2)"}'
                data-parallax--700-0='{"opacity": "1", "transform": "translate(-47vw, 0vw) scale(1)"}'
                data-parallax--800-0='{"opacity": "1", "transform": "translate(0vw, 0vw) scale(1)"}'>
                </div>
                <div data-plugin="parallax" data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                data-parallax-measure-selector=".sticky"
                data-parallax--550-0='{"opacity": "0", "transform": "translate(0vw, 0vw)"}'
                data-parallax--700-0='{"opacity": "1", "transform": "translate(0vw, 0vw)"}'
                data-parallax--800-0='{"opacity": "1", "transform": "translate(-4vw, -16vw)"}'>
                </div>
            </div>
            <div class="background background--cover" data-plugin="parallax"
                data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                data-parallax-measure-selector=".sticky"
                data-parallax--620-0='{"transform": "scale(1.0)", "opacity": "0"}'
                data-parallax--700-0='{"transform": "scale(1.05)", "opacity": "1"}'
                data-parallax--920-0='{"transform": "scale(1.2)", "opacity": "1"}'>
                <picture class="is-invisible--js is-hidden--no-js img-full" data-plugin="appear "
                draggable="false">
                <source data-srcset="assets/images/media/landing/4.place/place-bg@xxxl.webp"
                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                    media="(min-width: 1920px) and (min-height: 700px)" width="720" height="450">
                <source data-srcset="assets/images/media/landing/4.place/place-bg@xxl.webp"
                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                    media="(min-width: 1440px) and (min-height: 700px)" width="720" height="450">
                <source data-srcset="assets/images/media/landing/4.place/place-bg@md.webp"
                    srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                    media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                    width="720" height="450">
                <img data-src="assets/images/media/landing/4.place/place-bg-xs.webp"
                    src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                    alt="" width="720" height="450" draggable="false">
                </picture>
                <noscript>
                <picture class=" img-full" draggable="false">
                    <source srcset="assets/images/media/landing/4.place/place-bg@xxxl.webp"
                        media="(min-width: 1920px) and (min-height: 700px)" width="720" height="450">
                    <source srcset="assets/images/media/landing/4.place/place-bg@xxl.webp"
                        media="(min-width: 1440px) and (min-height: 700px)" width="720" height="450">
                    <source srcset="assets/images/media/landing/4.place/place-bg@md.webp"
                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                        width="720" height="450">
                    <img src="assets/images/media/landing/4.place/place-bg-xs.webp" alt=""
                        width="720" height="450" draggable="false">
                </picture>
                </noscript>
            </div>
            <div data-plugin="parallax" data-parallax-enable-mq="md-up"
                data-parallax-measure-selector=".sticky" data-parallax--520-0='{"opacity": "1"}'
                data-parallax--620-0='{"opacity": "1"}' data-parallax--650-0='{"opacity": "0"}'
                data-parallax--700-0='{"opacity": "0"}'>
                <div class="js-tree-canvas-container background" data-plugin="parallax webglTree"
                data-parallax-pattern="webglTree">
                <canvas class="js-tree-canvas is-active"></canvas>
                <div class="l-place-webgl__spiral-container background" data-plugin="parallax"
                    data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                    data-parallax-measure-selector=".sticky"
                    data-parallax--420-0='{"transform": "translate(-50%, 40%)"}'
                    data-parallax--520-0='{"transform": "translate(-50%, 0%)"}'
                    data-parallax--650-0='{"transform": "translate(-50%, -20%)"}'>
                    <div class="l-place-webgl__spiral background">
                        <picture class="is-invisible--js is-hidden--no-js " data-plugin="appear "
                            draggable="false">
                            <source data-srcset="uploads/home/statistics/t12@xxl.webp"
                            srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%222334%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%202334%22%3E%3C/svg%3E"
                            media="(min-width: 1920px) and (min-height: 700px)" width="1440"
                            height="2334">
                            <source data-srcset="uploads/home/statistics/t12@xxl.webp"
                            srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%221440%22%20height=%222334%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%201440%202334%22%3E%3C/svg%3E"
                            media="(min-width: 1440px) and (min-height: 700px)" width="1440"
                            height="2334">
                            <img data-src="uploads/home/statistics/t12@md.webp"
                            src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%2２%２０width=%２２1440%２２%２０height=%２２2334%２２%２０preserveAspectRatio=%２２xMinYMax%２０meet%２２%２０viewBox=%２２0%２０0%２０1440%２０2334%２２%３E%３C/svg%３E"
                            alt="" width="1440" height="2334" draggable="false">
                        </picture>
                        <noscript>
                            <picture class=" " draggable="false">
                            <source srcset="uploads/home/statistics/t12@xxl.webp"
                                media="(min-width: 1920px) and (min-height: 700px)" width="1440"
                                height="2334">
                            <source srcset="uploads/home/statistics/t12@xxl.webp"
                                media="(min-width: 1440px) and (min-height: 700px)" width="1440"
                                height="2334">
                            <img src="uploads/home/statistics/t12@md.webp" alt=""
                                width="1440" height="2334" draggable="false">
                            </picture>
                        </noscript>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
    <div class="l-nature__caption"
        data-scroll-snap-point='[    { "viewport": 0, "element": 220 },    { "viewport": 0, "element": 320 }]'>
        <div class="l-nature__caption__inner row">
            <div class="col col--md-6 ui-dark ui-background px-1 py-1 px-layout:md"
                data-plugin="parallax" data-parallax-pattern="natureCaptionMoveUp">
                <div class="l-nature__caption__text" data-plugin="parallax"
                data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                data-parallax-measure-selector=".sticky"
                data-parallax--220-0='{"margin-top": "0px"}'
                data-parallax--320-0='{"margin-top": "35px"}'>
                <h3 class="h3 overlayshadow leading-trim" data-reveal="text">
                    Enjoy nature&rsquo;s embrace that shields you from the world outside.
                    Climbing rooftop plants, winding layouts of flowerbeds, emerald lawns.
                    BST Developers lets you learn the art of leisure.
                </h3>
                </div>
            </div>
            <div class="col col--md-3 col--xxxl-2 offset--md-2 offset--xxxl-3 pb-3:md"
                data-plugin="parallax " data-parallax-enable-mq="md-up" data-parallax-clamp="true"
                data-parallax-measure-selector=".sticky"
                data-parallax--120-0='{"clip-path": "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)", "transform": "translateY(0%)"}'
                data-parallax--220-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "translateY(0%)"}'
                data-parallax--320-0='{"clip-path": "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)", "transform": "translateY(-150%)"}'>
                <div class="vimeo-background">
                <div class="background background--cover">
                    <picture class="is-invisible--js is-hidden--no-js img-cover"
                        data-plugin="appear " draggable="false">
                        <source
                            data-srcset="assets/images/media/landing/3.nature/nature-video@xxxl.webp"
                            srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22360%22%20height=%22360%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20360%20360%22%3E%3C/svg%3E"
                            media="(min-width: 1920px) and (min-height: 700px)" width="360"
                            height="360">
                        <source
                            data-srcset="assets/images/media/landing/3.nature/nature-video@xxl.webp"
                            srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22360%22%20height=%22360%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20360%20360%22%3E%3C/svg%3E"
                            media="(min-width: 1440px) and (min-height: 700px)" width="360"
                            height="360">
                        <source
                            data-srcset="assets/images/media/landing/3.nature/nature-video@md.webp"
                            srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22360%22%20height=%22360%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20360%20360%22%3E%3C/svg%3E"
                            media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                            width="360" height="360">
                        <img data-src="assets/images/media/landing/3.nature/nature-video@xs.webp"
                            src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22360%22%20height=%22360%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20360%20360%22%3E%3C/svg%3E"
                            alt="" width="360" height="360" draggable="false">
                    </picture>
                    <noscript>
                        <picture class=" img-cover" draggable="false">
                            <source
                            srcset="assets/images/media/landing/3.nature/nature-video@xxxl.webp"
                            media="(min-width: 1920px) and (min-height: 700px)" width="360"
                            height="360">
                            <source srcset="assets/images/media/landing/3.nature/nature-video@xxl.webp"
                            media="(min-width: 1440px) and (min-height: 700px)" width="360"
                            height="360">
                            <source srcset="assets/images/media/landing/3.nature/nature-video@md.webp"
                            media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                            width="360" height="360">
                            <img src="assets/images/media/landing/3.nature/nature-video%40xs.webp"
                            alt="" width="360" height="360" draggable="false">
                        </picture>
                    </noscript>
                </div>
               <div class="background--cover background video-box">
                    <iframe
                        src="https://player.vimeo.com/video/1224540641?loop=1&muted=1&autoplay=1&autopause=0&background=1"
                        allow="autoplay; encrypted-media"
                        allowfullscreen>
                    </iframe>
                </div>
                </div>
            </div>
        </div>
    </div>
    <div class="l-nature__slider row"
        data-scroll-snap-point='[    { "viewport": 0, "element": 420 }]'>
        <div class="col col--md-6 ui-background" data-plugin="parallax"
            data-parallax-enable-mq="md-up" data-parallax-clamp="true"
            data-parallax-measure-selector=".sticky"
            data-parallax--320-0='{"clip-path": "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)"}'
            data-parallax--421-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}'
            data-parallax--520-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)"}'>
            <div class="l-nature__slider__images offset--md-1 pl-1 pb-3"
                data-plugin="contentAnimation" data-content-animation-animations='{
                "changeShow": {"name": "imageClipIn", "duration": "slow"}
                }' data-content-animation-plugins="controller height"
                data-content-animation-controller-selector=":root .js-nature-controller-selector">

                    <div class="content-animation">

                        <?php if (!empty($projects)): ?>

                            <?php foreach ($projects as $index => $project): ?>

                                <?php
                                    // Green Bhoomi is the default active project
                                    $isActive = ($project['slug'] == 'greenbhoomi');

                                    $imageXs = !empty($project['image_xs'])
                                        ? base_url($project['image_xs'])
                                        : '';

                                    $imageMd = !empty($project['image_md'])
                                        ? base_url($project['image_md'])
                                        : $imageXs;

                                    $imageXxl = !empty($project['image_xxl'])
                                        ? base_url($project['image_xxl'])
                                        : $imageMd;

                                    $imageXxxl = !empty($project['image_xxxl'])
                                        ? base_url($project['image_xxxl'])
                                        : $imageXxl;

                                    $placeholder = 'data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E';
                                ?>

                                <div
                                    data-content-animation-item="<?= $index + 1; ?>"
                                    class="<?= $isActive ? '' : 'is-hidden'; ?>"
                                    aria-hidden="<?= $isActive ? 'false' : 'true'; ?>"
                                >

                                    <picture
                                        class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                                        data-plugin="appear"
                                        draggable="false"
                                    >

                                        <source
                                            data-srcset="<?= html_escape($imageXxxl); ?>"
                                            srcset="<?= $placeholder; ?>"
                                            media="(min-width: 1920px) and (min-height: 700px)"
                                            width="640"
                                            height="854"
                                        >

                                        <source
                                            data-srcset="<?= html_escape($imageXxl); ?>"
                                            srcset="<?= $placeholder; ?>"
                                            media="(min-width: 1440px) and (min-height: 700px)"
                                            width="640"
                                            height="854"
                                        >

                                        <source
                                            data-srcset="<?= html_escape($imageMd); ?>"
                                            srcset="<?= $placeholder; ?>"
                                            media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                            width="640"
                                            height="854"
                                        >

                                        <img
                                            data-src="<?= html_escape($imageXs); ?>"
                                            src="<?= $placeholder; ?>"
                                            alt="<?= html_escape($project['project_name']); ?>"
                                            width="640"
                                            height="854"
                                            draggable="false"
                                        >

                                    </picture>

                                    <noscript>

                                        <picture class="img-full parallax-image-move" draggable="false">

                                            <source
                                                srcset="<?= html_escape($imageXxxl); ?>"
                                                media="(min-width: 1920px) and (min-height: 700px)"
                                                width="640"
                                                height="854"
                                            >

                                            <source
                                                srcset="<?= html_escape($imageXxl); ?>"
                                                media="(min-width: 1440px) and (min-height: 700px)"
                                                width="640"
                                                height="854"
                                            >

                                            <source
                                                srcset="<?= html_escape($imageMd); ?>"
                                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                                width="640"
                                                height="854"
                                            >

                                            <img
                                                src="<?= html_escape($imageXs); ?>"
                                                alt="<?= html_escape($project['project_name']); ?>"
                                                width="640"
                                                height="854"
                                                draggable="false"
                                            >

                                        </picture>

                                    </noscript>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                <!-- <div class="content-animation">
                    <div data-content-animation-item="1" class="is-hidden" aria-hidden="true">
                        <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                            data-plugin="appear " draggable="false">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/hospitality_xxxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/hospitality_xxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/hospitality_md.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                            <img
                                data-src="assets/images/media/landing/3.nature/hospitality_xs.webp"
                                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                alt="" width="640" height="854" draggable="false">
                        </picture>
                        <noscript>
                            <picture class=" img-full parallax-image-move" draggable="false">
                                <source
                                srcset="assets/images/media/landing/3.nature/hospitality_xxxl.webp"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/hospitality_xxl.webp"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/hospitality_md.webp"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                                <img
                                src="assets/images/media/landing/3.nature/hospitality_xs.webp"
                                alt="" width="640" height="854" draggable="false">
                            </picture>
                        </noscript>
                    </div>
                    <div data-content-animation-item="2" class="" aria-hidden="false">
                        <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                            data-plugin="appear " draggable="false">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/green_bhoomi_xxxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/green_bhoomi_xxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/green_bhoomi_md.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                            <img
                                data-src="assets/images/media/landing/3.nature/green_bhoomi_xs.webp"
                                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                alt="" width="640" height="854" draggable="false">
                        </picture>
                        <noscript>
                            <picture class=" img-full parallax-image-move" draggable="false">
                                <source
                                srcset="assets/images/media/landing/3.nature/green_bhoomi_xxxl.webp"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/green_bhoomi_xxl.webp"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/green_bhoomi_md.webp"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                                <img
                                src="assets/images/media/landing/3.nature/green_bhoomi_xs.webp"
                                alt="" width="640" height="854" draggable="false">
                            </picture>
                        </noscript>
                    </div>
                    <div data-content-animation-item="3" class="is-hidden" aria-hidden="true">
                        <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                            data-plugin="appear " draggable="false">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/green_gold_xxxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/green_gold_xxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/green_gold_md.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                            <img
                                data-src="assets/images/media/landing/3.nature/green_gold_xs.webp"
                                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                alt="" width="640" height="854" draggable="false">
                        </picture>
                        <noscript>
                            <picture class=" img-full parallax-image-move" draggable="false">
                                <source
                                srcset="assets/images/media/landing/3.nature/green_gold_xxxl.webp"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/green_gold_xxl.webp"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/green_gold_md.webp"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                                <img
                                src="assets/images/media/landing/3.nature/green_gold_xs.webp"
                                alt="" width="640" height="854" draggable="false">
                            </picture>
                        </noscript>
                    </div>
                    <div data-content-animation-item="4" class="is-hidden" aria-hidden="true">
                        <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                            data-plugin="appear " draggable="false">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/entertainment_xxxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/entertainment_xxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/entertainment_md.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                            <img
                                data-src="assets/images/media/landing/3.nature/entertainment_xs.webp"
                                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                alt="" width="640" height="854" draggable="false">
                        </picture>
                        <noscript>
                            <picture class=" img-full parallax-image-move" draggable="false">
                                <source
                                srcset="assets/images/media/landing/3.nature/entertainment_xxxl.webp"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/entertainment_xxl.webp"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/entertainment_md.webp"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                                <img
                                src="assets/images/media/landing/3.nature/entertainment_xs.webp"
                                alt="" width="640" height="854" draggable="false">
                            </picture>
                        </noscript>
                    </div>
                    <div data-content-animation-item="5" class="is-hidden" aria-hidden="true">
                        <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                            data-plugin="appear " draggable="false">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/luxury_villa_xxxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/luxury_villa_xxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/luxury_villa_md.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                            <img
                                data-src="assets/images/media/landing/3.nature/luxury_villa_xs.webp"
                                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                alt="" width="640" height="854" draggable="false">
                        </picture>
                        <noscript>
                            <picture class=" img-full parallax-image-move" draggable="false">
                                <source
                                srcset="assets/images/media/landing/3.nature/luxury_villa_xxxl.webp"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/luxury_villa_xxl.webp"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/luxury_villa_md.webp"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                                <img
                                src="assets/images/media/landing/3.nature/luxury_villa_xs.webp"
                                alt="" width="640" height="854" draggable="false">
                            </picture>
                        </noscript>
                    </div>
                    <div data-content-animation-item="6" class="is-hidden" aria-hidden="true">
                        <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                            data-plugin="appear " draggable="false">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/sco_xxxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/sco_xxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/sco_md.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                            <img
                                data-src="assets/images/media/landing/3.nature/sco_xs.webp"
                                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                alt="" width="640" height="854" draggable="false">
                        </picture>
                        <noscript>
                            <picture class=" img-full parallax-image-move" draggable="false">
                                <source
                                srcset="assets/images/media/landing/3.nature/sco_xxxl.webp"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/sco_xxl.webp"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/sco_md.webp"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                                <img
                                src="assets/images/media/landing/3.nature/sco_xs.webp"
                                alt="" width="640" height="854" draggable="false">
                            </picture>
                        </noscript>
                    </div>
                    <div data-content-animation-item="7" class="is-hidden" aria-hidden="true">
                        <picture class="is-invisible--js is-hidden--no-js img-full parallax-image-move"
                            data-plugin="appear " draggable="false">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/highrise_xxxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/highrise_xxl.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                            <source
                                data-srcset="assets/images/media/landing/3.nature/highrise_md.webp"
                                srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                            <img
                                data-src="assets/images/media/landing/3.nature/highrise_xs.webp"
                                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22854%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20640%20854%22%3E%3C/svg%3E"
                                alt="" width="640" height="854" draggable="false">
                        </picture>
                        <noscript>
                            <picture class=" img-full parallax-image-move" draggable="false">
                                <source
                                srcset="assets/images/media/landing/3.nature/highrise_xxxl.webp"
                                media="(min-width: 1920px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/highrise_xxl.webp"
                                media="(min-width: 1440px) and (min-height: 700px)" width="640"
                                height="854">
                                <source
                                srcset="assets/images/media/landing/3.nature/highrise_md.webp"
                                media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                                width="640" height="854">
                                <img
                                src="assets/images/media/landing/3.nature/highrise_xs.webp"
                                alt="" width="640" height="854" draggable="false">
                            </picture>
                        </noscript>
                    </div>
                </div> -->
            </div>
        </div>
        <div class="col col--md-6" data-plugin="parallax " data-parallax-enable-mq="md-up"
            data-parallax-clamp="true" data-parallax-measure-selector=".sticky"
            data-parallax--320-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)"}'
            data-parallax--420-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}'
            data-parallax--520-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)"}'>
            <div class="col--md-5  js-nature-controller-selector pl-1 pt-2"
                data-plugin="contentAnimation" data-content-animation-fixed-height="false"
                data-content-animation-animations='{
                "changeShow": {"name": "text"},
                "changeHide": {"name": "fadeOut", "duration": "fast"}
                }' data-content-animation-plugins="controller events height counter">
                
                <div class="content-animation mb-0.5">
                    <?php if (!empty($projects)): ?>
                        <?php foreach ($projects as $index => $project): ?>
                            <?php
                                $projectId = $project['id'];
                                $isActive = ($project['slug'] == 'greenbhoomi');
                                $projectUrl = !empty($project['slug'])
                                    ? base_url($project['slug'])
                                    : 'javascript:void(0);';
                                $highlights = isset($projectHighlights[$projectId])
                                    ? $projectHighlights[$projectId]
                                    : [];
                            ?>
                            <div data-content-animation-item="<?= $index + 1; ?>" class="<?= $isActive ? '' : 'is-hidden'; ?> heightfix" aria-hidden="<?= $isActive ? 'false' : 'true'; ?>" >
                                <h3 class="h3 mtb-2">
                                    <?= html_escape($project['project_name']); ?><br />
                                    <small><?= html_escape($project['project_category']); ?></small>
                                </h3>
                                <p class="text-t1 leading-trim mb-1">
                                    <b>Status:</b>
                                    <?= html_escape($project['project_status']); ?>
                                </p>
                                <p class="text-t1 leading-trim mb-1">
                                    <?= truncateText(
                                        $project['short_description'],
                                        200
                                    ); ?>
                                </p>
                                <p class="text-t1 leading-trim mb-0.5">
                                    <b>
                                        <?= strtolower($project['project_category']) == 'commercial'
                                            ? 'Focus Areas'
                                            : 'Highlights'; ?>
                                    </b>
                                </p>
                                <?php if (!empty($highlights)): ?>
                                    <ul class="text-t1 leading-trim">
                                        <?php foreach ($highlights as $highlight): ?>
                                            <li>
                                                <?= html_escape($highlight['highlight']); ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                <p class="text-left mt-0.5">
                                    <?php if (!empty($project['slug'])): ?>
                                        <a href="<?= html_escape($projectUrl); ?>" class="btn btn--secondary golden mobbtngolden" style="border:none !important; display:inline-flex; align-items:center; justify-content:center; color:#2a2f31 !important;font-size: 14px !important;">View Details</a>
                                    <?php endif; ?>
                                </p>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="heightfix">
                            <p>No projects available.</p>
                        </div>

                    <?php endif; ?>

                </div>

                <div class="group group--small" style="margin-top: 10%;">
                <a class="btn btn--outline btn--sm btn--square js-content-animation-prev"
                    tabindex="0" role="button">
                    <span class="btn__content">
                        <span class="btn__icon ">
                            <svg class="icon icon-arrow-left" width="17" height="16" aria-hidden="true"
                            viewBox="0 0 17 16" style="--icon-width: 17; --icon-height: 16;">
                            <use href="assets/images/icons.svg#arrow-left" xlink:href="assets/images/icons.svg#arrow-left">
                            </use>
                            </svg>
                        </span>
                    </span>
                </a>
                <a class="btn btn--outline btn--sm btn--square js-content-animation-next"
                    tabindex="0" role="button">
                    <span class="btn__content">
                        <span class="btn__icon ">
                            <svg class="icon icon-arrow-right" width="17" height="16"
                            aria-hidden="true" viewBox="0 0 17 16"
                            style="--icon-width: 17; --icon-height: 16;">
                            <use href="assets/images/icons.svg#arrow-right" xlink:href="assets/images/icons.svg#arrow-right">
                            </use>
                            </svg>
                        </span>
                    </span>
                </a>
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="l-place sticky__layer" data-scroll-snap-point='[
        { "viewport": 0, "element": 0 },
        { "viewport": 0, "element": 60 }
        ]'>
    <?php if(!empty($statistics_slider)): ?>
        <div class="l-place-webgl">
            <div class="l-place-webgl-caption pt-6:md pt-4:xxxl px-layout">
                <h2 class="text-right overlayshadow g1 leading-trim" data-reveal="title">
                    <?php echo $statistics_slider['title']; ?>
                </h2>
                <div class="mt-1">
                    <p class="l-place-webgl-caption__subtitle overlayshadow fs24 ls2 text-b1 text-right leading-trim"
                    data-reveal="text" data-reveal-distance="100px">
                    <?php echo $statistics_slider['sub_title']; ?>
                    </p>
                </div>
            </div>
            <div class="px-layout">
                <div class="l-place-webgl__text mt-3 col col--md-4">
                    <p class="overlayshadow text-t1 leading-trim" data-reveal="text">
                    <?php echo $statistics_slider['description']; ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="l-place-description pr-layout pb-layout" data-plugin="parallax"
        data-parallax-enable-mq="md-up" data-parallax-clamp="true"
        data-parallax--700-0='{"transform": "translateY(0%)"}'
        data-parallax--950-0='{"transform": "translateY(120%)"}'
        data-parallax-measure-selector=".sticky">
        <h3 class="h3 mt-6 offset--md-6 overlayshadow leading-trim" data-reveal="text">
            We are helping people find the right property with confidence. Our growing presence across 100+ prime locations reflects our commitment to making real estate simple, transparent, and accessible for everyone. With trusted guidance and a wide range of opportunities, we make every property journey easier and more rewarding.
        </h3>
    </div>
    </div>
</div>
<div
    class="l-nature sticky sticky sticky--full-height sticky--under-previous is-hidden--lg-up ui-dark ui-background"
    id="nature-mobile">
    <div class="sticky__layer sticky__layer--sticky" data-scroll data-scroll-sticky
    data-scroll-target="#nature-mobile">
    <div class="l-nature-bg">
        <?php if(!empty($our_projects_slider)): ?>
            <div class="l-nature-bg-item--webgl l-nature-bg-item" data-plugin="parallax"
                data-parallax-clamp="true" data-parallax-enable-mq="md-down"
                data-parallax-measure-selector=".sticky"
                data-parallax--220-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)"}'
                data-parallax--320-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)"}'>
                <div class="background background--cover" data-plugin="parallax"
                    data-parallax-clamp="true" data-parallax-measure-selector=".sticky"
                    data-parallax-enable-mq="md-down" data-parallax-0-0='{"transform": "scale(1.2)"}'
                    data-parallax--370-0='{"transform": "scale(1.0)"}'>
                    <picture class="is-invisible--js is-hidden--no-js img-full" data-plugin="appear "
                    draggable="false">
                    <img data-src="<?= base_url($our_projects_slider['image_xs']); ?>"
                        src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22360%22%20height=%22640%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20360%20640%22%3E%3C/svg%3E"
                        alt="" width="360" height="640" decoding="async" draggable="false">
                    </picture>
                    <noscript>
                    <picture class=" img-full" draggable="false">
                        <img src="<?= base_url($our_projects_slider['image_xs']); ?>" alt=""
                            width="360" height="640" decoding="async" draggable="false">
                    </picture>
                    </noscript>
                </div>
                
                    <div class="col col--xs-4 l-nature-bg-caption px-layout pb-4" data-plugin="parallax"
                        data-parallax-clamp="true" data-parallax-enable-mq="md-down"
                        data-parallax-measure-selector=".sticky"
                        data-parallax--100-0='{"opacity": "1", "transform": "translateY(0vh)"}'
                        data-parallax--150-0='{"opacity": "0", "transform": "translateY(-50vh)"}'>
                        <h2 class="g1 overlayshadow leading-trim text-right">
                            <?php echo $our_projects_slider['title']; ?>
                        </h2>
                        <div class="mt-1">
                        <p class="l-nature-bg-caption__subtitle overlayshadow text-a1 leading-trim text-right">
                            <?php echo $our_projects_slider['sub_title']; ?>
                        </p>
                        </div>
                        <div class="l-nature-bg-caption__text col col--md-6 mt-3">
                        <p class="text-t1 leading-trim">
                            <?php
                                $text = $our_projects_slider['description'];
                                echo truncateText($text);
                            ?>
                        </p>
                        </div>
                    </div>
                
                <div class="l-nature-bg-gradient" data-plugin="parallax" data-parallax-clamp="true"
                    data-parallax-enable-mq="md-down" data-parallax-measure-selector=".sticky"
                    data-parallax--150-0='{"transform": "translateY(0vh)"}'
                    data-parallax--320-0='{"transform": "translateY(-68vh)"}'></div>
            </div>
        <?php endif; ?>
        <div class="l-nature-bg-item background" data-plugin="parallax" data-parallax-clamp="true"
            data-parallax-measure-selector=".sticky" data-parallax-enable-mq="md-down"
            data-parallax--220-0='{"transform": "scale(1.2)"}'
            data-parallax--420-0='{"transform": "scale(1.0)"}'>
            <picture class="is-invisible--js is-hidden--no-js img-cover" data-plugin="appear "
                draggable="false">
                <img data-src="assets/images/media/landing/3.nature/nature-caption-xs.webp"
                src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22360%22%20height=%22640%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20360%20640%22%3E%3C/svg%3E"
                alt="" width="360" height="640" decoding="async" draggable="false">
            </picture>
            <noscript>
                <picture class=" img-cover" draggable="false">
                <img src="assets/images/media/landing/3.nature/nature-caption-xs.webp" alt=""
                    width="360" height="640" decoding="async" draggable="false">
                </picture>
            </noscript>
        </div>
    </div>
    <div class="l-nature__caption">
        <div class="l-nature__caption__inner col col--xs-4 row pl-layout">
            <div class="col col--xs-2 mr-layout ml-auto  mb-4" data-plugin="parallax "
                data-parallax-clamp="true" data-parallax-enable-mq="md-down"
                data-parallax-measure-selector=".sticky"
                data-parallax--100-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "translateY(100vh)"}'
                data-parallax--220-0='{"clip-path": "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", "transform": "translateY(0vh)"}'
                data-parallax--270-0='{"clip-path": "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)", "transform": "translateY(-30vh)"}'>
                <div class="vimeo-background background background--cover">
                <iframe
                    style="--ratio: 2.4; --aspect-ratio: 960 / 400; overflow: hidden; border: none;"
                    width="960" height="400" loading="lazy"
                    src="https://player.vimeo.com/video/1223603556?loop=1&amp;muted=1&amp;autoplay=1&amp;autopause=0&amp;background=1"
                    allow="autoplay; encrypted-media" allowfullscreen></iframe>
                </div>
            </div>
            <div class="l-nature__caption__text col col--xs-4 ui-dark ui-background px-1 py-1"
                data-plugin="parallax" data-parallax-pattern="natureCaptionMoveUp">
                <h3 class="h3 leading-trim">
                Enjoy nature&rsquo;s embrace that shields you from the world outside.
                Climbing rooftop plants, winding layouts of flowerbeds, emerald lawns. BST
                Developers
                lets you learn the art of leisure.
                </h3>
                <div class="mt-1.5">
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
<script>
(function () {
    function cloneButton(btn) {
        var $btn = jQuery(btn);
        if ($btn.data("clone-fixed")) return;
        $btn.data("clone-fixed", true);

        var $container = $btn;
        var $text = $container.children(".btn__content").children(".btn__text");
        var $icon = $container.children(".btn__content").children(".btn__icon");

        if ($text.length && !$text.find('[data-plugin~="button"]').length) {
            $text.addClass("btn__text--clone");
            if (!$text.next().hasClass("btn__text--clone")) {
                $text
                    .clone()
                    .attr("aria-hidden", "true")
                    .attr("data-nosnippet", "")
                    .insertAfter($text);
            }
        }

        if ($icon.length && !$icon.is('[data-plugin~="button"]') && !$icon.find('[data-plugin~="button"]').length) {
            $icon.addClass("btn__icon--clone");
            if (!$icon.next().hasClass("btn__icon--clone")) {
                $icon
                    .clone()
                    .attr("aria-hidden", "true")
                    .attr("data-nosnippet", "")
                    .insertAfter($icon);
            }
        }

        $container.addClass("btn--cloned");
    }

    function initButtonsInItem($item) {
        $item.find('.btn--clone[data-button-clone-content="true"]').each(function () {
            cloneButton(this);
        });
    }

    function initVisibleButtons() {
        jQuery('[data-content-animation-item]').each(function () {
            var $item = jQuery(this);
            if (!$item.hasClass("is-hidden")) {
                initButtonsInItem($item);
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(function () {
            initVisibleButtons();
        }, 100);

        var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                if (mutation.type === "attributes" && mutation.attributeName === "class") {
                    var $item = jQuery(mutation.target);
                    if (!$item.hasClass("is-hidden") && $item.is("[data-content-animation-item]")) {
                        initButtonsInItem($item);
                    }
                }
            });
        });

        jQuery('[data-content-animation-item]').each(function () {
            observer.observe(this, {
                attributes: true,
                attributeFilter: ["class"]
            });
        });

        setInterval(initVisibleButtons, 1500);
    });
})();
document.querySelectorAll('a[href*="detail"]').forEach(a => {
    a.addEventListener('click', function (event) {
        console.log('Clicked link:', this.href);
        console.log('Default prevented:', event.defaultPrevented);
    });
});
</script>
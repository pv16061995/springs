<div class="l-wellness sticky sticky--full-height sticky--under-previous sticky--under-next is-hidden--md-down" id="wellness" data-plugin="reveal">
    <div class="sticky__layer sticky__layer--sticky" data-scroll data-scroll-sticky
    data-scroll-target="#wellness">
    <div class="l-wellness__webgl ui-background ui-dark"
        data-scroll-snap-point='[    { "viewport": 0, "element": 100 }]'>
        <div class="l-wellness__webgl-inner">
            <div data-plugin="webglWellness parallax" data-parallax-pattern="webglWellness">
                <canvas class="js-wellness-canvas is-active"></canvas>
                <div class="l-wellness__webgl-circle">
                <span></span>
                <span></span>
                <span></span>
                </div>
            </div>
            <div class="background background--bottom background--cover">
                <picture class="is-invisible--js is-hidden--no-js img-cover" data-plugin="appear" draggable="false">
                    <source
                        data-srcset="<?php if (isset($chairmen_msg['image_xxxl'])) echo base_url($chairmen_msg['image_xxxl']); ?>"
                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                        media="(min-width: 1920px) and (min-height: 700px)" width="720" height="450">
                    <source
                        data-srcset="<?php if (isset($chairmen_msg['image_xxl'])) echo base_url($chairmen_msg['image_xxl']); ?>"
                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                        media="(min-width: 1440px) and (min-height: 700px)" width="720" height="450">
                    <source
                        data-srcset="<?php if (isset($chairmen_msg['image_md'])) echo base_url($chairmen_msg['image_md']); ?>"
                        srcset="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                        media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                        width="720" height="450">
                    <img
                        data-src="<?php if (isset($chairmen_msg['image_xs'])) echo base_url($chairmen_msg['image_xs']); ?>"
                        src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22720%22%20height=%22450%22%20preserveAspectRatio=%22xMinYMax%20meet%22%20viewBox=%220%200%20720%20450%22%3E%3C/svg%3E"
                        alt="" width="720" height="450" draggable="false">
                </picture>
                <noscript>
                    <picture class=" img-cover" draggable="false">
                        <source
                            srcset="<?php if (isset($chairmen_msg['image_xxxl'])) echo base_url($chairmen_msg['image_xxxl']); ?>"
                            media="(min-width: 1920px) and (min-height: 700px)" width="720" height="450">
                        <source
                            srcset="<?php if (isset($chairmen_msg['image_xxl'])) echo base_url($chairmen_msg['image_xxl']); ?>"
                            media="(min-width: 1440px) and (min-height: 700px)" width="720" height="450">
                        <source
                            srcset="<?php if (isset($chairmen_msg['image_md'])) echo base_url($chairmen_msg['image_md']); ?>"
                            media="(min-width: 568px) and (max-aspect-ratio: 13 / 9), (min-width: 668px) and (min-height: 416px), (min-width: 980px)"
                            width="720" height="450">
                        <img
                            src="<?php if (isset($chairmen_msg['image_xs'])) echo base_url($chairmen_msg['image_xs']); ?>"
                            alt="" width="720" height="450" draggable="false">
                    </picture>
                </noscript>
            </div>
        </div>
        <?php if (isset($chairmen_msg)): ?>
        <div class="l-wellness__webgl-caption pt-2 ml-2">
            <h1 class="h1 col col--md-7 offset--md-1 mb-1 leading-trim" data-reveal="text" style="color: #d7ab3e !important; font-size: 60px; font-weight: 400;"><?php echo $chairmen_msg['heading']; ?></h1>
            <p class="col  col--md-5 offset--md-1 mb-1 text-justify P_cmdmessege" data-reveal="text"><?php echo $chairmen_msg['description']; ?></p>
            <div class="col col--md-5 offset--md-1 text-right">
                <p class="h4 leading-trim" data-reveal="text" style="color: #d7ab3e !important; font-weight: 800;">
                    <?php echo $chairmen_msg['name']; ?><br />
                    <?php echo $chairmen_msg['position']; ?>
                </p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    </div>
</div>
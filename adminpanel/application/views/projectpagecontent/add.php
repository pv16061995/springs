<!DOCTYPE html>
<html lang="en">
   <head>
      <?php $this->load->view('layout/head'); ?>
      <!-- Font Awesome-->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/fontawesome.css">
      <!-- ico-font-->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/icofont.css">
      <!-- Themify icon-->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/themify.css">
      <!-- Flag icon-->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/flag-icon.css">
      <!-- Feather icon-->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/feather-icon.css">
      <!-- Bootstrap css-->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.css">
      <!-- App css-->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/style.css">
      <link id="color" rel="stylesheet" href="<?php echo base_url();?>assets/css/color-1.css" media="screen">
      <!-- Responsive css-->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/responsive.css">
      <!-- Plugins css start-->
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/select2.css">
      <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/dropzone.css">
      <!-- Plugins css Ends-->
   </head>
   <body>
      <!-- Loader starts-->
      <?php $this->load->view('layout/preloader'); ?>
      <!-- Loader ends-->
      <!-- page-wrapper Start-->
      <div class="page-wrapper" id="pageWrapper">
         <!-- Page Header Start-->
         <?php $this->load->view('layout/header'); ?>
         <!-- Page Header Ends-->
         <!-- Page Body Start-->
         <div class="page-body-wrapper horizontal-menu">
            <!-- Page Sidebar Start-->
            <?php $this->load->view('layout/menu'); ?>
            <!-- Page Sidebar Ends-->
            <div class="page-body">
               <!-- Container-fluid starts-->
               <div class="container-fluid">
                  <div class="row">
                     <div class="col-sm-12">
                        <div class="card">
                           <div class="card-header pb-0">
                              <h5>Add/Edit Page Content</h5>
                           </div>
                           <div class="card-body add-post">
                                <form action="<?= base_url('projectpagecontent/save'); ?>"
                                    method="post"
                                    enctype="multipart/form-data"
                                    class="row needs-validation"
                                    novalidate>

                                    <input type="hidden" name="page_content_id"
                                        value="<?= isset($page_content['id']) ? (int)$page_content['id'] : ''; ?>">

                                    <!-- Project Selection -->
                                    <div class="col-md-12">
                                        <h4 class="mb-3">Project Information</h4>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Project <span class="text-danger">*</span></label>
                                            <select name="project_id" class="form-control" required>
                                                <option value="">Select Project</option>
                                                <?php if (!empty($projects)) { ?>
                                                    <?php foreach ($projects as $project) { ?>
                                                        <option value="<?= (int)$project['id']; ?>"
                                                            <?= (isset($page_content['project_id']) &&
                                                                $page_content['project_id'] == $project['id'])
                                                                ? 'selected' : ''; ?>>
                                                            <?= htmlspecialchars($project['project_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                        </option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Hero Section -->
                                    <div class="col-md-12">
                                        <hr>
                                        <h4 class="mb-3">Hero Section</h4>
                                    </div>

                                    <?php
                                    $hero_fields = [
                                        'hero_eyebrow' => 'Hero Eyebrow',
                                        'hero_title' => 'Hero Title',
                                        'hero_location' => 'Hero Location',
                                        'hero_nearby_location' => 'Nearby Location',
                                        'hero_plot_size' => 'Hero Plot Size',
                                        'hero_bg_class' => 'Hero Background Class'
                                    ];
                                    ?>

                                    <?php foreach ($hero_fields as $field => $label) { ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><?= $label; ?></label>
                                                <input type="text"
                                                    name="<?= $field; ?>"
                                                    class="form-control"
                                                    placeholder="Enter <?= strtolower($label); ?>"
                                                    value="<?= isset($page_content[$field])
                                                        ? htmlspecialchars($page_content[$field], ENT_QUOTES, 'UTF-8')
                                                        : ''; ?>">
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Hero Subtitle</label>
                                            <textarea name="hero_subtitle" class="form-control ckEditor" rows="3"><?= isset($page_content['hero_subtitle'])
                                                ? htmlspecialchars($page_content['hero_subtitle'], ENT_QUOTES, 'UTF-8')
                                                : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Brochure -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Brochure PDF</label>
                                            <input type="file" name="brochure_file" class="form-control-file"
                                                accept=".pdf">

                                            <?php if (!empty($page_content['brochure_file'])) { ?>
                                                <div class="mt-2">
                                                    <a href="<?= base_url($page_content['brochure_file']); ?>"
                                                    target="_blank">View Existing Brochure</a>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>

                                    <!-- About Section -->
                                    <div class="col-md-12">
                                        <hr>
                                        <h4 class="mb-3">About Section</h4>
                                    </div>

                                    <?php
                                    $about_fields = [
                                        'about_title' => 'About Title',
                                        'about_subtitle' => 'About Subtitle'
                                    ];
                                    ?>

                                    <?php foreach ($about_fields as $field => $label) { ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><?= $label; ?></label>
                                                <input type="text"
                                                    name="<?= $field; ?>"
                                                    class="form-control"
                                                    value="<?= isset($page_content[$field])
                                                        ? htmlspecialchars($page_content[$field], ENT_QUOTES, 'UTF-8')
                                                        : ''; ?>">
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>About Description</label>
                                            <textarea name="about_description" class="form-control ckEditor" rows="4"><?= isset($page_content['about_description'])
                                                ? htmlspecialchars($page_content['about_description'], ENT_QUOTES, 'UTF-8')
                                                : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Location Section -->
                                    <div class="col-md-12">
                                        <hr>
                                        <h4 class="mb-3">Location Section</h4>
                                    </div>

                                    <?php
                                    $location_fields = [
                                        'location_title' => 'Location Title',
                                        'location_subtitle' => 'Location Subtitle',
                                        'location_button_text' => 'Location Button Text'
                                    ];
                                    ?>

                                    <?php foreach ($location_fields as $field => $label) { ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><?= $label; ?></label>
                                                <input type="text"
                                                    name="<?= $field; ?>"
                                                    class="form-control"
                                                    value="<?= isset($page_content[$field])
                                                        ? htmlspecialchars($page_content[$field], ENT_QUOTES, 'UTF-8')
                                                        : ''; ?>">
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Location Description</label>
                                            <textarea name="location_description" class="form-control ckEditor" rows="3"><?= isset($page_content['location_description'])
                                                ? htmlspecialchars($page_content['location_description'], ENT_QUOTES, 'UTF-8')
                                                : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Location Map Link</label>
                                            <textarea name="location_map_link" class="form-control ckEditor" rows="2"><?= isset($page_content['location_map_link'])
                                                ? htmlspecialchars($page_content['location_map_link'], ENT_QUOTES, 'UTF-8')
                                                : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Location Map Image</label>
                                            <input type="file" name="location_map_image"
                                                class="form-control-file" accept="image/*">

                                            <?php if (!empty($page_content['location_map_image'])) { ?>
                                                <div class="mt-2">
                                                    <img src="<?= base_url($page_content['location_map_image']); ?>"
                                                        alt="Location Map"
                                                        style="max-width:180px; height:auto;">
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>

                                    <!-- Plot Section -->
                                    <div class="col-md-12">
                                        <hr>
                                        <h4 class="mb-3">Plot Section</h4>
                                    </div>

                                    <?php
                                    $plot_fields = [
                                        'plot_title' => 'Plot Title',
                                        'plot_note' => 'Plot Note',
                                        'plot_button_text' => 'Plot Button Text'
                                    ];
                                    ?>

                                    <?php foreach ($plot_fields as $field => $label) { ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><?= $label; ?></label>
                                                <input type="text"
                                                    name="<?= $field; ?>"
                                                    class="form-control"
                                                    value="<?= isset($page_content[$field])
                                                        ? htmlspecialchars($page_content[$field], ENT_QUOTES, 'UTF-8')
                                                        : ''; ?>">
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Plot Subtitle</label>
                                            <textarea name="plot_subtitle" class="form-control ckEditor" rows="3"><?= isset($page_content['plot_subtitle'])
                                                ? htmlspecialchars($page_content['plot_subtitle'], ENT_QUOTES, 'UTF-8')
                                                : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Plot Images -->
                                    <div class="col-md-12">
                                        <h5>Plot Images</h5>
                                    </div>

                                    <?php
                                    $plot_images = [
                                        'plot_image_xs' => 'Extra Small Image',
                                        'plot_image_md' => 'Medium Image',
                                        'plot_image_xxl' => 'XXL Image',
                                        'plot_image_xxxl' => 'XXXL Image'
                                    ];
                                    ?>

                                    <?php foreach ($plot_images as $field => $label) { ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><?= $label; ?></label>
                                                <input type="file"
                                                    name="<?= $field; ?>"
                                                    class="form-control-file"
                                                    accept="image/*">

                                                <?php if (!empty($page_content[$field])) { ?>
                                                    <div class="mt-2">
                                                        <img src="<?= base_url($page_content[$field]); ?>"
                                                            alt="<?= $label; ?>"
                                                            style="max-width:180px; height:auto;">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <!-- Gallery Section -->
                                    <div class="col-md-12">
                                        <hr>
                                        <h4 class="mb-3">Gallery Section</h4>
                                    </div>

                                    <?php
                                    $gallery_fields = [
                                        'gallery_title' => 'Gallery Title',
                                        'gallery_subtitle' => 'Gallery Subtitle',
                                        'gallery_button_text' => 'Gallery Button Text',
                                        'gallery_button_link' => 'Gallery Button Link'
                                    ];
                                    ?>

                                    <?php foreach ($gallery_fields as $field => $label) { ?>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><?= $label; ?></label>
                                                <input type="text"
                                                    name="<?= $field; ?>"
                                                    class="form-control"
                                                    value="<?= isset($page_content[$field])
                                                        ? htmlspecialchars($page_content[$field], ENT_QUOTES, 'UTF-8')
                                                        : ''; ?>">
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <!-- CTA Section -->
                                    <div class="col-md-12">
                                        <hr>
                                        <h4 class="mb-3">Call To Action Section</h4>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>CTA Title</label>
                                            <input type="text"
                                                name="cta_title"
                                                class="form-control"
                                                value="<?= isset($page_content['cta_title'])
                                                    ? htmlspecialchars($page_content['cta_title'], ENT_QUOTES, 'UTF-8')
                                                    : ''; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>CTA Description</label>
                                            <textarea name="cta_description" class="form-control ckEditor" rows="3"><?= isset($page_content['cta_description'])
                                                ? htmlspecialchars($page_content['cta_description'], ENT_QUOTES, 'UTF-8')
                                                : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Display Status:</label>
                                            <div class="m-checkbox-inline">

                                                <label class="f-w-500 mr-3">
                                                    <input class="radio_animated" type="radio"
                                                        name="status" value="1"
                                                        <?php echo (!empty($page_content))
                                                            ? ($page_content['status'] == 1 ? 'checked' : '')
                                                            : 'checked'; ?>>
                                                    Active
                                                </label>

                                                <label class="f-w-500">
                                                    <input class="radio_animated" type="radio"
                                                        name="status" value="0"
                                                        <?php echo (!empty($page_content) && $page_content['status'] == 0) ? 'checked' : ''; ?>>
                                                    Inactive
                                                </label>

                                            </div>
                                        </div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary">
                                            <?= isset($page_content['id']) ? 'Update' : 'Submit'; ?>
                                        </button>

                                        <a href="<?= base_url('projectlist/page_contents'); ?>"
                                        class="btn btn-light">Cancel</a>
                                    </div>

                                </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- Container-fluid Ends-->
            </div>
         </div>
         <!-- footer start-->
         <?php $this->load->view('layout/footer'); ?>
      </div>
      </div>
      <!-- latest jquery-->
      <script src="<?php echo base_url();?>assets/js/jquery-3.5.1.min.js"></script>
      <!-- feather icon js-->
      <script src="<?php echo base_url();?>assets/js/icons/feather-icon/feather.min.js"></script>
      <script src="<?php echo base_url();?>assets/js/icons/feather-icon/feather-icon.js"></script>
      <!-- Sidebar jquery-->
      <script src="<?php echo base_url();?>assets/js/sidebar-menu.js"></script>
      <script src="<?php echo base_url();?>assets/js/config.js"></script>
      <!-- Bootstrap js-->
      <script src="<?php echo base_url();?>assets/js/bootstrap/popper.min.js"></script>
      <script src="<?php echo base_url();?>assets/js/bootstrap/bootstrap.min.js"></script>
      <!-- Plugins JS start-->
      <script src="<?php echo base_url();?>assets/js/editor/ckeditor/ckeditor.js"></script>
      <script src="<?php echo base_url();?>assets/js/editor/ckeditor/adapters/jquery.js"></script>
      <script src="<?php echo base_url();?>assets/js/dropzone/dropzone.js"></script>
      <script src="<?php echo base_url();?>assets/js/dropzone/dropzone-script.js"></script>
      <script src="<?php echo base_url();?>assets/js/select2/select2.full.min.js"></script>
      <script src="<?php echo base_url();?>assets/js/select2/select2-custom.js"></script>
      <script src="<?php echo base_url();?>assets/js/email-app.js"></script>
      <script src="<?php echo base_url();?>assets/js/form-validation-custom.js"></script>
      <!-- Plugins JS Ends-->
      <!-- Theme js-->
      <script src="<?php echo base_url();?>assets/js/script.js"></script>
      <script src="<?php echo base_url();?>assets/js/theme-customizer/customizer.js"></script>
      <!-- login js-->
      <!-- Plugin used-->
   </body>
</html>
<script src="<?php echo base_url();?>assets/js/ckeditor.js"></script>
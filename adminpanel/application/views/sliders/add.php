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
                              <h5>Add/Edit Sliders</h5>
                           </div>
                           <div class="card-body add-post">
                            <form class="row needs-validation"
                                method="post"
                                action="<?php echo base_url('sliders/save'); ?>"
                                enctype="multipart/form-data">

                                <?php if (!empty($slider)): ?>
                                    <input type="hidden" name="slider_id"
                                        value="<?php echo $slider['id']; ?>">
                                <?php endif; ?>

                                <!-- Page Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="page_name">Page Name:</label>
                                        <input type="text" class="form-control"
                                            id="page_name" name="page_name"
                                            placeholder="Enter Page Name (e.g. home)"
                                            value="<?php echo !empty($slider) ? htmlspecialchars($slider['page_name'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($this->input->get('page', TRUE) ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Tag Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tag_name">Tag Name:</label>
                                        <input type="text" class="form-control"
                                            id="tag_name" name="tag_name"
                                            placeholder="Enter Tag Name"
                                            value="<?php echo !empty($slider) ? htmlspecialchars($slider['tag_name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Title -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title">Title:</label>
                                        <input type="text" class="form-control"
                                            id="title" name="title"
                                            placeholder="Enter Title"
                                            value="<?php echo !empty($slider) ? htmlspecialchars($slider['title'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Sub Title -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sub_title">Sub Title:</label>
                                        <input type="text" class="form-control"
                                            id="sub_title" name="sub_title"
                                            placeholder="Enter Sub Title"
                                            value="<?php echo !empty($slider) ? htmlspecialchars($slider['sub_title'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description">Description:</label>
                                        <textarea class="form-control ckEditor"
                                                id="description" name="description"
                                                rows="5"
                                                placeholder="Enter Description"
                                                required><?php echo !empty($slider) ? htmlspecialchars($slider['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>

                                <?php
                                $image_fields = [
                                    'image_xxxl' => 'Image XXXL (2563 × 1601)',
                                    'image_xxl'  => 'Image XXL (2016 × 1260)',
                                    'image_md'   => 'Image MD (1440 × 900)',
                                    'image_xs'   => 'Image XS (720 × 1280)'
                                ];
                                ?>

                                <?php foreach ($image_fields as $field => $label): ?>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="<?php echo $field; ?>">
                                                <?php echo $label; ?>:
                                            </label>

                                            <input type="file"
                                                class="form-control"
                                                id="<?php echo $field; ?>"
                                                name="<?php echo $field; ?>"
                                                accept=".jpg,.jpeg,.png,.webp">

                                            <small class="text-muted">
                                                Allowed: JPG, JPEG, PNG, WEBP
                                            </small>

                                            <?php if (!empty($slider[$field])): ?>
                                                <div class="mt-2">
                                                    <img src="<?php echo actual_url($slider[$field]); ?>"
                                                        alt="<?php echo $label; ?>"
                                                        width="120" height="80"
                                                        style="object-fit:cover;">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <!-- Display Order -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="display_order">Display Order:</label>
                                        <input type="number"
                                            class="form-control"
                                            id="display_order"
                                            name="display_order"
                                            min="0"
                                            value="<?php echo !empty($slider) ? (int)$slider['display_order'] : 0; ?>">
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status:</label>

                                        <div class="m-checkbox-inline">
                                            <label class="f-w-500 mr-3">
                                                <input class="radio_animated"
                                                    type="radio"
                                                    name="status"
                                                    value="1"
                                                    <?php echo (!empty($slider))
                                                        ? ($slider['status'] == 1 ? 'checked' : '')
                                                        : 'checked'; ?>>
                                                Active
                                            </label>

                                            <label class="f-w-500">
                                                <input class="radio_animated"
                                                    type="radio"
                                                    name="status"
                                                    value="0"
                                                    <?php echo (!empty($slider) && $slider['status'] == 0) ? 'checked' : ''; ?>>
                                                Inactive
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-12">
                                    <button class="btn btn-primary" type="submit">
                                        <?php echo !empty($slider) ? 'Update Slider' : 'Save Slider'; ?>
                                    </button>

                                    <a href="<?php echo base_url('sliders?page=' . urlencode($this->input->get('page', TRUE) ?? ($slider['page_name'] ?? ''))); ?>"
                                    class="btn btn-light">
                                        Cancel
                                    </a>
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
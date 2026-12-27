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
                              <h5>Edit Home Hero</h5>
                           </div>
                           <div class="card-body add-post">
                                <form class="row needs-validation"
                                    method="post"
                                    action="<?php echo base_url('homehero/save'); ?>">

                                    <?php if (!empty($hero_caption)): ?>
                                        <input type="hidden" name="id"
                                            value="<?php echo (int)$hero_caption['id']; ?>">
                                    <?php endif; ?>

                                    <!-- Main Heading -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="main_heading">Main Heading:</label>
                                            <textarea class="form-control ckEditor"
                                                    id="main_heading"
                                                    name="main_heading"
                                                    rows="4"
                                                    placeholder="Enter Main Heading"
                                                    required><?php echo !empty($hero_caption) ? htmlspecialchars($hero_caption['main_heading'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Sub Heading -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="sub_heading">Sub Heading:</label>
                                            <textarea class="form-control ckEditor"
                                                    id="sub_heading"
                                                    name="sub_heading"
                                                    rows="5"
                                                    placeholder="Enter Sub Heading"><?php echo !empty($hero_caption) ? htmlspecialchars($hero_caption['sub_heading'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Primary Button Text -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="primary_button_text">Primary Button Text:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="primary_button_text"
                                                name="primary_button_text"
                                                placeholder="Enter Primary Button Text"
                                                value="<?php echo !empty($hero_caption) ? htmlspecialchars($hero_caption['primary_button_text'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        </div>
                                    </div>

                                    <!-- Primary Button Link -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="primary_button_link">Primary Button Link:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="primary_button_link"
                                                name="primary_button_link"
                                                placeholder="Enter Primary Button Link"
                                                value="<?php echo !empty($hero_caption) ? htmlspecialchars($hero_caption['primary_button_link'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        </div>
                                    </div>

                                    <!-- Secondary Button Text -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="secondary_button_text">Secondary Button Text:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="secondary_button_text"
                                                name="secondary_button_text"
                                                placeholder="Enter Secondary Button Text"
                                                value="<?php echo !empty($hero_caption) ? htmlspecialchars($hero_caption['secondary_button_text'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        </div>
                                    </div>

                                    <!-- Secondary Button Link -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="secondary_button_link">Secondary Button Link:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="secondary_button_link"
                                                name="secondary_button_link"
                                                placeholder="Enter Secondary Button Link"
                                                value="<?php echo !empty($hero_caption) ? htmlspecialchars($hero_caption['secondary_button_link'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        </div>
                                    </div>

                                    <!-- Video Link -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="video_link">Video Link:</label>
                                            <input type="url"
                                                class="form-control"
                                                id="video_link"
                                                name="video_link"
                                                placeholder="Enter Video URL (e.g. Vimeo or YouTube embed URL)"
                                                value="<?php echo !empty($hero_caption) ? htmlspecialchars($hero_caption['video_link'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Sort Order -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="sort_order">Sort Order:</label>
                                            <input type="number"
                                                class="form-control"
                                                id="sort_order"
                                                name="sort_order"
                                                min="0"
                                                value="<?php echo !empty($hero_caption) ? (int)$hero_caption['sort_order'] : 1; ?>">
                                        </div>
                                    </div>

                                    <!-- Display Status -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Display Status:</label>

                                            <div class="m-checkbox-inline">
                                                <label class="f-w-500 mr-3">
                                                    <input class="radio_animated"
                                                        type="radio"
                                                        name="status"
                                                        value="1"
                                                        <?php echo (!empty($hero_caption))
                                                            ? ($hero_caption['status'] == 1 ? 'checked' : '')
                                                            : 'checked'; ?>>
                                                    Active
                                                </label>

                                                <label class="f-w-500">
                                                    <input class="radio_animated"
                                                        type="radio"
                                                        name="status"
                                                        value="0"
                                                        <?php echo (!empty($hero_caption) && $hero_caption['status'] == 0) ? 'checked' : ''; ?>>
                                                    Inactive
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-md-12">
                                        <button class="btn btn-primary" type="submit">
                                            <?php echo !empty($hero_caption) ? 'Update Hero Caption' : 'Save Hero Caption'; ?>
                                        </button>

                                        <a href="<?php echo base_url('homehero'); ?>"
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
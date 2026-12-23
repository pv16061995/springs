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
                              <h5>Add/Edit Why Invest Pages</h5>
                           </div>
                           <div class="card-body add-post">
                               
                            <form class="row needs-validation"
                                method="post"
                                action="<?php echo base_url('whyinvestpages/save'); ?>"
                                enctype="multipart/form-data">

                                <?php if (!empty($why_invest)): ?>
                                    <input type="hidden" name="why_invest_id"
                                        value="<?php echo (int)$why_invest['id']; ?>">
                                <?php endif; ?>

                                <!-- Page Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Page Name:</label>
                                         <input type="text" class="form-control"
                                            name="page_name"
                                            placeholder="Enter Page Name"
                                            value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['page_name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Tag Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tag Name:</label>
                                        <input type="text" class="form-control"
                                            name="tag_name"
                                            placeholder="Enter Tag Name"
                                            value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['tag_name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Background Class -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Background Class:</label>
                                        <input type="text" class="form-control"
                                            name="background_class"
                                            placeholder="Enter Background Class"
                                            value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['background_class'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>

                                <!-- Background Image -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Background Image:</label>
                                        <input type="file" class="form-control"
                                            name="background_image"
                                            accept=".jpg,.jpeg,.png,.webp">

                                        <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP</small>

                                        <?php if (!empty($why_invest['background_image'])): ?>
                                            <div class="mt-2">
                                                <img src="<?php echo actual_url($why_invest['background_image']); ?>"
                                                    alt="Background Image"
                                                    width="150"
                                                    height="90"
                                                    style="object-fit:cover;">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Hero Heading -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Hero Heading:</label>
                                        <input type="text" class="form-control"
                                            name="hero_heading"
                                            placeholder="Enter Hero Heading"
                                            value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['hero_heading'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Hero Highlight -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Hero Highlight:</label>
                                        <input type="text" class="form-control"
                                            name="hero_highlight"
                                            placeholder="Enter Hero Highlight"
                                            value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['hero_highlight'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Hero Description -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Hero Description:</label>
                                        <textarea class="form-control ckEditor"
                                                name="hero_description"
                                                rows="4"
                                                placeholder="Enter Hero Description"
                                                required><?php echo !empty($why_invest) ? htmlspecialchars($why_invest['hero_description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>

                                <!-- About Tag -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>About Tag:</label>
                                        <input type="text" class="form-control"
                                            name="about_tag"
                                            placeholder="Enter About Tag"
                                            value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['about_tag'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>

                                <!-- About Heading -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>About Heading:</label>
                                        <input type="text" class="form-control"
                                            name="about_heading"
                                            placeholder="Enter About Heading"
                                            value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['about_heading'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>

                                <!-- Highlights Heading -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Highlights Heading:</label>
                                        <input type="text" class="form-control"
                                            name="highlights_heading"
                                            placeholder="Enter Highlights Heading"
                                            value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['highlights_heading'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>

                                <!-- Closing Statement -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Closing Statement:</label>
                                        <textarea class="form-control ckEditor"
                                                name="closing_statement"
                                                rows="4"
                                                placeholder="Enter Closing Statement"><?php echo !empty($why_invest) ? htmlspecialchars($why_invest['closing_statement'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Display Status:</label>

                                        <div class="m-checkbox-inline">
                                            <label class="f-w-500 mr-3">
                                                <input class="radio_animated"
                                                    type="radio"
                                                    name="status"
                                                    value="1"
                                                    <?php echo (!empty($why_invest))
                                                        ? ($why_invest['status'] == 1 ? 'checked' : '')
                                                        : 'checked'; ?>>
                                                Active
                                            </label>

                                            <label class="f-w-500">
                                                <input class="radio_animated"
                                                    type="radio"
                                                    name="status"
                                                    value="0"
                                                    <?php echo (!empty($why_invest) && $why_invest['status'] == 0) ? 'checked' : ''; ?>>
                                                Inactive
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sort Order -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Sort Order:</label>
                                        <input type="number"
                                            class="form-control"
                                            name="sort_order"
                                            min="0"
                                            value="<?php echo !empty($why_invest) ? (int)$why_invest['sort_order'] : 0; ?>">
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-12">
                                    <button class="btn btn-primary" type="submit">
                                        <?php echo !empty($why_invest) ? 'Update Page' : 'Save Page'; ?>
                                    </button>

                                    <a href="<?php echo base_url('whyinvestpages'); ?>"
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
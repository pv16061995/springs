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
                              <h5>Add/Edit Why Invest</h5>
                           </div>
                           <div class="card-body add-post">
                                <form class="row needs-validation"
                                    method="post"
                                    action="<?php echo base_url('whyinvest/save'); ?>"
                                    enctype="multipart/form-data">

                                    <?php if (!empty($why_invest)): ?>
                                        <input type="hidden" name="why_invest_id"
                                            value="<?php echo (int)$why_invest['id']; ?>">
                                    <?php endif; ?>

                                    <!-- Title -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="title">Title:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="title"
                                                name="title"
                                                placeholder="Enter Title"
                                                value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['title'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Subtitle -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="subtitle">Subtitle:</label>
                                            <textarea class="form-control ckEditor"
                                                id="subtitle"
                                                name="subtitle"
                                                rows="3"
                                                placeholder="Enter Subtitle"
                                                required><?php echo !empty($why_invest) ? htmlspecialchars($why_invest['subtitle'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description">Description:</label>
                                            <textarea class="form-control ckEditor"
                                                id="description"
                                                name="description"
                                                rows="5"
                                                placeholder="Enter Description"
                                                required><?php echo !empty($why_invest) ? htmlspecialchars($why_invest['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Button Title -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="button_title">Button Title:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="button_title"
                                                name="button_title"
                                                placeholder="Enter Button Title"
                                                value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['button_title'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Link -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="link">Button Link:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="link"
                                                name="link"
                                                placeholder="Enter Link (e.g. why_bhiwadi)"
                                                value="<?php echo !empty($why_invest) ? htmlspecialchars($why_invest['link'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Image 1 -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="image_1">Image 1 (2560 × 1440):</label>
                                            <input type="file"
                                                class="form-control"
                                                id="image_1"
                                                name="image_1"
                                                accept=".jpg,.jpeg,.png,.webp"
                                                <?php echo empty($why_invest['image_1']) ? 'required' : ''; ?>>

                                            <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP</small>

                                            <?php if (!empty($why_invest['image_1'])): ?>
                                                <div class="mt-2">
                                                    <img src="<?php echo actual_url($why_invest['image_1']); ?>"
                                                        alt="Image 1"
                                                        width="120"
                                                        height="80"
                                                        style="object-fit:cover;">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Image 2 -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="image_2">Image 2 (2560 × 1440):</label>
                                            <input type="file"
                                                class="form-control"
                                                id="image_2"
                                                name="image_2"
                                                accept=".jpg,.jpeg,.png,.webp"
                                                <?php echo empty($why_invest['image_2']) ? 'required' : ''; ?>>

                                            <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP</small>

                                            <?php if (!empty($why_invest['image_2'])): ?>
                                                <div class="mt-2">
                                                    <img src="<?php echo actual_url($why_invest['image_2']); ?>"
                                                        alt="Image 2"
                                                        width="120"
                                                        height="80"
                                                        style="object-fit:cover;">
                                                </div>
                                            <?php endif; ?>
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
                                            <label for="sort_order">Sort Order:</label>
                                            <input type="number"
                                                class="form-control"
                                                id="sort_order"
                                                name="sort_order"
                                                min="0"
                                                value="<?php echo !empty($why_invest) ? (int)$why_invest['sort_order'] : 0; ?>">
                                        </div>
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-md-12">
                                        <button class="btn btn-primary" type="submit">
                                            <?php echo !empty($why_invest) ? 'Update Why Invest' : 'Save Why Invest'; ?>
                                        </button>

                                        <a href="<?php echo base_url('whyinvest'); ?>"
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
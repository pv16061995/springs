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
                              <h5>Add/Edit Menu</h5>
                           </div>
                           <div class="card-body add-post">
                            <form class="row needs-validation"
                                method="post"
                                action="<?php echo base_url('websitemenu/save'); ?>"
                                enctype="multipart/form-data">

                                <?php if (!empty($website_menu)): ?>
                                    <input type="hidden" name="website_menu_id"
                                        value="<?php echo $website_menu['id']; ?>">
                                <?php endif; ?>

                                <!-- Menu Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Menu Name:</label>
                                        <input type="text"
                                            class="form-control"
                                            id="name"
                                            name="name"
                                            placeholder="Enter Menu Name"
                                            value="<?php echo !empty($website_menu) ? htmlspecialchars($website_menu['name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Menu Link -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="link">Menu Link:</label>
                                        <input type="text"
                                            class="form-control"
                                            id="link"
                                            name="link"
                                            placeholder="Enter Menu Link"
                                            value="<?php echo !empty($website_menu) ? htmlspecialchars($website_menu['link'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Image XXXL -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image_xxxl">Image XXXL (1282 × 1602):</label>
                                        <input type="file"
                                            class="form-control"
                                            id="image_xxxl"
                                            name="image_xxxl"
                                            accept=".jpg,.jpeg,.png,.webp">
                                        <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP</small>

                                        <?php if (!empty($website_menu['image_xxxl'])): ?>
                                            <div class="mt-2">
                                                <img src="<?php echo actual_url($website_menu['image_xxxl']); ?>"
                                                    alt="Image XXXL" width="120" height="80"
                                                    style="object-fit:cover;">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Image XXL -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image_xxl">Image XXL (1008 × 1260):</label>
                                        <input type="file"
                                            class="form-control"
                                            id="image_xxl"
                                            name="image_xxl"
                                            accept=".jpg,.jpeg,.png,.webp">

                                        <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP</small>

                                        <?php if (!empty($website_menu['image_xxl'])): ?>
                                            <div class="mt-2">
                                                <img src="<?php echo actual_url($website_menu['image_xxl']); ?>"
                                                    alt="Image XXL" width="120" height="80"
                                                    style="object-fit:cover;">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Image MD -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image_md">Image MD (720 × 900):</label>
                                        <input type="file"
                                            class="form-control"
                                            id="image_md"
                                            name="image_md"
                                            accept=".jpg,.jpeg,.png,.webp">

                                        <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP</small>

                                        <?php if (!empty($website_menu['image_md'])): ?>
                                            <div class="mt-2">
                                                <img src="<?php echo actual_url($website_menu['image_md']); ?>"
                                                    alt="Image MD" width="120" height="80"
                                                    style="object-fit:cover;">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Image XS -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image_xs">Image XS (720 × 900):</label>
                                        <input type="file"
                                            class="form-control"
                                            id="image_xs"
                                            name="image_xs"
                                            accept=".jpg,.jpeg,.png,.webp">

                                        <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP</small>

                                        <?php if (!empty($website_menu['image_xs'])): ?>
                                            <div class="mt-2">
                                                <img src="<?php echo actual_url($website_menu['image_xs']); ?>"
                                                    alt="Image XS" width="120" height="80"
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
                                                    <?php echo (!empty($website_menu))
                                                        ? ($website_menu['status'] == 1 ? 'checked' : '')
                                                        : 'checked'; ?>>
                                                Active
                                            </label>

                                            <label class="f-w-500">
                                                <input class="radio_animated"
                                                    type="radio"
                                                    name="status"
                                                    value="0"
                                                    <?php echo (!empty($website_menu) && $website_menu['status'] == 0) ? 'checked' : ''; ?>>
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
                                            value="<?php echo !empty($website_menu) ? (int)$website_menu['sort_order'] : 0; ?>">
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-12">
                                    <button class="btn btn-primary" type="submit">
                                        <?php echo !empty($website_menu) ? 'Update Menu' : 'Save Menu'; ?>
                                    </button>

                                    <a href="<?php echo base_url('websitemenu'); ?>"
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
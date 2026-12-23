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
                              <h5>Edit Chairman Message</h5>
                           </div>
                           <div class="card-body add-post">
                            <form class="row needs-validation" method="post" action="<?php echo base_url('chairmanmsg/update'); ?>" enctype="multipart/form-data">
                                <?php if (!empty($chairmanmsg)) : ?>
                                    <input type="hidden" name="id"
                                        value="<?php echo $chairmanmsg['id']; ?>">
                                <?php endif; ?>
                                <!-- Heading -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="heading">Heading:</label>
                                        <input type="text"
                                            class="form-control"
                                            id="heading"
                                            name="heading"
                                            value="<?php echo !empty($chairmanmsg) ? htmlspecialchars($chairmanmsg['heading'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>
                                <!-- Description -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description">Description:</label>
                                        <textarea class="form-control ckEditor"
                                                id="description"
                                                name="description"
                                                rows="6"
                                                placeholder="Enter Description"
                                                required><?php echo !empty($chairmanmsg) ? htmlspecialchars($chairmanmsg['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                </div>
                                <!-- Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Name:</label>
                                        <input type="text"
                                            class="form-control"
                                            id="name"
                                            name="name"
                                            value="<?php echo !empty($chairmanmsg) ? htmlspecialchars($chairmanmsg['name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>
                                <!-- Position -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="position">Position:</label>
                                        <input type="text"
                                            class="form-control"
                                            id="position"
                                            name="position"
                                            value="<?php echo !empty($chairmanmsg) ? htmlspecialchars($chairmanmsg['position'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Image Upload Fields -->
                                <?php
                                $image_fields = [
                                    'image_xxxl' => 'Image XXXL (2563 × 1601)',
                                    'image_xxl'  => 'Image XXL (2016 × 1260)',
                                    'image_md'   => 'Image MD (1440 × 900)',
                                    'image_xs'   => 'Image XS (720 × 1280)'
                                ];
                                ?>

                                <?php foreach ($image_fields as $field => $label) : ?>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="<?php echo $field; ?>">
                                                <?php echo $label; ?>:
                                            </label>

                                            <input type="file"
                                                class="form-control"
                                                id="<?php echo $field; ?>"
                                                name="<?php echo $field; ?>"
                                                accept="image/*">

                                            <?php if (!empty($chairmanmsg[$field])) : ?>
                                                <div class="mt-2">
                                                    <img src="<?php echo actual_url($chairmanmsg[$field]); ?>"
                                                        alt="<?php echo $label; ?>"
                                                        style="max-width: 180px; max-height: 120px; object-fit: contain;">

                                                    <input type="hidden"
                                                        name="old_<?php echo $field; ?>"
                                                        value="<?php echo htmlspecialchars($chairmanmsg[$field], ENT_QUOTES, 'UTF-8'); ?>">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <!-- Submit -->
                                <div class="col-md-12 mt-3">
                                    <button class="btn btn-primary" type="submit">
                                        <?php echo !empty($chairmanmsg) ? 'Update Message' : 'Save Message'; ?>
                                    </button>

                                    <button class="btn btn-light" type="reset">
                                        Reset
                                    </button>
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
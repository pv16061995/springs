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
                              <h5>Edit Home About</h5>
                           </div>
                           <div class="card-body add-post">
                                <form class="row needs-validation"
                                    method="post"
                                    action="<?php echo base_url('homeabout/save'); ?>"
                                    enctype="multipart/form-data">

                                    <?php if (!empty($home_about)): ?>
                                        <input type="hidden" name="id"
                                            value="<?php echo (int)$home_about['id']; ?>">
                                    <?php endif; ?>

                                    <!-- Main Heading -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="main_heading">Main Heading:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="main_heading"
                                                name="main_heading"
                                                placeholder="Enter Main Heading"
                                                value="<?php echo !empty($home_about) ? htmlspecialchars($home_about['main_heading'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                required>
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
                                                    placeholder="Enter Sub Heading"
                                                    required><?php echo !empty($home_about) ? htmlspecialchars($home_about['sub_heading'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Button Text -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="button_text">Button Text:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="button_text"
                                                name="button_text"
                                                placeholder="Enter Button Text"
                                                value="<?php echo !empty($home_about) ? htmlspecialchars($home_about['button_text'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Button Link -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="button_link">Button Link:</label>
                                            <input type="text"
                                                class="form-control"
                                                id="button_link"
                                                name="button_link"
                                                placeholder="Enter Button Link"
                                                value="<?php echo !empty($home_about) ? htmlspecialchars($home_about['button_link'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>"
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
                                                    rows="4"
                                                    placeholder="Enter Description"
                                                    required><?php echo !empty($home_about) ? htmlspecialchars($home_about['description'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Main Image -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="image">Main Image:</label>
                                            <input type="file"
                                                class="form-control"
                                                id="image"
                                                name="image"
                                                accept="image/*">

                                            <?php if (!empty($home_about['image'])): ?>
                                                <div class="mt-2">
                                                    <img src="<?php echo actual_url($home_about['image']); ?>"
                                                        width="120"
                                                        alt="Main Image">
                                                    <input type="hidden" name="old_image"
                                                        value="<?php echo htmlspecialchars($home_about['image'], ENT_QUOTES, 'UTF-8'); ?>">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="col-md-6"></div>

                                    <!-- Slider Images -->
                                    <?php
                                    $slider_fields = [
                                        'slider_1_xxxl' => 'Slider 1 XXXL (1283 × 1602)',
                                        'slider_1_xxl'  => 'Slider 1 XXL (1008 × 1259)',
                                        'slider_1_md'   => 'Slider 1 MD (720 × 899)',
                                        'slider_1_xs'   => 'Slider 1 XS (720 × 899)',
                                        'slider_2_xxxl' => 'Slider 2 XXXL (1283 × 1602)',
                                        'slider_2_xxl'  => 'Slider 2 XXL (1008 × 1259)',
                                        'slider_2_md'   => 'Slider 2 MD (720 × 899)',
                                        'slider_2_xs'   => 'Slider 2 XS (720 × 899)'
                                    ];

                                    foreach ($slider_fields as $field => $label):
                                    ?>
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

                                                <?php if (!empty($home_about[$field])): ?>
                                                    <div class="mt-2">
                                                        <img src="<?php echo actual_url($home_about[$field]); ?>"
                                                            width="120"
                                                            alt="<?php echo $label; ?>">

                                                        <input type="hidden"
                                                            name="old_<?php echo $field; ?>"
                                                            value="<?php echo htmlspecialchars($home_about[$field], ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <!-- Sort Order -->
                                    <div class="col-md-6" style="display:none;">
                                        <div class="form-group">
                                            <label for="sort_order">Sort Order:</label>
                                            <input type="number"
                                                class="form-control"
                                                id="sort_order"
                                                name="sort_order"
                                                min="1"
                                                value="<?php echo !empty($home_about) ? (int)$home_about['sort_order'] : 1; ?>">
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6" style="display:none;">
                                        <div class="form-group">
                                            <label>Display Status:</label>

                                            <div class="m-checkbox-inline">
                                                <label class="f-w-500 mr-3">
                                                    <input class="radio_animated"
                                                        type="radio"
                                                        name="status"
                                                        value="1"
                                                        <?php echo (!empty($home_about) && $home_about['status'] == 0) ? '' : 'checked'; ?>>
                                                    Active
                                                </label>

                                                <label class="f-w-500">
                                                    <input class="radio_animated"
                                                        type="radio"
                                                        name="status"
                                                        value="0"
                                                        <?php echo (!empty($home_about) && $home_about['status'] == 0) ? 'checked' : ''; ?>>
                                                    Inactive
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-md-12">
                                        <button class="btn btn-primary" type="submit">
                                            <?php echo !empty($home_about) ? 'Update Home About' : 'Save Home About'; ?>
                                        </button>

                                        <a href="<?php echo base_url('homeabout'); ?>" class="btn btn-light"> Cancel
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
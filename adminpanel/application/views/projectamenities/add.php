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
                              <h5>Add/Edit Project Amenities</h5>
                           </div>
                           <div class="card-body add-post">
                            <form class="row needs-validation" method="post" action="<?php echo base_url(); ?>projectamenities/save" enctype="multipart/form-data">

                                <?php if (!empty($amenity)): ?>
                                    <input type="hidden" name="amenity_id"
                                        value="<?php echo $amenity['id']; ?>">
                                <?php endif; ?>

                                <!-- Project -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="project_id">Project:</label>
                                        <select class="form-control" id="project_id" name="project_id" required>
                                            <option value="">Select Project</option>
                                            <?php foreach ($projects as $project): ?>
                                                <option value="<?php echo $project['id']; ?>"
                                                    <?php echo (!empty($amenity) && $amenity['project_id'] == $project['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($project['project_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Amenity Title -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title">Amenity Title:</label>
                                        <input type="text" class="form-control"
                                            id="title" name="title"
                                            placeholder="Enter Amenity Title"
                                            value="<?php echo !empty($amenity) ? htmlspecialchars($amenity['title'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Image XS -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image_xs">Extra Small Image:</label>
                                        <input type="file" class="form-control"
                                            id="image_xs" name="image_xs"
                                            accept="image/jpeg,image/png,image/webp">

                                        <?php if (!empty($amenity['image_xs'])): ?>
                                            <div class="mt-2">
                                                <img src="<?php echo actual_url($amenity['image_xs']); ?>"
                                                    alt="Amenity Image XS" width="120">

                                                <input type="hidden" name="old_image_xs"
                                                    value="<?php echo htmlspecialchars($amenity['image_xs'], ENT_QUOTES, 'UTF-8'); ?>">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Image MD -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image_md">Medium Image:</label>
                                        <input type="file" class="form-control"
                                            id="image_md" name="image_md"
                                            accept="image/jpeg,image/png,image/webp">

                                        <?php if (!empty($amenity['image_md'])): ?>
                                            <div class="mt-2">
                                                <img src="<?php echo actual_url($amenity['image_md']); ?>"
                                                    alt="Amenity Image MD" width="120">

                                                <input type="hidden" name="old_image_md"
                                                    value="<?php echo htmlspecialchars($amenity['image_md'], ENT_QUOTES, 'UTF-8'); ?>">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Image XXL -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image_xxl">XXL Image:</label>
                                        <input type="file" class="form-control"
                                            id="image_xxl" name="image_xxl"
                                            accept="image/jpeg,image/png,image/webp">

                                        <?php if (!empty($amenity['image_xxl'])): ?>
                                            <div class="mt-2">
                                                <img src="<?php echo actual_url($amenity['image_xxl']); ?>"
                                                    alt="Amenity Image XXL" width="120">

                                                <input type="hidden" name="old_image_xxl"
                                                    value="<?php echo htmlspecialchars($amenity['image_xxl'], ENT_QUOTES, 'UTF-8'); ?>">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Image XXXL -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image_xxxl">XXXL Image:</label>
                                        <input type="file" class="form-control"
                                            id="image_xxxl" name="image_xxxl"
                                            accept="image/jpeg,image/png,image/webp">

                                        <?php if (!empty($amenity['image_xxxl'])): ?>
                                            <div class="mt-2">
                                                <img src="<?php echo actual_url($amenity['image_xxxl']); ?>"
                                                    alt="Amenity Image XXXL" width="120">

                                                <input type="hidden" name="old_image_xxxl"
                                                    value="<?php echo htmlspecialchars($amenity['image_xxxl'], ENT_QUOTES, 'UTF-8'); ?>">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status:</label>

                                        <div class="m-checkbox-inline">

                                            <label class="f-w-500 mr-3">
                                                <input class="radio_animated"
                                                    type="radio" name="status"
                                                    value="1"
                                                    <?php echo (!empty($amenity))
                                                        ? ($amenity['status'] == 1 ? 'checked' : '')
                                                        : 'checked'; ?>>
                                                Active
                                            </label>

                                            <label class="f-w-500">
                                                <input class="radio_animated"
                                                    type="radio" name="status"
                                                    value="0"
                                                    <?php echo (!empty($amenity) && $amenity['status'] == 0) ? 'checked' : ''; ?>>
                                                Inactive
                                            </label>

                                        </div>
                                    </div>
                                </div>

                                <!-- Sort Order -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sort_order">Display Order:</label>
                                        <input type="number" class="form-control"
                                            id="sort_order" name="sort_order"
                                            min="0"
                                            value="<?php echo !empty($amenity) ? $amenity['sort_order'] : 0; ?>">
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-12">

                                    <button class="btn btn-primary" type="submit">
                                        <?php echo !empty($amenity) ? 'Update Amenity' : 'Save Amenity'; ?>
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
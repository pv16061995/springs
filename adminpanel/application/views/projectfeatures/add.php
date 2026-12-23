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
                              <h5>Add/Edit Project Feature</h5>
                           </div>
                           <div class="card-body add-post">
                            <form class="row needs-validation" method="post"
                                action="<?php echo base_url(); ?>projectfeatures/save">

                                <?php if (!empty($feature)): ?>
                                    <input type="hidden" name="feature_id"
                                        value="<?php echo $feature['id']; ?>">
                                <?php endif; ?>

                                <!-- Project -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="project_id">Project:</label>

                                        <select class="form-control" id="project_id"
                                            name="project_id" required>

                                            <option value="">Select Project</option>

                                            <?php foreach ($projects as $project): ?>
                                                <option value="<?php echo $project['id']; ?>"
                                                    <?php echo (!empty($feature) && $feature['project_id'] == $project['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($project['project_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                </option>
                                            <?php endforeach; ?>

                                        </select>
                                    </div>
                                </div>

                                <!-- Feature Title -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title">Feature Title:</label>

                                        <input type="text" class="form-control"
                                            id="title" name="title"
                                            placeholder="Enter Feature Title"
                                            value="<?php echo !empty($feature) ? htmlspecialchars($feature['title'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Icon Class -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="icon_class">Icon Class:</label>

                                        <input type="text" class="form-control"
                                            id="icon_class" name="icon_class"
                                            placeholder="Example: fa fa-home"
                                            value="<?php echo !empty($feature) ? htmlspecialchars($feature['icon_class'] ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">

                                        <small class="text-muted">
                                            Enter Font Awesome or theme icon class.
                                        </small>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description">Description:</label>
                                        <textarea class="form-control ckEditor"
                                            id="description" name="description"
                                            rows="5"
                                            placeholder="Enter Feature Description"><?php
                                            echo !empty($feature)
                                                ? htmlspecialchars($feature['description'] ?? '', ENT_QUOTES, 'UTF-8')
                                                : '';
                                        ?></textarea>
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
                                                    <?php echo (!empty($feature))
                                                        ? ($feature['status'] == 1 ? 'checked' : '')
                                                        : 'checked'; ?>>
                                                Active
                                            </label>

                                            <label class="f-w-500">
                                                <input class="radio_animated"
                                                    type="radio"
                                                    name="status"
                                                    value="0"
                                                    <?php echo (!empty($feature) && $feature['status'] == 0) ? 'checked' : ''; ?>>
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
                                            value="<?php echo !empty($feature) ? $feature['sort_order'] : 0; ?>">
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-12">

                                    <button class="btn btn-primary" type="submit">
                                        <?php echo !empty($feature) ? 'Update Feature' : 'Save Feature'; ?>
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
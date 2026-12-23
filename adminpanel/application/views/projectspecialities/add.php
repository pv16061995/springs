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
                              <h5>Add/Edit Project Specialities</h5>
                           </div>
                           <div class="card-body add-post">
                                <form action="<?= base_url('projectspecialities/save'); ?>"
                                    method="post"
                                    class="row needs-validation"
                                    novalidate>

                                    <input type="hidden"
                                        name="speciality_id"
                                        value="<?= isset($speciality['id']) ? (int)$speciality['id'] : ''; ?>">

                                    <!-- Project -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Project <span class="text-danger">*</span></label>

                                            <select name="project_id" class="form-control" required>
                                                <option value="">Select Project</option>

                                                <?php if (!empty($projects)) { ?>
                                                    <?php foreach ($projects as $project) { ?>
                                                        <option value="<?= (int)$project['id']; ?>"
                                                            <?= (isset($speciality['project_id']) &&
                                                                $speciality['project_id'] == $project['id'])
                                                                    ? 'selected' : ''; ?>>
                                                            <?= htmlspecialchars($project['project_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                        </option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Icon Class -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Icon Class</label>
                                            <input type="text"
                                                name="icon_class"
                                                class="form-control"
                                                placeholder="Example: fa-solid fa-building"
                                                value="<?= isset($speciality['icon_class'])
                                                    ? htmlspecialchars($speciality['icon_class'], ENT_QUOTES, 'UTF-8')
                                                    : ''; ?>">
                                        </div>
                                    </div>

                                    <!-- Title -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Title <span class="text-danger">*</span></label>

                                            <input type="text"
                                                name="title"
                                                class="form-control"
                                                placeholder="Enter speciality title"
                                                value="<?= isset($speciality['title'])
                                                    ? htmlspecialchars($speciality['title'], ENT_QUOTES, 'UTF-8')
                                                    : ''; ?>"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Description</label>

                                            <textarea name="description"
                                                    class="form-control ckEditor"
                                                    rows="4"
                                                    placeholder="Enter description"><?= isset($speciality['description'])
                                                        ? htmlspecialchars($speciality['description'], ENT_QUOTES, 'UTF-8')
                                                        : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Sort Order -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Sort Order</label>

                                            <input type="number"
                                                name="sort_order"
                                                class="form-control"
                                                placeholder="Enter sort order"
                                                value="<?= isset($speciality['sort_order'])
                                                    ? (int)$speciality['sort_order']
                                                    : '0'; ?>">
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
                                                        <?php echo (!empty($speciality))
                                                            ? ($speciality['status'] == 1 ? 'checked' : '')
                                                            : 'checked'; ?>>
                                                    Active
                                                </label>

                                                <label class="f-w-500">
                                                    <input class="radio_animated" type="radio"
                                                        name="status" value="0"
                                                        <?php echo (!empty($speciality) && $speciality['status'] == 0) ? 'checked' : ''; ?>>
                                                    Inactive
                                                </label>

                                            </div>
                                        </div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary">
                                            <?= isset($speciality['id']) ? 'Update' : 'Submit'; ?>
                                        </button>

                                        <a href="<?= base_url('projectlist/specialities'); ?>"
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
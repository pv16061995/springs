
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
    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/datatables.css">
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.css">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/style.css">
    <link id="color" rel="stylesheet" href="<?php echo base_url();?>assets/css/color-1.css" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/responsive.css">
  </head>
  <body>
    <!-- Loader starts-->
    <?php $this->load->view('layout/preloader'); ?>
    <!-- Loader ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper" id="pageWrapper">
      <!-- Page Header Start-->
      <?php $this->load->view('layout/header'); ?>
      <!-- Page Header Ends -->
      <!-- Page Body Start-->
      <div class="page-body-wrapper horizontal-menu">
        <!-- Page Sidebar Start-->
        <?php $this->load->view('layout/menu'); ?>
        <!-- Page Sidebar Ends-->
        <div class="page-body">
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <!-- Default ordering (sorting) Starts-->
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-header">
                    <h5>Project Page Content List</h5>
                    <a href="<?php echo base_url();?>projectpagecontent/add" class="btn btn-primary float-end">Add Project Page Content</a>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="display dataTable table table-striped table-bordered" id="basic-3">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Project ID</th>
                                <th>Hero Title</th>
                                <th>Hero Subtitle</th>
                                <th>About Title</th>
                                <th>Location Title</th>
                                <th>Plot Title</th>
                                <th>Gallery Title</th>
                                <th>CTA Title</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; ?>
                            <?php foreach ($projects as $content): ?>
                                <?php $i++; ?>
                                <tr>
                                    <td><?php echo $i; ?></td>

                                    <td><?php echo $content['project_id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($content['hero_title'] ?? ''); ?>
                                    </td>

                                    <td title="<?php echo htmlspecialchars($content['hero_subtitle'] ?? ''); ?>">
                                        <?php echo htmlspecialchars(mb_strimwidth($content['hero_subtitle'] ?? '', 0, 40, '...')); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($content['about_title'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($content['location_title'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($content['plot_title'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($content['gallery_title'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($content['cta_title'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo $content['status'] == 1
                                            ? '<span class="badge badge-success">Active</span>'
                                            : '<span class="badge badge-danger">Inactive</span>';
                                        ?>
                                    </td>

                                    <td><?php echo $content['created_at']; ?></td>

                                    <td><?php echo $content['updated_at']; ?></td>

                                    <td>
                                        <a href="<?php echo base_url('projectpagecontent/edit/' . $content['id']); ?>"
                                          class="fa fa-edit"
                                          title="Edit"></a>

                                        <a href="<?php echo base_url('delete_record/project_page_content/' . $content['id']); ?>"
                                          class="fa fa-trash"
                                          title="Delete"
                                          onclick="return confirm('Are you sure you want to delete this project page content?');"></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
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
    <script src="<?php echo base_url();?>assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/datatable/datatables/datatable.custom.js"></script>
    <script src="<?php echo base_url();?>assets/js/tooltip-init.js"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="<?php echo base_url();?>assets/js/script.js"></script>
    <script src="<?php echo base_url();?>assets/js/theme-customizer/customizer.js"></script>
    <!-- login js-->
    <!-- Plugin used-->
  </body>
</html>
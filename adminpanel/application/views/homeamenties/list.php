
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
                    <h5>Home Amenties List</h5>
                    <a href="<?php echo base_url();?>homeamenties/add" class="btn btn-primary float-end">Add Amenties</a>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                        <table class="display dataTable table table-striped table-bordered" id="basic-3">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Sub Title</th>
                                    <th>Description</th>
                                    <th>Image XXXL</th>
                                    <th>Image XXL</th>
                                    <th>Image MD</th>
                                    <th>Image XS</th>
                                    <th>Display Order</th>
                                    <th>Display Status</th>
                                    <th>Created Date</th>
                                    <th>Updated Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $i = 0; ?>

                                <?php if (!empty($amenties_gallery)): ?>
                                    <?php foreach ($amenties_gallery as $amenity): ?>
                                        <?php $i++; ?>

                                        <tr>
                                            <!-- Serial Number -->
                                            <td><?php echo $i; ?></td>

                                            <!-- Title -->
                                            <td>
                                                <?php echo htmlspecialchars($amenity['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <!-- Sub Title -->
                                            <td title="<?php echo htmlspecialchars($amenity['sub_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                <?php
                                                echo htmlspecialchars(
                                                    mb_strimwidth(strip_tags($amenity['sub_title'] ?? ''), 0, 50, '...'),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                );
                                                ?>
                                            </td>

                                            <!-- Description -->
                                            <td title="<?php echo htmlspecialchars(strip_tags($amenity['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                                <?php
                                                echo htmlspecialchars(
                                                    mb_strimwidth(strip_tags($amenity['description'] ?? ''), 0, 60, '...'),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                );
                                                ?>
                                            </td>

                                            <!-- Image XXXL -->
                                            <td>
                                                <?php if (!empty($amenity['image_xxxl'])): ?>
                                                    <img src="<?php echo actual_url($amenity['image_xxxl']); ?>"
                                                        alt="XXXL Image"
                                                        width="60"
                                                        height="40"
                                                        style="object-fit:cover;">
                                                <?php else: ?>
                                                    N/A
                                                <?php endif; ?>
                                            </td>

                                            <!-- Image XXL -->
                                            <td>
                                                <?php if (!empty($amenity['image_xxl'])): ?>
                                                    <img src="<?php echo actual_url($amenity['image_xxl']); ?>"
                                                        alt="XXL Image"
                                                        width="60"
                                                        height="40"
                                                        style="object-fit:cover;">
                                                <?php else: ?>
                                                    N/A
                                                <?php endif; ?>
                                            </td>

                                            <!-- Image MD -->
                                            <td>
                                                <?php if (!empty($amenity['image_md'])): ?>
                                                    <img src="<?php echo actual_url($amenity['image_md']); ?>"
                                                        alt="MD Image"
                                                        width="60"
                                                        height="40"
                                                        style="object-fit:cover;">
                                                <?php else: ?>
                                                    N/A
                                                <?php endif; ?>
                                            </td>

                                            <!-- Image XS -->
                                            <td>
                                                <?php if (!empty($amenity['image_xs'])): ?>
                                                    <img src="<?php echo actual_url($amenity['image_xs']); ?>"
                                                        alt="XS Image"
                                                        width="60"
                                                        height="40"
                                                        style="object-fit:cover;">
                                                <?php else: ?>
                                                    N/A
                                                <?php endif; ?>
                                            </td>

                                            <!-- Display Order -->
                                            <td>
                                                <?php echo (int)($amenity['display_order'] ?? 0); ?>
                                            </td>

                                            <!-- Status -->
                                            <td>
                                                <?php
                                                echo ($amenity['status'] ?? 0) == 1
                                                    ? '<span class="badge badge-success">Active</span>'
                                                    : '<span class="badge badge-danger">Inactive</span>';
                                                ?>
                                            </td>

                                            <!-- Created Date -->
                                            <td>
                                                <?php echo !empty($amenity['created_date'])
                                                    ? date('d-m-Y h:i A', strtotime($amenity['created_date']))
                                                    : 'N/A'; ?>
                                            </td>

                                            <!-- Updated Date -->
                                            <td>
                                                <?php echo !empty($amenity['updated_date'])
                                                    ? date('d-m-Y h:i A', strtotime($amenity['updated_date']))
                                                    : 'N/A'; ?>
                                            </td>

                                            <!-- Actions -->
                                            <td>
                                                <a href="<?php echo base_url('homeamenties/edit/' . $amenity['id']); ?>"
                                                class="fa fa-edit"
                                                title="Edit"></a>

                                                <a href="<?php echo base_url('delete_record/home_amenties_gallery/' . $amenity['id']); ?>"
                                                class="fa fa-trash"
                                                title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this amenity gallery record?');"></a>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>
                                <?php endif; ?>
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
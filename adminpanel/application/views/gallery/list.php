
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
          <!-- <div class="container-fluid">
            <div class="page-header">
              <div class="row">
                <div class="col-sm-6">
                  <h3>Basic DataTables</h3>
                 
                </div>
                <div class="col-sm-6">
                  <div class="bookmark">
                    <ul>
                      <li><a href="javascript:void(0)" data-container="body" data-bs-toggle="popover" data-placement="top" title="" data-original-title="Tables"><i data-feather="inbox"></i></a></li>
                      <li><a href="javascript:void(0)" data-container="body" data-bs-toggle="popover" data-placement="top" title="" data-original-title="Chat"><i data-feather="message-square"></i></a></li>
                      <li><a href="javascript:void(0)" data-container="body" data-bs-toggle="popover" data-placement="top" title="" data-original-title="Icons"><i data-feather="command"></i></a></li>
                      <li><a href="javascript:void(0)" data-container="body" data-bs-toggle="popover" data-placement="top" title="" data-original-title="Learning"><i data-feather="layers"></i></a></li>
                      <li><a href="javascript:void(0)"><i class="bookmark-search" data-feather="star"></i></a>
                        <form class="form-inline search-form">
                          <div class="form-group form-control-search">
                            <input type="text" placeholder="Search..">
                          </div>
                        </form>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div> -->
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <!-- Default ordering (sorting) Starts-->
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-header">
                    <h5>Gallery Images List</h5>
                    <a href="<?php echo base_url();?>galleryimages/add" class="btn btn-primary float-end">Add Gallery Images</a>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                        <table class="display dataTable table table-striped table-bordered" id="basic-3">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Display Order</th>
                                    <th>Display Status</th>
                                    <th>Created At</th>
                                    <th>Updated At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $i = 0; ?>

                                <?php if (!empty($gallery_images)): ?>
                                    <?php foreach ($gallery_images as $gallery): ?>
                                        <?php $i++; ?>

                                        <tr>
                                            <td><?php echo $i; ?></td>

                                            <!-- Title -->
                                            <td title="<?php echo htmlspecialchars($gallery['title'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <?php echo htmlspecialchars(mb_strimwidth($gallery['title'], 0, 35, '...'), ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <!-- Category -->
                                            <td>
                                                <?php echo htmlspecialchars(ucfirst($gallery['category']), ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <!-- Description -->
                                            <td title="<?php echo htmlspecialchars($gallery['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                <?php echo htmlspecialchars(mb_strimwidth($gallery['description'] ?? '', 0, 50, '...'), ENT_QUOTES, 'UTF-8'); ?>
                                            </td>

                                            <!-- Image -->
                                            <td>
                                                <?php if (!empty($gallery['image'])): ?>
                                                    <img src="<?php echo actual_url($gallery['image']); ?>"
                                                        alt="<?php echo htmlspecialchars($gallery['alt_text'] ?? $gallery['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                                        width="70"
                                                        height="50"
                                                        style="object-fit: cover; border-radius: 4px;">
                                                <?php else: ?>
                                                    N/A
                                                <?php endif; ?>
                                            </td>

                                            <!-- Display Order -->
                                            <td><?php echo (int) $gallery['sort_order']; ?></td>

                                            <!-- Display Status -->
                                            <td>
                                                <?php
                                                echo $gallery['status'] == 1
                                                    ? '<span class="badge badge-success">Active</span>'
                                                    : '<span class="badge badge-danger">Inactive</span>';
                                                ?>
                                            </td>

                                            <!-- Created At -->
                                            <td><?php echo !empty($gallery['created_at']) ? date('d-m-Y H:i', strtotime($gallery['created_at'])) : 'N/A'; ?></td>

                                            <!-- Updated At -->
                                            <td><?php echo !empty($gallery['updated_at']) ? date('d-m-Y H:i', strtotime($gallery['updated_at'])) : 'N/A'; ?></td>

                                            <!-- Actions -->
                                            <td>
                                                <a href="<?php echo base_url('gallery/edit/' . $gallery['id']); ?>"
                                                class="fa fa-edit"
                                                title="Edit"></a>

                                                <a href="<?php echo base_url('delete_record/gallery_images/' . $gallery['id']); ?>"
                                                class="fa fa-trash text-danger"
                                                title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this gallery image?');"></a>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="text-center">
                                            No gallery images found.
                                        </td>
                                    </tr>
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
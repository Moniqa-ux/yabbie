<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Reset Password</h4>
                    </div>
                    <div class="col-7 align-self-center">
                        <div class="d-flex align-items-center justify-content-end">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="#">Home</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Reset Password</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <!-- Row -->
                <div class="row">
                    <!-- Column -->
                    
                    <!-- Column -->
                    <!-- Column -->
                    
                    <div class="col-lg-12 col-xlg-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <h4 class="card-title">Reset Password</h4>
                                <hr>
                                
                                <form class="form-horizontal form-material mx-2" method="post" action="<?php echo base_url('reset_password'); ?>">
                                    
                                    <?php if ($this->session->flashdata('error')): ?>
                                    
                                        <div class="col-md-12">
                                            <div class="alert alert-danger alert-dismissible fade show">
                                                <!--<button type="button" class="close" data-dismiss="alert">&times;</button>-->
                                                <strong>Fix Error! </strong><?php echo $this->session->flashdata('error'); ?>
                                            </div>                        
                                        </div>                        
                                    
                                    
                                    <?php endif; ?>
                                    
                                    <?php if($this->session->flashdata('Success')): ?>

                                        <div class="col-md-12">
                                            <div class="alert alert-success alert-dismissible fade show">
                                                <!--<button type="button" class="close" data-dismiss="alert">&times;</button>-->
                                                <strong>Success! </strong><?php echo $this->session->flashdata('Success'); ?>
                                            </div>                        
                                        </div>                        

                                    <?php endif; ?>
                                    
                                    <div class="form-group">
                                        <label class="col-md-12">Password</label>
                                        <div class="col-md-12">
                                            <input type="password" placeholder="Password" value="<?php echo set_value('password'); ?>" name="password" class="form-control form-control-line">
                                            <?php echo (form_error('password')) ? form_error('password', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-md-12">Confirm Password</label>
                                        <div class="col-md-12">
                                            <input type="password" placeholder="Confirm Password" value="<?php echo set_value('confirm_password'); ?>" name="confirm_password" class="form-control form-control-line">
                                            <?php echo (form_error('confirm_password')) ? form_error('confirm_password', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <button class="btn btn-success text-white" style="background-color: #233242; border-color: #233242;">Reset Password</button>
                                        </div>
                                    </div>
                                    
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                </div>
                <!-- Row -->
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Right sidebar -->
                <!-- ============================================================== -->
                <!-- .right-sidebar -->
                <!-- ============================================================== -->
                <!-- End Right sidebar -->
                <!-- ============================================================== -->
            </div>
           
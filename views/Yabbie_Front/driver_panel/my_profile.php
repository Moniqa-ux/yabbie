<?php $CI = & get_instance(); ?>

<div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Profile</h4>
                    </div>
                    <div class="col-7 align-self-center">
                        <div class="d-flex align-items-center justify-content-end">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="#">Home</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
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
                                
                                <h4 class="card-title">My Profile</h4>
                                <hr>
                                
                                <form class="form-horizontal form-material mx-2" method="post" action="<?php echo base_url('my_profile'); ?>">
                                    
                                    <?php if($this->session->flashdata('Success')): ?>

                                        <div class="col-md-12">
                                            <div class="alert alert-success alert-dismissible fade show">
                                                <!--<button type="button" class="close" data-dismiss="alert">&times;</button>-->
                                                <strong>Success! </strong><?php echo $this->session->flashdata('Success'); ?>
                                            </div>                        
                                        </div>                        

                                    <?php endif; ?>
                                    
                                    <div class="form-group">
                                        <label class="col-md-12">First Name</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="First Name" name="first_name" class="form-control form-control-line" value="<?php echo (set_value('first_name') || $CI->CheckEmpty('first_name')) ? (set_value('first_name')) : @$driver_data->first_name; ?>">
                                            <?php echo (form_error('first_name')) ? form_error('first_name', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-md-12">Last Name</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="Last Name" name="last_name" class="form-control form-control-line" value="<?php echo (set_value('last_name') || $CI->CheckEmpty('last_name')) ? (set_value('last_name')) : @$driver_data->last_name; ?>">
                                            <?php echo (form_error('last_name')) ? form_error('last_name', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-12">Contact Number</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="07XXXXXXXXX" name="contact_number" class="form-control form-control-line" value="<?php echo (set_value('contact_number') || $CI->CheckEmpty('contact_number')) ? (set_value('contact_number')) : @$driver_data->contact_number; ?>">
                                            <?php echo (form_error('contact_number')) ? form_error('contact_number', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="example-email" class="col-md-12">Email</label>
                                        <div class="col-md-12">
                                            <input type="email" placeholder="Email" class="form-control form-control-line" name="email" id="example-email" value="<?php echo (set_value('email') || $CI->CheckEmpty('email')) ? (set_value('email')) : @$driver_data->email; ?>">
                                            <?php echo (form_error('email')) ? form_error('email', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="example-email" class="col-md-12">Address</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="Address" class="form-control form-control-line" name="address" value="<?php echo (set_value('address') || $CI->CheckEmpty('address')) ? (set_value('address')) : @$driver_data->address; ?>">
                                            <?php echo (form_error('address')) ? form_error('address', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="example-email" class="col-md-12">City</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="City" class="form-control form-control-line" name="city" value="<?php echo (set_value('city') || $CI->CheckEmpty('city')) ? (set_value('city')) : @$driver_data->city; ?>">
                                            <?php echo (form_error('city')) ? form_error('city', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="example-email" class="col-md-12">Post Code</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="Post Code" class="form-control form-control-line" name="post_code" value="<?php echo (set_value('post_code') || $CI->CheckEmpty('post_code')) ? (set_value('post_code')) : @$driver_data->post_code; ?>">
                                            <?php echo (form_error('post_code')) ? form_error('post_code', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="example-email" class="col-md-12">PCO License Number</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="PCO License Number" class="form-control form-control-line" name="pco_license_number" value="<?php echo (set_value('pco_license_number') || $CI->CheckEmpty('pco_license_number')) ? (set_value('pco_license_number')) : @$driver_data->pco_license_number; ?>">
                                            <?php echo (form_error('pco_license_number')) ? form_error('pco_license_number', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="example-email" class="col-md-12">Availability Schedule</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="Availability Schedule" class="form-control form-control-line" name="availability_schedule" value="<?php echo (set_value('availability_schedule') || $CI->CheckEmpty('availability_schedule')) ? (set_value('availability_schedule')) : @$driver_data->availability_schedule; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-sm-12">Do you have Own/Rent a Vehicle</label>
                                        <div class="col-sm-12">
                                            <select class="form-select shadow-none form-control-line" name="vehicle">
                                                <option value="">Select</option>
                                                <option <?php echo $CI->checkSelected('vehicle', @$driver_data->is_driver_has_vehicle, "Yes"); ?> value="Yes">I Have a Rented/Own Vehicle</option>
                                                <option <?php echo $CI->checkSelected('vehicle', @$driver_data->is_driver_has_vehicle, "No"); ?> value="No">I Don't Have any Vehicle</option>
                                            </select>
                                            <?php echo (form_error('vehicle')) ? form_error('vehicle', "<b class='text-danger' style='font-weight: 500;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="example-email" class="col-md-12">Make</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="Make" class="form-control form-control-line" name="make" value="<?php echo (set_value('make') || $CI->CheckEmpty('make')) ? (set_value('make')) : @$driver_data->make; ?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="example-email" class="col-md-12">Model</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="Model" class="form-control form-control-line" name="model" value="<?php echo (set_value('model') || $CI->CheckEmpty('model')) ? (set_value('model')) : @$driver_data->model; ?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="example-email" class="col-md-12">Colour</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="Colour" class="form-control form-control-line" name="colour" value="<?php echo (set_value('colour') || $CI->CheckEmpty('colour')) ? (set_value('colour')) : @$driver_data->colour; ?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="Registration Year" class="col-md-12">Registration Year</label>
                                        <div class="col-md-12">
                                            <input type="text" placeholder="Registration Year" class="form-control form-control-line" name="registration_year" value="<?php echo (set_value('registration_year') || $CI->CheckEmpty('registration_year')) ? (set_value('registration_year')) : @$driver_data->registration_year; ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <button class="btn btn-success text-white" style="background-color: #233242; border-color: #233242;">Update Profile</button>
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
           
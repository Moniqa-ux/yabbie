        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">Dashboard</h4>
                    </div>
                    <div class="col-7 align-self-center">
                        <div class="d-flex align-items-center justify-content-end">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="#">Home</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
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
                
                <style>

                    #mobile{
                        display: none;
                    }

                    @media screen and (max-width: 600px) {

                        #desktop{
                            display: none;
                        }

                        #mobile{
                            display: inline-block;
                        }

                    }
                    
                </style>                
                
                
                <!-- ============================================================== -->
                <!-- Email campaign chart -->
                <!-- ============================================================== -->
                <div class="row">
                    
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-1">My Application</h5>
                                <h3 class="font-light"><?php echo str_pad($count_of_application, 2, '0', STR_PAD_LEFT); ?></h3>
                                <div class="mt-3 text-center">
                                    <div id="earnings"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-1">Pending Verification Documents</h5>
                                <h3 class="font-light"><?php echo str_pad($count_of_pending_verification, 2, '0', STR_PAD_LEFT); ?></h3>
                                <div class="mt-3 text-center">
                                    <div id="earnings"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-1">Rejected Documents</h5>
                                <h3 class="font-light"><?php echo str_pad($count_of_rejected, 2, '0', STR_PAD_LEFT); ?></h3>
                                <div class="mt-3 text-center">
                                    <div id="earnings"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-1">Verified Documents</h5>
                                <h3 class="font-light"><?php echo str_pad($count_of_verified, 2, '0', STR_PAD_LEFT); ?></h3>
                                <div class="mt-3 text-center">
                                    <div id="earnings"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
                <!-- ============================================================== -->
                <!-- Email campaign chart -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Ravenue - page-view-bounce rate -->
                <!-- ============================================================== -->
                

                <div class="row">
                    <!-- column -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">My Documents</h4>
                            </div>
                            
                            <hr style="margin-top: -10px">
                            
                            <div class="table-responsive">
                                <table class="table table-hover" id="desktop">
                                    <thead>
                                        <tr>
                                            <th>Sr #</th>
                                            <th>Document Name</th>
                                            <th>Document Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>01</td>
                                            <td>Profile Picture</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->profile_picture_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->profile_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->profile_picture_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->profile_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->profile_picture_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->profile_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->profile_picture_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            <td>
                                                
                                                <?php if (!empty($get_driver_personal_documents_record[0]->profile_picture)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/profile_picture/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->profile_picture) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>02</td>
                                            <td>Driving License (Front)</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Rejected") ? '<span class="label label-success label-rounded"> style="background-color: #333">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            <td>
                                                
                                                <?php if (!empty($get_driver_personal_documents_record[0]->driving_license_front)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/driving_license/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->driving_license_front) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>03</td>
                                            <td>Driving License (Back)</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            <td>
                                                
                                                <?php if (!empty($get_driver_personal_documents_record[0]->driving_license_back)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/driving_license/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->driving_license_back) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>04</td>
                                            <td>PCO License (Certificate)</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_license_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->pco_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_license_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->pco_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_license_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->pco_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_license_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            <td>
                                                
                                                <?php if (!empty($get_driver_personal_documents_record[0]->pco_license_certificate)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/pco_license_certificate/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->pco_license_certificate) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>05</td>
                                            <td>PCO Card (Front)</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            <td>
                                                
                                                <?php if (!empty($get_driver_personal_documents_record[0]->pco_card_front)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/pco_card/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->pco_card_front) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>06</td>
                                            <td>PCO Card (Back)</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            <td>
                                                
                                                <?php if (!empty($get_driver_personal_documents_record[0]->pco_card_back)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/pco_card/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->pco_card_back) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>07</td>
                                            <td>NI Number</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->ni_number_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->ni_number_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->ni_number_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->ni_number_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->ni_number_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->ni_number_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->ni_number_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            <td>
                                                
                                                <?php if (!empty($get_driver_personal_documents_record[0]->ni_number)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/ni_number/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->ni_number) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>08</td>
                                            <td>Vehicle Logbook V5 (Page 1)</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            
                                            <td>
                                                
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/vehicle_logbook/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                            
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>09</td>
                                            <td>Vehicle Logbook V5 (Page 2)</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            
                                            <td>
                                                
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/vehicle_logbook/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                            
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>10</td>
                                            <td>Vehicle Logbook V5 (Page 3)</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            
                                            <td>
                                                
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/vehicle_logbook/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                            
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>11</td>
                                            <td>MOT Certificate</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->mot_certificate_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->mot_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->mot_certificate_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->mot_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->mot_certificate_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->mot_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->mot_certificate_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            
                                            <td>
                                                
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->mot_certificate)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/mot_certificate/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->mot_certificate) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                            
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>12</td>
                                            <td>Insurance Certificate</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->insurance_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->insurance_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->insurance_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->insurance_certificate_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            
                                            <td>
                                                
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->insurance_certificate)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/insurance_certificate/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->insurance_certificate) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                            
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>13</td>
                                            <td>PHV Certificate</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->phv_certificate_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->phv_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->phv_certificate_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->phv_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->phv_certificate_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->phv_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->phv_certificate_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            
                                            <td>
                                                
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->phv_certificate)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/phv_certificate/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->phv_certificate) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                            
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>14</td>
                                            <td>Vehicle Picture</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->vehicle_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->vehicle_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->vehicle_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_picture_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            
                                            <td>
                                                
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_picture)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/vehicle_pictures/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_picture) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                            
                                        </tr>

                                        <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Rental/Hire Vehicle"): ?>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>15</td>
                                            <td>Hire Agreement</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->hire_agreement_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->hire_agreement_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->hire_agreement_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->hire_agreement_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->hire_agreement_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->hire_agreement_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->hire_agreement_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            
                                            <td>
                                                
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->hire_agreement)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/hire_agreement/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->hire_agreement) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                            
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>16</td>
                                            <td>Permission Letter</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->permission_letter_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->permission_letter_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->permission_letter_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->permission_letter_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->permission_letter_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->permission_letter_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->permission_letter_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                            
                                            <td>
                                                
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->permission_letter)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/permission_letter/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->permission_letter) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                            
                                        </tr>
                                        
                                        <?php endif; ?>

                                    </tbody>
                                    
                                </table>
                                
                                <table class="table table-hover" id="mobile">
                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>01</td>
                                        </tr>
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>Profile Picture</td>
                                        </tr>
                                        <tr style="font-size: 15px;">
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->profile_picture_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->profile_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->profile_picture_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->profile_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->profile_picture_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->profile_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->profile_picture_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                
                                                <?php if (!empty($get_driver_personal_documents_record[0]->profile_picture)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/profile_picture/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->profile_picture) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>02</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>Driving License (Front)</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Rejected") ? '<span class="label label-success label-rounded"> style="background-color: #333">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                
                                                <?php if (!empty($get_driver_personal_documents_record[0]->driving_license_front)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/driving_license/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->driving_license_front) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>03</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                            
                                            <td>Document Name</td>
                                            <td>Driving License (Back)</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->driving_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->driving_license_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_personal_documents_record[0]->driving_license_back)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/driving_license/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->driving_license_back) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>04</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                            
                                            <td>Document Name</td>
                                            <td>PCO License (Certificate)</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_license_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->pco_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_license_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->pco_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_license_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->pco_license_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_license_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_personal_documents_record[0]->pco_license_certificate)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/pco_license_certificate/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->pco_license_certificate) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>05</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>PCO Card (Front)</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_personal_documents_record[0]->pco_card_front)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/pco_card/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->pco_card_front) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>06</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                            
                                            <td>Document Name</td>
                                            <td>PCO Card (Back)</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                            
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->pco_card_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->pco_card_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                            
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_personal_documents_record[0]->pco_card_back)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/pco_card/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->pco_card_back) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>07</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                            
                                            <td>Document Name</td>
                                            <td>NI Number</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_personal_documents_record[0]->ni_number_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_personal_documents_record[0]->ni_number_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->ni_number_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_personal_documents_record[0]->ni_number_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->ni_number_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_personal_documents_record[0]->ni_number_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_personal_documents_record[0]->ni_number_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_personal_documents_record[0]->ni_number)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_personal_documents/ni_number/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_personal_documents_record[0]->ni_number) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>08</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>Vehicle Logbook V5 (Page 1)</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                            
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/vehicle_logbook/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>09</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>Vehicle Logbook V5 (Page 2)</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                            
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/vehicle_logbook/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>10</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>Vehicle Logbook V5 (Page 3)</td>
                                        </tr>

                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/vehicle_logbook/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>11</td>
                                        </tr>

                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>MOT Certificate</td>
                                        </tr>

                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->mot_certificate_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->mot_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->mot_certificate_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->mot_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->mot_certificate_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->mot_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->mot_certificate_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>                        
                                        
                                        <tr style="font-size: 15px;">                                            
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->mot_certificate)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/mot_certificate/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->mot_certificate) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>12</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>Insurance Certificate</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->insurance_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->insurance_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->insurance_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->insurance_certificate_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->insurance_certificate)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/insurance_certificate/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->insurance_certificate) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>13</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>PHV Certificate</td>
                                        </tr>
                                            
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->phv_certificate_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->phv_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->phv_certificate_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->phv_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->phv_certificate_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->phv_certificate_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->phv_certificate_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                            
                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->phv_certificate)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/phv_certificate/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->phv_certificate) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                                
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>14</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>Document Name</td>
                                            <td>Vehicle Picture</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->vehicle_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->vehicle_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->vehicle_picture_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_picture_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_picture)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/vehicle_pictures/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_picture) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Rental/Hire Vehicle"): ?>
                                        
                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>15</td>
                                        </tr>
                                            
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>Hire Agreement</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->hire_agreement_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->hire_agreement_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->hire_agreement_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->hire_agreement_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->hire_agreement_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->hire_agreement_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->hire_agreement_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->hire_agreement)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/hire_agreement/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->hire_agreement) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <tr style="font-size: 15px;">
                                            <td>Sr #</td>
                                            <td>16</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Name</td>
                                            <td>Permission Letter</td>
                                        </tr>
                                        
                                        <tr style="font-size: 15px;">                                        
                                            <td>Document Status</td>
                                            <td>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->permission_letter_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_driver_vehicle_documents_record[0]->permission_letter_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->permission_letter_status == "Verified") ? '<span class="label label-success label-rounded">' . $get_driver_vehicle_documents_record[0]->permission_letter_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->permission_letter_status == "Rejected") ? '<span class="label label-success label-rounded" style="background-color: #333">' . $get_driver_vehicle_documents_record[0]->permission_letter_status . '</span>' : '' ?>
                                                <?php echo ($get_driver_vehicle_documents_record[0]->permission_letter_status == "") ? '<span class="label label-success label-rounded" style="background-color: #bf1212">' . 'Pending Document' . '</span>' : '' ?>
                                            </td>
                                        </tr>
                                            
                                        <tr style="font-size: 15px;">                                            
                                            <td>Action</td>
                                            <td>
                                                <?php if (!empty($get_driver_vehicle_documents_record[0]->permission_letter)): ?>
                                                    <form action="<?php echo base_url('download_driver_docs') ?>" method="post">
                                                        <input type="hidden" value="<?php echo base64_encode('driver_vehicle_documents/permission_letter/' .  $application_code)?>" name="dir_path">    
                                                        <input type="hidden" value="<?php echo base64_encode($get_driver_vehicle_documents_record[0]->permission_letter) ?>" name="file_name">    
                                                        <button type="submit" class="btn btn-primary" style="background-color: #448f36; border-color: #448f36;" name="download">Download</button>
                                                    </form>
                                                <?php else: ?>
                                                    <button type="submit" class="btn btn-primary" style="background-color: #bf1212" name="download">No File Available For Download</button>                                                
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        
                                        <?php endif; ?>
                                    
                                </table>                                
                                
                            </div>
                        </div>
                    </div>
                </div>                
                
                <!-- ============================================================== -->
                <!-- Ravenue - page-view-bounce rate -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Recent comment and chats -->
                <!-- ============================================================== -->
                
                <!-- ============================================================== -->
                <!-- Recent comment and chats -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            

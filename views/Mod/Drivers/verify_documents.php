<?php $CI = & get_instance(); ?>

<style>

    .cke_contents{
        max-height: 350px;
    }

</style>
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Verify Driver Documents</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">

            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>

            <li>
                <a href="#">Driver Applications</a>
            </li>

            <li class="active">
                <strong>Verify Driver Documents</strong>
            </li>

        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Verify Driver Documents</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/DriverApplications/manage'); ?>" style="" class="btn btn-white btn-single" >Manage Driver Applications</a>                    
                        </div>
                    </div>
                </div>


            </div>

            <!--</div>-->

            <?php if (validation_errors()): ?>

                <div class="alert alert-danger" style="margin-top: 10px; margin-bottom: 0px">
                    <?php
                    echo "<p style='color: white; text-decoration: underline; font-size: 22px;'><strong>Service Errors</strong></p>";
                    echo validation_errors("<p style='color: white'><strong>", "</strong></p>");
                    ?>        
                </div>

            <?php endif; ?>


            <div class="panel-body">

                <span class="help-block" style="font-weight: bolder">Driver Personal Documents</span>                

                <hr>
                    
                <form action="<?php echo base_url('Mod/DriverApplications/verify_documents') ?>" method="post" enctype="multipart/form-data" class="form-horizontal">

                    <input type="hidden" name="driver_application_id" value="<?php echo $application_id ?>">
                    
                    <div class="form-group <?php echo (form_error('profile_picture_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Profile Picture</label>
                        
                        <?php if (!empty($get_driver_personal_documents_record[0]->profile_picture)): ?>
                        
                        <div class="col-sm-9">

                            <select class="form-control" name="profile_picture_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('profile_picture_status', @$get_driver_personal_documents_record[0]->profile_picture_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('profile_picture_status', @$get_driver_personal_documents_record[0]->profile_picture_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('profile_picture_status', @$get_driver_personal_documents_record[0]->profile_picture_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('profile_picture_status')) ? '<br>' . form_error('profile_picture_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>

                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_personal_documents/profile_picture/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_personal_documents_record[0]->profile_picture) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Profile Picture </button>
                        </div>

                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_personal_documents_record[0]->profile_picture_status) ? 'Status: ' . $get_driver_personal_documents_record[0]->profile_picture_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>
                        
                    </div>
                    
                    <hr style="margin-top: -7px; margin-bottom: 21px;">
                    
                    <div class="form-group <?php echo (form_error('driving_license_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Driving License </label>

                        <?php if (!empty($get_driver_personal_documents_record[0]->driving_license_front) || !empty($get_driver_personal_documents_record[0]->driving_license_back)): ?>                        
                        
                        <div class="col-md-9">

                            <select class="form-control" name="driving_license_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('driving_license_status', @$get_driver_personal_documents_record[0]->driving_license_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('driving_license_status', @$get_driver_personal_documents_record[0]->driving_license_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('driving_license_status', @$get_driver_personal_documents_record[0]->driving_license_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('driving_license_status')) ? '<br>' . form_error('driving_license_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_personal_documents/driving_license/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_personal_documents_record[0]->driving_license_front) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Driving License (Front) </button>
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_personal_documents/driving_license/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_personal_documents_record[0]->driving_license_back) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Driving License (Back) </button>
                        </div>
                        
                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_personal_documents_record[0]->driving_license_status) ? 'Status: ' . $get_driver_personal_documents_record[0]->driving_license_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>
                        
                        
                    </div>
                    
                    <hr style="margin-top: -7px; margin-bottom: 21px;">
                    
                    <div class="form-group <?php echo (form_error('pco_license_certificate_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">PCO License (Certificate)</label>

                        <?php if (!empty($get_driver_personal_documents_record[0]->pco_license_certificate)): ?>
                        
                        <div class="col-md-9">

                            <select class="form-control" name="pco_license_certificate_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('pco_license_certificate_status', @$get_driver_personal_documents_record[0]->pco_license_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('pco_license_certificate_status', @$get_driver_personal_documents_record[0]->pco_license_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('pco_license_certificate_status', @$get_driver_personal_documents_record[0]->pco_license_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('pco_license_certificate_status')) ? '<br>' . form_error('pco_license_certificate_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_personal_documents/pco_license_certificate/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_personal_documents_record[0]->pco_license_certificate) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download PCO License Certificate </button>
                        </div>

                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_personal_documents_record[0]->pco_license_status) ? 'Status: ' . $get_driver_personal_documents_record[0]->pco_license_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>
                        
                        
                    </div>
 
                    <hr style="margin-top: -7px; margin-bottom: 21px;">

                    
                    <div class="form-group <?php echo (form_error('pco_card_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">PCO Card</label>
                        
                    <?php if (!empty($get_driver_personal_documents_record[0]->pco_card_front) || !empty($get_driver_personal_documents_record[0]->pco_card_back)): ?>                        

                        <div class="col-md-9">

                            <select class="form-control" name="pco_card_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('pco_card_status', @$get_driver_personal_documents_record[0]->pco_card_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('pco_card_status', @$get_driver_personal_documents_record[0]->pco_card_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('pco_card_status', @$get_driver_personal_documents_record[0]->pco_card_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('pco_card_status')) ? '<br>' . form_error('pco_card_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_personal_documents/pco_card/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_personal_documents_record[0]->pco_card_front) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download PCO Card (Front) </button>
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_personal_documents/pco_card/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_personal_documents_record[0]->pco_card_back) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download PCO Card (Back) </button>
                        </div>
                        
                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_personal_documents_record[0]->pco_card_status) ? 'Status: ' . $get_driver_personal_documents_record[0]->pco_card_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>
                        
                    </div>
                    
                    <hr style="margin-top: -7px; margin-bottom: 21px;">
                    
                    <div class="form-group <?php echo (form_error('ni_number_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">NI Number</label>

                        <?php if (!empty($get_driver_personal_documents_record[0]->ni_number)): ?>                        
                        
                        <div class="col-md-9">

                            <select class="form-control" name="ni_number_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('ni_number_status', @$get_driver_personal_documents_record[0]->ni_number_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('ni_number_status', @$get_driver_personal_documents_record[0]->ni_number_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('ni_number_status', @$get_driver_personal_documents_record[0]->ni_number_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>
                            
                            
                            <?php echo (form_error('ni_number_status')) ? '<br>' . form_error('ni_number_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_personal_documents/ni_number/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_personal_documents_record[0]->ni_number) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;"> Download NI Number </button>
                        </div>
                        
                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_personal_documents_record[0]->ni_number_status) ? 'Status: ' . $get_driver_personal_documents_record[0]->ni_number_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>
                        
                        
                    </div>
                    
                    <hr style="margin-top: -7px; margin-bottom: 21px;">
                    
                    <span class="help-block" style="font-weight: bolder">Driver Vehicle Documents</span>                

                    <hr>
                    
                    <div class="form-group <?php echo (form_error('vehicle_logbook_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Are You the owner of the vehicle?</label>
                        
                        <div class="col-md-9">
                            <?php echo ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle) ? '<label class="control-label" style="text-align: left">' . $get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle . '</label>' : '' ?>
                        </div>
                        
                    </div>                    
                    
                    <hr>
                    
                    <div class="form-group <?php echo (form_error('vehicle_logbook_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Vehicle Logbook V5</label>

                        <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one) || !empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two) || !empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three)): ?>                                                
                        
                        <div class="col-md-9">

                            <select class="form-control" name="vehicle_logbook_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('vehicle_logbook_status', @$get_driver_vehicle_documents_record[0]->vehicle_logbook_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('vehicle_logbook_status', @$get_driver_vehicle_documents_record[0]->vehicle_logbook_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('vehicle_logbook_status', @$get_driver_vehicle_documents_record[0]->vehicle_logbook_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('vehicle_logbook_status')) ? '<br>' . form_error('vehicle_logbook_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_vehicle_documents/vehicle_logbook/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one) ?>')" class="btn btn-primary" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Vehicle Logbook V5 Page 1 </button>
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_vehicle_documents/vehicle_logbook/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two) ?>')" class="btn btn-primary" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Vehicle Logbook V5 Page 2 </button>
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_vehicle_documents/vehicle_logbook/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three) ?>')" class="btn btn-primary" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Vehicle Logbook V5 Page 3 </button>
                        </div>

                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_logbook_status) ? 'Status: ' . $get_driver_vehicle_documents_record[0]->vehicle_logbook_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>
                        
                    </div>
                    
                    <hr style="margin-top: -7px; margin-bottom: 21px;">                    
                    
                    <div class="form-group <?php echo (form_error('mot_certificate_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">MOT Certificate</label>

                        <?php if (!empty($get_driver_vehicle_documents_record[0]->mot_certificate)): ?>                                                                        
                        
                        <div class="col-md-9">

                            <select class="form-control" name="mot_certificate_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('mot_certificate_status', @$get_driver_vehicle_documents_record[0]->mot_certificate_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('mot_certificate_status', @$get_driver_vehicle_documents_record[0]->mot_certificate_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('mot_certificate_status', @$get_driver_vehicle_documents_record[0]->mot_certificate_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('mot_certificate_status')) ? '<br>' . form_error('mot_certificate_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_vehicle_documents/mot_certificate/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_vehicle_documents_record[0]->mot_certificate) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download MOT Certificate</button>
                        </div>

                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_vehicle_documents_record[0]->mot_certificate_status) ? 'Status: ' . $get_driver_vehicle_documents_record[0]->mot_certificate_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>
                        
                    </div>
                    
                    <hr style="margin-top: -7px; margin-bottom: 21px;">                    
                    
                    <div class="form-group <?php echo (form_error('insurance_certificate_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Insurance Certificate</label>

                        <?php if (!empty($get_driver_vehicle_documents_record[0]->insurance_certificate)): ?>                                                                                                
                        
                        <div class="col-md-9">

                            <select class="form-control" name="insurance_certificate_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('insurance_certificate_status', @$get_driver_vehicle_documents_record[0]->insurance_certificate_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('insurance_certificate_status', @$get_driver_vehicle_documents_record[0]->insurance_certificate_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('insurance_certificate_status', @$get_driver_vehicle_documents_record[0]->insurance_certificate_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('insurance_certificate_status')) ? '<br>' . form_error('insurance_certificate_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_vehicle_documents/insurance_certificate/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_vehicle_documents_record[0]->insurance_certificate) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Insurance Certificate </button>
                        </div>
                        
                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_vehicle_documents_record[0]->insurance_certificate_status) ? 'Status: ' . $get_driver_vehicle_documents_record[0]->insurance_certificate_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>                        
                        
                    </div>
                    
                    <hr style="margin-top: -7px; margin-bottom: 21px;">                    
                    
                    <div class="form-group <?php echo (form_error('phv_certificate_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">PHV Certificate</label>

                        <?php if (!empty($get_driver_vehicle_documents_record[0]->phv_certificate)): ?>                        
                        
                        <div class="col-md-9">

                            <select class="form-control" name="phv_certificate_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('phv_certificate_status', @$get_driver_vehicle_documents_record[0]->phv_certificate_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('phv_certificate_status', @$get_driver_vehicle_documents_record[0]->phv_certificate_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('phv_certificate_status', @$get_driver_vehicle_documents_record[0]->phv_certificate_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('phv_certificate_status')) ? '<br>' . form_error('phv_certificate_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_vehicle_documents/phv_certificate/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_vehicle_documents_record[0]->phv_certificate) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download PHV Certificate </button>
                        </div>

                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_vehicle_documents_record[0]->phv_certificate_status) ? 'Status: ' . $get_driver_vehicle_documents_record[0]->phv_certificate_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>                        
                        
                    </div>
                    
                    <hr style="margin-top: -7px; margin-bottom: 21px;">                    
                    
                    <div class="form-group <?php echo (form_error('vehicle_picture_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Vehicle Picture</label>

                        <?php if (!empty($get_driver_vehicle_documents_record[0]->vehicle_picture)): ?>                                                
                        
                        <div class="col-md-9">

                            <select class="form-control" name="vehicle_picture_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('vehicle_picture_status', @$get_driver_vehicle_documents_record[0]->vehicle_picture_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('vehicle_picture_status', @$get_driver_vehicle_documents_record[0]->vehicle_picture_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('vehicle_picture_status', @$get_driver_vehicle_documents_record[0]->vehicle_picture_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('vehicle_picture_status')) ? '<br>' . form_error('vehicle_picture_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_vehicle_documents/vehicle_pictures/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_vehicle_documents_record[0]->vehicle_picture) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Vehicle Picture </button>
                        </div>

                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_vehicle_documents_record[0]->vehicle_picture_status) ? 'Status: ' . $get_driver_vehicle_documents_record[0]->vehicle_picture_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>                        
                        
                    </div>
                    
                    <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Rental/Hire Vehicle"): ?>
                    
                    <hr style="margin-top: -7px; margin-bottom: 21px;">                                        
                    
                    <div class="form-group <?php echo (form_error('hire_agreement_status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Hire Agreement</label>

                        <?php if (!empty($get_driver_vehicle_documents_record[0]->hire_agreement)): ?>                                                                        
                        
                        <div class="col-md-9">

                            <select class="form-control" name="hire_agreement_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('hire_agreement_status', @$get_driver_vehicle_documents_record[0]->hire_agreement_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('hire_agreement_status', @$get_driver_vehicle_documents_record[0]->hire_agreement_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('hire_agreement_status', @$get_driver_vehicle_documents_record[0]->hire_agreement_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('hire_agreement_status')) ? '<br>' . form_error('hire_agreement_status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>
                        
                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_vehicle_documents/hire_agreement/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_vehicle_documents_record[0]->hire_agreement) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Hire Agreement </button>
                        </div>

                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_vehicle_documents_record[0]->hire_agreement_status) ? 'Status: ' . $get_driver_vehicle_documents_record[0]->hire_agreement_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>                        
                        
                    </div>

                    <hr style="margin-top: -7px; margin-bottom: 21px;">                    
                    
                    <div class="form-group <?php echo (form_error('company')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Permission Letter</label>

                        <?php if (!empty($get_driver_vehicle_documents_record[0]->permission_letter)): ?>                                                                        
                        
                        <div class="col-md-9">

                            <select class="form-control" name="permission_letter_status">
                                <option value="">Select Verification Status</option>
                                <option <?php echo $CI->checkSelected('permission_letter_status', @$get_driver_vehicle_documents_record[0]->permission_letter_status, $data = "Pending Verification") ?> value="Pending Verification">Pending Verification</option>
                                <option <?php echo $CI->checkSelected('permission_letter_status', @$get_driver_vehicle_documents_record[0]->permission_letter_status, $data = "Rejected") ?> value="Rejected">Rejected</option>
                                <option <?php echo $CI->checkSelected('permission_letter_status', @$get_driver_vehicle_documents_record[0]->permission_letter_status, $data = "Verified") ?> value="Verified">Verified</option>
                            </select>

                            <?php echo (form_error('company')) ? '<br>' . form_error('company', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                            
                        </div>

                        <div class="col-sm-3"></div>
                        
                        <div class="col-sm-9" style="margin-top: 15px">
                            <button onclick="Download_driver(dir_path = '<?php echo base64_encode('driver_vehicle_documents/permission_letter/' .  $application_code) ?>', file_name = '<?php echo base64_encode($get_driver_vehicle_documents_record[0]->permission_letter) ?>')" class="btn btn-primary col-md-4" type="button" style="background-color: #24a0ed; border-color: #24a0ed;">Download Permission Letter </button>
                        </div>

                        <?php else: ?>
                        
                        <div class="col-sm-9">
                            <p>Document Pending</p>
                            <?php echo ($get_driver_vehicle_documents_record[0]->permission_letter_status) ? 'Status: ' . $get_driver_vehicle_documents_record[0]->permission_letter_status : 'Status: No Status' ?>
                        </div>
                        
                        <?php endif; ?>                        
                        
                    </div>
                    
                    <?php endif; ?> 
                    
                    <div class="form-group-separator"></div>                    

                    <div class="form-group">

                        <div class="col-sm-12" style="text-align: center">
                            <button type="submit" class="btn btn-single btn-blue">Submit Verification</button>
                        </div>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script type="text/javascript">

        function Download_driver(dir_path, file_name) {

            var data_one = dir_path;
            var data_two = file_name;

            jQuery.ajax({

                url: "<?php echo base_url('Mod/DriverApplications/download_driver_docs') ?>",
                type: 'POST',
                data: {dir_path: data_one, file_name: data_two},
                dataType: "json",
                success: function (data){
                    var link = document.createElement("a");
                    link.download = data[1];
                    link.href = data[0];
                    link.click();                
                }
                
            });

        }

</script>
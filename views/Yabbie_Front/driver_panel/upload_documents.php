
<?php $CI = & get_instance(); ?>

<?php 

//    echo "<pre>";
//    print_r($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle);
//    die();
    
?>

<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-5 align-self-center">
                <h4 class="page-title">Driver Documents</h4>
            </div>
            <div class="col-7 align-self-center">
                <div class="d-flex align-items-center justify-content-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="#">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Driver Documents</li>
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
        <div class="row">
            <div class="col-12">
                <div class="card card-body">
                    
                    <?php
                    
                    if (isset($get_driver_personal_documents_record[0])){
                        if (
                                $get_driver_personal_documents_record[0]->profile_picture_status == "Rejected" && 
                                $get_driver_personal_documents_record[0]->driving_license_status == "Rejected" && 
                                $get_driver_personal_documents_record[0]->pco_license_status == "Rejected" && 
                                $get_driver_personal_documents_record[0]->pco_card_status == "Rejected" && 
                                $get_driver_personal_documents_record[0]->ni_number_status == "Rejected"
                        ){
                    ?>
                        <h4 class="card-title">Personal Details:</h4>

                <?php 
                        }
                        if (
                                $get_driver_personal_documents_record[0]->profile_picture_status == "Rejected" || $get_driver_personal_documents_record[0]->profile_picture == ""||
                                $get_driver_personal_documents_record[0]->driving_license_status == "Rejected" || $get_driver_personal_documents_record[0]->driving_license_front == "" ||
                                $get_driver_personal_documents_record[0]->driving_license_status == "Rejected" || $get_driver_personal_documents_record[0]->driving_license_back == "" ||
                                $get_driver_personal_documents_record[0]->pco_license_status == "Rejected" || $get_driver_personal_documents_record[0]->pco_license_certificate == "" ||
                                $get_driver_personal_documents_record[0]->pco_card_status == "Rejected" || $get_driver_personal_documents_record[0]->pco_card_front == "" ||
                                $get_driver_personal_documents_record[0]->pco_card_status == "Rejected" || $get_driver_personal_documents_record[0]->pco_card_back == "" ||
                                $get_driver_personal_documents_record[0]->ni_number_status == "Rejected" || $get_driver_personal_documents_record[0]->ni_number == ""
                        ){ ?>
                            <h4 class="card-title">Personal Details:</h4>                            
                <?php        }
                    }else{ ?>
                        <h4 class="card-title">Personal Details:</h4>
                <?php                        
                    }
                ?>

                        <?php if (isset($get_driver_vehicle_documents_record[0]) && isset($get_driver_personal_documents_record[0])){ ?>                        
                            
                            <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Rental/Hire Vehicle"){ ?>
                                <?php if(
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status != "Rejected" && $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one != "" &&
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status != "Rejected" && $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two != "" &&
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status != "Rejected" && $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three != "" &&
                                        $get_driver_vehicle_documents_record[0]->mot_certificate_status != "Rejected" && $get_driver_vehicle_documents_record[0]->mot_certificate != "" &&
                                        $get_driver_vehicle_documents_record[0]->insurance_certificate_status != "Rejected" && $get_driver_vehicle_documents_record[0]->insurance_certificate != "" &&
                                        $get_driver_vehicle_documents_record[0]->phv_certificate_status != "Rejected" && $get_driver_vehicle_documents_record[0]->phv_certificate != "" &&
                                        $get_driver_vehicle_documents_record[0]->vehicle_picture_status != "Rejected" && $get_driver_vehicle_documents_record[0]->vehicle_picture != "" &&
                                        $get_driver_vehicle_documents_record[0]->hire_agreement_status != "Rejected" && $get_driver_vehicle_documents_record[0]->hire_agreement != "" &&
                                        $get_driver_vehicle_documents_record[0]->permission_letter_status != "Rejected" && $get_driver_vehicle_documents_record[0]->permission_letter != "" &&
                                        $get_driver_personal_documents_record[0]->profile_picture_status != "Rejected" && $get_driver_personal_documents_record[0]->profile_picture != "" &&
                                        $get_driver_personal_documents_record[0]->driving_license_status != "Rejected" && $get_driver_personal_documents_record[0]->driving_license_front != "" &&
                                        $get_driver_personal_documents_record[0]->driving_license_status != "Rejected" && $get_driver_personal_documents_record[0]->driving_license_back != "" &&
                                        $get_driver_personal_documents_record[0]->pco_license_status != "Rejected" && $get_driver_personal_documents_record[0]->pco_license_certificate != "" &&
                                        $get_driver_personal_documents_record[0]->pco_card_status != "Rejected" && $get_driver_personal_documents_record[0]->pco_card_front != "" && 
                                        $get_driver_personal_documents_record[0]->pco_card_status != "Rejected" && $get_driver_personal_documents_record[0]->pco_card_back != "" && 
                                        $get_driver_personal_documents_record[0]->ni_number_status != "Rejected" && $get_driver_personal_documents_record[0]->ni_number != ""
                                    ){ ?>

                                    <div class="col-md-12">
                                        <div class="alert alert-success alert-dismissible fade show">
                                            <!--<button type="button" class="close" data-dismiss="alert">&times;</button>-->
                                            <strong>Success! </strong>Your application has been completed. Our verifications team will assess the submitted documents and we will be in touch once the verification checks have been completed.
                                        </div>                        
                                    </div>                        
                        
                                <?php } ?>
                            <?php } ?>

                            <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Owner of the Vehicle"){ ?>
                        
                                <?php if(
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status != "Rejected" && $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one != "" &&
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status != "Rejected" && $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two != "" &&
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status != "Rejected" && $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three != "" &&
                                        $get_driver_vehicle_documents_record[0]->mot_certificate_status != "Rejected" && $get_driver_vehicle_documents_record[0]->mot_certificate != "" &&
                                        $get_driver_vehicle_documents_record[0]->insurance_certificate_status != "Rejected" && $get_driver_vehicle_documents_record[0]->insurance_certificate != "" &&
                                        $get_driver_vehicle_documents_record[0]->phv_certificate_status != "Rejected" && $get_driver_vehicle_documents_record[0]->phv_certificate != "" &&
                                        $get_driver_vehicle_documents_record[0]->vehicle_picture_status != "Rejected" && $get_driver_vehicle_documents_record[0]->vehicle_picture != "" &&
                                        $get_driver_personal_documents_record[0]->profile_picture_status != "Rejected" && $get_driver_personal_documents_record[0]->profile_picture != "" &&
                                        $get_driver_personal_documents_record[0]->driving_license_status != "Rejected" && $get_driver_personal_documents_record[0]->driving_license_front != "" &&
                                        $get_driver_personal_documents_record[0]->driving_license_status != "Rejected" && $get_driver_personal_documents_record[0]->driving_license_back != "" &&
                                        $get_driver_personal_documents_record[0]->pco_license_status != "Rejected" && $get_driver_personal_documents_record[0]->pco_license_certificate != "" &&
                                        $get_driver_personal_documents_record[0]->pco_card_status != "Rejected" && $get_driver_personal_documents_record[0]->pco_card_front != "" && 
                                        $get_driver_personal_documents_record[0]->pco_card_status != "Rejected" && $get_driver_personal_documents_record[0]->pco_card_back != "" && 
                                        $get_driver_personal_documents_record[0]->ni_number_status != "Rejected" && $get_driver_personal_documents_record[0]->ni_number != ""                                
                                        ){ ?>

                                    <div class="col-md-12">
                                        <div class="alert alert-success alert-dismissible fade show">
                                            <!--<button type="button" class="close" data-dismiss="alert">&times;</button>-->
                                            <strong>Success! </strong>Your application has been completed. Our verifications team will assess the submitted documents and we will be in touch once the verification checks have been completed.
                                        </div>                        
                                    </div>                        
                        
                                <?php } ?>
                            <?php } ?>
                        
                        <?php } ?>
                        
                        
                    
                    <?php if ($this->session->flashdata('Success')): ?>
                    
                        <div class="col-md-12">
                            <div class="alert alert-success alert-dismissible fade show">
                                <!--<button type="button" class="close" data-dismiss="alert">&times;</button>-->
                                <strong>Success! </strong><?php echo $this->session->flashdata('Success'); ?>
                            </div>                        
                        </div>                        

                    <?php endif; ?>
 
                        
                    <form class="form-horizontal mt-4" action="<?php echo base_url('upload_documents'); ?>" enctype="multipart/form-data" method="POST">
                        
                        <hr style="margin-top: -18px">                        
                        
                        <?php if (isset($get_driver_personal_documents_record[0])){ ?>
                        
                        <?php if (empty($get_driver_personal_documents_record[0]->profile_picture) ||  $get_driver_personal_documents_record[0]->profile_picture_status == "Rejected"){ ?>                                    

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Profile Picture</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="profile_picture">
                                        <?php echo (@$form_errors['profile_picture_error']['profile_picture']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . @$form_errors['profile_picture_error']['profile_picture'] . '</p>' : ''; ?>                                                                                  
                                    </div>
                                </div>
                            </div>
                                    
                        <?php } ?>
                        
                        <?php if (empty($get_driver_personal_documents_record[0]->driving_license_front) || $get_driver_personal_documents_record[0]->driving_license_status == "Rejected"){ ?>                                    

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Driving License (Front) </label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="driving_license_front">
                                        <?php echo (@$form_errors['driving_license_front_error']['driving_license_front']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . @$form_errors['driving_license_front_error']['driving_license_front'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>
                        
                        <?php } ?>
                        
                        <?php if (empty($get_driver_personal_documents_record[0]->driving_license_back) ||  $get_driver_personal_documents_record[0]->driving_license_status == "Rejected"){ ?>                                    
                        
                            <div class="form-group">
                                <div class="row">

                                    <div class="col-md-3">
                                        <label>Driving License (Back) </label>
                                    </div>

                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="driving_license_back">
                                        <?php echo (@$form_errors['driving_license_back_error']['driving_license_back']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . @$form_errors['driving_license_back_error']['driving_license_back'] . '</p>' : ''; ?>
                                    </div>

                                </div>
                            </div>

                        <?php } ?>   

                        <?php if (empty($get_driver_personal_documents_record[0]->pco_license_certificate) ||  $get_driver_personal_documents_record[0]->pco_license_status == "Rejected"){ ?>                                    
                        
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>PCO License (Certificate)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="pco_license_certificate">
                                        <?php echo ($form_errors['pco_license_certificate_error']['pco_license_certificate']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['pco_license_certificate_error']['pco_license_certificate'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>
                        
                        <?php } ?>   

                        <?php if (empty($get_driver_personal_documents_record[0]->pco_card_front) ||  $get_driver_personal_documents_record[0]->pco_card_status == "Rejected"){ ?>                                    
                        
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>PCO Card (Front)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="pco_card_front">
                                        <?php echo ($form_errors['pco_card_front_error']['pco_card_front']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['pco_card_front_error']['pco_card_front'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>
                        
                        <?php } ?>                           

                        <?php if (empty($get_driver_personal_documents_record[0]->pco_card_back) ||  $get_driver_personal_documents_record[0]->pco_card_status == "Rejected"){ ?>                                    
                        
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>PCO Card (Back)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="pco_card_back">
                                        <?php echo ($form_errors['pco_card_back_error']['pco_card_back']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['pco_card_back_error']['pco_card_back'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>                           

                        <?php if (empty($get_driver_personal_documents_record[0]->ni_number) ||  $get_driver_personal_documents_record[0]->ni_number_status == "Rejected"){ ?>                                    
                        
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>NI Number</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="ni_number">
                                        <?php echo ($form_errors['ni_number_error']['ni_number']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['ni_number_error']['ni_number'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>                           
                        
                        <?php }else{ ?>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Profile Picture</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="profile_picture">
                                        <?php echo (@$form_errors['profile_picture_error']['profile_picture']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . @$form_errors['profile_picture_error']['profile_picture'] . '</p>' : ''; ?>                                                                                  
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Driving License (Front) </label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="driving_license_front">
                                        <?php echo (@$form_errors['driving_license_front_error']['driving_license_front']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . @$form_errors['driving_license_front_error']['driving_license_front'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">

                                    <div class="col-md-3">
                                        <label>Driving License (Back) </label>
                                    </div>

                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="driving_license_back">
                                        <?php echo (@$form_errors['driving_license_back_error']['driving_license_back']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . @$form_errors['driving_license_back_error']['driving_license_back'] . '</p>' : ''; ?>
                                    </div>

                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>PCO License (Certificate)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="pco_license_certificate">
                                        <?php echo ($form_errors['pco_license_certificate_error']['pco_license_certificate']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['pco_license_certificate_error']['pco_license_certificate'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>PCO Card (Front)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="pco_card_front">
                                        <?php echo ($form_errors['pco_card_front_error']['pco_card_front']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['pco_card_front_error']['pco_card_front'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>PCO Card (Back)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="pco_card_back">
                                        <?php echo ($form_errors['pco_card_back_error']['pco_card_back']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['pco_card_back_error']['pco_card_back'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>NI Number</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="ni_number">
                                        <?php echo ($form_errors['ni_number_error']['ni_number']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['ni_number_error']['ni_number'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>
                        
                        <?php } ?>
                        
                        
                        <?php if (isset($get_driver_vehicle_documents_record[0])){ ?>                        
                        
                            <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == ""){ ?>

                                    <h4 class="card-title">Vehicle Details:</h4>
                                    <hr>

                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Are You the owner of the vehicle?</label>
                                                </div>
                                                <div class="col-md-9">                                
                                                    <select class="form-select shadow-none col-12" name="vehicle_owner" id="vehicle_owner">
                                                        <option value="">Please choose Below</option>
                                                        <option <?php echo $CI->checkSelected('vehicle_owner', @$get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle, $data = "Owner of the Vehicle") ?> value="Owner of the Vehicle">Owner of the Vehicle</option>
                                                        <option <?php echo $CI->checkSelected('vehicle_owner', @$get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle, $data = "Rental/Hire Vehicle") ?> value="Rental/Hire Vehicle">Rental/Hire Vehicle</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                            <?php } ?>
                        
                        
                            <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Rental/Hire Vehicle"){ ?>
                                <?php if(
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three == "" ||
                                        $get_driver_vehicle_documents_record[0]->mot_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->mot_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->insurance_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->phv_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->phv_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_picture == "" ||
                                        $get_driver_vehicle_documents_record[0]->hire_agreement_status == "Rejected" || $get_driver_vehicle_documents_record[0]->hire_agreement == "" ||
                                        $get_driver_vehicle_documents_record[0]->permission_letter_status == "Rejected" || $get_driver_vehicle_documents_record[0]->permission_letter == ""
                                        ){ ?>

                                    <h4 class="card-title">Vehicle Details:</h4>
                                    <hr>

                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Are You the owner of the vehicle?</label>
                                                </div>
                                                <div class="col-md-9">                                
                                                    <select class="form-select shadow-none col-12" name="vehicle_owner" id="vehicle_owner">
                                                        <option value="">Please choose Below</option>
                                                        <option <?php echo $CI->checkSelected('vehicle_owner', @$get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle, $data = "Owner of the Vehicle") ?> value="Owner of the Vehicle">Owner of the Vehicle</option>
                                                        <option <?php echo $CI->checkSelected('vehicle_owner', @$get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle, $data = "Rental/Hire Vehicle") ?> value="Rental/Hire Vehicle">Rental/Hire Vehicle</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                        
                        
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>
                        
                        <?php if (isset($get_driver_vehicle_documents_record[0])){ ?>                        
                            <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Owner of the Vehicle"){ ?>
                                <?php if(
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three == "" ||
                                        $get_driver_vehicle_documents_record[0]->mot_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->mot_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->insurance_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->phv_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->phv_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_picture == "" 
                                        ){ ?>

                                    <h4 class="card-title">Vehicle Details:</h4>
                                    <hr>

                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Are You the owner of the vehicle?</label>
                                                </div>
                                                <div class="col-md-9">                                
                                                    <select class="form-select shadow-none col-12" name="vehicle_owner" id="vehicle_owner">
                                                        <option value="">Please choose Below</option>
                                                        <option <?php echo $CI->checkSelected('vehicle_owner', @$get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle, $data = "Owner of the Vehicle") ?> value="Owner of the Vehicle">Owner of the Vehicle</option>
                                                        <option <?php echo $CI->checkSelected('vehicle_owner', @$get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle, $data = "Rental/Hire Vehicle") ?> value="Rental/Hire Vehicle">Rental/Hire Vehicle</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                        
                        
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>
                        
                        
                        <?php if (isset($get_driver_vehicle_documents_record[0])){ ?>
                        

                        <?php if (empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one) ||  $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected"){ ?>                                                                
                        
                            <div class="form-group" id="Vehicle_Logbook_V5_Page_1" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Vehicle Logbook V5 (Page 1)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="vehicle_logbook_vfive_page_one">
                                        <?php echo ($form_errors['vehicle_logbook_vfive_page_one_error']['vehicle_logbook_vfive_page_one']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['vehicle_logbook_vfive_page_one_error']['vehicle_logbook_vfive_page_one'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>

                        <?php if (empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two) ||  $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected"){ ?>                                                                
                        
                            <div class="form-group" id="Vehicle_Logbook_V5_Page_2" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Vehicle Logbook V5 (Page 2)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="vehicle_logbook_vfive_page_two">
                                        <?php echo ($form_errors['vehicle_logbook_vfive_page_two_error']['vehicle_logbook_vfive_page_two']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['vehicle_logbook_vfive_page_two_error']['vehicle_logbook_vfive_page_two'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>

                        <?php if (empty($get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three) ||  $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected"){ ?>                                                                
                        
                            <div class="form-group" id="Vehicle_Logbook_V5_Page_3" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Vehicle Logbook V5 (Page 3)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="vehicle_logbook_vfive_page_three">
                                        <?php echo ($form_errors['vehicle_logbook_vfive_page_three_error']['vehicle_logbook_vfive_page_three']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['vehicle_logbook_vfive_page_three_error']['vehicle_logbook_vfive_page_three'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>

                        <?php if (empty($get_driver_vehicle_documents_record[0]->mot_certificate) ||  $get_driver_vehicle_documents_record[0]->mot_certificate_status == "Rejected"){ ?>                                                                
                        
                            <div class="form-group" id="MOT_Certificate" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>MOT Certificate</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="mot_certificate">
                                        <?php echo ($form_errors['mot_certificate_error']['mot_certificate']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['mot_certificate_error']['mot_certificate'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>

                        <?php if (empty($get_driver_vehicle_documents_record[0]->insurance_certificate) ||  $get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Rejected"){ ?>                                                                
                        
                            <div class="form-group" id="Insurance_Certificate" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Insurance Certificate</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="insurance_certificate">
                                        <?php echo ($form_errors['insurance_certificate_error']['insurance_certificate']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['insurance_certificate_error']['insurance_certificate'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>                        

                        <?php if (empty($get_driver_vehicle_documents_record[0]->phv_certificate) ||  $get_driver_vehicle_documents_record[0]->phv_certificate_status == "Rejected"){ ?>                                                                
                        
                            <div class="form-group" id="PHV_Certificate" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>PHV Certificate</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="phv_certificate">
                                        <?php echo ($form_errors['phv_certificate_error']['phv_certificate']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['phv_certificate_error']['phv_certificate'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>                                                

                        <?php if (empty($get_driver_vehicle_documents_record[0]->vehicle_picture) ||  $get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Rejected"){ ?>                                                                
                        
                            <div class="form-group" id="Vehicle_Picture" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Vehicle Picture</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="vehicle_picture" multiple="">
                                        <?php echo ($form_errors['vehicle_picture_error']['vehicle_picture']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['vehicle_picture_error']['vehicle_picture'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>                                                                        

                        <?php if (empty($get_driver_vehicle_documents_record[0]->hire_agreement) ||  $get_driver_vehicle_documents_record[0]->hire_agreement_status == "Rejected"){ ?>                                                                
                        
                            <div class="form-group" id="Hire_Agreement" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Hire Agreement</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="hire_agreement">
                                        <?php echo ($form_errors['hire_agreement_error']['hire_agreement']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['hire_agreement_error']['hire_agreement'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>                                                                                                

                        <?php if (empty($get_driver_vehicle_documents_record[0]->permission_letter) ||  $get_driver_vehicle_documents_record[0]->permission_letter_status == "Rejected"){ ?>                                                                
                        
                            <div class="form-group" id="Permission_Letter" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Permission Letter</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="permission_letter">
                                        <?php echo ($form_errors['permission_letter_error']['permission_letter']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['permission_letter_error']['permission_letter'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>                                                                                                                        
                        
                        <?php }else{ ?>
                            
                            <h4 class="card-title">Vehicle Details:</h4>
                            <hr>
                                    
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Are You the owner of the vehicle?</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <select class="form-select shadow-none col-12" name="vehicle_owner" id="vehicle_owner">
                                            <option value="">Please choose Below</option>
                                            <option <?php echo (set_value('vehicle_owner') == "Owner of the Vehicle") ? 'selected' : '' ?> value="Owner of the Vehicle">Owner of the Vehicle</option>
                                            <option <?php echo (set_value('vehicle_owner') == "Rental/Hire Vehicle") ? 'selected' : '' ?> value="Rental/Hire Vehicle">Rental/Hire Vehicle</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="Vehicle_Logbook_V5_Page_1" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Vehicle Logbook V5 (Page 1)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="vehicle_logbook_vfive_page_one">
                                        <?php echo ($form_errors['vehicle_logbook_vfive_page_one_error']['vehicle_logbook_vfive_page_one']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['vehicle_logbook_vfive_page_one_error']['vehicle_logbook_vfive_page_one'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="Vehicle_Logbook_V5_Page_2" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Vehicle Logbook V5 (Page 2)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="vehicle_logbook_vfive_page_two">
                                        <?php echo ($form_errors['vehicle_logbook_vfive_page_two_error']['vehicle_logbook_vfive_page_two']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['vehicle_logbook_vfive_page_two_error']['vehicle_logbook_vfive_page_two'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="Vehicle_Logbook_V5_Page_3" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Vehicle Logbook V5 (Page 3)</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="vehicle_logbook_vfive_page_three">
                                        <?php echo ($form_errors['vehicle_logbook_vfive_page_three_error']['vehicle_logbook_vfive_page_three']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['vehicle_logbook_vfive_page_three_error']['vehicle_logbook_vfive_page_three'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="MOT_Certificate" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>MOT Certificate</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="mot_certificate">
                                        <?php echo ($form_errors['mot_certificate_error']['mot_certificate']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['mot_certificate_error']['mot_certificate'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="Insurance_Certificate" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Insurance Certificate</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="insurance_certificate">
                                        <?php echo ($form_errors['insurance_certificate_error']['insurance_certificate']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['insurance_certificate_error']['insurance_certificate'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="PHV_Certificate" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>PHV Certificate</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="phv_certificate">
                                        <?php echo ($form_errors['phv_certificate_error']['phv_certificate']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['phv_certificate_error']['phv_certificate'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="Vehicle_Picture" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Vehicle Picture</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="vehicle_picture" multiple="">
                                        <?php echo ($form_errors['vehicle_picture_error']['vehicle_picture']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['vehicle_picture_error']['vehicle_picture'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="Hire_Agreement" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Hire Agreement</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="hire_agreement">
                                        <?php echo ($form_errors['hire_agreement_error']['hire_agreement']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['hire_agreement_error']['hire_agreement'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="Permission_Letter" style="display: none">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Permission Letter</label>
                                    </div>
                                    <div class="col-md-9">                                
                                        <input type="file" class="form-control" name="permission_letter">
                                        <?php echo ($form_errors['permission_letter_error']['permission_letter']) ? "<p class='text-danger' style='font-weight: 500; padding-top: 15px; margin-bottom: 0;'>" . $form_errors['permission_letter_error']['permission_letter'] . '</p>' : ''; ?>
                                    </div>
                                </div>
                            </div>
                            
                        <?php } ?>
                        
                        <?php if (isset($get_driver_vehicle_documents_record[0]) && isset($get_driver_personal_documents_record[0])){ ?>                        
                            
                            <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == ""): ?>                            

                                    <hr>

                                    <div class="form-group" style="text-align: center">
                                        <div class="col-sm-12">
                                            <button class="btn btn-success text-white" name="submit_documents" style="background-color: #233242; border-color: #233242;">Submit Documents</button>
                                        </div>
                                    </div>
                            
                            <?php endif; ?>
                            
                            <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Rental/Hire Vehicle"){ ?>
                                <?php if(
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three == "" ||
                                        $get_driver_vehicle_documents_record[0]->mot_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->mot_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->insurance_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->phv_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->phv_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_picture == "" ||
                                        $get_driver_vehicle_documents_record[0]->hire_agreement_status == "Rejected" || $get_driver_vehicle_documents_record[0]->hire_agreement == "" ||
                                        $get_driver_vehicle_documents_record[0]->permission_letter_status == "Rejected" || $get_driver_vehicle_documents_record[0]->permission_letter == "" ||
                                        $get_driver_personal_documents_record[0]->profile_picture_status == "Rejected" || $get_driver_personal_documents_record[0]->profile_picture == "" ||
                                        $get_driver_personal_documents_record[0]->driving_license_status == "Rejected" || $get_driver_personal_documents_record[0]->driving_license_front == "" ||
                                        $get_driver_personal_documents_record[0]->driving_license_status == "Rejected" || $get_driver_personal_documents_record[0]->driving_license_back == "" ||
                                        $get_driver_personal_documents_record[0]->pco_license_status == "Rejected" || $get_driver_personal_documents_record[0]->pco_license_certificate == "" ||
                                        $get_driver_personal_documents_record[0]->pco_card_status == "Rejected" || $get_driver_personal_documents_record[0]->pco_card_front == "" || 
                                        $get_driver_personal_documents_record[0]->pco_card_status == "Rejected" || $get_driver_personal_documents_record[0]->pco_card_back == "" || 
                                        $get_driver_personal_documents_record[0]->ni_number_status == "Rejected" || $get_driver_personal_documents_record[0]->ni_number == ""                                        
                                        ){ ?>

                                    <hr>

                                    <div class="form-group" style="text-align: center">
                                        <div class="col-sm-12">
                                            <button class="btn btn-success text-white" name="submit_documents" style="background-color: #233242; border-color: #233242;">Submit Documents</button>
                                        </div>
                                    </div>
                        
                        
                                <?php } ?>
                            <?php } ?>

                            <?php if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Owner of the Vehicle"){ ?>
                                <?php if(
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_logbook_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three == "" ||
                                        $get_driver_vehicle_documents_record[0]->mot_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->mot_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->insurance_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->insurance_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->phv_certificate_status == "Rejected" || $get_driver_vehicle_documents_record[0]->phv_certificate == "" ||
                                        $get_driver_vehicle_documents_record[0]->vehicle_picture_status == "Rejected" || $get_driver_vehicle_documents_record[0]->vehicle_picture == "" ||
                                        $get_driver_personal_documents_record[0]->profile_picture_status == "Rejected" || $get_driver_personal_documents_record[0]->profile_picture == "" ||
                                        $get_driver_personal_documents_record[0]->driving_license_status == "Rejected" || $get_driver_personal_documents_record[0]->driving_license_front == "" ||
                                        $get_driver_personal_documents_record[0]->driving_license_status == "Rejected" || $get_driver_personal_documents_record[0]->driving_license_back == "" ||
                                        $get_driver_personal_documents_record[0]->pco_license_status == "Rejected" || $get_driver_personal_documents_record[0]->pco_license_certificate == "" ||
                                        $get_driver_personal_documents_record[0]->pco_card_status == "Rejected" || $get_driver_personal_documents_record[0]->pco_card_front == "" || 
                                        $get_driver_personal_documents_record[0]->pco_card_status == "Rejected" || $get_driver_personal_documents_record[0]->pco_card_back == "" || 
                                        $get_driver_personal_documents_record[0]->ni_number_status == "Rejected" || $get_driver_personal_documents_record[0]->ni_number == ""                                        
                                        ){ ?>

                                    <hr>

                                    <div class="form-group" style="text-align: center">
                                        <div class="col-sm-12">
                                            <button class="btn btn-success text-white" name="submit_documents" style="background-color: #233242; border-color: #233242;">Submit Documents</button>
                                        </div>
                                    </div>
                        
                        
                                <?php } ?>
                            <?php } ?>
                                    
                                    
                        <?php }else{ ?>
                               
                                    <hr>

                                    <div class="form-group" style="text-align: center">
                                        <div class="col-sm-12">
                                            <button class="btn btn-success text-white" name="submit_documents" style="background-color: #233242; border-color: #233242;">Submit Documents</button>
                                        </div>
                                    </div>
                                    
                        <?php } ?>
                        

                    </form>
                </div>
            </div>
        </div>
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

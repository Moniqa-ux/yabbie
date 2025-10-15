<!--<!doctype html>
<html>
    <head>    

        <link href="<?php echo base_url('public/site_assets/') ?>vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
        <link href="<?php echo base_url('public/site_assets/') ?>vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
        Font special for pages
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">

        Vendor CSS
        <link href="<?php echo base_url('public/site_assets/') ?>vendor/select2/select2.min.css" rel="stylesheet" media="all">
        <link href="<?php echo base_url('public/site_assets/') ?>vendor/datepicker/daterangepicker.css" rel="stylesheet" media="all">

        Main CSS
        <link href="<?php echo base_url('public/site_assets/') ?>css/main.css" rel="stylesheet" media="all">

        <style>

            .col-4 {
                -webkit-box-flex: 0;
                -webkit-flex: 0 0 33%;
                -moz-box-flex: 0;
                -ms-flex: 0 0 33%;
                flex: 0 0 33%;
                min-width: 33%;
            }

        </style>


        <style>

            /* Mark input boxes that gets an error on validation: */
            input.invalid {
                background-color: #ffdddd;
            }

            /* Hide all steps by default: */
            .tab {
                display: none;
            }

            #prevBtn {
                background-color: #bbbbbb;
            }

            /* Make circles that indicate the steps of the form: */
            .step {
                height: 15px;
                width: 15px;
                margin: 0 2px;
                background-color: #bbbbbb;
                border: none;  
                border-radius: 50%;
                display: inline-block;
                opacity: 0.5;
            }

            .step.active {
                opacity: 1;
            }

            /* Mark the steps that are finished and valid: */
            .step.finish {
                background-color: #04AA6D;
            }
        </style>    

    </head>
    <body>    

        <div class="page-wrapper bg-gra-03 p-t-45 p-b-50" style="background: white;">
            <div class="wrapper wrapper--w790" style="max-width: 1000px;">
                <div class="card card-5">
                    <div class="card-heading">
                        <h2 class="title">Apply Now</h2>
                    </div>
                    <div class="card-body">

                        <form id="regForm" method="POST" enctype="multipart/form-data" action="<?php echo base_url('validate_form'); ?>">

                            <div class="tab">

                                <div class="form-row m-b-55">
                                    <div class="name">Name</div>
                                    <div class="value">
                                        <div class="row row-space">
                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="text" name="first_name" value="">
                                                    <label class="label--desc">First Name</label>
                                                </div>
                                            </div>

                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="text" name="last_name" value="">
                                                    <label class="label--desc">Last Name</label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-row m-b-55">
                                    <div class="name">Phone</div>
                                    <div class="value">
                                        <div class="row row-refine">
                                            <div class="col-3">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="text" name="area_code" value="+44" readonly="">
                                                    <label class="label--desc">Area Code</label>
                                                </div>
                                            </div>
                                            <div class="col-9">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="text" name="phone" value="">
                                                    <label class="label--desc">Phone Number</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>                      

                                <div class="form-row m-b-55">
                                    <div class="name">Email & Address</div>
                                    <div class="value">
                                        <div class="row row-space">
                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="email" name="email" value="">
                                                    <label class="label--desc">Email</label>
                                                </div>
                                            </div>

                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="text" name="address" value="">
                                                    <label class="label--desc">Address</label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-row m-b-55">
                                    <div class="name">DOB & YOE</div>
                                    <div class="value">
                                        <div class="row row-space">
                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="text" name="date_of_birth" value="">
                                                    <label class="label--desc">Date of Birth</label>
                                                </div>
                                            </div>

                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="text" name="years_of_experience" value="">
                                                    <label class="label--desc">Years of Experience</label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>                             

                                <div class="form-row">
                                    <div class="name">Availability Schedule</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="availability_schedule" value="">
                                        </div>
                                    </div>
                                </div>

                            </div>                            

                            <div class="tab">                        

                                <div class="form-row">
                                    <div class="name">Profile Picture</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="file" name="profile_picture">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row m-b-55">
                                    <div class="name">Driving License</div>
                                    <div class="value">
                                        <div class="row row-space">
                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="file" name="driving_license_front">
                                                    <label class="label--desc">Front</label>
                                                </div>
                                            </div>

                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="file" name="driving_license_back">
                                                    <label class="label--desc">Back</label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-row m-b-55">
                                    <div class="name">PCO License</div>
                                    <div class="value">
                                        <div class="row row-space">
                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="file" name="pco_license_card">
                                                    <label class="label--desc">Card</label>
                                                </div>
                                            </div>

                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="file" name="pco_license_certificate">
                                                    <label class="label--desc">Certificate</label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Ni Number</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="file" name="ni_number">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Vehicle Pictures</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="file" name="vehicle_pictures[]" multiple="">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Are You the owner of the vehicle ?</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input type="radio" class="input--style-5" value="Owned" name="owner_of_the_vehicle">
                                            <input type="radio" class="input--style-5" value="Rented" name="owner_of_the_vehicle" >
                                        </div>
                                    </div>
                                </div>


                            </div>                            

                            <div class="tab">                            

                                <div id="is_owned">                            

                                    <div style="margin-bottom: 25px;">
                                        <h3>If you own your vehicle:</h3> 
                                    </div>

                                    <div class="form-row m-b-55">
                                        <div class="name">V5C</div>
                                        <div class="value">
                                            <div class="row row-space">

                                                <div class="col-4">
                                                    <div class="input-group-desc">
                                                        <input class="input--style-5" type="file" name="own_v5c_ist_page">
                                                        <label class="label--desc">1st Page</label>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="input-group-desc">
                                                        <input class="input--style-5" type="file" name="own_v5c_second_page">
                                                        <label class="label--desc">2nd Page</label>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="input-group-desc">
                                                        <input class="input--style-5" type="file" name="own_v5c_third_page">
                                                        <label class="label--desc">3rd Page</label>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="name">Insurance Certificate</div>
                                        <div class="value">
                                            <div class="input-group">
                                                <input class="input--style-5" type="file" name="own_insurance_certificate">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="name">MOT Certificate</div>
                                        <div class="value">
                                            <div class="input-group">
                                                <input class="input--style-5" type="file" name="own_mot_certificate">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="name">PCO Vehicle Certificate</div>
                                        <div class="value">
                                            <div class="input-group">
                                                <input class="input--style-5" type="file" name="own_pco_vehicle_certificate">
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div id="is_rented">                            

                                    <div style="margin-bottom: 25px;">
                                        <h3>If you rent it you will need:</h3> 
                                    </div>

                                    <div class="form-row">
                                        <div class="name">Hire Agreement</div>
                                        <div class="value">
                                            <div class="input-group">
                                                <input class="input--style-5" type="file" name="rent_hire_agreement">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="name">Permission Letter</div>
                                        <div class="value">
                                            <div class="input-group">
                                                <input class="input--style-5" type="file" name="rent_permission_letter">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row m-b-55">
                                        <div class="name">V5C</div>
                                        <div class="value">
                                            <div class="row row-space">

                                                <div class="col-4">
                                                    <div class="input-group-desc">
                                                        <input class="input--style-5" type="file" name="rent_v5c_ist_page">
                                                        <label class="label--desc">1st Page</label>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="input-group-desc">
                                                        <input class="input--style-5" type="file" name="rent_v5c_second_page">
                                                        <label class="label--desc">2nd Page</label>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="input-group-desc">
                                                        <input class="input--style-5" type="file" name="rent_v5c_third_page">
                                                        <label class="label--desc">3rd Page</label>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="name">Insurance Certificate</div>
                                        <div class="value">
                                            <div class="input-group">
                                                <input class="input--style-5" type="file" name="rent_insurance_certificate">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="name">MOT Certificate</div>
                                        <div class="value">
                                            <div class="input-group">
                                                <input class="input--style-5" type="file" name="rent_mot_certificate">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="name">PCO Vehicle Certificate</div>
                                        <div class="value">
                                            <div class="input-group">
                                                <input class="input--style-5" type="file" name="rent_pco_vehicle_certificate">
                                            </div>
                                        </div>
                                    </div>

                                </div>                            

                            </div>                            

                            <div style="overflow:auto;">
                                <div style="float:right;">
                                    <button type="button" class="btn btn--radius-2 btn--red" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
                                    <button type="button" class="btn btn--radius-2 btn--red" id="nextBtn" onclick="nextPrev(1)">Next</button>
                                </div>
                            </div>

                             Circles which indicates the steps of the form: 
                            <div style="text-align:center;margin-top:40px;">
                                <span class="step"></span>
                                <span class="step"></span>
                                <span class="step"></span>
                            </div>                        

                                                    <div>
                                                        <button class="btn btn--radius-2 btn--red" type="submit">Apply Now</button>
                                                    </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        Jquery JS
        <script src="<?php echo base_url('public/site_assets/') ?>vendor/jquery/jquery.min.js"></script>
        Vendor JS
        <script src="<?php echo base_url('public/site_assets/') ?>vendor/select2/select2.min.js"></script>
        <script src="<?php echo base_url('public/site_assets/') ?>vendor/datepicker/moment.min.js"></script>
        <script src="<?php echo base_url('public/site_assets/') ?>vendor/datepicker/daterangepicker.js"></script>

        Main JS
        <script src="<?php echo base_url('public/site_assets/') ?>js/global.js"></script>


        <script>
                                                var currentTab = 0; // Current tab is set to be the first tab (0)
                                                showTab(currentTab); // Display the current tab

                                                function showTab(n) {
                                                    // This function will display the specified tab of the form...
                                                    var x = document.getElementsByClassName("tab");
                                                    x[n].style.display = "block";
                                                    //... and fix the Previous/Next buttons:
                                                    if (n == 0) {
                                                        document.getElementById("prevBtn").style.display = "none";
                                                    } else {
                                                        document.getElementById("prevBtn").style.display = "inline";
                                                    }
                                                    if (n == (x.length - 1)) {
                                                        document.getElementById("nextBtn").innerHTML = "Submit";
                                                    } else {
                                                        document.getElementById("nextBtn").innerHTML = "Next";
                                                    }
                                                    //... and run a function that will display the correct step indicator:
                                                    fixStepIndicator(n)
                                                }

                                                function nextPrev(n) {
                                                    // This function will figure out which tab to display
                                                    var x = document.getElementsByClassName("tab");
                                                    // Exit the function if any field in the current tab is invalid:
                                                    if (n == 1 && !validateForm())
                                                        return false;
                                                    // Hide the current tab:
                                                    x[currentTab].style.display = "none";
                                                    // Increase or decrease the current tab by 1:
                                                    currentTab = currentTab + n;
                                                    // if you have reached the end of the form...
                                                    if (currentTab >= x.length) {
                                                        // ... the form gets submitted:
                                                        document.getElementById("regForm").submit();
                                                        return false;
                                                    }
                                                    // Otherwise, display the correct tab:
                                                    showTab(currentTab);
                                                }

                                                function validateForm() {
                                                    // This function deals with validation of the form fields
                                                    var x, y, i, valid = true;
                                                    x = document.getElementsByClassName("tab");
                                                    y = x[currentTab].getElementsByTagName("input");
                                                    // A loop that checks every input field in the current tab:
                                                    for (i = 0; i < y.length; i++) {
                                                        // If a field is empty...
                                                        if (y[i].value == "") {
                                                            // add an "invalid" class to the field:
                                                            y[i].className += " invalid";
                                                            // and set the current valid status to false
                                                            valid = false;
                                                        }
                                                    }
                                                    
                                                    alert(currentTab);
                                                    
                                                    // If the valid status is true, mark the step as finished and valid:
                                                    if (valid) {
                                                        document.getElementsByClassName("step")[currentTab].className += " finish";
                                                    }
                                                    return valid; // return the valid status
                                                }

                                                function fixStepIndicator(n) {
                                                    // This function removes the "active" class of all steps...
                                                    var i, x = document.getElementsByClassName("step");
                                                    for (i = 0; i < x.length; i++) {
                                                        x[i].className = x[i].className.replace(" active", "");
                                                    }
                                                    //... and adds the "active" class on the current step:
                                                    x[n].className += " active";
                                                }
                                                
        </script>

    </body>
</html>-->


<!doctype html>
<html>
    <head>    

        <link href="<?php echo base_url('public/site_assets/') ?>vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
        <link href="<?php echo base_url('public/site_assets/') ?>vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
        <!--Font special for pages-->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">

        <!--Vendor CSS-->
        <link href="<?php echo base_url('public/site_assets/') ?>vendor/select2/select2.min.css" rel="stylesheet" media="all">
        <link href="<?php echo base_url('public/site_assets/') ?>vendor/datepicker/daterangepicker.css" rel="stylesheet" media="all">

        <!--Main CSS-->
        <link href="<?php echo base_url('public/site_assets/') ?>css/main.css" rel="stylesheet" media="all">

        <style>

            .col-4 {
                -webkit-box-flex: 0;
                -webkit-flex: 0 0 33%;
                -moz-box-flex: 0;
                -ms-flex: 0 0 33%;
                flex: 0 0 33%;
                min-width: 33%;
            }

        </style>


        <style>

            /* Mark input boxes that gets an error on validation: */
            /*            input.invalid {
                            background-color: #ffdddd;
                        }*/

            /* Hide all steps by default: */
            /*            .tab {
                            display: none;
                        }*/

            /*            #prevBtn {
                            background-color: #bbbbbb;
                        }*/

            /* Make circles that indicate the steps of the form: */
            /*            .step {
                            height: 15px;
                            width: 15px;
                            margin: 0 2px;
                            background-color: #bbbbbb;
                            border: none;  
                            border-radius: 50%;
                            display: inline-block;
                            opacity: 0.5;
                        }*/

            /*            .step.active {
                            opacity: 1;
                        }*/

            /* Mark the steps that are finished and valid: */
            /*            .step.finish {
                            background-color: #04AA6D;
                        }*/

/*            #Make{
                display: none;
            }                        
            
            #Model{
                display: none;
            }                        
            
            #Colour{
                display: none;
            }                        
            
            #Registration_Year{
                display: none;
            }                        */
            
            
        </style>    

    </head>
    <body>    

        <div class="page-wrapper bg-gra-03 p-t-45 p-b-50" style="background: white;">
            <div class="wrapper wrapper--w790" style="max-width: 1000px;">
                <div class="card card-5">
                    <div class="card-heading">
                        <h2 class="title">Apply Now</h2>
                    </div>
                    
                    <div class="card-body">
        
                            <b>All <span style="color: #eb2c2c;">*</span> Fields are required.</b>

                            <?php 
                                if ($this->session->flashdata('FLG_error_API')): 
                                $FLG_error_API = $this->session->flashdata('FLG_error_API');
                            ?>                        
                                <br><b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'><?php echo 'Form Submission Error! ' . $FLG_error_API[0] . '. This is Internal Server Error Contact Support for Fix.'; ?></b><br>
                            <?php endif;?>                        
                            
                            <hr style="border: 1px solid #e7e7e7; margin-top: 12px;">
                            
                            <form style="margin-top: 20px;" id="regForm" method="POST" enctype="multipart/form-data" action="<?php echo base_url('validate_form'); ?>">


                            <div class="tab">

                                <div class="form-row">
                                    <div class="name">Name <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="row row-space">
                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="text" name="first_name" value="<?php echo set_value('first_name'); ?>" placeholder="First Name">
                                                <?php echo (form_error('first_name')) ? form_error('first_name', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                                      
                                                </div>
                                            </div>

                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="text" name="last_name" value="<?php echo set_value('last_name'); ?>" placeholder="Last Name">
                                                    <?php echo (form_error('last_name')) ? form_error('last_name', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                                      
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Contact Number <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="contact_number" value="<?php echo set_value('contact_number'); ?>" placeholder="07XXXXXXXXX">
                                            <?php echo (form_error('contact_number')) ? form_error('contact_number', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                                                                          
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Email <span>*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="email" value="<?php echo set_value('email'); ?>" placeholder="Email">
                                            <?php echo (form_error('email')) ? form_error('email', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>


                                <div class="form-row">
                                    <div class="name">Password <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="row row-space">
                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="password" name="password" value="<?php echo set_value('password'); ?>" placeholder="Password">
                                                    <?php echo (form_error('password')) ? form_error('password', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                                      
                                                </div>
                                            </div>

                                            <div class="col-2">
                                                <div class="input-group-desc">
                                                    <input class="input--style-5" type="password" name="confirm_password" value="<?php echo set_value('confirm_password'); ?>" placeholder="Confirm Password">
                                                    <?php echo (form_error('confirm_password')) ? form_error('confirm_password', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                                      
                                                    <?php echo ($this->session->flashdata('password_error')) ? "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>" . $this->session->flashdata('password_error') . '</b>' : ''; ?>                                                      
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Address <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="address" value="<?php echo set_value('address'); ?>" placeholder="Address">
                                            <?php echo (form_error('address')) ? form_error('address', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">City <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="city" value="<?php echo set_value('city'); ?>" placeholder="City">
                                            <?php echo (form_error('city')) ? form_error('city', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Post Code <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="post_code" value="<?php echo set_value('post_code'); ?>" placeholder="Post Code">
                                            <?php echo (form_error('post_code')) ? form_error('post_code', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                            
                                            <?php 
                                                if ($this->session->flashdata('FLG_error')): 
                                                $error = $this->session->flashdata('FLG_error');
                                            ?>                        
                                                <b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'><?php echo $error[0][0]['message']; ?></b>
                                            <?php endif;?>
                                                
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">PCO License Number <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="pco_license_number" value="<?php echo set_value('pco_license_number'); ?>" placeholder="PCO License Number">
                                            <?php echo (form_error('pco_license_number')) ? form_error('pco_license_number', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Availability Schedule</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="availability_schedule" value="<?php echo set_value('availability_schedule'); ?>" placeholder="i.e 8am to 6pm or 10pm- 5am">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Do you have Own/Rent a Vehicle <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">

                                            <select class="" style="width: 100%" name="vehicle" id="Vehicle">
                                                <option value="">Select</option>
                                                <option <?php echo (set_value('vehicle') == "Yes") ? 'selected' : '' ?> value="Yes">I Have a Rented/Own Vehicle</option>
                                                <option <?php echo (set_value('vehicle') == "No") ? 'selected' : '' ?> value="No">I Don't Have any Vehicle</option>
                                            </select>
                                            <?php echo (form_error('vehicle')) ? form_error('vehicle', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>  
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="Make" style="display: none;">
                                    <div class="name">Make</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="make" value="<?php echo set_value('make'); ?>" placeholder="Make">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="Model" style="display: none;">
                                    <div class="name">Model</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="model" value="<?php echo set_value('model'); ?>" placeholder="Model">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="Colour" style="display: none;">
                                    <div class="name">Colour</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="colour" value="<?php echo set_value('colour'); ?>" placeholder="Colour">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="Registration_Year" style="display: none;"> 
                                    <div class="name">Registration Year</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="registration_year" value="<?php echo set_value('registration_year'); ?>" placeholder="Registration Year">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" style="margin-top: 20px">
                                    <input class="input--style-5" type="submit" name="submit" value="Submit">
                                </div>

                            </div>                            

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!--Jquery JS-->
        <script src="<?php echo base_url('public/site_assets/') ?>vendor/jquery/jquery.min.js"></script>
        <!--Vendor JS-->
        <script src="<?php echo base_url('public/site_assets/') ?>vendor/select2/select2.min.js"></script>
        <script src="<?php echo base_url('public/site_assets/') ?>vendor/datepicker/moment.min.js"></script>
        <script src="<?php echo base_url('public/site_assets/') ?>vendor/datepicker/daterangepicker.js"></script>

        <!--Main JS-->
        <script src="<?php echo base_url('public/site_assets/') ?>js/global.js"></script>

        
        


    <script>
        
        $( document ).ready(function() {
            
            var check_bool = $("#Vehicle").val()
            
            if (check_bool === "Yes"){
                
                $('#Make').show();
                $('#Model').show();
                $('#Colour').show();
                $('#Registration_Year').show();
                
            }else{
                
                $('#Make').hide();
                $('#Model').hide();
                $('#Colour').hide();
                $('#Registration_Year').hide();                
                
            }
            
        });
        
        
        $("#Vehicle").change(function () {
            
            
            var check_bool = $("#Vehicle").val()
            
            if (check_bool === "Yes"){
                
                $('#Make').show();
                $('#Model').show();
                $('#Colour').show();
                $('#Registration_Year').show();
                
            }else{
                
                $('#Make').hide();
                $('#Model').hide();
                $('#Colour').hide();
                $('#Registration_Year').hide();                
                
            }
            
            
        });
        
    </script>

</body>
</html>
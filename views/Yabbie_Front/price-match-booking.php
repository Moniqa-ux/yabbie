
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

    </head>
    <body>    

        <div class="page-wrapper bg-gra-03 p-t-45 p-b-50" style="background: white;">
            <div class="wrapper wrapper--w790" style="max-width: 1000px;">
                <div class="card card-5">
                    <div class="card-heading">
                        <h2 class="title">Price Match Booking</h2>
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
                            
                            <form style="margin-top: 20px;" id="regForm" method="POST" enctype="multipart/form-data" action="<?php echo base_url('price_match'); ?>">


                            <div class="tab">

                                <div class="form-row">
                                    <div class="name">First Name <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="first_name" value="<?php echo set_value('first_name'); ?>" placeholder="First Name">
                                            <?php echo (form_error('first_name')) ? form_error('first_name', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="name">Last Name <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="last_name" value="<?php echo set_value('last_name'); ?>" placeholder="Last Name">
                                            <?php echo (form_error('last_name')) ? form_error('name', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="name">Email Address <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="email_address" value="<?php echo set_value('email_address'); ?>" placeholder="Email Address">
                                            <?php echo (form_error('email_address')) ? form_error('email_address', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Phone Number <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="phone_number" value="<?php echo set_value('phone_number'); ?>" placeholder="Phone Number">
                                            <?php echo (form_error('phone_number')) ? form_error('phone_number', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Journey From <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="journey_from" value="<?php echo set_value('journey_from'); ?>" placeholder="Journey From">
                                            <?php echo (form_error('journey_from')) ? form_error('journey_from', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                            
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
                                    <div class="name">Journey To <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="journey_to" value="<?php echo set_value('journey_to'); ?>" placeholder="Journey To">
                                            <?php echo (form_error('journey_to')) ? form_error('journey_to', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Time</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="time" value="<?php echo set_value('time'); ?>" placeholder="Time">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Vehicle Required <span style="color: #eb2c2c;">*</span></div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="vehicle_required" value="<?php echo set_value('vehicle_required'); ?>" placeholder="Vehicle Required">
                                            <?php echo (form_error('vehicle_required')) ? form_error('vehicle_required', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>  
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Fare Quote</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="fare_quote" value="<?php echo set_value('fare_quote'); ?>" placeholder="Fare Quote">
                                            <?php echo (form_error('fare_quote')) ? form_error('fare_quote', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>  
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="name">Fare Quote Received from</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="fare_quote_received_from" value="<?php echo set_value('fare_quote_received_from'); ?>" placeholder="Fare Quote Received From">
                                            <?php echo (form_error('fare_quote_received_from')) ? form_error('fare_quote_received_from', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>  
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="Colour">
                                    <div class="name">Number of passengers</div>
                                    <div class="value">
                                        <div class="input-group">
                                             <input class="input--style-5" type="text" name="number_of_passengers" value="<?php echo set_value('number_of_passengers'); ?>" placeholder="Number of passengers">
                                            <?php echo (form_error('number_of_passengers')) ? form_error('number_of_passengers', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                          
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="Registration_Year"> 
                                    <div class="name">Hand Luggage</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="hand_luggage" value="<?php echo set_value('hand_luggage'); ?>" placeholder="Hand Luggage">
                                            <?php echo (form_error('hand_luggage')) ? form_error('hand_luggage', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>  
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="Registration_Year"> 
                                    <div class="name">Suitcases</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="suitcases" value="<?php echo set_value('suitcases'); ?>" placeholder="Suitcases">
                                            <?php echo (form_error('suitcases')) ? form_error('suitcases', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>                                              
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="Registration_Year"> 
                                    <div class="name">Child Seat Boosters Required</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="child seat boosters_required" value="<?php echo set_value('child seat boosters_required'); ?>" placeholder="Child Seat Boosters Required">
                                            <?php echo (form_error('child seat boosters_required')) ? form_error('child seat boosters_required', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>  
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="Registration_Year"> 
                                    <div class="name">Additional Notes</div>
                                    <div class="value">
                                        <div class="input-group">
                                            <input class="input--style-5" type="text" name="additional_notes" value="<?php echo set_value('additional_notes'); ?>" placeholder="Additional Notes">
                                            <?php echo (form_error('additional_notes')) ? form_error('additional_notes', "<b class='text-danger' style='font-weight: 400; color: #e73b3b; font-size: 15px;'>", '</b>') : ''; ?>  
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" style="margin-top: 20px">
                                    <input class="" style="width: 20%" type="submit" name="submit" value="Submit">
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
        
        
    </script>

</body>
</html>
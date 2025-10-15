<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Driver Login</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo base_url('public/driver_login/') ?>images/icons/favicon.ico" />
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>vendor/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>fonts/font-awesome-4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>vendor/animate/animate.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>vendor/css-hamburgers/hamburgers.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>vendor/animsition/css/animsition.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>vendor/select2/select2.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>vendor/daterangepicker/daterangepicker.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>css/util.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/driver_login/') ?>css/main.css">
    </head>
    <body>
        <div class="limiter">
            <div class="container-login100">
                <div class="wrap-login100 p-l-85 p-r-85 p-t-55 p-b-55">
                    
                    <form class="login100-form validate-form flex-sb flex-w" action="<?php echo base_url('driver_login'); ?>" method="post">
                        
                        <span class="login100-form-title p-b-32" style="font-weight: bolder;">Driver Login</span>
                        
                        <?php if($this->session->flashdata('error')): ?>
                        
                            <div class="col-md-12">
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    <strong>Fix Error! </strong><?php echo $this->session->flashdata('error'); ?>
                                </div>                        
                            </div>                        
                        
                        <?php endif; ?>
                        
                        <span class="txt1 p-b-11">Email</span>
                        
                        <div class="wrap-input100 validate-input m-b-36" data-validate="Email is required">
                            <input class="input100" type="text" name="email" style="margin-bottom: 0px" value="<?php echo set_value('email'); ?>">
                            <span class="focus-input100"></span>
                        </div>
                        
                        <span class="txt1 p-b-11">Password</span>
                        
                        <div class="wrap-input100 validate-input m-b-12" data-validate="Password is required">
                            <span class="btn-show-pass">
                                <i class="fa fa-eye"></i>
                            </span>
                            <input class="input100" type="password" name="pass" style="margin-bottom: 0px" value="<?php echo set_value('pass'); ?>">
                            <span class="focus-input100"></span>
                        </div>
                        
                        <div class="flex-sb-m w-full p-b-48">
                            <div class="contact100-form-checkbox">
                                <input class="input-checkbox100" id="ckb1" type="checkbox" name="remember-me">
                                <label class="label-checkbox100" for="ckb1">Remember me</label>
                            </div>
                            <div>
                                <!--<a href="#" class="txt3">Forgot Password?</a>-->
                            </div>
                        </div>
                        
                        <div class="container-login100-form-btn">
                            <button class="login100-form-btn" style="background-color: #333; border-radius: 2px;">Login</button>
                        </div>
                        
                    </form>
                    
                </div>
            </div>
        </div>
        
        <div id="dropDownSelect1"></div>

        <script src="<?php echo base_url('public/driver_login/') ?>vendor/jquery/jquery-3.2.1.min.js"></script>
        <script src="<?php echo base_url('public/driver_login/') ?>vendor/animsition/js/animsition.min.js"></script>
        <script src="<?php echo base_url('public/driver_login/') ?>vendor/bootstrap/js/popper.js"></script>
        <script src="<?php echo base_url('public/driver_login/') ?>vendor/bootstrap/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url('public/driver_login/') ?>vendor/select2/select2.min.js"></script>
        <script src="<?php echo base_url('public/driver_login/') ?>vendor/daterangepicker/moment.min.js"></script>
        <script src="<?php echo base_url('public/driver_login/') ?>vendor/daterangepicker/daterangepicker.js"></script>
        <script src="<?php echo base_url('public/driver_login/') ?>vendor/countdowntime/countdowntime.js"></script>
        <script src="<?php echo base_url('public/driver_login/') ?>js/main.js"></script>
        
    </body>

</html>

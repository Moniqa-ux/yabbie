<!DOCTYPE html>

<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>Yabbie - Admin Login </title>

        <!-- Favicon -->

        <link rel="shortcut icon" type="image/png" href="">
        <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Arimo:400,700,400italic">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets/login/css/linecons.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets/login/css/font-awesome.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets/login/css/bootstrap.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets/login/css/xenon-core.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets/login/css/xenon-forms.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets/login/css/xenon-components.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets/login/css/xenon-skins.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets/login/css/style.css') ?>">
        
        <script src="<?php echo base_url('public/admin_assets/login/js/jquery-1.11.1.min.js') ?>"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/jquery.dataTables.min.js') ?>"></script>

    </head>
    <body class="page-body login-page login-light" data-gr-c-s-loaded="true">
        <div class="col-sm-4"></div>
        <div class="col-sm-4">
            <div class="loginLogo"><h2>Yabbie</h2><span>Administration Area</span></div>
            <div class="login-container">    
                <div class="row">        
                    <div class="col-sm-12">
                        
                        <form action="<?php echo base_url('Mod/Admin/adminLogin'); ?>" id="Login_form" name="Login_form" role="form" class="login-form" method="post" accept-charset="utf-8">
                            
                            <div class="login-header">
                                <?php if ($this->session->flashdata('error')){ ?>

                                <div id="loginMsg"> 
                                    <div class="alert alert-danger">
                                        <?php echo $this->session->flashdata('error'); ?>                                        
                                    </div>
                                </div>
                                
                                <?php }else{ ?>
                                
                                <div id="loginMsg"> 
                                    <div class="alert alert-info">
                                        Log in to access the admin area!
                                    </div>
                                </div>
                                
                                <?php } ?>
                            </div>

                            <div class="form-group <?php echo (form_error('userName')) ? 'has-error' : ''; ?>">
                                <input type="text" name="userName" id="txt_email" value="<?php echo set_value('userName'); ?>" class="form-control" placeholder="Enter User Name">
                            <?php echo (form_error('userName')) ? '<br>' . form_error('userName', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                      
                            </div>

                            <div class="form-group <?php echo (form_error('password')) ? 'has-error' : ''; ?>">
                                <input type="password" name="password" id="txt_password" value="<?php echo set_value('password'); ?>" class="form-control" placeholder="Enter Password">
                            <?php echo (form_error('password')) ? '<br>' . form_error('password', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                      
                            </div>

                            <div class="form-group">        
                                <button type="submit" id="btn_login" name="btn_login" class="btn btn-primary  btn-block text-left"><i class="fa-lock"></i>Log In</button>
                            </div>
                            
                        </form>          
                        
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Scripts -->
        
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>bootstrap.min.js"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>TweenMax.min.js"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>resizeable.js"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>joinable.js"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>xenon-api.js"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>xenon-toggles.js"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>jquery.validate.min.js"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>toastr.min.js"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>jquery.magnific-popup.js"></script>
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>jquery.treeview.js"></script>

        <!-- JavaScripts initializations and stuff -->
        
        <script src="<?php echo base_url('public/admin_assets/login/js/') ?>xenon-custom.js"></script>


    </body>
    
</html>
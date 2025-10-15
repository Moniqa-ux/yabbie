<?php
//    echo $this->uri->segment(1);
//    echo $this->uri->segment(2);
//    echo $this->uri->segment(3);
//    die();

//echo "<pre>";
//print_r(ucwords($_SESSION['adminData']['user_name']));
//die();

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <!--<meta name="robots" content="noindex, ">-->
        <meta name="robots" content="noindex, noodp, noarchive, noimageindex, nofollow" />
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="description" content="" />
        <meta name="author" content="" />

        <title><?php echo $title; ?></title>
        <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Arimo:400,700,400italic">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets'); ?>/css/fonts/linecons/css/linecons.css">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets'); ?>/css/fonts/fontawesome/css/font-awesome.min.css">
        
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets'); ?>/css/bootstrap.css">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets'); ?>/css/xenon-core.css">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets'); ?>/css/xenon-forms.css">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets'); ?>/css/xenon-components.css">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets'); ?>/css/xenon-skins.css">
        <link rel="stylesheet" href="<?php echo base_url('public/admin_assets'); ?>/css/custom.css">

        
<!--        <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css">-->
        <link rel="stylesheet" href="https://www.jqueryscript.net/demo/Drag-Drop-Menu-Builder-For-Bootstrap/bootstrap-iconpicker/css/bootstrap-iconpicker.min.css">

        <style type="text/css">
            /*body { background-color:#fafafa;}*/
            ol.example li.placeholder:before { position: absolute; }

            .list-group-item > div { margin-bottom: 5px; }
        </style>        
        
        <script src="<?php echo base_url('public/admin_assets'); ?>/js/jquery-1.11.1.min.js"></script>

        <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!--[if lt IE 9]>
                <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
                <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->

        <style type="text/css">

            .sidebar-menu{
                width: 285px;
            }

        </style>

    </head>
    <body class="page-body">

        <div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->

            <!-- Add "fixed" class to make the sidebar fixed always to the browser viewport. -->
            <!-- Adding class "toggle-others" will keep only one menu item open at a time. -->
            <!-- Adding class "collapsed" collapse sidebar root elements and show only icons. -->
            <div class="sidebar-menu toggle-others fixed">

                <div class="sidebar-menu-inner">	

                    <header class="logo-env" style="padding: 20px 25px">

                        <!-- logo -->
                        <div class="logo">

                            <a href="<?php echo base_url('Mod/Admin/dashboard'); ?>" class="logo-expanded" style="font-size: 17px; font-weight: bolder; color: white"> 
                                <i class="fa fa-check-circle"></i> Yabbie Cars
                                <!--DUMPS QUESTIONS-->
                                <!--<img class="img-responsive" src="<?php echo base_url('public/'); ?>admin_assets/images/d logo.png" alt="Logo" />-->
                                <!--<img class="img-responsive" src="<?php // echo base_url('public/');  ?>admin_assets/images/d logo.png" alt="Logo" />-->
                            </a>

                            <a href="<?php echo base_url('Mod/Admin/dashboard'); ?>" class="logo-collapsed" style="font-size: 17px; font-weight: bolder; color: white"> Yabbie Cars
                                <!--<img class="img-responsive" src="<?php echo base_url('public/'); ?>admin_assets/images/d logo.png" alt="Logo" />-->
                                <!--<img class="img-responsive" src="<?php // echo base_url('public/');  ?>admin_assets/images/d logo.png" alt="Logo" />-->
                            </a>

                        </div>

                        <!-- This will toggle the mobile menu and will be visible only on mobile devices -->

                        <div class="mobile-menu-toggle visible-xs">

                            <a href="#" data-toggle="user-info-menu">
                                <i class="fa-bell-o"></i>
                                <span class="badge badge-success">7</span>
                            </a>

                            <a href="#" data-toggle="mobile-menu">
                                <i class="fa-bars"></i>
                            </a>

                        </div>

                    </header>



                    <ul id="main-menu" class="main-menu" style="line-height: 5px;">

                        <!-- add class "multiple-expanded" to allow multiple submenus to open -->
                        <!-- class "auto-inherit-active-class" will automatically add "active" class for parent elements who are marked already with class "active" -->

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Admin" && $this->uri->segment(3) == "dashboard") ? 'class="active"' : '' ?>>
                            <a href="<?php echo base_url('Mod/Admin/dashboard'); ?>"><i class="fa fa-dashboard"></i><span class="title">Dashboard</span></a>
                        </li>

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Settings" && $this->uri->segment(3) == "index" || $this->uri->segment(3) == "submit") ? 'class="active"' : '' ?>>
                            <a href="<?php echo base_url('Mod/Settings/index'); ?>"><i class="fa fa-gear fa-spin"></i><span class="title">Site Settings</span></a>
                        </li>

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Companies") ? 'class="opened active"' : '' ?>>

                            <a href="#"><i class="fa fa-building"></i><span class="title">Companies</span></a>

                            <ul>

                                <li <?php echo ($this->uri->segment(2) == "Companies" && $this->uri->segment(3) == "add" || $this->uri->segment(3) == "create") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Companies/add'); ?>"><span class="title">Add Company</span></a>
                                </li>

                                <li <?php echo ($this->uri->segment(2) == "Companies" && $this->uri->segment(3) == "manage" || $this->uri->segment(3) == "edit" || $this->uri->segment(3) == "update" || $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Companies/manage'); ?>"><span class="title">Manage Companies</span></a>
                                </li>

                            </ul>

                        </li>

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Categories") ? 'class="opened active"' : '' ?>>

                            <a href="#"><i class="fa fa-list"></i><span class="title">Categories</span></a>

                            <ul>

                                <li <?php echo ($this->uri->segment(2) == "Categories" && $this->uri->segment(3) == "add" || $this->uri->segment(3) == "create") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Categories/add'); ?>"><span class="title">Add Category</span></a>
                                </li>

                                <li <?php echo ($this->uri->segment(2) == "Categories" && $this->uri->segment(3) == "manage" || $this->uri->segment(3) == "edit" || $this->uri->segment(3) == "update" || $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Categories/manage'); ?>"><span class="title">Manage Categories</span></a>
                                </li>

                            </ul>

                        </li>

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "SubCategories") ? 'class="opened active"' : '' ?>>

                            <a href="#"><i class="fa fa-list-ul"></i><span class="title">Sub Categories</span></a>

                            <ul>

                                <li <?php echo ($this->uri->segment(2) == "SubCategories" && $this->uri->segment(3) == "add" || $this->uri->segment(3) == "create") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/SubCategories/add'); ?>"><span class="title">Add Sub Category</span></a>
                                </li>

                                <li <?php echo ($this->uri->segment(2) == "SubCategories" && $this->uri->segment(3) == "manage" || $this->uri->segment(3) == "edit" || $this->uri->segment(3) == "update" || $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/SubCategories/manage'); ?>"><span class="title">Manage Sub Categories</span></a>
                                </li>

                            </ul>

                        </li>

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Page") ? 'class="opened active"' : '' ?>>
                            <a href="#"><i class="fa fa-files-o"></i><span class="title">Pages</span></a>
                            <ul>

                                <li <?php echo ($this->uri->segment(2) == "Page" && $this->uri->segment(3) == "add" || $this->uri->segment(3) == "create") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Page/add'); ?>"><i class="entypo-flow-parallel"></i><span class="title">Add Page</span></a>
                                </li>

                                <li <?php echo ($this->uri->segment(2) == "Page" && $this->uri->segment(3) == "manage" || $this->uri->segment(3) == "edit" || $this->uri->segment(3) == "update" || $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Page/manage'); ?>"><i class="entypo-flow-parallel"></i><span class="title">Manage Pages</span></a>
                                </li>

                            </ul>
                        </li>

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Post") ? 'class="opened active"' : '' ?>>

                            <a href="#"><i class="fa fa-thumb-tack"></i><span class="title">Posts</span></a>

                            <ul>

                                <li <?php echo ($this->uri->segment(2) == "Post" && $this->uri->segment(3) == "add" || $this->uri->segment(3) == "create") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Post/add'); ?>"><span class="title">Add Post</span></a>
                                </li>

                                <li <?php echo ($this->uri->segment(2) == "Post" && $this->uri->segment(3) == "manage" || $this->uri->segment(3) == "edit" || $this->uri->segment(3) == "update" || $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Post/manage'); ?>"><span class="title">Manage Post</span></a>
                                </li>

                            </ul>

                        </li>                        
                        
                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Services") ? 'class="opened active"' : '' ?>>

                            <a href="#"><i class="fa  fa-life-ring"></i><span class="title">Services</span></a>

                            <ul>

                                <li <?php echo ($this->uri->segment(2) == "Services" && $this->uri->segment(3) == "add" || $this->uri->segment(3) == "create") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Services/add'); ?>"><span class="title">Add Service</span></a>
                                </li>

                                <li <?php echo ($this->uri->segment(2) == "Services" && $this->uri->segment(3) == "manage" || $this->uri->segment(3) == "edit" || $this->uri->segment(3) == "update" || $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Services/manage'); ?>"><span class="title">Manage Services</span></a>
                                </li>

                            </ul>

                        </li>                        
                        
                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Packages") ? 'class="opened active"' : '' ?>>

                            <a href="#"><i class="fa fa-location-arrow"></i><span class="title">Packages</span></a>

                            <ul>

                                <li <?php echo ($this->uri->segment(2) == "Packages" && $this->uri->segment(3) == "add" || $this->uri->segment(3) == "create") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Packages/add'); ?>"><span class="title">Add Package</span></a>
                                </li>

                                <li <?php echo ($this->uri->segment(2) == "Packages" && $this->uri->segment(3) == "manage" || $this->uri->segment(3) == "edit" || $this->uri->segment(3) == "update" || $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Packages/manage'); ?>"><span class="title">Manage Packages</span></a>
                                </li>

                                <li <?php echo $this->uri->segment(3) == "compare_packages" ? 'class="active"' : '' ?>>
                                    <a href="<?php echo base_url('Mod/Packages/compare_packages'); ?>"><i class="fa fa-check-circle-o"></i><span class="title">Compare Packages</span></a>
                                </li>
                                
                            </ul>

                        </li>                        
                        
                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Menu" ) ? 'class="opened active"' : '' ?>>
                            <a href="#"><i class="linecons-desktop"></i><span class="title">Layouts</span></a>

                            <ul>
                                <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Menu") ? 'class="opened active"' : '' ?>>
                                    <a href="#"><i class="entypo-flow-line"></i><span class="title">Menus</span></a>
                                    <ul>

                                        <li <?php echo ($this->uri->segment(2) == "Menu" && $this->uri->segment(3) == "add" || $this->uri->segment(3) == "create") ? 'class="active"' : '' ?>>
                                            <a href="<?php echo base_url('Mod/Menu/add'); ?>"><i class="entypo-flow-parallel"></i><span class="title">Add Menu</span></a>
                                        </li>

                                        <li <?php echo ($this->uri->segment(2) == "Menu" && $this->uri->segment(3) == "manage" || $this->uri->segment(3) == "edit" || $this->uri->segment(3) == "update" || $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                                            <a href="<?php echo base_url('Mod/Menu/manage'); ?>"><i class="entypo-flow-parallel"></i><span class="title">Manage Menus</span></a>
                                        </li>

                                    </ul>
                                </li>
                            </ul>

                        </li>

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Drivers" && $this->uri->segment(3) == "manage" || $this->uri->segment(2) == "Drivers" && $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                            <a href="<?php echo base_url('Mod/Drivers/manage'); ?>"><i class="fa fa-user-o"></i><span class="title">Drivers</span></a>
                        </li>

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "DriverApplications" && $this->uri->segment(3) == "manage" || $this->uri->segment(2) == "DriverApplications" && $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                            <a href="<?php echo base_url('Mod/DriverApplications/manage'); ?>"><i class="fa fa-check-circle-o"></i><span class="title">Driver Applications</span></a>
                        </li>

                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "PriceMatchBookings" || $this->uri->segment(2) == "PriceMatchBookings" && $this->uri->segment(3) == "manage" || $this->uri->segment(2) == "PriceMatchBookings" && $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                            <a href="<?php echo base_url('Mod/PriceMatchBookings/manage'); ?>"><i class="linecons-mail"></i><span class="title">Price Match Bookings Inq</span></a>
                        </li>
                        
                        <li <?php echo ($this->uri->segment(1) == "Mod" && $this->uri->segment(2) == "Inquiries" || $this->uri->segment(2) == "Inquiries" && $this->uri->segment(3) == "manage" || $this->uri->segment(2) == "Inquiries" && $this->uri->segment(3) == "view") ? 'class="active"' : '' ?>>
                            <a href="<?php echo base_url('Mod/Inquiries/manage'); ?>"><i class="linecons-mail"></i><span class="title">Inquiries</span></a>
                        </li>


                    </ul>

                </div>

            </div>


            <div class="main-content">

                <!-- User Info, Notifications and Menu Bar -->
                <nav class="navbar user-info-navbar" role="navigation">

                    <!-- Left links for user info navbar -->
                    <ul class="user-info-menu left-links list-inline list-unstyled">

                        <!--                        <li class="hidden-sm hidden-xs">
                                                    <a href="#" data-toggle="sidebar">
                                                        <i class="fa-bars"></i>
                                                    </a>
                                                </li>-->

                        <li class="dropdown hover-line" style="margin-left: 28px">

                            <a href="#" data-toggle="dropdown">
                                <i class="fa-bell-o"></i>
                                <span class="badge badge-purple">7</span>
                            </a>

                            <ul class="dropdown-menu notifications">
                                <li class="top">
                                    <p class="small">
                                        <a href="#" class="pull-right">Mark all Read</a>
                                        You have <strong>3</strong> new notifications.
                                    </p>
                                </li>

                                <li>
                                    <ul class="dropdown-menu-list list-unstyled ps-scrollbar">
                                        <li class="active notification-success">
                                            <a href="#">
                                                <i class="fa-user"></i>

                                                <span class="line">
                                                    <strong>New user registered</strong>
                                                </span>

                                                <span class="line small time">
                                                    30 seconds ago
                                                </span>
                                            </a>
                                        </li>

                                        <li class="active notification-secondary">
                                            <a href="#">
                                                <i class="fa-lock"></i>

                                                <span class="line">
                                                    <strong>Privacy settings have been changed</strong>
                                                </span>

                                                <span class="line small time">
                                                    3 hours ago
                                                </span>
                                            </a>
                                        </li>

                                        <li class="notification-primary">
                                            <a href="#">
                                                <i class="fa-thumbs-up"></i>

                                                <span class="line">
                                                    <strong>Someone special liked this</strong>
                                                </span>

                                                <span class="line small time">
                                                    2 minutes ago
                                                </span>
                                            </a>
                                        </li>

                                        <li class="notification-danger">
                                            <a href="#">
                                                <i class="fa-calendar"></i>

                                                <span class="line">
                                                    John cancelled the event
                                                </span>

                                                <span class="line small time">
                                                    9 hours ago
                                                </span>
                                            </a>
                                        </li>

                                        <li class="notification-info">
                                            <a href="#">
                                                <i class="fa-database"></i>

                                                <span class="line">
                                                    The server is status is stable
                                                </span>

                                                <span class="line small time">
                                                    yesterday at 10:30am
                                                </span>
                                            </a>
                                        </li>

                                        <li class="notification-warning">
                                            <a href="#">
                                                <i class="fa-envelope-o"></i>

                                                <span class="line">
                                                    New comments waiting approval
                                                </span>

                                                <span class="line small time">
                                                    last week
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="external">
                                    <a href="#">
                                        <span>View all notifications</span>
                                        <i class="fa-link-ext"></i>
                                    </a>
                                </li>

                            </ul>
                        </li>

                    </ul>


                    <!-- Right links for user info navbar -->
                    <ul class="user-info-menu right-links list-inline list-unstyled">

                        <li class="search-form"> 

                            <form method="get" action="">

                                <input type="text" name="s" class="form-control search-field" placeholder="Type to search..." />

                                <button type="submit" class="btn btn-link">
                                    <i class="linecons-search"></i>
                                </button>

                            </form>

                        </li>

                        <li class="dropdown user-profile">
                            <a href="#" data-toggle="dropdown">
                                <img src="<?php echo base_url('public/admin_assets'); ?>/images/user-4.png" alt="user-image" class="img-circle img-inline userpic-32" width="28" />
                                <span>
                                    <?php echo ($_SESSION['adminData']['user_name']) ? ucwords($_SESSION['adminData']['user_name']) : "Administrator" ?>
                                    <i class="fa-angle-down"></i>
                                </span>
                            </a>

                            <ul class="dropdown-menu user-profile-menu list-unstyled">
                                <li>
                                    <a href="<?php echo base_url('Mod/Post/add'); ?>" target="_blank"><i class="fa-edit"></i>New Post</a>
                                </li>

<!--                                <li>
                                    <a href="<?php // echo base_url('Mod/Settings/index'); ?>" target="_blank"><i class="fa-wrench"></i>Settings</a>
                                </li>-->

                                <li>
                                    <a href="#profile"><i class="fa-user"></i>Profile</a>
                                </li>
                                
                                <li>
                                    <a target="_blank" href="<?php echo base_url() ?>"><i class="fa fa-paper-plane-o"></i>Visit Site</a>
                                </li>

                                <!--                                <li>
                                                                    <a href="#help"><i class="fa-info"></i>Help</a>
                                                                </li>-->

                                <li class="last">
                                    <a href="<?php echo base_url('Mod/Admin/logout'); ?>"><i class="fa-lock"></i>Logout</a>
                                </li>

                            </ul>

                        </li>

                        <!--                    <li>
                                                <a href="#" data-toggle="chat">
                                                    <i class="fa-comments-o"></i>
                                                </a>
                                            </li>-->

                    </ul>

                </nav>

<style>
    .overflowTest {
        /*background: #4CAF50;*/
        color: black;
        /*padding: 15px;*/
        width: 100%;
        height: 200px;
        overflow: scroll;
        /*border: 1px solid #ccc;*/
    }    

</style>

<?php // echo "<pre>"; print_r($menuData->menu_items); die(); ?>
<?php // print_r($_POST['topMenuItem']); die(); ?>
<?php // print_r($selectedOrder); die(); ?>
<?php 

    $menu_items = ($this->input->post('menu_item')) ? json_decode($this->input->post('menu_item'), TRUE) : json_decode($menuData->menu_items, TRUE);
//    echo "<pre>"; print_r($menu_items); die(); 
    
?>

<?php $CI = & get_instance(); ?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">Edit Menu</h1>
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">

            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>

            <li>
                <a href="#">Layouts</a>
            </li>

            <li>
                <a href="#">Menus</a>
            </li>

            <li class="active">
                <strong>Edit Menu</strong>
            </li>

        </ol>

    </div>

</div>

<div class="row">

    <div class="col-sm-5">

        <div class="panel-group" id="accordion">

            <div class="panel panel-default">

                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse1">Pages</a>
                    </h4>
                </div>

                <div id="collapse1" class="panel-collapse collapse in">
                    <div class="panel-body">

                        <form id="search_ckh_pages" class="form-horizontal" style="margin-left: 27px">
                        
                        
                            <div class="form-group">                                
                                <div class="col-sm-11">
                                    <input type="text" class="form-control" id="search_Page" name="searchPage" placeholder="Search For Page">                                    
                                </div>
                            </div>

                            <div class="form-group-separator"></div>                            
                            
                            
                        </form>                            
                        
                        <form id="frmEdit" class="form-horizontal" style="margin-left: 27px">

                            <div class="form-group overflowTest">

                                <?php foreach ($pages as $page): ?>
                                    <div class="col-sm-12">
                                        <input type="checkbox" data-icon="icon" data-idname="page_id" data-id="<?php echo $page->page_id ?>" data-href="<?php echo base_url() . $page->page_slug ?>" id="mnu_<?php echo $page->page_slug ?>" value="<?php echo $page->page_name ?>" name="mnu_<?php echo $page->page_slug ?>"> <?php echo $page->page_name ?>
                                    </div>
                                        
                                        <?php
                                        
                                            $sub_pages_sql = "SELECT * FROM `pages` WHERE parent_page in ($page->page_id) order by page_name asc";
                                            $sub_pages = $this->db->query($sub_pages_sql)->result();
                                            if($sub_pages):
                                                foreach ($sub_pages as $sub_page): ?>      
                                                <div class="col-sm-12" style="margin-left: 20px;">
                                                    <input type="checkbox" data-icon="icon" data-idname="page_id" data-id="<?php echo $sub_page->page_id ?>" data-href="<?php echo base_url() . $sub_page->page_slug ?>" id="mnu_<?php echo $sub_page->page_slug ?>" value="<?php echo $sub_page->page_name ?>" name="mnu_<?php echo $sub_page->page_slug ?>"> <?php echo $sub_page->page_name ?>
                                                </div>    
                                        <?php
                                                endforeach;
                                            endif;
                                        ?>
                                        

                                <?php endforeach; ?>

                            </div>

                            <div class="form-group-separator"></div>                            

                            <div class="col-md-12">
                                <div class="form-group">                                
                                    <button type="button" id="Select-All-Pages" class="btn btn-primary">Select All Pages</button>
                                    <button type="button" id="deSelect-All-Pages" style="display: none" class="btn btn-primary">DeSelect All Pages</button>
                                    <button type="button" id="btnAdd" class="btn btn-success"><i class="fa fa-plus"></i> Add Page</button>
                                </div>
                            </div>

                        </form>                        

                    </div>
                </div>
            </div>

            <div class="panel panel-default">
                
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse2">Posts</a>
                    </h4>
                </div>
                
                <div id="collapse2" class="panel-collapse collapse">
                    <div class="panel-body">

                        <form id="search_ckh_posts" class="form-horizontal" style="margin-left: 27px">
                        
                            <div class="form-group">                                
                                <div class="col-sm-11">
                                    <input type="text" class="form-control" id="search_Posts" name="searchPosts" placeholder="Search For Posts">                                    
                                </div>
                            </div>

                            <div class="form-group-separator"></div>                            
                            
                        </form>                            
                        
                        <form id="frmEdit1" class="form-horizontal" style="margin-left: 27px">

                            <div class="form-group overflowTest">

                                <?php foreach ($posts as $post): ?>
                                    <div class="col-sm-12">
                                        <input type="checkbox" data-icon="icon" data-idname="post_id" data-id="<?php echo $post->post_id ?>" data-href="<?php echo base_url() . $post->post_slug ?>" id="mnu_<?php echo $post->post_slug ?>" value="<?php echo $post->post_title ?>" name="mnu_<?php echo $post->post_slug ?>"> <?php echo $post->post_title ?>
                                    </div>
                                <?php endforeach; ?>

                            </div>

                            <div class="col-md-12">
                                <div class="form-group">                                
                                    <button type="button" id="Select-All-Posts" class="btn btn-primary">Select All Posts</button>
                                    <button type="button" id="deSelect-All-Posts" style="display: none" class="btn btn-primary">DeSelect All Posts</button>
                                    <button type="button" id="AddPosts" class="btn btn-success"><i class="fa fa-plus"></i> Add Posts</button>
                                </div>
                            </div>
                            
                        </form>    

                    </div>
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse3">Categories</a>
                    </h4>
                </div>

                <div id="collapse3" class="panel-collapse collapse">
                    <div class="panel-body">

                        <form id="search_ckh_Categories" class="form-horizontal" style="margin-left: 27px">
                        
                            <div class="form-group">                                
                                <div class="col-sm-11">
                                    <input type="text" class="form-control" id="search_Categories" name="searchCategories" placeholder="Search For Categories">                                    
                                </div>
                            </div>

                            <div class="form-group-separator"></div>                            
                            
                        </form>                              
                        
                        <form id="frmEdit2" class="form-horizontal" style="margin-left: 27px">

                            <div class="form-group overflowTest">

                                <?php foreach ($categories as $category): ?>
                                    <div class="col-sm-12">
                                        <input type="checkbox" data-icon="icon" data-idname="category_id" data-id="<?php echo $category->category_id ?>" data-href="<?php echo base_url() . $category->category_slug ?>" id="mnu_<?php echo $category->category_slug ?>" value="<?php echo $category->category_name ?>" name="mnu_<?php echo $category->category_slug ?>"> <?php echo $category->category_name ?>
                                    </div>
                                        <?php
                                        
                                            $sub_categories_sql = "SELECT * FROM `sub_categories` WHERE category_id in ($category->category_id) order by sub_category_name asc";
                                            $sub_categories     = $this->db->query($sub_categories_sql)->result();
                                            if($sub_categories):
                                                foreach ($sub_categories as $sub_category): ?>      
                                                <div class="col-md-12" style="margin-left: 20px;">
                                                    <input type="checkbox" data-icon="icon" data-idname="sub_category_id" data-id="<?php echo $sub_category->sub_category_id ?>" data-href="<?php echo base_url() . $sub_category->sub_category_slug ?>" id="mnu_<?php echo $sub_category->sub_category_slug ?>" value="<?php echo $sub_category->sub_category_name ?>" name="mnu_<?php echo $sub_category->sub_category_slug ?>"> <?php echo $sub_category->sub_category_name ?>
                                                </div>    
                                        <?php
                                                endforeach;
                                            endif;
                                        ?>
                                        

                                <?php endforeach; ?>

                            </div>

                            <div class="col-md-12">
                                <div class="form-group">                                
                                    <button type="button" id="Select-All-Categories" class="btn btn-primary">Select All Categories</button>
                                    <button type="button" id="deSelect-All-Categories" style="display: none" class="btn btn-primary">DeSelect All Categories</button>
                                    <button type="button" id="AddCategories" class="btn btn-success"><i class="fa fa-plus"></i> Add Categories</button>
                                </div>
                            </div>

                        </form>                           

                    </div>
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse6">Services</a>
                    </h4>
                </div>

                <div id="collapse6" class="panel-collapse collapse">
                    <div class="panel-body">

                        <form id="search_ckh_Services" class="form-horizontal" style="margin-left: 27px">
                        
                            <div class="form-group">                                
                                <div class="col-sm-11">
                                    <input type="text" class="form-control" id="search_Services" name="searchServices" placeholder="Search For Services">                                    
                                </div>
                            </div>

                            <div class="form-group-separator"></div>                            
                            
                        </form>                              
                        
                        <form id="frmEdit4" class="form-horizontal" style="margin-left: 27px">

                            <div class="form-group overflowTest">

                                <?php foreach ($services as $service): ?>
                                    <div class="col-sm-12">
                                        <input type="checkbox" 
                                               data-icon="icon" 
                                               data-idname="service_id" 
                                               data-id="<?php echo $service->service_id ?>" 
                                               data-href="<?php echo base_url() . $service->service_slug ?>" 
                                               id="mnu_<?php echo $service->service_slug ?>" 
                                               value="<?php echo $service->service_name ?>" 
                                               name="mnu_<?php echo $service->service_slug ?>"> 
                                                   <?php echo $service->service_name ?>
                                    </div>
                                <?php endforeach; ?>

                            </div>

                            <div class="col-md-12">
                                <div class="form-group">                                
                                    <button type="button" id="Select-All-Services" class="btn btn-primary">Select All Services</button>
                                    <button type="button" id="deSelect-All-Services" style="display: none" class="btn btn-primary">DeSelect All Services</button>
                                    <button type="button" id="AddServices" class="btn btn-success"><i class="fa fa-plus"></i> Add Services</button>
                                </div>
                            </div>

                        </form>                           

                    </div>
                </div>
            </div>
            
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse5">Packages</a>
                    </h4>
                </div>

                <div id="collapse5" class="panel-collapse collapse">
                    <div class="panel-body">

                        <form id="search_ckh_Packages" class="form-horizontal" style="margin-left: 27px">
                        
                            <div class="form-group">                                
                                <div class="col-sm-11">
                                    <input type="text" class="form-control" id="search_Packages" name="searchPackages" placeholder="Search For Packages">                                    
                                </div>
                            </div>

                            <div class="form-group-separator"></div>                            
                            
                        </form>                              
                        
                        <form id="frmEdit3" class="form-horizontal" style="margin-left: 27px">

                            <div class="form-group overflowTest">

                                <?php foreach ($packages as $package): ?>
                                    <div class="col-sm-12">
                                        <input type="checkbox" 
                                               data-icon="icon"
                                               data-idname="package_id" 
                                               data-id="<?php echo $package->package_id ?>" 
                                               data-href="<?php echo base_url() . $package->package_slug ?>" 
                                               id="mnu_<?php echo $package->package_slug ?>" 
                                               value="<?php echo $package->package_name ?>" 
                                               name="mnu_<?php echo $package->package_slug ?>"> 
                                                   <?php echo $package->package_name ?>
                                    </div>
                                <?php endforeach; ?>

                            </div>

                            <div class="col-md-12">
                                <div class="form-group">                                
                                    <button type="button" id="Select-All-Packages" class="btn btn-primary">Select All Packages</button>
                                    <button type="button" id="deSelect-All-Packages" style="display: none" class="btn btn-primary">DeSelect All Packages</button>
                                    <button type="button" id="AddPackages" class="btn btn-success"><i class="fa fa-plus"></i> Add Packages</button>
                                </div>
                            </div>

                        </form>                           

                    </div>
                </div>
            </div>            
            
            <div class="panel panel-default">

                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse4">Custom Links</a>
                    </h4>
                </div>

                <div id="collapse4" class="panel-collapse collapse">
                    <div class="panel-body">

                        <form id="frmEdit3" class="form-horizontal" style="margin-left: 27px">

                            <div class="form-group">
                                <label class="col-sm-3 control-label" style="text-align: left;"><strong>Display Text</strong></label>

                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="display_text" id="display_text" placeholder="Enter Display Text">
                                </div>

                            </div>

                            <div class="form-group-separator"></div>                            

                            <div class="form-group">
                                <label class="col-sm-3 control-label" style="text-align: left;"><strong>Icon</strong></label>

                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="Icon" id="Icon" placeholder="Enter Icon">
                                </div>

                            </div>

                            <div class="form-group-separator"></div>                            

                            <div class="form-group">
                                <label class="col-sm-3 control-label" style="text-align: left;"><strong>Link</strong></label>

                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="link" id="link" placeholder="Enter Link">
                                </div>

                            </div>

                            <div class="form-group-separator"></div>
                            
                                <input type="hidden" data-icon="icon" data-idname="Custom_link" data-id="0" data-href="" id="mnu_custom_link" value="" name="mnu_custom_link">
                                <button type="button" id="AddCustom" class="btn btn-success"><i class="fa fa-plus"></i> Add Custom Link</button>
                                
                        </form>                           

                    </div>
                </div>
            </div>

        </div>         


    </div>
    
    <div class="col-sm-7">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Edit Menu</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Menu/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Menus</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <span class="help-block" style="color: #cc3f44">Fields with * are required.</span>                
                <br>
                <form action="<?php echo base_url('Mod/Menu/update') ?>" method="post" enctype="multipart/form-data" class="form-horizontal">

                    <div class="form-group <?php echo (form_error('company')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Company <span style="color: red;" > * </span></label>

                        <div class="col-sm-6" style="">

                            <select class="form-control" name="company" id="company_id">
                                <option value="">Select Company</option>
                                <?php foreach ($companies as $company): ?>
                                    <option <?php echo $CI->checkSelected('company', @$menuData->company_id, $data = @$company->id ) ?> value="<?php echo $company->id ?>"><?php echo $company->company_name ?></option>
                                <?php endforeach; ?>
                            </select>
                            
                            <input type="hidden" name="menuID" value="<?php echo ($menuData->menu_id) ? base64_encode($menuData->menu_id) : ''; ?>">                            
                            
                            <?php echo (form_error('company')) ? '<br>' . form_error('company', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                  

                        </div>
                    </div>

                    <div class="form-group-separator"></div>


                    <div class="form-group <?php echo (form_error('menuName')) ? 'has-error' : ''; ?> ">

                        <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Menu Name <span style="color: red;" > * </span></label>

                        <div class="col-sm-6">
                            <input type="text" class="form-control" placeholder="Enter Menu Name" name="menuName" value="<?php echo (set_value('menuName') || $CI->CheckEmpty('menuName')) ? (set_value('menuName')) : @$menuData->menu_name; ?>">
                            <?php echo (form_error('menuName')) ? '<br>' . form_error('menuName', "<b class='text-danger'>", '</b>') : ''; ?>                              
                        </div>

                    </div>

                    <div class="form-group-separator"></div>

                    <div class="form-group <?php echo (form_error('menu_display_position')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Menu Display Position <span style="color: red;" > * </span></label>

                        <div class="col-sm-6" style="">

                            <select class="form-control" name="menu_display_position">
                                <option <?php form_error('menu_display_position') ? $_POST['menu_display_position'] = 2 . 'selected' : ''; ?> value="">Select Menu Display Position</option>
                                <option <?php echo $CI->checkSelected('menu_display_position', @$menuData->menu_display_position, $data = "Top Header Menu" ) ?> value="Top Header Menu">Top Header Menu</option>                                
                                <option <?php echo $CI->checkSelected('menu_display_position', @$menuData->menu_display_position, $data = "Header Menu" ) ?> value="Header Menu">Header Menu</option>                                
                                <option <?php echo $CI->checkSelected('menu_display_position', @$menuData->menu_display_position, $data = "Footer Menu" ) ?> value="Footer Menu">Footer Menu</option>                                
                            </select>

                            <?php echo (form_error('menu_display_position')) ? '<br>' . form_error('menu_display_position', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                  
                        </div>

                    </div>

                    <div class="form-group-separator"></div>                    
                    
                    
                    <div class="form-group <?php echo (form_error('menuItemName')) ? 'has-error' : ''; ?> ">

                        <div class="col-sm-12 control-label" style="text-align: left" for="field-3"><h2 style="color: black; margin-top: 0px; margin-bottom: 25px; text-decoration: underline"> Menu Items </h2></div>

                        <hr>
                        
                        <div class="col-sm-12">

                            <div id="cont">
                                <ul id="myList" class="sortableLists list-group">
                                    
                                    <?php if ($menu_items): ?>
                                        <?php foreach($menu_items as $key => $menu_item): ?>
                                    
<?php

    $idname = array_keys($menu_item); 

    if (in_array('children', $idname)){
        
        foreach ($idname as $k => $idn){
            
            if ($idn == "children"){
                unset($idname[$k]);
            }
            
        }
        
    }
    
    sort($idname);    

    $data_array = array('page_id', 'sub_category_id', 'category_id', 'post_id', 'custom_link', 'package_id', 'service_id');
    $id_name = "";
    
    if (in_array($idname[0], $data_array)){
        $id_name = $idname[0];
    }
    
    elseif (in_array($idname[1], $data_array)){
        $id_name = $idname[1];
    }
    
    elseif (in_array($idname[2], $data_array)){
        $id_name = $idname[2];
    }
    
    elseif (in_array($idname[3], $data_array)){
        $id_name = $idname[3];
    }else{
        $id_name = "";        
    }

//    echo "<pre>";print_r($menu_item['children']);    die();
    
?>

                                    
                                            <li class="list-group-item" data-icon="" data-<?php echo $id_name;?>="<?php echo $menu_item[$id_name] ?>" data-menuname="<?php echo $menu_item['menuname'] ?>" data-href="<?php echo $menu_item['href'] ?>">
                                                
                                                <div><span class="txt"><?php echo $menu_item['menuname'] ?></span>
                                                    <div class="btn-group pull-right"> 
                                                        <a href="#" class="btn btn-default btn-xs btnEdit">Edit</a> 
                                                        <a href="#" class="btn btn-danger btn-xs btnRemove">X</a> 
                                                    </div>
                                                </div>
 
                                                <?php 
                                                    if (isset($menu_item['children'])):
                                                            foreach ($menu_item['children'] as $subItems):

                                                                $idname = array_keys($subItems);

                                                                if (in_array('children', $idname)) {

                                                                    foreach ($idname as $k => $idn) {

                                                                        if ($idn == "children") {
                                                                            unset($idname[$k]);
                                                                        }
                                                                    }
                                                                }

                                                                sort($idname);

                                                                $data_array = array('page_id', 'sub_category_id', 'category_id', 'post_id', 'custom_link', 'package_id', 'service_id');
                                                                $id_name = "";

                                                                if (in_array($idname[0], $data_array)) {
                                                                    $id_name = $idname[0];
                                                                } elseif (in_array($idname[1], $data_array)) {
                                                                    $id_name = $idname[1];
                                                                } elseif (in_array($idname[2], $data_array)) {
                                                                    $id_name = $idname[2];
                                                                } elseif (in_array($idname[3], $data_array)) {
                                                                    $id_name = $idname[3];
                                                                } else {
                                                                    $id_name = "";
                                                                }
                                                                
                                                                ?>
                                                
                                                
                                                <ul>
                                                    <li class="list-group-item" data-icon="" data-<?php echo $id_name;?>="<?php echo $subItems[$id_name] ?>" data-menuname="<?php echo $subItems['menuname'] ?>" data-href="<?php echo $subItems['href'] ?>">
                                                        <div> <span class="txt"><?php echo $subItems['menuname'] ?></span>
                                                            <div class="btn-group pull-right"> 
                                                                <a href="#" class="btn btn-default btn-xs btnEdit">Edit</a> 
                                                                <a href="#" class="btn btn-danger btn-xs btnRemove">X</a> 
                                                            </div>
                                                        </div>

                                                <?php 
                                                    if (isset($subItems['children'])):
                                                            foreach ($subItems['children'] as $subsubItems):

                                                                $idname = array_keys($subsubItems);

                                                                if (in_array('children', $idname)) {

                                                                    foreach ($idname as $k => $idn) {

                                                                        if ($idn == "children") {
                                                                            unset($idname[$k]);
                                                                        }
                                                                    }
                                                                }

                                                                sort($idname);

                                                                $data_array = array('page_id', 'sub_category_id', 'category_id', 'post_id', 'custom_link', 'package_id', 'service_id');
                                                                $id_name = "";

                                                                if (in_array($idname[0], $data_array)) {
                                                                    $id_name = $idname[0];
                                                                } elseif (in_array($idname[1], $data_array)) {
                                                                    $id_name = $idname[1];
                                                                } elseif (in_array($idname[2], $data_array)) {
                                                                    $id_name = $idname[2];
                                                                } elseif (in_array($idname[3], $data_array)) {
                                                                    $id_name = $idname[3];
                                                                } else {
                                                                    $id_name = "";
                                                                }
                                                                
                                                                ?>

                                                        

                                                <ul>
                                                    <li class="list-group-item" data-icon="" data-<?php echo $id_name;?>="<?php echo $subsubItems[$id_name] ?>" data-menuname="<?php echo $subsubItems['menuname'] ?>" data-href="<?php echo $subsubItems['href'] ?>">
                                                        <div><span class="txt"><?php echo $subsubItems['menuname'] ?></span>
                                                            <div class="btn-group pull-right"> 
                                                                <a href="#" class="btn btn-default btn-xs btnEdit">Edit</a> 
                                                                <a href="#" class="btn btn-danger btn-xs btnRemove">X</a> 
                                                            </div>
                                                        </div>
                                                    </li>   
                                                </ul>

                                                <?php 
                                                    endforeach; 
                                                    endif; 
                                                ?>
                                                    
                                                    </li>                                                       
                                                </ul>                                               
                                                
                                                <?php 
                                                    endforeach; 
                                                    endif; 
                                                ?>
                                                
                                            </li>
                                            
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </ul>
                                
                                
                            </div>

                        </div>

                    </div>

                    <textarea style="display: none" id="out" class="form-control" cols="50" rows="10" name="menu_item"><?php ($this->input->post('menu_item')) ? json_decode($this->input->post('menu_item')) : json_decode(@$menuData->menu_items, TRUE); ?></textarea>  
                    
                    <div class="form-group-separator"></div>                    

                    <div class="form-group <?php echo (form_error('status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Menu Status<span style="color: red;" > * </span></label>

                        <div class="col-sm-6" style="">

                            <select class="form-control" name="status">
                                <option <?php form_error('status') ? $_POST['status'] = 2 . 'selected' : ''; ?> value="">Select Page Status</option>
                                <option <?php echo $CI->checkSelected('status', @$menuData->menu_status, $data = 1 ) ?> value="1">Active</option>                                
                                <option <?php echo $CI->checkSelected('status', @$menuData->menu_status, $data = 0 ) ?> value="0">In-Active</option>
                            </select>

                            <?php echo (form_error('status')) ? '<br>' . form_error('status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                  

                        </div>
                    </div>

                    <div class="form-group-separator"></div>                    

                    <div class="form-group">

                        <div class="col-sm-6" style="margin-left: 17%">
                            <button type="submit" id="btnOut" class="btn btn-single btn-blue">Edit Menu</button>
                        </div>

                    </div>


                </form>

            </div>
        </div>

    </div>
</div>

<script type="text/javascript">

    $(document).ready(function () {

        //////////////////// Pages //////////////////
        //select all checkboxes
        
        $("#Select-All-Pages").click(function () {  //"select all" change 
            $("#frmEdit input:checkbox:visible").prop("checked", true);
            $("#Select-All-Pages").hide();
            $("#deSelect-All-Pages").show();
        });

        $("#deSelect-All-Pages").click(function () {  //"select all" change 
            $("#frmEdit input:checkbox:visible:checked").attr("checked", false);
            $("#Select-All-Pages").show();
            $("#deSelect-All-Pages").hide();
        });

        $('#search_ckh_pages #search_Page').keyup(function() {
            
            var value = $(this).val();
            var exp = new RegExp('^' + value, 'i');

            $("#frmEdit input[type='checkbox']").each(function() {
                var isMatch = exp.test($(this).val());
                $(this).parent().toggle(isMatch);
            });
            
        });

        //////////////////// Posts //////////////////
        //select all checkboxes
        
        $("#Select-All-Posts").click(function () {  //"select all" change 
            $("#frmEdit1 input:checkbox:visible").prop("checked", true);
            $("#Select-All-Posts").hide();
            $("#deSelect-All-Posts").show();
        });

        $("#deSelect-All-Posts").click(function () {  //"select all" change 
            $("#frmEdit1 input:checkbox:visible:checked").attr("checked", false);
            $("#Select-All-Posts").show();
            $("#deSelect-All-Posts").hide();
        });

        $('#search_ckh_posts #search_Posts').keyup(function() {
            
            var value = $(this).val();
            var exp = new RegExp('^' + value, 'i');

            $("#frmEdit1 input[type='checkbox']").each(function() {
                var isMatch = exp.test($(this).val());
                $(this).parent().toggle(isMatch);
            });
            
        });

        //////////////////// Categories //////////////////
        //select all checkboxes
        
        $("#Select-All-Categories").click(function () {  //"select all" change 
            $("#frmEdit2 input:checkbox:visible").prop("checked", true);
            $("#Select-All-Categories").hide();
            $("#deSelect-All-Categories").show();
        });

        $("#deSelect-All-Categories").click(function () {  //"select all" change 
            $("#frmEdit2 input:checkbox:visible:checked").attr("checked", false);
            $("#Select-All-Categories").show();
            $("#deSelect-All-Categories").hide();
        });

        $('#search_ckh_Categories #search_Categories').keyup(function() {
            
            var value = $(this).val();
            var exp = new RegExp('^' + value, 'i');

            $("#frmEdit2 input[type='checkbox']").each(function() {
                var isMatch = exp.test($(this).val());
                $(this).parent().toggle(isMatch);
            });
            
        });        


        //////////////////// Packages //////////////////
        //select all checkboxes
        
        $("#Select-All-Packages").click(function () {  //"select all" change 
            $("#frmEdit3 input:checkbox:visible").prop("checked", true);
            $("#Select-All-Packages").hide();
            $("#deSelect-All-Packages").show();
        });

        $("#deSelect-All-Packages").click(function () {  //"select all" change 
            $("#frmEdit3 input:checkbox:visible:checked").attr("checked", false);
            $("#Select-All-Packages").show();
            $("#deSelect-All-Packages").hide();
        });

        $('#search_ckh_Packages #search_Packages').keyup(function() {
            
            var value = $(this).val();
            var exp = new RegExp('^' + value, 'i');

            $("#frmEdit3 input[type='checkbox']").each(function() {

                var isMatch = exp.test($(this).val());
                
                $(this).parent().toggle(isMatch);
                
            });


        });
        
        //////////////////// Services //////////////////
        //select all checkboxes
        
        $("#Select-All-Services").click(function () {  //"select all" change 
            $("#frmEdit4 input:checkbox:visible").prop("checked", true);
            $("#Select-All-Services").hide();
            $("#deSelect-All-Services").show();
        });

        $("#deSelect-All-Services").click(function () {  //"select all" change 
            $("#frmEdit4 input:checkbox:visible:checked").attr("checked", false);
            $("#Select-All-Services").show();
            $("#deSelect-All-Services").hide();
        });

        $('#search_ckh_Services #search_Services').keyup(function() {
            
            var value = $(this).val();
            var exp = new RegExp('^' + value, 'i');

            $("#frmEdit4 input[type='checkbox']").each(function() {

                var isMatch = exp.test($(this).val());
                
                $(this).parent().toggle(isMatch);
                
            });


        });

        //////////////////// Custom Links //////////////////

        $("#display_text").change(function () {  
            var display_text = $(this).val();
            $('#mnu_custom_link').val(display_text);
        });
        
        $("#Icon").change(function () {  
            var icon = $(this).val();
            
        });

        $("#link").change(function () {  
            var link = $(this).val();
            $('#mnu_custom_link').data('href', link);            
        });

    });


</script>
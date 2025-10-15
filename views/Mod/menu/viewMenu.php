<?php $CI = & get_instance(); ?>

<?php 

//    echo "<pre>";
//    print_r($menuData);
//    die();

?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">View Menu</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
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
                <strong>View Menu</strong>
            </li>
            
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Menu Details</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        
                        <div class="form-group pull-right" style="margin-left: 10px;">                       
                            <a href="<?php echo base_url('Mod/Menu/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Menus</a>                    
                        </div>
                        
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Menu/edit/'); echo!empty($menuData[0]->menu_id) ? $menuData[0]->menu_id : ''; ?>" style="" class="btn btn-white btn-single" > Edit Menus</a>
                        </div>
                        
                    </div>
                </div>

            </div>

            <div class="panel-body">
                
                <h5>Main Menu Details</h5>
                <hr style="margin-top: 0; width: 15%; float: left">                
                
                <div class="table-responsive" data-pattern="priority-columns" data-focus-btn-icon="fa-asterisk" data-sticky-table-header="true" data-add-display-all-btn="true" data-add-focus-btn="true">

                    <table cellspacing="0" class="table table-small-font table-bordered table-striped table-hover">

                            <tr>
                                <th width="30%">Company Name</th>
                                <td><?php echo!empty($menuData[0]->company_name) ? $menuData[0]->company_name : ''; ?></td>
                            </tr>
                        
                            <tr>
                                <th width="30%">Menu Name</th>
                                <td><?php echo!empty($menuData[0]->menu_name) ? $menuData[0]->menu_name : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Menu Icon</th>
                                <td><?php echo!empty($menuData[0]->menu_icon) ? $menuData[0]->menu_icon : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Menu Type</th>
                                <td><?php echo!empty($menuData[0]->menu_type) ? $menuData[0]->menu_type : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Menu Link Type</th>
                                <td><?php echo!empty($menuData[0]->menu_link_type) ? $menuData[0]->menu_link_type : ''; ?></td>
                            </tr>

                        <?php if ($menuData[0]->menu_link_type == "Custom"): ?>
                                
                            <tr>
                                <th width="30%">Menu Custom Link</th>
                                <td><?php echo!empty($menuData[0]->menu_item_link) ? $menuData[0]->menu_item_link : ''; ?></td>
                            </tr>

                        <?php endif; ?>                            
                            
                            <tr>
                                <th width="30%">Menu Order</th>
                                <td><?php echo!empty($menuData[0]->menu_order) ? $menuData[0]->menu_order : ''; ?></td>
                            </tr>

                    </table>

                </div> 
                
                <h5>Sub Menu Details</h5>
                <hr style="margin-top: 0; width: 15%; float: left">                
                
                <div class="table-responsive" data-pattern="priority-columns" data-focus-btn-icon="fa-asterisk" data-sticky-table-header="true" data-add-display-all-btn="true" data-add-focus-btn="true">

                    <table cellspacing="0" class="table table-small-font table-bordered table-striped table-hover">

                            <tr>
                                <th width="15%">Page Name</th>
                                <th width="15%">Page Type</th>
                                <th width="15%">Menu Item Name</th>
                                <th width="40%">Top Menu Item</th>
                                <th width="15%">Top Menu Item Order</th>
                            </tr>
                        
                        
                        <?php 
                        
                            foreach ($menuData as $data) : 
                                if ($data->top_menu_item && $data->menu_item_name):
                                $top_menu_item = $this->Mods->getTopMenuItemsById( $menu_type = $data->menu_item_name, $item = $data->top_menu_item );
                                
                        ?>
                            
                            <tr>
                                <td><?php echo!empty($data->page_name) ? $data->page_name : ''; ?></td>
                                <td><?php echo!empty($data->page_type) ? $data->page_type : ''; ?></td>
                                <td><?php echo!empty($data->menu_item_name) ? $data->menu_item_name : ''; ?></td>
                                <td><?php echo!empty($top_menu_item[0]->top_menu_name) ? $top_menu_item[0]->top_menu_name : ''; ?></td>
                                <td style="text-align: center"><?php echo!empty($data->top_menu_item_order) ? $data->top_menu_item_order : ''; ?></td>
                            </tr>
                        
                        <?php endif; endforeach; ?>                            
                            
                    </table>

                </div>                

                <h5>Main Menu Details</h5>                
                <hr style="margin-top: 0; width: 15%; float: left">
                
                <div class="table-responsive" data-pattern="priority-columns" data-focus-btn-icon="fa-asterisk" data-sticky-table-header="true" data-add-display-all-btn="true" data-add-focus-btn="true">

                    <table cellspacing="0" class="table table-small-font table-bordered table-striped table-hover">
                
                
                            <tr>
                                <th width="30%">Menu Status</th>
                                <td><?php echo!empty($menuData[0]->menu_status == 1) ? 'Active' : 'In-Active'; ?></td>
                            </tr>
                                
                            <tr>
                                <th width="30%">Created At</th>
                                <td><?php echo!empty($menuData[0]->created_at) ? date("d M Y", strtotime($menuData[0]->created_at)) : '' ; ?></td>
                            </tr>
                
                    </table>

                </div>                
                

            </div>
        </div>

    </div>
</div>
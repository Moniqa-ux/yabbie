
<?php $CI = & get_instance(); ?>

<?php $pageData->page_content = str_replace("<p>", "<p style='text-align: justify'>", $pageData->page_content);  ?>
<?php $pageData->seo_meta_description = str_replace("<p>", "<p style='text-align: justify'>", $pageData->seo_meta_description);  ?>

<?php 
//    echo "<pre>";
//    print_r($pageData);
//    die();
?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">View Driver</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Drivers</a>
            </li>
            
            <li class="active">
                <strong>View Driver</strong>
            </li>
            
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Driver Details</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        
                        <div class="form-group pull-right" style="margin-left: 10px;">                       
                            <a href="<?php echo base_url('Mod/Drivers/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Drivers</a>                    
                        </div>
                        
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <div class="table-responsive" data-pattern="priority-columns" data-focus-btn-icon="fa-asterisk" data-sticky-table-header="true" data-add-display-all-btn="true" data-add-focus-btn="true">

                    <table cellspacing="0" class="table table-small-font table-bordered table-striped table-hover">

                            <tr>
                                <th width="20%">FLG ID</th>
                                <td><?php echo!empty($pageData->flg_id) ? $pageData->flg_id : ''; ?></td>
                            </tr>
                        
                            <tr>
                                <th width="20%">First Name</th>
                                <td><?php echo!empty($pageData->first_name) ? $pageData->first_name : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">Last Name</th>
                                <td><?php echo!empty($pageData->last_name) ? $pageData->last_name : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">Contact Number</th>
                                <td><?php echo!empty($pageData->contact_number) ? $pageData->contact_number : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">Email</th>
                                <td><?php echo!empty($pageData->email) ? $pageData->email : ''; ?></td>
                            </tr>
                                
                            <tr>
                                <th width="20%">Password</th>
                                <td><?php echo!empty($pageData->password) ? $pageData->password : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">Address</th>
                                <td><?php echo!empty($pageData->address) ? $pageData->address : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">City</th>
                                <td><?php echo!empty($pageData->city) ? $pageData->city : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">Post Code</th>
                                <td><?php echo!empty($pageData->post_code) ? $pageData->post_code : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">PCO License Number</th>
                                <td><?php echo!empty($pageData->pco_license_number) ? $pageData->pco_license_number : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">Availability Schedule</th>
                                <td><?php echo!empty($pageData->availability_schedule) ? $pageData->availability_schedule : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">Is Driver Has Vehicle</th>
                                <td><?php echo!empty($pageData->is_driver_has_vehicle) ? $pageData->is_driver_has_vehicle : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">Make</th>
                                <td><?php echo!empty($pageData->make) ? $pageData->make : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="20%">Model</th>
                                <td><?php echo!empty($pageData->model) ? $pageData->model : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Colour</th>
                                <td><?php echo!empty($pageData->colour) ? $pageData->colour : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Registration Year</th>
                                <td><?php echo!empty($pageData->registration_year) ? $pageData->registration_year : ''; ?></td>
                            </tr>
                        
                            <tr>
                                <th>Status</th>
                                <td><?php echo!empty($pageData->status) ? $pageData->status : ''; ?></td>
                            </tr>
                        
                            <tr>
                                <th>Created At</th>
                                <td><?php echo!empty($pageData->created_at) ? date("d M Y H:i:s", strtotime($pageData->created_at))  : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Updated At</th>
                                <td><?php echo!empty($pageData->updated_at) ? date("d M Y H:i:s", strtotime($pageData->updated_at))  : ''; ?></td>
                            </tr>
                        
                    </table>

                </div>                



            </div>
        </div>

    </div>
</div>
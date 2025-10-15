
<?php $CI = & get_instance(); ?>

<?php $packageData->service_desc = str_replace("<p>", "<p style='text-align: justify'>", $packageData->service_desc);  ?>

<?php $packageData->seo_meta_desc = str_replace("<p>", "<p style='text-align: justify'>", $packageData->seo_meta_desc);  ?>

<?php 
//    echo "<pre>";
//    print_r($pageData);
//    die();
?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">View Service</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Services</a>
            </li>
            
            <li class="active">
                <strong>View Service</strong>
            </li>
            
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Service Details</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        
                        <div class="form-group pull-right" style="margin-left: 10px;">                       
                            <a href="<?php echo base_url('Mod/Services/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Services</a>                    
                        </div>
                        
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Services/edit/'); echo!empty($packageData->service_id) ? $packageData->service_id : ''; ?>" style="" class="btn btn-white btn-single" > Edit Service</a>                    
                        </div>
                        
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <div class="table-responsive" data-pattern="priority-columns" data-focus-btn-icon="fa-asterisk" data-sticky-table-header="true" data-add-display-all-btn="true" data-add-focus-btn="true">

                    <table cellspacing="0" class="table table-small-font table-bordered table-striped table-hover">

                            <tr>
                                <th width="40%">Company Name</th>
                                <td><?php echo!empty($companyName) ? $companyName : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Service Category</th>
                                <td><?php echo!empty($categoryName) ? $categoryName : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Service Sub Category</th>
                                <td><?php echo!empty($subCategoryName) ? $subCategoryName : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Service Name</th>
                                <td><?php echo!empty($packageData->service_name) ? $packageData->service_name : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Service Slug</th>
                                <td><?php echo!empty($packageData->service_slug) ? "<a href='". base_url() . $packageData->service_slug ."' target='_blank'>". $packageData->service_slug ."</a>"   : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Service Banner Title  </th>
                                <td><?php echo!empty($packageData->service_banner_title) ? $packageData->service_banner_title : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Service Short Description </th>
                                <td><?php echo!empty($packageData->service_short_desc) ? wordwrap($packageData->service_short_desc, 172, "<br>") : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Service Price </th>
                                <td><?php echo!empty($packageData->service_price) ? $packageData->service_price : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Service Vat </th>
                                <td><?php echo!empty($packageData->service_vat) ? $packageData->service_vat : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Service Discount </th>
                                <td><?php echo!empty($packageData->discount_on_service) ? $packageData->discount_on_service : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Service Layout</th>
                                <td><?php echo!empty($packageData->service_layout) ? $packageData->service_layout : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Service Has Allow Comment</th>
                                <td><?php echo!empty($packageData->allow_comments == "Yes") ? "Comments Allowed" : 'Comments Not Allowed'; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Service Banner Title  </th>
                                <td><?php echo!empty($packageData->service_title) ? $packageData->service_title : ''; ?></td>
                            </tr>                            
                            
                            <tr>
                                <th width="40%">Service Description</th>
                                <td><?php echo!empty($packageData->service_desc) ? wordwrap($packageData->service_desc, 172, "<br>"): ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Service Banner Images</th>
                                <td><?php echo!empty($packageData->service_image) ? '<img class="img-thumbnail img-responsive" style="width: 300px;" src="'.base_url('uploads/services_images/' . $packageData->service_image).'">' : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Is Service Display on Home Page</th>
                                <td><?php echo!empty($packageData->is_service_display_on_home_page) ? $packageData->is_service_display_on_home_page : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Seo Meta Title</th>
                                <td><?php echo!empty($packageData->seo_meta_title) ? $packageData->seo_meta_title : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Seo Meta Keywords</th>
                                <td><?php echo!empty($packageData->seo_meta_keywords) ? $packageData->seo_meta_keywords : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Seo Meta Description</th>
                                <td><?php echo!empty($packageData->seo_meta_desc) ? wordwrap($packageData->seo_meta_desc, 172, "<br>") : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Page Status</th>
                                <td>
                                    <?php 
                                        if($packageData->service_status == 2){
                                            echo "Publish";
                                        }elseif($packageData->service_status == 1){
                                            echo "Active";
                                        }else{
                                            echo "In Active";
                                        } 
                                    ?>
                                </td>
                            </tr>

                            <tr>
                                <th width="40%">Package Created by</th>
                                <td><?php echo!empty($userName) ? $userName : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Created At</th>
                                <td><?php echo!empty($packageData->created_at) ? date("d M Y", strtotime($packageData->created_at))  : ''; ?></td>
                            </tr>
                        
                    </table>

                </div>                



            </div>
        </div>

    </div>
</div>
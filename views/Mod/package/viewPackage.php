
<?php $CI = & get_instance(); ?>

<?php $packageData->package_desc = str_replace("<p>", "<p style='text-align: justify'>", $packageData->package_desc);  ?>

<?php $packageData->seo_meta_desc = str_replace("<p>", "<p style='text-align: justify'>", $packageData->seo_meta_desc);  ?>

<?php 
//    echo "<pre>";
//    print_r($pageData);
//    die();
?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">View Package</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Packages</a>
            </li>
            
            <li class="active">
                <strong>View Package</strong>
            </li>
            
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Post Details</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        
                        <div class="form-group pull-right" style="margin-left: 10px;">                       
                            <a href="<?php echo base_url('Mod/Packages/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Packages</a>                    
                        </div>
                        
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Packages/edit/'); echo!empty($packageData->package_id) ? $packageData->package_id : ''; ?>" style="" class="btn btn-white btn-single" > Edit Package</a>                    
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
                                <th width="40%">Package Category</th>
                                <td><?php echo!empty($categoryName) ? $categoryName : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Package Sub Category</th>
                                <td><?php echo!empty($subCategoryName) ? $subCategoryName : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Package Name</th>
                                <td><?php echo!empty($packageData->package_name) ? $packageData->package_name : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Package Slug</th>
                                <td><?php echo!empty($packageData->package_slug) ? "<a href='". base_url() . $packageData->package_slug ."' target='_blank'>". $packageData->package_slug ."</a>"   : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Package Banner Title  </th>
                                <td><?php echo!empty($packageData->package_banner_title) ? $packageData->package_banner_title : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Short Description </th>
                                <td><?php echo!empty($packageData->package_short_desc) ? wordwrap($packageData->package_short_desc, 172, "<br>") : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Package Price </th>
                                <td><?php echo!empty($packageData->package_price) ? $packageData->package_price : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Package Discount </th>
                                <td><?php echo!empty($packageData->discount_on_package) ? $packageData->discount_on_package : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Package Layout</th>
                                <td><?php echo!empty($packageData->package_layout) ? $packageData->package_layout : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Allow Comment</th>
                                <td><?php echo!empty($packageData->allow_comments == "Yes") ? "Comments Allowed" : 'Comments Not Allowed'; ?></td>
                            </tr>

                            <tr width="100%">
                                <th colspan="2" style="text-align: center">Package Featured</th>
                            </tr>
                            
                            <tr>
                                <td colspan="2">
                                    <table class="table table-small-font table-bordered table-striped table-hover">
                                        <tr>
                                            <th>Package Feature Title</th>
                                            <td colspan="2"><?php echo!empty($packageData->package_feature_title) ? $packageData->package_feature_title : ''; ?></td>
                                        </tr>
                                        
                                        <tr>
                                            <th>Package Feature Heading</th>
                                            <th>Package Feature Description</th>
                                            <th>Is Package Feature Display On Home Page</th>
                                        </tr>

                                        <?php 
                                            if ($packageData->package_feature_heading):
                                                foreach ($packageData->package_feature_heading as $package_feature_key => $package_feature):
                                        ?>
                                        
                                        <tr>
                                            <td><?php echo $package_feature ?></td>
                                            <td><?php echo $packageData->package_feature_desc[$package_feature_key] ?></td>
                                            <td><?php echo $packageData->is_package_feature_display_on_home_page[$package_feature_key] ?></td>
                                        </tr>
                                        
                                        <?php
                                                endforeach;
                                            endif; 
                                        ?>

                                        
                                    </table>
                                </td>
                            </tr>
                            
                            <tr width="100%">
                                <th colspan="2" style="text-align: center">Package Services</th>
                            </tr>

                            <tr>
                                <td colspan="2">
                                    <table class="table table-small-font table-bordered table-striped table-hover">
                                        <tr>
                                            <th>Package Service Title</th>
                                            <td><?php echo!empty($packageData->package_service_title) ? $packageData->package_service_title : ''; ?></td>
                                        </tr>
                                        
                                        <tr>
                                            <th>Package Service Heading</th>
                                            <th>Package Service Description</th>
                                        </tr>

                                        <?php 
                                            if ($packageData->package_service_heading):
                                                foreach ($packageData->package_service_heading as $package_service_key => $package_service):
                                        ?>
                                        
                                        <tr>
                                            <td><?php echo $package_service ?></td>
                                            <td><?php echo!empty($packageData->package_service_desc[$package_service_key]) ? wordwrap($packageData->package_service_desc[$package_service_key], 150, "<br>") : '' ?></td>
                                        </tr>
                                        
                                        <?php
                                                endforeach;
                                            endif; 
                                        ?>
                                        
                                    </table>
                                </td>
                            </tr>

                            <tr>
                                <th width="40%">Package Title  </th>
                                <td><?php echo!empty($packageData->package_title) ? $packageData->package_title : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Package Description</th>
                                <td><?php echo!empty($packageData->package_desc) ? wordwrap($packageData->package_desc, 172, "<br>"): ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Banner Images</th>
                                <td><?php echo!empty($packageData->package_image) ? '<img class="img-thumbnail img-responsive" style="width: 300px;" src="'.base_url('uploads/packages_images/' . $packageData->package_image).'">' : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Is Package Display on Home Page</th>
                                <td><?php echo!empty($packageData->is_package_display_on_home_page) ? $packageData->is_package_display_on_home_page : ''; ?></td>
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
                                        if($packageData->package_status == 2){
                                            echo "Publish";
                                        }elseif($packageData->package_status == 1){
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
                                <td><?php echo!empty($packageData->created_date) ? date("d M Y", strtotime($packageData->created_date))  : ''; ?></td>
                            </tr>
                        
                    </table>

                </div>                



            </div>
        </div>

    </div>
</div>
<?php $CI = & get_instance(); ?>

<style>

    .cke_contents{
        max-height: 350px;
    }

</style>
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Edit Service</h1>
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
                <strong>Edit Service</strong>
            </li>

        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Edit Service</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Services/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Services</a>                    
                        </div>
                    </div>
                </div>


            </div>

            <!--</div>-->

            <?php if (validation_errors()): ?>

                <div class="alert alert-danger" style="margin-top: 10px; margin-bottom: 0px">
                    <?php
                    echo "<p style='color: white; text-decoration: underline; font-size: 22px;'><strong>Service Errors</strong></p>";
                    echo validation_errors("<p style='color: white'><strong>", "</strong></p>");
                    ?>        
                </div>

            <?php endif; ?>


            <div class="panel-body">

                <span class="help-block" style="color: #cc3f44">Fields with * are required.</span>                

                <hr>

                <form action="<?php echo base_url('Mod/Services/update') ?>" method="post" enctype="multipart/form-data" class="form-horizontal">

                    <ul class="nav nav-tabs nav-tabs-justified">
                        <li class="active">
                            <a href="#setting" data-toggle="tab">
                                <span class="visible-xs"><i class="fa fa-home"></i></span>
                                <span class="hidden-xs">Edit Service</span>
                            </a>
                        </li>
                        <li>
                            <a href="#Content_Media" data-toggle="tab">
                                <span class="visible-xs"><i class="fa-user"></i></span>
                                <span class="hidden-xs">Content Media</span>
                            </a>
                        </li>
                        <li>
                            <a href="#page_settings" data-toggle="tab">
                                <span class="visible-xs"><i class="fa-user"></i></span>
                                <span class="hidden-xs">Service Settings</span>
                            </a>
                        </li>

                        <li>
                            <a href="#seo" data-toggle="tab">
                                <span class="visible-xs"><i class="fa-user"></i></span>
                                <span class="hidden-xs">SEO Settings</span>
                            </a>
                        </li>

                    </ul>                    

                    <hr>

                    <div class="tab-content">

                        <div class="tab-pane active" id="setting">

                            <h4 style="border-bottom: 2px #cc3f44; font-weight: bolder; color: #0c80a2; margin-top: 5px; margin-bottom: 3px">Edit Service</h4>
                            <hr style="width: 20%; float: left; margin-bottom: 10px; margin-top: 10px;"><br><br>

                            <div class="form-group <?php echo (form_error('company')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Company <span style="color: red;" > * </span></label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="company" id="company">
                                        <option value="">Select Company</option>
                                        <?php foreach ($companies as $company): ?>
                                            <option <?php echo $CI->checkSelected('company', @$serviceData->company_id, $data = @$company->id) ?> value="<?php echo $company->id ?>"><?php echo $company->company_name ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                    <input type="hidden" name="serviceID" value="<?php echo (@$serviceData->service_id) ? base64_encode($serviceData->service_id) : ''; ?>">                            

                                    <?php echo (form_error('company')) ? '<br>' . form_error('company', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                  

                                </div>
                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('category')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Category</label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="category" id="category">
                                        <option value="">Select Category</option>

                                        <?php if ($categories): ?>
                                            <?php foreach ($categories as $category): ?>
                                                <option <?php echo $CI->checkSelected('category', @$serviceData->category_id, $data = @$category->category_id) ?> value="<?php echo $category->category_id ?>"><?php echo $category->category_name ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>

                                    </select>

                                    <?php echo (form_error('category')) ? '<br>' . form_error('category', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                  
                                </div>
                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('subCategory')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Sub Category</label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="subCategory" id="subCategory">
                                        <option value="">Select Sub Category</option>

                                        <?php if ($subCategories): ?>
                                            <?php foreach ($subCategories as $subCategory): ?>
                                                <option <?php echo $CI->checkSelected('subCategory', @$serviceData->sub_category_id, $data = @$subCategory->sub_category_id) ?> value="<?php echo $subCategory->sub_category_id ?>"><?php echo $subCategory->sub_category_name ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>

                                    </select>

                                    <?php echo (form_error('subCategory')) ? '<br>' . form_error('subCategory', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                  
                                </div>
                            </div>

                            <div class="form-group-separator"></div>                    

                            <div class="form-group <?php echo (form_error('PackageName')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Service Name <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="pageName" placeholder="Enter Service Name" name="PackageName" value="<?php echo (set_value('PackageName') || $CI->CheckEmpty('PackageName')) ? (set_value('PackageName')) : @$serviceData->service_name; ?>">
                                    <?php echo (form_error('PackageName')) ? '<br>' . form_error('PackageName', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('PackageSlug')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Service Slug <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="pageSlug" readonly="" placeholder="Enter Service Slug" name="PackageSlug" value="<?php echo (set_value('PackageSlug') || $CI->CheckEmpty('PackageSlug')) ? (set_value('PackageSlug')) : @$serviceData->service_slug; ?>">
                                    <p class="help-block">Example: pagename.html.</p>                            
                                    <?php echo (form_error('PackageSlug')) ? '<br>' . form_error('PackageSlug', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('PackageBannerTitle')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Package Banner Title <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Service Title" name="PackageBannerTitle" value="<?php echo (set_value('PackageBannerTitle') || $CI->CheckEmpty('PackageBannerTitle')) ? (set_value('PackageBannerTitle')) : @$serviceData->service_banner_title; ?>">
                                    <?php echo (form_error('PackageBannerTitle')) ? '<br>' . form_error('PackageBannerTitle', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('PackageShortDescription')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Service Short Description<span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <textarea cols="5" rows="5" class="form-control" placeholder="Enter Service Short Description" name="PackageShortDescription"><?php echo (set_value('PackageShortDescription') || $CI->CheckEmpty('PackageShortDescription')) ? (set_value('PackageShortDescription')) : @$serviceData->service_short_desc; ?></textarea>
                                    <?php echo (form_error('PackageShortDescription')) ? '<br>' . form_error('PackageShortDescription', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('PackagePrice')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Service Price <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Service Price" name="PackagePrice" value="<?php echo (set_value('PackagePrice') || $CI->CheckEmpty('PackagePrice')) ? (set_value('PackagePrice')) : @$serviceData->service_price; ?>">
                                    <?php echo (form_error('PackagePrice')) ? '<br>' . form_error('PackagePrice', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('PackageVat')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Service Vat</label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Service Vat" name="PackageVat" value="<?php echo (set_value('PackageVat') || $CI->CheckEmpty('PackageVat')) ? (set_value('PackageVat')) : @$serviceData->service_vat; ?>">
                                    <?php echo (form_error('PackageVat')) ? '<br>' . form_error('PackageVat', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('PackageTitle')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Service Title <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Service Title" name="PackageTitle" value="<?php echo (set_value('PackageTitle') || $CI->CheckEmpty('PackageTitle')) ? (set_value('PackageTitle')) : @$serviceData->service_title; ?>">
                                    <?php echo (form_error('PackageTitle')) ? '<br>' . form_error('PackageTitle', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('pageContent')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Service Description</label>

                                <div class="col-sm-8" <?php echo (!form_error('pageContent')) ? 'style="margin-top: -22px; margin-bottom: -28px"' : 'style="margin-top: -22px;"'; ?>>
                                    <textarea class="form-control ckeditor" name="pageContent">
                                        <?php echo (set_value('pageContent') || $CI->CheckEmpty('pageContent')) ? (set_value('pageContent')) : @$serviceData->service_desc; ?>
                                    </textarea>
                                    <?php echo (form_error('pageContent')) ? form_error('pageContent', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('pageBannerImages')) ? 'has-error' : ''; ?> ">

                                <div class="col-md-12" style="text-align: center">
                                    <?php if (@$serviceData->service_image): ?>
                                        <img style="margin-bottom: 10px;" class="img-thumbnail" src="<?php echo base_url('uploads/services_images/' . @$serviceData->service_image); ?>">
                                    <?php else: ?>
                                        <img style="margin-bottom: 10px;" class="img-thumbnail"  src="<?php echo base_url('uploads/services_images/' . "no-image-available_1.png"); ?>" alt="No Image Available">
                                    <?php endif; ?>

                                </div>

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Service Banner Images</label>

                                <div class="col-sm-8">

                                    <input type="hidden" name="pageBannerImage" value="<?php echo @$serviceData->service_image ?>">

                                    <input type="file" class="form-control" placeholder="Enter Page Banner Images" name="pageBannerImages">

                                    <?php echo (form_error('pageBannerImages')) ? '<br>' . form_error('pageBannerImages', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                    <?php echo ($this->session->flashdata('file_error')) ? '<br><b class="text-danger">' . $this->session->flashdata('file_error') . '</b>' : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('status')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Service Status <span style="color: red;" > * </span></label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="status">
                                        <option <?php form_error('status') ? $_POST['status'] = 9 . 'selected' : ''; ?> value="">Select Package Status</option>
                                        <option <?php echo $CI->checkSelected('status', @$serviceData->service_status, $data = 2) ?> value="2">Publish</option>                                
                                        <option <?php echo $CI->checkSelected('status', @$serviceData->service_status, $data = 1) ?> value="1">Active</option>                                
                                        <option <?php echo $CI->checkSelected('status', @$serviceData->service_status, $data = 0) ?> value="0">In-Active</option>
                                    </select>

                                    <?php echo (form_error('status')) ? '<br>' . form_error('status', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                  
                                </div>
                            </div>

                        </div>

                        <div class="tab-pane" id="Content_Media">  

                            <!--<div class="form-group-separator"></div>-->
                            <h4 style="border-bottom: 2px #cc3f44; font-weight: bolder; color: #0c80a2; margin-top: 5px; margin-bottom: 3px">Post Content Media</h4>
                            <hr style="width: 20%; float: left; margin-bottom: 10px; margin-top: 10px;"><br><br>

                            <div class="form-group">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Content Media </label>

                                <div class="col-sm-8">
                                    <input type="file" multiple="" class="form-control" id="contentImages" name="contentImages[]">
                                </div>

                            </div>
                            <div class="form-group-separator"></div>

                            <div class="panel-group">
                                <div class="panel panel-info">
                                    <div class="panel-heading">
                                        <h4 class="panel-title" style="margin: 10px">
                                            <a data-toggle="collapse" style="font-size: 25px" href="#collapse1">Content Images</a>
                                        </h4>
                                    </div>
                                    <div id="collapse1" class="panel-collapse collapse in">

                                        <div style="margin-top: 10px">
                                            <p><a onclick="MediaContent()" class="btn btn-info col-md-12">Click to Show All Media File</a></p>
                                        </div>

                                        <table class="table table-striped table-bordered table-hover table-condensed" id="cont_images">

                                            <thead>
                                                <tr>
                                                    <th style="width: 300px; font-size: 20px; vertical-align: middle; text-align: left; color: black">Content Image (Click to View)</th>
                                                    <th style="width: 300px; font-size: 20px; vertical-align: middle; text-align: left; color: black">Content Image Link</th>
                                                    <th style="width: 300px; font-size: 20px; vertical-align: middle; text-align: left; color: black">Click to Copy Image</th>
                                                    <th style="font-size: 20px; vertical-align: middle; text-align: left; color: black">Actions</th>
                                                </tr>
                                            </thead>

                                            <tbody>


                                                <?php
                                                if (isset($_POST['content_images'])) {
                                                    $get_files = $_POST['content_images'];

                                                    foreach ($get_files as $key => $get_file) {


                                                        echo $html = '<tr>
                            <td style="width: 300px; text-align: center; vertical-align: middle"><a target="_blank" href="' . base_url('uploads/media_files/') . $get_file . '"><img width="50" height="50" src="' . base_url('uploads/media_files/') . $get_file . '"></a></td>
                            <td style="width: 300px; vertical-align: middle; text-align: center;"><input class="form-control" readonly="" type="text" id="' . $key . '" value="' . base_url('uploads/media_files/') . $get_file . '"></td>
                            <td style="width: 300px; vertical-align: middle; text-align: center"><button onclick="copyTextLink(' . "'$key'" . ')" id="clicktoCopy" type="button" class="btn btn-success">Click to Copy</button></td>
                            <td style="text-align: center; vertical-align: middle"><button type="button" onclick="deleteContentImage(' . "'$get_file'" . ')" class="btn btn-danger"><i class="fa fa-times-circle"></i></button></td>
                            <input type="hidden" value="' . $get_file . '" name="content_images[]">
                        </tr>';
                                                    }
                                                } else {
                                                    echo "<tr id='No_File_Exists'><td colspan='4'>No File Exists</td></tr>";
                                                }
                                                ?>
                                            </tbody>

                                        </table>

                                    </div>
                                </div>
                            </div>                            




                            <div class="form-group-separator" style="display: none" id="Media-data-hr"></div>
                            <table id="Media-data" style="display: none" class="table table-striped table-bordered" cellspacing="0" width="100%">

                                <thead>
                                    <tr>
                                        <th>Sr #</th>
                                        <th>Content Image</th>
                                        <th>Content Type</th>
                                        <th>Content Image (Click to View)</th>
                                        <th>Content Image Link</th>
                                        <th>Click to Copy Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                </tbody>

                            </table>                            
                        </div>                          

                        <div class="tab-pane" id="seo">  

                            <!--<div class="form-group-separator"></div>-->
                            <h4 style="border-bottom: 2px #cc3f44; font-weight: bolder; color: #0c80a2; margin-top: 5px; margin-bottom: 3px">Service SEO Information</h4>
                            <hr style="width: 20%; float: left; margin-bottom: 10px; margin-top: 10px;"><br><br>
                            <div class="form-group <?php echo (form_error('seoMetaTitle')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Seo Meta Title</label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Seo Meta Title" name="seoMetaTitle" value="<?php echo (set_value('seoMetaTitle') || $CI->CheckEmpty('seoMetaTitle')) ? (set_value('seoMetaTitle')) : @$serviceData->seo_meta_title; ?>">
        <!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                                    <?php echo (form_error('seoMetaTitle')) ? '<br>' . form_error('seoMetaTitle', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>                    

                            <div class="form-group <?php echo (form_error('seoMetaKeywords')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Seo Meta Keywords</label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Seo Meta Keywords" name="seoMetaKeywords" value="<?php echo (set_value('seoMetaKeywords') || $CI->CheckEmpty('seoMetaKeywords')) ? (set_value('seoMetaKeywords')) : @$serviceData->seo_meta_keywords; ?>">
                                    <p class="help-block">Example Hello, Hello World, etc. Seo Keyworks Separated With ' , ' Sign.</p>
                                    <?php echo (form_error('seoMetaKeywords')) ? '<br>' . form_error('seoMetaKeywords', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>                    

                            <div class="form-group <?php echo (form_error('seoMetaDescription')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Seo Meta Description</label>

                                <!--<div class="col-sm-6" style="margin-top: -22px; margin-bottom: -28px">-->
                                <div class="col-sm-8" <?php echo (!form_error('seoMetaDescription')) ? 'style="margin-top: -22px; margin-bottom: -28px"' : 'style="margin-top: -22px;"'; ?>>
                                    <textarea class="form-control ckeditor" name="seoMetaDescription">
                                        <?php echo (set_value('seoMetaDescription') || $CI->CheckEmpty('seoMetaDescription')) ? (set_value('seoMetaDescription')) : @$serviceData->seo_meta_desc; ?>
                                    </textarea>
        <!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                                    <?php echo (form_error('seoMetaDescription')) ? form_error('seoMetaDescription', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                        </div>

                        <div class="tab-pane" id="page_settings">

                            <h4 style="border-bottom: 2px #cc3f44; font-weight: bolder; color: #0c80a2; margin-top: 5px; margin-bottom: 3px">Service SETTINGS </h4>
                            <hr style="width: 20%; float: left; margin-bottom: 10px; margin-top: 10px;"><br><br>                            


                            <div class="form-group <?php echo (form_error('Discount')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Discount On Service </label>

                                <div class="col-sm-8">

                                    <select class="form-control" name="Discount">

                                        <option value="">Select Discount %</option>

                                        <?php for ($i = 1; $i <= 100; $i++): ?>
                                            <option <?php echo $CI->checkSelected('Discount', @$serviceData->discount_on_service, $data = $i) ?> value="<?php $i ?>"><?php echo $i . "%" ?></option>
                                        <?php endfor; ?>  

                                    </select>

                                    <?php echo (form_error('Discount')) ? '<br>' . form_error('Discount', "<b class='text-danger'>", '</b>') : ''; ?>                              

                                </div>

                            </div>

                            <div class="form-group-separator"></div>                            

                            <div class="form-group <?php echo (form_error('is_package_display_on_home_page')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Is Service Display On Home Page </label>

                                <div class="col-sm-8">

                                    <select class="form-control" name="is_package_display_on_home_page">

                                        <option value="">Is Package Display On Home Page</option>
                                        <option <?php echo $CI->checkSelected('is_package_display_on_home_page', @$serviceData->is_service_display_on_home_page, $data = "Yes") ?> value="Yes">Yes</option>
                                        <option <?php echo $CI->checkSelected('is_package_display_on_home_page', @$serviceData->is_service_display_on_home_page, $data = "No") ?>  value="No">No</option>

                                    </select>

                                    <?php echo (form_error('is_package_display_on_home_page')) ? '<br>' . form_error('is_package_display_on_home_page', "<b class='text-danger'>", '</b>') : ''; ?>                              

                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('pageLayout')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Service Layout <span style="color: red;" > * </span></label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="pageLayout">
                                        <option <?php form_error('pageLayout') ? $_POST['pageLayout'] = 2 . 'selected' : ''; ?> value="">Select Service Layout</option>
                                        <option <?php echo $CI->checkSelected('pageLayout', @$serviceData->service_layout, $data = "Default") ?>  value="Default">Default</option>                                
                                    </select>

                                    <?php echo (form_error('pageLayout')) ? '<br>' . form_error('pageLayout', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                                </div>
                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('allowComments')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Allow Comments</label>

                                <div class="col-sm-1">
                                    <input style="margin: 4px -17px 0;" type="checkbox" class="form-control" placeholder="Enter Allow Comments" value="Yes" name="allowComments" <?php echo ( @$serviceData->allow_comments == 'Yes' ) ? "checked=''" : ""; ?>>
                                    <?php echo (form_error('allowComments')) ? '<br>' . form_error('allowComments', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                        </div>

                        <div class="form-group-separator"></div>                    

                        <div class="form-group">

                            <div class="col-sm-12">
                                <button onclick="" type="submit" class="col-sm-8 col-sm-offset-2 btn btn-single btn-blue">Edit Service</button>
                            </div>

                        </div>

                    </div>                    

                </form>

            </div>
        </div>

    </div>
</div>


<script type="text/javascript">


    $(document).ready(function () {

        $("#contentImages").change(function () {

            $this = $(this);
            var file_data = $(this).prop('files');
            var form_data = new FormData();

            for (var i = 0; i < file_data.length; i++) {
                form_data.append(i, file_data[i]);
            }
            form_data.append('post_title', $('#pageSlug').val());

            $.ajax({
                url: "<?php echo base_url('Mod/Media/uploadFiles') ?>",
                type: 'POST',
                contentType: false,
                processData: false,
                data: form_data,
                success: function (response) {
                    if (response) {
                        $this.val('');
                        $('#cont_images tbody #No_File_Exists').hide();
                        $('#cont_images tbody').prepend(response);

                    } else {
                        $this.val('');
                        $('#cont_images tbody').html('<tr><td colspan="4">No File Exists</td></tr>');
                    }
                }
            });

        });

////////////////////////////////////////////////////////////////////////////////

        $("#pageName").change(function () {

            var categoryName = $("#pageName").val();

            jQuery.ajax({

                url: "<?php echo base_url('Mod/Page/seo_friendly_url') ?>",
                type: 'POST',
                data: {seo_sulg: categoryName},

                success: function (data)
                {
                    categoryName = $("#pageSlug").val(data);
                }
            });
        });


        $("#category").change(function () {

            var companyId = $("#company").val();
            var categoryId = $("#category").val();

            jQuery.ajax({

                url: "<?php echo base_url('Mod/Post/getSubCategories') ?>",
                type: 'POST',
                data: {company: companyId, category: categoryId},

                success: function (data)
                {
                    $("#subCategory").html(data);
                }
            });

        });

////////////////////////////////////////////////////////////////////////////////

        var max_fields = 100; //maximum input boxes allowed
        var wrapper = $(".add_more"); //Fields wrapper
        var add_button = $("#Click-to-Add-More-Feature-Fields"); //Add button ID

        var x = 1; //initlal text box count
        $(add_button).click(function (e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="row"><div class="col-md-12"><div class="form-group"><div class="form-group-separator"></div><label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Package Feature Heading  </label><div class="col-sm-8"><input type="text" class="form-control" placeholder="Enter Package Feature Heading" name="PackageFeatureHeading[]" value=""></div></div><div class="form-group"><label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Package Feature Description </label><div class="col-sm-8"><textarea cols="5" rows="5" class="form-control" placeholder="Enter Package Feature Description" name="PackageFeatureDescription[]"></textarea></div></div><div class="form-group"><label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Is Package Feature Display On Home Page </label><div class="col-sm-8"><select class="form-control" name="IsPackageFeatureDisplayOnHomePage[]"><option value="">Is Package Display On Home Page</option><option value="Yes">Yes</option><option value="No">No</option></select></div></div></div><a href="#" style="float: right; position: relative; left: -9px; right: 0; top: -166px; margin-bottom: -53px;" class="remove_field"><i style="font-size:48px;color:red" class="fa fa-close"></i></a></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_field", function (e) { //user click on remove text
            e.preventDefault();
            $(this).parent('div').remove();
            x--;
        });

////////////////////////////////////////////////////////////////////////////////

        var max_fields_1 = 100; //maximum input boxes allowed
        var wrapper_1 = $(".add_service"); //Fields wrapper
        var add_button_1 = $("#Click-to-Add-More-Services-Fields"); //Add button ID

        var x_1 = 1; //initlal text box count
        $(add_button_1).click(function (e) { //on add input button click
            e.preventDefault();
            if (x_1 < max_fields_1) { //max input box allowed
                x_1++; //text box increment
                $(wrapper_1).append('<div class="row"><div class="col-md-12"><div class="form-group"><div class="form-group-separator"></div><label class="col-sm-3 control-label" style="text-align: left" for="field-3">Package Service Heading </label><div class="col-sm-8"><input type="text" class="form-control" placeholder="Enter Package Service Heading" name="PackageServiceHeading[]" value=""></div></div><div class="form-group"><label class="col-sm-3 control-label" style="text-align: left" for="field-3">Package Service Description </label><div class="col-sm-8"><textarea cols="5" rows="5" class="form-control" placeholder="Enter Package Service Description" name="PackageServiceDescription[]"></textarea></div></div></div><a href="#" style="float: right; position: relative; left: -9px; right: 0; top: -166px; margin-bottom: -53px;" class="remove_field"><i style="font-size:48px;color:red" class="fa fa-close"></i></a></div>'); //add input box
            }
        });

        $(wrapper_1).on("click", ".remove_field", function (e) { //user click on remove text
            e.preventDefault();
            $(this).parent('div').remove();
            x_1--;
        });

    });

    function copyTextLink(inputId) {

        var copyText = $('#' + inputId);
        copyText.val();
        copyText.select();
        document.execCommand("copy");

    }

    function deleteContentImage(id) {

        var arr = $('input[name="content_images[]"]').map(function () {
            return this.value;
        }).get();
        $.ajax({
            url: "<?php echo base_url('Mod/Media/deleteContentImage') ?>",
            type: 'POST',
            data: {imagename: id, content_images: arr},
            success: function (response) {
                if (response) {
                    $('#cont_images tbody').html('');
                    $('#cont_images tbody').prepend(response);
                } else {
                    $('#cont_images tbody').html('');
                    $('#cont_images tbody').html('<tr><td colspan="4">No File Exists</td></tr>');
                }

            }
        });





    }


    function MediaContent() {

        $('#Media-data').show();
        $('#Media-data-hr').show();
        $('#Media-data').DataTable({
            'stateSave': true,
            "bDestroy": true,
            destroy: true,
            'aaSorting': [[0, 'Desc']],
            'bJQueryUI': false,
            'bPaginate': true,
            'iDisplayLength': 100,
            'bProcessing': true,
            'bServerSide': true,
            "lengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            "sAjaxSource": "<?php echo base_url('Mod/Media/adminLoadMediaData'); ?>"

        });

    }
</script>




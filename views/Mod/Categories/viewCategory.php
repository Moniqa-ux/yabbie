<?php $CI = & get_instance(); ?>

<?php $categoryData->category_description = str_replace("<p>", "<p style='text-align: justify'>", $categoryData->category_description);  ?>
<?php $categoryData->seo_meta_description = str_replace("<p>", "<p style='text-align: justify'>", $categoryData->seo_meta_description);  ?>

<?php 
//    echo "<pre>";
//    print_r($vendorData);
//    die();
?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">View Category</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Categories</a>
            </li>
            
            <li class="active">
                <strong>View Category</strong>
            </li>
            
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Category Details</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        
                        <div class="form-group pull-right" style="margin-left: 10px;">                       
                            <a href="<?php echo base_url('Mod/Categories/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Categories</a>                    
                        </div>
                        
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Categories/edit/'); echo!empty($categoryData->category_id) ? $categoryData->category_id : ''; ?>" style="" class="btn btn-white btn-single" > Edit Categories</a>
                        </div>
                        
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <div class="table-responsive" data-pattern="priority-columns" data-focus-btn-icon="fa-asterisk" data-sticky-table-header="true" data-add-display-all-btn="true" data-add-focus-btn="true">

                    <table cellspacing="0" class="table table-small-font table-bordered table-striped table-hover">

                            <tr>
                                <th width="30%">Company Name</th>
                                <td><?php echo!empty($companyName) ? $companyName : ''; ?></td>
                            </tr>
                        
                            <tr>
                                <th width="30%">Category Name</th>
                                <td><?php echo!empty($categoryData->category_name) ? $categoryData->category_name : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Category Short Name</th>
                                <td><?php echo!empty($categoryData->category_shortname) ? $categoryData->category_shortname : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Category Slug </th>
                                <td><?php echo!empty($categoryData->category_slug) ? "<a href='" . base_url() . $categoryData->category_slug ."' target='_blank'>" . $categoryData->category_slug . "</a>" : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Category Title </th>
                                <td><?php echo!empty($categoryData->category_title) ? $categoryData->category_title : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Category Short Description </th>
                                <td><?php echo!empty($categoryData->category_short_description) ? $categoryData->category_short_description : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Category Description</th>
                                <td><?php echo!empty($categoryData->category_description) ?  wordwrap($categoryData->category_description, 172, "<br>") : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Category Image</th>
                                <td><?php echo!empty($categoryData->category_image) ? '<img class="img-thumbnail" src="'.base_url('uploads/categories_images/' . $categoryData->category_image).'">' : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Seo Meta Title</th>
                                <td><?php echo!empty($categoryData->seo_meta_title) ? $categoryData->seo_meta_title : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Seo Meta Keywords</th>
                                <td><?php echo!empty($categoryData->seo_meta_keywords) ? $categoryData->seo_meta_keywords : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Seo Meta Description</th>
                                <td><?php echo!empty($categoryData->seo_meta_description) ? wordwrap($categoryData->seo_meta_description, 172, "<br>")  : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Category Status</th>
                                <td><?php echo!empty($categoryData->category_status) ? 'Active' : 'In-Active'; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Created At</th>
                                <td><?php echo!empty($categoryData->created_at) ? date("d M Y", strtotime($categoryData->created_at))  : ''; ?></td>
                            </tr>
                        
                    </table>

                </div>                



            </div>
        </div>

    </div>
</div>
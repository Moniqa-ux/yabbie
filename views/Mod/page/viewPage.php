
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
        <h1 class="title">View Page</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Pages</a>
            </li>
            
            <li class="active">
                <strong>View Page</strong>
            </li>
            
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Page Details</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        
                        <div class="form-group pull-right" style="margin-left: 10px;">                       
                            <a href="<?php echo base_url('Mod/Page/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Pages</a>                    
                        </div>
                        
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Page/edit/'); echo!empty($pageData->page_id) ? $pageData->page_id : ''; ?>" style="" class="btn btn-white btn-single" > Edit Page</a>                    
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
                                <th width="40%">Page Name</th>
                                <td><?php echo!empty($pageData->page_name) ? $pageData->page_name : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Page Title</th>
                                <td><?php echo!empty($pageData->page_title) ? $pageData->page_title : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Page Content</th>
                                <td><?php echo!empty($pageData->page_content) ? wordwrap($pageData->page_content, 172, "<br>"): ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Banner Images</th>
                                <td><?php echo!empty($pageData->banner_images) ? '<img class="img-thumbnail img-responsive" style="width: 300px;" src="'.base_url('uploads/pages_images/' . $pageData->banner_images).'">' : ''; ?></td>
                            </tr>
                                
                            <tr>
                                <th width="40%">Page Slug</th>
                                <td><?php echo!empty($pageData->page_slug) ? "<a href='". base_url() . $pageData->page_slug ."' target='_blank'>". $pageData->page_slug ."</a>"   : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Page Layout</th>
                                <td><?php echo!empty($pageData->page_layout) ? $pageData->page_layout : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Page Type</th>
                                <td><?php echo!empty($pageData->page_type) ? $pageData->page_type : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Parent Page</th>
                                <td><?php echo!empty($pageData->parent_page) ? $pageData->parent_page : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Page Order</th>
                                <td><?php echo!empty($pageData->page_order) ? $pageData->page_order : '0'; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Allow Comment</th>
                                <td><?php echo!empty($pageData->allow_comment) ? $pageData->allow_comment : 'Comments Not Allowed'; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Seo Meta Title</th>
                                <td><?php echo!empty($pageData->seo_meta_title) ? $pageData->seo_meta_title : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Seo Meta Keywords</th>
                                <td><?php echo!empty($pageData->seo_meta_keywords) ? $pageData->seo_meta_keywords : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Seo Meta Description</th>
                                <td><?php echo!empty($pageData->seo_meta_description) ? wordwrap($pageData->seo_meta_description , 172, "<br>") : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Page Status</th>
                                <td><?php echo!empty($pageData->page_status) ? 'Active' : 'In-Active'; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Created At</th>
                                <td><?php echo!empty($pageData->created_at) ? date("d M Y", strtotime($pageData->created_at))  : ''; ?></td>
                            </tr>
                        
                    </table>

                </div>                



            </div>
        </div>

    </div>
</div>
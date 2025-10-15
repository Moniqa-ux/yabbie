
<?php $CI = & get_instance(); ?>

<?php $postData->post_content = str_replace("<p>", "<p style='text-align: justify'>", $postData->post_content);  ?>



<?php $postData->seo_meta_description = str_replace("<p>", "<p style='text-align: justify'>", $postData->seo_meta_description);  ?>

<?php 
//    echo "<pre>";
//    print_r($pageData);
//    die();
?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">View Post</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Post</a>
            </li>
            
            <li class="active">
                <strong>View Post</strong>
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
                            <a href="<?php echo base_url('Mod/Post/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Posts</a>                    
                        </div>
                        
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Post/edit/'); echo!empty($postData->post_id) ? $postData->post_id : ''; ?>" style="" class="btn btn-white btn-single" > Edit Post</a>                    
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
                                <th width="40%">Post Title</th>
                                <td><?php echo!empty($postData->post_title) ? $postData->post_title : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Post Category</th>
                                <td><?php echo!empty($categoryName) ? $categoryName : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Post Sub Category</th>
                                <td><?php echo!empty($subCategoryName) ? $subCategoryName : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Post Display On Page </th>
                                <td><?php echo!empty($pageName) ? $pageName : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Post Slug</th>
                                <td><?php echo!empty($postData->post_slug) ? "<a href='". base_url() . $postData->post_slug ."' target='_blank'>". $postData->post_slug ."</a>"   : ''; ?></td>
                            </tr>

                            <tr>
                                <th width="40%">Post Layout</th>
                                <td><?php echo!empty($postData->post_layout) ? $postData->post_layout : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Page Content</th>
                                <td><?php echo!empty($postData->post_content) ? wordwrap($postData->post_content, 172, "<br>"): ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Banner Images</th>
                                <td><?php echo!empty($postData->post_image) ? '<img class="img-thumbnail img-responsive" style="width: 300px;" src="'.base_url('uploads/post_images/' . $postData->post_image).'">' : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Allow Comment</th>
                                <td><?php echo!empty($postData->allow_comment == 1) ? "Comments Allowed" : 'Comments Not Allowed'; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Seo Meta Title</th>
                                <td><?php echo!empty($postData->seo_meta_title) ? $postData->seo_meta_title : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Seo Meta Keywords</th>
                                <td><?php echo!empty($postData->seo_meta_keywords) ? $postData->seo_meta_keywords : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="40%">Seo Meta Description</th>
                                <td><?php echo!empty($postData->seo_meta_description) ? wordwrap($postData->seo_meta_description , 172, "<br>") : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Page Status</th>
                                <td><?php echo!empty($postData->post_status) ? 'Active' : 'In-Active'; ?></td>
                            </tr>
                            
                            <tr>
                                <th>Created At</th>
                                <td><?php echo!empty($postData->created_at) ? date("d M Y", strtotime($postData->created_at))  : ''; ?></td>
                            </tr>
                        
                    </table>

                </div>                



            </div>
        </div>

    </div>
</div>
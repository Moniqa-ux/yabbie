<style>
    .cke_contents{
        max-height: 350px;
    }
</style>

<?php
//    echo "<pre>";
//    print_r($pageData);
//    die();
?>
<?php $CI = & get_instance(); ?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">Edit Page</h1>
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
                <strong>Edit Page</strong>
            </li>

        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Edit Page</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Page/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Pages</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <span class="help-block" style="color: #cc3f44">Fields with * are required.</span>                
                <br>
                <form action="<?php echo base_url('Mod/Page/update') ?>" method="post" enctype="multipart/form-data" class="form-horizontal">

                    <ul class="nav nav-tabs nav-tabs-justified">
                        <li class="active">
                            <a href="#setting" data-toggle="tab">
                                <span class="visible-xs"><i class="fa fa-home"></i></span>
                                <span class="hidden-xs">Edit Page</span>
                            </a>
                        </li>

<li>
                            <a href="#Content_Media" data-toggle="tab">
                                <span class="visible-xs"><i class="fa-user"></i></span>
                                <span class="hidden-xs">Content Media</span>
                            </a>
                        </li>                        
                        
                        <li>
                            <a href="#seo" data-toggle="tab">
                                <span class="visible-xs"><i class="fa-user"></i></span>
                                <span class="hidden-xs">SEO</span>
                            </a>
                        </li>

                        <li>
                            <a href="#page_settings" data-toggle="tab">
                                <span class="visible-xs"><i class="fa-user"></i></span>
                                <span class="hidden-xs">Page Settings</span>
                            </a>
                        </li>

                    </ul>                    

                    <hr>

                    <div class="tab-content">

                        <div class="tab-pane active" id="setting">

                            <div class="form-group <?php echo (form_error('company')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Company <span style="color: red;" > * </span></label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="company">
                                        <option value="">Select Company</option>
                                        <?php foreach ($companies as $company): ?>
                                            <option <?php echo $CI->checkSelected('company', @$pageData->company_id, $data = @$company->id) ?> value="<?php echo $company->id ?>"><?php echo $company->company_name ?></option>                                   
                                        <?php endforeach; ?>
                                    </select>

                                    <input type="hidden" name="pageID" value="<?php echo ($pageData->page_id) ? base64_encode($pageData->page_id) : ''; ?>">                            
                                    <?php echo (form_error('company')) ? '<br>' . form_error('company', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                  
                                </div>
                            </div>

                            <div class="form-group-separator"></div>


                            <div class="form-group <?php echo (form_error('pageName')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Page Name <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" id="pageName" class="form-control" placeholder="Enter Page Name" name="pageName" value="<?php echo (set_value('pageName') || $CI->CheckEmpty('pageName')) ? (set_value('pageName')) : @$pageData->page_name; ?>">
                                    <?php echo (form_error('pageName')) ? '<br>' . form_error('pageName', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('pageSlug')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Page Slug <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" readonly="" id="pageSlug" class="form-control" placeholder="Enter Page Slug" name="pageSlug" value="<?php echo (set_value('pageSlug') || $CI->CheckEmpty('pageSlug')) ? (set_value('pageSlug')) : @$pageData->page_slug; ?>">
                                    <p class="help-block">Example: pagename.html.</p>                            
                                    <?php echo (form_error('pageSlug')) ? '<br>' . form_error('pageSlug', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('pageTitle')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Page Title <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Page Title" name="pageTitle" value="<?php echo (set_value('pageTitle') || $CI->CheckEmpty('pageTitle')) ? (set_value('pageTitle')) : @$pageData->page_title; ?>">
                                    <?php echo (form_error('pageTitle')) ? '<br>' . form_error('pageTitle', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('pageContent')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Page Content</label>

                                <div class="col-sm-8" <?php echo (!form_error('pageContent')) ? 'style="margin-top: -22px; margin-bottom: -28px"' : 'style="margin-top: -22px;"'; ?>>
                                    <textarea class="form-control ckeditor" name="pageContent" id="pageContent">
                                        <?php echo (set_value('pageContent') || $CI->CheckEmpty('pageContent')) ? (set_value('pageContent')) : @$pageData->page_content; ?>
                                    </textarea>
        <!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                                    <?php echo (form_error('pageContent')) ? form_error('pageContent', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('pageBannerImages')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Page Banner Images</label>

                                <div class="col-sm-8">

                                    <?php if ($pageData->banner_images): ?>
                                        <img style="margin-bottom: 10px;" class="img-thumbnail" src="<?php echo base_url('uploads/pages_images/' . $pageData->banner_images); ?>">
                                    <?php else: ?>
                                        <img style="margin-bottom: 10px;" class="img-thumbnail"  src="<?php echo base_url('uploads/pages_images/' . "no-image-available_1.png"); ?>" alt="No Image Available">
                                    <?php endif; ?>

                                    <input type="file" class="form-control" placeholder="Enter Page Banner Images" name="pageBannerImages" value="">
                                    <input type="hidden" class="form-control" placeholder="Enter Page Banner Images" name="pageBannerImage" value="<?php echo $pageData->banner_images ?>">
        <!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                                    <?php echo (form_error('pageBannerImages')) ? '<br>' . form_error('pageBannerImages', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                    <?php echo ($this->session->flashdata('file_error')) ? '<br><b class="text-danger">' . $this->session->flashdata('file_error') . '</b>' : ''; ?>                              

                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('status')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Page Status <span style="color: red;" > * </span></label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="status">
                                        <option <?php form_error('status') ? $_POST['status'] = 2 . 'selected' : ''; ?> value="">Select Page Status</option>
                                        <option <?php echo $CI->checkSelected('status', @$pageData->page_status, $data = 1) ?> value="1">Active</option>                                
                                        <option <?php echo $CI->checkSelected('status', @$pageData->page_status, $data = 0) ?> value="0">In-Active</option>                                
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
                                                
                                                
<?php                                                if (isset($_POST['content_images'])){ $get_files = $_POST['content_images'];

            foreach ($get_files as $key => $get_file){
                
                
                echo  $html = '<tr>
                            <td style="width: 300px; text-align: center; vertical-align: middle"><a target="_blank" href="'. base_url('uploads/media_files/') . $get_file . '"><img width="50" height="50" src="'. base_url('uploads/media_files/') . $get_file . '"></a></td>
                            <td style="width: 300px; vertical-align: middle; text-align: center;"><input class="form-control" readonly="" type="text" id="'.$key.'" value="'. base_url('uploads/media_files/') . $get_file . '"></td>
                            <td style="width: 300px; vertical-align: middle; text-align: center"><button onclick="copyTextLink(' . "'$key'" .')" id="clicktoCopy" type="button" class="btn btn-success">Click to Copy</button></td>
                            <td style="text-align: center; vertical-align: middle"><button type="button" onclick="deleteContentImage(' . "'$get_file'" .')" class="btn btn-danger"><i class="fa fa-times-circle"></i></button></td>
                            <input type="hidden" value="'. $get_file .'" name="content_images[]">
                        </tr>';
                
            }
            
        
        }else {  echo "<tr id='No_File_Exists'><td colspan='4'>No File Exists</td></tr>";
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

                            <h4 style="border-bottom: 2px #cc3f44; font-weight: bolder; color: #0c80a2; margin-top: 5px; margin-bottom: 3px">Page SEO Information</h4>
                            <hr style="width: 20%; float: left; margin-bottom: 10px; margin-top: 10px;"><br><br>
                            <div class="form-group <?php echo (form_error('seoMetaTitle')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Seo Meta Title</label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Seo Meta Title" name="seoMetaTitle" value="<?php echo (set_value('seoMetaTitle') || $CI->CheckEmpty('seoMetaTitle')) ? (set_value('seoMetaTitle')) : @$pageData->seo_meta_title; ?>">
        <!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                                    <?php echo (form_error('seoMetaTitle')) ? '<br>' . form_error('seoMetaTitle', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>                    

                            <div class="form-group <?php echo (form_error('seoMetaKeywords')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Seo Meta Keywords</label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Seo Meta Keywords" name="seoMetaKeywords" value="<?php echo (set_value('seoMetaKeywords') || $CI->CheckEmpty('seoMetaKeywords')) ? (set_value('seoMetaKeywords')) : @$pageData->seo_meta_keywords; ?>">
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
                                        <?php echo (set_value('seoMetaDescription') || $CI->CheckEmpty('seoMetaDescription')) ? (set_value('seoMetaDescription')) : @$pageData->seo_meta_description; ?>
                                    </textarea>
        <!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                                    <?php echo (form_error('seoMetaDescription')) ? form_error('seoMetaDescription', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>
                        </div>

                        <div class="tab-pane" id="page_settings">

                            <h4 style="border-bottom: 2px #cc3f44; font-weight: bolder; color: #0c80a2; margin-top: 5px; margin-bottom: 3px">PAGE SETTINGS</h4>
                            <hr style="width: 20%; float: left; margin-bottom: 10px; margin-top: 10px;"><br><br>                            

                            <div class="form-group <?php echo (form_error('pageLayout')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Page Layout <span style="color: red;" > * </span></label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="pageLayout">
                                        <option <?php form_error('pageLayout') ? $_POST['pageLayout'] = 2 . 'selected' : ''; ?> value="">Select Page Layout</option>
                                        <option <?php echo $CI->checkSelected('pageLayout', @$pageData->page_layout, $data = "Default") ?> value="Default">Default</option>                                
                                    </select>

                                    <?php echo (form_error('pageLayout')) ? '<br>' . form_error('pageLayout', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                  
                                </div>
                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('allowComments')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Allow Comments</label>

                                <div class="col-sm-1">
                                    <input style="margin: 4px -17px 0;" type="checkbox" class="form-control" placeholder="Enter Allow Comments" value="1" name="allowComments" <?php echo (set_value('allowComments') || $CI->CheckEmpty('allowComments')) ? "checked=''" : ($pageData->allow_comment) ? "checked=''" : ''; ?> <?php echo ( set_value('allowComments') ? "checked=''" : "" ); ?>>
                                    <?php echo (form_error('allowComments')) ? '<br>' . form_error('allowComments', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>
                            
                            <div class="form-group <?php echo (form_error('pageType')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Page Type <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">

                                    <select class="form-control" name="pageType">
                                        <option <?php form_error('pageType') ? $_POST['pageType'] = 2 . 'selected' : ''; ?> value="">Select Page Type</option>
                                        <option <?php echo $CI->checkSelected('pageType', @$pageData->page_type, $data = "Single") ?> value="Single">Single</option>
                                        <option <?php echo $CI->checkSelected('pageType', @$pageData->page_type, $data = "Dimensional") ?> value="Dimensional">Dimensional</option>                                
                                    </select>

                                    <?php echo (form_error('pageType')) ? '<br>' . form_error('pageType', "<b class='text-danger'>", '</b>') : ''; ?>                              

                                </div>

                            </div>
                           

                            <div class="form-group-separator"></div>                    

                            <div class="form-group <?php echo (form_error('parentPage')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Parent Page </label>

                                <div class="col-sm-8">

                                    <select class="form-control" name="parentPage">

                                        <option <?php form_error('parentPage') ? $_POST['parentPage'] = 0 . 'selected' : ''; ?> value="">Select Parent Page</option>
                                        <option <?php echo (isset($_POST['parentPage']) && $_POST['parentPage'] == 'No Parent Page') ? 'selected' : 'selected'; ?> value="No Parent Page">No Parent Page</option>                                

                                        <?php foreach ($pages as $page): ?>
                                            <option <?php echo (isset($_POST['parentPage']) && $_POST['parentPage'] == $page->page_id) ? 'selected' : ''; ?> value="<?php echo $page->page_id ?>"><?php echo $page->page_name ?></option>
                                            <option <?php echo $CI->checkSelected('parentPage', @$pageData->parent_page, $data = $page->page_id) ?> value="<?php echo $page->page_id ?>"><?php echo $page->page_name ?></option>                                            
                                        <?php endforeach; ?>

                                    </select>

                                    <?php echo (form_error('parentPage')) ? '<br>' . form_error('parentPage', "<b class='text-danger'>", '</b>') : ''; ?>                              

                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('pageOrder')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Page Order</label>

                                <div class="col-sm-8">
                                    <input type="number" min="1" class="form-control" placeholder="Enter Page Order" name="pageOrder" value="<?php echo (set_value('pageOrder') || $CI->CheckEmpty('pageOrder') || @$pageData->page_order == 0) ? (set_value('pageOrder')) : @$pageData->page_order; ?>">
                                    <?php echo (form_error('pageOrder')) ? '<br>' . form_error('pageOrder', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>                            
                            
                        </div>

                        <div class="form-group-separator"></div>                    

                        <div class="form-group">

                            <div class="col-sm-6" style="margin-left: 17%">
                                <button type="submit" class="btn btn-single btn-blue">Edit Page</button>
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
                    if (response){
                        $this.val('');
                        $('#cont_images tbody #No_File_Exists').hide();
                        $('#cont_images tbody').prepend(response);
                        
                    }else{
                        $this.val('');
                        $('#cont_images tbody').html('<tr><td colspan="4">No File Exists</td></tr>');
                    }
                }
            });

        });             
        
    });


function copyTextLink(inputId) {

        var copyText = $('#' + inputId);
        copyText.val();
        copyText.select();
        document.execCommand("copy");

}

function deleteContentImage(id){
    
    var arr = $('input[name="content_images[]"]').map(function () { return this.value;}).get();
            $.ajax({
                url: "<?php echo base_url('Mod/Media/deleteContentImage') ?>",
                type: 'POST',
                data: {imagename: id, content_images: arr },
                success: function (response) {
                    if (response){
                        $('#cont_images tbody').html('');
                        $('#cont_images tbody').prepend(response);
                    }else{
                        $('#cont_images tbody').html('');
                        $('#cont_images tbody').html('<tr><td colspan="4">No File Exists</td></tr>');
                    }

                }
            });
    
    
   
    
    
}


function MediaContent(){ 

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



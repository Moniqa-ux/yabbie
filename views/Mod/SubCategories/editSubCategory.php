<style>

    .cke_contents{
        max-height: 400px;
    }

</style>

<?php $CI = & get_instance(); ?>
<?php // $CI->print_array($vendorData); ?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">Edit Sub Category</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">

            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>

            <li>
                <a href="#">Sub Categories</a>
            </li>
            
            

            <li class="active">
                <strong>Edit Sub Categories</strong>
            </li>

        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Edit Sub Category</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/SubCategories/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Sub Category</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <span class="help-block" style="color: #cc3f44">Fields with * are required.</span>                
                <br>
                <form action="<?php echo base_url('Mod/SubCategories/update') ?>" method="post" enctype="multipart/form-data" class="form-horizontal">

                    <ul class="nav nav-tabs nav-tabs-justified">
                        <li class="active">
                            <a href="#setting" data-toggle="tab">
                                <span class="visible-xs"><i class="fa fa-home"></i></span>
                                <span class="hidden-xs">Add Sub Category</span>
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
                                            <option <?php echo $CI->checkSelected('company', @$categoryData->company_id, $data = @$company->id) ?> value="<?php echo $company->id ?>"><?php echo $company->company_name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    
                                    <input type="hidden" name="subcategoryID" value="<?php echo ($categoryData->sub_category_id) ? base64_encode($categoryData->sub_category_id) : ''; ?>">
                                    
                                    <?php echo (form_error('company')) ? '<br>' . form_error('company', "<b class='text-danger'>", '</b>') : ''; ?>                                                      `                            
                                </div>
                            </div>


                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('company')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Category<span style="color: red;" > * </span></label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="category">
                                        <option value="">Select Category</option>
                                        <?php foreach ($categeries as $categery): ?>
                                            <option <?php echo $CI->checkSelected('category', @$categoryData->category_id, $data = @$categery->category_id) ?> value="<?php echo $categery->category_id ?>"><?php echo $categery->category_name ?></option>                                           
                                        <?php endforeach; ?>
                                    </select>

                                    <?php echo (form_error('category')) ? '<br>' . form_error('category', "<b class='text-danger'>", '</b>') : ''; ?>                                                                                
                                </div>
                            </div>                            
                            
                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('CategoryName')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3">Sub Category Name <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" id="categoryName" class="form-control" placeholder="Enter Sub Category Name" name="CategoryName" value="<?php echo (set_value('CategoryName') || $CI->CheckEmpty('CategoryName')) ? (set_value('CategoryName')) : @$categoryData->sub_category_name; ?>">
                                    <?php echo (form_error('CategoryName')) ? '<br>' . form_error('CategoryName', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('CategoryShortName')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3">Sub Category Short Name </label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Sub Category Short Name" name="CategoryShortName" value="<?php echo (set_value('CategoryShortName') || $CI->CheckEmpty('CategoryShortName')) ? (set_value('CategoryShortName')) : @$categoryData->sub_category_shortname; ?>">
                                    <?php echo (form_error('CategoryShortName')) ? '<br>' . form_error('CategoryShortName', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('CategorySlug')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3">Sub Category Slug <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="categorySlug" readonly="" placeholder="Enter Sub Category Slug" name="CategorySlug" value="<?php echo (set_value('CategorySlug') || $CI->CheckEmpty('CategorySlug')) ? (set_value('CategorySlug')) : @$categoryData->sub_category_slug; ?>">
                                    <p class="help-block">Example: vendorname.html.</p>                            
                                    <?php echo (form_error('CategorySlug')) ? '<br>' . form_error('CategorySlug', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('CategoryTitle')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3">Sub Category Title <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Sub Category Title" name="CategoryTitle" value="<?php echo (set_value('CategoryTitle') || $CI->CheckEmpty('CategoryTitle')) ? (set_value('CategoryTitle')) : @$categoryData->sub_category_title; ?>">
                                    <?php echo (form_error('CategoryTitle')) ? '<br>' . form_error('CategoryTitle', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('CategoryShortDescription')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3">Sub Category Short Description <span style="color: red;" > * </span></label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Sub Category Short Description" name="CategoryShortDescription" value="<?php echo (set_value('CategoryShortDescription') || $CI->CheckEmpty('CategoryShortDescription')) ? (set_value('CategoryShortDescription')) : @$categoryData->sub_category_short_description; ?>">
                                    <?php echo (form_error('CategoryShortDescription')) ? '<br>' . form_error('CategoryShortDescription', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>


                            <div class="form-group <?php echo (form_error('CategoryDescription')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3">Sub Category Description<span style="color: red;" > * </span></label>

                                <div class="col-sm-8" <?php echo (!form_error('CategoryDescription')) ? 'style="margin-top: -22px; margin-bottom: -28px"' : 'style="margin-top: -22px;"'; ?>>

                                    <textarea class="form-control ckeditor" name="CategoryDescription">
                                        <?php echo (set_value('CategoryDescription') || $CI->CheckEmpty('CategoryDescription')) ? (set_value('CategoryDescription')) : @$categoryData->sub_category_description; ?>
                                    </textarea>

<!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                                    <?php echo (form_error('CategoryDescription')) ? form_error('CategoryDescription', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('Image') || $this->session->flashdata('file_error')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3">Sub Category Image<span style="color: red;" > * </span></label>

                                <div class="col-sm-8">

                                    <?php if ($categoryData->sub_category_image): ?>
                                        <img style="margin-bottom: 10px;" class="img-thumbnail" src="<?php echo base_url('uploads/sub_categories_images/' . $categoryData->sub_category_image); ?>">
                                    <?php else: ?>
                                        <img style="margin-bottom: 10px;" class="img-thumbnail"  src="<?php echo base_url('uploads/vendors_images/' . "no-image-available_1.png"); ?>" alt="No Image Available">
                                    <?php endif; ?>

                                    <input type="file" class="form-control" placeholder="Enter Sub Category Image" name="Image" value="<?php echo set_value('Image'); ?>">
                                    <input type="hidden" class="form-control" placeholder="Enter Sub Category Image" name="Image" value="<?php echo $categoryData->sub_category_image ?>">   

                                    <?php echo (form_error('Image')) ? '<br>' . form_error('Image', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                    <?php echo ($this->session->flashdata('file_error')) ? '<br><b class="text-danger">' . $this->session->flashdata('file_error') . '</b>' : ''; ?>                              

                                </div>

                            </div>
                            
                            <div class="form-group-separator"></div>

                            <div class="form-group <?php echo (form_error('status')) ? 'has-error' : ''; ?>">
                                <label class="col-sm-3 control-label" style="text-align: left">Sub Category Status <span style="color: red;" > * </span></label>

                                <div class="col-sm-8" style="">

                                    <select class="form-control" name="status">
                                        <option <?php form_error('status') ? $_POST['status'] = 2 . 'selected' : ''; ?> value="">Select Sub Category Status</option>
                                        <option <?php echo $CI->checkSelected('status', @$categoryData->sub_category_status, $data = 1) ?>  value="1">Active</option>                                
                                        <option <?php echo $CI->checkSelected('status', @$categoryData->sub_category_status, $data = 0) ?> value="0">In-Active</option>
                                    </select>

                                    <?php echo (form_error('status')) ? '<br>' . form_error('status', "<b class='text-danger'>", '</b>') : ''; ?>                                                      `                            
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

                            <div class="form-group-separator"></div>
                            <h4 style="border-bottom: 2px #cc3f44; font-weight: bolder; color: #0c80a2; margin-top: 5px; margin-bottom: 3px">Sub Category SEO Information</h4>
                            <hr style="width: 20%; float: left; margin-bottom: 10px; margin-top: 10px;"><br><br>
                            <div class="form-group <?php echo (form_error('seoMetaTitle')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Seo Meta Title</label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Seo Meta Title" name="seoMetaTitle" value="<?php echo (set_value('seoMetaTitle') || $CI->CheckEmpty('seoMetaTitle')) ? (set_value('seoMetaTitle')) : @$categoryData->seo_meta_title; ?>">
        <!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                                    <?php echo (form_error('seoMetaTitle')) ? '<br>' . form_error('seoMetaTitle', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                            <div class="form-group-separator"></div>                    

                            <div class="form-group <?php echo (form_error('seoMetaKeywords')) ? 'has-error' : ''; ?> ">

                                <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Seo Meta Keywords</label>

                                <div class="col-sm-8">
                                    <input type="text" class="form-control" placeholder="Enter Seo Meta Keywords" name="seoMetaKeywords" value="<?php echo (set_value('seoMetaKeywords') || $CI->CheckEmpty('seoMetaKeywords')) ? (set_value('seoMetaKeywords')) : @$categoryData->seo_meta_keywords; ?>">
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
                                        <?php echo (set_value('seoMetaDescription') || $CI->CheckEmpty('seoMetaDescription')) ? (set_value('seoMetaDescription')) : @$categoryData->seo_meta_description; ?>
                                    </textarea>
        <!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                                    <?php echo (form_error('seoMetaDescription')) ? form_error('seoMetaDescription', "<b class='text-danger'>", '</b>') : ''; ?>                              
                                </div>

                            </div>

                        </div>                    

                    </div>
                    
                        <div class="form-group-separator"></div>                    

                        <div class="form-group">

                            <div class="col-sm-6" style="margin-left: 17%">
                                <button type="submit" class="btn btn-single btn-blue">Edit Sub Category</button>
                            </div>

                        </div>



                </form>

        </div>

    </div>
</div>
</div>


<script type="text/javascript">


$(document).ready(function(){
  $("#categoryName").change(function(){
      
    var categoryName = $("#categoryName").val();

 jQuery.ajax({
     
    url: "<?php echo base_url('Mod/Categories/seo_friendly_url') ?>",
    type: 'POST',
    data: {seo_sulg: categoryName},
    
    success:function(data)
    {
        categoryName = $("#categorySlug").val(data);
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

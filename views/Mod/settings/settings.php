<?php $CI = & get_instance(); ?>

<style>

    .cke_contents{
        max-height: 160px;
    }

</style>
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Settings</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">

            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>

            <li class="active">
                <strong>Site Settings</strong>
            </li>

        </ol>

    </div>

</div>

            <?php if($this->session->flashdata('SuccessUpdateSettings')): ?>
            
                <div class="alert alert-success">
                    <p style="color: white"><strong>Success!</strong> Settings Record Has Been Updated.</p>
                </div>
            
            <?php endif; ?> 


                    <?php if (validation_errors()): ?>
                       <div class="alert alert-danger">
                           <?php echo validation_errors() ?>
                       </div>
                    <?php endif ?> 

                    <?php 
                        if ($this->session->flashdata('errors')): 
                        $errors = $this->session->flashdata('errors');
                    ?>
                    
                    <div class="alert alert-danger">
                        <strong>Errors!</strong>
                        <?php 
                        
                            foreach ($errors as $error){
                                echo implode('<br>', $error); 
                            }
                        ?>
                    </div>                    
                    
                    <?php endif; ?>



<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Site Settings</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Settings/index'); ?>" style="" class="btn btn-white btn-single" > Site Settings</a>                    
                        </div>
                    </div>
                </div>

            </div>

            
            <div class="panel-body">

                <div class="row">
                    
                    <form action="<?php echo base_url('Mod/Settings/submit'); ?>" method="post" enctype="multipart/form-data" class="form-horizontal" >
                    
                    
                    
                    <div class="col-md-12">

                        <ul class="nav nav-tabs nav-tabs-justified">
                            <li class="active">
                                <a href="#setting" data-toggle="tab">
                                    <span class="visible-xs"><i class="fa fa-home"></i></span>
                                    <span class="hidden-xs">Setting</span>
                                </a>
                            </li>
                            <li>
                                <a href="#seo" data-toggle="tab">
                                    <span class="visible-xs"><i class="fa-user"></i></span>
                                    <span class="hidden-xs">SEO</span>
                                </a>
                            </li>
                            <li>
                                <a href="#contactinfo" data-toggle="tab">
                                    <span class="visible-xs"><i class="fa-envelope-o"></i></span>
                                    <span class="hidden-xs">Contact Info</span>
                                </a>
                            </li>

                        </ul>
                        
                        <hr>

                        <div class="tab-content">

                            <div class="tab-pane active" id="setting">

                                <div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Site Title</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="title" value="<?php echo (set_value('title') || $CI->CheckEmpty('title')) ? (set_value('title')) : @$settings[17]->value; ?>">
                                        </div>
                                    </div>

                                    <div class="form-group-separator"></div>

                                    <div class="form-group">

                                        <label class="col-sm-2 control-label">Website Logo</label>
                                        <div class="compose-message-editor col-sm-8">
                                            <input type="file" class="form-control" name="logo">
                                        </div>

                                        <div class="col-sm-2">
                                            <img src="<?php echo @$settings[11]->value ?>" class="img-inline userpic-32" width="40">                                            
                                        </div>

                                    </div>
                                    
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Website Favicon </label>
                                        <div class="compose-message-editor col-sm-8">
                                            <input type="file" class="form-control" name="favicon">
                                        </div>
                                        <div class="col-sm-2">
                                            <img src="<?php echo @$settings[4]->value ?>" class="img-inline userpic-32" width="40">
                                        </div>

                                    </div>
                                    
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Webmaster Email</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="webmaster_email" value="<?php echo (set_value('webmaster_email') || $CI->CheckEmpty('webmaster_email')) ? (set_value('webmaster_email')) : @$settings[20]->value; ?>">                                            
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Copyright</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="copyright" value="<?php echo (set_value('copyright') || $CI->CheckEmpty('copyright')) ? (set_value('copyright')) : @$settings[1]->value; ?>">                                            
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Description</label>
                                        <div class="compose-message-editor col-sm-10">
                                            <textarea class="form-control" name="description" rows="5" cols="4"><?php echo (set_value('description') || $CI->CheckEmpty('description')) ? (set_value('description')) : @$settings[2]->value; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                </div>

                            </div>                            

                            <div class="tab-pane" id="seo">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Meta Keywords</label>
                                    <div class="compose-message-editor col-sm-10">
                                        <textarea class="form-control" cols="4" rows="6" name="meta_keywords"><?php echo (set_value('meta_keywords') || $CI->CheckEmpty('meta_keywords')) ? (set_value('meta_keywords')) : @$settings[14]->value; ?></textarea>                                        
                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Meta Description</label>
                                    <div class="compose-message-editor col-sm-10">
                                        <textarea class="form-control" cols="4" rows="6" name="meta_description"><?php echo (set_value('meta_description') || $CI->CheckEmpty('meta_description')) ? (set_value('meta_description')) : @$settings[13]->value; ?></textarea>                                        
                                    </div>
                                </div>
                                <div class="form-group-separator"></div>


                            </div>

                            <div class="tab-pane" id="contactinfo">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Address</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="address" value="<?php echo (set_value('address') || $CI->CheckEmpty('address')) ? (set_value('address')) : @$settings[0]->value; ?>">                                            
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Longitude</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control" name="longitude" value="<?php echo (set_value('longitude') || $CI->CheckEmpty('longitude')) ? (set_value('longitude')) : @$settings[12]->value; ?>">                                            

                                    </div>

                                    <label class="col-sm-2 control-label" for="field-1"> Latitude</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control" name="latitude" value="<?php echo (set_value('latitude') || $CI->CheckEmpty('latitude')) ? (set_value('latitude')) : @$settings[9]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">

                                    <label class="col-sm-2 control-label" for="field-1"> Phone</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="phone" value="<?php echo (set_value('phone') || $CI->CheckEmpty('phone')) ? (set_value('phone')) : @$settings[15]->value; ?>">                                            
                                    </div>

                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Whatsapp</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="whatsapp" value="<?php echo (set_value('whatsapp') || $CI->CheckEmpty('whatsapp')) ? (set_value('whatsapp')) : @$settings[22]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Skype</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="skype" value="<?php echo (set_value('skype') || $CI->CheckEmpty('skype')) ? (set_value('skype')) : @$settings[16]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Your Website</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="website" value="<?php echo (set_value('website') || $CI->CheckEmpty('website')) ? (set_value('website')) : @$settings[21]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Facebook Account</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="facebook" value="<?php echo (set_value('facebook') || $CI->CheckEmpty('facebook')) ? (set_value('facebook')) : @$settings[3]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>


                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Google Plus Account</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="google_plus" value="<?php echo (set_value('google_plus') || $CI->CheckEmpty('google_plus')) ? (set_value('google_plus')) : @$settings[6]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Twitter Account</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="twitter" value="<?php echo (set_value('twitter') || $CI->CheckEmpty('twitter')) ? (set_value('twitter')) : @$settings[18]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Linkedin Account</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="linkedin" value="<?php echo (set_value('linkedin') || $CI->CheckEmpty('linkedin')) ? (set_value('linkedin')) : @$settings[10]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Instagram Account</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="instagram" value="<?php echo (set_value('instagram') || $CI->CheckEmpty('instagram')) ? (set_value('instagram')) : @$settings[7]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label" for="field-1"> Youtube Account</label>

                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="youtube" value="<?php echo (set_value('youtube') || $CI->CheckEmpty('youtube')) ? (set_value('youtube')) : @$settings[23]->value; ?>">                                            

                                    </div>
                                </div>
                                <div class="form-group-separator"></div>


                            </div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label"></label>

                                <div class="col-sm-10">
                                    <input type="submit" class="btn btn-secondary " name="submit" value="Submit">
                                    <a href="<?php echo site_url('Mod/Admin/dashboard'); ?>" class="btn btn-danger">Cancel</a>
                                </div>
                            </div>                            


                        </div>


                    </div>
</form>

                </div>


            </div>
        </div>                






    </div>

</div>





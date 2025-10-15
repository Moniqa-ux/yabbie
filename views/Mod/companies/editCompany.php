<?php $CI = & get_instance(); ?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">Edit Company</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            <li>

                <a href="#">Companies</a>
            </li>
            <li class="active">

                <strong>Edit Company</strong>
            </li>
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Edit Company</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Companies/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Companies</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <span class="help-block" style="color: #cc3f44">Fields with * are required.</span>                
                <br>
                <form action="<?php echo base_url('Mod/Companies/update') ?>" method="post" enctype="multipart/form-data" class="form-horizontal">


                    <div class="form-group <?php echo (form_error('companyName')) ? 'has-error' : ''; ?> ">

                        <label class="col-sm-3 control-label" style="text-align: left" for="field-3"> Company Name <span style="color: red;" > * </span></label>

                        <div class="col-sm-4">
                            <input type="text" class="form-control" placeholder="Enter Company Name" name="companyName" value="<?php echo (set_value('companyName') || $CI->CheckEmpty('companyName')) ? (set_value('companyName')) : @$campanyData->company_name; ?>">
<!--                            <p class="help-block">Example block-level help text here. Emails inputs are validated on native HTML5 forms.</p>-->
                            <input type="hidden" name="companyid" value="<?php echo ($campanyData->id) ? base64_encode($campanyData->id) : ''; ?>">                            
                            <?php echo (form_error('companyName')) ? '<br>' . form_error('companyName', "<b class='text-danger'>", '</b>') : ''; ?>                              
                        </div>

                    </div>

                    <div class="form-group-separator"></div>

                    <div class="form-group <?php echo (form_error('status')) ? 'has-error' : ''; ?>">
                        <label class="col-sm-3 control-label" style="text-align: left">Company Status <span style="color: red;" > * </span></label>

                        <div class="col-sm-4">


                            <select class="form-control" name="status">
                                <option <?php form_error('status') ? $_POST['status'] = 2 . 'selected' : ''; ?> value="">Select Company Status</option>
                                <option <?php echo $CI->checkSelected('status', $campanyData->status, $data = 1) ?> value="1">Active</option>
                                <option <?php echo $CI->checkSelected('status', $campanyData->status, $data = 0) ?> value="0">In-Active</option>
                            </select> 

                            <?php echo (form_error('status')) ? '<br>' . form_error('status', "<b class='text-danger'>", '</b>') : ''; ?>                                                      `                            
                            
                        </div>
                    </div>

                    <div class="form-group-separator"></div>                    

                    <div class="form-group">

                        <div class="col-sm-6" style="margin-left: 17%">
                            <button type="submit" class="btn btn-single btn-blue">Edit Company</button>
                        </div>

                    </div>


                </form>

            </div>
        </div>

    </div>
</div>




<?php $CI = & get_instance(); ?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">View Inquiry</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Inquires</a>
            </li>
            
            <li class="active">
                <strong>View Inquiry</strong>
            </li>
            
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">View Inquiry</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        
                        <div class="form-group pull-right" style="margin-left: 10px;">                       
                            <a href="<?php echo base_url('Mod/Inquiries/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Inquiries</a>                    
                        </div>
                        
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <div class="table-responsive" data-pattern="priority-columns" data-focus-btn-icon="fa-asterisk" data-sticky-table-header="true" data-add-display-all-btn="true" data-add-focus-btn="true">

                    <table cellspacing="0" class="table table-small-font table-bordered table-striped table-hover">
                        
                            <tr>
                                <th width="30%">Full Name</th>
                                <td><?php echo!empty($inquiryData->full_name) ? $inquiryData->full_name : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Email</th>
                                <td><?php echo!empty($inquiryData->email) ? $inquiryData->email : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Time to Call</th>
                                <td><?php echo!empty($inquiryData->time_to_call) ? $inquiryData->time_to_call : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Inquiry Type</th>
                                <td><?php echo!empty($inquiryData->inquiry_type) ? $inquiryData->inquiry_type : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Contact Number</th>
                                <td><?php echo!empty($inquiryData->contact_number) ? $inquiryData->contact_number : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Message</th>
                                <td style="text-align: justify"><?php echo!empty($inquiryData->message) ? wordwrap($inquiryData->message,120,"<br>\n") : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Status</th>
                                <td><?php echo!empty($inquiryData->status) ? 'Active' : 'In-Active'; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Created At</th>
                                <td><?php echo!empty($inquiryData->created_at) ? date("d M Y", strtotime($inquiryData->created_at))  : ''; ?></td>
                            </tr>
                        
                    </table>

                </div>                



            </div>
        </div>

    </div>
</div>




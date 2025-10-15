<?php $CI = & get_instance(); ?>

<div class="page-title">

    <div class="title-env">
        <h1 class="title">View Company</h1>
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

                <strong>View Company</strong>
            </li>
        </ol>

    </div>

</div>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">View Company</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        
                        <div class="form-group pull-right" style="margin-left: 10px;">                       
                            <a href="<?php echo base_url('Mod/Companies/manage'); ?>" style="" class="btn btn-white btn-single" > Manage Companies</a>                    
                        </div>
                        
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Companies/edit/'); echo!empty($campanyData->id) ? $campanyData->id : ''; ?>" style="" class="btn btn-white btn-single" > Edit Company</a>                    
                        </div>
                        
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <div class="table-responsive" data-pattern="priority-columns" data-focus-btn-icon="fa-asterisk" data-sticky-table-header="true" data-add-display-all-btn="true" data-add-focus-btn="true">

                    <table cellspacing="0" class="table table-small-font table-bordered table-striped table-hover">
                        
                            <tr>
                                <th width="30%">Company</th>
                                <td><?php echo!empty($campanyData->company_name) ? $campanyData->company_name : ''; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Company Status</th>
                                <td><?php echo!empty($campanyData->status) ? 'Active' : 'In-Active'; ?></td>
                            </tr>
                            
                            <tr>
                                <th width="30%">Created At</th>
                                <td><?php echo!empty($campanyData->created_at) ? date("d M Y", strtotime($campanyData->created_at))  : ''; ?></td>
                            </tr>
                        
                    </table>

                </div>                



            </div>
        </div>

    </div>
</div>




                        
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Manage Inquiries</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            <li>

                <a href="#">Inquiries</a>
            </li>
            <li class="active">
                <strong>Manage Inquiries</strong>
            </li>
        </ol>

    </div>

</div>

<?php if ($this->session->flashdata('inquiryDataError')): ?>

<div id="loginMsg"> 
    <div class="alert alert-danger">
        Inquiry Record not found. 
    </div>
</div>
                                
<?php endif; ?>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Manage Inquiries</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <!--<a href="<?php // echo base_url('Mod/Companies/add'); ?>" style="" class="btn btn-white btn-single" > Add Company</a>-->                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <table id="inquiries-data" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        
                        <tr>
                            <th>Sr #</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Time to Call</th>
                            <th>contact_number</th>
                            <th>Inquiry Type</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                        
                    </thead>

                    <tbody>
                        
                    </tbody>
                </table>

            </div>
        </div>                

    </div>
</div>





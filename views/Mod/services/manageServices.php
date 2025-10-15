                        
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Manage Services</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Services</a>
            </li>
            
            <li class="active">
                <strong>Manage Services</strong>
            </li>
            
        </ol>

    </div>

</div>

<?php if ($this->session->flashdata('ServicesDataError')): ?>

<div id="loginMsg"> 
    <div class="alert alert-danger">
        Service Record not found. 
    </div>
</div>
                                
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessUpdateServices')): ?>
<div id="loginMsg"> 
    <div class="alert alert-info">
        Services Record has been Updated.
    </div>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessServices')): ?>

<div id="loginMsg"> 
    <div class="alert alert-info">
        New Service Created.
    </div>
</div>

<?php endif; ?>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Manage Services</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Services/add'); ?>" style="" class="btn btn-white btn-single" > Add Services</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">
                <div class="table-responsive" style="border: 0">
                <table id="Services-data" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr #</th>
                            <th>Pack Name</th>
                            <th>Cate Name</th>
                            <th>Sub Cate</th>
                            <th>Slug</th>
                            <th>Price</th>
                            <th>Vat</th>
                            <th>Discount</th>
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
</div>





                        
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Manage Packages</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Packages</a>
            </li>
            
            <li class="active">
                <strong>Manage Packages</strong>
            </li>
            
        </ol>

    </div>

</div>

<?php if ($this->session->flashdata('PackageDataError')): ?>

<div id="loginMsg"> 
    <div class="alert alert-danger">
        Package Record not found. 
    </div>
</div>
                                
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessUpdatePackages')): ?>
<div id="loginMsg"> 
    <div class="alert alert-info">
        Package Record has been Updated.
    </div>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessPackages')): ?>

<div id="loginMsg"> 
    <div class="alert alert-info">
        New Package Created.
    </div>
</div>

<?php endif; ?>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Manage Packages</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Packages/add'); ?>" style="" class="btn btn-white btn-single" > Add Package</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">
                <div class="table-responsive" style="border: 0">
                <table id="package-data" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr #</th>
                            <th>Pack Name</th>
                            <th>Cate Name</th>
                            <th>Sub Cate Name</th>
                            <th>Slug</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <!--<th>Display on Home Page</th>-->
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





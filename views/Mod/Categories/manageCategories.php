                        
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Manage Categories</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Categories</a>
            </li>
            
            <li class="active">
                <strong>Manage Categories</strong>
            </li>
            
        </ol>

    </div>

</div>

<?php if ($this->session->flashdata('CategoryDataError')): ?>

<div id="loginMsg"> 
<div class="alert alert-danger">
    Category Record not found. 
</div>
</div>
                                
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessUpdateCategory')): ?>
<div id="loginMsg"> 
<div class="alert alert-info">
    Category Record has been Updated.
</div>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessCategory')): ?>

<div id="loginMsg"> 
<div class="alert alert-info">
    New Category Created.
</div>
</div>

<?php endif; ?>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Manage Categories</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Categories/add'); ?>" style="" class="btn btn-white btn-single" > Add Category</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <table id="Category-data" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr #</th>
                            <th>Company Name</th>
                            <th>Category Name</th>
                            <th>Category Slug</th>
                            <!--<th>Vendor Title</th>-->
                            <th>Category Status</th>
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





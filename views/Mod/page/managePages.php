                        
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Manage Pages</h1>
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
                <strong>Manage Pages</strong>
            </li>
            
        </ol>

    </div>

</div>

<?php if ($this->session->flashdata('pageDataError')): ?>

<div id="loginMsg"> 
<div class="alert alert-danger">
    Page Record not found. 
</div>
</div>
                                
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessUpdatePage')): ?>
<div id="loginMsg"> 
<div class="alert alert-info">
    Page Record has been Updated.
</div>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessPage')): ?>

<div id="loginMsg"> 
<div class="alert alert-info">
    New Page Created.
</div>
</div>

<?php endif; ?>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Manage Pages</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Page/add'); ?>" style="" class="btn btn-white btn-single" > Add Page</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <table id="pages-data" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr #</th>
                            <!--<th>Company Name</th>-->
                            <th>Page Name</th>
                            <!--<th>Page Slug</th>-->
                            <th>Page Type</th>
                            <th>Parent Page</th>
                            <th>Page Layout</th>
                            <th>Page Slug</th>
                            <th>Page Status</th>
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





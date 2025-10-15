<div class="page-title">

    <div class="title-env">
        <h1 class="title">Manage Posts</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Posts</a>
            </li>
            
            <li class="active">
                <strong>Manage Posts</strong>
            </li>
            
        </ol>

    </div>

</div>

<?php if ($this->session->flashdata('PostDataError')): ?>

<div id="loginMsg"> 
<div class="alert alert-danger">
    Post Record not found. 
</div>
</div>
                                
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessUpdatePost')): ?>
<div id="loginMsg"> 
<div class="alert alert-info">
    Post Record has been Updated.
</div>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('SuccessPost')): ?>

<div id="loginMsg"> 
<div class="alert alert-info">
    New Post Created.
</div>
</div>

<?php endif; ?>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 0px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Manage Posts</h3>
                </div>                

                <div class="col-md-6">
                    <div class="panel-options">
                        <div class="form-group pull-right">                       
                            <a href="<?php echo base_url('Mod/Post/add'); ?>" style="" class="btn btn-white btn-single" > Add Post</a>                    
                        </div>
                    </div>
                </div>

            </div>

            <div class="panel-body">

                <table id="post-data" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr #</th>
                            <th>Post Title</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <!--<th>Post Page</th>-->
                            <th>Post Slug</th>
                            <th>Post Status</th>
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





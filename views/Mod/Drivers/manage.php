                        
<div class="page-title">

    <div class="title-env">
        <h1 class="title">Manage Drivers</h1>
        <!--<p class="description">Plain text boxes, select dropdowns and other basic form elements</p>-->
    </div>

    <div class="breadcrumb-env">

        <ol class="breadcrumb bc-1">
            
            <li>
                <a href="#"><i class="fa-home"></i>Home</a>
            </li>
            
            <li>
                <a href="#">Drivers</a>
            </li>
            
            <li class="active">
                <strong>Manage Drivers</strong>
            </li>
            
        </ol>

    </div>

</div>

<?php if ($this->session->flashdata('DriversDataError')): ?>

<div id="loginMsg"> 
    <div class="alert alert-danger">
        Driver Record not found. 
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

<?php if ($this->session->flashdata('SuccessDriverApplications')): ?>

<div id="loginMsg"> 
    <div class="alert alert-info">
        <?php echo $this->session->flashdata('SuccessDriverApplications') ?>
    </div>
</div>

<?php endif; ?>

<div class="row">
    <div class="col-sm-12">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding-bottom: 20px">

                <div class="col-md-6">
                    <h3 class="panel-title" style="margin-top: 9px; margin-left: -14px">Manage Drivers</h3>
                </div>                

            </div>

            <div class="panel-body">
                <div class="table-responsive" style="border: 0">
                <table id="drivers-data" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr #</th>
                            <th>FLG ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Number</th>
                            <th>Email</th>
                            <th>Password</th>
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





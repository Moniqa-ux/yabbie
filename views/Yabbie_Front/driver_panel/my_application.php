        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">My Application</h4>
                    </div>
                    <div class="col-7 align-self-center">
                        <div class="d-flex align-items-center justify-content-end">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">My Application</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            
            <div class="container-fluid">
                
                <!-- ============================================================== -->
                <!-- Ravenue - page-view-bounce rate -->
                <!-- ============================================================== -->
                
                <style>

                    #mobile{
                        display: none;
                    }

                    @media screen and (max-width: 600px) {

                        #desktop{
                            display: none;
                        }

                        #mobile{
                            display: inline-block;
                        }

                    }
                    
                    
                </style>
                
                
                <div class="row">
                    <!-- column -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Driver Application</h4>
                            </div>
                            
                            <hr style="margin-top: -10px">
                            
                            <div class="table-responsive">
                                
                                <table class="table table-hover" id="desktop">
                                    <thead>
                                        <tr>
                                            <th>Application Ref #</th>
                                            <th>Application Name</th>
                                            <th>Status</th>
                                            <th>Submission Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        
                                        <tr style="font-size: 15px;">
                                            <?php if (isset($get_application_record[0])): ?>
                                            
                                                <td><?php echo $get_application_record[0]->application_code ?></td>
                                                <td><?php echo $get_application_record[0]->application_name ?></td>
                                                <td>
                                                    <?php echo ($get_application_record[0]->application_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_application_record[0]->application_status . '</span>' : '' ?>
                                                    <?php echo ($get_application_record[0]->application_status == "Completed") ? '<span class="label label-success label-rounded">' . $get_application_record[0]->application_status . '</span>' : '' ?>
                                                </td>
                                                <td><?php echo $get_application_record[0]->created_at ?></td>
                                                <td><a href="<?php echo base_url('my_documents'); ?>">View Documents</a></td>
                                                
                                            <?php else: ?>
                                                <td colspan="5">No Record Found!</td>
                                            <?php endif; ?>
                                        </tr>

                                    </tbody>
                                </table>
                                
                                <table class="table table-hover" id="mobile">
                                <?php if (isset($get_application_record[0])): ?>                                    
                                    
                                        <tr>
                                            <th>Application Ref #</th>
                                            <td><?php echo $get_application_record[0]->application_code ?></td>                                            
                                        </tr>
                                        
                                        <tr>
                                            <th>Application Name</th>
                                            <td><?php echo $get_application_record[0]->application_name ?></td>                                            
                                        </tr>                                            
                                        
                                        <tr>                                            
                                            <th>Status</th>
                                            <td>
                                                <?php echo ($get_application_record[0]->application_status == "Pending Verification") ? '<span class="label label-success label-rounded" style="background-color: #e59439">' . $get_application_record[0]->application_status . '</span>' : '' ?>
                                                <?php echo ($get_application_record[0]->application_status == "Completed") ? '<span class="label label-success label-rounded">' . $get_application_record[0]->application_status . '</span>' : '' ?>
                                            </td>                                            
                                        </tr>                                            
                                        
                                        <tr>                                            
                                            <th>Submission Date</th>
                                            <td><?php echo $get_application_record[0]->created_at ?></td>                                            
                                        </tr>                                            
                                        
                                        <tr>                                            
                                            <th>Action</th>
                                            <td><a href="<?php echo base_url('my_documents'); ?>">View Documents</a></td>                                            
                                        </tr>
                
                                        <?php else: ?>
                                            <td colspan="2">No Record Found!</td>
                                        <?php endif; ?>

                                </table>                                
                                
                                
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- ============================================================== -->
                <!-- Ravenue - page-view-bounce rate -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Recent comment and chats -->
                <!-- ============================================================== -->
                
                <!-- ============================================================== -->
                <!-- Recent comment and chats -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            

            <footer class="footer text-center">
<!--                All Rights Reserved by Nice admin. Designed and Developed by
                <a href="https://www.wrappixel.com">WrapPixel</a>.-->
            </footer>
            
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
            
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="<?php echo base_url('public/driver_panel'); ?>/assets/libs/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="<?php echo base_url('public/driver_panel'); ?>/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="<?php echo base_url('public/driver_panel'); ?>/assets/extra-libs/sparkline/sparkline.js"></script>
    <!--Wave Effects -->
    <script src="<?php echo base_url('public/driver_panel'); ?>/dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="<?php echo base_url('public/driver_panel'); ?>/dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="<?php echo base_url('public/driver_panel'); ?>/dist/js/custom.min.js"></script>
    <!--This page JavaScript -->
    <!--chartis chart-->
    <script src="<?php echo base_url('public/driver_panel'); ?>/assets/libs/chartist/dist/chartist.min.js"></script>
    <script src="<?php echo base_url('public/driver_panel'); ?>/assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>
    <script src="<?php echo base_url('public/driver_panel'); ?>/dist/js/pages/dashboards/dashboard1.js"></script>
    
    <script type="text/javascript">
        
        
        $(document).ready(function() {
            
            var vehicle_owner = $("#vehicle_owner").val();
            
            if (vehicle_owner == "Owner of the Vehicle"){
                
                $('#Vehicle_Logbook_V5_Page_1').show();
                $('#Vehicle_Logbook_V5_Page_2').show();
                $('#Vehicle_Logbook_V5_Page_3').show();
                $('#MOT_Certificate').show();
                $('#Insurance_Certificate').show();
                $('#PHV_Certificate').show();
                $('#Vehicle_Picture').show();
                $('#Hire_Agreement').hide();
                $('#Permission_Letter').hide();
            }

            if (vehicle_owner == "Rental/Hire Vehicle"){
                
                $('#Vehicle_Logbook_V5_Page_1').show();
                $('#Vehicle_Logbook_V5_Page_2').show();
                $('#Vehicle_Logbook_V5_Page_3').show();
                $('#MOT_Certificate').show();
                $('#Insurance_Certificate').show();
                $('#PHV_Certificate').show();
                $('#Vehicle_Picture').show();
                $('#Hire_Agreement').show();
                $('#Permission_Letter').show();                
                
            }
            
            if (vehicle_owner == ""){
                
                $('#Vehicle_Logbook_V5_Page_1').hide();
                $('#Vehicle_Logbook_V5_Page_2').hide();
                $('#Vehicle_Logbook_V5_Page_3').hide();
                $('#MOT_Certificate').hide();
                $('#Insurance_Certificate').hide();
                $('#PHV_Certificate').hide();
                $('#Vehicle_Picture').hide();
                $('#Hire_Agreement').hide();
                $('#Permission_Letter').hide();                
                
            }
            
        });
        
        $("#vehicle_owner").change(function(){   

            var vehicle_owner = $("#vehicle_owner").val();
            
            if (vehicle_owner == "Owner of the Vehicle"){
                
                $('#Vehicle_Logbook_V5_Page_1').show();
                $('#Vehicle_Logbook_V5_Page_2').show();
                $('#Vehicle_Logbook_V5_Page_3').show();
                $('#MOT_Certificate').show();
                $('#Insurance_Certificate').show();
                $('#PHV_Certificate').show();
                $('#Vehicle_Picture').show();
                $('#Hire_Agreement').hide();
                $('#Permission_Letter').hide();
            }

            if (vehicle_owner == "Rental/Hire Vehicle"){
                
                $('#Vehicle_Logbook_V5_Page_1').show();
                $('#Vehicle_Logbook_V5_Page_2').show();
                $('#Vehicle_Logbook_V5_Page_3').show();
                $('#MOT_Certificate').show();
                $('#Insurance_Certificate').show();
                $('#PHV_Certificate').show();
                $('#Vehicle_Picture').show();
                $('#Hire_Agreement').show();
                $('#Permission_Letter').show();                
                
            }
            
            if (vehicle_owner == ""){
                
                $('#Vehicle_Logbook_V5_Page_1').hide();
                $('#Vehicle_Logbook_V5_Page_2').hide();
                $('#Vehicle_Logbook_V5_Page_3').hide();
                $('#MOT_Certificate').hide();
                $('#Insurance_Certificate').hide();
                $('#PHV_Certificate').hide();
                $('#Vehicle_Picture').hide();
                $('#Hire_Agreement').hide();
                $('#Permission_Letter').hide();                
                
            }

            

        });

        
    </script>
    
    
</body>

</html>
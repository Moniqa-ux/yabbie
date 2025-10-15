<!DOCTYPE html>


<html>
    <head>
        <style>
            table {
                border-collapse: collapse;
            }
            th, td {
                border: 1px solid #ccc;
                padding: 10px;
                text-align: left;
            }
            tr:nth-child(even) {
                background-color: #eee;
            }
            tr:nth-child(odd) {
                background-color: #fff;
            }                                                   
        </style>
    </head>
    <body>

        <h2>Driver Submitted Their Documents</h2>
        <p>Driver Submitted below mentioned documents.</p>
        
        <table>

            <tr>
                <td>Driver Name</td>
                <td><?php echo $email_data['driver_first_name'] . ' ' . $email_data['driver_last_name'] ?></td>
            </tr>
            
            <tr>
                <td>Driver Application Ref #</td>
                <td><?php echo $email_data['driver_ref'] ?></td>
            </tr>

            <tr>
                <td>MOD Link</td>
                <td><a href="<?php echo base_url('Mod/DriverApplications/verify_documents/' . $email_data['driver_application_id']); ?>"><?php echo base_url('Mod/DriverApplications/verify_documents/' . $email_data['driver_application_id']); ?></a></td>
            </tr>
            
            <tr>
                <td>Documents Submission Date</td>
                <td><?php echo date('d-m-Y') ?></td>
            </tr>
            
        <?php if($email_data['profile_picture']): ?>            
            
            <tr>
                <td>Profile Picture</td>
                <td>Uploaded - Pending Verification</td>
            </tr>
            
        <?php endif; ?>                        

        <?php if($email_data['driving_license_front']): ?>            
            
            <tr>
                <td>Driving License Front</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['driving_license_back']): ?>                        
            
            <tr>
                <td>Driving Llicense Back</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['pco_license_certificate']): ?>            
            
            <tr>
                <td>PCO License Certificate</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['pco_card_front']): ?>            
            
            <tr>
                <td>PCO Card Front</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['pco_card_back']): ?>            
            
            <tr>
                <td>PCO Card Back</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['ni_number']): ?>            
            
            <tr>
                <td>NI Number</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
            <tr>
                <td>Are you the owner of the vehicle</td>
                <td><?php echo $email_data['are_you_the_owner_of_the_vehicle'] ?></td>
            </tr>

        <?php if($email_data['vehicle_logbook_v_five_page_one']): ?>            
            
            <tr>
                <td>Vehicle Logbook V5 Page One</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['vehicle_logbook_v_five_page_two']): ?>            
            
            <tr>
                <td>Vehicle Logbook V5 Page Two</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['vehicle_logbook_v_five_page_three']): ?>            
            
            <tr>
                <td>Vehicle Logbook V5 Page Three</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['mot_certificate']): ?>            
            
            <tr>
                <td>MOT Certificate</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['insurance_certificate']): ?>            
            
            <tr>
                <td>Insurance Certificate</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['phv_certificate']): ?>            
            
            <tr>
                <td>PHV Certificate</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['vehicle_picture']): ?>            
            
            <tr>
                <td>Vehicle Picture</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['hire_agreement']): ?>            
            
            <tr>
                <td>Hire Agreement</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                                    
            
        <?php if($email_data['permission_letter']): ?>            
            
            <tr>
                <td>Permission Letter</td>
                <td>Uploaded - Pending Verification</td>
            </tr>

        <?php endif; ?>                        
            
        </table>
    </body>
</html>                

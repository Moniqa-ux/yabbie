<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class DriverApplications extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function verify_documents(){
        
        $driver_application_id                              = ($this->uri->segment(4)) ? $this->uri->segment(4) : $this->input->post('driver_application_id');
        
        $get_application_record                             = ($driver_application_id) ? $this->Mods->getIdByName($table_name = 'driver_applications', $condition = 'application_id', $driver_application_id) : '';
        $get_driver_personal_documents_record               = isset($get_application_record[0]->application_id) ? $this->Mods->getIdByName($table_name = 'driver_personal_documents', $condition = 'driver_application_id', $get_application_record[0]->application_id) : '';
        $get_driver_vehicle_documents_record                = isset($get_application_record[0]->application_id) ? $this->Mods->getIdByName($table_name = 'driver_vehicle_documents', $condition = 'driver_application_id', $get_application_record[0]->application_id) : '';
        
        $application_code                                   = $get_application_record[0]->application_code;
        $this->data['application_code']                     = $application_code;
        $this->data['application_id']                       = $get_application_record[0]->application_id;

        $this->title                                        = "Admin - Verify Driver Documents";        
        $this->data['title']                                = $this->title;
        $this->data['get_application_record']               = $get_application_record;
        $this->data['get_driver_personal_documents_record'] = $get_driver_personal_documents_record;
        $this->data['get_driver_vehicle_documents_record']  = $get_driver_vehicle_documents_record;
        
        if ($this->form_validation->run('verify_documents') == FALSE) {
            $this->verify_documents_form();
        } else {

            $driver_personal_documents_data = array();
            $driver_vehicle_documents_data  = array();
            
            if ($this->input->post('profile_picture_status')){
                if ($this->input->post('profile_picture_status') == "Rejected"){
                    $driver_personal_documents_data['profile_picture_status'] = $this->input->post('profile_picture_status');
                    $driver_personal_documents_data['profile_picture']        = "";
                }else{
                    $driver_personal_documents_data['profile_picture_status'] = $this->input->post('profile_picture_status');
                }
            }
            
            if ($this->input->post('driving_license_status')){
                if ($this->input->post('driving_license_status') == "Rejected"){
                    $driver_personal_documents_data['driving_license_status'] = $this->input->post('driving_license_status');
                    $driver_personal_documents_data['driving_license_front']  = "";
                    $driver_personal_documents_data['driving_license_back']   = "";
                }else{
                    $driver_personal_documents_data['driving_license_status'] = $this->input->post('driving_license_status');                    
                }                
            }
            
            if ($this->input->post('pco_license_certificate_status')){
                if ($this->input->post('pco_license_certificate_status') == "Rejected"){
                    $driver_personal_documents_data['pco_license_status']       = $this->input->post('pco_license_certificate_status');                    
                    $driver_personal_documents_data['pco_license_certificate']  = "";                    
                }else{
                    $driver_personal_documents_data['pco_license_status'] = $this->input->post('pco_license_certificate_status');                                        
                }                
            }
            
            if ($this->input->post('pco_card_status')){
                if ($this->input->post('pco_card_status') == "Rejected"){
                    $driver_personal_documents_data['pco_card_status']  = $this->input->post('pco_card_status');                                        
                    $driver_personal_documents_data['pco_card_front']   = "";                                        
                    $driver_personal_documents_data['pco_card_back']    = "";                                        
                }else{
                    $driver_personal_documents_data['pco_card_status'] = $this->input->post('pco_card_status');                                        
                }                
            }
            
            if ($this->input->post('ni_number_status')){
                if ($this->input->post('ni_number_status') == "Rejected"){
                    $driver_personal_documents_data['ni_number_status'] = $this->input->post('ni_number_status');                                                            
                    $driver_personal_documents_data['ni_number']        = "";                                                            
                }else{
                    $driver_personal_documents_data['ni_number_status'] = $this->input->post('ni_number_status');                                                            
                }                
            }
 
            ///
            
            if ($this->input->post('vehicle_logbook_status')){
                if ($this->input->post('vehicle_logbook_status') == "Rejected"){
                    $driver_vehicle_documents_data['vehicle_logbook_status'] = $this->input->post('vehicle_logbook_status');
                    $driver_vehicle_documents_data['vehicle_logbook_v_five_page_one'] = "";
                    $driver_vehicle_documents_data['vehicle_logbook_v_five_page_two'] = "";
                    $driver_vehicle_documents_data['vehicle_logbook_v_five_page_three'] = "";
                }else{
                    $driver_vehicle_documents_data['vehicle_logbook_status'] = $this->input->post('vehicle_logbook_status');
                }
            }
            
            if ($this->input->post('mot_certificate_status')){
                if ($this->input->post('mot_certificate_status') == "Rejected"){
                    $driver_vehicle_documents_data['mot_certificate_status'] = $this->input->post('mot_certificate_status');                    
                    $driver_vehicle_documents_data['mot_certificate'] = "";                    
                }else{
                    $driver_vehicle_documents_data['mot_certificate_status'] = $this->input->post('mot_certificate_status');
                }
            }
            
            if ($this->input->post('insurance_certificate_status')){
                if ($this->input->post('insurance_certificate_status') == "Rejected"){
                    $driver_vehicle_documents_data['insurance_certificate_status'] = $this->input->post('insurance_certificate_status');
                    $driver_vehicle_documents_data['insurance_certificate'] = "";
                }else{
                    $driver_vehicle_documents_data['insurance_certificate_status'] = $this->input->post('insurance_certificate_status');
                }                
            }
            
            if ($this->input->post('phv_certificate_status')){
                if ($this->input->post('phv_certificate_status') == "Rejected"){
                    $driver_vehicle_documents_data['phv_certificate_status'] = $this->input->post('phv_certificate_status');
                    $driver_vehicle_documents_data['phv_certificate'] = "";
                }else{
                    $driver_vehicle_documents_data['phv_certificate_status'] = $this->input->post('phv_certificate_status');
                }                
            }
            
            if ($this->input->post('vehicle_picture_status')){
                if ($this->input->post('vehicle_picture_status') == "Rejected"){
                    $driver_vehicle_documents_data['vehicle_picture_status'] = $this->input->post('vehicle_picture_status');
                    $driver_vehicle_documents_data['vehicle_picture'] = "";
                }else{
                    $driver_vehicle_documents_data['vehicle_picture_status'] = $this->input->post('vehicle_picture_status');
                }                
            }
            
            if ($this->input->post('hire_agreement_status')){
                if ($this->input->post('hire_agreement_status') == "Rejected"){
                    $driver_vehicle_documents_data['hire_agreement_status'] = $this->input->post('hire_agreement_status');
                    $driver_vehicle_documents_data['hire_agreement'] = "";
                }else{
                    $driver_vehicle_documents_data['hire_agreement_status'] = $this->input->post('hire_agreement_status');
                }                
            }
            
            if ($this->input->post('permission_letter_status')){
                if ($this->input->post('permission_letter_status') == "Rejected"){
                    $driver_vehicle_documents_data['permission_letter_status'] = $this->input->post('permission_letter_status');
                    $driver_vehicle_documents_data['permission_letter'] = "";
                }else{
                    $driver_vehicle_documents_data['permission_letter_status'] = $this->input->post('permission_letter_status');
                }                
            }
            
            $update_driver_personal_documents    = $this->Mods->update($table_name = 'driver_personal_documents', $conditionField = array('id' => $get_driver_personal_documents_record[0]->id), $permissionId = $get_driver_personal_documents_record[0]->id, $data = $driver_personal_documents_data);                                                                        
            $update_driver_vehicle_documents     = $this->Mods->update($table_name = 'driver_vehicle_documents', $conditionField = array('id' => $get_driver_vehicle_documents_record[0]->id), $permissionId = $get_driver_vehicle_documents_record[0]->id, $data = $driver_vehicle_documents_data);                                

            $call_driver_personal_record         = isset($get_application_record[0]->application_id) ? $this->Mods->getIdByName($table_name = 'driver_personal_documents', $condition = 'driver_application_id', $get_application_record[0]->application_id) : '';
            $call_driver_vehicle_record          = isset($get_application_record[0]->application_id) ? $this->Mods->getIdByName($table_name = 'driver_vehicle_documents', $condition = 'driver_application_id', $get_application_record[0]->application_id) : '';

            
            if ($call_driver_vehicle_record[0]->are_you_the_owner_of_the_vehicle == "Rental/Hire Vehicle"){
                
                if ($call_driver_personal_record[0]->profile_picture_status == "Verified" && 
                    $call_driver_personal_record[0]->driving_license_status == "Verified" && 
                    $call_driver_personal_record[0]->pco_license_status == "Verified" && 
                    $call_driver_personal_record[0]->pco_card_status == "Verified" && 
                    $call_driver_personal_record[0]->ni_number_status == "Verified" && 
                    $call_driver_vehicle_record[0]->vehicle_logbook_status == "Verified" && 
                    $call_driver_vehicle_record[0]->mot_certificate_status == "Verified" && 
                    $call_driver_vehicle_record[0]->insurance_certificate_status == "Verified" && 
                    $call_driver_vehicle_record[0]->phv_certificate_status == "Verified" && 
                    $call_driver_vehicle_record[0]->vehicle_picture_status == "Verified" && 
                    $call_driver_vehicle_record[0]->hire_agreement_status == "Verified" && 
                    $call_driver_vehicle_record[0]->permission_letter_status == "Verified"
                ){

                    $application_data = array(
                        'application_status' => 'Completed',
                        'updated_at' => date('Y-m-d H:i:s'),
                    );

                    $update_application_status = $this->Mods->update($table_name = 'driver_applications', $conditionField = array('application_id' => $get_application_record[0]->application_id), $permissionId = $get_application_record[0]->application_id, $data = $application_data);                                        

                }else{

                    $application_data = array(
                        'application_status' => 'Pending Verification',
                        'updated_at' => date('Y-m-d H:i:s'),
                    );

                    $update_application_status = $this->Mods->update($table_name = 'driver_applications', $conditionField = array('application_id' => $get_application_record[0]->application_id), $permissionId = $get_application_record[0]->application_id, $data = $application_data);                                                            

                }
            }            
            
            if ($call_driver_vehicle_record[0]->are_you_the_owner_of_the_vehicle == "Owner of the Vehicle"){
                if ($call_driver_personal_record[0]->profile_picture_status == "Verified" && 
                        $call_driver_personal_record[0]->driving_license_status == "Verified" && 
                        $call_driver_personal_record[0]->pco_license_status == "Verified" && 
                        $call_driver_personal_record[0]->pco_card_status == "Verified" && 
                        $call_driver_personal_record[0]->ni_number_status == "Verified" && 
                        $call_driver_vehicle_record[0]->vehicle_logbook_status == "Verified" && 
                        $call_driver_vehicle_record[0]->mot_certificate_status == "Verified" && 
                        $call_driver_vehicle_record[0]->insurance_certificate_status == "Verified" && 
                        $call_driver_vehicle_record[0]->phv_certificate_status == "Verified" && 
                        $call_driver_vehicle_record[0]->vehicle_picture_status == "Verified"){

                    $application_data = array(
                        'application_status' => 'Completed',
                        'updated_at' => date('Y-m-d H:i:s'),
                    );
                    
                    $update_application_status = $this->Mods->update($table_name = 'driver_applications', $conditionField = array('application_id' => $get_application_record[0]->application_id), $permissionId = $get_application_record[0]->application_id, $data = $application_data);                                        
                    
                }else{

                    $application_data = array(
                        'application_status' => 'Pending Verification',
                        'updated_at' => date('Y-m-d H:i:s'),
                    );
                    
                    $update_application_status = $this->Mods->update($table_name = 'driver_applications', $conditionField = array('application_id' => $get_application_record[0]->application_id), $permissionId = $get_application_record[0]->application_id, $data = $application_data);                                                                                
                    
                }
            }            
            
            $this->session->set_flashdata('SuccessDriverApplications', 'Document Status Updated.');
            redirect(base_url('Mod/DriverApplications/manage'));
            
        }
        
    }
    
    public function verify_documents_form(){
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/DriverApplications/verify_documents');
        $this->load->view('Mod/footer/adminFooter');                
        
    }
    
    
    public function manage(){

        $this->title            = "Admin - Manage Driver Applications";        
        $this->data['title']    = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/DriverApplications/manage');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function download_driver_docs(){
        
        $this->load->helper('download');
        
        if (!empty($_POST['dir_path']) && !empty($_POST['file_name'])){
            
            $dir_path           = $this->input->post('dir_path');
            $file_name          = $this->input->post('file_name');
            
            $main_template_dir  = 'uploads/';
            $download_link      = base_url() . $main_template_dir . base64_decode($dir_path) . '/' . base64_decode($file_name);

            echo json_encode(array($download_link, base64_decode($file_name)));
            
        }
        
    }    
    
    public function adminLoadDriverApplicationsData() {

        $aColumns               = array('driver_applications.application_id', 'driver_applications.application_code', 'driver_signup.first_name', 'driver_signup.last_name', 'driver_applications.driver_id', 'driver_applications.application_name', 'driver_applications.application_status', 'driver_applications.created_at');
        $aColumns_for_sorting   = array('driver_applications.application_id', 'driver_applications.application_code', 'driver_signup.first_name', 'driver_signup.last_name', 'driver_applications.driver_id', 'driver_applications.application_name', 'driver_applications.application_status', 'driver_applications.created_at');
        $aColumns_for_loop      = array('application_code', 'first_name', 'application_name', 'application_status', 'created_at');

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "application_id";

        /* DB table to use */
        $sTable = "driver_applications";

        /*
         * Paging
         */
        
        $sLimit = "";
        if (isset($_GET['iDisplayStart']) && $_GET['iDisplayLength'] != '-1') {
            $sLimit = "LIMIT " . $_GET['iDisplayStart'] . ", " .
                    @$_GET['iDisplayLength'];
        }


        /*0
         * Ordering
         */
        $sOrder = "";
        if (isset($_GET['iSortCol_0'])) {
            $sOrder = "ORDER BY  ";
            for ($i = 0; $i < intval($_GET['iSortingCols']); $i++) {
                if ($_GET['bSortable_' . intval($_GET['iSortCol_' . $i])] == "true") {
                    $sOrder .= $aColumns_for_sorting[intval($_GET['iSortCol_' . $i])] . "
				 	" . $_GET['sSortDir_' . $i] . ", ";
                }
            }

            $sOrder = substr_replace($sOrder, "", -2);
            if ($sOrder == "ORDER BY") {
                $sOrder = "";
            }
        }

        /*
         * Filtering
         * NOTE this does not match the built-in DataTables filtering which does it
         * word by word on any field. It's possible to do here, but concerned about efficiency
         * on very large tables, and MySQL's regex functionality is very limited
         */
        
        $sWhere = "";
        if (@$_GET['sSearch'] != "") {
            $sWhere = "WHERE (";
            for ($i = 0; $i < count($aColumns); $i++) {
                $sWhere .= $aColumns[$i] . " LIKE '%" . $_GET['sSearch'] . "%' OR ";
            }
            $sWhere = substr_replace($sWhere, "", -3);
            $sWhere .= ')';
            
//            $sWhere .= " AND companies.status=1";
//            $sWhere .=  "";
            
        } else {
            $user_id = $_SESSION['adminData']['user_id'];
//            $sWhere .= "where companies.status=1";            
        }
        
        /* Individual column filtering */
        for ($i = 0; $i < count($aColumns); $i++) {
            if (@$_GET['bSearchable_' . $i] == "true" && $_GET['sSearch_' . $i] != '') {
                $sWhere .= $aColumns[$i] . " LIKE '%" . $_GET['sSearch_' . $i] . "%'  ";
            }
        }

        /*
         * SQL queries
         * Get data to display
         */
 
        $joins = "  left JOIN driver_signup on driver_signup.id = driver_applications.driver_id 
            ";
        
        $sQuery = "SELECT DISTINCT SQL_CALC_FOUND_ROWS " . implode(", ", array_filter($aColumns)) .
                " FROM " . $sTable . $joins. ' ' . $sWhere . ' ' . $sOrder . ' ' . $sLimit;
        
        $rResult = $this->db->query($sQuery)->result_array();
        
        /* Data set length after filtering */
        $sQuery = "
		SELECT FOUND_ROWS() as total_found
	";

        $aResultFilterTotal = $this->db->query($sQuery)->result_array();
        
        $iFilteredTotal = @$aResultFilterTotal[0]['total_found'];

        /* Total data set length */
        $sQuery = "
		SELECT COUNT(" . $sIndexColumn . ") as result_total
		FROM   $sTable
	";

        $aResultTotal = $this->db->query($sQuery)->result_array();
        
        $iTotal = $aResultTotal[0]['result_total'];

        /*
         * Output
         */
        
        $output = array(
            "sEcho" => intval(@$_GET['sEcho']),
            "iTotalRecords" => $iTotal,
            "iTotalDisplayRecords" => $iFilteredTotal,
            "aaData" => array()
        );
        
        $baseScriptUrl = '';
        $x = 1;
        
        foreach ($rResult as $aRow) {
            
            $row = array();
            
                $aRow['first_name']     = $aRow['first_name'] . ' ' . $aRow['last_name'];
                
                if ($aRow['application_status'] == "Pending Verification"){
                    $aRow['application_status']    = '<button class="btn btn-warning" style="padding: 2px 8px; font-size: 13px;">' . $aRow['application_status'] . '</button>';
                }elseif($aRow['application_status'] == "Completed"){
                    $aRow['application_status']    = '<button class="btn btn-info" style="padding: 2px 8px; font-size: 13px;">' . $aRow['application_status'] .'</button>';                    
                }
                
                $row[] = $x;
                
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
                
            }

            $update = '<a title="Verify Documents" style="padding: 0 0 0 0" href="' . base_url('Mod/DriverApplications/verify_documents/') . $aRow['application_id'] . '" type="button" class="btn" ><i class="fa fa-edit"></i> Verify</a>';
 
            $row[] = $update;
            
            $output['aaData'][] = $row;
            $x++;
        }
        
        echo json_encode($output);
        
    }        
    
    
}
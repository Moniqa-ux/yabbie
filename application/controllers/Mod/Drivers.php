<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Drivers extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function manage(){

        $this->title            = "Admin - Manage Drivers";        
        $this->data['title']    = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/Drivers/manage');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function view($id = ''){

        $this->load->model('Mods');
        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'driver_signup', $condition = 'id', $id) : '';
        
        if (is_array($pageData)) {
            $this->data['pageData']             = $pageData[0];
        } else {
            $this->session->set_flashdata('DriversDataError', 'Record Not Exists.');
            $this->data['pageData'] = '';
            redirect(base_url('Mod/Drivers/manage'));                        
        }
        
        $this->title            = "Admin - View Driver";        
        $this->data['title']    = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/Drivers/view');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function adminLoadDriversData() {

        $aColumns               = array('id', 'flg_id', 'first_name', 'last_name', 'contact_number', 'email', 'password', 'status', 'created_at');
        $aColumns_for_sorting   = array('id', 'flg_id', 'first_name', 'last_name', 'contact_number', 'email', 'password', 'status', 'created_at');
        $aColumns_for_loop      = array('flg_id', 'first_name', 'last_name', 'contact_number', 'email', 'password', 'status', 'created_at');

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "id";

        /* DB table to use */
        $sTable = "driver_signup";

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
 
//        $joins = "  left JOIN driver_signup on driver_signup.id = driver_applications.driver_id 
//            ";
        
//        $sQuery = "SELECT DISTINCT SQL_CALC_FOUND_ROWS " . implode(", ", array_filter($aColumns)) .
//                " FROM " . $sTable . $joins. ' ' . $sWhere . ' ' . $sOrder . ' ' . $sLimit;
        
        $sQuery = "SELECT DISTINCT SQL_CALC_FOUND_ROWS " . implode(", ", array_filter($aColumns)) .
                " FROM " . $sTable . ' ' . $sWhere . ' ' . $sOrder . ' ' . $sLimit;
        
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
                
                if ($aRow['status'] == "Pending Verification"){
                    $aRow['status']    = '<button class="btn btn-warning" style="padding: 2px 8px; font-size: 13px;">' . $aRow['status'] . '</button>';
                }elseif($aRow['status'] == "Active"){
                    $aRow['status']    = '<button class="btn btn-info" style="padding: 2px 8px; font-size: 13px;">' . $aRow['status'] .'</button>';                    
                }
                
                $row[] = $x;
                
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
                
            }

            $update = '<a title="View" style="padding: 0 0 0 0" href="' . base_url('Mod/Drivers/view/') . $aRow['id'] . '" type="button" class="btn" ><i class="fa fa-search"></i> View</a>';
 
            $row[] = $update;
            
            $output['aaData'][] = $row;
            $x++;
        }
        
        echo json_encode($output);
        
    }        
    
}
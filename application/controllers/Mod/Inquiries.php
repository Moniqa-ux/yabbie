<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Inquiries extends MY_Controller{
    
    public function __construct() {
        parent::__construct();
    }

    public function view($id = ''){
        
        $this->load->model('Mods');
        $inquiryData = ($id) ? $this->Mods->getIdByName($table_name = 'inquiries', $condition = 'id', $id) : '';
        
        if (is_array($inquiryData)) {
            $this->data['inquiryData']             = $inquiryData[0];
        } else {
            $this->session->set_flashdata('inquiryDataError', 'Record Not Exists.');
            $this->data['inquiryData'] = '';
            redirect(base_url('Mod/Inquiries/manage'));                        
        }
        
        $this->title            = "Admin - View Inquiry";        
        $this->data['title']    = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/inquiries/view');
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function delete(){
        
        $id = $_POST['delID'];
        
        $this->load->model('Mods');
        $campanyData = ($id) ? $this->Mods->getIdByName($table_name = 'inquiries', $condition = 'id', $id) : '';
        
        if (is_array($campanyData)) {
            $del = $this->Mods->delete_single($companyId = $id, $conditionField = 'id', $table_name = 'inquiries');            
        } else {
            $del = FALSE;
        }

        echo ($del) ? TRUE : FALSE;
        
    }


    
    public function manage(){

        $this->title            = "Admin - Manage Inquiries";        
        $this->data['title']    = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/inquiries/manage');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function adminLoadInquiriesData() {

        $aColumns = array(
            'id',  'full_name',  'email',  'time_to_call', 'contact_number',  'message', 'inquiry_type', 'status',  'created_at'
        );

        $aColumns_for_sorting = array( 'id',  'full_name',  'email',  'time_to_call', 'contact_number', 'inquiry_type', 'status',  'created_at');
        
        $aColumns_for_loop = array('full_name',  'email',  'time_to_call', 'contact_number', 'inquiry_type', 'status',  'created_at');

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "id";

        /* DB table to use */
        $sTable = "inquiries";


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

//        echo "<pre>";
//        print_r($_GET);
//        print_r($aColumns_for_sorting);
//        die();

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
            
//            $sWhere .= "AND  id='" . 1 . "' ";
            $sWhere .=  "";
            
        } else {
            $user_id = $_SESSION['adminData']['user_id'];
//            $sWhere .= "where user_id=$user_id";            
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
        
        $sQuery = "SELECT DISTINCT SQL_CALC_FOUND_ROWS " . implode(", ", array_filter($aColumns)) .
                " FROM " . $sTable . ' ' . $sWhere . ' ' . $sOrder . ' ' . $sLimit;
        
        
        $rResult = $this->db->query($sQuery)->result_array();
        
        /* Data set length after filtering */
        $sQuery = "
		SELECT FOUND_ROWS() as total_found
	";

        $aResultFilterTotal = $this->db->query($sQuery)->result_array();

        
//        print_r($aResultFilterTotal);
//        die();
        
        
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


                $aRow['created_at'] = date("d M Y", strtotime($aRow['created_at']));
                $aRow['status'] = ($aRow['status']) ? '<button class="btn btn-success" style="padding: 2px 8px; font-size: 13px;">Active</button>' : '<button class="btn btn-danger" style="padding: 2px 8px; font-size: 13px;">In-Active</button>';
                $row[] = $x;
                        
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
            }

            $view = '<a title="View Inquiry" style="padding: 0 0 0 0" href="' . base_url('Mod/Inquiries/view/') . $aRow['id'] . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
            $delete = '<button title="Delete Inquiry" style="padding: 0 0 0 0 0; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;outline:none; color: red" class="" onclick="deleteInquiry('.$aRow['id'].')" name="del" data-value="'.$aRow['id'].'"><i class="fa fa-trash"></i></button>';
 
            $row[] = $view . $delete;
            
            $output['aaData'][] = $row;
            $x++;
            
        }
        
        echo json_encode($output);
        
    }        
    
}
<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Companies extends MY_Controller{
    
    public function __construct() {
        parent::__construct();
    }
    
    public function add(){
        
        $this->title = "Admin - Add Company";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/companies/addCompany');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function create(){
        
        if ($this->form_validation->run('addCompany') == FALSE) {
            $this->add();
            
        } else {
            
            $companyData = array(
                
                'user_id'    => $_SESSION['adminData']['user_id'],
                'company_name'         => $this->input->post('companyName'),
                'status'          => $this->input->post('status'),
                'created_at'        => date('Y-m-d H:i:s'),
                
            );
            
            $this->load->model('Mods');
            $companyInsert = $this->Mods->single_insert('companies', $companyData);
            
            if ($companyInsert){
                $this->session->set_flashdata('SuccessConmpanies', 'Company Created.');
                redirect(base_url('Mod/Companies/manage'));
            }
            
        }        
    }

    public function edit($id = ''){

        $this->load->model('Mods');
        $campanyData = ($id) ? $this->Mods->getIdByName($table_name = 'companies', $condition = 'id', $id) : '';
        
        if (is_array($campanyData)) {
            $this->data['campanyData'] = $campanyData[0];
        } else {
            $this->session->set_flashdata('campanyDataError', 'Record Not Exists.');
            $this->data['campanyData'] = '';
            redirect(base_url('Mod/Companies/manage'));            
        }

        $this->title = "Admin - Edit Company";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/companies/editCompany', $this->data);
        $this->load->view('Mod/footer/adminFooter');
        
    }    

    public function update(){
        
    //companyid        
        
        $id = base64_decode($_POST['companyid']);
        
        if ($this->form_validation->run('updateCompany') == FALSE) {
            $this->edit($id);
        } else {

            $companyData = array(
                
                'company_name'    => $this->input->post('companyName'),
                'status'          => $this->input->post('status'),
                'updated_at'      => date('Y-m-d H:i:s'),
                
            );
            
            $this->load->model('Mods');
                $updateCompany = $this->Mods->update($table_name = 'companies', $conditionField = array('id' => $id), $companyId = $id, $data = $companyData);            
            if ($updateCompany){
                $this->session->set_flashdata('SuccessUpdateConmpanies', 'Company Record Update.');
                redirect(base_url('Mod/Companies/manage'));
            }
            
        }        
        
    }

    public function view($id = ''){
        
        $this->load->model('Mods');
        $campanyData = ($id) ? $this->Mods->getIdByName($table_name = 'companies', $condition = 'id', $id) : '';
        
        if (is_array($campanyData)) {
            $this->data['campanyData']             = $campanyData[0];
            
        } else {
            
            $this->session->set_flashdata('campanyDataError', 'Record Not Exists.');
            $this->data['campanyData'] = '';
            redirect(base_url('Mod/Companies/manage'));                        
        }
        
        $this->title = "Admin - View Company";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/companies/viewCompany', $this->data);
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function delete(){
        
        $id = $_POST['delID'];
        
        $this->load->model('Mods');
        $campanyData = ($id) ? $this->Mods->getIdByName($table_name = 'companies', $condition = 'id', $id) : '';
        
        if (is_array($campanyData)) {
            $del = $this->Mods->delete_single($companyId = $id, $conditionField = 'id', $table_name = 'companies');            
        } else {
            $del = FALSE;
        }

        echo ($del) ? TRUE : FALSE;
        
    }
    
    public function manage(){

        $this->title = "Admin - Manage Companies";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/companies/manageCompanies');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    
    
    public function adminLoadCompaniesData() {

        $aColumns = array(
            "id", "company_name", "status", "created_at", "user_id"
        );

        $aColumns_for_sorting = array('id', 'company_name', 'status', 'created_at', "user_id");
        
        $aColumns_for_loop = array('company_name', 'status', 'created_at');

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "id";

        /* DB table to use */
        $sTable = "companies";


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

            $update = '<a title="Edit Company" style="padding: 0 0 0 0" href="' . base_url('Mod/Companies/edit/') . $aRow['id'] . '" type="button" class="btn" ><i class="fa fa-edit"></i></a>';
            $view = '<a title="View Company" style="padding: 0 0 0 0" href="' . base_url('Mod/Companies/view/') . $aRow['id'] . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
            $delete = '<button title="Delete Company" style="padding: 0 0 0 0 0; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;outline:none; color: red" class="" onclick="deleteCompany('.$aRow['id'].')" name="del" data-value="'.$aRow['id'].'"><i class="fa fa-trash"></i></button>';
 
            $row[] = $update . $view . $delete;
            
            $output['aaData'][] = $row;
            $x++;
        }
        
        echo json_encode($output);
        
    }    
    
    
}


?>
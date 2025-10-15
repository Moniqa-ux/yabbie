<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Media extends MY_Controller{
    
    public function __construct() {
        parent::__construct();
    }
    
    public function adminLoadMediaData() {

        $aColumns = array( 'id', 'user_id', 'company_id', 'file_name', 'file_type', 'created_at' );

        $aColumns_for_sorting = array( 'id', 'user_id', 'company_id', 'file_name', 'file_type', 'created_at' );
        
        $aColumns_for_loop = array('file_name', 'file_type');

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "id";

        /* DB table to use */
        $sTable = "media_files";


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
        $copy = 5000;
        foreach ($rResult as $aRow) {
            $row = array();

            $get_file = $aRow['file_name'];

                $row[] = $x;
                        
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
            }
                $row[] = '<a target="_blank" href="'. base_url('uploads/media_files/') . $get_file . '"><img width="50" height="50" src="'. base_url('uploads/media_files/') . $get_file . '"></a>';
                $row[] = '<input class="form-control" readonly="" type="text" id="'.$copy.'" value="'. base_url('uploads/media_files/') . $get_file . '">';
                $row[] = '<button onclick="copyTextLink(' . "'$copy'" .')" id="clicktoCopy" type="button" class="btn btn-success">Click to Copy</button>';
            
            

            $view = '<a title="View Media" style="padding: 0 0 0 0" href="' . base_url('uploads/media_files/') . $get_file . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
//            $delete = '<button type="button" onclick="deleteContentImage(' . "'$get_file'" .')" class="btn btn-danger"><i class="fa fa-times-circle"></i></button>';
 
            $row[] = $view;
            
            $output['aaData'][] = $row;
            $x++;
            $copy++;
            
        }
        
        echo json_encode($output);
        
    }        
        
///////////////////////////// Ajax Methods /////////////////////////////////////

    public function uploadFiles(){

        if (isset($_FILES)){
            foreach ($_FILES as $content_images){
                $ext = pathinfo($content_images['name'], PATHINFO_EXTENSION);
                $image_name = ($this->input->post('post_title')) ? $this->input->post('post_title') . "_" . rand(0000000000, 9999999999) . "." . $ext : rand(0000000000, 9999999999) . "." . $ext;
                move_uploaded_file($content_images['tmp_name'], "uploads/media_files/" . $image_name);
                
                $pageData = array(
                    
                    'user_id' => $_SESSION['adminData']['user_id'], 
                    'company_id' => 87, 
                    'file_name' => $image_name, 
                    'file_type' => $content_images['type'], 
                    'created_at' => date('Y-m-d H:i:s'),
                    
                );
                
                $pageInsert = $this->Mods->single_insert('media_files', $pageData);
                $get_files[] = $image_name;
            }
        }    

        $html = "";

        if ($get_files){
            
            foreach ($get_files as $key => $get_file){
                $html .= '<tr>
                            <td style="width: 300px; text-align: center; vertical-align: middle"><a target="_blank" href="'. base_url('uploads/media_files/') . $get_file . '"><img width="50" height="50" src="'. base_url('uploads/media_files/') . $get_file . '"></a></td>
                            <td style="width: 300px; vertical-align: middle; text-align: center;"><input class="form-control" readonly="" type="text" id="'.$key.'" value="'. base_url('uploads/media_files/') . $get_file . '"></td>
                            <td style="width: 300px; vertical-align: middle; text-align: center"><button onclick="copyTextLink(' . "'$key'" .')" id="clicktoCopy" type="button" class="btn btn-success">Click to Copy</button></td>
                            <td style="text-align: center; vertical-align: middle"><button type="button" onclick="deleteContentImage(' . "'$get_file'" .')" class="btn btn-danger"><i class="fa fa-times-circle"></i></button></td>
                            <input type="hidden" value="'. $get_file .'" name="content_images[]">
                        </tr>';
                
            }
            
        }

        echo $html;
        
    }
    
    public function deleteContentImage(){
        
        $html = "";        
        
        if ($this->input->post('imagename')){
            $image_name = $this->input->post('imagename');
            $file = 'uploads/media_files/' . $image_name;
            if (file_exists($file)){
                unlink('uploads/media_files/' . $image_name);
                $get_id = $this->Mods->getIdByName($table_name = 'media_files', $condition = 'file_name', $id = $image_name); 
                $del = $this->Mods->delete_single_file($pageId = $get_id[0]->id, $conditionField = 'id', $table_name = 'media_files');            
            }else{
                $get_id = $this->Mods->getIdByName($table_name = 'media_files', $condition = 'file_name', $id = $image_name); 
                $del = $this->Mods->delete_single_file($pageId = $get_id[0]->id, $conditionField = 'id', $table_name = 'media_files');            
            }
        }

        if ($this->input->post('content_images')){
            
            foreach ($this->input->post('content_images') as $key => $content_image){
                
                $imageFile = 'uploads/media_files/' . $content_image;
                if (file_exists($imageFile)){
                    
                    $html .= '<tr>
                            <td style="width: 300px; text-align: center; vertical-align: middle">
                                <a target="_blank" href="'. base_url('uploads/media_files/') . $content_image . '">
                                    <img width="50" height="50" src="'. base_url('uploads/media_files/') . $content_image . '">
                                </a>
                            </td>
                            <td style="width: 300px; vertical-align: middle; text-align: center;">
                                <input class="form-control" readonly="" type="text" id="'.$key.'" value="'. base_url('uploads/media_files/') . $content_image . '">
                            </td>
                            <td style="width: 300px; vertical-align: middle; text-align: center">
                                <button onclick="copyTextLink(' . "'$key'" .')" id="clicktoCopy" type="button" class="btn btn-success">Click to Copy</button>
                            </td>
                            <td style="text-align: center; vertical-align: middle">
                                <button type="button" onclick="deleteContentImage(' . "'$content_image'" .')" class="btn btn-danger"><i class="fa fa-times-circle"></i></button>
                            </td>
                            <input type="hidden" value="'. $content_image .'" name="content_images[]">
                        </tr>';                    
                    
                }
            }
            
        }
        
        echo $html;
//        print_r($this->input->post('content_images'));
        
    }    
    
}
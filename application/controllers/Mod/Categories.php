<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function add(){
        
        $companies                  = $this->Mods->getAllCompanies();
        $categeries                 = $this->Mods->getCategories();        
        
        
//        $subcategeries              = $this->Mods->getSubCategories();        
        
        $this->title                = "Admin | Add Category";        
        
        $this->data['companies']    = $companies;
        $this->data['categeries']   = $categeries;
        $this->data['title']        = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/Categories/addCategory');
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function create(){
      
//        if ($this->form_validation->run('addVendor') == FALSE && $_FILES['Image']['error'] == 4) {

        if ($this->form_validation->run('addCategory') == FALSE) {
            
//            echo validation_errors();
            
//            if ($_FILES['Image']['error'] == 4){
//                $this->session->set_flashdata('file_error', 'Vendor Image is Required.');                
//            }
            
            $this->add();
            
        }else{
            
            $vendorData = array(
                
                'company_id' => $this->input->post('company', TRUE), 
                'user_id' => $_SESSION['adminData']['user_id'], 
                'category_name' => $this->input->post('CategoryName', TRUE), 
                'category_shortname' => $this->input->post('CategoryShortName', TRUE), 
                'category_slug' => $this->input->post('CategorySlug', TRUE), 
                'category_title' => $this->input->post('CategoryTitle', TRUE), 
                'category_short_description' => $this->input->post('CategoryShortDescription', TRUE), 
                'category_description' => $this->input->post('CategoryDescription'), 
                'category_image' => NULL, 
                'seo_meta_title' => $this->input->post('seoMetaTitle', TRUE), 
                'seo_meta_keywords' => $this->input->post('seoMetaKeywords', TRUE), 
                'seo_meta_description' => $this->input->post('seoMetaDescription', TRUE), 
                'category_status' => $this->input->post('status', TRUE), 
                'created_at' => date('Y-m-d H:i:s'),                 
                
            );

            if ($_FILES['Image']['error'] == 0) {

                $config['upload_path'] = './uploads/categories_images';
                $config['allowed_types'] = 'jpg|jpeg|gif|png|flv';
                $config['max_size'] = '500000';
                $config['file_name'] = $this->input->post('CategorySlug', TRUE) . $this->upload->data('file_ext');
                
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('Image')) {

                    $imgErrs = str_replace("<p>", "", $this->upload->display_errors());
                    $imgErrs = str_replace("</p>", "", $imgErrs);
                    $this->session->set_flashdata('file_error', $imgErrs);
//                    $this->add();
                    
                } else {

                    $file = array('Image' => $this->upload->data());
                    $file_name = $file['Image']['file_name'];
                    $vendorData['category_image'] = $file_name;
                    
                }
                
            }

            if ($this->session->flashdata('file_error')) {
                $this->add();
            } else {
            
            
                $vendorInsert = $this->Mods->single_insert('categories', $vendorData);

                if ($vendorInsert) {
                    $this->session->set_flashdata('SuccessCategory', 'New Category Created.');
                    redirect(base_url('Mod/Categories/manage'));
                }
            }            
        }        
        
    }

    public function edit($id = ''){

        $categoryData = ($id) ? $this->Mods->getIdByName($table_name = 'categories', $condition = 'category_id', $id) : '';
        
        if (is_array($categoryData)) {
            
            $companies                  = $this->Mods->getAllCompanies();
            $this->data['companies']    = $companies;
            $this->data['categoryData']   = $categoryData[0];
            
        } else {
            
            $this->session->set_flashdata('CategoryDataError', 'Record Not Exists.');
            $this->data['categoryData'] = '';
            redirect(base_url('Mod/Categories/manage'));                        
            
        }
        
        $this->title                = "Admin - Edit Category";        
        $this->data['title']        = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/Categories/editCategory');
        $this->load->view('Mod/footer/adminFooter');        
        
    }

    public function update(){
        
        $id = base64_decode($_POST['categoryID']);
        
        if ($this->form_validation->run('UpdateCategory') == FALSE) {
            
            $this->edit($id);
            
        } else {

            $vendorData = array(
                
                'company_id' => $this->input->post('company', TRUE), 
                'user_id' => $_SESSION['adminData']['user_id'], 
                'category_name' => $this->input->post('CategoryName', TRUE), 
                'category_shortname' => $this->input->post('CategoryShortName', TRUE),                 
                'category_slug' => $this->input->post('CategorySlug', TRUE), 
                'category_title' => $this->input->post('CategoryTitle', TRUE), 
                'category_short_description' => $this->input->post('CategoryShortDescription', TRUE), 
                'category_description' => $this->input->post('CategoryDescription'), 
                'category_image' => NULL, 
                'seo_meta_title' => $this->input->post('seoMetaTitle', TRUE), 
                'seo_meta_keywords' => $this->input->post('seoMetaKeywords', TRUE), 
                'seo_meta_description' => $this->input->post('seoMetaDescription', TRUE), 
                'category_status' => $this->input->post('status', TRUE), 
                'updated_at' => date('Y-m-d H:i:s'),                 
                
            );
            

            if ($_FILES['Image']['error'] == 0) {

                $config['upload_path'] = './uploads/categories_images';
                $config['allowed_types'] = 'jpg|jpeg|gif|png|flv';
                $config['max_size'] = '500000';
                $config['file_name'] = $this->input->post('CategorySlug', TRUE) . $this->upload->data('file_ext');                
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('Image')) {

                    $imgErrs = str_replace("<p>", "", $this->upload->display_errors());
                    $imgErrs = str_replace("</p>", "", $imgErrs);
                    $this->session->set_flashdata('file_error', $imgErrs);

                    
                } else {
                    
                    $file = array('Image' => $this->upload->data());
                    $file_name = $file['Image']['file_name'];
                    $vendorData['category_image'] = $file_name;
                    
                    if ($this->input->post('Image')){
                        $preFile = "uploads/categories_images/" . $this->input->post('Image', TRUE);
                        unlink($preFile);
                    }
                    
                }
            }else{
                $vendorData['category_image'] = $this->input->post('Image', TRUE);
            }
            
            if ($this->session->flashdata('file_error')) {
                $this->edit($id);
            } else {
            
                $updateVendor = $this->Mods->update($table_name = 'categories', $conditionField = array('category_id' => $id), $vendorId = $id, $data = $vendorData);

                if ($updateVendor){
                    $this->session->set_flashdata('SuccessUpdateCategory', 'Vendor Record Updated.');
                    redirect(base_url('Mod/Categories/manage'));
                }
            }
            
        }        
        
    }    
    
    public function view($id = ''){
        
        $categoryData = ($id) ? $this->Mods->getIdByName($table_name = 'categories', $condition = 'category_id', $id) : '';
        
        if (is_array($categoryData)) {
            
            $companyName                = ($categoryData[0]->company_id) ? $this->Mods->getIdByName($table_name = 'companies', $condition = 'id', $categoryData[0]->company_id) : '';
            $this->data['companyName']  = $companyName[0]->company_name;
            $this->data['categoryData']   = $categoryData[0];
            
        } else {
            
            $this->session->set_flashdata('CategoryDataError', 'Record Not Exists.');
            $this->data['categoryData'] = '';
            redirect(base_url('Mod/Categories/manage'));                        
            
        }
        
        $this->title = "Admin - Categories Details";        
        $this->data['title'] = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/Categories/viewCategory', $this->data);
        $this->load->view('Mod/footer/adminFooter');        
        
    }

    public function delete(){
        
        $id = $_POST['delID'];
        
        $this->load->model('Mods');
        $vendorData = ($id) ? $this->Mods->getIdByName($table_name = 'categories', $condition = 'category_id', $id) : '';
        
        if (is_array($vendorData)) {
            
            $file = 'uploads/categories_images/' . $vendorData[0]->category_image;
            
            if (file_exists($file)){
                unlink('uploads/categories_images/' . $vendorData[0]->category_image);
            }
            
            $del = $this->Mods->delete_single($venderId = $id, $conditionField = 'category_id', $table_name = 'categories');            
            
        } else {
            $del = FALSE;
        }

        echo ($del) ? TRUE : FALSE;
        
    }
    
    public function manage(){
        
        $this->title = "Admin - Manage Vendors";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/Categories/manageCategories');
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function adminLoadCategoriesData() {

        $aColumns = array(
             "categories.category_id", "companies.company_name", "categories.company_id", "categories.user_id", "categories.category_name", "categories.category_shortname", "categories.category_slug", "categories.category_title", "categories.category_short_description", "categories.category_description", "categories.category_image", "categories.seo_meta_title", "categories.seo_meta_keywords", "categories.seo_meta_description", "categories.category_status", "categories.created_at", "categories.updated_at"
        );

        $aColumns_for_sorting = array("categories.category_id", "companies.company_name", "categories.category_name", "categories.category_slug", "categories.category_status", "categories.created_at");
        
        $aColumns_for_loop = array("company_name", "category_name", "category_slug", "category_status", "created_at", );

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "category_id";

        /* DB table to use */
        $sTable = "categories";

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
            
            $sWhere .= " AND companies.status=1";
//            $sWhere .=  "";
            
        } else {
            $user_id = $_SESSION['adminData']['user_id'];
            $sWhere .= "where companies.status=1";            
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
 
        $joins = "  INNER JOIN companies on companies.id = categories.company_id ";

        
        $sQuery = "SELECT DISTINCT SQL_CALC_FOUND_ROWS " . implode(", ", array_filter($aColumns)) .
                " FROM " . $sTable . $joins. ' ' . $sWhere . ' ' . $sOrder . ' ' . $sLimit;
        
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

                $aRow['category_slug'] = "<a href='" . base_url() . $aRow['category_slug'] . "' target='_blank'>" . $aRow['category_slug'] ."</a>";

                $aRow['created_at'] = date("d M Y", strtotime($aRow['created_at']));
                $aRow['category_status'] = ($aRow['category_status']) ? '<button class="btn btn-success" style="padding: 2px 8px; font-size: 13px;">Active</button>' : '<button class="btn btn-danger" style="padding: 2px 8px; font-size: 13px;">In-Active</button>';
                $row[] = $x;
                        
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
            }

            $update = '<a title="Edit Category" style="padding: 0 0 0 0" href="' . base_url('Mod/Categories/edit/') . $aRow['category_id'] . '" type="button" class="btn" ><i class="fa fa-edit"></i></a>';
            $view = '<a title="View Category" style="padding: 0 0 0 0" href="' . base_url('Mod/Categories/view/') . $aRow['category_id'] . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
            $delete = '<button title="Delete Category" style="padding: 0 0 0 0 0; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;outline:none; color: red" class="" onclick="deleteCategory('.$aRow['category_id'].')" name="del" data-value="'.$aRow['category_id'].'"><i class="fa fa-trash"></i></button>';
 
            $row[] = $update . $view . $delete;
            
            $output['aaData'][] = $row;
            $x++;
        }
        
        echo json_encode($output);
        
    }            
    
    public function seo_friendly_url(){
        
        $string = $this->input->post('seo_sulg');
        $str = trim($this->input->post('seo_sulg'));
        
//        $string = str_replace(array('[\', \']'), '', $string);
//        $string = preg_replace('/\[.*\]/U', '', $string);
//        $string = preg_replace('/&(amp;)?#?[a-z0-9]+;/i', '-', $string);
//        $string = htmlentities($string, ENT_COMPAT, 'utf-8');
//        $string = preg_replace('/&([a-z])(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|quot|rsquo);/i', '\\1', $string );
//        $string = preg_replace(array('/[^a-z0-9]/i', '/[-]+/') , '-', $string);
//        
//        echo (strtolower(trim($string, '-')));
        
        $str = preg_replace('/[^A-Za-z0-9. -]/', '', trim($str));

        // Replace sequences of spaces with hyphen
        $str = preg_replace('/  */', '-', trim($str));

        // The above means "a space, followed by a space repeated zero or more times"
        // (should be equivalent to / +/)

        // You may also want to try this alternative:
        $str = preg_replace('/\\s+/', '-', trim($str));

        echo (strtolower(trim($str, '-')));
        
    }
    
}



?>
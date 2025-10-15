<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class SubCategories extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function add(){
        
        $companies                      = $this->Mods->getAllCompanies();
        $this->data['companies']        = $companies;
        
        $categeries                     = $this->Mods->getCategories();
        $this->data['categeries']       = $categeries;
        
        $this->title                    = "Admin | Add Sub Category";        
        $this->data['title']            = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/SubCategories/addSubCategory');
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function create(){
        
        if ($this->form_validation->run('addSubCategory') == FALSE) {
            
            $this->add();
            
        }else{
            
            $vendorData = array(
                
                'company_id' => $this->input->post('company', TRUE), 
                'category_id' => $this->input->post('category', TRUE), 
                'user_id' => $_SESSION['adminData']['user_id'], 
                'sub_category_name' => $this->input->post('CategoryName', TRUE), 
                'sub_category_shortname' => $this->input->post('CategoryShortName', TRUE), 
                'sub_category_slug' => $this->input->post('CategorySlug', TRUE), 
                'sub_category_title' => $this->input->post('CategoryTitle', TRUE), 
                'sub_category_short_description' => $this->input->post('CategoryShortDescription'), 
                'sub_category_description' => $this->input->post('CategoryDescription'), 
                'sub_category_image' => NULL, 
                'seo_meta_title' => $this->input->post('seoMetaTitle', TRUE), 
                'seo_meta_keywords' => $this->input->post('seoMetaKeywords', TRUE), 
                'seo_meta_description' => $this->input->post('seoMetaDescription', TRUE), 
                'sub_category_status' => $this->input->post('status', TRUE), 
                'created_at' => date('Y-m-d H:i:s'),                 
                
            );

            if ($_FILES['Image']['error'] == 0) {

                $config['upload_path'] = './uploads/sub_categories_images';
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
                    $vendorData['sub_category_image'] = $file_name;
                    
                }
                
            }

            if ($this->session->flashdata('file_error')) {
                $this->add();
            } else {
            
            
                $vendorInsert = $this->Mods->single_insert('sub_categories', $vendorData);

                if ($vendorInsert) {
                    $this->session->set_flashdata('SuccessSubCategory', 'New Sub Category Created.');
                    redirect(base_url('Mod/SubCategories/manage'));
                }
            }            
        }        
        
    }

    public function edit($id = ''){

        $categoryData = ($id) ? $this->Mods->getIdByName($table_name = 'sub_categories', $condition = 'sub_category_id', $id) : '';
        
        if (is_array($categoryData)) {
            
            $companies                      = $this->Mods->getAllCompanies();
            $this->data['companies']        = $companies;
            $this->data['categoryData']     = $categoryData[0];
            
            $categeries                     = $this->Mods->getCategories();
            $this->data['categeries']       = $categeries;
            
        } else {
            
            $this->session->set_flashdata('SubCategoryDataError', 'Record Not Exists.');
            $this->data['categoryData'] = '';
            redirect(base_url('Mod/SubCategories/manage'));                        
            
        }
        
        $this->title                = "Admin - Edit Sub Category";        
        $this->data['title']        = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/SubCategories/editSubCategory');
        $this->load->view('Mod/footer/adminFooter');        
        
    }

    public function update(){
        
        $id = base64_decode($_POST['subcategoryID']);
        
        if ($this->form_validation->run('UpdateSubCategory') == FALSE) {
            
            $this->edit($id);
            
        } else {

            $vendorData = array(
                
                'company_id'                        => $this->input->post('company', TRUE), 
                'user_id'                           => $_SESSION['adminData']['user_id'], 
                'category_id'                       => $this->input->post('category', TRUE),                 
                'sub_category_name'                 => $this->input->post('CategoryName', TRUE), 
                'sub_category_shortname'            => $this->input->post('CategoryShortName', TRUE),                 
                'sub_category_slug'                 => $this->input->post('CategorySlug', TRUE), 
                'sub_category_title'                => $this->input->post('CategoryTitle', TRUE), 
                'sub_category_short_description'    => $this->input->post('CategoryShortDescription'), 
                'sub_category_description'          => $this->input->post('CategoryDescription'), 
                'sub_category_image'                => NULL, 
                'seo_meta_title'                    => $this->input->post('seoMetaTitle', TRUE), 
                'seo_meta_keywords'                 => $this->input->post('seoMetaKeywords', TRUE), 
                'seo_meta_description'              => $this->input->post('seoMetaDescription', TRUE), 
                'sub_category_status'               => $this->input->post('status', TRUE), 
                'updated_at'                        => date('Y-m-d H:i:s'),                 
                
            );
            

            if ($_FILES['Image']['error'] == 0) {

                $config['upload_path']      = './uploads/sub_categories_images';
                $config['allowed_types']    = 'jpg|jpeg|gif|png|flv';
                $config['max_size']         = '500000';
                $config['file_name']        = $this->input->post('CategorySlug', TRUE) . $this->upload->data('file_ext');
                
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('Image')) {

                    $imgErrs = str_replace("<p>", "", $this->upload->display_errors());
                    $imgErrs = str_replace("</p>", "", $imgErrs);
                    $this->session->set_flashdata('file_error', $imgErrs);
                    
                } else {
                    
                    $file = array('Image' => $this->upload->data());
                    $file_name = $file['Image']['file_name'];
                    $vendorData['sub_category_image'] = $file_name;
                    
                    if ($this->input->post('Image')){
                        $preFile = "uploads/sub_categories_images/" . $this->input->post('Image', TRUE);
                        unlink($preFile);
                    }
                    
                }
            }else{
                $vendorData['sub_category_image'] = $this->input->post('Image', TRUE);
            }
            
            if ($this->session->flashdata('file_error')) {
                $this->edit($id);
            } else {
            
                $updateVendor = $this->Mods->update($table_name = 'sub_categories', $conditionField = array('sub_category_id' => $id), $vendorId = $id, $data = $vendorData);

                if ($updateVendor){
                    $this->session->set_flashdata('SuccessUpdateSubCategory', 'Vendor Record Updated.');
                    redirect(base_url('Mod/SubCategories/manage'));
                }
            }
            
        }        
        
    }    
    
    public function view($id = ''){
        
        $categoryData                           = ($id) ? $this->Mods->getIdByName($table_name = 'sub_categories', $condition = 'sub_category_id', $id) : '';
        
        if (is_array($categoryData)) {
            
            $companyName                        = ($categoryData[0]->company_id) ? $this->Mods->getIdByName($table_name = 'companies', $condition = 'id', $categoryData[0]->company_id) : '';
            $categoryName                       = ($categoryData[0]->company_id) ? $this->Mods->getIdByName($table_name = 'categories', $condition = 'category_id', $categoryData[0]->category_id) : '';
            
            $this->data['companyName']          = $companyName[0]->company_name;
            $this->data['categoryName']         = $categoryName[0]->category_name;
            $this->data['subcategoryData']      = $categoryData[0];
            
        } else {
            
            $this->session->set_flashdata('SubCategoryDataError', 'Record Not Exists.');
            $this->data['categoryData'] = '';
            redirect(base_url('Mod/SubCategories/manage'));                        
            
        }
        
        $this->title = "Admin - Sub Categories Details";        
        $this->data['title'] = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/SubCategories/viewSubCategory', $this->data);
        $this->load->view('Mod/footer/adminFooter');        
        
    }

    public function delete(){
        
        $id = $_POST['delID'];
        
        $this->load->model('Mods');
        $vendorData = ($id) ? $this->Mods->getIdByName($table_name = 'sub_categories', $condition = 'sub_category_id', $id) : '';
        
        if (is_array($vendorData)) {
            
            $file = 'uploads/sub_categories_images/' . $vendorData[0]->sub_category_image;
            
            if (file_exists($file)){
                unlink('uploads/sub_categories_images/' . $vendorData[0]->sub_category_image);
            }
            
            $del = $this->Mods->delete_single($venderId = $id, $conditionField = 'sub_category_id', $table_name = 'sub_categories');            
            
        } else {
            $del = FALSE;
        }

        echo ($del) ? TRUE : FALSE;
        
    }
    
    public function manage(){
        
        $this->title = "Admin - Manage Sub Categories";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/SubCategories/manageSubCategories');
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function adminLoadSubCategoriesData() {

        $aColumns = array("sub_categories.sub_category_id", "companies.company_name", "categories.category_name", "sub_categories.company_id", "sub_categories.user_id", "sub_categories.category_id", "sub_categories.sub_category_name", "sub_categories.sub_category_shortname", "sub_categories.sub_category_slug", "sub_categories.sub_category_title", "sub_categories.sub_category_short_description", "sub_categories.sub_category_description", "sub_categories.sub_category_image", "sub_categories.seo_meta_title", "sub_categories.seo_meta_keywords", "sub_categories.seo_meta_description", "sub_categories.sub_category_status", "sub_categories.created_at");

        $aColumns_for_sorting = array("sub_categories.sub_category_id", "companies.company_name", "categories.category_name", "sub_categories.sub_category_name", "sub_categories.sub_category_slug", "sub_categories.sub_category_status", "sub_categories.created_at");
        
        $aColumns_for_loop = array("company_name", "category_name", "sub_category_name", "sub_category_slug", "sub_category_status", "created_at");

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "sub_category_id";

        /* DB table to use */
        $sTable = "sub_categories";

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
 
        $joins = "  INNER JOIN companies on companies.id = sub_categories.company_id 
                    INNER JOIN categories on categories.category_id = sub_categories.category_id
            ";

        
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

                $aRow['sub_category_slug'] = "<a href='" . base_url() . $aRow['sub_category_slug'] . "' target='_blank'>" . $aRow['sub_category_slug'] ."</a>";
                $aRow['created_at'] = date("d M Y", strtotime($aRow['created_at']));
                $aRow['sub_category_status'] = ($aRow['sub_category_status']) ? '<button class="btn btn-success" style="padding: 2px 8px; font-size: 13px;">Active</button>' : '<button class="btn btn-danger" style="padding: 2px 8px; font-size: 13px;">In-Active</button>';
                $row[] = $x;
                        
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
            }

            $update = '<a title="Edit Sub Categories" style="padding: 0 0 0 0" href="' . base_url('Mod/SubCategories/edit/') . $aRow['sub_category_id'] . '" type="button" class="btn" ><i class="fa fa-edit"></i></a>';
            $view = '<a title="View Sub Categories" style="padding: 0 0 0 0" href="' . base_url('Mod/SubCategories/view/') . $aRow['sub_category_id'] . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
            $delete = '<button title="Delete Sub Categories" style="padding: 0 0 0 0 0; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;outline:none; color: red" class="" onclick="deleteSubCategory('.$aRow['sub_category_id'].')" name="del" data-value="'.$aRow['sub_category_id'].'"><i class="fa fa-trash"></i></button>';
 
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
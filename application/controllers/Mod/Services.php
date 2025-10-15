<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Services extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
    }

    public function add(){

        $companies                  = $this->Mods->getAllCompanies();        
        $categories                 = $this->Mods->getServicesCategory();        
        
        
        
        if (!empty($_POST['category']) && !empty($_POST['company'])){

            $company_id                    = $_POST['company'];
            $category_id                   = $_POST['category'];
            $subCategories                 = $this->Mods->getSubCategories($company_id, $category_id);            
            $this->data['subCategories']   = $subCategories;            
            
        }else{
            $this->data['subCategories']   = "";
        }
        
        $this->title                = "Admin - Add Service";        
        $this->data['title']        = $this->title;
        $this->data['companies']    = $companies;
        $this->data['categories']   = $categories;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/services/addService');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function create(){
        
        if ($this->form_validation->run('AddService') == FALSE) {
            $this->add();
        } else {

            $pageData = array(

                "user_id"                           => $_SESSION['adminData']['user_id'], 
                'company_id'                        => $this->input->post('company'), 
                'category_id'                       => $this->input->post('category'),
                'sub_category_id'                   => $this->input->post('subCategory'),
                'service_name'                      => $this->input->post('PackageName'),
                'service_slug'                      => $this->input->post('PackageSlug'),
                'service_banner_title'              => $this->input->post('PackageBannerTitle'),
                'service_title'                     => $this->input->post('PackageTitle'),
                'service_short_desc'                => $this->input->post('PackageShortDescription'),
                'service_price'                     => $this->input->post('PackagePrice'),
                'service_vat'                       => $this->input->post('PackageVat'),
                'service_desc'                      => $this->input->post('pageContent'),
                'service_image'                     => NULL,
                'discount_on_service'               => $this->input->post('Discount'),
                'is_service_display_on_home_page'   => $this->input->post('is_package_display_on_home_page'),
                'service_layout'                    => $this->input->post('pageLayout'),
                'allow_comments'                    => ($this->input->post('allowComments', TRUE)) ? $this->input->post('allowComments', TRUE) : 0,
                'seo_meta_title'                    => $this->input->post('seoMetaTitle'),
                'seo_meta_keywords'                 => $this->input->post('seoMetaKeywords'),
                'seo_meta_desc'                     => $this->input->post('seoMetaDescription'),
                'service_status'                    => $this->input->post('status'),
                "created_at"                        => date('Y-m-d H:i:s'),               
                
            );
            
            if ($_FILES['pageBannerImages']['error'] == 0) {

                $config['upload_path'] = './uploads/services_images';
                $config['allowed_types'] = 'jpg|jpeg|gif|png|flv';
                $config['max_size'] = '500000';
                $config['file_name'] = $this->input->post('PackageSlug', TRUE) . $this->upload->data('file_ext');                
                
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('pageBannerImages')) {

                    $imgErrs = str_replace("<p>", "", $this->upload->display_errors());
                    $imgErrs = str_replace("</p>", "", $imgErrs);
                    $this->session->set_flashdata('file_error', $imgErrs);
                    $this->add();
                    
                } else {

                    $file = array('pageBannerImages' => $this->upload->data());
                    $file_name = $file['pageBannerImages']['file_name'];
                    $pageData['service_image'] = $file_name;
                }
            }
            
            if ($this->session->flashdata('file_error')) {
                $this->add();
            } else {
                
                $pageInsert = $this->Mods->single_insert('services', $pageData);

                if ($pageInsert) {
                    $this->session->set_flashdata('SuccessServices', 'Service Created.');
                    redirect(base_url('Mod/Services/manage'));
                }
                
            }
            
        }
        
    }
    
    public function edit($id){
        
        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'services', $condition = 'service_id', $id) : '';        

        if (is_array($pageData)){

            $companies              = $this->Mods->getAllCompanies();        
            $categories                 = $this->Mods->getServicesCategory();        

            if (!empty($_POST['category']) && !empty($_POST['company'])){

                $company_id                    = $_POST['company'];
                $category_id                   = $_POST['category'];
                $subCategories                 = $this->Mods->getSubCategories($company_id, $category_id);            
                $this->data['subCategories']   = $subCategories;            

            }else{
                $this->data['subCategories']   = $this->Mods->getSubCategories($pageData[0]->company_id, $pageData[0]->category_id);
            }
            
            $this->data['companies']    = $companies;
            $this->data['categories']   = $categories;
            $this->data['serviceData'] = $pageData[0];
            
        }else {
            
            $this->session->set_flashdata('ServicesDataError', 'Record Not Exists.');
            $this->data['serviceData'] = '';
            redirect(base_url('Mod/Services/manage'));                        
            
        }

        $this->title            = "Admin - Edit Service";        
        $this->data['title']    = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/services/editService');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function update(){
        
        $id = base64_decode($_POST['serviceID']);
        
        if ($this->form_validation->run('EditService') == FALSE) {
            $this->edit($id);
        } else {

            $pageData = array(

                "user_id"                           => $_SESSION['adminData']['user_id'], 
                'company_id'                        => $this->input->post('company'), 
                'category_id'                       => $this->input->post('category'),
                'sub_category_id'                   => $this->input->post('subCategory'),
                'service_name'                      => $this->input->post('PackageName'),
                'service_slug'                      => $this->input->post('PackageSlug'),
                'service_banner_title'              => $this->input->post('PackageBannerTitle'),                
                'service_title'                     => $this->input->post('PackageTitle'),
                'service_short_desc'                => $this->input->post('PackageShortDescription'),
                'service_price'                     => $this->input->post('PackagePrice'),
                'service_vat'                       => $this->input->post('PackageVat'),
                'service_desc'                      => $this->input->post('pageContent'),
                'service_image'                     => NULL,
                'discount_on_service'               => $this->input->post('Discount'),
                'is_service_display_on_home_page'   => $this->input->post('is_package_display_on_home_page'),
                'service_layout'                    => $this->input->post('pageLayout'),
                'allow_comments'                    => ($this->input->post('allowComments', TRUE)) ? $this->input->post('allowComments', TRUE) : 0,
                'seo_meta_title'                    => $this->input->post('seoMetaTitle'),
                'seo_meta_keywords'                 => $this->input->post('seoMetaKeywords'),
                'seo_meta_desc'                     => $this->input->post('seoMetaDescription'),
                'service_status'                    => $this->input->post('status'),
                "updated_at"                        => date('Y-m-d H:i:s'),                     

            );
            
            if ($_FILES['pageBannerImages']['error'] == 0) {

                $config['upload_path'] = './uploads/services_images';
                $config['allowed_types'] = 'jpg|jpeg|gif|png|flv';
                $config['max_size'] = '500000';
                $config['file_name'] = $this->input->post('PackageSlug', TRUE) . $this->upload->data('file_ext');                                
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('pageBannerImages')) {

                    $imgErrs = str_replace("<p>", "", $this->upload->display_errors());
                    $imgErrs = str_replace("</p>", "", $imgErrs);
                    $this->session->set_flashdata('file_error', $imgErrs);
                    $this->edit($id);
                    
                } else {
                    
                    $file = array('pageBannerImages' => $this->upload->data());
                    $file_name = $file['pageBannerImages']['file_name'];
                    $pageData['service_image'] = $file_name;
                    
                    if ($this->input->post('pageBannerImage')){
                        $preFile = "uploads/services_images/" . $this->input->post('pageBannerImage', TRUE);
                        unlink($preFile);
                    }
                    
                }
            }else{
                $pageData['service_image'] = $this->input->post('pageBannerImage', TRUE);
            }

            if ($this->session->flashdata('file_error')) {
                $this->edit($id);
            } else {
            
                $updatePage = $this->Mods->update($table_name = 'services', $conditionField = array('service_id' => $id), $pageId = $id, $data = $pageData);

                if ($updatePage){
                    $this->session->set_flashdata('SuccessUpdateServices', 'Page Record Updated.');
                    redirect(base_url('Mod/Services/manage'));
                }
                
            }
            
        }              
    }
    
    public function view($id){

        $postData = ($id) ? $this->Mods->getIdByName($table_name = 'services', $condition = 'service_id', $id) : '';

//        echo "<pre>";
//        print_r($postData);
//        die();
        
        if (is_array($postData)) {
            
            $companyName        = ($postData[0]->company_id) ? $this->Mods->getIdByName($table_name = 'companies', $condition = 'id', $postData[0]->company_id) : '';
            $userName           = ($postData[0]->user_id) ? $this->Mods->getIdByName($table_name = 'users', $condition = 'id', $postData[0]->user_id) : '';
            $categoryName       = ($postData[0]->category_id) ? $this->Mods->getIdByName($table_name = 'categories', $condition = 'category_id', $postData[0]->category_id) : '';
            $subCategoryName    = ($postData[0]->sub_category_id) ? $this->Mods->getIdByName($table_name = 'sub_categories', $condition = 'sub_category_id', $postData[0]->sub_category_id) : '';
            
            $this->data['companyName']          = $companyName[0]->company_name;
            $this->data['categoryName']         = $categoryName[0]->category_name;
            $this->data['subCategoryName']      = is_array($subCategoryName) ? $subCategoryName[0]->sub_category_name: '';
            $this->data['userName']             = is_array($userName) ? $userName[0]->userName : '';
            $this->data['packageData']          = $postData[0];
            
        } else {
            
            $this->session->set_flashdata('PackageDataError', 'Record Not Exists.');
            $this->data['packageData'] = '';
            redirect(base_url('Mod/Services/manage'));                        
            
        }        
        
        $this->title            = "Admin - View Service";        
        $this->data['title']    = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/services/viewService');
        $this->load->view('Mod/footer/adminFooter');
        
    }

    public function delete(){
        
        $id = $_POST['delID'];
        
        $this->load->model('Mods');
        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'services', $condition = 'service_id', $id) : '';
        
        if (is_array($pageData)) {

            $file = 'uploads/services_images/' . $pageData[0]->service_image;
            
            if (file_exists($file)){
                unlink('uploads/services_images/' . $pageData[0]->service_image);
            }
            
            $del = $this->Mods->delete_single($pageId = $id, $conditionField = 'service_id', $table_name = 'services');            
            
        } else {
            $del = FALSE;
        }

        echo ($del) ? TRUE : FALSE;
        
    }    
    
    public function manage(){

        $this->title            = "Admin - Manage Services";        
        $this->data['title']    = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/services/manageServices');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function adminLoadServicesData() {

        $aColumns               = array('services.service_id', 'users.userName', 'companies.company_name', 'categories.category_name', 'sub_categories.sub_category_name', 'services.service_name', 'services.service_slug', 'services.service_price', 'services.service_vat', 'services.discount_on_service', 'services.is_service_display_on_home_page', 'services.service_layout', 'services.allow_comments', 'services.service_status', 'services.created_at');
        $aColumns_for_sorting   = array('services.service_id', 'users.userName', 'companies.company_name', 'categories.category_name', 'sub_categories.sub_category_name',  'services.service_name', 'services.service_slug', 'services.service_price', 'services.service_vat', 'services.discount_on_service', 'services.is_service_display_on_home_page', 'services.service_layout', 'services.allow_comments', 'services.service_status', 'services.created_at');
        $aColumns_for_loop      = array('service_name', 'category_name', 'sub_category_name', 'service_slug', 'service_price', 'service_vat', 'discount_on_service', 'service_status', 'created_at');

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "service_id";

        /* DB table to use */
        $sTable = "services";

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
 
        $joins = "  left JOIN companies on companies.id = services.company_id 
                    left JOIN categories on categories.category_id = services.category_id 
                    left JOIN sub_categories on sub_categories.sub_category_id = services.sub_category_id 
                    left JOIN users on users.id = services.user_id 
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
                
                $aRow['created_at']     = date("d M Y", strtotime($aRow['created_at']));
                $aRow['sub_category_name']      = ($aRow['sub_category_name']) ? $aRow['sub_category_name'] : '' ;

                if ($aRow['service_status'] == 2){
                    $aRow['service_status']    = '<button class="btn btn-warning" style="padding: 2px 8px; font-size: 13px;">Publish</button>';
                }elseif($aRow['service_status'] == 1){
                    $aRow['service_status']    = '<button class="btn btn-info" style="padding: 2px 8px; font-size: 13px;">Active</button>';                    
                }else{
                    $aRow['service_status']    = '<button class="btn btn-danger" style="padding: 2px 8px; font-size: 13px;">IN-Active</button>';                                        
                }
                
                $aRow['service_slug']      = "<a href='" . base_url() . $aRow['service_slug'] . "' target='_blank'>" . $aRow['service_slug'] ."</a>";
                
                $row[] = $x;
                
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
                
            }

            $update = '<a title="Edit Service" style="padding: 0 0 0 0" href="' . base_url('Mod/Services/edit/') . $aRow['service_id'] . '" type="button" class="btn" ><i class="fa fa-edit"></i></a>';
            $view = '<a title="View Service" style="padding: 0 0 0 0" href="' . base_url('Mod/Services/view/') . $aRow['service_id'] . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
            $delete = '<button title="Delete Service" style="padding: 0 0 0 0 0; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;outline:none; color: red" class="" onclick="deleteService('.$aRow['service_id'].')" name="del" data-value="'.$aRow['service_id'].'"><i class="fa fa-trash"></i></button>';
 
            $row[] = $update . $view . $delete;
            
            $output['aaData'][] = $row;
            $x++;
        }
        
        echo json_encode($output);
        
    }        
    
    public function seo_friendly_url(){
        
//        $string = $this->input->post('seo_sulg');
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
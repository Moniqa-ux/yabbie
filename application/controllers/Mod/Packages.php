<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Packages extends MY_Controller{
    
    public function __construct() {
        parent::__construct();
    }

    public function add(){
        
        $companies                  = $this->Mods->getAllCompanies();
        $pages                      = $this->Mods->getAllPages();
            
        $categories                 = $this->Mods->getPackagesCategory();
        $this->data['categories']   = $categories;

        $subCategories                 = $this->Mods->getSubCategories($company_id = 87, $category_id = 12);            
        $this->data['subCategories']   = $subCategories;            
        
        $this->title                = "Admin - Add Package";        
        
        $this->data['companies']    = $companies;
        $this->data['pages']        = $pages;
        $this->data['title']        = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/package/addPackage');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function create() {
        
        if ($this->form_validation->run('AddPackage') == FALSE) {
            $this->add();
        } else {

            $pageData = array(

                "user_id"                                   => $_SESSION['adminData']['user_id'], 
                "company_id"                                => $this->input->post('company', TRUE), 
                "category_id"                               => $this->input->post('category', TRUE),
                "sub_category_id"                           => $this->input->post('subCategory', TRUE),
                "package_name"                              => $this->input->post('PackageName', TRUE),
                "package_slug"                              => $this->input->post('PackageSlug', TRUE),
                "package_banner_title"                      => $this->input->post('PackageBannerTitle', TRUE),
                "package_short_desc"                        => $this->input->post('PackageShortDescription', TRUE),
                "package_price"                             => $this->input->post('PackagePrice', TRUE),
                "package_title"                             => $this->input->post('PackageTitle', TRUE),
                "package_desc"                              => $this->input->post('pageContent', TRUE),
                "package_image"                             => NULL,
                "package_feature_title"                     => $this->input->post('PackageFeatureTitle', TRUE),
                "package_feature_heading"                   => json_encode($this->input->post('PackageFeatureHeading', TRUE)),
                "package_feature_desc"                      => json_encode($this->input->post('PackageFeatureDescription', TRUE)),
                "is_package_feature_display_on_home_page"   => json_encode($this->input->post('IsPackageFeatureDisplayOnHomePage', TRUE)),
                "package_service_title"                     => $this->input->post('PackageServiceTitle', TRUE),
                "package_service_heading"                   => json_encode($this->input->post('PackageServiceHeading', TRUE)),
                "package_service_desc"                      => json_encode($this->input->post('PackageServiceDescription', TRUE)),
                "discount_on_package"                       => $this->input->post('Discount', TRUE),
                "is_package_display_on_home_page"           => $this->input->post('is_package_display_on_home_page', TRUE),
                "package_layout"                            => $this->input->post('pageLayout', TRUE),
                "allow_comments"                            => ($this->input->post('allowComments', TRUE)) ? $this->input->post('allowComments', TRUE) : 'No',
                "seo_meta_title"                            => $this->input->post('seoMetaTitle', TRUE),
                "seo_meta_keywords"                         => $this->input->post('seoMetaKeywords', TRUE),
                "seo_meta_desc"                             => $this->input->post('seoMetaDescription', TRUE),
                "package_status"                            => $this->input->post('status', TRUE),
                "created_date"                              => date('Y-m-d H:i:s'),               
                
            );
            
            if ($_FILES['pageBannerImages']['error'] == 0) {

                $config['upload_path'] = './uploads/packages_images';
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
                    $pageData['package_image'] = $file_name;
                }
            }
            
            if ($this->session->flashdata('file_error')) {
                $this->add();
            } else {
                
                $pageInsert = $this->Mods->single_insert('packages', $pageData);

                if ($pageInsert) {
                    $this->session->set_flashdata('SuccessPackages', 'Post Created.');
                    redirect(base_url('Mod/Packages/manage'));
                }
                
            }
            
        }
    }

    public function edit($id = ''){

        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'packages', $condition = 'package_id', $id) : '';
        
        if (is_array($pageData)) {
            
            $companies                      = $this->Mods->getAllCompanies();

            $categories                     = $this->Mods->getPackagesCategory();
            $this->data['categories']       = $categories;

            $subCategories                  = $this->Mods->getSubCategories($company_id = 87, $category_id = 12);            
            $this->data['subCategories']    = $subCategories;            
           
            $this->data['companies']        = $companies;
            
            $pageData[0]->package_feature_heading                   = json_decode($pageData[0]->package_feature_heading);
            $pageData[0]->package_feature_desc                      = json_decode($pageData[0]->package_feature_desc);
            $pageData[0]->is_package_feature_display_on_home_page   = json_decode($pageData[0]->is_package_feature_display_on_home_page);
            
            $pageData[0]->package_service_heading                   = json_decode($pageData[0]->package_service_heading);
            $pageData[0]->package_service_desc                      = json_decode($pageData[0]->package_service_desc);

            if ($this->input->post('PackageServiceHeading')){
                
                $services_heading   = $this->input->post('PackageServiceHeading');
                $services_desc      = $this->input->post('PackageServiceDescription');
                
            }else{

                $services_heading   = $pageData[0]->package_service_heading;
                $services_desc      = $pageData[0]->package_service_desc;
                
            }
            
            if ($this->input->post('PackageFeatureHeading')){
                
                $feature_heading                = $this->input->post('PackageFeatureHeading');
                $feature_desc                   = $this->input->post('PackageFeatureDescription');
                $feature_display_on_home_page   = $this->input->post('IsPackageFeatureDisplayOnHomePage');
                
            }else{

                $feature_heading                = $pageData[0]->package_feature_heading;
                $feature_desc                   = $pageData[0]->package_feature_desc;
                $feature_display_on_home_page   = $pageData[0]->is_package_feature_display_on_home_page;
                
            }

            $this->data['services_heading']             = $services_heading;
            $this->data['services_desc']                = $services_desc;
            $this->data['feature_heading']              = $feature_heading;
            $this->data['feature_desc']                 = $feature_desc;
            $this->data['feature_display_on_home_page'] = $feature_display_on_home_page;
            
            $this->data['packageData'] = $pageData[0];
            
        } else {
            
            $this->session->set_flashdata('PackageDataError', 'Record Not Exists.');
            $this->data['packageData'] = '';
            redirect(base_url('Mod/Packages/manage'));                        
            
        }
        
        $this->title            = "Admin - Edit Package";        
        $this->data['title']    = $this->title;        
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/package/editPackage', $this->data);
        $this->load->view('Mod/footer/adminFooter');        
        
    }

    public function update(){
        
        $id = base64_decode($_POST['packageID']);
        
        if ($this->form_validation->run('EditPackage') == FALSE) {
            $this->edit($id);
        } else {

            $pageData = array(
                
                "user_id"                                   => $_SESSION['adminData']['user_id'], 
                "company_id"                                => $this->input->post('company', TRUE), 
                "category_id"                               => $this->input->post('category', TRUE),
                "sub_category_id"                           => $this->input->post('subCategory', TRUE),
                "package_name"                              => $this->input->post('PackageName', TRUE),
                "package_slug"                              => $this->input->post('PackageSlug', TRUE),
                "package_banner_title"                      => $this->input->post('PackageBannerTitle', TRUE),                
                "package_short_desc"                        => $this->input->post('PackageShortDescription', TRUE),
                "package_price"                             => $this->input->post('PackagePrice', TRUE),
                "package_title"                             => $this->input->post('PackageTitle', TRUE),
                "package_desc"                              => $this->input->post('pageContent', TRUE),
                "package_image"                             => NULL,
                "package_feature_title"                     => $this->input->post('PackageFeatureTitle', TRUE),
                "package_feature_heading"                   => json_encode($this->input->post('PackageFeatureHeading', TRUE)),
                "package_feature_desc"                      => json_encode($this->input->post('PackageFeatureDescription', TRUE)),
                "is_package_feature_display_on_home_page"   => json_encode($this->input->post('IsPackageFeatureDisplayOnHomePage', TRUE)),
                "package_service_title"                     => $this->input->post('PackageServiceTitle', TRUE),
                "package_service_heading"                   => json_encode($this->input->post('PackageServiceHeading', TRUE)),
                "package_service_desc"                      => json_encode($this->input->post('PackageServiceDescription', TRUE)),
                "discount_on_package"                       => $this->input->post('Discount', TRUE),
                "is_package_display_on_home_page"           => $this->input->post('is_package_display_on_home_page', TRUE),
                "package_layout"                            => $this->input->post('pageLayout', TRUE),
                "allow_comments"                            => ($this->input->post('allowComments', TRUE)) ? $this->input->post('allowComments', TRUE) : 'No',
                "seo_meta_title"                            => $this->input->post('seoMetaTitle', TRUE),
                "seo_meta_keywords"                         => $this->input->post('seoMetaKeywords', TRUE),
                "seo_meta_desc"                             => $this->input->post('seoMetaDescription', TRUE),
                "package_status"                            => $this->input->post('status', TRUE),
                "updated_date"                              => date('Y-m-d H:i:s'),                               

            );
            
            if ($_FILES['pageBannerImages']['error'] == 0) {

                $config['upload_path'] = './uploads/packages_images';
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
                    $pageData['package_image'] = $file_name;
                    
                    if ($this->input->post('pageBannerImage')){
                        $preFile = "uploads/packages_images/" . $this->input->post('pageBannerImage', TRUE);
                        unlink($preFile);
                    }
                    
                }
            }else{
                $pageData['package_image'] = $this->input->post('pageBannerImage', TRUE);
            }

            if ($this->session->flashdata('file_error')) {
                $this->edit($id);
            } else {
            
                $updatePage = $this->Mods->update($table_name = 'packages', $conditionField = array('package_id' => $id), $pageId = $id, $data = $pageData);

                if ($updatePage){
                    $this->session->set_flashdata('SuccessUpdatePackages', 'Page Record Updated.');
                    redirect(base_url('Mod/Packages/manage'));
                }
                
            }
            
        }        
        
    }
    
    public function view($id = ''){

        $postData = ($id) ? $this->Mods->getIdByName($table_name = 'packages', $condition = 'package_id', $id) : '';

//        echo "<pre>";
//        print_r($postData);
//        die();
        
        if (is_array($postData)) {
            
            $companyName        = ($postData[0]->company_id) ? $this->Mods->getIdByName($table_name = 'companies', $condition = 'id', $postData[0]->company_id) : '';
            $userName           = ($postData[0]->user_id) ? $this->Mods->getIdByName($table_name = 'users', $condition = 'id', $postData[0]->user_id) : '';
            $categoryName       = ($postData[0]->category_id) ? $this->Mods->getIdByName($table_name = 'categories', $condition = 'category_id', $postData[0]->category_id) : '';
            $subCategoryName    = ($postData[0]->sub_category_id) ? $this->Mods->getIdByName($table_name = 'sub_categories', $condition = 'sub_category_id', $postData[0]->sub_category_id) : '';

            $postData[0]->package_feature_heading                   = json_decode($postData[0]->package_feature_heading);
            $postData[0]->package_feature_desc                      = json_decode($postData[0]->package_feature_desc);
            $postData[0]->is_package_feature_display_on_home_page   = json_decode($postData[0]->is_package_feature_display_on_home_page);
            
            $postData[0]->package_service_heading                   = json_decode($postData[0]->package_service_heading);
            $postData[0]->package_service_desc                      = json_decode($postData[0]->package_service_desc);
            
            $this->data['companyName']          = $companyName[0]->company_name;
            $this->data['categoryName']         = $categoryName[0]->category_name;
            $this->data['subCategoryName']      = is_array($subCategoryName) ? $subCategoryName[0]->sub_category_name: '';
            $this->data['userName']             = is_array($userName) ? $userName[0]->userName : '';
            $this->data['packageData']          = $postData[0];
            
        } else {
            
            $this->session->set_flashdata('PackageDataError', 'Record Not Exists.');
            $this->data['packageData'] = '';
            redirect(base_url('Mod/Packages/manage'));                        
            
        }
        
        $this->title = "Admin - Package Details";        
        $this->data['title'] = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/package/viewPackage', $this->data);
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function delete(){
        
        $id = $_POST['delID'];
        
        $this->load->model('Mods');
        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'packages', $condition = 'package_id', $id) : '';
        
        if (is_array($pageData)) {

            $file = 'uploads/packages_images/' . $pageData[0]->package_image;
            
            if (file_exists($file)){
                unlink('uploads/packages_images/' . $pageData[0]->package_image);
            }
            
            $del = $this->Mods->delete_single($pageId = $id, $conditionField = 'package_id', $table_name = 'packages');            
            
        } else {
            $del = FALSE;
        }

        echo ($del) ? TRUE : FALSE;
        
    }
    
    public function manage(){
        
        $this->title = "Admin - Manage Packages";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/package/managePackages');
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function adminLoadPackagesData() {

        $aColumns               = array('packages.package_id', 'companies.company_name', 'users.userName', 'categories.category_name', 'sub_categories.sub_category_name', 'packages.package_name', 'packages.package_slug', 'packages.package_title', 'packages.package_price', 'packages.discount_on_package', 'packages.is_package_display_on_home_page', 'packages.package_layout', 'packages.package_status', 'packages.created_date');
        $aColumns_for_sorting   = array('packages.package_id', 'categories.category_name', 'sub_categories.sub_category_name', 'packages.package_name', 'packages.package_slug', 'packages.package_title', 'packages.package_price', 'packages.discount_on_package', 'packages.is_package_display_on_home_page', 'packages.package_layout', 'packages.package_status', 'packages.created_date');
        $aColumns_for_loop      = array('package_name', 'category_name', 'sub_category_name', 'package_slug', 'package_price', 'discount_on_package', 'package_status', 'created_date');

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "package_id";

        /* DB table to use */
        $sTable = "packages";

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
 
        $joins = "  left JOIN companies on companies.id = packages.company_id 
                    left JOIN categories on categories.category_id = packages.category_id 
                    left JOIN sub_categories on sub_categories.sub_category_id = packages.sub_category_id 
                    left JOIN users on users.id = packages.user_id 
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
                
                $aRow['created_date']     = date("d M Y", strtotime($aRow['created_date']));
                $aRow['sub_category_name']      = ($aRow['sub_category_name']) ? $aRow['sub_category_name'] : '' ;

                if ($aRow['package_status'] == 2){
                    $aRow['package_status']    = '<button class="btn btn-warning" style="padding: 2px 8px; font-size: 13px;">Publish</button>';
                }elseif($aRow['package_status'] == 1){
                    $aRow['package_status']    = '<button class="btn btn-info" style="padding: 2px 8px; font-size: 13px;">Active</button>';                    
                }else{
                    $aRow['package_status']    = '<button class="btn btn-danger" style="padding: 2px 8px; font-size: 13px;">IN-Active</button>';                                        
                }
                
                $aRow['package_slug']      = "<a href='" . base_url() . $aRow['package_slug'] . "' target='_blank'>" . $aRow['package_slug'] ."</a>";
                
                $row[] = $x;
                
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
                
            }

            $update = '<a title="Edit Post" style="padding: 0 0 0 0" href="' . base_url('Mod/Packages/edit/') . $aRow['package_id'] . '" type="button" class="btn" ><i class="fa fa-edit"></i></a>';
            $view = '<a title="View Post" style="padding: 0 0 0 0" href="' . base_url('Mod/Packages/view/') . $aRow['package_id'] . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
            $delete = '<button title="Delete Post" style="padding: 0 0 0 0 0; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;outline:none; color: red" class="" onclick="deletePackage('.$aRow['package_id'].')" name="del" data-value="'.$aRow['package_id'].'"><i class="fa fa-trash"></i></button>';
 
            $row[] = $update . $view . $delete;
            
            $output['aaData'][] = $row;
            $x++;
        }
        
        echo json_encode($output);
        
    }        
    
    public function compare_packages(){
        
        $this->title          = "Admin - Compare Packages";        
        $this->data['title']  = $this->title;
        
        $sql_compare_packages = "select * from packages_comparison";
        $results               = $this->db->query($sql_compare_packages)->result(); 
        
        if ($_POST){

            $post_data = array_chunk($_POST, 5);
            
            foreach ($results as $key => $result){
                
                $packages_comparison_id = $result->id;
                
                $data = array(

                    'user_id'                   => $_SESSION['adminData']['user_id'], 
                    'company_id'                => 87, 
                    'package_digital'           => $post_data[$key][0],                     
                    'package_digital_print'     => $post_data[$key][1], 
                    'package_privacy'           => $post_data[$key][2],
                    'package_fully_inclusive'   => $post_data[$key][3],
                    'package_international'     => $post_data[$key][4],
                    'updated_at'                => date('Y-m-d H:i:s') 
                    
                );
                
                $update = $this->Mods->update($table_name = 'packages_comparison', $conditionField = array('id' => $packages_comparison_id), $pageId = $packages_comparison_id, $data = $data);                
                
            }
            
            if ($update){
                $this->session->set_flashdata('compare_packages', 'Compare Packages Has Been Updated.');
                redirect(base_url('Mod/Packages/compare_packages'));
            }
            
        }
        
        $this->data['result'] = $results;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/package/compare_packages');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function getCategories(){
        

        $company_id                 = $_POST['company'];
        $results                    = $this->Mods->getCategoriesByCompany($company_id);
        
        $html = "";
        $html .= "<option value=''>Select Category</option>";
        
        if ($results){
            
            foreach ($results as $result){
                $html .= "<option value='$result->category_id'>$result->category_name</option>";                
            }
            
        }else{
            $html .= "<option value=''>No Result Found</option>";
        }
        
        echo $html;
        
    }    
    
    public function getSubCategories(){

        $company_id                    = $_POST['company'];
        $category_id                   = $_POST['category'];
        $results                       = $this->Mods->getSubCategories($company_id, $category_id);            
        
        $html       = "";
        $html      .= "<option value=''>Select Sub Category</option>";
        
        if ($results){
            
            foreach ($results as $result){
                $html .= "<option value='$result->sub_category_id'>$result->sub_category_name</option>";                
            }
            
        }else{
            $html .= "<option value=''>No Result Found</option>";
        }
        
        echo $html;
        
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
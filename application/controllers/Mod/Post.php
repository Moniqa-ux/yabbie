<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Post extends MY_Controller{
    
    public function __construct() {
        parent::__construct();
    }

    public function add(){
        
        $companies                  = $this->Mods->getAllCompanies();
        $pages                      = $this->Mods->getAllPages();
        $services                   = $this->Mods->getAllServices();
        $packages                   = $this->Mods->getAllPackages();
        
        if (!empty($_POST['company'])){
            
            $company_id                 = $_POST['company'];
            $categories                 = $this->Mods->getCategoriesByCompany($company_id);
            $this->data['categories']   = $categories;
            
        }else{
            $this->data['categories']   = "";
        }
        
        if (!empty($_POST['category']) && !empty($_POST['company'])){

            $company_id                    = $_POST['company'];
            $category_id                   = $_POST['category'];
            $subCategories                 = $this->Mods->getSubCategories($company_id, $category_id);            
            $this->data['subCategories']   = $subCategories;            
            
        }else{
            $this->data['subCategories']   = "";
        }
        
        $this->title                = "Admin - Add Post";        
        
        $this->data['companies']    = $companies;
        $this->data['pages']        = $pages;
        $this->data['services']     = $services;
        $this->data['packages']     = $packages;
        $this->data['title']        = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/post/addPost');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function create() {
        
        if ($this->form_validation->run('addPost') == FALSE) {
            $this->add();
        } else {

            $pageData = array(
                'company_id'            => $this->input->post('company', TRUE),
                'user_id'               => $_SESSION['adminData']['user_id'],
                'category_id'           => $this->input->post('category', TRUE),
                'sub_category_id'       => $this->input->post('subCategory', TRUE),
                'page_id'               => ($this->input->post('parentPage', TRUE) == "") ? 0 : $this->input->post('parentPage', TRUE),
                'post_title'            => $this->input->post('pageName', TRUE),
                'post_slug'             => $this->input->post('pageSlug', TRUE),
                'post_content'          => $this->input->post('pageContent'),
                'Post_display_on_package'          => $this->input->post('packagePage'),
                'Post_display_on_service'          => $this->input->post('servicePage'),
                'post_status'           => $this->input->post('status', TRUE),
                'seo_meta_title'        => $this->input->post('seoMetaTitle', TRUE),
                'seo_meta_keywords'     => $this->input->post('seoMetaKeywords', TRUE),
                'seo_meta_description'  => $this->input->post('seoMetaDescription', TRUE),
                'post_image'            => NULL,
                'post_layout'           => $this->input->post('pageLayout', TRUE),
                'allow_comment'         => ($this->input->post('allowComments', TRUE)) ? $this->input->post('allowComments', TRUE) : 0,
                'created_at'            => date('Y-m-d H:i:s'),
            );
            
            if ($_FILES['pageBannerImages']['error'] == 0) {

                $config['upload_path'] = './uploads/post_images';
                $config['allowed_types'] = 'jpg|jpeg|gif|png|flv';
                $config['max_size'] = '500000';
                $config['file_name'] = $this->input->post('pageSlug', TRUE) . $this->upload->data('file_ext');                
                
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('pageBannerImages')) {

                    $imgErrs = str_replace("<p>", "", $this->upload->display_errors());
                    $imgErrs = str_replace("</p>", "", $imgErrs);
                    $this->session->set_flashdata('file_error', $imgErrs);
                    $this->add();
                    
                } else {

                    $file = array('pageBannerImages' => $this->upload->data());
                    $file_name = $file['pageBannerImages']['file_name'];
                    $pageData['post_image'] = $file_name;
                }
            }
            
            if ($this->session->flashdata('file_error')) {
                $this->add();
            } else {
                
                $pageInsert = $this->Mods->single_insert('posts', $pageData);

                if ($pageInsert) {
                    $this->session->set_flashdata('SuccessPost', 'Post Created.');
                    redirect(base_url('Mod/Post/manage'));
                }
                
            }
            
        }
    }

    public function edit($id = ''){

        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'posts', $condition = 'post_id', $id) : '';
        
        if (is_array($pageData)) {
            
            $companies                  = $this->Mods->getAllCompanies();
            $pages                      = $this->Mods->getAllPages();
            $services                   = $this->Mods->getAllServices();
            $packages                   = $this->Mods->getAllPackages();
            
            $this->data['companies']    = $companies;
            $this->data['pages']        = $pages;
           
            if (!empty($_POST['company']) || !empty($pageData[0]->company_id)){

                $company_id                 = isset($_POST['company']) ? $_POST['company'] : $pageData[0]->company_id;
                $categories                 = $this->Mods->getCategoriesByCompany($company_id);
                $this->data['categories']   = $categories;

            }else{
                $this->data['categories']   = "";
            }

            if (!empty($_POST['category']) && !empty($_POST['company']) || !empty($pageData[0]->company_id) && !empty($pageData[0]->category_id)){

                $company_id                    = isset($_POST['company']) ? $_POST['company'] : $pageData[0]->company_id;
                $category_id                   = isset($_POST['category']) ? $_POST['category'] : $pageData[0]->category_id;
                $subCategories                 = $this->Mods->getSubCategories($company_id, $category_id);            
                $this->data['subCategories']   = $subCategories;            

            }else{
                $this->data['subCategories']   = "";
            }
            
            $this->data['postData'] = $pageData[0];
            $this->data['services']     = $services;
            $this->data['packages']     = $packages;
            
        } else {
            
            $this->session->set_flashdata('PostDataError', 'Record Not Exists.');
            $this->data['postData'] = '';
            redirect(base_url('Mod/Post/manage'));                        
            
        }
        
        $this->title            = "Admin - Edit Post";        
        $this->data['title']    = $this->title;        
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/post/editPost', $this->data);
        $this->load->view('Mod/footer/adminFooter');        
        
    }

    public function update(){
        
        $id = base64_decode($_POST['PostID']);
        
        if ($this->form_validation->run('updatePost') == FALSE) {
            $this->edit($id);
        } else {

            $pageData = array(
                'company_id'            => $this->input->post('company', TRUE),
                'user_id'               => $_SESSION['adminData']['user_id'],
                'category_id'           => $this->input->post('category', TRUE),
                'sub_category_id'       => $this->input->post('subCategory', TRUE),
                'page_id'               => ($this->input->post('parentPage', TRUE) == "") ? 0 : $this->input->post('parentPage', TRUE),
                'post_title'            => $this->input->post('pageName', TRUE),
                'post_slug'             => $this->input->post('pageSlug', TRUE),
                'post_content'          => $this->input->post('pageContent'),
                'Post_display_on_package'          => $this->input->post('packagePage'),
                'Post_display_on_service'          => $this->input->post('servicePage'),                
                'post_status'           => $this->input->post('status', TRUE),
                'seo_meta_title'        => $this->input->post('seoMetaTitle', TRUE),
                'seo_meta_keywords'     => $this->input->post('seoMetaKeywords', TRUE),
                'seo_meta_description'  => $this->input->post('seoMetaDescription', TRUE),
                'post_image'            => NULL,
                'post_layout'           => $this->input->post('pageLayout', TRUE),
                'allow_comment'         => ($this->input->post('allowComments', TRUE)) ? $this->input->post('allowComments', TRUE) : 0,
                'created_at'            => date('Y-m-d H:i:s'),
            );

//                        echo "<pre>";
//                        print_r($pageData);
//                        die();
            
            if ($_FILES['pageBannerImages']['error'] == 0) {

                $config['upload_path'] = './uploads/post_images';
                $config['allowed_types'] = 'jpg|jpeg|gif|png|flv';
                $config['max_size'] = '500000';
                $config['file_name'] = $this->input->post('pageSlug', TRUE) . $this->upload->data('file_ext');                                
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('pageBannerImages')) {

                    $imgErrs = str_replace("<p>", "", $this->upload->display_errors());
                    $imgErrs = str_replace("</p>", "", $imgErrs);
                    $this->session->set_flashdata('file_error', $imgErrs);
                    $this->edit($id);
                    
                } else {
                    
                    $file = array('pageBannerImages' => $this->upload->data());
                    $file_name = $file['pageBannerImages']['file_name'];
                    $pageData['post_image'] = $file_name;
                    
                    if ($this->input->post('pageBannerImage')){
                        $preFile = "uploads/post_images/" . $this->input->post('pageBannerImage', TRUE);
                        unlink($preFile);
                    }
                    
                }
            }else{
                $pageData['post_image'] = $this->input->post('pageBannerImage', TRUE);
            }

            if ($this->session->flashdata('file_error')) {
                $this->edit($id);
            } else {
            
                $updatePage = $this->Mods->update($table_name = 'posts', $conditionField = array('post_id' => $id), $pageId = $id, $data = $pageData);

                if ($updatePage){
                    $this->session->set_flashdata('SuccessUpdatePost', 'Page Record Updated.');
                    redirect(base_url('Mod/Post/manage'));
                }
                
            }
            
        }        
        
    }
    
    public function view($id = ''){

        $postData = ($id) ? $this->Mods->getIdByName($table_name = 'posts', $condition = 'post_id', $id) : '';
        
        if (is_array($postData)) {
            
            $companyName        = ($postData[0]->company_id) ? $this->Mods->getIdByName($table_name = 'companies', $condition = 'id', $postData[0]->company_id) : '';
            $categoryName       = ($postData[0]->category_id) ? $this->Mods->getIdByName($table_name = 'categories', $condition = 'category_id', $postData[0]->category_id) : '';
            $subCategoryName    = ($postData[0]->sub_category_id) ? $this->Mods->getIdByName($table_name = 'sub_categories', $condition = 'sub_category_id', $postData[0]->sub_category_id) : '';
            $pageName           = ($postData[0]->page_id) ? $this->Mods->getIdByName($table_name = 'pages', $condition = 'page_id', $postData[0]->page_id) : '';
            
            $this->data['companyName']          = $companyName[0]->company_name;
            $this->data['categoryName']         = $categoryName[0]->category_name;
            $this->data['subCategoryName']      = is_array($subCategoryName) ? $subCategoryName[0]->sub_category_name: '';
            $this->data['pageName']             = is_array($pageName) ? $pageName[0]->page_name : '';
            $this->data['postData']             = $postData[0];
            
        } else {
            
            $this->session->set_flashdata('PostDataError', 'Record Not Exists.');
            $this->data['postData'] = '';
            redirect(base_url('Mod/Post/manage'));                        
            
        }
        
        $this->title = "Admin - Post Details";        
        $this->data['title'] = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/post/viewPost', $this->data);
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function delete(){
        
        $id = $_POST['delID'];
        
        $this->load->model('Mods');
        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'posts', $condition = 'post_id', $id) : '';
        
        if (is_array($pageData)) {

            $file = 'uploads/post_images/' . $pageData[0]->post_image;
            
            if (file_exists($file)){
                unlink('uploads/post_images/' . $pageData[0]->post_image);
            }
            
            $del = $this->Mods->delete_single($pageId = $id, $conditionField = 'post_id', $table_name = 'posts');            
            
        } else {
            $del = FALSE;
        }

        echo ($del) ? TRUE : FALSE;
        
    }
    
    public function manage(){
        
        $this->title = "Admin - Manage Posts";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/post/managePosts');
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function adminLoadPagesData() {

        $aColumns               = array('posts.post_id', 'posts.company_id', 'posts.user_id', 'posts.category_id', 'posts.sub_category_id', 'companies.company_name', 'categories.category_name', 'sub_categories.sub_category_name', 'posts.post_title', 'posts.post_slug', 'posts.post_status', 'posts.created_at');
        $aColumns_for_sorting   = array('posts.post_id', 'posts.post_title', 'companies.company_name', 'categories.category_name', 'sub_categories.sub_category_name', 'posts.post_slug', 'posts.post_status', 'posts.created_at');
        $aColumns_for_loop      = array( 'post_title', 'category_name', 'sub_category_name', 'post_slug', 'post_status', 'created_at' );

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "post_id";

        /* DB table to use */
        $sTable = "posts";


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
 
        $joins = "  left JOIN companies on companies.id = posts.company_id 
                    left JOIN categories on categories.category_id = posts.category_id 
                    left JOIN sub_categories on sub_categories.sub_category_id = posts.sub_category_id 
--                    left JOIN pages on pages.page_id = posts.page_id 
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
//                $aRow['page_name']      = ($aRow['page_name']) ? $aRow['page_name'] : '' ;
                $aRow['sub_category_name']      = ($aRow['sub_category_name']) ? $aRow['sub_category_name'] : '' ;

                if ($aRow['post_status'] == 2){
                    $aRow['post_status']    = '<button class="btn btn-warning" style="padding: 2px 8px; font-size: 13px;">Publish</button>';
                }elseif($aRow['post_status'] == 1){
                    $aRow['post_status']    = '<button class="btn btn-info" style="padding: 2px 8px; font-size: 13px;">Active</button>';                    
                }else{
                    $aRow['post_status']    = '<button class="btn btn-danger" style="padding: 2px 8px; font-size: 13px;">IN-Active</button>';                                        
                }
                
                $aRow['post_slug']      = "<a href='" . base_url() . $aRow['post_slug'] . "' target='_blank'>" . $aRow['post_slug'] ."</a>";
                
                $row[] = $x;
                
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
                
            }

            $update = '<a title="Edit Post" style="padding: 0 0 0 0" href="' . base_url('Mod/Post/edit/') . $aRow['post_id'] . '" type="button" class="btn" ><i class="fa fa-edit"></i></a>';
            $view = '<a title="View Post" style="padding: 0 0 0 0" href="' . base_url('Mod/Post/view/') . $aRow['post_id'] . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
            $delete = '<button title="Delete Post" style="padding: 0 0 0 0 0; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;outline:none; color: red" class="" onclick="deletePost('.$aRow['post_id'].')" name="del" data-value="'.$aRow['post_id'].'"><i class="fa fa-trash"></i></button>';
 
            $row[] = $update . $view . $delete;
            
            $output['aaData'][] = $row;
            $x++;
        }
        
        echo json_encode($output);
        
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
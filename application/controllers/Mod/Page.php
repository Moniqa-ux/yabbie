<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Page extends MY_Controller{
    
    public function __construct() {
        parent::__construct();
    }

    public function add(){
        
        $companies                  = $this->Mods->getAllCompanies();
        $pages                      = $this->Mods->getAllPages();
        
        $this->title                = "Admin - Add Page";        
        $this->data['companies']    = $companies;
        $this->data['pages']        = $pages;
        $this->data['title']        = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/page/addPage');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function create() {

        if ($this->form_validation->run('addPage') == FALSE) {
            $this->add();
        } else {

            $pageData = array(
                'company_id'            => $this->input->post('company', TRUE),
                'user_id'               => $_SESSION['adminData']['user_id'],
                'page_name'             => $this->input->post('pageName', TRUE),
                'page_title'            => $this->input->post('pageTitle', TRUE),
                'page_slug'             => $this->input->post('pageSlug', TRUE),
                'page_type'             => $this->input->post('pageType', TRUE),
                'page_content'          => $this->input->post('pageContent'),
                'banner_images'         => NULL,
                'page_layout'           => $this->input->post('pageLayout', TRUE),
                'seo_meta_title'        => $this->input->post('seoMetaTitle', TRUE),
                'seo_meta_keywords'     => $this->input->post('seoMetaKeywords', TRUE),
                'seo_meta_description'  => $this->input->post('seoMetaDescription', TRUE),
                'page_status'           => $this->input->post('status', TRUE),
                'created_at'            => date('Y-m-d H:i:s'),
                'parent_page'           => ($this->input->post('parentPage', TRUE) == "No Parent Page") ? 0 : $this->input->post('parentPage', TRUE),
                'page_order'            => ($this->input->post('pageOrder', TRUE)) ? $this->input->post('pageOrder', TRUE) : 0,
                'allow_comment'         => ($this->input->post('allowComments', TRUE)) ? $this->input->post('allowComments', TRUE) : 0
            );

            if ($_FILES['pageBannerImages']['error'] == 0) {

                $config['upload_path'] = './uploads/pages_images';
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
                    $pageData['banner_images'] = $file_name;
                }
            }
            
            if ($this->session->flashdata('file_error')) {
                $this->add();
            } else {
                
                $pageInsert = $this->Mods->single_insert('pages', $pageData);

                if ($pageInsert) {
                    $this->session->set_flashdata('SuccessPage', 'Page Created.');
                    redirect(base_url('Mod/Page/manage'));
                }
                
            }
            
        }
    }

    public function edit($id = ''){
        
        $this->load->model('Mods');
        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'pages', $condition = 'page_id', $id) : '';
        
        if (is_array($pageData)) {
            
            $companies               = $this->Mods->getAllCompanies();
            $pages                   = $this->Mods->getAllPages();
            
            $this->data['companies'] = $companies;
            $this->data['pages']     = $pages;
            $this->data['pageData']  = $pageData[0];
            
        } else {
            
            $this->session->set_flashdata('pageDataError', 'Record Not Exists.');
            $this->data['pageData'] = '';
            redirect(base_url('Mod/Page/manage'));                        
            
        }
        
        $this->title = "Admin - Edit Page";        
        $this->data['title'] = $this->title;        
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/page/editPage', $this->data);
        $this->load->view('Mod/footer/adminFooter');        
        
    }

    public function update(){
        
        $id = base64_decode($_POST['pageID']);
        
        if ($this->form_validation->run('UpdatePage') == FALSE) {
            $this->edit($id);
        } else {

            $pageData = array(
                'company_id' => $this->input->post('company', TRUE),
                'user_id' => $_SESSION['adminData']['user_id'],
                'page_name' => $this->input->post('pageName', TRUE),
                'page_title' => $this->input->post('pageTitle', TRUE),
                'page_slug' => $this->input->post('pageSlug', TRUE),
                'page_type' => $this->input->post('pageType', TRUE),                
                'page_content' => $this->input->post('pageContent'),
                'banner_images' => NULL,
                'page_layout' => $this->input->post('pageLayout', TRUE),
                'seo_meta_title' => $this->input->post('seoMetaTitle', TRUE),
                'seo_meta_keywords' => $this->input->post('seoMetaKeywords', TRUE),
                'seo_meta_description' => $this->input->post('seoMetaDescription', TRUE),
                'page_status' => $this->input->post('status', TRUE),
                'updated_at' => date('Y-m-d H:i:s'),
                'parent_page'           => ($this->input->post('parentPage', TRUE) == "No Parent Page") ? 0 : $this->input->post('parentPage', TRUE),
                'page_order'            => ($this->input->post('pageOrder', TRUE)) ? $this->input->post('pageOrder', TRUE) : 0,
                'allow_comment'         => ($this->input->post('allowComments', TRUE)) ? $this->input->post('allowComments', TRUE) : 0                
            );

            if ($_FILES['pageBannerImages']['error'] == 0) {

                $config['upload_path'] = './uploads/pages_images';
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
                    $pageData['banner_images'] = $file_name;
                    
                    if ($this->input->post('pageBannerImage')){
                        $preFile = "uploads/pages_images/" . $this->input->post('pageBannerImage', TRUE);
                        unlink($preFile);
                    }
                    
                }
            }else{
                $pageData['banner_images'] = $this->input->post('pageBannerImage', TRUE);
            }

            if ($this->session->flashdata('file_error')) {
                $this->edit($id);
            } else {
            
                $updatePage = $this->Mods->update($table_name = 'pages', $conditionField = array('page_id' => $id), $pageId = $id, $data = $pageData);

                if ($updatePage){
                    $this->session->set_flashdata('SuccessUpdatePage', 'Page Record Updated.');
                    redirect(base_url('Mod/Page/manage'));
                }
            }
            
        }        
        
    }
    
    public function view($id = ''){
        
        $this->load->model('Mods');
        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'pages', $condition = 'page_id', $id) : '';
        
        if (is_array($pageData)) {
            $companyName = ($pageData[0]->company_id) ? $this->Mods->getIdByName($table_name = 'companies', $condition = 'id', $pageData[0]->company_id) : '';
            
            $this->data['companyName']             = $companyName[0]->company_name;
            $this->data['pageData']             = $pageData[0];
        } else {
            $this->session->set_flashdata('pageDataError', 'Record Not Exists.');
            $this->data['pageData'] = '';
            redirect(base_url('Mod/Page/manage'));                        
        }
        
        $this->title = "Admin - Page Details";        
        $this->data['title'] = $this->title;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/page/viewPage', $this->data);
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function delete(){
        
        $id = $_POST['delID'];
        
        $this->load->model('Mods');
        $pageData = ($id) ? $this->Mods->getIdByName($table_name = 'pages', $condition = 'page_id', $id) : '';
        
        if (is_array($pageData)) {

            $file = 'uploads/pages_images/' . $pageData[0]->banner_images;
            
            if (file_exists($file)){
                unlink('uploads/pages_images/' . $pageData[0]->banner_images);
            }
            
            $del = $this->Mods->delete_single($pageId = $id, $conditionField = 'page_id', $table_name = 'pages');            
            
        } else {
            $del = FALSE;
        }

        echo ($del) ? TRUE : FALSE;
        
    }
    
    public function manage(){
        
        $this->title = "Admin - Manage Pages";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/page/managePages');
        $this->load->view('Mod/footer/adminFooter');        
        
    }
    
    public function adminLoadPagesData() {

        $aColumns = array(
//            'pages.page_id', 'pages.page_name', 'companies.company_name', 'pages.parent_page', 'pages.page_slug', 'pages.page_type', 'pages.page_layout', 'pages.page_status', 'pages.created_at'
            'pages.page_id', 'pages.page_name', 'pages.parent_page', 'pages.page_slug', 'pages.page_type', 'pages.page_layout', 'pages.page_status', 'pages.created_at'
        );

        $aColumns_for_sorting = array('pages.page_id', 'pages.page_name', 'pages.parent_page', 'pages.page_slug', 'pages.page_type', 'pages.page_layout', 'pages.page_status', 'pages.created_at');
        
        $aColumns_for_loop = array('page_name', 'page_type', 'parent_page', 'page_layout', 'page_slug', 'page_status', 'created_at');

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "page_id";

        /* DB table to use */
        $sTable = "pages";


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
 
        $joins = "  INNER JOIN companies on companies.id = pages.company_id ";

        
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

                $pageData = ($aRow['parent_page'] == 0) ? 'No Parent Page' : $this->Mods->getIdByName($table_name = 'pages', $condition = 'page_id', $aRow['parent_page']);
                
                $aRow['created_at']     = date("d M Y", strtotime($aRow['created_at']));
                $aRow['parent_page']    = is_array($pageData) ? $pageData[0]->page_name : $pageData ;
                $aRow['page_status']    = ($aRow['page_status']) ? '<button class="btn btn-success" style="padding: 2px 8px; font-size: 13px;">Active</button>' : '<button class="btn btn-danger" style="padding: 2px 8px; font-size: 13px;">In-Active</button>';
                $aRow['page_slug']      = "<a href='" . base_url() . $aRow['page_slug'] . "' target='_blank'>" . $aRow['page_slug'] ."</a>";
                
                $row[] = $x;
                
                
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
            }

            $update = '<a title="Edit Page" style="padding: 0 0 0 0" href="' . base_url('Mod/Page/edit/') . $aRow['page_id'] . '" type="button" class="btn" ><i class="fa fa-edit"></i></a>';
            $view = '<a title="View Page" style="padding: 0 0 0 0" href="' . base_url('Mod/Page/view/') . $aRow['page_id'] . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
            $delete = '<button title="Delete Page" style="padding: 0 0 0 0 0; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;outline:none; color: red" class="" onclick="deletePage('.$aRow['page_id'].')" name="del" data-value="'.$aRow['page_id'].'"><i class="fa fa-trash"></i></button>';
 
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
<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }
    
    public function add() {

        $companies                  = $this->Mods->getAllCompanies();
        $this->data['companies']    = $companies;
        $this->title                = "Admin - Add Menu";
        $this->data['title']        = $this->title;
        
        $pages_sql                  = "SELECT * FROM `pages` WHERE parent_page = 0 order by page_name asc";
        $pages                      = ($pages_sql) ? $this->db->query($pages_sql)->result() : FALSE;        

        $posts_sql                  = "SELECT * FROM `posts` order by post_title asc";
        $posts                      = ($posts_sql) ? $this->db->query($posts_sql)->result() : FALSE;        
        
        $categories_sql             = "SELECT * FROM `categories` order by category_name asc";
        $categories                 = ($categories_sql) ? $this->db->query($categories_sql)->result() : FALSE;        
        
        $packages_sql               = "SELECT * FROM `packages` order by package_name asc";
        $packages                   = ($packages_sql) ? $this->db->query($packages_sql)->result() : FALSE;         
        
        $services_sql               = "SELECT * FROM `services` order by service_name asc";
        $services                   = ($services_sql) ? $this->db->query($services_sql)->result() : FALSE;         
        
        $this->data['pages']        = $pages;
        $this->data['posts']        = $posts;
        $this->data['categories']   = $categories;
        $this->data['packages']     = $packages;
        $this->data['services']     = $services;
        
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/menu/addMenu');
        $this->load->view('Mod/footer/adminFooter');
        
    }

    public function create() {
        
        if ($this->form_validation->run('addMenu') == FALSE) {
            $this->add();
        } else {

            $menuData = array(
                'company_id' => $this->input->post('company'),
                'user_id' => $_SESSION['adminData']['user_id'],
                'menu_name' => $this->input->post('menuName'),
                'menu_display_position' => $this->input->post('menu_display_position'),
                'menu_items' => $this->input->post('menu_item'),
                'menu_status' => $this->input->post('status'),
                'created_at' => date('Y-m-d H:i:s')
            );

            $menuInsert         = $this->Mods->single_insert('menus', $menuData);

            if ($menuInsert) {
                $this->session->set_flashdata('SuccessMenu', 'Menu Created.');
                redirect(base_url('Mod/Menu/manage'));
            }
            
        }
    }

    public function edit($id = '') {

        $menuData = ($id) ? $this->Mods->getIdByName($table_name = 'menus', $condition = 'menu_id', $id) : '';
        
        if (is_array($menuData)) {

            $companies                  = $this->Mods->getAllCompanies();

            $pages_sql                  = "SELECT * FROM `pages` WHERE parent_page = 0 order by page_name asc";
            $pages                      = ($pages_sql) ? $this->db->query($pages_sql)->result() : FALSE;        

            $posts_sql                  = "SELECT * FROM `posts` order by post_title asc";
            $posts                      = ($posts_sql) ? $this->db->query($posts_sql)->result() : FALSE;        

            $categories_sql             = "SELECT * FROM `categories` order by category_name asc";
            $categories                 = ($categories_sql) ? $this->db->query($categories_sql)->result() : FALSE;        

            $packages_sql               = "SELECT * FROM `packages` order by package_name asc";
            $packages                   = ($packages_sql) ? $this->db->query($packages_sql)->result() : FALSE;         

            $services_sql               = "SELECT * FROM `services` order by service_name asc";
            $services                   = ($services_sql) ? $this->db->query($services_sql)->result() : FALSE;         
            
            
            $this->data['pages']        = $pages;
            $this->data['posts']        = $posts;
            $this->data['categories']   = $categories;
            $this->data['companies']    = $companies;
            $this->data['packages']     = $packages;
            $this->data['services']     = $services;
            $this->data['menuData']     = $menuData[0];            
            
        } else {

            $this->session->set_flashdata('menuDataError', 'Record Not Exists.');
            
            $this->data['menuData']     = '';
            $this->data['pages']        = '';
            $this->data['posts']        = '';
            $this->data['categories']   = '';
            $this->data['companies']    = '';

            redirect(base_url('Mod/Menu/manage'));
            
        }

        $this->title = "Admin - Edit Menu";
        $this->data['title'] = $this->title;

        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/menu/editMenu', $this->data);
        $this->load->view('Mod/footer/adminFooter');
        
    }

    public function update() {

        $id = base64_decode($_POST['menuID']);

        if ($this->form_validation->run('updatedMenu') == FALSE) {
            $this->edit($id);
        } else {
            
            $menuData = array(
                'company_id' => $this->input->post('company'),
                'user_id' => $_SESSION['adminData']['user_id'],
                'menu_name' => $this->input->post('menuName'),
                'menu_display_position' => $this->input->post('menu_display_position'),
                'menu_items' => $this->input->post('menu_item'),
                'menu_status' => $this->input->post('status'),
                'created_at' => date('Y-m-d H:i:s')
            );


            $menuUpdate = $this->Mods->update($table_name = 'menus', $conditionField = array('menu_id' => $id), $menuId = $id, $data = $menuData);

            if ($menuUpdate) {
                $this->session->set_flashdata('SuccessUpdatePage', 'Menu Created.');
                redirect(base_url('Mod/Menu/manage'));
            }
            
        }
    }

    public function view($id = '') {

        $this->load->model('Mods');
        $menuData = ($id) ? $this->Mods->getMenuByID($id) : '';

//        echo "<pre>";
//        print_r($menuData);
//        die();

        if (is_array($menuData)) {

            $this->data['menuData'] = $menuData;
        } else {

            $this->session->set_flashdata('menuDataError', 'Record Not Exists.');
            $this->data['menuData'] = '';
            redirect(base_url('Mod/Menu/manage'));
        }

        $this->title = "Admin - Menu Details";
        $this->data['title'] = $this->title;

        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/menu/viewMenu', $this->data);
        $this->load->view('Mod/footer/adminFooter');
    }

    public function delete() {

        $id = $_POST['delID'];

        $this->load->model('Mods');
        $menuData = ($id) ? $this->Mods->getIdByName($table_name = 'menus', $condition = 'menu_id', $id) : '';

        if (is_array($menuData)) {
            $del = $this->Mods->delete_single($menuId = $id, $conditionField = 'menu_id', $table_name = 'menus');
        } else {
            $del = FALSE;
        }

        echo ($del) ? TRUE : FALSE;
    }

    public function manage() {

        $this->title = "Admin - Manage Menus";
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/menu/manageMenu');
        $this->load->view('Mod/footer/adminFooter');
    }

    public function adminLoadMenuData() {

        $aColumns = array('menus.menu_id', 'companies.company_name', 'menus.menu_name', 'menus.menu_display_position', 'menus.menu_status', 'menus.created_at');
        $aColumns_for_sorting = array('menus.menu_id', 'companies.company_name', 'menus.menu_name', 'menus.menu_display_position', 'menus.menu_status', 'menus.created_at');
        $aColumns_for_loop = array('company_name', 'menu_name', 'menu_display_position', 'menu_status', 'created_at');

        /* Indexed column (used for fast and accurate table cardinality) */

        $sIndexColumn = "menu_id";

        /* DB table to use */
        $sTable = "menus";


        /*
         * Paging
         */

        $sLimit = "";
        if (isset($_GET['iDisplayStart']) && $_GET['iDisplayLength'] != '-1') {
            $sLimit = "LIMIT " . $_GET['iDisplayStart'] . ", " .
                    @$_GET['iDisplayLength'];
        }


        /* 0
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
            $sWhere .= "";
        } else {
            $user_id = $_SESSION['adminData']['user_id'];
//            $sWhere .= "where companies.status=1";            
            $sWhere .= "";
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

        $joins = " INNER JOIN companies ON companies.id = menus.company_id ";

        $sQuery = "SELECT DISTINCT SQL_CALC_FOUND_ROWS " . implode(", ", array_filter($aColumns)) .
                " FROM " . $sTable . $joins . ' ' . $sWhere . ' ' . $sOrder . ' ' . $sLimit;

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


            $aRow['created_at'] = date("d M Y", strtotime($aRow['created_at']));
            $aRow['menu_status'] = ($aRow['menu_status']) ? '<button class="btn btn-success" style="padding: 2px 8px; font-size: 13px;">Active</button>' : '<button class="btn btn-danger" style="padding: 2px 8px; font-size: 13px;">In-Active</button>';
            $row[] = $x;

            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
            }

            $update = '<a title="Edit Menu" style="padding: 0 0 0 0" href="' . base_url('Mod/Menu/edit/') . $aRow['menu_id'] . '" type="button" class="btn" ><i class="fa fa-edit"></i></a>';
//            $view = '<a title="View Menu" style="padding: 0 0 0 0" href="' . base_url('Mod/Menu/view/') . $aRow['menu_id'] . '" type="button" class="btn" ><i class="fa fa-search"></i></a>';
            $delete = '<button title="Delete Menu" style="padding: 0 0 0 0 0; background-color: Transparent; background-repeat:no-repeat; border: none; cursor:pointer; overflow: hidden;outline:none; color: red" class="" onclick="deleteMenu(' . $aRow['menu_id'] . ')" name="del" data-value="' . $aRow['menu_id'] . '"><i class="fa fa-trash"></i></button>';

            $view = "";            
            
            $row[] = $update . $view . $delete;

            $output['aaData'][] = $row;
            $x++;
        }

        echo json_encode($output);
    }

// Ajax Function start from here 

    public function getPages() {

        $company_id = $this->input->post('company_id', TRUE);
        $menu_type = $this->input->post('menu_type', TRUE);
        $results = $this->Mods->getPagesByCompany($menu_type, $company_id);

        $html = "";
        $html .= "<option>Select Menu Page</option>";

        if ($results) {

            foreach ($results as $result) {
                $html .= "<option value='$result->page_id'>$result->page_name</option>";
            }
        } else {
            $html .= "<option value=''>No Result Found</option>";
        }

        echo $html;
    }

    public function getTopMenuItems() {

        $company_id = $this->input->post('company_id', TRUE);
        $menu_type = $this->input->post('menu_item', TRUE);
        $results = $this->Mods->getTopMenuItemsByCompany($company_id, $menu_type);

        $html = "";
        $html .= '<select class="form-control" multiple="multiple" id="multi-select" name="topMenuItem[]">';

        if ($results) {

            foreach ($results as $result) {
                $html .= "<option value='$result->top_menu_id'>$result->top_menu_name</option>";
            }
        } else {
            $html .= "<option value=''>No Result Found</option>";
        }

        $html .= "</select>";


        echo $html;
    }

}

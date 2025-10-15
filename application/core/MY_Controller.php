<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller{

    protected $CI       = False;
    protected $data     = array();
    protected $title    = False;
    
    public function __construct() {
        
        parent::__construct();
        $this->CI = & get_instance();
        $this->check_user_login();
        
        ini_set('upload_max_filesize', '10M');
        ini_set('post_max_size', '10M');
        ini_set('max_input_time', 300);
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', "128M");
        ini_set('upload_max_filesize', "1000M");
        ini_set('post_max_size', "1000M");
        ini_set('memory_limit', '-1');
        
        // Load post model 
        $this->load->model('Mods'); 
        

    }

    public function check_user_login() {

        // Admin hook
        
        if ($this->CI->uri->segment(1) == "Mod") {

            if ($this->CI->uri->segment(2) == 'accountVerification') {
                
            }else {

                if (!$this->CI->session->userdata('adminData') && $this->CI->uri->segment(3) != "adminLogin") {
                    redirect('Mod/Admin/adminLogin');
                }
//
                if ($this->CI->session->userdata('adminData') && $this->CI->uri->segment(3) == "login") {
                    redirect(site_url('Mod/Admin/dashboard'));
                }

                if ($this->CI->session->userdata('adminData') && $this->CI->uri->segment(3) == "") {
                    redirect(site_url('Mod/Admin/dashboard'));
                }

                if ($this->CI->session->userdata('adminData') && $this->CI->uri->segment(3) == "adminLogin") {
                    redirect(site_url('Mod/Admin/dashboard'));
                }
                
            }
        }

        // Navigation Active Links by Page.
        
        
        
    }
    
        // user hook

//        if ($this->CI->uri->segment(1) == "user") {
//
//            $controllers = array('register', 'login');
//
//            foreach ($controllers as $controller){
//                
//                if ($this->CI->uri->segment(2) == $controller){
//                    
//                    if (!$this->CI->session->userdata('userData') && $this->CI->uri->segment(2) != $controller ) {
//                        redirect('user/login');
//                    }
//
//                    if ($this->CI->session->userdata('userData') && $this->CI->uri->segment(2) == $controller ) {
//                        redirect(site_url('user/dashboard'));
//                    }
//
//                    if ($this->CI->session->userdata('userData') && $this->CI->uri->segment(2) == "") {
//                        redirect(site_url('user/dashboard'));
//                    }
//                    
//                }
//            }
//            
//            
//        }
        
       
//        if ($this->CI->uri->segment(1) == "user") {
//            $controllers = array('register', 'login');
//            
//            if (!$this->CI->session->userdata('userData')) {
//                if (!in_array($this->CI->uri->segment(2), $controllers)){
//                    redirect('user/login');                    
//                }
//            }
//
//            if ($this->CI->session->userdata('userData')) {
//                
//                if (in_array($this->CI->uri->segment(2), $controllers)){
//                    redirect(site_url('user/dashboard'));
//                }
//                
//            }
//
//            if ($this->CI->session->userdata('userData') && $this->CI->uri->segment(2) == "") {
//                redirect(site_url('user/dashboard'));
//            }
//        }        
//        
//        
//        if (!$this->CI->uri->segment(1)) {
//            if ($this->CI->session->userdata('userData')){
//                redirect(site_url('user/dashboard'));
//            }        
//        }
//        
//        
//        
//    }

// edit callback functions Starts From Here..........................

// Users Starts from Here     
    
    public function emailIsUnique($email){
            
        $this->db->where_not_in('id', base64_decode($this->input->post('userID')));
        $this->db->where('email',$email);
        if($this->db->count_all_results('users') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
    public function userNameIsUnique($userName){
            
        $this->db->where_not_in('id', base64_decode($this->input->post('userID')));
        
        $this->db->where('userName',$userName);
        if($this->db->count_all_results('users') > 0){
            return false;
        }else{
            return true;
        }
        
    }

    public function phoneIsUnique($phone){
            
        $this->db->where_not_in('id', base64_decode($this->input->post('userID')));
        
        $this->db->where('phoneNumber',$phone);
        if($this->db->count_all_results('users') > 0){
            return false;
        }else{
            return true;
        }
        
    }

// Companies Starts from Here     

    public function companyNameIsUnique($companyName){

        $this->db->where_not_in('id', base64_decode($this->input->post('companyid')));
        $this->db->where('company_name',$companyName);
        if($this->db->count_all_results('companies') > 0){
            return false;
        }else{
            return true;
        }
        
    }

// Roles Starts from here 

    public function roleNameIsUnique($roleName){

        $this->db->where_not_in('role_id', base64_decode($this->input->post('roleid')));
        $this->db->where('role_name',$roleName);
        if($this->db->count_all_results('roles') > 0){
            return false;
        }else{
            return true;
        }
        
    }

// Permissions Starts from here 

    public function permissionActionNameIsUnique($actionName){

        $this->db->where_not_in('permission_id', base64_decode($this->input->post('permissionId')));
        $this->db->where('action_name',$actionName);
        if($this->db->count_all_results('permissions') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Page Name Function.

    public function pageNameIsUnique($actionName){

        $this->db->where_not_in('page_id', base64_decode($this->input->post('pageID')));
        $this->db->where('page_name',$actionName);
        if($this->db->count_all_results('pages') > 0){
            return false;
        }else{
            return true;
        }
        
    }

// Callback Page Slug Function.

    public function pageSlugIsUnique($actionName){

        $this->db->where_not_in('page_id', base64_decode($this->input->post('pageID')));
        $this->db->where('page_slug',$actionName);
        if($this->db->count_all_results('pages') > 0){
            return false;
        }else{
            return true;
        }
        
    }
// Callback Post Name Function.

    public function postTitleIsUnique($actionName){

        $this->db->where_not_in('post_id', base64_decode($this->input->post('PostID')));
        $this->db->where('post_title',$actionName);
        if($this->db->count_all_results('posts') > 0){
            return false;
        }else{
            return true;
        }
        
    }

// Callback Post Slug Function.

    public function postSlugIsUnique($actionName){

        $this->db->where_not_in('post_id', base64_decode($this->input->post('PostID')));
        $this->db->where('post_slug',$actionName);
        if($this->db->count_all_results('posts') > 0){
            return false;
        }else{
            return true;
        }
        
    }

// Callback Menu Name Function.

    public function menuNameIsUnique($actionName){

        $this->db->where_not_in('menu_id', base64_decode($this->input->post('menuID')));
        $this->db->where('menu_name',$actionName);
        if($this->db->count_all_results('menus') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Menu Order Function.

    public function menuOrderIsUnique($actionName){

        $this->db->where_not_in('menu_id', base64_decode($this->input->post('menuID')));
        $this->db->where('menu_order',$actionName);
        if($this->db->count_all_results('menus') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Vendor Name Function. 

    public function vendorNameIsUnique($actionName){

        $this->db->where_not_in('vendor_id', base64_decode($this->input->post('vendorID')));
        $this->db->where('vendor_name',$actionName);
        
        if($this->db->count_all_results('vendors') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Vendor Short Name Function. 

    public function vendorshortNameIsUnique($actionName){

        $this->db->where_not_in('vendor_id', base64_decode($this->input->post('vendorID')));
        $this->db->where('vendor_shortname',$actionName);
        
        if($this->db->count_all_results('vendors') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Vendor Slug Function. 

    public function vendorSlugIsUnique($actionName){

        $this->db->where_not_in('vendor_id', base64_decode($this->input->post('vendorID')));
        $this->db->where('vendor_slug',$actionName);
        if($this->db->count_all_results('vendors') > 0){
            return false;
        }else{
            return true;
        }
        
    }

// Callback Certification Name Function. 

    public function certificationNameIsUnique($actionName){

        $this->db->where_not_in('certification_id', base64_decode($this->input->post('certificationID')));
        $this->db->where('certification_name',$actionName);
        
        if($this->db->count_all_results('certifications') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Certification Name Function. 

    public function certificationShortNameIsUnique($actionName){

        $this->db->where_not_in('certification_id', base64_decode($this->input->post('certificationID')));
        $this->db->where('certification_shortname',$actionName);
        
        if($this->db->count_all_results('certifications') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Certification Slug Function. 

    public function certificationSlugIsUnique($actionName){

        if (!empty($actionName)){
            $this->db->where_not_in('certification_id', base64_decode($this->input->post('certificationID')));
            $this->db->where('certification_slug',$actionName);

            if($this->db->count_all_results('certifications') > 0){
                return false;
            }else{
                return true;
            }
            
        }else{
                return true;
        }
        
        
    }
    
// Functions for form validations    
    
    public function CheckEmpty($name){
        
        if (isset($_POST[$name])) {
            if (empty($this->input->post($name))) {
                return TRUE;
            } else {
                return FALSE;
            }
        }
        
    }
    
    public function checkSelected($postName, $userData,$data){
        
        $selected = '';
        
        if (isset($_POST[$postName])){
            $selected = ($_POST[$postName] == $data) ? 'selected' : '';
        }else{
            $selected = ($userData == $data) ? 'selected' : '';
        }
        
        return $selected;
        
    }
    
    
    // print array Data 
    
    public function print_array($array){
        
        echo "<pre>";
        print_r($array);
//        die();
        
    }
    
    
// Callback Category Name Function. 

    public function categoryNameIsUnique($actionName){

        $this->db->where_not_in('category_id', base64_decode($this->input->post('categoryID')));
        $this->db->where('category_name',$actionName);
        
        if($this->db->count_all_results('categories') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Category Short Name Function. 

    public function categoryshortNameIsUnique($actionName){

        $this->db->where_not_in('category_id', base64_decode($this->input->post('categoryID')));
        $this->db->where('category_shortname',$actionName);
        
        if($this->db->count_all_results('categories') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Category Slug Function. 

    public function categorySlugIsUnique($actionName){

        $this->db->where_not_in('category_id', base64_decode($this->input->post('categoryID')));
        $this->db->where('category_slug',$actionName);
        if($this->db->count_all_results('categories') > 0){
            return false;
        }else{
            return true;
        }
        
    }

// Callback Sub Category Name Function. 

    public function subCategoryNameIsUnique($actionName){

        $this->db->where_not_in('sub_category_id', base64_decode($this->input->post('subcategoryID')));
        $this->db->where('sub_category_name',$actionName);
        
        if($this->db->count_all_results('sub_categories') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Sub Category Short Name Function. 

    public function subCategoryshortNameIsUnique($actionName){

        $this->db->where_not_in('sub_category_id', base64_decode($this->input->post('subcategoryID')));
        $this->db->where('sub_category_shortname',$actionName);
        
        if($this->db->count_all_results('sub_categories') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Sub Category Slug Function. 

    public function subCategorySlugIsUnique($actionName){

        $this->db->where_not_in('sub_category_id', base64_decode($this->input->post('subcategoryID')));
        $this->db->where('sub_category_slug',$actionName);
        if($this->db->count_all_results('sub_categories') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Sub Category Slug Function. 

    public function subPackageNameIsUnique($actionName){
        
        $this->db->where_not_in('package_id', base64_decode($this->input->post('packageID')));
        $this->db->where('package_name',$actionName);
        
        if($this->db->count_all_results('packages') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
// Callback Sub Category Slug Function. 

    public function subServiceNameIsUnique($actionName){
        
        $this->db->where_not_in('service_id', base64_decode($this->input->post('serviceID')));
        $this->db->where('service_name',$actionName);
        
        if($this->db->count_all_results('services') > 0){
            return false;
        }else{
            return true;
        }
        
    }
    
}
    
    
    
    


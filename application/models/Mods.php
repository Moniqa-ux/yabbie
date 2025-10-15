<?php

class Mods extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function getAllData($fields, $order, $sort, $tableName){
        
        $this->db->select($fields)->order_by($order, $sort);
        $query = $this->db->get($tableName);
        return ($query->result_id->num_rows > 0 ) ?  $query->result() : FALSE;
       
    }
    
    public function update($table_name, $conditionField, $id, $data){
        
        $this->db->where($conditionField);
        $data = $this->db->update($table_name, $data);
        
        if ($data){
            return $id;
        }else{
            return FALSE;
        }
        
    }    
    
    public function update_in($table_name, $conditionField_1, $conditionField_2,  $id, $data){
        
        if ($conditionField_1){
            $this->db->where_in($conditionField_1);
        }
        
        if ($conditionField_2){
            $this->db->where_in($conditionField_2);
        }
        
        $data = $this->db->update($table_name, $data);
        
        if ($data){
            return $id;
        }else{
            return FALSE;
        }
        
    }    
    
    public function delete_single($id, $conditionField, $table_name){
        
        $res    = $this->db->where($conditionField, $id)->delete($table_name);
        
        if ($res){
            return TRUE;
        }else{
            return FALSE;
        }
        
    }    
    
    public function delete_single_file($id, $conditionField, $table_name){
        
        $res    = $this->db->where($conditionField, "$id")->delete($table_name);
        
        if ($res){
            return TRUE;
        }else{
            return FALSE;
        }
        
    }        
    
    public function delete_Multi($id, $conditionField, $table_name){
        
        $sql    = "delete from $table_name where $conditionField in ($id)";
        $query  = ($sql) ? $this->db->query($sql) : FALSE;
        return ($query == TRUE) ? $query : '';          
        
    }    
    
    public function single_insert($table_name ,$data){
        
        $this->db->insert($table_name, $data);
        $insert_id = $this->db->insert_id();
        
        if ($insert_id){
            return $insert_id;
        }else{
            return FALSE;
        }
        
    }
 
    public function getDataByCondition( $fields, $tableName, $conditionData ){
        
        $this->db->select($fields)->where($conditionData);
        $query = $this->db->get($tableName);
        return ($query->result_id->num_rows > 0 ) ?  $query->result() : FALSE;        
        
    }
    
    
    public function login($username){
        
        $userName   = $this->db->escape($username);
        
        $sql        = "SELECT 
                            id, first_name, last_name, email, password_hash, status
                        FROM 
                            driver_signup
                        WHERE 
                            driver_signup.email = '$username' 
                        AND 
                            driver_signup.status = 'Active'"; 
        
        $query      = $this->db->query($sql);
        
        if ($query->num_rows()){
            return $query->result();
        }else{
            return FALSE;
        }
        
    }
    
    public function admin_login($username){
        
        $userName   = $this->db->escape($username);
        $sql        = "SELECT 
                            users.id, 
                            users.userName, 
                            users.company_id, 
                          --  companies.company_name,                            
                            users.userType, 
                          --  roles.role_name,                            
                            users.passwordHash, 
                            users.is_active, 
                            users.actCode 
                        FROM 
                            users
                        -- INNER JOIN roles ON users.userType = roles.role_id            
                        -- INNER JOIN companies on users.company_id = companies.id            
                        WHERE 
                            users.userName = '$username' 
                        AND 
                            users.is_active = 1 
                       -- AND 
                       --     roles.is_active = 1 
                       -- AND 
                        --    companies.status = 1";

//        $sql = "SELECT
//                        companies.company_name,
//                        roles.role_name,
//                        permissions.controller_name,
//                        permissions.action_name,
//                        permissions.is_crud,
//                        permissions.sort,
//                        users.id,
//                        users.firstName,
//                        users.lastName,
//                        users.company_id,
//                        users.userType,
//                        users.avatar,    
//                        users.is_active,        
//                        users.userName,            
//                        users.passwordHash,            
//                        user_role.id,
//                        user_role.user_id as 'user_id',    
//                        user_role.role_id,    
//                        user_role.role_permission_id,
//                        user_role.permission_create,
//                        user_role.permission_update,
//                        user_role.permission_view,
//                        user_role.permission_delete
//                    FROM
//                        users
//                    INNER JOIN user_role ON users.id = user_role.user_id AND users.userType = user_role.role_id
//                    INNER JOIN roles ON user_role.role_id = roles.role_id AND users.userType = roles.role_id
//                    INNER JOIN permissions ON permissions.permission_id = user_role.role_permission_id
//                    INNER JOIN companies on users.company_id = companies.id
//                    WHERE
//                        users.is_active = 1 
//                    AND 
//                        roles.is_active = 1 
//                    AND 
//                        permissions.is_active = 1 
//                    AND 
//                        companies.status = 1 
//                    AND 
//                        users.userName = '$username' 
//                    order by 
//                        permissions.sort 
//                    ASC";

//        $_SESSION['adminData']['user_id']

//        $menus = $this->db->query($SQL)->result_array();
//        
        
        
        $query      = $this->db->query($sql);
        
        if ($query->num_rows()){
            return $query->result();
        }else{
            return FALSE;
        }
        
    }
    
    
    // Fetch records
    
    public function getData($rowno,$rowperpage) {

        $this->db->select('id, firstName, lastName, email, gender, dateOfBirth, dateRegistered, phoneNumber, userName, userRole, is_active');
        $this->db->from('users');
        $this->db->limit($rowperpage, $rowno);  
        $query = $this->db->get();
        return $query->result_array();
    }

    // Select total records
    
    public function getrecordCount() {

        $this->db->select('count(*) as allcount');
        $this->db->from('users');
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]['allcount'];
        
    }    

    
    public function getUserPermission($roleID = ''){
        
        $sql = "SELECT
                    role_permission.id,
                    role_permission.role_id,
                    role_permission.permission_id,
                    role_permission.permission_create,
                    role_permission.permission_update,
                    role_permission.permission_view,
                    role_permission.permission_delete,
                    roles.role_id,
                    roles.role_name,
                    permissions.permission_id,
                    permissions.controller_name,
                    permissions.action_name,
                    permissions.is_crud
                FROM
                    role_permission
                INNER JOIN 
                    roles 
                ON 
                    roles.role_id = role_permission.role_id
                INNER JOIN 
                    permissions 
                ON 
                    permissions.permission_id = role_permission.permission_id
                WHERE
                    role_permission.role_id = $roleID 
                AND 
                    role_permission.is_active = 1 
                AND 
                    roles.role_id = $roleID 
                AND 
                    roles.is_active = 1 
                AND 
                    role_permission.role_id = $roleID 
                AND 
                    role_permission.is_active = 1 order by permissions.sort asc";
        
        $query = $this->db->query($sql)->result();
        
        return ($query == TRUE) ? $query : 'No Results Exists.';
        
    }
    
    public function getIdByName($table_name, $condition, $data){
        
        $this->db->select('*')->where_in($condition, array($data));
        $query = $this->db->get($table_name);
        return ($query->result_id->num_rows > 0 ) ?  $query->result() : FALSE;
        
    }
    
    
    public function getUserPermissions($userID){
        
        $sql = "SELECT 
                    user_role.user_id, 
                    roles.role_name,
                    permissions.permission_id,
                    permissions.controller_name, 
                    permissions.action_name,
                    user_role.role_id,
                    user_role.permission_create, 
                    user_role.permission_update, 
                    user_role.permission_view, 
                    user_role.permission_delete
                FROM 
                    users
                INNER JOIN 
                    user_role 
                ON 
                    user_role.user_id = users.id 
                INNER JOIN 
                    roles 
                ON 
                    user_role.role_id = roles.role_id 
INNER JOIN permissions ON permissions.permission_id = user_role.role_permission_id
                WHERE 
                    users.id = $userID order by permissions.sort ASC";
        
         
        $query = $this->db->query($sql)->result();
        
        return ($query == TRUE) ? $query : 'No Results Exists.';        
        
        
    }
    
    public function getActCodeWithID($id){
        
        $sql    = (is_numeric($id)) ? "SELECT email, userName, actCode, CONCAT(firstName, ' ', lastName) as FullName FROM `users` where id = $id and NULLIF(actCode, ' ') IS NOT NULL" : FALSE;
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;
        return ($query == TRUE) ? $query[0] : '';        
        
    }
    
    public function getLeadByID($id){
        
        $sql = "SELECT 
                    leads.*, 
                    companies.company_name AS 'cmp_name', 
                    lead_statuses.status_name 
                FROM 
                    leads 
                INNER JOIN 
                    users 
                ON 
                    users.id = leads.user_id 
                INNER JOIN 
                    companies 
                ON 
                    companies.id = leads.company_id 
                INNER JOIN 
                    lead_statuses 
                ON 
                    lead_statuses.id = leads.lead_status 
                where 
                    leads.lead_id = $id";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;
        return ($query == TRUE) ? $query : '';        
        
    }

    
    public function getAllCompanies(){
        
        $sql = "select companies.id, companies.company_name from companies WHERE companies.status = 1";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;
        return ($query == TRUE) ? $query : '';        
        
    }
    
    public function getAllVendors($company_id){
        
//        $sql = "select vendors.vendor_id, vendors.vendor_name from vendors WHERE vendors.vendor_status = 1 and vendors.company_id = $company_id order by vendors.vendor_name ASC";
        
        $sql = "select 
                    vendors.vendor_id, 
                    vendors.vendor_name 
                from 
                    vendors 
                INNER JOIN 
                    companies 
                ON 
                    companies.id = vendors.company_id 
                WHERE 
                    vendors.vendor_status = 1 
                and 
                    vendors.company_id = " . $this->db->escape($company_id) . " 
                AND 
                    companies.status = 1 
                order by 
                    vendors.vendor_name 
                ASC";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;
        return ($query == TRUE) ? $query : '';        
        
    }
    
    public function getAllCertificationByVendor($company_id, $vendor_id){
        
        $sql = "SELECT
                    certifications.certification_id,
                    certifications.certification_name
                FROM
                    certifications
                INNER JOIN companies ON companies.id = certifications.company_id 
                INNER JOIN vendors ON certifications.vendor_id = vendors.vendor_id
                WHERE
                    vendors.vendor_status = 1 
                AND 
                        vendors.company_id = $company_id 
                AND 
                        vendors.vendor_id = $vendor_id
                AND 
                        companies.status = 1 
                AND 
                        certifications.certification_status = 1
                ORDER BY
                    certifications.certification_name 
                ASC";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;
        return ($query == TRUE) ? $query : '';        
        
    }
    
    public function getAllLanguages($company_id){
        
//        $sql = "select vendors.vendor_id, vendors.vendor_name from vendors WHERE vendors.vendor_status = 1 and vendors.company_id = $company_id order by vendors.vendor_name ASC";
        
        $sql = "select 
                    languages.language_id, 
                    languages.language_name
                from 
                    languages 
                INNER JOIN 
                    companies 
                ON 
                    companies.id = languages.company_id 
                WHERE 
                    languages.language_status = 1 
                and 
                    languages.company_id = " . $this->db->escape($company_id) . " 
                AND 
                    companies.status = 1 
                order by 
                    languages.language_name
                ASC";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;
        return ($query == TRUE) ? $query : '';        
        
    }
    
    public function getAllCertificationLevel($company_id){
        
        $sql = "select 
                    levels.level_id, 
                    levels.level_name
                from 
                    levels 
                INNER JOIN 
                    companies 
                ON 
                    companies.id = levels.company_id 
                WHERE 
                    levels.level_status = 1 
                and 
                    levels.company_id = " . $this->db->escape($company_id) . " 
                AND 
                    companies.status = 1 
                order by 
                    levels.level_name
                ASC";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;
        return ($query == TRUE) ? $query : '';        
        
    }
    
    public function getPagesByCompany($menu_type, $company_id){
        
        $sql    = ($menu_type == "Single" || $menu_type == "Dimensional" && is_numeric($company_id)) ? "select pages.page_id, pages.page_name from pages WHERE pages.page_status = 1 and pages.company_id = $company_id and pages.page_type = '$menu_type' order BY page_name ASC" : '';
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;
        
        return ($query == TRUE) ? $query : '';                
        
    }
    
    public function getTopMenuItemsByCompany($company_id, $menu_type){
        
        $sql = "";
        
        if ( $menu_type == "Certifications" && is_numeric($company_id) ){
            $sql .= "select certifications.certification_id as 'top_menu_id', certifications.certification_name as 'top_menu_name' from certifications where certifications.certification_status = 1 and certifications.company_id = $company_id order BY certification_name ASC";
//            $sql .= "select certifications.certification_id as 'top_menu_id', certifications.certification_name as 'top_menu_name' from certifications where certifications.certification_status = 1 and certifications.company_id = $company_id ";
        }
        
        if ( $menu_type == "Exams" && is_numeric($company_id) ){
            $sql .= "select exams.exam_id as 'top_menu_id',  exams.exam_code as 'top_menu_name' from exams where exams.exam_status = 1 and exams.company_id = $company_id order BY exam_name ASC";            
//            $sql .= "select exams.exam_id as 'top_menu_id',  exams.exam_name as 'top_menu_name' from exams where exams.exam_status = 1 and exams.company_id = $company_id ";            
        }
        
        if ( $menu_type == "Vendors" && is_numeric($company_id) ){
            $sql .= "select vendors.vendor_id as 'top_menu_id', vendors.vendor_name as 'top_menu_name' from vendors where vendors.vendor_status = 1 and vendors.company_id = $company_id order BY vendor_name ASC";            
//            $sql .= "select vendors.vendor_id as 'top_menu_id', vendors.vendor_name as 'top_menu_name' from vendors where vendors.vendor_status = 1 and vendors.company_id = $company_id ";            
        }
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        
        return ($query == TRUE) ? $query : '';                
        
    }
    
    public function getTopMenuItemsByCompanyNotIN($company_id, $menu_type, $items){
        
        $sql = "";
        
        if ( $menu_type == "Certifications" && is_numeric($company_id) ){
            $sql .= "select certifications.certification_id as 'top_menu_id', certifications.certification_name as 'top_menu_name' from certifications where certifications.certification_status = 1 and certifications.company_id = $company_id and certification_name not in ($items) ";
        }
        
        if ( $menu_type == "Exams" && is_numeric($company_id) ){
            $sql .= "select exams.exam_id as 'top_menu_id',  exams.exam_code as 'top_menu_name' from exams where exams.exam_status = 1 and exams.company_id = $company_id and exam_name not in ($items) ";            
        }
        
        if ( $menu_type == "Vendors" && is_numeric($company_id) ){
            $sql .= "select vendors.vendor_id as 'top_menu_id', vendors.vendor_name as 'top_menu_name' from vendors where vendors.vendor_status = 1 and vendors.company_id = $company_id and vendor_name not in ($items) ";            
        }
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        
        return ($query == TRUE) ? $query : '';                
//        return $sql;                
        
    }
    
    public function getTopMenuItemsByCompanyNotINByItemId($company_id, $menu_type, $items){
        
        $sql = "";
        
        if ( $menu_type == "Certifications" && is_numeric($company_id) ){
            $sql .= "select certifications.certification_id as 'top_menu_id', certifications.certification_name as 'top_menu_name' from certifications where certifications.certification_status = 1 and certifications.company_id = $company_id and certification_id not in ($items) ";
        }
        
        if ( $menu_type == "Exams" && is_numeric($company_id) ){
            $sql .= "select exams.exam_id as 'top_menu_id',  exams.exam_code as 'top_menu_name' from exams where exams.exam_status = 1 and exams.company_id = $company_id and exam_id not in ($items) ";            
        }
        
        if ( $menu_type == "Vendors" && is_numeric($company_id) ){
            $sql .= "select vendors.vendor_id as 'top_menu_id', vendors.vendor_name as 'top_menu_name' from vendors where vendors.vendor_status = 1 and vendors.company_id = $company_id and vendor_id not in ($items) ";            
        }
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        
        return ($query == TRUE) ? $query : '';                
        
    }    
    
    public function getTopMenuItemsByCompanyINByItemId($company_id, $menu_type, $items){
        
        $sql = "";
        
        if ( $menu_type == "Certifications" && is_numeric($company_id) ){
            $sql .= "select certifications.certification_id as 'top_menu_id', certifications.certification_name as 'top_menu_name' from certifications where certifications.certification_status = 1 and certifications.company_id = $company_id and certification_id in ($items) ";
        }
        
        if ( $menu_type == "Exams" && is_numeric($company_id) ){
            $sql .= "select exams.exam_id as 'top_menu_id',  exams.exam_code as 'top_menu_name' from exams where exams.exam_status = 1 and exams.company_id = $company_id and exam_id in ($items) ";            
        }
        
        if ( $menu_type == "Vendors" && is_numeric($company_id) ){
            $sql .= "select vendors.vendor_id as 'top_menu_id', vendors.vendor_name as 'top_menu_name' from vendors where vendors.vendor_status = 1 and vendors.company_id = $company_id and vendor_id in ($items) ";            
        }
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        
        return ($query == TRUE) ? $query : '';                
//        return $sql;                
        
    }    
    
    public function getTopMenuItemsById( $menu_type, $items ){
        
        $sql = "";
        
        if ( $menu_type == "Certifications" ){
            
            $sql .= "select 
                        certifications.certification_id as 'top_menu_id', 
                        certifications.certification_name as 'top_menu_name' 
                    from 
                        certifications 
                    where 
                        certification_id  
                    in 
                        ($items)";
            
        }
        
        if ( $menu_type == "Exams" ){
            
            $sql .= "select 
                        exams.exam_id as 'top_menu_id',  
                        exams.exam_code as 'top_menu_name' 
                    from 
                        exams 
                    where 
                        exam_id
                    in 
                        ($items) ";            
            
        }
        
        if ( $menu_type == "Vendors" ){
            
            $sql .= "select 
                        vendors.vendor_id as 'top_menu_id', 
                        vendors.vendor_name as 'top_menu_name' 
                    from 
                        vendors 
                    where 
                        vendor_id 
                    in 
                        ($items)";            
            
        }
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        
        return ($query == TRUE) ? $query : '';                
        
    }
    
    
    public function getMenuByID($id){
        
        $sql = "SELECT
                companies.company_name,
                pages.page_name,
                menus.*,
                menu_items.*
            FROM
                menus
            INNER JOIN menu_items ON menu_items.menu_id = menus.menu_id
            INNER JOIN pages ON pages.page_id = menu_items.page_id
            INNER JOIN companies ON companies.id = menus.company_id 
            where 
                menus.menu_id = $id";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                        
        
    }
    
    public function getCertification($certification_id){
        
        $sql = "SELECT 
                    companies.company_name, 
                    vendors.vendor_name, 
                    certifications.* 
                FROM 
                    certifications 
                INNER JOIN 
                    companies 
                ON 
                    companies.id = certifications.company_id 
                INNER JOIN 
                    vendors 
                ON 
                    vendors.vendor_id = certifications.vendor_id 
                AND 
                    certifications.company_id = vendors.company_id 
                WHERE 
                    vendors.vendor_status = 1 
                AND 
                    companies.status = 1 
                AND 
                    certifications.certification_id = $certification_id";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                        
        
        
    }
    
    public function getNameByIds($fieldsName, $tableName, $conditionIds, $conditionFieldName){
        
        $sql    = "select $fieldsName from $tableName where $conditionFieldName in ($conditionIds)";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                        
        
    }
 
    public function getContentLatestInsertId($fieldsName, $tableName, $orderField, $orderBY , $limit){
        
        $sql = "SELECT $fieldsName from $tableName order by $orderField DESC LIMIT $limit";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                        
        
    }
    
    public function getPackageItemsById($tableName, $condtionID, $conditionType){
        
        $sql = "select 
                    certification_packages_items.* 
                from 
                    $tableName  
                INNER JOIN 
                    certification_packages 
                on 
                    certification_packages.certification_package_id =  certification_packages_items.certification_package_id 
                WHERE 
                    certification_packages.certification_content_id = $condtionID 
                AND 
                    certification_packages.certification_packages_type = '$conditionType'";

        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                        
        
    }
    
    public function packageExists($certification_content_id, $certification_package_id){
        
        $sql = "select certification_package_id from certification_packages where certification_content_id in ($certification_content_id) and certification_package_id in ($certification_package_id)";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query[0]->certification_package_id : '';                                
        
    }
    
    public function packageItemsExists($certification_content_id, $certification_package_id, $certification_packages_item_id){
        
        $sql = "select 
                    certification_packages_item_id 
                from 
                    certification_packages_items 
                where 
                    certification_content_id in ($certification_content_id) 
                and 
                    certification_package_id in ($certification_package_id) 
                and 
                    certification_packages_item_id in ($certification_packages_item_id)";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query[0]->certification_packages_item_id : '';                                
        
    }
    

    public function examPackageExists($exam_content_id, $exam_package_id){
        
        $sql = "select exam_package_id from exam_packages where exam_content_id in ($exam_content_id) and exam_package_id in ($exam_package_id)";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query[0]->exam_package_id : '';                                
        
    }

    public function getExamPackageItemsById($tableName, $condtionID, $conditionType){
        
        $sql = "select 
                    exam_packages_items.* 
                from 
                    $tableName  
                INNER JOIN 
                    exam_packages 
                on 
                    exam_packages.exam_package_id =  exam_packages_items.exam_package_id 
                WHERE 
                    exam_packages.exam_content_id = $condtionID 
                AND 
                    exam_packages.exam_packages_type = '$conditionType'";

        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                        
        
    }
    
    public function examPackageItemsExists($certification_content_id, $certification_package_id, $certification_packages_item_id){
        
        $sql = "select 
                    exam_packages_item_id 
                from 
                    exam_packages_items  
                where 
                    exam_content_id in ($certification_content_id) 
                and 
                    exam_package_id in ($certification_package_id) 
                and 
                    exam_packages_item_id in ($certification_packages_item_id)";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query[0]->certification_packages_item_id : '';                                
        
    }
    
    public function getSettings(){
        
        $sql = "select * from settings";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                        
        
    }
    
    public function getCategories(){
        
        $sql = "select category_id, category_name from categories where category_status = 1";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                        
        
    }

    public function getPackagesCategory(){
        
        $sql = "select category_id, category_name from categories where category_status = 1 and category_id = 12";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                        
        
    }

    public function getServicesCategory(){
        
        $sql = "select category_id, category_name from categories where category_status = 1";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                        
        
    }

    
    public function getCategoriesByCompany($company_id){
        
        $sql = "select category_id, category_name from categories where category_status = 1 and company_id = $company_id";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                        
        
    }
    
    public function getSubCategories($company_id ,$category_id){
        
        $sql = "select sub_category_id, sub_category_name from sub_categories where sub_category_status = 1 and category_id = $category_id and company_id = $company_id";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                        
        
    }
    
    public function getAllPages(){
        
        $sql = "select page_id, page_name, page_slug from pages where page_status = 1";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                        
        
    }
    
    public function getAllPackages(){

        $sql = "SELECT package_id, package_name FROM `packages` ORDER by package_name ASC";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                        
        
    }
    
    public function getAllServices(){

        $sql = "SELECT * FROM `services` order by service_name ASC";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                        
        
    }
    
    public function getPackagesForCart($package_name){
        
        $sql = "";
        $sql .= "SELECT packages.package_id, packages.package_name, packages.package_price, packages.package_vat FROM `packages` WHERE "; 
        
        if ($package_name == "digital"){
            $sql .= "packages.package_id = 4";
        }

        if ($package_name == "digital and print"){
            $sql .= " packages.package_id = 5";
        }
        
        if ($package_name == "privacy"){        
            $sql .= " packages.package_id = 6";
        }
        
        if ($package_name == "fully inclusive"){                
            $sql .= " packages.package_id = 7";
        }
        
        if ($package_name == "international"){                        
            $sql .= " packages.package_id = 8";
        }        

        $result      = $this->db->query($sql)->result();
        return ($result == TRUE) ? $result : ''; 
        
    }
    
    public function getServicesForCart($service_id){

        $sql         = "SELECT * FROM `services` WHERE service_id in ($service_id)";
        $result      = $this->db->query($sql)->result();
        return ($result == TRUE) ? $result : ''; 
        
    }
    
}
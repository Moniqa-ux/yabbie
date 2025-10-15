<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class InjuryClaimsNetwork extends CI_Model{
    
    public function __construct() {
        parent::__construct();
    }
    
    public function checkValidPostName($vendorName = "Acams"){
        
        $sql    = "select *, post_slug as 'slug', post_title as 'title' from posts where post_slug = '$vendorName'";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    } 
    
    public function checkValidPageName($vendorName = "Acams"){
        
        $sql    = "select *, page_slug as 'slug', page_title as 'title' from pages where page_slug = '$vendorName'";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    } 
    
    public function checkValidCategoryName($vendorName = "Acams"){
        
        $sql    = "select *, category_slug as 'slug', category_title as 'title' from categories where category_slug = '$vendorName'";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    } 
    
    public function checkValidSubCategoryName($vendorName = "Acams"){
        
        $sql    = "select *, sub_category_slug as 'slug', sub_category_title as 'title' from sub_categories where sub_category_slug = '$vendorName'";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    } 
    
    public function checkValidPackageName($vendorName = "Acams"){
        
        $sql    = "select 
                        packages.*, 
                        packages.package_slug as 'slug', 
                        packages.seo_meta_title as 'title', 
                        packages.seo_meta_keywords as 'keywords', 
                        packages.seo_meta_desc as 'description', 
                        (select categories.category_name from categories where categories.category_id = packages.category_id) as 'category', 
                        (select sub_categories.sub_category_name from sub_categories where sub_categories.sub_category_id = packages.sub_category_id) as 'sub_category' 
                    from 
                        packages 
                    where 
                        packages.package_slug = '$vendorName'";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    } 
    
    public function checkValidServiceName($vendorName = "Acams"){
        
        $sql    = "select 
                        services.*, 
                        services.service_slug as 'slug', 
                        services.seo_meta_title as 'title', 
                        services.seo_meta_keywords as 'keywords', 
                        services.seo_meta_desc as 'description',
                        (select categories.category_name from categories where categories.category_id = services.category_id) as 'category', 
                        (select sub_categories.sub_category_name from sub_categories where sub_categories.sub_category_id = services.sub_category_id) as 'sub_category' 
                        from 
                            services 
                        where 
                            service_slug = '$vendorName'";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    } 
    
    public function getCate(){
        
        $sql    = "SELECT categories.category_name, categories.category_id, categories.category_slug FROM `categories` INNER JOIN sub_categories on sub_categories.category_id = categories.category_id GROUP by categories.category_name ORDER by categories.category_name ASC";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    } 
    
    public function getSubCate($id){
        
        $sql    = "SELECT 
                        sub_categories.sub_category_name, sub_categories.sub_category_slug
                    FROM `categories` 
                    INNER JOIN sub_categories on sub_categories.category_id = categories.category_id 
                    where sub_categories.category_id in ($id) GROUP by sub_categories.sub_category_name ";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }     
    
//    public function checkValidExam($examName){
//        
//        $sql    = "select exam_id, exam_code, exam_name from exams where exam_code = '$vendorName'";
//        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
//        return ($query == TRUE) ? $query : '';                                
//        
//    } 
    
    public function getAllVendors(){
        
        $sql    = "select vendor_id, vendor_name from vendors where vendor_status = 1 order by vendor_name asc";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    } 
    
    public function getVendorContent(){
        
        $sql = "SELECT * FROM `vendor_content` WHERE vendor_content_status = 1";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getVendor($vendorName){
        
        $sql = "select * from vendors where vendor_name = '$vendorName'";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }

    public function getExamsByVendors($vendor_id){
        
        $sql = "select 
                (SELECT count(exam_files.exam_file_id) FROM exam_files WHERE exam_files.exam_id = exams.exam_id and exam_files.file_type = 'Complete') as  dump_file, 
                exams.* from exams where vender_id = $vendor_id";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                   
        
    }
    
    public function getVendorSeoContent(){
        
        $sql = "select * from vendor_seo_content where vendor_seo_content_type = 'Vendors' and vendor_seo_content_status = 1 order by vendor_seo_content_id desc limit 0, 1";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getVendorCert($vendorID){
        
        $sql = "SELECT certifications.certification_id, certifications.certification_name, (select count(*) from exams where vender_id = $vendorID and certification_id =  certifications.certification_id) as 'cert_exams' FROM `certifications` where certifications.vendor_id = $vendorID";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }

    public function getAllVendorsByTotalOfCertificationsAndExams($sort_by){
        
        $sql = "";
        
        $sql    .= "select 
                        vendors.vendor_name, 
                        (SELECT count(certifications.certification_id) from certifications WHERE certifications.vendor_id = vendors.vendor_id AND certifications.certification_status = 1) as 'cert', 
                        (SELECT count(exams.exam_id) from exams WHERE exams.vender_id in (vendors.vendor_id) AND exams.exam_status = 1) as 'exams' 
                    from 
                        vendors 
                    WHERE 
                        vendors.vendor_status = 1 ";

            if (isset($sort_by) && !empty($sort_by)){
                $sql .= " and vendors.vendor_name LIKE '$sort_by%' ";
            }
        
        $sql .= " ORDER by 
                        vendors.vendor_name 
                    ASC";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getCertificationByRandom(){

//        $sql    = "select certifications.*, from certifications WHERE certification_status = 1 ORDER BY rand() LIMIT 54";
        $sql    = "select (SELECT vendors.vendor_image FROM vendors WHERE vendors.vendor_id = certifications.vendor_id) as 'Vendor_image', certifications.* from certifications WHERE certification_status = 1 ORDER BY rand() LIMIT 54";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getCertification($certification){
        
        $sql = "SELECT
                    vendors.vendor_name,
                    vendors.vendor_image,
                    certifications.*
                FROM
                    certifications INNER JOIN vendors on vendors.vendor_id = certifications.vendor_id
                WHERE
                    certifications.certification_name = '$certification' AND certifications.certification_status = 1";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getCertificationContent(){
        
        $sql = "SELECT
                    certification_content.*,
                    certification_packages.*,
                    certification_packages_items.*
                FROM
                    certification_packages
                INNER JOIN 
                    certification_content 
                ON 
                    certification_content.certification_content_id = certification_packages.certification_content_id
                INNER JOIN 
                    certification_packages_items 
                ON 
                    certification_packages_items.certification_package_id = certification_packages.certification_package_id 
                AND 
                    certification_packages_items.certification_content_id = certification_content.certification_content_id order by certification_packages_items.certification_packages_item_order ASC";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getCertificationSeoContent(){
        
        $sql = "select 
                    * 
                from 
                    certification_seo_content 
                where 
                    certification_seo_content_type = 'Certifications' 
                and 
                    certification_seo_content_status = 1 
                order by 
                    certification_seo_content_id 
                desc limit 0, 1";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }


    public function getCertificationPackageByCertID($cert_id, $cert_package_type){

        $sql = "SELECT * FROM `certification_packages` WHERE certification_content_id = $cert_id AND certification_packages_type = '$cert_package_type' ";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                

    }

    public function getExamPackageByCertID($cert_id, $cert_package_type){

        $sql = "SELECT * FROM `certification_packages` WHERE certification_content_id = $cert_id AND certification_packages_type = '$cert_package_type' ";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                

    }

    public function getExamsByCertifications($certification_id){
        
        $sql    = "SELECT exams.*, (select certification_name from certifications where certification_id = $certification_id) as 'cert_name' FROM `exams` WHERE certification_id = $certification_id";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }    
    
   public function getExamSeoContent(){
        
        $sql = "select 
                    * 
                from 
                    exam_seo_content 
                where 
                    exam_seo_content_type = 'Exams' 
                and 
                    exam_seo_content_status = 1 
                order by 
                    exam_seo_content_id  
                desc limit 0, 1";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }

    public function getExamContent(){
        
        $sql = "SELECT
                    exam_content.*,
                    exam_packages.*,
                    exam_packages_items.*
                FROM
                    exam_packages 
                INNER JOIN 
                    exam_content  
                ON 
                    exam_content.exam_content_id = exam_packages.exam_content_id 
                INNER JOIN 
                    exam_packages_items 
                ON 
                    exam_packages_items.exam_package_id = exam_packages.exam_package_id  
                AND 
                    exam_packages_items.exam_content_id = exam_content.exam_content_id  
                order by 
                    exam_packages_items.exam_packages_item_order  
                ASC";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getExam($certification){
        
        $sql = "SELECT
                    vendors.vendor_name,
                    certifications.certification_name,
                    certifications.certification_shortname,
                    exams.*
                FROM
                    exams 
                INNER JOIN vendors ON vendors.vendor_id = exams.vender_id 
                INNER JOIN certifications ON certifications.certification_id = exams.certification_id 
                WHERE
                    exams.exam_code = '$certification' 
                AND 
                    exams.exam_status = 1";
        
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getPageContent($page_name){
        
        $sql    = "SELECT * FROM `pages` WHERE page_name = '$page_name'";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
        
    }
    
///////////////////////////////////////////////// Injury Claims Network ///////////////////////////////////////    
    
    public function getAllSettings(){
        
        $sql    = "SELECT * FROM settings";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getSiteMenu(){
        
        $sql    = "SELECT * from menus where menu_display_position = 'Header Menu' and menu_status = 1 limit 0, 1";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }
    
    public function getSiteFooterMenu(){
        
        $sql    = "SELECT * from menus where menu_display_position = 'Footer Menu' and menu_status = 1";
        $query  = ($sql) ? $this->db->query($sql)->result() : FALSE;        
        return ($query == TRUE) ? $query : '';                                
        
    }

    public function getAllAdditionalServices(){
        
        $sql_additional_services        = "select 
                                                services.*, 
                                                (select categories.category_name from categories where category_id = services.category_id) as 'category', 
                                                (select sub_categories.sub_category_name from sub_categories where sub_category_id = services.sub_category_id) as 'sub_category' 
                                            from 
                                                services 
                                            where 
                                                services.category_id in (14) 
                                            and 
                                                services.sub_category_id in (149)";

        $additional_services            = $this->db->query($sql_additional_services)->result();                
        return ($additional_services == TRUE) ? $additional_services : '';                                        
    }
    
    public function getAllFinancialServices(){                                                
            
        $sql_financial_services         = "select 
                                                services.*, 
                                                (select categories.category_name from categories where category_id = services.category_id) as 'category', 
                                                (select sub_categories.sub_category_name from sub_categories where sub_category_id = services.sub_category_id) as 'sub_category' 
                                            from 
                                                services where category_id in (14) 
                                            and 
                                                sub_category_id in (148)";
        

        $financial_services             = $this->db->query($sql_financial_services)->result();
        return ($financial_services == TRUE) ? $financial_services : '';                                        
    }
    
    public function getAllCountries(){
            
        $sql_countries = "select * from countries";
        $countries     = $this->db->query($sql_countries)->result();
        return ($countries == TRUE) ? $countries : '';                                          
            
            
    }
        

    
    
}



?>
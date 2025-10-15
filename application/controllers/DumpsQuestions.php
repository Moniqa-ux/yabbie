<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class DumpsQuestions extends CI_Controller {
    
    public $data = array();
    public $_api_context;
    
    public function __construct() {
        parent::__construct();
        $this->load->library('cart');
        $this->load->library('Paypal_lib');
        $this->load->model('DumpsQuestion');
        $this->load->model('Mods');
        
        $this->check_user_login();

        $sql                                = "SELECT * FROM `vouchers` WHERE status = 1 and expires_at >= NOW() ORDER BY id DESC LIMIT 0, 1";
        $vouchers_data                      = $this->db->query($sql)->result();
        
        $venders_sql    = "SELECT
                                (CASE WHEN menu_items.menu_item_name = 'Vendors' THEN (SELECT vendors.vendor_name FROM vendors WHERE vendors.vendor_id = menu_items.top_menu_item) ELSE '' END) AS 'vendor_name',           
                                (CASE WHEN menu_items.menu_item_name = 'Exams' THEN (SELECT exams.exam_code FROM exams WHERE exams.exam_id = menu_items.top_menu_item) ELSE '' END) AS 'exam_code',        
                                pages.page_id,
                                pages.page_name,
                                pages.page_type,
                                menus.menu_id,
                                menus.menu_name,
                                menus.menu_icon,
                                menus.menu_type,
                                menus.menu_link_type,
                                menus.menu_order,
                                menu_items.menu_item_id,
                                menu_items.menu_id,
                                menu_items.page_id,
                                menu_items.page_type,
                                menu_items.menu_item_name,
                                menu_items.menu_item_link,
                                menu_items.top_menu_item_order
                                FROM
                                    menus
                                INNER JOIN menu_items ON menu_items.menu_id = menus.menu_id
                                INNER JOIN pages ON pages.page_id = menu_items.page_id
                                WHERE
                                menus.menu_status = 1
                                AND pages.page_type = 'Dimensional'
                                AND menus.menu_type = 'Dimensional' 
                                AND menu_items.page_type = 'Dimensional' 
                                AND menus.menu_display_position = 'Top Header Menu'
                                ORDER BY
                                    menus.menu_order asc,
                                    menu_items.menu_id ASC,
                                    menu_items.top_menu_item_order ASC";
        
        $dynamic_menus        = $this->db->query($venders_sql)->result();
        $menus = array(); 
        
        foreach ($dynamic_menus as $dynamic_menu){
            
            if ($dynamic_menu->menu_name){
                $sub_menu = ($dynamic_menu->vendor_name) ? $dynamic_menu->vendor_name : $dynamic_menu->exam_code;
                $menus[$dynamic_menu->menu_name][$dynamic_menu->menu_item_name][$sub_menu] = $sub_menu;
            }
            
        }

        
        $this->data['voucher_data'] = $vouchers_data;
        $this->data['menus'] = $menus;
                
//        $order_no = "DUMP-PDF-" . mt_rand('098765', '123456');
    }
    
    public function check_user_login() {
        
        // Admin hook

            if ($this->uri->segment(1) == 'accountVerification') {
                
            }else {

// Before Login                
                
                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "dashboard.html") {
                    redirect(base_url('login.html'));
                }
                
                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "change_password.html") {
                    redirect(base_url('login.html'));
                }

                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "profile.html") {
                    redirect(base_url('login.html'));
                }
                
                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "download_dumps") {
                    redirect(base_url('login.html'));
                }
                
                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "product_purchased") {
                    redirect(base_url('login.html'));
                }

                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "verify_payment") {
                    redirect(base_url('login.html'));
                }

                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "cancel") {
                    redirect(base_url('login.html'));
                }

                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "ajax_process_orders") {
                    redirect(base_url('login.html'));
                }
                
//                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "accountPassword") {
//                    redirect(base_url('login.html'));
//                }
                
                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "purchase_history") {
                    redirect(base_url('login.html'));
                }

                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "adminLoadPurchaseHistory") {
                    redirect(base_url('login.html'));
                }

// After Login                
               
                if ($this->session->userdata('userData') && $this->uri->segment(1) == "login.html") {
                    redirect(base_url('dashboard.html'));
                }
                
                if ($this->session->userdata('userData') && $this->uri->segment(1) == "register.html") {
                    redirect(base_url('dashboard.html'));
                }
                
                if ($this->session->userdata('userData') && $this->uri->segment(1) == "forgot_password.html") {
                    redirect(base_url('dashboard.html'));
                }

                
            }

        // Navigation Active Links by Page.
        
    }    
    
    public function _remap($method){
        
//        echo "hwkk";
//        die();
        
        $getName                        = "";
        $actionName                     = $this->uri->segment(1);
        $actionName                     = str_replace("-", " ", $actionName);
        $getExt                         = pathinfo($actionName);
        $getName                        = isset($getExt['extension']) ? $getExt['filename'] : $getExt['filename'];
        $checkValidVendorName           = $this->DumpsQuestion->checkValidVendorName($getName); 
        $checkValidCertificationName    = empty($checkValidVendorName) ? $this->DumpsQuestion->checkValidCertificationName($getName) : '';
        $checkValidExamName             = empty($checkValidVendorName && $checkValidVendorName) ? $this->DumpsQuestion->checkValidExamName($getName) : "";
        $method                         = ($checkValidVendorName) ? "single_vendor" : $method;        

        if ($checkValidVendorName){
            $method               = "single_vendor";        
        }
        
        elseif($checkValidCertificationName){
            $method               = "single_certification";            
        }
        
        elseif($checkValidExamName){
            $method               = "single_exam";            
        }
        
        else{
            $method = $method;
        }
        
        if ($method == "single_vendor"){
            $this->single_vendor();
        }
        
        elseif($method == "single_certification"){
            $this->single_certification();            
        }
        
        elseif($method == "single_exam"){
            $this->single_exam();            
        }
        
        else{
//            ($getName) ? $this->$getName() : $this->index();
            ($getName) ? $this->$getName() : $this->$method();
        }
        
    }    
    
    public function index(){
        
        $certificationData                  = $this->DumpsQuestion->getCertificationByRandom();
        $vendorsData                        = $this->DumpsQuestion->getAllVendors();
        
        $seoContent = array(
            'seo_meta_title'         => "How to Pass Exam? Dumps Questions Has Solution", 
            'seo_meta_keywords'      => "DumpsQuestions, braindumps, exam dumps, pdf demo, updated questions", 
            'seo_meta_description'   => "We have actual dumps questions for Microsoft, Cisco, ComPtia, Google, Amazon, Paloalto Networks, VMware, Fortinet, Salesforce, Oracle and much more vendors as you want."
        );
            
        $this->data['seoContent']           = $seoContent;
        $this->data['certificationData']    = $certificationData;
        $this->data['vendorsData']          = $vendorsData;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/index');
        $this->load->view('dumps-questions/footer/siteFooter');
        
    }
    
    public function forgot_password(){
            
        $seoContent = array(
            'seo_meta_title'         => "Forgot Password | DumpsQuestions", 
            'seo_meta_keywords'      => "", 
            'seo_meta_description'   => ""
        );
            
        $this->data['seoContent']          = $seoContent;

        $this->form_validation->set_rules("loginEmail", "Email", "trim|required|valid_email|xss_clean");
        
        if ($this->form_validation->run() == FALSE) {

            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/forgot_password');
            $this->load->view('dumps-questions/footer/siteFooter');        
            
        }else{
            
            $email          = $this->input->post('loginEmail');
            $sql_check_user = "SELECT * FROM `users` WHERE email = '$email' and userType = 2";
            $check_user     = $this->db->query($sql_check_user)->result();
            
            if ($check_user){
                
                $user_data = array(
                    
                    "password"          => NULL,
                    "passwordHash"      => NULL,
                    "is_active"         => 0,
                    "actCode"           => sha1(md5(rand(10, 50))),
                    "updated_at"        => date('Y-m-d H:i:s'),
                    
                );

                $updateUser = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $check_user[0]->id), $userId = $check_user[0]->id, $data = $user_data);            

                if ($updateUser){
                    
                    $this->SendActivationCode($userID = $check_user[0]->id, $met = "reset_Password");
                    $this->session->set_flashdata('Success', 'Thank You! Reset Password Account Activation mail sent to your email account. Please check in your mail account (Inbox / Spam / junk). Please check your mail after 5 min. ');
                    $link = base_url('forgot_password.html');
                    header("location: $link");                    
                    
                }
                
            }else{
                $this->session->set_flashdata('User_error', '<i class="fa fa-exclamation-triangle" aria-hidden="true"></i><b> Warning!</b><br>User Not Exists in our System! Against This <b>' . $email . "</b> email. Please Register with new user. <a href='". base_url('register.html')."'> Click Here For Registration. </a> <br> <b>Thank You!</b>");
                redirect(base_url('forgot_password.html'));
            }
            
        }        
        
    }
    
    public function faqs(){
        
        $data = $this->DumpsQuestion->getPageContent($page_name = "faqs");
        
        $seoContent = array(
            'seo_meta_title'         => $data[0]->seo_meta_title, 
            'seo_meta_keywords'      => $data[0]->seo_meta_keywords, 
            'seo_meta_description'   => $data[0]->seo_meta_description
        );
            
        $this->data['faqs_data']           = $data[0];
        $this->data['seoContent']          = $seoContent;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/faqs');
        $this->load->view('dumps-questions/footer/siteFooter');        
        
    }

    public function about_us(){
        
        $data = $this->DumpsQuestion->getPageContent($page_name = "About Us");
        
        $seoContent = array(
            'seo_meta_title'         => $data[0]->seo_meta_title, 
            'seo_meta_keywords'      => $data[0]->seo_meta_keywords, 
            'seo_meta_description'   => $data[0]->seo_meta_description
        );
            
        $this->data['faqs_data']           = $data[0];
        $this->data['seoContent']          = $seoContent;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/about_us');
        $this->load->view('dumps-questions/footer/siteFooter');        
        
    }

    public function guarantee(){

        $data = $this->DumpsQuestion->getPageContent($page_name = "Guarantee");
        
        $seoContent = array(
            'seo_meta_title'         => $data[0]->seo_meta_title, 
            'seo_meta_keywords'      => $data[0]->seo_meta_keywords, 
            'seo_meta_description'   => $data[0]->seo_meta_description
        );
            
        $this->data['faqs_data']           = $data[0];
        $this->data['seoContent']          = $seoContent;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/guarantee');
        $this->load->view('dumps-questions/footer/siteFooter');        
        
    }

    public function disclaimer(){
        
        $data = $this->DumpsQuestion->getPageContent($page_name = "Disclaimer");
        
        $seoContent = array(
            'seo_meta_title'         => $data[0]->seo_meta_title, 
            'seo_meta_keywords'      => $data[0]->seo_meta_keywords, 
            'seo_meta_description'   => $data[0]->seo_meta_description
        );
            
        $this->data['faqs_data']           = $data[0];
        $this->data['seoContent']          = $seoContent;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/disclaimer');
        $this->load->view('dumps-questions/footer/siteFooter');        
        
    }

    public function terms_and_conditions(){
        
        $data = $this->DumpsQuestion->getPageContent($page_name = "Terms And Conditions");
        
        $seoContent = array(
            'seo_meta_title'         => $data[0]->seo_meta_title, 
            'seo_meta_keywords'      => $data[0]->seo_meta_keywords, 
            'seo_meta_description'   => $data[0]->seo_meta_description
        );
            
        $this->data['faqs_data']           = $data[0];
        $this->data['seoContent']          = $seoContent;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/terms_and_conditions');
        $this->load->view('dumps-questions/footer/siteFooter');        
        
    }

    public function contact(){

        $data = $this->DumpsQuestion->getPageContent($page_name = "Contact Us");
        
        $seoContent = array(
            'seo_meta_title'         => $data[0]->seo_meta_title, 
            'seo_meta_keywords'      => $data[0]->seo_meta_keywords, 
            'seo_meta_description'   => $data[0]->seo_meta_description
        );
            
        $this->data['faqs_data']           = $data[0];
        $this->data['seoContent']          = $seoContent;

        $this->form_validation->set_rules("full_name", "Full Name", "trim|required|xss_clean");
        $this->form_validation->set_rules("email", "Email", "trim|required|is_unique[inquiries.email]|xss_clean");
        $this->form_validation->set_rules("subject", "Subject", "trim|required|xss_clean");
        $this->form_validation->set_rules("message", "Message", "trim|xss_clean");
        
        if ($this->form_validation->run() == FALSE) {

            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/contact_us');
            $this->load->view('dumps-questions/footer/siteFooter');        
            
        }else{

            $inquiry_data = array(
                
                "full_name"     => $this->input->post('full_name'),
                "email"         => $this->input->post('email'), 
                "subject"       => $this->input->post('subject'), 
                "message"       => $this->input->post('message'), 
                "status"        => 1, 
                "created_at"    => date('Y-m-d H:i:s'), 
                
            );

            $this->load->model('Mods');
            $inquiryInsert = ($inquiry_data) ? $this->Mods->single_insert('inquiries', $inquiry_data) : '';
            
            if ($inquiryInsert){

                    $get_inquiry_data = $this->Mods->getIdByName($table_name = "inquiries", $condition = "id", $data = $inquiryInsert);
                
                    try {

        $this->mailer->SMTPDebug        = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $this->mailer->SMTPDebug        = 0;
        $this->mailer->isSMTP();                                            // Send using SMTP
        $this->mailer->Host             = 'sg2plcpnl0227.prod.sin2.secureserver.net';                    // Set the SMTP server to send through
                    // Set the SMTP server to send through
        $this->mailer->SMTPAuth         = true;                                   // Enable SMTP authentication
        $this->mailer->Username         = 'support@dumps-questions.com';                     // SMTP username
        $this->mailer->Password         = 'qw21qw21';                               // SMTP password
        $this->mailer->SMTPSecure       = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted
        $this->mailer->Port             = 587;                                    // TCP port to connect to

        //Recipients

        $this->mailer->setFrom('support@dumps-questions.com', 'Dumps Questions Team');
                        
                        
                        $this->mailer->addAddress($get_inquiry_data[0]->email);
                        $this->mailer->isHTML(true);
                        $this->mailer->Subject = 'New message from contact form';
                        $this->mailer->Body = 'Contact form successfully submitted. Thank you, We will get back to you soon!';
                        
                        if ($this->mailer->send()) {

                            $this->session->set_flashdata('inquiries', 'Contact form successfully submitted. Thank you, We will get back to you soon!');
                            redirect(base_url('contact.html'));
                            
                        }
                        
                    } catch (Exception $e) {
                        
                    }                
            }
            
        }        
    }

    public function single_vendor(){
        
        $getName    = "";
        $actionName = $this->uri->segment(1);
        $actionName = str_replace("-", " ", $actionName);
        $getExt     = pathinfo($actionName);
        $getName    = isset($getExt['extension']) ? $getExt['filename'] : $getExt['filename'];
        
        $checkValidVendorName = $this->DumpsQuestion->checkValidVendorName($getName); 
        
        if (!empty($checkValidVendorName) && $checkValidVendorName[0]->vendor_name){
            
            $vendorData             = $this->DumpsQuestion->getVendor($getName); 
            $vendorDefaultContent   = $this->DumpsQuestion->getVendorContent($getName); 
            $vendorSeoContent       = $this->DumpsQuestion->getVendorSeoContent(); 
            $vendorCert             = $this->DumpsQuestion->getVendorCert($vendorID = $checkValidVendorName[0]->vendor_id); 
            $vendorExams            = ($vendorData) ? $this->DumpsQuestion->getExamsByVendors($vendor_id = $vendorData[0]->vendor_id) : ''; 
            
            $vendorSeoContent[0]->vendor_seo_content_seo_meta_title         = str_replace("{vender-name}", $vendorData[0]->vendor_name, $vendorSeoContent[0]->vendor_seo_content_seo_meta_title);
            $vendorSeoContent[0]->vendor_seo_content_seo_meta_keywords      = str_replace("{vender-name}", $vendorData[0]->vendor_name, $vendorSeoContent[0]->vendor_seo_content_seo_meta_keywords);
            $vendorSeoContent[0]->vendor_seo_content_seo_meta_description   = str_replace("{vender-name}", $vendorData[0]->vendor_name, $vendorSeoContent[0]->vendor_seo_content_seo_meta_description);
            
            $seoContent = array(
                                'seo_meta_title'         => $vendorSeoContent[0]->vendor_seo_content_seo_meta_title, 
                                'seo_meta_keywords'      => $vendorSeoContent[0]->vendor_seo_content_seo_meta_keywords, 
                                'seo_meta_description'   => $vendorSeoContent[0]->vendor_seo_content_seo_meta_description
                        );
            
            $vendorData[0]->vendor_image                                = !empty($vendorData[0]->vendor_image) ? $vendorData[0]->vendor_image : 'no-image-available_1.png'; 
            $vendorDefaultContent[0]->vendor_content_title              = str_replace("{vender-name}", $vendorData[0]->vendor_name, $vendorDefaultContent[0]->vendor_content_title);
            $vendorDefaultContent[0]->vendor_content_short_description  = str_replace("{vender-name}", $vendorData[0]->vendor_name, $vendorDefaultContent[0]->vendor_content_short_description);
            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name}", "<b>" . $vendorData[0]->vendor_name . "</b>", $vendorDefaultContent[0]->vendor_content_description);
            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name-braindumps}", "<b>" . $vendorData[0]->vendor_name . " braindumps </b>", $vendorDefaultContent[0]->vendor_content_description);
            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name-dumps}", "<b>" . $vendorData[0]->vendor_name . " dumps </b>", $vendorDefaultContent[0]->vendor_content_description);
            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name-certification}", "<b>" . $vendorData[0]->vendor_name . " Certification </b>", $vendorDefaultContent[0]->vendor_content_description);
            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name-Certification-dumps-questions}", "<b>" . $vendorData[0]->vendor_name . " Certification dumps questions </b>", $vendorDefaultContent[0]->vendor_content_description);
            
            $this->data['vendorData']           = $vendorData;
            $this->data['vendorDefaultContent'] = $vendorDefaultContent;
            $this->data['seoContent']           = $seoContent;
            $this->data['vendorCerts']          = $vendorCert;
            $this->data['vendorExams']          = $vendorExams;
            
            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/single-vendor', $this->data);
            $this->load->view('dumps-questions/footer/siteFooter');        
            
        }else{
            
//            header('HTTP/1.1 404 Page Not Found.', TRUE, 404);
            show_404();
            exit();
            
        }
    }
        
    public function vendors(){
        
        $sort_by                    = $this->input->post('sort_by');
        $allVendors                 = $this->DumpsQuestion->getAllVendorsByTotalOfCertificationsAndExams($sort_by);
        $this->data['allVendors']   = $allVendors;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/vendors');
        $this->load->view('dumps-questions/footer/siteFooter');        
            
    }
    
    public function single_certification(){
        
        $getName                        = "";
        $actionName                     = $this->uri->segment(1);
        $actionName                     = str_replace("-", " ", $actionName);
        $getExt                         = pathinfo($actionName);
        $getName                        = isset($getExt['extension']) ? $getExt['filename'] : $getExt['filename'];
        
        $checkValidCertificationName    = $this->DumpsQuestion->checkValidCertificationName($getName); 
        
        if (!empty($checkValidCertificationName) && $checkValidCertificationName[0]->certification_name){
                
            $certificationData              = $this->DumpsQuestion->getCertification($getName); 
            $certificationDefaultContent    = $this->DumpsQuestion->getCertificationContent(); 
            $certificationSeoContent        = $this->DumpsQuestion->getCertificationSeoContent(); 
            
            $certPackageTitle               = $this->DumpsQuestion->getCertificationPackageByCertID($cert_id = $certificationDefaultContent[0]->certification_content_id, $cert_package_type = "Packages");
            $certContentTitle               = $this->DumpsQuestion->getCertificationPackageByCertID($cert_id = $certificationDefaultContent[0]->certification_content_id, $cert_package_type = "Content");
            
            $certificationSeoContent[0]->certification_seo_content_seo_meta_title         = str_replace("{certification-name}", $certificationData[0]->certification_name, $certificationSeoContent[0]->certification_seo_content_seo_meta_title);
            $certificationSeoContent[0]->certification_seo_content_seo_meta_keywords      = str_replace("{certification-name}", $certificationData[0]->certification_name, $certificationSeoContent[0]->certification_seo_content_seo_meta_keywords);
            $certificationSeoContent[0]->certification_seo_content_seo_meta_description   = str_replace("{certification-name}", $certificationData[0]->certification_name, $certificationSeoContent[0]->certification_seo_content_seo_meta_description);

            $seoContent = array(
                                'seo_meta_title'         => $certificationSeoContent[0]->certification_seo_content_seo_meta_title, 
                                'seo_meta_keywords'      => $certificationSeoContent[0]->certification_seo_content_seo_meta_keywords, 
                                'seo_meta_description'   => $certificationSeoContent[0]->certification_seo_content_seo_meta_description
                        );

//            $vendorData[0]->vendor_image                                = !empty($vendorData[0]->vendor_image) ? $vendorData[0]->vendor_image : 'no-image-available_1.png'; 
//            $vendorDefaultContent[0]->vendor_content_title              = str_replace("{vender-name}", $vendorData[0]->vendor_name, $vendorDefaultContent[0]->vendor_content_title);
//            $vendorDefaultContent[0]->vendor_content_short_description  = str_replace("{vender-name}", $vendorData[0]->vendor_name, $vendorDefaultContent[0]->vendor_content_short_description);
//            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name}", "<b>" . $vendorData[0]->vendor_name . "</b>", $vendorDefaultContent[0]->vendor_content_description);
//            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name-braindumps}", "<b>" . $vendorData[0]->vendor_name . " braindumps </b>", $vendorDefaultContent[0]->vendor_content_description);
//            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name-dumps}", "<b>" . $vendorData[0]->vendor_name . " dumps </b>", $vendorDefaultContent[0]->vendor_content_description);
//            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name-certification}", "<b>" . $vendorData[0]->vendor_name . " Certification </b>", $vendorDefaultContent[0]->vendor_content_description);
//            $vendorDefaultContent[0]->vendor_content_description        = str_replace("{vender-name-Certification-dumps-questions}", "<b>" . $vendorData[0]->vendor_name . " Certification dumps questions </b>", $vendorDefaultContent[0]->vendor_content_description);

            $this->data['certificationData']            = $certificationData;
            $this->data['certificationDefaultContent']  = $certificationDefaultContent;
            $this->data['seoContent']                   = $seoContent;
            $this->data['certPackageTitle']             = $certPackageTitle;
            $this->data['certContentTitle']             = $certContentTitle;
            $certification_id                           = $checkValidCertificationName[0]->certification_id;
            $getExamsByCertifications                   = ($certification_id) ? $this->DumpsQuestion->getExamsByCertifications($certification_id) : ''; 
            $this->data['getExamsByCertifications']     = $getExamsByCertifications;
            
//            echo "<pre>";
//            print_r(count($getExamsByCertifications));
//            print_r($newDate = date("d-m-Y", strtotime($getExamsByCertifications[8]->exam_expiry_date)));
//            die();
            
            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/single-certification');
            $this->load->view('dumps-questions/footer/siteFooter');        
            
        }else{
//            header('HTTP/1.1 404 Page Not Found.', TRUE, 404);
            show_404();            
            exit();
        }        
        
    }
    
    public function single_exam(){
        
        $getName                        = "";
        $actionName                     = $this->uri->segment(1);
//        $actionName                     = str_replace("-", " ", $actionName);
        $getExt                         = pathinfo($actionName);
        $getName                        = isset($getExt['extension']) ? $getExt['filename'] : $getExt['filename'];
        $checkValidExamName             = $this->DumpsQuestion->checkValidExamName($getName);         

        if (!empty($checkValidExamName) && $checkValidExamName[0]->exam_code){

            $examData              = $this->DumpsQuestion->getExam($getName); 
            $examDefaultContent    = $this->DumpsQuestion->getExamContent(); 
            $examSeoContent        = $this->DumpsQuestion->getExamSeoContent(); 
//            $exam_data             = $this->Mods->getIdByName($table_name = 'exams', $condition = 'exam_id', $exam_id);

            $sql_exam_demo = "SELECT * FROM exam_files where exam_id in (". $examData[0]->exam_id .") and file_type = 'Demo' ";
            $exam_demo     = $this->db->query($sql_exam_demo)->result();
            
//            echo "<pre>";
//            print_r($exam_demo);
//            die();
            
// Exam SEO Content             
            
            $examSeoContent[0]->exam_seo_content_seo_meta_title         = str_replace("{vender-name}", $examData[0]->vendor_name, $examSeoContent[0]->exam_seo_content_seo_meta_title);
            $examSeoContent[0]->exam_seo_content_seo_meta_title         = str_replace("{certification-name}", $examData[0]->certification_name, $examSeoContent[0]->exam_seo_content_seo_meta_title);
            $examSeoContent[0]->exam_seo_content_seo_meta_title         = str_replace("{Exam-Code}", $examData[0]->exam_code, $examSeoContent[0]->exam_seo_content_seo_meta_title);
            $examSeoContent[0]->exam_seo_content_seo_meta_title         = str_replace("{Exam-Name}", $examData[0]->exam_name, $examSeoContent[0]->exam_seo_content_seo_meta_title);
            $examSeoContent[0]->exam_seo_content_seo_meta_title         = str_replace("{Exam-Short-Name}", $examData[0]->exam_short_name, $examSeoContent[0]->exam_seo_content_seo_meta_title);
            $examSeoContent[0]->exam_seo_content_seo_meta_title         = str_replace("{Exam-Questions}", $examData[0]->exam_num_questions, $examSeoContent[0]->exam_seo_content_seo_meta_title);
            $examSeoContent[0]->exam_seo_content_seo_meta_title         = str_replace("{Exam-Version}", $examData[0]->exam_version, $examSeoContent[0]->exam_seo_content_seo_meta_title);
            $examSeoContent[0]->exam_seo_content_seo_meta_title         = str_replace("{Exam-Technology}", $examData[0]->exam_technologies, $examSeoContent[0]->exam_seo_content_seo_meta_title);
            $examSeoContent[0]->exam_seo_content_seo_meta_title         = str_replace("{Exam-Track}", $examData[0]->exam_track, $examSeoContent[0]->exam_seo_content_seo_meta_title);
            
            $examSeoContent[0]->exam_seo_content_seo_meta_keywords         = str_replace("{vender-name}", $examData[0]->vendor_name, $examSeoContent[0]->exam_seo_content_seo_meta_keywords);
            $examSeoContent[0]->exam_seo_content_seo_meta_keywords         = str_replace("{certification-name}", $examData[0]->certification_name, $examSeoContent[0]->exam_seo_content_seo_meta_keywords);
            $examSeoContent[0]->exam_seo_content_seo_meta_keywords         = str_replace("{Exam-Code}", $examData[0]->exam_code, $examSeoContent[0]->exam_seo_content_seo_meta_keywords);
            $examSeoContent[0]->exam_seo_content_seo_meta_keywords         = str_replace("{Exam-Name}", $examData[0]->exam_name, $examSeoContent[0]->exam_seo_content_seo_meta_keywords);
            $examSeoContent[0]->exam_seo_content_seo_meta_keywords         = str_replace("{Exam-Short-Name}", $examData[0]->exam_short_name, $examSeoContent[0]->exam_seo_content_seo_meta_keywords);
            $examSeoContent[0]->exam_seo_content_seo_meta_keywords         = str_replace("{Exam-Questions}", $examData[0]->exam_num_questions, $examSeoContent[0]->exam_seo_content_seo_meta_keywords);
            $examSeoContent[0]->exam_seo_content_seo_meta_keywords         = str_replace("{Exam-Version}", $examData[0]->exam_version, $examSeoContent[0]->exam_seo_content_seo_meta_keywords);
            $examSeoContent[0]->exam_seo_content_seo_meta_keywords         = str_replace("{Exam-Technology}", $examData[0]->exam_technologies, $examSeoContent[0]->exam_seo_content_seo_meta_keywords);
            $examSeoContent[0]->exam_seo_content_seo_meta_keywords         = str_replace("{Exam-Track}", $examData[0]->exam_track, $examSeoContent[0]->exam_seo_content_seo_meta_keywords);
            
            $examSeoContent[0]->exam_seo_content_seo_meta_description         = str_replace("{vender-name}", $examData[0]->vendor_name, $examSeoContent[0]->exam_seo_content_seo_meta_description);
            $examSeoContent[0]->exam_seo_content_seo_meta_description         = str_replace("{certification-name}", $examData[0]->certification_name, $examSeoContent[0]->exam_seo_content_seo_meta_description);
            $examSeoContent[0]->exam_seo_content_seo_meta_description         = str_replace("{Exam-Code}", $examData[0]->exam_code, $examSeoContent[0]->exam_seo_content_seo_meta_description);
            $examSeoContent[0]->exam_seo_content_seo_meta_description         = str_replace("{Exam-Name}", $examData[0]->exam_name, $examSeoContent[0]->exam_seo_content_seo_meta_description);
            $examSeoContent[0]->exam_seo_content_seo_meta_description         = str_replace("{Exam-Short-Name}", $examData[0]->exam_short_name, $examSeoContent[0]->exam_seo_content_seo_meta_description);
            $examSeoContent[0]->exam_seo_content_seo_meta_description         = str_replace("{Exam-Questions}", $examData[0]->exam_num_questions, $examSeoContent[0]->exam_seo_content_seo_meta_description);
            $examSeoContent[0]->exam_seo_content_seo_meta_description         = str_replace("{Exam-Version}", $examData[0]->exam_version, $examSeoContent[0]->exam_seo_content_seo_meta_description);
            $examSeoContent[0]->exam_seo_content_seo_meta_description         = str_replace("{Exam-Technology}", $examData[0]->exam_technologies, $examSeoContent[0]->exam_seo_content_seo_meta_description);
            $examSeoContent[0]->exam_seo_content_seo_meta_description         = str_replace("{Exam-Track}", $examData[0]->exam_track, $examSeoContent[0]->exam_seo_content_seo_meta_description);

// Exam Content             

            $examDefaultContent[0]->exam_name         = str_replace("{vender-name}", $examData[0]->vendor_name, $examDefaultContent[0]->exam_name);
            $examDefaultContent[0]->exam_name         = str_replace("{certification-name}", $examData[0]->certification_name, $examDefaultContent[0]->exam_name);
            $examDefaultContent[0]->exam_name         = str_replace("{Exam-Code}", $examData[0]->exam_code, $examDefaultContent[0]->exam_name);
            $examDefaultContent[0]->exam_name         = str_replace("{Exam-Name}", $examData[0]->exam_name, $examDefaultContent[0]->exam_name);
            $examDefaultContent[0]->exam_name         = str_replace("{Exam-Short-Name}", $examData[0]->exam_short_name, $examDefaultContent[0]->exam_name);
            $examDefaultContent[0]->exam_name         = str_replace("{Exam-Questions}", $examData[0]->exam_num_questions, $examDefaultContent[0]->exam_name);
            $examDefaultContent[0]->exam_name         = str_replace("{Exam-Version}", $examData[0]->exam_version, $examDefaultContent[0]->exam_name);
            $examDefaultContent[0]->exam_name         = str_replace("{Exam-Technology}", $examData[0]->exam_technologies, $examDefaultContent[0]->exam_name);
            $examDefaultContent[0]->exam_name         = str_replace("{Exam-Track}", $examData[0]->exam_track, $examDefaultContent[0]->exam_name);

            $examDefaultContent[0]->exam_title         = str_replace("{vender-name}", $examData[0]->vendor_name, $examDefaultContent[0]->exam_title);
            $examDefaultContent[0]->exam_title         = str_replace("{certification-name}", $examData[0]->certification_name, $examDefaultContent[0]->exam_title);
            $examDefaultContent[0]->exam_title         = str_replace("{Exam-Code}", $examData[0]->exam_code, $examDefaultContent[0]->exam_title);
            $examDefaultContent[0]->exam_title         = str_replace("{Exam-Name}", $examData[0]->exam_name, $examDefaultContent[0]->exam_title);
            $examDefaultContent[0]->exam_title         = str_replace("{Exam-Short-Name}", $examData[0]->exam_short_name, $examDefaultContent[0]->exam_title);
            $examDefaultContent[0]->exam_title         = str_replace("{Exam-Questions}", $examData[0]->exam_num_questions, $examDefaultContent[0]->exam_title);
            $examDefaultContent[0]->exam_title         = str_replace("{Exam-Version}", $examData[0]->exam_version, $examDefaultContent[0]->exam_title);
            $examDefaultContent[0]->exam_title         = str_replace("{Exam-Technology}", $examData[0]->exam_technologies, $examDefaultContent[0]->exam_title);
            $examDefaultContent[0]->exam_title         = str_replace("{Exam-Track}", $examData[0]->exam_track, $examDefaultContent[0]->exam_title);

            $examDefaultContent[0]->exam_short_description         = str_replace("{vender-name}", $examData[0]->vendor_name, $examDefaultContent[0]->exam_short_description);
            $examDefaultContent[0]->exam_short_description         = str_replace("{certification-name}", $examData[0]->certification_name, $examDefaultContent[0]->exam_short_description);
            $examDefaultContent[0]->exam_short_description         = str_replace("{Exam-Code}", $examData[0]->exam_code, $examDefaultContent[0]->exam_short_description);
            $examDefaultContent[0]->exam_short_description         = str_replace("{Exam-Name}", $examData[0]->exam_name, $examDefaultContent[0]->exam_short_description);
            $examDefaultContent[0]->exam_short_description         = str_replace("{Exam-Short-Name}", $examData[0]->exam_short_name, $examDefaultContent[0]->exam_short_description);
            $examDefaultContent[0]->exam_short_description         = str_replace("{Exam-Questions}", $examData[0]->exam_num_questions, $examDefaultContent[0]->exam_short_description);
            $examDefaultContent[0]->exam_short_description         = str_replace("{Exam-Version}", $examData[0]->exam_version, $examDefaultContent[0]->exam_short_description);
            $examDefaultContent[0]->exam_short_description         = str_replace("{Exam-Technology}", $examData[0]->exam_technologies, $examDefaultContent[0]->exam_short_description);
            $examDefaultContent[0]->exam_short_description         = str_replace("{Exam-Track}", $examData[0]->exam_track, $examDefaultContent[0]->exam_short_description);

            $examDefaultContent[0]->exam_description         = str_replace("{vender-name}", $examData[0]->vendor_name, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{vendor-name}", $examData[0]->vendor_name, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{vender-name-certification}", $examData[0]->vendor_name . " Certification ", $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{certification-name}", $examData[0]->certification_name, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{Exam-Code}", $examData[0]->exam_code, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{exam-code}", $examData[0]->exam_code, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{Exam-Name}", $examData[0]->exam_name, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{exam-name}", $examData[0]->exam_name, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{Exam-Short-Name}", $examData[0]->exam_short_name, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{Exam-Questions}", $examData[0]->exam_num_questions, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{Exam-Version}", $examData[0]->exam_version, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{Exam-Technology}", $examData[0]->exam_technologies, $examDefaultContent[0]->exam_description);
            $examDefaultContent[0]->exam_description         = str_replace("{Exam-Track}", $examData[0]->exam_track, $examDefaultContent[0]->exam_description);
            
//            echo "<pre>";
//            print_r($examDefaultContent[0]);
//            die();
            
            $seoContent = array(
                                'seo_meta_title'         => $examSeoContent[0]->exam_seo_content_seo_meta_title, 
                                'seo_meta_keywords'      => $examSeoContent[0]->exam_seo_content_seo_meta_keywords, 
                                'seo_meta_description'   => $examSeoContent[0]->exam_seo_content_seo_meta_description
                        );

            
            $this->data['examData']             = $examData[0];
            $this->data['examDefaultContent']   = $examDefaultContent[0];
            $this->data['examContent']          = $examDefaultContent;
            $this->data['seoContent']           = $seoContent;
            $this->data['exam_demo']           = $exam_demo;
            
            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/single-exam');
            $this->load->view('dumps-questions/footer/siteFooter');        
        
        }else{
            show_404();            
            exit();
        }        
        
    }

    public function preOrderRequest(){
        
        $response = array();
        
        if ($this->input->post('preorder-email')){
            
            $pre_order_data = array(

                    'exam_id'       => $this->input->post('perOrderExamId'), 
                    'email'         => $this->input->post('preorder-email'), 
                    'created_at'    => date("y-m-d H:i:s"), 

                );

            $pre_order = $this->Mods->single_insert('preorder_dump_request', $pre_order_data);

            if ($pre_order){
                $response['success'] = "Your Request has been submitted successfully.";
            } else {
                $response['Error'] = "Invalid Request.";
            }
            
        }else{
            $response['Error'] = "Invalid Request.";
        }
        
        echo json_encode($response);
        
    }

// Register Modules    
    
    public function register(){
        
        $seoContent = array(
            'seo_meta_title'         => "Account Register | DumpsQuestions", 
            'seo_meta_keywords'      => "", 
            'seo_meta_description'   => ""
        );

        $this->data['seoContent']          = $seoContent;

        $this->form_validation->set_rules("email", "Email", "trim|required|valid_email|callback_userEmailIsUnique|xss_clean", array(
                'required'      => '%s is Required field.',
                'userEmailIsUnique'  => '%s is already taken.',
                'valid_email'   => '%s must be valid. For example, johndoe@example.com'
             )
        );
        
        if ($this->form_validation->run() == FALSE) {
            
            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/register');
            $this->load->view('dumps-questions/footer/siteFooter');        
            
        } else {

            
            $this->load->model('Mods');
            
            $full_name = explode(" ", $this->input->post('full_name'));
            
            $do = array(
                
                'firstName'         => isset($full_name[0]) ? $full_name[0] : $full_name,
                'lastName'          => isset($full_name[1]) ? $full_name[1] : '',
                'email'             => $this->input->post('email'),
//                'gender'            => $this->input->post('gender'),
//                'dateOfBirth'       => date("Y-m-d", strtotime($this->input->post('dob'))),
                'dateRegistered'    => date('Y-m-d'),
//                'phoneNumber'       => $this->input->post('phone'),
//                'address'           => $this->input->post('address'),
//                'city'              => $this->input->post('city'),
//                'State'             => $this->input->post('state'),
//                'postCode'          => $this->input->post('postCode'),
//                'country'           => $this->input->post('country'),
//                'userName'          => $this->input->post('userName'),
//                'password'          => $this->input->post('password'),
//                'passwordHash'      => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'userType'          => 2,
                'is_active'         => 0,
                'actCode'           => sha1(md5(rand(10, 50))),
                'created_at'        => date('Y-m-d H:i:s'),
//                'company_id'        => $this->input->post('company'), 
//                'created_by'        => $_SESSION['adminData']['user_id'],                
//                'campaign_id'       => json_encode($this->input->post('campaign')),
//                'bdm_name'          => $this->input->post('bdm_name'),
                
//                    'userGroups'        => '',
                
            );

            $user_creation = $this->Mods->single_insert('users', $do);

            if ($user_creation) {
                
                $this->SendActivationCode($userID = $user_creation);
                $this->session->set_flashdata('Success_registration', 'Thank You! You are successfuly Registered With Dumps Question. Account Activation mail sent to your email account. Please check in your mail account (Inbox / Spam / junk). Please Verify your account ');
//                redirect('register.html');
                
                $link = base_url('register.html');
                
                header("location: $link");
            }
            
        }        
        
    }
    
    public function SendActivationCode($userID, $met = "") {

        $id = $userID;
        $this->load->model('Mods');
        $data = $this->Mods->getActCodeWithID($id);
        
        if(empty($data)){
            return FALSE;
        }
        
        $createActcode      = ($data) ? $id . $data->actCode : FALSE;
        $encrypted_string   = $id . openssl_encrypt($createActcode,"AES-128-ECB",$createActcode);
        $encrypted_string   = base64_encode($encrypted_string);

//        $decrypted_string = openssl_decrypt($encrypted_string,"AES-128-ECB",$createActcode);       

        //Server settings

        $this->mailer->SMTPDebug        = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $this->mailer->SMTPDebug        = 0;
        $this->mailer->isSMTP();                                            // Send using SMTP
        $this->mailer->Host             = 'sg2plcpnl0227.prod.sin2.secureserver.net';                    // Set the SMTP server to send through
                    // Set the SMTP server to send through
        $this->mailer->SMTPAuth         = true;                                   // Enable SMTP authentication
        $this->mailer->Username         = 'support@dumps-questions.com';                     // SMTP username
        $this->mailer->Password         = 'qw21qw21';                               // SMTP password
        $this->mailer->SMTPSecure       = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted
        $this->mailer->Port             = 587;                                    // TCP port to connect to

        //Recipients

        $this->mailer->setFrom('support@dumps-questions.com', 'Dumps Questions Team');
        
        $this->mailer->addAddress($data->email, $data->FullName);     // Add a recipient
//        $this->mailer->addAddress('junaidsohail46@gmail.com');               // Name is optional
//        $this->mailer->addReplyTo('junaidsohail46@gmail.com', 'Information');
//        $this->mailer->addCC('junaidsohail46@gmail.com');
//        $this->mailer->addBCC('junaidsohail46@gmail.com');

        // Attachments
//            $this->PhpMailer->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
//            $this->PhpMailer->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
//            $message = file_get_contents('http://localhost/KwikCarHire/Mod/sendUserVerificationEmail');

        // Content
        
        $body_register = '<table class="email-body_inner" align="center" width="570" cellpadding="0" cellspacing="0">
                <!-- Body content -->
                <tr>
                  <td class="content-cell">
                    <h1>Verify your Account</h1>
                    <p>Hi ' . $data->FullName . '</p>
                    <p>Thanks for signing up for Dumps Questions! Were excited to have you as an early user.</p>
                    <!-- Action -->
                    <table class="body-action" align="center" width="100%" cellpadding="0" cellspacing="0">
                      <tr>
                        <td align="center">
                          <div>
                            <a style="color: white" href="' . base_url('accountVerification/') . $encrypted_string . '" class="button button--blue">Verify Account</a>
                          </div>
                        </td>
                      </tr>
                    </table>
                    <p>Thank You,<br>Dumps Questions</p>
                    <!-- Sub copy -->
                    <table class="body-sub">
                      <tr>
                        <td>
                          <p class="sub">If you are having trouble clicking the button, copy and paste the URL below into your web browser.
                          </p>
                          <p class="sub"><a href="' . base_url('accountVerification/') . $encrypted_string . '">' . base_url('accountVerification/') . $encrypted_string . '</a></p>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
';
        $body_reset_password = '<table class="email-body_inner" align="center" width="570" cellpadding="0" cellspacing="0">
                <!-- Body content -->
                <tr>
                  <td class="content-cell">
                    <h1>Reset Account Password</h1>
                    <p>Hi ' . $data->FullName . '</p>
                    <p>Thanks for Choosing Dumps Questions! Were excited to have you as an early user.</p>
                    <!-- Action -->
                    <table class="body-action" align="center" width="100%" cellpadding="0" cellspacing="0">
                      <tr>
                        <td align="center">
                          <div>
                            <a style="color: white" href="' . base_url('accountVerification/') . $encrypted_string . '" class="button button--blue">Reset Account Password</a>
                          </div>
                        </td>
                      </tr>
                    </table>
                    <p>Thank You,<br>Dumps Questions</p>
                    <!-- Sub copy -->
                    <table class="body-sub">
                      <tr>
                        <td>
                          <p class="sub">If you are having trouble clicking the button, copy and paste the URL below into your web browser.
                          </p>
                          <p class="sub"><a href="' . base_url('accountVerification/') . $encrypted_string . '">' . base_url('accountVerification/') . $encrypted_string . '</a></p>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
';

        $body_email = ($met == "reset_Password") ? $body_reset_password : $body_register; 
        $body_title = ($met == "reset_Password") ? 'Reset Account Password' : 'Account Verification';
        
        
        $this->mailer->isHTML(true);                                  // Set email format to HTML
        $this->mailer->Subject          = ($met == "reset_Password") ? 'Reset Account Password' : 'Account Verification';
        $this->mailer->Body             = '
            <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <title>'. $body_title .'</title>
  <style type="text/css" rel="stylesheet" media="all">
        :not(br):not(tr):not(html){font-family:Arial,"Helvetica Neue",Helvetica,sans-serif;-webkit-box-sizing:border-box;box-sizing:border-box}body{width:100%!important;height:100%;margin:0;line-height:1.4;background-color:#f5f7f9;color:#839197;-webkit-text-size-adjust:none}a{color:#414ef9}.email-wrapper{width:100%;margin:0;padding:0;background-color:#f5f7f9}.email-content{width:50%;margin:0;padding:0}.email-masthead{padding:25px 0;text-align:center}.email-masthead_logo{max-width:400px;border:0}.email-masthead_name{font-size:16px;font-weight:700;color:#839197;text-decoration:none;text-shadow:0 1px 0 #fff}.email-body{width:100%;margin:0;padding:0;border-top:1px solid #e7eaec;border-bottom:1px solid #e7eaec;background-color:#fff}.email-body_inner{width:570px;margin:0 auto;padding:0}.email-footer{width:570px;margin:0 auto;padding:0;text-align:center}.email-footer p{color:#839197}.body-action{width:100%;margin:30px auto;padding:0;text-align:center}.body-sub{margin-top:25px;padding-top:25px;border-top:1px solid #e7eaec}.content-cell{padding:35px}.align-right{text-align:right}h1{margin-top:0;color:#292e31;font-size:19px;font-weight:700;text-align:left}h2{margin-top:0;color:#292e31;font-size:16px;font-weight:700;text-align:left}h3{margin-top:0;color:#292e31;font-size:14px;font-weight:700;text-align:left}p{margin-top:0;color:#839197;font-size:16px;line-height:1.5em;text-align:left}p.sub{font-size:12px}p.center{text-align:center}.button{display:inline-block;width:200px;background-color:#414ef9;border-radius:3px;color:#fff;font-size:15px;line-height:45px;text-align:center;text-decoration:none;-webkit-text-size-adjust:none;mso-hide:all}.button--green{background-color:#28db67}.button--red{background-color:#ff3665}.button--blue{background-color:#414ef9}@media only screen and (max-width:600px){.email-body_inner,.email-footer{width:100%!important}}@media only screen and (max-width:500px){.button{width:100%!important}}
  </style>
</head>
<body>
  <table class="email-wrapper" width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <td align="center">
        <table class="email-content" width="100%" cellpadding="0" cellspacing="0">
          <!-- Logo -->
          <tr>
            <td class="email-masthead">
                <a class="email-masthead_name"><b>Dumps Questions</b></a>
            </td>
          </tr>
          <!-- Email Body -->
          <tr>
            <td class="email-body" width="100%">
'.$body_email.'            
              
            </td>
          </tr>
          <tr>
            <td>
              <table class="email-footer" align="center" width="570" cellpadding="0" cellspacing="0">
                <tr>
                  <td class="content-cell">
                    <p class="sub center">
                        Dumps Questions
                    </p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
';

//            $this->mailer->AltBody = 'This is the body in plain text for non-HTML mail clients';

//        $this->mailer->send();
        
        if ($this->mailer->send()){
            return TRUE;
        }else{
            return FALSE;            
        }

    }

    protected function verification_template($variable_name, $response, $user_id){
     
        $seoContent = array(
            'seo_meta_title'         => "Account Verification | DumpsQuestions", 
            'seo_meta_keywords'      => "", 
            'seo_meta_description'   => ""
        );
        
        
        $this->data[$variable_name]    = $response;
        $this->data['user_id']    = $user_id;
        $this->data['seoContent']    = $seoContent;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/verification_template');
        $this->load->view('dumps-questions/footer/siteFooter');
        
    }

    public function accountVerification(){
        
        $this->load->model('Mods');
        
        $subject            = $_SERVER['REQUEST_URI'];
        $replace            = '';
        $search             = ($_SERVER['SERVER_NAME'] !== "dumps-questions.com") ? '/dumps-questions/accountVerification/' : '/accountVerification/';
        $actCode            = $this->uri->segment(2);
        $actCode            = str_replace($search, $replace, $subject);
        $actCode            = base64_decode($actCode); 
        
        $start              = strlen($actCode) - 64;
        $userID             = str_replace(substr($actCode, $start), '', $actCode);
        $actCode            = substr($actCode, $start);
        $data               = is_numeric($userID) ? $this->Mods->getActCodeWithID($userID) : FALSE;
        
        if (empty($data)){
            $error = 'Invalid Activation Code.';
//            return FALSE;
        }        
       
        $get                = (!empty(is_numeric($userID)) && !empty($data->actCode)) ? $userID . $data->actCode : FALSE;
        $decrypted_string   = !empty($get) ? substr(openssl_decrypt($actCode,"AES-128-ECB",$get), $start) : '';       
        
        if (!empty($decrypted_string) && $decrypted_string == @$data->actCode){
            
            $dataActive = array(
                            'is_active' => 1,
                            'actCode' => '',
                        );
            
            $update = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $userID), $id = $userID, $data = $dataActive);
            $success = ($update) ? 'Your Email / Account Has Been Verified.' : '';
            
        }else{

            $sql            = ($userID) ? "SELECT * FROM `users` WHERE userType = 2 AND is_active = 1 AND actCode IS NULL OR actCode = '' AND id = $userID AND PASSWORD IS NULL OR PASSWORD = '' AND passwordHash IS NULL OR passwordHash = ''" : '';
            $checkActive    = ($sql) ? $this->db->query($sql)->result() : '';

            if($checkActive){
                $resetPassword = 'Account IS Activated. Please Set Your Account Password.';
            }else{
                
                $sql            = ($userID) ? "SELECT id FROM `users` WHERE userType = 2 AND is_active = 1 AND actCode = '' and id = $userID and password != '' and passwordHash != ''" : '';
                $check_act      = ($sql) ? $this->db->query($sql)->result() : '';

                if ($check_act){
                    $error = 'Activation Code has been Expired. Or already Used.';
                }else{
                    $error = 'Invalid Activation Code.';
                }
                
            }
            
        }
        
        if (!empty($success)){
            $this->verification_template($variable_name = 'success', $response = $success, $user_id = $userID);
        }elseif(isset($resetPassword)){
            $this->verification_template($variable_name = 'resetPassword', $response = $resetPassword, $user_id = $userID);
        }else{
            $this->verification_template($variable_name = 'error', $response = $error, $user_id = "");
        }
        
    }
    
    public function accountPassword(){

        $this->load->model('Mods');
        
        $password       = $this->input->post('Password');
        $re_password    = $this->input->post('Password_1');
        $user_id        = $this->input->post('user_id'); 
        
        if ($password && $re_password){
            
            if ($password == $re_password){
                
                $data = array(
                    'password'          => $this->input->post('Password'),
                    'passwordHash'      => password_hash($this->input->post('Password'), PASSWORD_DEFAULT),                    
                );

                $update = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $user_id), $id = $user_id, $data = $data);
                
                if($update){
                    
                    $this->session->set_flashdata('password_set', 'Password has been set. Please Try to Login With the Same Password.');
                    redirect(base_url('register.html'));
                    
                }
                
            }else{
                
                $resetPassword = 'Account IS Activated. Please Set Your Account Password.';
                $this->session->set_flashdata('password_set_error', 'Password Not Match. Please Enter the password Again.');
                $this->verification_template($variable_name = 'resetPassword', $response = $resetPassword, $user_id = $user_id);
                
            }
            
        }
        
    }
    
// Login Modules    
    
    public function login() {
        
        $seoContent = array(
            'seo_meta_title'         => "Login | DumpsQuestions", 
            'seo_meta_keywords'      => "", 
            'seo_meta_description'   => ""
        );

        $this->data['seoContent']          = $seoContent;
        
        $email      = $this->security->xss_clean($this->input->post('loginEmail'));
        $password   = $this->security->xss_clean($this->input->post('loginPassword'));

        $this->form_validation->set_rules("loginEmail", "Email", "trim|required|valid_email|xss_clean", array(
                'required'      => '%s is Required field.',
                'valid_email'   => '%s must be valid. For example, johndoe@example.com'
             )
        );
        
        $this->form_validation->set_rules("loginPassword", "Password", "trim|required|xss_clean", array(
                'required'      => '%s is Required field.',
             )
        );
        
        
        if ($this->form_validation->run() == FALSE) {
            
            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/register');
            $this->load->view('dumps-questions/footer/siteFooter');        
            
        } else {
            
            $this->load->model('Mods');
            
            $email   = $this->db->escape($this->input->post('loginEmail'));
            
            $sql     = "SELECT 
                                users.id, 
                                users.email, 
                                users.userType, 
                                users.passwordHash, 
                                users.is_active, 
                                users.actCode 
                            FROM 
                                users
                            WHERE 
                                users.email = $email 
                            and 
                                users.userType = 2 "; 
        
            $data      = $this->db->query($sql)->result();
            
            if (isset($data[0])) {
                
                if ($data[0]->is_active == 0) {

                    $this->session->set_flashdata('error', 'User is Not Active. Check Your Email. Active Your user and Try Login again.');
                    $this->load->view('dumps-questions/header/siteHeader', $this->data);
                    $this->load->view('dumps-questions/register');
                    $this->load->view('dumps-questions/footer/siteFooter');        
                    
                }
                
                if (password_verify($password, $data[0]->passwordHash)) {
                
                    $sess_data = array(
                        'user_id' => $data[0]->id,
                        'email' => $data[0]->email,
                        'userType' => $data[0]->userType,
                        'is_active' => $data[0]->is_active,
                    );
                    
                    $this->session->set_userdata('userData', $sess_data);
                    
//                    echo "<pre>";
//                    print_r($this->session->userdata('userData'));
                    
                    redirect(base_url('dashboard.html'));
                    
//                    echo 'Login Success fully.';
                    
                }else {

                    $this->session->set_flashdata('error', 'Invalid password.');
                    $this->load->view('dumps-questions/header/siteHeader', $this->data);
                    $this->load->view('dumps-questions/register');
                    $this->load->view('dumps-questions/footer/siteFooter');        
                }
                
            } else {

                $this->session->set_flashdata('error', 'User Not Found! Contact to Admin.');
                $this->load->view('dumps-questions/header/siteHeader', $this->data);
                $this->load->view('dumps-questions/register');
                $this->load->view('dumps-questions/footer/siteFooter');        
                
            }
            
        }
    }    
    
    public function ajax_login() {
        
        $email      = $this->security->xss_clean($this->input->post('email_login'));
        $password   = $this->security->xss_clean($this->input->post('password'));

        $response   = array();
        
        $this->form_validation->set_rules("email_login", "Email", "trim|required|valid_email|xss_clean", array(
                'required'      => '%s is Required field.',
                'valid_email'   => '%s must be valid. For example, johndoe@example.com'
             )
        );
        
        $this->form_validation->set_rules("password", "Password", "trim|required|xss_clean", array(
                'required'      => '%s is Required field.',
             )
        );
        
        
        if ($this->form_validation->run() == FALSE) {
            $response['errors'] = validation_errors("<span>", "</span><br>");
        } else {
            
            $this->load->model('Mods');
            
            $email   = $this->db->escape($this->input->post('email_login'));
            
            $sql     = "SELECT 
                                users.id, 
                                users.email, 
                                users.userType, 
                                users.passwordHash, 
                                users.is_active, 
                                users.actCode 
                            FROM 
                                users
                            WHERE 
                                users.email = $email 
                            and 
                                users.userType = 2 "; 
        
            $data      = $this->db->query($sql)->result();
            
            if (isset($data[0])) {
                
                if ($data[0]->is_active == 0) {
                    $response['errors'] = 'User is Not Active. Check Your Email. Active Your user and Try Login again.';
                }
                
                if (password_verify($password, $data[0]->passwordHash)) {
                
                    $sess_data = array(
                        'user_id' => $data[0]->id,
                        'email' => $data[0]->email,
                        'userType' => $data[0]->userType,
                        'is_active' => $data[0]->is_active,
                    );
                    
                    $this->session->set_userdata('userData', $sess_data);
                    
                    $response['success'] = 1;                   
                    
                }else {
                    $response['errors'] = 'Invalid password.';
                }
                
            } else {
                $response['errors'] = 'User Not Found! Contact to Admin.';
            }
            
        }
        
        echo json_encode($response);
        
    }    

    public function logout() {

        if ($this->session->userdata('userData')) {
            $this->session->unset_userdata('userData');
                redirect(base_url('login.html'));
        }else{
            redirect(base_url('index.html'));
        }
    }    
    
    public function dashboard(){
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/user_panel/dashboard');
        $this->load->view('dumps-questions/footer/siteFooter');        
        
    }
    
    public function change_password(){

        $this->load->model('Mods');
        
        $password       = $this->input->post('password');
        $re_password    = $this->input->post('cpassword');
        $user_id        = (isset($_SESSION['userData'])) ? $_SESSION['userData']['user_id'] : ''; 
        
        if (!empty($password) && !empty($re_password)){
            
            if ($password == $re_password){
                
                $data = array(
                    'password'          => $this->input->post('password'),
                    'passwordHash'      => password_hash($this->input->post('password'), PASSWORD_DEFAULT),                    
                );

                $update = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $user_id), $id = $user_id, $data = $data);
                
                if($update){
                    
                    $this->session->set_flashdata('password_set', 'Record updated successfully');
                    redirect(base_url('change_password.html'));
                    
                }
                
            }else{
                
                $this->session->set_flashdata('password_set_error', 'Password Not Match. Please Enter the password Again.');
                $this->load->view('dumps-questions/header/siteHeader', $this->data);
                $this->load->view('dumps-questions/user_panel/change_password');
                $this->load->view('dumps-questions/footer/siteFooter');        
                
            }

        }else{
            
            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/user_panel/change_password');
            $this->load->view('dumps-questions/footer/siteFooter');        
            
        }
        
    }
    
    public function profile(){
        
        $this->load->model('Mods');
        
        $user_id        = (isset($_SESSION['userData'])) ? $_SESSION['userData']['user_id'] : ''; 
        $userData       = $this->Mods->getIdByName($table_name = 'users', $condition = 'id', $user_id);

        $sql_countries = "SELECT country_id, name FROM `countries` ORDER by name ASC";
        $query_countries = $this->db->query($sql_countries)->result();
        
        $this->data['countries']    = $query_countries;
        $this->data['userData']    = $userData[0];

        $this->form_validation->set_rules("email", "Email", "trim|required|valid_email|callback_EdituserEmailIsUnique|xss_clean", array(
                'required'              => '%s is Required field.',
                'EdituserEmailIsUnique'     => '%s is already taken.',
                'valid_email'           => '%s must be valid. For example, johndoe@example.com'
             )
        );

        $this->form_validation->set_rules("full_name", "Full Name", "trim|required|xss_clean", array(
                'required'              => '%s is Required field.',
             )
        );

        $this->form_validation->set_rules("country_id", "Country", "trim|required|xss_clean", array(
                'required'              => '%s is Required field.',
             )
        );

        $this->form_validation->set_rules("mobile", "Phone", "trim|required|max_length[11]|min_length[10]|xss_clean", array(
                'required'              => '%s is Required field.',
             )
        );
        
        if ($this->form_validation->run() == FALSE) {
            
            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/user_panel/profile');
            $this->load->view('dumps-questions/footer/siteFooter');        
            
        }else{
            
            $full_name = explode(" ", $this->input->post('full_name'));
            
            $data = array(
                
                'firstName'         => isset($full_name[0]) ? $full_name[0] : $full_name,
                'lastName'          => isset($full_name[1]) ? $full_name[1] : '',
                'email'             => $this->input->post('email'),
                'gender'            => $this->input->post('gender'),
                'phoneNumber'       => $this->input->post('mobile'),
                'address'           => $this->input->post('address'),
                'city'              => $this->input->post('city'),
                'State'             => $this->input->post('state'),
                'postCode'          => $this->input->post('post_code'),
                'country'           => $this->input->post('country_id'),
                'updated_at'        => date('Y-m-d H:i:s'),
                
            );
            
            $update = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $user_id), $id = $user_id, $data = $data);
                
            if($update){
                    
                $this->session->set_flashdata('profile_update', 'Record updated successfully');
                redirect(base_url('profile.html'));
                    
            }
            
        }        
        
        
    }
    
    public function download_demo(){
        
        $this->load->library('user_agent');
        $this->load->helper('download');
        
        if ($this->agent->is_browser()){
            
            $agent              = $this->agent->browser();
            $browser_version    = $this->agent->version();
            $platform           = $this->agent->platform();
            $ip_address         = $this->input->ip_address();
            
            $vendor_id          = $this->input->post('demo_vendor_id'); 
            $cert_id            = $this->input->post('demo_cert_id'); 
            $exam_id            = $this->input->post('demo_exam_id'); 
            $email              = $this->input->post('demo_email'); 
            $full_name          = $this->input->post('demo_username'); 

            $exam_data          = $this->Mods->getIdByName($table_name = 'exams', $condition = 'exam_id', $exam_id);
            
            
            $sql                = " select 
                                        COUNT(email) as 'downlad_count' 
                                    from 
                                        download_demo_exam_file 
                                    WHERE 
                                        email = '$email' 
                                    AND 
                                        ip_address = '$ip_address' 
                                    AND 
                                        download_date like '%" . date('Y-m-d') . "%'";
            
            $downlad_count      = $this->db->query($sql)->result();
            

            if ($downlad_count[0]->downlad_count < 2){

                $data = array(

                        "exam_id"           => $this->input->post('demo_exam_id'), 
                        "email"             => $this->input->post('demo_email'), 
                        "full_name"         => $this->input->post('demo_username'), 
                        "browser"           => $agent, 
                        "browser_version"   => $browser_version, 
                        "platform"          => $platform, 
                        "ip_address"        => $ip_address, 
                        "download_date"     => date("y-m-d H:i:s"),            

                );

                $data_insert = $this->Mods->single_insert('download_demo_exam_file', $data);

                if ($data_insert) {
                    
                    $demo_file_sql      = " SELECT
                                                exam_files.exam_file_id,
                                                exam_files.exam_file_name, 
                                                exam_files.file_type,
                                                (SELECT vendors.vendor_name FROM vendors WHERE vendors.vendor_id = $vendor_id) as 'vendor_name',
                                                (SELECT certifications.certification_name FROM certifications WHERE certifications.certification_id = $cert_id) as 'cert_name',
                                                exams.exam_name,
                                                exams.exam_code,
                                                exams.exam_short_name
                                            FROM
                                                `exam_files` 
                                                INNER JOIN exams ON exam_files.exam_id = exams.exam_id 
                                            WHERE
                                                exam_files.file_type = 'Demo' 
                                            AND 
                                                exam_files.exam_id = $exam_id 
                                            AND 
                                                exams.exam_id = $exam_id 
                                            AND 
                                                exams.certification_id = $cert_id 
                                            and 
                                                exams.vender_id = $vendor_id 
                                            ORDER by 
                                                exam_files.created_at 
                                            DESC LIMIT 0, 1";
                    
                    $downlad_count      = $this->db->query($demo_file_sql)->result();
                    $file               = "uploads/exam_dumps_demos/" . $downlad_count[0]->exam_file_name;
                    
                    if ($downlad_count[0]->exam_file_name){

                        if (file_exists($file)){
                            
                            $downlad_count[0]->vendor_name      = str_replace(" ", "_", $downlad_count[0]->vendor_name);
                            $downlad_count[0]->exam_code        = str_replace(" ", "_", $downlad_count[0]->exam_code);
                            $downlad_count[0]->exam_short_name  = str_replace(" ", "_", $downlad_count[0]->exam_short_name);
                            
                            $ext    = pathinfo($file, PATHINFO_EXTENSION);
                            $name   = $downlad_count[0]->vendor_name . "_" . $downlad_count[0]->exam_code . "_" . $downlad_count[0]->exam_short_name . "_" . "Demo." . $ext;
                            $data   = file_get_contents($file);
                            force_download($name, $data);
                            
                        }else{
                            
                            $this->session->set_flashdata('Download_limit_error', 'Demo File Not Avaialable. Contact to you Soon.');
                            redirect(base_url($exam_data[0]->exam_code . ".html"));
                            
                            
                        }
                        
                    }
                    
                }                
                
            }else{
                $this->session->set_flashdata('Download_limit_error', 'Your Downloading Limit has been Finished.');
                redirect(base_url($exam_data[0]->exam_code . ".html"));
            }
            
        }
        
        elseif ($this->agent->is_robot()){
            $agent = $this->agent->robot();
        }
        
        elseif ($this->agent->is_mobile()){
            
            $agent              = $this->agent->browser();
            $browser_version    = $this->agent->version();
            $platform           = $this->agent->platform();
            $ip_address         = $this->input->ip_address();
            
            $vendor_id          = $this->input->post('demo_vendor_id'); 
            $cert_id            = $this->input->post('demo_cert_id'); 
            $exam_id            = $this->input->post('demo_exam_id'); 
            $email              = $this->input->post('demo_email'); 
            $full_name          = $this->input->post('demo_username'); 

            $exam_data          = $this->Mods->getIdByName($table_name = 'exams', $condition = 'exam_id', $exam_id);
            
            
            $sql                = " select 
                                        COUNT(email) as 'downlad_count' 
                                    from 
                                        download_demo_exam_file 
                                    WHERE 
                                        email = '$email' 
                                    AND 
                                        ip_address = '$ip_address' 
                                    AND 
                                        download_date like '%" . date('Y-m-d') . "%'";
            
            $downlad_count      = $this->db->query($sql)->result();
            

            if ($downlad_count[0]->downlad_count < 2){

                $data = array(

                        "exam_id"           => $this->input->post('demo_exam_id'), 
                        "email"             => $this->input->post('demo_email'), 
                        "full_name"         => $this->input->post('demo_username'), 
                        "browser"           => $agent, 
                        "browser_version"   => $browser_version, 
                        "platform"          => $platform, 
                        "ip_address"        => $ip_address, 
                        "download_date"     => date("y-m-d H:i:s"),            

                );

                $data_insert = $this->Mods->single_insert('download_demo_exam_file', $data);

                if ($data_insert) {
                    
                    $demo_file_sql      = " SELECT
                                                exam_files.exam_file_id,
                                                exam_files.exam_file_name, 
                                                exam_files.file_type,
                                                (SELECT vendors.vendor_name FROM vendors WHERE vendors.vendor_id = $vendor_id) as 'vendor_name',
                                                (SELECT certifications.certification_name FROM certifications WHERE certifications.certification_id = $cert_id) as 'cert_name',
                                                exams.exam_name,
                                                exams.exam_code,
                                                exams.exam_short_name
                                            FROM
                                                `exam_files` 
                                                INNER JOIN exams ON exam_files.exam_id = exams.exam_id 
                                            WHERE
                                                exam_files.file_type = 'Demo' 
                                            AND 
                                                exam_files.exam_id = $exam_id 
                                            AND 
                                                exams.exam_id = $exam_id 
                                            AND 
                                                exams.certification_id = $cert_id 
                                            and 
                                                exams.vender_id = $vendor_id 
                                            ORDER by 
                                                exam_files.created_at 
                                            DESC LIMIT 0, 1";
                    
                    $downlad_count      = $this->db->query($demo_file_sql)->result();
                    $file               = "uploads/exam_dumps_demos/" . $downlad_count[0]->exam_file_name;
                    
                    if ($downlad_count[0]->exam_file_name){

                        if (file_exists($file)){
                            
                            $downlad_count[0]->vendor_name      = str_replace(" ", "_", $downlad_count[0]->vendor_name);
                            $downlad_count[0]->exam_code        = str_replace(" ", "_", $downlad_count[0]->exam_code);
                            $downlad_count[0]->exam_short_name  = str_replace(" ", "_", $downlad_count[0]->exam_short_name);
                            
                            $ext    = pathinfo($file, PATHINFO_EXTENSION);
                            $name   = $downlad_count[0]->vendor_name . "_" . $downlad_count[0]->exam_code . "_" . $downlad_count[0]->exam_short_name . "_" . "Demo." . $ext;
                            $data   = file_get_contents($file);
                            force_download($name, $data);
                            
                        }else{
                            
                            $this->session->set_flashdata('Download_limit_error', 'Demo File Not Avaialable. Contact to you Soon.');
                            redirect(base_url($exam_data[0]->exam_code . ".html"));
                            
                            
                        }
                        
                    }
                    
                }                
                
            }else{
                $this->session->set_flashdata('Download_limit_error', 'Your Downloading Limit has been Finished.');
                redirect(base_url($exam_data[0]->exam_code . ".html"));
            }
            
        }
        
        else{
            $agent = 'Unidentified User Agent';
        }
        
//        echo $agent . "<br>";
        
    }

    public function cart(){
        
        $this->load->library('cart');
        
        if ($this->input->post() == TRUE){
            
            $exam_id    = $this->input->post('exam_id');
            $exam_data  = $this->Mods->getIdByName($table_name = 'exams', $condition = 'exam_id', $exam_id);

            $cart_data  = $this->cart->contents();
            $exist      = array();
            
            if (!empty($cart_data)){
                
                foreach ($cart_data as $cart){
                    
                    if (in_array($exam_data[0]->exam_code, $cart['options'])){
                        $exist[] = "Item already Exists";
                    }
                    
                }
                
            }

//echo "<pre>";
//print_r(count($exist));
//die();
            
if (count($exist) == 0){
            
            $sql_subscription_plans = "select * from subscription_plans where status = 1 and subscription_duration = 3 order by id DESC LIMIT 0, 1";
            $subscription_plans     = $this->db->query($sql_subscription_plans)->result();

            $data = array(
                
                array(
                   'id'      => $exam_data[0]->exam_id,
                   'qty'     => 1,
                   'price'   => $exam_data[0]->exam_price + $subscription_plans[0]->price,
                   'name'    => $exam_data[0]->exam_name . ' - ' . $this->input->post('product_name'),
                   'options' => array(
                                    'exam_code'             => $exam_data[0]->exam_code, 
                                    'exam_short_name'       => $exam_data[0]->exam_short_name, 
                                    'shop_type'             => $this->input->post('shop_type'), 
                                    'subscription_plans'    => $subscription_plans[0]->id,
                                    'product_name'          => $this->input->post('product_name'),
                                ),
                ),
                
            );

            if ($this->cart->insert($data)){
                redirect(base_url('cart'));
            }        
            
        }else{
                redirect(base_url('cart'));
        
        }
        
    }
    
//$this->cart->insert($data);        
//echo $this->cart->total();
        
//echo "<pre>";
//print_r($this->cart->contents());

//print_r($this->input->post());
// $this->cart->destroy();

//die();

    
    
        $sql_subscription_plans = "select * from subscription_plans where status = 1";
        $subscription_plans     = $this->db->query($sql_subscription_plans)->result();
        
        $sql_countries = "select * from countries order by name asc";
        $countries     = $this->db->query($sql_countries)->result();
        
        $sql_payment_methods = "select * from payment_methods where status = 1 order by payment_method_name asc";
        $payment_methods     = $this->db->query($sql_payment_methods)->result();
        
        $seoContent = array(
            'seo_meta_title'         => "Shopping Cart | DumpsQuestions", 
            'seo_meta_keywords'      => "", 
            'seo_meta_description'   => ""
        );

        $this->data['seoContent']          = $seoContent;
        $this->data['subscription_plans']  = $subscription_plans;
        $this->data['countries']           = $countries;
        $this->data['payment_methods']     = $payment_methods;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/cart');
        $this->load->view('dumps-questions/footer/siteFooter');
        
    }

    public function updateItem(){
        
        if ($this->input->post() == TRUE){

            $post_data = $this->input->post();

            $i = 0;
            
            foreach ($post_data['subscription'] as $key => $cart_data){
                
                $exam_id            = $post_data['exam_id'][$i];
                $subscription_id    = $post_data['subscription'][$i];
                $row_id             = $post_data['cartRowId'][$i];
                
                $exam_data          = $this->Mods->getIdByName($table_name = 'exams', $condition = 'exam_id', $exam_id);
                
                $sql_subscription_plans = "select * from subscription_plans where status = 1 and id = $subscription_id order by id DESC LIMIT 0, 1";
                $subscription_plans     = $this->db->query($sql_subscription_plans)->result();
                
                $data = array(

                    array(
                        'rowid'   => $row_id,                    
                       'id'      => $exam_data[0]->exam_id,
                       'qty'     => 1,
                       'price'   => $exam_data[0]->exam_price + $subscription_plans[0]->price,
                       'name'    => $exam_data[0]->exam_name . ' - ' . $post_data['product_name'][$i],
                       'options' => array(
                                        'exam_code'             => $exam_data[0]->exam_code, 
                                        'exam_short_name'       => $exam_data[0]->exam_short_name, 
                                        'shop_type'             => $post_data['shop_type'][$i], 
                                        'subscription_plans'    => $subscription_plans[0]->id,
                                        'product_name'          => $post_data['product_name'][$i],
                                    ),
                    ),

                );

                $this->cart->update($data);                
                $i++;
                
            }
            
            redirect(base_url('cart'));
            
        }
        
    }
    
    public function removeItem(){
        
        $id = $this->uri->segment(2);

        $data = array(
                   'rowid' => $id,
                   'qty'   => 0
                );

        if ($this->cart->update($data)){
            redirect(base_url('cart'));
        }
        
    }

    public function validate_coupon_code(){
        
//        $_POST['coupon_code']   = 'Extra25';
//        $_POST['exam_id']       = '2788';
        
        $response           = array();
        
        if ($this->input->post('coupon_code') && $this->input->post('exam_id') == TRUE){

            $coupon_code   = $this->input->post('coupon_code');
            $sql           = "SELECT * FROM `vouchers` WHERE status = 1 and code = '$coupon_code' and expires_at >= NOW() ORDER BY id DESC LIMIT 0, 1";
            $vouchers_data = $this->db->query($sql)->result();

            if ($vouchers_data){
                
                $exams_id = explode(",", $this->input->post('exam_id'));
                
                if (empty($exams_id)){
                    $exams_id = array($this->input->post('exam_id'));
                }
                
                foreach ($this->cart->contents() as $cart_content){
                    
                    if(in_array($cart_content['id'], $exams_id)){
                        
                        $exam_data     = $this->Mods->getIdByName($table_name = 'exams', $condition = 'exam_id', $cart_content['id']);
                        $discount      = ($exam_data[0]->exam_price / 100) * $vouchers_data[0]->discount_percentage;
                        
                        $total_discount[]   = $discount;
                        $updated_price      = $exam_data[0]->exam_price - $discount;
                        
                    }
                    
                }
                
                $response['success']                = "Coupon Code Applied.";
                $response['total']                  = $this->cart->total() - array_sum($total_discount);
                $response['coupon_code']            = $vouchers_data[0]->code;
                $response['discount_percentage']    = $vouchers_data[0]->discount_percentage;
                $response['discount_amount']        = array_sum($total_discount);
                
            }else{
                $response['Error'] = "Invalid Coupon Code.";
            }
            
            echo json_encode($response);
            
            
        }
        
    }
    
    public function search(){

        if ($this->input->post('top-search-bar')){
            $search_content = $this->input->post('top-search-bar');
            
            $sql_vendors    = " select 
                                    vendor_name, vendor_image 
                                from 
                                    vendors 
                                where 
                                    vendor_name LIKE '%$search_content%' 
                                or 
                                    vendor_shortname LIKE '%$search_content%' 
                                or 
                                    vendor_title LIKE '%$search_content%' 
                                and 
                                    vendor_status = 1 ";
            
            $vendors        = $this->db->query($sql_vendors)->result();

            $sql_certifications = " SELECT 
                                        certification_name, 
                                        (select count(*) from exams where exams.certification_id in (certifications.certification_id)) as 'total_exams'
                                    FROM 
                                        certifications 
                                    where 
                                        certification_name LIKE '%$search_content%' 
                                    or 
                                        certification_shortname LIKE '%$search_content%' 
                                    or 
                                        certification_title LIKE '%$search_content%' 
                                    and 
                                        certification_status = 1";
            
            $certifications     = $this->db->query($sql_certifications)->result();

            $sql_exams = "  SELECT 
                                exam_code, exam_num_questions, exam_name 
                            FROM 
                                exams 
                            where 
                                exam_name LIKE '%$search_content%' 
                            or 
                                exam_code LIKE '%$search_content%' 
                            or 
                                exam_short_name LIKE '%$search_content%' 
                            and 
                                exam_status = 1";
            
            $exams = $this->db->query($sql_exams)->result();

            $seoContent = array(
                'seo_meta_title'         => "Search | Dumps-Questions", 
                'seo_meta_keywords'      => "", 
                'seo_meta_description'   => ""
            );

            $this->data['seoContent']     = $seoContent;
            $this->data['vendors']        = $vendors;
            $this->data['certifications'] = $certifications;
            $this->data['exams']          = $exams;
            
            $this->load->view('dumps-questions/header/siteHeader', $this->data);
            $this->load->view('dumps-questions/search');
            $this->load->view('dumps-questions/footer/siteFooter');
            
        }else{
            redirect(base_url('index.html'));
        }
        
    }

    public function ajax_process_orders() {
        
        $response   = array();
        
        $this->form_validation->set_rules("full_name", "Full Name", "trim|required|xss_clean", array(
                'required'      => '%s is Required field.',
             )
        );
        
        $this->form_validation->set_rules("email", "Email", "trim|required|valid_email|xss_clean", array(
                'required'      => '%s is Required field.',
                'valid_email'   => '%s must be valid. For example, johndoe@example.com'
             )
        );
        
        $this->form_validation->set_rules("street_address", "Street Address", "trim|required|xss_clean", array(
                'required'      => '%s is Required field.',
             )
        );
        
        $this->form_validation->set_rules("zip_code", "Zip", "trim|required|xss_clean", array(
                'required'      => '%s is Required field.',
             )
        );
        
        $this->form_validation->set_rules("city", "City", "trim|required|xss_clean", array(
                'required'      => '%s is Required field.',
             )
        );
        
        $this->form_validation->set_rules("state", "State", "trim|required|xss_clean", array(
                'required'      => '%s is Required field.',
             )
        );
        
        $this->form_validation->set_rules("country", "Country", "trim|required|xss_clean", array(
                'required'      => '%s is Required field.',
             )
        );
        
        $this->form_validation->set_rules("Payment_Option", "Payment Option", "trim|required|xss_clean", array(
                'required'      => '%s is Required field.',
             )
        );
        
        if ($this->form_validation->run() == FALSE) {
            
            $response['errors']['full_name']        = form_error('full_name', "<b class='text-danger'>", '</b>');
            $response['errors']['email']            = form_error('email', "<b class='text-danger'>", '</b>');
            $response['errors']['street_address']   = form_error('street_address', "<b class='text-danger'>", '</b>');
            $response['errors']['zip_code']         = form_error('zip_code', "<b class='text-danger'>", '</b>');
            $response['errors']['city']             = form_error('city', "<b class='text-danger'>", '</b>');
            $response['errors']['state']            = form_error('state', "<b class='text-danger'>", '</b>');
            $response['errors']['country']          = form_error('country', "<b class='text-danger'>", '</b>');
            $response['errors']['Payment_Option']   = form_error('Payment_Option', "<b class='text-danger'>", '</b>');
            
        } else {
            
            $this->load->model('Mods');
            $response['errors']['full_name']        = "";
            $response['errors']['email']            = "";
            $response['errors']['street_address']   = "";
            $response['errors']['zip_code']         = "";
            $response['errors']['city']             = "";
            $response['errors']['state']            = "";
            $response['errors']['country']          = "";
            $response['errors']['Payment_Option']   = "";

            $addressData = array(
                
                "first_name"        => $this->input->post('full_name'), 
                "email"             => $this->input->post('email'), 
                "street_address"    => $this->input->post('street_address'), 
                "zip_code"          => $this->input->post('zip_code'), 
                "city"              => $this->input->post('city'), 
                "state"             => $this->input->post('state'), 
                "country_id"        => $this->input->post('country'), 
                "contact_number"    => NULL, 
                "user_id"           => $_SESSION['userData']['user_id'], 
                "created_at"        => date("Y-m-d H:i:s"),
                
            );
            
            $addressInsert     = $this->Mods->single_insert('addresses', $addressData);                        
            
            if ($addressInsert){
                
                $_SESSION['address_ins_id'] = $addressInsert;
                $_SESSION['paymet_option']  = $this->input->post('Payment_Option');
                $response['success']        = TRUE;

                $payment_id = $this->input->post('Payment_Option');                
                
                $cancelURL  = base_url().'cancel';
                $notifyURL  = base_url().'verify_payment';
                $userID     = $_SESSION['userData']['user_id'];

                $testmode   = FALSE;
                $paypalurl  = $testmode ? 'https://www.sandbox.paypal.com/cgi-bin/webscr' : 'https://www.paypal.com/cgi-bin/webscr';        

                $data = array(
                                'cmd'           => '_cart',
                                'rm'            => '2',
                                'upload'        => '1',
                                'lc'		=> 'EN',
//                                'business' 	=> 'sb-8xbwx1488013@business.example.com',
                                'business' 	=> 'nihasohail2020@gmail.com',
                                'custom'        => "user_id=$userID, address_id=$addressInsert, payment_id=$payment_id",            
                                'cancel_return'	=> $cancelURL,
                                'notify_url'	=> $notifyURL,
                                'currency_code'	=> 'USD',
        //                        'return'        => $returnURL
                                'return'        => $notifyURL
                        );

                $exam_id = array();
                
                foreach ($this->cart->contents() as $cart_content){
                    $exam_id[] = $cart_content['id'];
                }

                $order_item_id  = implode(",", $exam_id);
                $sql_exams      = "select exam_id, exam_name, exam_code, exam_price from exams where exam_id in ($order_item_id) and exam_status = 1";
                $exams          = $this->db->query($sql_exams)->result();
                $inc            = 1;
                
                foreach ($exams as $exam){
                    
                    $data['item_number_' . $inc]  = $exam->exam_id;
                    $data['item_name_' . $inc]    = $exam->exam_name . " - " . $exam->exam_code;
                    $data['quantity_' . $inc]     = 1;
                    $data['amount_' . $inc]       = $exam->exam_price;
                    $inc++;
                    
                }
        
                $POSTURL = $paypalurl;
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                curl_setopt($ch, CURLOPT_URL, $POSTURL);
                curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; MSIE 5.01; Windows NT 5.0)');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

                    /*
                    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
                    curl_setopt($ch, CURLOPT_HEADER, 1);
                    */

                $result = curl_exec($ch);
                $result = str_replace("Found. Redirecting to ", " ", $result);
                $response['link']        = $result;
                
            }
            
        }
        
        echo json_encode($response);
        
    }        

//    public function pay(){
//        
//        $cancelURL  = base_url().'cancel';
//        $notifyURL  = base_url().'verify_payment';
//        $userID     = $_SESSION['userID'];
//        
//        $testmode   = true;
//        $paypalurl  = $testmode ? 'https://www.sandbox.paypal.com/cgi-bin/webscr' : 'https://www.paypal.com/cgi-bin/webscr';        
//
//        $data = array(
//                        'cmd'           => '_cart',
//                        'rm'            => '2',
//                        'upload'        => '1',
//                        'lc'		=> 'EN',
//                        'business' 	=> 'sb-8xbwx1488013@business.example.com',
//                        'custom'        => "user_id=1, address_id=2",            
//                        'cancel_return'	=> $cancelURL,
//                        'notify_url'	=> $notifyURL,
//                        'currency_code'	=> 'USD',
////                        'return'        => $returnURL
//                        'return'        => $notifyURL
//                );
//        
//                $exam_id = array();
//                
//                foreach ($this->cart->contents() as $cart_content){
//                    $exam_id[] = $cart_content['id'];
//                }
//
//                $order_item_id  = implode(",", $exam_id);
//                $sql_exams      = "select exam_id, exam_name, exam_code, exam_price from exams where exam_id in ($order_item_id) and exam_status = 1";
//                $exams          = $this->db->query($sql_exams)->result();
//                $inc            = 1;
//                
//                foreach ($exams as $exam){
//                    
//                    $data['item_number_' . $inc]  = $exam->exam_id;
//                    $data['item_name_' . $inc]    = $exam->exam_name . " - " . $exam->exam_code;
//                    $data['quantity_' . $inc]     = 1;
//                    $data['amount_' . $inc]       = $exam->exam_price;
//                    $inc++;
//                    
//                }
//
//                
//// Get method        
////        header('location:' . $paypalurl . '?' . http_build_query($data));
//        
////$POSTURL = 'https://www.sandbox.paypal.com/cgi-bin/webscr';
//
//// POST Method
//        
//        $POSTURL = $paypalurl;
//        $ch = curl_init();
//        curl_setopt($ch, CURLOPT_POST, 1);
//        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
//        curl_setopt($ch, CURLOPT_URL, $POSTURL);
//        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; MSIE 5.01; Windows NT 5.0)');
//        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//        
//        /*
//        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
//        curl_setopt($ch, CURLOPT_HEADER, 1);
//        */
//        
//        //curl_exec($ch);
//
//        $result = curl_exec($ch);
//        $result = str_replace("Found. Redirecting to ", " ", $result);
//        
//        echo $result;
//        
////        header('location:' . $result);        
//
//    }
     
    function cancel(){
        // Load payment failed view
        
//        echo "tranaction is cancel.";
        redirect(base_url('cart'));
//        $this->load->view('paypal/cancel');
    }
     
    function verify_payment(){
        
        // Paypal posts the transaction data
        $paypalInfo = $this->input->post();
        
        if(!empty($paypalInfo)){
            // Validate and get the ipn response
            $ipnCheck = $this->paypal_lib->validate_ipn($paypalInfo);

            // Check whether the transaction is valid
            if($ipnCheck){
                
                // Insert the transaction data in the database

                if ($paypalInfo['payment_status'] == "Completed"){
                
                $custom = $paypalInfo['custom'];
                $custom = explode(",",$custom);
                
                $user_id    = str_replace("user_id=", "", $custom[0]);
                $address_id = str_replace(" address_id=", "", $custom[1]);
                $payment_id = str_replace(" payment_id=", "", $custom[2]);
                
                $bussniess = $paypalInfo['business'];
                
                $payment_sql = "SELECT payment_method_id FROM `payment_methods` WHERE payment_method_name = '$payment_id' AND user_name = '$bussniess' and status = 1 ORDER by payment_method_id desc LIMIT 0, 1"; 
                $payment = $this->db->query($payment_sql)->result();

                $exam_id = array();
                
                if ($this->cart->contents()){
                    foreach ($this->cart->contents() as $cart_content){
                        $exam_id[] = $cart_content['id'];
                    }
                }else{
                    redirect(base_url('dashboard.html'));                    
                }

                $order_item_id  = implode(",", $exam_id);
                $sql_exams      = "select exam_id, exam_name, exam_code, exam_price from exams where exam_id in ($order_item_id) and exam_status = 1";
                $exams          = $this->db->query($sql_exams)->result();

                $order_grand_total_sql = "select SUM(exam_price) as 'order_grand_total' from exams where exam_id in ($order_item_id) and exam_status = 1";
                $order_grand_total     = $this->db->query($order_grand_total_sql)->result();

                if ($paypalInfo['payment_gross'] == $order_grand_total[0]->order_grand_total){

                    $payment_status_data = array(

                        "user_id"               => $_SESSION['userData']['user_id'], 
                        "payment_id"            => ($payment) ? $payment->payment_method_id : Null, 
                        "txn_id"                => $paypalInfo['txn_id'], 
                        "payer_email"           => $paypalInfo['payer_email'], 
                        "payer_id"              => $paypalInfo['payer_id'], 
                        "payer_status"          => $paypalInfo['payer_status'], 
                        "first_name"            => $paypalInfo['first_name'], 
                        "last_name"             => $paypalInfo['last_name'], 
                        "address_name"          => $paypalInfo['address_name'], 
                        "address_street"        => $paypalInfo['address_street'], 
                        "address_city"          => $paypalInfo['address_city'], 
                        "address_state"         => $paypalInfo['address_state'], 
                        "address_country_code"  => $paypalInfo['address_country_code'], 
                        "address_zip"           => $paypalInfo['address_zip'], 
                        "residence_country"     => $paypalInfo['residence_country'], 
                        "mc_currency"           => $paypalInfo['mc_currency'], 
                        "payment_fee"           => $paypalInfo['payment_fee'], 
                        "payment_gross"         => $paypalInfo['payment_gross'], 
                        "payment_status"        => $paypalInfo['payment_status'], 
                        "payment_type"          => $paypalInfo['payment_type'], 
                        "num_cart_items"        => $paypalInfo['num_cart_items'], 
                        "txn_type"              => $paypalInfo['txn_type'], 
                        "payment_date"          => $paypalInfo['payment_date'], 
                        "business"              => $paypalInfo['business'], 
                        "receiver_id"           => $paypalInfo['receiver_id'], 
                        "notify_version"        => $paypalInfo['notify_version'], 
                        "custom"                => $paypalInfo['custom'], 
                        "verify_sign"           => $paypalInfo['verify_sign'], 
                        "created_at"            => date("Y-m-d H:i:s"),                    

                    );

                    $payment_status_insert     = $this->Mods->single_insert("payment_response", $payment_status_data);                        

                    $order_no = "DUMP-PDF-" . mt_rand('098765', '123456');
                    
                    $order_data = array(

                            "customer_id" => $_SESSION['userData']['user_id'], 
                            "order_number" => $order_no,
                            "grand_total" => $order_grand_total[0]->order_grand_total, 
                            "order_status" => $paypalInfo['payment_status'],
                            "payment_status_id" => $payment_status_insert, 
                            "payment_type" => 'Paypal', 
                            "payment_id" => ($payment) ? $payment->payment_method_id : Null, 
                            "address_id" => $address_id, 
                            "ip_address" => $this->input->ip_address(), 
                            "subscription_id" => NULL, 
                            "created_at" => date("Y-m-d H:i:s"), 

                        );

                        $order_insert     = $this->Mods->single_insert("orders", $order_data);                        

                        if ($order_insert){
                            
                            foreach ($exams as $cart_content){
                                
                                $order_items_data = array(
                                    
                                    "order_id"      => $order_insert,
                                    "product_id"    => $cart_content->exam_id,
                                    "quantity"      => 1,
                                    "sub_total"     => $cart_content->exam_price,

                                );

                                $order_items_insert     = $this->Mods->single_insert("order_items", $order_items_data);                        
                                
                            }
                            
                        }

                        if ($this->cart->contents()){
                            foreach ($this->cart->contents() as $cart_content){
                                
                                $data = array(
                                    array(
                                       'rowid' => $cart_content['rowid'],
                                       'qty'     => 0,
                                    ),

                                );
                                $this->cart->update($data);                
                            }
                            
                            $orders = ($order_insert) ? $this->Mods->getIdByName($table_name = 'orders', $condition = 'order_id', $order_insert) : '';                                
                            $redirect_url = base_url("product_purchased/"). $orders[0]->order_number;
                            header('location:' . $redirect_url);                            
                        }
                        
                    }
                
                }   
            }
        }else{
            redirect(base_url());
        }
    }
    
    public function product_purchased(){
        
        $order_number   = $this->uri->segment(2);
        $user_id        = $_SESSION['userData']['user_id'];

//echo    $orders_sql     = "select orders.* , (SELECT count(order_items.order_id) FROM order_items where order_items.order_id in (orders.order_id)) as 'total_order_items' from orders where orders.customer_id = $user_id and orders.order_number = '$order_number'";

 $complete_orders_sql     = "SELECT DISTINCT
                                        (
                                        SELECT
                                            COUNT(order_items.product_id)
                                        FROM
                                            orders
                                        INNER JOIN order_items ON order_items.order_id = orders.order_id
                                        INNER JOIN exams ON exams.exam_id = order_items.product_id
                                        INNER JOIN exam_files ON exams.exam_id = exam_files.exam_id AND exam_files.exam_id = order_items.product_id
                                        WHERE
                                            orders.customer_id = $user_id AND orders.order_number = '$order_number' AND exams.exam_status = 1 AND exam_files.file_type = 'Complete' AND exam_files.created_at in 
                                                                        (SELECT max(exam_files.created_at) from exam_files WHERE exam_files.file_type = 'Complete' GROUP by exam_files.exam_id) 
                                        GROUP BY
                                            orders.order_number
                                    ) AS 'complete_files',
                                    order_items.product_id,
                                    exam_files.file_type,
                                    exam_files.exam_file_name,
                                    exam_files.created_at,
                                    orders.*
                                    FROM
                                        orders
                                    INNER JOIN order_items ON order_items.order_id = orders.order_id
                                    INNER JOIN exams ON exams.exam_id = order_items.product_id
                                    INNER JOIN exam_files ON exams.exam_id = exam_files.exam_id AND exam_files.exam_id = order_items.product_id
                                    WHERE
                                        orders.customer_id = $user_id AND orders.order_number = '$order_number' AND exams.exam_status = 1 AND exam_files.file_type = 'Complete' and orders.order_status = 'Completed'
                                    GROUP BY
                                        orders.order_number";
//
//$complete_orders_sql     = "SELECT DISTINCT
//                                orders.*,
//                                exams.exam_id,
//                                exam_files.exam_file_name,
//                                (
//                                SELECT
//                                    COUNT(order_items.order_id)
//                                FROM
//                                    order_items
//                                INNER JOIN exams ON exams.exam_id = order_items.product_id
//                                INNER JOIN exam_files ON exams.exam_id = exam_files.exam_id
//                                WHERE
//                                    order_items.order_id IN(orders.order_id) AND exam_files.file_type = 'Complete'
//                            ) AS 'total_order_items'
//                            FROM
//                                orders,
//                                order_items
//                            INNER JOIN exams ON exams.exam_id = order_items.product_id
//                            INNER JOIN exam_files ON exams.exam_id = exam_files.exam_id
//                            WHERE
//                                orders.customer_id = $user_id 
//                            AND 
//                                orders.order_number = '$order_number' 
//                            AND 
//                                exams.exam_status = 1 
//                            AND 
//                                exam_files.file_type = 'Complete'";

        $complete_orders  = $this->db->query($complete_orders_sql)->result(); 
        
//        $download_ondemand_orders_sql     = "SELECT DISTINCT
//                                    orders.*,
//                                    exams.exam_id,
//                                    (
//                                    SELECT
//                                        COUNT(exams.exam_id)
//                                    FROM
//                                        orders
//                                    INNER JOIN order_items ON orders.order_id = order_items.order_id
//                                    INNER JOIN exams ON exams.exam_id = order_items.product_id
//                                    WHERE
//                                        orders.customer_id = 39 AND orders.order_number = 'DUMP-PDF-26301' AND order_items.product_id NOT IN(
//                                        SELECT
//                                            exam_files.exam_id
//                                        FROM
//                                            exam_files
//                                        WHERE
//                                            exam_files.file_type = 'Complete'
//                                    )
//                                ) AS 'ondemand_order'
//                                FROM
//                                    orders
//                                INNER JOIN order_items ON orders.order_id = order_items.order_id
//                                INNER JOIN exams ON exams.exam_id = order_items.product_id
//                                WHERE
//                                    orders.customer_id = 39 AND orders.order_number = 'DUMP-PDF-26301' AND order_items.product_id NOT IN(
//                                    SELECT
//                                        exam_files.exam_id
//                                    FROM
//                                        exam_files
//                                    WHERE
//                                        exam_files.file_type = 'Complete'
//                                )";


        
    $ondemand_orders_sql     = "SELECT DISTINCT
    orders.*,
    exams.exam_id,
    (
    SELECT
        COUNT(exams.exam_id)
    FROM
        orders
    INNER JOIN order_items ON orders.order_id = order_items.order_id
    INNER JOIN exams ON exams.exam_id = order_items.product_id
    WHERE
        orders.customer_id = $user_id AND orders.order_number = '$order_number' AND order_items.product_id NOT IN(
        SELECT
            exam_files.exam_id
        FROM
            exam_files
        WHERE
            exam_files.file_type = 'Complete'
    )
) AS 'ondemand_order'
FROM
    orders
INNER JOIN order_items ON orders.order_id = order_items.order_id
INNER JOIN exams ON exams.exam_id = order_items.product_id
WHERE
    orders.customer_id = $user_id AND orders.order_number = '$order_number' AND order_items.product_id NOT IN(
    SELECT
        exam_files.exam_id
    FROM
        exam_files
    WHERE
        exam_files.file_type = 'Complete'
) and orders.order_status = 'Completed' GROUP by orders.order_number";

        $ondemand_orders  = $this->db->query($ondemand_orders_sql)->result(); 
        
        $this->data['complete_orders'] = $complete_orders;
        $this->data['ondemand_orders'] = $ondemand_orders;
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/user_panel/product_purchased');
        $this->load->view('dumps-questions/footer/siteFooter');
        
    }
    
    public function download_dumps(){
 
        $this->load->library('user_agent');
        $this->load->helper('download');
        $this->load->library('zip');

//        base64_decode("DUMP-PDF-26301");
        
//        die();

        if ($this->input->post('order_number')){
        
            $user_id = $_SESSION['userData']['user_id'];
            $order_number = $this->input->post('order_number');
            
        $complete_orders_sql     = "SELECT DISTINCT
                                        order_items.product_id,
                                        exam_files.file_type,
                                        exam_files.exam_file_name,
                                        exam_files.created_at,
                                        orders.*,
                                        (
                                        SELECT
                                            vendors.vendor_name
                                        FROM
                                            vendors
                                        WHERE
                                            vendors.vendor_id = exams.vender_id
                                    ) AS 'Vender_name',
                                    (
                                        SELECT
                                            certifications.certification_name
                                        FROM
                                            certifications
                                        WHERE
                                            certifications.certification_id = exams.certification_id
                                    ) AS 'certification_name',
                                    exams.*
                                    FROM
                                        orders
                                    INNER JOIN order_items ON order_items.order_id = orders.order_id
                                    INNER JOIN exams ON exams.exam_id = order_items.product_id
                                    INNER JOIN exam_files ON exams.exam_id = exam_files.exam_id AND exam_files.exam_id = order_items.product_id
                                    WHERE
                                        orders.customer_id = $user_id AND orders.order_number = '$order_number' AND exams.exam_status = 1 AND exam_files.file_type = 'Complete' AND exam_files.created_at IN(
                                        SELECT
                                            MAX(exam_files.created_at)
                                        FROM
                                            exam_files
                                        WHERE
                                            exam_files.file_type = 'Complete'
                                        GROUP BY
                                            exam_files.exam_id
                                    )
                                    ORDER BY
                                        exam_files.created_at
                                    DESC
                                        ";
        
        $download  = $this->db->query($complete_orders_sql)->result(); 
        
        if ($download){
            
            foreach ($download as $dumps_files){

                $file      = "uploads/exam_dumps/" . $dumps_files->exam_file_name;        
                
                $vender_name = str_replace(" ", "-", $dumps_files->Vender_name);
                $certification_name = str_replace(" ", "-",  $dumps_files->certification_name);
                $exam_name = str_replace(" ", "-", $dumps_files->exam_name);
                $exam_code = str_replace(" ", "-", $dumps_files->exam_code);
                
                $ext    = pathinfo($file, PATHINFO_EXTENSION);
                
                $new_path  = "$vender_name/$certification_name/$exam_code/" . $exam_name . "-" . $exam_code . "." . $ext;        
                $this->zip->read_file($file, $new_path);

            }
            
        }
            $this->zip->download($download[0]->order_number . date('Y-m-d-H:i:s') .".zip");
        }else{
            redirect(base_url('login.html'));
        }   
    }

    public function purchase_history(){
        
        $this->load->view('dumps-questions/header/siteHeader', $this->data);
        $this->load->view('dumps-questions/user_panel/order_history');
        $this->load->view('dumps-questions/footer/siteFooter');
        
    }

    public function adminLoadPurchaseHistory(){
        
       $aColumns = array("orders.order_id", "orders.customer_id", "orders.order_number", "orders.grand_total", "orders.order_status", "orders.payment_status_id", "orders.payment_type", "orders.payment_id", "orders.address_id", "orders.ip_address", "orders.subscription_id", "orders.created_at");

        $aColumns_for_sorting   = array("orders.order_id", "orders.customer_id", "orders.order_number", "orders.grand_total", "orders.order_status", "orders.payment_status_id", "orders.payment_type", "orders.payment_id", "orders.address_id", "orders.ip_address", "orders.subscription_id", "orders.created_at");
        
        $aColumns_for_loop      = array("order_number", "grand_total", "order_status", "payment_type", "created_at",);

        /* Indexed column (used for fast and accurate table cardinality) */
        
        $sIndexColumn = "order_id";

        /* DB table to use */
        
        $sTable = "orders";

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
            $user_id = $_SESSION['userData']['user_id'];
            $sWhere .= " AND orders.customer_id = $user_id";
            
        } else {
            $user_id = $_SESSION['userData']['user_id'];
            $sWhere .= "where orders.customer_id = $user_id";            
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
 
        $joins = " INNER JOIN order_items ON order_items.order_id = orders.order_id ";

        
        $sQuery = "SELECT DISTINCT SQL_CALC_FOUND_ROWS " . implode(", ", array_filter($aColumns)) .
                " FROM " . $sTable . $joins. ' ' . $sWhere . ' ' . $sOrder . ' ' . $sLimit;


        $rResult = $this->db->query($sQuery)->result_array();
        
        /* Data set length after filtering */
        $sQuery = "
		SELECT FOUND_ROWS() as total_found
	";

        $aResultFilterTotal = $this->db->query($sQuery)->result_array();

        
       // print_r($aResultFilterTotal);
       // die();
        
        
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
                $row[] = $x;
                        
            for ($i = 0; $i < count($aColumns_for_loop); $i++) {

                if ($aColumns_for_loop[$i] != '') {
                    $row[] = $aRow[$aColumns_for_loop[$i]];
                }
            }
            
            $view = '<a title="View Lead" style="padding: 5px 5px 5px 5px; width: 80%" href="' . base_url('product_purchased/') . $aRow['order_number'] . '" type="button" class="btn btn-primary" >view</a>';
            $row[] = $view;

            
            $output['aaData'][] = $row;
            $x++;
        }
        
        echo json_encode($output);
         
    }


// Call back Functions
    
    public function userEmailIsUnique($actionName){

        $sql    = "SELECT email FROM `users` WHERE email = '$actionName' AND userType = 2";
        $query  = $this->db->query($sql)->result();
        if($query[0]->email){
            return false;
        }else{
            return true;
        }
        
    }
    
    public function EdituserEmailIsUnique($actionName){

        $sql    = "SELECT email FROM `users` WHERE email = '$actionName' AND userType = 2 and id not in (" . $_SESSION['userData']['user_id'] . ")";
        $query  = $this->db->query($sql)->result();
        if(!empty($query)){
            return false;
        }else{
            return true;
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

//    public function emailIsUnique($email){
//            
//        $this->db->where_not_in('id', base64_decode($this->input->post('userID')));
//        $this->db->where('email',$email);
//        if($this->db->count_all_results('users') > 0){
//            return false;
//        }else{
//            return true;
//        }
//        
//    }
    
    
}

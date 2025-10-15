<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class ConsumerInjuryClaims extends CI_Controller{

    public $data = array();

    public function __construct() {
        
        parent::__construct();
        
        $this->check_user_login();
        
        $this->load->model('InjuryClaimsNetwork');
        $this->load->model('Mods');
        $this->load->library('cart');
        $this->load->library('Paypal_lib');
        $settingsData               = $this->InjuryClaimsNetwork->getAllSettings();
        $this->data['site_settings']        = $settingsData;
        
        $siteMenu                       = $this->InjuryClaimsNetwork->getSiteMenu();
        $this->data['siteMenus']        = ($siteMenu) ? json_decode($siteMenu[0]->menu_items, TRUE) : '';
        
        $siteFootermenu                 = $this->InjuryClaimsNetwork->getSiteFooterMenu();
        
        $this->data['footer_menu_legal']   = ($siteFootermenu) ? json_decode($siteFootermenu[0]->menu_items, TRUE) : '';
        $this->data['footer_menu_popular_pages']   = ($siteFootermenu) ? json_decode($siteFootermenu[1]->menu_items, TRUE) : '';
        $this->data['footer_menu_formation_packages']   = ($siteFootermenu) ? json_decode($siteFootermenu[2]->menu_items, TRUE) : '';
        
        $this->data['data'] = array();
        
    }
    
    public function _remap($method){
 
        $actionName                     = ($this->uri->segment(1)) ? $this->uri->segment(1) : 'index';
        
        $checkValidPostName             = $this->InjuryClaimsNetwork->checkValidPostName($actionName); 
        $checkValidPageName             = empty($checkValidPostName) ? $this->InjuryClaimsNetwork->checkValidPageName($actionName) : '';
        $checkValidCategoryName         = empty($checkValidPostName && $checkValidPageName) ? $this->InjuryClaimsNetwork->checkValidCategoryName($actionName) : "";
        $checkValidSubCategoryName      = empty($checkValidPostName && $checkValidPageName && $checkValidCategoryName) ? $this->InjuryClaimsNetwork->checkValidSubCategoryName($actionName) : "";
        $checkValidPackageName          = empty($checkValidPostName && $checkValidPageName && $checkValidCategoryName && $checkValidSubCategoryName) ? $this->InjuryClaimsNetwork->checkValidPackageName($actionName) : "";
        $checkValidServiceName          = empty($checkValidPostName && $checkValidPageName && $checkValidCategoryName && $checkValidSubCategoryName && $checkValidPackageName) ? $this->InjuryClaimsNetwork->checkValidServiceName($actionName) : "";
        
        if ($checkValidPostName){
            $method = "single_Post";        
        }
        
        elseif($checkValidPageName){
            $method = "single_Page";            
        }
        
        elseif($checkValidCategoryName){
            $method = "single_Category";            
        }
        
        elseif($checkValidSubCategoryName){
            $method = "single_SubCategory";            
        }
        
        elseif($checkValidPackageName){
            $method = "single_Package";            
        }
        
        elseif($checkValidServiceName){
            $method = "single_Service";            
        }
        
        else{
            $method = str_replace("-", "_", $actionName);
        }
        
        if ($method == "single_Post"){
            $this->Posts();
        }
        
        elseif($method == "single_Page"){
            $this->Pages();            
        }
        
        elseif($method == "single_Category"){
            $this->Categories();            
        }
        
        elseif($method == "single_SubCategory"){
            $this->SubCategories();            
        }
        
        elseif($method == "single_Package"){
            $this->packages();            
        }
        
        elseif($method == "single_Service"){
            $this->services();            
        }
        else{

            if(method_exists($this, $method)){
                $this->$method();
            }else{
                show_error('404 Page not Found. <br><br> <a href="' . base_url('home') . '">Click Here to Visit Home Page</a>'); 
            }            
            
        }
        
    }        
    
    public function index(){
        
        $actionName                     = 'home';
        $checkValidPostName             = $this->InjuryClaimsNetwork->checkValidPageName($actionName); 
        $this->data['data']             = ($checkValidPostName) ? $checkValidPostName[0] : '';        
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
//        $this->load->view('consumerinjuryclaims/index');
        $this->load->view('consumerinjuryclaims/footer');
        
    }

    Public function company_name_availability(){
        
        $search_name   = trim(strtoupper($this->input->post('name')));
        $url            = "https://find-and-update.company-information.service.gov.uk/company-name-availability?q=" . urlencode($search_name);
        $content        = file_get_contents($url);
        $doc            = new DOMDocument();
        @$doc->loadHTML(@$content);
        $liList         = $doc->getElementsByTagName('h3');
        $liValues       = array();

        if ($liList->length > 0){

            foreach ($liList as $li) {
                $total = str_replace("matches","",trim($li->nodeValue));
                $total = str_replace("found","",trim($total));
                $total = str_replace(" ","",trim($total));
                $total = trim($li->nodeValue);
                $company_name = trim($li->nodeValue);
                $remove_limited_from_company_name = str_replace("LIMITED","",$company_name);
                $remove_limited_from_company_name = str_replace("LTD","",$remove_limited_from_company_name);
                $liValues = trim($remove_limited_from_company_name);
            }
            
        }
        
        
        if ($search_name == $liValues){
            $result['error_msg'] = "Sorry, this name is not available for registration.";
        }else{
            $result['success_msg'] = "Congratulations, the name above is available to register!.";
        }
        
        $this->data['name']     = $search_name;
        $this->data['result']   = $result;
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/checkName');
        $this->load->view('consumerinjuryclaims/footer');
    
    }

    public function compare_packages(){
        
        $sql_compare_packages = "select * from packages_comparison";
        $results              = $this->db->query($sql_compare_packages)->result(); 
        
        $sql_packages         = "SELECT package_name, package_slug, package_price FROM `packages`";
        $package_results      = $this->db->query($sql_packages)->result(); 
        
        $this->data['results']          = $results;        
        $this->data['package_results']  = $package_results;        
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/compare_packages');
        $this->load->view('consumerinjuryclaims/footer');        
        
    }
    
    Public function name_check_digital(){
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/name_check_digital');
        $this->load->view('consumerinjuryclaims/footer');                
        
    }
    
    public function name_check_print(){

        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/name_check_print');
        $this->load->view('consumerinjuryclaims/footer');                
        
    }
    
    public function name_check_privacy(){

        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/name_check_privacy');
        $this->load->view('consumerinjuryclaims/footer');                
        
    }
    
    public function name_check_fully(){
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/name_check_fully');
        $this->load->view('consumerinjuryclaims/footer');                
    }
    
    public function name_check_international(){

        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/name_check_international');
        $this->load->view('consumerinjuryclaims/footer');                
        
    }
    
    public function Pages(){
       
        $actionName                     = $this->uri->segment(1);
        $checkValidPostName             = $this->InjuryClaimsNetwork->checkValidPageName($actionName); 
        $this->data['data']             = ($checkValidPostName) ? $checkValidPostName[0] : '';        
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/pages');
        $this->load->view('consumerinjuryclaims/footer');
        
    }
    
    public function Posts(){

        $actionName                     = $this->uri->segment(1);
        $checkValidPostName             = $this->InjuryClaimsNetwork->checkValidPostName($actionName); 
        $this->data['data']             = ($checkValidPostName) ? $checkValidPostName[0] : '';
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/posts');
        $this->load->view('consumerinjuryclaims/footer');
        
    }
    
    public function Categories(){

        $actionName                     = $this->uri->segment(1);
        $checkValidPostName             = $this->InjuryClaimsNetwork->checkValidCategoryName($actionName); 
        $this->data['data']             = ($checkValidPostName) ? $checkValidPostName[0]: '';
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/Categories');
        $this->load->view('consumerinjuryclaims/footer');
        
    }
    
    public function SubCategories(){

        $actionName                     = $this->uri->segment(1);
        $checkValidPostName             = $this->InjuryClaimsNetwork->checkValidSubCategoryName($actionName); 
        $this->data['data']             = ($checkValidPostName) ? $checkValidPostName[0] : '';
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/subCategories');
        $this->load->view('consumerinjuryclaims/footer');
        
    }
    
    public function packages(){
        
        $actionName                     = $this->uri->segment(1);
        $checkValidPostName             = $this->InjuryClaimsNetwork->checkValidPackageName($actionName); 
        $this->data['data']             = ($checkValidPostName) ? $checkValidPostName[0] : '';
        
        $sql_faq = "SELECT * FROM `posts` WHERE Post_display_on_package = " . $checkValidPostName[0]->package_id;
        $result_faq = $this->db->query($sql_faq)->result();
        $this->data['result_faq'] = $result_faq;
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/packages');
        $this->load->view('consumerinjuryclaims/footer');        
        
    }

    public function services(){

        $actionName                     = $this->uri->segment(1);
        $checkValidPostName             = $this->InjuryClaimsNetwork->checkValidServiceName($actionName); 
        $this->data['data']             = ($checkValidPostName) ? $checkValidPostName[0] : '';
        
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
        
        $sql_financial_services         = "select 
                                                services.*, 
                                                (select categories.category_name from categories where category_id = services.category_id) as 'category', 
                                                (select sub_categories.sub_category_name from sub_categories where sub_category_id = services.sub_category_id) as 'sub_category' 
                                            from 
                                                services where category_id in (14) 
                                            and 
                                                sub_category_id in (148)";
        
        $additional_services            = $this->db->query($sql_additional_services)->result();        
        $financial_services             = $this->db->query($sql_financial_services)->result();

        $this->data['additional_services'] = $additional_services;
        $this->data['financial_services'] = $financial_services;
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/services');
        $this->load->view('consumerinjuryclaims/footer');        
        
    }

    public function register(){

        $additional_services    = $this->InjuryClaimsNetwork->getAllAdditionalServices();
        $financial_services     = $this->InjuryClaimsNetwork->getAllFinancialServices(); 
        $countries              = $this->InjuryClaimsNetwork->getAllCountries(); 

        $this->data['additional_services']  = $additional_services;
        $this->data['financial_services']   = $financial_services;
        $this->data['countries']            = $countries;
        
        if ($this->form_validation->run('register_client') == FALSE) {
            
            $this->load->view('consumerinjuryclaims/header', $this->data);        
            $this->load->view('consumerinjuryclaims/register');
            $this->load->view('consumerinjuryclaims/footer');                        
            
        }else{
            
            $data = array(
                        'organisation'      => $this->input->post('Organisation'),
                        'title'             => $this->input->post('title'), 
                        'firstName'         => $this->input->post('Firstname'),
                        'lastName'          => $this->input->post('Lastname'),
                        'email'             => $this->input->post('Email'),
                        'phoneNumber'       => $this->input->post('Phone'),
                        'address'           => $this->input->post('NameNumber'),
                        'street'            => $this->input->post('Street'),
                        'locality'          => $this->input->post('Locality'),
                        'city'              => $this->input->post('Town'),
                        'county'            => $this->input->post('County'),
                        'postCode'          => $this->input->post('PostCode'),
                        'country'           => $this->input->post('Country'),
                        'userName'          => $this->input->post('Username'),
                        'password'          => $this->input->post('Password'),
                        'passwordHash'      => password_hash($this->input->post('Password'), PASSWORD_DEFAULT),
                        'userType'          => 2,
                        'is_active'         => 0,
                        'actCode'           => sha1(md5(rand(10, 50))),
                        'join_our_news_letter'              => ($this->input->post('newsletter')) ? 'Yes' : 'No',
                        'updates_on_products_and_services'  => ($this->input->post('remarketing')) ? 'Yes' : 'No',
                        'created_at'                        => date('Y-m-d H:i:s'),
                        'dateRegistered'                    => date('Y-m-d H:i:s'),
                        'agree_to_our_terms_and_conditions_and_privacy_policy' => ($this->input->post('terms')) ? 'Yes' : 'No',
            );

            $user_creation = $this->Mods->single_insert('users', $data);

            if ($user_creation) {
                
                $this->SendActivationCode($userID = $user_creation);
                $this->session->set_flashdata('Success_registration', 'Thank You! You are successfuly Registered With Register My Company. Account Activation mail sent to your email account. Please check in your mail account (Inbox / Spam / junk). Please Verify your account ');
                $link = base_url('register');
                header("location: $link");
                
            }
            
        }
        
    }
    
    public function SendActivationCode($userID = '', $met = "", $content = '') {

        $id = $userID;
        $this->load->model('Mods');
        $data = $this->Mods->getActCodeWithID($id);
        
        if(empty($data)){
            return FALSE;
        }
        
        $createActcode      = ($data) ? $id . $data->actCode : FALSE;
        $encrypted_string   = $id . openssl_encrypt($createActcode,"AES-128-ECB",$createActcode);
        
        if ($content){
            $action = "payment_gateway";
            $encrypted_string   = base64_encode($encrypted_string) . "?content=$content&act=reset_password" ;
        }else{
            $encrypted_string   = base64_encode($encrypted_string);
            $action = "accountVerification";            
        }

//echo base_url( $action . '/') . $encrypted_string;
//
//die(); 

//        $decrypted_string = openssl_decrypt($encrypted_string,"AES-128-ECB",$createActcode);       

        //Server settings

        $this->mailer->SMTPDebug        = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $this->mailer->SMTPDebug        = 0;
        $this->mailer->isSMTP();                                            // Send using SMTP
        $this->mailer->Host             = 'smtp.gmail.com';                    // Set the SMTP server to send through
                    // Set the SMTP server to send through
        $this->mailer->SMTPAuth         = true;                                   // Enable SMTP authentication
        $this->mailer->Username         = 'diallermate46@gmail.com';                     // SMTP username
        $this->mailer->Password         = 'qw21qw21@';                               // SMTP password
        $this->mailer->SMTPSecure       = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted
        $this->mailer->Port             = 587;                                    // TCP port to connect to

        //Recipients

        $this->mailer->setFrom('support@register-my-company.co.uk', 'Register My Company Team');
        
        $this->mailer->addAddress($data->email, $data->FullName);     // Add a recipient
        //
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
                    <p>Thanks for signing up for Register My Company! Were excited to have you as an early user.</p>
                    <!-- Action -->
                    <table class="body-action" align="center" width="100%" cellpadding="0" cellspacing="0">
                      <tr>
                        <td align="center">
                          <div>
                            <a style="color: white" href="' . base_url( $action . '/') . $encrypted_string . '" class="button button--blue">Verify Account</a>
                          </div>
                        </td>
                      </tr>
                    </table>
                    <p>Thank You,<br>Register My Company</p>
                    <!-- Sub copy -->
                    <table class="body-sub">
                      <tr>
                        <td>
                          <p class="sub">If you are having trouble clicking the button, copy and paste the URL below into your web browser.
                          </p>
                          <p class="sub"><a href="' . base_url($action . '/') . $encrypted_string . '">' . base_url($action . '/') . $encrypted_string . '</a></p>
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
                    <p>Thanks for Choosing Register My Company! Were excited to have you as an early user.</p>
                    <!-- Action -->
                    <table class="body-action" align="center" width="100%" cellpadding="0" cellspacing="0">
                      <tr>
                        <td align="center">
                          <div>
                            <a style="color: white" href="' . base_url($action . '/') . $encrypted_string . '" class="button button--blue">Reset Account Password</a>
                          </div>
                        </td>
                      </tr>
                    </table>
                    <p>Thank You,<br>Register My Company</p>
                    <!-- Sub copy -->
                    <table class="body-sub">
                      <tr>
                        <td>
                          <p class="sub">If you are having trouble clicking the button, copy and paste the URL below into your web browser.
                          </p>
                          <p class="sub"><a href="' . base_url($action . '/') . $encrypted_string . '">' . base_url($action . '/') . $encrypted_string . '</a></p>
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
                <a class="email-masthead_name"><b>Register My Company</b></a>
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
                        Register My Company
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
        
        $this->data[$variable_name]    = $response;
        $this->data['user_id']         = $user_id;
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/account_verification');
        $this->load->view('consumerinjuryclaims/footer');                        
        
    }

    public function accountVerification(){
        
        $this->load->model('Mods');
        
        $subject            = $_SERVER['REQUEST_URI'];
        $replace            = '';
        $search             = ($_SERVER['SERVER_NAME'] !== "dumps-questions.com") ? '/YourCompanyFormations/accountVerification/' : '/accountVerification/';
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
                            'actCode' => null,
                        );
            
            $update = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $userID), $id = $userID, $data = $dataActive);
            
        }

            $sql_ist     = ($userID) ? "SELECT * FROM `users` WHERE userType = 2 AND is_active = 1 AND (actCode IS NULL OR actCode = '') AND id = $userID AND (password IS not NULL OR password != '') AND (passwordHash IS not NULL or passwordHash != '')" : '';

            $checkist    = ($sql_ist) ? $this->db->query($sql_ist)->result() : '';
        
            if ($checkist){
                $success = isset($update) ? 'Your Email / Account Has Been Verified.' : '';
            }else{

            $sql            = ($userID) ? "SELECT * FROM `users` WHERE userType = 2 AND is_active = 1 AND (actCode IS NULL OR actCode = '') AND id = $userID AND (PASSWORD IS NULL OR PASSWORD = '') AND (passwordHash IS NULL OR passwordHash = '')" : '';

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
    
    public function forgotPassword(){

        $this->form_validation->set_rules("loginEmail", "Email", "trim|required|xss_clean");
        
        if ($this->form_validation->run() == FALSE) {

            $this->load->view('consumerinjuryclaims/header', $this->data);        
            $this->load->view('consumerinjuryclaims/forgot_password');
            $this->load->view('consumerinjuryclaims/footer');        
            
        }else{
            
            $email          = $this->input->post('loginEmail');
            $sql_check_user = "SELECT * FROM `users` WHERE email = '$email' or userName = '$email' and userType = 2";
            $check_user     = $this->db->query($sql_check_user)->result();
            
            if ($check_user){
//                
                $user_data = array(
//                    
                    "password"          => NULL,
                    "passwordHash"      => NULL,
                    "is_active"         => 0,
                    "actCode"           => sha1(md5(rand(10, 50))),
                    "updated_at"        => date('Y-m-d H:i:s'),
//                    
                );
//
                $updateUser = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $check_user[0]->id), $userId = $check_user[0]->id, $data = $user_data);            
//
                if ($updateUser){
//                    
                    $this->SendActivationCode($userID = $check_user[0]->id, $met = "reset_Password");
                    $this->session->set_flashdata('Success', 'Thank You! Reset Password Account Activation mail sent to your email account. Please check in your mail account (Inbox / Spam / junk). Please check your mail after 5 min. ');
                    $link = base_url('forgotPassword');
                    header("location: $link");                    
                    
                }
                
            }else{
                $this->session->set_flashdata('User_error', '<i class="fa fa-exclamation-triangle" aria-hidden="true"></i><b> Warning!</b><br>User Not Exists in our System! Against This <b>' . $email . "</b> email. Please Register with new user. <a href='". base_url('register.html')."'> Click Here For Registration. </a> <br> <b>Thank You!</b>");
                redirect(base_url('forgotPassword'));
            }
            
        }        
        
    }

    public function resetPassword(){

        $this->load->model('Mods');
        
        $password       = $this->input->post('Password');
        $re_password    = $this->input->post('rePassword');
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
                    redirect(base_url('login'));
                    
                }
                
            }else{
                
                    $resetPassword = 'Account IS Activated. Please Set Your Account Password.';
                    $this->session->set_flashdata('password_set_error', 'Password Not Match. Please Enter the password Again.');
                    $this->verification_template($variable_name = 'resetPassword', $response = $resetPassword, $user_id = $user_id);
                
            }
            
        }else{
            $this->session->set_flashdata('password_set_error', 'Password and Re Password is required Field.');            
        }
        
    }    

    public function login(){
        
        $this->form_validation->set_rules("username", "Username", "trim|required|xss_clean");        
        $this->form_validation->set_rules("password", "Password", "trim|required|xss_clean");        
        
        if ($this->form_validation->run() == FALSE) {
            
            $this->load->view('consumerinjuryclaims/header', $this->data);        
            $this->load->view('consumerinjuryclaims/login');
            $this->load->view('consumerinjuryclaims/footer');                
            
        }else{

            $this->load->model('Mods');
            
            $email      = $this->db->escape($this->input->post('username'));
            $password   = $this->input->post('password');
            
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
                                users.email = $email or users.userName = $email
                            and 
                                users.userType = 2 "; 
        
            $data      = $this->db->query($sql)->result();
            
            if (isset($data[0])) {
                
                if ($data[0]->is_active == 0) {

                    $this->session->set_flashdata('error', 'User is Not Active. Check Your Email. Active Your user and Try Login again.');
                    
                    $this->load->view('consumerinjuryclaims/header', $this->data);        
                    $this->load->view('consumerinjuryclaims/login');
                    $this->load->view('consumerinjuryclaims/footer');                
                                
                }
                
                if (password_verify($password, $data[0]->passwordHash)) {
                
                    $sess_data = array(
                        'user_id' => $data[0]->id,
                        'email' => $data[0]->email,
                        'userType' => $data[0]->userType,
                        'is_active' => $data[0]->is_active,
                    );
                    
                    $this->session->set_userdata('userData', $sess_data);
                    redirect(base_url('dashboard'));
                    
                }else {

                    $this->session->set_flashdata('error', 'Invalid password.');

                    $this->load->view('consumerinjuryclaims/header', $this->data);        
                    $this->load->view('consumerinjuryclaims/login');
                    $this->load->view('consumerinjuryclaims/footer');                

                }
                
            } else {

                $this->session->set_flashdata('error', 'User Not Found! Contact to Admin.');
                
                $this->load->view('consumerinjuryclaims/header', $this->data);        
                $this->load->view('consumerinjuryclaims/login');
                $this->load->view('consumerinjuryclaims/footer');                
                
            }
            
        }
        
    }

    public function logout() {

        if ($this->session->userdata('userData')) {
            $this->session->unset_userdata('userData');
                redirect(base_url('login'));
        }else{
            redirect(base_url('index'));
        }
        
    }    
    
    public function check_user_login() {
        
// Admin hook

            if ($this->uri->segment(1) == 'accountVerification') {
                
            }else {

// Before Login                
                
                if (!$this->session->userdata('userData') && $this->uri->segment(1) == "dashboard") {
                    redirect(base_url('login'));
                }

// After Login                
               
                if ($this->session->userdata('userData') && $this->uri->segment(1) == "login") {
                    redirect(base_url('dashboard'));
                }
                
                if ($this->session->userdata('userData') && $this->uri->segment(1) == "register") {
                    redirect(base_url('dashboard'));
                }
                
                if ($this->session->userdata('userData') && $this->uri->segment(1) == "forgotPassword") {
                    redirect(base_url('dashboard'));
                }
                
            }

        // Navigation Active Links by Page.
        
    }        
    
    public function dashboard(){
        echo "this is dashboard";
    }
    
    public function buy(){

        $result                     = ""; 
        $result_address_services    = ""; 
        $result_call_and_tel_num    = ""; 
        $result_additional_services = "";
        
        if ($this->input->post('package') == "digital"){
            
            $sql        = "SELECT 
                                    packages.package_id, 
                                    packages.user_id, 
                                    packages.company_id, 
                                    packages.category_id, 
                                    packages.sub_category_id, 
                                    packages.package_name, 
                                    packages.package_slug, 
                                    packages.package_price,
                                    packages.package_vat,
                                    package_items.item_name, 
                                    package_items.item_quantity 
                                FROM 
                                    `packages` 
                                INNER JOIN 
                                    package_items ON package_items.package_id = packages.package_id 
                                WHERE 
                                    packages.package_id = 4";
            
            $result     = $this->db->query($sql)->result();

            $sql_address_services           = "SELECT * FROM `services` WHERE category_id = 14 AND sub_category_id = 147 ";
            $result_address_services        = $this->db->query($sql_address_services)->result();

            $sql_call_and_tel_num           = "SELECT * from services WHERE category_id = 14 and sub_category_id = 150";
            $result_call_and_tel_num        = $this->db->query($sql_call_and_tel_num)->result();

            $sql_additional_services        = "SELECT * from services WHERE category_id = 14 and sub_category_id = 149 and service_id in (10, 17, 23, 24, 25) ORDER by service_price ASC";
            $result_additional_services     = $this->db->query($sql_additional_services)->result();        
            
        }

        if ($this->input->post('package') == "digital and print"){
            
            $sql        = "SELECT 
                                    packages.package_id, 
                                    packages.user_id, 
                                    packages.company_id, 
                                    packages.category_id, 
                                    packages.sub_category_id, 
                                    packages.package_name, 
                                    packages.package_slug, 
                                    packages.package_vat,
                                    packages.package_price,
                                    package_items.item_name, 
                                    package_items.item_quantity 
                                FROM 
                                    `packages` 
                                INNER JOIN 
                                    package_items ON package_items.package_id = packages.package_id 
                                WHERE 
                                    packages.package_id = 5";
            
            $result      = $this->db->query($sql)->result();

            $sql_address_services           = "SELECT * FROM `services` WHERE category_id = 14 AND sub_category_id = 147 ";
            $result_address_services        = $this->db->query($sql_address_services)->result();

            $sql_call_and_tel_num           = "SELECT * from services WHERE category_id = 14 and sub_category_id = 150";
            $result_call_and_tel_num        = $this->db->query($sql_call_and_tel_num)->result();

            $sql_additional_services        = "SELECT * from services WHERE category_id = 14 and sub_category_id = 149 and service_id in (10, 17, 23, 24, 25) ORDER by service_price ASC";
            $result_additional_services     = $this->db->query($sql_additional_services)->result();        
            
        }
        
        if ($this->input->post('package') == "privacy"){        
            
            $sql        = "SELECT 
                                    packages.package_id, 
                                    packages.user_id, 
                                    packages.company_id, 
                                    packages.category_id, 
                                    packages.sub_category_id, 
                                    packages.package_name, 
                                    packages.package_slug, 
                                    packages.package_vat,
                                    packages.package_price,
                                    package_items.item_name, 
                                    package_items.item_quantity 
                                FROM 
                                    `packages` 
                                INNER JOIN 
                                    package_items ON package_items.package_id = packages.package_id 
                                WHERE 
                                    packages.package_id = 6";

            $result     = $this->db->query($sql)->result();

            $sql_call_and_tel_num           = "SELECT * from services WHERE category_id = 14 and sub_category_id = 150";
            $result_call_and_tel_num        = $this->db->query($sql_call_and_tel_num)->result();

            $sql_additional_services        = "SELECT * from services WHERE category_id = 14 and sub_category_id = 149 and service_id in (10, 17, 23, 24, 25) ORDER by service_price ASC";
            $result_additional_services     = $this->db->query($sql_additional_services)->result();        

            
        }
        
        if ($this->input->post('package') == "fully inclusive"){                
            
            $sql               = "SELECT 
                                    packages.package_id, 
                                    packages.user_id, 
                                    packages.company_id, 
                                    packages.category_id, 
                                    packages.sub_category_id, 
                                    packages.package_name, 
                                    packages.package_slug, 
                                    packages.package_vat,
                                    packages.package_price,
                                    package_items.item_name, 
                                    package_items.item_quantity 
                                FROM 
                                    `packages` 
                                INNER JOIN 
                                    package_items ON package_items.package_id = packages.package_id 
                                WHERE 
                                    packages.package_id = 7";

            $result    = $this->db->query($sql)->result();

            $sql_call_and_tel_num           = "SELECT * from services WHERE category_id = 14 and sub_category_id = 150";
            $result_call_and_tel_num        = $this->db->query($sql_call_and_tel_num)->result();

            $sql_additional_services        = "SELECT * from services WHERE category_id = 14 and sub_category_id = 149 and service_id in (10, 17, 23, 24, 25) ORDER by service_price ASC";
            $result_additional_services     = $this->db->query($sql_additional_services)->result();        
            
        }
        
        if ($this->input->post('package') == "international"){                        
            
            $sql               = "SELECT 
                                    packages.package_id, 
                                    packages.user_id, 
                                    packages.company_id, 
                                    packages.category_id, 
                                    packages.sub_category_id, 
                                    packages.package_name, 
                                    packages.package_slug, 
                                    packages.package_price,
                                    packages.package_vat,
                                    package_items.item_name, 
                                    package_items.item_quantity 
                                FROM 
                                    `packages` 
                                INNER JOIN 
                                    package_items ON package_items.package_id = packages.package_id 
                                WHERE 
                                    packages.package_id = 8";

            $result      = $this->db->query($sql)->result();

            $sql_additional_services        = "SELECT * from services WHERE category_id = 14 and sub_category_id = 149 and service_id in (10, 17, 23, 24, 25) ORDER by service_price ASC";
            $result_additional_services     = $this->db->query($sql_additional_services)->result();        
            
        }
        
        $this->data['result']               = $result; 
        $this->data['address_services']     = $result_address_services; 
        $this->data['call_and_tel_num']     = $result_call_and_tel_num; 
        $this->data['additional_services']  = $result_additional_services; 
        
        $this->load->view('consumerinjuryclaims/header', $this->data);        
        $this->load->view('consumerinjuryclaims/buy');
        $this->load->view('consumerinjuryclaims/footer');        
        
    }    
    
    public function addServices(){

        $html           = array();
        $total_price    = array();
        $total_vat      = array();
        
        if ($this->input->post('service_id')){
            
            $service_id = $this->input->post('service_id');
            
            $sql = "select * from services where service_id = $service_id";
            $result = $this->db->query($sql)->result();
            
            $html['additional_product'] = "<tr class='efOptionalTrProduct efOdd'>
                        <td colspan='2'>". $result[0]->service_name ."<input type='hidden' value='". $result[0]->service_id ."' name='p_id[]'></td>
                        <td align='center'>1</td>
                        <td align='right'>&pound;" . $result[0]->service_price . ".00</td>
                        <td><input type='button' class='efButton ui-button ui-widget ui-state-default ui-corner-all' value='Remove' onclick='remove_service(". $result[0]->service_id . ")' role='button'></td>
                    </tr>";
            
        }

        if ($this->input->post('sel_package')){

            if ($this->input->post('sel_package') == "digital"){
                $package_id = 4;
            }

            if ($this->input->post('sel_package') == "digital and print"){
                $package_id = 5;
            }

            if ($this->input->post('sel_package') == "privacy"){
                $package_id = 6;
            }
            
            if ($this->input->post('sel_package') == "fully inclusive"){
                $package_id = 7;
            }

            if ($this->input->post('sel_package') == "international"){
                $package_id = 8;
            }
            
            $sql_pack       = "select * from packages where package_id in ($package_id)";
            $result_package = $this->db->query($sql_pack)->result();
            array_push($total_price, $result_package[0]->package_price);
            array_push($total_price, $result_package[0]->package_vat);
            
        }
        
        if ($this->input->post('product_id')){
            
            $product_id = $this->input->post('product_id');
            array_push($product_id, $this->input->post('service_id'));
        
            if($product_id){
                
                $sql    = "select * from services where service_id in (" . implode(",", $product_id) .")";
                $result = $this->db->query($sql)->result();
                
                foreach ($result as $price){
                    
                    $total_price[]  = $price->service_price;
                    $total_vat[]    = $price->service_vat;
                    
                }
                
            }
            
        }else{
            
            $product_id = $this->input->post('service_id');
            $sql = "select * from services where service_id in ($product_id)";
            $result = $this->db->query($sql)->result();

            foreach ($result as $price){
                    
                $total_price[]  = $price->service_price;
                $total_vat[]    = $price->service_vat;
                    
            }
            
        }
        
        $sum_price                  = array_sum($total_price);
        $sum_vat                    = array_sum($total_vat);
        $total                      = $sum_price + $sum_vat;
        
        $html['product_id']         = $product_id;
        $html['total_price']        = "&pound;" . number_format($sum_price, 2);
        $html['total_vat']          = "&pound;" . number_format($sum_vat, 2);
        $html['total']              = "&pound;" . number_format($total, 2);
        $html['company_name']       = $this->input->post('company_name');
        $html['selpackage']         = $this->input->post('sel_package');
        
        echo json_encode($html);
        
    }
    
    public function remove_service(){

        $html               = "";
        $remove_id          = $this->input->post('remove_id');
        $product_id         = $this->input->post('product_id');
        $total_price        = array();
        $total_vat          = array();
        
        if ($product_id){

            $remaning_services  = array_diff( $product_id, array($remove_id) );
            
            $service_id = implode(',', $remaning_services);
            
            $sql = $service_id ? "select * from services where service_id in ($service_id)" : '';
            $result = $sql ? $this->db->query($sql)->result() : '';

            if ($result){
                foreach ($result as $service){

                    $html['additional_product'][] = "<tr class='efOptionalTrProduct efOdd'>
                                <td colspan='2'>". $service->service_name ."<input type='hidden' value='". $service->service_id ."' name='p_id[]'></td>
                                <td align='center'>1</td>
                                <td align='right'>&pound;" . $service->service_price. ".00</td>
                                <td><input type='button' class='efButton ui-button ui-widget ui-state-default ui-corner-all' value='Remove' onclick='remove_service(". $service->service_id . ")' role='button'></td>
                            </tr>";
                    
                array_push($total_price, $service->service_price);
                array_push($total_vat, $service->service_vat);

                }
            }else{
                $html['additional_product'] = "";
            }
            
        }

        if ($this->input->post('sel_package')){

            if ($this->input->post('sel_package') == "digital"){
                $package_id = 4;
            }

            if ($this->input->post('sel_package') == "digital and print"){
                $package_id = 5;
            }

            if ($this->input->post('sel_package') == "privacy"){
                $package_id = 6;
            }
            
            if ($this->input->post('sel_package') == "fully inclusive"){
                $package_id = 7;
            }

            if ($this->input->post('sel_package') == "international"){
                $package_id = 8;
            }
            
            $sql_pack       = "select * from packages where package_id in ($package_id)";
            $result_package = $this->db->query($sql_pack)->result();
            array_push($total_price, $result_package[0]->package_price);
            array_push($total_price, $result_package[0]->package_vat);
            
        }

        $sum_price                  = array_sum($total_price);
        $sum_vat                    = array_sum($total_vat);
        $total                      = $sum_price + $sum_vat;
        
        $html['product_id']         = $product_id;
        $html['total_price']        = "&pound;" . number_format($sum_price, 2);
        $html['total_vat']          = "&pound;" . number_format($sum_vat, 2);
        $html['total']              = "&pound;" . number_format($total, 2);
        $html['company_name']       = $this->input->post('company_name');
        $html['selpackage']         = $this->input->post('sel_package');
        
        echo json_encode($html);
        
    }
    
    public function cart() {
        
//      $cart_data  = $this->cart->contents();
        
        $this->load->library('cart');

        $total_price        = array();
        $total_vat          = array();
        $services_ids       = array();
        
        if ($this->input->post() == TRUE) {

            $package_name   = $this->input->post('selpackage');
            $company_name   = $this->input->post('comp_name');
            $service_id     = ($this->input->post('p_id')) ? implode(",", $this->input->post('p_id')) : '';

            $package_data   = ($package_name) ? $this->Mods->getPackagesForCart($package_name) : '';
            $service_data   = ($service_id) ? $this->Mods->getServicesForCart($service_id) : '';

            array_push($total_price, $package_data[0]->package_price);
            array_push($total_vat, $package_data[0]->package_vat);

            if ($service_data){
                
                foreach ($service_data as $service){
                    array_push($total_price, $service->service_price);
                    array_push($total_vat, $service->service_vat);
                    array_push($services_ids, $service->service_id);
                }
                
            }

            $order_reference    = rand(1000, 9999);
            $price              = array_sum($total_price);
            $vat                = array_sum($total_vat);
            $total              = $price + $vat; 

            $data = array(
                
                array(
                    
                    'id' => $order_reference,
                    'qty' => 1,
                    'price' => $total,
                    'name' => $company_name,
                    
                    'options' => array(
                        
                        'package_id'    => $package_data[0]->package_id,
                        'services_ids'  => implode(",", $services_ids),
                        'order_date_time' => date("y-m-d H:i:s")
                        
                    ),
                    
                ),
                
            );

            if ($this->cart->insert($data)) {
                redirect(base_url('cart'));
            }
            
        }
        
        $this->load->view('consumerinjuryclaims/header', $this->data);
        $this->load->view('consumerinjuryclaims/buy');
        $this->load->view('consumerinjuryclaims/footer');
        
    }

    public function viewCartItem(){

        $result_pack_item   = "";
        $result_service     = "";
        $single_order       = array();
        $vat                = array();
        $price              = array();
        
        if ($this->input->post('orderV')){
            
            $cart_id    = $this->input->post('tmpvid');
            $cart_data  = $this->cart->contents();
            
            foreach ($cart_data as $key => $view_item){
                
                if ($key == $cart_id){
                    $single_order[] = $view_item;
                }
                
            }

            $package_id = $single_order[0]['options']['package_id'];
            $service_id = $single_order[0]['options']['services_ids'];

            if ($package_id){
                $sql_pack_item      = "SELECT packages.package_id, packages.user_id, packages.company_id, packages.category_id, packages.sub_category_id, packages.package_name, packages.package_slug, packages.package_price,packages.package_vat,package_items.item_name, package_items.item_quantity FROM `packages` INNER JOIN package_items ON package_items.package_id = packages.package_id WHERE packages.package_id = " . $single_order[0]['options']['package_id'];
                $result_pack_item   = $this->db->query($sql_pack_item)->result();
            }

            if ($service_id){
                $sql_service        = "select * from services where service_id in (" . $single_order[0]['options']['services_ids'] . ")";
                $result_service     = $this->db->query($sql_service)->result();
            }

            array_push($price, $result_pack_item[0]->package_price);
            array_push($vat, $result_pack_item[0]->package_vat);
            
            if ($result_service){
                foreach ($result_service as $service){
                    array_push($price, $service->service_price);
                    array_push($vat, $service->service_vat);
                }
            }
            
            $total_price    = array_sum($price);
            $total_vat      = array_sum($vat);
            $total          = $total_price + $total_vat;
            
        }else{
            redirect(base_url('cart'));
        }

        $this->data['tmp_single_order'] = $single_order;
        $this->data['services']         = $result_service;
        $this->data['package_items']    = $result_pack_item;
        
        $this->data['total_price']      = "&pound;" . number_format($total_price, 2);
        $this->data['total_vat']        = "&pound;" . number_format($total_vat, 2);
        $this->data['total']            = "&pound;" . number_format($total, 2);
        
        $this->load->view('consumerinjuryclaims/header', $this->data);
        $this->load->view('consumerinjuryclaims/view_cart');
        $this->load->view('consumerinjuryclaims/footer');        
        
    }
    
    public function removeCartItem(){
        
        if ($this->input->post('pa')){
            
            $data = array(
                       'rowid' => $this->input->post('tmpoid'),
                       'qty'   => 0
                    );
           
            if ($this->cart->update($data)){
                redirect(base_url('cart'));
            }            
            
        }
        
    }
    
    public function payment_gateway() {
        
        $result_pack_item = "";
        $result_service = "";
        $form = "";
        $single_order = array();
        $vat = array();
        $price = array();
        $is_true = array();
        $success = "";
        $resetPassword = "";
        $error = "";
        $userID = "";

        if (isset($_REQUEST['content'])) {
            $cart_id = $_REQUEST['content'];
        } else {
            $cart_id = $this->uri->segment(2);
        }

        $cart_data = $this->cart->contents();

        foreach ($cart_data as $key => $view_item) {
            if ($key == $cart_id) {
                $is_true[] = $key;
            }
        }

        if (count($is_true) > 0) {

            if(isset($_SESSION['userData'])){
                redirect(base_url('pay_now/') . $cart_id);
            }
            
            $this->data['cart_id'] = $cart_id;

            if (isset($_REQUEST['content'])) {

                $subject = $this->uri->segment(2);
                $replace = '';
                $search = ($_SERVER['SERVER_NAME'] !== "dumps-questions.com") ? '/YourCompanyFormations/accountVerification/' : '/accountVerification/';
                $actCode = $this->uri->segment(2);
                $actCode = str_replace($search, $replace, $subject);
                $actCode = base64_decode($actCode);
                $start = strlen($actCode) - 64;
                $userID = str_replace(substr($actCode, $start), '', $actCode);
                $actCode = substr($actCode, $start);
                $data = is_numeric($userID) ? $this->Mods->getActCodeWithID($userID) : FALSE;

                $get = (!empty(is_numeric($userID)) && !empty($data->actCode)) ? $userID . $data->actCode : FALSE;
                $decrypted_string = !empty($get) ? substr(openssl_decrypt($actCode, "AES-128-ECB", $get), $start) : '';

                if (!empty($decrypted_string) && $decrypted_string == @$data->actCode) {

                    $dataActive = array(
                        'is_active' => 1,
                        'actCode' => null,
                    );

                    $update = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $userID), $id = $userID, $data = $dataActive);
                }

                $sql_ist = ($userID) ? "SELECT * FROM `users` WHERE userType = 2 AND is_active = 1 AND (actCode IS NULL OR actCode = '') AND id = $userID AND (password IS not NULL OR password != '') AND (passwordHash IS not NULL or passwordHash != '')" : '';

                $checkist = ($sql_ist) ? $this->db->query($sql_ist)->result() : '';

                if ($checkist) {
                    $success = isset($update) ? 'Your Email / Account Has Been Verified.' : '';
                } else {

                    $sql = ($userID) ? "SELECT * FROM `users` WHERE userType = 2 AND is_active = 1 AND (actCode IS NULL OR actCode = '') AND id = $userID AND (PASSWORD IS NULL OR PASSWORD = '') AND (passwordHash IS NULL OR passwordHash = '')" : '';

                    $checkActive = ($sql) ? $this->db->query($sql)->result() : '';

                    if ($checkActive) {
                        $resetPassword = 'Account IS Verified. Please Set Your Account Password.';
                    } else {

                        $sql = ($userID) ? "SELECT id FROM `users` WHERE userType = 2 AND is_active = 1 AND (actCode = '' OR actCode IS NULL) and id = $userID and password != '' and passwordHash != ''" : '';

                        $check_act = ($sql) ? $this->db->query($sql)->result() : '';

                        if ($check_act) {
                            $error = 'Activation Code has been Expired. Or already Used.';
                        } else {
                            $error = 'Invalid Activation Code.';
                        }
                    }
                }
            }

            $this->data['userID'] = ($userID) ? $userID : '';
            $this->data['act_success'] = $success;
            $this->data['act_resetPassword'] = $resetPassword;
            $this->data['act_error'] = $error;

            foreach ($cart_data as $key => $view_item) {

                if ($key == $cart_id) {
                    $single_order[] = $view_item;
                }
            }

            $package_id = $single_order[0]['options']['package_id'];
            $service_id = $single_order[0]['options']['services_ids'];

            if ($package_id) {
                $sql_pack_item = "SELECT packages.package_id, packages.user_id, packages.company_id, packages.category_id, packages.sub_category_id, packages.package_name, packages.package_slug, packages.package_price,packages.package_vat,package_items.item_name, package_items.item_quantity FROM `packages` INNER JOIN package_items ON package_items.package_id = packages.package_id WHERE packages.package_id = " . $single_order[0]['options']['package_id'];
                $result_pack_item = $this->db->query($sql_pack_item)->result();
            }

            if ($service_id) {
                $sql_service = "select * from services where service_id in (" . $single_order[0]['options']['services_ids'] . ")";
                $result_service = $this->db->query($sql_service)->result();
            }

            array_push($price, $result_pack_item[0]->package_price);
            array_push($vat, $result_pack_item[0]->package_vat);

            if ($result_service) {
                foreach ($result_service as $service) {
                    array_push($price, $service->service_price);
                    array_push($vat, $service->service_vat);
                }
            }

            $total_price = array_sum($price);
            $total_vat = array_sum($vat);
            $total = $total_price + $total_vat;

            $countries = $this->InjuryClaimsNetwork->getAllCountries();

            $this->data['tmp_single_order'] = $single_order;
            $this->data['services'] = $result_service;
            $this->data['package_items'] = $result_pack_item;

            $this->data['total_price'] = "&pound;" . number_format($total_price, 2);
            $this->data['total_vat'] = "&pound;" . number_format($total_vat, 2);
            $this->data['total'] = "&pound;" . number_format($total, 2);
            $this->data['countries'] = $countries;

            if ($this->input->post('register')) {

                $form = $this->input->post('register');
                $this->data['form'] = $form;
                if ($this->form_validation->run('register_client') == FALSE) {

                    $this->load->view('consumerinjuryclaims/header', $this->data);
                    $this->load->view('consumerinjuryclaims/payment_gateway');
                    $this->load->view('consumerinjuryclaims/footer');
                } else {

                    $data = array(
                        'organisation' => $this->input->post('Organisation'),
                        'title' => $this->input->post('title'),
                        'firstName' => $this->input->post('Firstname'),
                        'lastName' => $this->input->post('Lastname'),
                        'email' => $this->input->post('Email'),
                        'phoneNumber' => $this->input->post('Phone'),
                        'address' => $this->input->post('NameNumber'),
                        'street' => $this->input->post('Street'),
                        'locality' => $this->input->post('Locality'),
                        'city' => $this->input->post('Town'),
                        'county' => $this->input->post('County'),
                        'postCode' => $this->input->post('PostCode'),
                        'country' => $this->input->post('Country'),
                        'userName' => $this->input->post('Username'),
                        'password' => $this->input->post('Password'),
                        'passwordHash' => password_hash($this->input->post('Password'), PASSWORD_DEFAULT),
                        'userType' => 2,
                        'is_active' => 0,
                        'actCode' => sha1(md5(rand(10, 50))),
                        'join_our_news_letter' => ($this->input->post('newsletter')) ? 'Yes' : 'No',
                        'updates_on_products_and_services' => ($this->input->post('remarketing')) ? 'Yes' : 'No',
                        'created_at' => date('Y-m-d H:i:s'),
                        'dateRegistered' => date('Y-m-d H:i:s'),
                        'agree_to_our_terms_and_conditions_and_privacy_policy' => ($this->input->post('terms')) ? 'Yes' : 'No',
                    );

                    $user_creation = $this->Mods->single_insert('users', $data);

                    if ($user_creation) {

                        $this->SendActivationCode($userID = $user_creation, $met = '', $content = $cart_id);
                        $this->session->set_flashdata('Success_registration', 'Thank You! You are successfuly Registered With Register My Company. Account Activation mail sent to your email account. Please check in your mail account (Inbox / Spam / junk). Please Verify your account ');
                        $link = base_url('payment_gateway/') . $cart_id;
                        header("location: $link");
                    }
                }
            }

            if ($this->input->post('existing_uname')) {

                $form = $this->input->post('existing_uname');
                $this->data['form'] = $form;
                $this->form_validation->set_rules("username", "Username", "trim|required|xss_clean");
                $this->form_validation->set_rules("password", "Password", "trim|required|xss_clean");

                if ($this->form_validation->run() == FALSE) {

                    $this->load->view('consumerinjuryclaims/header', $this->data);
                    $this->load->view('consumerinjuryclaims/payment_gateway');
                    $this->load->view('consumerinjuryclaims/footer');
                } else {

                    $this->load->model('Mods');

                    $email = $this->db->escape($this->input->post('username'));
                    $password = $this->input->post('password');

                    $sql = "SELECT 
                                users.id, 
                                users.email, 
                                users.userType, 
                                users.passwordHash, 
                                users.is_active, 
                                users.actCode 
                            FROM 
                                users
                            WHERE 
                                users.email = $email or users.userName = $email
                            and 
                                users.userType = 2 ";

                    $data = $this->db->query($sql)->result();

                    if (isset($data[0])) {

                        if ($data[0]->is_active == 0) {

                            $this->session->set_flashdata('error', 'User is Not Active. Check Your Email. Active Your user and Try Login again.');

                            $this->load->view('consumerinjuryclaims/header', $this->data);
                            $this->load->view('consumerinjuryclaims/payment_gateway');
                            $this->load->view('consumerinjuryclaims/footer');
                        }

                        if (password_verify($password, $data[0]->passwordHash)) {

                            $sess_data = array(
                                'user_id' => $data[0]->id,
                                'email' => $data[0]->email,
                                'userType' => $data[0]->userType,
                                'is_active' => $data[0]->is_active,
                            );

                            $this->session->set_userdata('userData', $sess_data);
                            redirect(base_url('pay_now/') . $cart_id);
                            
                        } else {

                            $this->session->set_flashdata('error', 'Invalid password.');

                            $this->load->view('consumerinjuryclaims/header', $this->data);
                            $this->load->view('consumerinjuryclaims/payment_gateway');
                            $this->load->view('consumerinjuryclaims/footer');
                        }
                    } else {

                        $this->session->set_flashdata('error', 'User Not Found! Contact to Admin.');

                        $this->load->view('consumerinjuryclaims/header', $this->data);
                        $this->load->view('consumerinjuryclaims/payment_gateway');
                        $this->load->view('consumerinjuryclaims/footer');
                    }
                }
            }

            if ($this->input->post('forget_password')) {

                $form = $this->input->post('forget_password');
                $this->data['form'] = $form;

                $this->form_validation->set_rules("loginEmail", "Email", "trim|required|xss_clean");

                if ($this->form_validation->run() == FALSE) {

                    $this->load->view('consumerinjuryclaims/header', $this->data);
                    $this->load->view('consumerinjuryclaims/payment_gateway');
                    $this->load->view('consumerinjuryclaims/footer');
                } else {

                    $email = $this->input->post('loginEmail');
                    $sql_check_user = "SELECT * FROM `users` WHERE email = '$email' or userName = '$email' and userType = 2";
                    $check_user = $this->db->query($sql_check_user)->result();

                    if ($check_user) {
//                
                        $user_data = array(
//                    
                            "password" => NULL,
                            "passwordHash" => NULL,
                            "is_active" => 0,
                            "actCode" => sha1(md5(rand(10, 50))),
                            "updated_at" => date('Y-m-d H:i:s'),
//                    
                        );
//
                        $updateUser = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $check_user[0]->id), $userId = $check_user[0]->id, $data = $user_data);
//
                        if ($updateUser) {
//                    
                            $this->SendActivationCode($userID = $check_user[0]->id, $met = "reset_Password", $content = $cart_id);
                            $this->session->set_flashdata('Success', 'Thank You! Reset Password Account Activation mail sent to your email account. Please check in your mail account (Inbox / Spam / junk). Please check your mail after 5 min. ');
                            $link = base_url('payment_gateway/') . $cart_id;
                            header("location: $link");
                        }
                    } else {

                        $this->session->set_flashdata('User_error', '<i class="fa fa-exclamation-triangle" aria-hidden="true"></i><b> Warning!</b><br>User Not Exists in our System! Against This <b>' . $email . "</b> email. Please Register with new user. <a href='" . base_url('register') . "'> Click Here For Registration. </a> <br> <b>Thank You!</b>");

                        $this->load->view('consumerinjuryclaims/header', $this->data);
                        $this->load->view('consumerinjuryclaims/payment_gateway');
                        $this->load->view('consumerinjuryclaims/footer');
                    }
                }
            }

            if ($this->input->post('reset_password')) {

                $password = $this->input->post('Password');
                $re_password = $this->input->post('rePassword');
                $user_id = $this->input->post('user_id');

                if ($password && $re_password && $user_id) {

                    if ($password == $re_password) {

                        $data = array(
                            'password' => $this->input->post('Password'),
                            'passwordHash' => password_hash($this->input->post('Password'), PASSWORD_DEFAULT),
                        );

                        $update = $this->Mods->update($table_name = 'users', $conditionField = array('id' => $user_id), $id = $user_id, $data = $data);

                        if ($update) {

                            $this->session->set_flashdata('password_set', 'Password has been set. Please Try to Login With the Same Password.');
                            redirect(base_url('payment_gateway/') . $cart_id);
                        }
                    } else {
                        $resetPassword = 'Account IS Activated. Please Set Your Account Password.';
                        $resetPassword_error = "Password Not Match. Please Enter the password Again.";
                    }
                } else {
                    $resetPassword = 'Account IS Activated. Please Set Your Account Password.';
                    $resetPassword_error = "Password and Re Password is required Field.";
                }

                $userID = $user_id;
                $this->data['userID'] = $userID;
                $this->data['act_resetPassword'] = $resetPassword_error;
                $this->data['resetPassword_error'] = $resetPassword_error;

                $this->load->view('consumerinjuryclaims/header', $this->data);
                $this->load->view('consumerinjuryclaims/payment_gateway');
                $this->load->view('consumerinjuryclaims/footer');
            }
        } else {
            redirect(base_url('cart'));
        }

        if (!$this->input->post()) {
            $this->load->view('consumerinjuryclaims/header', $this->data);
            $this->load->view('consumerinjuryclaims/payment_gateway');
            $this->load->view('consumerinjuryclaims/footer');
        }
    }

    public function pay_now(){
        
        $cart_id = $this->uri->segment(2);
        
        if(!isset($_SESSION['userData'])){
            redirect(base_url('payment_gateway/') . $cart_id);
        }
        
        $result_pack_item = ""; $result_service = ""; $form = ""; $single_order = array(); $vat = array(); $price = array(); $is_true = array(); $success = ""; $resetPassword = ""; $error = ""; $userID = "";

        if (isset($_REQUEST['content'])) {
            $cart_id = $_REQUEST['content'];
        } else {
            $cart_id = $this->uri->segment(2);
        }

        $cart_data = $this->cart->contents();

        foreach ($cart_data as $key => $view_item) {
            if ($key == $cart_id) {
                $is_true[] = $key;
            }
        }

        if (count($is_true) > 0) {

            foreach ($cart_data as $key => $view_item) {

                if ($key == $cart_id) {
                    $single_order[] = $view_item;
                }
            }

            $package_id = $single_order[0]['options']['package_id'];
            $service_id = $single_order[0]['options']['services_ids'];

            if ($package_id) {
                $sql_pack_item = "SELECT packages.package_id, packages.user_id, packages.company_id, packages.category_id, packages.sub_category_id, packages.package_name, packages.package_slug, packages.package_price,packages.package_vat,package_items.item_name, package_items.item_quantity FROM `packages` INNER JOIN package_items ON package_items.package_id = packages.package_id WHERE packages.package_id = " . $single_order[0]['options']['package_id'];
                $result_pack_item = $this->db->query($sql_pack_item)->result();
            }

            if ($service_id) {
                $sql_service = "select * from services where service_id in (" . $single_order[0]['options']['services_ids'] . ")";
                $result_service = $this->db->query($sql_service)->result();
            }

            array_push($price, $result_pack_item[0]->package_price);
            array_push($vat, $result_pack_item[0]->package_vat);

            if ($result_service) {
                foreach ($result_service as $service) {
                    array_push($price, $service->service_price);
                    array_push($vat, $service->service_vat);
                }
            }

            $total_price = array_sum($price);
            $total_vat = array_sum($vat);
            $total = $total_price + $total_vat;

            $countries = $this->InjuryClaimsNetwork->getAllCountries();

            $login_user_id = $_SESSION['userData']['user_id'];
            
            $sql_users = "select id, organisation, title, firstName, lastName, email, gender, dateOfBirth, dateRegistered, phoneNumber, address, street, locality, city, county, State, postCode, country, userName, join_our_news_letter, updates_on_products_and_services, agree_to_our_terms_and_conditions_and_privacy_policy, userType, avatar, is_active from users where id = $login_user_id and is_active = 1 and userType = 2";
            $result_users = $this->db->query($sql_users)->result();

//            echo "<pre>";
//            print_r($result_users);
//            die();

            $this->data['login_user_data'] = $result_users;
            
            $this->data['tmp_single_order'] = $single_order;
            $this->data['services'] = $result_service;
            $this->data['package_items'] = $result_pack_item;

            $this->data['total_price'] = "&pound;" . number_format($total_price, 2);
            $this->data['total_vat'] = "&pound;" . number_format($total_vat, 2);
            $this->data['total'] = "&pound;" . number_format($total, 2);
            $this->data['countries'] = $countries;
            
            if ($this->input->post('pay_now')){
                if ($this->form_validation->run('pay_now') == FALSE) {

                    $this->load->view('consumerinjuryclaims/header', $this->data);
                    $this->load->view('consumerinjuryclaims/pany_now');
                    $this->load->view('consumerinjuryclaims/footer');        

                } else {

                    $billing_address = array(
                        
                        "title" => $this->input->post('title'), 
                        "first_name" => $this->input->post('Firstname'), 
                        "last_name" => $this->input->post('Lastname'), 
                        "email" => $this->input->post('Email'), 
                        "hpuse_name_number" => $this->input->post('NameNumber'),
                        "street_address" => $this->input->post('Street'), 
                        "locality" => $this->input->post('Locality'),
                        "county" => $this->input->post('County'), 
                        "zip_code" => $this->input->post('PostCode'),
                        "city" => $this->input->post('Town'),
                        "country_id" => $this->input->post('Country'),
                        "contact_number" => $this->input->post('Phone'),
                        "user_id" => $login_user_id, 
                        "created_at" => date('y-m-d H:i:s'), 
 
                    );
                    
            $addressInsert     = $this->Mods->single_insert('addresses', $billing_address);                        

            
            if ($addressInsert){
                
                $_SESSION['address_ins_id'] = $addressInsert;
                $_SESSION['paymet_option']  = $this->input->post('payment_option');
                $response['success']        = TRUE;

                $payment_id = $this->input->post('payment_option');                
                
                $cancelURL  = base_url().'cancel';
                $notifyURL  = base_url().'verify_payment';
                $userID     = $login_user_id;

                $testmode   = true;
                $paypalurl  = $testmode ? 'https://www.sandbox.paypal.com/cgi-bin/webscr' : 'https://www.paypal.com/cgi-bin/webscr';        

                $data = array(
                                'cmd'           => '_cart',
                                'rm'            => '2',
                                'upload'        => '1',
                                'lc'		=> 'EN',
                                'business' 	=> 'sb-8xbwx1488013@business.example.com',
//                                'business' 	=> 'junaid@round1solutions.net',
//                                'business' 	=> 'nihasohail2020@gmail.com',
                                'custom'        => "user_id=$userID, address_id=$addressInsert, payment_id=$payment_id",            
                                'cancel_return'	=> $cancelURL,
                                'notify_url'	=> $notifyURL,
                                'currency_code'	=> 'GBP',
        //                        'return'        => $returnURL
                                'return'        => $notifyURL
                        );

                    $order_package_id = array();
                    $order_service_id = array();
                    
                    $res_package_id = array();
                    $res_service_id = array();
                    
                    $pay_price = array();
                    $pay_vat = array();
                    
                
                    $cart_pay_data = $this->cart->contents();
                    $cart_pay_id = $this->uri->segment(2);
                    
                    foreach ($cart_pay_data as $pay_key => $pay) {
                        
                        if ($pay_key == $cart_pay_id) {
                            $order_package_id[] = $pay['options']['package_id'];
                            $order_service_id[] = $pay['options']['services_ids'];
                        }
                        
                    }                

                    
                    
            if (!empty($order_package_id[0])) {
                $sql_pack_item = "SELECT packages.package_id, packages.user_id, packages.company_id, packages.category_id, packages.sub_category_id, packages.package_name, packages.package_slug, packages.package_price,packages.package_vat,package_items.item_name, package_items.item_quantity FROM `packages` INNER JOIN package_items ON package_items.package_id = packages.package_id WHERE packages.package_id = " . $order_package_id[0];
                $result_pack_item = $this->db->query($sql_pack_item)->result();
                $res_package_id[] = $result_pack_item[0]->package_id;
                
            }

            if (!empty($order_service_id[0])) {
                $sql_service = "select * from services where service_id in (" . $order_service_id[0] . ")";
                $result_service = $this->db->query($sql_service)->result();
            }

            array_push($pay_price, $result_pack_item[0]->package_price);
            array_push($pay_vat, $result_pack_item[0]->package_vat);

            if ($result_service) {
                foreach ($result_service as $service) {
                    array_push($pay_price, $service->service_price);
                    array_push($pay_vat, $service->service_vat);
                    array_push($res_service_id, $service->service_id);
                }
            }

            $pay_total_price = array_sum($pay_price);
            $Pay_total_vat = array_sum($pay_vat);
            $pay_total = $pay_total_price + $Pay_total_vat;
                
            $s_order_package_id  = implode(",", $res_package_id);
            $s_order_service_id  = implode(",", $res_service_id);

            $order_name  = "";

            if ($s_order_package_id){
                $order_name .= "Company Registration -- Company Name: " . $pay['name'] . " -- Package Selected: " . $result_pack_item['0']->package_name; 
                $order_name .= ($result_service) ? ' -- Additional Services: Register a Company with Additional Services. ' : ''; 
            }else{
                $order_name .= ($result_service) ? 'Buy a Services. ' : '' ;                 
            }
            $item_number = "";
            
            if ($s_order_package_id){
                $item_number .= "Package_id:" . $s_order_package_id . "-- cart_id:" . $pay_key;
                $item_number .= ($result_service) ? ' -- services_id' . $s_order_service_id : '' ; 
            }else{
                $item_number .= ($result_service) ? 'services_id:' . $s_order_service_id . "-- cart_id:" . $pay_key : '';                 
            }
            
            $inc            = 1;
                
//                foreach ($exam_id as $exam){
                    
                    $data['item_number_' . $inc]  = $item_number;
                    $data['item_name_' . $inc]    = $order_name;
                    $data['quantity_' . $inc]     = 1;
                    $data['amount_' . $inc]       = $pay_total;
//                    $inc++;
                    
//                }
    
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
//                $response['link']        = $result;
                
                        header('location:' . $result);
                
            }


                }
            }

        } else {
            redirect(base_url('cart'));
        }

        if (!$this->input->post()):
            $this->load->view('consumerinjuryclaims/header', $this->data);
            $this->load->view('consumerinjuryclaims/pany_now');
            $this->load->view('consumerinjuryclaims/footer');        
        endif;        
        
    }
     
    function cancel(){
        // Load payment failed view
        
//        echo "tranaction is cancel.";
        redirect(base_url('cart'));
//        $this->load->view('paypal/cancel');
    }
     
    function verify_payment(){
        
        $this->load->library('Paypal_lib');        
        // Paypal posts the transaction data
        $paypalInfo = $this->input->post();
        
        echo "<pre>";
        print_r($paypalInfo);
//        die();
        
        if(!empty($paypalInfo)){
            // Validate and get the ipn response
            $ipnCheck = $this->paypal_lib->validate_ipn($paypalInfo);

            // Check whether the transaction is valid
            if($ipnCheck){
                
                // Insert the transaction data in the database

// if using payal sandbox account then payment default status is pending. 
// if using paypal account then payment default status is pending. 
                
//                if ($paypalInfo['payment_status'] == "Completed"){
                if ($paypalInfo['payment_status'] == "Pending"){
                
                    $custom         = $paypalInfo['custom'];
                    $custom         = explode(",",$custom);

                    // Getting paypal Data
                    
                    $item_name      = $paypalInfo['item_name1'];
                    $item_number    = $paypalInfo['item_number1'];

                    // converting paypal Data into array                   
                    
                    $item_name      = explode("--", $paypalInfo['item_name1']);
                    $item_number    = explode("--", $item_number);

                    $package_id = ($item_number[0]) ? str_replace("Package_id:", "", $item_number[0]) : '';
                    $service_id = ($item_number[2]) ? str_replace("services_id", "", $item_number[2]) : '';
                    $cart_id    = ($item_number[1]) ? str_replace("cart_id:", "", $item_number[1]) : '';

                    $order_company_name = ($item_name[1]) ? str_replace("Company Name:", "", $item_name[1]) : '';
                    
                    $user_id    = str_replace("user_id=", "", $custom[0]);
                    $address_id = str_replace(" address_id=", "", $custom[1]);
                    $payment_id = str_replace(" payment_id=", "", $custom[2]);
//                    $bussniess = $paypalInfo['business'];
                
//                $payment_sql = "SELECT payment_method_id FROM `payment_methods` WHERE payment_method_name = '$payment_id' AND user_name = '$bussniess' and status = 1 ORDER by payment_method_id desc LIMIT 0, 1"; 
//                $payment = $this->db->query($payment_sql)->result();

                echo "<pre>";
                print_r($_SESSION);
                die();
                
                $exam_id = array();
                
//                if ($this->cart->contents()){
//                    foreach ($this->cart->contents() as $key => $cart_content){
//                        $exam_id[] = $cart_content['id'];
//                    }
//                }else{
//                    redirect(base_url('dashboard'));                    
//                }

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

                    $order_no = mt_rand('098765', '123456');
                    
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
    
    
}
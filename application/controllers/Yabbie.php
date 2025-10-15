<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Yabbie extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        $this->load->model('InjuryClaimsNetwork');
        $this->load->model('Mods');
        $this->load->library('cart');
        $this->load->library('Paypal_lib');

        $login_must = array(
            'dashboard',
            'my_profile',
            'my_application',
            'my_documents',
            'upload_documents',
            'reset_password',
            'download_driver_docs',
            'logout'
        );

        if (in_array($this->uri->segment(1), $login_must)){
            $this->data['display'] = 'style="display: none;"';
            $this->data['min_height'] = 'style="min-height: 0;"';
            
            $this->data['title'] = 'Yabbie Driver Panel';
        }
        
        
//        die('Website Under Development. Fixing Corrections');
        
        if (!$this->session->userdata('driver_data') && $this->uri->segment(1) == "driver_login") {

        }else if(!$this->session->userdata('driver_data') && in_array ($this->uri->segment(1), $login_must)){
            redirect('driver_login');            
        }

        if ($this->session->userdata('driver_data') && $this->uri->segment(1) == "driver_login") {
            redirect('dashboard');
        }

        $settingsData                       = $this->InjuryClaimsNetwork->getAllSettings();
        $this->data['site_settings']        = $settingsData;
        
//        echo "<pre>";
//        print_r($this->data['site_settings']);
//        die();
        
        $siteMenu                           = $this->InjuryClaimsNetwork->getSiteMenu();
        $this->data['siteMenus']            = ($siteMenu) ? json_decode($siteMenu[0]->menu_items, TRUE) : '';
        
        $siteFootermenu                     = $this->InjuryClaimsNetwork->getSiteFooterMenu();
        
        $this->data['footer_menu_legal']   = ($siteFootermenu) ? json_decode($siteFootermenu[0]->menu_items, TRUE) : '';
        $this->data['footer_menu_popular_pages']   = ($siteFootermenu) ? json_decode($siteFootermenu[1]->menu_items, TRUE) : '';
        $this->data['footer_menu_formation_packages']   = ($siteFootermenu) ? json_decode($siteFootermenu[2]->menu_items, TRUE) : '';
        
        $this->data['data'] = array();        
    
        
        
    }    

    public function _remap($method){
        
        $actionName                     = ($this->uri->segment(1)) ? $this->uri->segment(1) : 'index';

        $checkValidPageName             = empty($checkValidPostName) ? $this->InjuryClaimsNetwork->checkValidPageName($actionName) : '';
        
//        $checkValidPostName             = $this->InjuryClaimsNetwork->checkValidPostName($actionName); 
//        $checkValidCategoryName         = empty($checkValidPostName && $checkValidPageName) ? $this->InjuryClaimsNetwork->checkValidCategoryName($actionName) : "";
//        $checkValidSubCategoryName      = empty($checkValidPostName && $checkValidPageName && $checkValidCategoryName) ? $this->InjuryClaimsNetwork->checkValidSubCategoryName($actionName) : "";
//        $checkValidPackageName          = empty($checkValidPostName && $checkValidPageName && $checkValidCategoryName && $checkValidSubCategoryName) ? $this->InjuryClaimsNetwork->checkValidPackageName($actionName) : "";
//        $checkValidServiceName          = empty($checkValidPostName && $checkValidPageName && $checkValidCategoryName && $checkValidSubCategoryName && $checkValidPackageName) ? $this->InjuryClaimsNetwork->checkValidServiceName($actionName) : "";
        
        if ($checkValidPageName){
            $method = "page";        
        }
//        if ($checkValidPostName){
//            $method = "single_Post";        
//        }
//        elseif($checkValidPageName){
//            $method = "single_Page";            
//        }
//        
//        elseif($checkValidCategoryName){
//            $method = "single_Category";            
//        }
//        
//        elseif($checkValidSubCategoryName){
//            $method = "single_SubCategory";            
//        }
//        
//        elseif($checkValidPackageName){
//            $method = "single_Package";            
//        }
//        
//        elseif($checkValidServiceName){
//            $method = "single_Service";            
//        }
        
        else{
            $method = str_replace("-", "_", $actionName);
        }
        
        if($method == "page"){
            $this->page();            
        }        
        
//        if ($method == "single_Post"){
//            $this->Posts();
//        }
//        
//        elseif($method == "single_Page"){
//            $this->Pages();            
//        }
//        
//        elseif($method == "single_Category"){
//            $this->Categories();            
//        }
//        
//        elseif($method == "single_SubCategory"){
//            $this->SubCategories();            
//        }
//        
//        elseif($method == "single_Package"){
//            $this->packages();            
//        }
//        
//        elseif($method == "single_Service"){
//            $this->services();            
//        }
        else{

            if(method_exists($this, $method)){
                $this->$method();
            }else{
                show_error('404 Page not Found. <br><br> <a href="' . base_url('home') . '">Click Here to Visit Home Page</a>'); 
            }            
            
        }
        
    }            


    public function email_template($email = '', $first_name = "", $last_name = ""){

        $this->data['first_name'] = $first_name;
        $this->data['last_name'] = $last_name;
        
        try{
        
            $this->mailer->SMTPDebug = SMTP::DEBUG_SERVER;
            $this->mailer->SMTPDebug = 0;
            $this->mailer->isSMTP();
            $this->mailer->Host = 'smtp.gmail.com';
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = 'diallermate46@gmail.com';
            $this->mailer->Password = 'sjtweubpnhbmuaau';
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = 587;

            //Recipients
            $this->mailer->clearAddresses();
            $this->mailer->setFrom('info@yabbie.co.uk', 'Yabbie');
            $this->mailer->addAddress($email);
            $this->mailer->addBCC('junaidsohail46@gmail.com');

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Driver - Signup';
            $this->mailer->Body = $this->load->view('Yabbie_Front/email_template', $this->data, TRUE);
                            
            if ($this->mailer->send()){
                echo "email sent";
            }        
            
        } catch (Exception $ex){
            echo $ex->getMessage();
        }
        
    }
    
    public function email_notification_template($email_data){

        $this->data['email_data'] = $email_data;
        
        try{
        
            $this->mailer->SMTPDebug = SMTP::DEBUG_SERVER;
            $this->mailer->SMTPDebug = 0;
            $this->mailer->isSMTP();
            $this->mailer->Host = 'smtp.gmail.com';
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = 'diallermate46@gmail.com';
            $this->mailer->Password = 'sjtweubpnhbmuaau';
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = 587;

            //Recipients
            $this->mailer->clearAddresses();
            $this->mailer->setFrom('info@yabbie.co.uk', 'Yabbie');
//            $this->mailer->addAddress('junaid@round1solutions.net');
            $this->mailer->addAddress('drivers@yabbie.co.uk');
            $this->mailer->addBCC('junaidsohail46@gmail.com');

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Notification For - Driver (' . $email_data['driver_first_name'] . ' ' . $email_data['driver_last_name'] . ') - Documents Submission';
            $this->mailer->Body = $this->load->view('Yabbie_Front/email_notification_template', $this->data, TRUE);
                            
            if ($this->mailer->send()){
                echo "email sent";
            }        
            
        } catch (Exception $ex){
            echo $ex->getMessage();
        }
        
    }

    
    public function index(){
        
        $all_services = $this->Mods->getAllServices();
        $this->data['services'] = $all_services;
        
        
        $this->load->view('Yabbie_Front/head', $this->data);
        $this->load->view('Yabbie_Front/header');
        $this->load->view('Yabbie_Front/index');
        $this->load->view('Yabbie_Front/footer');
        
    }
    
    public function page(){
        
        $actionName                     = ($this->uri->segment(1)) ? $this->uri->segment(1) : 'index';
        $checkValidPageName             = empty($checkValidPostName) ? $this->InjuryClaimsNetwork->checkValidPageName($actionName) : '';
        
        if ($checkValidPageName[0]->page_slug == "home"){
            $this->index();
        }else{
            
//            echo "<pre>";
//            print_r($checkValidPageName);
//            die();
            
            $this->data['page']             = ($checkValidPageName) ? $checkValidPageName : '';        
            $this->load->view('Yabbie_Front/head', $this->data);
            $this->load->view('Yabbie_Front/header');
            $this->load->view('Yabbie_Front/pages');
            $this->load->view('Yabbie_Front/footer');        
            
        }
        
    }
    
    public function validate_form(){
        
        $this->form_validation->set_rules('first_name', 'First Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('contact_number', 'Contact Number', 'trim|required|max_length[11]|min_length[10]|xss_clean');
        $this->form_validation->set_rules('email', 'email', 'trim|required|valid_email|is_unique[driver_signup.email]|xss_clean');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'trim|required|xss_clean');
        $this->form_validation->set_rules('address', 'Address', 'trim|required|xss_clean');
        $this->form_validation->set_rules('city', 'City', 'trim|required|xss_clean');
        $this->form_validation->set_rules('post_code', 'Post Code', 'trim|required|xss_clean');
        $this->form_validation->set_rules('pco_license_number', 'PCO License Number', 'trim|required|xss_clean');
        $this->form_validation->set_rules('vehicle', 'Vehicle', 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {
            $this->page();
        } else {

            $first_name             = $this->input->post('first_name');
            $last_name              = $this->input->post('last_name');
            $contact_number         = $this->input->post('contact_number');
            $email                  = $this->input->post('email');
            $password               = $this->input->post('password');
            $confirm_password       = $this->input->post('confirm_password');
            $address                = $this->input->post('address');
            $city                   = $this->input->post('city');
            $post_code              = $this->input->post('post_code');
            $pco_license_number     = $this->input->post('pco_license_number');
            $availability_schedule  = $this->input->post('availability_schedule');
            $vehicle                = $this->input->post('vehicle');
            $make                   = $this->input->post('make');
            $model                  = $this->input->post('model');
            $colour                 = $this->input->post('colour');
            $registration_year      = $this->input->post('registration_year');
            
            if ($password !== $confirm_password) {
                $this->session->set_flashdata('password_error', 'Password not Matched.');
                $this->page();
            } else {

                $xml_data = "<?xml version='1.0' encoding='UTF-8'?>
                            <data>
                              <lead>
                                <key>6N4hgQGKDQv3espyCHqwJQNAON4GHqQH</key>
                                <leadgroup>59391</leadgroup>
                                <site>0</site>
                                <introducer>0</introducer>
                                <type></type>
                                <user></user>
                                <status></status>
                                <reference></reference>
                                <source></source>
                                <medium></medium>
                                <term></term>
                                <cost></cost>
                                <value></value>
                                <title></title>
                                <firstname>$first_name</firstname>
                                <lastname>$last_name</lastname>
                                <company>[String]</company>
                                <jobtitle>[String]</jobtitle>
                                <phone1>$contact_number</phone1>
                                <phone2></phone2>
                                <fax></fax>
                                <email>$email</email>
                                <address>$address</address>
                                <address2></address2>
                                <address3></address3>
                                <towncity>$city</towncity>
                                <postcode>$post_code</postcode>
                                <dobday>19</dobday>
                                <dobmonth>03</dobmonth>
                                <dobyear>1995</dobyear>
                                <contactphone></contactphone>
                                <contactsms></contactsms>
                                <contactemail></contactemail>
                                <contactmail></contactmail>
                                <contactfax></contactfax>
                                <contacttime></contacttime>
                                <data1>$password</data1>
                                <data2>$pco_license_number</data2>
                                <data3>$availability_schedule</data3>
                                <data4>$vehicle</data4>
                                <data5>$make</data5>
                                <data6>$model</data6>
                                <data7>$colour</data7>
                                <data8>$registration_year</data8>
                              </lead>
                            </data>
                            ";

                try {

                    $URL = "https://consumercreditjustice.flg360.co.uk/api/APILeadCreateUpdate.php";
                    $ch = curl_init($URL);

                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    $xml_data = str_replace('&', '&#38;', $xml_data);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                        'Content-Type: application/xml',
                        'Content-Length: ' . strlen($xml_data))
                    );

                    curl_setopt($ch, CURLOPT_POSTFIELDS, $xml_data);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

                    $output = curl_exec($ch);
                    $item = new SimpleXMLElement($output);
                    $hit_message = $item->item[0]->message;
                    $lead_id = $item->item[0]->id;

                    curl_close($ch);

                    $xml = simplexml_load_string($output, "SimpleXMLElement", LIBXML_NOCDATA);
                    $json = json_encode($xml);
                    $outputArray = json_decode($json, TRUE);


                    if ($hit_message == 'OK') {

                        $drivers_data = array(
                            "flg_id"                    => $lead_id,  
                            "first_name"                => $first_name,  
                            "last_name"                 => $last_name,  
                            "contact_number"            => $contact_number,  
                            "email"                     => $email,  
                            "password"                  => $password,  
                            "password_hash"             => password_hash($password, PASSWORD_DEFAULT),
                            "address"                   => $address,  
                            "city"                      => $city,  
                            "post_code"                 => $post_code,  
                            "pco_license_number"        => $pco_license_number,  
                            "availability_schedule"     => $availability_schedule,  
                            "is_driver_has_vehicle"     => $vehicle,  
                            "make"                      => $make,  
                            "model"                     => $model,  
                            "colour"                    => $colour,  
                            "registration_year"         => $registration_year,  
                            "status"                    => 'Active',  
                            "created_at"                => date('Y-m-d H:i:s'),  
                        );
                        
                        $get = $this->Mods->single_insert('driver_signup', $drivers_data);                        
                        
                        $message = "<html>
                                        <head>
                                            <style>
                                                table {
                                                   border-collapse: collapse;
                                                 }
                                                 th, td {
                                                   border: 1px solid #ccc;
                                                   padding: 10px;
                                                   text-align: left;
                                                 }
                                                 tr:nth-child(even) {
                                                   background-color: #eee;
                                                 }
                                                 tr:nth-child(odd) {
                                                   background-color: #fff;
                                                 }                                                   
                                            </style>
                                        </head>
                                        <body><h1>Driver - Signup Details</h1>";
                        //echo $_POST['drink'][0];

                        $message .= "<table>
								
								<tr>
                                                                    <td>FLG ID</td>
                                                                    <td>" . $lead_id . "</td>
								</tr>
                                                                
								<tr>
                                                                    <td>First Name</td>
                                                                    <td>" . $first_name . "</td>
								</tr>
                                                                
								<tr>
                                                                    <td>Last Name</td>
                                                                    <td>" . $last_name . "</td>
								</tr>
								
								<tr>
                                                                    <td>Contact Number</td>
                                                                    <td>" . $contact_number . "</td>
								</tr>
								
								<tr>
                                                                    <td>Email</td>
                                                                    <td>" . $email . "</td>
								</tr>
                                                                
								<tr>
                                                                    <td>Password</td>
                                                                    <td>" . $password . "</td>
								</tr>
								
								<tr>
                                                                    <td>Address</td>
                                                                    <td>" . $address . "</td>
								</tr>
								
								<tr>
                                                                    <td>City</td>
                                                                    <td>" . $city . "</td>
								</tr>

								<tr>
                                                                    <td>Post Code</td>
                                                                    <td>" . $post_code . "</td>
								</tr>

								<tr>
                                                                    <td>PCO License Number</td>
                                                                    <td>" . $pco_license_number . "</td>
								</tr>
								
								<tr>
                                                                    <td>Availability Schedule</td>
                                                                    <td>" . $availability_schedule . "</td>
								</tr>
								
								<tr>
                                                                    <td>Do you have Own/Rent a Vehicle</td>
                                                                    <td>" . $vehicle . "</td>
								</tr>
								
								<tr>
                                                                    <td>Make</td>
                                                                    <td>" . $make . "</td>
								</tr>
								
								<tr>
                                                                    <td>Model</td>
                                                                    <td>" . $model . "</td>
								</tr>
								
								<tr>
                                                                    <td>Colour</td>
                                                                    <td>" . $colour . "</td>
								</tr>
								
								<tr>
                                                                    <td>Registration Year</td>
                                                                    <td>" . $registration_year . "</td>
								</tr>
								
								</table></body>
                                    </html> ";
                        try {
                            $this->mailer->SMTPDebug = SMTP::DEBUG_SERVER;
                            $this->mailer->SMTPDebug = 0;
                            $this->mailer->isSMTP();
                            $this->mailer->Host = 'smtp.gmail.com';
                            $this->mailer->SMTPAuth = true;
                            $this->mailer->Username = 'diallermate46@gmail.com';
                            $this->mailer->Password = 'sjtweubpnhbmuaau';
                            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                            $this->mailer->Port = 587;

                            //Recipients

                            $this->mailer->setFrom('info@yabbie.co.uk', 'Yabbie');
//                            $this->mailer->addAddress('junaidsohail46@gmail.com');
//                            $this->mailer->addAddress('zohaib@arrowcarhire.co.uk');
                            $this->mailer->addAddress('sana@mediajunkie.onmicrosoft.com');
//                            $this->mailer->addAddress('faizan@claimline365.co.uk');

                            $this->mailer->isHTML(true);
                            $this->mailer->Subject = 'Driver - Signup Details';
                            $this->mailer->Body = $message;
                            
                            if ($this->mailer->send()){
                                $this->email_template($email, $first_name, $last_name);
                                redirect(base_url('thank-you'));
                            }
                            
                        } catch (Exception $e) {
                            
                            $this->session->set_flashdata('email_error', $e->getMessage());
                            $this->page();                            
                        }
                    } else {

                        $xmlToArrany = json_decode(json_encode($item), 1);
                        $technical_error[] = array($xmlToArrany['item']);

                        $this->session->set_flashdata('FLG_error', $technical_error);
                        $this->page();                            
                        
                    }
                } catch (Exception $exc) {
                    $technical_error[] = $exc->getMessage();
                    
                    $this->session->set_flashdata('FLG_error_API', $technical_error);
                    $this->page();                            

                }
                
            }
        }
    }
    
    public function price_match(){
        
        $this->form_validation->set_rules('first_name', 'first_name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('last_name', 'last_name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('email_address', 'Email Address', 'trim|required|valid_email|xss_clean');
        $this->form_validation->set_rules('phone_number', 'Phone Number', 'trim|required|max_length[11]|min_length[10]|xss_clean');
        $this->form_validation->set_rules('journey_from', 'Journey From', 'trim|required|xss_clean');
        $this->form_validation->set_rules('journey_to', 'Journey To', 'trim|required|xss_clean');
        $this->form_validation->set_rules('time', 'Time', 'trim|xss_clean');
        $this->form_validation->set_rules('vehicle_required', 'Vehicle Required', 'trim|required|xss_clean');
        $this->form_validation->set_rules('fare_quote', 'Fare Quote', 'trim|xss_clean');
        $this->form_validation->set_rules('fare_quote_received_from', 'Fare Quote Received From', 'trim|xss_clean');
        $this->form_validation->set_rules('number_of_passengers', 'Number of Passengers', 'trim|xss_clean');
        $this->form_validation->set_rules('hand_luggage', 'Hand Luggage', 'trim|xss_clean');
        $this->form_validation->set_rules('suitcases', 'Suitcases', 'trim|xss_clean');
        $this->form_validation->set_rules('child_seat_boosters_required', 'Child Seat Boosters Required', 'trim|xss_clean');
        $this->form_validation->set_rules('additional_notes', 'Additional Notes', 'trim|xss_clean');

//        if ($this->form_validation->run() == FALSE) {
//            $this->page();
//        } else {
//
//            $ref_id                         = "Yabbie-PMB-" . mt_rand(123456, 987654);
//            $name                           = $this->input->post('name');
//            $email_address                  = $this->input->post('email_address');
//            $phone_number                   = $this->input->post('phone_number');
//            $journey_from                   = $this->input->post('journey_from');
//            $journey_to                     = $this->input->post('journey_to');
//            $time                           = $this->input->post('time');
//            $vehicle_required               = $this->input->post('vehicle_required');
//            $fare_quote                     = $this->input->post('fare_quote');
//            $fare_quote_received_from       = $this->input->post('fare_quote_received_from');
//            $number_of_passengers           = $this->input->post('number_of_passengers');
//            $hand_luggage                   = $this->input->post('hand_luggage');
//            $suitcases                      = $this->input->post('suitcases');
//            $child_seat_boosters_required   = $this->input->post('child_seat_boosters_required');
//            $additional_notes               = $this->input->post('additional_notes');
//            $created_at                     = date('Y-m-d H:i:s');
//            
//            $drivers_data = array(
//                
//                "flg_id"                            => '', 
//                "ref_id"                            => $ref_id,  
//                "name"                              => $name, 
//                "email_address"                     => $email_address,  
//                "phone_number"                      => $phone_number, 
//                "journey_from"                      => $journey_from, 
//                "journey_to"                        => $journey_to, 
//                "time"                              => $time, 
//                "vehicle_required"                  => $vehicle_required, 
//                "fare_quote"                        => $fare_quote, 
//                "fare_quote_received_from"          => $fare_quote_received_from, 
//                "number_of_passengers"              => $number_of_passengers, 
//                "hand_luggage"                      => $hand_luggage, 
//                "suitcases"                         => $suitcases, 
//                "child_seat_boosters_required"      => $child_seat_boosters_required, 
//                "additional_notes"                  => $additional_notes, 
//                "created_at"                        => $created_at,                 
//                
//            );
//
//            $get = $this->Mods->single_insert('price_match_bookings', $drivers_data);
//
//            $message = "<html>
//                                        <head>
//                                            <style>
//                                                table {
//                                                   border-collapse: collapse;
//                                                 }
//                                                 th, td {
//                                                   border: 1px solid #ccc;
//                                                   padding: 10px;
//                                                   text-align: left;
//                                                 }
//                                                 tr:nth-child(even) {
//                                                   background-color: #eee;
//                                                 }
//                                                 tr:nth-child(odd) {
//                                                   background-color: #fff;
//                                                 }                                                   
//                                            </style>
//                                        </head>
//                                        <body><h1>Yabbie - Price Match Booking</h1>";
//            //echo $_POST['drink'][0];
//
//            $message .= "<table>
//								
//								<tr>
//                                                                    <td>Ref ID</td>
//                                                                    <td>" . $ref_id . "</td>
//								</tr>
//                                                                
//								<tr>
//                                                                    <td>FLG ID</td>
//                                                                    <td>" . ' ' . "</td>
//								</tr>
//                                                                
//								<tr>
//                                                                    <td>Name</td>
//                                                                    <td>" . $name . "</td>
//								</tr>
//                                                                
//								<tr>
//                                                                    <td>Email Address</td>
//                                                                    <td>" . $email_address . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Phone Number</td>
//                                                                    <td>" . $phone_number . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Journey From</td>
//                                                                    <td>" . $journey_from . "</td>
//								</tr>
//                                                                
//								<tr>
//                                                                    <td>Journey To</td>
//                                                                    <td>" . $journey_to . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Time</td>
//                                                                    <td>" . $time . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Vehicle Required</td>
//                                                                    <td>" . $vehicle_required . "</td>
//								</tr>
//
//								<tr>
//                                                                    <td>Fare Quote</td>
//                                                                    <td>" . $fare_quote . "</td>
//								</tr>
//
//								<tr>
//                                                                    <td>Fare Quote Received from</td>
//                                                                    <td>" . $fare_quote_received_from . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Number of passengers</td>
//                                                                    <td>" . $number_of_passengers . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Hand Luggage</td>
//                                                                    <td>" . $hand_luggage . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Suitcases</td>
//                                                                    <td>" . $suitcases . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Child Seat Boosters Required</td>
//                                                                    <td>" . $child_seat_boosters_required . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Additional Notes</td>
//                                                                    <td>" . $additional_notes . "</td>
//								</tr>
//								
//								<tr>
//                                                                    <td>Created At</td>
//                                                                    <td>" . $created_at . "</td>
//								</tr>
//								
//								
//								</table></body>
//                                    </html> ";
//
//            try {
//                $this->mailer->SMTPDebug = SMTP::DEBUG_SERVER;
//                $this->mailer->SMTPDebug = 0;
//                $this->mailer->isSMTP();
//                $this->mailer->Host = 'smtp.gmail.com';
//                $this->mailer->SMTPAuth = true;
//                $this->mailer->Username = 'diallermate46@gmail.com';
//                $this->mailer->Password = 'sjtweubpnhbmuaau';
//                $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//                $this->mailer->Port = 587;
//
//                //Recipients
//
//                $this->mailer->setFrom('info@yabbie.co.uk', 'Yabbie');
//                $this->mailer->addAddress('junaidsohail46@gmail.com');
//                $this->mailer->addAddress('zohaib@arrowcarhire.co.uk');
//                $this->mailer->addAddress('sana@mediajunkie.onmicrosoft.com');
//                $this->mailer->addAddress('faizan@claimline365.co.uk');
//
//                $this->mailer->isHTML(true);
//                $this->mailer->Subject = 'Yabbie - Price Match Booking';
//                $this->mailer->Body = $message;
//
//                if ($this->mailer->send()) {
//                    redirect(base_url('thank-you'));
//                }
//            } catch (Exception $e) {
//
//                $this->session->set_flashdata('email_error', $e->getMessage());
//                $this->page();
//            }
//        }

        if ($this->form_validation->run() == FALSE) {
            $this->page();
        } else {

            $ref_id                         = "Yabbie-PMB-" . mt_rand(123456, 987654);
            $first_name                     = $this->input->post('first_name');
            $last_name                      = $this->input->post('last_name');
            $email_address                  = $this->input->post('email_address');
            $phone_number                   = $this->input->post('phone_number');
            $journey_from                   = $this->input->post('journey_from');
            $journey_to                     = $this->input->post('journey_to');
            $time                           = $this->input->post('time');
            $vehicle_required               = $this->input->post('vehicle_required');
            $fare_quote                     = $this->input->post('fare_quote');
            $fare_quote_received_from       = $this->input->post('fare_quote_received_from');
            $number_of_passengers           = $this->input->post('number_of_passengers');
            $hand_luggage                   = $this->input->post('hand_luggage');
            $suitcases                      = $this->input->post('suitcases');
            $child_seat_boosters_required   = $this->input->post('child_seat_boosters_required');
            $additional_notes               = $this->input->post('additional_notes');
            $created_at                     = date('Y-m-d H:i:s');

            $name = $first_name . ' ' . $last_name;
            
                $xml_data = '<?xml version="1.0" encoding="UTF-8"?>
                                <data>
                                  <lead>
                                    <key>6N4hgQGKDQv3espyCHqwJQNAON4GHqQH</key>
                                    <leadgroup>59942</leadgroup>
                                    <site>0</site>
                                    <introducer>0</introducer>
                                    <type></type>
                                    <user></user>
                                    <status></status>
                                    <reference></reference>
                                    <source>Yabbie price match</source>
                                    <medium>Yabbie Price Match</medium>
                                    <term></term>
                                    <cost></cost>
                                    <value></value>
                                    <title></title>
                                    <firstname>' . $first_name . '</firstname>
                                    <lastname>'. $last_name .'</lastname>
                                    <company></company>
                                    <jobtitle></jobtitle>
                                    <phone1>' . $phone_number . '</phone1>
                                    <phone2></phone2>
                                    <fax></fax>
                                    <email>' . $email_address . '</email>
                                    <address></address>
                                    <address2></address2>
                                    <address3></address3>
                                    <towncity></towncity>
                                    <postcode></postcode>
                                    <dobday></dobday>
                                    <dobmonth></dobmonth>
                                    <dobyear></dobyear>
                                    <contactphone>Yes</contactphone>
                                    <contactsms>Yes</contactsms>
                                    <contactemail>Yes</contactemail>
                                    <contactmail>Yes</contactmail>
                                    <contactfax>Yes</contactfax>
                                    <contacttime>Anytime</contacttime>
                                    <data1></data1>
                                    <data2></data2>
                                    <data3></data3>
                                    <data4></data4>
                                    <data5></data5>
                                    <data6></data6>
                                    <data7></data7>
                                    <data8></data8>
                                    <data9></data9>
                                    <data10></data10>
                                    <data11></data11>
                                    <data12></data12>
                                    <data13></data13>
                                    <data14></data14>
                                    <data15></data15>
                                    <data16></data16>
                                    <data17></data17>
                                    <data18></data18>
                                    <data19></data19>
                                    <data20></data20>
                                    <data21></data21>
                                    <data22></data22>
                                    <data23></data23>
                                    <data24></data24>
                                    <data25></data25>
                                    <data26></data26>
                                    <data27></data27>
                                    <data28></data28>
                                    <data29></data29>
                                    <data30></data30>
                                    <data31></data31>
                                    <data32>' . $name . '</data32>
                                    <data33>' . $email_address . '</data33>
                                    <data34>' . $phone_number . '</data34>
                                    <data35>'. $created_at .'</data35>
                                    <data36></data36>
                                    <data37></data37>
                                    <data38></data38>
                                    <data39>'. $journey_from .'</data39>
                                    <data40>' . $journey_to . '</data40>
                                    <data41>' . $time . '</data41>
                                    <data42>' . $vehicle_required . '</data42>
                                    <data43>' . $fare_quote . '</data43>
                                    <data44>' . $fare_quote_received_from . '</data44>
                                    <data45>' . $number_of_passengers . '</data45>
                                    <data46>' . $hand_luggage . '</data46>
                                    <data47>' . $suitcases . '</data47>
                                    <data48>' . $child_seat_boosters_required . '</data48>
                                    <data49>' . $additional_notes . '</data49>									
                                  </lead>
                                </data>';

                try {

                    $URL = "https://consumercreditjustice.flg360.co.uk/api/APILeadCreateUpdate.php";
                    $ch = curl_init($URL);

                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    $xml_data = str_replace('&', '&#38;', $xml_data);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                        'Content-Type: application/xml',
                        'Content-Length: ' . strlen($xml_data))
                    );

                    curl_setopt($ch, CURLOPT_POSTFIELDS, $xml_data);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

                    $output = curl_exec($ch);
                    $item = new SimpleXMLElement($output);
                    $hit_message = $item->item[0]->message;
                    $lead_id = $item->item[0]->id;

                    curl_close($ch);

                    $xml = simplexml_load_string($output, "SimpleXMLElement", LIBXML_NOCDATA);
                    $json = json_encode($xml);
                    $outputArray = json_decode($json, TRUE);

                    if ($hit_message == 'OK') {

            $drivers_data = array(
                
                "flg_id"                            => $lead_id, 
                "ref_id"                            => $ref_id,  
                "name"                              => $name, 
                "email_address"                     => $email_address,  
                "phone_number"                      => $phone_number, 
                "journey_from"                      => $journey_from, 
                "journey_to"                        => $journey_to, 
                "time"                              => $time, 
                "vehicle_required"                  => $vehicle_required, 
                "fare_quote"                        => $fare_quote, 
                "fare_quote_received_from"          => $fare_quote_received_from, 
                "number_of_passengers"              => $number_of_passengers, 
                "hand_luggage"                      => $hand_luggage, 
                "suitcases"                         => $suitcases, 
                "child_seat_boosters_required"      => $child_seat_boosters_required, 
                "additional_notes"                  => $additional_notes, 
                "created_at"                        => $created_at,                 
                
            );

            $get = $this->Mods->single_insert('price_match_bookings', $drivers_data);
                        
            $message = "<html>
                                        <head>
                                            <style>
                                                table {
                                                   border-collapse: collapse;
                                                 }
                                                 th, td {
                                                   border: 1px solid #ccc;
                                                   padding: 10px;
                                                   text-align: left;
                                                 }
                                                 tr:nth-child(even) {
                                                   background-color: #eee;
                                                 }
                                                 tr:nth-child(odd) {
                                                   background-color: #fff;
                                                 }                                                   
                                            </style>
                                        </head>
                                        <body><h1>Yabbie - Price Match Booking</h1>";
            //echo $_POST['drink'][0];

            $message .= "<table>
								
								<tr>
                                                                    <td>Ref ID</td>
                                                                    <td>" . $ref_id . "</td>
								</tr>
                                                                
								<tr>
                                                                    <td>FLG ID</td>
                                                                    <td>" . $lead_id . "</td>
								</tr>
                                                                
								<tr>
                                                                    <td>Name</td>
                                                                    <td>" . $name . "</td>
								</tr>
                                                                
								<tr>
                                                                    <td>Email Address</td>
                                                                    <td>" . $email_address . "</td>
								</tr>
								
								<tr>
                                                                    <td>Phone Number</td>
                                                                    <td>" . $phone_number . "</td>
								</tr>
								
								<tr>
                                                                    <td>Journey From</td>
                                                                    <td>" . $journey_from . "</td>
								</tr>
                                                                
								<tr>
                                                                    <td>Journey To</td>
                                                                    <td>" . $journey_to . "</td>
								</tr>
								
								<tr>
                                                                    <td>Time</td>
                                                                    <td>" . $time . "</td>
								</tr>
								
								<tr>
                                                                    <td>Vehicle Required</td>
                                                                    <td>" . $vehicle_required . "</td>
								</tr>

								<tr>
                                                                    <td>Fare Quote</td>
                                                                    <td>" . $fare_quote . "</td>
								</tr>

								<tr>
                                                                    <td>Fare Quote Received from</td>
                                                                    <td>" . $fare_quote_received_from . "</td>
								</tr>
								
								<tr>
                                                                    <td>Number of passengers</td>
                                                                    <td>" . $number_of_passengers . "</td>
								</tr>
								
								<tr>
                                                                    <td>Hand Luggage</td>
                                                                    <td>" . $hand_luggage . "</td>
								</tr>
								
								<tr>
                                                                    <td>Suitcases</td>
                                                                    <td>" . $suitcases . "</td>
								</tr>
								
								<tr>
                                                                    <td>Child Seat Boosters Required</td>
                                                                    <td>" . $child_seat_boosters_required . "</td>
								</tr>
								
								<tr>
                                                                    <td>Additional Notes</td>
                                                                    <td>" . $additional_notes . "</td>
								</tr>
								
								<tr>
                                                                    <td>Created At</td>
                                                                    <td>" . $created_at . "</td>
								</tr>
								
								
								</table></body>
                                    </html> ";
                        
                        try {
                            $this->mailer->SMTPDebug = SMTP::DEBUG_SERVER;
                            $this->mailer->SMTPDebug = 0;
                            $this->mailer->isSMTP();
                            $this->mailer->Host = 'smtp.gmail.com';
                            $this->mailer->SMTPAuth = true;
                            $this->mailer->Username = 'diallermate46@gmail.com';
                            $this->mailer->Password = 'sjtweubpnhbmuaau';
                            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                            $this->mailer->Port = 587;

                            //Recipients

                            $this->mailer->setFrom('info@yabbie.co.uk', 'Yabbie');
//                            $this->mailer->addAddress('junaidsohail46@gmail.com');
//                            $this->mailer->addAddress('zohaib@arrowcarhire.co.uk');
                            $this->mailer->addAddress('sana@mediajunkie.onmicrosoft.com');
//                            $this->mailer->addAddress('faizan@claimline365.co.uk');

                            $this->mailer->isHTML(true);
                            $this->mailer->Subject = 'Yabbie - Price Match Booking';
                            $this->mailer->Body = $message;
                            
                            if ($this->mailer->send()){
                                redirect(base_url('thank-you'));
                            }
                            
                        } catch (Exception $e) {
                            
                            $this->session->set_flashdata('email_error', $e->getMessage());
                            $this->page();                            
                        }
                    } else {

                        $xmlToArrany = json_decode(json_encode($item), 1);
                        $technical_error[] = array($xmlToArrany['item']);

                        $this->session->set_flashdata('FLG_error', $technical_error);
                        $this->page();                            
                        
                    }
                } catch (Exception $exc) {
                    $technical_error[] = $exc->getMessage();
                    
                    $this->session->set_flashdata('FLG_error_API', $technical_error);
                    $this->page();                            

                }
                
            }
                
        
    }
    
    public function driver_login(){

        $this->load->library('user_agent');

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|xss_clean');
        $this->form_validation->set_rules('pass', 'Password', 'trim|required|xss_clean');        

        if ($this->form_validation->run() == FALSE) {
            $this->login_form();
        } else {

            $this->load->model('Mods');
            
            $user_name  = $this->input->post('email');
            $password   = $this->input->post('pass');
            $data       = $this->Mods->login($user_name);
            
            if (isset($data[0]->password_hash)) {
                if (password_verify($password, $data[0]->password_hash)) {

                    $sess_data = array(

                        "driver_id"     => $data[0]->id,
                        "first_name"    => $data[0]->first_name,
                        "last_name"     => $data[0]->last_name,
                        "email"         => $data[0]->email,
                        
                    );

                    $this->session->set_userdata('driver_data', $sess_data);                    
                    redirect('dashboard');
                    
                } else {
                    $this->session->set_flashdata('error', 'Invalid password.');
                    $this->login_form();
                }
            } else {

                $this->session->set_flashdata('error', 'User Not Found! Complete the signup and Login again.');
                $this->login_form();
            }
        }
        
    }
    
    public function login_form() {

        $this->load->view('Yabbie_Front/head', $this->data);
        $this->load->view('Yabbie_Front/header');
        $this->load->view('Yabbie_Front/driver_login');
        $this->load->view('Yabbie_Front/footer');        
        
    }
    
    public function dashboard(){
        
        $driver_id                                          = $_SESSION['driver_data']['driver_id'];
        $get_application_record                             = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_applications', $condition = 'driver_id', $driver_id) : '';
        $get_driver_personal_documents_record               = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_personal_documents', $condition = 'driver_id', $driver_id) : '';
        $get_driver_vehicle_documents_record                = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_vehicle_documents', $condition = 'driver_id', $driver_id) : '';

        $this->data['get_application_record']               = $get_application_record;
        $this->data['get_driver_personal_documents_record'] = $get_driver_personal_documents_record;
        $this->data['get_driver_vehicle_documents_record']  = $get_driver_vehicle_documents_record;

        $application_code                                   = $get_application_record[0]->application_code;
        $this->data['application_code']                     = $application_code;
        
//        $sql_Pending_Verification_Docs      = "SELECT (count(profile_picture_status) + count(driving_license_status) + count(pco_license_status) + count(pco_card_status) + count(ni_number_status)) AS 'Pending_Verification_Docs' FROM `driver_personal_documents` WHERE (profile_picture_status = 'Pending Verification' OR driving_license_status = 'Pending Verification' OR pco_license_status = 'Pending Verification' OR pco_card_status = 'Pending Verification' OR ni_number_status = 'Pending Verification') AND driver_id = $driver_id";
        
        $sql_Pending_Verification_Docs      = "SELECT 
                                                    (SELECT COUNT(profile_picture_status) FROM driver_personal_documents WHERE profile_picture_status = 'Pending Verification' AND driver_id = $driver_id) AS 'Pending_Verification_Profile_Picture',
                                                    (SELECT COUNT(driving_license_status) FROM driver_personal_documents WHERE driving_license_status = 'Pending Verification' AND driver_id = $driver_id) AS 'Pending_Verification_Driving_License',
                                                    (SELECT COUNT(pco_license_status) FROM driver_personal_documents WHERE pco_license_status = 'Pending Verification' AND driver_id = $driver_id) AS 'Pending_Verification_PCO_License',
                                                    (SELECT COUNT(pco_card_status) FROM driver_personal_documents WHERE pco_card_status = 'Pending Verification' AND driver_id = $driver_id) AS 'Pending_Verification_PCO_Card',
                                                    (SELECT count(ni_number_status) FROM driver_personal_documents WHERE ni_number_status = 'Pending Verification' AND driver_id = $driver_id) AS 'Pending_Verification_NI_Number'
                                                FROM `driver_personal_documents` WHERE driver_id = $driver_id";
        
        $result_Pending_Verification_Docs   = $this->db->query($sql_Pending_Verification_Docs)->result();
        
        $sql_Verified_Docs      = "SELECT 
                                                    (SELECT COUNT(profile_picture_status) FROM driver_personal_documents WHERE profile_picture_status = 'Verified' AND driver_id = $driver_id) AS 'Verified_Profile_Picture',
                                                    (SELECT COUNT(driving_license_status) FROM driver_personal_documents WHERE driving_license_status = 'Verified' AND driver_id = $driver_id) AS 'Verified_Driving_License',
                                                    (SELECT COUNT(pco_license_status) FROM driver_personal_documents WHERE pco_license_status = 'Verified' AND driver_id = $driver_id) AS 'Verified_PCO_License',
                                                    (SELECT COUNT(pco_card_status) FROM driver_personal_documents WHERE pco_card_status = 'Verified' AND driver_id = $driver_id) AS 'Verified_PCO_Card',
                                                    (SELECT count(ni_number_status) FROM driver_personal_documents WHERE ni_number_status = 'Verified' AND driver_id = $driver_id) AS 'Verified_NI_Number'
                                                FROM `driver_personal_documents` WHERE driver_id = $driver_id";
        
        $result_Verified_Docs   = $this->db->query($sql_Verified_Docs)->result();
        
        $sql_Rejected_Docs      = "SELECT 
                                                    (SELECT COUNT(profile_picture_status) FROM driver_personal_documents WHERE profile_picture_status = 'Rejected' AND driver_id = $driver_id) AS 'Rejected_Profile_Picture',
                                                    (SELECT COUNT(driving_license_status) FROM driver_personal_documents WHERE driving_license_status = 'Rejected' AND driver_id = $driver_id) AS 'Rejected_Driving_License',
                                                    (SELECT COUNT(pco_license_status) FROM driver_personal_documents WHERE pco_license_status = 'Rejected' AND driver_id = $driver_id) AS 'Rejected_PCO_License',
                                                    (SELECT COUNT(pco_card_status) FROM driver_personal_documents WHERE pco_card_status = 'Rejected' AND driver_id = $driver_id) AS 'Rejected_PCO_Card',
                                                    (SELECT count(ni_number_status) FROM driver_personal_documents WHERE ni_number_status = 'Rejected' AND driver_id = $driver_id) AS 'Rejected_NI_Number'
                                                FROM `driver_personal_documents` WHERE driver_id = $driver_id";
        
        $result_Rejected_Docs   = $this->db->query($sql_Rejected_Docs)->result();
        
////////////////////////////////////////////////////////////////////////////////
        
        $sql_Pending_Verification_vehicle_Docs      = "SELECT 
                                                        (SELECT count(vehicle_logbook_status) FROM driver_vehicle_documents WHERE vehicle_logbook_status = 'Pending Verification' AND driver_id = $driver_id) AS 'Pending_Verification_Vehicle_Logbook', 
                                                        (SELECT count(mot_certificate_status) FROM driver_vehicle_documents WHERE mot_certificate_status = 'Pending Verification' AND driver_id = $driver_id)  AS 'Pending_Verification_MOT_Certificate', 
                                                        (SELECT count(insurance_certificate_status) FROM driver_vehicle_documents WHERE insurance_certificate_status = 'Pending Verification' AND driver_id = $driver_id) AS 'Pending_Verification_Insurance_Certificate', 
                                                        (SELECT count(phv_certificate_status) FROM driver_vehicle_documents WHERE phv_certificate_status = 'Pending Verification' AND driver_id = $driver_id)  AS 'Pending_Verification_PHV_Certificate',
                                                        (SELECT count(vehicle_picture_status) FROM driver_vehicle_documents WHERE vehicle_picture_status = 'Pending Verification' AND driver_id = $driver_id)  AS 'Pending_Verification_Vehicle_Picture'
                                                    FROM driver_vehicle_documents WHERE driver_id = $driver_id";
        
        $result_Pending_Verification_vehicle_Docs   = $this->db->query($sql_Pending_Verification_vehicle_Docs)->result();
        
        $sql_Verified_vehicle_Docs      = "SELECT 
                                                        (SELECT count(vehicle_logbook_status) FROM driver_vehicle_documents WHERE vehicle_logbook_status = 'Verified' AND driver_id = $driver_id) AS 'Verified_Vehicle_Logbook', 
                                                        (SELECT count(mot_certificate_status) FROM driver_vehicle_documents WHERE mot_certificate_status = 'Verified' AND driver_id = $driver_id)  AS 'Verified_MOT_Certificate', 
                                                        (SELECT count(insurance_certificate_status) FROM driver_vehicle_documents WHERE insurance_certificate_status = 'Verified' AND driver_id = $driver_id) AS 'Verified_Insurance_Certificate', 
                                                        (SELECT count(phv_certificate_status) FROM driver_vehicle_documents WHERE phv_certificate_status = 'Verified' AND driver_id = $driver_id)  AS 'Verified_PHV_Certificate',
                                                        (SELECT count(vehicle_picture_status) FROM driver_vehicle_documents WHERE vehicle_picture_status = 'Verified' AND driver_id = $driver_id)  AS 'Verified_Vehicle_Picture'
                                                    FROM driver_vehicle_documents WHERE driver_id = $driver_id";
        
        $result_Verified_vehicle_Docs   = $this->db->query($sql_Verified_vehicle_Docs)->result();
        
        $sql_Rejected_vehicle_Docs      = "SELECT 
                                                        (SELECT count(vehicle_logbook_status) FROM driver_vehicle_documents WHERE vehicle_logbook_status = 'Rejected' AND driver_id = $driver_id) AS 'Rejected_Vehicle_Logbook', 
                                                        (SELECT count(mot_certificate_status) FROM driver_vehicle_documents WHERE mot_certificate_status = 'Rejected' AND driver_id = $driver_id)  AS 'Rejected_MOT_Certificate', 
                                                        (SELECT count(insurance_certificate_status) FROM driver_vehicle_documents WHERE insurance_certificate_status = 'Rejected' AND driver_id = $driver_id) AS 'Rejected_Insurance_Certificate', 
                                                        (SELECT count(phv_certificate_status) FROM driver_vehicle_documents WHERE phv_certificate_status = 'Rejected' AND driver_id = $driver_id)  AS 'Rejected_PHV_Certificate',
                                                        (SELECT count(vehicle_picture_status) FROM driver_vehicle_documents WHERE vehicle_picture_status = 'Rejected' AND driver_id = $driver_id)  AS 'Rejected_Vehicle_Picture'
                                                    FROM driver_vehicle_documents WHERE driver_id = $driver_id";
        
        $result_Rejected_vehicle_Docs   = $this->db->query($sql_Rejected_vehicle_Docs)->result();
        
        $pending_verification = array(
            $result_Pending_Verification_Docs[0]->Pending_Verification_Profile_Picture,
            $result_Pending_Verification_Docs[0]->Pending_Verification_Driving_License,
            $result_Pending_Verification_Docs[0]->Pending_Verification_PCO_License,
            $result_Pending_Verification_Docs[0]->Pending_Verification_PCO_Card,
            $result_Pending_Verification_Docs[0]->Pending_Verification_NI_Number,
            $result_Pending_Verification_vehicle_Docs[0]->Pending_Verification_Vehicle_Logbook,
            $result_Pending_Verification_vehicle_Docs[0]->Pending_Verification_MOT_Certificate,
            $result_Pending_Verification_vehicle_Docs[0]->Pending_Verification_Insurance_Certificate,
            $result_Pending_Verification_vehicle_Docs[0]->Pending_Verification_PHV_Certificate,
            $result_Pending_Verification_vehicle_Docs[0]->Pending_Verification_Vehicle_Picture,
        );
        
        $verified = array(
            $result_Verified_Docs[0]->Verified_Profile_Picture,
            $result_Verified_Docs[0]->Verified_Driving_License,
            $result_Verified_Docs[0]->Verified_PCO_License,
            $result_Verified_Docs[0]->Verified_PCO_Card,
            $result_Verified_Docs[0]->Verified_NI_Number,
            $result_Verified_vehicle_Docs[0]->Verified_Vehicle_Logbook,
            $result_Verified_vehicle_Docs[0]->Verified_MOT_Certificate,
            $result_Verified_vehicle_Docs[0]->Verified_Insurance_Certificate,
            $result_Verified_vehicle_Docs[0]->Verified_PHV_Certificate,
            $result_Verified_vehicle_Docs[0]->Verified_Vehicle_Picture,
        );
        
        $rejected = array(
            $result_Rejected_Docs[0]->Rejected_Profile_Picture,
            $result_Rejected_Docs[0]->Rejected_Driving_License,
            $result_Rejected_Docs[0]->Rejected_PCO_License,
            $result_Rejected_Docs[0]->Rejected_PCO_Card,
            $result_Rejected_Docs[0]->Rejected_NI_Number,
            $result_Rejected_vehicle_Docs[0]->Rejected_Vehicle_Logbook,
            $result_Rejected_vehicle_Docs[0]->Rejected_MOT_Certificate,
            $result_Rejected_vehicle_Docs[0]->Rejected_Insurance_Certificate,
            $result_Rejected_vehicle_Docs[0]->Rejected_PHV_Certificate,
            $result_Rejected_vehicle_Docs[0]->Rejected_Vehicle_Picture,            
        );
        
        if ($get_driver_vehicle_documents_record[0]->are_you_the_owner_of_the_vehicle == "Rental/Hire Vehicle"){

            $sql_Pending_Verification_vehicle_2_Docs      = "SELECT 
                                                                (SELECT count(hire_agreement_status) FROM driver_vehicle_documents WHERE hire_agreement_status = 'Pending Verification' AND driver_id = $driver_id)  AS 'Pending_Verification_Hire_Agreement',
                                                                (SELECT count(permission_letter_status) FROM driver_vehicle_documents WHERE permission_letter_status = 'Pending Verification' AND driver_id = $driver_id)  AS 'Pending_Verification_Permission_Letter'
                                                            FROM driver_vehicle_documents WHERE driver_id = $driver_id";

            $result_Pending_Verification_vehicle_2_Docs   = $this->db->query($sql_Pending_Verification_vehicle_2_Docs)->result();

            $sql_Verified_vehicle_2_Docs      = "SELECT 
                                                    (SELECT count(hire_agreement_status) FROM driver_vehicle_documents WHERE hire_agreement_status = 'Verified' AND driver_id = $driver_id)  AS 'Verified_Hire_Agreement',
                                                    (SELECT count(permission_letter_status) FROM driver_vehicle_documents WHERE permission_letter_status = 'Verified' AND driver_id = $driver_id)  AS 'Verified_Permission_Letter'
                                                FROM driver_vehicle_documents WHERE driver_id = $driver_id";

            $result_Verified_vehicle_2_Docs   = $this->db->query($sql_Verified_vehicle_2_Docs)->result();

            $sql_Rejected_vehicle_2_Docs      = "SELECT 
                                                    (SELECT count(hire_agreement_status) FROM driver_vehicle_documents WHERE hire_agreement_status = 'Rejected' AND driver_id = $driver_id)  AS 'Rejected_Hire_Agreement',
                                                    (SELECT count(permission_letter_status) FROM driver_vehicle_documents WHERE permission_letter_status = 'Rejected' AND driver_id = $driver_id)  AS 'Rejected_Permission_Letter'
                                                FROM driver_vehicle_documents WHERE driver_id = $driver_id";

            $result_Rejected_vehicle_2_Docs   = $this->db->query($sql_Rejected_vehicle_2_Docs)->result();

            $pending_verification[] = $result_Pending_Verification_vehicle_2_Docs[0]->Pending_Verification_Hire_Agreement;
            $pending_verification[] = $result_Pending_Verification_vehicle_2_Docs[0]->Pending_Verification_Permission_Letter;

            $verified[] = $result_Verified_vehicle_2_Docs[0]->Verified_Hire_Agreement;
            $verified[] = $result_Verified_vehicle_2_Docs[0]->Verified_Permission_Letter;

            $rejected[] = $result_Rejected_vehicle_2_Docs[0]->Rejected_Hire_Agreement;
            $rejected[] = $result_Rejected_vehicle_2_Docs[0]->Rejected_Permission_Letter;
            
        }
        
        $this->data['count_of_application']              = count($get_application_record[0]);
        $this->data['count_of_pending_verification']     = array_sum($pending_verification);
        $this->data['count_of_verified']                 = array_sum($verified);
        $this->data['count_of_rejected']                 = array_sum($rejected);
        
        $this->load->view('Yabbie_Front/head', $this->data);
        $this->load->view('Yabbie_Front/header');

        $this->load->view('Yabbie_Front/driver_panel/header');
        $this->load->view('Yabbie_Front/driver_panel/aside');
        $this->load->view('Yabbie_Front/driver_panel/dashboard');
        $this->load->view('Yabbie_Front/driver_panel/footer');
        
        $this->load->view('Yabbie_Front/footer');                
        
    }

    public function my_profile(){
        
        $driver_id                  = $_SESSION['driver_data']['driver_id'];        
        $driver_data                = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_signup', $condition = 'id', $driver_id) : '';
        $this->data['driver_data']  = isset($driver_data) ? $driver_data[0] : '';
        
        $this->form_validation->set_rules('first_name', 'First Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('contact_number', 'Contact Number', 'trim|required|max_length[11]|min_length[10]|xss_clean');
        $this->form_validation->set_rules('email', 'email', 'trim|required|valid_email|xss_clean');
        $this->form_validation->set_rules('address', 'Address', 'trim|required|xss_clean');
        $this->form_validation->set_rules('city', 'City', 'trim|required|xss_clean');
        $this->form_validation->set_rules('post_code', 'Post Code', 'trim|required|xss_clean');
        $this->form_validation->set_rules('pco_license_number', 'PCO License Number', 'trim|required|xss_clean');
        $this->form_validation->set_rules('vehicle', 'Vehicle', 'trim|required|xss_clean');
        
        if ($this->form_validation->run() == FALSE) {
            $this->my_profile_form();
        } else {
            
            $first_name             = $this->input->post('first_name');
            $last_name              = $this->input->post('last_name');
            $contact_number         = $this->input->post('contact_number');
            $email                  = $this->input->post('email');
            $address                = $this->input->post('address');
            $city                   = $this->input->post('city');
            $post_code              = $this->input->post('post_code');
            $pco_license_number     = $this->input->post('pco_license_number');
            $availability_schedule  = $this->input->post('availability_schedule');
            $vehicle                = $this->input->post('vehicle');
            $make                   = $this->input->post('make');
            $model                  = $this->input->post('model');
            $colour                 = $this->input->post('colour');
            $registration_year      = $this->input->post('registration_year');

            $drivers_data = array(
                "first_name"                => $first_name,
                "last_name"                 => $last_name,
                "contact_number"            => $contact_number,
                "email"                     => $email,
                "address"                   => $address,
                "city"                      => $city,
                "post_code"                 => $post_code,
                "pco_license_number"        => $pco_license_number,
                "availability_schedule"     => $availability_schedule,
                "is_driver_has_vehicle"     => $vehicle,
                "make"                      => $make,
                "model"                     => $model,
                "colour"                    => $colour,
                "registration_year"         => $registration_year,
                "updated_at"                => date('Y-m-d H:i:s'),
            );
            
            $reset_pass = $this->Mods->update($table_name = 'driver_signup', $conditionField = array('id' => $driver_id), $permissionId = $driver_id, $data = $drivers_data);                    
                    
            $this->session->set_flashdata('Success', 'You Profile is Updated.');
            redirect('my_profile');
            
        }
        
    }
    
    public function my_profile_form(){
        
        $this->load->view('Yabbie_Front/head', $this->data);
        $this->load->view('Yabbie_Front/header');

        $this->load->view('Yabbie_Front/driver_panel/header');
        $this->load->view('Yabbie_Front/driver_panel/aside');
        $this->load->view('Yabbie_Front/driver_panel/my_profile');
        $this->load->view('Yabbie_Front/driver_panel/footer');
        
        $this->load->view('Yabbie_Front/footer');                
        
    }

    public function reset_password(){
        
        $this->load->library('user_agent');

        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'trim|required|xss_clean');        

        if ($this->form_validation->run() == FALSE) {
            $this->reset_password_form();
        } else {

            $this->load->model('Mods');
            
            $password           = $this->input->post('password');
            $confirm_password   = $this->input->post('confirm_password');
            

                if ($password == $confirm_password) {

                    $driver_id = $_SESSION['driver_data']['driver_id'];
                    
                    $sess_data = array(

                        "password"                  => $password,  
                        "password_hash"             => password_hash($password, PASSWORD_DEFAULT),
                        "updated_at"                => date('Y-m-d H:i:s')
                        
                    );

                    $reset_pass = $this->Mods->update($table_name = 'driver_signup', $conditionField = array('id' => $driver_id), $permissionId = $driver_id, $data = $sess_data);                    
                    
                    $this->session->set_flashdata('Success', 'Password Reset.');
                    redirect('reset_password');
                    
                } else {
                    $this->session->set_flashdata('error', 'Password Not Match with Confirm Password.');
                    $this->reset_password_form();
                }
            
        }        
        
    }

    public function reset_password_form(){
        
        $this->load->view('Yabbie_Front/head', $this->data);
        $this->load->view('Yabbie_Front/header');

        $this->load->view('Yabbie_Front/driver_panel/header');
        $this->load->view('Yabbie_Front/driver_panel/aside');
        $this->load->view('Yabbie_Front/driver_panel/reset_password');
        $this->load->view('Yabbie_Front/driver_panel/footer');
        
        $this->load->view('Yabbie_Front/footer');                
        
    }
    
    public function my_application(){

        $driver_id                                          = $_SESSION['driver_data']['driver_id'];
        $get_application_record                             = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_applications', $condition = 'driver_id', $driver_id) : '';
        $get_driver_personal_documents_record               = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_personal_documents', $condition = 'driver_id', $driver_id) : '';
        $get_driver_vehicle_documents_record                = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_vehicle_documents', $condition = 'driver_id', $driver_id) : '';

        $this->data['get_application_record']               = $get_application_record;
        $this->data['get_driver_personal_documents_record'] = $get_driver_personal_documents_record;
        $this->data['get_driver_vehicle_documents_record']  = $get_driver_vehicle_documents_record;
        
        $this->load->view('Yabbie_Front/head', $this->data);
        $this->load->view('Yabbie_Front/header');

        $this->load->view('Yabbie_Front/driver_panel/header');
        $this->load->view('Yabbie_Front/driver_panel/aside');
        $this->load->view('Yabbie_Front/driver_panel/my_application');
        $this->load->view('Yabbie_Front/driver_panel/footer');
        
        $this->load->view('Yabbie_Front/footer');                
        
    }

    public function my_documents(){

        $driver_id                                          = $_SESSION['driver_data']['driver_id'];
        $get_application_record                             = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_applications', $condition = 'driver_id', $driver_id) : '';
        $get_driver_personal_documents_record               = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_personal_documents', $condition = 'driver_id', $driver_id) : '';
        $get_driver_vehicle_documents_record                = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_vehicle_documents', $condition = 'driver_id', $driver_id) : '';

        $this->data['get_application_record']               = $get_application_record;
        $this->data['get_driver_personal_documents_record'] = $get_driver_personal_documents_record;
        $this->data['get_driver_vehicle_documents_record']  = $get_driver_vehicle_documents_record;

        $application_code                                   = $get_application_record[0]->application_code;
        $this->data['application_code']                     = $application_code;
        
        $this->load->view('Yabbie_Front/head', $this->data);
        $this->load->view('Yabbie_Front/header');

        $this->load->view('Yabbie_Front/driver_panel/header');
        $this->load->view('Yabbie_Front/driver_panel/aside');
        $this->load->view('Yabbie_Front/driver_panel/My_Documents');
        $this->load->view('Yabbie_Front/driver_panel/footer');
        
        $this->load->view('Yabbie_Front/footer');                
        
    }

    public function upload_documents(){

        $driver_id                              = $_SESSION['driver_data']['driver_id'];
        $get_application_record                 = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_applications', $condition = 'driver_id', $driver_id) : '';
        $get_driver_record                      = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_signup', $condition = 'id', $driver_id) : '';
        $get_driver_personal_documents_record   = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_personal_documents', $condition = 'driver_id', $driver_id) : '';
        $get_driver_vehicle_documents_record    = ($driver_id) ? $this->Mods->getIdByName($table_name = 'driver_vehicle_documents', $condition = 'driver_id', $driver_id) : '';

//        echo "<pre>";
//        print_r($get_driver_vehicle_documents_record);
//        die();
        
        $this->data['get_application_record']               = $get_application_record;
        $this->data['get_driver_personal_documents_record'] = $get_driver_personal_documents_record;
        $this->data['get_driver_vehicle_documents_record']  = $get_driver_vehicle_documents_record;
        
        if (isset($_POST['submit_documents'])) {
            
            $file_names                     = array();
            $file_errors                    = array();

            $allowedTypes                   = array(
                                                'image/gif',
                                                'image/jpeg',
                                                'image/pjpeg',
                                                'image/png',
                                                'image/x-png',
                                                'application/doc',
                                                'application/msword',
                                                'application/pdf',
                                                'text/plain',
                                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                                'application/vnd.ms-excel',
                                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                                'image/gif',
                                                'image/jpeg',
                                                'image/pjpeg',
                                                'image/png', 'image/x-png'
                                            );

            // File validation;

            if (isset($_FILES['profile_picture'])){
                if ($this->ValidateDoc_with_empty_check($allowedTypes, $file_name = 'profile_picture', $error_name = "profile_picture", $field_name = "Profile Picture")) {
                    $file_errors['profile_picture_error'] = $this->ValidateDoc_with_empty_check($allowedTypes, $file_name = 'profile_picture', $error_name = "profile_picture", $field_name = "Profile Picture");
                }
            }
            
            if ($this->ValidateDoc($allowedTypes, $file_name = 'driving_license_front', $error_name = "driving_license_front", $field_name = "Driving License Front")) {
                $file_errors['driving_license_front_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'driving_license_front', $error_name = "driving_license_front", $field_name = "Driving License Front");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'driving_license_back', $error_name = "driving_license_back", $field_name = "Driving License Back")) {
                $file_errors['driving_license_back_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'driving_license_back', $error_name = "driving_license_back", $field_name = "Driving License Back");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'pco_license_certificate', $error_name = "pco_license_certificate", $field_name = "PCO License Certificate")) {
                $file_errors['pco_license_certificate_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'pco_license_certificate', $error_name = "pco_license_certificate", $field_name = "PCO License Certificate");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'pco_card_front', $error_name = "pco_card_front", $field_name = "PCO Card Front")) {
                $file_errors['pco_card_front_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'pco_card_front', $error_name = "pco_card_front", $field_name = "PCO Card Front");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'pco_card_back', $error_name = "pco_card_back", $field_name = "PCO Card Back")) {
                $file_errors['pco_card_back_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'pco_card_back', $error_name = "pco_card_back", $field_name = "PCO Card Back");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'ni_number', $error_name = "ni_number", $field_name = "NI Number")) {
                $file_errors['ni_number_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'ni_number', $error_name = "ni_number", $field_name = "NI Number");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'vehicle_logbook_vfive_page_one', $error_name = "vehicle_logbook_vfive_page_one", $field_name = "Vehicle Logbook V5 (Page 1)")) {
                $file_errors['vehicle_logbook_vfive_page_one_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'vehicle_logbook_vfive_page_one', $error_name = "vehicle_logbook_vfive_page_one", $field_name = "Vehicle Logbook V5 (Page 1)");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'vehicle_logbook_vfive_page_two', $error_name = "vehicle_logbook_vfive_page_two", $field_name = "Vehicle Logbook V5 (Page 2)")) {
                $file_errors['vehicle_logbook_vfive_page_two_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'vehicle_logbook_vfive_page_two', $error_name = "vehicle_logbook_vfive_page_two", $field_name = "Vehicle Logbook V5 (Page 2)");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'vehicle_logbook_vfive_page_three', $error_name = "vehicle_logbook_vfive_page_three", $field_name = "Vehicle Logbook V5 (Page 3)")) {
                $file_errors['vehicle_logbook_vfive_page_three_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'vehicle_logbook_vfive_page_three', $error_name = "vehicle_logbook_vfive_page_three", $field_name = "Vehicle Logbook V5 (Page 3)");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'mot_certificate', $error_name = "mot_certificate", $field_name = "MOT Certificate")) {
                $file_errors['mot_certificate_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'mot_certificate', $error_name = "mot_certificate", $field_name = "MOT Certificate");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'insurance_certificate', $error_name = "insurance_certificate", $field_name = "Insurance Certificate")) {
                $file_errors['insurance_certificate_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'insurance_certificate', $error_name = "insurance_certificate", $field_name = "Insurance Certificate");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'phv_certificate', $error_name = "phv_certificate", $field_name = "PHV Certificate")) {
                $file_errors['phv_certificate_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'phv_certificate', $error_name = "phv_certificate", $field_name = "PHV Certificate");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'vehicle_picture', $error_name = "vehicle_picture", $field_name = "Vehicle Picture")) {
                $file_errors['vehicle_picture_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'vehicle_picture', $error_name = "vehicle_picture", $field_name = "Vehicle Picture");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'hire_agreement', $error_name = "hire_agreement", $field_name = "Hire Agreement")) {
                $file_errors['hire_agreement_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'hire_agreement', $error_name = "hire_agreement", $field_name = "Hire Agreement");
            }

            if ($this->ValidateDoc($allowedTypes, $file_name = 'permission_letter', $error_name = "permission_letter", $field_name = "Permission Letter")) {
                $file_errors['permission_letter_error'] = $this->ValidateDoc($allowedTypes, $file_name = 'permission_letter', $error_name = "permission_letter", $field_name = "Permission Letter");
            }
            
            if (count($file_errors) > 0) {
                $this->data['form_errors'] = $file_errors;
                $this->upload_documents_form();
            } else {
                
                $driver_id                      = $_SESSION['driver_data']['driver_id'];
                $ach_lead_ref                   = "Yabbie-APP-" . mt_rand(123456, 987654);
                $seniro                         = $this->input->post('seniro');
                $first_name                     = $_SESSION['driver_data']['first_name'];
                $last_name                      = $_SESSION['driver_data']['last_name'];
                $application_name               = "Yabbie Driver Request ($first_name $last_name - Driver Documents)";
                
                $application_data = array(
                    
                    "application_code"      => !isset($get_application_record[0]) ? $ach_lead_ref : $get_application_record[0]->application_code, 
                    "driver_id"             => !isset($get_application_record[0]) ? $driver_id : $get_application_record[0]->driver_id, 
                    "application_name"      => !isset($get_application_record[0]) ? $application_name : $get_application_record[0]->application_name, 
                    "application_status"    => !isset($get_application_record[0]) ? "Pending Verification" : $get_application_record[0]->application_status, 
                    "created_at"            => !isset($get_application_record[0]) ? date("Y-m-d H:i:s") : $get_application_record[0]->created_at, 
                    
                );
 
                if (!isset($get_application_record[0])){
                    $driver_application_insrt           = $this->Mods->single_insert('driver_applications', $application_data);                        
                }else{
                   $driver_application_insrt           = $this->Mods->update($table_name = 'driver_applications', $conditionField = array('application_id' => $get_application_record[0]->application_id), $permissionId = $get_application_record[0]->application_id, $data = $application_data);                                        
                }
                
                $get_driver_application_record      = ($driver_application_insrt) ? $this->Mods->getIdByName($table_name = 'driver_applications', $condition = 'application_id', $driver_application_insrt) : '';        

                $yabbie_application_ref             = $get_driver_application_record[0]->application_code;
                
                // Driver Personal Documents Directories

                $profile_picture_dir            = "uploads/driver_personal_documents/profile_picture/" . $yabbie_application_ref . "/";
                $driving_license_dir            = "uploads/driver_personal_documents/driving_license/" . $yabbie_application_ref . "/";
                $pco_license_certificate_dir    = "uploads/driver_personal_documents/pco_license_certificate/" . $yabbie_application_ref . "/";
                $pco_card_dir                   = "uploads/driver_personal_documents/pco_card/" . $yabbie_application_ref . "/";
                $ni_number_dir                  = "uploads/driver_personal_documents/ni_number/" . $yabbie_application_ref . "/";

                // Driver vehicle Documents Directories

                $vehicle_logbook_dir            = "uploads/driver_vehicle_documents/vehicle_logbook/" . $yabbie_application_ref . "/";
                $mot_certificate_dir            = "uploads/driver_vehicle_documents/mot_certificate/" . $yabbie_application_ref . "/";
                $insurance_certificate_dir      = "uploads/driver_vehicle_documents/insurance_certificate/" . $yabbie_application_ref . "/";
                $phv_certificate_dir            = "uploads/driver_vehicle_documents/phv_certificate/" . $yabbie_application_ref . "/";
                $vehicle_pictures_dir           = "uploads/driver_vehicle_documents/vehicle_pictures/" . $yabbie_application_ref . "/";
                $hire_agreement_dir             = "uploads/driver_vehicle_documents/hire_agreement/" . $yabbie_application_ref . "/";
                $permission_letter_dir          = "uploads/driver_vehicle_documents/permission_letter/" . $yabbie_application_ref . "/";
                
                $profile_picture                    = (@$_FILES['profile_picture']['name']) ? $this->uploadDoc($upload_dir = $profile_picture_dir, $file_name = "profile_picture", $yabbie_application_ref) : '';
                $driving_license_front              = (@$_FILES['driving_license_front']['name']) ? $this->uploadDoc($upload_dir = $driving_license_dir, $file_name = "driving_license_front", $yabbie_application_ref) : '';
                $driving_license_back               = (@$_FILES['driving_license_back']['name']) ? $this->uploadDoc($upload_dir = $driving_license_dir, $file_name = "driving_license_back", $yabbie_application_ref) : '';
                $pco_license_certificate            = (@$_FILES['pco_license_certificate']['name']) ? $this->uploadDoc($upload_dir = $pco_license_certificate_dir, $file_name = "pco_license_certificate", $yabbie_application_ref) : '';
                $pco_card_front                     = (@$_FILES['pco_card_front']['name']) ? $this->uploadDoc($upload_dir = $pco_card_dir, $file_name = "pco_card_front", $yabbie_application_ref) : '';
                $pco_card_back                      = (@$_FILES['pco_card_back']['name']) ? $this->uploadDoc($upload_dir = $pco_card_dir, $file_name = "pco_card_back", $yabbie_application_ref) : '';
                $ni_number                          = (@$_FILES['ni_number']['name']) ? $this->uploadDoc($upload_dir = $ni_number_dir, $file_name = "ni_number", $yabbie_application_ref) : '';
                
                $vehicle_logbook_vfive_page_one     = (@$_FILES['vehicle_logbook_vfive_page_one']['name']) ? $this->uploadDoc($upload_dir = $vehicle_logbook_dir, $file_name = "vehicle_logbook_vfive_page_one", $yabbie_application_ref) : '';
                $vehicle_logbook_vfive_page_two     = (@$_FILES['vehicle_logbook_vfive_page_two']['name']) ? $this->uploadDoc($upload_dir = $vehicle_logbook_dir, $file_name = "vehicle_logbook_vfive_page_two", $yabbie_application_ref) : '';
                $vehicle_logbook_vfive_page_three   = (@$_FILES['vehicle_logbook_vfive_page_three']['name']) ? $this->uploadDoc($upload_dir = $vehicle_logbook_dir, $file_name = "vehicle_logbook_vfive_page_three", $yabbie_application_ref) : '';
                $mot_certificate                    = (@$_FILES['mot_certificate']['name']) ? $this->uploadDoc($upload_dir = $mot_certificate_dir, $file_name = "mot_certificate", $yabbie_application_ref) : '';
                $insurance_certificate              = (@$_FILES['insurance_certificate']['name']) ? $this->uploadDoc($upload_dir = $insurance_certificate_dir, $file_name = "insurance_certificate", $yabbie_application_ref) : '';
                $phv_certificate                    = (@$_FILES['phv_certificate']['name']) ? $this->uploadDoc($upload_dir = $phv_certificate_dir, $file_name = "phv_certificate", $yabbie_application_ref) : '';
                $vehicle_picture                    = (@$_FILES['vehicle_picture']['name']) ? $this->uploadDoc($upload_dir = $vehicle_pictures_dir, $file_name = "vehicle_picture", $yabbie_application_ref) : '';
                $hire_agreement                     = (@$_FILES['hire_agreement']['name']) ? $this->uploadDoc($upload_dir = $hire_agreement_dir, $file_name = "hire_agreement", $yabbie_application_ref) : '';
                $permission_letter                  = (@$_FILES['permission_letter']['name']) ? $this->uploadDoc($upload_dir = $permission_letter_dir, $file_name = "permission_letter", $yabbie_application_ref) : '';
                
                if (!isset($get_driver_personal_documents_record[0])){
                    
                $driver_personal_documents_data = array(
                    
                                                    "driver_id"                     => $driver_id, 
                                                    "driver_application_id"         => $driver_application_insrt, 
                                                    "profile_picture"               => ($profile_picture) ? $profile_picture : "", 
                                                    "profile_picture_status"        => ($profile_picture) ? "Pending Verification" : "", 
                                                    "driving_license_front"         => ($driving_license_front) ? $driving_license_front : "", 
                                                    "driving_license_back"          => ($driving_license_back) ? $driving_license_back : "", 
                                                    "driving_license_status"        => ($driving_license_front || $driving_license_back) ? "Pending Verification" : "", 
                                                    "pco_license_certificate"       => ($pco_license_certificate) ? $pco_license_certificate : "", 
                                                    "pco_license_status"            => ($pco_license_certificate) ? "Pending Verification" : "", 
                                                    "pco_card_front"                => ($pco_card_front) ? $pco_card_front : "", 
                                                    "pco_card_back"                 => ($pco_card_back) ? $pco_card_back : "", 
                                                    "pco_card_status"               => ($pco_card_front || $pco_card_back) ? "Pending Verification" : "", 
                                                    "ni_number"                     => ($ni_number) ? $ni_number : "", 
                                                    "ni_number_status"              => ($ni_number) ? "Pending Verification" : ""

                                                );
                
                
                    $driver_personal_documents_insrt    = $this->Mods->single_insert('driver_personal_documents', $driver_personal_documents_data);                                            
                }else{
                    
                $driver_personal_documents_data = array(
                    
                                                    "driver_id"                     => $driver_id, 
                                                    "driver_application_id"         => $driver_application_insrt, 
                                                    "profile_picture"               => ($profile_picture) || !isset($get_driver_personal_documents_record[0]) ? $profile_picture : $get_driver_personal_documents_record[0]->profile_picture, 
                                                    "profile_picture_status"        => ($profile_picture) || !isset($get_driver_personal_documents_record[0]) ? "Pending Verification" : $get_driver_personal_documents_record[0]->profile_picture_status, 
                                                    "driving_license_front"         => ($driving_license_front) || !isset($get_driver_personal_documents_record[0]) ? $driving_license_front : $get_driver_personal_documents_record[0]->driving_license_front, 
                                                    "driving_license_back"          => ($driving_license_back) || !isset($get_driver_personal_documents_record[0]) ? $driving_license_back : $get_driver_personal_documents_record[0]->driving_license_back, 
                                                    "driving_license_status"        => ($driving_license_front || $driving_license_back) || !isset($get_driver_personal_documents_record[0]) ? "Pending Verification" : $get_driver_personal_documents_record[0]->driving_license_status, 
                                                    "pco_license_certificate"       => ($pco_license_certificate) || !isset($get_driver_personal_documents_record[0]) ? $pco_license_certificate : $get_driver_personal_documents_record[0]->pco_license_certificate, 
                                                    "pco_license_status"            => ($pco_license_certificate) || !isset($get_driver_personal_documents_record[0]) ? "Pending Verification" : $get_driver_personal_documents_record[0]->pco_license_status, 
                                                    "pco_card_front"                => ($pco_card_front) || !isset($get_driver_personal_documents_record[0]) ? $pco_card_front : $get_driver_personal_documents_record[0]->pco_card_front, 
                                                    "pco_card_back"                 => ($pco_card_back) || !isset($get_driver_personal_documents_record[0]) ? $pco_card_back : $get_driver_personal_documents_record[0]->pco_card_back, 
                                                    "pco_card_status"               => ($pco_card_front || $pco_card_back) || !isset($get_driver_personal_documents_record[0]) ? "Pending Verification" : $get_driver_personal_documents_record[0]->pco_card_status, 
                                                    "ni_number"                     => ($ni_number) || !isset($get_driver_personal_documents_record[0]) ? $ni_number : $get_driver_personal_documents_record[0]->ni_number, 
                                                    "ni_number_status"              => ($ni_number) || !isset($get_driver_personal_documents_record[0]) ? "Pending Verification" : $get_driver_personal_documents_record[0]->ni_number_status 

                                                );
                    
                    $driver_personal_documents_insrt    = $this->Mods->update($table_name = 'driver_personal_documents', $conditionField = array('id' => $get_driver_personal_documents_record[0]->id), $permissionId = $get_driver_personal_documents_record[0]->id, $data = $driver_personal_documents_data);                                                            
                }
                

                
                if (!isset($get_driver_vehicle_documents_record[0])){

                $driver_vehicle_documents_data = array(
                                                    "driver_id"                         => $driver_id, 
                                                    "driver_application_id"             => $driver_application_insrt,
                                                    "are_you_the_owner_of_the_vehicle"  => $this->input->post('vehicle_owner'),
                                                    "vehicle_logbook_v_five_page_one"   => ($vehicle_logbook_vfive_page_one) ? $vehicle_logbook_vfive_page_one : "", 
                                                    "vehicle_logbook_v_five_page_two"   => ($vehicle_logbook_vfive_page_two) ? $vehicle_logbook_vfive_page_two : "", 
                                                    "vehicle_logbook_v_five_page_three" => ($vehicle_logbook_vfive_page_three) ? $vehicle_logbook_vfive_page_three : "",  
                                                    "vehicle_logbook_status"            => ($vehicle_logbook_vfive_page_one || $vehicle_logbook_vfive_page_two || $vehicle_logbook_vfive_page_three) ? "Pending Verification" : "",  
                                                    "mot_certificate"                   => ($mot_certificate) ? $mot_certificate : "",  
                                                    "mot_certificate_status"            => ($mot_certificate) ? "Pending Verification" : "",  
                                                    "insurance_certificate"             => ($insurance_certificate) ? $insurance_certificate : "",  
                                                    "insurance_certificate_status"      => ($insurance_certificate) ? "Pending Verification" : "",  
                                                    "phv_certificate"                   => ($phv_certificate) ? $phv_certificate : "",  
                                                    "phv_certificate_status"            => ($phv_certificate) ? "Pending Verification" : "",  
                                                    "vehicle_picture"                   => ($vehicle_picture) ? $vehicle_picture : "",  
                                                    "vehicle_picture_status"            => ($vehicle_picture) ? "Pending Verification" : "",  
                                                    "hire_agreement"                    => ($hire_agreement) ? $hire_agreement : "",  
                                                    "hire_agreement_status"             => ($hire_agreement) ? "Pending Verification" : "",  
                                                    "permission_letter"                 => ($permission_letter) ? $permission_letter : "",  
                                                    "permission_letter_status"          => ($permission_letter) ? "Pending Verification" : "",  
                                                );
                    
                    $driver_vehicle_documents_insrt = $this->Mods->single_insert('driver_vehicle_documents', $driver_vehicle_documents_data);                        ;
                    
                }else{
                    
                $driver_vehicle_documents_data = array(
                                                    "driver_id"                         => $driver_id, 
                                                    "driver_application_id"             => $driver_application_insrt,
                                                    "are_you_the_owner_of_the_vehicle"  => $this->input->post('vehicle_owner'),
                                                    "vehicle_logbook_v_five_page_one"   => ($vehicle_logbook_vfive_page_one) || !isset($get_driver_vehicle_documents_record[0]) ? $vehicle_logbook_vfive_page_one : $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_one, 
                                                    "vehicle_logbook_v_five_page_two"   => ($vehicle_logbook_vfive_page_two) || !isset($get_driver_vehicle_documents_record[0]) ? $vehicle_logbook_vfive_page_two : $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_two, 
                                                    "vehicle_logbook_v_five_page_three" => ($vehicle_logbook_vfive_page_three) || !isset($get_driver_vehicle_documents_record[0]) ? $vehicle_logbook_vfive_page_three : $get_driver_vehicle_documents_record[0]->vehicle_logbook_v_five_page_three,  
                                                    "vehicle_logbook_status"            => ($vehicle_logbook_vfive_page_one || $vehicle_logbook_vfive_page_two || $vehicle_logbook_vfive_page_three) || !isset($get_driver_vehicle_documents_record[0]) ? "Pending Verification" : $get_driver_vehicle_documents_record[0]->vehicle_logbook_status,  
                                                    "mot_certificate"                   => ($mot_certificate) || !isset($get_driver_vehicle_documents_record[0]) ? $mot_certificate : $get_driver_vehicle_documents_record[0]->mot_certificate,  
                                                    "mot_certificate_status"            => ($mot_certificate) || !isset($get_driver_vehicle_documents_record[0]) ? "Pending Verification" : $get_driver_vehicle_documents_record[0]->mot_certificate_status,  
                                                    "insurance_certificate"             => ($insurance_certificate) || !isset($get_driver_vehicle_documents_record[0]) ? $insurance_certificate : $get_driver_vehicle_documents_record[0]->insurance_certificate,  
                                                    "insurance_certificate_status"      => ($insurance_certificate) || !isset($get_driver_vehicle_documents_record[0]) ? "Pending Verification" : $get_driver_vehicle_documents_record[0]->insurance_certificate_status,  
                                                    "phv_certificate"                   => ($phv_certificate) || !isset($get_driver_vehicle_documents_record[0]) ? $phv_certificate : $get_driver_vehicle_documents_record[0]->phv_certificate,  
                                                    "phv_certificate_status"            => ($phv_certificate) || !isset($get_driver_vehicle_documents_record[0]) ? "Pending Verification" : $get_driver_vehicle_documents_record[0]->phv_certificate_status,  
                                                    "vehicle_picture"                   => ($vehicle_picture) || !isset($get_driver_vehicle_documents_record[0]) ? $vehicle_picture : $get_driver_vehicle_documents_record[0]->vehicle_picture,  
                                                    "vehicle_picture_status"            => ($vehicle_picture) || !isset($get_driver_vehicle_documents_record[0]) ? "Pending Verification" : $get_driver_vehicle_documents_record[0]->vehicle_picture_status,  
                                                    "hire_agreement"                    => ($hire_agreement) || !isset($get_driver_vehicle_documents_record[0]) ? $hire_agreement : $get_driver_vehicle_documents_record[0]->hire_agreement,  
                                                    "hire_agreement_status"             => ($hire_agreement) || !isset($get_driver_vehicle_documents_record[0]) ? "Pending Verification" : $get_driver_vehicle_documents_record[0]->hire_agreement_status,  
                                                    "permission_letter"                 => ($permission_letter) || !isset($get_driver_vehicle_documents_record[0]) ? $permission_letter : $get_driver_vehicle_documents_record[0]->permission_letter,  
                                                    "permission_letter_status"          => ($permission_letter) || !isset($get_driver_vehicle_documents_record[0]) ? "Pending Verification" : $get_driver_vehicle_documents_record[0]->permission_letter_status,  
                                                );
                    
                    
                    $driver_vehicle_documents_insrt = $this->Mods->update($table_name = 'driver_vehicle_documents', $conditionField = array('id' => $get_driver_vehicle_documents_record[0]->id), $permissionId = $get_driver_vehicle_documents_record[0]->id, $data = $driver_vehicle_documents_data);                    
                }
                
                $email_data = array(
                        
                        'driver_ref'                            => !isset($get_application_record[0]) ? $ach_lead_ref : $get_application_record[0]->application_code,
                        'driver_first_name'                     => $get_driver_record[0]->first_name,
                        'driver_last_name'                      => $get_driver_record[0]->last_name,
                        'driver_application_id'                 => $driver_application_insrt,
                        "profile_picture"                       => ($profile_picture) ? $profile_picture : "",
                        "driving_license_front"                 => ($driving_license_front) ? $driving_license_front : "",
                        "driving_license_back"                  => ($driving_license_back) ? $driving_license_back : "",
                        "pco_license_certificate"               => ($pco_license_certificate) ? $pco_license_certificate : "",
                        "pco_card_front"                        => ($pco_card_front) ? $pco_card_front : "",
                        "pco_card_back"                         => ($pco_card_back) ? $pco_card_back : "",
                        "ni_number"                             => ($ni_number) ? $ni_number : "",
                        "are_you_the_owner_of_the_vehicle"      => $this->input->post('vehicle_owner'),
                        "vehicle_logbook_v_five_page_one"       => ($vehicle_logbook_vfive_page_one) ? $vehicle_logbook_vfive_page_one : "",
                        "vehicle_logbook_v_five_page_two"       => ($vehicle_logbook_vfive_page_two) ? $vehicle_logbook_vfive_page_two : "",
                        "vehicle_logbook_v_five_page_three"     => ($vehicle_logbook_vfive_page_three) ? $vehicle_logbook_vfive_page_three : "",
                        "mot_certificate"                       => ($mot_certificate) ? $mot_certificate : "",
                        "insurance_certificate"                 => ($insurance_certificate) ? $insurance_certificate : "",
                        "phv_certificate"                       => ($phv_certificate) ? $phv_certificate : "",
                        "vehicle_picture"                       => ($vehicle_picture) ? $vehicle_picture : "",
                        "hire_agreement"                        => ($hire_agreement) ? $hire_agreement : "",
                        "permission_letter"                     => ($permission_letter) ? $permission_letter : "",
                    
                );

                $this->email_notification_template($email_data);
                
                $this->session->set_flashdata('Success', 'Your application has been completed. Our verifications team will assess the submitted documents and we will be in touch once the verification checks have been completed.');
                redirect('upload_documents');
                
            }
        } else {
            $this->upload_documents_form();
        }
    }

    public function upload_documents_form(){

        $this->load->view('Yabbie_Front/head', $this->data);
        $this->load->view('Yabbie_Front/header');

        $this->load->view('Yabbie_Front/driver_panel/header');
        $this->load->view('Yabbie_Front/driver_panel/aside');
        $this->load->view('Yabbie_Front/driver_panel/upload_documents');
        $this->load->view('Yabbie_Front/driver_panel/footer');
        
        $this->load->view('Yabbie_Front/footer');                
        
    }
    
    public function logout(){
        
        if ($this->session->userdata('driver_data')) {
            $this->session->unset_userdata('driver_data');
            redirect('driver_login');
        }        
        
    }

    
    
// Helper Functions     
    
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
    
    protected function ValidateDoc($allowedTypes, $file_name, $error_name, $field_name){

        $errors = array();

        
        if (@$_FILES[$file_name]['name']) {
            
            $finfo              = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType['mime']   = @$_FILES[$file_name]['tmp_name'] ? finfo_file($finfo, @$_FILES[$file_name]['tmp_name']) : '';
            
            if (!in_array(@$_FILES[$file_name]['type'], $allowedTypes)) {
                $errors[$error_name] = 'Only Allowed gif/jpg/png/doc/xlsx/xls/pdf Extension file for upload.';
            } elseif ($mimeType['mime'] != @$_FILES[$file_name]['type']) {
                $errors[$error_name] = 'Selected File is Corrupted.';
            }
        }
        
        if (count($errors) > 0){
            return $errors;
        }
        
        
    }    
    
    protected function ValidateDoc_with_empty_check($allowedTypes, $file_name, $error_name, $field_name){

        $errors = array();

        
        if (@$_FILES[$file_name]['error'] == 4) {
            $errors[$error_name] = $field_name . ' File is Required.';
        } else {
            
            $finfo              = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType['mime']   = @$_FILES[$file_name]['tmp_name'] ? finfo_file($finfo, @$_FILES[$file_name]['tmp_name']) : '';
            
            if (!in_array(@$_FILES[$file_name]['type'], $allowedTypes)) {
                $errors[$error_name] = 'Only Allowed gif/jpg/png/doc/xlsx/xls/pdf Extension file for upload.';
            } elseif ($mimeType['mime'] != @$_FILES[$file_name]['type']) {
                $errors[$error_name] = 'Selected File is Corrupted.';
            }
        }
        
        if (count($errors) > 0){
            return $errors;
        }
        
        
    }    
    
    protected function check_udir($path){
        if (!is_dir($path)) {
            mkdir($path);
        }
        return "Dir Exists";
    }
    
    public function uploadDoc($upload_dir, $file_name, $ach_lead_ref){
        $org_name = "";
        if (@$_FILES[$file_name]['name'] != ""){
                
            $ext = '.' . pathinfo(@$_FILES[$file_name]['name'], PATHINFO_EXTENSION);
            $org_name = $file_name . "_" . $ach_lead_ref . "_" . time() . $ext;

            if (@$_FILES[$file_name]['tmp_name']){
                if ($this->check_udir($upload_dir) == "Dir Exists") {
                    move_uploaded_file(@$_FILES[$file_name]['tmp_name'], $upload_dir . $org_name);
                }
            }
        }
        return $org_name;
    }
    
    public function download_driver_docs(){
        
        $this->load->helper('download');
        
        if (isset($_POST['download'])){
            
            $dir_path           = $this->input->post('dir_path');
            $file_name          = $this->input->post('file_name');
            
            $main_template_dir  = 'uploads/';
            $download_link      = $main_template_dir . base64_decode($dir_path) . '/' . base64_decode($file_name);
            force_download($download_link, NULL); 
            
        }
        
    }

}
<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller{
    
    public function __construct() {
        parent::__construct();

    }
    
    public function index(){
        
        $this->title = "Admin - Dashboard";        
        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/dashboard/adminDashboard');
        $this->load->view('Mod/footer/adminFooter');
        
    }
    
    public function login(){
        $this->load->view('Mod/Login');
    }
    
    public function adminLogin() {

        $username = $this->security->xss_clean($this->input->post('userName'));
        $password = $this->security->xss_clean($this->input->post('password'));
        
        if ($this->form_validation->run('adminLogin') == FALSE) {
            $this->login();
        } else {
            
            $this->load->model('Mods');
            $data = $this->Mods->admin_login($username);
            if (isset($data[0]->passwordHash)) {
                
                if (password_verify($password, $data[0]->passwordHash)) {
                    $sess_data = array(
                        
                        'user_name' => $data[0]->userName,
                        'user_id' => $data[0]->id,
//                        'company_id' => $data[0]->company_id,
//                        'company_name' => $data[0]->company_name,
//                        'userType' => $data[0]->userType,
//                        'role_name' => $data[0]->role_name,
                        
                    );                    
                    
                    $this->session->set_userdata('adminData', $sess_data);
                    redirect('Mod/Admin/dashboard');
                    
                } else {
                    $this->session->set_flashdata('error', 'Invalid password.');
                    $this->login();
                }
            } else {

                $this->session->set_flashdata('error', 'User Not Found! Contact to Admin.');
                $this->login();
            }
        }
    }

    public function logout() {

        if ($this->session->userdata('adminData')) {
            $this->session->unset_userdata('adminData');
            redirect('Mod/Admin/adminLogin');
        }
        
    }    
    
    public function dashboard(){
        $this->index();
    }
    
}


?>
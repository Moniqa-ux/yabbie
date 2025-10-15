<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {

        $getSettings = $this->Mods->getSettings();

        $this->title = "Admin - Settings";
        $this->data['settings'] = $getSettings;

        $this->data['title'] = $this->title;
        $this->load->view('Mod/header/adminHeader', $this->data);
        $this->load->view('Mod/settings/settings');
        $this->load->view('Mod/footer/adminFooter');
    }

    public function submit() {

        ini_set('memory_limit', '-1');
        ini_set('upload_max_size', '200M');
        ini_set('post_max_size', '200M');
        ini_set('upload_max_filesize', '200M');
        ini_set('max_execution_time', '300');
        ini_set('max_input_time', '1000');
        ini_set('max_file_uploads', '1000');

        $this->form_validation->set_rules('site_title', 'Site Title', "trim");

        $errors = array();
        $file_names = array();

        $allowedTypes = array(
//            'application/pdf',
//            'application/msword',
//            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
//            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
//            'text/comma-separated-values',
//            'text/csv',
//            'application/csv',
//            'application/excel',
//            'application/vnd.ms-excel',
//            'application/vnd.msexcel',
//            'text/anytext',
            'image/jpeg',
            'image/pjpeg',
            'image/png',
            'image/x-png'
        );

        $UploadDir = "uploads/site_logo/";

        if (isset($_FILES['logo']['name'])) {

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType['mime'] = $_FILES['logo']['tmp_name'] ? finfo_file($finfo, $_FILES['logo']['tmp_name']) : '';

            if ($_FILES['logo']['error'] == 4) {
//                    $errors['PCOLicenseBadgeFront'][] = 'Pictures of Disrepair File is Required.';
            } else {
                
                if (!in_array($_FILES['logo']['type'], $allowedTypes)) {
                    $errors['logo'][] = 'Field: Logo. <br> Only Allowed gif/jpg/png Extension file for upload.';
                    $this->session->set_flashdata('errors', $errors);
                    
//                    echo "<pre>";
//                    print_r($this->session->flashdata('errors'));
//                    die();
//                    
                    
                } elseif ($mimeType['mime'] != $_FILES['logo']['type']) {
                    $errors['logo'][] = 'Field: Logo. <br> Selected File is Corrupted.';
                    $this->session->set_flashdata('errors', $errors);
                }
            }
        }

        if (isset($_FILES['favicon']['name'])) {

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType['mime'] = $_FILES['favicon']['tmp_name'] ? finfo_file($finfo, $_FILES['favicon']['tmp_name']) : '';

            if ($_FILES['favicon']['error'] == 4) {
//                    $errors['PCOLicenseBadgeFront'][] = 'Pictures of Disrepair File is Required.';
            } else {

                if (!in_array($_FILES['favicon']['type'], $allowedTypes)) {
                    $errors['favicon'][] = 'Field: Favicon. <br> Only Allowed gif/jpg/png Extension file for upload.';
                    $this->session->set_flashdata('errors', $errors);
                } elseif ($mimeType['mime'] != $_FILES['favicon']['type']) {
                    $errors['favicon'][] = 'Field: Favicon. <br> Selected File is Corrupted.';
                    $this->session->set_flashdata('errors', $errors);
                }
            }
        }

        if ($this->form_validation->run() == FALSE || count($errors) > 0) {
            $this->index();
        } else {
            
            $getSettings = $this->Mods->getSettings();

            $settingsData = array();

            foreach ($getSettings as $key => $setting) {

                if (isset($_POST[$setting->key])) {
                    $settingsData[$setting->key]['value'] = ($_POST[$setting->key]) ? $_POST[$setting->key] : NULL;
                    $updatesettings = $this->Mods->update($table_name = 'settings', $conditionField = array('key' => $setting->key), $companyId = $settingsData[$setting->key], $data = $settingsData[$setting->key]);
                }
            }

            if ($_FILES['logo']['name']) {

                $sql_logo = "select settings.key from settings where settings.key = 'logo'";
                $result_DLB = $this->db->query($sql_logo)->result();

                if ($result_DLB) {

                    $result_DLB_json_decode = $result_DLB[0]->key;

                    $DLB_file = $UploadDir . $DLB;

                    if (file_exists($DLB_file)) {
                        unlink($DLB_file);
                    }
                }

                $ext = '.' . pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);

                $file_names['logo']['org_name'] = "logo" . $ext;

                $src = $UploadDir . $file_names['logo']['org_name'];

                move_uploaded_file($_FILES['logo']['tmp_name'], $UploadDir . $file_names['logo']['org_name']);

                
                $logo_data = array(
                    'value' => base_url() . $UploadDir . $file_names['logo']['org_name']
                );
                
                $updatelogo = $this->Mods->update($table_name = 'settings', $conditionField = array('key' => 'logo'), $companyId = 'logo', $data = $logo_data);
                
                
            } else {
                $file_names['logo']['org_name'] = "";
            }

            if ($_FILES['favicon']['name']) {

                $sql_logo = "select settings.key as 'Fields' from settings where settings.key = 'favicon'";
                $result_DLB = $this->db->query($sql_logo)->result();

                if ($result_DLB) {

                    $result_DLB_json_decode = $result_DLB[0]->key;

                    $DLB_file = $UploadDir . $DLB;

                    if (file_exists($DLB_file)) {
                        unlink($DLB_file);
                    }
                }

                $ext = '.' . pathinfo($_FILES['favicon']['name'], PATHINFO_EXTENSION);

                $file_names['favicon']['org_name'] = "favicon" . $ext;

                $src = $UploadDir . $file_names['favicon']['org_name'];

                move_uploaded_file($_FILES['favicon']['tmp_name'], $UploadDir . $file_names['favicon']['org_name']);
                
                $favicon_data = array(
                    'value' => base_url() . $UploadDir . $file_names['favicon']['org_name']
                );
                
                $updatelogo = $this->Mods->update($table_name = 'settings', $conditionField = array('key' => 'favicon'), $companyId = 'favicon', $data = $favicon_data);
                
                
            } else {
                $file_names['favicon']['org_name'] = "";
            }

            $this->session->set_flashdata('SuccessUpdateSettings', 'Settings Record Updated.');
            redirect(base_url('Mod/Settings/index'));
        }
    }

    public function logo($var) {

        if ($this->upload->do_upload('logo')) {
            $data = $this->upload->data();
            if ($data['file_name']) {

                $LogoData = array(
                    'key' => 'logo',
                    'value' => base_url() . 'uploads/site_logo/' . $data['file_name'],
                );

                $this->Mods->update($table_name = 'settings', $conditionField = array('key' => "logo"), $settings_key = "logo", $data = $LogoData);
            }
        }

        return true;
    }

    public function favicon($var) {

        if ($this->upload->do_upload('favicon')) {
            $data = $this->upload->data();
            if ($data['file_name']) {

                $LogoData = array(
                    'key' => 'favicon',
                    'value' => base_url() . 'uploads/site_logo/' . $data['file_name'],
                );

                $this->Mods->update($table_name = 'settings', $conditionField = array('key' => "favicon"), $settings_key = "favicon", $data = $LogoData);
            }
        }

        return true;
    }

}

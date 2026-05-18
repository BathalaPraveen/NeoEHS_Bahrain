<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {

        parent::__construct();
        error_reporting(0);
        $this->load->library(array('form_validation', 'user_agent'));
        $this->load->model('Login_model', 'login');
        $this->load->model('common/common_model', 'common');
        $this->load->helper(array('form'));
    }

    public function index() {
         $userdata = $this->session->userinfo;
        
         $login = $userdata->LOGIN_ID;
        if ($login !='') {
            redirect('dashboard');
        } else {

        $data = array(
            'view_file' => 'login/login_form/add_login_form',
            'title' => 'Login Form',
            'current_menu' => 'Login Form'
        );
        $this->template->load_login_template($data);
    }
    }

    public function LoginSubmit() {
        $PostData = $this->input->post();
      
        if (!empty($PostData['username']) && !empty($PostData['password'])) {
            $username = $PostData['username'];
            $pass = $PostData['password'];
            $auth = $this->login->auth($username, $pass);

            if (($auth != FALSE) && ($auth != 'deactivated')) {
                $session_data = [
                    'id' => $auth->LOGIN_ID,
                    'name' => $auth->USERNAME,
                    'role_id' => $auth->USER_TYPE_ID,
                    'userinfo' => $auth
                ];
                $userTypeId = $auth->USER_TYPE_ID;
                if($userTypeId == 11){                   
                    $where = [
                        'CONT_AUTO_ID'=>$auth->USER_REF_ID
                    ];
                    $option['where'] = $where;
                    $option['return_type'] = 'row';
                    $details = $this->common->getAlldata('CONTRACTOR_DETAILS', ['*','FN_GET_DESIGNATION_NAME(CONT_DESIGNATION) as design_name'],$option);
                    $session_data['emp_details'] = $details;
		    $options['where'] = [
			'CERT_USER_ID'=>$auth->USER_REF_ID,
			'CERT_USER_TYPE'=>'CONT',
			'CERT_TYPE'=>'MAIN'
		    ];
                    $options['return_type'] = 'row';
		    $certdetails = $this->common->getAlldata('COMPETENCY_CERTIFICATE', ['*','DATE_FORMAT(CERT_START_DATE,"%d-%m-%Y") as CERTSTART_DATE','DATE_FORMAT(CERT_END_DATE,"%d-%m-%Y") as CERTEND_DATE'],$options);
                    $userData = [
                        'NAME'=> postData($details,'CONT_NAME'),
                        'DESIGNATIONID'=>postData($details,'CONT_DESIGNATION'),
                        'DESIGNATION'=>postData($details,'design_name'),
                        'COMPANY'=>postData($details,'CONT_COMPANY'),
                        'ID_TYPE'=>postData($details,'CONT_ID_TYPE'),
                        'ID_NUMBER'=>postData($details,'CONT_ID_NUMBER'),
                        'PHONE_NUMBER'=>postData($details,'CONT_PHONE_NO'),
                        'DEPTNAMEID'=>'',
                        'DEPTNAME'=>'',
                        'CERT_STATUS'=>postData($certdetails,'CERT_COMMON_STATUS'),
                        'CERT_STARTDATE'=>postData($details,'CERTSTART_DATE'),
                        'CERT_ENDDATE'=>postData($details,'CERTEND_DATE')
                    ];
                }else{
                    $empwhere = [
                        'EMP_AUTO_ID'=>$auth->USER_REF_ID
                    ];
                    $option['where'] = $empwhere;
                    $option['return_type'] = 'row';
                    $empData = $this->common->getAlldata(EMPL, ['*','FN_GET_DESIGNATION_NAME(EMP_DESIGNATION_ID) as design_name','FN_GET_DEPARTMENT_NAME(EMP_DEPT_ID) as depart_name'],$option);
                    $session_data['emp_details'] = $empData;
		    $options['where'] = [
			'CERT_USER_ID'=>$auth->USER_REF_ID,
			'CERT_USER_TYPE'=>'EMP',
			'CERT_TYPE'=>'MAIN'
		    ];
                    $options['return_type'] = 'row';
		    $certdetails = $this->common->getAlldata('COMPETENCY_CERTIFICATE', ['*','DATE_FORMAT(CERT_START_DATE,"%d-%m-%Y") as CERTSTART_DATE','DATE_FORMAT(CERT_END_DATE,"%d-%m-%Y") as CERTEND_DATE'],$options);
                    $userData = [
                        'NAME'=> postData($empData,'EMP_NAME'),
                        'DESIGNATIONID'=>postData($empData,'EMP_DESIGNATION_ID'),
                        'DESIGNATION'=>postData($empData,'design_name'),
                        'COMPANY'=>'',
                        'ID_TYPE'=>'',
                        'ID_NUMBER'=>'',
                        'PHONE_NUMBER'=>'',
                        'DEPTNAMEID'=>postData($empData,'EMP_DEPT_ID'),
                        'DEPTNAME'=>postData($empData,'depart_name'),
                        'CERT_STATUS'=>postData($certdetails,'CERT_COMMON_STATUS'),
                        'CERT_STARTDATE'=>postData($details,'CERTSTART_DATE'),
                        'CERT_ENDDATE'=>postData($details,'CERTEND_DATE')
                    ];
                }
                $session_data['user_details'] = $userData;
//              $session_data['role_permissions'] = getRolePermissions($check->role);
                $this->session->set_userdata($session_data);


                /* track table data */
                $ip = $this->input->ip_address();
                $session_id = session_id();
                if ($this->agent->is_browser()) {
                    $agent = $this->agent->browser() . ' ' . $this->agent->version();
                } elseif ($this->agent->is_robot()) {
                    $agent = $this->agent->robot();
                } elseif ($this->agent->is_mobile()) {
                    $agent = $this->agent->mobile();
                } else {
                    $agent = 'Unidentified User Agent';
                }
                $agentPlatform = $this->agent->platform();

               
                $trackData = [
                    'user_id' => $auth->LOGIN_ID,
                    'login_time' => date('Y-m-d h:i:s'),
                    'ip' => $ip,
                    'session_id' => $session_id,
                    'user_agent' => $agent,
                    'user_platform' => $agentPlatform
                ];
//                $insertTrackData = $this->common->updateInfo(LOG_TRACK, $trackData);
                $session = $this->session->userdata['id'];
              
                if (isset($session) && $session != '') {
                    $this->session->set_flashdata('Messges', 'Login Successfully');
                redirect('dashboard');
                } else {
                    $this->session->set_flashdata('Messges', 'User session not found');
                redirect('login');
                }
            } else {
                $this->session->set_flashdata('Messges', 'Username and Password Not Matched!');
                redirect('login');
            }
        } else {
            $this->session->set_flashdata('Messges', 'Username and Password required!');
            redirect('login');
//            exit;
        }
    }

    public function logout() {
        $session_id = session_id();

//        $trackData = [
//            'logout_time' => date('Y-m-d h:i:s')
//        ];
//        $this->db->where('session_id', $session_id);
//        $this->db->update(LOGTRACK, $trackData);
        $user_data = $this->session->userdata();
        $this->session->unset_userdata($user_data);
        $this->session->sess_destroy();
        redirect('login');
}

}


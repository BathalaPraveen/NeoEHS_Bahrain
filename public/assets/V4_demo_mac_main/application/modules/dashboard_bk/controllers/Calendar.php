<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Calendar extends MX_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('common/common_model');
        $this->load->model('dashboard_model');
       // $this->load->model('training/training_model', 'training');

        isLogin();
    }

    public function getCalendarInfo() {
       // echo "sdg";exit;

        $startDate = date("Y-m-d", strtotime($this->input->get('start')));
        $endDate = date("Y-m-d", strtotime($this->input->get('end')));
  

        $output_arrays = [];
        $notifyEventt = $this->getNotifyInfo();
        $permitEventt = $this->getPTWInfo();
        $normalInspecc = $this->getInspInfo();
        $monthlyInspecc = $this->getInspmonthlyInfo();
        $hmpEventt = $this->getHmpInfo();
        $atarEventt = $this->getAtarInfo();
        // $hirarcEvent = $this->getHirarcInfo();
       
         $permitEvent = ($permitEventt != FALSE)? $permitEventt : [];
         $atarEvent = ($atarEventt != FALSE)? $atarEventt : [];
        $hmpEvent = ($hmpEventt != FALSE)? $hmpEventt : [];
        $monthlyInspec = ($monthlyInspecc != FALSE)? $monthlyInspecc : [];
         $normalInspec = ($normalInspecc != FALSE)? $normalInspecc : [];
        // $hirarcEvent = ($hirarcEvent != FALSE)? $hirarcEvent : [];
         $notifyEvent = ($notifyEventt != FALSE)? $notifyEventt : [];

        $HSEEvent = [];
        // echo '<pre>';print_r($notifyEvent);exit;
       // $output_arrays = array_merge($output_arrays, $notifyEvent,$permitEvent, $normalInspec,$atarEvent,$hmpEvent,$monthlyInspec,$hirarcEvent);

       // $output_arrays = ($notifyEvent != FALSE)? $notifyEvent : [];
      //  $output_arrays = ($permitEvent != FALSE)? $permitEvent : [];

        $output_arrays = array_merge($output_arrays, $notifyEvent,$permitEvent,$monthlyInspec,$normalInspec,$hmpEvent,$atarEvent);

        //echo '<pre>';print_r($output_arrays);
        
        echo json_encode($output_arrays);exit;
        exit;
    }

    private function getPTWInfo() {

        $startDate = date("Y-m-d", strtotime($this->input->get('start')));
        $endDate = date("Y-m-d", strtotime($this->input->get('end')));

        $table = PTW;

        
        

        $userType = getCurrentUserGroupId();
        $userid = getCurrentUserid();
        switch ($userType) {
            case 4:
                $options['where']['CREATED_BY'] = $userid;

                break;
            case 5:
                $options['where']['OA_USER_LOGIN_ID'] = $userid;

                break;
            case 6:
                $options['where']['SHO_HSE_USER_LOGIN_ID'] = $userid;

                break;
            case 11:
                $options['where']['CREATED_BY'] = $userid;

                break;

            default:
                break;
        }

        $where = [
                    'PTW_STATUS' => 'Y'
                ];

       $options['calendar'] = [
           'start_date' => $startDate,
           'end_date' =>  $endDate,
           'firstDate' => 'START_DATE',
           'secondDate' => 'END_DATE',
        ]; 


        $options['return_type'] = 'result';
        //$pertmitInfo = $this->common_model->getAlldata('PTW', ['*'], $options);

        $pertmitInfo = $this->common_model->getAlldata2($table, $where, $options);
        //echo $this->db->last_query();
        //echo '<pre>';print_r($pertmitInfo);exit;

        $events = [];
        if ($pertmitInfo != FALSE && count($pertmitInfo) > 0) {
            foreach ($pertmitInfo as $row) {
                $pid = postData($row, 'PTW_ID');
                $title = postData($row, 'LIVE_PERMIT_NO');
                $startDate = postData($row, 'START_DATE');
                $endDate = postData($row, 'END_DATE');
                $url = 'ptw/permit/view/' . encryptval($pid);
                $events[] = [
                    'title' => $title,
                    'url' => $url,
                    'start' => $startDate,
                    'end' => $endDate,
                ];
            }
        }
        return $events;
    }

    private function getNotifyInfo() {

        $startDate = date("Y-m-d", strtotime($this->input->get('start')));
        $endDate = date("Y-m-d", strtotime($this->input->get('end')));

        $table = INCIDENT_NOTIFICATION_DETAILS;

       // echo '<pre>';print_r($startDate);exit;
       

        $where = [
                    'NOTIFY_STATUS' => 'Y'
                ];

        $options['calendar'] = [
           'start_date' => $startDate,
           'end_date' =>  $endDate,
           'firstDate' => 'EVENT_DATE',
           'secondDate' => '',
        ]; 

        $userType = getCurrentUserGroupId();
        $userid = getCurrentUserid();
//    switch ($userType) {
//        case 4:
//            $options['where']['CREATED_BY'] = $userid;
//
//            break;
//        case 5:
//            $options['where']['OA_USER_LOGIN_ID'] = $userid;
//
//            break;
//        case 6:
//            $options['where']['SHO_HSE_USER_LOGIN_ID'] = $userid;
//
//            break;
//        case 11:
//            $options['where']['CREATED_BY'] = $userid;
//
//            break;
//
//        default:
//            break;
//    }

        $options['return_type'] = 'result';

       $NotifyInfo = $this->common_model->getAlldata2($table, $where, $options);
         //$NotifyInfo = $this->common_model->getAlldata(INCIDENT_NOTIFICATION_DETAILS, ['*'], $options);
        //echo $this->db->last_query();
        //echo '<pre>';print_r($NotifyInfo);exit;
        $events = [];
        if ($NotifyInfo != FALSE && count($NotifyInfo) > 0) {
            foreach ($NotifyInfo as $row) {
                $nid = postData($row, 'INCIDENT_ID');
                $title = postData($row, 'INCIDENT_NOTIFY_ID');
                $startDate = postData($row, 'EVENT_DATE');
               // echo '<pre>';print_r($startDate);exit;
                $endDate = postData($row, 'EVENT_DATE');
                $INVESTIGATION_ACTION = postData($row, 'INVESTIGATION_ACTION');
                if ($INVESTIGATION_ACTION != '1') {
                    $url = 'incident/investCheck/' . encryptval($title);
                } else {
                    $url = 'incident/ViewList/' . encryptval($title);
                }


                $events[] = [
                    'title' => $title,
                    'url' => $url,
                    'start' => $startDate,
                    'end' => $endDate,
                ];
            }
        }
        //echo '<pre>';print_r($events);exit;
        return $events;
    }

    private function getInspInfo() {

        $startDate = date("Y-m-d", strtotime($this->input->get('start')));
        $endDate = date("Y-m-d", strtotime($this->input->get('end')));

        $table = HSSE_INSP_MAIN;

        $where = [
                    'INSP_STATUS' => 'Y'
                ];

       $options['calendar'] = [
           'start_date' => $startDate,
           'end_date' =>  $endDate,
           'firstDate' => 'INSPECTION_DATE',
           'secondDate' => '',
        ]; 


       /// $options['where'] = [
         //   'INSP_STATUS' => 'Y'
        //];
//    $userType = getCurrentUserGroupId();
//    $userid = getCurrentUserid();


        $options['return_type'] = 'result';
       //$inspectionInfo = $this->common_model->getAlldata(HSSE_INSP_MAIN, ['*'], $options);
        $inspectionInfo = $this->common_model->getAlldata2($table, $where, $options);

        $insps = [];
        if ($inspectionInfo != FALSE && count($inspectionInfo) > 0) {
            foreach ($inspectionInfo as $row) {
                $pid = postData($row, 'INSP_AUTO_ID');
                $title = postData($row, 'INSP_ID');
                $startDate = postData($row, 'INSPECTION_DATE');
                $endDate = postData($row, 'INSPECTION_DATE');
                $url = 'inspection/viewInspection/' . encryptval($pid);
                $insps[] = [
                    'title' => $title,
                    'url' => $url,
                    'start' => $startDate,
                    'end' => $endDate,
                ];
            }
        }
        return $insps;
    }

     private function getInspmonthlyInfo(){

        $startDate = date("Y-m-d", strtotime($this->input->get('start')));
        $endDate = date("Y-m-d", strtotime($this->input->get('end')));

        $table = MON_INSP_MAIN;

        $where = [
                    'MON_INSP_STATUS' => 'Y'
                ];

       $options['calendar'] = [
           'start_date' => $startDate,
           'end_date' =>  $endDate,
           'firstDate' => 'MON_INSPECTION_DATE',
           'secondDate' => '',
        ]; 


   // $options['where']=[
     //   'MON_INSP_STATUS'=>'Y'
   // ];
//    $userType = getCurrentUserGroupId();
//    $userid = getCurrentUserid();
    
                                        
        $options['return_type'] = 'result';
        //$inspectionInfo = $this->common_model->getAlldata(MON_INSP_MAIN,['*'],$options);
        $inspectionInfo = $this->common_model->getAlldata2($table, $where, $options);

       // echo $this->db->last_query();
       // echo '<pre>';print_r($inspectionInfo);exit;
        
        $moninsps = [];
        if($inspectionInfo != FALSE && count($inspectionInfo) > 0){
            foreach($inspectionInfo as $row){
                $pid = postData($row,'MON_INSP_AUTO_ID');
                $title = postData($row,'MON_INSP_ID');
                $startDate = postData($row,'MON_INSPECTION_DATE');
                $endDate = postData($row,'MON_INSPECTION_DATE');
                $url = 'inspection/viewInspectionmonthly/'. encryptval($pid);
                $moninsps[] = [
                    'title'=>$title,
                    'url'=>$url,
                    'start'=>$startDate,
                    'end'=>$endDate,
                ];
            }
        }
        return $moninsps;
    }

    private function getHmpInfo(){
        global $hmpAccessList;
        global $hmpPermission;
        $table = HMP_MAIN;

        $startDate = date("Y-m-d", strtotime($this->input->get('start')));
        $endDate = date("Y-m-d", strtotime($this->input->get('end')));

      

        $userid = getCurrentUserid();
        $user_type = getCurrentUserGroupId();
        
          if (in_array($user_type, $hmpAccessList['add']) || is_admin()) {
            if($user_type == 5){
                 $where = [
                    'HMP_STATUS' => 'Y',
                    'HMP_UNIT_HEAD_ID' => $userid
                ];
            }else if($user_type == 4){
                $where = [
                    'HMP_STATUS' => 'Y',
                    'HMP_EXEC_ID' => $userid
                ];
            }else{
                $where = [
                    'HMP_STATUS' => 'Y'
                ];
            }
        }

         $options['calendar'] = [
           'start_date' => $startDate,
           'end_date' =>  $endDate,
           'firstDate' => 'HMP_APP_START_DATE',
           'secondDate' => 'END_DATE',
        ]; 
        
        $options['where'] =  $where;                   
        $options['return_type'] = 'result';
       // $programInfo = $this->common_model->getAlldata('HMP_MAIN_FLOW',['*'],$options);
        $programInfo = $this->common_model->getAlldata2($table, $where, $options);
       // echo $this->db->last_query();
       
        if($programInfo != FALSE && count($programInfo) > 0){
            foreach($programInfo as $row){
                $pid = postData($row,'HMP_AUTO_ID');
                $title = postData($row,'HMP_ID');
                $startDate = postData($row,'HMP_APP_START_DATE');
                $endDate = postData($row,'END_DATE');
                $url = 'hmp/hmp/view/'. encryptval($pid);
                $events[] = [
                    'title'=>$title,
                    'url'=>$url,
                    'start'=>$startDate,
                    'end'=>$endDate,
                ];
            }
        }
        return $events;
    }
    private function getAtarInfo(){
        global $atarPermission;
        $user_type = getCurrentUserGroupId();
        $userid = getCurrentUserid();

        $startDate = date("Y-m-d", strtotime($this->input->get('start')));
        $endDate = date("Y-m-d", strtotime($this->input->get('end')));

        $table = ATAR_MAIN_FLOW;

       // echo '<pre>';print_r($startDate);exit;
       

      

       
        
            
        if (in_array($user_type, $atarPermission['add']) || is_admin()) {
            if (in_array($user_type, $atarPermission['view']) || is_admin()) {
                   $options['where'] = [
                       
                        'ATAR_STATUS' => 'Y'
                    ];
            }elseif(in_array($user_type, $atarPermission['fix'])){
                 $options['orwhere'] = [
                     
                        'ATAR_ASSIGN_HOD_ID' => $userid,
                         'ATAR_REPORTER_ID' => $userid
                    ];
                $options['where'] = [
                        'ATAR_STATUS' => 'Y'
                    ];
            }elseif(in_array($user_type, $atarPermission['approve'])){
                 $options['where'] = [
                        'ATAR_STATUS' => 'Y'
                    ];
            }else{
                $options['where'] = [
                    'ATAR_STATUS' => 'Y',
                    'ATAR_REPORTER_ID' => $userid
                ];
            }
        }

        
        
        $getatarinfo = $this->common_model->getAlldata2($table, $where, $options);
        // echo $this->db->last_query();
        // echo 'ac';

     $getatarinfo2 = $this->common_model->getAlldata('ATAR_MAIN_FLOW', ["*,COUNT(ATAR_AUTO_ID) as atar_count"], $options, $limit = "", $offset = "", $orderby = "", $disporder = "");
    
             //  echo $this->db->last_query();exit;
      
        $events = [];
        if($getatarinfo != FALSE && count($getatarinfo) > 0){
            foreach($getatarinfo as $row){
                $pid = postData($row,'ATAR_AUTO_ID');
                $title = postData($row,'ATAR_ID');
                 $startDate = date('Y-m-d', strtotime(postData($row,'ATAR_REPORT_DATETIME')));
              
                $endDate = postData($row,'ATAR_HSSE_DATE');
                $urldirect = postData($row,'ATAR_TYPE_ID');
                if($urldirect == 1){
                    $url = 'atar/usee/view/'. encryptval($pid);
                }elseif ($urldirect == 2) {
                    $url = 'atar/daily/view/'. encryptval($pid);
                }elseif ($urldirect == 3) {
                    $url = 'atar/monthly/view/'. encryptval($pid);
                }elseif ($urldirect == 4) {
                    $url = 'atar/incident/view/'. encryptval($pid);
                }
                
                
                $events[] = [
                    'title'=>$title,
                    'url'=>$url,
                    'start'=>$startDate,
                    'end'=>$endDate,
                ];
            }
        }
        return $events;
    }
    
    private function getHirarcInfo(){
//         global $hirarcPermission;
        $user_type = getCurrentUserGroupId();
        $userid = getCurrentUserid();

        $startDate = date("Y-m-d", strtotime($this->input->get('start')));
        $endDate = date("Y-m-d", strtotime($this->input->get('end')));

        $table = HIRARC_MAIN_FLOW;

       // echo '<pre>';print_r($startDate);exit;
       

        

        
        
     
             switch ($user_type) {
            case is_admin() :
                 $options['where']['HIRARC_STATUS'] = 'Y';
                break;
            case 4:
                $options['where']['CREATED_BY'] = $userid;

                break;
            case 5:
                $options['where']['HOD_ID'] = $userid;

                break;
            case 6 || 7:
                $options['where']['HSSE_ID'] = $userid;

                break;
            case 11:
                $options['where']['CREATED_BY'] = $userid;

                break;

            default:
                break;
        }

        $options['calendar'] = [
           'start_date' => $startDate,
           'end_date' =>  $endDate,
           'firstDate' => 'CREATED_DATE',
           'secondDate' => 'HSSE_DATE',
        ]; 


       
        
        
        $gethirarcinfo = $this->common_model->getAlldata2($table, $where, $options);
        
        
        
       //$gethirarcinfo = $this->common_model->getAlldata('HIRARC_MAIN_FLOW', ["*"], $options, $limit = "", $offset = "", $orderby = "", $disporder = "");
    
//               echo $this->db->last_query();
//        echo "<pre>";
//        print_r($gethirarcinfo);exit;
        $events = [];
        if($gethirarcinfo != FALSE && count($gethirarcinfo) > 0){
            foreach($gethirarcinfo as $row){
                $pid = postData($row,'MAIN_AUTO_ID');
                $title = postData($row,'HIRARC_ID');
                 $startDate = date('Y-m-d', strtotime(postData($row,'CREATED_DATE')));
              
                $endDate = postData($row,'HSSE_DATE');
                $urldirect = postData($row,'HIRARC_FLOW_STATUS');
                if($urldirect != 0){
                    $url = 'hirarc/hirarc/view_report/'. encryptval($pid);
                }
                
                
                $events[] = [
                    'title'=>$title,
                    'url'=>$url,
                    'start'=>$startDate,
                    'end'=>$endDate,
                ];
            }
        }
        return $events;
    }

}

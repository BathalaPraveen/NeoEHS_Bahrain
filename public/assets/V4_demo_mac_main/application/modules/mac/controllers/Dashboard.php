<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MX_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('common/common_model');
        //$this->load->model('dashboard_model');
        isLogin();
    }


    public function program_pie_dashboard() {
        
        $options['return_type'] = 'row';
        $getInterventionData = $this->common_model->getAlldata('MAC_MAIN_MAIN_FLOW', ["count(IF(`REC_MAIN_STATUS` = 1 AND `REC_STATUS` = 'Y',`MAIN_AUTO_ID`, NULL)) Scheduledcount","count(IF(`REC_MAIN_STATUS` = 2 AND `REC_STATUS` = 'Y',`MAIN_AUTO_ID`, NULL)) Inprogresscount","count(IF(`REC_MAIN_STATUS` = 3 AND `REC_STATUS` = 'Y',`MAIN_AUTO_ID`, NULL)) Completedcount","count(IF(`REC_MAIN_STATUS` = 4 AND `REC_STATUS` = 'Y',`MAIN_AUTO_ID`, NULL)) Overduecount"], $options, $limit = "", $offset = "", $orderby = "", $disporder = "");
     //    echo "<pre>";
     //   print_r($getInterventionData);

        
       $ProgramCountSchl = ( $getInterventionData != FALSE ) ? postdata($getInterventionData,'Scheduledcount',0) : 0;
       $ProgramCountInprog = ( $getInterventionData != FALSE ) ? postdata($getInterventionData,'Inprogresscount',0) : 0;
       $ProgramCountComplt = ( $getInterventionData != FALSE ) ? postdata($getInterventionData,'Completedcount',0) : 0;
       $ProgramCountOver = ( $getInterventionData != FALSE ) ? postdata($getInterventionData,'Overduecount',0) : 0;
       
       $piedata = [
           $ProgramCountSchl,
           $ProgramCountInprog,
           $ProgramCountComplt,
           $ProgramCountOver
       ];
       return $piedata;
     }



    
    
    public function main_dashboard() {


        $piedata = $this->program_pie_dashboard();

        $MainCompleted = $this->MainCompleted();
        $MainInprog = $this->MainInprog();
        $MainSchl = $this->MainSchl();
        $MainOverDue = $this->MainOverDue();

        $meetingchart = $this->MainPieChart();
        $base_url = BASE_URL();

        $meetingchartdata = array();
        foreach ($meetingchart as $meeting) {
            $meetingchartdata[] = array(
                'label' => $meeting->loc_name,
                'material_id' => $meeting->loc_name,
                'data' => $meeting->count,
                'value' => $meeting->count,
                'url' => $base_url.'mac/rec/recInfo?searchLoc='.$meeting->SL_AUTO_ID
            );
        }
        $meetres = json_encode($meetingchartdata);


        
        $data = array(
            'view_file' => 'mac/dashboard/dashboard',
            'title' => 'Dashboard',
            'current_menu' => 'Dashboard',
            'programpiedata' => $piedata,
            

            'MainCompleted' => $MainCompleted,
            'MainInprog' => $MainInprog,
            'MainSchl' => $MainSchl,
            'MainOverDue' => $MainOverDue,

            'meetres' => $meetres,

            'headerfiles' => array(
                "css" => array(
                    "assets/plugins/jvectormap/jquery-jvectormap.css",
                    "assets/plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css",
                    "assets/plugins/bootstrap-daterangepicker/daterangepicker.css",
                ),
                "js" => array(
                    "assets/plugins/amcharts/amcharts.js",
                    "assets/plugins/amcharts/serial.js",
                    "assets/plugins/amcharts/pie.js",
                    "assets/plugins/amcharts/themes/light.js"
                ),
                "priority" => 'high'
            )
        );

        $this->template->load_common_template($data);
    }



    public function getCalendarInfo() {

         $output_arrays = [];
         $notifyEventt = $this->getSchlInfo();
         //echo '<pre>';print_r($notifyEventt);exit;
        
         $notifyEvent = ($notifyEventt != FALSE)? $notifyEventt : [];

         $output_arrays = array_merge($output_arrays, $notifyEvent);

         echo json_encode($output_arrays);exit;
         exit;
    }


    
    

    private function getSchlInfo() {
       $start_date = date("Y-m-d", strtotime($this->input->get('start')));
       $end_date = date("Y-m-d", strtotime($this->input->get('end')));

        $options['where'] = [
            'mac.REC_STATUS' => 'Y',
            'mac.MAIN_MAIN_DATE >= ' => $start_date,
            'mac.MAIN_MAIN_DATE <= ' => $end_date,
        ];
        $userType = getCurrentUserGroupId();
        $userid = getCurrentUserid();
        $options['join'][MAC_MAIN_FLOW.' as sup'] = ['sup.REC_AUTO_ID = mac.MAC_ID','left'];
        $options['return_type'] = 'result';
        $NotifyInfo = $this->common_model->getAlldata(MAC_MAIN .' as mac', ['mac.*,REC_NAME'], $options);
        //echo '<pre>';print_r($NotifyInfo);
       // echo $this->db->last_query();exit;
        $events = [];
        if ($NotifyInfo != FALSE && count($NotifyInfo) > 0) {
            foreach ($NotifyInfo as $row) {
                $nid = postData($row, 'MAIN_AUTO_ID');
                $title = postData($row, 'MAIN_ID'). ' - '.postData($row, 'REC_NAME');
                $startDate = postData($row, 'MAIN_MAIN_DATE');
                $endDate = postData($row, 'MAIN_MAIN_DATE');

                $base_url = BASE_URL();
                
                $url = $base_url.'mac/rec/viewSpare/' . encryptval($nid);

               // $url = 'http://104.211.139.218/Lumut_Port/Dev/V4_demo_mac/mac/rec/viewSpare/MWRsajBNbzZQOUxWVUs3UWZuUjBuQT09';
          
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
    public function  MainCompleted(){
        
        $options['where'] = [
            'REC_STATUS' => 'Y',
            'REC_MAIN_STATUS ' => '3',
        ];
       
        $options['return_type'] = 'row';
        $countCom = $this->common_model->getAlldata('MAC_MAIN_MAIN_FLOW', ['count(MAIN_AUTO_ID) as completed'], $options);

        return $countCom; 
    }

    public function  MainInprog(){
        $options['where'] = [
            'REC_STATUS' => 'Y',
            'REC_MAIN_STATUS ' => '2',
        ];
       
        $options['return_type'] = 'row';
        $countInprog = $this->common_model->getAlldata('MAC_MAIN_MAIN_FLOW', ['count(MAIN_AUTO_ID) as inprogres'], $options);

        return $countInprog; 
    }

    public function  MainSchl(){
       $options['where'] = [
            'REC_STATUS' => 'Y',
            'REC_MAIN_STATUS ' => '1',
        ];
       
        $options['return_type'] = 'row';
        $countSchl = $this->common_model->getAlldata('MAC_MAIN_MAIN_FLOW', ['count(MAIN_AUTO_ID) as scheduled'], $options);

        return $countSchl; 
    }

    public function  MainOverDue(){
       $options['where'] = [
            'REC_STATUS' => 'Y',
            'REC_MAIN_STATUS ' => '4',
        ];
       
        $options['return_type'] = 'row';
        $countOverdue = $this->common_model->getAlldata('MAC_MAIN_MAIN_FLOW', ['count(MAIN_AUTO_ID) as overdue'], $options);

        return $countOverdue; 
    }

    public function MainPieChart(){

         $options['where'] = [
            'REC_STATUS' => 'Y',
        ];

        $options['join'][SPEC_LOC.' as sup'] = ['sup.SL_AUTO_ID = mac.SPEC_LOC_ID','left'];

        $options['group_by'] = ['mac.SPEC_LOC_ID']; 
       
        $countSchl = $this->common_model->getAlldata('MAC_MAIN_MAIN_FLOW as mac', ['sup.SPECIFIC_LOC_NAME as loc_name,count(*) as count,sup.SL_AUTO_ID'], $options);

        return $countSchl; 

    }

}

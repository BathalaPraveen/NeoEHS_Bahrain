<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Rec extends CI_Controller {

    public function __construct() {
        parent::__construct();
        isLogin();
        $this->load->model('hmp/hmp_model', 'hmp');
        $this->load->model('atar/atar_model', 'atar');
        $this->load->helper('hmp_helper');
    }

    public function recInfo() {

        $SpecOptn['where'] = [
            'SPECIFIC_LOC_STATUS' => 'Y'
        ];
        $getAllspec = $this->common_model->getAlldata(SPEC_LOC, ['*'], $SpecOptn);
        $dropSpec = customFormDropDown($getAllspec, 'SL_AUTO_ID', 'SPECIFIC_LOC_NAME', 'Select Specific Location');

        $searchDashLoc = $this->input->get('searchLoc');

        $data = [
            'pageTitle' => 'Machine List',
            'view_file' => 'mac/form/list_form_rec',
            'site_title' => 'Machine List',
            'current_menu' => 'Machine List',
            'dropSpec' => $dropSpec,
            'searchDashLoc' => $searchDashLoc,
            'ajaxurl' => 'mac/rec/listRec'
        ];

        $this->template->load_table_template($data);
    }
    
    


    public function listRec() {

        global $recPermission;
        $table = MAC_MAIN_FLOW.' as mac';

        $mappedData = [];
        $request = $this->input->post();
        $searchextra = postData($request, 'searchextra');
        if ($searchextra != FALSE && count($searchextra) > 0) {
            foreach ($searchextra as $search) {
                $sName = postData($search, 'name');
                $sValue = postData($search, 'value');
                $mappedData[$sName] = $sValue;
            }
        }

        $userid = getCurrentUserid();
        $user_type = getCurrentUserGroupId();

        $column_order = array('REC_ID', 'REC_NAME', 'sup_name','FN_GET_LOCATION(REC_TER_ID)','FN_SPECIFIC_LOCATION_NAME(REC_SPEC_LOC_ID)','CREATED_ON',null);
        $aColumnSearch = array('REC_ID', 'REC_NAME', 'sup_name','FN_GET_LOCATION(REC_TER_ID)','FN_SPECIFIC_LOCATION_NAME(REC_SPEC_LOC_ID)', 'CREATED_ON');
        $order = array('CREATED_ON' => 'desc');

        //  print_r($user_type);
        if (in_array($user_type, $recPermission['add']) || is_admin()) {
            $where = [
                'REC_STATUS' => 'Y'
            ];
        }
        $options['join'][MAC_SUPP.' as sup'] = ['sup.id = mac.REC_SUPP_ID','left'];


        $options['select'] = ['REC_ID', 'REC_NAME', 'REC_AUTO_ID', 'REC_REC_DATE','sup_name', 'FN_GET_LOCATION(REC_TER_ID) as loc_name','FN_SPECIFIC_LOCATION_NAME(REC_SPEC_LOC_ID) as SPECIFIC_LOCATION','CREATED_ON'];

      

         if($mappedData != FALSE && count($mappedData) > 0){
            $searchStatus = postData($mappedData,'SPECIFIC_LOC_NAME');
            if($searchStatus > 0){
                 $where['REC_SPEC_LOC_ID'] = $searchStatus;
            }
            
        }


       // $listHmp = $this->common_model->get_datatables($table, $column_order, $aColumnSearch, $order, $where, $options);

        $listHmp = $this->common_model->get_datatables($table, $column_order, $aColumnSearch, $order, $where, $options);


       // echo $this->db->last_query();exit;
        $finalDatas = [];
        $i = 0;
        if (isset($listHmp) && !empty($listHmp)) {
            foreach ($listHmp as $ltKey => $ltVal) {
                $i++;
                $action = '';
                $id = encryptval($ltVal->REC_AUTO_ID);


                $user_type = getCurrentUserGroupId();

               // if (((in_array($user_type, $recPermission['add'])) && $ltVal->REC_MAIN_STATUS == '1' ) || (is_admin() && $ltVal->REC_MAIN_STATUS == '1')) {
                    $action .= " " . anchor('mac/rec/addRec/' . $id, '<i class="fa fa-edit"></i>', array('class' => '', 'title' => 'Edit'));

                    $action .= " " . anchor('mac/rec/SchlInfo?searchMac=' . $ltVal->REC_AUTO_ID, '<i class="fas fa-wrench"></i>', array('class' => '', 'title' => 'View Maintanence'));

                    $action .= " " . anchor('mac/rec/viewList/' . $id, '<i class="fa fa-eye"></i>', array('title' => 'view'));

                    $action .= "  " . anchor('#', '<i class="fa fa-trash"></i>', array('class' => 'deleteHmp', 'title' => 'Delete', 'delt-id' => $id));

                    
               // }
//                $action .= "<a href class='deleteLoctype' title ='Delete' datatype='cat' href='javascript:void(0)'><i class='fa fa-times'></i></a>";
               // $action .= " " . anchor('mac/rec/view/' . $id, '<i class="fa fa-eye"></i>', array('title' => 'view'));
                //$action .= " " . anchor('hmp/rec/pdf/' . $id, '<i class="fas fa-file-pdf" aria-hidden="true"></i>', array('class' => '', 'title' => 'PDF', 'target' => '_blank'));

                $rows = [];
                $rows[] = $ltVal->REC_ID;
                $rows[] = $ltVal->REC_NAME;
                $rows[] = $ltVal->sup_name;
                $rows[] = ucfirst($ltVal->loc_name);
                $rows[] = ucfirst($ltVal->SPECIFIC_LOCATION);
                $rows[] = convertDate($ltVal->CREATED_ON);
                $rows[] = $action;
                $finalDatas[] = $rows;
            }
        }

        $output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $this->common_model->count_all($table, $column_order, $aColumnSearch, $order, $where),
            "recordsFiltered" => $this->common_model->count_filtered($table, $column_order, $aColumnSearch, $order, $where),
            "data" => $finalDatas,
        );
        //output to json format
        echo json_encode($output);
    }

    public function addRec($id = '') {

        $did = decryptval($id);

        $getuniqueId = getMacNumber();
        $dropTermname = $dropSpec = [];
        global $idTypeData;

        $termOptn['where'] = [
            'TERMINAL_STATUS' => 'Y'
        ];
        $getAllterminal = $this->common_model->getAlldata(TERM, ['*'], $termOptn);
        $dropTermname = customFormDropDown($getAllterminal, 'TER_AUTO_ID', 'TERMINAL_NAME', 'Select Terminal Name');
        
        $SpecOptn['where'] = [
            'SPECIFIC_LOC_STATUS' => 'Y'
        ];
        $getAllspec = $this->common_model->getAlldata(SPEC_LOC, ['*'], $SpecOptn);
        $dropSpec = customFormDropDown($getAllspec, 'SL_AUTO_ID', 'SPECIFIC_LOC_NAME', 'Select Specific Location');

        $SuppOptn['where'] = [
            'sup_status' => 'Y'
        ];
        $getAllSupp = $this->common_model->getAlldata(MAC_SUPP, ['*'], $SuppOptn);
        $dropSuppname = customFormDropDown($getAllSupp, 'id', 'sup_name', 'Select Supplier Name');
        
         
        $getRecdatas = [];

        if ($did != '') {
            $optWhr['where'] = [
                'REC_AUTO_ID' => $did,
                'REC_STATUS' => 'Y'
            ];
            $optWhr['return_type'] = 'row';
            $getRecdatas = $this->common_model->getAlldata(MAC_MAIN_FLOW, ['*'], $optWhr);
        }


        if ($did != '') {
            $getAlluseeimage = [];
            $getAlluseeimage = $this->hmp->getRecordImagemac($did);
        }
        // print_r($getAlluseeimage);exit;
        $data = array(
            'view_file' => 'mac/form/add_form_rec',
            'current_menu' => 'Add Machine List',
            'getProgramdatas' => $getRecdatas,
            'getAutoId' => $getuniqueId,
            'getOthercertdet' => $getAlluseeimage,
            'locationDetails' => $dropTermname,
            'getSpecLocInfo' => $dropSpec,
            'idTypeData' => $idTypeData,
            'dropSuppname' => $dropSuppname,
        );
        $this->template->load_common_template($data);
    }

    public function deleteRecordcerti() {
        $certiId = $this->input->post('certiId');
        $delCerti = $this->common_model->updateData(MAC_IMAGE, ['REC_ATTACH_STATUS' => 'N'], ['REC_IMG_ID' => $certiId]);

        if ($delCerti) {
            if ($certiId == $delCerti) {
                $datResp = [
                    'status' => true,
                    'msg' => 'Machine Upload Deleted Successfully',
                ];
            } else {
                $datResp = [
                    'status' => false,
                    'msg' => 'Error in Deleting Machine Upload',
                ];
            }
        } else {
            $datResp = [
                'status' => false,
                'msg' => 'Error in Deleting Machine Upload',
            ];
        }
        echo json_encode($datResp);
    }

    public function saveRec($id = '') {
//         echo "<pre>";
////        print_R($this->input->post());
//        print_R($_FILES);
//        exit;
        $this->form_validation->set_rules('pro[REC_TER_ID]', 'Terminal', 'required|trim');
        $this->form_validation->set_rules('pro[REC_SPEC_LOC_ID]', 'Specific Location', 'required|trim');
        $this->form_validation->set_rules('pro[REC_NAME]', 'Machine Name', 'required|trim');
        $REC_REPORTER_ID = getCurrentUserid();

        $empDatas = $this->input->post('pro');
        $certiDatas = $this->input->post('certi');

        if ($this->form_validation->run() == true) {

            $did = decryptval($id);


            $inserEmpldatas = [
                'REC_NAME' => postData($empDatas, 'REC_NAME'),
                'REC_TER_ID' => postData($empDatas, 'REC_TER_ID'),
                'REC_SPEC_LOC_ID' => postData($empDatas, 'REC_SPEC_LOC_ID'),
                'REC_REC_DATE' => date('Y-m-d', strtotime(postData($empDatas, 'REC_REC_DATE'))),
                'REC_EXP_DATE' => date('Y-m-d', strtotime(postData($empDatas, 'REC_EXP_DATE'))),
                'REC_MOD_NAME' => postData($empDatas, 'REC_MOD_NAME'),
                'REC_MOD_NUM' => postData($empDatas, 'REC_MOD_NUM'),
                'REC_SUPP_ID' => postData($empDatas, 'REC_SUPP_ID'),
                'REC_MANU_NAME' => postData($empDatas, 'REC_MANU_NAME'),
                'REC_WAR' => postData($empDatas, 'REC_WAR'),
                'REC_WAR_TYPE' => postData($empDatas, 'REC_WAR_TYPE'),
                'REC_LOC_NAME' => postData($empDatas, 'REC_LOC_NAME'),
                'REC_DESC' => postData($empDatas, 'REC_DESC'),
                'REC_CREATOR_ID' => $REC_REPORTER_ID,
                'PROCURED_DATE' => date('Y-m-d', strtotime(postData($empDatas, 'PROCURED_DATE'))),
                'COMMISSIONED_DATE' => date('Y-m-d', strtotime(postData($empDatas, 'COMMISSIONED_DATE'))),
               // 'REC_ID' => postData($empDatas, 'REC_ID'),
            ]; 
            
           
            
            if ($did != '') {
                $updtEmpl = $this->common_model->updateData(MAC_MAIN_FLOW, $inserEmpldatas, ['REC_AUTO_ID' => $did]);
            } else {
                $getuniqueId = getMacNumber();
                $inserEmpldatas['REC_ID'] = $getuniqueId;
                $updtEmpl = $this->common_model->updateData(MAC_MAIN_FLOW, $inserEmpldatas);
            }
            

            //////image upload start
            if(isset($certiDatas) && !empty($certiDatas)){
                $imgDatasother = [];
                if(isset($_FILES) && !empty($_FILES)){
                  $imgDatasother = uploadMultipleimage($_FILES, 'assets/images/modules/hmp/mac/','oth_competency_certi');
                }
                  
               
                $imgKey = 0;
                
                foreach($certiDatas as $cKey => $cVal){
                   
                   /////////image upload start
           // print_r($imgDatasother[$imgKey]); echo "gggggggg";
                   if(!empty($imgDatasother[$imgKey])){
                      // print_r($imgDatasother[$imgKey]);exit;
                        $imgUplname =  $imgDatasother[$imgKey]['uploadname'];
                        $imgUplpath =  $imgDatasother[$imgKey]['uploadpath'];
                        $imgUplext =  $imgDatasother[$imgKey]['uploadextension'];
                        $imgUplsize =  $imgDatasother[$imgKey]['filesize'];
                        $insertOthercerti['REC_FILENAME'] = $imgUplname;
                        $insertOthercerti['REC_FILE_PATH'] = $imgUplpath;
                        $insertOthercerti['REC_FILE_EXT'] = $imgUplext;
                        $insertOthercerti['REC_FILE_SIZE'] = $imgUplsize;
                    }else{
                       $userImgs = $this->input->post('other_user_img');
                        $uplImgdatas = $userImgs[$imgKey];
                    }
         
                     
            /////////image upload end
//               print_R($insertOthercerti);
               if($did != ''){
                 
                   if(!empty($imgDatasother[$imgKey])){
                       
                        $othCompIDedit =  postData($cVal,'other_compCerti_ID');
                        if(isset($othCompIDedit) && !empty($othCompIDedit)){
                         //   echo "fsdfsa";exit;
                            $othercertiWhere['REC_IMG_ID'] = $othCompIDedit;
                            $insertOthercerti['FK_REC_MAIN_ID'] = $did;
                           
                            
                           $updateOthercert = $this->common_model->updateData(MAC_IMAGE,$insertOthercerti,$othercertiWhere);
                        }else{
                            $insertOthercerti['FK_REC_MAIN_ID'] = $did;
                            $updateOthercert = $this->common_model->updateData(MAC_IMAGE,$insertOthercerti);
                        }
                   }
                 
                    
                 }else{
                     $insertOthercerti['FK_REC_MAIN_ID'] = $updtEmpl;
                    $updateOthercert = $this->common_model->updateData(MAC_IMAGE,$insertOthercerti);
                 }
                 $imgKey++;
                  }
                 
                  
            }
            /////////image upload end

            if ($updtEmpl) {

                if ($did != '') {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Success!</span> Machine List has been Updated</div>');
                } else {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Success!</span> Machine List has been Created</div>');
                }
                redirect('mac/rec/recInfo');
            } else {
                if ($did != '') {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Error!</span> Machine List cannot be Updated</div>');
                } else {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Error!</span> Machine List cannot be Created</div>');
                }
                redirect('mac/rec/recInfo');
            }
        } else {
            $this->addRec($id);
        }
    }

    public function deleteRec() {
        $deleteId = $this->input->post('delid');
        $updtDelete = $this->common_model->updateData(MAC_MAIN_FLOW, ['REC_STATUS' => 'N'], ['REC_AUTO_ID' => decryptval($deleteId)]);
        $updtImgDelete = $this->common_model->updateData(MAC_IMAGE, ['REC_ATTACH_STATUS' => 'N'], ['FK_REC_MAIN_ID' => decryptval($deleteId)]);
        if ($updtDelete) {
            $retData = [
                'status' => true,
                'msgs' => 'Machine List has been deleted successfully'
            ];
        } else {
            $retData = [
                'status' => false,
                'msgs' => 'Error in deleting Machine List! Try Again later.'
            ];
        }
        echo json_encode($retData);
    }

   public function SchlInfo() {


            $optMac['where'] = [
                'REC_STATUS' => 'Y'
            ];
            $optMac['return_type'] = 'result';
            $getMacdatas = $this->common_model->getAlldata(MAC_MAIN_FLOW, ['CONCAT(REC_ID," - ",REC_NAME) AS REC_NAME,REC_AUTO_ID'], $optMac);
            $dropMacname = customFormDropDown($getMacdatas, 'REC_AUTO_ID', 'REC_NAME', 'Select Machine Name');

            $optEmp['where'] = [
                'EMP_STATUS' => 'Y'
            ];
            $optEmp['return_type'] = 'result';
            $getEmpdatas = $this->common_model->getAlldata('EMPLOYEE_MANAGEMENT', ['*'], $optEmp);
            $dropEmpname = customFormDropDown($getEmpdatas, 'EMP_AUTO_ID', 'EMP_NAME', 'Select Engineer Name');

            $optMan['where'] = [
                'INSP_CHECK_TYP_STATUS' => 'Y'
            ];
            $optMan['return_type'] = 'result';
            $getMandatas = $this->common_model->getAlldata(MAC_TYPE, ['*'], $optMan);
            $dropManname = customFormDropDown($getMandatas, 'INSP_CHECK_TYP_ID', 'INSP_CHECK_TYP_NAME', 'Select Maintenance Type');

            global $ListOfFulstatus;

            $searchDashmac = $this->input->get('searchMac');
            $searchDash = $this->input->get('search');

        $data = [
            'pageTitle' => 'Schedule List',
            'view_file' => 'mac/schedule/list_form_rec',
            'site_title' => 'Schedule List',
            'current_menu' => 'Schedule List',
            'dropMacname' => $dropMacname,
            'dropEmpname' => $dropEmpname,
            'dropManname' => $dropManname,
            'ListOfFulstatus' => $ListOfFulstatus,
            'searchDashmac' => $searchDashmac,
            'searchDash' => $searchDash,
            'ajaxurl' => 'mac/rec/listSchl'
        ];

        $this->template->load_table_template($data);
    }
    
    


    public function listSchl() {

        global $recPermission;
        $table = MAC_MAIN.' as mac';

        $mappedData = [];
        $request = $this->input->post();

        $searchextra = postData($request, 'searchextra');
        if ($searchextra != FALSE && count($searchextra) > 0) {
            foreach ($searchextra as $search) {
                $sName = postData($search, 'name');
                $sValue = postData($search, 'value');
                $mappedData[$sName] = $sValue;
            }
        }

        //echo '<pre>';print_r($mappedData);exit;

        $userid = getCurrentUserid();
        $user_type = getCurrentUserGroupId();

        $column_order = array('MAIN_ID', 'REC_NAME', 'EMP_NAME','MAIN_MAIN_DATE','INSP_CHECK_TYP_NAME', 'mac.CREATED_ON');
        $column_search = array('MAIN_ID', 'REC_NAME', 'EMP_NAME','MAIN_MAIN_DATE','INSP_CHECK_TYP_NAME','mac.CREATED_ON');


        $order = array('mac.CREATED_ON' => 'desc');

        if (in_array($user_type, $recPermission['add']) || is_admin()) {
            $where = [
                'mac.REC_STATUS' => 'Y'
            ];
        }

        $options['join']['EMPLOYEE_MANAGEMENT as Emp'] = ['Emp.EMP_AUTO_ID = mac.MAIN_ASSIGNER_ID','left'];
        $options['join'][MAC_MAIN_FLOW.' as macMn'] = ['macMn.REC_AUTO_ID = mac.MAC_ID','left'];
         $options['join'][MAC_TYPE.' as macTy'] = ['macTy.INSP_CHECK_TYP_ID = mac.MAIN_TYPE_ID','left'];
        
        $options['select'] = ['MAIN_AUTO_ID','MAC_ID', 'MAIN_ID', 'INSP_CHECK_TYP_NAME','REC_MAIN_STATUS','REC_NAME','EMP_NAME','MAIN_ASSIGNER_ID','MAIN_MAIN_DATE','mac.CREATED_ON'];

        if($mappedData != FALSE && count($mappedData) > 0){
            //echo '<pre>';print_r($mappedData);exit;
            $MAC_ID = postData($mappedData,'MAC_ID');
            $MAIN_ASSIGNER_ID = postData($mappedData,'MAIN_ASSIGNER_ID');
            $MAIN_TYPE_ID = postData($mappedData,'MAIN_TYPE_ID');
            $REC_MAIN_STATUS = postData($mappedData,'REC_MAIN_STATUS');

            if($MAC_ID > 0){
                 $where['MAC_ID'] = $MAC_ID;
            }
            if($MAIN_ASSIGNER_ID > 0){
                 $where['MAIN_ASSIGNER_ID'] = $MAIN_ASSIGNER_ID;
            }
            if($MAIN_TYPE_ID > 0){
                 $where['MAIN_TYPE_ID'] = $MAIN_TYPE_ID;
            }
            if($REC_MAIN_STATUS > 0){
                 $where['REC_MAIN_STATUS'] = $REC_MAIN_STATUS;
            }

            $maindate = postData($mappedData, 'MAIN_MAIN_DATE');
            $startdate = postData($mappedData, 'FROM_DATE');
            $enddate = postData($mappedData, 'TO_DATE');

            $year = postData($mappedData, 'yearInfo');
            //echo '<pre>';print_r($year);exit;
      // echo '<pre>';print_r($where);
            if ($maindate != '') {
                $maindate = date('Y-m-d', strtotime($maindate));
                 $where['MAIN_MAIN_DATE '] = $maindate;


               
            }
            if ($startdate != '') {
                $startdate = date('Y-m-d', strtotime($startdate));
                 $where['MAIN_MAIN_DATE >= '] = $startdate;
            }

            if ($enddate != '') {
                $enddate = date('Y-m-d', strtotime($enddate));
                 $where['MAIN_MAIN_DATE <= '] = $enddate;
               
            }
            if ($year != '') {
                $where['YEAR(MAIN_MAIN_DATE)'] = $year;
              //echo '<pre>';print_r($options);exit;

            }
            
        }



        $listHmp = $this->common_model->get_datatables($table, $column_order, $column_search, $order, $where, $options);
        //echo $this->db->last_query();exit;
        $finalDatas = [];
        $i = 0;
        if (isset($listHmp) && !empty($listHmp)) {
            foreach ($listHmp as $ltKey => $ltVal) {
                $i++;
                $action = '';
                $id = encryptval($ltVal->MAIN_AUTO_ID);

                if($ltVal->REC_MAIN_STATUS == '1'){

                    $titileStat1 = '<label class="btn btn-xs btn-primary">Scheduled</label>';

                }else if($ltVal->REC_MAIN_STATUS == '2'){

                    $titileStat1 = '<label class="btn btn-xs btn-warning">In progress</label>';

                }else if($ltVal->REC_MAIN_STATUS == '3'){

                    $titileStat1 = '<label class="btn btn-xs btn-success">Completed</label>';

                }
                else {

                    $titileStat1 = '<label class="btn btn-xs btn-danger">Overdue</label>'; 
                }


                $user_type = getCurrentUserGroupId();

               // if (((in_array($user_type, $recPermission['add'])) && $ltVal->REC_MAIN_STATUS == '1' ) || (is_admin() && $ltVal->REC_MAIN_STATUS == '1')) {
                    $action .= " " . anchor('mac/rec/addSchl/' . $id, '<i class="fa fa-edit"></i>', array('class' => '', 'title' => 'Edit'));

                    $action .= "  " . anchor('#', '<i class="fa fa-trash"></i>', array('class' => 'deleteSchl', 'title' => 'Delete', 'delt-id' => $id));

                    $action .= " " . anchor('mac/rec/viewSpare/' . $id, '<i class="fa fa-eye"></i>', array('title' => 'Spare Update'));
               // }
//                $action .= "<a href class='deleteLoctype' title ='Delete' datatype='cat' href='javascript:void(0)'><i class='fa fa-times'></i></a>";
               // $action .= " " . anchor('mac/rec/view/' . $id, '<i class="fa fa-eye"></i>', array('title' => 'view'));
                //$action .= " " . anchor('hmp/rec/pdf/' . $id, '<i class="fas fa-file-pdf" aria-hidden="true"></i>', array('class' => '', 'title' => 'PDF', 'target' => '_blank'));

                $rows = [];
                $rows[] = $ltVal->MAIN_ID;
                $rows[] = $ltVal->REC_NAME;
                $rows[] = $ltVal->EMP_NAME;
                $rows[] = convertDate($ltVal->MAIN_MAIN_DATE);
                $rows[] = $ltVal->INSP_CHECK_TYP_NAME;
                $rows[] = $titileStat1;
                $rows[] = convertDate($ltVal->CREATED_ON);
                $rows[] = $action;
                $finalDatas[] = $rows;
            }
        }

        $output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $this->common_model->count_all($table, $column_order, $column_search, $order, $where),
            "recordsFiltered" => $this->common_model->count_filtered($table, $column_order, $column_search, $order, $where),
            "data" => $finalDatas,
        );
        //output to json format
        echo json_encode($output);
    }

     public function addSchl($id = '') {

        $did = decryptval($id);

        global $idTypeData;
        global $alertTypInt;
        global $AlertFormt;


        $getuniqueId = getSchNumber();

            $optMac['where'] = [
                'REC_STATUS' => 'Y'
            ];
            $optMac['return_type'] = 'result';
            $getMacdatas = $this->common_model->getAlldata(MAC_MAIN_FLOW, ['CONCAT(REC_ID," - ",REC_NAME) AS REC_NAME,REC_AUTO_ID'], $optMac);
            $dropMacname = customFormDropDown($getMacdatas, 'REC_AUTO_ID', 'REC_NAME', 'Select Machine Name');

             $optEmp['where'] = [
                'EMP_STATUS' => 'Y'
            ];
            $optEmp['return_type'] = 'result';
            $getEmpdatas = $this->common_model->getAlldata('EMPLOYEE_MANAGEMENT', ['*'], $optEmp);
            $dropEmpname = customFormDropDown($getEmpdatas, 'EMP_AUTO_ID', 'EMP_NAME', 'Select Engineer Name');

            $optMan['where'] = [
                'INSP_CHECK_TYP_STATUS' => 'Y'
            ];
            $optMan['return_type'] = 'result';
            $getMandatas = $this->common_model->getAlldata(MAC_TYPE, ['*'], $optMan);
            $dropManname = customFormDropDown($getMandatas, 'INSP_CHECK_TYP_ID', 'INSP_CHECK_TYP_NAME', 'Select Maintenance Type');

        $getRecdatas = [];

        if ($did != '') {
            $optWhr['where'] = [
                'MAIN_AUTO_ID' => $did,
                'REC_STATUS' => 'Y'
            ];
            $optWhr['return_type'] = 'row';
            $getRecdatas = $this->common_model->getAlldata(MAC_MAIN, ['*'], $optWhr);
        }


        
        $data = array(
            'view_file' => 'mac/schedule/add_form_rec',
            'current_menu' => 'Add Schedule List',
            'getAutoId' => $getuniqueId,
            'idTypeData' => $idTypeData,
            'dropMacname' => $dropMacname,
            'dropEmpname' => $dropEmpname,
            'alertTypInt' => $alertTypInt,
            'AlertFormt' => $AlertFormt,
            'dropManname' => $dropManname,
            'getProgramdatas' => $getRecdatas
        );
        $this->template->load_common_template($data);
    }

    public function saveSchl($id = '') {

        $this->form_validation->set_rules('pro[MAC_ID]', 'Machine Name', 'required|trim');
        $this->form_validation->set_rules('pro[MAIN_ASSIGNER_ID]', 'Engineer Name', 'required|trim');
        $REC_REPORTER_ID = getCurrentUserid();

        $empDatas = $this->input->post('pro');

        $optWhr['where'] = [
                'REC_AUTO_ID' => postData($empDatas, 'MAC_ID'),
                'REC_STATUS' => 'Y'
            ];
            $optWhr['return_type'] = 'row';
            $getSpeLocdata = $this->common_model->getAlldata(MAC_MAIN_FLOW, ['REC_SPEC_LOC_ID'], $optWhr);
            


        if ($this->form_validation->run() == true) {

          $did = decryptval($id);


            $inserEmpldatas = [
                //'MAIN_ID' => postData($empDatas, 'MAIN_ID'),
                'MAC_ID' => postData($empDatas, 'MAC_ID'),
                'SPEC_LOC_ID' => $getSpeLocdata->REC_SPEC_LOC_ID,
                'MAIN_MAIN_DATE' => date('Y-m-d', strtotime(postData($empDatas, 'MAIN_MAIN_DATE'))),
                'MAIN_ASSIGNER_ID' => postData($empDatas, 'MAIN_ASSIGNER_ID'),
                'MAIN_ALERT_BFR' => postData($empDatas, 'MAIN_ALERT_BFR'),
                'MAIN_ALERT_BFR_TYPE' => postData($empDatas, 'MAIN_ALERT_BFR_TYPE'),
                'MAIN_ALERT_INTERVEL' => postData($empDatas, 'MAIN_ALERT_INTERVEL'),
                'MAIN_ALERT_INTERVEL_TYPE' => postData($empDatas, 'MAIN_ALERT_INTERVEL_TYPE'),
                'MAIN_ALERT_FORMAT' => postData($empDatas, 'MAIN_ALERT_FORMAT'),
                'MAIN_DESC' => postData($empDatas, 'MAIN_DESC'),
                'MAIN_TYPE_ID' => postData($empDatas, 'MAIN_TYPE_ID'),
                'MAIN_ASSIGNED_BY' => $REC_REPORTER_ID,
            ];
            
           
            
            if ($did != '') {
                $updtEmpl = $this->common_model->updateData(MAC_MAIN, $inserEmpldatas, ['MAIN_AUTO_ID' => $did]);
                //echo $this->db->last_query();exit;
            } else {
                $getuniqueId = getSchNumber();
                $inserEmpldatas['MAIN_ID'] = $getuniqueId;
                $updtEmpl = $this->common_model->updateData(MAC_MAIN, $inserEmpldatas);
            }
            

          

            if ($updtEmpl) {

                if ($did != '') {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Success!</span> Schedule List has been Updated</div>');
                } else {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Success!</span> Schedule List has been Created</div>');
                }
                redirect('mac/rec/SchlInfo');
            } else {
                if ($did != '') {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Error!</span> Schedule List cannot be Updated</div>');
                } else {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Error!</span> Schedule List cannot be Created</div>');
                }
                redirect('mac/rec/SchlInfo');
            }
        } else {
            $this->addRec($id);
        }
    }

     public function deleteSchl() {
        $deleteId = $this->input->post('delid');
        $updtDelete = $this->common_model->updateData(MAC_MAIN, ['REC_STATUS' => 'N'], ['MAIN_AUTO_ID' => decryptval($deleteId)]);

        if ($updtDelete) {
            $retData = [
                'status' => true,
                'msgs' => 'Schedule List has been deleted successfully'
            ];
        } else {
            $retData = [
                'status' => false,
                'msgs' => 'Error in deleting Schedule List! Try Again later.'
            ];
        }
        echo json_encode($retData);
    }

    public function viewSpare($id = ''){

        global $ListOfstatus;

        if ($id != '') {
            $decryptRecId = decryptval($id);

           $emplOptns['where'] = [
            'MAIN_AUTO_ID' => $decryptRecId,
           ];
          $emplOptns['join']['EMPLOYEE_MANAGEMENT as emp'] = ['emp.EMP_AUTO_ID = des.MAIN_ASSIGNER_ID','left'];
          $emplOptns['join'][MAC_MAIN_FLOW.' as couOwn'] = ['couOwn.REC_AUTO_ID = des.MAC_ID','left'];
          $emplOptns['join'][MAC_TYPE.' as mech'] = ['mech.INSP_CHECK_TYP_ID = des.MAIN_TYPE_ID','left'];
          $emplOptns['return_type'] = 'row';
          $getEmploydetails = $this->common_model->getAlldata(MAC_MAIN . ' as des', ['des.*','emp.EMP_NAME','couOwn.REC_NAME','mech.INSP_CHECK_TYP_NAME'], $emplOptns);
          //echo $this->db->last_query();exit;

            $optMac['where'] = [
                'INSP_SPARE_TYP_STATUS' => 'Y',
            ];
            $optMac['return_type'] = 'result';
            $getMacdatas = $this->common_model->getAlldata(MAC_SPARE, ['*'], $optMac);
            $dropSparename = customFormDropDown($getMacdatas, 'INSP_SPARE_TYP_ID', 'INSP_SPARE_TYP_NAME', '');
        }

        $data = [
            'view_file' => 'mac/schedule/view_report_rec',
            'current_menu' => 'View Schedule List',
            'editData' => $getEmploydetails,
            'ListOfstatus' => $ListOfstatus,
            'dropSparename' => $dropSparename,
        ]; 


        $this->template->load_common_template($data);


    }

    public function saveViewSchl($id = ''){

        $this->form_validation->set_rules('pro[REC_MAIN_STATUS]', 'Status', 'required|trim');

        $empDatas = $this->input->post('pro');

        $spareItems =$this->input->post('MAIN_SPARE');

        
        

        if ($this->form_validation->run() == true) {

          $did = decryptval($id);

          $MAIN_SPARE = implode(',', $spareItems);


            $inserEmpldatas = [
                'REC_MAIN_STATUS' => postData($empDatas, 'REC_MAIN_STATUS'),
                'MAIN_SPARE_DESC' => postData($empDatas, 'MAIN_SPARE_DESC'),
                'MAIN_SPARE' => $MAIN_SPARE,
               ];

            
            if ($did != '') {
                $updtEmpl = $this->common_model->updateData(MAC_MAIN, $inserEmpldatas, ['MAIN_AUTO_ID' => $did]);
            } 

          

            if ($updtEmpl) {

                if ($did != '') {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Success!</span> Spare Parts has been Updated</div>');
                } else {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Success!</span> Spare Parts has been Created</div>');
                }
                redirect('mac/rec/SchlInfo');
            } else {
                if ($did != '') {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Error!</span> Spare Parts cannot be Updated</div>');
                } else {
                    $this->session->set_flashdata('hmpflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span>Error!</span> Spare Parts cannot be Created</div>');
                }
                redirect('mac/rec/SchlInfo');
            }
        } else {
            $this->addRec($id);
        }

    }


    public function MainReport() {

        $optMac['where'] = [
                'INSP_SPARE_TYP_STATUS' => 'Y',
            ];
        $optMac['return_type'] = 'result';
        $getMacdatas = $this->common_model->getAlldata(MAC_SPARE, ['*'], $optMac);
        $dropSparename = customFormDropDown($getMacdatas, 'INSP_SPARE_TYP_ID', 'INSP_SPARE_TYP_NAME', 'Select Spare Parts');

        $data = [
            'pageTitle' => 'Maintenance Report',
            'view_file' => 'mac/reports/list_form_rec_main',
            'site_title' => 'Maintenance Report',
            'current_menu' => 'Maintenance Report',
            'dropSparename' => $dropSparename,
            'ajaxurl' => 'mac/rec/listMain'
        ];

        $this->template->load_table_template($data);
    }
    
    


    public function listMain() {

        global $recPermission;
        $table = MAC_MAIN.' as mac';

        $mappedData = [];
        $request = $this->input->post();
//echo '<pre>';print_r($request);exit;
        $searchextra = postData($request, 'searchextra');
        if ($searchextra != FALSE && count($searchextra) > 0) {
            foreach ($searchextra as $search) {
                $sName = postData($search, 'name');
                $sValue = postData($search, 'value');
                $mappedData[$sName] = $sValue;
            }
        }

        $userid = getCurrentUserid();
        $user_type = getCurrentUserGroupId();

        $column_order = array('MAIN_ID', 'REC_NAME','MAIN_MAIN_DATE', 'EMP_NAME','spare.INSP_SPARE_TYP_NAME','mac.CREATED_ON');
        $column_search = array('MAIN_ID', 'REC_NAME','MAIN_MAIN_DATE', 'EMP_NAME','spare.INSP_SPARE_TYP_NAME','mac.CREATED_ON');

        

        $order = array('mac.CREATED_ON' => 'desc');

        //  print_r($user_type);
        if (in_array($user_type, $recPermission['add']) || is_admin()) {
            $where = [
                'mac.REC_STATUS' => 'Y'
            ];
        }

        

        $options['join'] = [
        'MAC_SPARE_TYPE AS spare'=>['FIND_IN_SET(spare.INSP_SPARE_TYP_ID , mac.MAIN_SPARE)>0','left'],
        'EMPLOYEE_MANAGEMENT AS Emp'=>['Emp.EMP_AUTO_ID = mac.MAIN_ASSIGNER_ID','left'],
        'MAC_MAIN_FLOW AS macMn'=>['macMn.REC_AUTO_ID = mac.MAC_ID','left']
           ];

        $options['select'] = ['MAIN_AUTO_ID','MAC_ID','group_concat(spare.INSP_SPARE_TYP_NAME) as INSP_SPARE_TYP_NAME', 'MAIN_ID','REC_NAME', 'EMP_NAME','MAIN_ASSIGNER_ID','MAIN_MAIN_DATE','mac.CREATED_ON'];

        $options['group_by'] = ['MAIN_AUTO_ID']; 

        

         if($mappedData != FALSE && count($mappedData) > 0){
            $searchStatus = postData($mappedData,'INSP_SPARE_TYP_NAME');
            if($searchStatus > 0){
                 $options['find_in_set'] = [
                    'MAIN_SPARE' => $searchStatus
                ];

               
            }

           
        }


        $listHmp = $this->common_model->get_datatables($table, $column_order, $column_search, $order, $where, $options);
//echo $this->db->last_query();exit;
        $finalDatas = [];
        $i = 0;
        if (isset($listHmp) && !empty($listHmp)) {
            foreach ($listHmp as $ltKey => $ltVal) {
                $i++;
                $action = '';
                $id = encryptval($ltVal->MAIN_AUTO_ID);


                $user_type = getCurrentUserGroupId();

               

                $rows = [];
                $rows[] = $ltVal->MAIN_ID;
                $rows[] = $ltVal->REC_NAME;
                $rows[] = convertDate($ltVal->MAIN_MAIN_DATE);
                $rows[] = $ltVal->EMP_NAME;
                $rows[] = $ltVal->INSP_SPARE_TYP_NAME;
                $rows[] = convertDate($ltVal->CREATED_ON);
                $finalDatas[] = $rows;
            }
        }

        $output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $this->common_model->count_all($table, $column_order, $column_search, $order, $where),
            "recordsFiltered" => $this->common_model->count_filtered($table, $column_order, $column_search, $order, $where),
            "data" => $finalDatas,
        );
        //output to json format
        echo json_encode($output);
    }

    public function viewList($id = ''){

    	global $ListOfstatus;

        if ($id != '') {
            $decryptRecId = decryptval($id);

           $emplOptns['where'] = [
            'REC_AUTO_ID' => $decryptRecId,
           ];
          $emplOptns['join']['SPECIFIC_LOCATION as sl'] = ['sl.SL_AUTO_ID = des.REC_SPEC_LOC_ID','left'];
          $emplOptns['join']['TERMINAL_MANAGEMENT as tm'] = ['tm.TER_AUTO_ID = des.REC_TER_ID','left'];
          $emplOptns['join']['MAC_SUPPLIERS as sp'] = ['sp.id = des.REC_SUPP_ID','left'];
          $emplOptns['return_type'] = 'row';
          $getEmploydetails = $this->common_model->getAlldata(MAC_MAIN_FLOW . ' as des', ['des.*','sl.SPECIFIC_LOC_NAME','tm.TERMINAL_NAME','sp.sup_name'], $emplOptns);


          $SchlOptns['where'] = [
            'MAC_ID' => $decryptRecId,
           ];
          $SchlOptns['join']['EMPLOYEE_MANAGEMENT as emp'] = ['emp.EMP_AUTO_ID = des.MAIN_ASSIGNER_ID','left'];
          $SchlOptns['join']['MAC_SPARE_TYPE AS spare'] = ['FIND_IN_SET(spare.INSP_SPARE_TYP_ID , des.MAIN_SPARE)>0','left'];
          $SchlOptns['join'][MAC_TYPE.' as mech'] = ['mech.INSP_CHECK_TYP_ID = des.MAIN_TYPE_ID','left'];
          $SchlOptns['return_type'] = 'result';

          $SchlOptns['group_by'] = ['MAIN_AUTO_ID']; 

          $getSchldetails = $this->common_model->getAlldata(MAC_MAIN . ' as des', ['des.*','emp.EMP_NAME','mech.INSP_CHECK_TYP_NAME','group_concat(spare.INSP_SPARE_TYP_NAME) as INSP_SPARE_TYP_NAME'], $SchlOptns);


         
          $getimage = $this->hmp->getRecordImageMac($decryptRecId);
        }

        $data = [
            'view_file' => 'mac/form/view_report_rec',
            'current_menu' => 'View Schedule List',
            'editData' => $getEmploydetails,
            'ListOfstatus' => $ListOfstatus,
            'getOthercertdet' => $getimage,
            'getSchldetails' => $getSchldetails,
        ]; 


        $this->template->load_common_template($data);


    }



}

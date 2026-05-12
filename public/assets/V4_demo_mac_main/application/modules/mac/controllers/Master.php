<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends CI_Controller {

    public function __construct() {
        parent::__construct();
        isLogin();
        $this->load->model('hmp/hmp_model', 'hmp');
        $this->load->helper('hmp_helper');
    }

    public function index(){
        
         $data = array(
            'view_file' => 'mac/inspection_checklist/list_checklist',
            'site_title' => 'Maintenance List',
            'current_menu' => 'Maintenance List',
            'ajaxurl' => 'mac/master/list_inspchecklist',
        );

        $this->template->load_table_template($data);
    }
    
     public function list_inspchecklist() {
        $table = MAC_TYPE;
        $column_order = array(null, 'INSP_CHECK_TYP_NAME', 'CREATED_ON', null);
        $column_search = array('INSP_CHECK_TYP_NAME', 'CREATED_ON');
        $order = array('INSP_CHECK_TYP_ID' => 'desc');
        $where = ['INSP_CHECK_TYP_STATUS' => 'Y'];

        $listResp = $this->common_model->get_datatables($table, $column_order, $column_order, $order, $where);
//echo $this->db->last_query();
//print_R($listResp);
//exit;
        $finalDatas = [];
        $i = 0;
        if(isset($listResp) && !empty($listResp)){
        foreach ($listResp as $ltKey => $ltVal) {
            $i++;
            $action = '';
            $id = encryptval($ltVal->INSP_CHECK_TYP_ID);

            $action .= " " . anchor('mac/master/addInsp_checklist/' . $id, '<i class="fa fa-edit"></i>', array('class' => 'resptarget', 'title' => 'Edit'));

            $action .= " " . anchor('#', '<i class="fa fa-trash"></i>', array('class' => 'deleteInspchecklist', 'title' => 'Delete', 'delt-id' => $id));
            //$action .= "<a href class='deleteLoctype' title ='Delete' datatype='cat' href='javascript:void(0)'><i class='fa fa-times'></i></a>";

            $rows = [];
//            $rows[] = $i;
            $rows[] = $ltVal->INSP_CHECK_TYP_NAME;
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
    
      public function addInsp_checklist($id = '') {

        $getRespdatas = [];
        if ($id != '') {
            $optWhr['where'] = [
                'INSP_CHECK_TYP_ID' => decryptval($id)
            ];
            $optWhr['return_type'] = 'row';
            $getRespdatas = $this->common_model->getAlldata(MAC_TYPE, ['*'], $optWhr);
        }

        $data = array(
            'view_file' => 'mac/inspection_checklist/add_checklist',
            'current_menu' => 'Add Maintenance Type',
            'getRespdatas' => $getRespdatas
        );
        $this->template->load_popup_template($data);
    }
    
     public function saveInsp_checklist() {

        $getrespdatas = $this->input->post('insp');
        $hidEditrespid = postData($getrespdatas, 'hiddenrespID');
        if($hidEditrespid == '') {
             $this->form_validation->set_rules('insp[checklist_name]', 'Maintenance Type', 'required|min_length[3]');
        } else {
        $this->form_validation->set_rules('insp[checklist_name]', 'Maintenance Type', 'required|min_length[3]');
        }
// print_r($this->input->post());
        if ($this->form_validation->run() == true) {
            $getrespdatas = $this->input->post('insp');

            $hidEditrespid = postData($getrespdatas, 'hiddenrespID');
            $respdatas = [
                'INSP_CHECK_TYP_NAME' => postData($getrespdatas, 'checklist_name'),
//            'LOC_TYPE_STATUS' => 'Y',
            ];
            $updtWhr = [];
            if ($hidEditrespid != '') {
                $updtWhr = [
                    'INSP_CHECK_TYP_ID' => $hidEditrespid
                ];
            }

            $updRoletyp = $this->common_model->updateData(MAC_TYPE, $respdatas, $updtWhr);
//echo $this->db->last_query();
//print_r($updRoletyp);
//exit;
            if (($updRoletyp)) {

                $data = [
                    'status' => true
                ];
                if ($hidEditrespid != '') {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-check-circle"></i> Success!</span> Maintenance Type has been Updated</div>');
                } else {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-check-circle"></i> Success!</span> Maintenance Type has been Created</div>');
                }
            } else {
                $data = [
                    'status' => false
                ];
                if ($hidEditrespid != '') {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-times-circle"></i> Sorry!</span> Maintenance Type cannot be Updated</div>');
                } else {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-times-circle"></i> Sorry!</span> Maintenance Type cannot be Created</div>');
                }

//          redirect('master/addLocatype/');
            }
        } else {

            $data = [
                'status' => 'error',
                'checklist_name' => strip_tags(form_error('insp[checklist_name]')),
            ];
        }
        echo json_encode($data);
    }
    
     public function deleteInsp_checklist() {

        $deleteId = $this->input->post('delid');
        $updtDelete = $this->common_model->updateData(MAC_TYPE, ['INSP_CHECK_TYP_STATUS' => 'N'], ['INSP_CHECK_TYP_ID' => decryptval($deleteId)]);

        if ($updtDelete) {
            $retData = [
                'status' => true,
                'msgs' => 'Maintenance Type deleted successfully'
            ];
        } else {
            $retData = [
                'status' => false,
                'msgs' => 'Error in deleting Maintenance Type'
            ];
        }
        echo json_encode($retData);
    }


    public function supplier(){
        
         $data = array(
            'view_file' => 'mac/supplier_form/list_supplier',
            'site_title' => 'Supplier List',
            'current_menu' => 'Supplier List',
            'ajaxurl' => 'mac/master/list_supplierlist',
        );

        $this->template->load_table_template($data);
    }
    
     public function list_supplierlist() {
        $table = MAC_SUPP;
        $column_order = array(null, 'sup_id','sup_name', 'CREATED_ON', null);
        $column_search = array('sup_id','sup_name', 'CREATED_ON');
        $order = array('id' => 'desc');
        $where = ['sup_status' => 'Y'];

        $listResp = $this->common_model->get_datatables($table, $column_order, $column_order, $order, $where);
//echo $this->db->last_query();
//print_R($listResp);
//exit;
        $finalDatas = [];
        $i = 0;
        if(isset($listResp) && !empty($listResp)){
        foreach ($listResp as $ltKey => $ltVal) {
            $i++;
            $action = '';
            $id = encryptval($ltVal->id);

            $action .= " " . anchor('mac/master/addSupp_checklist/' . $id, '<i class="fa fa-edit"></i>', array('class' => 'resptarget', 'title' => 'Edit'));

            $action .= " " . anchor('#', '<i class="fa fa-trash"></i>', array('class' => 'deleteSupplierlist', 'title' => 'Delete', 'delt-id' => $id));
            //$action .= "<a href class='deleteLoctype' title ='Delete' datatype='cat' href='javascript:void(0)'><i class='fa fa-times'></i></a>";

            $rows = [];
//            $rows[] = $i;
            $rows[] = $ltVal->sup_id;
            $rows[] = $ltVal->sup_name;
            $rows[] = convertDate($ltVal->sup_created_on);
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
    
      public function addSupp_checklist($id = '') {

      	$getRespdatas = [];
      	if($id !=''){
          
             $optWhr['where'] = [
                'id' => decryptval($id)
            ];
            $optWhr['return_type'] = 'row';
            $getRespdatas = $this->common_model->getAlldata(MAC_SUPP, ['*'], $optWhr);

            $data = array(
            'view_file' => 'mac/supplier_form/add_supplier',
            'current_menu' => 'Add Supplier',
            'getRespdatas' => $getRespdatas
             );


        }else{
            $supRefId = uniqueRefId("SUP", MAC_SUPP, "sup_id","id");

            $data = array(
            'view_file' => 'mac/supplier_form/add_supplier',
            'current_menu' => 'Add Supplier',
            'supid' => $supRefId
             );

        }

       $this->template->load_popup_template($data);

        
    }
    
     public function saveSupplier() {

        $getrespdatas = $this->input->post('insp');
        $hidEditrespid = postData($getrespdatas, 'hiddenrespID');
        if($hidEditrespid == '') {
             $this->form_validation->set_rules('insp[sup_name]', 'Supplier Name', 'required|min_length[3]');
        } else {
        $this->form_validation->set_rules('insp[sup_name]', 'Supplier Name', 'required|min_length[3]');
        }
// print_r($this->input->post());
        if ($this->form_validation->run() == true) {
            $getrespdatas = $this->input->post('insp');

            $hidEditrespid = postData($getrespdatas, 'hiddenrespID');
            $respdatas = [
                'sup_id' => postData($getrespdatas, 'sup_id'),
                'sup_name' => postData($getrespdatas, 'sup_name'),
                'sup_phone' => postData($getrespdatas, 'sup_phone'),
                'sup_email' => postData($getrespdatas, 'sup_email'),
                'sup_address' => postData($getrespdatas, 'sup_address'),
                'sup_address_2' => postData($getrespdatas, 'sup_address_2'),
                'sup_city' => postData($getrespdatas, 'sup_city'),
                'sup_state' => postData($getrespdatas, 'sup_state'),
                'sup_country' => postData($getrespdatas, 'sup_country'),
                'sup_zipcode' => postData($getrespdatas, 'sup_zipcode'),         

                   ];
            $updtWhr = [];
            if ($hidEditrespid != '') {
                $updtWhr = [
                    'id' => $hidEditrespid
                ];
            }

            $updRoletyp = $this->common_model->updateData(MAC_SUPP, $respdatas, $updtWhr);
//echo $this->db->last_query();
//print_r($updRoletyp);
//exit;
            if (($updRoletyp)) {

                $data = [
                    'status' => true
                ];
                if ($hidEditrespid != '') {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-check-circle"></i> Success!</span> Supplier has been Updated</div>');
                } else {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-check-circle"></i> Success!</span> Supplier has been Created</div>');
                }
            } else {
                $data = [
                    'status' => false
                ];
                if ($hidEditrespid != '') {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-times-circle"></i> Sorry!</span> Supplier cannot be Updated</div>');
                } else {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-times-circle"></i> Sorry!</span> Supplier cannot be Created</div>');
                }

//          redirect('master/addLocatype/');
            }
        } else {

            $data = [
                'status' => 'error',
                'sup_name' => strip_tags(form_error('insp[sup_name]')),
            ];
        }
        echo json_encode($data);
    }
    
     public function deleteSupplier() {

        $deleteId = $this->input->post('delid');
        $updtDelete = $this->common_model->updateData(MAC_SUPP, ['sup_status' => 'N'], ['id' => decryptval($deleteId)]);

        if ($updtDelete) {
            $retData = [
                'status' => true,
                'msgs' => 'Supplier deleted successfully'
            ];
        } else {
            $retData = [
                'status' => false,
                'msgs' => 'Error in deleting Supplier Type'
            ];
        }
        echo json_encode($retData);
    }


    public function spare_info(){
        
         $data = array(
            'view_file' => 'mac/spare_checklist/list_spare',
            'site_title' => 'Spare List',
            'current_menu' => 'Spare List',
            'ajaxurl' => 'mac/master/list_spare',
        );

        $this->template->load_table_template($data);
    }
    
     public function list_spare() {
        $table = MAC_SPARE;
        $column_order = array(null, 'INSP_SPARE_TYP_NAME', 'CREATED_ON', null);
        $column_search = array('INSP_SPARE_TYP_NAME', 'CREATED_ON');
        $order = array('INSP_SPARE_TYP_ID' => 'desc');
        $where = ['INSP_SPARE_TYP_STATUS' => 'Y'];

        $listResp = $this->common_model->get_datatables($table, $column_order, $column_order, $order, $where);

        $finalDatas = [];
        $i = 0;
        if(isset($listResp) && !empty($listResp)){
        foreach ($listResp as $ltKey => $ltVal) {
            $i++;
            $action = '';
            $id = encryptval($ltVal->INSP_SPARE_TYP_ID);

            $action .= " " . anchor('mac/master/addInsp_spare/' . $id, '<i class="fa fa-edit"></i>', array('class' => 'resptarget', 'title' => 'Edit'));

            $action .= " " . anchor('#', '<i class="fa fa-trash"></i>', array('class' => 'deleteSpare', 'title' => 'Delete', 'delt-id' => $id));
            //$action .= "<a href class='deleteLoctype' title ='Delete' datatype='cat' href='javascript:void(0)'><i class='fa fa-times'></i></a>";

            $rows = [];
//            $rows[] = $i;
            $rows[] = $ltVal->INSP_SPARE_TYP_NAME;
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
    
      public function addInsp_spare($id = '') {


    $getRespdatas = [];
        if ($id != '') {
            $optWhr['where'] = [
                'INSP_SPARE_TYP_ID' => decryptval($id)
            ];
            $optWhr['return_type'] = 'row';
            $getRespdatas = $this->common_model->getAlldata(MAC_SPARE, ['*'], $optWhr);
        }

        $data = array(
            'view_file' => 'mac/spare_checklist/add_spare',
            'current_menu' => 'Add Spare Part',
            'getRespdatas' => $getRespdatas
        );
        $this->template->load_popup_template($data);

    }
    
    
     public function saveSpare() {

        $getrespdatas = $this->input->post('insp');
        $hidEditrespid = postData($getrespdatas, 'hiddenrespID');
        if($hidEditrespid == '') {
             $this->form_validation->set_rules('insp[checklist_name]', 'Spare Part Name', 'required|min_length[3]');
        } else {
        $this->form_validation->set_rules('insp[checklist_name]', 'Spare Part Name', 'required|min_length[3]');
        }
// print_r($this->input->post());
        if ($this->form_validation->run() == true) {
            $getrespdatas = $this->input->post('insp');

            $hidEditrespid = postData($getrespdatas, 'hiddenrespID');
            $respdatas = [
                'INSP_SPARE_TYP_NAME' => postData($getrespdatas, 'checklist_name'),
//            'LOC_TYPE_STATUS' => 'Y',
            ];
            $updtWhr = [];
            if ($hidEditrespid != '') {
                $updtWhr = [
                    'INSP_SPARE_TYP_ID' => $hidEditrespid
                ];
            }

            $updRoletyp = $this->common_model->updateData(MAC_SPARE, $respdatas, $updtWhr);
//echo $this->db->last_query();
//print_r($updRoletyp);
//exit;
            if (($updRoletyp)) {

                $data = [
                    'status' => true
                ];
                if ($hidEditrespid != '') {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-check-circle"></i> Success!</span> Spare Part Name has been Updated</div>');
                } else {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-check-circle"></i> Success!</span> Spare Part Name has been Created</div>');
                }
            } else {
                $data = [
                    'status' => false
                ];
                if ($hidEditrespid != '') {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-times-circle"></i> Sorry!</span> Spare Part Name cannot be Updated</div>');
                } else {
                    $data['flasmsg'] = $this->session->set_flashdata('respflash', '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><span><i class="fa fa-times-circle"></i> Sorry!</span> Spare Part Name cannot be Created</div>');
                }

//          redirect('master/addLocatype/');
            }
        } else {

            $data = [
                'status' => 'error',
                'checklist_name' => strip_tags(form_error('insp[checklist_name]')),
            ];
        }
        echo json_encode($data);
    }
    
     public function deleteSpares() {

        $deleteId = $this->input->post('delid');
        $updtDelete = $this->common_model->updateData(MAC_SPARE, ['INSP_SPARE_TYP_STATUS' => 'N'], ['INSP_SPARE_TYP_ID' => decryptval($deleteId)]);

        if ($updtDelete) {
            $retData = [
                'status' => true,
                'msgs' => 'Spare Part Name deleted successfully'
            ];
        } else {
            $retData = [
                'status' => false,
                'msgs' => 'Error in deleting Spare Part'
            ];
        }
        echo json_encode($retData);
    }



    

}

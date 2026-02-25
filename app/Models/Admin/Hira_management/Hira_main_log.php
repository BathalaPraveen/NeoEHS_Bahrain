<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hira_main_log extends Model
{
    use  HasFactory;
    protected $table = HIRA_MAIN_LOG;
    protected $primaryKey = 'hir_app_auto_id';

    protected $fillable = [
    'fk_hir_main_id',
    'hir_type_id',
    'exec_login_id',
    'exec_role_id',
    'exec_des_id',
    'exec_report_dt',
    'current_score',
    'log_issue_no',
    'log_issue_date',
    'log_rev_no',
    'log_rev_date',
    'reason',
    'hir_app_main_status',
    'created_by',
    'created_on',
    'updated_on',
    'trash',
];

    protected $attributes = [
        'hir_app_main_status' => '1',
        'trash' => 'NO',
    ];
    public function log_store($id)
    {
        $request = request();
        $action_log = [
            'fk_hir_main_id' => $id,
            'hir_type_id' => 1,
            'exec_login_id' =>  $request->reporter_id,
            'exec_role_id' => $request->reporter_role_id,
            'exec_des_id' => $request->user_desgination_id,
            'exec_report_dt' => now(),
            'log_issue_no' => $request->issue_no ? $request->issue_no : null,
            'log_rev_no' => $request->revision_no ? decryptId($request->revision_no) : null,
            'log_rev_date' => $request->revision_date ? DBdateformat($request->revision_date) : null,
            'log_issue_date' => $request->issue_date ? DBdateformat($request->issue_date) : null,
            'created_by' => Auth::id()
        ];
        // dd(  $action_log);
        $action = $this->create($action_log);

    }

    public function hiraApprove($id)
    {
        $request = request();
        if($request->approve == "Approve") {
        $action_log = [
            'fk_hir_main_id' => $id,
            'hir_type_id' => 2,
            'exec_login_id' =>  $request->fk_hira_so_login_id,
            'exec_role_id' => $request->fk_hira_so_role_id,
            'exec_des_id' => $request->fk_hira_des_id,
            'exec_report_dt' => now(),
            'reason'    =>  $request->hira_approval_reason,
             'created_by' => Auth::id()
        ];
        }
        elseif($request->reject == "Reject"){
           $action_log = [
            'fk_hir_main_id' => $id,
            'hir_type_id' => 3,
            'exec_login_id' =>  $request->fk_hira_so_login_id,
            'exec_role_id' => $request->fk_hira_so_role_id,
            'exec_des_id' => $request->fk_hira_des_id,
            'exec_report_dt' => now(),
            'reason'    =>  $request->hira_approval_reason,
            'created_by' => Auth::id()
        ];
        }

        $action = $this->create($action_log);

    }

    public function hiraFinalApprove($id)
    {
        $request = request();
        if($request->approve == "Approve") {
        $action_log = [
            'fk_hir_main_id' => $id,
            'hir_type_id' => 4,
            'exec_login_id' =>  $request->fk_hira_so_login_id,
            'exec_role_id' => $request->fk_hira_so_role_id,
            'exec_des_id' => $request->fk_hira_des_id,
            'exec_report_dt' => now(),
            'reason'    =>  $request->hira_approval_reason,
            'created_by' => Auth::id()
        ];
        }
        elseif($request->reject == "Reject"){
           $action_log = [
            'fk_hir_main_id' => $id,
            'hir_type_id' => 5,
            'exec_login_id' =>  $request->fk_hira_so_login_id,
            'exec_role_id' => $request->fk_hira_so_role_id,
            'exec_des_id' => $request->fk_hira_des_id,
            'exec_report_dt' => now(),
            'reason'    =>  $request->hira_approval_reason,
            'created_by' => Auth::id()
        ];
        }

        $action = $this->create($action_log);

    }


      public function approvaldata($id)
    {
        $data = $this->select(HIRA_MAIN_LOG .'.*')
        ->where(HIRA_MAIN_LOG .'.fk_hir_main_id', $id)
        ->whereIn('hir_type_id', [2, 3])
        ->get();
         return $data;
    }
    public function finalapprovaldata($id)
    {
        $data = $this->select(HIRA_MAIN_LOG .'.*')
            ->where(HIRA_MAIN_LOG .'.fk_hir_main_id', $id)
            ->whereIn('hir_type_id', [4, 5])
            ->get();

        return $data;
    }
}

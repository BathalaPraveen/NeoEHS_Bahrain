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
    'approval_type_id',
    'exec_login_id',
    'approver_login_id',
    'exec_role_id',
    'approver_role_id',
    'exec_des_id',
    'approver_des_id',
    'exec_report_dt',
    'action_datetime',
    'current_score',
    'log_issue_no',
    'log_issue_date',
    'log_rev_no',
    'log_rev_date',
    'reason',
    'remarks',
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

    public function main_reviewerapproval($id)
    {
        $request = request();
        $user = Auth::user();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $remarks = $request->main_reviewer_res ?? $request->hira_approval_reason;

        $logData = [
            'fk_hir_main_id'    => $id,
            'hir_type_id'       => $isApprove ? 2 : 3,
            'approval_type_id'  => $isApprove ? 6 : 7,
            'approver_login_id' => $user->id ?? Auth::id(),
            'approver_role_id'  => $user->role ?? null,
            'approver_des_id'   => $user->designation_id ?? null,
            'remarks'           => $remarks,
            'reason'            => $remarks,
            'action_datetime'   => now(),
            'exec_login_id'     => $user->id ?? Auth::id(),
            'exec_role_id'      => $user->role ?? null,
            'exec_des_id'       => $user->designation_id ?? null,
            'exec_report_dt'    => now(),
            'created_by'        => Auth::id() ?? 1,
        ];

        return $this->create($logData);
    }

    public function main_verifierapproval($id)
    {
        $request = request();
        $user = Auth::user();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $remarks = $request->main_verifier_res ?? $request->hira_approval_reason;

        $logData = [
            'fk_hir_main_id'    => $id,
            'approval_type_id'  => $isApprove ? 11 : 10,
            'approver_login_id' => $user->id ?? Auth::id(),
            'approver_role_id'  => $user->role ?? null,
            'approver_des_id'   => $user->designation_id ?? null,
            'remarks'           => $remarks,
            'reason'            => $remarks,
            'action_datetime'   => now(),
            'exec_login_id'     => $user->id ?? Auth::id(),
            'exec_role_id'      => $user->role ?? null,
            'exec_des_id'       => $user->designation_id ?? null,
            'exec_report_dt'    => now(),
            'created_by'        => Auth::id() ?? 1,
        ];

        return $this->create($logData);
    }

    public function main_approverapproval($id)
    {
        $request = request();
        $user = Auth::user();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $remarks = $request->main_approver_res ?? $request->hira_approval_reason;

        $logData = [
            'fk_hir_main_id'    => $id,
            'hir_type_id'       => $isApprove ? 4 : 5,
            'approval_type_id'  => $isApprove ? 3 : 12,
            'approver_login_id' => $user->id ?? Auth::id(),
            'approver_role_id'  => $user->role ?? null,
            'approver_des_id'   => $user->designation_id ?? null,
            'remarks'           => $remarks,
            'reason'            => $remarks,
            'action_datetime'   => now(),
            'exec_login_id'     => $user->id ?? Auth::id(),
            'exec_role_id'      => $user->role ?? null,
            'exec_des_id'       => $user->designation_id ?? null,
            'exec_report_dt'    => now(),
            'created_by'        => Auth::id() ?? 1,
        ];

        return $this->create($logData);
    }

    public function actionviewdata($id)
    {
        return $this->where('fk_hir_main_id', $id)
            ->where('trash', 'NO')
            ->orderBy('hir_app_auto_id', 'asc')
            ->get();
    }

    public function reviewerapprovaldata($id)
    {
        return $this->where('fk_hir_main_id', $id)
            ->where('trash', 'NO')
            ->whereIn('approval_type_id', [6, 7])
            ->orderBy('hir_app_auto_id', 'asc')
            ->get();
    }

    public function verifierapprovaldata($id)
    {
        return $this->where('fk_hir_main_id', $id)
            ->where('trash', 'NO')
            ->whereIn('approval_type_id', [10, 11])
            ->orderBy('hir_app_auto_id', 'asc')
            ->get();
    }

    public function approverapprovaldata($id)
    {
        return $this->where('fk_hir_main_id', $id)
            ->where('trash', 'NO')
            ->whereIn('approval_type_id', [3, 12])
            ->orderBy('hir_app_auto_id', 'asc')
            ->get();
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

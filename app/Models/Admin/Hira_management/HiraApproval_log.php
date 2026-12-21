<?php

namespace App\Models\Admin\Hira_management;;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HiraApproval_log extends Model
{
    use  HasFactory;
    protected $table = HIRA_APP_ESC_LOG;
    protected $primaryKey = 'atar_app_auto_id';

    protected $fillable = [
        'fk_atar_app_id',
        'approval_type_id',
        'approver_login_id',
        'approver_role_id',
        'approver_des_id',
        'approver_report_dt',
        'exec_login_id',
        'exec_role_id',
        'exec_des_id',
        'exec_report_dt',
        'exec_desc',
        'assigned_target_date',
        'fk_uh_login_id',
        'fk_uh_role_id',
        'fk_uh_des_id',
        'fk_uh_datetime',
        'fk_uh_app_desc',
        'fk_uh_rej_desc',
        'fk_approver_app_desc',
        'fk_approver_rej_desc',
        'atar_app_main_status',
        'atar_app_main_created_on',
        'atar_app_main_updated_on',
        'created_by',
        'trash',
        'status',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];

    public function atarfinalapprove($id)
    {
        $request = request();
        // dd($request->aisi_role_id);
        $user_id =Auth::id();
        $atar_hsse_type_id = getUserRoleId($user_id)[0] ?? null;
        $exec_role_id = is_array($request->aisi_role_id) ? $request->aisi_role_id[0] ?? null : null;

        if($request->approve == "Approve")
        {
            $approval_log = [
                "fk_atar_app_id" => $id,
                "approval_type_id" => 1,
                "exec_login_id" => $request->aisi_login_id,
                "exec_role_id" => $exec_role_id,
                "exec_report_dt" => DBdatetimeformat($request->aisi_report_dt),
                "exec_desc" => $request->aisi_desc,
                "assigned_target_date" => $request->aisi_target_date,
                "fk_uh_login_id" => $request->fk_hira_so_login_id,
                "fk_uh_role_id" => $atar_hsse_type_id,
                "fk_uh_des_id" => $request->fk_hira_so_des_id,
                "fk_uh_datetime" =>  $request->fk_obs_so_datetime,
                "fk_uh_app_desc" => $request->atar_assign_hsse_desc,
                'created_by' => Auth::id()
            ];
        }
        elseif($request->reject == "Reject")
        {
            $approval_log = [
                "fk_atar_app_id" => $id,
                "approval_type_id" => 2,
                "exec_login_id" => $request->aisi_login_id,
                "exec_role_id" =>$exec_role_id,
                "exec_report_dt" => DBdatetimeformat($request->aisi_report_dt),
                "exec_desc" => $request->aisi_desc,
                "assigned_target_date" => $request->aisi_target_date,
                "fk_uh_login_id" => $request->fk_hira_so_login_id,
                "fk_uh_role_id" => $atar_hsse_type_id,
                "fk_uh_des_id" => $request->fk_hira_so_des_id,
                "fk_uh_datetime" =>  $request->fk_obs_so_datetime,
                "fk_uh_rej_desc" => $request->atar_assign_hsse_desc,
                'created_by' => Auth::id()
            ];
        }
        $action = $this->create($approval_log);
        return $action->atar_app_auto_id;
    }

    public function atar_reviewerapproval($id)
    {
        $request = request();
        $user = Auth::user();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $remarks = $request->atar_reviewer_res ?? $request->atar_assign_hsse_desc;

        $approval_log = [
            'fk_atar_app_id'       => $id,
            'approval_type_id'     => $isApprove ? 6 : 7,
            'approver_login_id'    => $user->id ?? Auth::id(),
            'approver_role_id'     => $user->role ?? null,
            'approver_des_id'      => $user->designation_id ?? null,
            'approver_report_dt'   => now(),
            'exec_login_id'        => $request->aisi_login_id ?? null,
            'exec_role_id'         => is_array($request->aisi_role_id) ? ($request->aisi_role_id[0] ?? null) : ($request->aisi_role_id ?? null),
            'exec_report_dt'       => !empty($request->aisi_report_dt) ? DBdatetimeformat($request->aisi_report_dt) : null,
            'exec_desc'            => $request->aisi_desc ?? null,
            'assigned_target_date' => $request->aisi_target_date ?? null,
            'fk_uh_login_id'       => $user->id ?? Auth::id(),
            'fk_uh_role_id'        => $user->role ?? null,
            'fk_uh_des_id'         => $user->designation_id ?? null,
            'fk_uh_datetime'       => now(),
            'fk_uh_app_desc'       => $isApprove ? $remarks : null,
            'fk_uh_rej_desc'       => !$isApprove ? $remarks : null,
            'fk_approver_app_desc' => $isApprove ? $remarks : null,
            'fk_approver_rej_desc' => !$isApprove ? $remarks : null,
            'created_by'           => Auth::id() ?? 1,
        ];

        return $this->create($approval_log);
    }

    public function atar_verifierapproval($id)
    {
        $request = request();
        $user = Auth::user();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $remarks = $request->atar_verifier_res ?? $request->atar_assign_hsse_desc;

        $approval_log = [
            'fk_atar_app_id'       => $id,
            'approval_type_id'     => $isApprove ? 11 : 10,
            'approver_login_id'    => $user->id ?? Auth::id(),
            'approver_role_id'     => $user->role ?? null,
            'approver_des_id'      => $user->designation_id ?? null,
            'approver_report_dt'   => now(),
            'exec_login_id'        => $request->aisi_login_id ?? null,
            'exec_role_id'         => is_array($request->aisi_role_id) ? ($request->aisi_role_id[0] ?? null) : ($request->aisi_role_id ?? null),
            'exec_report_dt'       => !empty($request->aisi_report_dt) ? DBdatetimeformat($request->aisi_report_dt) : null,
            'exec_desc'            => $request->aisi_desc ?? null,
            'assigned_target_date' => $request->aisi_target_date ?? null,
            'fk_uh_login_id'       => $user->id ?? Auth::id(),
            'fk_uh_role_id'        => $user->role ?? null,
            'fk_uh_des_id'         => $user->designation_id ?? null,
            'fk_uh_datetime'       => now(),
            'fk_uh_app_desc'       => $isApprove ? $remarks : null,
            'fk_uh_rej_desc'       => !$isApprove ? $remarks : null,
            'fk_approver_app_desc' => $isApprove ? $remarks : null,
            'fk_approver_rej_desc' => !$isApprove ? $remarks : null,
            'created_by'           => Auth::id() ?? 1,
        ];

        return $this->create($approval_log);
    }

    public function atar_approverapproval($id)
    {
        $request = request();
        $user = Auth::user();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $remarks = $request->atar_approver_res ?? $request->atar_assign_hsse_desc;

        $approval_log = [
            'fk_atar_app_id'       => $id,
            'approval_type_id'     => $isApprove ? 3 : 12,
            'approver_login_id'    => $user->id ?? Auth::id(),
            'approver_role_id'     => $user->role ?? null,
            'approver_des_id'      => $user->designation_id ?? null,
            'approver_report_dt'   => now(),
            'exec_login_id'        => $request->aisi_login_id ?? null,
            'exec_role_id'         => is_array($request->aisi_role_id) ? ($request->aisi_role_id[0] ?? null) : ($request->aisi_role_id ?? null),
            'exec_report_dt'       => !empty($request->aisi_report_dt) ? DBdatetimeformat($request->aisi_report_dt) : null,
            'exec_desc'            => $request->aisi_desc ?? null,
            'assigned_target_date' => $request->aisi_target_date ?? null,
            'fk_uh_login_id'       => $user->id ?? Auth::id(),
            'fk_uh_role_id'        => $user->role ?? null,
            'fk_uh_des_id'         => $user->designation_id ?? null,
            'fk_uh_datetime'       => now(),
            'fk_uh_app_desc'       => $isApprove ? $remarks : null,
            'fk_uh_rej_desc'       => !$isApprove ? $remarks : null,
            'fk_approver_app_desc' => $isApprove ? $remarks : null,
            'fk_approver_rej_desc' => !$isApprove ? $remarks : null,
            'created_by'           => Auth::id() ?? 1,
        ];

        return $this->create($approval_log);
    }

    public function reviewerlogdata($id)
    {
        return $this->where(HIRA_APP_ESC_LOG . '.fk_atar_app_id', $id)
            ->where(HIRA_APP_ESC_LOG . '.trash', 'NO')
            ->whereIn('approval_type_id', [6, 7])
            ->orderBy(HIRA_APP_ESC_LOG . '.atar_app_auto_id', 'asc')
            ->get();
    }

    public function verifierlogdata($id)
    {
        return $this->where(HIRA_APP_ESC_LOG . '.fk_atar_app_id', $id)
            ->where(HIRA_APP_ESC_LOG . '.trash', 'NO')
            ->whereIn('approval_type_id', [10, 11])
            ->orderBy(HIRA_APP_ESC_LOG . '.atar_app_auto_id', 'asc')
            ->get();
    }

    public function approverlogdata($id)
    {
        return $this->where(HIRA_APP_ESC_LOG . '.fk_atar_app_id', $id)
            ->where(HIRA_APP_ESC_LOG . '.trash', 'NO')
            ->whereIn('approval_type_id', [3, 12])
            ->orderBy(HIRA_APP_ESC_LOG . '.atar_app_auto_id', 'asc')
            ->get();
    }

    public function actionviewdata($id)
    {
        $data = $this->select(HIRA_APP_ESC_LOG . '.*')
            ->where(HIRA_APP_ESC_LOG . '.fk_atar_app_id', $id)
            ->whereIn('approval_type_id', [1, 2])
            ->get();

        return $data;
    }

    public function finalactionviewdata($id)
    {
        $data = $this->select(HIRA_APP_ESC_LOG . '.*')
            ->where(HIRA_APP_ESC_LOG . '.fk_atar_app_id', $id)
            ->whereIn('approval_type_id', [1, 2])
            ->get();

        return $data;
    }
}

<?php

namespace App\Models\Audit\Audit_report;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Exception;
use Illuminate\Support\Facades\Log;

class Audit_Report_Escalation_log extends Model
{
    use  HasFactory;
    protected $table = AUD_REP_ESC_LOG;
    protected $primaryKey = 'audit_app_auto_id';
    protected $fillable = [
        'fk_audit_app_id',
        'approval_type_id',
        'approver_login_id',
        'approver_role_id',
        'approver_des_id',
        'approver_report_dt',
        'assigner_desc',
        'assigned_target_date',
        'fk_assigner_login_id',
        'fk_assigner_role_id',
        'fk_assigner_des_id',
        'fk_assigner_datetime',
        'fk_approver_app_desc',
        'fk_approver_rej_desc',
        'audit_app_main_status',
        'cron_notify_login_id',
        'cron_notify_email_id',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];

    protected $attributes = [
        'audit_app_main_status' => '1',
        'trash' => 'NO',
    ];

    public function hodapproval($id)
    {
        $request = request();
            if($request->approve == "Approve")
            {
                $approval_log = [
                    "fk_audit_app_id" => $id,
                    'approval_type_id' => 1,
                    'fk_assigner_login_id' =>$request->assi_login_id,
                    'fk_assigner_role_id' => $request->assi_role_id,
                    'approver_login_id' => $request->user_id,
                    'approver_role_id' => $request->role_id,
                    'approver_des_id' => $request->designation_id,
                    'fk_approver_app_desc' => $request->audit_hod_approve_res,
                    'approver_report_dt' => DBdateformat($request->datetime) ?? null,
                    'fk_assigner_datetime' =>DBdatetimeformat($request->datetime) ?? null,
                    'assigned_target_date' => DBdateformat($request->assi_target_date)?? null,
                    'created_by' => Auth::id()
                ];
            }
            elseif($request->reject == "Reject")
            {
                $approval_log = [
                    "fk_audit_app_id" => $id,
                    "approval_type_id" => 2,
                    'fk_assigner_login_id' =>$request->assi_login_id,
                    'fk_assigner_role_id' => $request->assi_role_id,
                    'approver_login_id' => $request->user_id,
                    'approver_role_id' => $request->role_id,
                    'approver_des_id' => $request->designation_id,
                    'fk_approver_rej_desc' => $request->audit_hod_approve_res,
                    'approver_report_dt' => DBdateformat($request->datetime)??null,
                    'fk_assigner_datetime' =>DBdatetimeformat($request->datetime)??null,
                    'created_by' => Auth::id()
                ];

            }

            return $this->create($approval_log);
    }
    public function plantheadapproval($id)
    {
        $request = request();
            if($request->approve == "Approve")
            {
                $approval_log = [
                    "fk_audit_app_id" => $id,
                    'approval_type_id' => 3,
                    'fk_assigner_login_id' =>$request->assi_login_id,
                    'fk_assigner_role_id' => $request->assi_role_id,
                    'approver_login_id' => $request->user_id,
                    'approver_role_id' => $request->role_id,
                    'approver_des_id' => $request->designation_id,
                    'fk_approver_app_desc' => $request->audit_plant_hd_approve_res,
                    'approver_report_dt' => DBdateformat($request->datetime)??null,
                    'fk_assigner_datetime' =>DBdatetimeformat($request->datetime) ??null,
                    'assigned_target_date' => DBdateformat($request->assi_target_date)??null,
                    'created_by' => Auth::id()
                ];
            }
            elseif($request->reject == "Reject")
            {
                $approval_log = [
                    "fk_audit_app_id" => $id,
                    "approval_type_id" => 4,
                    'fk_assigner_login_id' =>$request->assi_login_id,
                    'fk_assigner_role_id' => $request->assi_role_id,
                    'approver_login_id' => $request->user_id,
                    'approver_role_id' => $request->role_id,
                    'approver_des_id' => $request->designation_id,
                    'fk_approver_rej_desc' => $request->audit_plant_hd_approve_res,
                    'approver_report_dt' => DBdateformat($request->datetime)??null,
                    'fk_assigner_datetime' =>DBdatetimeformat($request->datetime)??null,
                    'created_by' => Auth::id()
                ];

            }

            return $this->create($approval_log);
    }

    public function getdeptapprovdata($audit_plan_auto_id)
    {
        $data = $this->where([
                ['audit_app_main_status', '=', 1],
                ['fk_audit_app_id', '=', $audit_plan_auto_id],
            ])
            ->whereIn('approval_type_id', [1, 2])
            ->orderBy('audit_app_auto_id', 'asc')
            ->get();

        return $data;
    }

    public function getplantapprovdata($audit_plan_auto_id)
    {
        $data = $this->where([
                ['audit_app_main_status', '=', 1],
                ['fk_audit_app_id', '=', $audit_plan_auto_id],
            ])
            ->whereIn('approval_type_id', [3, 4])
            ->orderBy('audit_app_auto_id', 'asc')
            ->get();

        return $data;
    }

public function cronstore($taskDetails, $officer_email)
{
    try {
        $data = [
            'fk_audit_app_id' => $taskDetails['nc_id'] ?? null,
            'fk_assigner_login_id' => $taskDetails['action_by'] ?? null,
            'cron_notify_login_id' => $taskDetails['nc_created_by'] ?? null,
            'cron_notify_email_id' => $officer_email,
            'approval_type_id' => 5,
            'created_by' => Auth::id()
        ];
        return $this->create($data);
    } catch (Exception $e) {
        Log::error('CronStore error: '.$e->getMessage());
        dd($e->getMessage());
    }
}

}

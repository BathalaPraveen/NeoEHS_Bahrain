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

    /**
     * Records a Reviewer / Verifier / Approver decision on an audit report.
     *
     * @param int         $planId     audit_plan.audit_plan_auto_id
     * @param int         $typeId     AUDIT_REPORT_LOG_TYPE value
     * @param int|null    $assigneeId Employee who submitted the audit report
     */
    public function addStageLog($planId, $typeId, $remarks, $isApproved, $assigneeId = null)
    {
        $user = Auth::user();
        return $this->create([
            'fk_audit_app_id' => $planId,
            'approval_type_id' => $typeId,
            'approver_login_id' => $user->id,
            'approver_role_id' => $user->role,
            'approver_des_id' => $user->designation_id,
            'approver_report_dt' => now(),
            'fk_assigner_login_id' => $assigneeId,
            'fk_approver_app_desc' => $isApproved ? $remarks : null,
            'fk_approver_rej_desc' => $isApproved ? null : $remarks,
            'created_by' => $user->id,
        ]);
    }

    /**
     * Reviewer / Verifier / Approver decisions of an audit report, oldest first.
     */
    public function getApprovalLogs($audit_plan_auto_id)
    {
        $types = array_values(AUDIT_REPORT_LOG_TYPE);
        return $this->where('audit_app_main_status', 1)
            ->where('fk_audit_app_id', $audit_plan_auto_id)
            ->whereIn('approval_type_id', $types)
            ->where('trash', 'NO')
            ->orderBy('audit_app_auto_id', 'asc')
            ->get();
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

<?php

namespace App\Models\Machinery_Management;

use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class Mach_Schedule_Approval_Log extends Model
{
    protected $table = MACH_SCHE_LOG;
    protected $primaryKey = 'sche_app_auto_id';
    protected $fillable = [
        'fk_schemain_id',
        'approval_type_id',
        'fk_uh_login_id',
        'fk_uh_role_id',
        'fk_uh_des_id',
        'fk_uh_datetime',
        'fk_uh_app_desc',
        'fk_uh_rej_desc',
        'cron_notify_login_id',
        'cron_notify_email_id',
        'sche_app_main_status',
        'trash',
        'created_by',
        'updated_by',
    ];


    protected $attributes = [
        'sche_app_main_status' => 1,
        'trash' => 'NO',
    ];

    /**
     * Records one approval or rejection entry in sche_approval_log for a workflow stage.
     */
    public function addStageLog($scheduleId, $approvalTypeId, $remarks)
    {
        $user = Auth::user();
        $isApproved = in_array((int) $approvalTypeId, [
            MACH_SCHE_LOG_TYPE['REVIEWER_APPROVED'],
            MACH_SCHE_LOG_TYPE['VERIFIER_APPROVED'],
            MACH_SCHE_LOG_TYPE['APPROVER_APPROVED'],
        ], true);

        $insert_array = [
            'fk_schemain_id'  => $scheduleId,
            'approval_type_id'=> $approvalTypeId,
            'fk_uh_login_id'  => Auth::id(),
            'fk_uh_role_id'   => $user->role ?? null,
            'fk_uh_des_id'    => $user->designation_id ?? null,
            'fk_uh_datetime'  => now(),
            'fk_uh_app_desc'  => $isApproved ? $remarks : null,
            'fk_uh_rej_desc'  => $isApproved ? null : $remarks,
            'created_by'      => Auth::id(),
        ];

        return $this->create($insert_array);
    }

    public function approve()
    {
        $request = request();
        $isApprove = ($request->approve === 'Approve' || strtolower((string) $request->approve) === MACH_SCHE_ACTION['APPROVE']);
        return $this->addStageLog(
            $request->sche_main_id,
            $isApprove ? MACH_SCHE_LOG_TYPE['APPROVER_APPROVED'] : MACH_SCHE_LOG_TYPE['APPROVER_REJECTED'],
            $request->approve_des
        );
    }



public function Overdue($task, $reportedEmail)
{


    $insert_array = [
        'fk_schemain_id'    => $task->id,
        'approval_type_id'  => 3,
        'fk_uh_login_id'    =>  $task->reported_by,
        'fk_uh_datetime'    => now(),
        'cron_notify_login_id'  =>  $task->reported_by,
        'cron_notify_email_id'  =>  $reportedEmail,
    ];

    return $this->create($insert_array);
}

public function AlertCron($task, $engineerEmail)
{


    $insert_array = [
        'fk_schemain_id'    => $task->id,
        'approval_type_id'  => 4,  //alert cron
        'fk_uh_login_id'    =>  $task->engineer_name,
        'fk_uh_datetime'    => now(),
        'cron_notify_login_id'  =>  $task->engineer_name,
        'cron_notify_email_id'  =>  $engineerEmail,
    ];

    return $this->create($insert_array);
}
public function approvelogdata($id)
    {
        return $this->where('fk_schemain_id', $id)
            ->where('trash', 'NO')
            ->orderBy('sche_app_auto_id', 'asc')
            ->get();
    }

}

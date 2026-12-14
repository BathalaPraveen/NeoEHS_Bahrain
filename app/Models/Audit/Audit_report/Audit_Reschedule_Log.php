<?php

namespace App\Models\Audit\Audit_report;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audit_Reschedule_Log extends Model
{
    use  HasFactory;
    protected $table = AUD_RESCHE_LOG;
    protected $primaryKey = 'audit_reschedule_id';
    protected $fillable = [
        'fk_audit_plan_id',
        'fk_audit_atar_id',
        'reschedule_info',
        'audit_type_id',
        'fk_uh_login_id',
        'fk_uh_role_id',
        'fk_uh_des_id',
        'fk_uh_datetime',
        'reason',
        'atar_app_main_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'atar_app_main_status' => '1',
        'trash' => 'NO',
    ];

    public function reschedulestatus($id)
    {
        // dd($id);
        $request = request();
            // dd($request);
            $approveAction = $request->input('audit.approve');
            $rescheduleAction = $request->input('audit.reschedule');

            if ($approveAction === "Approve")
            {
                $approval_log = [
                    "fk_audit_plan_id" => $id,
                    "fk_audit_id" => $request-> audit_fk_id,
                    'approval_type_id' => 1,//approve
                    'audit_type_id' => 2, //audit report auditor approval
                    'fk_uh_login_id' =>$request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_des_id' => $request->designation_id,
                    'fk_uh_datetime' => DBdatetimeformat($request->datetime),
                    'reason' => $request->audit_sched_approve_res,
                    'created_by' => Auth::id()
                ];
            }
            elseif($rescheduleAction === "Request Reschedule")
            {
                $approval_log = [
                    "fk_audit_plan_id" => $id,
                    "audit_type_id" => 1, //audit report
                    'reschedule_info' => $request->audit_plan_id . ' has been Requested for Rescheduling.',
                    'fk_uh_login_id' =>$request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_des_id' => $request->designation_id,
                    'fk_uh_datetime' => DBdatetimeformat($request->datetime),
                    "reason" => $request->audit_sched_approve_res,
                    'created_by' => Auth::id()
                ];

            }

            return $this->create($approval_log);
    }


    public function rescheduleupdate($id)
    {
        // dd($id);
        $request = request();
            // dd($request);
            $approveAction = $request->input('audit.reject');
            $rescheduleAction = $request->input('audit.reschedule');

            if ($approveAction === "Reject")
            {
                $approval_log = [
                    "fk_audit_plan_id" => $id,
                    'audit_type_id' => 1, //audit report
                    'reschedule_info' => $request->audit_plan_id . 'has been Rejected for Rescheduling.',
                    'fk_uh_login_id' =>$request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_des_id' => $request->designation_id,
                    'fk_uh_datetime' => DBdateformat($request->datetime),
                    'reason' => $request->sched_approve_res,
                    'updated_by' => Auth::id()
                ];

            }
            elseif($rescheduleAction === "Reschedule")
            {
                $approval_log = [
                    "fk_audit_plan_id" => $id,
                    "audit_type_id" => 1, //audit report
                    'reschedule_info' => $request->audit_plan_id . ' has been rescheduled from start date ' . $request->pre_start_date . ' to ' . $request->start_date . ' and end date ' .  $request->pre_end_date  .  ' to ' .  $request->end_date ,
                    'fk_uh_login_id' =>$request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_des_id' => $request->designation_id,
                    'fk_uh_datetime' => DBdateformat($request->datetime),
                    "reason" => $request->sched_approve_res,
                    'updated_by' => Auth::id()
                ];
            }
            // Decide the latest reschedule request only; earlier cycles and the auditor acceptance stay as logged.
            $latest = $this->where('fk_audit_plan_id', $id)->where('audit_type_id', 1)->orderByDesc('audit_reschedule_id')->first();
            return $latest ? $latest->update($approval_log) : false;
    }

}

<?php

namespace App\Models\Project_Management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Exception;
use Illuminate\Support\Facades\Log;

class Tast_Ca_Act_Log extends Model
{
    use  HasFactory;
    protected $table = TASK_CA_ACT_LOG;
    protected $primaryKey = 'task_log_id';
    protected $fillable = [
        'fk_task_id',
        'fk_project_id',
        'approval_type_id',
        'fk_task_assigner_login_id',
        'fk_task_assigner_role_id',
        'fk_task_assigner_des_id',
        'task_ca_desc',
        'task_ca_datetime',
        'ca_log_status',
        'cron_notify_login_id',
        'cron_notify_email_id',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $attributes = [
        'ca_log_status' => '1',
        'trash' => 'NO',
    ];

    public function CaActionSave()
    {
        $request = request();
        $task_log = [
            'fk_task_id' => $request->task_id,
            "fk_project_id" => $request->project_id,
            'approval_type_id' => 2,
            'fk_task_assigner_login_id' => $request->user_id,
            'fk_task_assigner_role_id' => $request->role_id,
            'fk_task_assigner_des_id' => $request->designation_id,
            'task_ca_desc' => $request->assigner_desc,
            'task_ca_datetime' => DBdatetimeformat($request->datetime),
            'created_by' => Auth::id()
        ];
        $action = $this->create($task_log);
        return $action->task_log_id;
    }

    public function CaActionget($id)
    {
        $data = $this->where([
            ['fk_task_id', '=', $id],
            ['approval_type_id', '=', 2],
        ])
            ->get();

        return $data;
    }

    public function finalAppget($id)
    {
        $data = $this->whereIn('approval_type_id', [3, 4])
            ->where('fk_task_id', $id)
            ->get();

        return $data;
    }

    public function verifierAppget($id)
    {
        $data = $this->whereIn('approval_type_id', [5, 6])
            ->where('fk_task_id', $id)
            ->get();

        return $data;
    }

    public function approverAppget($id)
    {
        $data = $this->whereIn('approval_type_id', [7, 8])
            ->where('fk_task_id', $id)
            ->get();

        return $data;
    }

    public function reviewerapproval($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $approval_log = [
                'fk_task_id' => $id,
                'fk_project_id' => $request->project_id,
                'approval_type_id' => 3,
                'fk_task_assigner_login_id' => $request->user_id,
                'fk_task_assigner_role_id' => $request->role_id,
                'fk_task_assigner_des_id' => $request->designation_id,
                'task_ca_desc' => $request->task_plant_hd_approve_res,
                'task_ca_datetime' => DBdatetimeformat($request->datetime),
                'created_by' => Auth::id()
            ];
        } elseif ($request->reject == "Reject") {
            $approval_log = [
                'fk_task_id' => $id,
                'fk_project_id' => $request->project_id,
                'approval_type_id' => 4,
                'fk_task_assigner_login_id' => $request->user_id,
                'fk_task_assigner_role_id' => $request->role_id,
                'fk_task_assigner_des_id' => $request->designation_id,
                'task_ca_desc' => $request->task_plant_hd_approve_res,
                'task_ca_datetime' => DBdatetimeformat($request->datetime),
                'created_by' => Auth::id()
            ];
        }
        return $this->create($approval_log);
    }

    public function verifierapproval($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $approval_log = [
                'fk_task_id' => $id,
                'fk_project_id' => $request->project_id,
                'approval_type_id' => 6,
                'fk_task_assigner_login_id' => $request->user_id,
                'fk_task_assigner_role_id' => $request->role_id,
                'fk_task_assigner_des_id' => $request->designation_id,
                'task_ca_desc' => $request->task_plant_hd_approve_res,
                'task_ca_datetime' => DBdatetimeformat($request->datetime),
                'created_by' => Auth::id()
            ];
        } elseif ($request->reject == "Reject") {
            $approval_log = [
                'fk_task_id' => $id,
                'fk_project_id' => $request->project_id,
                'approval_type_id' => 5,
                'fk_task_assigner_login_id' => $request->user_id,
                'fk_task_assigner_role_id' => $request->role_id,
                'fk_task_assigner_des_id' => $request->designation_id,
                'task_ca_desc' => $request->task_plant_hd_approve_res,
                'task_ca_datetime' => DBdatetimeformat($request->datetime),
                'created_by' => Auth::id()
            ];
        }
        return $this->create($approval_log);
    }

    public function approverapproval($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $approval_log = [
                'fk_task_id' => $id,
                'fk_project_id' => $request->project_id,
                'approval_type_id' => 8,
                'fk_task_assigner_login_id' => $request->user_id,
                'fk_task_assigner_role_id' => $request->role_id,
                'fk_task_assigner_des_id' => $request->designation_id,
                'task_ca_desc' => $request->task_plant_hd_approve_res,
                'task_ca_datetime' => DBdatetimeformat($request->datetime),
                'created_by' => Auth::id()
            ];
        } elseif ($request->reject == "Reject") {
            $approval_log = [
                'fk_task_id' => $id,
                'fk_project_id' => $request->project_id,
                'approval_type_id' => 7,
                'fk_task_assigner_login_id' => $request->user_id,
                'fk_task_assigner_role_id' => $request->role_id,
                'fk_task_assigner_des_id' => $request->designation_id,
                'task_ca_desc' => $request->task_plant_hd_approve_res,
                'task_ca_datetime' => DBdatetimeformat($request->datetime),
                'created_by' => Auth::id()
            ];
        }
        return $this->create($approval_log);
    }

    public function plantheadapproval($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $approval_log = [
                'fk_task_id' => $id,
                'fk_project_id' => $request->project_id,
                'approval_type_id' => 3,
                'fk_task_assigner_login_id' => $request->user_id,
                'fk_task_assigner_role_id' => $request->role_id,
                'fk_task_assigner_des_id' => $request->designation_id,
                'task_ca_desc' => $request->task_plant_hd_approve_res,
                'task_ca_datetime' => DBdatetimeformat($request->datetime),
                'created_by' => Auth::id()
            ];
        } elseif ($request->reject == "Reject") {
            $approval_log = [
                'fk_task_id' => $id,
                'fk_project_id' => $request->project_id,
                'approval_type_id' => 4,
                'fk_task_assigner_login_id' => $request->user_id,
                'fk_task_assigner_role_id' => $request->role_id,
                'fk_task_assigner_des_id' => $request->designation_id,
                'task_ca_desc' => $request->task_plant_hd_approve_res,
                'task_ca_datetime' => DBdatetimeformat($request->datetime),
                'created_by' => Auth::id()
            ];
        }
        return $this->create($approval_log);
    }
    public function cronstore($taskDetails, $officer_email)
    {
        try {
            $data = [
                'fk_task_id' => $taskDetails['task_id'] ?? null,
                'fk_project_id' => $taskDetails['fk_project_id'] ?? null,
                'assigned_to' => $taskDetails['assigned_to'] ?? null,
                'cron_notify_login_id' => $taskDetails['task_reporter_id'] ?? null,
                'cron_notify_email_id' => $officer_email,
                'approval_type_id' => 5,
            ];

            return $this->create($data);
        } catch (Exception $e) {
            Log::error('CronStore error: ' . $e->getMessage());
            dd($e->getMessage());
        }
    }
}

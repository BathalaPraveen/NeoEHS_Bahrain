<?php

namespace App\Models\safety_meeting;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Exception;

class Task_log_Model extends Model
{
    use  HasFactory;
    protected $table = TASK_APP_LOG;
    protected $primaryKey = 'task_app_auto_id';
    public $timestamps = false;
    protected $fillable = [
        'fk_meeting_id',
        'fk_task_id',
        'approval_type_id',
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
        'atar_app_main_status',
        'cron_notify_login_id',
        'cron_notify_email_id',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'trash' => 'NO',
    ];

     public function AppRejLog($id)
    {

        $request = request();
            if($request->approve == "Approve")
            {
                $approval_log = [
                    "fk_task_id" => $request->task_id,
                    'approval_type_id' => 1,
                    'fk_uh_login_id' => $request->user_id,
                    'fk_uh_role_id' => $request->role,
                    'fk_uh_app_desc' =>$request->reason,
                    'fk_uh_datetime' =>DBdatetimeformat ($request->datetime),
                    'created_by' => Auth::id()
                ];
            }
            elseif($request->reject == "Reject")
            {
                $approval_log = [
                    "fk_task_id" => $request->task_id,
                    "approval_type_id" => 2,
                    'fk_uh_login_id' => $request->user_id,
                    'fk_uh_role_id' => $request->role,
                    'fk_uh_app_desc' => $request->reason,
                    'fk_uh_datetime' => DBdatetimeformat ($request->datetime),
                    'created_by' => Auth::id()
                ];
            }
            return $this->create($approval_log);
    }

    public function AppLogget($id)
    {

        $data = $this->select(TASK_APP_LOG .'.*')
        ->where(TASK_APP_LOG .'.fk_task_id', $id)
        ->whereIn('approval_type_id', [1, 2])
        ->get();

        return $data;
    }
 public function cronstore($taskDetails, $officer_email)
{
    try {
        $data = [
            'fk_task_id' => $taskDetails['task_id'] ?? null,
            'fk_meeting_id' => $taskDetails['fk_meeting_id'] ?? null,
            'assigned_to' => $taskDetails['assigned_to'] ?? null,
            'cron_notify_login_id' => $taskDetails['task_reporter_id'] ?? null,
            'cron_notify_email_id' => $officer_email,
            'approval_type_id' => 4,
        ];

        return $this->create($data);

    } catch (Exception $e) {
        Log::error('CronStore error: '.$e->getMessage());
        dd($e->getMessage());
    }
}


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TASK_APP_LOG));
    }
}

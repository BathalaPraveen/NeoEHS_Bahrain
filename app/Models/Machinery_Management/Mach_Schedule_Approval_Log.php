<?php

namespace App\Models\Machinery_Management;

use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class Mach_Schedule_Approval_Log extends Model
{
    protected $table = MACH_SCHE_LOG;
    protected $primaryKey = 'sche_approval_log';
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

public function approve()
{
    $request = request();
    $isApprove = ($request->approve === 'Approve');
    $insert_array = [
        'fk_schemain_id'   => $request->sche_main_id,
        'approval_type_id'=> $isApprove ? 1 : 2,   // 1-approve, 2-reject
        'fk_uh_login_id'  => $request->reported_by,
        'fk_uh_role_id'   => $request->role,
        'fk_uh_des_id'    => $request->desg_id,
        'fk_uh_datetime'  => DBdatetimeformat($request->datetime),
        'created_by'      => Auth::id(),
    ];

    if ($isApprove) {
        $insert_array['fk_uh_app_desc'] = $request->approve_des;
    } else {
        $insert_array['fk_uh_rej_desc'] = $request->approve_des;
    }

    return $this->create($insert_array);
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
        $supdata = $this->where(column: [
            ['fk_schemain_id', '=', $id],
        ])->get();
        return $supdata ;
    }

}

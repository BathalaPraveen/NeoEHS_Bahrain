<?php

namespace App\Models\Admin\Incident\Atar;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;


class Atar_Incident_Esc_Log extends Model
{
    use  HasFactory;
    protected $table = ATAR_ESL;
    protected $primaryKey = 'log_id';
    protected $fillable = [
        'fk_atar_auto_main_id',
        'atar_assigned_type_id',
        'fk_atar_main_stat',
        'fk_atar_hsse_assigner_login_id',
        'fk_atar_hsse_assigner_role_id',
        'fk_atar_hsse_assigner_des_id',
        'fk_atar_hsse_assigner_desc',
        'fk_new_assign_hod_id',
        'fk_new_hod_unithead_man_logid',
        'fk_atar_new_target_date',
        'fk_atar_man_new_target_datetime',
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
    public function AtarEscLogstatus($id)
    {
        $request = request();
        $user = Auth::user();
        $givenDate = !empty($request->atar_hsse_date) ? DBdateformat($request->atar_hsse_date) : null;
        $currenttime = currenttime();
        $currentdate = todayDbdate();
        $finalTargetDateTime = null;
        if (!empty($givenDate)) {
            $timestamp1 = strtotime($givenDate);
            $timestamp2 = strtotime($currentdate);
            if ($timestamp1 === $timestamp2) {
                $finalTargetDateTime = $givenDate . " 23:59:00";
            } else {
                $finalTargetDateTime = $givenDate . " " . $currenttime;
            }
        }
        $prevStatus = $request->atar_app_status;

        $atar_assigned_type_id = ($prevStatus == 8) ? 2 : 1;
        $action_log = [
            'fk_atar_auto_main_id' => $id,
            'fk_atar_main_stat' => $prevStatus,
            'fk_atar_hsse_assigner_login_id' => $user->id,
            'fk_atar_hsse_assigner_role_id' => $request->atar_hsse_type_id,
            'fk_atar_hsse_assigner_des_id' => $user->id,
            "fk_new_assign_hod_id" => !empty($request->atar_assign_unit_id) ? decryptId($request->atar_assign_unit_id) : null,
            'fk_new_hod_unithead_man_logid' => Auth::id(),
            'fk_atar_hsse_assigner_desc' => $request->atar_hsse_descr,
            'fk_atar_new_target_date' => $givenDate,
            'fk_atar_man_new_target_datetime' => !empty($finalTargetDateTime) ? DBdateformat($finalTargetDateTime) : null,
            'atar_assigned_type_id' => $atar_assigned_type_id,
            'created_by' => Auth::id()
        ];
        $action = $this->create($action_log);
        return $action->ca_log_id;
    }

public function Stausget($id)
{
    $data = $this->where([
            ['fk_atar_auto_main_id', '=', $id]
        ])
        ->whereIn('atar_assigned_type_id', [1, 2])
        ->get();

    return $data;
}
    public function selectOne($atar_auto_id)
    {
        $data = $this->select(ATAR_ESL . '.*')
            ->where(ATAR_ESL . '.fk_atar_auto_main_id', $atar_auto_id)
            ->first();
        return $data;
    }

public function cronstore($taskDetails, $officer_email)
{
    try {
        $data = [
            'fk_atar_auto_main_id' => $taskDetails['atar_auto_id'] ?? null,
            'fk_atar_hsse_assigner_login_id' => $taskDetails['atar_assign_hod_id'] ?? null,
            'cron_notify_login_id' => $taskDetails['atar_reporter_id'] ?? null,
            'cron_notify_email_id' => $officer_email,
            'atar_assigned_type_id' => 4,
            'fk_atar_main_stat' =>  $taskDetails['atar_app_status'] ?? null,
        ];
        return $this->create($data);
    } catch (Exception $e) {
        Log::error('CronStore error: '.$e->getMessage());
        dd($e->getMessage());
    }
}

}

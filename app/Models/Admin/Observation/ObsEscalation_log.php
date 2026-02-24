<?php

namespace App\Models\Admin\Observation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\Log;

class ObsEscalation_log extends Model
{
    use  HasFactory;
    protected $table = OBS_ESC_LOG;
    protected $primaryKey = 'log_id';
    protected $fillable = [
        'fk_obs_auto_main_id',
        'obs_assigned_type_id',
        'fk_obs_main_stat',
        'fk_obs_supervisor_login_id',
        'fk_obs_supervisor_role_id',
        'fk_obs_supervisor_des_id',
        'fk_obs_supervisor_desc',
        'fk_new_assigner_type_id',
        'fk_new_assigner_id',
        'fk_obs_new_target_date',
        'fk_obs_new_target_datetime',
        'cron_notify_login_id',
        'cron_notify_email_id',
        'log_created_date',
        'log_updated_date',
        'created_by',
        'updated_by',
        'status',
        'trash',
        'updated_at',
        'created_at',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function observationstatus($id)
    {
        
        $request = request();
        // dd($request);
        $givenDate = DBdateformat($request->obs_assigner_target_date);
        $currenttime = currenttime();
        $currentdate = todayDbdate();
        $timestamp1 = strtotime($givenDate);
        $timestamp2 = strtotime($currentdate);
        if ($timestamp1 === $timestamp2) {
            $finalTargetDateTime = $givenDate . " 23:59:00";
        } else {
            $finalTargetDateTime = $givenDate . " " . $currenttime;
        }
        $prevStatus = $request->obs_app_status;
        if ($prevStatus == 8) {
            $atar_assigned_type_id = 2;
        } else {
            $atar_assigned_type_id = 1;
        }
        $insert_array = [
            "fk_obs_auto_main_id" => $request->obs_auto_id,
            "fk_obs_main_stat" => $prevStatus,
            "fk_obs_supervisor_login_id" => $request->supperviser_reporter_id,
            "fk_obs_supervisor_role_id" => $request->supperviser_role_id,
            "fk_obs_supervisor_des_id" => $request->fk_obs_supervisor_des_id,
            "fk_obs_supervisor_desc" =>  $request->assigner_desc,
            "fk_new_assigner_type_id" => $request->assigner_type_id,
            "fk_new_assigner_id" => decryptId( $request->obs_assigner_id),
            "fk_obs_new_target_date" => $givenDate,
            "fk_obs_new_target_datetime" => DBdateformat($finalTargetDateTime),
            "obs_assigned_type_id" => $atar_assigned_type_id,
            'created_by' => Auth::id()
        ];
// dd(  $insert_array );
        return $this->create($insert_array);
       }
       public function selectData($obs_auto_id)
       {
           $data = $this->select( OBS_ESC_LOG .'.*')
               ->where( OBS_ESC_LOG .'.fk_obs_auto_main_id', $obs_auto_id)
                ->whereIn('obs_assigned_type_id', [1, 2])
               ->get();
           return $data;
       }

public function cronstore($taskDetails, $officer_email)
{
    try {
        $data = [
            'fk_obs_auto_main_id' => $taskDetails['obs_auto_id'] ?? null,
            'fk_obs_supervisor_login_id' => $taskDetails['obs_assigner_id'] ?? null,
            'cron_notify_login_id' => $taskDetails['obs_reporter_id'] ?? null,
            'cron_notify_email_id' => $officer_email,
            'obs_assigned_type_id' => 4,
            'created_by' => Auth::id()
        ];

        return $this->create($data);
    } catch (Exception $e) {
        Log::error('CronStore error: '.$e->getMessage());
        dd($e->getMessage());
    }
}

}


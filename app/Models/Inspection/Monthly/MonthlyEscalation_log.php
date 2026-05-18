<?php

namespace App\Models\Inspection\Monthly;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\Log;

class MonthlyEscalation_log extends Model
{
    use  HasFactory;
    protected $table = INS_MON_ESC_LOG;
    protected $primaryKey = 'log_id';
    protected $fillable = [
        'fk_insp_auto_main_id',
        'insp_assigned_type_id',
        'fk_insp_main_stat',
        'fk_insp_supervisor_login_id',
        'fk_insp_supervisor_role_id',
        'fk_insp_supervisor_des_id',
        'fk_insp_supervisor_desc',
        'insp_supervisor_risk_id',
        'fk_new_assigner_type_id',
        'fk_new_assigner_id',
        'fk_insp_new_target_date',
        'fk_insp_new_target_datetime',
        'cron_notify_login_id',
        'cron_notify_email_id',
        'trash',
        'updated_at',
        'created_at',
    ];
    protected $attributes = [
        'trash' => 'NO',
    ];
    public function monthlyitemstatus($id)
    {
        $request = request();
        $givenDate = DBdateformat($request->insp_assigner_target_date);
        $currenttime = currenttime();
        $currentdate = todayDbdate();
        $timestamp1 = strtotime($givenDate);
        $timestamp2 = strtotime($currentdate);
        if ($timestamp1 === $timestamp2) {
            $finalTargetDateTime = $givenDate . " 23:59:00";
        } else {
            $finalTargetDateTime = $givenDate . " " . $currenttime;
        }
        $prevStatus = $request->insp_app_status;
        if ($prevStatus == 8) {
            $atar_assigned_type_id = 2;
        } else {
            $atar_assigned_type_id = 1;
        }
        $insert_array = [
            "fk_insp_auto_main_id" => $request->insp_item_auto_id,
            "fk_insp_main_stat" => $prevStatus,
            "fk_insp_supervisor_login_id" => $request->supperviser_reporter_id,
            "insp_supervisor_risk_id" => $request->insp_risk_id,
            "fk_insp_supervisor_role_id" => $request->insp_reporter_id,
            "fk_insp_supervisor_des_id" => $request->fk_insp_supervisor_des_id,
            "fk_insp_supervisor_desc" =>  $request->assigner_desc,
            "fk_new_assigner_type_id" => $request->assigner_type_id,
            "fk_new_assigner_id" => decryptId( $request->insp_assigner_id),
            "fk_insp_new_target_date" => $givenDate,
            "fk_insp_new_target_datetime" => DBdateformat($finalTargetDateTime),
            "insp_assigned_type_id" => $atar_assigned_type_id,
            'created_by' => Auth::id()
        ];
// dd(  $insert_array );
        return $this->create($insert_array);
       }
        public function selectOne($insp_auto_id)
        {
            $data = $this->select(INS_MON_ESC_LOG . '.*')
                ->where(INS_MON_ESC_LOG . '.fk_insp_auto_main_id', $insp_auto_id)
                ->whereIn('insp_assigned_type_id', [1,2])
                ->get();

            return $data;
        }
public function cronstore($taskDetails, $officer_email)
{
    try {
        $data = [

            'fk_insp_auto_main_id' => $taskDetails['insp_item_auto_id'] ?? null,
            'fk_new_assigner_id' => $taskDetails['insp_assigner_id'] ?? null,
            'cron_notify_login_id' => $taskDetails['insp_reporter_id'] ?? null,
            'cron_notify_email_id' => $officer_email,
            'insp_assigned_type_id' => 4,
            'fk_insp_main_stat' =>  $taskDetails['insp_app_status'] ?? null,
        ];
        return $this->create($data);
    } catch (Exception $e) {
        Log::error('CronStore error: '.$e->getMessage());
        dd($e->getMessage());
    }
}
}


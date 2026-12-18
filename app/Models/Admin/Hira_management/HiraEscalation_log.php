<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\Log;

class HiraEscalation_log extends Model
{
    use  HasFactory;
    protected $table = HIRA_ESC_LOG;
    protected $primaryKey = 'log_id';
    protected $fillable = [
        'fk_atar_auto_main_id',
        'atar_assigned_type_id',
        'fk_atar_main_stat',
        'fk_atar_hsse_assigner_login_id',
        'fk_atar_hsse_assigned_login_id',
        'fk_atar_hsse_assigner_role_id',
        'fk_atar_hsse_assigner_des_id',
        'fk_atar_hsse_assigner_desc',
        'fk_new_assigner_id',
        'fk_atar_man_new_target_datetime',
        'fk_new_hod_unithead_man_logid',
        'fk_atar_new_target_date',
        'fk_new_assign_hod_id',
        'cron_notify_login_id',
        'cron_notify_email_id',
        'log_created_date',
        'log_updated_date',
        'status',
        'trash',
        'updated_at',
        'created_at',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function hirastatus($id)
    {
        $request = request();
        $user_id = $request->atar_assign_unit_id;
        $assigned_user_id =Auth::id();
        $atar_hsse_type_id = getUserRoleId($user_id)[0] ?? null;
        $unitDatasId       = $request->atar_assign_unit_id;
        $designation_id  = getEmployeedesignationid($user_id)[0] ?? null;
        $givenDate = DBdateformat($request->atar_hsse_date);
        $currenttime = currenttime();
        $currentdate = todayDbdate();
        $timestamp1 = strtotime($givenDate);
        $timestamp2 = strtotime($currentdate);
        if ($timestamp1 === $timestamp2) {
            $finalTargetDateTime = $givenDate . " 23:59:00";
        } else {
            $finalTargetDateTime = $givenDate . " " . $currenttime;
        }
        $prevStatus = $request->atar_app_statusS;
        if ($prevStatus == 8) {
            $atar_assigned_type_id = 2;
        } else {
            $atar_assigned_type_id = 1;
        }
       $insert_array = [
            "fk_atar_auto_main_id"              => $request->atar_auto_id ?? null,
            "fk_atar_main_stat"                 => $prevStatus ?? null,
            "fk_atar_hsse_assigner_login_id"    => $request->atar_reporter_id ?? $assigned_user_id,
            "fk_atar_hsse_assigned_login_id"    => $assigned_user_id ?? null,
            "fk_atar_hsse_assigner_role_id"     => $request->reporter_role_id ?? (Auth::user()?->role),
            "fk_atar_hsse_assigner_des_id"      => $designation_id ?? null,
            "fk_atar_hsse_assigner_desc"        => $request->assigner_desc ?? null,
            "fk_new_assign_hod_id"              => $unitDatasId ?? null,
            "fk_new_hod_unithead_man_logid"     => $unitDatasId ?? null,
            "fk_atar_new_target_date"           => $request->atar_assigner_target_date ? DBdateformat($request->atar_assigner_target_date) : null,
            "fk_atar_man_new_target_datetime"   => $givenDate ?? null,
            "atar_assigned_type_id"             => $atar_assigned_type_id ?? null,
        ];

        return $this->create($insert_array);
       }

        public function selectOne($atar_auto_id)
        {
            $data = $this->select(HIRA_ESC_LOG . '.*')
                ->where(HIRA_ESC_LOG . '.fk_atar_auto_main_id', $atar_auto_id)
                ->whereIn('atar_assigned_type_id', [1,2])
                ->get();

            return $data;
        }
    public function cronstore($taskDetails, $officer_email)
    {
        try {
            $data = [
                'fk_atar_auto_main_id' => $taskDetails['atar_auto_id'] ?? null,
                'fk_atar_hsse_assigner_login_id' => $taskDetails['atar_assign_hod_id'] ?? null,//assigner
                'cron_notify_login_id' => $taskDetails['atar_hsse_id'] ?? null,//reporter
                'cron_notify_email_id' => $officer_email,
                'atar_assigned_type_id' => 4,
            ];
            return $this->create($data);
        } catch (Exception $e) {
            Log::error('CronStore error: '.$e->getMessage());
            dd($e->getMessage());
        }
    }

}


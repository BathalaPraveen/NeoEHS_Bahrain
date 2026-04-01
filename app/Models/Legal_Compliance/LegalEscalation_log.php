<?php

namespace App\Models\Legal_Compliance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\Log;

class LegalEscalation_log extends Model
{
    use  HasFactory;
    protected $table = LEG_ESC_LOG;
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
        'mul_emp',
        'fk_atar_new_target_date',
        'mul_dep',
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
    public function legalstatus($id)
    {
        $request = request();
        $user_id = $request->atar_assign_unit_id;
        $assigned_user_id =Auth::id();
        $designation_id  = Auth::user()->designation_id;
        $givenDate = !empty($request->atar_hsse_date)
        ? date("Y-m-d", strtotime($request->atar_hsse_date))
        : null;

        $currenttime = date("H:i:s");

        $finalTargetDateTime = null; // default

        if (!empty($givenDate)) {

            $timestamp1 = strtotime($givenDate);
            $timestamp2 = strtotime(date("Y-m-d"));

            if ($timestamp1 === $timestamp2) {
                $finalTargetDateTime = $givenDate . " 23:59:00";
            } else {
                $finalTargetDateTime = $givenDate . " " . $currenttime;
            }
        }
        $prevStatus = $request->atar_app_status_data;
        if ($request->atar_app_statusS == 5) {
            $employeeList = $request->employee;
            $employeeString = implode(',', $employeeList);
            $departmentList = $request->department;
            $decryptedIds = array_map('decryptId', $departmentList);
            $departmentString = implode(',', $decryptedIds);
            $atar_assigned_type_id = 1;
            $insert_array = [
                "fk_atar_auto_main_id"              => $request->atar_auto_id ?? null,
                "fk_atar_main_stat"                 => $prevStatus ?? null,
                "fk_atar_hsse_assigner_login_id"    => $assigned_user_id ?? null,
                "fk_atar_hsse_assigned_login_id"    => $assigned_user_id ?? null,
                "fk_atar_hsse_assigner_role_id"     => $request->reporter_role_id ?? null,
                "fk_atar_hsse_assigner_des_id"      => $designation_id ?? null,
                "fk_atar_hsse_assigner_desc"        => $request->assigner_desc ?? null,
                "mul_dep"                           => $departmentString ?? null,
                "mul_emp"                           => $employeeString ?? null,
                "fk_atar_new_target_date"           => $request->atar_assigner_target_date ? DBdateformat($request->atar_assigner_target_date) : null,
                "fk_atar_man_new_target_datetime"   => $finalTargetDateTime ?? null,
                "atar_assigned_type_id"             => $atar_assigned_type_id ?? null,
            ];
        } else {
            $atar_assigned_type_id = 2;
            $insert_array = [
                "fk_atar_auto_main_id"              => $request->atar_auto_id ?? null,
                "fk_atar_main_stat"                 => $prevStatus ?? null,
                "fk_atar_hsse_assigner_login_id"    => $assigned_user_id ?? null,
                "fk_atar_hsse_assigner_role_id"     => $request->reporter_role_id ?? null,
                "fk_atar_hsse_assigner_des_id"      => $designation_id ?? null,
                "fk_atar_hsse_assigner_desc"        => $request->assigner_desc ?? null,
                "atar_assigned_type_id"             => $atar_assigned_type_id ?? null,
            ];
        }

        return $this->create($insert_array);
       }

        public function selectOne($atar_auto_id)
        {
            $data = $this->select(LEG_ESC_LOG . '.*')
                ->where(LEG_ESC_LOG . '.fk_atar_auto_main_id', $atar_auto_id)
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


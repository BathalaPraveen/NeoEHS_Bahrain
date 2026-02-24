<?php

namespace App\Models\Admin\Observation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class ObsRisk_log extends Model
{
    use  HasFactory;
    protected $table = OBS_RSK_LOG;
    protected $primaryKey = 'risk_log_id';
    protected $fillable = [
        'fk_obs_risk_auto_main_id',
        'obs_risk_assigned_type_id',
        'fk_obs_main_stat',
        'risk_rating',
        'fk_obs_emp_login_id',
        'fk_obs_emp_role_id',
        'fk_obs_emp_des_id',
        'fk_obs_emp_desc',
        'risk_created_date',
        'risk_updated_date',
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

    public function store($id)
    {
    $request = request();
    $insert_array = [
        'fk_obs_risk_auto_main_id' => $id,
        'obs_risk_assigned_type_id' => 1,
        'fk_obs_main_stat' => '1',
        'risk_rating' =>decryptId($request->obs_risk_id),
        'fk_obs_emp_login_id' =>$request->obs_reporter_id,
        'fk_obs_emp_role_id' =>$request->obs_reporter_role_id,
        'fk_obs_emp_des_id' =>$request->user_desgination_id ,
        'created_by' => Auth::id()
    ];
    return $this->create($insert_array);

    }

    public function updateobservation($id)
    {
    $request = request();
    $update_array = [
        'fk_obs_risk_auto_main_id' => $id,
        'obs_risk_assigned_type_id' => 1,
        'fk_obs_main_stat' => '1',
        'risk_rating' =>decryptId($request->obs_risk_id),
        'updated_by' => Auth::id()
    ];
    return $this->where('fk_obs_risk_auto_main_id', $id)->update($update_array);
    }

    public function observationstatus($id)
    {
        $request = request();
        $prevStatus = $request->obs_app_status;
        if ($prevStatus == 8) {
            $atar_assigned_type_id = 2;
        } else {
            $atar_assigned_type_id = 1;
        }
        $risk_log = [
            'fk_obs_risk_auto_main_id' => $id,
            'obs_risk_assigned_type_id' => $atar_assigned_type_id + 1,
            'fk_obs_main_stat' => $prevStatus,
            'risk_rating' =>$request->obs_risk_id,
            'fk_obs_emp_login_id' => $request->supperviser_reporter_id,
            'fk_obs_emp_role_id' => $request->obs_reporter_id,
            'fk_obs_emp_des_id' =>$request->fk_obs_supervisor_des_id,
            'updated_by' => Auth::id(),
            'updated_at'=>now(),
        ];
       return $this->where('fk_obs_risk_auto_main_id', $id)->update($risk_log);
       }
}

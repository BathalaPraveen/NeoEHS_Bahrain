<?php

namespace App\Models\Inspection\Monthly;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class MonthlyRisk_log extends Model
{
    use  HasFactory;
    protected $table = INS_MON_RISK;
    protected $primaryKey = 'risk_log_id ';
    protected $fillable = [
        'fk_insp_risk_auto_main_id',
        'insp_risk_assigned_type_id',
        'fk_insp_main_stat',
        'risk_rating',
        'fk_insp_emp_login_id',
        'fk_insp_emp_role_id',
        'fk_insp_emp_des_id',
        'fk_insp_emp_desc',
        'risk_created_date',
        'risk_updated_date',
        'trash',
        'updated_at',
        'created_at',
    ];
    protected $attributes = [
        'trash' => 'NO',
    ];

    public function store($id)
    {
    $request = request();
    $insert_array = [
        'fk_insp_risk_auto_main_id' => $id,
        'insp_risk_assigned_type_id' => 1,
        'fk_insp_main_stat' => '1',
        'risk_rating' =>decryptId($request->insp_risk_id),
        'fk_insp_emp_login_id' =>$request->insp_reporter_id,
        'fk_insp_emp_role_id' =>$request->insp_reporter_role_id,
        'fk_insp_emp_des_id' =>$request->user_desgination_id ,
        'created_by' => Auth::id()
    ];
    return $this->create($insert_array);

    }

    public function updateobservation($id)
    {
    $request = request();
    $update_array = [
        'fk_insp_risk_auto_main_id' => $id,
        'insp_risk_assigned_type_id' => 1,
        'fk_insp_main_stat' => '1',
        'risk_rating' =>decryptId($request->insp_risk_id),
        'updated_by' => Auth::id()
    ];
    return $this->where('fk_insp_risk_auto_main_id', $id)->update($update_array);
    }

    public function monthlyitemstatus($id)
    {
        $request = request();
        $prevStatus = $request->insp_app_status;
        if ($prevStatus == 8) {
            $atar_assigned_type_id = 2;
        } else {
            $atar_assigned_type_id = 1;
        }
        $risk_log = [
            'fk_insp_risk_auto_main_id' => $id,
            'insp_risk_assigned_type_id' => $atar_assigned_type_id + 1,
            'fk_insp_main_stat' => $prevStatus,
            'risk_rating' =>$request->insp_risk_id,
            'fk_insp_emp_login_id' => $request->supperviser_reporter_id,
            'fk_insp_emp_role_id' => $request->insp_reporter_id,
            'fk_insp_emp_des_id' =>$request->fk_insp_supervisor_des_id,
            'updated_at'=>now(),
        ];
       return $this->where('fk_insp_risk_auto_main_id', $id)->update($risk_log);
       }
}

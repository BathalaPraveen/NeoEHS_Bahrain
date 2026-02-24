<?php

namespace App\Models\Admin\Observation;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ObsApproval_log extends Model
{
    use  HasFactory;
    protected $table = OBS_APP_ESC;
    protected $primaryKey = 'obs_app_auto_id';
    protected $fillable = [
        'fk_obs_app_id',
        'approval_type_id',
        'approver_login_id',
        'approver_role_id',
        'approver_des_id',
        'approver_report_dt',
        'assigner_desc',
        'assigned_target_date',
        'fk_assigner_login_id',
        'fk_assigner_role_id',
        'fk_assigner_des_id',
        'fk_assigner_datetime',
        'fk_approver_app_desc',
        'fk_approver_rej_desc',
        'obs_app_main_status',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
        'status',
        'trash',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function observatioapprove($id)
    {
        $request = request();
        if($request->approve == "Approve")
        {
            $approval_log = [
                'fk_obs_app_id' => $id,
                'approval_type_id' => 1,
                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' =>$request->aisi_role_id,
                'fk_assigner_des_id' => $request->fk_obs_supervisor_des_id,
                'assigner_desc' => $request->aisi_desc,
                'approver_login_id' =>$request->fk_obs_so_login_id,
                'approver_role_id' => $request->fk_obs_so_role_id,
                'approver_des_id' => $request->fk_obs_supervisor_des_id,
                'fk_approver_app_desc' => $request->obs_hsse_es_type_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),
                'fk_assigner_datetime' =>DBdatetimeformat($request->fk_obs_so_datetime),
                'assigned_target_date' => $request->aisi_target_date,
                'created_by' => Auth::id()
            ];
        }
        elseif($request->reject == "Reject")
        {
            $approval_log = [
                'fk_obs_app_id' => $id,
                'approval_type_id' => 2,
                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' =>$request->aisi_role_id,
                'fk_assigner_des_id' => $request->fk_obs_supervisor_des_id,
                'assigner_desc' => $request->aisi_desc,
                'approver_login_id' =>$request->fk_obs_so_login_id,
                'approver_role_id' => $request->fk_obs_so_role_id,
                'approver_des_id' => $request->fk_obs_supervisor_des_id,
                'fk_approver_rej_desc' => $request->obs_hsse_es_type_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),
                'fk_assigner_datetime' =>DBdatetimeformat($request->fk_obs_so_datetime),
                'assigned_target_date' => $request->aisi_target_date,
                'created_by' => Auth::id()
            ];

        }
        $action = $this->create($approval_log);
        return $action->ca_log_id;
    }
    public function observatiofinalapprove($id)
    {
        $request = request();
        if($request->approve == "Approve")
        {
            $approval_log = [
                'fk_obs_app_id' => $id,
                'approval_type_id' => 3,
                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' =>$request->aisi_role_id,
                'fk_assigner_des_id' => $request->fk_obs_supervisor_des_id,
                'assigner_desc' => $request->aisi_desc,
                'approver_login_id' =>$request->fk_obs_so_login_id,
                'approver_role_id' => $request->fk_obs_so_role_id,
                'approver_des_id' => $request->fk_obs_supervisor_des_id,
                'fk_approver_app_desc' => $request->obs_hsse_type_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),
                'fk_assigner_datetime' =>DBdatetimeformat($request->fk_obs_so_datetime),
                'assigned_target_date' => $request->aisi_target_date,
                'created_by' => Auth::id()
            ];
        }
        elseif($request->reject == "Reject")
        {
            $approval_log = [
                'fk_obs_app_id' => $id,
                'approval_type_id' => 4,
                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' =>$request->aisi_role_id,
                'fk_assigner_des_id' => $request->fk_obs_supervisor_des_id,
                'assigner_desc' => $request->aisi_desc,
                'approver_login_id' =>$request->fk_obs_so_login_id,
                'approver_role_id' => $request->fk_obs_so_role_id,
                'approver_des_id' => $request->fk_obs_supervisor_des_id,
                'fk_approver_rej_desc' => $request->obs_hsse_type_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),
                'fk_assigner_datetime' =>DBdatetimeformat($request->fk_obs_so_datetime),
                'assigned_target_date' => $request->aisi_target_date,
                'created_by' => Auth::id()
            ];
        }
        $action = $this->create($approval_log);
        return $action->obs_app_auto_id;
    }

    public function actionviewdata($id)
    {
        $data = $this->select(OBS_APP_ESC .'.*')
        ->where(OBS_APP_ESC .'.fk_obs_app_id', $id)
        ->whereIn('approval_type_id', [1, 2])
        ->get();
    return $data;
    }
    public function finalactionviewdata($id)
    {
        $data = $this->select(OBS_APP_ESC .'.*')
            ->where(OBS_APP_ESC .'.fk_obs_app_id', $id)
            ->whereIn('approval_type_id', [3, 4])
            ->get();

        return $data;
    }

  public function selectOne($obs_auto_id)
       {
           $data = $this->select(columns: OBS_APP_ESC .'.*')
               ->where(OBS_APP_ESC .'.fk_obs_app_id', $obs_auto_id)
               ->first();
           return $data;

       }
}

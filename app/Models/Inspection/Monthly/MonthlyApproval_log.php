<?php

namespace App\Models\Inspection\Monthly;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MonthlyApproval_log extends Model
{
    use  HasFactory;
    protected $table = INS_MON_APP_LOG;
    protected $primaryKey = 'insp_app_auto_id';
    protected $fillable = [
        'fk_insp_app_id',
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
        'insp_app_main_status',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'insp_app_main_status' => 'Y',
        'trash' => 'NO',
    ];
    public function monthlyapprove($id)
    {
        $request = request();
        if($request->approve == "Approve")
        {
            $approval_log = [
                'fk_insp_app_id' => $id,
                'approval_type_id' => 1,
                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' =>$request->aisi_role_id,
                'fk_assigner_des_id' => $request->fk_insp_supervisor_des_id,
                'assigner_desc' => $request->aisi_desc,
                'approver_login_id' =>$request->fk_insp_so_login_id,
                'approver_role_id' => $request->fk_insp_so_role_id,
                'approver_des_id' => $request->fk_insp_supervisor_des_id,
                'fk_approver_app_desc' => $request->insp_hsse_es_type_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),
                'fk_assigner_datetime' =>DBdatetimeformat($request->fk_insp_so_datetime),
                'assigned_target_date' => $request->aisi_target_date,

            ];
        }
        elseif($request->reject == "Reject")
        {
            $approval_log = [
                'fk_insp_app_id' => $id,
                'approval_type_id' => 2,
                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' =>$request->aisi_role_id,
                'fk_assigner_des_id' => $request->fk_insp_supervisor_des_id,
                'assigner_desc' => $request->aisi_desc,
                'approver_login_id' =>$request->fk_insp_so_login_id,
                'approver_role_id' => $request->fk_insp_so_role_id,
                'approver_des_id' => $request->fk_insp_supervisor_des_id,
                'fk_approver_rej_desc' => $request->insp_hsse_es_type_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),
                'fk_assigner_datetime' =>DBdatetimeformat($request->fk_insp_so_datetime),
                'assigned_target_date' => $request->aisi_target_date,

            ];

        }
        $action = $this->create($approval_log);
        return $action->ca_log_id;
    }


    public function actionviewdata($id)
    {
        $data = $this->select(INS_MON_APP_LOG . '.*')
            ->where(INS_MON_APP_LOG . '.fk_insp_app_id', $id)
            ->whereIn('approval_type_id', [1, 2])
            ->get();
        return $data;
    }


}

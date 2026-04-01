<?php

namespace App\Models\Legal_Compliance;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LegalApproval_log extends Model
{
    use  HasFactory;
    protected $table = LEG_APP_ESC;
    protected $primaryKey = 'atar_app_auto_id';

    protected $fillable = [
        'fk_atar_app_id',
        'approval_type_id',
        'exec_login_id',
        'exec_role_id',
        'exec_des_id',
        'exec_report_dt',
        'exec_desc',
        'assigned_target_date',
        'fk_uh_login_id',
        'fk_uh_role_id',
        'fk_uh_des_id',
        'fk_uh_datetime',
        'fk_uh_app_desc',
        'fk_uh_rej_desc',
        'atar_app_main_status',
        'atar_app_main_created_on',
        'atar_app_main_updated_on',
        'created_by',
        'trash',
        'status',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];

    public function legalcompliancefinalapprove($id)
    {
        $request = request();
        $user_id =Auth::id();

        if($request->approve == "Approve")
        {
            $approval_log = [
                "fk_atar_app_id" => $id,
                "approval_type_id" => 1,
                "exec_login_id" => $user_id,
                "exec_role_id" => Auth::user()->role,
                "exec_report_dt" => DBdatetimeformat($request->aisi_report_dt),
                "exec_desc" => $request->aisi_desc,
                "assigned_target_date" => $request->aisi_target_date,
                "fk_uh_login_id" => $request->fk_obs_so_login_id,
                "fk_uh_role_id" => Auth::user()->role,
                "fk_uh_des_id" => Auth::user()->designation_id,
                "fk_uh_datetime" =>  $request->fk_obs_so_datetime,
                "fk_uh_app_desc" => $request->atar_assign_hsse_desc,
                'created_by' => Auth::id()
            ];
        }
        elseif($request->reject == "Reject")
        {
            $approval_log = [
                "fk_atar_app_id" => $id,
                "approval_type_id" => 2,
                "exec_login_id" => $user_id,
                "exec_role_id" => Auth::user()->role,
                "exec_report_dt" => DBdatetimeformat($request->aisi_report_dt),
                "exec_desc" => $request->aisi_desc,
                "assigned_target_date" => $request->aisi_target_date,
                "fk_uh_login_id" => $request->fk_obs_so_login_id,
                "fk_uh_role_id" => Auth::user()->role,
                "fk_uh_des_id" => Auth::user()->designation_id,
                "fk_uh_datetime" =>  $request->fk_obs_so_datetime,
                "fk_uh_rej_desc" => $request->atar_assign_hsse_desc,
                'created_by' => Auth::id()
            ];
        }
        $action = $this->create($approval_log);
        return $action->atar_app_auto_id;
    }

    public function actionviewdata($id)
    {
        $data = $this->select(LEG_APP_ESC . '.*')
            ->where(LEG_APP_ESC . '.fk_atar_app_id', $id)
            ->whereIn('approval_type_id', [1, 2])
            ->get();

        return $data;
    }

    public function finalactionviewdata($id)
    {
        $data = $this->select(LEG_APP_ESC . '.*')
            ->where(LEG_APP_ESC . '.fk_atar_app_id', $id)
            ->whereIn('approval_type_id', [1, 2])
            ->get();

        return $data;
    }
}

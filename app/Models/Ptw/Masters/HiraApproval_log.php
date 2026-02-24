<?php

namespace App\Models\Ptw\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class HiraApproval_log extends Model
{
    use HasFactory;

    protected $table = PTW_HIRA_LOG;
    protected $primaryKey = 'ptw_app_auto_id';

    public $timestamps = true; // uses created_at & updated_at

    protected $fillable = [
        'fk_ptw_app_id',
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

        'ptw_app_main_status',
        'trash',
    ];

    protected $attributes = [
        'ptw_app_main_status' => 'Y',
        'trash' => 'NO',
    ];

    /**
     * HIRA Final Approve / Reject Log Save
     */
    public function hiraFinalApprove($id)
    {
        $request = request();
        // dd($request);

        // APPROVE
        if ($request->approve === 'Approve') {

            $logData = [
                'fk_ptw_app_id' => $id,
                'approval_type_id' => 1,
                'approver_login_id' => $request->approver_login_id,
                'approver_role_id' => $request->approver_role_id,
                'approver_des_id' => $request->approver_des_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),
                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' => $request->aisi_role_id,
                'fk_assigner_des_id' => $request->aisi_des_id,
                'fk_assigner_datetime' => now(),
                'fk_approver_app_desc' => $request->ptw_hsse_es_type_id,
            ];
        }

        // REJECT
        elseif ($request->reject === 'Reject') {

            $logData = [
                'fk_ptw_app_id' => $id,
                'approval_type_id' => 2,

                'approver_login_id' => $request->approver_login_id,
                'approver_role_id' => $request->approver_role_id,
                'approver_des_id' => $request->approver_des_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),


                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' => $request->aisi_role_id,
                'fk_assigner_des_id' => $request->aisi_des_id,
                'fk_assigner_datetime' => now(),

                'fk_approver_rej_desc' => $request->ptw_hsse_es_type_id,
            ];
        } else {
            return false;
        }

        $log = self::create($logData);


        return $log->ptw_app_auto_id;
    }

    /**
     * View Approval / Rejection History
     */
    public function actionViewData($ptwAppId)
    {
        return self::where('fk_ptw_app_id', $ptwAppId)
            ->whereIn('approval_type_id', [1, 2])
            ->where('trash', 'NO')
            ->orderBy('ptw_app_auto_id', 'DESC')
            ->get();
    }

    /**
     * Soft delete using trash flag
     */
    public function moveToTrash($id)
    {
        return self::where('ptw_app_auto_id', $id)
            ->update(['trash' => 'YES']);
    }

     protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_HIRA_LOG));
    }
}

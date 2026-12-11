<?php

namespace App\Models\Inspection\Monthly;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MonthlyApproval_log extends Model
{
    use HasFactory;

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

    /**
     * Record one ATAR approval action (Reviewer / Verifier / Approver).
     *
     * @param int         $itemId         ATAR item id (insp_item_auto_id)
     * @param int         $approvalTypeId One of INSP_LOG_TYPE
     * @param string|null $remarks        Approver remarks
     * @param bool        $isApproved     Whether the remarks are approval or rejection remarks
     */
    public function addLog($itemId, $approvalTypeId, $remarks, $isApproved)
    {
        $user = Auth::user();
        return $this->create([
            'fk_insp_app_id'       => $itemId,
            'approval_type_id'     => $approvalTypeId,
            'approver_login_id'    => Auth::id(),
            'approver_role_id'     => $user->role ?? null,
            'approver_des_id'      => $user->designation_id ?? null,
            'approver_report_dt'   => now(),
            'fk_approver_app_desc' => $isApproved ? $remarks : null,
            'fk_approver_rej_desc' => $isApproved ? null : $remarks,
        ]);
    }

    /**
     * Legacy single-level ATAR approval (kept for the existing saveApproveDetails route).
     */
    public function monthlyapprove($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $approval_log = [
                'fk_insp_app_id' => $id,
                'approval_type_id' => INSP_LOG_TYPE['LEGACY_APPROVED'],
                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' => $request->aisi_role_id,
                'fk_assigner_des_id' => $request->fk_insp_supervisor_des_id,
                'assigner_desc' => $request->aisi_desc,
                'approver_login_id' => $request->fk_insp_so_login_id,
                'approver_role_id' => $request->fk_insp_so_role_id,
                'approver_des_id' => $request->fk_insp_supervisor_des_id,
                'fk_approver_app_desc' => $request->insp_hsse_es_type_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),
                'fk_assigner_datetime' => DBdatetimeformat($request->fk_insp_so_datetime),
                'assigned_target_date' => $request->aisi_target_date,
            ];
        } elseif ($request->reject == "Reject") {
            $approval_log = [
                'fk_insp_app_id' => $id,
                'approval_type_id' => INSP_LOG_TYPE['LEGACY_REJECTED'],
                'fk_assigner_login_id' => $request->aisi_login_id,
                'fk_assigner_role_id' => $request->aisi_role_id,
                'fk_assigner_des_id' => $request->fk_insp_supervisor_des_id,
                'assigner_desc' => $request->aisi_desc,
                'approver_login_id' => $request->fk_insp_so_login_id,
                'approver_role_id' => $request->fk_insp_so_role_id,
                'approver_des_id' => $request->fk_insp_supervisor_des_id,
                'fk_approver_rej_desc' => $request->insp_hsse_es_type_id,
                'approver_report_dt' => DBdatetimeformat($request->aisi_report_dt),
                'fk_assigner_datetime' => DBdatetimeformat($request->fk_insp_so_datetime),
                'assigned_target_date' => $request->aisi_target_date,
            ];
        }
        $action = $this->create($approval_log);
        return $action->insp_app_auto_id ?? null;
    }

    /**
     * Every approval log of an ATAR item (legacy and 3-level), oldest first.
     */
    public function actionviewdata($id)
    {
        return $this->select(INS_MON_APP_LOG . '.*')
            ->where(INS_MON_APP_LOG . '.fk_insp_app_id', $id)
            ->where('trash', 'NO')
            ->orderBy('insp_app_auto_id', 'asc')
            ->get();
    }
}

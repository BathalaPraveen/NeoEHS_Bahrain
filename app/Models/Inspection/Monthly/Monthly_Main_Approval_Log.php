<?php

namespace App\Models\Inspection\Monthly;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Approval history of the main inspection (Reviewer -> Verifier -> Approver).
 */
class Monthly_Main_Approval_Log extends Model
{
    use HasFactory;

    protected $table = INS_MON_MAIN_APP_LOG;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_ins_auto_id',
        'approval_type_id',
        'approver_login_id',
        'approver_role_id',
        'approver_des_id',
        'remarks',
        'action_datetime',
        'status',
        'trash',
        'created_by',
        'updated_by',
    ];

    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];

    /**
     * Record one approval action.
     *
     * @param int         $insAutoId      Main inspection id
     * @param int         $approvalTypeId One of INSP_LOG_TYPE
     * @param string|null $remarks        Approver remarks
     */
    public function addLog($insAutoId, $approvalTypeId, $remarks)
    {
        $user = Auth::user();
        return $this->create([
            'fk_ins_auto_id'    => $insAutoId,
            'approval_type_id'  => $approvalTypeId,
            'approver_login_id' => Auth::id(),
            'approver_role_id'  => $user->role ?? null,
            'approver_des_id'   => $user->designation_id ?? null,
            'remarks'           => $remarks,
            'action_datetime'   => now(),
            'created_by'        => Auth::id(),
        ]);
    }

    public function actionviewdata($id)
    {
        return $this->where('fk_ins_auto_id', $id)
            ->where('trash', 'NO')
            ->orderBy('id', 'asc')
            ->get();
    }
}

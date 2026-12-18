<?php

namespace App\Models\Audit\Audit_report;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audit_Approval_Log extends Model
{
    use  HasFactory;
    protected $table = AUD_APPRO_LOG;
    protected $primaryKey = 'audit_app_auto_id';
    protected $fillable = [
        'fk_audit_id',
        'fk_audit_plan_id',
        'approval_type_id',
        'audit_type_id',
        'fk_uh_login_id',
        'fk_uh_role_id',
        'fk_uh_des_id',
        'fk_uh_datetime',
        'fk_uh_app_desc',
        'fk_uh_rej_desc',
        'atar_app_main_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'atar_app_main_status' => '1',
        'trash' => 'NO',
    ];


public function reportapproval($id)
{
    // dd($id);
        $request = request();
        $user = Auth::user();
        $loginId = $request->user_id ?? Auth::id();
        $roleId = $request->role_id ?? ($user->role ?? null);
        $desigId = $request->designation_id ?? ($user->designation_id ?? null);
        $dt = !empty($request->datetime) ? DBdatetimeformat($request->datetime) : now();
        if($request->approve == "Approve")
        {
            $approval_log = [
                "fk_audit_id" => $request-> audit_fk_id,
                "fk_audit_plan_id" => $id,
                'approval_type_id' => 1,//approve
                'audit_type_id' => 1, //audit plan approval
                'fk_uh_login_id' => $loginId,
                'fk_uh_role_id' => $roleId,
                'fk_uh_des_id' => $desigId,
                'fk_uh_datetime' => $dt,
                'fk_uh_app_desc' => $request->audit_plan_approve_res,
                'created_by' => Auth::id()
            ];
        }
        elseif($request->reject == "Reject")
        {
            $approval_log = [
                "fk_audit_id" => $request-> audit_fk_id,
                "fk_audit_plan_id" => $id,
                "approval_type_id" => 2, //reject
                "audit_type_id" => 1, //audit plan approval
                'fk_uh_login_id' => $loginId,
                'fk_uh_role_id' => $roleId,
                'fk_uh_des_id' => $desigId,
                'fk_uh_datetime' => $dt,
                'fk_uh_rej_desc' => $request->audit_plan_approve_res,
                'created_by' => Auth::id()
            ];

        }
        return $this->create($approval_log);
}


public function getapprovaldata($request)
{

}


}

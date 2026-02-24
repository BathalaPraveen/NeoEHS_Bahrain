<?php

namespace App\Models\Admin\Incident\Atar;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Atar_Incident_App_Esc_Log extends Model
{
    use  HasFactory;
    protected $table = ATAR_APP_ESL;
    protected $primaryKey = 'atar_app_auto_id';
    protected $fillable = [
        'fk_atar_id',
        'fk_atar_form_id',
        'approval_type_id',
        'atar_type_id',
        'fk_uh_login_id',
        'fk_uh_role_id',
        'fk_assigner_login_id',
        'fk_assigner_uh_des_id',
        'fk_uh_datetime',
        'fk_uh_app_desc',
        'fk_uh_rej_desc',
        'fk_assigner_role_id',
        'atar_app_main_status ',
        'fk_uh_rej_desc',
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
    public function DeptHeadapproval($id)
    {
        $request = request();
            if($request->approve == "Approve")
            {
                $approval_log = [
                    "fk_atar_id" => $request->atar_auto_id,//ca table id
                    'approval_type_id' => 3,
                    'fk_uh_login_id' => $request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_app_desc' =>$request->atar_approve_res,
                    'fk_assigner_login_id' => $request->fk_assiner_login_id,
                    'fk_assigner_role_id' => $request->fk_assiner_login_id,
                    'fk_uh_datetime' =>DBdatetimeformat ($request->datetime),
                    'created_by' => Auth::id()
                ];
            }
            elseif($request->reject == "Reject")
            {
                $approval_log = [
                    "fk_atar_id" => $request->atar_auto_id,
                    "approval_type_id" => 4,
                    'fk_uh_login_id' => $request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_app_desc' => $request->atar_approve_res,
                    'fk_assigner_login_id' => $request->fk_assiner_login_id,
                    'fk_assigner_role_id' => $request->fk_assiner_login_id,
                    'fk_uh_datetime' => DBdatetimeformat ($request->datetime),
                    'created_by' => Auth::id()
                ];
            }
            return $this->create($approval_log);
    }
    public function AppLogget($id)
    {
        $data = $this->where([
                ['fk_atar_id', '=', $id],
            ])
            ->get();

        return $data;
    }

}

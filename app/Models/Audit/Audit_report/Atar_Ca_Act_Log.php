<?php

namespace App\Models\Audit\Audit_report;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Atar_Ca_Act_Log extends Model
{
    use  HasFactory;
    protected $table = ATAR_CA_ACT_LOG;
    protected $primaryKey = 'ca_log_id';
    protected $fillable = [
        'fk_audit_auto_main_id',
        'fk_audit_assigner_login_id',
        'fk_audit_assigner_role_id',
        'fk_audit_assigner_des_id',
        'fk_audit_ca_desc',
        'fk_audit_ca_datetime',
        'ca_log_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'ca_log_status' => '1',
        'trash' => 'NO',
    ];


    public function CaActionSave()
    {
        $request = request();
        $user = Auth::user();
        $action_log = [
            'fk_audit_auto_main_id' => $request->ca_id, //catableid
            'fk_audit_assigner_login_id' => $request->user_id ?? Auth::id(),
            'fk_audit_assigner_role_id' => $request->role_id ?? ($user->role ?? null),
            'fk_audit_assigner_des_id' => $request->designation_id ?? ($user->designation_id ?? null),
            'fk_audit_ca_desc' => $request->assigner_desc,
            'fk_audit_ca_datetime' => !empty($request->datetime) ? DBdatetimeformat($request->datetime) : now(),
            'created_by' => Auth::id()
        ];
        $action = $this->create($action_log);
        return $action->toArray();
    }
    public function CaActionget($id)
    {
        $data = $this->where([
                ['fk_audit_auto_main_id', '=', $id],
            ])
            ->get();

        return $data;
    }

}

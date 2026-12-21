<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HiraAction_log extends Model
{
    use  HasFactory;
    protected $table = HIRA_ACT_LOG;
    protected $primaryKey = 'ca_log_id';
    protected $fillable = [
        'fk_atar_auto_main_id',
        'fk_atar_assigner_login_id',
        'fk_atar_assigner_role_id',
        'fk_atar_assigner_des_id',
        'fk_atar_ca_desc',
        'fk_atar_ca_datetime',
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
    public function HiraActionstatus($id)
    {
        $request = request();
        $user = Auth::user();
        $action_log = [
            'fk_atar_auto_main_id'      => $id,
            'fk_atar_assigner_login_id' => $request->atar_reporter_id ?? ($user?->id),
            'fk_atar_assigner_role_id'  => $request->atar_reporter_role_id ?? ($user?->role),
            'fk_atar_assigner_des_id'   => $request->atar_reporter_des_id ?? ($user?->designation_id),
            'fk_atar_ca_desc'           => $request->atar_assigner_desc,
            'fk_atar_emp_role_id'       => $request->atar_reporter_id ?? ($user?->id),
            'fk_atar_ca_datetime'       => now(),
            'created_by'                => Auth::id(),
        ];
        $action = $this->create($action_log);
        return $action->ca_log_id;
    }

    public function selectOne($legal_auto_id)
    {
        $data = $this->select(HIRA_ACT_LOG . '.*')
            ->where(HIRA_ACT_LOG . '.fk_atar_auto_main_id', $legal_auto_id)
            ->get();

        return $data;
    }
}

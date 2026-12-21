<?php

namespace App\Models\Inspection\Monthly;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MonthlyAction_log extends Model
{
    use  HasFactory;
    protected $table = INS_MON_ACT_LOG;
    protected $primaryKey = 'ca_log_id';
    protected $fillable = [
        'fk_insp_auto_main_id',
        'fk_insp_assigner_login_id',
        'fk_insp_assigner_role_id',
        'fk_insp_assigner_des_id',
        'fk_insp_ca_desc',
        'fk_insp_ca_datetime',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [

        'trash' => 'NO',
    ];
    public function monthlyitemstatus($id)
    {
        $request = request();
 
        $action_log = [
            'fk_insp_auto_main_id' => $id,
            'fk_insp_assigner_login_id' => $request->user_id ?? Auth::id(),
            'fk_insp_assigner_role_id' => $request->user_type ?? Auth::user()?->role,
            'fk_insp_assigner_des_id' => $request->user_des ?: null,
            'fk_insp_ca_desc' => $request->insp_assigner_desc,
            'fk_insp_emp_role_id' => $request->insp_reporter_id,
            'fk_insp_ca_datetime' =>now(),
        ];
        // dd(  $action_log);
        $action = $this->create($action_log);
        return $action->ca_log_id;
       }
       public function selectOne($insp__auto_id)
       {
            $data = $this->select(INS_MON_ACT_LOG . '.*')
                ->where(INS_MON_ACT_LOG . '.fk_insp_auto_main_id', $insp__auto_id)
                ->get();

            return $data;
       }
}

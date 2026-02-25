<?php

namespace App\Models\Legal_Compliance;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LegalAction_log extends Model
{
    use  HasFactory;
    protected $table = LEG_COM_ACT;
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
    public function legalstatus($id)
    {
        $request = request();
        $action_log = [
            'fk_atar_auto_main_id' => $id,
            'fk_atar_assigner_login_id' => $request->atar_reporter_id,
            'fk_atar_assigner_role_id' => $request->atar_reporter_role_id,
            'fk_atar_assigner_des_id' =>$request->atar_reporter_des_id,
            'fk_atar_ca_desc' => $request->atar_assigner_desc,
            'fk_atar_emp_role_id' => $request->atar_reporter_id,
            'fk_atar_ca_datetime' =>now(),
            'created_by' => Auth::id()
        ];
        $action = $this->create($action_log);
        return $action->ca_log_id;
       }

    public function selectOne($legal_auto_id)
    {
        $data = $this->select(LEG_COM_ACT . '.*')
            ->where(LEG_COM_ACT . '.fk_atar_auto_main_id', $legal_auto_id)
            ->get();

        return $data;
    }
}

<?php

namespace App\Models\Admin\Incident\Atar;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Atar_Inc_Ca_Act_Log extends Model
{
    use  HasFactory;
    protected $table = ATAR_CA_INC_ACT_LOG;
    protected $primaryKey = 'ca_log_id';
    protected $fillable = [
        'fk_atar_auto_main_id',
        'fk_atar_assigner_login_id',
        'fk_atar_assigner_role_id',
        'fk_atar_assigner_des_id',
        'fk_atar_ca_desc',
        'fk_atar_ca_datetime',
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
            'fk_atar_auto_main_id' => $request->atar_auto_id,
            'fk_atar_assigner_login_id' =>$user->id,
            'fk_atar_assigner_role_id' => $request->atar_reporter_id,
            'fk_atar_assigner_des_id' => $user->id,
            'fk_atar_ca_desc' => $request->assigner_desc,
            'fk_atar_ca_datetime' => !empty($request->datetime) ? DBdatetimeformat($request->datetime) : now(),
            'created_by' => Auth::id()
        ];
        $action = $this->create($action_log);
        return $action->ca_log_id;
    }
    public function CaActionget($id)
    {
        $data = $this->where([
                ['fk_atar_auto_main_id', '=', $id],
            ])
            ->get();

        return $data;
    }

}

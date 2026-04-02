<?php

namespace App\Models\Admin\Observation;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ObsAction_log extends Model
{
    use  HasFactory;
    protected $table = OBS_ACT_LOG;
    protected $primaryKey = 'ca_log_id';
    protected $fillable = [
        'fk_obs_auto_main_id',
        'fk_obs_assigner_login_id',
        'fk_obs_assigner_role_id',
        'fk_obs_assigner_des_id',
        'fk_obs_ca_desc',
        'fk_obs_ca_datetime',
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
    public function observationstatus($id)
    {
        $request = request();
        $action_log = [
            'fk_obs_auto_main_id' => $id,
            'fk_obs_assigner_login_id' => $request->supperviser_reporter_id,
            'fk_obs_assigner_role_id' => $request->supperviser_role_id,
            'fk_obs_assigner_des_id' => $request->supperviser_desig_id,
            'fk_obs_ca_desc' => $request->obs_assigner_desc,
            'fk_obs_emp_role_id' => $request->supperviser_role_id,
            'fk_obs_ca_datetime' => now(),
            'created_by' => Auth::id()
        ];
        // dd(  $action_log);
        $action = $this->create($action_log);
        return $action->ca_log_id;
    }
    public function selectOne($obs_auto_id)
    {
        // DB::enableQueryLog();

        $data = $this->select(columns: OBS_ACT_LOG . '.*')
            ->where(OBS_ACT_LOG . '.fk_obs_auto_main_id', $obs_auto_id)
            ->get();
        // dd(DB::getQueryLog());

        return $data;
    }
}

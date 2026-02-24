<?php

namespace App\Models\safety_meeting;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task_Ca_Log extends Model
{
    use  HasFactory;
    protected $table = TASK_CA_LOG;
    protected $primaryKey = 'ca_log_id';
    protected $fillable = [
        'fk_task_auto_main_id',
        'fk_task_assigner_login_id',
        'fk_task_assigner_role_id',
        'fk_task_assigner_des_id',
        'fk_task_ca_desc',
        'fk_task_ca_datetime',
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
            'fk_task_auto_main_id' => $request->task_id,
            'fk_task_assigner_login_id' =>$user->id,
            'fk_task_assigner_role_id' => $request->task_reporter_id,
            'fk_task_assigner_des_id' => $user->id,
            'fk_task_ca_desc' => $request->assigner_desc,
            'fk_task_ca_datetime' => DBdatetimeformat($request->datetime),
            'created_by' => Auth::id()
        ];
        // dd($action_log);
        $action = $this->create($action_log);
        return $action->ca_log_id;
    }
    public function CaActionget($id)
    {
        $data = $this->where([
                ['fk_task_auto_main_id', '=', $id],
            ])
            ->get();

        return $data;
    }

}

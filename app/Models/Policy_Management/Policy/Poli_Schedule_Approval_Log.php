<?php
namespace App\Models\Policy_Management\Policy;
use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class Poli_Schedule_Approval_Log extends Model
{
    protected $table = POLI_APP_LOG;
    protected $primaryKey = 'policy_app_auto_id';
    protected $fillable = [
        'fk_policymain_id',
        'approval_type_id',
        'fk_uh_login_id',
        'fk_uh_role_id',
        'fk_uh_des_id',
        'fk_uh_datetime',
        'fk_uh_app_desc',
        'fk_uh_rej_desc',
        'policy_app_main_status',
        'cron_notify_login_id',
        'cron_notify_email_id',
        'trash',
        'created_by',
        'updated_by',
    ];
    protected $attributes = [
        'policy_app_main_status' => 1,
        'trash' => 'NO',
    ];
public function approve()
{
    $request = request();
    $isApprove = ($request->approve === 'Approve');
    $insert_array = [
        'fk_policymain_id'   => $request->mainid,
        'approval_type_id'=> $isApprove ? 1 : 2,   // 1-approve, 2-reject
        'fk_uh_login_id'  => $request->reported_by,
        'fk_uh_role_id'   => $request->role,
        'fk_uh_des_id'    => $request->desg_id,
        'fk_uh_datetime'  => DBdatetimeformat($request->datetime),
        'created_by'      => Auth::id(),
    ];
    if ($isApprove) {
        $insert_array['fk_uh_app_desc'] = $request->approve_des;
    } else {
        $insert_array['fk_uh_rej_desc'] = $request->approve_des;
    }
    return $this->create($insert_array);
}
   public function finalactionviewdata($id)
    {
        $data = $this->select(POLI_APP_LOG .'.*')
            ->where(POLI_APP_LOG .'.fk_policymain_id', $id)
            ->whereIn('approval_type_id', [1, 2])
            ->get();

        return $data;
    }

public function cronstore($taskDetails, $officer_email)
{
    $employees = $taskDetails['employees'] ?? null;
    if (is_array($employees)) {
        $employees = implode(',', $employees);
    }
        $data = [
            'fk_policymain_id' => $taskDetails['assign_auto_id'] ?? null,
            'fk_uh_login_id' => $employees ,
            'cron_notify_login_id' => $taskDetails['reported_by'] ?? null,
            'cron_notify_email_id' => $officer_email,
            'approval_type_id' => 3,
        ];
        return $this->create($data);
    }
}

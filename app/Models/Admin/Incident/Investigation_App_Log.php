<?php

namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Investigation_App_Log extends Model
{
    use  HasFactory;
    protected $table = INV_APP_LOG;
    protected $primaryKey = 'inv_app_main_id';
    protected $fillable = [
        'incident_id',
        'investigation_id',
        'approval_type_id',
        'approver_log_id',
        'approver_role_id',
        'approver_des_id',
        'app_description',
        'approval_date_time',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function approval($incident_id,$investigation_id,$request,$approval_type_id)
    {
        $user = Auth::user();
        $data = [
            'incident_id'    => $incident_id,
            'investigation_id'    => $investigation_id,
            'approval_type_id'    => $approval_type_id,
            'approver_log_id'    => Auth::id(),
            'approver_role_id'    => $user->role ?? null,
            'approver_des_id'    => $request->RevuserDes_id,
            'app_description' => $request->reviewdBy ?? $request->verifiedBy ?? $request->approvedBy,
            'approval_date_time'    => !empty($request->RevCurrentDate) ? DBdatetimeformat($request->RevCurrentDate) : now(),
            'created_by'    => Auth::id(),
        ];
        return $this->create($data);
    }
    public function getrevdetails($id)
    {
        $data = $this->whereIn('approval_type_id', [1, 2])
                    ->where('investigation_id', $id)
                    ->get();
        return $data;
    }
    public function getverdetails($id)
    {
        $data = $this->whereIn('approval_type_id', [3, 4])
                    ->where('investigation_id', $id)
                    ->get();
        return $data;
    }
    public function getappdetails($id)
    {
        $data = $this->whereIn('approval_type_id', [5, 6])
                    ->where('investigation_id', $id)
                    ->get();
        return $data;
    }


}

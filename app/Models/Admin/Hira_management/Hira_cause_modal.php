<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hira_cause_modal extends Model
{
    use  HasFactory;
    protected $table = HIRA_HAZA_CAU;
    protected $primaryKey = 'cause_auto_id';

    protected $fillable = [
            'main_hirarc_id',
            'main_risk_id',
            'cause_name',
            'cause_status',
            'created_by',
            'updated_by',
            'trash',
            'created_on',
            'updated_on',
        ];



    protected $attributes = [
        'cause_status' => '1',
        'trash' => 'NO',
    ];
    public function log_store($id)
    {
        $request = request();
        $action_log = [
            'fk_hir_main_id' => $id,
            'hir_type_id' => 1,
            'exec_login_id' =>  $request->reporter_id,
            'exec_role_id' => $request->reporter_role_id,
            'exec_des_id' => $request->user_desgination_id,
            'exec_report_dt' => now(),
            'log_issue_no' => $request->issue_no ? $request->issue_no : null,
            'log_rev_no' => $request->revision_no ? decryptId($request->revision_no) : null,
            'log_rev_date' => $request->revision_date ? DBdateformat($request->revision_date) : null,
            'log_issue_date' => $request->issue_date ? DBdateformat($request->issue_date) : null,
            'created_by' => Auth::id()
        ];
        // dd(  $action_log);
        $action = $this->create($action_log);

    }
   public function deleteRecord($ids)
    {
        return $this->where('cause_auto_id', $ids)->update([
            'cause_status' => 0,
            'trash' => 'YES',
            'updated_at'     => now(),
        ]);
    }
}

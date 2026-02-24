<?php

namespace App\Models\Audit\Audit_report;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audit_Ca_Log extends Model
{
    use  HasFactory;
    protected $table = AUD_CA_LOG;
    protected $primaryKey = 'audit_app_auto_id';
    protected $fillable = [
        'fk_audit_id',
        'fk_audit_form_id',
        'approval_type_id',
        'audit_type_id',
        'fk_uh_login_id',
        'fk_uh_role_id',
        'fk_assigner_login_id',
        'fk_assigner_uh_des_id',
        'fk_uh_datetime',
        'fk_uh_app_desc',
        'fk_uh_rej_desc',
        'fk_assigner_role_id',
        'atar_app_main_status ',
        'fk_uh_rej_desc',
        'fk_uh_rej_desc',
        'fk_uh_rej_desc',
        'fk_uh_rej_desc',
        'fk_uh_rej_desc',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'atar_app_main_status' => '1',
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();
        // dd($request);
        // $user = Auth::user();
        // $user_type = $user->role;
        // $user_clid = $user->company_id;
        // $search = '';
        // $userid = $user->id;
        // $obsPermission = app('obsPermission');

        $query = $this->select(
            AUD_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . MAS_AUD_TYP . ".audit_type_status = '0' THEN NULL ELSE " . MAS_AUD_TYP . ".audit_type END AS audit_type"),
        );

        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_loc_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');
        $query = $query->leftJoin(MAS_AUD_TYP, AUD_MAIN_FLOW . '.audit_type', '=',  MAS_AUD_TYP . '.audit_id');

        // Permission-based filters
        // if (in_array($user_type, $obsPermission['user'])) {
        //     $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        // } elseif (in_array($user_type, $obsPermission['view_ad'])) {
        //     $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        //     $query->where(AUD_MAIN_FLOW . '.obs_comp_id', $user_clid);
        // } elseif (in_array($user_type, $obsPermission['view_assigner'])) {
        //     $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        // } elseif (in_array($user_type, $obsPermission['plant_head'])) {
        //     $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        // }
        //  elseif (in_array($user_type, $obsPermission['fix'])) {
        //     $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1')
        //           ->where(function($query) use ($userid) {
        //               $query->orWhere(AUD_MAIN_FLOW . '.obs_assigner_id', $userid)
        //                     ->orWhere(AUD_MAIN_FLOW . '.audit_reporter_id', $userid);
        //           });
        // }
        // elseif (in_array($user_type, $obsPermission['approve'])) {
        //     $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        //     $query->where(AUD_MAIN_FLOW . '.obs_app_status', '5');
        // } elseif (in_array($user_type, $obsPermission['approve_final'])) {
        //     $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        //     $query->where(AUD_MAIN_FLOW . '.obs_app_status', '9');
        // } else {
        //     $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1')
        //           ->where(AUD_MAIN_FLOW . '.audit_reporter_id', $userid);
        // }

        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(AUD_MAIN_FLOW . '.audit_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_AUD_TYP . '.audit_type', 'LIKE', '%' . $search . '%');
            });
        }

        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('audit_type') && $request->audit_type) {
            $query->where(AUD_MAIN_FLOW . '.audit_type', decryptId($request->audit_type));
        }
        if ($request->has('audit_app_status') && ($request->audit_app_status || $request->audit_app_status == '0')) {
            $query->where(AUD_MAIN_FLOW . '.audit_app_status', decryptId($request->audit_app_status));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();

        $query->orderBy(AUD_MAIN_FLOW . '.audit_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAuditPlanStatus($row->audit_app_status);
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }


    public function getCAapprovaldata($Auditfkid)
    {
        $auditope = $this->where([
            ['fk_audit_id', '=', $Auditfkid],
        ])->get();
        // dd($auditope);
        return $auditope;
    }

    public function plantheadapproval($id)
    {
        $request = request();
            if($request->approve == "Approve")
            {
                $approval_log = [
                    "fk_audit_id" => $request->ca_id,//catableid
                    "fk_audit_plan_loc_id" =>$request->main_id,//mainid
                    'fk_audit_plan_id' =>$request->plan_id,//planid
                    'approval_type_id' => 3,
                    'fk_audit_form_id' => 2,
                    'fk_uh_login_id' => $request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_app_desc' =>$request->atar_plant_hd_approve_res,
                    'fk_assigner_login_id' => $request->fk_assiner_login_id,
                    'fk_assigner_role_id' => $request->fk_assiner_login_id,
                    'fk_uh_datetime' =>DBdatetimeformat ($request->datetime),
                    'created_by' => Auth::id()
                ];
            }
            elseif($request->reject == "Reject")
            {
                $approval_log = [
                    "fk_audit_id" => $request->ca_id,
                    "fk_audit_plan_loc_id" =>$request->main_id,//mainid
                    "fk_audit_plan_id" =>$request->plan_id,//planid
                    "approval_type_id" => 4,
                    'fk_audit_form_id' =>2,
                    'fk_uh_login_id' => $request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_app_desc' => $request->atar_plant_hd_approve_res,
                    'fk_assigner_login_id' => $request->fk_assiner_login_id,
                    'fk_assigner_role_id' => $request->fk_assiner_login_id,
                    'fk_uh_datetime' => DBdatetimeformat ($request->datetime),
                    'created_by' => Auth::id()
                ];
            }
            return $this->create($approval_log);
    }
}

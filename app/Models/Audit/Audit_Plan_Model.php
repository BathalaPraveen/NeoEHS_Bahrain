<?php

namespace App\Models\Audit;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audit_Plan_Model extends Model
{
    use  HasFactory;
    protected $table = AUD_MAIN_FLOW;
    protected $primaryKey = 'audit_auto_id';
    protected $fillable = [
        'audit_id',
        'audit_com_id',
        'audit_loc_id',
        'audit_spec_loc_id',
        'audit_type',
        'scope',
        'criteria',
        'standards',
        'objective',
        'audit_reporter_id',
        'audit_reporter_type_id',
        'audit_reporter_desg_id',
        'audit_report_datetime',
        'nc_overall_cmd',
        'nc_overall_image_upload',
        'auditplan_status',
        'audit_app_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'auditplan_status' => '1',
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();
        // dd( $request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->department_id;
        $search = '';
        $userid = $user->id;
        $AuditPermission = AUDITPERM;

        $query = $this->select(
            AUD_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . MAS_AUD_TYP . ".audit_type_status = '0' THEN NULL ELSE " . MAS_AUD_TYP . ".audit_type END AS audit_type"),
        );
        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');
        $query = $query->leftJoin(MAS_AUD_TYP, AUD_MAIN_FLOW . '.audit_type', '=',  MAS_AUD_TYP . '.audit_id');
        $query = $query->leftJoin(AUD_PLAN, AUD_MAIN_FLOW . '.audit_auto_id', '=',  AUD_PLAN . '.audit_fk_id');
        $query = $query->distinct();
         // Permission-based filters

        if (in_array($user_type, $AuditPermission['view_supadmin'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_ad'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_assigner'])) {
            $query->where(AUD_PLAN . '.status', '1')
                  ->where(function($query) use ($userid) {
                      $query->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                            ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                  });
        }elseif (in_array($user_type, $AuditPermission['dept_head'])) {
            $query->where(AUD_PLAN . '.status', '1');
            $query->where(AUD_PLAN . '.audit_dept_id', $user_clid);
        }
        elseif (in_array($user_type, $AuditPermission['listadd'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        }
        elseif (in_array($user_type, $AuditPermission['approve'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
            $query->where(AUD_MAIN_FLOW . '.audit_app_status', '3');
        } elseif (in_array($user_type, $AuditPermission['approve_final'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
            $query->where(AUD_MAIN_FLOW . '.audit_app_status', '3');
        }

        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(AUD_MAIN_FLOW . '.audit_id', 'LIKE', '%' . $search . '%')
                     ->orWhere(COMP .'.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_AUD_TYP . '.audit_type', 'LIKE', '%' . $search . '%');
                    // Date search (SAFE)
                    try {
                        $date = \Carbon\Carbon::parse($search)->format('Y-m-d');

                        $query->orWhereDate(AUD_MAIN_FLOW . '.created_at', $date);

                    } catch (\Exception $e) {
                        // Ignore if not a date
                    }
            });
        }

        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($request->cont_unit));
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
            $startDate = Carbon::parse( $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_com_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_status') && ($request->dashboard_status !== null && $request->dashboard_status !== '')) {
            $query = $query->where(AUD_MAIN_FLOW . '.audit_app_status', $request->dashboard_status);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                AUD_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $countQuery = clone $query;
$org_total_counts = $countQuery->distinct(AUD_MAIN_FLOW.'.audit_auto_id')
                               ->count(AUD_MAIN_FLOW.'.audit_auto_id');

        $query->orderBy(AUD_MAIN_FLOW . '.audit_auto_id', 'DESC');
        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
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
 public function apilist()
    {
        $user = Auth::user();
        $query = $this->select(
            AUD_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . MAS_AUD_TYP . ".audit_type_status = '0' THEN NULL ELSE " . MAS_AUD_TYP . ".audit_type END AS audit_type"),
        );
        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');
        $query = $query->leftJoin(MAS_AUD_TYP, AUD_MAIN_FLOW . '.audit_type', '=',  MAS_AUD_TYP . '.audit_id');
        $query = $query->leftJoin(AUD_PLAN, AUD_MAIN_FLOW . '.audit_auto_id', '=',  AUD_PLAN . '.audit_fk_id');
        $query = $query->distinct();
        $query->orderBy(AUD_MAIN_FLOW . '.audit_auto_id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAuditPlanStatus($row->audit_app_status);
        }
        return [
            'status' => true,
            'message' => 'Audit List',
            'data' => $data
        ];

    }

    public function deleterecord($id)
    {
        $update_data = array(
            'auditplan_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('audit_auto_id', $id)->update($update_data);
    }

    public function planappstatus($audit_fk_id, $autormaindata)
    {
        $request = request();
        $all_approved = true;
        foreach ($autormaindata as $plan) {
            if ($plan->audit_plan_app_status != 3) {
                $all_approved = false;
                break;
            }
        }
        $approval_log = [
            'updated_by' => Auth::id()
        ];
        if ($all_approved) {
            $approval_log['audit_app_status'] = 2; // All approved
        }
        if ($request->has('reject') && $request->reject === "Reject") {
            $approval_log['audit_app_status'] = 3; // Rejected
        }
        return $this->where('audit_auto_id', $audit_fk_id)->update($approval_log);
    }


    public function store()
    {
        $request = request();
        $projNameThreeLetters = 'AUD-';
        $lastId = $this->max('audit_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueObsNumber = $projNameThreeLetters . $formattedId;

        $insert_array = array(
            'audit_id' => $uniqueObsNumber,
            'audit_reporter_id' => $request->obs_reporter_id,
            'audit_reporter_type_id' => $request->obs_reporter_role_id,
            'audit_reporter_desg_id' => $request->user_desgination_id,
            'audit_report_datetime' => DBdatetimeformat ($request->obs_report_datetime),
            'audit_com_id' => decryptId($request->cont_company),
            'audit_loc_id' => decryptId($request->cont_unit),
            'audit_spec_loc_id' => decryptId($request->cont_location),
            'audit_type' => decryptId($request->audit_type),
            'scope' => $request->scope,
            'objective' => $request->objective,
            'standards' => $request->standards,
            'criteria' => $request->criteria,
            'audit_app_status' => $request->action_type,
        );
        // dd($insert_array);
        $created = $this->create($insert_array);
        $data['audit_auto_id'] = $created->audit_auto_id;
        $data['audit_id'] = $created->audit_id;
        $data['audit_com_id'] = $created->audit_com_id;
        $data['audit_spec_loc_id'] = $created->audit_spec_loc_id;
        $data['audit_loc_id'] = $created->audit_loc_id;
        $data['audit_reporter_id'] = $created->audit_reporter_id;
        $data['audit_reporter_desg_id'] = $created->audit_reporter_desg_id;

        return $data;
    }



    public function audit_update($id)
    {
        $request = request();
        $update_array = array(
            'audit_reporter_id' => $request->obs_reporter_id,
            'audit_reporter_type_id' => $request->obs_reporter_role_id,
            'audit_reporter_desg_id' => $request->user_desgination_id,
            'audit_report_datetime' => DBdatetimeformat($request->obs_report_datetime),
            'audit_com_id' => decryptId($request->cont_company),
            'audit_loc_id' => decryptId($request->cont_unit),
            'audit_spec_loc_id' => decryptId($request->cont_location),
            'audit_type' => decryptId($request->audit_type),
            'scope' => $request->scope,
            'objective' => $request->objective,
            'standards' => $request->standards,
            'criteria' => $request->criteria,
            'audit_app_status' => $request->action_type,
        );

        $updated = $this->where('audit_auto_id', $id)->update($update_array);
        if ($updated) {
            $audit = $this->where('audit_auto_id', $id)->first(['audit_id']);
            return $audit ? $audit : null;
        }
        return null;
    }
    public function getplandata($id)
    {
        $auditope = $this->where([
            ['audit_auto_id', '=', $id],
        ])->first();
        return $auditope ;
    }


    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->department_id;
        $search = '';
        $userid = $user->id;
        $AuditPermission = AUDITPERM;
        $query = $this->select(
            AUD_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . MAS_AUD_TYP . ".audit_type_status = '0' THEN NULL ELSE " . MAS_AUD_TYP . ".audit_type END AS audit_type"),
            DB::raw("CASE WHEN " . AUD_PLAN_STAUS . ".status = '0' THEN NULL ELSE " . AUD_PLAN_STAUS . ".status_text END AS status_text")
            )
            ->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id')
            ->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id')
            ->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(MAS_AUD_TYP, AUD_MAIN_FLOW . '.audit_type', '=', MAS_AUD_TYP . '.audit_id')
            ->leftJoin(AUD_PLAN_STAUS, AUD_MAIN_FLOW . '.audit_app_status', '=', AUD_PLAN_STAUS . '.status_id')
            ->leftJoin(AUD_PLAN, AUD_MAIN_FLOW . '.audit_auto_id', '=',  AUD_PLAN . '.audit_fk_id');

            $query = $query->distinct();

        // Permission-based filters

        if (in_array($user_type, $AuditPermission['view_supadmin'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_ad'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_assigner'])) {
            $query->where(AUD_PLAN . '.status', '1')
                  ->where(function($query) use ($userid) {
                      $query->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                            ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                  });
        }elseif (in_array($user_type, $AuditPermission['dept_head'])) {
            $query->where(AUD_PLAN . '.status', '1');
            $query->where(AUD_PLAN . '.audit_dept_id', $user_clid);
        }
        elseif (in_array($user_type, $AuditPermission['listadd'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
        }
        elseif (in_array($user_type, $AuditPermission['approve'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
            $query->where(AUD_MAIN_FLOW . '.audit_app_status', '3');
        } elseif (in_array($user_type, $AuditPermission['approve_final'])) {
            $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
            $query->where(AUD_MAIN_FLOW . '.audit_app_status', '3');
        }
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(AUD_MAIN_FLOW . '.audit_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP .'.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_AUD_TYP . '.audit_type', 'LIKE', '%' . $search . '%');
                    // Date search (SAFE)
                    try {
                        $date = \Carbon\Carbon::parse($search)->format('Y-m-d');

                        $query->orWhereDate(AUD_MAIN_FLOW . '.created_at', $date);

                    } catch (\Exception $e) {
                        // Ignore if not a date
                    }
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($request->cont_unit));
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
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

       //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_com_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_status') && ($request->dashboard_status !== null && $request->dashboard_status !== '')) {
            $query = $query->where(AUD_MAIN_FLOW . '.audit_app_status', $request->dashboard_status);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                AUD_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
        $query->orderBy(AUD_MAIN_FLOW . '.audit_auto_id', 'DESC');

        return $query->get();
    }

//  public function audit_totalmonthwise()
//     {
//         $query = DB::table(AUD_MAIN_FLOW)
//             ->select(
//                 DB::raw('MONTH(created_at) as month'),
//                 DB::raw('COUNT(*) as total')
//             )
//             ->where('auditplan_status','!=', 0);
//         $form18Data = $query->groupBy('month')
//             ->orderBy('month')
//             ->get()
//             ->map(function ($item) {
//                 $item->month_name = Carbon::create()->month($item->month)->format('F');
//                 return $item;
//             });
//         $months = [
//             'January',
//             'February',
//             'March',
//             'April',
//             'May',
//             'June',
//             'July',
//             'August',
//             'September',
//             'October',
//             'November',
//             'December'
//         ];
//         $chartDataArray = [
//             'labels' => $months,
//             'mp_10_form_18' => []
//         ];
//         foreach ($months as $month) {
//             $match = $form18Data->firstWhere('month_name', $month);
//             $chartDataArray['mp_10_form_18'][] = $match ? (int)$match->total : 0;
//         }
//         return $chartDataArray;
//     }
  public static function getAuditPlanCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {

        $query = self::query();
        if (!empty($company_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

    $baseQuery = (clone $query)
        ->where(AUD_MAIN_FLOW . '.auditplan_status', 1);

    $AuditplanTotal = (clone $baseQuery)->count();
    $closingCount = (clone $baseQuery)
        ->where(AUD_MAIN_FLOW . '.audit_app_status', 2)
        ->count();
    $closingPercentage = $AuditplanTotal > 0
        ? round(($closingCount / $AuditplanTotal) * 100, 2)
        : 0;
    return [
        'audit_total' => $AuditplanTotal,
        'audit_closing_count' => $closingCount,
        'audit_closing_percentage' => $closingPercentage
    ];

    }

     public function getauditplanmonthwise( $company = null, $location = null,$unit = null,$start_date= null,$end_date= null) {
        $currentYear = Carbon::now()->year;

        $query = self::query()
            ->whereYear(AUD_MAIN_FLOW . '.created_at', $currentYear)
            ->where(AUD_MAIN_FLOW . '.auditplan_status', '!=', 0);

        if (!empty($company)) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location));
        }
        if (!empty($unit)) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
        return $query->select(
        DB::raw('MONTH(' . AUD_MAIN_FLOW . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . AUD_MAIN_FLOW . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . AUD_MAIN_FLOW . '.created_at)'))
        ->get();
    }
   public function getAuditPlanStatusCount($company = null, $location = null, $unit = null,$start_date= null,$end_date= null)
{
    $query = self::query()
        ->where(AUD_MAIN_FLOW . '.auditplan_status', 1);

    // Filters
    if (!empty($company)) {
        $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company));
    }

    if (!empty($location)) {
        $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location));
    }
// dd($start_date);
    if (!empty($unit)) {
        $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit));
    }
    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
    }

    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
    }
    $results = $query
        ->select(
            AUD_MAIN_FLOW . '.audit_app_status',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(AUD_MAIN_FLOW . '.audit_app_status')
        ->pluck('total', 'audit_app_status')
        ->toArray();

    return [
        [
            'status' => 'Drafted',
            'count'  => $results[0] ?? 0
        ],
        [
            'status' => 'Waiting for Approval',
            'count'  => $results[1] ?? 0
        ],
        [
            'status' => 'Approved',
            'count'  => $results[2] ?? 0
        ],
        [
            'status' => 'Rejected',
            'count'  => $results[3] ?? 0
        ]
    ];
}

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(AUD_MAIN_FLOW));
    }
}

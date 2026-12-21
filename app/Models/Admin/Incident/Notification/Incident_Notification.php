<?php

namespace App\Models\Admin\Incident\Notification;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;



class Incident_Notification extends Model
{
    use  HasFactory;
    protected $table = MAIN_INS_NOTIF;
    protected $primaryKey = 'incident_id';
    protected $fillable = [
        'incident_notify_id',
        'incident_report_id',
        'event_date',
        'event_time',
        'company_id',
        'location_id',
        'specific_location_id',
        'dept_id',
        'exact_location',
        'specific_location_other',
        'event_related_to_ids',
        'event_type_ids',
        'event_desc',
        'immediate_action_taken',
        'equipment_involved',
        'police',
        'police_case_no',
        'police_other_info',
        'hospital',
        'hospital_case_no',
        'hospital_other_info',
        'other',
        'other_case_no',
        'other_other_info',
        'event_reported_by',
        'event_report_name',
        'event_report_company',
        'event_report_designation',
        'event_report_activity_performed',
        'id_type',
        'ic_passport_no',
        'phone_no',
        'notify_status',
        'invest_enable',
        'status',
        'send_to_atar',
        'send_to_atar_from',
        'investigation_action',
        'not_required_reason',
        'lead_investigator_id',
        'prepared_by',
        'prepared_date',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'ins_app_status',
        'incident_type',
        'incident_type_selected_by',
        'incident_type_selected_at',
        'reviewer_status',
        'reviewer_id',
        'reviewer_remarks',
        'reviewed_at',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $userRoles  = array_map('intval', explode(',', $user_type));
        $user_clid = $user->department_id;
        $userid = $user->id;
        $IncidentPermission = INCPERM;
        $query = $this->select(
            MAIN_INS_NOTIF . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("(SELECT GROUP_CONCAT(CASE WHEN event_type_status = '0' THEN NULL ELSE event_type_name END SEPARATOR ', ')
                      FROM " . MAS_EVN_TYP . "
                      WHERE FIND_IN_SET(event_type_id, " . MAIN_INS_NOTIF . ".event_type_ids)) AS event_type_names")
        );
        $query = $query->leftJoin(COMP, MAIN_INS_NOTIF . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, MAIN_INS_NOTIF . '.location_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, MAIN_INS_NOTIF . '.specific_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, MAIN_INS_NOTIF . '.dept_id', '=', DEPT . '.id');


        // Permission-based filters

        if (!empty(array_intersect($userRoles, $IncidentPermission['view_supadmin']))) {

            $query->where(MAIN_INS_NOTIF . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_ad']))) {

            $query->where(MAIN_INS_NOTIF . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['dept_head']))) {

            $query->where(MAIN_INS_NOTIF . '.status', '1')
                ->where(MAIN_INS_NOTIF . '.dept_id', $user_clid);
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_assigner']))) {

            $query->where(MAIN_INS_NOTIF . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['listadd']))) {

            $query->where(MAIN_INS_NOTIF . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_filter']))) {

            $query->where(MAIN_INS_NOTIF . '.status', '1')
                ->where(function ($q) use ($userid) {
                    $q->where(MAIN_INS_NOTIF . '.event_reported_by', $userid);
                });
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['fix']))) {
            $query->where(MAIN_INS_NOTIF . '.status', '1')
                ->where(function ($q) use ($userid) {
                    $q->where(MAIN_INS_NOTIF . '.event_reported_by', $userid);
                });
        } else {
             $query->where(MAIN_INS_NOTIF . '.status', 1)
            ->where(function ($q) use ($userid) {
                $q->where(MAIN_INS_NOTIF . '.lead_investigator_id', $userid)
                    ->orWhere(MAIN_INS_NOTIF . '.created_by', $userid);
            });
        }

        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(MAIN_INS_NOTIF . '.incident_notify_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%');
            });
        }

        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(MAIN_INS_NOTIF . '.company_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(MAIN_INS_NOTIF . '.location_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(MAIN_INS_NOTIF . '.specific_location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(MAIN_INS_NOTIF . '.dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('event_type') && $request->event_type) {
            $decryptedId = decryptId($request->event_type);
            $query->whereRaw("FIND_IN_SET(?, " . MAIN_INS_NOTIF . ".event_type_ids)", [$decryptedId]);
        }
        if ($request->has('inc_app_status') && $request->inc_app_status) {

            $query->where(MAIN_INS_NOTIF . '.ins_app_status', decryptId($request->inc_app_status));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
        }


        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(MAIN_INS_NOTIF . '.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(MAIN_INS_NOTIF . '.location_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(MAIN_INS_NOTIF . '.specific_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where(MAIN_INS_NOTIF . '.dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(MAIN_INS_NOTIF . '.ins_app_status', $request->dashboard_status);
        }
        if ($request->has('inc_type') && $request->inc_type) {
            $query = $query->whereRaw("FIND_IN_SET(?, " . MAIN_INS_NOTIF . ".event_type_ids)", [$request->inc_type]);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth(MAIN_INS_NOTIF . '.created_at', $month);
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00

            $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
        }


        $org_total_counts = $query->count();

        $query->orderBy(MAIN_INS_NOTIF . '.incident_id', 'DESC');
        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
        }
        // \DB::enableQueryLog();

        $data = $query->get();

        // dd(\DB::getQueryLog());

        // dd( $data);
        foreach ($data as $row) {
            $row->status_text = getIncRepStatus($row->ins_app_status);
        }
        // dd($data);
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }


      public function apilist()
    {
        $query = $this->select(
            MAIN_INS_NOTIF . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("(SELECT GROUP_CONCAT(CASE WHEN event_type_status = '0' THEN NULL ELSE event_type_name END SEPARATOR ', ')
                      FROM " . MAS_EVN_TYP . "
                      WHERE FIND_IN_SET(event_type_id, " . MAIN_INS_NOTIF . ".event_type_ids)) AS event_type_names")
        );
        $query = $query->leftJoin(COMP, MAIN_INS_NOTIF . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, MAIN_INS_NOTIF . '.location_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, MAIN_INS_NOTIF . '.specific_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, MAIN_INS_NOTIF . '.dept_id', '=', DEPT . '.id');
        $query->orderBy(MAIN_INS_NOTIF . '.incident_id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getIncRepStatus($row->ins_app_status);
        }
        return [
            'status' => true,
            'message' => 'Incident List',
            'data' => $data
        ];
    }


    public function incident_totalmonthwise(
        $company = null,
        $location = null,
        $unit = null,
        $department = null,
        $start_date = null,
        $end_date = null
    ) {
        $currentYear = Carbon::now()->year;

        $query = self::query()
            ->whereYear(MAIN_INS_NOTIF . '.created_at', $currentYear)
            ->where(MAIN_INS_NOTIF . '.ins_app_status', '!=', 0);

        if (!empty($company)) {
            $query->where(MAIN_INS_NOTIF . '.company_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(MAIN_INS_NOTIF . '.specific_location_id', decryptId($location));
        }

        if (!empty($unit)) {
            $query->where(MAIN_INS_NOTIF . '.location_id', decryptId($unit));
        }

        if (!empty($department)) {
            $query->where(MAIN_INS_NOTIF . '.dept_id', decryptId($department));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
        }
        // \DB::enableQueryLog();

        return $query->select(
            DB::raw('MONTH(' . MAIN_INS_NOTIF . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . MAIN_INS_NOTIF . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . MAIN_INS_NOTIF . '.created_at)'))
            ->get();
    }

    public static function getIncidentCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {

        $request = request();
        // dd($request);
        $query = self::query();


        if ($company_id) {
            $decryptedId = decryptId($company_id);
            $query->where(MAIN_INS_NOTIF . '.company_id', $decryptedId);
        }

        if ($location_id) {
            $decryptedId = decryptId($location_id);
            $query->where(MAIN_INS_NOTIF . '.specific_location_id', $decryptedId);
        }

        if ($unit_id) {
            $decryptedId = decryptId($unit_id);
            $query->where(MAIN_INS_NOTIF . '.location_id', $decryptedId);
        }

        if ($department_id) {
            $decryptedId = decryptId($department_id);
            $query->where(MAIN_INS_NOTIF . '.dept_id', $decryptedId);
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
        }

        $baseQuery = (clone $query)
            ->where(MAIN_INS_NOTIF . '.status', 1);

        $IncidentTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->where(MAIN_INS_NOTIF . '.ins_app_status', 12)
            ->count();
        $closingPercentage = $IncidentTotal > 0
            ? round(($closingCount / $IncidentTotal) * 100, 2)
            : 0;


        return [
            'Incident_total' => $query->clone()->where('status', 1)->count(),
            'Incident_closing_count' => $closingCount,
            'Incident_closing_percentage' => $closingPercentage
        ];
    }

    public function getIncidentByMonthAndStatus($company = null, $location = null, $unit = null, $department = null, $start_date = null, $end_date = null)
    {
        $query = $this->newQuery()
            ->select(
                DB::raw('MONTH(created_at) as month'),
                'ins_app_status',
                DB::raw('COUNT(*) as count')
            )
            ->where(MAIN_INS_NOTIF . '.status', 1)
            ->whereNotNull('ins_app_status');
        if ($company) {
            $query->where(MAIN_INS_NOTIF . '.company_id', decryptId($company));
        }


        if ($location) {
            $query->where(MAIN_INS_NOTIF . '.specific_location_id', decryptId($location));
        }

        if ($unit) {
            $query->where(MAIN_INS_NOTIF . '.location_id', decryptId($unit));
        }

        if ($department) {
            $query->where(MAIN_INS_NOTIF . '.dept_id', decryptId($department));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
        }

        return $query
            ->groupBy(DB::raw('MONTH(created_at)'), 'ins_app_status')
            ->get();
    }


    public function getIncidentByMonthAndEvent($company = null, $location = null, $unit = null, $department = null, $start_date = null, $end_date = null)
    {
        $query = DB::table(MAIN_INS_NOTIF . ' as notif')
            ->select(
                DB::raw('MONTH(notif.created_at) as month'),
                DB::raw('mas.event_type_name as label'),
                DB::raw('mas.event_type_id as event_type_id'),
                DB::raw('COUNT(*) as count')
            )
            ->leftJoin(MAS_EVN_TYP . ' as mas', function ($join) {
                $join->on(DB::raw("FIND_IN_SET(mas.event_type_id, notif.event_type_ids)"), '!=', DB::raw('0'));
            })
            ->where('notif.trash', 'NO')
            ->where('notif.status', 1)
            ->where('notif.ins_app_status', '!=', 0);

        // 🔹 Filters
        if ($company) {
            $query->where('notif.company_id', decryptId($company));
        }

        if ($location) {
            $query->where('notif.specific_location_id', decryptId($location));
        }

        if ($unit) {
            $query->where('notif.location_id', decryptId($unit));
        }

        if ($department) {
            $query->where('notif.dept_id', decryptId($department));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('notif.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('notif.created_at', '<=', $endDate);
        }

        // 🔹 Group & Order & Fetch
        return $query
            ->groupBy(
                DB::raw('MONTH(notif.created_at)'),
                'mas.event_type_name',
                'mas.event_type_id'
            )
            ->orderBy(DB::raw('MONTH(notif.created_at)'))
            ->get()
            ->map(function ($item) {
                $item->month_name = Carbon::create()->month($item->month)->format('F');
                return $item;
            });
    }




    public function exportdata()
    {
        $request = request();
        // dd($request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->department_id;
        $userid = $user->id;
        $IncidentPermission = INCPERM;
        $query = $this->select(
            MAIN_INS_NOTIF . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("(SELECT GROUP_CONCAT(CASE WHEN event_type_status = '0' THEN NULL ELSE event_type_name END SEPARATOR ', ')
                      FROM " . MAS_EVN_TYP . "
                      WHERE FIND_IN_SET(event_type_id, " . MAIN_INS_NOTIF . ".event_type_ids)) AS event_type_names"),
            DB::raw("CASE WHEN " . INS_NOTIF_STA . ".status = '0' THEN NULL ELSE " . INS_NOTIF_STA . ".inc_form_status_name END AS inc_form_status_name")
        );
        $query = $query->leftJoin(COMP, MAIN_INS_NOTIF . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, MAIN_INS_NOTIF . '.location_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, MAIN_INS_NOTIF . '.specific_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, MAIN_INS_NOTIF . '.dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(INS_NOTIF_STA, MAIN_INS_NOTIF . '.ins_app_status', '=', INS_NOTIF_STA . '.inc_notify_status_id');
        if (!empty($request->search)) {
            $search = is_array($request->search) ? ($request->search['value'] ?? '') : $request->search;
            if (!empty($search)) {
                $query->where(function ($query) use ($search) {
                    $query->orWhere(MAIN_INS_NOTIF . '.incident_notify_id', 'LIKE', '%' . $search . '%')
                        ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%');
                });
            }
        }
        // Permission-based filters
        $userRoles = getUserRoleId($user->id);

        if (!empty(array_intersect($userRoles, $IncidentPermission['view_supadmin']))) {
            $query->where(MAIN_INS_NOTIF . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_ad']))) {
            $query->where(MAIN_INS_NOTIF . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['dept_head']))) {
            $query->where(MAIN_INS_NOTIF . '.status', '1');
            $query->where(MAIN_INS_NOTIF . '.dept_id', $user_clid);
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_assigner']))) {
            $query->where(MAIN_INS_NOTIF . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['listadd']))) {
            $query->where(MAIN_INS_NOTIF . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_filter']))) {
            $query->where(MAIN_INS_NOTIF . '.status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(MAIN_INS_NOTIF . '.event_reported_by', $userid);
                });
        } else {
            $query->where(MAIN_INS_NOTIF . '.status', '1')
                ->where(function ($q) use ($userid) {
                    $q->where(MAIN_INS_NOTIF . '.lead_investigator_id', $userid)
                        ->orWhere(MAIN_INS_NOTIF . '.created_by', $userid);
                });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(MAIN_INS_NOTIF . '.company_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(MAIN_INS_NOTIF . '.location_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(MAIN_INS_NOTIF . '.specific_location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(MAIN_INS_NOTIF . '.dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('event_type') && $request->event_type) {
            $decryptedId = decryptId($request->event_type);
            $query->whereRaw("FIND_IN_SET(?, " . MAIN_INS_NOTIF . ".event_type_ids)", [$decryptedId]);
        }
        if ($request->has('inc_app_status') && ($request->inc_app_status)) {
            $query->where(MAIN_INS_NOTIF . '.ins_app_status', decryptId($request->inc_app_status));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
        }
        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(MAIN_INS_NOTIF . '.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(MAIN_INS_NOTIF . '.location_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(MAIN_INS_NOTIF . '.specific_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where(MAIN_INS_NOTIF . '.dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(MAIN_INS_NOTIF . '.ins_app_status', $request->dashboard_status);
        }
        if ($request->has('inc_type') && $request->inc_type) {
            $query = $query->whereRaw("FIND_IN_SET(?, " . MAIN_INS_NOTIF . ".event_type_ids)", [$request->inc_type]);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth(MAIN_INS_NOTIF . '.created_at', $month);
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00

            $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
        }

        $query->orderBy(MAIN_INS_NOTIF . '.incident_id', 'DESC');

        return $query->get();
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('incident_id', $id)->update($update_data);
    }



    public function store(Request $request)
    {
        $user = Auth::user();
        $prefix = 'NOI-' . date('Y');
        $notifyId = $this->generateUniqueNotifyId($prefix);
        $data = array(
            'incident_notify_id' => $notifyId,
            'event_date' => $request->filled('eventDate') ? date('Y-m-d', strtotime($request->eventDate)) : '0000-00-00',
            'event_time' => $request->eventTime,
            'company_id' => decryptId($request->cont_company),
            'location_id' => decryptId($request->cont_unit),
            'specific_location_id' => decryptId($request->cont_location),
            'dept_id' => decryptId($request->cont_dept),
            'event_related_to_ids' => is_array($request->eventRelatedTo) ? implode(',', $request->eventRelatedTo) : null,
            'event_type_ids' => is_array($request->eventType) ? implode(',', $request->eventType) : null,
            'event_desc' => $request->description,
            'immediate_action_taken' => $request->immediateAction,
            'equipment_involved' => $request->equipmentInvolved,
            'police' => $request->police_check ?? 'N',
            'police_case_no' => $request->police_caseno,
            'police_other_info' => $request->police_otherinifo,
            'hospital' => $request->hospital_check ?? 'N',
            'hospital_case_no' => $request->hospital_caseno,
            'hospital_other_info' => $request->hospital_otherinifo,
            'other' => $request->other_check ?? 'N',
            'other_case_no' => $request->other_caseno,
            'other_other_info' => $request->other_otherinifo,
            'event_reported_by' => $request->obs_reporter_id,
            'event_report_name' => $request->obs_reporter,
            'event_report_designation' => $user->designation_id,
            'ic_passport_no' => $request->reported_icpassno,
            'phone_no' => $request->reported_phoneno,
            'notify_status' => 'Y',
            'status' => '1',
            'prepared_date' => !empty($request->obs_report_datetime) ? DBdatetimeformat($request->obs_report_datetime) : now(),
            'prepared_by' => $request->obs_reporter_id,
            'exact_location' => $request->exactlocation,
            'created_by' => Auth::id(),
        );
        return $this->create($data);
    }
    public function ins_rep_update(Request $request)
    {
        $incident_id = $request->incident_id;
        $user = Auth::user();
        $data = array(
            'event_date' => $request->filled('eventDate') ? date('Y-m-d', strtotime($request->eventDate)) : '0000-00-00',
            'event_time' => $request->eventTime,
            'company_id' => decryptId($request->cont_company),
            'location_id' => decryptId($request->cont_unit),
            'specific_location_id' => decryptId($request->cont_location),
            'dept_id' => decryptId($request->cont_dept),
            'event_related_to_ids' => is_array($request->eventRelatedTo) ? implode(',', $request->eventRelatedTo) : null,
            'event_type_ids' => is_array($request->eventType) ? implode(',', $request->eventType) : null,
            'event_desc' => $request->description,
            'immediate_action_taken' => $request->immediateAction,
            'equipment_involved' => $request->equipmentInvolved,
            'police' => $request->police_check ?? 'N',
            'police_case_no' => $request->police_caseno,
            'police_other_info' => $request->police_otherinifo,
            'hospital' => $request->hospital_check ?? 'N',
            'hospital_case_no' => $request->hospital_caseno,
            'hospital_other_info' => $request->hospital_otherinifo,
            'other' => $request->other_check ?? 'N',
            'other_case_no' => $request->other_caseno,
            'other_other_info' => $request->other_otherinifo,
            'event_reported_by' => $request->obs_reporter_id,
            'event_report_name' => $request->obs_reporter,
            'event_report_designation' => $user->designation_id,
            'ic_passport_no' => $request->reported_icpassno,
            'phone_no' => $request->reported_phoneno,
            'notify_status' => 'Y',
            'status' => '1',
            'prepared_date' => !empty($request->obs_report_datetime) ? DBdatetimeformat($request->obs_report_datetime) : now(),
            'prepared_by' => $request->obs_reporter_id,
            'exact_location' => $request->exactlocation,
            'updated_by' => Auth::id(),
        );
        $existing = $this->where('incident_id', $incident_id)->first();
        if ($existing && (int) $existing->ins_app_status === 15 && $request->action_type != 0) {
            $data['ins_app_status'] = '1';
            $data['incident_type'] = null;
            $data['incident_type_selected_by'] = null;
            $data['incident_type_selected_at'] = null;
            $data['reviewer_status'] = null;
            $data['reviewer_id'] = null;
            $data['reviewer_remarks'] = null;
            $data['reviewed_at'] = null;
        }
        $this->where('incident_id', $incident_id)->update($data);
        $incident = $this->where('incident_id', $incident_id)->first();
        return [
            'record' => $incident,
            'incId' => $incident->incident_id,
            'incident_notify_id' => $incident->incident_notify_id
        ];
    }
    private function generateUniqueNotifyId($prefix)
    {
        $latest = $this->where('incident_notify_id', 'like', "$prefix%")
            ->orderBy('incident_id', 'desc')
            ->value('incident_notify_id');
        if ($latest) {
            $lastNumber = (int) substr($latest, strlen($prefix));
            return $prefix . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }

        return $prefix . '0001';
    }


    public function reqstatus_update(Request $request)
    {
        $incident_id = $request->acc_prim_id;
        $data = array(
            'lead_investigator_id' => $request->lead_personDatas,
            'ins_app_status' => '4',
            'updated_by' => Auth::id(),
        );
        return $this->where('incident_id', $incident_id)->update($data);
    }
    public function notreqstatus_update(Request $request)
    {
        $incident_id = $request->acc_prim_id;
        $data = array(
            'not_required_reason' => $request->noninvestigation_des,
            'ins_app_status' => '3',
            'updated_by' => Auth::id(),
        );
        $existing = $this->where('incident_id', $incident_id)->first();
        if ($existing && (int) $existing->ins_app_status === 15 && $request->action_type != 0) {
            $data['ins_app_status'] = '1';
            $data['incident_type'] = null;
            $data['incident_type_selected_by'] = null;
            $data['incident_type_selected_at'] = null;
            $data['reviewer_status'] = null;
            $data['reviewer_id'] = null;
            $data['reviewer_remarks'] = null;
            $data['reviewed_at'] = null;
        }
        $this->where('incident_id', $incident_id)->update($data);
    }
    public function getinvdetails($id)
    {
        $data = $this->where('status', 1)
            ->where('incident_id', $id)
            ->get();
        return $data;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MAIN_INS_NOTIF));
    }
}

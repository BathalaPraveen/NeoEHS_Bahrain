<?php

namespace App\Models\Ptw\Permit;

use Exception;
use App\Scopes\TrashScope;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ptw_Night_Permit_Modal extends Model
{
    use  HasFactory;
    protected $table = PTW_NIGHT_FLOW_SEE;
    protected $primaryKey = 'id';
    protected $fillable = [
        'ptw_unique_id',
        'ptw_unique_id_new',

        'ptw_reporter_type_id',
        'ptw_reporter_id',
        'ptw_reporter_desg_id',

        'ptw_comp_id',
        'ptw_country_id',
        'ptw_loc_id',
        'ptw_unit_id',
        'ptw_dept_id',
        'ptw_area_id',
        'ptw_project_id',

        'ptw_report_datetime',
        'submit_datetime',
        'ptw_date',

        'ptw_exact_location',
        'ptw_shift',
        'ptw_valid_from',
        'ptw_valid_to',

        'ptw_hsse_es_id',
        'ptw_hsse_es_type_id',
        'ptw_hsse_es_appr_rej_desc',

        'ptw_review_datetime',
        'ptw_approve_datetime',

        'ptw_hsse_id',
        'ptw_hsse_type_id',
        'ptw_hsse_appr_rej_desc',

        'ptw_hsse_fin_id',
        'ptw_hsse_fin_type_id',
        'ptw_hsse_fin_appr_rej_desc',

        'device_type',
        'ptw_location_status',
        'ptw_hira',

        'ptw_desc',
        'ptw_approved_by',

        'ptw_safety_sup_id',
        'ptw_electrician_id',
        'project_eng_id',

        'ptw_sufficient_lighting',
        'ptw_area_cleaned',
        'ptw_emergency_vehicle',
        'ptw_vehicle_number',
        'ptw_driver_contact',

        'ptw_app_status',
        'is_auto_closed',

        'ptw_status',
        'trash',

        'created_by',
        'updated_by',
        'is_closed',
    ];




    protected $attributes = [
        'ptw_status' => '1',
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();
        $user = Auth::user();
        $userid     = $user->id;
        $user_type  = $user->role;
        $user_unit = $user->unit_id;
        $user_proj  = $user->project_id;
        $permission = INCPERM;
        $PTW_STATUS = PTW_STATUS;

        $query = DB::table(PTW_NIGHT_FLOW_SEE . ' as h')
            ->select(
                'h.id',
                'h.ptw_unique_id',
                'h.ptw_app_status',
                'h.ptw_reporter_id',
                'h.ptw_report_datetime',
                'h.ptw_review_datetime',
                'h.ptw_approve_datetime',
                DB::raw("CASE WHEN comp.status='0' THEN NULL ELSE comp.company_name END AS company_name"),
                DB::raw("CASE WHEN loc.status='0' THEN NULL ELSE loc.location_name END AS location_name"),
                DB::raw("CASE WHEN unt.status='0' THEN NULL ELSE unt.unit_name END AS unit_name"),
                DB::raw("CASE WHEN dept.status='0' THEN NULL ELSE dept.department_name END AS department_name"),
                DB::raw("CASE WHEN proj.status='0' THEN NULL ELSE proj.project_name END AS project_name"),
                DB::raw("CASE WHEN emp_apply.status='0' THEN NULL ELSE emp_apply.emp_name END AS applied_by"),
                DB::raw("CASE WHEN emp_review.status='0' THEN NULL ELSE emp_review.emp_name END AS reviewed_by"),
                DB::raw("CASE WHEN emp_approve.status='0' THEN NULL ELSE emp_approve.emp_name END AS approved_by")
            )
            ->leftJoin(COMP . ' as comp', 'comp.id', '=', 'h.ptw_comp_id')
            ->leftJoin(LOC  . ' as loc',  'loc.id',  '=', 'h.ptw_loc_id')
            ->leftJoin(UNT  . ' as unt',  'unt.id',  '=', 'h.ptw_unit_id')
            ->leftJoin(DEPT . ' as dept', 'dept.id', '=', 'h.ptw_dept_id')
            ->leftJoin(PRO  . ' as proj', 'proj.id', '=', 'h.ptw_project_id')
            ->leftJoin(MAS_EMP . ' as emp_apply',  'emp_apply.user_id',  '=', 'h.ptw_reporter_id')
            ->leftJoin(MAS_EMP . ' as emp_review', 'emp_review.user_id', '=', 'h.ptw_hsse_es_id')
            ->leftJoin(MAS_EMP . ' as emp_approve', 'emp_approve.user_id', '=', 'h.ptw_hsse_id')
            ->where('h.ptw_status', '1')
            ->where('h.trash', 'NO');

        //ROLE BASED FILTERS

        if (
            in_array($user_type, $permission['view_supadmin']) ||
            in_array($user_type, $permission['view_ad'])
        ) {

            $query->where(function ($q) use ($userid) {
                $q->where('h.ptw_app_status', '!=', 0)
                    ->orWhere('h.ptw_reporter_id', $userid);
            });
        } elseif (in_array($user_type, $permission['reviewer'])) {
            $query->where('h.ptw_unit_id', $user_unit);
        } elseif (in_array($user_type, $permission['approve'])) {
            $query->where('h.ptw_unit_id', $user_unit);
        } else {
            $query->where('h.ptw_reporter_id', $userid);
        }

        //SEARCH (DATATABLE)

        if (!empty($request->search['value'])) {
            $search = $request->search['value'];

            $query->where(function ($q) use ($search) {
                $q->where('h.ptw_unique_id', 'LIKE', "%$search%")
                    ->orWhere('comp.company_name', 'LIKE', "%$search%")
                    ->orWhere('loc.location_name', 'LIKE', "%$search%")
                    ->orWhere('unt.unit_name', 'LIKE', "%$search%")
                    ->orWhere('dept.department_name', 'LIKE', "%$search%")
                    ->orWhere('proj.project_name', 'LIKE', "%$search%")
                    ->orWhere('emp_apply.emp_name', 'LIKE', "%$search%");
            });
        }

        //FILTERS

        if (!empty($request->cont_company)) {
            $query->where('h.ptw_comp_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where('h.ptw_unit_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where('h.ptw_loc_id', decryptId($request->cont_location));
        }

        if (!empty($request->cont_dept)) {
            $query->where('h.ptw_dept_id', decryptId($request->cont_dept));
        }

        if ($request->project_id) {
            $query->where('h.ptw_project_id', decryptId($request->project_id));
        }

        if ($request->ptw_status !== null && $request->ptw_status !== '') {
            $query->where('h.ptw_app_status', $request->ptw_status);
        }

        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where('h.ptw_report_datetime', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where('h.ptw_report_datetime', '<=', $endDate);
        }

        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where('h.ptw_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where('h.ptw_unit_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where('h.ptw_loc_id', decryptId($request->dashboard_loc));
        }

        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where('h.ptw_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth('h.created_at', $month);
        }
        if ($request->dashboard_app_status || $request->dashboard_app_status == '0') {
            $query->where('h.ptw_app_status', $request->dashboard_app_status);
        }

        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00

            $query->where('h.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where('h.created_at', '<=', $endDate);
        }


        $totalRecords = $query->count();
        $query->orderBy('h.id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)
                ->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->ptw_status = $PTW_STATUS[$row->ptw_app_status] ?? '';
        }
        return [
            'data'           => $data,
            'total_records'  => $totalRecords,
            'filter_records' => $totalRecords,
        ];
    }

    public function apilist()
    {
        $request = request();

        $user = Auth::guard('api')->user();

        $userid     = $user->id;
        $user_type  = $user->role;
        $user_unit  = $user->unit_id;

        $permission = INCPERM;

        $PTW_STATUS = PTW_STATUS;

        $query = DB::table(PTW_NIGHT_FLOW_SEE . ' as h')

            ->select(

                'h.id',
                'h.ptw_unique_id',
                'h.ptw_date',
                'h.ptw_report_datetime',
                'h.ptw_review_datetime',
                'h.ptw_approve_datetime',
                'h.ptw_reporter_id',
                'h.ptw_app_status',
                'h.ptw_status',
                'h.ptw_exact_location',
                'h.ptw_valid_from',
                'h.ptw_valid_to',

                DB::raw("
                CASE WHEN comp.status='0'
                THEN NULL
                ELSE comp.company_name
                END AS company_name
            "),

                DB::raw("
                CASE WHEN loc.status='0'
                THEN NULL
                ELSE loc.location_name
                END AS location_name
            "),

                DB::raw("
                CASE WHEN unt.status='0'
                THEN NULL
                ELSE unt.unit_name
                END AS unit_name
            "),

                DB::raw("
                CASE WHEN dept.status='0'
                THEN NULL
                ELSE dept.department_name
                END AS department_name
            "),

                DB::raw("
                CASE WHEN proj.status='0'
                THEN NULL
                ELSE proj.project_name
                END AS project_name
            "),

                DB::raw("
                CASE WHEN emp_apply.status='0'
                THEN NULL
                ELSE emp_apply.emp_name
                END AS applied_by
            "),

                DB::raw("
                CASE WHEN emp_review.status='0'
                THEN NULL
                ELSE emp_review.emp_name
                END AS reviewed_by
            "),

                DB::raw("
                CASE WHEN emp_approve.status='0'
                THEN NULL
                ELSE emp_approve.emp_name
                END AS approved_by
            ")
            );

        $query->leftJoin(
            COMP . ' as comp',
            'comp.id',
            '=',
            'h.ptw_comp_id'
        );

        $query->leftJoin(
            LOC . ' as loc',
            'loc.id',
            '=',
            'h.ptw_loc_id'
        );

        $query->leftJoin(
            UNT . ' as unt',
            'unt.id',
            '=',
            'h.ptw_unit_id'
        );

        $query->leftJoin(
            DEPT . ' as dept',
            'dept.id',
            '=',
            'h.ptw_dept_id'
        );

        $query->leftJoin(
            PRO . ' as proj',
            'proj.id',
            '=',
            'h.ptw_project_id'
        );

        $query->leftJoin(
            MAS_EMP . ' as emp_apply',
            'emp_apply.user_id',
            '=',
            'h.ptw_reporter_id'
        );

        $query->leftJoin(
            MAS_EMP . ' as emp_review',
            'emp_review.user_id',
            '=',
            'h.ptw_hsse_es_id'
        );

        $query->leftJoin(
            MAS_EMP . ' as emp_approve',
            'emp_approve.user_id',
            '=',
            'h.ptw_hsse_id'
        );

        $query->where('h.ptw_status', '1');

        $query->where('h.trash', 'NO');

        if (
            in_array($user_type, $permission['view_supadmin']) ||
            in_array($user_type, $permission['view_ad'])
        ) {

            $query->where(function ($q) use ($userid) {

                $q->where('h.ptw_app_status', '!=', 0)
                    ->orWhere('h.ptw_reporter_id', $userid);
            });
        } elseif (in_array($user_type, $permission['reviewer'])) {

            $query->where('h.ptw_unit_id', $user_unit);
        } elseif (in_array($user_type, $permission['approve'])) {

            $query->where('h.ptw_unit_id', $user_unit);
        } else {

            $query->where('h.ptw_reporter_id', $userid);
        }

        if (!empty($request->cont_company)) {

            $query->where(
                'h.ptw_comp_id',
                $request->cont_company
            );
        }

        if (!empty($request->cont_unit)) {

            $query->where(
                'h.ptw_unit_id',
                $request->cont_unit
            );
        }

        if (!empty($request->cont_location)) {

            $query->where(
                'h.ptw_loc_id',
                $request->cont_location
            );
        }

        if (!empty($request->cont_dept)) {

            $query->where(
                'h.ptw_dept_id',
                $request->cont_dept
            );
        }

        if (!empty($request->project_id)) {

            $query->where(
                'h.ptw_project_id',
                $request->project_id
            );
        }

        if ($request->ptw_status !== null && $request->ptw_status !== '') {

            $query->where(
                'h.ptw_app_status',
                $request->ptw_status
            );
        }

        if ($request->has('start_date') && !empty($request->start_date)) {

            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(
                'h.ptw_report_datetime',
                '>=',
                $startDate
            );
        }

        if ($request->has('end_date') && !empty($request->end_date)) {

            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(
                'h.ptw_report_datetime',
                '<=',
                $endDate
            );
        }

        $query->orderBy('h.id', 'DESC');

        $data = $query->get();

        foreach ($data as $row) {

            $row->ptw_status_name =
                $PTW_STATUS[$row->ptw_app_status] ?? '';
        }

        return [

            'status' => true,

            'message' => 'Night Permit List',

            'data' => $data
        ];
    }
    public function store()
    {
        $request = request();
        $user = Auth::user();
        $ptw_app_status = $request->action_type == 1 ? 1 : 0;

        $hiraIds = $request->input('ptw_hira', []);
        $decryptedIds = array_map(
            fn($id) => decryptId($id),
            (array) $hiraIds
        );

        $hiraValue = !empty($decryptedIds) ? implode(',', $decryptedIds) : null;

        $approvedBy = $request->approved_by;
        $approvedByValue = is_array($approvedBy) ? implode(',', $approvedBy) : null;

        $insert_array = [

            'ptw_reporter_type_id' => $user->user_type,
            'ptw_reporter_id'      => $request->user_id,
            'ptw_reporter_desg_id' => $request->designation_id,

            'ptw_comp_id'    => decryptId($request->cont_company),
            'ptw_loc_id' => decryptId($request->cont_location),
            'ptw_unit_id'  => decryptId($request->cont_unit),
            'ptw_dept_id'     => decryptId($request->cont_dept),

            'ptw_project_id' => decryptId($request->project_id),
            'ptw_hira'       => $hiraValue,

            'ptw_exact_location' => $request->specific_area,
            'ptw_shift'          => $request->shift,
            'ptw_valid_from'     => $request->fromtime,
            'ptw_valid_to'       => $request->totime,
            'ptw_desc'           => $request->permit_desc,
            'ptw_approved_by'    => $approvedByValue,

            'ptw_report_datetime' => date('Y-m-d H:i:s'),
            'submit_datetime'     => $ptw_app_status == 1 ? date('Y-m-d H:i:s') : null,
            'ptw_date'            => DBdatetimeformat($request->ptw_date),
            'ptw_app_status'      => $ptw_app_status,

            'ptw_safety_sup_id'      => decryptId($request->safety_sup_id),
            'ptw_electrician_id'      => decryptId($request->electrician_id),
            'project_eng_id'      => decryptId($request->project_eng_id),
            'ptw_sufficient_lighting'      => $request->sufficient_lighting,
            'ptw_area_cleaned'      => $request->area_cleaned,
            'ptw_emergency_vehicle'      => $request->emergency_vehicle,
            'ptw_vehicle_number'      => $request->vehicle_number,
            'ptw_driver_contact'      => $request->driver_contact,

            'device_type' => 0,
            'created_by'            => Auth::id(),
        ];
        $prefix = 'EHS/NWP/';

        $insert_array['ptw_unique_id'] =
            $this->getUniquePtwNumber($prefix, PTW_NIGHT_FLOW_SEE);

        if ($ptw_app_status == 1) {
            $insert_array['ptw_unique_id_new'] =
                $this->getUniquePtwNumberNew($prefix, PTW_NIGHT_FLOW_SEE);
        }
        $ptw = $this->create($insert_array);
        $storedId = $ptw->id;
        return $storedId;
    }

    public function ptw_night_update(int $ptw_id)
    {
        $request = request();
        $user = Auth::user();

        $ptw_app_status = $request->action_type == 1 ? 1 : 0;

        $hiraIds = $request->input('ptw_hira', []);
        $decryptedIds = array_map(
            fn($id) => decryptId($id),
            (array) $hiraIds
        );

        $hiraValue = !empty($decryptedIds) ? implode(',', $decryptedIds) : null;

        $approvedByValue = is_array($request->approved_by)
            ? implode(',', $request->approved_by)
            : null;

        $updateData = [
            'ptw_comp_id'    => decryptId($request->cont_company),
            'ptw_loc_id'     => decryptId($request->cont_location),
            'ptw_unit_id'    => decryptId($request->cont_unit),
            'ptw_dept_id'    => decryptId($request->cont_dept),
            'ptw_project_id' => decryptId($request->project_id),
            'ptw_hira'       => $hiraValue,

            'ptw_exact_location' => $request->specific_area,
            'ptw_shift'          => $request->shift,
            'ptw_valid_from'     => $request->fromtime,
            'ptw_valid_to'       => $request->totime,
            'ptw_desc'           => $request->permit_desc,
            'ptw_approved_by'    => $approvedByValue,
            'ptw_date'           => DBdatetimeformat($request->ptw_date),

            'ptw_safety_sup_id'      => decryptId($request->safety_sup_id),
            'ptw_electrician_id'      => decryptId($request->electrician_id),
            'project_eng_id'      => decryptId($request->project_eng_id),
            'ptw_sufficient_lighting'      => $request->sufficient_lighting,
            'ptw_area_cleaned'      => $request->area_cleaned,
            'ptw_emergency_vehicle'      => $request->emergency_vehicle,
            'ptw_vehicle_number'      => $request->vehicle_number,
            'ptw_driver_contact'      => $request->driver_contact,

            'ptw_app_status'     => $ptw_app_status,

            'updated_by' => Auth::id(),
        ];
        // dd($updateData);

        $this->where('id', $ptw_id)->update($updateData);

        return $ptw_id;
    }

    public function getUniquePtwNumber(string $prefix, string $table): string
    {
        $maxId = DB::table($table)->max('id');

        $nextId = ($maxId ?? 0) + 1;

        $returnId = str_pad($nextId, 4, '0', STR_PAD_LEFT);

        return $prefix . $returnId;
    }

    public function getUniquePtwNumberNew(string $prefix, string $table): string
    {
        $lastRecord = DB::table($table)
            ->select('ptw_unique_id_new')
            ->where('ptw_app_status', '!=', 0)
            ->orderBy('submit_datetime', 'desc')
            ->first();

        if ($lastRecord && !empty($lastRecord->ptw_unique_id_new)) {

            // Get number after last "/"
            $lastNumber = (int) substr(
                $lastRecord->ptw_unique_id_new,
                strrpos($lastRecord->ptw_unique_id_new, '/') + 1
            );

            $nextId = $lastNumber + 1;
        } else {
            // No submitted record yet
            $nextId = 1;
        }

        $returnId = str_pad($nextId, 4, '0', STR_PAD_LEFT);

        return $prefix . $returnId;
    }

    public function exportdata()
    {
        try {
            $request = request();
            $user = Auth::user();
            $userid     = $user->id;
            $user_type  = $user->role;
            $user_unit = $user->unit_id;
            $user_proj  = $user->project_id;
            $permission = INCPERM;
            $PTW_STATUS = PTW_STATUS;

            $query = DB::table(PTW_NIGHT_FLOW_SEE . ' as h')
                ->select(
                    'h.id',
                    'h.ptw_unique_id',
                    'h.ptw_app_status',
                    'h.ptw_reporter_id',
                    'h.ptw_report_datetime',
                    'h.ptw_review_datetime',
                    'h.ptw_approve_datetime',
                    DB::raw("CASE WHEN comp.status='0' THEN NULL ELSE comp.company_name END AS company_name"),
                    DB::raw("CASE WHEN loc.status='0' THEN NULL ELSE loc.location_name END AS location_name"),
                    DB::raw("CASE WHEN unt.status='0' THEN NULL ELSE unt.unit_name END AS unit_name"),
                    DB::raw("CASE WHEN dept.status='0' THEN NULL ELSE dept.department_name END AS department_name"),
                    DB::raw("CASE WHEN proj.status='0' THEN NULL ELSE proj.project_name END AS project_name"),
                    DB::raw("CASE WHEN emp_apply.status='0' THEN NULL ELSE emp_apply.emp_name END AS applied_by"),
                    DB::raw("CASE WHEN emp_review.status='0' THEN NULL ELSE emp_review.emp_name END AS reviewed_by"),
                    DB::raw("CASE WHEN emp_approve.status='0' THEN NULL ELSE emp_approve.emp_name END AS approved_by")
                )
                ->leftJoin(COMP . ' as comp', 'comp.id', '=', 'h.ptw_comp_id')
                ->leftJoin(LOC  . ' as loc',  'loc.id',  '=', 'h.ptw_loc_id')
                ->leftJoin(UNT  . ' as unt',  'unt.id',  '=', 'h.ptw_unit_id')
                ->leftJoin(DEPT . ' as dept', 'dept.id', '=', 'h.ptw_dept_id')
                ->leftJoin(PRO  . ' as proj', 'proj.id', '=', 'h.ptw_project_id')
                ->leftJoin(MAS_EMP . ' as emp_apply',  'emp_apply.user_id',  '=', 'h.ptw_reporter_id')
                ->leftJoin(MAS_EMP . ' as emp_review', 'emp_review.user_id', '=', 'h.ptw_hsse_es_id')
                ->leftJoin(MAS_EMP . ' as emp_approve', 'emp_approve.user_id', '=', 'h.ptw_hsse_id')
                ->where('h.ptw_status', '1')
                ->where('h.trash', 'NO');

            //ROLE BASED FILTERS

            if (
                in_array($user_type, $permission['view_supadmin']) ||
                in_array($user_type, $permission['view_ad'])
            ) {

                $query->where(function ($q) use ($userid) {
                    $q->where('h.ptw_app_status', '!=', 0)
                        ->orWhere('h.ptw_reporter_id', $userid);
                });
            } elseif (in_array($user_type, $permission['reviewer'])) {
                $query->where('h.ptw_unit_id', $user_unit);
            } elseif (in_array($user_type, $permission['approve'])) {
                $query->where('h.ptw_unit_id', $user_unit);
            } else {
                $query->where('h.ptw_reporter_id', $userid);
            }

            //SEARCH (DATATABLE)

            if (!empty($request->search['value'])) {
                $search = $request->search['value'];

                $query->where(function ($q) use ($search) {
                    $q->where('h.ptw_unique_id', 'LIKE', "%$search%")
                        ->orWhere('comp.company_name', 'LIKE', "%$search%")
                        ->orWhere('loc.location_name', 'LIKE', "%$search%")
                        ->orWhere('unt.unit_name', 'LIKE', "%$search%")
                        ->orWhere('dept.department_name', 'LIKE', "%$search%");
                });
            }

            //FILTERS

            if (!empty($request->cont_company)) {
                $query->where('h.ptw_comp_id', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where('h.ptw_unit_id', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where('h.ptw_loc_id', decryptId($request->cont_location));
            }

            if (!empty($request->cont_dept)) {
                $query->where('h.ptw_dept_id', decryptId($request->cont_dept));
            }

            if ($request->project_id) {
                $query->where('h.ptw_project_id', decryptId($request->project_id));
            }

            if ($request->ptw_status !== null && $request->ptw_status !== '') {
                $query->where('h.ptw_app_status', $request->ptw_status);
            }

            if ($request->has('start_date') && !empty($request->start_date)) {
                $startDate = Carbon::parse($request->start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');
                $query->where('h.ptw_report_datetime', '>=', $startDate);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $endDate = Carbon::parse($request->end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');
                $query->where('h.ptw_report_datetime', '<=', $endDate);
            }

            //dashboard filters
            if ($request->has('dashboard_comp') && $request->dashboard_comp) {
                $query = $query->where('h.ptw_comp_id', decryptId($request->dashboard_comp));
            }
            if ($request->has('dashboard_unit') && $request->dashboard_unit) {
                $query = $query->where('h.ptw_unit_id', decryptId($request->dashboard_unit));
            }

            if ($request->has('dashboard_loc') && $request->dashboard_loc) {
                $query = $query->where('h.ptw_loc_id', decryptId($request->dashboard_loc));
            }

            if ($request->has('dashboard_dept') && $request->dashboard_dept) {
                $query = $query->where('h.ptw_dept_id', decryptId($request->dashboard_dept));
            }
            if ($request->has('dashboard_month') && $request->dashboard_month) {
                $month = (int) $request->dashboard_month;
                $query = $query->whereMonth('h.created_at', $month);
            }
            if ($request->dashboard_app_status || $request->dashboard_app_status == '0') {
                $query->where('h.ptw_app_status', $request->dashboard_app_status);
            }

            if ($request->filled('dashboard_start_date')) {

                $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                    ->startOfDay();   // 2026-02-11 00:00:00

                $query->where('h.created_at', '>=', $startDate);
            }
            if ($request->filled('dashboard_end_date')) {

                $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                    ->endOfDay();     // 2026-02-12 23:59:59

                $query->where('h.created_at', '<=', $endDate);
            }

            $query->orderBy('h.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            dd($e);
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'ptw_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    public static function getNightCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_unit_id', decryptId($unit_id));
        }
        if (!empty($unit_id)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PTW_NIGHT_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PTW_NIGHT_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        $baseQuery = (clone $query)
            ->where(PTW_NIGHT_FLOW_SEE . '.ptw_status', 1);

        $NightTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->where(PTW_NIGHT_FLOW_SEE . '.ptw_app_status', 3)
            ->count();
        $closingPercentage = $NightTotal > 0
            ? round(($closingCount / $NightTotal) * 100, 2)
            : 0;
        return [
            'night_total' => $NightTotal,
            'night_closing_count' => $closingCount,
            'night_closing_percentage' => $closingPercentage
        ];
    }

    public function NightMonthwise($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $currentYear = Carbon::now()->year;

        $query = self::query()
            ->whereYear(PTW_NIGHT_FLOW_SEE . '.created_at', $currentYear)
            ->where(PTW_NIGHT_FLOW_SEE . '.ptw_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_loc_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PTW_NIGHT_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PTW_NIGHT_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        return $query->select(
            DB::raw('MONTH(' . PTW_NIGHT_FLOW_SEE . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . PTW_NIGHT_FLOW_SEE . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . PTW_NIGHT_FLOW_SEE . '.created_at)'))
            ->get();
    }
    public function NightStatusCount($company = null, $location = null, $unit = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where(PTW_NIGHT_FLOW_SEE . '.ptw_status', 1);

        // Filters
        if (!empty($company)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_comp_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_loc_id', decryptId($location));
        }
        if (!empty($unit)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_unit_id', decryptId($unit));
        }
        if (!empty($department_id)) {
            $query->where(PTW_NIGHT_FLOW_SEE . '.ptw_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PTW_NIGHT_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PTW_NIGHT_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        $results = $query
            ->select(
                PTW_NIGHT_FLOW_SEE . '.ptw_app_status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(PTW_NIGHT_FLOW_SEE . '.ptw_app_status')
            ->pluck('total', 'ptw_app_status')
            ->toArray();

        return [
            [
                'status' => 'Drafted',
                'count'  => $results[0] ?? 0
            ],
            [
                'status' => 'Reviewer Pending',
                'count'  => $results[1] ?? 0
            ],
            [
                'status' => 'Permit Reopen/Stopped',
                'count'  => $results[2] ?? 0
            ],
            [
                'status' => 'Permit Closed',
                'count'  => $results[3] ?? 0
            ],
            [
                'status' => 'Approver - Approval Pending',
                'count'  => $results[4] ?? 0
            ],
            [
                'status' => 'Permit Rejected By Reviewer',
                'count'  => $results[5] ?? 0
            ],
            [
                'status' => 'Permit Approved By Approver',
                'count'  => $results[6] ?? 0
            ],
            [
                'status' => 'Permit Rejected By Approver',
                'count'  => $results[7] ?? 0
            ],
            [
                'status' => 'Reopen - Reviewer Not Reviewed',
                'count'  => $results[8] ?? 0
            ],
            [
                'status' => 'Reopen - Approver Not Approved',
                'count'  => $results[9] ?? 0
            ]
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_NIGHT_FLOW_SEE));
    }
}

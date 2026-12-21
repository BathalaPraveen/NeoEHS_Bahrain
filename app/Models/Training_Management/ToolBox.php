<?php

namespace App\Models\Training_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;


use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ToolBox extends Model
{
    use  HasFactory;
    protected $table = TRNG_TOOLBOX_FLOW_SEE;
    protected $primaryKey = 'tr_auto_id';
    protected $fillable = [
        'tr_uni_id',
        'tr_reporter_type_id',
        'tr_reporter_id',
        'tr_reporter_desg_id',
        'tr_comp_id',
        'tr_area_id',
        'tr_unit_id',
        'tr_dept_id',
        'tr_report_datetime',

        'tr_venue',
        'tr_title',
        'tr_conducted_by',

        'tr_start_date',
        'tr_end_date',
        'tr_start_time',
        'tr_end_time',

        'img_att_reporter_login_id',
        'img_attendance_submit_date',
        'img_attendance_submit_method',

        'tr_filename',
        'tr_filetype',
        'tr_file_ext',
        'tr_file_size',
        'tr_file_path',

        'tr_app_status',
        'tr_status',
        'trash',

        'created_by',
        'updated_by',
    ];


    protected $attributes = [
        'tr_status' => '1',
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;

        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $tr_app_status = $request->tr_app_status;
        $dashboard_status = $request->dashboard_status;


        $query = $this->select(
            TRNG_TOOLBOX_FLOW_SEE . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),

        );

        $query = $query->leftJoin(COMP, TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', '=', UNT . '.id');



        // Permission-based filters


        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('tr_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('tr_status', 1)
                ->where('tr_unit_id', $user_unit);
        } else {
            $query->where('tr_status', 1)
                ->where('tr_reporter_id', $userid);
        }
        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_start_date', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_end_date', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', decryptId($request->cont_dept));
        }

        $current_date = date('Y-m-d');

        if ($tr_app_status !== null && $tr_app_status !== '') {

            if ($tr_app_status == 0) {

                $query->where('tr_app_status', $tr_app_status);
            } elseif ($tr_app_status == 1) {
                $query->whereDate('tr_start_date', '>', $current_date)
                    ->where('tr_app_status', 1);
            } elseif ($tr_app_status == 4) {
                $query->whereDate('tr_start_date', '<=', $current_date)
                    ->where('tr_end_date', '>=', $current_date)
                    ->where('tr_app_status', 1);
            } elseif ($tr_app_status == 3) {
                $query->whereDate('tr_end_date', '<', $current_date)
                    ->where('tr_app_status', 1);
            }
        }

        if ($dashboard_status !== null && $dashboard_status !== '') {

            if ($dashboard_status == 0) {
                $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', 0);
            } elseif ($dashboard_status == 1) {

                $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', 1)
                    ->whereDate(TRNG_TOOLBOX_FLOW_SEE . '.tr_start_date', '>', $current_date);
            } elseif ($dashboard_status == 4) {
                $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', 1)
                    ->whereDate(TRNG_TOOLBOX_FLOW_SEE . '.tr_start_date', '<=', $current_date)
                    ->whereDate(TRNG_TOOLBOX_FLOW_SEE . '.tr_end_date', '>=', $current_date);
            } elseif ($dashboard_status == 3) {
                $query->whereDate('tr_end_date', '<', $current_date);
            } elseif ($dashboard_status == 2) {
                $query->where('tr_app_status', 1)
                    ->where(function ($q) {
                        $q->whereNull('tr_start_date')
                            ->orWhereNull('tr_end_date');
                    });
            }
        }


        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }

        // Dashboard filters

        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth(TRNG_TOOLBOX_FLOW_SEE . '.created_at', $month);
        }
        if ($request->has('draft') && $request->draft) {
            $month = (int) $request->draft;
            $query = $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', 1);
        }

        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }


        $totalQuery = clone $query;
        $org_total_counts = $totalQuery->count();
        $query->orderBy(TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }

        $data = $query->get();


        foreach ($data as $row) {
            $row->status_text = getObsStatus($row->obs_app_status);
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }


    public function deleterecord($id)
    {
        $update_data = array(
            'tr_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('tr_auto_id', $id)->update($update_data);
    }
    public function store()
    {
        $request = request();
        $projNameThreeLetters = 'HSE';
        $projNamelasthreeLetters = 'TBT';
        $building_block_dirName = getUnitname(decryptId($request->cont_unit));
        $build_block_dirFirstLetter = strtoupper(substr($building_block_dirName, 0, 3));
        $lastId = $this->max('tr_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueObsNumber = $projNameThreeLetters . '-' . $build_block_dirFirstLetter . '-' . $projNamelasthreeLetters . $formattedId;

        $tr_app_status = $request->action_type;


        $inductionData = [
            'tr_reporter_id'       => $request->tr_reporter_id,
            'tr_uni_id'       => $uniqueObsNumber,
            'tr_reporter_type_id'  => $request->tr_reporter_role_id,
            'tr_report_datetime'   => !empty($request->tr_report_datetime) ? DBdatetimeformat($request->tr_report_datetime) : now(),
            'tr_comp_id'           => decryptId($request->cont_company),
            'tr_area_id'           => decryptId($request->cont_location),
            'tr_unit_id'       => decryptId($request->cont_unit),
            'tr_dept_id'           => decryptId($request->cont_dept),
            'tr_start_date'        => $request->start_date ? date('Y-m-d', strtotime($request->start_date)) : null,
            'tr_end_date'          => $request->end_date ? date('Y-m-d', strtotime($request->end_date)) : null,
            'tr_start_time'        => $request->start_time,
            'tr_end_time'          => $request->end_time,
            'tr_title'      => $request->tr_title,
            'tr_conducted_by'      => $request->tr_conducted_by,
            'tr_venue_desc'        => $request->tr_venue_desc,
            'tr_app_status'        => $tr_app_status,
            'created_by'            => Auth::id(),
            'updated_by'            => Auth::id(),
        ];

        return $this->create($inductionData);
    }


    public function updatetraining($id)
    {
        $request = request();
        $tr_app_status = $request->action_type;

        $inductionData = [
            'tr_reporter_id'       => $request->tr_reporter_id,
            'tr_reporter_type_id'  => $request->tr_reporter_role_id,
            'tr_reporter_desg_id'  => $request->user_desgination_id,
            'tr_report_datetime'   => !empty($request->tr_report_datetime) ? DBdatetimeformat($request->tr_report_datetime) : now(),
            'tr_comp_id'           => decryptId($request->cont_company),
            'tr_area_id'           => decryptId($request->cont_location),
            'tr_unit_id'       => decryptId($request->cont_unit),
            'tr_dept_id'           => decryptId($request->cont_dept),
            'tr_start_date'        => $request->start_date ? date('Y-m-d', strtotime($request->start_date)) : null,
            'tr_end_date'          => $request->end_date ? date('Y-m-d', strtotime($request->end_date)) : null,
            'tr_start_time'        => $request->start_time,
            'tr_end_time'          => $request->end_time,
            'tr_conducted_by'      => $request->tr_conducted_by,
            'tr_title'      => $request->tr_title,
            'tr_venue'        => $request->tr_venue_desc,
            'tr_app_status'        => $tr_app_status,
            'created_by'            => Auth::id(),
            'updated_by'            => Auth::id(),
        ];

        return $this->where('tr_auto_id', $id)->update($inductionData);
    }


    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;

        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $tr_app_status = $request->tr_app_status;
        $dashboard_status = $request->dashboard_status;


        $query = $this->select(
            TRNG_TOOLBOX_FLOW_SEE . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),

        );

        $query = $query->leftJoin(COMP, TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', '=', UNT . '.id');



        // Permission-based filters


        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('tr_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('tr_status', 1)
                ->where('tr_unit_id', $user_unit);
        } else {
            $query->where('tr_status', 1)
                ->where('tr_reporter_id', $userid);
        }
        // Search
        $search = $request->input('search');
        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_start_date', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_end_date', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', decryptId($request->cont_dept));
        }

        $current_date = date('Y-m-d');

        if ($tr_app_status !== null && $tr_app_status !== '') {

            if ($tr_app_status == 0) {

                $query->where('tr_app_status', $tr_app_status);
            } elseif ($tr_app_status == 1) {
                $query->where('tr_start_date', '>', $current_date)
                    ->where('tr_app_status', 1);
            } elseif ($tr_app_status == 4) {
                $query->where('tr_start_date', '<=', $current_date)
                    ->where('tr_end_date', '>=', $current_date)
                    ->where('tr_app_status', 1);
            } elseif ($tr_app_status == 3) {
                $query->where('tr_end_date', '<', $current_date)
                    ->where('tr_app_status', 1)
                    ->whereNotNull('img_attendance_submit_method')
                    ->where('img_attendance_submit_method', '!=', '');
            }
        }


        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }

        // Dashboard filters

        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth(TRNG_TOOLBOX_FLOW_SEE . '.created_at', $month);
        }
        if ($request->has('draft') && $request->draft) {
            $month = (int) $request->draft;
            $query = $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', 1);
        }

        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        if ($dashboard_status !== null && $dashboard_status !== '') {

            if ($dashboard_status == 0) {
                $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', 0);
            } elseif ($dashboard_status == 1) {

                $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', 1)
                    ->whereDate(TRNG_TOOLBOX_FLOW_SEE . '.tr_start_date', '>', $current_date);
            } elseif ($dashboard_status == 4) {
                $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', 1)
                    ->whereDate(TRNG_TOOLBOX_FLOW_SEE . '.tr_start_date', '<=', $current_date)
                    ->whereDate(TRNG_TOOLBOX_FLOW_SEE . '.tr_end_date', '>=', $current_date);
            } elseif ($dashboard_status == 3) {
                $query->whereDate('tr_end_date', '<', $current_date);
            } elseif ($dashboard_status == 2) {
                $query->where('tr_app_status', 1)
                    ->where(function ($q) {
                        $q->whereNull('tr_start_date')
                            ->orWhereNull('tr_end_date');
                    });
            }
        }


        $query->orderBy(TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id', 'DESC');
        $data = $query->get();
        return $data;
    }

    public static function getToolCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query();
        if ($company_id) {
            $decryptedId = decryptId($company_id);
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', $decryptedId);
        }

        if ($location_id) {
            $decryptedId = decryptId($location_id);
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', $decryptedId);
        }

        if ($unit_id) {
            $decryptedId = decryptId($unit_id);
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', $decryptedId);
        }

        if ($department_id) {
            $decryptedId = decryptId($department_id);
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', $decryptedId);
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', 1);



        $baseQuery = clone $query;

        $total = (clone $baseQuery)->count();
        $closedCount = (clone $baseQuery)
            ->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_status', 1)
            ->count();

        $percentage = $total > 0
            ? round(($closedCount / $total) * 100, 2)
            : 0;
        return [
            'tr_total'      => $total,
            'tr_percentage' => $percentage,
        ];
    }


    public function tool_totalmonthwise(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {
        $currentYear = Carbon::now()->year;
        $query = self::query()
            ->whereYear(TRNG_TOOLBOX_FLOW_SEE . '.created_at', $currentYear)
            ->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', '!=', 0);


        return $query->select(
            DB::raw('MONTH(' . TRNG_TOOLBOX_FLOW_SEE . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . TRNG_TOOLBOX_FLOW_SEE . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . TRNG_TOOLBOX_FLOW_SEE . '.created_at)'))
            ->get();
    }

    public function getToolStatusCounts(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {

        $query = self::query()
            ->where('tr_status', '!=', 0);


        if (!empty($company_id)) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_app_status', '!=', 0);


        return $query->get();
    }


    public function getToolCalendarEvents(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {

        $query = self::query()
            ->where('tr_status', 1)
            ->where('tr_app_status', 1);

        if (!empty($company_id)) {
            $query->where('tr_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where('tr_area_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where('tr_unit_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where('tr_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $query->whereDate('tr_start_date', '>=', $start_date);
        }

        if (!empty($end_date)) {
            $query->whereDate('tr_end_date', '<=', $end_date);
        }

        $tools = $query->get();

        return $tools->map(function ($row) {
            return [
                'title' => 'Toolbox: ' . $row->tr_uni_id,
                'start' => Carbon::parse($row->tr_start_date)->format('Y-m-d'),
                'end'   => Carbon::parse($row->tr_end_date)
                    ->addDay()
                    ->format('Y-m-d'),
                'url'   => admin_url(
                    'trng/tool/view/' . encryptId($row->tr_auto_id)
                ),
            ];
        })->values();
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TRNG_TOOLBOX_FLOW_SEE));
    }
}

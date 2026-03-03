<?php

namespace App\Models\Machinery_Management;

use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class Mach_Schedule_Model extends Model
{
    protected $table = MACH_SCHE;
    protected $primaryKey = 'id';
    protected $fillable = [
        'schedule_un_id',
        'machine_name',
        'maintenance_type',
        'maintenance_date',
        'engineer_name',
        'alert_before',
        'alert_before_type',
        'alert_interval',
        'alert_interval_type',
        'alert_format',
        'schedule_desc',
        'reported_by',
        'status',
        'opertional_status',
        'cron_sent_data',
        'trash',
        'created_by',
        'updated_by',
    ];


    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();
        // dd( $request );
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $MachinePermission = PERMIS;

        $query = $this->select(
            MACH_SCHE . '.*',
            DB::raw("CASE WHEN " . MACH_MAINT_TYP . ".maintenance_status = '0' THEN NULL ELSE " . MACH_MAINT_TYP . ".maintenance_type END AS maintenance_type"),
            DB::raw("CASE WHEN " . MACH_MACHINE . ".status = '0' THEN NULL ELSE " . MACH_MACHINE . ".machine_name END AS machine_name"),
        );

        $query = $query->leftJoin(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id');
        $query = $query->leftJoin(MACH_MAINT_TYP, MACH_SCHE . '.maintenance_type', '=', MACH_MAINT_TYP . '.id');
        $query = $query->leftJoin(MAS_EMP, MACH_SCHE . '.engineer_name', '=', MAS_EMP . '.user_id');

        // Permission-based filters
        if (in_array($user_type, $MachinePermission['view_supadmin'])) {
            $query->where(MACH_SCHE . '.status', '1');
        } elseif (in_array($user_type, $MachinePermission['view_ad'])) {
            $query->where(MACH_SCHE . '.status', '1');
            $query->where(MACH_SCHE . '.company_id', $user_clid);
        } elseif (in_array($user_type, $MachinePermission['view_assigner'])) {
            $query->where(MACH_SCHE . '.status', '1');
        } elseif (in_array($user_type, $MachinePermission['plant_head'])) {
            $query->where(MACH_SCHE . '.status', '1');
        }elseif (in_array($user_type, $MachinePermission['approve'])) {
            $query->where(MACH_SCHE . '.status', '1');
        } else {

            $query->where(MACH_SCHE . '.status', '1')
                ->where(function ($q) use ($userid) {

                    $q->where(MACH_SCHE . '.reported_by', $userid)
                        ->orWhere(MACH_SCHE . '.engineer_name', $userid);

                });
        }

        // Search
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(MACH_SCHE . '.schedule_un_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%$search%")
                    ->orWhere(MACH_MACHINE . '.machine_name', 'LIKE', "%$search%")
                    ->orWhere(MACH_MAINT_TYP . '.maintenance_type', 'LIKE', "%$search%");
            });
            $query->orWhere(MACH_SCHE . '.maintenance_date', DBdateformat($search));
            $query->orWhereDate(MACH_SCHE . '.created_at', DBdatetimeformat($search));
        }

        // Filters

        if ($request->has('machine_name') && $request->machine_name) {
            $query->where(MACH_SCHE . '.machine_name', decryptId($request->machine_name));
        }

        if ($request->has('engineer_name') && $request->engineer_name) {
            $query->where(MACH_SCHE . '.engineer_name', decryptId($request->engineer_name));
        }
        if ($request->has('maintenance_type') && $request->maintenance_type) {
            $query->where(MACH_SCHE . '.maintenance_type', decryptId($request->maintenance_type));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(MACH_SCHE . '.department_id', decryptId($request->cont_dept));
        }
        if ($request->has('maintanace_date') && $request->maintanace_date) {
            $query->where(MACH_SCHE . '.maintenance_date', DBdateformat($request->maintanace_date));
        }



        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
        }
        if ($request->has('status') && ($request->status || $request->status == '0')) {
            $query->where(MACH_SCHE . '.opertional_status', decryptId($request->status));
        }



          //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(MACH_MACHINE .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(MACH_MACHINE .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(MACH_MACHINE .'.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(MACH_MACHINE .'.department_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(MACH_SCHE .'.opertional_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                MACH_SCHE . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();
        $query->orderBy(MACH_SCHE . '.id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getMachScheStatus($row->opertional_status);
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }


    public function store()
    {
        $request = request();
        $insert_array = array(
            'schedule_un_id' => $request->schedule_id,
            'reported_by' => $request->reported_by,
            'machine_name' => decryptId($request->machine_name),
            'maintenance_type' => decryptId($request->maintenance_type),
            'maintenance_date' => DBdateformat($request->maintenance_date),
            'engineer_name' => decryptId($request->engineer_name),
            'alert_before' => $request->alert_before,
            'alert_before_type' => $request->alert_before_type,
            'alert_interval' => $request->alert_interval,
            'alert_interval_type' => $request->alert_interval_type,
            'alert_format' => $request->alert_format,
            'schedule_desc' => $request->schedule_desc,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates()
    {
        $request = request();
        $id = $request->main_id;
        $data = [
            'reported_by' => $request->reported_by,
            'machine_name' => decryptId($request->machine_name),
            'maintenance_type' => decryptId($request->maintenance_type),
            'maintenance_date' => DBdateformat($request->maintenance_date),
            'engineer_name' => decryptId($request->engineer_name),
            'alert_before' => $request->alert_before,
            'alert_before_type' => $request->alert_before_type,
            'alert_interval' => $request->alert_interval,
            'alert_interval_type' => $request->alert_interval_type,
            'alert_format' => $request->alert_format,
            'opertional_status' => 1,
            'schedule_desc' => $request->schedule_desc,
            'updated_by' => Auth::id()
        ];

        $this->where('id', $id)->update($data);
        return response()->json(['status' => 'success']);
    }

    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $MachinePermission = PERMIS;
        $query = $this->select(
            MACH_SCHE . '.*',
            DB::raw("CASE WHEN " . MACH_MAINT_TYP . ".maintenance_status = '0' THEN NULL ELSE " . MACH_MAINT_TYP . ".maintenance_type END AS maintenance_type"),
            DB::raw("CASE WHEN " . MACH_MACHINE . ".status = '0' THEN NULL ELSE " . MACH_MACHINE . ".machine_name END AS machine_name"),
        );

        $query = $query->leftJoin(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id');
        $query = $query->leftJoin(MACH_MAINT_TYP, MACH_SCHE . '.maintenance_type', '=', MACH_MAINT_TYP . '.id');
        $query = $query->leftJoin(MAS_EMP, MACH_SCHE . '.engineer_name', '=', MAS_EMP . '.user_id');

        // Permission-based filters
        if (in_array($user_type, $MachinePermission['view_supadmin'])) {
            $query->where(MACH_SCHE . '.status', '1');
        } elseif (in_array($user_type, $MachinePermission['view_ad'])) {
            $query->where(MACH_SCHE . '.status', '1');
            $query->where(MACH_SCHE . '.company_id', $user_clid);
        } elseif (in_array($user_type, $MachinePermission['view_assigner'])) {
            $query->where(MACH_SCHE . '.status', '1');
        } elseif (in_array($user_type, $MachinePermission['plant_head'])) {
            $query->where(MACH_SCHE . '.status', '1');
        } elseif (in_array($user_type, $MachinePermission['approve'])) {
            $query->where(MACH_SCHE . '.status', '1');
        }  else {

            $query->where(MACH_SCHE . '.status', '1')
                ->where(function ($q) use ($userid) {

                    $q->where(MACH_SCHE . '.reported_by', $userid)
                        ->orWhere(MACH_SCHE . '.engineer_name', $userid);

                });
        }

        // Search
        if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                $query->orWhere(MACH_SCHE . '.schedule_un_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%$search%")
                    ->orWhere(MACH_MACHINE . '.machine_name', 'LIKE', "%$search%")
                    ->orWhere(MACH_MAINT_TYP . '.maintenance_type', 'LIKE', "%$search%");
            });
            $query->orWhere(MACH_SCHE . '.maintenance_date', DBdateformat($search));
            $query->orWhereDate(MACH_SCHE . '.created_at', DBdatetimeformat($search));
        }

        if ($request->has('machine_name') && $request->machine_name) {
            $query->where(MACH_SCHE . '.machine_name', decryptId($request->machine_name));
        }

        if ($request->has('engineer_name') && $request->engineer_name) {
            $query->where(MACH_SCHE . '.engineer_name', decryptId($request->engineer_name));
        }
        if ($request->has('maintenance_type') && $request->maintenance_type) {
            $query->where(MACH_SCHE . '.maintenance_type', decryptId($request->maintenance_type));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(MACH_SCHE . '.department_id', decryptId($request->cont_dept));
        }
        if ($request->has('maintanace_date') && $request->maintanace_date) {
            $query->where(MACH_SCHE . '.maintenance_date', DBdateformat($request->maintanace_date));
        }


          //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(MACH_MACHINE .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(MACH_MACHINE .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(MACH_MACHINE .'.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(MACH_MACHINE .'.department_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(MACH_SCHE .'.opertional_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                MACH_SCHE . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
        }

        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
        }
        if ($request->has('status') && ($request->status || $request->status == '0')) {
            $query->where(MACH_SCHE . '.opertional_status', decryptId($request->status));
        }
        $query->orderBy(MACH_SCHE . '.id', 'DESC');
        $data = $query->get();
        return $data;
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function getscheduledata($id)
    {
        $supdata = $this->where(column: [
            ['id', '=', $id],
        ])->first();
        return $supdata;
    }
    public function statusupdate()
    {
        $request = request();
        // dd($request);
        $id = $request->sche_main_id;
        $data = [
            'opertional_status' => $request->status,
            'updated_by' => Auth::id()
        ];
        $this->where('id', $id)->update($data);
        return response()->json(['status' => 'success']);
    }

    public function approvestatus()
    {
        $request = request();
        $id = $request->sche_main_id;
        $status = ($request->approve === 'Approve') ? 4 : 6;

        $data = [
            'opertional_status' => $status,
            'updated_by' => Auth::id(),
        ];

        $this->where('id', $id)->update($data);

        return response()->json(['status' => 'success']);
    }



    public function cronststus($scheduleId, $date)
    {
        return $this->where('id', $scheduleId)
            ->update([
                'cron_sent_data' => $date,
                'opertional_status' => 5,
            ]);
    }

    public function alertstus($scheduleId, $date)
    {
        return $this->where('id', $scheduleId)
            ->update([
                'cron_sent_data' => $date,
            ]);
    }

     public function reportlist()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $userid = $user->id;
        $MachinePermission = PERMIS;

        /*
        |--------------------------------------------------------------------------
        | Spare Parts Subquery (IMPORTANT FIX)
        |--------------------------------------------------------------------------
        | This avoids GROUP BY issue in main query
        */

        $sparePartsSub = DB::table(MACH_SCHE_REP)
            ->select(
                MACH_SCHE_REP . '.fk_main_id',
                DB::raw("GROUP_CONCAT(" . MACH_SPARE_PART . ".sparepart_name SEPARATOR ', ') as spare_parts")
            )
            ->leftJoin(
                MACH_SPARE_PART,
                DB::raw("FIND_IN_SET(" . MACH_SPARE_PART . ".id, " . MACH_SCHE_REP . ".spare_part)"),
                '>',
                DB::raw('0')
            )
            ->groupBy(MACH_SCHE_REP . '.fk_main_id');

        /*
        |--------------------------------------------------------------------------
        | Main Query
        |--------------------------------------------------------------------------
        */

        $query = $this->select(

            // Explicit Columns (NO *)
            MACH_SCHE . '.id',
            MACH_SCHE . '.schedule_un_id',
            MACH_SCHE . '.machine_name as machine_id',
            MACH_SCHE . '.maintenance_type as maintenance_id',
            MACH_SCHE . '.engineer_name',
            MACH_SCHE . '.maintenance_date',
            MACH_SCHE . '.created_at',

            // Maintenance Type
            DB::raw("
                CASE
                    WHEN " . MACH_MAINT_TYP . ".maintenance_status = '0'
                    THEN NULL
                    ELSE " . MACH_MAINT_TYP . ".maintenance_type
                END AS maintenance_type
            "),

            // Machine Name
            DB::raw("
                CASE
                    WHEN " . MACH_MACHINE . ".status = '0'
                    THEN NULL
                    ELSE " . MACH_MACHINE . ".machine_name
                END AS machine_name
            "),

            // Spare Parts from Subquery
            DB::raw("sp.spare_parts")

        );

        // Joins
        $query->leftJoin(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id');
        $query->leftJoin(MACH_MAINT_TYP, MACH_SCHE . '.maintenance_type', '=', MACH_MAINT_TYP . '.id');
        $query->leftJoin(MAS_EMP, MACH_SCHE . '.engineer_name', '=', MAS_EMP . '.user_id');

        // Join Subquery
        $query->leftJoinSub($sparePartsSub, 'sp', function ($join) {
            $join->on('sp.fk_main_id', '=', MACH_SCHE . '.id');
        });

        /*
        |--------------------------------------------------------------------------
        | Permission Filters
        |--------------------------------------------------------------------------
        */

        if (in_array($user_type, $MachinePermission['view_supadmin'])) {

            $query->where(MACH_SCHE . '.status', 1);

        } elseif (in_array($user_type, $MachinePermission['view_ad'])) {

            $query->where(MACH_SCHE . '.status', 1)
                ->where(MACH_SCHE . '.company_id', $user_clid);

        } elseif (in_array($user_type, $MachinePermission['view_assigner'])) {

            $query->where(MACH_SCHE . '.status', 1);

        } elseif (in_array($user_type, $MachinePermission['plant_head'])) {

            $query->where(MACH_SCHE . '.status', 1);

        } else {

            $query->where(MACH_SCHE . '.status', 1)
                ->where(MACH_SCHE . '.reported_by', $userid);
        }

        $query->where(MACH_SCHE . '.opertional_status', 4);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if (!empty($request->search['value'])) {

            $search = trim($request->search['value']);

            $query->where(function ($q) use ($search) {

                $q->orWhere(MACH_SCHE . '.schedule_un_id', 'LIKE', "%{$search}%")
                ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                ->orWhere(MACH_MACHINE . '.machine_name', 'LIKE', "%{$search}%")
                ->orWhere(MACH_MAINT_TYP . '.maintenance_type', 'LIKE', "%{$search}%")
                ->orWhereDate(MACH_SCHE . '.maintenance_date', DBdateformat($search))
                ->orWhereDate(MACH_SCHE . '.created_at', DBdatetimeformat($search));
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Count (IMPORTANT: Clone before limit)
        |--------------------------------------------------------------------------
        */

        $countQuery = clone $query;
        $org_total_counts = $countQuery->count();

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        if ($request->length != -1) {
            $query->offset($request->start)
                ->limit($request->length);
        }

        $data = $query->get();

        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }
    public function reportexportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $userid = $user->id;
        $MachinePermission = PERMIS;

        /*
        |--------------------------------------------------------------------------
        | Spare Parts Subquery (FIX FOR GROUP_CONCAT)
        |--------------------------------------------------------------------------
        */

        $sparePartsSub = DB::table(MACH_SCHE_REP)
            ->select(
                MACH_SCHE_REP . '.fk_main_id',
                DB::raw("GROUP_CONCAT(" . MACH_SPARE_PART . ".sparepart_name SEPARATOR ', ') as spare_parts")
            )
            ->leftJoin(
                MACH_SPARE_PART,
                DB::raw("FIND_IN_SET(" . MACH_SPARE_PART . ".id, " . MACH_SCHE_REP . ".spare_part)"),
                '>',
                DB::raw('0')
            )
            ->groupBy(MACH_SCHE_REP . '.fk_main_id');

        /*
        |--------------------------------------------------------------------------
        | Main Query
        |--------------------------------------------------------------------------
        */

        $query = $this->select(

            MACH_SCHE . '.id',
            MACH_SCHE . '.schedule_un_id',
            MACH_SCHE . '.machine_name as machine_id',
            MACH_SCHE . '.maintenance_type as maintenance_id',
            MACH_SCHE . '.engineer_name',
            MACH_SCHE . '.maintenance_date',
            MACH_SCHE . '.created_at',

            DB::raw("
                CASE
                    WHEN " . MACH_MAINT_TYP . ".maintenance_status = '0'
                    THEN NULL
                    ELSE " . MACH_MAINT_TYP . ".maintenance_type
                END AS maintenance_type
            "),

            DB::raw("
                CASE
                    WHEN " . MACH_MACHINE . ".status = '0'
                    THEN NULL
                    ELSE " . MACH_MACHINE . ".machine_name
                END AS machine_name
            "),

            DB::raw("sp.spare_parts")
        );

        // Joins
        $query->leftJoin(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id');
        $query->leftJoin(MACH_MAINT_TYP, MACH_SCHE . '.maintenance_type', '=', MACH_MAINT_TYP . '.id');
        $query->leftJoin(MAS_EMP, MACH_SCHE . '.engineer_name', '=', MAS_EMP . '.user_id');

        $query->leftJoinSub($sparePartsSub, 'sp', function ($join) {
            $join->on('sp.fk_main_id', '=', MACH_SCHE . '.id');
        });

        /*
        |--------------------------------------------------------------------------
        | Permission Filters
        |--------------------------------------------------------------------------
        */

        if (in_array($user_type, $MachinePermission['view_supadmin'])) {

            $query->where(MACH_SCHE . '.status', 1);

        } elseif (in_array($user_type, $MachinePermission['view_ad'])) {

            $query->where(MACH_SCHE . '.status', 1)
                ->where(MACH_SCHE . '.company_id', $user_clid);

        } elseif (in_array($user_type, $MachinePermission['view_assigner'])) {

            $query->where(MACH_SCHE . '.status', 1);

        } elseif (in_array($user_type, $MachinePermission['plant_head'])) {

            $query->where(MACH_SCHE . '.status', 1);

        } else {

            $query->where(MACH_SCHE . '.status', 1)
                ->where(MACH_SCHE . '.reported_by', $userid);
        }

        $query->where(MACH_SCHE . '.opertional_status', 4);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {

                $query->orWhere(MACH_SCHE . '.schedule_un_id', 'LIKE', "%{$search}%")
                ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                ->orWhere(MACH_MACHINE . '.machine_name', 'LIKE', "%{$search}%")
                ->orWhere(MACH_MAINT_TYP . '.maintenance_type', 'LIKE', "%{$search}%")
                ->orWhereDate(MACH_SCHE . '.maintenance_date', DBdateformat($search))
                ->orWhereDate(MACH_SCHE . '.created_at', DBdatetimeformat($search));
            });
        }

        $data = $query->get();

        return $data;
}
public function getscheByMonth($company = null, $location = null, $unit = null, $department = null,$start_date= null,$end_date= null)
{


    $query = DB::table(MACH_SCHE)
        ->join(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id')
        ->where(MACH_SCHE . '.status', 1)
        ->where(MACH_MACHINE . '.status', 1);

    if (!empty($company)) {
        $query->where(MACH_MACHINE . '.company_id', decryptId($company));
    }

    if (!empty($location)) {
        $query->where(MACH_MACHINE . '.location_id', decryptId($location));
    }

    if (!empty($unit)) {
        $query->where(MACH_MACHINE . '.unit_id', decryptId($unit));
    }

    if (!empty($department)) {
        $query->where(MACH_MACHINE . '.department_id', decryptId($department));
    }
    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
    }
    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
    }
    return $query->select(
        DB::raw('MONTH(' . MACH_SCHE . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
    )
    ->groupBy(DB::raw('MONTH(' . MACH_SCHE . '.created_at)'))
    ->orderBy(DB::raw('MONTH(' . MACH_SCHE . '.created_at)'))
    ->get();
}


 public function getScheStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
{
    $query = DB::table(MACH_SCHE)
        ->join(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id')
        ->where(MACH_SCHE . '.status', 1)
        ->where(MACH_MACHINE . '.status', 1);

    // Filters

    if (!empty($company_id)) {
        $query->where(MACH_MACHINE . '.company_id', decryptId($company_id));
    }

    if (!empty($location_id)) {
        $query->where(MACH_MACHINE . '.location_id', decryptId($location_id));
    }

    if (!empty($unit_id)) {
        $query->where(MACH_MACHINE . '.unit_id', decryptId($unit_id));
    }

    if (!empty($department_id)) {
        $query->where(MACH_MACHINE . '.department_id', decryptId($department_id));
    }

    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
    }

    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
    }

    $results = $query
        ->select(
            MACH_SCHE . '.opertional_status',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(MACH_SCHE . '.opertional_status')
        ->pluck('total', 'opertional_status')
        ->toArray();

    // Updated Status List
    $statusList = [
        1 => 'Scheduled',
        2 => 'In Progress',
        3 => 'Waiting For Approval',
        4 => 'Completed',
        5 => 'Over Due',
        6 => 'Rejected',
    ];

    $data = [];

    foreach ($statusList as $key => $label) {
        $data[] = [
            'status' => $label,
            'count'  => $results[$key] ?? 0
        ];
    }

    return $data;
}
 public static function getScheduleCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {

        $query = DB::table(MACH_SCHE)
        ->join(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id')
        ->where(MACH_SCHE . '.status', 1)
        ->where(MACH_MACHINE . '.status', 1);

        if (!empty($company_id)) {
            $query->where(MACH_MACHINE . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(MACH_MACHINE . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(MACH_MACHINE . '.unit_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(MACH_MACHINE . '.department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
        }

    $baseQuery = (clone $query)
        ->where(MACH_SCHE . '.status', 1);

    $ScheduleTotal = (clone $baseQuery)->count();
    $closingCount = (clone $baseQuery)
        ->where(MACH_SCHE . '.opertional_status', 4)
        ->count();
    $closingPercentage = $ScheduleTotal > 0
        ? round(($closingCount / $ScheduleTotal) * 100, 2)
        : 0;
    return [
        'schedule_total' => $ScheduleTotal,
        'schedule_closing_count' => $closingCount,
        'schedule_closing_percentage' => $closingPercentage
    ];

    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MACH_SCHE));
    }
}

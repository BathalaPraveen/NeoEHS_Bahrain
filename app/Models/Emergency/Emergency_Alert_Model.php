<?php

namespace App\Models\Emergency;

use Exception;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Emergency_Alert_Model extends Model
{
    use  HasFactory;
    protected $table = EMG_ALERT;
    public $incrementing = true;
    protected $primaryKey = 'emgcy_alert_id';
    protected $fillable = [
        'alert_unique_id',
        'reporter_id',
        'reporter_role_id',
        'reporter_designation_id',
        'created_date_time',
        'company_id',
        'unit_id',
        'location_id',
        'department_id',
        'disaster_type_id',
        'description',
        'department_groups',
        'employess',
        'status',
        'created_by',
        'updated_by',
        'trash',
        'created_at',
        'updated_at',
    ];

    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        $user = Auth::user();
        date_default_timezone_set('Asia/Kolkata');
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $userid = $user->id;
        $MeetingPermission = PERMIS;
        $query = DB::table(EMG_ALERT . ' as e')
            ->leftJoin(COMP, 'e.company_id', '=', COMP . '.id')
            ->leftJoin(LOC, 'e.location_id', '=', LOC . '.id')
            ->leftJoin(DEPT, 'e.department_id', '=', DEPT . '.id')
            ->leftJoin(UNT, 'e.unit_id', '=', UNT . '.id')
            ->leftJoin(EMG_TYP_DISA, 'e.disaster_type_id', '=', EMG_TYP_DISA . '.id')
            ->where('e.status', '=', '1');

        $query->select(
            'e.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . EMG_TYP_DISA . ".status = '0' THEN NULL ELSE " . EMG_TYP_DISA . ".typeof_disasters END AS typeof_disasters")
        );

        if (in_array($user_type, $MeetingPermission['view_supadmin'])) {
            $query->where('e.status', '1');
        } elseif (in_array($user_type, $MeetingPermission['view_ad'])) {
            $query->where('e.status', '1');
            $query->where('e.company_id', $user_clid);
        } else {
            $query->where('e.status', '1')
                ->where(function ($q) use ($userid) {
                    $q->whereRaw("FIND_IN_SET(?, e.employess)", [$userid])
                        ->orWhere('e.created_by', $userid);
                });
        }

        if (!empty($request->cont_company)) {
            $query->where('e.company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where('e.unit_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where('e.location_id', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where('e.department_id', decryptId($request->cont_dept));
        }
        if (!empty($request->disaster)) {
            $query->where('e.disaster_type_id', decryptId($request->disaster));
        }

        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('e.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('e.created_at', '<=', $endDate);
        }
        $search = $request->input('search.value');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('e.alert_unique_id', 'like', "%{$search}%")
                    ->orWhere(COMP . '.company_name', 'like', "%{$search}%")
                    ->orWhere(LOC . '.location_name', 'like', "%{$search}%")
                    ->orWhere(UNT . '.unit_name', 'like', "%{$search}%")
                    ->orWhere(DEPT . '.department_name', 'like', "%{$search}%")
                    ->orWhere(EMG_TYP_DISA . '.typeof_disasters', 'like', "%{$search}%");
            });
        }
        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where('e.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where('e.unit_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where('e.location_id', decryptId($request->dashboard_loc));
        }

        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where('e.department_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('disaster_type') && $request->disaster_type) {
            $query = $query->where('e.disaster_type_id', decryptId($request->disaster_type));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth('e.created_at', $month);
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00

            $query->where('e.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where('e.created_at', '<=', $endDate);
        }

        $query->orderBy('e.emgcy_alert_id', 'DESC');
        $org_total_counts = $query->count();
        $total_records = $org_total_counts;

        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();

        $datas = [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        ];
        return $datas;
    }
    public function apilist()
    {
        $user = Auth::guard('api')->user();

        $user_type = $user->role;
        $user_clid = $user->company_id;
        $userid = $user->id;

        $MeetingPermission = PERMIS;

        $query = DB::table(EMG_ALERT . ' as e')
            ->leftJoin(COMP, 'e.company_id', '=', COMP . '.id')
            ->leftJoin(LOC, 'e.location_id', '=', LOC . '.id')
            ->leftJoin(DEPT, 'e.department_id', '=', DEPT . '.id')
            ->leftJoin(UNT, 'e.unit_id', '=', UNT . '.id')
            ->leftJoin(EMG_TYP_DISA, 'e.disaster_type_id', '=', EMG_TYP_DISA . '.id')
            ->where('e.status', 1);

        $query->select(
            'e.emgcy_alert_id',
            'e.alert_unique_id',
            'e.created_date_time',
            'e.created_at',

            DB::raw("
            CASE WHEN " . COMP . ".status = '0'
            THEN NULL
            ELSE " . COMP . ".company_name
            END AS company_name
        "),

            DB::raw("
            CASE WHEN " . LOC . ".status = '0'
            THEN NULL
            ELSE " . LOC . ".location_name
            END AS location_name
        "),

            DB::raw("
            CASE WHEN " . UNT . ".status = '0'
            THEN NULL
            ELSE " . UNT . ".unit_name
            END AS unit_name
        "),

            DB::raw("
            CASE WHEN " . DEPT . ".status = '0'
            THEN NULL
            ELSE " . DEPT . ".department_name
            END AS department_name
        "),

            DB::raw("
            CASE WHEN " . EMG_TYP_DISA . ".status = '0'
            THEN NULL
            ELSE " . EMG_TYP_DISA . ".typeof_disasters
            END AS typeof_disasters
        ")
        );

        if (in_array($user_type, $MeetingPermission['view_supadmin'])) {

            $query->where('e.status', 1);
        } elseif (in_array($user_type, $MeetingPermission['view_ad'])) {

            $query->where('e.company_id', $user_clid);
        } else {

            $query->where(function ($q) use ($userid) {

                $q->whereRaw("FIND_IN_SET(?, e.employess)", [$userid])
                    ->orWhere('e.created_by', $userid);
            });
        }

        $query->orderBy('e.emgcy_alert_id', 'DESC');

        $data = $query->get();

        return [
            'status' => true,
            'message' => 'Emergency Alert List',
            'data' => $data
        ];
    }
    public function getProjectByMonthAndStatus()
    {
        return $this->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->where('status', '!=', 0)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $item->month_name = Carbon::create()->month($item->month)->format('F');
                return $item;
            });
    }

    public function getProjectAppStatusCounts()
    {
        $EMG_ALERT = $this->where('status', '!=', 0)->get();

        $statuses = [
            'Scheduled' => 0,
            'In Progress' => 0,
            'Completed' => 0,
        ];
        $currentDate = now()->toDateString(); // Keep format same as list view (Y-m-d)
        foreach ($EMG_ALERT as $project) {
            $start = $project->sdate;
            $end = $project->edate;

            if ($start && $end) {
                if ($currentDate >= $start && $currentDate <= $end) {
                    $statuses['In Progress']++;
                } elseif ($start > $currentDate) {
                    $statuses['Scheduled']++;
                } elseif ($start < $currentDate && $end < $currentDate) {
                    $statuses['Completed']++;
                }
            } else {
                $statuses['Scheduled']++;
            }
        }
        return collect($statuses)->map(function ($count, $status) {
            return ['status' => $status, 'value' => $count];
        })->values();
    }

    public function store()
    {
        $request = request();
        $user = Auth::user();

        //Alert _Unique ID
        $UniqThreeLetters = 'ALT';
        $LocationShortName = getLocationname(decryptId($request->cont_location));
        $LocationShortTwoLetters = strtoupper(substr($LocationShortName, 0, 2));
        $department_name = getDepartment(decryptId($request->cont_dept));
        $department_first_letter = strtoupper(substr($department_name, 0, 1));
        $lastId = $this->max('emgcy_alert_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $UniqueAlertNumber = $UniqThreeLetters . ' - ' . $LocationShortTwoLetters . ' - ' . $department_first_letter . $formattedId;

        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $insert_array = [
            'alert_unique_id'       => $UniqueAlertNumber,
            'reporter_id'           => $request->user_id,
            'reporter_role_id'      => $user->role,
            'reporter_designation_id'  => $request->designation_id,
            'created_date_time'     => DBdatetimeformat($request->reported_date),
            'company_id'            => decryptId($request->cont_company),
            'location_id'           => decryptId($request->cont_location),
            'unit_id'               => decryptId($request->cont_unit),
            'department_id'         => decryptId($request->cont_dept),
            'disaster_type_id'      => decryptId($request->disaster),
            'description'           => $request->description,
            'department_groups'     => $departmentString,
            'employess'          => $employeeString,
            'created_by'            => Auth::id()
        ];

        $data = $this->create($insert_array);

        return $data;
    }

    public function updates()
    {
        $request = request();
        $user = Auth::user();
        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $emgcy_alert_id = ($request->emgcy_alert_id);

        if (!empty($emgcy_alert_id)) {
            $data = [
                'reporter_id'           => $request->user_id,
                'reporter_role_id'               => $user->role,
                'reporter_designation_id'           => $request->designation_id,
                'created_date_time'     => DBdatetimeformat($request->reported_date),
                'company_id'            => decryptId($request->cont_company),
                'unit_id'              => decryptId($request->cont_unit),
                'location_id'           => decryptId($request->cont_location),
                'department_id'            => decryptId($request->cont_dept),
                'disaster_type_id'         => decryptId($request->disaster),
                'description'   => $request->description,
                'department_groups'     => $departmentString,
                'employess'          => $employeeString,
                'updated_by'            => Auth::id()

            ];
            $this->where('emgcy_alert_id', $emgcy_alert_id)->update($data);
        }
        return $this->where('emgcy_alert_id', $emgcy_alert_id)->first();
    }


    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('emgcy_alert_id', $id)->update($update_data);
    }

    public function exportdata()
    {
        try {
            $request = request();
            $user = Auth::user();
            date_default_timezone_set('Asia/Kolkata');
            $user_type = $user->role;
            $user_clid = $user->company_id;
            $userid = $user->id;
            $MeetingPermission = PERMIS;
            $query = DB::table(EMG_ALERT . ' as e')
                ->leftJoin(COMP, 'e.company_id', '=', COMP . '.id')
                ->leftJoin(LOC, 'e.location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, 'e.department_id', '=', DEPT . '.id')
                ->leftJoin(UNT, 'e.unit_id', '=', UNT . '.id')
                ->leftJoin(EMG_TYP_DISA, 'e.disaster_type_id', '=', EMG_TYP_DISA . '.id')
                ->where('e.status', '=', '1');

            $query->select(
                'e.*',
                DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                DB::raw("CASE WHEN " . EMG_TYP_DISA . ".status = '0' THEN NULL ELSE " . EMG_TYP_DISA . ".typeof_disasters END AS typeof_disasters")
            );

            if (in_array($user_type, $MeetingPermission['view_supadmin'])) {
                $query->where('e.status', '1');
            } elseif (in_array($user_type, $MeetingPermission['view_ad'])) {
                $query->where('e.status', '1');
                $query->where('e.company_id', $user_clid);
            } else {
                $query->where('e.status', '1')
                    ->where(function ($q) use ($userid) {
                        $q->whereRaw("FIND_IN_SET(?, e.employess)", [$userid])
                            ->orWhere('e.created_by', $userid);
                    });
            }

            if (!empty($request->cont_company)) {
                $query->where('e.company_id', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where('e.unit_id', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where('e.location_id', decryptId($request->cont_location));
            }
            if (!empty($request->cont_dept)) {
                $query->where('e.department_id', decryptId($request->cont_dept));
            }
            if (!empty($request->disaster)) {
                $query->where('e.disaster_type_id', decryptId($request->disaster));
            }

            if ($request->has('start_date') && !empty($request->start_date)) {
                $startDate = Carbon::parse($request->start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where('e.created_at', '>=', $startDate);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $endDate = Carbon::parse($request->end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where('e.created_at', '<=', $endDate);
            }

            if (!empty($request->search)) {

                $search = $request->search;

                $query->where(function ($query) use ($search) {

                    $query->where('e.alert_unique_id', 'LIKE', '%' . $search . '%')
                        ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(EMG_TYP_DISA . '.typeof_disasters', 'LIKE', '%' . $search . '%')
                        ->orWhere('e.created_at', 'LIKE', '%' . $search . '%');
                });
            }
            ///dashboard filters
            if ($request->has('dashboard_comp') && $request->dashboard_comp) {
                $query = $query->where('e.company_id', decryptId($request->dashboard_comp));
            }
            if ($request->has('dashboard_unit') && $request->dashboard_unit) {
                $query = $query->where('e.plant_id', decryptId($request->dashboard_unit));
            }

            if ($request->has('dashboard_loc') && $request->dashboard_loc) {
                $query = $query->where('e.location_id', decryptId($request->dashboard_loc));
            }

            if ($request->has('dashboard_dept') && $request->dashboard_dept) {
                $query = $query->where('e.department', decryptId($request->dashboard_dept));
            }
            if ($request->has('disaster_type') && $request->disaster_type) {

                $query = $query->where('e.disaster_type_id', decryptId($request->disaster_type));
            }
            if ($request->filled('dashboard_start_date')) {

                $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                    ->startOfDay();   // 2026-02-11 00:00:00
                $query->where('e.created_at', '>=', $startDate);
            }
            if ($request->filled('dashboard_end_date')) {

                $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                    ->endOfDay();     // 2026-02-12 23:59:59

                $query->where('e.created_at', '<=', $endDate);
            }
            $query->orderBy('emgcy_alert_id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            dd($e);
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public static function getEmergencyCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $request = request();
        $query = self::query();

        if ($company_id) {
            $query->where(EMG_ALERT . '.company_id', decryptId($company_id));
        }

        if ($location_id) {
            $query->where(EMG_ALERT . '.location_id', decryptId($location_id));
        }

        if ($unit_id) {
            $query->where(EMG_ALERT . '.unit_id', decryptId($unit_id));
        }

        if ($department_id) {
            $query->where(EMG_ALERT . '.department_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(EMG_ALERT . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(EMG_ALERT . '.created_at', '<=', $endDate);
        }
        // Total observations
        $emergencyTotal = (clone $query)
            ->where('status', 1)
            ->count();

        return [
            'emergency_total' => $emergencyTotal,
        ];
    }

    public function getEmergencyByMonth($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where(EMG_ALERT . '.status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(EMG_ALERT . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(EMG_ALERT . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(EMG_ALERT . '.unit_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(EMG_ALERT . '.department_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(EMG_ALERT . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(EMG_ALERT . '.created_at', '<=', $endDate);
        }
        // \DB::enableQueryLog();

        return $query->select(
            DB::raw('MONTH(' . EMG_ALERT . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . EMG_ALERT . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . EMG_ALERT . '.created_at)'))
            ->get();
    }

    public function getEmergencyStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->leftJoin(
                EMG_TYP_DISA . ' as dt',
                'dt.id',
                '=',
                EMG_ALERT . '.disaster_type_id'
            )
            ->where(EMG_ALERT . '.status', '1')
            ->where(EMG_ALERT . '.trash', 'NO');
        if (!empty($company_id)) {

            $query->where(
                EMG_ALERT . '.company_id',
                decryptId($company_id)
            );
        }
        if (!empty($location_id)) {
            $query->where(
                EMG_ALERT . '.location_id',
                decryptId($location_id)
            );
        }
        if (!empty($unit_id)) {
            $query->where(
                EMG_ALERT . '.unit_id',
                decryptId($unit_id)
            );
        }
        if (!empty($department_id)) {
            $query->where(
                EMG_ALERT . '.department_id',
                decryptId($department_id)
            );
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(
                EMG_ALERT . '.created_at',
                '>=',
                $startDate
            );
        }
        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(
                EMG_ALERT . '.created_at',
                '<=',
                $endDate
            );
        }
        $result = $query
            ->select(
                'dt.id as disaster_type_id',
                'dt.typeof_disasters as disaster_type',
                DB::raw('COUNT(*) as count')
            )
            ->groupBy(
                'dt.id',
                'dt.typeof_disasters'
            )
            ->orderBy('count', 'DESC')

            ->get();
        if ($result->isEmpty()) {

            return null;
        }
        return $result;
    }

    public function getEmergencyTypeMonthReport($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->leftJoin(
                EMG_TYP_DISA . ' as dt',
                'dt.id',
                '=',
                EMG_ALERT . '.disaster_type_id'
            )
            ->where(EMG_ALERT . '.status', '1')
            ->where(EMG_ALERT . '.trash', 'NO');
        if (!empty($company_id)) {
            $query->where(
                EMG_ALERT . '.company_id',
                decryptId($company_id)
            );
        }
        if (!empty($location_id)) {
            $query->where(
                EMG_ALERT . '.location_id',
                decryptId($location_id)
            );
        }
        if (!empty($unit_id)) {
            $query->where(
                EMG_ALERT . '.unit_id',
                decryptId($unit_id)
            );
        }
        if (!empty($department_id)) {
            $query->where(
                EMG_ALERT . '.department_id',
                decryptId($department_id)
            );
        }
        if (!empty($start_date)) {
            $query->whereDate(
                EMG_ALERT . '.created_at',
                '>=',
                $start_date
            );
        }
        if (!empty($end_date)) {
            $query->whereDate(
                EMG_ALERT . '.created_at',
                '<=',
                $end_date
            );
        }
        $data = $query
            ->select(
                DB::raw('MONTH(' . EMG_ALERT . '.created_at) as month_no'),
                DB::raw('MONTHNAME(' . EMG_ALERT . '.created_at) as month_name'),
                'dt.id as disaster_type_id',
                'dt.typeof_disasters',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(
                'month_no',
                'month_name',
                'dt.id',
                'dt.typeof_disasters'
            )
            ->orderBy('month_no')
            ->get();
        return $data;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(EMG_ALERT));
    }
}

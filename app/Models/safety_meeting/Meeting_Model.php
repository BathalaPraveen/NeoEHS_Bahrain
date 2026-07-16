<?php

namespace App\Models\safety_meeting;
use App\Models\Employee\Employee;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use KitLoong\MigrationsGenerator\Schema\Models\Index;
use Exception;

class Meeting_Model extends Model
{
    use  HasFactory;
    protected $table = SAFETY_MEET;
    public $incrementing = true;
    protected $primaryKey = 'meeting_id';
    protected $fillable = [
        'meeting_unique_id',
        'reporter_name',
        'reporter_id',
        'designation',
        'created_date_time',
        'company_id',
        'plant_id',
        'location_id',
        'department',
        'meeting_title',
        'meeting_agenda',
        'minutes_of_meeting',
        'sdate',
        'edate',
        'meetingstarttime',
        'meetingendtime',
        'theorystartdttime',
        'theoryenddttime',
        'department_group',
        'emplist',
        'attendance_status',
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
   public function list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;
        date_default_timezone_set('Asia/Kolkata');
        $search = '';
        $userid = $user->id;
        $MeetingPermission = PERMIS;
        $query = DB::table(SAFETY_MEET . ' as s')
            ->leftJoin(COMP, 's.company_id', '=', COMP . '.id')
            ->leftJoin(LOC, 's.location_id', '=', LOC . '.id')
            ->leftJoin(DEPT, 's.department', '=', DEPT . '.id')
            ->leftJoin(UNT, 's.plant_id', '=', UNT . '.id')
            ->where('s.status', '=', '1');
        $query->select(
            's.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
        );

        if (in_array($user_type, $MeetingPermission['view_supadmin'])) {
            $query->where('s.status', '1');
        } elseif (in_array($user_type, $MeetingPermission['view_ad'])) {
            $query->where( 's.status', '1');
            $query->where('s.company_id', $user_clid);
        } elseif (in_array($user_type, $MeetingPermission['approve'])) {
            $query->where('s.status', '1');
        } else {
            $query->where('s.status', '1')
                ->where(function($q) use ($userid) {
                    $q->whereRaw("FIND_IN_SET(?, s.emplist)", [$userid])
                        ->orWhere('s.created_by', $userid);
                });
        }

        if (!empty($request->cont_company)) {
            $query->where('s.company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where('s.plant_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where('s.location_id', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where('s.department', decryptId($request->cont_dept));
        }

        if ($request->statuslist == '2') {
            $currentDateandTime = now();
            // dd($currentDateandTime);
            $query->where('s.theorystartdttime', '<=', $currentDateandTime)
                ->where('s.theoryenddttime', '>=', $currentDateandTime);
        } elseif ($request->statuslist == '1') {
            $currentDateandTime = now();
            $query->where('s.theorystartdttime', '>', $currentDateandTime);
        } elseif ($request->statuslist == '4') {
            $currentDateandTime = now();
            $query->where('s.theorystartdttime', '<', $currentDateandTime)
                ->where('s.theoryenddttime', '<', $currentDateandTime)
                ->where('attendance_status', 1);
        } elseif ($request->statuslist == '3') {
            $currentDateandTime = now();
            $query->where('s.theoryenddttime', '<', $currentDateandTime)
                ->whereNull('attendance_status');
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where('s.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('s.created_at', '<=', $endDate);
        }


        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            // dd(decryptId($request->dashboard_comp));
            $query->where('s.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where('s.plant_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where('s.location_id', decryptId($request->dashboard_loc));
        }

        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where('s.department', decryptId($request->dashboard_dept));
        }
        if ($request->has('calendar_date') && $request->calendar_date) {
            $query->whereDate('s.sdate', '<=', $request->calendar_date)
                ->whereDate('s.edate', '>=', $request->calendar_date);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query->whereMonth('s.created_at', $month);
        }
        if ($request->filled('dashboard_app_status') && $request->dashboard_app_status) {

            $currentDateandTime = now();
            $status = $request->dashboard_app_status;

            // 2 = In Progress
            if ($status == '2') {
                $query->where('s.theorystartdttime', '<=', $currentDateandTime)
                    ->where('s.theoryenddttime', '>=', $currentDateandTime);
            }

            // 1 = Scheduled
            elseif ($status == '1') {
                $query->where('s.theorystartdttime', '>', $currentDateandTime);
            }

            // 4 = Completed
            elseif ($status == '4') {
                $query->where('s.theoryenddttime', '<', $currentDateandTime)
                    ->where('attendance_status', 1);
            }

            // 3 = Overdue
            elseif ($status == '3') {
                $query->where('s.theoryenddttime', '<', $currentDateandTime)
                    ->whereNull('attendance_status');
            }
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where('s.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where('s.created_at', '<=', $endDate);
        }

        $query->orderBy('s.meeting_id', 'DESC');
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

     public function store()
    {
        $request = request();
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $theorystartdttime = $start_date . $request->start_time;
        $theoryenddttime = $end_date . $request->end_time;
        $meetuniq = getsequence('meeting');
        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $departmentString = implode(',', $decryptedIds);
        $insert_array = [
            'meeting_unique_id'   => $meetuniq,
            'reporter_id'         => $request->user_id,
            'reporter_name'       => $request->user_id,
            'designation'         => $request->designation_id,
            'created_date_time'   => DBdatetimeformat($request->reported_date),
            'company_id'          => decryptId($request->cont_company),
            'plant_id'            => decryptId($request->cont_unit),
            'location_id'         => decryptId($request->cont_location),
            'department'          => decryptId($request->cont_dept),
            'meeting_title'       => $request->meeting_title,
            'meeting_agenda'      => $request->meet_agenda,
            'sdate'               => DBdateformat($request->start_date),
            'edate'               => DBdateformat($request->end_date),
            'meetingstarttime'    => $request->start_time,
            'meetingendtime'      => $request->end_time,
            'department_group'    => $departmentString,
            'emplist'             => $employeeString,
            'theorystartdttime'   => DBdatetimeformat($theorystartdttime),
            'theoryenddttime'     => DBdatetimeformat($theoryenddttime),
            'created_by'          => Auth::id()
        ];
        $meeting = $this->create($insert_array);
        $meetid = $meeting->meeting_id;
        $employeeRows = [];
        foreach ($request->employee as $empId) {
            $employeeRows[] = [
                'fk_meeting_id'     => $meetid,
                'login_employee_id' => $empId,
            ];
        }
        return [
            'meetingdata' => $meeting,
            'empdata'  => $employeeRows
        ];

    }


    public function updates()
    {
        $request = request();
        $meeting_id =  $request->meeting_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $theorystartdttime = $start_date . $request->start_time;
        $theoryenddttime = $end_date . $request->end_time;
        $meeting_id = $request->meeting_id;
        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $departmentString = implode(',', $decryptedIds);
        if (!empty($meeting_id)) {
            $data = [
                'reporter_id'         => $request->user_id,
                'reporter_name'       => $request->user_id,
                'designation'         => $request->designation_id,
                'created_date_time'   => DBdatetimeformat($request->reported_date),
                'company_id'          => decryptId($request->cont_company),
                'plant_id'            => decryptId($request->cont_unit),
                'location_id'         => decryptId($request->cont_location),
                'department'          => decryptId($request->cont_dept),
                'meeting_title'       => $request->meeting_title,
                'meeting_agenda'      => $request->meet_agenda,
                'sdate'               => DBdateformat($request->start_date),
                'edate'               => DBdateformat($request->end_date),
                'meetingstarttime'    => $request->start_time,
                'meetingendtime'      => $request->end_time,
                'department_group'    => $departmentString,
                'emplist'             => $employeeString,
                'theorystartdttime'   => DBdatetimeformat($theorystartdttime),
                'theoryenddttime'     => DBdatetimeformat($theoryenddttime),
                'updated_by'          => Auth::id(),
            ];
            $this->where('meeting_id', $meeting_id)->update($data);
            foreach ($request->employee as $empId) {
                $employeeRows[] = [
                    'fk_meeting_id'     => $meeting_id,
                    'login_employee_id' => $empId,
                ];
            }
        }
        $meeting = $this->where('meeting_id', $meeting_id)->first();
        return [
            'meetingdata' => $meeting,
            'empdata'  => $employeeRows
        ];
    }


    public function momUpdate()
    {
        $request = request();
        $meeting_id = $request->meeting_id;
        $mom = $request->mintue_of_meet;
        $data = [
            'minutes_of_meeting' => $mom,
        ];
        $this->where('meeting_id', $meeting_id)->update($data);
        return true;
    }


    public function att_store()
    {
        $request = request();
        $isSubmit = $request->input('action_type');
        $meetingId = $request->input('meeting_id');
        $data = [
            'attendance_status' => $isSubmit == "1" ? 1 : NULL,
        ];
        $this->where([
            'meeting_id' => $meetingId,
        ])->update($data);
        return back()->with('success', 'Attendance saved successfully!');
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('meeting_id', $id)->update($update_data);
    }
    public function deletee($id)
    {
        $update_data = array(
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
   public function exportdata()
    {
        try {
            $request = request();
            $user = Auth::user();
            $user_type = $user->role;
            $user_clid = $user->company_id;
            $userid = $user->id;
            $user_unit = $user->unit_id;
            $MeetingPermission = PERMIS;
            date_default_timezone_set('Asia/Kolkata');
            $query = DB::table(SAFETY_MEET . ' as s')
                ->leftJoin(COMP, 's.company_id', '=', COMP . '.id')
                ->leftJoin(LOC, 's.location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, 's.department', '=', DEPT . '.id')
                ->leftJoin(UNT, 's.plant_id', '=', UNT . '.id')
                ->where('s.status', '=', '1');
            $query->select(
                's.*',
                DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
            );
            if (in_array($user_type, $MeetingPermission['view_supadmin'])) {
                    $query->where('s.status', '1');
            } elseif (in_array($user_type, $MeetingPermission['view_ad'])) {
                $query->where( 's.status', '1');
                $query->where('s.company_id', $user_clid);
            } elseif (in_array($user_type, $MeetingPermission['approve'])) {
                $query->where('s.status', '1');
            } else {
                $query->where('s.status', '1')
                    ->where(function($q) use ($userid) {
                        $q->whereRaw("FIND_IN_SET(?, s.emplist)", [$userid])
                            ->orWhere('s.created_by', $userid);
                    });
            }
            if (!empty($request->cont_company)) {
                $query->where('s.company_id', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where('s.plant_id', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where('s.location_id', decryptId($request->cont_location));
            }
            if (!empty($request->cont_dept)) {
                $query->where('s.department', decryptId($request->cont_dept));
            }
            if ($request->statuslist == '2') {
                $currentDateandTime = now();
                $query->where('s.theorystartdttime', '<=', $currentDateandTime)
                    ->where('s.theoryenddttime', '>=', $currentDateandTime);
            } elseif ($request->statuslist == '1') {
                $currentDateandTime = now();
                $query->where('s.theorystartdttime', '>', $currentDateandTime);
            } elseif ($request->statuslist == '4') {
                $currentDateandTime = now();
                $query->where('s.theorystartdttime', '<', $currentDateandTime)
                    ->where('s.theoryenddttime', '<', $currentDateandTime)
                    ->where('attendance_status', 1);
            } elseif ($request->statuslist == '3') {
                $currentDateandTime = now();
                $query->where('s.theoryenddttime', '<', $currentDateandTime)
                    ->whereNull('attendance_status');
            }
            if ($request->has('start_date') && !empty($request->start_date)) {
                $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '>=', $startDate);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '<=', $endDate);
            }
            if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
                $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
                $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');
                $query->whereBetween('s.created_at', [$startDate, $endDate]);
            }

            //dashboard filters
            if ($request->has('dashboard_comp') && $request->dashboard_comp) {
                $query = $query->where('s.company_id', decryptId($request->dashboard_comp));
            }
            if ($request->has('dashboard_unit') && $request->dashboard_unit) {
                $query = $query->where('s.plant_id', decryptId($request->dashboard_unit));
            }

            if ($request->has('dashboard_loc') && $request->dashboard_loc) {
                $query = $query->where('s.location_id', decryptId($request->dashboard_loc));
            }

            if ($request->has('dashboard_dept') && $request->dashboard_dept) {
                $query = $query->where('s.department', decryptId($request->dashboard_dept));
            }
            if ($request->has('dashboard_month') && $request->dashboard_month) {
                $month = (int) $request->dashboard_month;
                $query = $query->whereMonth('s.created_at', $month);
            }
            if ($request->has('dashboard_app_status') && $request->dashboard_app_status) {
                $currentDateandTime = now();
                // dd($currentDateandTime);
                $query->where('s.theorystartdttime', '<=', $currentDateandTime)
                    ->where('s.theoryenddttime', '>=', $currentDateandTime);
            } elseif ($request->dashboard_app_status == '1') {
                $currentDateandTime = now();
                $query->where('s.theorystartdttime', '>', $currentDateandTime);
            } elseif ($request->dashboard_app_status == '4') {
                $currentDateandTime = now();
                $query->where('s.theorystartdttime', '<', $currentDateandTime)
                    ->where('s.theoryenddttime', '<', $currentDateandTime)
                    ->where('attendance_status', 1);
            } elseif ($request->dashboard_app_status == '3') {
                $currentDateandTime = now();
                $query->where('s.theoryenddttime', '<', $currentDateandTime)
                    ->whereNull('attendance_status');
            }
            if ($request->filled('dashboard_start_date')) {

                $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                    ->startOfDay();   // 2026-02-11 00:00:00

                $query->where('s.created_at', '>=', $startDate);
            }
            if ($request->filled('dashboard_end_date')) {

                $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                    ->endOfDay();     // 2026-02-12 23:59:59

                $query->where('s.created_at', '<=', $endDate);
            }

            $query->orderBy('meeting_id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            dd($e);
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

    public static function getMeetingcount($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(SAFETY_MEET . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(SAFETY_MEET . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(SAFETY_MEET . '.plant_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(SAFETY_MEET . '.department', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(SAFETY_MEET . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(SAFETY_MEET . '.created_at', '<=', $endDate);
        }

        $currentDate = date('Y-m-d');

        $baseQuery = (clone $query)
            ->where(SAFETY_MEET . '.status', 1);

        $MeetingTotal = (clone $baseQuery)->count();

        $closingCount = (clone $baseQuery)
            ->whereDate(SAFETY_MEET . '.sdate', '<', $currentDate)
            ->whereDate(SAFETY_MEET . '.edate', '<', $currentDate)
            ->count();

        $closingPercentage = $MeetingTotal > 0
            ? round(($closingCount / $MeetingTotal) * 100, 2)
            : 0;

        return [
            'meeting_total' => $MeetingTotal,
            'meeting_closing_count' => $closingCount,
            'meeting_closing_percentage' => $closingPercentage
        ];
    }

    public function getMeetingCalendarEvents($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where('status', 1);

        // 🔹 Filters
        if (!empty($company_id)) {
            $query->where('company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where('location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where('plant_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where('department', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('created_at', '<=', $endDate);
        }

        $meeting = $query->get();

        // 🔹 Zabuto Calendar format
        return $meeting->map(function ($m) {
            return [
                'date'  => $m->sdate, // yyyy-mm-dd
                'badge' => true,
                'title' => $m->meeting_unique_id,
                'url'   => admin_url(
                    'meeting/view/' . encryptId($m->meeting_id)
                ),
            ];
        })->values();
    }

    public function Meetingmonthwise( $company_id = null, $location_id = null,$unit_id = null,$department_id = null,$start_date= null,$end_date= null)
    {

        $query = self::query()
            ->where(SAFETY_MEET . '.status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(SAFETY_MEET . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(SAFETY_MEET . '.location_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(SAFETY_MEET . '.plant_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(SAFETY_MEET . '.department', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(SAFETY_MEET . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(SAFETY_MEET . '.created_at', '<=', $endDate);
        }
        return $query->select(
        DB::raw('MONTH(' . SAFETY_MEET . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . SAFETY_MEET . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . SAFETY_MEET . '.created_at)'))
        ->get();
    }

    public function taskStatusCount($company_id = null, $location_id = null,$unit_id = null,$department_id = null,$start_date= null,$end_date= null)
    {
        $query = self::query()
            ->where(SAFETY_MEET . '.status', 1);
            // Filters
            if (!empty($company_id)) {
                $query->where(SAFETY_MEET . '.company_id', decryptId($company_id));
            }

            if (!empty($location_id)) {
                $query->where(SAFETY_MEET . '.location_id', decryptId($location_id));
            }
            if (!empty($unit_id)) {
                $query->where(SAFETY_MEET . '.plant_id', decryptId($unit_id));
            }
            if (!empty($department_id)) {
                $query->where(SAFETY_MEET . '.department', decryptId($department_id));
            }
            if (!empty($start_date)) {
                $startDate = Carbon::parse($start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(SAFETY_MEET . '.created_at', '>=', $startDate);
            }

            if (!empty($end_date)) {
                $endDate = Carbon::parse($end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(SAFETY_MEET . '.created_at', '<=', $endDate);
            }

        date_default_timezone_set('Asia/Kolkata');
        $currentDateTime = date("Y-m-d H:i:s");
        /* Scheduled */
        $scheduled = (clone $query)
            ->where('theorystartdttime', '>', $currentDateTime)
            ->count();

        /* In Progress */
        $inProgress = (clone $query)
            ->where('theorystartdttime', '<=', $currentDateTime)
            ->where('theoryenddttime', '>=', $currentDateTime)
            ->count();

        /* Over Due */
        $overDue = (clone $query)
            ->where('theoryenddttime', '<', $currentDateTime)
            ->whereNull('attendance_status')
            ->count();

        /* Completed */
        $completed = (clone $query)
            ->where('theoryenddttime', '<', $currentDateTime)
            ->whereNotNull('attendance_status')
            ->count();

        return [
                [
                    'status' => __('safety_meeting.status_scheduled'),
                    'count'  => $scheduled,
                ],
                [
                    'status' => __('safety_meeting.status_in_progress'),
                    'count'  => $inProgress,
                ],
                [
                    'status' => __('safety_meeting.status_overdue'),
                    'count'  => $overDue,
                ],
                [
                    'status' => __('safety_meeting.status_completed'),
                    'count'  => $completed,
                ],
            ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(SAFETY_MEET));
    }
}

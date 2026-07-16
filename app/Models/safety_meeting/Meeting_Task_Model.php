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
use Exception;

class Meeting_Task_Model extends Model
{
    use  HasFactory;
    protected $table = MEET_TASK;
    protected $primaryKey = 'task_id';
    protected $fillable = [
        'task_unique_id',
        'fk_meeting_id ',
        'task_comp_id',
        'task_loc_id',
        'task_spec_loc_id',
        'task_dept_id',
        'task_reporter_role_id',
        'task_reporter_id',
        'task_reporter_desg_id',
        'task_reporter_datetime',
        'task_title',
        'task_description',
        'assigned_to',
        'target_date',
        'cron_sent_data',
        'cron_sent_times',
        'task_status',
        'task_assign_hod_id',
        'task_assign_unit_id',
        'task_hsse_id',
        'task_assign_hod_role_id',
        'task_assign_hod_des_id',
        'task_assign_hod_date',
        'task_hod_description',
        'task_assign_approve_desc',
        'task_assign_reject_desc',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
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
        $search = '';
        $userid = $user->id;
        $TaskPermission = PERMIS;
        $query = DB::table(MEET_TASK . ' as s')
            ->leftJoin(COMP, 's.task_comp_id', '=', COMP . '.id')
            ->leftJoin(LOC, 's.task_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, 's.task_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, 's.task_loc_id', '=', UNT . '.id')
            ->leftJoin(SAFETY_MEET, 's.fk_meeting_id', '=', SAFETY_MEET . '.meeting_id')
            ->leftJoin(MAS_EMP, 's.assigned_to', '=', MAS_EMP . '.user_id')
            ->where('s.status', '=', '1');

        $query->select(
            's.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . SAFETY_MEET . ".status = '0' THEN NULL ELSE " . SAFETY_MEET . ".meeting_unique_id END AS unique_id"),
            DB::raw("CASE WHEN " . SAFETY_MEET . ".status = '0' THEN NULL ELSE " . SAFETY_MEET . ".emplist END AS emplist"),
        );
        if (in_array($user_type, $TaskPermission['view_supadmin'])) {
            $query->where('s.status', '1');
        } elseif (in_array($user_type, $TaskPermission['view_ad'])) {
            $query->where( 's.status', '1');
            $query->where('s.task_comp_id', $user_clid);
        } elseif (in_array($user_type, $TaskPermission['approve'])) {
            $query->where('s.status', '1');
        }else {
            $query->where('s.status', '1');
            $query->where('s.assigned_to', $userid);
        }
        if (!empty($request->cont_company)) {
            $query->where('s.task_comp_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where('s.task_loc_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where('s.task_spec_loc_id', decryptId($request->cont_location));
        }

        if (!empty($request->cont_dept)) {
            $query->where('s.task_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('task_assigner_id') && $request->task_assigner_id) {
            $query = $query->where('s.assigned_to', decryptId($request->task_assigner_id));
        }
        if (!empty($request->statuslist)) {
            $query->where('s.task_status', ($request->statuslist));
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
            $query = $query->where('s.task_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where('s.task_loc_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where('s.task_spec_loc_id', decryptId($request->dashboard_loc));
        }

        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where('s.task_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth('s.created_at', $month);
        }
        if ($request->has('dashboard_app_status') && $request->dashboard_app_status) {
            $query->where('s.task_status', ($request->dashboard_app_status));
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

        $org_total_counts = $query->count();
        $total_records = $org_total_counts;
        $query->orderBy('s.task_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getMeetingTaskStatus($row->task_status);
        }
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
        $user = Auth::user();
        $task_id = $request->task_id;
        $taskTitle = $request->title;
        $description = $request->task_details;
        $Assigened = $request->assigned_to;
        $targetdate = $request->target_date;
        $results = [];
        foreach ($taskTitle as $index => $title) {
            $des = $description[$index] ?? null;
            $taskid = $task_id[$index] ?? null;
            $assigned_to = $Assigened[$index] ?? null;
            $target = $targetdate[$index] ?? null;
            $insert_array = [
                'task_unique_id' => getsequence('task'),
                'fk_meeting_id' => $request->meeting_id,
                'task_comp_id' => $request->company,
                'task_loc_id' => $request->unit,
                'task_spec_loc_id' => $request->location,
                'task_dept_id' => $request->department,
                'task_reporter_role_id' => $user->role,
                'task_reporter_id' => $user->id,
                'task_reporter_desg_id' => $user->designation_id,
                'task_reporter_datetime' => DBdatetimeformat($request->repoted_time),
                'task_title' => $title,
                'task_description' => $des,
                'assigned_to' => $assigned_to,
                'target_date' => DBdateformat($target),
            ];
            if ($taskid) {
                unset($insert_array['task_unique_id']);
                $insert_array['updated_by']= Auth::id();
                $this->where('task_id', $taskid)->update($insert_array);
                $results[] = array_merge(['task_id' => $taskid, 'action' => 'updated'], $insert_array);
            } else {
                $insert_array['created_by']= Auth::id();
                $newId = $this->insertGetId($insert_array);
                $results[] = array_merge(['task_id' => $newId, 'action' => 'created'], $insert_array);
            }
        }
        return $results;
    }
    public function storeApproveDetails()
    {
        $request = request();
        $task_id = $request->task_id;
        $reason = $request->reason;
        $buttonClicked = $request->buttonClicked;
        if ($buttonClicked == "Approve") {
            $useeApprove = [
                'task_status' => 3,
                'task_assign_approve_desc' => $reason
            ];
            $this->where('task_id', $task_id)->update($useeApprove);
            $updatedApproveTask = $this->where('task_id', $task_id)->first();
            return $updatedApproveTask;
        } elseif ($buttonClicked == "Reject") {
            $useeApprove = [
                'task_status' => 7,
                'task_assign_reject_desc' => $reason
            ];
            $this->where('task_id', $task_id)->update($useeApprove);
            $updatedApproveTask = $this->where('task_id', $task_id)->first();
            return $updatedApproveTask;
        }
        return response()->json(['status' => 'success']);
    }

    public function saveReassignDetails()
    {
        $request = request();
        $task_id =  $request->task_id;
        $user = Auth::user();
        $user_id = Auth::id();
        $desg_id = $user->designation_id;
        $description =  $request->remark;
        $target_date =  $request->target_date;
        $useeApprove = [
            'task_assign_hod_role_id' =>  $user_id,
            'task_assign_hod_des_id' => $desg_id,
            'task_assign_hod_date' => date('Y-m-d H:i:s'),
            'task_status' => 4,
            'target_date' =>  DBdateformat($target_date),
            'task_hod_description' => $description,
        ];
        $this->where('task_id', $task_id)->update($useeApprove);

        return response()->json(['status' => 'success']);
    }




    public function att_store()
    {
        $request = request();
        $attendances = $request->input('attendances');
        $employeeIds = $request->input('employee_ids');
        $meetingId = $request->input('meeting_id');
        foreach ($employeeIds as $index => $empId) {
            $attendanceStatus = $attendances[$index];
            $data = [
                'attendance_status' => $attendanceStatus,
            ];
            $this->where([
                'login_employee_id' => $empId,
                'fk_meeting_id' => $meetingId,
            ])->update($data);
        }
        return back()->with('success', 'Attendance saved successfully!');
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('task_id', $id)->update($update_data);
    }
    public function deletee($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('task_id', $id)->update($update_data);
    }
    public function exportdata()
    {
        try {
            $request = request();
            $user = Auth::user();
            $user_type = $user->role;
            $user_clid = $user->company_id;
            $user_unit = $user->unit_id;
            $userid = $user->id;
            $TaskPermission = PERMIS;
            $search = '';
            $query = DB::table(MEET_TASK . ' as s')
                ->leftJoin(COMP, 's.task_comp_id', '=', COMP . '.id')
                ->leftJoin(LOC, 's.task_spec_loc_id', '=', LOC . '.id')
                ->leftJoin(DEPT, 's.task_dept_id', '=', DEPT . '.id')
                ->leftJoin(UNT, 's.task_loc_id', '=', UNT . '.id')
                ->leftJoin(SAFETY_MEET, 's.fk_meeting_id', '=', SAFETY_MEET . '.meeting_id')
                ->leftJoin(MAS_EMP, 's.assigned_to', '=', MAS_EMP . '.user_id')
                ->leftJoin(TASK_STUS,  's.task_status', '=', TASK_STUS . '.status_id')
                ->where('s.status', '=', '1');
            $query->select(
                's.*',
                DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                DB::raw("CASE WHEN " . SAFETY_MEET . ".status = '0' THEN NULL ELSE " . SAFETY_MEET . ".meeting_unique_id END AS unique_id"),
                DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
                DB::raw("CASE WHEN " . SAFETY_MEET . ".status = '0' THEN NULL ELSE " . SAFETY_MEET . ".emplist END AS emplist"),
                DB::raw("CASE WHEN " . TASK_STUS . ".trash = 'YES' THEN NULL ELSE " . TASK_STUS . ".status_text END AS status_text")
            );
            if (in_array($user_type, $TaskPermission['view_supadmin'])) {
                $query->where('s.status', '1');
            } elseif (in_array($user_type, $TaskPermission['view_ad'])) {
                $query->where( 's.status', '1');
                $query->where('s.task_comp_id', $user_clid);
            } elseif (in_array($user_type, $TaskPermission['approve'])) {
                $query->where('s.status', '1');
            }else {
                $query->where('s.status', '1');
                $query->where('s.assigned_to', $userid);
            }
            if (!empty($request->cont_company)) {
                $query->where('s.task_comp_id', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where('s.task_loc_id', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where('s.task_spec_loc_id', decryptId($request->cont_location));
            }
            if ($request->has('task_assigner_id') && $request->task_assigner_id) {
                $query = $query->where('s.assigned_to', decryptId($request->task_assigner_id));
            }

            if (!empty($request->cont_dept)) {
                $query->where('s.task_dept_id', decryptId($request->cont_dept));
            }
            if (!empty($request->statuslist)) {
                $query->where('s.task_status', ($request->statuslist));
            }

            if ($request->has('start_date') && !empty($request->start_date)) {
                $startDate = Carbon::parse(  $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '>=', $startDate);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $endDate = Carbon::parse(  $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '<=', $endDate);
            }
            if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
                $startDate = Carbon::parse(  $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
                $endDate = Carbon::parse(  $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
                $query->whereBetween('s.created_at', [$startDate, $endDate]);
            }

            //dashboard filters
            if ($request->has('dashboard_comp') && $request->dashboard_comp) {
                $query = $query->where('s.task_comp_id', decryptId($request->dashboard_comp));
            }
            if ($request->has('dashboard_unit') && $request->dashboard_unit) {
                $query = $query->where('s.task_loc_id', decryptId($request->dashboard_unit));
            }

            if ($request->has('dashboard_loc') && $request->dashboard_loc) {
                $query = $query->where('s.task_spec_loc_id', decryptId($request->dashboard_loc));
            }

            if ($request->has('dashboard_dept') && $request->dashboard_dept) {
                $query = $query->where('s.task_dept_id', decryptId($request->dashboard_dept));
            }
            if ($request->has('dashboard_month') && $request->dashboard_month) {
                $month = (int) $request->dashboard_month;
                $query = $query->whereMonth('s.created_at', $month);
            }
            if ($request->has('dashboard_app_status') && $request->dashboard_app_status) {
                $query->where('s.task_status', ($request->dashboard_app_status));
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

            $query->orderBy('task_id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            dd($e);
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

      public function actstatusupdate()
    {
        $request = request();
        $id = $request->task_id;
        $status_log = [
            "task_status" => '5',
            'task_hod_description' => $request->assigner_desc,
            'updated_by' => Auth::id()
        ];
        return $this->where('task_id', $id)->update($status_log);
    }
 public function TaskAppRejStatus()
    {
        $request = request();
        $id = $request->task_id;
        if ($request->approve == "Approve") {
            $approval_log = [
                "task_status" => 3,
                'task_assign_approve_desc' => $request->reason,
                'updated_by' => Auth::id()
            ];

        } elseif ($request->reject == "Reject") {
            $approval_log = [
                "task_status" => 7,
                'task_assign_reject_desc' => $request->reason,
                'updated_by' => Auth::id()
            ];
        }
        return $this->where('task_id', $id)->update($approval_log);
       }
 public function Reassignupdate()
    {
        $request = request();
        $user = Auth::user();
        $task_id = $request->task_id;
        $taskTitle = $request->title;
        $description = $request->task_details;
        $Assigened = $request->assigned_to;
        $targetdate = $request->target_date;
        $results = [];
        foreach ($taskTitle as $index => $title) {
            $des = $description[$index] ?? null;
            $taskid = $task_id[$index] ?? null;
            $assigned_to = $Assigened[$index] ?? null;
            $target = $targetdate[$index] ?? null;
            $insert_array = [
                'task_reporter_role_id' => $user->role,
                'task_reporter_id' => $user->id,
                'task_reporter_desg_id' => $user->designation_id,
                'task_title' => $title,
                'task_description' => $des,
                'assigned_to' => $assigned_to,
                'target_date' => DBdateformat($target),
                'task_status' => '4',
                'updated_by' => Auth::id(),
            ];
            if ($taskid) {
                $this->where('task_id', $taskid)->update($insert_array);
                $results[] = array_merge(['task_id' => $taskid, 'action' => 'updated'], $insert_array);
            }
        }
        return $results;
    }

  public function cronststus($taskDetails)
    {
        $currentDate = Carbon::now();
        $taskid = $taskDetails['task_id'];
        $status_log = [
            "task_status" => '8',
            'cron_sent_data' => $currentDate,
            'updated_by' => Auth::id()
        ];
        return $this->where('task_id', $taskid)->update($status_log);
    }


    public static function getMeetingCard($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(MEET_TASK . '.task_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(MEET_TASK . '.task_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(MEET_TASK . '.task_loc_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(MEET_TASK . '.task_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MEET_TASK . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MEET_TASK . '.created_at', '<=', $endDate);
        }
        $baseQuery = (clone $query)
            ->where(MEET_TASK . '.status', 1);

        $TaskTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->where(MEET_TASK . '.task_status', 3)
            ->count();
        $closingPercentage = $TaskTotal > 0
            ? round(($closingCount / $TaskTotal) * 100, 2)
            : 0;
        return [
            'task_total' => $TaskTotal,
            'task_closing_count' => $closingCount,
            'task_closing_percentage' => $closingPercentage
        ];
    }


    public function taskmonthwise( $company_id = null, $location_id = null,$unit_id = null,$department_id = null,$start_date= null,$end_date= null)
    {
        $query = self::query()
            ->where(MEET_TASK . '.status', '!=', 0);

         // Filters
        if (!empty($company_id)) {
            $query->where(MEET_TASK . '.task_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(MEET_TASK . '.task_spec_loc_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(MEET_TASK . '.task_loc_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(MEET_TASK . '.task_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MEET_TASK . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MEET_TASK . '.created_at', '<=', $endDate);
        }
        return $query->select(
            DB::raw('MONTH(' . MEET_TASK . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
            )
            ->groupBy(DB::raw('MONTH(' . MEET_TASK . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . MEET_TASK . '.created_at)'))
            ->get();
    }


    public function taskStatusCount($company_id = null, $location_id = null,$unit_id = null,$department_id = null,$start_date= null,$end_date= null)
    {
        $query = self::query()
            ->where(MEET_TASK . '.status', 1);

            // Filters
            if (!empty($company_id)) {
                $query->where(MEET_TASK . '.task_comp_id', decryptId($company_id));
            }

            if (!empty($location_id)) {
                $query->where(MEET_TASK . '.task_spec_loc_id', decryptId($location_id));
            }
            if (!empty($unit_id)) {
                $query->where(MEET_TASK . '.task_loc_id', decryptId($unit_id));
            }
            if (!empty($department_id)) {
                $query->where(MEET_TASK . '.task_dept_id', decryptId($department_id));
            }
            if (!empty($start_date)) {
                $startDate = Carbon::parse($start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(MEET_TASK . '.created_at', '>=', $startDate);
            }

            if (!empty($end_date)) {
                $endDate = Carbon::parse($end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(MEET_TASK . '.created_at', '<=', $endDate);
            }
        $results = $query
            ->select(
                MEET_TASK . '.task_status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(MEET_TASK . '.task_status')
            ->pluck('total', 'task_status')
            ->toArray();

        return [
                [
                    'status' => __('common.pending'),
                    'count'  => $results[1] ?? 0,
                ],
                [
                    'status' => __('common.irrelevant'),
                    'count'  => $results[2] ?? 0,
                ],
                [
                    'status' => __('safety_meeting.approved_closed'),
                    'count'  => $results[3] ?? 0,
                ],
                [
                    'status' => __('safety_meeting.ca_pending'),
                    'count'  => $results[4] ?? 0,
                ],
                [
                    'status' => __('common.waiting_for_approval'),
                    'count'  => $results[5] ?? 0,
                ],
                [
                    'status' => __('common.approved'),
                    'count'  => $results[6] ?? 0,
                ],
                [
                    'status' => __('common.rejected'),
                    'count'  => $results[7] ?? 0,
                ],
                [
                    'status' => __('safety_meeting.overdue'),
                    'count'  => $results[8] ?? 0,
                ],
            ];
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MEET_TASK));
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\Project\ProjectStoreAndUpdateEmail;
use App\Mail\Project\ProjectTaskAssEmail;
use App\Mail\Project\ProjectTaskCaEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Project;
use App\Models\Admin\Master\Unit;
use App\Models\Project_Management\Project_Employee_model;
use App\Models\Project_Management\Project_Model;
use App\Models\Project_Management\Project_Task_Model;
use App\Models\Project_Management\Project_Task_upload;
use App\Models\Project_Management\Tast_Ca_Act_Log;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TaskApiController extends Controller
{
    private $employee;
    private $project_model;
    private $task_project;
    private $Project_MAS;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $taskLog;
    private $taskUpload;

    public function __construct()
    {
        $this->project_model = new Project_Model();
        $this->task_project = new Project_Task_Model();
        $this->employee = new Employee();
        $this->Project_MAS = new Project();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->location = new Location();
        $this->taskLog = new Tast_Ca_Act_Log();
        $this->taskUpload = new Project_Task_upload();
    }

    /**
     * Queue email (when addresses resolve) and dispatch mobile push notifications without creating web notifications.
     */
    private function notifyMobileAndEmail(array $userIds, $mailable, $title, $body, $module = 7)
    {
        $userIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        if (empty($userIds)) {
            return;
        }
        $emails = array_values(array_unique(array_filter((array) getMultiUseremail($userIds))));
        if (!empty($emails) && $mailable) {
            Mail::to($emails)->queue($mailable);
        }
        $mobileData = [
            'title' => $title,
            'message' => $body,
            'icon' => asset('assets/images/notifcation.png'),
            'module' => $module,
            'style' => 'font-size: 1rem;',
        ];
        foreach ($userIds as $userId) {
            mobilePushNotification($userId, $mobileData);
        }
    }

    /**
     * Parse an ID list provided as an array or comma-separated string into unique integer IDs.
     */
    private function parseIdList($value): array
    {
        $items = is_array($value) ? $value : explode(',', (string) $value);
        return array_values(array_unique(array_filter(array_map('intval', array_map('trim', array_map('strval', $items))))));
    }

    /**
     * Compute human-readable Project schedule label from start and end dates.
     */
    private function projectStatusLabel($sdate, $edate): string
    {
        if (empty($sdate) || empty($edate)) {
            return '';
        }
        $currentDate = date('Y-m-d');
        if ($currentDate >= $sdate && $currentDate <= $edate) {
            return strip_tags(__('project.project_status_in_progress'));
        }
        if ($sdate > $currentDate) {
            return strip_tags(__('project.project_status_scheduled'));
        }
        return strip_tags(__('project.project_status_completed'));
    }

    // ==================== PROJECT MANAGEMENT ====================

    public function projectAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Project form data fetched successfully',
                'data' => [
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->get(),
                    'projectList' => $this->Project_MAS->select('id', 'project_name')->where('status', '1')->get(),
                    'allemployee' => $this->employee->select('user_id', 'emp_name')->where('status', 2)->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function projectStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $sdateInput = $request->input('sdate', $request->input('start_date'));
            $edateInput = $request->input('edate', $request->input('end_date'));
            $request->merge([
                'sdate' => $sdateInput,
                'edate' => $edateInput,
            ]);

            $validator = Validator::make($request->all(), [
                'project_title' => 'required',
                'company_id' => 'required|integer',
                'sdate' => 'required',
                'edate' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $teamIds = $this->parseIdList($request->input('team_members', $request->input('employee', [])));
            $deptGroupIds = $this->parseIdList($request->input('department_groups', []));
            $reportedAt = $request->filled('reported_date')
                ? DBdatetimeformat($request->reported_date)
                : Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            $project = $this->project_model->create([
                'project_unique_id' => getsequence('projects'),
                'reporter_id' => $user->id,
                'role_id' => $user->role,
                'reporter_name' => $user->id,
                'designation' => $user->designation_id,
                'created_date_time' => $reportedAt,
                'company_id' => $request->company_id,
                'location_id' => $request->location_id,
                'plant_id' => $request->plant_id,
                'department' => $request->department,
                'project_title' => $request->project_title,
                'project_description' => $request->project_description,
                'sdate' => DBdateformat($sdateInput),
                'edate' => DBdateformat($edateInput),
                'department_groups' => !empty($deptGroupIds) ? implode(',', $deptGroupIds) : null,
                'team_members' => !empty($teamIds) ? implode(',', $teamIds) : null,
                'created_by' => $user->id,
            ]);

            foreach ($teamIds as $empId) {
                Project_Employee_model::create([
                    'fk_project_id' => $project->project_id,
                    'employee_id' => $empId,
                    'created_by' => $user->id,
                ]);
            }

            if (!empty($teamIds)) {
                $details = [
                    'project_id' => $project->project_id,
                    'project_unique_id' => $project->project_unique_id,
                    'reporter_id' => $project->reporter_id,
                    'designation' => $project->designation,
                    'created_date_time' => $project->created_date_time,
                    'company_id' => $project->company_id,
                    'plant_id' => $project->plant_id,
                    'location_id' => $project->location_id,
                    'department' => $project->department,
                    'project_title' => $project->project_title,
                    'sdate' => $project->sdate,
                    'edate' => $project->edate,
                    'department_group' => $project->department_groups,
                    'team_members' => $project->team_members,
                    'UpdateorCreate' => 1,
                ];
                $this->notifyMobileAndEmail(
                    $teamIds,
                    new ProjectStoreAndUpdateEmail($details),
                    __('project.pro_notf_cre_message'),
                    __('project.project_created_by', [
                        'user' => getUsername($project->reporter_id),
                        'date' => displaydateformat($project->created_at),
                        'datetime' => Displaydatetimeformat($project->created_date_time),
                    ]),
                    7
                );
            }

            return response()->json(['status' => true, 'message' => 'Project created successfully', 'data' => $project], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function projectList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $userRoleIds = getUserRoleId($user->id);
            $perm = PERMIS;

            $query = DB::table(PROJECTS . ' as s')
                ->leftJoin(COMP, 's.company_id', '=', COMP . '.id')
                ->leftJoin(LOC, 's.location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, 's.department', '=', DEPT . '.id')
                ->leftJoin(UNT, 's.plant_id', '=', UNT . '.id')
                ->leftJoin(PRO, 's.project_title', '=', PRO . '.id')
                ->select(
                    's.*',
                    DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                    DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                    DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                    DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                    DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name")
                )
                ->where('s.trash', 'NO')
                ->where('s.status', '1');

            if (
                empty(array_intersect($userRoleIds, $perm['view_supadmin'] ?? [])) &&
                empty(array_intersect($userRoleIds, $perm['reviewer'] ?? [])) &&
                empty(array_intersect($userRoleIds, $perm['verifier'] ?? [])) &&
                empty(array_intersect($userRoleIds, $perm['approve'] ?? []))
            ) {
                if (
                    !empty(array_intersect($userRoleIds, $perm['view_ad'] ?? [])) ||
                    !empty(array_intersect($userRoleIds, $perm['dept_head'] ?? []))
                ) {
                    $query->where('s.company_id', $user->company_id);
                } else {
                    $query->where(function ($q) use ($user) {
                        $q->whereRaw('FIND_IN_SET(?, s.team_members)', [$user->id])
                            ->orWhere('s.created_by', $user->id);
                    });
                }
            }

            if ($request->filled('company_id')) {
                $query->where('s.company_id', $request->company_id);
            }
            if ($request->filled('plant_id')) {
                $query->where('s.plant_id', $request->plant_id);
            }
            if ($request->filled('location_id')) {
                $query->where('s.location_id', $request->location_id);
            }
            if ($request->filled('department')) {
                $query->where('s.department', $request->department);
            }
            if ($request->filled('status')) {
                $currentDate = date('Y-m-d');
                if ((string) $request->status === '2') {
                    $query->where('s.sdate', '<=', $currentDate)->where('s.edate', '>=', $currentDate);
                } elseif ((string) $request->status === '1') {
                    $query->where('s.sdate', '>', $currentDate);
                } elseif ((string) $request->status === '3') {
                    $query->where('s.sdate', '<', $currentDate)->where('s.edate', '<', $currentDate);
                }
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('s.project_unique_id', 'LIKE', "%{$search}%")
                        ->orWhere('s.project_title', 'LIKE', "%{$search}%")
                        ->orWhere(PRO . '.project_name', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%");
                });
            }

            $list = $query->orderBy('s.project_id', 'DESC')->get()->map(function ($row) {
                $row->project_status_label = $this->projectStatusLabel($row->sdate, $row->edate);
                return $row;
            });

            return response()->json(['status' => true, 'message' => 'Project list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function projectView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $project = DB::table(PROJECTS . ' as s')
                ->leftJoin(COMP, 's.company_id', '=', COMP . '.id')
                ->leftJoin(LOC, 's.location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, 's.department', '=', DEPT . '.id')
                ->leftJoin(UNT, 's.plant_id', '=', UNT . '.id')
                ->leftJoin(PRO, 's.project_title', '=', PRO . '.id')
                ->select(
                    's.*',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name',
                    PRO . '.project_name'
                )
                ->where('s.project_id', $id)
                ->where('s.trash', 'NO')
                ->first();

            if (!$project) {
                return response()->json(['status' => false, 'message' => 'Project not found'], 404);
            }
            $project->project_status_label = $this->projectStatusLabel($project->sdate, $project->edate);

            $tasks = $this->task_project->where('fk_project_id', $id)->where('trash', 'NO')->get();

            return response()->json([
                'status' => true,
                'message' => 'Project details fetched successfully',
                'data' => [
                    'project' => $project,
                    'tasks' => $tasks,
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function projectUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $project = $this->project_model->where('project_id', $id)->where('trash', 'NO')->first();
            if (!$project) {
                return response()->json(['status' => false, 'message' => 'Project not found'], 404);
            }

            $validator = Validator::make($request->all(), [
                'project_title' => 'sometimes|required',
                'company_id' => 'sometimes|required|integer',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $updateData = $request->only([
                'company_id', 'plant_id', 'location_id', 'department',
                'project_title', 'project_description', 'status'
            ]);

            $sdateInput = $request->input('sdate', $request->input('start_date'));
            $edateInput = $request->input('edate', $request->input('end_date'));
            if (!empty($sdateInput)) {
                $updateData['sdate'] = DBdateformat($sdateInput);
            }
            if (!empty($edateInput)) {
                $updateData['edate'] = DBdateformat($edateInput);
            }
            if ($request->has('department_groups')) {
                $deptGroupIds = $this->parseIdList($request->input('department_groups'));
                $updateData['department_groups'] = implode(',', $deptGroupIds);
            }
            $teamIds = null;
            if ($request->has('team_members') || $request->has('employee')) {
                $teamIds = $this->parseIdList($request->input('team_members', $request->input('employee', [])));
                $updateData['team_members'] = implode(',', $teamIds);
            }
            $updateData['updated_by'] = $user->id;

            $this->project_model->where('project_id', $id)->update($updateData);

            if (is_array($teamIds)) {
                Project_Employee_model::where('fk_project_id', $id)->delete();
                foreach ($teamIds as $empId) {
                    Project_Employee_model::create([
                        'fk_project_id' => $id,
                        'employee_id' => $empId,
                        'updated_by' => $user->id,
                    ]);
                }
            }

            $updated = $this->project_model->find($id);
            $notifyUsers = $this->parseIdList($updated->team_members);
            if (!empty($notifyUsers)) {
                $details = [
                    'project_id' => $updated->project_id,
                    'project_unique_id' => $updated->project_unique_id,
                    'reporter_id' => $updated->reporter_id,
                    'designation' => $updated->designation,
                    'created_date_time' => $updated->created_date_time,
                    'company_id' => $updated->company_id,
                    'plant_id' => $updated->plant_id,
                    'location_id' => $updated->location_id,
                    'department' => $updated->department,
                    'project_title' => $updated->project_title,
                    'sdate' => $updated->sdate,
                    'edate' => $updated->edate,
                    'department_group' => $updated->department_groups,
                    'team_members' => $updated->team_members,
                    'UpdateorCreate' => 2,
                ];
                $this->notifyMobileAndEmail(
                    $notifyUsers,
                    new ProjectStoreAndUpdateEmail($details),
                    __('project.pro_notf_upd_message'),
                    __('project.project_updated_by', [
                        'user' => getUsername($user->id),
                        'date' => displaydateformat($updated->updated_at),
                        'datetime' => Displaydatetimeformat($updated->created_date_time),
                    ]),
                    7
                );
            }

            return response()->json(['status' => true, 'message' => 'Project updated successfully', 'data' => $updated], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function projectDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->project_model->where('project_id', $request->id)->update(['trash' => 'YES', 'status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Project deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== PROJECT TASKS ====================

    public function assigntask()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Assign task data fetched successfully',
                'data' => [
                    'ProjectList' => $this->Project_MAS->select('id', 'project_name')->where('status', 1)->get(),
                    'allemployee' => $this->employee->select('user_id', 'emp_name')->where('status', 2)->get(),
                    'companyList' => $this->company->select('id', 'company_name')->where('status', 1)->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', 1)->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', 1)->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', 1)->get(),
                    'user_id' => $user->id,
                    'user_type' => $user->designation_id,
                    'username' => getUserRoleName($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
                'file' => $ex->getFile()
            ], 500);
        }
    }

    public function task_store(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $rawTitles = $request->input('title', $request->input('task_title'));
            $rawDescs = $request->input('task_details', $request->input('task_description'));
            $rawAssignees = $request->input('assigned_to');
            $rawTargets = $request->input('target_date');
            $rawTaskIds = $request->input('task_id');

            $titles = is_array($rawTitles) ? $rawTitles : ($rawTitles !== null ? [$rawTitles] : []);
            $descs = is_array($rawDescs) ? $rawDescs : ($rawDescs !== null ? [$rawDescs] : []);
            $assignees = is_array($rawAssignees) ? $rawAssignees : ($rawAssignees !== null ? [$rawAssignees] : []);
            $targets = is_array($rawTargets) ? $rawTargets : ($rawTargets !== null ? [$rawTargets] : []);
            $taskIds = is_array($rawTaskIds) ? $rawTaskIds : ($rawTaskIds !== null ? [$rawTaskIds] : []);

            $projectId = $request->input('project_id', $request->input('fk_project_id'));
            $companyId = $request->input('company', $request->input('task_com_id'));
            $unitId = $request->input('unit', $request->input('task_loc_id'));
            $locationId = $request->input('location', $request->input('task_spec_loc_id'));
            $deptId = $request->input('department', $request->input('task_dept_id'));
            $reportedTime = $request->input('repoted_time', $request->input('task_reporter_datetime'));

            $validator = Validator::make([
                'project_id' => $projectId,
                'company' => $companyId,
                'title' => $titles,
                'assigned_to' => $assignees,
                'target_date' => $targets,
            ], [
                'project_id' => 'required|integer',
                'company' => 'required|integer',
                'title' => 'required|array|min:1',
                'title.*' => 'required|string',
                'assigned_to' => 'required|array|min:1',
                'assigned_to.*' => 'required|integer',
                'target_date' => 'required|array|min:1',
                'target_date.*' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $reportedDatetime = !empty($reportedTime)
                ? date('Y-m-d H:i:s', strtotime($reportedTime))
                : Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            $tasks = [];
            foreach ($titles as $index => $title) {
                $existingId = $taskIds[$index] ?? null;
                $assignedTo = $assignees[$index] ?? $assignees[0];
                $targetDate = DBdateformat($targets[$index] ?? $targets[0]);
                $desc = $descs[$index] ?? ($descs[0] ?? null);

                $payload = [
                    'fk_project_id' => $projectId,
                    'task_com_id' => $companyId,
                    'task_loc_id' => $unitId,
                    'task_spec_loc_id' => $locationId,
                    'task_dept_id' => $deptId,
                    'task_reporter_role_id' => $user->role,
                    'task_reporter_id' => $user->id,
                    'task_reporter_desg_id' => $user->designation_id,
                    'task_reporter_datetime' => $reportedDatetime,
                    'task_title' => $title,
                    'task_description' => $desc,
                    'assigned_to' => $assignedTo,
                    'target_date' => $targetDate,
                ];

                if (!empty($existingId)) {
                    $payload['updated_by'] = $user->id;
                    $this->task_project->where('task_id', $existingId)->update($payload);
                    $taskRecord = $this->task_project->find($existingId);
                } else {
                    $payload['task_unique_id'] = getsequence('project_task');
                    $payload['task_status'] = '4';
                    $payload['created_by'] = $user->id;
                    $taskRecord = $this->task_project->create($payload);
                }

                $tasks[] = $taskRecord;

                $details = [
                    'task_id' => $taskRecord->task_id,
                    'task_unique_id' => $taskRecord->task_unique_id,
                    'task_reporter_id' => $taskRecord->task_reporter_id,
                    'task_reporter_desg_id' => $taskRecord->task_reporter_desg_id,
                    'task_reporter_datetime' => $taskRecord->task_reporter_datetime,
                    'company_id' => $taskRecord->task_com_id,
                    'plant_id' => $taskRecord->task_loc_id,
                    'location_id' => $taskRecord->task_spec_loc_id,
                    'department' => $taskRecord->task_dept_id,
                    'task_title' => $taskRecord->task_title,
                    'task_description' => $taskRecord->task_description,
                    'target_date' => $taskRecord->target_date,
                    'assigned_to' => $taskRecord->assigned_to,
                ];

                $assignedUsers = $this->parseIdList($taskRecord->assigned_to);
                $notifTitle = __('project.task_ass_ca');
                $notifBody = getUsername($taskRecord->task_reporter_id) .
                    ' has been assigned CA to ' .
                    getEmpUsername($taskRecord->assigned_to) .
                    ' and Target Date to complete CA ' .
                    Displaydatetimeformat($taskRecord->target_date);

                $this->notifyMobileAndEmail($assignedUsers, new ProjectTaskAssEmail($details), $notifTitle, $notifBody, 7);
            }

            return response()->json([
                'status' => true,
                'message' => 'Task created successfully',
                'data' => $tasks
            ], 200);
        } catch (Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
                'file' => $ex->getFile()
            ], 500);
        }
    }

    public function taskList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $revSub = DB::table(TASK_CA_ACT_LOG . ' as l1')
                ->join(DB::raw('(SELECT fk_task_id, MAX(task_log_id) as max_id FROM ' . TASK_CA_ACT_LOG . ' WHERE approval_type_id IN (3, 4) AND trash = "NO" GROUP BY fk_task_id) as m1'), 'l1.task_log_id', '=', 'm1.max_id')
                ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', 'l1.fk_task_assigner_login_id')
                ->select(
                    'l1.fk_task_id',
                    DB::raw('CASE WHEN l1.approval_type_id = 3 THEN l1.fk_task_assigner_login_id ELSE NULL END as rev_user_id'),
                    DB::raw('CASE WHEN l1.approval_type_id = 3 THEN l1.task_ca_datetime ELSE NULL END as review_datetime'),
                    DB::raw('CASE WHEN l1.approval_type_id = 3 THEN emp1.emp_name ELSE NULL END as reviewed_by')
                );

            $verSub = DB::table(TASK_CA_ACT_LOG . ' as l2')
                ->join(DB::raw('(SELECT fk_task_id, MAX(task_log_id) as max_id FROM ' . TASK_CA_ACT_LOG . ' WHERE approval_type_id IN (5, 6) AND trash = "NO" GROUP BY fk_task_id) as m2'), 'l2.task_log_id', '=', 'm2.max_id')
                ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', 'l2.fk_task_assigner_login_id')
                ->select(
                    'l2.fk_task_id',
                    DB::raw('CASE WHEN l2.approval_type_id = 6 THEN l2.fk_task_assigner_login_id ELSE NULL END as ver_user_id'),
                    DB::raw('CASE WHEN l2.approval_type_id = 6 THEN l2.task_ca_datetime ELSE NULL END as verifier_datetime'),
                    DB::raw('CASE WHEN l2.approval_type_id = 6 THEN emp2.emp_name ELSE NULL END as verified_by')
                );

            $appSub = DB::table(TASK_CA_ACT_LOG . ' as l3')
                ->join(DB::raw('(SELECT fk_task_id, MAX(task_log_id) as max_id FROM ' . TASK_CA_ACT_LOG . ' WHERE approval_type_id IN (7, 8) AND trash = "NO" GROUP BY fk_task_id) as m3'), 'l3.task_log_id', '=', 'm3.max_id')
                ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', 'l3.fk_task_assigner_login_id')
                ->select(
                    'l3.fk_task_id',
                    DB::raw('CASE WHEN l3.approval_type_id = 8 THEN l3.fk_task_assigner_login_id ELSE NULL END as app_user_id'),
                    DB::raw('CASE WHEN l3.approval_type_id = 8 THEN l3.task_ca_datetime ELSE NULL END as approve_datetime'),
                    DB::raw('CASE WHEN l3.approval_type_id = 8 THEN emp3.emp_name ELSE NULL END as approved_by')
                );

            $query = DB::table(PRO_TAS . ' as s')
                ->leftJoin(COMP, 's.task_com_id', '=', COMP . '.id')
                ->leftJoin(LOC, 's.task_spec_loc_id', '=', LOC . '.id')
                ->leftJoin(DEPT, 's.task_dept_id', '=', DEPT . '.id')
                ->leftJoin(UNT, 's.task_loc_id', '=', UNT . '.id')
                ->leftJoin(PROJECTS, 's.fk_project_id', '=', PROJECTS . '.project_id')
                ->leftJoin(MAS_EMP, 's.assigned_to', '=', MAS_EMP . '.user_id')
                ->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_task_id', '=', 's.task_id')
                ->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_task_id', '=', 's.task_id')
                ->leftJoinSub($appSub, 'app_log', 'app_log.fk_task_id', '=', 's.task_id')
                ->where('s.trash', 'NO')
                ->where('s.status', '1')
                ->select(
                    's.*',
                    DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                    DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                    DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
                    DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                    DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                    DB::raw("CASE WHEN " . PROJECTS . ".status = '0' THEN NULL ELSE " . PROJECTS . ".project_unique_id END AS project_unique_id"),
                    DB::raw("CASE WHEN " . PROJECTS . ".status = '0' THEN NULL ELSE " . PROJECTS . ".team_members END AS team_members"),
                    'rev_log.reviewed_by',
                    'rev_log.review_datetime',
                    'ver_log.verified_by',
                    'ver_log.verifier_datetime',
                    'app_log.approved_by',
                    'app_log.approve_datetime'
                );

            $userRoleIds = getUserRoleId($user->id);
            $perm = PERMIS;
            if (
                empty(array_intersect($userRoleIds, $perm['view_supadmin'] ?? [])) &&
                empty(array_intersect($userRoleIds, $perm['reviewer'] ?? [])) &&
                empty(array_intersect($userRoleIds, $perm['verifier'] ?? [])) &&
                empty(array_intersect($userRoleIds, $perm['approve'] ?? []))
            ) {
                if (
                    !empty(array_intersect($userRoleIds, $perm['view_ad'] ?? [])) ||
                    !empty(array_intersect($userRoleIds, $perm['dept_head'] ?? []))
                ) {
                    $query->where('s.task_com_id', $user->company_id);
                } else {
                    $query->where('s.assigned_to', $user->id);
                }
            }

            if ($request->filled('fk_project_id')) {
                $query->where('s.fk_project_id', $request->fk_project_id);
            }
            if ($request->filled('company_id')) {
                $query->where('s.task_com_id', $request->company_id);
            }
            if ($request->filled('unit_id')) {
                $query->where('s.task_loc_id', $request->unit_id);
            }
            if ($request->filled('location_id')) {
                $query->where('s.task_spec_loc_id', $request->location_id);
            }
            if ($request->filled('department_id')) {
                $query->where('s.task_dept_id', $request->department_id);
            }
            if ($request->filled('assigned_to')) {
                $query->where('s.assigned_to', $request->assigned_to);
            }
            if ($request->filled('task_status')) {
                $query->where('s.task_status', $request->task_status);
            }
            if ($request->filled('reviewer_id')) {
                $query->where('rev_log.rev_user_id', $request->reviewer_id);
            }
            if ($request->filled('verifier_id')) {
                $query->where('ver_log.ver_user_id', $request->verifier_id);
            }
            if ($request->filled('approver_id')) {
                $query->where('app_log.app_user_id', $request->approver_id);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('s.task_unique_id', 'LIKE', "%{$search}%")
                        ->orWhere('s.task_title', 'LIKE', "%{$search}%")
                        ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%");
                });
            }

            $list = $query->orderBy('s.task_id', 'DESC')->get()->map(function ($row) {
                $row->raw_task_status = $row->task_status;
                $row->task_status_label = strip_tags((string) getAtarIncStatus($row->task_status));
                return $row;
            });

            return response()->json(['status' => true, 'message' => 'Task list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function taskView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $task = $this->task_project->where('task_id', $id)->where('trash', 'NO')->first();
            if (!$task) {
                return response()->json(['status' => false, 'message' => 'Task not found'], 404);
            }

            $project = $this->project_model->find($task->fk_project_id);
            $caLogs = $this->taskLog->CaActionget($id);
            $images = $this->taskUpload->imageget($id);
            $reviewerLogs = $this->taskLog->finalAppget($id);
            $verifierLogs = $this->taskLog->verifierAppget($id);
            $approverLogs = $this->taskLog->approverAppget($id);

            return response()->json([
                'status' => true,
                'message' => 'Task details fetched successfully',
                'data' => [
                    'task' => $task,
                    'status_label' => strip_tags((string) getAtarIncStatus($task->task_status)),
                    'project' => $project,
                    'ca_logs' => $caLogs,
                    'images' => $images,
                    'reviewer_logs' => $reviewerLogs,
                    'verifier_logs' => $verifierLogs,
                    'approver_logs' => $approverLogs,
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function taskUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $task = $this->task_project->where('task_id', $id)->where('trash', 'NO')->first();
            if (!$task) {
                return response()->json(['status' => false, 'message' => 'Task not found'], 404);
            }

            $validator = Validator::make($request->all(), [
                'task_title' => 'sometimes|required|string',
                'assigned_to' => 'sometimes|required|integer',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $updateData = $request->only([
                'task_title', 'task_description', 'assigned_to', 'task_hod_description', 'status'
            ]);
            if ($request->filled('target_date')) {
                $updateData['target_date'] = DBdateformat($request->target_date);
            }
            $updateData['updated_by'] = $user->id;

            $this->task_project->where('task_id', $id)->update($updateData);

            return response()->json(['status' => true, 'message' => 'Task updated successfully', 'data' => $this->task_project->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function taskSaveCa(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'task_id' => 'required|integer',
                'assigner_desc' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $task = $this->task_project->where('task_id', $request->task_id)->where('trash', 'NO')->first();
            if (!$task) {
                return response()->json(['status' => false, 'message' => 'Task not found'], 404);
            }
            if (!in_array((int) $task->task_status, [4, 7], true)) {
                return response()->json(['status' => false, 'message' => 'CA submission is not allowed at the current task stage'], 400);
            }

            $actionDt = $request->filled('datetime')
                ? DBdatetimeformat($request->datetime)
                : Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            $log = $this->taskLog->create([
                'fk_task_id' => $task->task_id,
                'fk_project_id' => $task->fk_project_id,
                'approval_type_id' => 2,
                'fk_task_assigner_login_id' => $user->id,
                'fk_task_assigner_role_id' => $user->role,
                'fk_task_assigner_des_id' => $user->designation_id,
                'task_ca_desc' => $request->assigner_desc,
                'task_ca_datetime' => $actionDt,
                'created_by' => $user->id,
            ]);

            $this->task_project->where('task_id', $task->task_id)->update([
                'task_status' => '5',
                'task_assign_approve_desc' => $request->assigner_desc,
                'task_hod_description' => $request->assigner_desc,
                'task_assign_hod_date' => $actionDt,
                'task_assign_hod_role_id' => $user->role,
                'task_assign_hod_des_id' => $user->designation_id,
                'updated_by' => $user->id,
            ]);

            $files = $request->file('useeafterfix');
            if (!empty($files) && is_array($files)) {
                $destinationPath = storage_path('app/public/project/task');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true, true);
                }
                foreach ($files as $file) {
                    $fileExt = $file->getClientOriginalExtension();
                    $fileName = Str::uuid()->toString() . '.' . $fileExt;
                    $fileSize = $file->getSize();
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                    $this->taskUpload->create([
                        'fk_task_id' => (int) $task->task_id,
                        'fk_task_log_id' => (int) $log->task_log_id,
                        'task_file_type' => 1,
                        'task_filename' => $fileName,
                        'task_file_path' => 'storage/project/task/' . $fileName,
                        'task_file_ext' => $fileExt,
                        'task_file_size' => $fileSize,
                        'task_filetype' => $fileType,
                        'created_by' => $user->id,
                    ]);
                }
            }

            $taskData = $this->task_project->find($task->task_id);
            $details = [
                'task_id' => $taskData->task_id,
                'task_unique_id' => $taskData->task_unique_id,
                'task_reporter_id' => $taskData->task_reporter_id,
                'task_reporter_desg_id' => $taskData->task_reporter_desg_id,
                'task_reporter_datetime' => $taskData->task_reporter_datetime,
                'company_id' => $taskData->task_com_id,
                'plant_id' => $taskData->task_loc_id,
                'location_id' => $taskData->task_spec_loc_id,
                'department' => $taskData->task_dept_id,
                'task_title' => $taskData->task_title,
                'task_description' => $taskData->task_description,
                'target_date' => $taskData->target_date,
                'assigned_to' => $taskData->assigned_to,
            ];

            $reviewerIds = getMulEmpIds(PERMIS['reviewer'] ?? []);
            if (empty($reviewerIds)) {
                $project = $this->project_model->find($taskData->fk_project_id);
                if ($project) {
                    $reviewerIds = array_map(function ($item) {
                        return $item->user_id;
                    }, getPlantHead($project->plant_id, ROLE_APPROVAL));
                }
            }

            $this->notifyMobileAndEmail(
                $reviewerIds,
                new ProjectTaskCaEmail($details),
                __('project.task_ca_mess_tiltle'),
                __('project.task_ca_notf_mess'),
                7
            );

            return response()->json([
                'status' => true,
                'message' => 'Task CA details submitted successfully',
                'data' => $taskData,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function taskReassign(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'task_id' => 'required|integer',
                'assigned_to' => 'required|integer',
                'target_date' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $task = $this->task_project->where('task_id', $request->task_id)->where('trash', 'NO')->first();
            if (!$task) {
                return response()->json(['status' => false, 'message' => 'Task not found'], 404);
            }

            $updateData = [
                'task_reporter_role_id' => $user->role,
                'task_reporter_id' => $user->id,
                'task_reporter_desg_id' => $user->designation_id,
                'assigned_to' => $request->assigned_to,
                'target_date' => DBdateformat($request->target_date),
                'task_status' => '4',
                'updated_by' => $user->id,
            ];
            if ($request->filled('title')) {
                $updateData['task_title'] = $request->title;
            }
            if ($request->filled('task_details')) {
                $updateData['task_description'] = $request->task_details;
            }

            $this->task_project->where('task_id', $task->task_id)->update($updateData);
            $updated = $this->task_project->find($task->task_id);

            $this->notifyMobileAndEmail(
                [$updated->task_reporter_id, $updated->assigned_to],
                null,
                __('project.task_reass_mess'),
                __('project.task_reassign_message', [
                    'user' => getUsername($updated->task_reporter_id),
                    'assignee' => getUsername($updated->assigned_to),
                    'date' => Displaydatetimeformat($updated->target_date),
                ]),
                7
            );

            return response()->json([
                'status' => true,
                'message' => 'Task reassigned successfully',
                'data' => $updated,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function taskDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->task_project->where('task_id', $request->id)->update(['trash' => 'YES', 'status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Task deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}

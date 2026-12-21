<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project_Management\Project_Model;
use App\Models\Project_Management\Project_Task_Model;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Project;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Mail\Project\ProjectTaskAssEmail;
use Illuminate\Support\Facades\Mail;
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
    }
 public function assigntask()
{
    try {
        $user = Auth::user();
        $companyList = $this->company
            ->select('id', 'company_name')
            ->where('status', 1)
            ->get();
        $unitList = $this->unit
            ->select('id', 'unit_name')
            ->where('status', 1)
            ->get();
        $projectList = $this->Project_MAS
            ->select('id', 'project_name')
            ->where('status', 1)
            ->get();
        $allemployee = $this->employee
            ->select('user_id', 'emp_name')
            ->where('status', 2)
            ->get();
        return response()->json([
            'status' => true,
            'message' => 'Assign task data fetched successfully',
            'data' => [
                'ProjectList' => $projectList,
                'allemployee' => $allemployee,
                'companyList' => $companyList,
                'unitList' => $unitList,
                'user_id' => $user->id,
                'user_type' => $user->designation_id,
                'username' => getUserRoleName($user->id),
                'Designation' => getUserdesignation($user->id),
                'currentDateTime' => Carbon::now()
                    ->setTimezone('Asia/Kolkata')
                    ->format('Y-m-d H:i:s'),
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
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        // Store Tasks
        $tasks = $this->task_project->store();
        if (empty($tasks)) {
            return response()->json([
                'status' => false,
                'message' => 'Task not created'
            ], 400);
        }
        foreach ($tasks as $task) {
            $task_find = $this->task_project
                ->find($task['task_id']);
            $details = [
                'task_id' =>
                    $task['task_id'],
                'task_unique_id' =>
                    $task_find->task_unique_id,
                'task_reporter_id' =>
                    $task['task_reporter_id'],
                'task_reporter_desg_id' =>
                    $task['task_reporter_desg_id'],
                'task_reporter_datetime' =>
                    $task['task_reporter_datetime'],
                'company_id' =>
                    $task['task_com_id'],
                'plant_id' =>
                    $task['task_loc_id'],
                'location_id' =>
                    $task['task_spec_loc_id'],
                'department' =>
                    $task['task_dept_id'],
                'task_title' =>
                    $task['task_title'],
                'task_description' =>
                    $task['task_description'],
                'target_date' =>
                    $task['target_date'],
                'assigned_to' =>
                    $task['assigned_to'],
            ];
            // Assigned Users
            $emplist = [];
            if (!empty($task['assigned_to'])) {
                $emplist = is_array($task['assigned_to'])
                    ? $task['assigned_to']
                    : explode(',', $task['assigned_to']);
            }
            $assignedUsers = array_unique($emplist);
            // Email
            $officer_email =
                getUseremail($assignedUsers);
            if (!is_array($officer_email)) {
                $officer_email =
                    explode(',', $officer_email);
            }
            $officer_email = array_unique(
                array_map('trim', $officer_email)
            );
            if (!empty($officer_email)) {
                Mail::to($officer_email)
                    ->queue(
                        new ProjectTaskAssEmail($details)
                    );
            }
            // Notification
            $notfid = $task['task_id'];
            $message =
                'Activity of the CA has been assigned';
            $img = asset(
                'assets/images/notifcation.png'
            );
            $notificationMessage =
                getUsername(
                    $task['task_reporter_id']
                ) .
                ' has been assigned CA to ' .
                getEmpUsername(
                    $task['assigned_to']
                ) .
                ' and Target Date to complete CA ' .
                Displaydatetimeformat(
                    $task['target_date']
                );
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 7,
                'notification_message' =>
                    $message,
                'mobile_notification' =>
                    json_encode([
                        'title' =>
                            $message,
                        'message' =>
                            $notificationMessage,
                        'icon' =>
                            $img,
                        'module' => 7,
                        'style' =>
                            'font-size: 1rem;'
                    ]),
                'web_link' =>
                    admin_url(
                        'project_management/task/view/' .
                        encryptId($notfid)
                    ),
                'assigned_user' =>
                    implode(',', $assignedUsers),
                'created_by' =>
                    Auth::id(),
            ];
            notificationSave($notificationData);
            // Mobile Push Notification
            $mobileData = [
                'title' =>
                    $message,
                'message' =>
                    $notificationMessage,
                'icon' =>
                    $img,
                'module' => 7,
                'style' =>
                    'font-size: 1rem;'
            ];
            if (!empty($assignedUsers)) {
                foreach ($assignedUsers as $userId) {
                    mobilePushNotification(
                        $userId,
                        $mobileData
                    );
                }
            }
        }
        return response()->json([
            'status' => true,
            'message' =>
                'Task created successfully',
            'data' => $tasks
        ], 200);
    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' =>
                $ex->getMessage(),
            'line' =>
                $ex->getLine(),
            'file' =>
                $ex->getFile()
        ], 500);
    }
}

    // ==================== PROJECT MANAGEMENT ====================

    public function projectList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->project_model->where('trash', 'NO')->orderBy('project_id', 'DESC');
            if ($request->filled('company_id')) {
                $query->where('company_id', $request->company_id);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('project_unique_id', 'LIKE', "%{$search}%")
                        ->orWhere('project_title', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Project list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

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

            $validator = Validator::make($request->all(), [
                'project_title' => 'required|string',
                'company_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $project = $this->project_model->store();

            return response()->json(['status' => true, 'message' => 'Project created successfully', 'data' => $project], 200);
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

            $project = $this->project_model->where('project_id', $id)->where('trash', 'NO')->first();
            if (!$project) {
                return response()->json(['status' => false, 'message' => 'Project not found'], 404);
            }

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

            $this->project_model->where('project_id', $id)->update(array_merge(
                $request->only([
                    'company_id', 'plant_id', 'location_id', 'department',
                    'project_title', 'project_description', 'sdate', 'edate',
                    'department_groups', 'team_members', 'status'
                ]),
                ['updated_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Project updated successfully', 'data' => $this->project_model->find($id)], 200);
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

    public function taskList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->task_project->where('trash', 'NO')->orderBy('task_id', 'DESC');
            if ($request->filled('fk_project_id')) {
                $query->where('fk_project_id', $request->fk_project_id);
            }
            if ($request->filled('task_status')) {
                $query->where('task_status', $request->task_status);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('task_unique_id', 'LIKE', "%{$search}%")
                        ->orWhere('task_title', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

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

            return response()->json(['status' => true, 'message' => 'Task details fetched successfully', 'data' => $task], 200);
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

            $this->task_project->where('task_id', $id)->update(array_merge(
                $request->only([
                    'task_title', 'task_description', 'assigned_to',
                    'target_date', 'task_status', 'task_hod_description',
                    'task_assign_approve_desc', 'task_assign_reject_desc', 'status'
                ]),
                ['updated_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Task updated successfully', 'data' => $this->task_project->find($id)], 200);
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
